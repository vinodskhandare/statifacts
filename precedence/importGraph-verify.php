<?php
require_once("classes/cls-graph.php");

$obj_graph = new Graph();
$conn = $obj_graph->getConnectionObj();

if (!isset($_SESSION['ifg_admin']) || $_SESSION['ifg_admin']['role'] != "superadmin") {
    header("Location: login.php");
    exit;
}

$_POST['graph'] = "Stacked Chart";

$errors = [];
$valid = true;

if ($_POST['graph'] == "Stacked Chart") {
    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        $filename = $_FILES['file']['tmp_name'];

        // Open the file and process data
        if (($handle = fopen($filename, "r")) !== FALSE) {
            $lineNumber = 0;
            $reportTitleFound = false;
            $barDisplayFound = false;
            $segmentFound = false;

            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                $lineNumber++;
                $row = trim($data[0]);

                // Check for "Report Title:"
                if (stripos($row, "Report Title:") === 0) {
                    // Validate if previous block is missing any required rows
                    if ($reportTitleFound && (!$barDisplayFound || !$segmentFound)) {
                        $errors[] = "Row $lineNumber: Missing 'Bar Display' or 'Segment' in the previous graph block.";
                        $valid = false;
                    }

                    // New block begins, reset flags
                    $reportTitleFound = true;
                    $barDisplayFound = false;
                    $segmentFound = false;
                    continue;
                }

                // Check for "Bar Display:"
                if (stripos($row, "Bar Display:") === 0) {
                    if (!$reportTitleFound) {
                        $errors[] = "Row $lineNumber: 'Bar Display' found before 'Report Title'.";
                        $valid = false;
                    } elseif ($barDisplayFound) {
                        $errors[] = "Row $lineNumber: Multiple 'Bar Display' rows found in the same graph block.";
                        $valid = false;
                    } else {
                        $barDisplayFound = true;
                    }
                    continue;
                }

                // Check for "Segment" row
                if (stripos($row, "Segment") === 0) {
                    if (!$reportTitleFound || !$barDisplayFound) {
                        $errors[] = "Row $lineNumber: 'Segment' row must follow both 'Report Title' and 'Bar Display'.";
                        $valid = false;
                    } elseif ($segmentFound) {
                        $errors[] = "Row $lineNumber: Multiple 'Segment' rows found in the same graph block.";
                        $valid = false;
                    } else {
                        $segmentFound = true;
                    }
                    continue;
                }

                // If it's an unexpected row after Report Title, Bar Display, and Segment are found
                if (!empty($row) && $reportTitleFound && $barDisplayFound && $segmentFound) {
                    $errors[] = "Row $lineNumber: Unexpected row found after 'Segment'.";
                    $valid = false;
                }
            }

            // Final check to ensure the last block is complete
            if ($reportTitleFound && (!$barDisplayFound || !$segmentFound)) {
                $errors[] = "Final block: Missing 'Bar Display' or 'Segment' for the last 'Report Title'.";
                $valid = false;
            }

            fclose($handle);

            // Output validation result
            if ($valid) {
                echo "CSV validation successful, no errors found.";
            } else {
                echo "CSV format is invalid. Errors detected:<br>";
                echo implode("<br>", $errors);
            }
        } else {
            $_SESSION['error'] = "Error opening the file.";
        }
    } else {
        $_SESSION['error'] = "No file uploaded or an error occurred.";
    }
}
?>

<?php
require_once("classes/cls-graph.php");

$obj_graph = new Graph();
$conn = $obj_graph->getConnectionObj();

if (!isset($_SESSION['ifg_admin']) || $_SESSION['ifg_admin']['role'] != "superadmin") {
    header("Location:login.php");
    exit;
}

$_POST['graph'] = "Stacked Chart";

if ($_POST['graph'] == "Stacked Chart") {

    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        $filename = $_FILES['file']['tmp_name'];

        // Open the file and process data
        if (($handle = fopen($filename, "r")) !== FALSE) {
            $graph_counter = 1; // To track multiple graphs in the CSV
            $years = '2023, 2024, 2025, 2026, 2027, 2028, 2029, 2030, 2031, 2032, 2033, 2034';

            $reportTitle = ""; // Variable to hold the report title
            $barDisplay = 0;   // Default value for Bar Display
            $regions = [];     // Array to hold region names
            $values = [];      // Array to hold region values

            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {

                // Detect "Report Title" row dynamically for each graph
                if (stripos($data[0], "Report Title:") !== false) {
                    // Insert the previous graph data before processing the new one
                    if (!empty($regions) && !empty($values)) {
                        // Insert the last graph data into the database before resetting for the new graph
                        $regionNamesStr = trim(implode(", ", $regions));  // For region names
                        $regionValuesStr = trim(implode(", ", $values));  // Format: {region1_values}, {region2_values}, ...

                        // Insert data into the table for each graph
                        $insert_data = [
                            'report_id'    => mysqli_real_escape_string($conn, $_POST['reportId']), // Example report ID, adjust as needed
                            'chart_id'     => $graph_counter, // Use graph_counter for chart_id to differentiate graphs
                            'chartid'      => mysqli_real_escape_string($conn, strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 10))),
                            'graph_type'   => mysqli_real_escape_string($conn, "Stacked Chart"),
                            'years'        => mysqli_real_escape_string($conn, $years),
                            'regionNames'  => $regionNamesStr,  // Insert dynamic region names
                            'regionValues' => $regionValuesStr, // Insert region values as arrays in curly braces
                            'barDisplay'   => (int)$barDisplay, // Ensure barDisplay is inserted as an integer
                            'yaxisTitle'   => mysqli_real_escape_string($conn, "US$ Mn"),
                            'reportTitle'  => $reportTitle, // Insert the extracted report title for each graph
                            'barColor'     => '',
                            'barscript'    => '',
                            'status'       => "Active",
                            'created_at'   => date("Y-m-d h:i:s"),
                            'updated_at'   => date("Y-m-d h:i:s")
                        ];

                        // Execute insert query using the function to insert the data into the table
                        $obj_graph->insertStackedBarGraph($insert_data, 0);

                        // Increment the graph counter for the next graph
                        $graph_counter++;

                        // Reset the regions and values for the next graph
                        $regions = [];
                        $values = [];
                    }

                    // Assign the report title dynamically
                    $reportTitle = trim(mysqli_real_escape_string($conn, trim(str_replace("Report Title: ", "", $data[0]))));
                    continue; // Move to the next iteration (next data row)
                }

                // Capture the "Bar Display" value dynamically
                if (stripos($data[0], "Bar Display: ") !== false) {
                    // Assign the barDisplay value dynamically, making sure it is converted to an integer
                    $barDisplay = (int)trim(str_replace("Bar Display: ", "", $data[0]));
                  //  echo "Bar Display Value: " . $barDisplay . "<br>";  // Log the barDisplay value
                    continue; // Move to the next iteration
                }


                // Process region names and their values
                if (!empty($data[0]) && stripos($data[0], "Segment") === false) {
                    $regionName = mysqli_real_escape_string($conn, $data[0]); // Region name from the first column
                    $regions[] = $regionName;  // Add the region name to the array

                    // Get the corresponding values for the region (skipping the first column which is the region name)
                    $values[] = '{' . implode(", ", array_slice($data, 1)) . '}';  // Add the values as an array string
                }
            }

            // Insert the last graph data (if any)
            if (!empty($regions) && !empty($values)) {
                // Join region names and values into comma-separated strings
                $regionNamesStr = implode(", ", $regions);  // For region names
                $regionValuesStr = implode(", ", $values);  // Format: {region1_values}, {region2_values}, ...

                // Insert data into the table for the last graph
                $insert_data = [
                    'report_id'    => mysqli_real_escape_string($conn, $_POST['reportId']), // Example report ID, adjust as needed
                    'chart_id'     => $graph_counter, // Use graph_counter for chart_id to differentiate graphs
                    'chartid'      => mysqli_real_escape_string($conn, strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 10))),
                    'graph_type'   => mysqli_real_escape_string($conn, "Stacked Chart"),
                    'years'        => mysqli_real_escape_string($conn, $years),
                    'regionNames'  => $regionNamesStr,  // Insert dynamic region names
                    'regionValues' => $regionValuesStr, // Insert region values as arrays in curly braces
                    'barDisplay'   => (int)$barDisplay, // Ensure barDisplay is inserted as an integer
                    'yaxisTitle'   => mysqli_real_escape_string($conn, "US$ Mn"),
                    'reportTitle'  => $reportTitle, // Insert the extracted report title for each graph
                    'barColor'     => '',
                    'barscript'    => '',
                    'status'       => "Active",
                    'created_at'   => date("Y-m-d h:i:s"),
                    'updated_at'   => date("Y-m-d h:i:s")
                ];

                // Execute insert query using the function to insert the data into the table
                $obj_graph->insertStackedBarGraph($insert_data, 0);
            }

            fclose($handle);
        } else {
            $_SESSION['error'] = "Error opening the file.";
        }
    } else {
        $_SESSION['error'] = "No file uploaded or an error occurred.";
}

$_SESSION['success'] = "<strong>Stacked Graphs</strong> have been added successfully";
header("Location: importGraph.php"); // Redirect to success page
exit;
}
?>

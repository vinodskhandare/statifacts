<?php
require_once("classes/cls-graph.php");

$obj_graph = new Graph();
$conn = $obj_graph->getConnectionObj();

if (!isset($_SESSION['ifg_admin']) || $_SESSION['ifg_admin']['role'] != "superadmin") {
    header("Location: login.php");
    exit();
}

// Check if form is submitted and file is uploaded
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['csv_file'])) {

    // File details
    $csvFile = $_FILES['csv_file']['tmp_name'];

    if ($_FILES['csv_file']['error'] == 0 && pathinfo($_FILES['csv_file']['name'], PATHINFO_EXTENSION) == 'csv') {
        // Open the CSV file
        if (($handle = fopen($csvFile, "r")) !== FALSE) {
            // Initialize variables
            $graphs = []; // To store multiple graphs
            $graphData = []; // Temporary storage for a single graph
            $reportTitle = ''; // Variable to store report title
            $yaxisTitle = ''; // Variable to store y-axis title
            $rowCount = 0;

            // Read CSV row by row
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                // Check for report title and y-axis title in the first and second columns (assuming they're in the first row)
                if ($rowCount == 0) { // Row 0 has the report title and y-axis title
                    $reportTitle = $data[0]; // Store the report title from the CSV
                    $yaxisTitle = $data[1];  // Store the y-axis title from the CSV
                } elseif (trim($data[0]) == 'Regions - Years') {
                    // Add the previous graphData only if it's not empty
                    if (!empty($graphData)) {
                        $graphs[] = $graphData; // Store the parsed graph data when moving to the next graph
                        $graphData = []; // Reset for the next graph
                    }
                    // Store years for the new graph and ensure it's an array
                    $graphData['years'] = array_slice($data, 1); 
                } elseif (in_array(trim($data[0]), ['North America', 'Latin America', 'Europe', 'Asia Pacific', 'Middle East Africa'])) {
                    // Store data for regions, removing commas from the values
                    switch (trim($data[0])) {
                        case 'North America':
                            $graphData['northAmerica'] = array_map(function($value) {
                                return str_replace(',', '', $value); // Remove commas
                            }, array_slice($data, 1));
                            break;
                        case 'Latin America':
                            $graphData['latinAmerica'] = array_map(function($value) {
                                return str_replace(',', '', $value); // Remove commas
                            }, array_slice($data, 1));
                            break;
                        case 'Europe':
                            $graphData['europe'] = array_map(function($value) {
                                return str_replace(',', '', $value); // Remove commas
                            }, array_slice($data, 1));
                            break;
                        case 'Asia Pacific':
                            $graphData['asiaPacific'] = array_map(function($value) {
                                return str_replace(',', '', $value); // Remove commas
                            }, array_slice($data, 1));
                            break;
                        case 'Middle East Africa':
                            $graphData['middleEastA'] = array_map(function($value) {
                                return str_replace(',', '', $value); // Remove commas
                            }, array_slice($data, 1));
                            break;
                    }
                }
                $rowCount++;
            }

            // Add the last graph (since the loop ends without a new 'Regions - Years' row)
            if (!empty($graphData)) {
                $graphs[] = $graphData;
            }

            // Close the CSV file
            fclose($handle);

            // Insert each graph into the database
            foreach ($graphs as $graph) {
                $uniqid = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 5)); // 5 letters (hex chars)
                $randomDigits = substr(str_shuffle('0123456789'), 0, 5); // 5 random digits
                $chartId = $uniqid . $randomDigits;

                // Check if 'years' exists and is an array before using implode()
                $years_csv = isset($graph['years']) && is_array($graph['years']) ? implode(",", $graph['years']) : '';
                $northAmerica_csv = isset($graph['northAmerica']) ? implode(",", $graph['northAmerica']) : '';
                $latinAmerica_csv = isset($graph['latinAmerica']) ? implode(",", $graph['latinAmerica']) : '';
                $europe_csv = isset($graph['europe']) ? implode(",", $graph['europe']) : '';
                $asiaPacific_csv = isset($graph['asiaPacific']) ? implode(",", $graph['asiaPacific']) : '';
                $middleEastA_csv = isset($graph['middleEastA']) ? implode(",", $graph['middleEastA']) : '';

                // Assuming stackedScript can be generated based on chartId and report_id
                $stackedScript = "Stacked Script generated with ID: " . $_POST['report_id'] . $chartId;

                // Prepare the data for insertion, now using $reportTitle and $yaxisTitle from the CSV
                $insert_data = array(
                    'report_id'    => mysqli_real_escape_string($conn, $_POST['report_id']),
                    'chartid'      => mysqli_real_escape_string($conn, $chartId),
                    'graph_type'   => 'Stacked Bar Graph', // Static as per your table structure
                    'years'        => mysqli_real_escape_string($conn, $years_csv),
                    'barDisplay'   => 1, // Set barDisplay as 1 (yes)
                    'yaxisTitle'   => mysqli_real_escape_string($conn, $yaxisTitle), // Use the y-axis title from the CSV
                    'reportTitle'  => mysqli_real_escape_string($conn, $reportTitle), // Use the report title from the CSV
                    'northAmerica' => mysqli_real_escape_string($conn, $northAmerica_csv),
                    'latinAmerica' => mysqli_real_escape_string($conn, $latinAmerica_csv),
                    'europe'       => mysqli_real_escape_string($conn, $europe_csv),
                    'asiaPacific'  => mysqli_real_escape_string($conn, $asiaPacific_csv),
                    'middleEastA'  => mysqli_real_escape_string($conn, $middleEastA_csv),
                    'barColor'     => '', // Set if needed
                    'barscript'    => mysqli_real_escape_string($conn, $stackedScript),
                    'status'       => 'Active', // Default to Active
                    'created_at'   => date("Y-m-d h:i:s"),
                    'updated_at'   => date("Y-m-d h:i:s"),
                );
                // Insert the data into the database
                $obj_graph->insertStackedBarGraph($insert_data, 0);
            }
            echo $_SESSION['success'] = "<strong>Stacked Graphs</strong> have been added successfully.";
            //header("Location: success-page.php");
            exit();
        } else {
            echo "Error opening the CSV file.";
        }
    } else {
        echo "Invalid file type or error uploading the file.";
}
}
?>
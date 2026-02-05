<?php

require_once("classes/cls-report.php");
require_once("classes/cls-category.php");

$obj_report = new Report();
$obj_category = new Category();
$conn = $obj_report->getConnectionObj();

if (isset($_POST['submitBtn'])) {

    // Allowed mime types
    $csvMimes = array(
        'text/x-comma-separated-values', 
        'text/comma-separated-values', 
        'application/octet-stream', 
        'application/vnd.ms-excel', 
        'application/x-csv', 
        'text/x-csv', 
        'text/csv', 
        'application/csv', 
        'application/excel', 
        'application/vnd.msexcel', 
        'text/plain'
    );

    // Validate whether the selected file is a CSV file
    if (!empty($_FILES['file']['name']) && in_array($_FILES['file']['type'], $csvMimes)) {

        // If the file is uploaded
        if (is_uploaded_file($_FILES['file']['tmp_name'])) {

            // Open uploaded CSV file with read-only mode
            $csvFile = fopen($_FILES['file']['tmp_name'], 'r');

            // Skip the first line
            fgetcsv($csvFile);

            // Parse data from CSV file line by line
            while (($line = fgetcsv($csvFile)) !== FALSE) {
                // Get row data from CSV columns
                $report_title = $line[1];
                $url_keyword = $line[2];
                $category_id = $line[3];
                $published_date = $line[4];
                $highlights = $line[5];
                $market_definition = $line[6];
                $in_scope = $line[7];
                $key_player = $line[8];
                $meta_title = $line[9];
                $meta_description = $line[10];
                $meta_keyword = $line[11];
                $isBulk = 1;

                // Prepare data for database insertion
                $insert_data = array();
                $insert_data['CatId'] = mysqli_real_escape_string($conn, $category_id);
                $insert_data['isBulk'] = mysqli_real_escape_string($conn, $isBulk);
                $insert_data['reportSubject'] = mysqli_real_escape_string($conn, $report_title);
                $insert_data['highlights'] = mysqli_real_escape_string($conn, $highlights);
                $insert_data['marketDefination'] = mysqli_real_escape_string($conn, $market_definition);
                $insert_data['inScopeOutScope'] = mysqli_real_escape_string($conn, $in_scope);
                $insert_data['keyPlayer'] = mysqli_real_escape_string($conn, $key_player);
                $insert_data['reportDate'] = mysqli_real_escape_string($conn, $published_date);
                $insert_data['meta_title'] = mysqli_real_escape_string($conn, $meta_title);
                $insert_data['meta_description'] = mysqli_real_escape_string($conn, $meta_description);
                $insert_data['meta_keywords'] = mysqli_real_escape_string($conn, $meta_keyword);
                $insert_data['slug'] = mysqli_real_escape_string($conn, strtolower(str_replace(" ", "-", $url_keyword)));
                $insert_data['status'] = "Active";
                $insert_data['created_at'] = date("Y-m-d h:i:s");
                $insert_data['updated_at'] = date("Y-m-d h:i:s");
                $insert_data['admin_id'] = "1";

                // Insert data into the database
                $obj_report->insertReportCopy($insert_data, 0);
                $_SESSION['success'] = "<strong>Done, </strong> Report information has been inserted successfully";
            }

            // Close the opened CSV file
            fclose($csvFile);
            
            // Redirect to the listing page
            header("Location: import-reports");
        } else {
            echo "<script> alert('File upload failed, please try again.'); </script>";
        }
    } else {
        echo "<script> alert('Invalid file type, please upload a valid CSV file.'); </script>";
    }
}

?>

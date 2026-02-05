<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Include your database connection and class files here
    require_once("classes/cls-sample.php");

    if (!isset($_SESSION['ifg_admin'])) {
        header("Location: login.php");
        exit; // Stop further execution
    }

    $obj_sample = new Sample();
    $conn = $obj_sample->getConnectionObj();

    $report_id = $_POST['report_id'];
    $years = '2024, 2025, 2026, 2027, 2028, 2029, 2030, 2031, 2032, 2033, 2034';
    $condition = "`report_id`='" . $report_id . "'";
    $fields = "report_id,segmentTitle,segmentId";
    $report_details2 = $obj_sample->getSegmentSingleDetails($fields, $condition, '', '', 0);
    
    
    $regions = [];
    $counter = 1;
    while (isset($_POST['region_title_' . $counter])) {
        $region_title = $_POST['region_title_' . $counter];
        $regions[$counter] = $region_title;
        $counter++;
       //  print_r($region_title);
    }

    // Now you have the $regions array populated with region titles (NA, EU, Apac, LA, MEA)
  // print_r($region_title); // To see the output in the response (for debugging purposes)

    // Loop through the regions array and process each region
    foreach ($regions as $regionId => $region_title) {
        // You can map the region titles to a region ID (or use them as they are)
        switch ($region_title) {
            case 'NA':
                $regionId = 1;
                break;
            case 'EU':
                $regionId = 2;
                break;
            case 'Apac':
                $regionId = 3;
                break;
            case 'LA':
                $regionId = 4;
                break;
            case 'MEA':
                $regionId = 5;
                break;
            default:
                continue 2; // Skip if no matching region
        }

    $insid = null; // Initialize $insid to avoid "undefined variable" warnings

    foreach ($report_details2 as $repo) {
        $segm_id = $_POST['segmentId_' . $repo['segmentId']];
        $segVal = $_POST['segmentValue_' . $repo['segmentId']];

     
        if (!empty($segVal)) {
            $insert_data1 = [
                'segmentValue' => mysqli_real_escape_string($conn, $segVal),
                'updatedDate' => date("Y-m-d H:i:s"),
            ];

            $condition = "`segmentId`=" . intval($segm_id);
            $insid = $obj_sample->updateSegment($insert_data1, $condition, 0);
        }

       
        $condition = "`segmentId`='" . $repo['segmentId'] . "'";
        $fields = "id,segmentId,subsegmentTitle";
        $report_details3 = $obj_sample->getSubsegmentDetails($fields, $condition, '', '', 0);

        foreach ($report_details3 as $subsegm) {
            $subsegVal = $_POST['subsegmentValue_' . $subsegm['segmentId']];
        
          
            if (!empty($subsegVal)) {
                $insert_data2 = [
                    'subsegmentValue' => mysqli_real_escape_string($conn, $subsegVal),
                    'updatedDate' => date("Y-m-d H:i:s"),
                ];

                $condition2 = "`id`=" . intval($subsegm['id']);
                $insid = $obj_sample->updateSubSegment($insert_data2, $condition2, 0);
            }
        }
       
           foreach ($report_details3 as $subsegm) {
               
                $regionSubsegValKey = 'regionsubsegmentValue_' . $regionId . '_' . $subsegm['segmentId'] . "_" . $subsegm['id'];

                // Check if the key exists in POST and has a non-empty value
                 if (isset($_POST[$regionSubsegValKey]) && !empty($_POST[$regionSubsegValKey])) {
                     $regionSubsegVal = $_POST[$regionSubsegValKey];
                    
         //       if (isset($_POST['regionsubsegmentValue'][$regionId][$subsegm['segmentId']][$subsegm['id']])) {
                    //    $regionSubsegVal = $_POST['regionsubsegmentValue'][$regionId][$subsegm['segmentId']][$subsegm['id']];
   
            
                    // Prepare the data for insertion
                    $insert_data3 = [
                        'regionId' => $regionId,
                        'segmentId' => $subsegm['segmentId'],
                        'subsegmentId' => $subsegm['id'],
                        'reportId' => $report_id,
                        'years' => $years,
                        'subsegmentTitle' => $subsegm['subsegmentTitle'],
                        'regionsegmentvalue' => mysqli_real_escape_string($conn, $regionSubsegVal),
                        'updatedDate' => date("Y-m-d H:i:s"),
                    ];
            
                    // Perform the insertion into the database
                    $insid = $obj_sample->insertRegionSampleSegment($insert_data3, 0);
                }
            }

    }
}
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'updated_id' => $insid]);
} else {
    echo "Data Not Found";
}
?>

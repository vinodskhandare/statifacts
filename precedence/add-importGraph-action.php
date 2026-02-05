<?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Include your database connection and class files here
    require_once("classes/cls-sample.php");

    if (!isset($_SESSION['ifg_admin'])) {
        header("Location: login.php");
        // Ensure the script stops execution if the user is not authenticated.
    }

    $obj_sample = new Sample();
    $conn = $obj_sample->getConnectionObj();

    $rep_code = substr(str_shuffle("0123456789abcdefghijklmnopqrstvwxyzABCDEFGHIJKLMNOPQRSTVWXYZ"), 0, 10);
    
    $report_id = $_POST['reprtid'];
    
    // if(!isset($_POST['sample_id']) && empty($_POST['sample_id'])){

    $report_id = $_POST['reprtid'];
    $insert_data1['reportCode'] = mysqli_real_escape_string($conn, $rep_code);
    $insert_data1['reportId'] = mysqli_real_escape_string($conn, $report_id);
    $insert_data1['years'] = mysqli_real_escape_string($conn, $_POST['years']);
    $insert_data1['regional'] = mysqli_real_escape_string($conn, $_POST['regional']);
    $insert_data1['user_id'] = mysqli_real_escape_string($conn, $_POST['user_id']);
    $insert_data1['by_region'] = mysqli_real_escape_string($conn, $_POST['by_region']);
    $insert_data1['initialValue'] = mysqli_real_escape_string($conn, str_replace(",","",$_POST['initialValue']));
    $insert_data1['cagr'] = mysqli_real_escape_string($conn, $_POST['cagr']);
    $insert_data1['status'] = "Active";
    $insert_data1['createdDate'] = date("Y-m-d h:i:s");
    $insert_data1['updatedDate'] = date("Y-m-d h:i:s");

    $insid = $obj_sample->insertSampleTitle($insert_data1, 0);
    
    // }else{
    //     $insid = $_POST['sample_id'];
    // }
    
    // Process segment names
    if(isset($_POST["segment_name"]) && !empty($_POST["segment_name"])){
    $segmentNames = $_POST["segment_name"];
    $i = 0;
    foreach ($segmentNames as $segmentId => $segmentName) {
        
        $segmentDesc = $_POST["segment_desc"][$segmentId];
        $graphTitle = $_POST["graphTitle"][$segmentId];
        
        $rep_code = substr(str_shuffle("0123456789abcdefghijklmnopqrstvwxyzABCDEFGHIJKLMNOPQRSTVWXYZ"), 0, 10);
        
        $escapedSegmentName = mysqli_real_escape_string($conn, $segmentName);
        $escapedSegmentDesc = mysqli_real_escape_string($conn, $segmentDesc);

        // Insert segment into the 'segments' table
        $insert_data2['sampleId'] = mysqli_real_escape_string($conn, $insid);
        $insert_data2['segmentTitle'] = $escapedSegmentName;
        $insert_data2['segmentDescription'] = $escapedSegmentDesc;
        $insert_data2['graphTitle'] = $graphTitle;
        $insert_data2['report_id'] = $report_id;
        $insert_data2['years'] = mysqli_real_escape_string($conn, $_POST['years']);;
        $insert_data2['reportCode'] = $rep_code;
        $insert_data2['createdDate'] = date("Y-m-d h:i:s");
        $insert_data2['updatedDate'] = date("Y-m-d h:i:s");
        $segmentId = $obj_sample->insertSampleSegment($insert_data2, 0);
        
        if (isset($_POST["subsegment_name"][$i])) {
                $subsegmentNames = $_POST["subsegment_name"][$i];
                $j = 0;

                foreach ($subsegmentNames as $subsegmentName) {
                    $escapedSubSegmentName = mysqli_real_escape_string($conn, $subsegmentName);
                    $rep_code = substr(str_shuffle("0123456789abcdefghijklmnopqrstvwxyzABCDEFGHIJKLMNOPQRSTVWXYZ"), 0, 10);

                    // Insert subsegment into the 'subsegments' table
                    $insert_data3['sampleId'] = mysqli_real_escape_string($conn, $insid);
                    $insert_data3['reportCode'] = $rep_code;
                    $insert_data3['report_id'] = $report_id;
                    $insert_data3['segmentId'] = mysqli_real_escape_string($conn, $segmentId);
                    $insert_data3['subsegmentTitle'] = mysqli_real_escape_string($conn, $escapedSubSegmentName);
                    $insert_data3['createdDate'] = date("Y-m-d h:i:s");
                    $insert_data3['updatedDate'] = date("Y-m-d h:i:s");
                    $res = $obj_sample->insertSubsegment($insert_data3, 0);

                    $j++;
                }
            }
            $i++;
        }
    }
        header('Content-Type: application/json');
        echo json_encode($insid);
    //header('Content-Type: application/json');
    //echo json_encode(['message' => 'Data received and inserted successfully']);
}else{
    echo "Data Not Found";
}
?>
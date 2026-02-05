<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once("classes/cls-sample.php");

    if (!isset($_SESSION['ifg_admin'])) {
        header("Location: login.php");
        exit;
    }

    $obj_sample = new Sample();
    $conn = $obj_sample->getConnectionObj();

    $report_id = $_POST['report_id'];
    $condition = "`report_id`='" . $report_id . "'";
    $fields = "report_id,segmentTitle,segmentId";
    $report_details2 = $obj_sample->getSegmentSingleDetails($fields, $condition, '', '', 0);

    $insid = null;

    foreach ($report_details2 as $repo) {
        // Handle Global Segment Values
        // $segm_id = $_POST['segmentId_' . $repo['segmentId']];
        // $segVal = $_POST['segmentValue_' . $repo['segmentId']];

        // if (!empty($segVal)) {
        //     $insert_data1 = [
        //         'segmentValue' => mysqli_real_escape_string($conn, $segVal),
        //         'updatedDate' => date("Y-m-d H:i:s"),
        //     ];

        //     $condition = "`segmentId`=" . intval($segm_id);
        //     $insid = $obj_sample->updateSegment($insert_data1, $condition, 0);
        // }

        // Handle Segmental Subsegment Values
        $condition = "`segmentId`='" . $repo['segmentId'] . "'";
        $fields = "id,segmentId,subsegmentTitle";
        $report_details3 = $obj_sample->getSubsegmentDetails($fields, $condition, '', '', 0);
        

              foreach ($report_details3 as $subsegm) {
                $subsegVal = $_POST['revenue_value_' . $subsegm['segmentId'] . '_' . $subsegm['id']];
                $revenueTrendVal = $_POST['revenue_trend_' . $subsegm['segmentId'] . '_' . $subsegm['id']];
                $radioVal = $_POST['radio_unit'];
            
                if (!empty($subsegVal)) {
                    $insert_data2 = [
                        'revenue_value' => mysqli_real_escape_string($conn, $subsegVal),
                        'revenue_trend' => mysqli_real_escape_string($conn, $revenueTrendVal),
                        'radio_value'   => mysqli_real_escape_string($conn, $radioVal),
                        'updatedDate'   => date("Y-m-d H:i:s"),
                    ];
            
                    $condition2 = "`id`=" . intval($subsegm['id']);
                    $insid = $obj_sample->updateSubSegment($insert_data2, $condition2, 0);
                }
            }


        // 🛑 REMOVE or COMMENT OUT this section to disable regional data insertion
        /*
        foreach ($report_details3 as $subsegm) {
            $regionSubsegValKey = 'regionsubsegmentValue_' . $regionId . '_' . $subsegm['segmentId'] . "_" . $subsegm['id'];

            if (isset($_POST[$regionSubsegValKey]) && !empty($_POST[$regionSubsegValKey])) {
                $regionSubsegVal = $_POST[$regionSubsegValKey];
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
                $insid = $obj_sample->insertRegionSampleSegment($insert_data3, 0);
            }
        }
        */
    }
    
//comapnies Title
// $company_titles = $_POST['company_title'] ?? [];

// $report_id = $_POST['report_id'];
// $condition_companies = "`report_id`='" . $report_id . "'";
// $fields_companies = "report_id";
// $companies = $obj_sample->getCompanies($fields_companies, $condition_companies, '', '', 0);
    

// if($companies){
    
// }else{
    
//     $companies = [];
//     foreach ($company_titles as $index => $title) {
     
//         if (!empty($title)) {
//             $insert_data = [
//                 'report_id' => mysqli_real_escape_string($conn, $report_id),
//                 'company_title' => mysqli_real_escape_string($conn, $title)
//             ];
    
//             $obj_sample->insertCompanies($insert_data, 0);
//         }
//     }
// }


$company_ids = $_POST['company_id'] ?? [];
$company_titles = $_POST['company_title'] ?? [];

foreach ($company_titles as $index => $title) {
    $id = $company_ids[$index] ?? null;

    if (!empty($title)) {
        $safe_title = mysqli_real_escape_string($conn, $title);
        $safe_report_id = mysqli_real_escape_string($conn, $report_id);

        if ($id) {
            // Existing company, update it
            $safe_id = mysqli_real_escape_string($conn, $id);
            $update_data1 = [
                'company_title' => $safe_title
            ];
            $condition = "id = '$safe_id' AND report_id = '$safe_report_id'";
            $obj_sample->updateCompanies($update_data1, $condition);
        } else {
            // New company, insert it
            $insert_data4 = [
                'report_id' => $safe_report_id,
                'company_title' => $safe_title
            ];
            $obj_sample->insertCompanies($insert_data4, 0);
        }
    }
}

$removedCompanyIds = $_POST['removed_company_ids'] ?? '';

if (!empty($removedCompanyIds)) {
    $idsArray = explode(',', $removedCompanyIds);
    foreach ($idsArray as $id) {
        $safeId = mysqli_real_escape_string($conn, $id);
        // Delete by ID
        $deleteCondition = "`id` = '$safeId'";
        $obj_sample->deleteCompany($deleteCondition, 0); // You should have this function
    }
}

// revenue Description , title
$revenueDesc = $_POST['revenue_note'] ?? '';
$revenueTrendDesc = $_POST['revenue_trend_note'] ?? '';
$revenueTitle = $_POST['revenue_title'] ?? '';
$revenueTrendTitle = $_POST['revenue_trend_title'] ?? '';
// $tabletitle = $_POST['table_title'] ?? '';
$tabletitle = $_POST['revenue_title'] ?? '';
$companytitle = $_POST['pie_title'] ?? '';


$report_id = $_POST['report_id'];
$condition_revenue = "`report_id`='" . $report_id . "'";
$fields_revenue = "report_id";
$revenue_detail = $obj_sample->getRevenueDesc($fields_revenue, $condition_revenue, '', '', 0);
$revenue_detail =end($revenue_detail);

if($revenue_detail){
    
    $update_data1['revenue_description'] = mysqli_real_escape_string($conn, $revenueDesc);
    $update_data1['revenue_trend_description'] = mysqli_real_escape_string($conn, $revenueTrendDesc);
    $update_data1['revenue_title'] = mysqli_real_escape_string($conn, $revenueTitle);
    $update_data1['revenue_trend_title'] = mysqli_real_escape_string($conn, $revenueTrendTitle);
    $update_data1['table_title'] = mysqli_real_escape_string($conn, $tabletitle);
    $update_data1['company_title'] = mysqli_real_escape_string($conn, $companytitle);
    $condition3 = "`report_id`=" . $report_id;
    $obj_sample->updateRevenueDesc($update_data1, $condition3, 0);
        
}else{
    
    $insert_data1['report_id'] = mysqli_real_escape_string($conn, $report_id);
    $insert_data1['segment_id'] = mysqli_real_escape_string($conn, $report_details2[0]['segmentId']);
    $insert_data1['revenue_description'] = mysqli_real_escape_string($conn, $revenueDesc);
    $insert_data1['revenue_trend_description'] = mysqli_real_escape_string($conn, $revenueTrendDesc);
    $insert_data1['revenue_title'] = mysqli_real_escape_string($conn, $revenueTitle);
    $insert_data1['revenue_trend_title'] = mysqli_real_escape_string($conn, $revenueTrendTitle);
    $insert_data1['table_title'] = mysqli_real_escape_string($conn, $tabletitle);
    $insert_data1['company_title'] = mysqli_real_escape_string($conn, $companytitle);
    $insert_data1['created_date'] = date("Y-m-d H:i:s"); // Use 24-hour format for consistency
    $obj_sample->insertRevenueDesc($insert_data1, 0);
}

header('Content-Type: application/json');
echo json_encode(['status' => 'success', 'updated_id' => $insid]);

}else {
    echo "Data Not Found";
}


?>

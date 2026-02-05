<?php
require_once("classes/cls-report.php");
require_once("classes/cls-admin.php");
require_once("classes/cls-category.php");

$obj_report = new Report();
$obj_admin = new Admin();
$obj_category = new Category();

$orderbyfreshleads = "`report_id` ASC"; 
$fields = "`predr_reports`.reportDate, `predr_reports`.report_id, `predr_reports`.reportSubject, `predr_reports`.slug, `predr_reports`.meta_keywords, `predr_reports`.CatId, `predr_reports`.admin_id"; 
$condition = "`predr_reports`.reportDate > '2025-04-24'";
$report_details = $obj_report->getReportDetails($fields, $condition, $orderbyfreshleads, '', 0);

if (isset($report_details) && !empty($report_details)) {
    $delimiter = ",";
    $filename = "Reports-" . time() . ".csv";
    $f = fopen('php://memory', 'w');

    // Define header
    $header = array('Report ID','Published Date', 'Report Title', 'Full URL','Keywords', 'Category Name','Admin Name');
    fputcsv($f, $header, $delimiter);

    // Enrich and write each row
    foreach ($report_details as $report_detail) {

        // Add full URL
        $report_detail['full_url'] = "https://www.statifacts.com/outlook/" . $report_detail['slug'];

        // Get category name
        $catid = $report_detail['CatId'];
        $cat_condition = "`predr_category`.`catId` = '" . $catid . "'";
        $category_details = $obj_category->getCategoryDetails("catName", $cat_condition, '', '', '', 0);
        $report_detail['catName'] = !empty($category_details) ? $category_details[0]['catName'] : '';

        // Get admin first name
        $admin_condition = "`predr_backusers`.`admin_id` = '" . $report_detail['admin_id'] . "'";
        $user_details = $obj_admin->getAdminDetails('*', $admin_condition, '', '', '', 0);
        $report_detail['admin_name'] = !empty($user_details) ? end($user_details)['f_name'] : '';

        // Prepare and write row
        $row = array(
            $report_detail['report_id'],
            $report_detail['reportDate'],
            $report_detail['reportSubject'],
            $report_detail['full_url'],
            $report_detail['meta_keywords'],
            $report_detail['catName'],
            $report_detail['admin_name']
        );

        fputcsv($f, $row, $delimiter);
    }

    // Output the CSV
    fseek($f, 0);
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '";');
    fpassthru($f);
}
?>

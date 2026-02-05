<?php
require_once("classes/cls-report.php");
require_once("classes/cls-admin.php");
require_once("classes/cls-category.php");

$obj_report = new Report();
$obj_admin = new Admin();
$obj_category = new Category();

$orderbyfreshleads = "`reportDate` ASC"; 
$fields = "`predr_reports`.reportDate, `predr_reports`.report_id, `predr_reports`.reportSubject, `predr_reports`.slug, `predr_reports`.CatId, `predr_reports`.marketDefination, `predr_reports`.meta_keywords"; 
$condition = "";
$report_details = $obj_report->getReportDetails($fields, $condition, $orderbyfreshleads, '', 0);

// Word count function
function word_count_like_word($text) {
    $text = html_entity_decode(strip_tags($text));
    $text = preg_replace('/\s+/', ' ', $text);
    preg_match_all('/\b[\p{L}\p{N}]+(?:[-\'’][\p{L}\p{N}]+)*\b/u', $text, $matches);
    return count($matches[0]);
}

if (isset($report_details) && !empty($report_details)) {
    $filtered_reports = [];

    // Filter reports with word count < 1500
    foreach ($report_details as $report_detail) {
        $word_count = word_count_like_word($report_detail['marketDefination']);
      //  if ($word_count < 1500) {
            $report_detail['word_count'] = $word_count;
            $filtered_reports[] = $report_detail;
       // }
    }

    // Sort filtered reports by word count ascending
    // usort($filtered_reports, function ($a, $b) {
    //     return $a['word_count'] - $b['word_count'];
    // });

    // Generate CSV
    $delimiter = ",";
    $filename = "Reports-16-09-2025" . time() . ".csv";
    $f = fopen('php://memory', 'w');

    // Define CSV header
    //$header = array('Report ID', 'Published Date', 'Report Title', 'Full URL', 'Category Name', 'Market Definition Word Count');
        $header = array( 'Published Date','Report ID', 'Report Title', 'Full URL', 'Meta Keywords');

    fputcsv($f, $header, $delimiter);

    foreach ($filtered_reports as $report_detail) {
        // Full URL
        $report_detail['full_url'] = "https://www.statifacts.com/outlook/" . $report_detail['slug'];

        // Category Name
        $catid = $report_detail['CatId'];
        $cat_condition = "`predr_category`.`catId` = '" . $catid . "'";
        $category_details = $obj_category->getCategoryDetails("catName", $cat_condition, '', '', '', 0);
        $report_detail['catName'] = !empty($category_details) ? $category_details[0]['catName'] : '';

        // CSV Row
        $row = array(
           
            $report_detail['reportDate'],
             $report_detail['report_id'],
            $report_detail['reportSubject'],
            $report_detail['full_url'],
             $report_detail['meta_keywords'],
            //$report_detail['catName'],
            //$report_detail['word_count']
        );

        fputcsv($f, $row, $delimiter);
    }

    // Output CSV
    fseek($f, 0);
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '";');
    fpassthru($f);
}
?>

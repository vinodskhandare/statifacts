<?php
require_once("precedence/classes/cls-report.php");
require_once("precedence/classes/cls-category.php");

$obj_report = new Report();
$obj_category = new Category();

// Initialize variables
$fields_report = "`report_id`,`reportSubject`,`reportSubject`,`meta_title`,`meta_description`,`slug`,`reportDate`,`price`";
$limit = isset($_POST['limit']) ? (int)$_POST['limit'] : 10; // Get the limit (default is 15)
$start = isset($_POST['start']) ? (int)$_POST['start'] : 0;
$shortcode = isset($_POST['shortcode']) ? $_POST['shortcode'] : '';

$condition_report = "`predr_reports`.`status`='Active'";

// If category shortcode is provided
if ($shortcode != '') {
    $condition_category_wise = "`predr_category`.`slug`='" . $shortcode . "'";
    $category_wises = $obj_category->getCategoryDetails($fields_category, $condition_category_wise, '', '', 0);
    $category_wise = end($category_wises);

    $condition_report .= " AND CatId='" . $category_wise['catId'] . "'";
}

$orderby_report = "`predr_reports`.`reportDate` DESC";
$report_details = $obj_report->getReportDetails($fields_report, $condition_report, $orderby_report, "$start, $limit", 0);

// Return the data as JSON
echo json_encode($report_details);
exit();

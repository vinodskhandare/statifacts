<?php
require_once("precedence/classes/cls-chart.php");
$obj_chart = new Chart();

$offset = isset($_POST['offset']) ? intval($_POST['offset']) : 0;
$limit = isset($_POST['limit']) ? intval($_POST['limit']) : 9;

$fields_report = "id, title, view_desc, pub_date, slug, metadesc";
$condition_report = "`predr_charts`.`status`='Active'";
$orderby_report = "`predr_charts`.`pub_date` DESC";

$charts = $obj_chart->getChartDetailslimit($fields_report, $condition_report, $orderby_report, $limit, $offset, 0);

$response = [];

if (!empty($charts)) {
    foreach ($charts as $chart) {
        $first_image_url = '';
        if (preg_match('/<img[^>]+src="([^">]+)"/i', $chart['view_desc'], $match)) {
            $first_image_url = $match[1];
        } else {
            $first_image_url = SITEPATH . 'images/report1.webp';
        }

        $response[] = [
            'title' => $chart['title'],
            'slug' => $chart['slug'],
            'image' => $first_image_url,
            'metadesc' => $chart['metadesc']
        ];
    }
}

echo json_encode($response);
?>

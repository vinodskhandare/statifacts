<?php
require_once("precedence/classes/cls-chart.php");
$obj_chart = new Chart();

// Initialize variables
$fields_chart = "id, title, view_desc, pub_date, slug, metadesc";
$limit = isset($_POST['limit']) ? (int)$_POST['limit'] : 12; // Default is 12 charts
$start = isset($_POST['start']) ? (int)$_POST['start'] : 0;

$condition_chart = "`predr_charts`.`status`='Active'";
$orderby_chart = "`predr_charts`.`pub_date` DESC";

// Fetch chart details
$chart_details = $obj_chart->getChartDetails($fields_chart, $condition_chart, $orderby_chart, "$start, $limit", 0);

// Prepare the data to be sent as JSON
$response = [];
if (!empty($chart_details)) {
    foreach ($chart_details as $chart) {
        // Extract the first image URL from $chart['view_desc']
        $first_image_url = '';
        if (preg_match('/<img[^>]+src="([^">]+)"/i', $chart['view_desc'], $match)) {
            $first_image_url = $match[1]; // Get the first image URL from the match
        } else {
            $first_image_url = SITEPATH . 'images/report1.webp'; // Fallback image if no image found in view_desc
        }

        $response[] = [
            'id' => $chart['id'],
            'title' => $chart['title'],
            'metadesc' => $chart['metadesc'],
            'slug' => $chart['slug'],
            'image_url' => $first_image_url
        ];
    }
}

// Return the JSON response
echo json_encode($response);
exit();

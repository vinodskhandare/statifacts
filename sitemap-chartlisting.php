<?php 
require_once("precedence/classes/cls-chart.php");
$obj_chart = new Chart();


$fields_report="id,title,view_desc,pub_date,slug,metadesc,status,ModifiedDate";
$condition_report="`predr_charts`.`status`='Active'";
$orderby_report="`predr_charts`.`pub_date` DESC";
$report_details=$obj_chart->getChartDetails($fields_report,$condition_report,$orderby_report,'',0);

//print_r($report_details);
$base_url = "<?php echo SITEPATH; ?>php-sitemap/";

header("Content-Type: application/xml; charset=utf-8");

echo '<?xml version="1.0" encoding="UTF-8"?>'.PHP_EOL; 

echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">' . PHP_EOL;

foreach($report_details as $report_detailss)
{
   
    $modifiedDate = date('Y-m-d\TH:i:sP', strtotime($report_detailss['ModifiedDate'])); // Format as ISO 8601
 echo '<url>' . PHP_EOL;
 echo '<loc>'.SITEPATH .'chart-detail/'. $report_detailss['slug'] .'</loc>' . PHP_EOL;
 echo '<lastmod>' . $modifiedDate . '</lastmod>';
 echo '<changefreq>daily</changefreq>' . PHP_EOL;
 echo '</url>' . PHP_EOL;
}

echo '</urlset>' . PHP_EOL;

?>
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once("classes/cls-report.php");
require_once("classes/cls-leads.php");

$obj_lead = new Lead();
$obj_report = new Report();

$condition="(`predr_formdetails`.`status`='Active')";
$condition.=" and (`predr_formdetails`.`transaction_id`='".$_GET["transaction_id"]."')";
$fields = "*";
$lead_details = $obj_lead->getLeadDetails($fields, $condition, '', '', 0);
$lead_details = end($lead_details);

$id = $lead_details['id'];
$price = $lead_details['price'];
$companyName = $lead_details['company'];

$fields_report="*";
$condition_report="`predr_reports`.`report_id`='".$_GET["report_id"]."'";
$report_detail_specifics=$obj_report->getReportDetails($fields_report,$condition_report,'','',0);
$report_detail_specific=end($report_detail_specifics);

$product_title = $report_detail_specific['reportSubject'];
            
if (strpos($product_title, 'Market') !== false) {
    
    $prod_title = strstr($product_title, 'Market', true);
    $prod_title = substr_replace($prod_title, " Market", -1);
}
else
{
    $prod_title = str_replace("-", " ", $report_detail_specific['reportSubject']);
    $prod_title = ucwords($prod_title);
} 
// Word library
require_once("phpword_autoload.php");
include('../../vendor/autoload.php');
require_once("../../vendor/PhpOffice/PhpWord/Autoloader.php");

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

    ob_start();
    include('invoice-postword.php');
    $html = ob_get_clean();

try {
    $phpWord = new PhpWord();
    $section = $phpWord->addSection();
    \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html);

    $fileName = "Invoice - " . $id . ".docx";

    header("Content-Description: File Transfer");
    header('Content-Disposition: attachment; filename="' . $fileName . '"');
    header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');

    $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
    $objWriter->save("php://output");
} catch (Exception $e) {
    echo "Word Error: " . $e->getMessage();
}
?>

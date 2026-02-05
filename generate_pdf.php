<?php
require_once("precedence/classes/cls-report.php");
require_once("precedence/classes/cls-leads.php");

$obj_lead = new Lead();
$obj_report = new Report();

$condition="(`predr_formdetails`.`status`='Active')";
$transaction_id= $_GET["transaction_id"];

$id = $_GET["id"];

if(isset($transaction_id) && !empty($transaction_id)){ 
    $condition.=" and (`predr_formdetails`.`transaction_id`='".$_GET["transaction_id"]."')";
}else{
     $condition.=" and (`predr_formdetails`.`id`='".$_GET["id"]."')";
}
    
$fields = "*";
$lead_details = $obj_lead->getLeadDetails($fields, $condition, '', '', 0);
$lead_details = end($lead_details);

$price = $lead_details['price'];
$id = $lead_details['id'];

$companyName = $lead_details['company'] ?? $lead_details['firstname'] ;

$fields_report="*";
$condition_report="`predr_reports`.`report_id`='".$_GET["report_id"]."'";
$report_detail_specifics=$obj_report->getReportDetails($fields_report,$condition_report,'','',0);
$report_detail_specific=end($report_detail_specifics);

$product_title = $report_detail_specific['reportSubject'];
            
$lead_report_name = $lead_details['report_name'];

$prod_title = '';
            
if (!empty($product_title) && strpos($product_title, 'Market') !== false) {
    $prod_title = strstr($product_title, 'Market', true); // text before "Market"
    $prod_title = rtrim($prod_title) . " Market";
}

else if (!empty($product_title)) {
    $prod_title = str_replace("-", " ", $product_title);
    $prod_title = ucwords($prod_title);
}

if (empty($prod_title)) {
    $prod_title = $lead_report_name;
}

function numToWordsRec($price) {
    $words = array(
        0 => '', 1 => 'one', 2 => 'two',
        3 => 'three', 4 => 'four', 5 => 'five',
        6 => 'six', 7 => 'seven', 8 => 'eight',
        9 => 'nine', 10 => 'ten', 11 => 'eleven',
        12 => 'twelve', 13 => 'thirteen', 
        14 => 'fourteen', 15 => 'fifteen',
        16 => 'sixteen', 17 => 'seventeen', 18 => 'eighteen',
        19 => 'nineteen', 20 => 'twenty', 30 => 'thirty',
        40 => 'forty', 50 => 'fifty', 60 => 'sixty',
        70 => 'seventy', 80 => 'eighty',
        90 => 'ninety'
    );

    if ($price < 20) {
        return $words[$price];
    }

    if ($price < 100) {
        return $words[10 * floor($price / 10)] .' ' . $words[$price % 10];
    }

    if ($price < 1000) {
        return $words[floor($price / 100)] . ' hundred ' . numToWordsRec($price % 100);
    }

    if ($price < 1000000) {
        return numToWordsRec(floor($price / 1000)) .' thousand ' . numToWordsRec($price % 1000);
    }

    return numToWordsRec(floor($price / 1000000)) .' million ' . numToWordsRec($price % 1000000);
}

include('../vendor/autoload.php');
use Mpdf\Mpdf as MpdfAlias;
// Include the HTML content from invoice2.php
sleep(2);
ob_start();
include('precedence/invoice_paid2.php');
$html = ob_get_clean();

try {
    $mpdf = new MpdfAlias([
        'mode' => 'utf-8',
        'format' => 'A4',
        'margin_left' => 5,
        'margin_right' => 5,
        'margin_top' => 5,
        'margin_bottom' => 5,
    ]);


  $fileName = "Invoice - ".$companyName;
  $runHTML =  $mpdf->WriteHTML($html);
  $runPDF =  $mpdf->Output(''.$fileName.'.pdf', 'D');
  
} catch (Exception $e) {
    echo "An error occurred: " . $e->getMessage();
}
?>
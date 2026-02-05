<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once("classes/cls-report.php");
require_once("classes/cls-leads.php");

// PDF library
require_once("phpword_autoload.php");
include('../../vendor/autoload.php');

// Word library
require_once("../../vendor/PhpOffice/PhpWord/Autoloader.php"); // Adjust this if needed

use Mpdf\Mpdf as MpdfAlias;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

$obj_lead = new Lead();
$obj_report = new Report();

// Fetch parameters
$payid = $_GET['payid'] ?? '';
$type = $_GET['type'] ?? 'pdf';

// Get data
$condition="`predr_preInvoice`.`payid`='$payid'";
$report_detail = $obj_lead->getInvoiceDetails("*", $condition, '', '', 0);
$report_detail = end($report_detail);
$client = $report_detail['cname'];
$companyName = $report_detail['company'] ?? $client;
$product_title = $report_detail['reportSubject'] ?? 'Market Report';

// Include HTML


if ($type === 'pdf') {
    ob_start();
    include('preinvoice-pdf.php');
    $html = ob_get_clean();
    // ========== PDF EXPORT ==========
    try {
        $mpdf = new MpdfAlias([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_left' => 5,
            'margin_right' => 5,
            'margin_top' => 5,
            'margin_bottom' => 5,
        ]);
        $mpdf->WriteHTML($html);
        $mpdf->Output("Invoice - ".ucwords($companyName).".pdf", 'D');
    } catch (Exception $e) {
        echo "PDF Error: " . $e->getMessage();
    }

} elseif ($type === 'word') {
    ob_start();
    include('preinvoice-word.php');
    $html = ob_get_clean();
    // ========== WORD EXPORT ==========
    try {
        $phpWord = new PhpWord();

        $section = $phpWord->addSection();
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html);

        $fileName = "Invoice - ".ucwords($companyName).".docx";

        header("Content-Description: File Transfer");
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');

        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save("php://output");
    } catch (Exception $e) {
        echo "Word Error: " . $e->getMessage();
    }

} else {
    echo "Invalid export type.";
}
?>

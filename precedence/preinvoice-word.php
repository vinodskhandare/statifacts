<?php
session_start();
require_once("classes/cls-leads.php");

$obj_lead = new Lead();

if (!isset($_SESSION['ifg_admin']) || $_SESSION['ifg_admin']['role'] != "superadmin") {
    header("Location:login.php");
    exit;
}

$payid = $_GET["payid"] ?? '';

$fields = "*";
$condition = "`predr_preInvoice`.`payid` = '" . $payid . "'";
$category_details = $obj_lead->getInvoiceDetails($fields, $condition, '', '', '', 0);
$category_details = end($category_details);

// Safe fallback values
$cname = ucwords($category_details['cname'] ?? '');
$company = $category_details['company'] ?? '';
$address = $category_details['address'] ?? '';
$invoicenum = $category_details['invoicenum'] ?? '0000';
$rcode = $category_details['rcode'] ?? '';
$dateInvoice = isset($category_details['dateInvoice']) ? date("d/m/Y", strtotime($category_details['dateInvoice'])) : '';
$phone_no = $category_details['phone_no'] ?? '';
$email = $category_details['email'] ?? '';
$rname = $category_details['rname'] ?? '';
$ltype = $category_details['ltype'] ?? '';
$amount = $category_details['amount'] ?? '0.00';
$currency = $category_details['currency'] ?? '';
$invoice_no = "NOA/2526/" . $payid;


function numToWordsRec($amount) {
    $words = array(
        0 => '',1 => 'one', 2 => 'two',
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

    if ($amount < 20) {
        return $words[$amount];
    }

    if ($amount < 100) {
        return $words[10 * floor($amount / 10)] .' ' . $words[$amount % 10];
    }

    if ($amount < 1000) {
        return $words[floor($amount / 100)] . ' hundred ' . numToWordsRec($amount % 100);
    }

    if ($amount < 1000000) {
        return numToWordsRec(floor($amount / 1000)) .' thousand ' . numToWordsRec($amount % 1000);
    }

    return numToWordsRec(floor($amount / 1000000)) .' million ' . numToWordsRec($amount % 1000000);
}

$amountWords = 'USD ' . ucwords(numToWordsRec($amount)) ;

$html = <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body style="font-family: Arial, sans-serif; margin: 0; padding: 0;">
    <table style="width: 100%; line-height: 1.2rem; border-collapse: collapse;background-color: #dbebf8;">
        <tr>
            <td colspan="6" style="font-size:14px; text-align: left; vertical-align: top; line-height: 1.2rem; padding: 12px 6px;">
                <h1 style=" font-size: 24px; color: #00457f; margin: 0;">Statifacts</h1>
                <p style="margin: 4px 0;"><strong>India Office:</strong> 707, Nandan Probiz, Baner,</p>
                <p style="margin: 4px 0;">Pune (MH) – 411045, India</p>
                <p style="margin: 4px 0;"><strong>Email:</strong> sales@statifacts.com</p>
            </td>
            <td colspan="6" style="font-size:14px; text-align: right; padding: 6px;">
                <img src="https://www.novaoneadvisor.com/images/NOVA_logo.png" alt="Logo" style="width: 12rem;"><br>
                <h1 style="margin: 6px 0 0; color: #00457f; font-size: 24px;">Invoice</h1>
            </td>
        </tr>
    </table>

    <table style="margin-top: 10px;">
        <tr>
            <td style="background-color: #2375b8; padding: 4px;">
                <h2 style="margin: 0; color: white; font-size: 16px;">BILL TO:</h2>
            </td>
        </tr>
    </table>

    <table style="margin-top: 10px; width: 100%; line-height: 1.2rem;">
        <tr>
            <td colspan="6" style="font-size:13px;">
                <strong style="font-weight:600;font-size:15px;">{$cname}</strong><br>
                {$company}<br>
                {$address}<br>
                <strong>Contact No:</strong> {$phone_no}<br>
                <strong>Email:</strong> {$email}
            </td>
            <td colspan="6" style="font-size:13px;">
                <span><strong>Invoice No:</strong> {$invoice_no}</span><br>
                <span><strong>Date of Invoice:</strong> {$dateInvoice}</span><br>
                <span><strong>Payment Terms:</strong> Pre-Payment</span><br>
            </td>
        </tr>
    </table>

    <table style="width:100%; border-collapse: collapse; font-family: Arial, sans-serif; font-size: 13px; margin-top: 10px;">
        <thead>
            <tr style="background:#2375b8; color:#fff;">
                <th style="padding: 4px;">No.</th>
                <th style="padding: 4px;">Report Name</th>
                <th style="padding: 4px;">Qty</th>
                <th style="padding: 4px;">License Type</th>
                <th style="padding: 4px;">Report Price USD</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="border:1px solid #dedcdc; padding: 4px;">1</td>
                <td style="border:1px solid #dedcdc; padding: 4px;">{$rname}</td>
                <td style="border:1px solid #dedcdc; padding: 4px;">1</td>
                <td style="border:1px solid #dedcdc; padding: 4px;">{$ltype}</td>
                <td style="border:1px solid #dedcdc; padding: 4px;">{$currency} {$amount}</td>
            </tr>
            <tr style="background-color: #daeaf8">
                <td colspan="4" style="text-align:left; border:1px solid #dedcdc; padding: 4px;"><strong>Total</strong></td>
                <td style="border:1px solid #dedcdc; padding: 4px;"><strong>{$currency} {$amount}</strong></td>
            </tr>
            <tr>
                <td colspan="5" style="padding: 6px; border:1px solid #dedcdc;background-color: #2375b8;color: white;"><strong>Amount in Words:</strong> {$amountWords}</td>
            </tr>
        </tbody>
    </table>

    <table style="margin-top: 10px;">
        <tr>
            <td style="background-color: #2375b8; padding: 4px;">
                <h2 style="margin: 0; color: white; font-size: 16px;">Client Info</h2>
            </td>
        </tr>
    </table>

    <table style="margin-top: 10px; line-height: 1.2rem;">
        <tr>
            <td style="font-size:13px;">
                <strong>Client Name:</strong> {$cname} <br>
                <strong>Company Name:</strong> {$company}<br>
                <strong>Client Signature:</strong> <br>
            </td>
        </tr>
    </table>

    <table style="margin-top: 10px;">
        <tr>
            <td style="background-color: #2375b8; padding: 4px;">
                <h2 style="margin: 0; color: white; font-size: 16px;">BANK DETAILS FOR WIRE TRANSFER</h2>
            </td>
        </tr>
    </table>

    <table cellpadding="4" cellspacing="0" style="border-collapse: collapse; width: 35%; font-size: 13px;">
        <tr><td><strong>Bank name</strong></td><td>:</td><td>HDFC Bank ID</td></tr>
        <tr><td><strong>Account Number</strong></td><td>:</td><td>50200040775745</td></tr>
        <tr><td><strong>Account name</strong></td><td>:</td><td>Statifacts</td></tr>
        <tr><td><strong>Swift code</strong></td><td>:</td><td>HDFCINBB</td></tr>
        <tr><td><strong>IFSC Code</strong></td><td>:</td><td>HDFC0000447</td></tr>
        <tr><td><strong>Account Branch</strong></td><td>:</td><td>HDFC Khadki, Pune</td></tr>
    </table>

    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#00457f; color:white; font-size:13px; text-align:center; margin-top:10px; line-height:1.4;">
        <tr><td style="padding: 10px;">
            <h2 style="margin: 0; font-size: 16px;">Thank You for Your Business</h2>
            <p style="margin: 10px 0;">
                <strong>Declaration:</strong> We declare that this invoice shows the actual price of the services described and that all the particulars are true and correct...
            </p>
            <p>
                <strong>USA:</strong> +1 804 441 9344 &nbsp; | &nbsp;
                <strong>IND:</strong> +91 87933 22019 &nbsp; | &nbsp;
                <strong>APAC:</strong> +61 485 981 310 &nbsp; | &nbsp;
                <strong>Europe:</strong> +44 7383 092 044
            </p>
            <table align="center" cellpadding="6" cellspacing="0" style="background-color: white; color: #005baa; font-size: 13px; border: 1px solid #005baa;">
                <tr><td>This is a computer-generated invoice, hence signature not required.</td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
HTML;


// Output headers for Word doc
header("Content-Type: application/vnd.ms-word; charset=utf-8");
header("Content-Disposition: attachment; filename=Invoice_{$invoicenum}.doc");
header("Pragma: no-cache");
header("Expires: 0");

echo $html;
exit;
?>

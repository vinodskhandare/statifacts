<?php
session_start();
require_once("classes/cls-leads.php");

$obj_lead = new Lead();

if (!isset($_SESSION['ifg_admin']) || $_SESSION['ifg_admin']['role'] != "superadmin") {
    header("Location:login.php");
    exit;
}

require_once("classes/cls-report.php");
require_once("classes/cls-leads.php");

$obj_lead = new Lead();
$obj_report = new Report();

$condition="(`predr_formdetails`.`status`='Active')";
$condition.=" and (`predr_formdetails`.`transaction_id`='".$_GET["transaction_id"]."')";
$fields = "*";
$lead_details = $obj_lead->getLeadDetails($fields, $condition, '', '', 0);
$lead_details = end($lead_details);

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

$cname = ucwords($lead_details['firstname'] ?? '');
$company = $lead_details['company'] ?? '';
$address = $lead_details['address'] ?? '';
$displayName = (!empty($company) && ($company) !== 'NA') ? $company : $cname;

$invoicenum = $lead_details['invoiceNo'] ?? '0000';
$rcode = $lead_details['rcode'] ?? '';
$dateInvoice = isset($lead_details['createddate']) ? date("d/m/Y", strtotime($lead_details['createddate'])) : '';
$phone_no = $lead_details['phone'] ?? '';
$email = $lead_details['email'] ?? '';
$product_title = $lead_details['reportSubject'] ?? '';
$payid =$lead_details['id'];
            
if (strpos($product_title, 'Market') !== false) {
    
    $prod_title = strstr($product_title, 'Market', true);
    $prod_title = substr_replace($prod_title, " Market", -1);
}
else
{
    $prod_title = str_replace("-", " ", $lead_details['reportSubject']);
    $prod_title = ucwords($prod_title);
} 
$ltype = $lead_details['ltype'] ?? '';
$amount =number_format($lead_details['price']) ?? '0';
$amountword = $lead_details['price'];
$currency = $lead_details['currency'] ?? '';
$invoice_no = "SF/2526/" . $payid;
$ltype= "Single License";
$transaction_id = $_GET["transaction_id"];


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

$amountWords = 'USD '.ucwords(numToWordsRec($amountword));


$html = <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body style="font-family: Arial, sans-serif; margin: 0; padding: 0;">
     <img src="https://www.statifacts.com/images/statifacts_header.png" alt="Invoice Header" style="width:100%;height: 5rem;">
    <table style="width: 100%;margin-top: 12px;margin-bottom: 8px;">
        <tr>
            <td style="text-align: left;">
            <h1 style="color: #2364b0; font-size: 25px; ">Invoice</h1>
        </td>
        <td style="text-align: right;">
            <img src="https://www.statifacts.com/images/statifacts-logo.svg" alt="Invoice Header" style="width: 20%;">
        </td>
      </tr>
    </table>

     <table style="width: 100%; line-height: 1.2rem; border-collapse: collapse;">
          <tr>
            <td colspan="6" style="font-size:14px; ">
                  <table style="margin-bottom: 5px;margin-left: -4px;">
          <tr>
            <td >
               <h1 style="font-size: 18px;">Statifact</h1>
            </td>
          </tr>
        </table>
               <p style="margin: 0; line-height: 1rem;">Office No: 707, 7th Floor, Nandan Probiz,</p>
                <p style="margin: 0; line-height: 1rem;">Laxman Nagar, Balewadi Baner, Pune, MH -411045 India</p>
                <p style="margin: 0 0 8px 0; line-height: 1rem;"><b>Email: </b> sales@statifacts.com</p>
              
            </td>
          </tr>
        </table>
        
        <table style="margin-top: 15px;">
           <tr>
              <td style="background: linear-gradient(to left, #2569b9, #2c7bd7, #3997f9); padding: 5px;">
                 <h2 style="margin: 0; color: white; font-size: 14px;">BILL TO:</h2>
              </td>
           </tr>
        </table>
      
        <table style="margin-top: 4px;  line-height: 1.2rem; margin-bottom: 10px;">
            <tr>
                
                <td colspan="" style="font-size:14px;width: 50%;">
                   <span style="padding:7px 0;"><strong>
                        {$displayName}
                        </strong></span>
                    <br>
                    <span style="padding:7px 0;">{$address}</span><br>
                   
                    <span style="padding:7px 0;"><strong>Contact No: </strong> {$phone_no}</span><br>
                    <span style="padding:7px 0;"><strong>Email: </strong>  {$email}</span>
                </td>
               <td style="font-size:14px; width: 10%;"></td>
                <td colspan="" style="font-size:14px; width: 40%;">
                    <span> <b>Transaction ID: </b> {$transaction_id}</span><br>
                    <span style="padding:7px 0"><strong>Invoice No: </strong>{$invoice_no}</span><br>
                    <span style="padding:7px 0"><strong>Date of Invoice: </strong>{$dateInvoice}</span><br>
                </td>
            </tr>
        </table>

        <table style="width:100%; border-collapse: collapse;  font-size: 14px; margin-top: 15px;">
         <thead>
            <tr style="background:#499dff; color:#fff;">
               <th style="background:#499dff; color:#fff; padding: 2px;border:1px solid  #000000;text-align: left;">NO.</th>
               <th style="background:#499dff; color:#fff; padding: 2px;border:1px solid  #000000;text-align: left;">REPORT NAME</th>
               <th style="background:#499dff; color:#fff; padding: 2px;border:1px solid  #000000;text-align: left;">QTY</th>
               <th style="background:#499dff; color:#fff; padding: 2px;border:1px solid  #000000;text-align: left;">LICENSE TYPE</th>
               <th style="background:#499dff; color:#fff; padding: 2px;border:1px solid  #000000;text-align: left;">REPORT PRICE USD</th>
            </tr>
         </thead>
         <tbody>
            <tr>
              <td style="border:1px solid #000000; padding: 2px;">1</td>
               <td style="border:1px solid #000000; padding: 2px;">{$prod_title}</td>
               <td style="border:1px solid #000000; padding: 2px; text-align:center;">1</td>
               <td style="border:1px solid #000000; padding: 2px;">Single User License</td>
               <td style="border:1px solid #000000; padding: 2px;">USD {$amount}</td>
            </tr>
            <tr style="background-color: #C8E1FC">
               <td colspan="4" style="text-align:right; border:1px solid #000000; padding: 2px;"><strong>TOTAL</strong></td>
                <td style="border:1px solid #000000; padding: 2px;"><strong>USD {$amount}</strong></td>
            </tr>
            <tr>
                <td colspan="2" style="padding: 2px; border: 1px solid #000000; background-color: #499dff; color: white;">
                    <strong>AMOUNT IN WORD:</strong>
                </td>
                
                <td colspan="3" style="padding: 2px; border: 1px solid #000000; background-color: #499dff; color: white;">
                    <strong> {$amountWords}</strong>
                </td>
            </tr>
         </tbody>
      </table>
      
        <table style="width: 100%;margin-top:30px">
            <tr>
                <td style="text-align: right; ">
                    <img src="https://www.statifacts.com/images/paid-img.png" alt="Paid icon" width="150" />
                </td>
            </tr>
        </table>
    

    <table width="100%" cellpadding="0" cellspacing="0" style="  font-size:12px; text-align:center; margin-top:150px; line-height:1.6; border-collapse: collapse;background-color: #C8E1FC">
        <tr>
            <td style="padding: 15px;">
            <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse;">

            <!-- Heading -->
            <tr>
              <td style="padding-bottom: 15px; font-size: 12px;">
                <h2 style="margin: 0;text-align:center;">Thank You for Your Business</h2>
              </td>
            </tr>

            <!-- Declaration Paragraph -->
            <tr>
              <td style="padding-bottom: 15px;">
                <p style="margin: 0; text-align: center;font-size:8px;">
                  <strong>Declaration:</strong> We declare that this invoice shows the actual price of the services described and that all the particulars are true and correct. The company maintains a 'No Refund Policy', as all the publications are in the form of PDF documents, which are easily transferable. Corresponding to each report, we publish a brief description on the website and also provide options to download brochures and, on request, sample pages of the report. Before purchasing, we can send these to the registered company email address of the client to have a complete picture of the report, on demand. We suggest and recommend inquiring about the report before placing an order. Any subsequent mismatch shall not invalidate our invoice, and the entire amount as mentioned in the same shall be liable to be paid without any refund.
                </p>
              </td>
            </tr>
    
            <!-- Contact Info -->
            <tr>
              <td style="padding-bottom: 15px;font-size:12px;">
                <p style="margin: 0;">
                  <strong>USA:</strong> +1 804 441 9344 &nbsp; | &nbsp;
                  <strong>IND:</strong> +91 87933 22019 &nbsp; | &nbsp;
                  <strong>APAC:</strong> +61 485 981 310 &nbsp; | &nbsp;
                  <strong>Europe:</strong> +44 7383 092 044
                </p>
              </td>
            </tr>

            <tr>
                <td style=" text-align: center; font-size: 11px;">
                    <b> This is a computer-generated invoice, hence signature not required.</b>
                </td>
            </tr>

      </table>
    </td>
  </tr>
</table>
  <img src="https://www.statifacts.com/images/statifacts_footer.png" alt="Invoice Header" style="width:100%;">
</body>
</html>
HTML;

// Output headers for Word doc
header("Content-Type: application/vnd.ms-word; charset=utf-8");
header("Content-Disposition: attachment; filename=Invoice_{$payid}.doc");
header("Pragma: no-cache");
header("Expires: 0");

echo $html;
exit;
?>

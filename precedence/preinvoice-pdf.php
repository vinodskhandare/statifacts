<?php
require_once("classes/cls-leads.php");

$obj_lead = new Lead();

if (!isset($_SESSION['ifg_admin']) || $_SESSION['ifg_admin']['role'] != "superadmin") {
    header("Location:login.php");
}
$payid = $_GET["payid"] ?? ''; // Add fallback in case it's not set

$fields = "*";
$condition = "`predr_preInvoice`.`payid` = '" . $payid . "'";
$category_details = $obj_lead->getInvoiceDetails($fields, $condition, '', '','', 0);
$category_details=end($category_details);
//print_r($category_details);exit;

$amount = $category_details['amount'];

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
?>

<!DOCTYPE html>
<html>
<head>
</head>
<body style=" margin: 0; ">
   <img src="https://www.statifacts.com/images/statifacts_header.png" alt="Invoice Header" style="width:100%;height: 4.5rem;">
  <table style="width: 100%;margin-top: 12px;margin-bottom: 8px;">
  <tr>
    <td style="text-align: left;">
      <h1 style="color: #2364b0; font-size: 25px; ">Proforma Invoice</h1>
    </td>

     <td style="text-align:right; vertical-align: middle;">
                <table style="border-collapse: collapse;">
                    <tr>
                        
                        <!-- Healthcare logo -->
                        <td style="vertical-align:middle; padding-right:12px;">
                            <img src="https://www.statifacts.com/images/statifacts-logo.svg"alt="Statifacts"style="width:20%; display:block;">
                        </td>

                        <td style="width:5px;border-left:1px solid #000; height:5px; vertical-align:middle;">
                            &nbsp;
                        </td>

                        <!-- Research logo -->
                        <td style="vertical-align:middle; padding-left:10px;">
                            <img src="https://www.towardshealthcare.com/images/towards_research_logo.png"alt="Towards Research"style="width:20%; display:block;">
                        </td>
                   
                    </tr>
                </table>
            </td>
  </tr>
</table>

     <table style="width: 100%; line-height: 1.3rem; border-collapse: collapse;">
  <tr>
    <td colspan="6" style="font-size:14px; ">
          <table style="margin-bottom: 5px;margin-left: -4px;">
  <tr>
    <td >
       <h1 style="font-size: 18px;">Towards Research</h1>
    </td>
  </tr>
</table>
      <p>Office No: 707, 7th Floor, Nandan Probiz,</p>
      <p>Laxman Nagar, Balewadi Baner, Pune, MH - 411045 India</p>
      <p><b>Email:</b> sales@statifacts.com</p>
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
      
   <table style="margin-top: 5px;  line-height: 1.3rem;">
   <tr>
     
     <td colspan="" style="font-size:14px;width: 50%;">
          <span style="padding:7px 0;"><strong>
<?php 
                $company = trim($category_details['company']);
                echo (!empty($company) && strcasecmp($company, 'NA') !== 0) 
                    ? $company 
                    : ucwords($category_details['cname']); 
              ?>
            </strong></span>
            <br>
                    <?php if (isset($lead_details['address']) && !empty($lead_details['address'])): ?>
                        <span style="padding:7px 0;"><?php echo $lead_details['address']; ?></span><br>
                    <?php endif; ?>
                    <span style="padding:7px 0;"><strong>Contact No:</strong> <?php echo $category_details['phone_no']; ?></span><br>
                    <span style="padding:7px 0;"><strong>Email:</strong> <?php echo $category_details['email']; ?></span>
                </td>
             <td colspan="" style="width: 10%;">
                
                  <td colspan="" style="font-size:14px; width: 40%;">
                     <span style="padding:7px 0"><strong>Invoice No:</strong> <?php echo 'SF/Pro/' . (1000 + (int)$report_detail['payid']); ?></span><br>
                     <span style="padding:7px 0"><strong>Date of Invoice:</strong> <?php echo $category_details['dateInvoice']; ?></span><br>
                       <?php if(isset($category_details['custom_label_name']) && !empty($category_details['custom_label_name'])){ ?>
                            <span style="padding:7px 0"><strong><?php echo $category_details['custom_label_name']; ?>: </strong><?php echo $category_details['custom_label_value']; ?></span><br>
                        <?php } ?>
                     <span style="padding:7px 0"><strong>Payment Terms:</strong> Pre-Payment</span><br>
                  </td>
               </tr>
            </table>


        <table style="width:100%; border-collapse: collapse;  font-size: 14px; margin-top: 15px;">
         <thead>
            <tr style="background:#499dff; color:#fff;">
              
               <th style="background:#499dff; color:#fff; padding: 8px;border:1px solid  #000000;text-align: left;">REPORT NAME</th>
               <th style="background:#499dff; color:#fff; padding: 8px;border:1px solid  #000000;text-align: left;">QTY</th>
               <th style="background:#499dff; color:#fff; padding: 8px;border:1px solid  #000000;text-align: left;">LICENSE TYPE</th>
               <th style="background:#499dff; color:#fff; padding: 8px;border:1px solid  #000000;text-align: left;">REPORT PRICE USD</th>
            </tr>
         </thead>
         <tbody>
            <tr>
              
               <td style="border:1px solid #000000; padding: 8px;"><?php echo ($category_details['rname']); ?></td>
               <td style="border:1px solid #000000; padding: 8px;text-align: center;">1</td>
               <td style="border:1px solid #000000; padding: 8px;"><?php echo ($category_details['ltype']); ?></td>
               <td style="border:1px solid #000000; padding: 8px;">USD <?php echo number_format($category_details['amount']); ?></td>
            </tr>
            <tr style="background-color: #C8E1FC">
               <td colspan="3" style="text-align:right; border:1px solid #000000; padding: 8px;"><strong>TOTAL</strong></td>
               <td style="border:1px solid #000000; padding: 8px;"><strong>USD <?php echo number_format($category_details['amount']); ?></strong></td>
            </tr>
           <tr>
              <td colspan="2" style="padding: 10px; border: 1px solid #000000; background-color: #499dff; color: white;">
                <strong>AMOUNT IN WORD:</strong>
              </td>
            
             
              <td colspan="2" style="padding: 10px; border: 1px solid #000000; background-color: #499dff; color: white;">  <!--<strong>  <?php echo 'USD ' . ucwords(numToWordsRec($amount)); ?></strong>-->
               <strong>  <?php echo 'USD ' . ucwords(numToWordsRec($amount)); ?></strong>
              </td>
            </tr>
         </tbody>
      </table>
        <table style=" margin-top: 15px;">
         <tr>
            <td style="background: linear-gradient(to left, #2569b9, #2c7bd7, #3997f9); padding: 5px;">
               <h2 style="margin: 0; color: white;font-size:14px">CLIENT INFO:</h2>
            </td>
         </tr>
      </table>
        <table style=" margin-top: 5px; line-height: 1.3rem;">
         <tr>
            <td rowspan="">
               <strong style="font-weight:600;">Client Name:</strong> <?php echo ucwords($category_details['cname']); ?> <br>
               <strong style="font-weight:600;"> Compnay Name:</strong> <?php echo ucwords($category_details['company']); ?><br>
               <strong style="font-weight:600;">Client Signature:</strong> <br>
            </td>
         </tr>
      </table>
        <table style=" margin-top: 15px; margin-bottom: 5px;">
         <tr>
            <td style="background: linear-gradient(to left, #2569b9, #2c7bd7, #3997f9); padding: 5px;">
               <h2 style="margin: 0; color: white;font-size:14px">BANK DETAILS FOR WIRE TRANSFER:</h2>
            </td>
         </tr>
      </table>
       <table cellpadding="4" cellspacing="0" style="border-collapse: collapse; width: 60%; font-weight: bold;line-height: 0.9rem;" class="Bankcdetails">
  <tr>
    <td>Bank Name</td>
    <td>:</td>
    <td>HDFC Bank LTD</td>
  </tr>
  <tr>
    <td>Account Number</td>
    <td>:</td>
    <td>50200109701690</td>
  </tr>
  <tr>
    <td>Account Name</td>
    <td>:</td>
    <td>TOWARDS RESEARCH</td>
  </tr>
  <tr>
    <td>Swift Code</td>
    <td>:</td>
    <td>HDFCINBB</td>
  </tr>
  <tr>
    <td>IFSC Code</td>
    <td>:</td>
    <td>HDFC0000223</td>
  </tr>
  <tr>
    <td>Account Branch</td>
    <td>:</td>
    <td>HDFC Pashan, Pune</td>
  </tr>
</table>

        <table width="100%" cellpadding="0" cellspacing="0" style="  font-size:12px; text-align:center; margin-top:55px; line-height:1.6; border-collapse: collapse;background-color: #C8E1FC">
  <tr>
    <td style="padding: 15px;">
      <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse;">

        <!-- Heading -->
        <tr>
          <td style="padding-bottom: 15px;">
            <h2 style="margin: 0;">Thank You for Your Business</h2>
          </td>
        </tr>

        <!-- Declaration Paragraph -->
        <tr>
          <td style="padding-bottom: 15px;">
            <p style="margin: 0; text-align: center;font-size:8px">
              <strong>Declaration:</strong> This invoice is issued by Towards Research, encompassing multiple research domains and professional market intelligence services. This invoice reflects the actual price of the services rendered, and all details are true and correct. As reports are supplied in transferable PDF format, no refunds are permitted. Detailed descriptions, brochures, and sample pages are available prior to purchase and can be shared via the client’s registered email upon request. Clients are encouraged to review these materials before ordering. Any post-purchase mismatch does not invalidate this invoice, and the full amount remains due.
            </p>
          </td>
        </tr>

        <!-- Contact Info -->
        <tr>
          <td style="padding-bottom: 15px;">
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
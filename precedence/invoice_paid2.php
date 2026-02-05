<!DOCTYPE html>
<html>
<head>
</head>
<body style=" margin: 0; ">
   <img src="https://www.statifacts.com/images/statifacts_header.png" alt="Invoice Header" style="width:100%;height: 5rem;">
    <table style="width: 100%;margin-top: 12px;margin-bottom: 8px;">
        <tr>
            <td style="text-align: left;">
            <h1 style="color: #2364b0; font-size: 25px; ">Invoice</h1>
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

     <table style="width: 100%; line-height: 1.2rem; border-collapse: collapse;">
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
      
        <table style="margin-top: 5px;  line-height: 1.2rem;">
            <tr>
                
                <td colspan="" style="font-size:14px;width: 50%;">
                   <span style="padding:7px 0;"><strong>
                        <?php 
                                        $company = trim($lead_details['company']);
                                        echo (!empty($company) && strcasecmp($company, 'NA') !== 0) 
                                            ? $company 
                                            : ucwords($lead_details['firstname']); 
                                      ?>
                        </strong></span>
                        <br>
                   <?php if (isset($lead_details['address']) && !empty($lead_details['address'])): ?>
                        <span style="padding:7px 0;"><?php echo $lead_details['address']; ?></span><br>
                    <?php endif; ?>
                    <span style="padding:7px 0;"><strong>Contact No:</strong>  <?php echo $lead_details['phone']; ?></span><br>
                    <span style="padding:7px 0;"><strong>Email:</strong>  <?php echo $lead_details['email']; ?></span>
                </td>
               <td style="font-size:14px; width: 10%;"></td>
                <td colspan="" style="font-size:14px; width: 40%;">
                    <?php if(isset($transaction_id) && !empty($transaction_id)){ ?>
                    <span> <b>Transaction ID:</b> <?php echo $transaction_id; ?></span><br>
                 <?php } ?>
                <span style="padding:7px 0"><strong>Invoice No:</strong> <?php echo "SF/2526/" . $lead_details['id']; ?></span><br>
                 <?php if(isset($lead_details['custom_label_name']) && !empty($lead_details['custom_label_name'])){ ?>
                    <span style="padding:7px 0"><strong><?php echo $lead_details['custom_label_name']; ?>: </strong><?php echo $lead_details['custom_label_value']; ?></span><br>
                 <?php } ?>
                <span style="padding:7px 0"><strong>Date of Invoice:</strong>  <?php echo date("d/m/Y", strtotime($lead_details['createddate'])); ?></span><br>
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
             
               <td style="border:1px solid #000000; padding: 8px;"><?php echo ucwords($prod_title); ?></td>
               <td style="border:1px solid #000000; padding: 8px; text-align:center;">1</td>
               <td style="border:1px solid #000000; padding: 8px;"><?php echo "Single User License"; ?></td>
               <td style="border:1px solid #000000; padding: 8px;">USD <?php echo number_format($lead_details['report_price']); ?></td>
            </tr>
            <tr style="background-color: #C8E1FC">
               <td colspan="3" style="text-align:right; border:1px solid #000000; padding: 8px;"><strong>TOTAL</strong></td>
                <td style="border:1px solid #000000; padding: 8px;"><strong>USD <?php echo number_format($lead_details['report_price']); ?></strong></td>
            </tr>
            <tr>
                <td colspan="2" style="padding: 10px; border: 1px solid #000000; background-color: #499dff; color: white;">
                    <strong>AMOUNT IN WORD:</strong>
                </td>
                
                <td colspan="2" style="padding: 10px; border: 1px solid #000000; background-color: #499dff; color: white;">
                    <strong>  <?php echo 'USD ' . ucwords(numToWordsRec($price)); ?></strong>
                </td>
            </tr>
         </tbody>
      </table>
      
        <table style="width: 100%;margin-top:30px">
            <tr>
                <td style="text-align: right; ">
                    <img src="images/paid-img.png" alt="Paid icon" width="150" />
                </td>
            </tr>
        </table>
    

    <table width="100%" cellpadding="0" cellspacing="0" style="  font-size:12px; text-align:center; margin-top:150px; line-height:1.6; border-collapse: collapse;background-color: #C8E1FC">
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
<?php
require_once("precedence/classes/cls-report.php");
require_once("precedence/classes/cls-leads.php");
require_once("precedence/classes/phpmailer.php");

$obj_report = new Report();
$obj_lead = new Lead();

$conn = $obj_lead->getConnectionObj();

    $email=trim($_POST['email']);

    if($email=="" || empty($email) || empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)){
    header("Location:".SITEPATH."contact-thank-you"); 
    exit;
} 

if($_POST['captchatxt']!=$_POST['capsess'])
{
    $_SESSION['caperr']="Please enter correct security code!";
    echo "<script>window.history.back()</script>";
}
else
{
    $ipaddress = $_SERVER['REMOTE_ADDR'];
    $countrywcode=explode("*",$_POST['country']);

    $phoneno=trim($_POST['phone_no']);
    
    $name  = trim(filter_input(INPUT_POST, 'fname', FILTER_SANITIZE_SPECIAL_CHARS));
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $message  = trim(strip_tags($_POST['message']));
   $country = $countrywcode[1];
    
    $insert_data['firstname'] = mysqli_real_escape_string($conn, $name);
    $insert_data['email'] = mysqli_real_escape_string($conn, $email);
    $insert_data['phone'] = mysqli_real_escape_string($conn, $phoneno);
    $insert_data['country'] = mysqli_real_escape_string($conn, $country);
     $insert_data['designation'] = mysqli_real_escape_string($conn, $_POST['designation']);
    $insert_data['report_id'] = mysqli_real_escape_string($conn, $_POST['report_id']);
    $insert_data['comments'] = mysqli_real_escape_string($conn, $message);
    $insert_data['createddate'] = date("Y-m-d H:i:s");
    $insert_data['modified_date'] = date("Y-m-d H:i:s");
    $insert_data['mailsent'] = "1";
    $insert_data['formname'] = mysqli_real_escape_string($conn, ucfirst($_POST['form_type']));
    $insert_data['IPAddr'] = mysqli_real_escape_string($conn, $ipaddress);
    $insert_id = $obj_lead->insertLead($insert_data, 0);
    
    if ($insert_id) {
        $fields = "`predr_formdetails`.*, `predr_reports`.*";
        $condition = "`predr_formdetails`.`id` = '" . $insert_id . "'";
        $lead_details = $obj_lead->getFullLeadDetails($fields, $condition, '', '', 0);
        $lead_detail = end($lead_details);
        
     /******************API Code For CRM*****************/
		$slug=$lead_detail['slug'];
		$prdurl_crm="https://www.precedenceresearch.com/";
		$url=$prdurl_crm.'precedencelogin/crm/apii.php';
        $ch = curl_init($url);
        
		$fullname=explode(" ",$lead_detail['firstname']);
        $lead_source = "Report-Page";
        $lead_source_category = "IB";
        $fname = ucfirst(trim($fullname[0]));
        $lname = ucfirst(trim($fullname[1]));
        $email = trim($lead_detail['email']);
        $phone = trim($lead_detail['phone']);
        $country = trim($lead_detail['country']);
        $job_title = $lead_detail['designation'];
        $company = $lead_detail['company'];
        $comment = trim($lead_detail['comments']);
        $website = SITETITLE;
        $request_from_page = trim($lead_detail['formname']);
        $report_url=SITEPATH.'insights/'.$slug;
        $report_url_mail = SITEPATH.'insights/'.$slug;
        
        if(isset($_POST['ip_address_country']) && !empty($_POST['ip_address_country'])){
            $ip_address_country = $_POST['ip_address_country'];
        }else{
            $ip_address_country = "";
        }
        
        $region="";
        $data = array(
          "lead_source" => $lead_source,
          "lead_source_category" => $lead_source_category,
          "fname" => $fname,
          "lname" => $lname,
          "email" => $email,
          "phone" => $phone,
          "country" => $country,
          "region" => $region,
          "job_title" => $job_title,
          "company" => $company,
          "comment" => $comment,
          "report_url" => $report_url,
          "website" => $website,
          "request_from_page" => $request_from_page,
          "ip_address" =>$ipaddress,
          "ip_address_country"=>$ip_address_country
      );
    
        $dataEncoded = json_encode($data);
        
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows; U; Windows NT 5.2; en-US; rv:1.8.1.7) Gecko/20070914 Firefox/2.0.0.7');
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataEncoded);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Access-Control-Allow-Origin: *'));
        $result = curl_exec($ch);
        
		/******************End API Code For CRM*****************/
        
        
        if (isset($lead_detail) && !empty($lead_detail)) {
            $message = "<html>";
            $message .= "<head>";
            $message .= "<title>".$_POST['form_type']." Request from " . $lead_detail['firstname'] . " – " . $lead_detail['country'] . "</title>";
            $message .= "</head>";
            $message .= "<body  style='font-family:Segoe UI; font-size:13px;'>";
            $message .= '<p>Dear Team,<br><br>Personalized '.$_POST['form_type'].' from ' . $lead_detail['firstname'] .'. Please find the below details</p>';
            $message .= ' 
                      <table style="border-collapse:collapse;">  
                            <tr>
                                <th style="background-color: #5450c1; color: #fff;border: 0.3px solid #0000000d; text-align: left; padding: 8px;">Item</td>
                                <th style="background-color: #5450c1; color: #fff;border: 0.3px solid #0000000d; text-align: left; padding: 8px;">Client Details</td>
                            </tr>
                            
                            
                            <tr>
                                <th style="border: 0.3px solid #0000000d; text-align: left; padding: 8px;">Title of report</th>
                                <td style="border: 0.3px solid #0000000d; text-align: left; padding: 8px;"><a href="' . SITEPATH.'outlook/'.$lead_detail['slug'] . '" target="_blank">' . $lead_detail['meta_title'] . '</a></td>  
                            </tr>
                            <tr>
                                <th style="border: 0.3px solid #0000000d; text-align: left; padding: 8px;">Source of Lead</th>
                                <td style="border: 0.3px solid #0000000d; text-align: left; padding: 8px;">'.$_POST['form_type'].'</td>
                            </tr>
                            <tr>
                                <th style="border: 0.3px solid #0000000d; text-align: left; padding: 8px;">Name</th>
                                <td style="border: 0.3px solid #0000000d; text-align: left; padding: 8px;">' . $lead_detail['firstname'] . '</td>
                            </tr>
                            <tr>
                                <th style="border: 0.3px solid #0000000d; text-align: left; padding: 8px;">Phone Number</th>
                                <td style="border: 0.3px solid #0000000d; text-align: left; padding: 8px;">' . $lead_detail['phone'] . '</td>
                            </tr>
                            <tr>
                                <th style="border: 0.3px solid #0000000d; text-align: left; padding: 8px;">Email Id</th>
                                <td style="border: 0.3px solid #0000000d; text-align: left; padding: 8px;">' . $lead_detail['email'] . '</td>
                            </tr>
                            <tr>
                                <th style="border: 0.3px solid #0000000d; text-align: left; padding: 8px;">Company</th>
                                <td style="border: 0.3px solid #0000000d; text-align: left; padding: 8px;">' . $lead_detail['company'] . '</td>
                            </tr>
                             <tr>
                                <th style="border: 0.3px solid #0000000d; text-align: left; padding: 8px;">Designation</th>
                                <td style="border: 0.3px solid #0000000d; text-align: left; padding: 8px;">' . $lead_detail['designation'] . '</td>
                            </tr>
                            <tr>
                                <th style="border: 0.3px solid #0000000d; text-align: left; padding: 8px;">Country</th>
                                <td style="border: 0.3px solid #0000000d; text-align: left; padding: 8px;">' . $lead_detail['country'] . '</td>
                            </tr>
                            <tr>
                                <th style="border: 0.3px solid #0000000d; text-align: left; padding: 8px;">Comment</th>
                                <td style="border: 0.3px solid #0000000d; text-align: left; padding: 8px;">' . nl2br($lead_detail['comments']) . '</td>
                            </tr> 
                            <tr>
                                <th style="border: 0.3px solid #0000000d; text-align: left; padding: 8px;">Report Link</th>
                                <td style="border: 0.3px solid #0000000d; text-align: left; padding: 8px;">' . SITEPATH.'outlook/'.$lead_detail['slug'] . '</td>
                            </tr> 
                           
                            
                        </table>
                        ';  
            $message .= "</body>";
            $message .= "</html>";

            $subject = $_POST['form_type']." SF - " . $lead_detail['meta_title'] . "";

            if ($email !== null && !empty($email)) {  
                $mailsent = sendReportMail($subject, $message);
            }
            
            if(isset($lead_detail['country']) && !empty($lead_detail['country'])){
                $fields = "`name`,`region`";
                $condition = "`predr_countries_Region`.`name` = '" . $lead_detail['country'] . "'";
                $region_details = $obj_lead->getRegionDetails($fields, $condition, '', '', 0);
                $region_details = end($region_details);
                $region = $region_details['region'];
                $country = trim($lead_detail['country']) ?? '';
                if(isset($region) && !empty($region)){
                    $mailsent2 = sendReportMailRegion($subject, $message, $region, $country);
                }else{
                    $mailsent = sendReportMailRegion($subject, $message, "North America", $country);
                }
                
                
                
            }
            
            if ($mailsent) {
                    
                /*                 * *** User Mail **** */
                $content = "<html>";
                $content .= "<head>";
                $content .= "<title>" . SITETITLE . " Received Your ".$_POST['form_type']." Request</title>";
                $content .= "</head>";
                $content .= "<body  style='font-family:Segoe UI; font-size:16px;'>";
                $content .= '<p>Hi ' .$_POST['fname'].',</p>';
                $content .= '<p>
                                Thank you for choosing Statifacts! Your requested market sample is now ready for download, bringing you the latest insights and data you need to make informed decisions.</p>
                             <p>Here is what we have to offer:</p>
                             <ul>
                                <li style="padding-bottom:5px;"><strong>Key Market Trends:</strong> Understand the latest developments and shifts in the industry.</li>
                                <li style="padding-bottom:5px;"><strong>Actionable Insights:</strong> Discover data-driven conclusions to guide your strategy.</li>
                                <li style="padding-bottom:5px;"><strong>Exclusive Analysis:</strong> Gain a glimpse of our in-depth analysis, tailored for business leaders like you.</li>
                             </ul>
                             <h5>No Wait Time! Immediate Delivery</h5>
                             <p>Download the attached file to gain immediate access to your requested sample and start exploring the valuable insights within.</p>
                             <p><strong>Need Further Assistance?</strong></p>
                             <p>If you have any questions or need further customization, our team is ready to assist you.</p>
                             <p><strong>Contact Us:</strong> +44 2080772818</p>
                             <p><strong>Email Us:</strong> sales@statifacts.com</p>
                             <p>Thank you for choosing Statifacts. We look forward to supporting your next big move!</p>
                             <p>Best regards,<br> The Statifacts Team <br>' . SITETITLE . '</p>';
                $content .= "</body>";
                $content .= "</html>";

                $subject2 = "Your Requested Sample is Ready for Download!";

                $sent_reciept = sendUserMail($lead_detail['email'], $subject2, $content);
                
                $response["message"] = "<strong>Congratulations</strong> Your Request has been processes successfully";
                $response["message_code"] = 1;
                $response["report_id"] = trim($_POST['report_id']);
                
                 if($_POST['form_type']=="Sample Request")
                 {
                    header("Location:".SITEPATH."sample-thanks/".$lead_detail['report_id']); 
                 }
                 if($_POST['form_type']=="Customization Request")
                 {
                    header("Location:".SITEPATH."customization-thanks/".$lead_detail['report_id']); 
                 }
            }
            else
            {
                $response["message"] = "<strong>Congratulations</strong> Your Request not get recieved";
                $response["message_code"] = 0;
                $response["report_id"] = trim($_POST['report_id']);
                 header("Location:".SITEPATH."404"); 
            }
                /*                 * *** User Mail **** */
              
        }
    }
}

?>
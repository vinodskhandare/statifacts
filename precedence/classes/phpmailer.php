<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '/home/statifacts/public_html/lib/PHPMailer/src/Exception.php';
require '/home/statifacts/public_html/lib/PHPMailer/src/PHPMailer.php';
require '/home/statifacts/public_html/lib/PHPMailer/src/SMTP.php';

function sendReportMail($subject, $message) {
    $mail = new PHPMailer();
    $mail->IsSMTP(); 
    $mail->SMTPDebug = 0; 
    $mail->SMTPAuth = true;
    $mail->SMTPSecure = 'tls'; 
    $mail->Host = "statifacts.com";
    $mail->Port = 587; 
    $mail->IsHTML(true);
    $mail->Username = "noreply@statifacts.com";
    $mail->Password = "WgduhvHCeIof";
  
    $mail->From = "noreply@statifacts.com";
    $mail->FromName = "Statifacts | Sales";
    $mail->AddAddress("contactus@statifacts.com");
    
    #BCC Email Address
    $mail->AddBCC("leads.statifacts@precedenceresearch.com");
    $mail->AddBCC("aman.singh@precedenceresearch.com");
    
    $mail->Subject = $subject;
    $mail->Body = $message;

    if (!$mail->Send()) {
        return false;
    }
    return true;
}

function sendReportMailRegion($subject, $message, $region, $country) {
    $mail = new PHPMailer();
    $mail->IsSMTP();
    $mail->SMTPDebug = 0; 
    $mail->SMTPAuth = true; 
    $mail->SMTPSecure = 'tls'; 
    $mail->Host = "statifacts.com";
    $mail->Port = 587;
    $mail->IsHTML(true);
    $mail->Username = "noreply@statifacts.com";
    $mail->Password = "WgduhvHCeIof";
  
    $mail->From = "noreply@statifacts.com";
    $mail->FromName = "Statifacts | Sales";
    $mail->AddAddress("contactus@statifacts.com");
    
    $mail->AddBCC("leads.statifacts@precedenceresearch.com");

       if($region=="North America"){
            $mail->AddBCC("piyush.pawar@precedenceresearch.com");
       }elseif($region=="Middle East" || $region=="Europe"){
        $mail->AddBCC("piyush.pawar@precedenceresearch.com");
       }elseif($region=="Asia Pacific" && ($country!="Japan" && $country!="Korea South")){
        $mail->AddBCC("ankita.dey@precedenceresearch.com");
       }
       
    $mail->Subject = $subject;
    $mail->Body = $message;

    if (!$mail->Send()) {
        echo "Mailer Error: " . $mail->ErrorInfo;
        die();
        return false;
    }
    return true;
}

function sendPurchaseReportMail($subject, $message) {
    $mail = new PHPMailer();

    $mail->IsSMTP(); 
    $mail->SMTPDebug = 0; 
    $mail->SMTPAuth = true;
    $mail->SMTPSecure = 'tls'; 
    $mail->Host = "statifacts.com";
    $mail->Port = 587;
    $mail->IsHTML(true);
    $mail->Username = "noreply@statifacts.com";
    $mail->Password = "WgduhvHCeIof";

    $mail->From = "noreply@statifacts.com";
    $mail->FromName = "Statifacts | Sales";
    $mail->AddAddress("contactus@statifacts.com");
   
    #BCC Email Address
    $mail->AddBCC("leads.statifacts@precedenceresearch.com");
    $mail->AddBCC("rakesh@precedenceresearch.com");
    $mail->AddBCC("aman.singh@precedenceresearch.com");
    
    $mail->Subject = $subject;
    $mail->Body = $message;

    if (!$mail->Send()) {
        return false;
    }
    return true;
}


function sendUserMail($to, $subject, $message) {
   $mail = new PHPMailer();
  
    $mail->IsSMTP(); 
    $mail->SMTPDebug = 0; 
    $mail->SMTPAuth = true; 
    $mail->SMTPSecure = 'tls';
    $mail->Host = "statifacts.com";
    $mail->Port = 587;
    $mail->IsHTML(true);
    $mail->Username = "noreply@statifacts.com";
    $mail->Password = "WgduhvHCeIof";

    $mail->From = "sales@statifacts.com";
    $mail->FromName = "Statifacts";
     $mail->AddAddress("$to");

    $mail->Subject = $subject;
    $mail->Body = $message;

    if (!$mail->Send()) {
        die();
        return false;
    }

    return true;
}
?>
<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '/home/statifacts/public_html/lib/PHPMailer/src/Exception.php';
require '/home/statifacts/public_html/lib/PHPMailer/src/PHPMailer.php';
require '/home/statifacts/public_html/lib/PHPMailer/src/SMTP.php';

function sendReportMail($subject, $message) {
    $mail = new PHPMailer();
    /* * * SMTP * * */
    $mail->IsSMTP(); // enable SMTP
    $mail->SMTPDebug = 0; // debugging: 1 = errors and messages, 2 = messages only
    $mail->SMTPAuth = true; // authentication enabled
    $mail->SMTPSecure = 'tls'; // secure transfer enabled REQUIRED for Gmail
    $mail->Host = "statifacts.com";
    $mail->Port = 587; // or 587
    $mail->IsHTML(true);
     $mail->Username = "noreply@statifacts.com";
    $mail->Password = "WgduhvHCeIof";
    /* * * SMTP * * */

    //$mail->From = "sales@alltheresearch.com";
    $mail->From = "noreply@statifacts.com";
    $mail->FromName = "Statifacts | Sales";
    $mail->AddAddress("contactus@statifacts.com");
    
    #BCC Email Address
    $mail->AddBCC("leads.statifacts@precedenceresearch.com");
   // $mail->AddBCC("vinod@precedenceresearch.com");
    
    $mail->Subject = $subject;
    $mail->Body = $message;

    if (!$mail->Send()) {
        //echo "Mailer Error: " . $mail->ErrorInfo;
        return false;
    }

    return true;
}

function sendPurchaseReportMail($subject, $message) {
    $mail = new PHPMailer();
    /* * * SMTP * * */
    $mail->IsSMTP(); // enable SMTP
    $mail->SMTPDebug = 0; // debugging: 1 = errors and messages, 2 = messages only
    $mail->SMTPAuth = true; // authentication enabled
    $mail->SMTPSecure = 'tls'; // secure transfer enabled REQUIRED for Gmail
    $mail->Host = "statifacts.com";
    $mail->Port = 587; // or 587
    $mail->IsHTML(true);
     $mail->Username = "noreply@statifacts.com";
    $mail->Password = "WgduhvHCeIof";
    /* * * SMTP * * */

    //$mail->From = "sales@alltheresearch.com";
    $mail->From = "noreply@statifacts.com";
    $mail->FromName = "Statifacts | Sales";
    $mail->AddAddress("contactus@statifacts.com");
    
    #BCC Email Address
    $mail->AddBCC("leads.statifacts@precedenceresearch.com");
    $mail->AddBCC("rakesh@precedenceresearch.com");
    
    $mail->Subject = $subject;
    $mail->Body = $message;

    if (!$mail->Send()) {
        //echo "Mailer Error: " . $mail->ErrorInfo;
        return false;
    }

    return true;
}


function sendUserMail($to, $subject, $message) {
   $mail = new PHPMailer();
    /* * * SMTP * * */
    $mail->IsSMTP(); // enable SMTP
    $mail->SMTPDebug = 0; // debugging: 1 = errors and messages, 2 = messages only
    $mail->SMTPAuth = true; // authentication enabled
    $mail->SMTPSecure = 'tls'; // secure transfer enabled REQUIRED for Gmail
    $mail->Host = "statifacts.com";
    $mail->Port = 587; // or 587
    $mail->IsHTML(true);
     $mail->Username = "noreply@statifacts.com";
    $mail->Password = "WgduhvHCeIof";
    /* * * SMTP * * */

    $mail->From = "sales@statifacts.com";
    $mail->FromName = "Statifacts";
     $mail->AddAddress("$to");

    $mail->Subject = $subject;
    $mail->Body = $message;

    if (!$mail->Send()) {
      //  echo "Mailer Error: " . $mail->ErrorInfo;
        die();
        return false;
    }

    return true;
}
?>
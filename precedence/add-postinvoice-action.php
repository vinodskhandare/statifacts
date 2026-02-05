<?php
require_once("classes/cls-leads.php");

if (!isset($_SESSION['ifg_admin']) || $_SESSION['ifg_admin']['role'] != "superadmin") {
    header("Location:login.php");
}

$obj_lead = new Lead();
$conn = $obj_lead->getConnectionObj();

if ($_POST['update_type'] == "add") {
    $insert_data['report_id'] = mysqli_real_escape_string($conn, $_POST['report_id']);
    $insert_data['report_name'] = mysqli_real_escape_string($conn, $_POST['report_name']);
    $insert_data['email'] = mysqli_real_escape_string($conn, $_POST['email']);
    $insert_data['firstname'] = mysqli_real_escape_string($conn, $_POST['firstname']);
    $insert_data['report_price'] = mysqli_real_escape_string($conn, $_POST['price']);
    $insert_data['company'] = mysqli_real_escape_string($conn, $_POST['company']);
    $insert_data['country'] = mysqli_real_escape_string($conn, $_POST['country']);
    $insert_data['phone'] = mysqli_real_escape_string($conn, $_POST['phone']);
    $insert_data['address'] = mysqli_real_escape_string($conn, $_POST['address']);
    $insert_data['licence'] = mysqli_real_escape_string($conn, $_POST['licence']);
    $insert_data['formname'] = 'Wire Transfer';
    $insert_data['payment_status'] = mysqli_real_escape_string($conn, $_POST['payment_status']);
    $insert_data['custom_label_name'] = mysqli_real_escape_string($conn, $_POST['custom_label_name']);
    $insert_data['custom_label_value'] = mysqli_real_escape_string($conn, $_POST['custom_label_value']);

   echo $res = $obj_lead->insertLead($insert_data, 0);

    $_SESSION['success'] = "<strong>Invoice</strong> has been added successfully";
} else {
    $condition = "`id` = '" . $_POST['id'] . "'";
   
    $update_data['report_id'] = mysqli_real_escape_string($conn, $_POST['report_id']);
    $update_data['report_name'] = mysqli_real_escape_string($conn, $_POST['report_name']);
    $update_data['email'] = mysqli_real_escape_string($conn, $_POST['email']);
    $update_data['firstname'] = mysqli_real_escape_string($conn, $_POST['firstname']);
    $update_data['report_price'] = mysqli_real_escape_string($conn, $_POST['price']);
    $update_data['company'] = mysqli_real_escape_string($conn, $_POST['company']);
    $update_data['country'] = mysqli_real_escape_string($conn, $_POST['country']);
    $update_data['phone'] = mysqli_real_escape_string($conn, $_POST['phone']);
    $update_data['address'] = mysqli_real_escape_string($conn, $_POST['address']);
    $update_data['licence'] = mysqli_real_escape_string($conn, $_POST['licence']);
    $update_data['payment_status'] = mysqli_real_escape_string($conn, $_POST['payment_status']);
    $update_data['custom_label_name'] = mysqli_real_escape_string($conn, $_POST['custom_label_name']);
    $update_data['custom_label_value'] = mysqli_real_escape_string($conn, $_POST['custom_label_value']);

    $obj_lead->updateLead($update_data, $condition, 0);
    
    $_SESSION['success'] = "<strong>Invoice</strong> has been updated successfully.";
}
header("Location:payment-status");
exit(0);
?>
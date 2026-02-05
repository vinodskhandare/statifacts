<?php
require_once("classes/cls-leads.php");

if (!isset($_SESSION['ifg_admin']) || $_SESSION['ifg_admin']['role'] != "superadmin") {
    header("Location:login.php");
}

$obj_lead = new Lead();
$conn = $obj_lead->getConnectionObj();

if ($_POST['update_type'] == "add") {
    $insert_data['rcode'] = mysqli_real_escape_string($conn, $_POST['rcode']);
    $insert_data['rname'] = mysqli_real_escape_string($conn, $_POST['rname']);
    $insert_data['company'] = mysqli_real_escape_string($conn, $_POST['company']);
    $insert_data['user'] = mysqli_real_escape_string($conn, $_POST['user']);
    $insert_data['cname'] = mysqli_real_escape_string($conn, $_POST['cname']);
    $insert_data['email'] = mysqli_real_escape_string($conn, $_POST['email']);
    $insert_data['phone_no'] = mysqli_real_escape_string($conn, $_POST['phone_no']);
    $insert_data['invoicenum'] = mysqli_real_escape_string($conn, $_POST['invoicenum']);
    $insert_data['address'] = mysqli_real_escape_string($conn, $_POST['address']);
    $insert_data['dateInvoice'] = mysqli_real_escape_string($conn, $_POST['dateInvoice']);
    $insert_data['ltype'] = mysqli_real_escape_string($conn, $_POST['ltype']);
    $insert_data['currency'] = mysqli_real_escape_string($conn, $_POST['currency']);
    $insert_data['amount'] = mysqli_real_escape_string($conn, $_POST['amount']);
    $insert_data['adnote'] = mysqli_real_escape_string($conn, $_POST['adnote']);
    $insert_data['custom_label_name'] = mysqli_real_escape_string($conn, $_POST['custom_label_name']);
    $insert_data['custom_label_value'] = mysqli_real_escape_string($conn, $_POST['custom_label_value']);

   echo $res = $obj_lead->insertInvoice($insert_data, 0);

    $_SESSION['success'] = "<strong>Invoice</strong> has been added successfully";
} else {
    $condition = "`payid` = '" . base64_decode($_POST['invoice_id']) . "'";
    $update_data['rcode'] = mysqli_real_escape_string($conn, $_POST['rcode']);
    $update_data['rname'] = mysqli_real_escape_string($conn, $_POST['rname']);
    $update_data['company'] = mysqli_real_escape_string($conn, $_POST['company']);
    $update_data['user'] = mysqli_real_escape_string($conn, $_POST['user']);
    $update_data['cname'] = mysqli_real_escape_string($conn, $_POST['cname']);
    $update_data['email'] = mysqli_real_escape_string($conn, $_POST['email']);
    $update_data['phone_no'] = mysqli_real_escape_string($conn, $_POST['phone_no']);
    $update_data['invoicenum'] = mysqli_real_escape_string($conn, $_POST['invoicenum']);
    $update_data['address'] = mysqli_real_escape_string($conn, $_POST['address']);
    $update_data['dateInvoice'] = mysqli_real_escape_string($conn, $_POST['dateInvoice']);
    $update_data['ltype'] = mysqli_real_escape_string($conn, $_POST['ltype']);
    $update_data['currency'] = mysqli_real_escape_string($conn, $_POST['currency']);
    $update_data['amount'] = mysqli_real_escape_string($conn, $_POST['amount']);
    $update_data['adnote'] = mysqli_real_escape_string($conn, $_POST['adnote']);
    $update_data['custom_label_name'] = mysqli_real_escape_string($conn, $_POST['custom_label_name']);
    $update_data['custom_label_value'] = mysqli_real_escape_string($conn, $_POST['custom_label_value']);

    $obj_lead->updateInvoice($update_data, $condition, 0);
    
    $_SESSION['success'] = "<strong>Invoice</strong> has been updated successfully.";
}
header("Location:manage-preinvoice.php");
exit(0);
?>
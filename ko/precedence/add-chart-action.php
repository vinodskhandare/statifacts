<?php
require_once("classes/cls-chart.php");

$obj_chart = new Chart();

if (!isset($_SESSION['ifg_admin']) || $_SESSION['ifg_admin']['role'] != "superadmin") {
    header("Location:login.php");
}

$conn = $obj_chart->getConnectionObj();

if ($_POST['update_type'] == "add") {
    $insert_data['admin_id'] = mysqli_real_escape_string($conn, $_POST['admin_id']);
    $insert_data['pub_date'] = mysqli_real_escape_string($conn, $_POST['pubdate']);
    $insert_data['view_desc'] = mysqli_real_escape_string($conn, $_POST['description']);
    $insert_data['title'] = mysqli_real_escape_string($conn, $_POST['charttitle']);
    $insert_data['slug'] = mysqli_real_escape_string($conn, str_replace(" ", "-", strtolower($_POST['charturl'])));
    $insert_data['metatitle'] = mysqli_real_escape_string($conn, $_POST['metatitle']);
    $insert_data['metadesc'] = mysqli_real_escape_string($conn, $_POST['metadescription']);
    $insert_data['metakeywords'] = mysqli_real_escape_string($conn, $_POST['metakeyword']);
    $insert_data['status'] = $_POST['status'];
    $insert_data['createddate'] = date("Y-m-d h:i:s");
    $insert_data['ModifiedDate'] = date("Y-m-d h:i:s");
    $obj_chart->insertChart($insert_data, 0);

    $_SESSION['success'] = "<strong>Chart</strong> has been added successfully";
} else {
    $condition = "`id` = '" . base64_decode($_POST['chart_id']) . "'";
    $update_data['admin_id'] = mysqli_real_escape_string($conn, $_POST['admin_id']);
    $update_data['pub_date'] = mysqli_real_escape_string($conn, $_POST['pubdate']);
    $update_data['view_desc'] = mysqli_real_escape_string($conn, $_POST['description']);
    $update_data['title'] = mysqli_real_escape_string($conn, $_POST['charttitle']);
    $update_data['slug'] = mysqli_real_escape_string($conn, str_replace(" ", "-", strtolower($_POST['charturl'])));
    $update_data['metatitle'] = mysqli_real_escape_string($conn, $_POST['metatitle']);
    $update_data['metadesc'] = mysqli_real_escape_string($conn, $_POST['metadescription']);
    $update_data['metakeywords'] = mysqli_real_escape_string($conn, $_POST['metakeyword']);
    $update_data['status'] = $_POST['status'];
    $update_data['ModifiedDate'] = date("Y-m-d h:i:s");
    $obj_chart->updateChart($update_data, $condition, 0);
    
    $_SESSION['success'] = "<strong>Chart</strong> has been updated successfully.";
}
header("Location:manage-charts");
exit(0);
?>
<?php
require_once("classes/cls-report.php");

if (!isset($_SESSION['ifg_admin']) || $_SESSION['ifg_admin']['role'] != "superadmin") {
    header("Location:login.php");
}

$obj_report = new Report();
$conn = $obj_report->getConnectionObj();
if(!isset($_POST['popular']))
{
    $popular="0";
}
else
{
    $popular=$_POST['popular'];
}
if(!isset($_POST['footerreport']))
{
    $footerreport="0";
}
else
{
    $footerreport=$_POST['footerreport'];
}
if(!isset($_POST['feature']))
{
    $feature="0";
}
else
{
    $feature=$_POST['feature'];
}

if ($_POST['update_type'] == "add") {
    $slug = str_replace(" ", "-", $_POST['repurl']);
    $slug = strtolower($slug);
    $insert_data['CatId'] = mysqli_real_escape_string($conn, $_POST['repcategory']);
    $insert_data['report_coverage'] = mysqli_real_escape_string($conn, $_POST['report_coverage']);
    $insert_data['coverage_country'] = mysqli_real_escape_string($conn, $_POST['coverage_country']);
    $insert_data['coverage_region'] = mysqli_real_escape_string($conn, $_POST['coverage_region']);
    $insert_data['isBulk'] = mysqli_real_escape_string($conn, 0);
    $insert_data['admin_id'] = mysqli_real_escape_string($conn, $_POST['admin_id']);
    $insert_data['reportSubject'] = mysqli_real_escape_string($conn, $_POST['reptitle']);
    $insert_data['highlights'] = mysqli_real_escape_string($conn, ($_POST['highlights']));
    $insert_data['marketDefination'] = mysqli_real_escape_string($conn, ($_POST['marketDefination']));
    $insert_data['inScopeOutScope'] = mysqli_real_escape_string($conn, $_POST['inScopeOutScope']);
    $insert_data['keyPlayer'] = mysqli_real_escape_string($conn, $_POST['keyPlayer']);
    $insert_data['analyst_opinion'] = mysqli_real_escape_string($conn, $_POST['analyst_opinion']);
    $insert_data['reportDate'] = mysqli_real_escape_string($conn, $_POST['pubdate']);
    $insert_data['price'] = mysqli_real_escape_string($conn, $_POST['price']);
    $insert_data['deep_dive_price'] = mysqli_real_escape_string($conn, $_POST['deep_dive_price']);
    $insert_data['No_Pages'] = mysqli_real_escape_string($conn, $_POST['pages']);
    $insert_data['meta_title'] = mysqli_real_escape_string($conn, $_POST['metatitle']);
    $insert_data['meta_description'] = mysqli_real_escape_string($conn, $_POST['metadescription']);
    $insert_data['meta_keywords'] = mysqli_real_escape_string($conn, $_POST['metakeyword']);
    $insert_data['slug'] = mysqli_real_escape_string($conn, $slug);
    $insert_data['popular'] = mysqli_real_escape_string($conn, $popular);
    $insert_data['footerreport'] = mysqli_real_escape_string($conn, $footerreport);
    $insert_data['featured'] = mysqli_real_escape_string($conn, $feature);
    $insert_data['author_id'] = mysqli_real_escape_string($conn, $_POST['repauthor']);
    $insert_data['experts_opinion'] = mysqli_real_escape_string($conn, $_POST['experts_opinion']);
    $insert_data['references'] = mysqli_real_escape_string($conn, $_POST['references']);
    $insert_data['status'] = $_POST['status'];
    $insert_data['is_table'] = '1';
    $insert_data['created_at'] = date("Y-m-d h:i:s");
    $insert_data['updated_at'] = date("Y-m-d h:i:s");
    $obj_report->insertReport($insert_data, 0);

    $_SESSION['success'] = "<strong>Report</strong> has been added successfully";
} else {
    $slug = str_replace(" ", "-", $_POST['repurl']);
    $slug = strtolower($slug);
    $condition = "`report_id` = '" . base64_decode($_POST['report_id']) . "'";
    $update_data['isBulk'] = mysqli_real_escape_string($conn, 0);
    $update_data['report_coverage'] = mysqli_real_escape_string($conn, $_POST['report_coverage']);
    $update_data['coverage_country'] = mysqli_real_escape_string($conn, $_POST['coverage_country']);
    $update_data['coverage_region'] = mysqli_real_escape_string($conn, $_POST['coverage_region']);
    $update_data['admin_id'] = mysqli_real_escape_string($conn, $_POST['admin_id']);
    $update_data['CatId'] = mysqli_real_escape_string($conn, $_POST['repcategory']);
    $update_data['reportSubject'] = mysqli_real_escape_string($conn, $_POST['reptitle']);
    $update_data['highlights'] = mysqli_real_escape_string($conn, ($_POST['highlights']));
    $update_data['marketDefination'] = mysqli_real_escape_string($conn, ($_POST['marketDefination']));
    $update_data['inScopeOutScope'] = mysqli_real_escape_string($conn, $_POST['inScopeOutScope']);
    $update_data['keyPlayer'] = mysqli_real_escape_string($conn, $_POST['keyPlayer']);
    $update_data['analyst_opinion'] = mysqli_real_escape_string($conn, $_POST['analyst_opinion']);
    $update_data['reportDate'] = mysqli_real_escape_string($conn, $_POST['pubdate']);
    $update_data['price'] = mysqli_real_escape_string($conn, $_POST['price']);
    $update_data['deep_dive_price'] = mysqli_real_escape_string($conn, $_POST['deep_dive_price']);
    $update_data['No_Pages'] = mysqli_real_escape_string($conn, $_POST['pages']);
    $update_data['meta_title'] = mysqli_real_escape_string($conn, $_POST['metatitle']);
    $update_data['meta_description'] = mysqli_real_escape_string($conn, $_POST['metadescription']);
    $update_data['meta_keywords'] = mysqli_real_escape_string($conn, $_POST['metakeyword']);
    $update_data['slug'] = mysqli_real_escape_string($conn, $slug);
    $update_data['popular'] = mysqli_real_escape_string($conn, $popular);
    $update_data['footerreport'] = mysqli_real_escape_string($conn, $footerreport);
    $update_data['featured'] = mysqli_real_escape_string($conn, $feature);
    $update_data['author_id'] = mysqli_real_escape_string($conn, $_POST['repauthor']);
    $update_data['experts_opinion'] = mysqli_real_escape_string($conn, $_POST['experts_opinion']);
    $update_data['references'] = mysqli_real_escape_string($conn, $_POST['references']);
    $update_data['status'] = $_POST['status'];
    $update_data['is_table'] = '1';
    $update_data['updated_at'] = date("Y-m-d h:i:s");
    $obj_report->updateReport($update_data, $condition, 0);
    
    $_SESSION['success'] = "<strong>Report</strong> has been updated successfully.";
}
header("Location:manage-report");
exit(0);
?>
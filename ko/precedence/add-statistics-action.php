<?php
require_once("classes/cls-chart.php");
require_once("classes/cls-graph.php");

$obj_graph = new Graph();
$obj_chart = new Chart();

if (!isset($_SESSION['ifg_admin']) || $_SESSION['ifg_admin']['role'] != "superadmin") {
    header("Location:login.php");
}

$conn = $obj_chart->getConnectionObj();

if ($_POST['update_type'] == "add") {
    $insert_data['admin_id'] = mysqli_real_escape_string($conn, $_POST['admin_id']);
    $insert_data['pub_date'] = mysqli_real_escape_string($conn, $_POST['pubdate']);
    $insert_data['stat_graph_id'] = mysqli_real_escape_string($conn, $_POST['stat_graph_id']);
    $insert_data['view_desc'] = mysqli_real_escape_string($conn, $_POST['description']);
    $insert_data['title'] = mysqli_real_escape_string($conn, $_POST['charttitle']);
    $insert_data['slug'] = mysqli_real_escape_string($conn, str_replace(" ", "-", strtolower($_POST['charturl'])));
    $insert_data['metatitle'] = mysqli_real_escape_string($conn, $_POST['metatitle']);
    $insert_data['metadesc'] = mysqli_real_escape_string($conn, $_POST['metadescription']);
    $insert_data['metakeywords'] = mysqli_real_escape_string($conn, $_POST['metakeyword']);
    $insert_data['status'] = $_POST['status'];
    $insert_data['createddate'] = date("Y-m-d h:i:s");
    $insert_data['ModifiedDate'] = date("Y-m-d h:i:s");
    $stat_id = $obj_chart->insertStats($insert_data, 0);
    
    // Add Graph
    
    if ($_POST['graph'] == "Bar Chart") {
    
    //  $uniqid = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 5)); // 5 letters (hex chars)
    //  $randomDigits = substr(str_shuffle('0123456789'), 0, 5); // 5 random digits
    
    //  $chartId = $uniqid . $randomDigits;
     
    //  if(isset($stat_id) && !empty($stat_id)){
    //      $barScript = str_replace('Bar Script', $stat_id.$chartId, $_POST['barscript']);
    //  }

    $insert_data1['stat_id'] = mysqli_real_escape_string($conn, (int)$stat_id);
    $insert_data1['chartid'] = mysqli_real_escape_string($conn, $_POST['stat_graph_id']);
    $insert_data1['graph_type'] = mysqli_real_escape_string($conn, $_POST['graph']);
    $insert_data1['barDisplay'] = mysqli_real_escape_string($conn, $_POST['bar2Display']);
    $insert_data1['x-coord-title'] = mysqli_real_escape_string($conn, $_POST['xcordtitle']);
    $insert_data1['y-coord-title'] = mysqli_real_escape_string($conn, $_POST['ycordtitle']);
    $insert_data1['x-coordinate'] = mysqli_real_escape_string($conn, $_POST['xcord']);
    $insert_data1['x-value'] = mysqli_real_escape_string($conn, $_POST['bval']);
    $insert_data1['graph_script'] = mysqli_real_escape_string($conn, $_POST['barscript']);
    $insert_data1['main_title'] = mysqli_real_escape_string($conn, $_POST['headerbartitle']);
    $insert_data1['sub_title'] = mysqli_real_escape_string($conn, $_POST['headerbarsubtitle']);
    $insert_data1['bar-value-color'] = mysqli_real_escape_string($conn, $_POST['bcol']);
    $insert_data1['bar-format'] = mysqli_real_escape_string($conn, $_POST['bformat']);
    $insert_data1['status'] = "Active";
    $insert_data1['created_at'] = date("Y-m-d h:i:s");
    $insert_data1['updated_at'] = date("Y-m-d h:i:s");
    $obj_graph->insertGraph($insert_data1, 0);

    $_SESSION['success'] = "<strong>Bar Graph</strong> has been added successfully";
}

// End Graphh adding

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
    $obj_chart->updateStats($update_data, $condition, 0);
    
    $_SESSION['success'] = "<strong>Chart</strong> has been updated successfully.";
}
header("Location:manage-statistics");
exit(0);
?>
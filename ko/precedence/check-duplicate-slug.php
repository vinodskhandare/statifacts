<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once("classes/cls-report.php");

$obj_report = new Report();
$conn = $obj_report->getConnectionObj();

if (isset($_POST['slug'])) {
    $slug = mysqli_real_escape_string($conn, strtolower(str_replace(" ", "-", $_POST['slug'])));
    
    // Check if the slug already exists in the database
    $check_query = "SELECT COUNT(*) as count FROM predr_reports WHERE slug = '$slug'";
    $result = $conn->query($check_query);
    $row = $result->fetch_assoc();

    if ($row['count'] > 0) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'This report URL is already available.']);
    } else {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'message' => 'This report URL is available.']);
    }
}
?>

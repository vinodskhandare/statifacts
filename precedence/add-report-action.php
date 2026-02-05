<?php
require_once("classes/cls-report.php");
if (session_status() === PHP_SESSION_NONE) { session_start(); }

require_once __DIR__ . '/vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

// --- ACCESS CONTROL ---


$obj_report = new Report();
$conn = $obj_report->getConnectionObj();

// --- Checkbox defaults ---
$popular       = isset($_POST['popular']) ? $_POST['popular'] : "0";
$footerreport  = isset($_POST['footerreport']) ? $_POST['footerreport'] : "0";
$feature       = isset($_POST['feature']) ? $_POST['feature'] : "0";

$update_type = $_POST['update_type'] ?? 'add';

// --- Build slug ---
$slug = strtolower(str_replace(" ", "-", $_POST['repurl'] ?? ''));

// --- Common fields (INSERT / UPDATE) ---
$common = [
    'isBulk'            => mysqli_real_escape_string($conn, 0),
    'report_coverage'   => mysqli_real_escape_string($conn, $_POST['report_coverage'] ?? ''),
    'coverage_country'  => mysqli_real_escape_string($conn, $_POST['coverage_country'] ?? ''),
    'coverage_region'   => mysqli_real_escape_string($conn, $_POST['coverage_region'] ?? ''),
    'admin_id'          => mysqli_real_escape_string($conn, $_POST['admin_id'] ?? ''),
    'CatId'             => mysqli_real_escape_string($conn, $_POST['repcategory'] ?? ''),
    'reportSubject'     => mysqli_real_escape_string($conn, $_POST['reptitle'] ?? ''),
    'shortDescription'  => mysqli_real_escape_string($conn, $_POST['shortDescription'] ?? ''),
    'highlights'        => mysqli_real_escape_string($conn, $_POST['highlights'] ?? ''),
    'marketDefination'  => mysqli_real_escape_string($conn, $_POST['marketDefination'] ?? ''),
    'inScopeOutScope'   => mysqli_real_escape_string($conn, $_POST['inScopeOutScope'] ?? ''),
    'keyPlayer'         => mysqli_real_escape_string($conn, $_POST['keyPlayer'] ?? ''),
    'list_of_figure'    => mysqli_real_escape_string($conn, $_POST['list_of_figure'] ?? ''),
    'analyst_opinion'   => mysqli_real_escape_string($conn, $_POST['analyst_opinion'] ?? ''),
    'reportDate'        => mysqli_real_escape_string($conn, $_POST['pubdate'] ?? ''),
    'price'             => mysqli_real_escape_string($conn, $_POST['price'] ?? ''),
    'deep_dive_price'   => mysqli_real_escape_string($conn, $_POST['deep_dive_price'] ?? ''),
    'No_Pages'          => mysqli_real_escape_string($conn, $_POST['pages'] ?? ''),
    'meta_title'        => mysqli_real_escape_string($conn, $_POST['metatitle'] ?? ''),
    'meta_description'  => mysqli_real_escape_string($conn, $_POST['metadescription'] ?? ''),
    'meta_keywords'     => mysqli_real_escape_string($conn, $_POST['metakeyword'] ?? ''),
    'slug'              => mysqli_real_escape_string($conn, $slug),
    'popular'           => mysqli_real_escape_string($conn, $popular),
    'footerreport'      => mysqli_real_escape_string($conn, $footerreport),
    'keywords'          => mysqli_real_escape_string($conn, $_POST['keywords_final']?? ''),
    'featured'          => mysqli_real_escape_string($conn, $feature),
    'author_id'         => mysqli_real_escape_string($conn, $_POST['repauthor'] ?? ''),
    'experts_opinion'   => mysqli_real_escape_string($conn, $_POST['experts_opinion'] ?? ''),
    'references'        => mysqli_real_escape_string($conn, $_POST['references'] ?? ''),
    'report_volume'    => mysqli_real_escape_string($conn, $_POST['report_volume'] ?? ''),
    'status'            => $_POST['status'] ?? 'Active',
    'is_table'          => '1',
    'updated_at'        => date("Y-m-d H:i:s"),
];

$report_id = null;

try {
    if ($update_type === "add") {
        
        $insert_data = $common;
        $insert_data['created_at'] = date("Y-m-d H:i:s");
        // IMPORTANT: insertReport should return the new ID. If not, replace with your own lastInsertId logic.
       $report_id = $obj_report->insertReport($insert_data, 0);
        if (!$report_id || !is_numeric($report_id)) {
            $report_id = mysqli_insert_id($conn);
        }
        if (!$report_id) { throw new Exception("Failed to create report (no ID)."); }

        $_SESSION['success'] = "<strong>Report</strong> has been added successfully";
    } else {
        // EDIT
        $report_id = base64_decode($_POST['report_id'] ?? '');
        if (empty($report_id)) { throw new Exception("Invalid report ID."); }

        $condition = "`report_id` = '" . mysqli_real_escape_string($conn, $report_id) . "'";
        $update_data = $common;
        $obj_report->updateReport($update_data, $condition, 0);

        $_SESSION['success'] = "<strong>Report</strong> has been updated successfully.";
    }

    // --- FILE UPLOAD (both add and edit) ---
    if (isset($_FILES['excel_file']) && is_array($_FILES['excel_file']) && $_FILES['excel_file']['error'] === 0) {
        $allowed_ext = ['xlsx','xls','csv'];
        $original    = $_FILES['excel_file']['name'];
        $ext         = strtolower(pathinfo($original, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed_ext, true)) {
            throw new Exception("Invalid file type. Allowed: .xlsx, .xls, .csv");
        }

        // Destination dir
        $targetDir = $_SERVER['DOCUMENT_ROOT'] . "/precedence/stats_segment_data_excel/";
        if (!is_dir($targetDir)) { mkdir($targetDir, 0775, true); }

        // Safer unique filename
        $safeBase = preg_replace('/[^A-Za-z0-9._-]/', '_', pathinfo($original, PATHINFO_FILENAME));
        $newName  = $safeBase . '_' . $report_id . '_' . time() . '.' . $ext;
        $target   = $targetDir . $newName;

        if (!move_uploaded_file($_FILES['excel_file']['tmp_name'], $target)) {
            throw new Exception("Failed to save file to server.");
        }

        // Save file path on report
        $obj_report->updateReport(
            ['excel_file_path' => $newName],
            "`report_id` = '" . mysqli_real_escape_string($conn, $report_id) . "'",
            0
        );

        // If EDIT: wipe old segments/subsegments before re-import
        if ($update_type === "edit") {
            $obj_report->deleteSegmentsByReportId($report_id);
            $obj_report->deleteSubsegmentsByReportId($report_id);
        }

        // --- IMPORT with PhpSpreadsheet ---
        $reader = IOFactory::createReaderForFile($target);
        // For CSV, ensure we read data (no formatting parse). For others, default is fine.
        if ($reader instanceof \PhpOffice\PhpSpreadsheet\Reader\Csv) {
            $reader->setDelimiter(",");
            $reader->setEnclosure('"');
            $reader->setInputEncoding('UTF-8');
        }
        $spreadsheet = $reader->load($target);
        $sheetNames  = $spreadsheet->getSheetNames();

        // 2) SHEETS 2..N → segments/subsegments
        
// 2) SHEETS 2..N → segments/subsegments
if (empty($sheetNames)) { throw new Exception("No sheets found in uploaded file."); }

foreach ($sheetNames as $sheetIndex => $segmentTitle) {
    // Skip first sheet (reserved for summary revenue/forecast/cagr)
    // if ($sheetIndex === 0) { continue; }

    // LOAD SHEET, then get rows
    $sheet = $spreadsheet->getSheet($sheetIndex);
    $rows  = $sheet->toArray(null, true, true, true); // rows keyed 1..N, cols 'A','B',...

    // Validate we actually have a header row and at least one data row
    if (!isset($rows[1])) {
        throw new Exception("Header row (row 1) missing for sheet '{$segmentTitle}'.");
    }
    if (count($rows) < 2) {
        // header only, nothing to import – skip quietly
        continue;
    }

    // Header row (Row 1): B..end are years
    $headerRow = array_values($rows[1]);       // ['A'=>col0,'B'=>col1,...] → [col0,col1,...]
    if (count($headerRow) < 2) {
        throw new Exception("Header row must have at least two columns (title + one year) in sheet '{$segmentTitle}'.");
    }
    $years = implode(",", array_slice($headerRow, 1));

    // Insert segment (use your column names)
    $segmentData = [
        "report_id"   => $report_id,
        "segmentTitle"=> $segmentTitle,
        "years"       => $years,
        "createdDate" => date("Y-m-d H:i:s"),
        "updatedDate" => date("Y-m-d H:i:s"),
        // add status if your table requires NOT NULL (uncomment if needed)
        // "status"    => 1,
    ];
    $seg_id = $obj_report->insertSegment($segmentData);
    if (!$seg_id || !is_numeric($seg_id)) {
        throw new Exception("insertSegment failed for '{$segmentTitle}'. MySQL: " . mysqli_error($conn));
    }

    // Data rows start at row 2
    $rowCount = count($rows);
    for ($r = 2; $r <= $rowCount; $r++) {
        if (!isset($rows[$r])) { continue; }
        $row = array_values($rows[$r]);

        // Skip fully empty rows (Excel often has trailing blanks)
        $rowValues = array_map(function($v){ return is_null($v) ? '' : trim((string)$v); }, $row);
        if (implode('', $rowValues) === '') { continue; }

        // First cell = subsegment title
        $title = trim($row[0] ?? '');
        if ($title === '') { continue; }

        // Values = cells from index 1..end
        $values = implode(",", array_slice($row, 1));

        $subsegData = [
            "segmentId"       => $seg_id,
            "report_id"       => $report_id,
            "subsegmentTitle" => $title,
            "revenue_value" => $values,
            "createdDate"     => date("Y-m-d H:i:s"),
            "updatedDate"     => date("Y-m-d H:i:s"),
            // "status"        => 1, // uncomment if required by schema
        ];
        $ok = $obj_report->insertSubsegment($subsegData);
        if (!$ok) {
            throw new Exception("insertSubsegment failed for '{$title}' in '{$segmentTitle}'. MySQL: " . mysqli_error($conn));
        }
    }
}
}

    // Redirect after everything succeeds
    header("Location:manage-report");
    exit(0);

} catch (Exception $e) {
    echo $_SESSION['error'] = "Error: " . $e->getMessage();
    // header("Location:manage-report");
    exit(0);
}

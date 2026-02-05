<?php
require_once("classes/cls-report.php");
$obj_report = new Report();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $report_id = isset($_POST['report_id']) ? intval($_POST['report_id']) : 0;
    $faqs = isset($_POST['faqs']) ? json_decode($_POST['faqs'], true) : [];

    if ($report_id <= 0 || !is_array($faqs)) {
        echo 0;
        exit;
    }

    $submitted_faq_ids = [];

    foreach ($faqs as $faq) {
        $faq_id = isset($faq['faq_id']) && $faq['faq_id'] !== "" ? intval($faq['faq_id']) : 0;
        
        $question = trim($faq['question']);
        
        $answer = trim($faq['answer']);

        if ($faq_id > 0) {
        
            $update_data = [
                'question' => addslashes($question),
                'answer'   => addslashes($answer),
                'report_id' => $report_id
            ];
            
            $obj_report->updateReportFAQNew($update_data, "faq_id = $faq_id");
            
            $submitted_faq_ids[] = $faq_id;
            
        } else {
           
            $insert_data = [
                'question'  => addslashes($question),
                'answer'    => addslashes($answer),
                'report_id' => $report_id
            ];
            
            $new_id = $obj_report->insertReportFAQNew($insert_data);
            
            if ($new_id) {
                $submitted_faq_ids[] = $new_id;
            }
        }
    }

    $existing_faqs = $obj_report->getReportFAQNewDetails('faq_id', "report_id = $report_id");
    
    foreach ($existing_faqs as $existing) {
        
        if (!in_array($existing['faq_id'], $submitted_faq_ids)) {
            $obj_report->deleteReportFAQNew("faq_id = {$existing['faq_id']}");
        }
        
    }

    echo 1;
} else {
    echo 0;
}

?>
<?php
require_once("cls-connection.php");
class Chart extends Connection {

    public function __construct() {
        parent::__construct();
    }

    public function getSingleChartDetail($fields = '', $condition = '', $order_by = '', $limit = '', $debug = 0) {
        return $this->getSingleRecord('predr_charts', $fields, $condition, $order_by, $limit, $debug);
    }
    
    public function getChartDetails($fields = '', $condition = '', $order_by = '', $limit = '', $debug = 0) {
        return $this->getRecords('predr_charts', $fields, $condition, $order_by, $limit, $debug);
    }

   public function getChartDetailslimit($fields = '', $condition = '', $order_by = '', $limit = '', $offset = 0, $debug = 0) {
   
    $order_by = !empty($order_by) ? "ORDER BY $order_by" : "";

    $pagination = ($limit !== '' && is_numeric($limit) && is_numeric($offset)) ? "LIMIT $offset, $limit" : '';

    $finalQuery = trim("$order_by $pagination");

    return $this->getRecords('predr_charts', $fields, $condition, $finalQuery, $debug);
}


    public function insertChart($insert_data, $debug = 0) {
        return $this->insertRow('predr_charts', $insert_data, $debug);
    }

    public function deleteChart($condition = '', $debug = 0) {
        $this->deleteRow('predr_charts', $condition, $debug);
    }

    public function updateChart($update_data, $condition = '', $debug = 0) {
        return $this->updateRow('predr_charts', $update_data, $condition, $debug);
    }
    
    
    public function getSingleStatsDetail($fields = '', $condition = '', $order_by = '', $limit = '', $debug = 0) {
        return $this->getSingleRecord('predr_statistics', $fields, $condition, $order_by, $limit, $debug);
    }
    
    public function getStatsDetails($fields = '', $condition = '', $order_by = '', $limit = '', $debug = 0) {
        return $this->getRecords('predr_statistics', $fields, $condition, $order_by, $limit, $debug);
    }

    public function insertStats($insert_data, $debug = 0) {
        return $this->insertRow('predr_statistics', $insert_data, $debug);
    }

    public function deleteStats($condition = '', $debug = 0) {
        $this->deleteRow('predr_statistics', $condition, $debug);
    }

    public function updateStats($update_data, $condition = '', $debug = 0) {
        return $this->updateRow('predr_statistics', $update_data, $condition, $debug);
    }
    
    
}

?>
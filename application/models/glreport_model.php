<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Glreport_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_stock_inflow_report($month, $wood_type = '') {
        // Get logs stock data
        $logs_data = $this->get_logs_stock($month, $wood_type);
        
        // Get GRN stock data
        $grn_data = $this->get_grn_stock($month, $wood_type);
        
        // Combine data by wood type
        $details = $this->combine_data_by_wood_type($logs_data, $grn_data);
        
        // Calculate summaries
        $logs_summary = $this->calculate_logs_summary($logs_data);
        $grn_summary = $this->calculate_grn_summary($grn_data);
        
        // Calculate stock difference
        $stock_difference = array(
            'cft_difference' => $grn_summary['total_cft'] - $logs_summary['total_cft'],
            'value_difference' => $grn_summary['total_value'] - $logs_summary['total_value']
        );
        
        return array(
            'logs_summary' => $logs_summary,
            'grn_summary' => $grn_summary,
            'stock_difference' => $stock_difference,
            'details' => $details,
            'month' => $month
        );
    }

    private function get_logs_stock($month, $wood_type = '') {
        $this->db->select('
            wood_type,
            COUNT(id) as total_logs,
            SUM(cubic_feet) as total_cft,
            AVG(rate) as avg_rate,
            SUM(amount) as total_value
        ');
        
        $this->db->from('logs');
        $this->db->where("DATE_FORMAT(log_date, '%Y-%m') =", $month);
        
        if (!empty($wood_type)) {
            $this->db->where('wood_type', $wood_type);
        }
        
        $this->db->group_by('wood_type');
        $this->db->order_by('wood_type', 'ASC');
        
        $query = $this->db->get();
        return $query->result_array();
    }

    private function get_grn_stock($month, $wood_type = '') {
        $this->db->select('
            wt.wood_type_name as wood_type,
            COUNT(DISTINCT gm.idtbl_grn_master) as total_grns,
            SUM(gi.total_cft) as total_cft,
            AVG(gm.rate_per_cft) as avg_rate,
            SUM(gi.amount) as total_value
        ');
        
        $this->db->from('tbl_grn_items gi');
        $this->db->join('tbl_grn_master gm', 'gi.grn_master_id = gm.idtbl_grn_master', 'inner');
        $this->db->join('tbl_wood_type wt', 'gi.wood_type_id = wt.idtbl_wood_type', 'inner');
        $this->db->where("DATE_FORMAT(gm.grn_date, '%Y-%m') =", $month);
        $this->db->where('gm.delete_status', 0);
        $this->db->where('gi.delete_status', 0);
        
        if (!empty($wood_type)) {
            $this->db->where('wt.wood_type_name', $wood_type);
        }
        
        $this->db->group_by('wt.wood_type_name');
        $this->db->order_by('wt.wood_type_name', 'ASC');
        
        $query = $this->db->get();
        return $query->result_array();
    }

    private function combine_data_by_wood_type($logs_data, $grn_data) {
        $combined = array();
        
        // Create array of all wood types
        $all_wood_types = array();
        
        foreach ($logs_data as $log) {
            $all_wood_types[$log['wood_type']] = true;
        }
        
        foreach ($grn_data as $grn) {
            $all_wood_types[$grn['wood_type']] = true;
        }
        
        // Combine data for each wood type
        foreach (array_keys($all_wood_types) as $wood_type) {
            // Logs data for this wood type
            $logs_item = $this->find_in_array($logs_data, 'wood_type', $wood_type);
            
            // GRN data for this wood type
            $grn_item = $this->find_in_array($grn_data, 'wood_type', $wood_type);
            
            // Add logs entry
            $combined[] = array(
                'wood_type' => $wood_type,
                'source' => 'LOGS',
                'quantity' => $logs_item ? $logs_item['total_logs'] : 0,
                'cft' => $logs_item ? $logs_item['total_cft'] : 0,
                'value' => $logs_item ? $logs_item['total_value'] : 0,
                'avg_rate' => $logs_item ? $logs_item['avg_rate'] : 0
            );
            
            // Add GRN entry
            $combined[] = array(
                'wood_type' => $wood_type,
                'source' => 'GRN',
                'quantity' => $grn_item ? $grn_item['total_grns'] : 0,
                'cft' => $grn_item ? $grn_item['total_cft'] : 0,
                'value' => $grn_item ? $grn_item['total_value'] : 0,
                'avg_rate' => $grn_item ? $grn_item['avg_rate'] : 0
            );
        }
        
        return $combined;
    }

    private function find_in_array($array, $key, $value) {
        foreach ($array as $item) {
            if (isset($item[$key]) && $item[$key] == $value) {
                return $item;
            }
        }
        return false;
    }

    private function calculate_logs_summary($logs_data) {
        $summary = array(
            'total_logs' => 0,
            'total_cft' => 0,
            'total_value' => 0,
            'avg_rate' => 0
        );
        
        foreach ($logs_data as $log) {
            $summary['total_logs'] += $log['total_logs'];
            $summary['total_cft'] += $log['total_cft'];
            $summary['total_value'] += $log['total_value'];
        }
        
        if ($summary['total_cft'] > 0) {
            $summary['avg_rate'] = $summary['total_value'] / $summary['total_cft'];
        }
        
        return $summary;
    }

    private function calculate_grn_summary($grn_data) {
        $summary = array(
            'total_grns' => 0,
            'total_cft' => 0,
            'total_value' => 0,
            'avg_rate' => 0
        );
        
        foreach ($grn_data as $grn) {
            $summary['total_grns'] += $grn['total_grns'];
            $summary['total_cft'] += $grn['total_cft'];
            $summary['total_value'] += $grn['total_value'];
        }
        
        if ($summary['total_cft'] > 0) {
            $summary['avg_rate'] = $summary['total_value'] / $summary['total_cft'];
        }
        
        return $summary;
    }

    public function get_available_months() {
        // Get months from logs
        $this->db->select("DISTINCT DATE_FORMAT(log_date, '%Y-%m') as month");
        $this->db->from('logs');
        $this->db->order_by('month', 'DESC');
        $logs_months = $this->db->get()->result_array();
        
        // Get months from GRN
        $this->db->select("DISTINCT DATE_FORMAT(grn_date, '%Y-%m') as month");
        $this->db->from('tbl_grn_master');
        $this->db->where('delete_status', 0);
        $this->db->order_by('month', 'DESC');
        $grn_months = $this->db->get()->result_array();
        
        // Combine and get unique months
        $all_months = array();
        
        foreach ($logs_months as $month) {
            $all_months[] = $month['month'];
        }
        
        foreach ($grn_months as $month) {
            $all_months[] = $month['month'];
        }
        
        $unique_months = array_unique($all_months);
        rsort($unique_months);
        
        return $unique_months;
    }

    public function get_wood_types() {
        // Get wood types from logs
        $this->db->select('DISTINCT wood_type as wood_type_name');
        $this->db->from('logs');
        $this->db->order_by('wood_type', 'ASC');
        $logs_types = $this->db->get()->result_array();
        
        // Get wood types from GRN
        $this->db->select('DISTINCT wt.wood_type_name');
        $this->db->from('tbl_grn_items gi');
        $this->db->join('tbl_wood_type wt', 'gi.wood_type_id = wt.idtbl_wood_type', 'inner');
        $this->db->where('gi.delete_status', 0);
        $this->db->order_by('wt.wood_type_name', 'ASC');
        $grn_types = $this->db->get()->result_array();
        
        // Combine and get unique wood types
        $all_types = array();
        
        foreach ($logs_types as $type) {
            $all_types[] = $type['wood_type_name'];
        }
        
        foreach ($grn_types as $type) {
            $all_types[] = $type['wood_type_name'];
        }
        
        $unique_types = array_unique($all_types);
        sort($unique_types);
        
        $result = array();
        foreach ($unique_types as $type) {
            $result[] = array('wood_type_name' => $type);
        }
        
        return $result;
    }
}
?>
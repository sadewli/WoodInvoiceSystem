<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Stock_report extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $this->load->model('Stock_report_model');
        $this->load->helper('url');
        $this->load->library('session');
    }
    
    public function index() {
        $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        // Default to current month
        $month = $this->input->get('month') ? $this->input->get('month') : date('Y-m');
        $page = $this->input->get('page') ? (int)$this->input->get('page') : 1;
        $per_page = 20; // Records per page
        
        // Calculate date range for the month
        $start_date = date('Y-m-01', strtotime($month));
        $end_date = date('Y-m-t', strtotime($month));
        
        // Get all data
        $data['month'] = $month;
        $data['page'] = $page;
        $data['per_page'] = $per_page;
        
        // Get opening balance from previous month
        $prev_month = date('Y-m', strtotime($month . ' -1 month'));
        $data['opening_balance'] = $this->Stock_report_model->get_opening_balance($prev_month);
        
        $data['invoice_logs'] = $this->Stock_report_model->get_invoice_logs_detailed($start_date, $end_date);
        $data['internal_suppliers'] = $this->Stock_report_model->get_internal_suppliers_stock_detailed($start_date, $end_date);
        $data['external_suppliers'] = $this->Stock_report_model->get_external_suppliers_stock_detailed($start_date, $end_date);
        $data['pallet_dispatch'] = $this->Stock_report_model->get_pallet_dispatch_detailed($start_date, $end_date);
        $data['adjustments'] = $this->Stock_report_model->get_adjustments($start_date, $end_date);
        $data['totals'] = $this->Stock_report_model->calculate_totals($start_date, $end_date);
        
        // Calculate final balances
        $data['final_calculations'] = $this->calculate_final_balances($data);
        
        // Pagination calculations
        $total_records = max(
            count($data['invoice_logs']),
            count($data['internal_suppliers']),
            count($data['external_suppliers']),
            count($data['pallet_dispatch'])
        );
        $data['total_records'] = $total_records;
        $data['total_pages'] = ceil($total_records / $per_page);
        
        $this->load->view('stock_report_view', $data);
    }

    private function calculate_final_balances($data) {
        $calculations = array();
        
        // Opening balance from previous month
        $opening_cft = $data['opening_balance'] ? $data['opening_balance']->total_cft : 0;
        $opening_amount = $data['opening_balance'] ? $data['opening_balance']->total_amount : 0;
        
        // Incoming totals
        $internal_cft = $data['totals']['internal']->total_cft ?: 0;
        $external_cft = $data['totals']['external']->total_cft ?: 0;
        $total_incoming_cft = $internal_cft + $external_cft;
        $total_incoming_amount = ($data['totals']['internal']->total_amount ?: 0) + ($data['totals']['external']->total_amount ?: 0);
        
        // Outgoing totals
        $dispatch_cft = $data['totals']['dispatch']->total_cft ?: 0;
        $waste_cft = $data['adjustments']['waste'];
        $damage_cft = $data['adjustments']['damage'];
        $samples_cft = $data['adjustments']['samples'];
        $total_outgoing_cft = $dispatch_cft + $waste_cft + $damage_cft + $samples_cft;
        $total_outgoing_amount = $data['totals']['dispatch']->total_amount ?: 0;
        
        // Final calculations
        $calculations['opening_plus_incoming_cft'] = $opening_cft + $total_incoming_cft;
        $calculations['opening_plus_incoming_amount'] = $opening_amount + $total_incoming_amount;
        $calculations['net_stock_cft'] = $calculations['opening_plus_incoming_cft'] - $total_outgoing_cft;
        $calculations['net_stock_amount'] = $calculations['opening_plus_incoming_amount'] - $total_outgoing_amount;
        $calculations['final_balance_cft'] = $calculations['net_stock_cft'];
        $calculations['final_balance_amount'] = $calculations['net_stock_amount'];
        
        return $calculations;
    }

    public function export_pdf() {
        // PDF export functionality
        $this->load->library('pdf');
        
        $month = $this->input->get('month') ? $this->input->get('month') : date('Y-m');
        $start_date = date('Y-m-01', strtotime($month));
        $end_date = date('Y-m-t', strtotime($month));
        
        $data['month'] = $month;
        
        // Get opening balance from previous month
        $prev_month = date('Y-m', strtotime($month . ' -1 month'));
        $data['opening_balance'] = $this->Stock_report_model->get_opening_balance($prev_month);
        
        $data['invoice_logs'] = $this->Stock_report_model->get_invoice_logs_detailed($start_date, $end_date);
        $data['internal_suppliers'] = $this->Stock_report_model->get_internal_suppliers_stock_detailed($start_date, $end_date);
        $data['external_suppliers'] = $this->Stock_report_model->get_external_suppliers_stock_detailed($start_date, $end_date);
        $data['pallet_dispatch'] = $this->Stock_report_model->get_pallet_dispatch_detailed($start_date, $end_date);
        $data['adjustments'] = $this->Stock_report_model->get_adjustments($start_date, $end_date);
        $data['totals'] = $this->Stock_report_model->calculate_totals($start_date, $end_date);
        $data['final_calculations'] = $this->calculate_final_balances($data);
        
        $html = $this->load->view('stock_report_pdf', $data, true);
        $filename = 'Stock_Report_' . date('F_Y', strtotime($month)) . '.pdf';
        $this->pdf->createPDF($html, $filename, true, 'A4', 'landscape');
    }
}
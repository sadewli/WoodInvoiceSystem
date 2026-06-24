<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Report_model');
        $this->load->library('session');
        $this->load->helper('url');
    }

    public function index() {
        $data['page_title'] = 'Month End Reports';
        $this->load->view('reports/reports_view', $data);
    }

    public function month_end_report() {
        $month = $this->input->get('month') ? $this->input->get('month') : date('m');
        $year = $this->input->get('year') ? $this->input->get('year') : date('Y');
        
        $data = array(
            'page_title' => 'Month End Report - ' . $month . '/' . $year,
            'month' => $month,
            'year' => $year,
            'summary' => $this->Report_model->get_monthly_summary($month, $year),
            'grn_report' => $this->Report_model->get_month_end_report($month, $year),
            'grn_items' => $this->Report_model->get_grn_items_report($month, $year),
            'pallet_summary' => $this->Report_model->get_pallet_summary_report($month, $year)
        );
        
        $this->load->view('reports/month_end_report', $data);
    }

    public function export_pdf() {
        $month = $this->input->get('month');
        $year = $this->input->get('year');
        
        if (!$month || !$year) {
            show_error('Month and Year parameters are required');
        }
        
        $data = array(
            'month' => $month,
            'year' => $year,
            'summary' => $this->Report_model->get_monthly_summary($month, $year),
            'grn_report' => $this->Report_model->get_month_end_report($month, $year)
        );
        
        // Load PDF library
        $this->load->library('pdf');
        
        $html = $this->load->view('reports/pdf_report', $data, TRUE);
        
        $this->pdf->createPDF($html, 'month_end_report_'.$month.'_'.$year, FALSE);
    }

    public function get_report_data() {
        $month = $this->input->get('month');
        $year = $this->input->get('year');
        
        if (!$month || !$year) {
            $month = date('m');
            $year = date('Y');
        }
        
        $data = array(
            'summary' => $this->Report_model->get_monthly_summary($month, $year),
            'grn_report' => $this->Report_model->get_month_end_report($month, $year),
            'grn_items' => $this->Report_model->get_grn_items_report($month, $year),
            'pallet_summary' => $this->Report_model->get_pallet_summary_report($month, $year)
        );
        
        header('Content-Type: application/json');
        echo json_encode($data);
    }
}
?>
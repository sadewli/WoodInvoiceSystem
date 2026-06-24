<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class In_out_report extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('In_out_report_model');
        $this->load->helper(['url', 'form', 'download']);
        date_default_timezone_set('Asia/Colombo');
    }

/**
     * Generate PDF Report
     */
    public function generate_pdf() {
        // Check if POST request
        if (!$this->input->post('month')) {
            show_error('Month parameter is required');
        }
        
        $month = $this->input->post('month');
        $waste_percentage = $this->input->post('waste_percentage') ? (float)$this->input->post('waste_percentage') : 0;
        
        // Get all report data
        $report_data = $this->In_out_report_model->get_all_report_data($month);
        
        // Prepare data for PDF
        $data = [
            'month' => $month,
            'year' => date('Y', strtotime($month)),
            'month_num' => date('m', strtotime($month)),
            'opening_balance' => $report_data['opening_balance'],
            'production_calculations' => $report_data['production_calculations'],
            'grn_data' => array_slice($report_data['grn_data'], 0, 10), // First 10 records
            'pallet_data' => array_slice($report_data['pallet_data'], 0, 10), // First 10 records
            'current_totals' => $report_data['current_totals'],
            'calculations' => $report_data['calculations'],
            'saved_data' => $report_data['saved_data'],
            'waste_percentage' => $waste_percentage
        ];
        
        // If saved data exists, use it
        if ($report_data['saved_data']) {
            $data['saved_data'] = $report_data['saved_data'];
        }
        
        // Generate HTML content for PDF
        $html = $this->load->view('in_out_report_pdf', $data, TRUE);
        
        // Load PDF library
        $this->load->library('pdf');
        
        // Generate PDF filename
        $filename = 'IN_OUT_Report_' . date('F_Y', strtotime($month)) . '.pdf';
        
        // Create PDF
        $this->pdf->createPDF($html, $filename, TRUE, 'A4', 'portrait');
    }
    
    public function index() {
        // Check privileges
        $this->load->model('Commeninfo');
        $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        $month = $this->input->get('month') ?: date('Y-m');
        $grn_page = (int)($this->input->get('grn_page') ?: 1);
        $pallet_page = (int)($this->input->get('pallet_page') ?: 1);
        $per_page = 5;
        
        // Get report data
        $report_data = $this->In_out_report_model->get_paginated_data($month, $grn_page, $pallet_page, $per_page);
        
        // Merge data
        $data = array_merge($data, $report_data);
        
        // Add privileges
        $data['addcheck'] = $this->checkprivilege($data['menuaccess'], 15, 1);
        $data['editcheck'] = $this->checkprivilege($data['menuaccess'], 15, 2);
        $data['deletecheck'] = $this->checkprivilege($data['menuaccess'], 15, 4);
        
        // Get years for dropdown
        $data['available_years'] = $this->In_out_report_model->get_available_years();
        
        // Get closed months for reference
        $data['closed_months'] = $this->In_out_report_model->get_closed_months();
        
        // Load view
        $this->load->view('in_out_report_view', $data);
    }
    
    private function checkprivilege($arraymenu, $menuID, $type) {
        foreach($arraymenu as $array) {
            if($array->menuid == $menuID) {
                if($type == 1) return $array->add;
                if($type == 2) return $array->edit;
                if($type == 3) return $array->statuschange;
                if($type == 4) return $array->remove;
            }
        }
        return 0;
    }
    
    /**
     * Save month data with production calculations
     */
    public function save_month_data() {
        header('Content-Type: application/json');
        
        $month = $this->input->post('month');
        $waste_percentage = (float)$this->input->post('waste_percentage');
        $action = $this->input->post('action') ?: 'save';
        
        if (empty($month)) {
            echo json_encode(['status' => 'error', 'message' => 'Month is required']);
            return;
        }
        
        $year = date('Y', strtotime($month));
        $month_num = date('m', strtotime($month));
        
        // Get current calculations
        $report_data = $this->In_out_report_model->get_all_report_data($month);
        
        try {
            // Prepare data for saving
            $save_data = [
                'year' => $year,
                'month' => $month_num,
                // IN Stock calculations
                'opening_in_cft' => $report_data['opening_balance']['in'],
                'current_in_cft' => $report_data['current_totals']['in'],
                'final_in_cft' => $report_data['calculations']['final_in'],
                
                // OUT/Production calculations
                'opening_out_cft' => $report_data['opening_balance']['out'],
                'current_production_cft' => $report_data['current_totals']['gross_production'],
                'waste_percentage' => $waste_percentage,
                'waste_amount_cft' => $report_data['current_totals']['waste_amount_cft'],
                'net_production_cft' => $report_data['current_totals']['net_production_cft'],
                'final_out_cft' => $report_data['calculations']['final_out'],
                
                'total_dispatched_cft' => $report_data['production_calculations']['total_dispatched_cft']
            ];
            
            // Save to database
            $result = $this->In_out_report_model->save_month_data($save_data, $action);
            
            if ($result['success']) {
                echo json_encode([
                    'status' => 'success', 
                    'message' => $result['message'],
                    'action' => $result['action'],
                    'status_text' => $this->In_out_report_model->get_status_text($result['status']),
                    'data' => $save_data
                ]);
            } else {
                echo json_encode(['status' => 'error', 'message' => $result['message']]);
            }
            
        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Delete month data
     */
    public function delete_month_data() {
        header('Content-Type: application/json');
        
        $month = $this->input->post('month');
        
        if (empty($month)) {
            echo json_encode(['status' => 'error', 'message' => 'Month is required']);
            return;
        }
        
        $year = date('Y', strtotime($month));
        $month_num = date('m', strtotime($month));
        
        try {
            // Check if month is closed
            $saved_data = $this->In_out_report_model->get_saved_month_data($year, $month_num);
            if ($saved_data && $saved_data->status == 4) {
                echo json_encode(['status' => 'error', 'message' => 'Cannot delete closed month']);
                return;
            }
            
            $deleted = $this->In_out_report_model->delete_month_data($year, $month_num);
            
            if ($deleted) {
                echo json_encode([
                    'status' => 'success', 
                    'message' => 'Month data deleted successfully!'
                ]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Error deleting month data']);
            }
        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Export to CSV
     */
    public function export_csv($month = null) {
        $month = $month ?: date('Y-m');
        $data = $this->In_out_report_model->get_all_report_data($month);
        
        $filename = 'IN_OUT_Report_' . $month . '.csv';
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // BOM for UTF-8
        fputs($output, chr(0xEF) . chr(0xBB) . chr(0xBF));
        
        // Header
        fputcsv($output, ['IN & OUT STOCK REPORT - ' . date('F Y', strtotime($month))]);
        fputcsv($output, ['Generated: ' . date('Y-m-d H:i:s')]);
        fputcsv($output, []);
        
        // Opening Balances
        fputcsv($output, ['OPENING BALANCES']);
        fputcsv($output, ['IN Opening Balance (from previous month)', number_format($data['opening_balance']['in'], 4) . ' CFT']);
        fputcsv($output, ['OUT Opening Balance (from previous month)', number_format($data['opening_balance']['out'], 4) . ' CFT']);
        fputcsv($output, []);
        
        // IN Stock Section
        fputcsv($output, ['IN STOCK - Raw Materials (Current Month)']);
        fputcsv($output, ['Date', 'GRN No', 'Supplier', 'Wood Type', 'CFT']);
        foreach ($data['grn_data'] as $item) {
            fputcsv($output, [
                date('d/m/Y', strtotime($item->grn_date)),
                $item->grn_number,
                $item->supplier_name ?? '',
                $item->wood_type_name,
                number_format($item->total_cft, 4)
            ]);
        }
        fputcsv($output, ['Current IN for Month', '', '', '', number_format($data['current_totals']['in'], 4) . ' CFT']);
        fputcsv($output, ['Gross Production (for OUT calculation)', '', '', '', number_format($data['current_totals']['gross_production'], 4) . ' CFT']);
        fputcsv($output, ['Final IN Calculation (IN Opening + Current IN - Gross Production)', '', '', '', number_format($data['calculations']['final_in'], 4) . ' CFT']);
        fputcsv($output, []);
        
        // OUT Stock Section
        fputcsv($output, ['OUT STOCK - Production (Current Month)']);
        fputcsv($output, ['Date', 'Production ID', 'Pallet Type', 'Pallets', 'CFT/Pallet', 'Production Qty']);
        foreach ($data['pallet_data'] as $pallet) {
            fputcsv($output, [
                date('d/m/Y', strtotime($pallet->production_date)),
                $pallet->production_id,
                $pallet->pallet_name,
                $pallet->pallet_qty,
                number_format($pallet->cft_per_pallet, 4),
                number_format($pallet->production_quantity, 4)
            ]);
        }
        fputcsv($output, ['Gross Production', '', '', '', '', number_format($data['current_totals']['gross_production'], 4) . ' CFT']);
        fputcsv($output, []);
        
        // Dispatch Calculation Section
        fputcsv($output, ['DISPATCH CALCULATION']);
        fputcsv($output, ['Total Dispatched Production Volume (From Dispatch Records)', number_format($data['production_calculations']['total_dispatched_cft'], 4) . ' CFT']);
        fputcsv($output, ['Note: Calculated from tbl_dispatch_items and tbl_pallet_master tables']);
        fputcsv($output, []);
        
        // Waste Calculation
        fputcsv($output, ['WASTE CALCULATION']);
        fputcsv($output, ['Waste Percentage', number_format($data['current_totals']['waste_percentage'], 2) . '%']);
        fputcsv($output, ['Waste Amount', number_format($data['current_totals']['waste_amount_cft'], 4) . ' CFT']);
        fputcsv($output, ['OUT Opening', number_format($data['opening_balance']['out'], 4) . ' CFT']);
        fputcsv($output, ['Net Production (Opening + Waste + Gross Production)', 
            number_format($data['current_totals']['net_production_cft'], 4) . ' CFT']);
        
        // Final Calculations
        fputcsv($output, ['FINAL CALCULATIONS']);
        fputcsv($output, ['Final IN Stock (Next Month IN Opening)', number_format($data['calculations']['final_in'], 4) . ' CFT']);
        fputcsv($output, ['Final OUT Stock (Net Production - Dispatched)', number_format($data['calculations']['final_out'], 4) . ' CFT']);
        fputcsv($output, ['Net Balance (Final IN - Final OUT)', number_format($data['calculations']['net_balance'], 4) . ' CFT']);
        fputcsv($output, []);
        
        // Saved Data
        if ($data['saved_data']) {
            $status_text = $this->In_out_report_model->get_status_text($data['saved_data']->status);
            fputcsv($output, ['SAVED MONTH DATA']);
            fputcsv($output, ['Status', $status_text]);
            fputcsv($output, ['IN Opening', number_format($data['saved_data']->opening_in_cft, 4) . ' CFT']);
            fputcsv($output, ['Current IN', number_format($data['saved_data']->current_in_cft, 4) . ' CFT']);
            fputcsv($output, ['Gross Production', number_format($data['saved_data']->current_production_cft, 4) . ' CFT']);
            fputcsv($output, ['Final IN (IN Opening + Current IN - Gross Production)', number_format($data['saved_data']->final_in_cft, 4) . ' CFT']);
            fputcsv($output, ['OUT Opening', number_format($data['saved_data']->opening_out_cft, 4) . ' CFT']);
            fputcsv($output, ['Waste Percentage', number_format($data['saved_data']->waste_percentage, 2) . '%']);
            fputcsv($output, ['Waste Amount', number_format($data['saved_data']->waste_amount_cft, 4) . ' CFT']);
            fputcsv($output, ['Net Production', number_format($data['saved_data']->net_production_cft, 4) . ' CFT']);
            fputcsv($output, ['Total Dispatched', number_format($data['saved_data']->total_dispatched_cft, 4) . ' CFT']);
            fputcsv($output, ['Final OUT (Net Production - Dispatched)', number_format($data['saved_data']->final_out_cft, 4) . ' CFT']);
            fputcsv($output, ['Last Updated', $data['saved_data']->updatedatetime]);
        }
        
        fclose($output);
        exit;
    }
}
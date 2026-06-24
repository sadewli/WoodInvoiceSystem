<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment_check extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Payment_check_model');
        $this->load->model('Commeninfo');
        $this->load->helper('url');
        date_default_timezone_set('Asia/Colombo');
    }

    /**
     * Main report view
     */
    public function index() {
        $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        // Get filter parameters
        $check_type = $this->input->get('check_type', TRUE) ?: 'issue';
        $material_type = $this->input->get('material_type', TRUE) ?: 'all';
        $start_date = $this->input->get('start_date', TRUE);
        $end_date = $this->input->get('end_date', TRUE) ?: date('Y-m-d');
        $payment_method = $this->input->get('payment_method', TRUE) ?: 'all';
        $customer_id = $this->input->get('customer_id', TRUE);
        
        if (!$start_date) {
            $start_date = date('Y-m-d', strtotime('-30 days'));
        }
        
        $data['filters'] = [
            'check_type' => $check_type,
            'material_type' => $material_type,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'payment_method' => $payment_method,
            'customer_id' => $customer_id
        ];
        
        // Load data based on check type
        switch ($check_type) {
            case 'issue':
                if ($material_type === 'strips') {
                    $data['issue_data'] = $this->Payment_check_model->get_issue_check_strips_report(
                        $start_date, $end_date, $payment_method
                    );
                } elseif ($material_type === 'logs') {
                    $data['issue_data'] = $this->Payment_check_model->get_issue_check_logs_report(
                        $start_date, $end_date, $payment_method
                    );
                } else {
                    $data['issue_data'] = $this->Payment_check_model->get_combined_issue_report(
                        $start_date, $end_date
                    );
                }
                $data['issue_total'] = $this->calculate_total($data['issue_data'] ?? []);
                break;
                
            case 'receive':
                $data['receive_data'] = $this->Payment_check_model->get_receive_check_report(
                    $start_date, $end_date, $payment_method, $customer_id
                );
                $data['receive_total'] = $this->calculate_total($data['receive_data'] ?? []);
                break;
                
            case 'both':
                // Get both issue and receive data
                $data['issue_data'] = $this->Payment_check_model->get_combined_issue_report(
                    $start_date, $end_date
                );
                $data['receive_data'] = $this->Payment_check_model->get_receive_check_report(
                    $start_date, $end_date, $payment_method
                );
                $data['issue_total'] = $this->calculate_total($data['issue_data'] ?? []);
                $data['receive_total'] = $this->calculate_total($data['receive_data'] ?? []);
                break;
        }
        
        // Get summary totals
        $data['summary_totals'] = $this->Payment_check_model->get_summary_totals($start_date, $end_date);
        
        // Get dropdown data
        $data['customers'] = $this->Payment_check_model->get_customers();
        $data['payment_methods'] = $this->Payment_check_model->get_payment_methods();
        
        // If customer ID is set, get customer details
        if ($customer_id) {
            $this->db->select('customer_code, customer_name');
            $this->db->from('tbl_customer_master');
            $this->db->where('idtbl_customer_master', $customer_id);
            $data['selected_customer'] = $this->db->get()->row();
        }
        
        $this->load->view('payment_check_report', $data);
    }
    
    /**
     * Calculate total from data array
     */
    private function calculate_total($data) {
        $total = 0;
        foreach ($data as $item) {
            $total += floatval($item->payment_amount);
        }
        return $total;
    }
    
    /**
     * Export to Excel
     */
    public function export_excel() {
        $this->load->library('excel');
        
        $check_type = $this->input->get('check_type', TRUE) ?: 'issue';
        $material_type = $this->input->get('material_type', TRUE) ?: 'all';
        $start_date = $this->input->get('start_date', TRUE);
        $end_date = $this->input->get('end_date', TRUE) ?: date('Y-m-d');
        
        if (!$start_date) {
            $start_date = date('Y-m-d', strtotime('-30 days'));
        }
        
        // Create Excel
        $this->excel->setActiveSheetIndex(0);
        $sheet = $this->excel->getActiveSheet();
        $sheet->setTitle('Payment Check Report');
        
        // Title
        $sheet->setCellValue('A1', 'PAYMENT CHECK SUMMARY REPORT');
        $sheet->mergeCells('A1:F1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        // Period
        $sheet->setCellValue('A2', 'Period: ' . $start_date . ' to ' . $end_date);
        $sheet->mergeCells('A2:F2');
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        // Report type
        $report_type = '';
        switch ($check_type) {
            case 'issue': $report_type = 'Issue Check Report'; break;
            case 'receive': $report_type = 'Receive Check Report'; break;
            case 'both': $report_type = 'Issue & Receive Summary Report'; break;
        }
        $sheet->setCellValue('A3', 'Report Type: ' . $report_type);
        $sheet->mergeCells('A3:F3');
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $row = 5;
        
        // Load data based on check type
        switch ($check_type) {
            case 'issue':
                if ($material_type === 'strips') {
                    $data = $this->Payment_check_model->get_issue_check_strips_report($start_date, $end_date);
                    $title = 'ISSUE CHECK DETAILS - STRIPS';
                } elseif ($material_type === 'logs') {
                    $data = $this->Payment_check_model->get_issue_check_logs_report($start_date, $end_date);
                    $title = 'ISSUE CHECK DETAILS - LOGS';
                } else {
                    $data = $this->Payment_check_model->get_combined_issue_report($start_date, $end_date);
                    $title = 'ISSUE CHECK DETAILS - ALL MATERIALS';
                }
                
                $sheet->setCellValue('A' . $row, $title);
                $sheet->mergeCells('A' . $row . ':F' . $row);
                $sheet->getStyle('A' . $row)->getFont()->setBold(true);
                $row++;
                
                // Headers
                $headers = ['Issue No', 'Issue Date', 'Ref No', 'Payment Mode', 'Amount (LKR)', 'Checked By'];
                $col = 'A';
                foreach ($headers as $header) {
                    $sheet->setCellValue($col . $row, $header);
                    $col++;
                }
                $sheet->getStyle('A' . $row . ':F' . $row)->getFont()->setBold(true);
                $row++;
                
                // Data
                $total = 0;
                foreach ($data as $item) {
                    $sheet->setCellValue('A' . $row, $item->issue_no);
                    $sheet->setCellValue('B' . $row, $item->issue_date);
                    $sheet->setCellValue('C' . $row, $item->ref_no);
                    $sheet->setCellValue('D' . $row, $item->payment_method);
                    $sheet->setCellValue('E' . $row, $item->payment_amount);
                    $sheet->setCellValue('F' . $row, $item->checked_by);
                    $total += floatval($item->payment_amount);
                    $row++;
                }
                
                // Total
                $sheet->setCellValue('A' . $row, 'TOTAL ISSUE CHECK AMOUNT:');
                $sheet->mergeCells('A' . $row . ':D' . $row);
                $sheet->setCellValue('E' . $row, $total);
                $sheet->getStyle('A' . $row . ':F' . $row)->getFont()->setBold(true);
                break;
                
            case 'receive':
                $data = $this->Payment_check_model->get_receive_check_report($start_date, $end_date);
                
                $sheet->setCellValue('A' . $row, 'RECEIVE CHECK DETAILS');
                $sheet->mergeCells('A' . $row . ':F' . $row);
                $sheet->getStyle('A' . $row)->getFont()->setBold(true);
                $row++;
                
                // Headers
                $headers = ['Receive No', 'Receive Date', 'Ref No', 'Payment Mode', 'Amount (LKR)', 'Checked By'];
                $col = 'A';
                foreach ($headers as $header) {
                    $sheet->setCellValue($col . $row, $header);
                    $col++;
                }
                $sheet->getStyle('A' . $row . ':F' . $row)->getFont()->setBold(true);
                $row++;
                
                // Data
                $total = 0;
                foreach ($data as $item) {
                    $sheet->setCellValue('A' . $row, $item->receive_no);
                    $sheet->setCellValue('B' . $row, $item->receive_date);
                    $sheet->setCellValue('C' . $row, $item->ref_no);
                    $sheet->setCellValue('D' . $row, $item->payment_method);
                    $sheet->setCellValue('E' . $row, $item->payment_amount);
                    $sheet->setCellValue('F' . $row, $item->checked_by);
                    $total += floatval($item->payment_amount);
                    $row++;
                }
                
                // Total
                $sheet->setCellValue('A' . $row, 'TOTAL RECEIVE CHECK AMOUNT:');
                $sheet->mergeCells('A' . $row . ':D' . $row);
                $sheet->setCellValue('E' . $row, $total);
                $sheet->getStyle('A' . $row . ':F' . $row)->getFont()->setBold(true);
                break;
                
            case 'both':
                $row = $this->export_both_reports($sheet, $start_date, $end_date);
                break;
        }
        
        // Auto-size columns
        foreach(range('A','F') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }
        
        // Set file name
        $filename = 'Payment_Check_Report_' . date('Ymd_His') . '.xls';
        
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        $writer->save('php://output');
    }
    
    /**
     * Export both issue and receive reports
     */
    private function export_both_reports($sheet, $start_date, $end_date) {
        $row = 5;
        
        // ISSUE REPORT
        $issue_data = $this->Payment_check_model->get_combined_issue_report($start_date, $end_date);
        
        $sheet->setCellValue('A' . $row, 'ISSUE CHECK SUMMARY');
        $sheet->mergeCells('A' . $row . ':F' . $row);
        $sheet->getStyle('A' . $row)->getFont()->setBold(true);
        $row++;
        
        // Issue headers
        $headers = ['Issue No', 'Date', 'Ref No', 'Payment Mode', 'Amount (LKR)', 'Checked By'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . $row, $header);
            $col++;
        }
        $sheet->getStyle('A' . $row . ':F' . $row)->getFont()->setBold(true);
        $row++;
        
        // Issue data
        $issue_total = 0;
        foreach ($issue_data as $item) {
            $sheet->setCellValue('A' . $row, $item->issue_no);
            $sheet->setCellValue('B' . $row, $item->issue_date);
            $sheet->setCellValue('C' . $row, $item->ref_no);
            $sheet->setCellValue('D' . $row, $item->payment_method);
            $sheet->setCellValue('E' . $row, $item->payment_amount);
            $sheet->setCellValue('F' . $row, $item->checked_by);
            $issue_total += floatval($item->payment_amount);
            $row++;
        }
        
        // Issue total
        $sheet->setCellValue('A' . $row, 'TOTAL ISSUE:');
        $sheet->mergeCells('A' . $row . ':D' . $row);
        $sheet->setCellValue('E' . $row, $issue_total);
        $sheet->getStyle('A' . $row . ':F' . $row)->getFont()->setBold(true);
        $row += 2;
        
        // RECEIVE REPORT
        $receive_data = $this->Payment_check_model->get_receive_check_report($start_date, $end_date);
        
        $sheet->setCellValue('A' . $row, 'RECEIVE CHECK SUMMARY');
        $sheet->mergeCells('A' . $row . ':F' . $row);
        $sheet->getStyle('A' . $row)->getFont()->setBold(true);
        $row++;
        
        // Receive headers
        $headers = ['Receive No', 'Date', 'Ref No', 'Payment Mode', 'Amount (LKR)', 'Checked By'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . $row, $header);
            $col++;
        }
        $sheet->getStyle('A' . $row . ':F' . $row)->getFont()->setBold(true);
        $row++;
        
        // Receive data
        $receive_total = 0;
        foreach ($receive_data as $item) {
            $sheet->setCellValue('A' . $row, $item->receive_no);
            $sheet->setCellValue('B' . $row, $item->receive_date);
            $sheet->setCellValue('C' . $row, $item->ref_no);
            $sheet->setCellValue('D' . $row, $item->payment_method);
            $sheet->setCellValue('E' . $row, $item->payment_amount);
            $sheet->setCellValue('F' . $row, $item->checked_by);
            $receive_total += floatval($item->payment_amount);
            $row++;
        }
        
        // Receive total
        $sheet->setCellValue('A' . $row, 'TOTAL RECEIVE:');
        $sheet->mergeCells('A' . $row . ':D' . $row);
        $sheet->setCellValue('E' . $row, $receive_total);
        $sheet->getStyle('A' . $row . ':F' . $row)->getFont()->setBold(true);
        $row++;
        
        // Summary
        $row++;
        $sheet->setCellValue('A' . $row, 'SUMMARY');
        $sheet->mergeCells('A' . $row . ':F' . $row);
        $sheet->getStyle('A' . $row)->getFont()->setBold(true);
        $row++;
        
        $sheet->setCellValue('A' . $row, 'Total Issue Payments:');
        $sheet->setCellValue('E' . $row, $issue_total);
        $row++;
        
        $sheet->setCellValue('A' . $row, 'Total Receive Payments:');
        $sheet->setCellValue('E' . $row, $receive_total);
        $row++;
        
        $sheet->setCellValue('A' . $row, 'Net Cash Flow:');
        $sheet->setCellValue('E' . $row, $receive_total - $issue_total);
        $sheet->getStyle('A' . ($row-2) . ':F' . $row)->getFont()->setBold(true);
        
        return $row;
    }
    
    /**
     * Print report
     */
    public function print_report() {
        $data = $this->input->get();
        
        // Load data based on filters
        $check_type = $data['check_type'] ?? 'issue';
        $material_type = $data['material_type'] ?? 'all';
        $start_date = $data['start_date'] ?? date('Y-m-d', strtotime('-30 days'));
        $end_date = $data['end_date'] ?? date('Y-m-d');
        
        switch ($check_type) {
            case 'issue':
                if ($material_type === 'strips') {
                    $data['issue_data'] = $this->Payment_check_model->get_issue_check_strips_report($start_date, $end_date);
                } elseif ($material_type === 'logs') {
                    $data['issue_data'] = $this->Payment_check_model->get_issue_check_logs_report($start_date, $end_date);
                } else {
                    $data['issue_data'] = $this->Payment_check_model->get_combined_issue_report($start_date, $end_date);
                }
                $data['issue_total'] = $this->calculate_total($data['issue_data']);
                break;
                
            case 'receive':
                $data['receive_data'] = $this->Payment_check_model->get_receive_check_report($start_date, $end_date);
                $data['receive_total'] = $this->calculate_total($data['receive_data']);
                break;
                
            case 'both':
                $data['issue_data'] = $this->Payment_check_model->get_combined_issue_report($start_date, $end_date);
                $data['receive_data'] = $this->Payment_check_model->get_receive_check_report($start_date, $end_date);
                $data['issue_total'] = $this->calculate_total($data['issue_data']);
                $data['receive_total'] = $this->calculate_total($data['receive_data']);
                break;
        }
        
        $data['filters'] = [
            'check_type' => $check_type,
            'material_type' => $material_type,
            'start_date' => $start_date,
            'end_date' => $end_date
        ];
        
        $html = $this->load->view('payment_check_print', $data, TRUE);
        
        $this->load->library('pdf');
        $this->pdf->createPDF($html, 'Payment_Check_Report_' . date('Ymd_His'), TRUE, 'A4', 'portrait');
    }
}
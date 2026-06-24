<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment_report extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Payment_report_model');
        $this->load->model('Commeninfo');
        $this->load->library('Pdf');
        date_default_timezone_set('Asia/Colombo');
    }

    /**
     * Main Report Page
     */
    public function index() {
        $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $data['check_types'] = array(
            'ISSUE' => 'Issue Check',
            'RECEIVE' => 'Receive Check', 
            'BOTH' => 'Issue + Receive (All Summary)'
        );
        $data['material_types'] = array(
            'ALL' => 'All Materials',
            'LOGS' => 'Logs',
            'STRIPS' => 'Strips'
        );
        $data['customers'] = $this->Payment_report_model->get_all_customers();
        $data['payment_methods'] = $this->Payment_report_model->get_payment_methods();
        
        // Get filter values
        $data['check_type'] = $this->input->get('check_type') ?: 'BOTH';
        $data['material_type'] = $this->input->get('material_type') ?: 'ALL';
        $data['customer_id'] = $this->input->get('customer_id');
        $data['payment_method'] = $this->input->get('payment_method');
        $data['from_date'] = $this->input->get('from_date') ?: date('Y-m-01');
        $data['to_date'] = $this->input->get('to_date') ?: date('Y-m-d');
        
        // Get report data
        $data['report_data'] = $this->Payment_report_model->get_payment_summary(
            $data['check_type'],
            $data['material_type'],
            $data['from_date'],
            $data['to_date'],
            $data['customer_id']
        );
        
        $this->load->view('payment_report_view', $data);
    }
    
    /**
     * Export to PDF - Issue Payments
     */
    public function export_issue_pdf() {
        $material_type = $this->input->get('material_type') ?: 'ALL';
        $from_date = $this->input->get('from_date');
        $to_date = $this->input->get('to_date');
        
        $issue_payments = $this->Payment_report_model->get_issue_payments($material_type, $from_date, $to_date);
        
        $html = $this->load->view('reports/issue_payments_pdf', array(
            'payments' => $issue_payments,
            'from_date' => $from_date,
            'to_date' => $to_date,
            'material_type' => $material_type
        ), TRUE);
        
        $filename = 'Issue_Payments_' . date('Ymd_His') . '.pdf';
        $this->pdf->createPDF($html, $filename, TRUE, 'A4', 'landscape');
    }
    
    /**
     * Export to PDF - Receive Payments
     */
    public function export_receive_pdf() {
        $customer_id = $this->input->get('customer_id');
        $from_date = $this->input->get('from_date');
        $to_date = $this->input->get('to_date');
        
        $receive_payments = $this->Payment_report_model->get_receive_payments($customer_id, $from_date, $to_date);
        
        // Get customer details
        $customer_name = 'All Customers';
        $customer_code = '';
        if ($customer_id) {
            $this->db->select('customer_name, customer_code');
            $this->db->from('tbl_customer_master');
            $this->db->where('idtbl_customer_master', $customer_id);
            $customer = $this->db->get()->row();
            if ($customer) {
                $customer_name = $customer->customer_name;
                $customer_code = $customer->customer_code;
            }
        }
        
        $html = $this->load->view('reports/receive_payments_pdf', array(
            'payments' => $receive_payments,
            'from_date' => $from_date,
            'to_date' => $to_date,
            'customer_name' => $customer_name,
            'customer_code' => $customer_code
        ), TRUE);
        
        $filename = 'Receive_Payments_' . date('Ymd_His') . '.pdf';
        $this->pdf->createPDF($html, $filename, TRUE, 'A4', 'landscape');
    }
    
    /**
     * Export Full Summary PDF
     */
    public function export_full_summary_pdf() {
        $check_type = $this->input->get('check_type') ?: 'BOTH';
        $material_type = $this->input->get('material_type') ?: 'ALL';
        $from_date = $this->input->get('from_date');
        $to_date = $this->input->get('to_date');
        $customer_id = $this->input->get('customer_id');
        
        $summary = $this->Payment_report_model->get_payment_summary(
            $check_type,
            $material_type,
            $from_date,
            $to_date,
            $customer_id
        );
        
        $html = $this->load->view('reports/full_summary_pdf', array(
            'summary' => $summary,
            'from_date' => $from_date,
            'to_date' => $to_date,
            'check_type' => $check_type,
            'material_type' => $material_type
        ), TRUE);
        
        $filename = 'Payment_Summary_' . date('Ymd_His') . '.pdf';
        $this->pdf->createPDF($html, $filename, TRUE, 'A4', 'landscape');
    }
    
    /**
     * Export to Excel
     */
    public function export_excel() {
        $this->load->library('excel');
        
        $check_type = $this->input->get('check_type') ?: 'BOTH';
        $material_type = $this->input->get('material_type') ?: 'ALL';
        $from_date = $this->input->get('from_date');
        $to_date = $this->input->get('to_date');
        $customer_id = $this->input->get('customer_id');
        
        $summary = $this->Payment_report_model->get_payment_summary(
            $check_type,
            $material_type,
            $from_date,
            $to_date,
            $customer_id
        );
        
        // Create Excel workbook
        $this->excel->setActiveSheetIndex(0);
        $sheet = $this->excel->getActiveSheet();
        $sheet->setTitle('Payment Summary');
        
        // Set headers
        $sheet->setCellValue('A1', 'PAYMENT CHECK SUMMARY REPORT');
        $sheet->setCellValue('A2', 'Period: ' . $from_date . ' to ' . $to_date);
        $sheet->setCellValue('A3', 'Report Type: ' . $check_type);
        $sheet->setCellValue('A4', 'Material Type: ' . $material_type);
        
        // Style headers
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A2:A4')->getFont()->setBold(true);
        
        $row = 6;
        
        // Issue Payments Section
        if (!empty($summary['issue_payments'])) {
            $sheet->setCellValue('A' . $row, 'ISSUE PAYMENTS (Us → Supplier)');
            $sheet->getStyle('A' . $row)->getFont()->setBold(true);
            $row++;
            
            $sheet->setCellValue('A' . $row, 'Check No');
            $sheet->setCellValue('B' . $row, 'Date');
            $sheet->setCellValue('C' . $row, 'Ref No');
            $sheet->setCellValue('D' . $row, 'Supplier');
            $sheet->setCellValue('E' . $row, 'Material Type');
            $sheet->setCellValue('F' . $row, 'Payment Mode');
            $sheet->setCellValue('G' . $row, 'Amount (LKR)');
            $sheet->setCellValue('H' . $row, 'Checked By');
            
            $sheet->getStyle('A' . $row . ':H' . $row)->getFont()->setBold(true);
            $row++;
            
            foreach ($summary['issue_payments'] as $payment) {
                $sheet->setCellValue('A' . $row, $payment['check_no']);
                $sheet->setCellValue('B' . $row, $payment['issue_date']);
                $sheet->setCellValue('C' . $row, $payment['ref_no']);
                $sheet->setCellValue('D' . $row, $payment['supplier_name']);
                $sheet->setCellValue('E' . $row, $payment['material_type']);
                $sheet->setCellValue('F' . $row, $payment['payment_mode']);
                $sheet->setCellValue('G' . $row, $payment['payment_amount']);
                $sheet->setCellValue('H' . $row, $payment['checked_by']);
                $row++;
            }
            
            $sheet->setCellValue('F' . $row, 'TOTAL ISSUE:');
            $sheet->setCellValue('G' . $row, $summary['total_issue']);
            $sheet->getStyle('F' . $row . ':G' . $row)->getFont()->setBold(true);
            $row += 2;
        }
        
        // Receive Payments Section
        if (!empty($summary['receive_payments'])) {
            $sheet->setCellValue('A' . $row, 'RECEIVE PAYMENTS (Customer → Us)');
            $sheet->getStyle('A' . $row)->getFont()->setBold(true);
            $row++;
            
            $sheet->setCellValue('A' . $row, 'Check No');
            $sheet->setCellValue('B' . $row, 'Date');
            $sheet->setCellValue('C' . $row, 'Ref No');
            $sheet->setCellValue('D' . $row, 'Customer');
            $sheet->setCellValue('E' . $row, 'Payment Mode');
            $sheet->setCellValue('F' . $row, 'Amount (LKR)');
            $sheet->setCellValue('G' . $row, 'Checked By');
            
            $sheet->getStyle('A' . $row . ':G' . $row)->getFont()->setBold(true);
            $row++;
            
            foreach ($summary['receive_payments'] as $payment) {
                $sheet->setCellValue('A' . $row, $payment['check_no']);
                $sheet->setCellValue('B' . $row, $payment['receive_date']);
                $sheet->setCellValue('C' . $row, $payment['ref_no']);
                $sheet->setCellValue('D' . $row, $payment['customer_name']);
                $sheet->setCellValue('E' . $row, $payment['payment_mode']);
                $sheet->setCellValue('F' . $row, $payment['payment_amount']);
                $sheet->setCellValue('G' . $row, $payment['checked_by']);
                $row++;
            }
            
            $sheet->setCellValue('E' . $row, 'TOTAL RECEIVE:');
            $sheet->setCellValue('F' . $row, $summary['total_receive']);
            $sheet->getStyle('E' . $row . ':F' . $row)->getFont()->setBold(true);
            $row += 2;
        }
        
        // Summary Section
        $sheet->setCellValue('A' . $row, 'SUMMARY');
        $sheet->getStyle('A' . $row)->getFont()->setBold(true)->setSize(14);
        $row++;
        
        $sheet->setCellValue('A' . $row, 'Total Issue Amount:');
        $sheet->setCellValue('B' . $row, $summary['total_issue']);
        $row++;
        
        $sheet->setCellValue('A' . $row, 'Total Receive Amount:');
        $sheet->setCellValue('B' . $row, $summary['total_receive']);
        $row++;
        
        $sheet->setCellValue('A' . $row, 'Net Cash Flow:');
        $sheet->setCellValue('B' . $row, $summary['net_flow']);
        $sheet->getStyle('A' . $row . ':B' . $row)->getFont()->setBold(true);
        
        // Auto-size columns
        foreach(range('A','H') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }
        
        // Set filename and headers
        $filename = 'Payment_Check_Summary_' . date('Y-m-d_H-i-s') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer = PHPExcel_IOFactory::createWriter($this->excel, 'Excel2007');
        $writer->save('php://output');
    }
}
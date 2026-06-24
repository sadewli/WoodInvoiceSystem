<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class GLreport extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('glreport_model');
        $this->load->library('session');
        
        // Check login
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
    }

    public function index() {
        $data['page_title'] = 'Stock Inflow Report';
        $data['active_menu'] = 'reports';
        
        $this->load->view('templates/header', $data);
        $this->load->view('glreport/view_report');
        $this->load->view('templates/footer');
    }

    public function get_report_data() {
        $month = $this->input->get('month');
        $wood_type = $this->input->get('wood_type');
        
        if (empty($month)) {
            $month = date('Y-m');
        }
        
        $response = array(
            'success' => true,
            'data' => $this->glreport_model->get_stock_inflow_report($month, $wood_type),
            'month' => $month
        );
        
        echo json_encode($response);
    }

    public function export_excel() {
        $month = $this->input->get('month');
        
        if (empty($month)) {
            $month = date('Y-m');
        }
        
        $data = $this->glreport_model->get_stock_inflow_report($month, '');
        
        // Load PHPExcel library
        $this->load->library('Excel');
        
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->getProperties()->setTitle("Stock Inflow Report")
                                    ->setDescription("Logs and GRN Stock Report");
        
        // Set document properties
        $objPHPExcel->getProperties()->setCreator("Wood Management System")
                                     ->setLastModifiedBy("Wood Management System");
        
        // Add data
        $sheet = $objPHPExcel->setActiveSheetIndex(0);
        
        // Title
        $sheet->setCellValue('A1', 'STOCK INFLOW REPORT - ' . date('F Y', strtotime($month)));
        $sheet->mergeCells('A1:G1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        // Logs Summary
        $sheet->setCellValue('A3', 'LOGS STOCK:');
        $sheet->getStyle('A3')->getFont()->setBold(true);
        $sheet->setCellValue('A4', 'Total Logs');
        $sheet->setCellValue('B4', $data['logs_summary']['total_logs']);
        $sheet->setCellValue('A5', 'Total CFT');
        $sheet->setCellValue('B5', number_format($data['logs_summary']['total_cft'], 2));
        $sheet->setCellValue('A6', 'Average Rate');
        $sheet->setCellValue('B6', number_format($data['logs_summary']['avg_rate'], 2));
        $sheet->setCellValue('A7', 'Total Value');
        $sheet->setCellValue('B7', number_format($data['logs_summary']['total_value'], 2));
        
        // GRN Summary
        $sheet->setCellValue('D3', 'GRN STOCK:');
        $sheet->getStyle('D3')->getFont()->setBold(true);
        $sheet->setCellValue('D4', 'Total GRNs');
        $sheet->setCellValue('E4', $data['grn_summary']['total_grns']);
        $sheet->setCellValue('D5', 'Total CFT');
        $sheet->setCellValue('E5', number_format($data['grn_summary']['total_cft'], 2));
        $sheet->setCellValue('D6', 'Average Rate');
        $sheet->setCellValue('E6', number_format($data['grn_summary']['avg_rate'], 2));
        $sheet->setCellValue('D7', 'Total Value');
        $sheet->setCellValue('E7', number_format($data['grn_summary']['total_value'], 2));
        
        // Stock Difference
        $sheet->setCellValue('A9', 'STOCK DIFFERENCE:');
        $sheet->getStyle('A9')->getFont()->setBold(true);
        $sheet->setCellValue('A10', 'CFT Difference (GRN - LOGS)');
        $sheet->setCellValue('B10', number_format($data['stock_difference']['cft_difference'], 2));
        
        // Details Table
        $sheet->setCellValue('A12', 'DETAILS BY WOOD TYPE:');
        $sheet->getStyle('A12')->getFont()->setBold(true);
        
        $headers = array('Wood Type', 'Source', 'Quantity', 'CFT', 'Value');
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '13', $header);
            $sheet->getStyle($col . '13')->getFont()->setBold(true);
            $col++;
        }
        
        $row = 14;
        foreach ($data['details'] as $item) {
            $sheet->setCellValue('A' . $row, $item['wood_type']);
            $sheet->setCellValue('B' . $row, $item['source']);
            $sheet->setCellValue('C' . $row, $item['quantity']);
            $sheet->setCellValue('D' . $row, number_format($item['cft'], 2));
            $sheet->setCellValue('E' . $row, number_format($item['value'], 2));
            $row++;
        }
        
        // Auto size columns
        foreach(range('A','E') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }
        
        // Set file name and headers
        $filename = 'stock_inflow_report_' . $month . '.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $objWriter->save('php://output');
    }

    public function export_pdf() {
        $month = $this->input->get('month');
        
        if (empty($month)) {
            $month = date('Y-m');
        }
        
        $data = $this->glreport_model->get_stock_inflow_report($month, '');
        $data['month_display'] = date('F Y', strtotime($month));
        
        $html = $this->load->view('glreport/pdf_report', $data, TRUE);
        
        // Load PDF library
        $this->load->library('Pdf');
        
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        
        $pdf->SetCreator('Wood Management System');
        $pdf->SetAuthor('Wood Management System');
        $pdf->SetTitle('Stock Inflow Report - ' . $data['month_display']);
        $pdf->SetSubject('Stock Inflow Report');
        
        $pdf->AddPage();
        $pdf->writeHTML($html, true, false, true, false, '');
        
        $pdf->Output('stock_inflow_report_' . $month . '.pdf', 'D');
    }
}
?>
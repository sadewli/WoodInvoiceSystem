<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Production extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $this->load->model('Productioninfo');
        $this->load->library('Pdf');
    }
    
    // ==================================================
    // PAGE VIEWS
    // ==================================================
    
    public function EmployeeReport() {
        $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $data['employees'] = $this->Productioninfo->GetEmployees();
        $data['pallettypes'] = $this->Productioninfo->GetPalletTypes();
        $data['locations'] = $this->Productioninfo->GetLocations();
        $this->load->view('employee_report', $data);
    }
    
    // ==================================================
    // DATA FETCHING FUNCTIONS
    // ==================================================
    
    public function GetEmployeeReportData() {
        header('Content-Type: application/json');
        
        $draw = intval($this->input->post('draw'));
        $start = intval($this->input->post('start'));
        $length = intval($this->input->post('length'));
        $search = $this->input->post('search');
        $order = $this->input->post('order');
        
        $employee_id = $this->input->post('employee_id', true);
        $start_date = $this->input->post('start_date', true);
        $end_date = $this->input->post('end_date', true);
        $pallet_type_id = $this->input->post('pallet_type_id', true);
        $location_id = $this->input->post('location_id', true);
        
        $result = $this->Productioninfo->GetEmployeeReportData(
            $start, 
            $length, 
            $search, 
            $order, 
            $employee_id,
            $start_date,
            $end_date,
            $pallet_type_id,
            $location_id
        );
        
        echo json_encode($result);
    }
    
    public function GetEmployeeDetails() {
        header('Content-Type: application/json');
        
        $employee_id = $this->input->post('employee_id', true);
        $start_date = $this->input->post('start_date', true);
        $end_date = $this->input->post('end_date', true);
        $pallet_type_id = $this->input->post('pallet_type_id', true);
        $location_id = $this->input->post('location_id', true);
        
        $result = $this->Productioninfo->GetEmployeeProductionDetails(
            $employee_id,
            $start_date,
            $end_date,
            $pallet_type_id,
            $location_id
        );
        
        echo json_encode($result);
    }
    
    // ==================================================
    // EXPORT FUNCTIONS
    // ==================================================
    
    public function ExportExcel() {
        $employee_id = $this->input->get('employee_id', true);
        $start_date = $this->input->get('start_date', true);
        $end_date = $this->input->get('end_date', true);
        $pallet_type_id = $this->input->get('pallet_type_id', true);
        $location_id = $this->input->get('location_id', true);
        
        // Load PHPExcel library
        require_once APPPATH . 'libraries/PHPExcel.php';
        
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        $sheet = $objPHPExcel->getActiveSheet();
        
        // Set title
        $sheet->setCellValue('A1', 'Employee Production Report');
        $sheet->setCellValue('A2', 'Date Range: ' . $start_date . ' to ' . $end_date);
        $sheet->setCellValue('A3', 'Generated: ' . date('Y-m-d H:i:s'));
        
        // Set headers
        $sheet->setCellValue('A5', 'No');
        $sheet->setCellValue('B5', 'Employee ID');
        $sheet->setCellValue('C5', 'Employee Name');
        $sheet->setCellValue('D5', 'Total Pallets');
        $sheet->setCellValue('E5', 'Production Count');
        
        // Get data
        $data = $this->Productioninfo->GetEmployeeReportForExcel(
            $employee_id,
            $start_date,
            $end_date,
            $pallet_type_id,
            $location_id
        );
        
        // Add data rows
        $row = 6;
        $total = 0;
        foreach ($data as $index => $item) {
            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, $item['employee_id']);
            $sheet->setCellValue('C' . $row, $item['employee_name']);
            $sheet->setCellValue('D' . $row, $item['total_qty']);
            $sheet->setCellValue('E' . $row, $item['production_count']);
            $total += $item['total_qty'];
            $row++;
        }
        
        // Add total row
        $sheet->setCellValue('C' . $row, 'GRAND TOTAL');
        $sheet->setCellValue('D' . $row, $total);
        
        // Style
        $sheet->getStyle('A1:E5')->getFont()->setBold(true);
        $sheet->getStyle('A' . $row . ':E' . $row)->getFont()->setBold(true);
        
        $filename = 'Employee_Report_' . date('Ymd_His') . '.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $objWriter->save('php://output');
    }
    
    public function ExportPDF() {
        $employee_id = $this->input->get('employee_id', true);
        $start_date = $this->input->get('start_date', true);
        $end_date = $this->input->get('end_date', true);
        $pallet_type_id = $this->input->get('pallet_type_id', true);
        $location_id = $this->input->get('location_id', true);
        
        $data = $this->Productioninfo->GetEmployeeReportForPDF(
            $employee_id,
            $start_date,
            $end_date,
            $pallet_type_id,
            $location_id
        );
        
        $html = $this->load->view('reports/employee_report_pdf', $data, true);
        $filename = 'Employee_Report_' . date('Ymd_His') . '.pdf';
        
        $this->pdf->createPDF($html, $filename, true, 'A4', 'portrait');
    }
    
    public function EmployeeDetailsPDF($employee_id = null) {
        // If employee_id not in URL, get from GET
        if (!$employee_id) {
            $employee_id = $this->input->get('employee_id', true);
        }
        
        $start_date = $this->input->get('start_date', true);
        $end_date = $this->input->get('end_date', true);
        $pallet_type_id = $this->input->get('pallet_type_id', true);
        $location_id = $this->input->get('location_id', true);
        
        // Get employee details data
        $result = $this->Productioninfo->GetEmployeeProductionDetails(
            $employee_id,
            $start_date,
            $end_date,
            $pallet_type_id,
            $location_id
        );
        
        if ($result['success']) {
            $html = $this->load->view('reports/employee_details_pdf', $result, true);
            $filename = 'Employee_' . str_replace(' ', '_', $result['data']['employee_name']) . '_Report_' . date('Ymd_His') . '.pdf';
            
            $this->pdf->createPDF($html, $filename, true, 'A4', 'portrait');
        } else {
            show_error('Employee data not found');
        }
    }
    
    // ==================================================
    // VIEW EMPLOYEE DETAILS PAGE (NEW FUNCTION)
    // ==================================================
    
    public function ViewEmployeeDetails($employee_id = null) {
        // If employee_id not in URL, get from GET
        if (!$employee_id) {
            $employee_id = $this->input->get('employee_id', true);
        }
        
        $start_date = $this->input->get('start_date', true);
        $end_date = $this->input->get('end_date', true);
        $pallet_type_id = $this->input->get('pallet_type_id', true);
        $location_id = $this->input->get('location_id', true);
        
        // Get employee details data
        $result = $this->Productioninfo->GetEmployeeProductionDetails(
            $employee_id,
            $start_date,
            $end_date,
            $pallet_type_id,
            $location_id
        );
        
        if ($result['success']) {
            $data['employee_data'] = $result;
            $data['filters'] = array(
                'start_date' => $start_date,
                'end_date' => $end_date,
                'pallet_type_id' => $pallet_type_id,
                'location_id' => $location_id
            );
            $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
            
            $this->load->view('employee_details_view', $data);
        } else {
            show_error('Employee data not found');
        }
    }
    


    




    public function GetEmployeeReportSummary() {
        header('Content-Type: application/json');
        
        try {
            $employee_id = $this->input->post('employee_id');
            $start_date = $this->input->post('start_date');
            $end_date = $this->input->post('end_date');
            $pallet_type_id = $this->input->post('pallet_type_id');
            $location_id = $this->input->post('location_id');
            
            $result = $this->Productioninfo->GetEmployeeReportSummary(
                $employee_id,
                $start_date,
                $end_date,
                $pallet_type_id,
                $location_id
            );
            
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    

    
public function GetEmployeeReportSummaryData() {
    header('Content-Type: application/json');
    
    try {
        $draw = intval($this->input->post('draw'));
        $start = intval($this->input->post('start'));
        $length = intval($this->input->post('length'));
        $search = $this->input->post('search');
        $order = $this->input->post('order');
        
        $employee_id = $this->input->post('employee_id');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $pallet_type_id = $this->input->post('pallet_type_id');
        $location_id = $this->input->post('location_id');
        $group_by = $this->input->post('group_by');
        
        $result = $this->Productioninfo->GetEmployeeReportSummaryData(
            $start, 
            $length, 
            $search, 
            $order, 
            $employee_id,
            $start_date,
            $end_date,
            $pallet_type_id,
            $location_id,
            $group_by
        );
        
        $response = array(
            "draw" => $draw,
            "recordsTotal" => $result['total_records'],
            "recordsFiltered" => $result['total_filtered'],
            "data" => $result['data'],
            "summary" => $result['summary']
        );
        
        echo json_encode($response);
        
    } catch (Exception $e) {
        $response = array(
            "draw" => isset($draw) ? $draw : 0,
            "recordsTotal" => 0,
            "recordsFiltered" => 0,
            "data" => array(),
            "error" => "Error: " . $e->getMessage()
        );
        echo json_encode($response);
    }
}

public function GetEmployeeDetailedReport() {
    header('Content-Type: application/json');
    
    try {
        $employee_id = $this->input->post('employee_id');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $pallet_type_id = $this->input->post('pallet_type_id');
        $location_id = $this->input->post('location_id');
        $detailed = $this->input->post('detailed');
        
        $result = $this->Productioninfo->GetEmployeeDetailedReport(
            $employee_id,
            $start_date,
            $end_date,
            $pallet_type_id,
            $location_id,
            $detailed
        );
        
        echo json_encode($result);
        
    } catch (Exception $e) {
        echo json_encode(array(
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ));
    }
}

public function ExportEmployeeReport() {
    $employee_id = $this->input->post('employee_id');
    $start_date = $this->input->post('start_date');
    $end_date = $this->input->post('end_date');
    $pallet_type_id = $this->input->post('pallet_type_id');
    $location_id = $this->input->post('location_id');
    $export_type = $this->input->post('export_type');
    
    $result = $this->Productioninfo->ExportEmployeeReport(
        $employee_id,
        $start_date,
        $end_date,
        $pallet_type_id,
        $location_id,
        $export_type
    );
    
    // Handle Excel export
    // This would generate Excel file
}
    // ==================================================
    // PAGE VIEW FUNCTIONS
    // ==================================================
    
    public function ProductionList() {
        $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $data['employees'] = $this->Productioninfo->GetEmployees();
        $data['pallettypes'] = $this->Productioninfo->GetPalletTypes();
        $data['locations'] = $this->Productioninfo->GetLocations();
        $this->load->view('production_list', $data);
    }
    
    public function ProductionEntry() {
        $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $data['employees'] = $this->Productioninfo->GetEmployees();
        $data['pallettypes'] = $this->Productioninfo->GetPalletTypes();
        $data['locations'] = $this->Productioninfo->GetLocations();
        $this->load->view('production_entry', $data);
    }
    

    
    public function FinishedInventory() {
        $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $data['locations'] = $this->Productioninfo->GetLocations();
        $data['employees'] = $this->Productioninfo->GetEmployees();
        $data['pallettypes'] = $this->Productioninfo->GetPalletTypes();
        $this->load->view('finished_inventory', $data);
    }
    
    public function ProductionHistory() {
        $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $data['employees'] = $this->Productioninfo->GetEmployees();
        $data['pallettypes'] = $this->Productioninfo->GetPalletTypes();
        $data['locations'] = $this->Productioninfo->GetLocations();
        $this->load->view('production_history', $data);
    }
    
    // ==================================================
    // PRODUCTION LIST DATATABLE
    // ==================================================
    
    public function GetProductionList() {
        header('Content-Type: application/json');
        
        try {
            $draw = intval($this->input->post('draw'));
            $start = intval($this->input->post('start'));
            $length = intval($this->input->post('length'));
            $search = $this->input->post('search');
            $order = $this->input->post('order');
            
            $result = $this->Productioninfo->GetProductionListDatatable($start, $length, $search, $order);
            
            $response = array(
                "draw" => $draw,
                "recordsTotal" => $result['total_records'],
                "recordsFiltered" => $result['total_filtered'],
                "data" => $result['data']
            );
            
            echo json_encode($response);
            
        } catch (Exception $e) {
            $response = array(
                "draw" => isset($draw) ? $draw : 0,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => array(),
                "error" => "Error: " . $e->getMessage()
            );
            echo json_encode($response);
        }
    }
    
    // ==================================================
    // GET PRODUCTION BY ID (EDIT & VIEW)
    // ==================================================
    
    public function GetProductionById() {
        header('Content-Type: application/json');
        
        try {
            $id = $this->input->post('id');
            $action = $this->input->post('action') ?: 'edit';
            
            if (empty($id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Production ID is required!'
                ));
                return;
            }
            
            $result = $this->Productioninfo->GetProductionById($id, $action);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    // ==================================================
    // UPDATE PRODUCTION FUNCTION
    // ==================================================
    
    public function UpdateProduction() {
        header('Content-Type: application/json');
        
        try {
            $edit_id = $this->input->post('edit_id');
            $production_date = $this->input->post('edit_production_date');
            $employee_id = $this->input->post('edit_employee_id');
            $pallet_type_id = $this->input->post('edit_pallet_type_id');
            $location_id = $this->input->post('edit_location_id');
            $pallet_qty = $this->input->post('edit_pallet_qty');
            $status = $this->input->post('edit_status');
            $production_id = $this->input->post('production_id');
            
            if (empty($edit_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Edit ID is required!'
                ));
                return;
            }
            
            if (empty($production_date) || empty($employee_id) || 
                empty($pallet_type_id) || empty($location_id) || empty($pallet_qty) || empty($status)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'All fields are required!'
                ));
                return;
            }
            
            $production_data = array(
                'production_date' => $production_date,
                'employee_id' => $employee_id,
                'pallet_type_id' => $pallet_type_id,
                'pallet_qty' => $pallet_qty,
                'status' => $status,
                'updatedatetime' => date('Y-m-d H:i:s')
            );
            
            $result = $this->Productioninfo->UpdateProduction($edit_id, $production_data, $location_id, $production_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error updating production: ' . $e->getMessage()
            ));
        }
    }
    
    // ==================================================
    // STATUS CHANGE FUNCTION
    // ==================================================
    
    public function UpdateProductionStatus() {
        header('Content-Type: application/json');
        
        try {
            $id = $this->input->post('id');
            $production_id = $this->input->post('production_id');
            $status = $this->input->post('status');
            
            if (empty($id) || empty($production_id) || empty($status)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Required parameters are missing!'
                ));
                return;
            }
            
            $result = $this->Productioninfo->UpdateProductionStatus($id, $status);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    // ==================================================
    // DELETE PRODUCTION FUNCTION
    // ==================================================
    
    public function DeleteProduction() {
        header('Content-Type: application/json');
        
        try {
            $id = $this->input->post('id');
            $production_id = $this->input->post('production_id');
            
            if (empty($id) || empty($production_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Required parameters are missing!'
                ));
                return;
            }
            
            $result = $this->Productioninfo->DeleteProduction($id, $production_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    // ==================================================
    // PRODUCTION CRUD FUNCTIONS
    // ==================================================

    public function CheckProductionID() {
        $production_id = $this->input->post('production_id');
        $result = $this->Productioninfo->CheckProductionIDExists($production_id);
        echo json_encode($result);
    }
    
    public function GenerateProductionID() {
        $this->Productioninfo->GenerateProductionID();
    }
    
    public function SaveProduction() {
        $result = $this->Productioninfo->SaveProduction();
        echo json_encode($result);
    }
    
    // ==================================================
    // EMPLOYEE REPORT FUNCTIONS
    // ==================================================

  

    
    // ==================================================
    // FINISHED INVENTORY FUNCTIONS
    // ==================================================
    
    public function GetFinishStock() {
        $result = $this->Productioninfo->GetFinishStock();
        echo json_encode($result);
    }
    
    public function UpdateStockLocation() {
        header('Content-Type: application/json');
        
        try {
            $stock_id = $this->input->post('stock_id');
            $location_id = $this->input->post('location_id');
            
            if (empty($stock_id) || empty($location_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Stock ID and Location are required!'
                ));
                return;
            }
            
            $result = $this->Productioninfo->UpdateStockLocation($stock_id, $location_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function DispatchStock() {
        header('Content-Type: application/json');
        
        try {
            $stock_id = $this->input->post('stock_id');
            $dispatch_qty = $this->input->post('dispatch_qty');
            $customer_id = $this->input->post('customer_id');
            $dispatch_date = $this->input->post('dispatch_date');
            
            if (empty($stock_id) || empty($dispatch_qty) || empty($customer_id) || empty($dispatch_date)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'All fields are required!'
                ));
                return;
            }
            
            $result = $this->Productioninfo->DispatchStock($stock_id, $dispatch_qty, $customer_id, $dispatch_date);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    // ==================================================
    // UTILITY FUNCTIONS
    // ==================================================
    
    public function ViewProduction($id) {
        $data['production'] = $this->Productioninfo->GetProductionDetails($id);
        $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $this->load->view('view_production', $data);
    }
}
?>
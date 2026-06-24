<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stock extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Stock_model');
        $this->load->model('Commeninfo');
        date_default_timezone_set('Asia/Colombo');
    }

    public function index() {
        // Check menu privileges
        $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        $month = $this->input->get('month') ?: date('Y-m');
        
        // Get stock data
        $stock_data = $this->Stock_model->get_monthly_stock_data($month);
        
        // Merge all data
        $data = array_merge($data, $stock_data);
        
        $data['month'] = $month;
        $data['available_years'] = $this->Stock_model->get_available_years();
        
        // Calculate privilege checks for this page
        $data['addcheck'] = $this->checkprivilege($data['menuaccess'], 18, 1);
        $data['editcheck'] = $this->checkprivilege($data['menuaccess'], 18, 2);
        $data['statuscheck'] = $this->checkprivilege($data['menuaccess'], 18, 3);
        $data['deletecheck'] = $this->checkprivilege($data['menuaccess'], 18, 4);

        // Check for flash messages and pass to view
        $data['flash_message'] = $this->session->flashdata('info');
        $data['flash_success'] = $this->session->flashdata('success');
        $data['flash_error'] = $this->session->flashdata('error');
        $data['flash_warning'] = $this->session->flashdata('warning');

        $this->load->view('stock_view', $data);
    }

    // Helper function to check privileges
    private function checkprivilege($arraymenu, $menuID, $type) {
        foreach($arraymenu as $array) {
            if(isset($array->menuid) && $array->menuid == $menuID) {
                if($type == 1) {
                    return $array->add;
                } else if($type == 2) {
                    return $array->edit;
                } else if($type == 3) {
                    return $array->statuschange;
                } else if($type == 4) {
                    return $array->remove;
                }
            }
        }
        return 0;
    }

    public function save_monthly_stock() {
        header('Content-Type: application/json');
        
        $month_year = $this->input->post('month_year');
        
        if (empty($month_year)) {
            echo json_encode(['status' => 'error', 'message' => 'Month is required']);
            return;
        }

        // Get current stock data
        $stock_data = $this->Stock_model->get_monthly_stock_data($month_year);
        
        $grn_total_internal = $stock_data['totals']['grn_total_internal'];
        $grn_total_external = $stock_data['totals']['grn_total_external'];
        $invoice_total = $stock_data['totals']['invoice_total'];
        $pallet_total = $stock_data['totals']['pallet_total'];

        try {
            $result = $this->Stock_model->save_monthly_stock(
                $month_year, 
                $grn_total_internal,
                $grn_total_external,
                $invoice_total, 
                $pallet_total
            );
            
            if ($result) {
                // Set success flash data
                $this->session->set_flashdata('success', 'Monthly stock saved successfully!');
                echo json_encode(['status' => 'success', 'message' => 'Monthly stock saved successfully!']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Error saving monthly stock']);
            }
        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }

    // Debug function to check data
    public function debug() {
        $month = $this->input->get('month') ?: date('Y-m');
        
        echo "<h2>Debug Information for: $month</h2>";
        
        // Test database connections
        echo "<h3>Database Records Count:</h3>";
        $counts = $this->Stock_model->test_database_connections();
        echo "GRN Records: " . $counts['grn'] . "<br>";
        echo "Invoice Records: " . $counts['invoice'] . "<br>";
        echo "Pallet Records: " . $counts['pallet'] . "<br>";
        
        // Test individual queries
        echo "<h3>GRN Internal Data:</h3>";
        $grn_internal = $this->Stock_model->get_grn_stock($month, 'internal');
        echo "GRN Internal Records Found: " . count($grn_internal) . "<br>";
        print_r($grn_internal);
        
        echo "<h3>GRN External Data:</h3>";
        $grn_external = $this->Stock_model->get_grn_stock($month, 'external');
        echo "GRN External Records Found: " . count($grn_external) . "<br>";
        print_r($grn_external);
        
        echo "<h3>Invoice Data:</h3>";
        $invoice_data = $this->Stock_model->get_invoice_stock($month);
        echo "Invoice Records Found: " . count($invoice_data) . "<br>";
        print_r($invoice_data);
        
        echo "<h3>Pallet Data:</h3>";
        $pallet_data = $this->Stock_model->get_pallet_stock($month);
        echo "Pallet Records Found: " . count($pallet_data) . "<br>";
        print_r($pallet_data);
    }
}
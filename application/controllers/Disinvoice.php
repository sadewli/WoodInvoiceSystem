<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Disinvoice extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $this->load->model('Disinvoiceinfo');
        
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
    }
    // Controller එකට මේ function එක add කරන්න
public function EditInvoice($id) {
    $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
    $data['invoice'] = $this->Disinvoiceinfo->GetInvoiceById($id);
    $data['customers'] = $this->Disinvoiceinfo->GetCustomers();
    $this->load->view('edit_disinvoice', $data);
}

public function UpdateInvoice() {
    header('Content-Type: application/json');
    
    try {
        $invoice_id = $this->input->post('invoice_id', TRUE);
        
        if (empty($invoice_id)) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Invoice ID is required'
            ));
            return;
        }
        
        // Get invoice data
        $invoice_data = json_decode($this->input->post('invoice_data', TRUE), true);
        
        if (empty($invoice_data)) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Invoice data is required'
            ));
            return;
        }
        
        // Calculate tax and SS amounts if needed
        if (isset($invoice_data['tax_id']) && !empty($invoice_data['tax_id'])) {
            $tax_info = $this->Disinvoiceinfo->GetTaxById($invoice_data['tax_id']);
            if ($tax_info) {
                // You need to calculate based on existing items total
                $current_total = $this->Disinvoiceinfo->GetInvoiceTotalAmount($invoice_id);
                $invoice_data['tax_amount'] = ($current_total * $tax_info->rate) / 100;
            }
        }
        
        if (isset($invoice_data['ss_id']) && !empty($invoice_data['ss_id'])) {
            $ss_info = $this->Disinvoiceinfo->GetSSById($invoice_data['ss_id']);
            if ($ss_info) {
                $current_total = $this->Disinvoiceinfo->GetInvoiceTotalAmount($invoice_id);
                $invoice_data['ss_amount'] = ($current_total * $ss_info->rate) / 100;
            }
        }
        
        $result = $this->Disinvoiceinfo->UpdateInvoice($invoice_id, $invoice_data, []);
        echo json_encode($result);
        
    } catch (Exception $e) {
        echo json_encode(array(
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ));
    }
}
    public function InvoiceList() {
        $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $data['customers'] = $this->Disinvoiceinfo->GetCustomers();
        $this->load->view('disinvoice_list', $data);
    }
    
    public function NewInvoice() {
        $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $data['customers'] = $this->Disinvoiceinfo->GetCustomers();
        $this->load->view('disinvoice_form', $data);
    }
    
    public function ViewInvoice($id) {
        $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $data['invoice'] = $this->Disinvoiceinfo->GetInvoiceById($id);
        $this->load->view('view_disinvoice', $data);
    }
    
    public function PrintInvoice($id) {
        $data['invoice'] = $this->Disinvoiceinfo->GetInvoiceById($id);
        $this->load->view('print_disinvoice', $data);
    }
    
    // ==================================================
    // PAYMENT FUNCTIONS
    // ==================================================
    
    public function GetInvoicePaymentDetails() {
        header('Content-Type: application/json');
        
        try {
            $invoice_id = $this->input->get('invoice_id', TRUE);
            
            if (empty($invoice_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Invoice ID is required'
                ));
                return;
            }
            
            $result = $this->Disinvoiceinfo->GetInvoicePaymentSummary($invoice_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function GetPaginatedPaymentHistory() {
        header('Content-Type: application/json');
        
        try {
            $invoice_id = $this->input->get('invoice_id', TRUE);
            $page = $this->input->get('page', TRUE) ?: 1;
            $per_page = $this->input->get('per_page', TRUE) ?: 5;
            
            if (empty($invoice_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Invoice ID is required'
                ));
                return;
            }
            
            $result = $this->Disinvoiceinfo->GetPaginatedPaymentHistory($invoice_id, $per_page, $per_page * ($page - 1));
            $total_records = $this->Disinvoiceinfo->CountPaymentHistory($invoice_id);
            $total_pages = ceil($total_records / $per_page);
            
            $response = array(
                'success' => true,
                'data' => $result,
                'pagination' => array(
                    'current_page' => intval($page),
                    'per_page' => intval($per_page),
                    'total_records' => intval($total_records),
                    'total_pages' => intval($total_pages)
                )
            );
            
            echo json_encode($response);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function SaveInvoicePayment() {
        header('Content-Type: application/json');
        
        try {
            $result = $this->Disinvoiceinfo->SavePayment();
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function EditInvoicePayment() {
        header('Content-Type: application/json');
        
        try {
            $payment_id = $this->input->post('payment_id', TRUE);
            
            if (empty($payment_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Payment ID is required'
                ));
                return;
            }
            
            $payment = $this->Disinvoiceinfo->GetPaymentById($payment_id);
            
            if (!$payment) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Payment record not found'
                ));
                return;
            }
            
            $response = array(
                'success' => true,
                'payment' => $payment
            );
            
            echo json_encode($response);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function UpdateInvoicePayment() {
        header('Content-Type: application/json');
        
        try {
            $result = $this->Disinvoiceinfo->UpdatePaymentProcess();
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function DeleteInvoicePayment() {
        header('Content-Type: application/json');
        
        try {
            $payment_id = $this->input->post('payment_id', TRUE);
            
            if (empty($payment_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Payment ID is required'
                ));
                return;
            }
            
            $result = $this->Disinvoiceinfo->DeletePayment($payment_id);
            
            if ($result) {
                echo json_encode(array(
                    'success' => true,
                    'message' => 'Payment deleted successfully'
                ));
            } else {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Failed to delete payment'
                ));
            }
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    // ==================================================
    // AJAX FUNCTIONS
    // ==================================================
    
    public function GetCustomerDraftDispatches() {
        header('Content-Type: application/json');
        
        try {
            $customer_id = $this->input->post('customer_id');
            
            $result = $this->Disinvoiceinfo->GetCustomerDraftDispatches($customer_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function GetDispatchWithQuotationPrices() {
        header('Content-Type: application/json');
        
        try {
            $dispatch_id = $this->input->post('dispatch_id');
            
            if (empty($dispatch_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Dispatch ID is required!'
                ));
                return;
            }
            
            $result = $this->Disinvoiceinfo->GetDispatchWithQuotationPrices($dispatch_id);
            
            // Add dispatch info to response
            if ($result['success']) {
                $dispatch_info = $this->Disinvoiceinfo->GetDispatchBasicInfo($dispatch_id);
                if ($dispatch_info) {
                    $result['dispatch_info'] = $dispatch_info;
                }
            }
            
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function SaveDispatchInvoice() {
        header('Content-Type: application/json');
        
        try {
            // Get POST data
            $post_data = $this->input->post();
            
            // Debug log
            error_log('=== SAVE INVOICE CONTROLLER ===');
            error_log('POST data: ' . print_r($post_data, true));
            
            // Check if we have invoice_data as JSON string
            if (isset($post_data['invoice_data']) && is_string($post_data['invoice_data'])) {
                $invoice_data = json_decode($post_data['invoice_data'], true);
            } else {
                $invoice_data = isset($post_data['invoice_data']) ? $post_data['invoice_data'] : [];
            }
            
            // Check if we have invoice_items as JSON string
            if (isset($post_data['invoice_items']) && is_string($post_data['invoice_items'])) {
                $invoice_items = json_decode($post_data['invoice_items'], true);
            } else {
                $invoice_items = isset($post_data['invoice_items']) ? $post_data['invoice_items'] : [];
            }
            
            // Debug log
            error_log('Invoice Data: ' . print_r($invoice_data, true));
            error_log('Invoice Items count: ' . count($invoice_items));
            
            if (empty($invoice_data) || !isset($invoice_data['dispatch_ids'])) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Required invoice data is missing!'
                ));
                return;
            }
            
            // Call model function
            $result = $this->Disinvoiceinfo->SaveDispatchInvoiceNew($invoice_data, $invoice_items);
            echo json_encode($result);
            
        } catch (Exception $e) {
            error_log('Controller Error: ' . $e->getMessage());
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function CheckDispatchInvoiced() {
        header('Content-Type: application/json');
        
        try {
            $dispatch_id = $this->input->post('dispatch_id');
            
            if (empty($dispatch_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Dispatch ID is required!'
                ));
                return;
            }
            
            $result = $this->Disinvoiceinfo->CheckDispatchInvoiced($dispatch_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function GetInvoiceList() {
        header('Content-Type: application/json');
        
        try {
            $draw = intval($this->input->post('draw'));
            $start = intval($this->input->post('start'));
            $length = intval($this->input->post('length'));
            $search = $this->input->post('search');
            $order = $this->input->post('order');
            
            $result = $this->Disinvoiceinfo->GetInvoiceListDatatable($start, $length, $search, $order);
            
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
    
    public function GetCustomerDetails() {
        header('Content-Type: application/json');
        
        try {
            $customer_id = $this->input->post('customer_id');
            $result = $this->Disinvoiceinfo->GetCustomerDetails($customer_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function DeleteInvoice() {
        header('Content-Type: application/json');
        
        try {
            $invoice_id = $this->input->post('invoice_id');
            
            if (empty($invoice_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Invoice ID is required!'
                ));
                return;
            }
            
            $result = $this->Disinvoiceinfo->DeleteInvoice($invoice_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function GetTaxOptions() {
        header('Content-Type: application/json');
        try {
            $result = $this->Disinvoiceinfo->GetTaxOptions();
            echo json_encode($result);
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function GetSSOptions() {
        header('Content-Type: application/json');
        try {
            $result = $this->Disinvoiceinfo->GetSSOptions();
            echo json_encode($result);
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function TestConnection() {
        header('Content-Type: application/json');
        echo json_encode(array(
            'success' => true,
            'message' => 'Controller is working!',
            'timestamp' => date('Y-m-d H:i:s')
        ));
    }
}
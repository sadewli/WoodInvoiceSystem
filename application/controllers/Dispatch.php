<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Dispatch extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $this->load->model('Dispatchinfo');
        
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
    }

    public function GetDeliveryPOrderItemsForDispatch() {
    header('Content-Type: application/json');
    
    try {
        $porder_id = $this->input->post('porder_id');
        $dispatch_date = $this->input->post('dispatch_date');
        $use_date_filter = $this->input->post('use_date_filter');
        
        if (empty($porder_id)) {
            echo json_encode(array(
                'success' => false,
                'message' => 'PO Reference ID is required!'
            ));
            return;
        }
        
        $result = $this->Dispatchinfo->GetDeliveryPOrderItemsForDispatch(
            $porder_id, 
            $dispatch_date, 
            $use_date_filter
        );
        echo json_encode($result);
        
    } catch (Exception $e) {
        echo json_encode(array(
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ));
    }
}

    // ==================================================
    // NEW FUNCTIONS FOR DATE FILTERS AND STATUS UPDATES
    // ==================================================

    public function GetPOOrdersByDate() {
        header('Content-Type: application/json');
        
        try {
            $customer_id = $this->input->post('customer_id');
            $selected_date = $this->input->post('selected_date');
            
            if (empty($customer_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Customer ID is required!'
                ));
                return;
            }
            
            $result = $this->Dispatchinfo->GetPOOrdersByDate($customer_id, $selected_date);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }

    public function UpdatePOrderStatus() {
        header('Content-Type: application/json');
        
        try {
            $porder_ids = $this->input->post('porder_ids');
            $new_status = $this->input->post('new_status');
            
            if (empty($porder_ids)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'PO Reference IDs are required!'
                ));
                return;
            }
            
            $result = $this->Dispatchinfo->UpdatePOrderStatus($porder_ids, $new_status);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }

    public function UpdatePOOrderStatus() {
        header('Content-Type: application/json');
        
        try {
            $po_order_ids = $this->input->post('po_order_ids');
            $new_status = $this->input->post('new_status');
            
            if (empty($po_order_ids)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'PO Order IDs are required!'
                ));
                return;
            }
            
            $result = $this->Dispatchinfo->UpdatePOOrderStatus($po_order_ids, $new_status);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }

    public function GetDeliveryPOrderItemDate() {
        header('Content-Type: application/json');
        
        try {
            $delivery_porder_detail_id = $this->input->post('delivery_porder_detail_id');
            
            if (empty($delivery_porder_detail_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Delivery PO Detail ID is required!'
                ));
                return;
            }
            
            $result = $this->Dispatchinfo->GetDeliveryPOrderItemDate($delivery_porder_detail_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }

    // ==================================================
    // EXISTING FUNCTIONS (KEPT AS IS)
    // ==================================================
    
    public function GetPODetails() {
        header('Content-Type: application/json');
        
        try {
            $po_order_id = $this->input->post('po_order_id');
            $result = $this->Dispatchinfo->GetPODetails($po_order_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }

    public function GetPOrderFullDetails() {
        header('Content-Type: application/json');
        
        try {
            $porder_id = $this->input->post('porder_id');
            $result = $this->Dispatchinfo->GetDeliveryPOrderDetails($porder_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }

    public function GetPOrderDetailsForDate() {
        header('Content-Type: application/json');
        
        try {
            $porder_id = $this->input->post('porder_id');
            $dispatch_date = $this->input->post('dispatch_date');
            
            $result = $this->Dispatchinfo->GetDeliveryPOrderItemsForDate($porder_id, $dispatch_date);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }

    public function GetDeliveryPOrders() {
        header('Content-Type: application/json');
        
        try {
            $customer_id = $this->input->post('customer_id');
            $result = $this->Dispatchinfo->GetDeliveryPOrders($customer_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }

    public function GetDeliveryPOrdersByDate() {
        header('Content-Type: application/json');
        
        try {
            $customer_id = $this->input->post('customer_id');
            $selected_date = $this->input->post('selected_date');
            
            if (empty($customer_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Customer ID is required!'
                ));
                return;
            }
            
            $result = $this->Dispatchinfo->GetDeliveryPOrdersByDate($customer_id, $selected_date);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }

    public function UpdateDeliveryPOrderDate() {
        header('Content-Type: application/json');
        
        try {
            $delivery_porder_detail_id = $this->input->post('delivery_porder_detail_id');
            $new_date = $this->input->post('new_date');
            $dispatch_id = $this->input->post('dispatch_id');
            $reason = $this->input->post('reason');
            
            if (empty($delivery_porder_detail_id) || empty($new_date)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Required parameters are missing!'
                ));
                return;
            }
            
            $result = $this->Dispatchinfo->UpdateDeliveryPOrderDate(
                $delivery_porder_detail_id, 
                $new_date, 
                $dispatch_id, 
                $reason
            );
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }

    public function GetDeliveryPOrderDateHistory() {
        header('Content-Type: application/json');
        
        try {
            $delivery_porder_detail_id = $this->input->post('delivery_porder_detail_id');
            
            if (empty($delivery_porder_detail_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Delivery PO detail ID is required!'
                ));
                return;
            }
            
            $result = $this->Dispatchinfo->GetDeliveryPOrderDateHistory($delivery_porder_detail_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }

    // ==================================================
    // OTHER EXISTING FUNCTIONS (KEPT AS IS)
    // ==================================================
    
    public function EditDispatch($id) {
        if (!$this->checkMenuAccess('Dispatch')) {
            redirect('login');
        }
        
        $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $data['dispatch'] = $this->Dispatchinfo->GetDispatchById($id);
        $data['customers'] = $this->Dispatchinfo->GetCustomers();
        
        if (!$data['dispatch']) {
            show_404();
        }
        
        $this->load->view('edit_dispatch', $data);
    }
    
    public function GetDispatchDataForEdit() {
        header('Content-Type: application/json');
        
        try {
            $id = $this->input->post('dispatch_id');
            
            if (empty($id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Dispatch ID is required!'
                ));
                return;
            }
            
            $dispatch = $this->Dispatchinfo->GetDispatchById($id);
            
            if ($dispatch) {
                echo json_encode(array(
                    'success' => true,
                    'data' => $dispatch
                ));
            } else {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Dispatch not found!'
                ));
            }
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function UpdateDispatch() {
        if (!$this->checkMenuAccess('Dispatch')) {
            echo json_encode(['success' => false, 'message' => 'Access denied']);
            return;
        }
        
        header('Content-Type: application/json');
        
        try {
            $dispatch_id = $this->input->post('dispatch_id');
            $dispatch_data = json_decode($this->input->post('dispatch_data'), true);
            
            if (empty($dispatch_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Dispatch ID is required!'
                ));
                return;
            }
            
            if (empty($dispatch_data)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Dispatch data is required!'
                ));
                return;
            }
            
            $result = $this->Dispatchinfo->UpdateDispatch($dispatch_id, $dispatch_data);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function UpdateDispatchItems() {
        if (!$this->checkMenuAccess('Dispatch')) {
            echo json_encode(['success' => false, 'message' => 'Access denied']);
            return;
        }
        
        header('Content-Type: application/json');
        
        try {
            $dispatch_id = $this->input->post('dispatch_id');
            $dispatch_items = json_decode($this->input->post('dispatch_items'), true);
            
            if (empty($dispatch_id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Dispatch ID is required!'
                ));
                return;
            }
            
            $result = $this->Dispatchinfo->UpdateDispatchItems($dispatch_id, $dispatch_items);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function GetPOOrdersForEdit() {
        header('Content-Type: application/json');
        
        try {
            $customer_id = $this->input->post('customer_id');
            $current_po_ids = $this->input->post('current_po_ids') ? explode(',', $this->input->post('current_po_ids')) : [];
            
            $result = $this->Dispatchinfo->GetPOOrders($customer_id);
            
            if ($result['success'] && !empty($result['data'])) {
                // Mark selected PO orders
                foreach ($result['data'] as &$po) {
                    $po['selected'] = in_array($po['idtbl_po_order'], $current_po_ids);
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
    
    public function GetPOrdersForEdit() {
        header('Content-Type: application/json');
        
        try {
            $customer_id = $this->input->post('customer_id');
            $current_porder_ids = $this->input->post('current_porder_ids') ? explode(',', $this->input->post('current_porder_ids')) : [];
            
            $result = $this->Dispatchinfo->GetDeliveryPOrders($customer_id);
            
            if ($result['success'] && !empty($result['data'])) {
                // Mark selected PO references
                foreach ($result['data'] as &$porder) {
                    $porder['selected'] = in_array($porder['idtbl_delivery_porder'], $current_porder_ids);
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
    
    private function checkMenuAccess($menuName) {
        // Add your access control logic here
        return true;
    }

    public function GenerateAdvicePDF($dispatch_id) {
        if (!$this->checkMenuAccess('Dispatch')) {
            show_error('Access denied', 403);
        }
        
        $this->load->library('Pdf');
        $dispatch = $this->Dispatchinfo->GetDispatchById($dispatch_id);
        
        if (!$dispatch) {
            show_404();
        }
        
        $data = array('dispatch' => $dispatch);
        $html = $this->load->view('dispatch/advice_note_pdf', $data, TRUE);
        
        $filename = 'Advice_Note_' . $dispatch->dispatch_no . '_' . date('Ymd_His') . '.pdf';
        
        $this->pdf->createPDF($html, $filename, true, 'A4', 'portrait');
    }
    
    public function GenerateDeliveryPDF($dispatch_id) {
        if (!$this->checkMenuAccess('Dispatch')) {
            show_error('Access denied', 403);
        }
        
        $this->load->library('Pdf');
        $dispatch = $this->Dispatchinfo->GetDispatchById($dispatch_id);
        
        if (!$dispatch) {
            show_404();
        }
        
        $data = array('dispatch' => $dispatch);
        $html = $this->load->view('dispatch/delivery_note_pdf', $data, TRUE);
        
        $filename = 'Delivery_Note_' . $dispatch->dispatch_no . '_' . date('Ymd_His') . '.pdf';
        
        $this->pdf->createPDF($html, $filename, true, 'A4', 'portrait');
    }
    
    public function DownloadAllPDFs($dispatch_id) {
        if (!$this->checkMenuAccess('Dispatch')) {
            show_error('Access denied', 403);
        }
        
        $this->load->library('zip');
        $dispatch = $this->Dispatchinfo->GetDispatchById($dispatch_id);
        
        if (!$dispatch) {
            show_error('Dispatch not found', 404);
        }
        
        $this->load->library('Pdf');
        $advice_data = array('dispatch' => $dispatch);
        $advice_html = $this->load->view('dispatch/advice_note_pdf', $advice_data, TRUE);
        $advice_pdf = $this->pdf->createPDF($advice_html, '', false, 'A4', 'portrait');
        
        $delivery_data = array('dispatch' => $dispatch);
        $delivery_html = $this->load->view('dispatch/delivery_note_pdf', $delivery_data, TRUE);
        $delivery_pdf = $this->pdf->createPDF($delivery_html, '', false, 'A4', 'portrait');
        
        $zipname = 'Dispatch_' . $dispatch->dispatch_no . '_Documents.zip';
        
        $this->zip->add_data('Advice_Note_' . $dispatch->dispatch_no . '.pdf', $advice_pdf);
        $this->zip->add_data('Delivery_Note_' . $dispatch->dispatch_no . '.pdf', $delivery_pdf);
        
        $this->zip->download($zipname);
    }
    
    public function GetDispatchList() {
        header('Content-Type: application/json');
        
        try {
            $draw = intval($this->input->post('draw'));
            $start = intval($this->input->post('start'));
            $length = intval($this->input->post('length'));
            $search = $this->input->post('search');
            $order = $this->input->post('order');
            
            $global_search = $this->input->post('global_search');
            $start_date = $this->input->post('start_date');
            $end_date = $this->input->post('end_date');
            $customer_filter = $this->input->post('customer_filter');
            $status_filter = $this->input->post('status_filter');
            
            $result = $this->Dispatchinfo->GetDispatchListDatatable(
                $start, $length, $search, $order, 
                $global_search, $start_date, $end_date, 
                $customer_filter, $status_filter
            );
            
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
    
    public function DispatchList() {
        if (!$this->checkMenuAccess('Dispatch')) {
            redirect('login');
        }
        
        $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $data['customers'] = $this->Dispatchinfo->GetCustomers();
        $this->load->view('dispatch_list', $data);
    }
    
    public function NewDispatch() {
        if (!$this->checkMenuAccess('Dispatch')) {
            redirect('login');
        }
        
        $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $data['customers'] = $this->Dispatchinfo->GetCustomers();
        $this->load->view('dispatch_form', $data);
    }
    
    public function SaveDispatch() {
        if (!$this->checkMenuAccess('Dispatch')) {
            echo json_encode(['success' => false, 'message' => 'Access denied']);
            return;
        }
        
        header('Content-Type: application/json');
        
        try {
            $dispatch_data = $this->input->post('dispatch_data');
            $dispatch_items = $this->input->post('dispatch_items');
            
            if (empty($dispatch_data)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Required dispatch data is missing!'
                ));
                return;
            }
            
            $result = $this->Dispatchinfo->SaveDispatch($dispatch_data, $dispatch_items);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function GetDispatchByIdAjax() {
        header('Content-Type: application/json');
        
        try {
            $id = $this->input->post('id');
            
            if (empty($id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Dispatch ID is required!'
                ));
                return;
            }
            
            $result = $this->Dispatchinfo->GetDispatchById($id);
            
            if ($result) {
                echo json_encode(array(
                    'success' => true,
                    'data' => $result
                ));
            } else {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Dispatch not found!'
                ));
            }
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function UpdateDispatchStatus() {
        header('Content-Type: application/json');
        
        try {
            $dispatch_id = $this->input->post('dispatch_id');
            $status = $this->input->post('status');
            
            if (empty($dispatch_id) || empty($status)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Required parameters are missing!'
                ));
                return;
            }
            
            $result = $this->Dispatchinfo->UpdateDispatchStatus($dispatch_id, $status);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function DeleteDispatch() {
        if (!$this->checkMenuAccess('Dispatch')) {
            echo json_encode(['success' => false, 'message' => 'Access denied']);
            return;
        }
        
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
            
            $result = $this->Dispatchinfo->DeleteDispatch($dispatch_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function BulkUpdateStatus() {
        header('Content-Type: application/json');
        
        try {
            $dispatch_ids = $this->input->post('dispatch_ids');
            $status = $this->input->post('status');
            
            if (empty($dispatch_ids)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'No dispatch orders selected!'
                ));
                return;
            }
            
            $result = $this->Dispatchinfo->BulkUpdateStatus($dispatch_ids, $status);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function BulkDeleteDispatch() {
        header('Content-Type: application/json');
        
        try {
            $dispatch_ids = $this->input->post('dispatch_ids');
            
            if (empty($dispatch_ids)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'No dispatch orders selected!'
                ));
                return;
            }
            
            $result = $this->Dispatchinfo->BulkDeleteDispatch($dispatch_ids);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function GenerateDispatchNo() {
        header('Content-Type: application/json');
        $result = $this->Dispatchinfo->GenerateDispatchNo();
        echo json_encode($result);
    }
    
    public function ViewDispatch($id) {
        if (!$this->checkMenuAccess('Dispatch')) {
            redirect('login');
        }
        
        $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $data['dispatch'] = $this->Dispatchinfo->GetDispatchById($id);
        $this->load->view('view_dispatch', $data);
    }
    
    public function GetDispatchListSimple($global_search = '', $start_date = '', $end_date = '', $customer_filter = '', $status_filter = '') {
        try {
            $this->db->select("
                dm.idtbl_dispatch_master,
                dm.dispatch_no,
                DATE(dm.dispatch_date) as dispatch_date,
                cm.customer_name,
                dm.vehicle_no,
                dm.driver_name,
                dm.total_pallets,
                dm.total_qty,
                dm.status,
                dm.insertdatetime,
                dm.remarks,
                dm.po_order_id,
                dm.porder_id
            ");
            
            $this->db->from('tbl_dispatch_master dm');
            $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = dm.customer_id', 'left');
            $this->db->where('dm.delete_status', 0);
            
            if (!empty($global_search)) {
                $this->db->group_start();
                $this->db->like('dm.dispatch_no', $global_search);
                $this->db->or_like('cm.customer_name', $global_search);
                $this->db->or_like('dm.vehicle_no', $global_search);
                $this->db->or_like('dm.driver_name', $global_search);
                $this->db->or_like('dm.remarks', $global_search);
                $this->db->group_end();
            }
            
            if (!empty($start_date)) {
                $this->db->where('DATE(dm.dispatch_date) >=', $start_date);
            }
            if (!empty($end_date)) {
                $this->db->where('DATE(dm.dispatch_date) <=', $end_date);
            }
            
            if (!empty($customer_filter) && $customer_filter != 'all') {
                $this->db->where('dm.customer_id', $customer_filter);
            }
            
            if (!empty($status_filter) && $status_filter != 'all') {
                $this->db->where('dm.status', $status_filter);
            }
            
            $this->db->order_by('dm.insertdatetime', 'DESC');
            
            $query = $this->db->get();
            $data = $query->result_array();
            
            $this->db->select('COUNT(*) as total');
            $this->db->from('tbl_dispatch_master dm');
            $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = dm.customer_id', 'left');
            $this->db->where('dm.delete_status', 0);
            
            if (!empty($global_search)) {
                $this->db->group_start();
                $this->db->like('dm.dispatch_no', $global_search);
                $this->db->or_like('cm.customer_name', $global_search);
                $this->db->or_like('dm.vehicle_no', $global_search);
                $this->db->or_like('dm.driver_name', $global_search);
                $this->db->or_like('dm.remarks', $global_search);
                $this->db->group_end();
            }
            
            if (!empty($start_date)) {
                $this->db->where('DATE(dm.dispatch_date) >=', $start_date);
            }
            if (!empty($end_date)) {
                $this->db->where('DATE(dm.dispatch_date) <=', $end_date);
            }
            
            if (!empty($customer_filter) && $customer_filter != 'all') {
                $this->db->where('dm.customer_id', $customer_filter);
            }
            
            if (!empty($status_filter) && $status_filter != 'all') {
                $this->db->where('dm.status', $status_filter);
            }
            
            $count_query = $this->db->get();
            $total_row = $count_query->row();
            $total_records = $total_row ? $total_row->total : 0;
            
            $formatted_data = array();
            foreach ($data as $row) {
                $formatted_data[] = array(
                    'idtbl_dispatch_master' => $row['idtbl_dispatch_master'] ?? 0,
                    'dispatch_no' => $row['dispatch_no'] ?? '',
                    'dispatch_date' => $row['dispatch_date'] ?? '',
                    'customer_name' => $row['customer_name'] ?? '',
                    'vehicle_no' => $row['vehicle_no'] ?? '',
                    'driver_name' => $row['driver_name'] ?? '',
                    'total_pallets' => $row['total_pallets'] ?? 0,
                    'total_qty' => $row['total_qty'] ?? 0,
                    'status' => $row['status'] ?? 0,
                    'insertdatetime' => $row['insertdatetime'] ?? '',
                    'remarks' => $row['remarks'] ?? '',
                    'po_order_id' => $row['po_order_id'] ?? '',
                    'porder_id' => $row['porder_id'] ?? ''
                );
            }
            
            return array(
                'data' => $formatted_data,
                'total_records' => $total_records
            );
            
        } catch (Exception $e) {
            return array(
                'data' => array(),
                'total_records' => 0,
                'error' => $e->getMessage()
            );
        }
    }

    public function TestDispatchAPI() {
        header('Content-Type: application/json');
        
        $test_data = array(
            array(
                'idtbl_dispatch_master' => 1,
                'dispatch_no' => 'DISP-202601001',
                'dispatch_date' => '2026-01-29',
                'customer_name' => 'Test Customer 1',
                'vehicle_no' => 'ABC-123',
                'driver_name' => 'John Doe',
                'total_pallets' => 10,
                'total_qty' => 100,
                'status' => 1
            ),
            array(
                'idtbl_dispatch_master' => 2,
                'dispatch_no' => 'DISP-202601002',
                'dispatch_date' => '2026-01-28',
                'customer_name' => 'Test Customer 2',
                'vehicle_no' => 'XYZ-789',
                'driver_name' => 'Jane Smith',
                'total_pallets' => 5,
                'total_qty' => 50,
                'status' => 4
            )
        );
        
        echo json_encode(array(
            'success' => true,
            'data' => $test_data,
            'recordsTotal' => 2,
            'recordsFiltered' => 2,
            'message' => 'Test data loaded successfully'
        ));
    }
    
    public function GetMultiplePODetails() {
        header('Content-Type: application/json');
        
        try {
            $po_order_ids = $this->input->post('po_order_ids');
            $porder_ids = $this->input->post('porder_ids');
            
            if (is_string($po_order_ids)) {
                $po_order_ids = explode(',', $po_order_ids);
            }
            if (is_string($porder_ids)) {
                $porder_ids = explode(',', $porder_ids);
            }
            
            $po_order_ids = array_filter(array_map('intval', $po_order_ids));
            $porder_ids = array_filter(array_map('intval', $porder_ids));
            
            $all_items = [];
            
            if (!empty($po_order_ids)) {
                foreach ($po_order_ids as $po_order_id) {
                    $po_items = $this->Dispatchinfo->GetPODetails($po_order_id);
                    if ($po_items['success'] && !empty($po_items['data'])) {
                        foreach ($po_items['data'] as $item) {
                            $item['source_type'] = 'po_order';
                            $item['source_id'] = $po_order_id;
                            $all_items[] = $item;
                        }
                    }
                }
            }
            
            if (!empty($porder_ids)) {
                $dispatch_date = $this->input->post('dispatch_date');
                foreach ($porder_ids as $porder_id) {
                    $porder_items = $this->Dispatchinfo->GetDeliveryPOrderItemsForDate($porder_id, $dispatch_date);
                    if ($porder_items['success'] && !empty($porder_items['data'])) {
                        foreach ($porder_items['data'] as $item) {
                            $item['source_type'] = 'po_reference';
                            $item['source_id'] = $porder_id;
                            $all_items[] = $item;
                        }
                    }
                }
            }
            
            return array(
                'success' => true,
                'data' => $all_items,
                'po_order_count' => count($po_order_ids),
                'porder_count' => count($porder_ids),
                'total_items' => count($all_items)
            );
            
        } catch (Exception $e) {
            return array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            );
        }
    }
    
    public function DispatchEntry() {
        $this->NewDispatch();
    }
    
    public function GetDispatchSummary() {
        header('Content-Type: application/json');
        
        try {
            $start_date = $this->input->post('start_date');
            $end_date = $this->input->post('end_date');
            $customer_id = $this->input->post('customer_id');
            
            $result = $this->Dispatchinfo->GetDispatchSummary($start_date, $end_date, $customer_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function GetPOOrders() {
        header('Content-Type: application/json');
        
        try {
            $customer_id = $this->input->post('customer_id');
            $result = $this->Dispatchinfo->GetPOOrders($customer_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function GetCustomerDeliveryLocations() {
        header('Content-Type: application/json');
        
        try {
            $customer_id = $this->input->post('customer_id');
            $result = $this->Dispatchinfo->GetCustomerDeliveryLocations($customer_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function GetDispatchById() {
        header('Content-Type: application/json');
        
        try {
            $id = $this->input->post('id');
            
            if (empty($id)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Dispatch ID is required!'
                ));
                return;
            }
            
            $result = $this->Dispatchinfo->GetDispatchById($id);
            
            if ($result) {
                echo json_encode($result);
            } else {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Dispatch not found!'
                ));
            }
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function GetCustomerDetails() {
        header('Content-Type: application/json');
        
        try {
            $customer_id = $this->input->post('customer_id');
            $result = $this->Dispatchinfo->GetCustomerDetails($customer_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function GetDeliveryPOrderDetails() {
        header('Content-Type: application/json');
        
        try {
            $porder_id = $this->input->post('porder_id');
            $result = $this->Dispatchinfo->GetDeliveryPOrderDetails($porder_id);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function GetDeliveryPOrderItemsForDate() {
        header('Content-Type: application/json');
        
        try {
            $porder_id = $this->input->post('porder_id');
            $dispatch_date = $this->input->post('dispatch_date');
            
            $result = $this->Dispatchinfo->GetDeliveryPOrderItemsForDate($porder_id, $dispatch_date);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }

    public function GetAvailableStock() {
        header('Content-Type: application/json');
        
        try {
            $pallet_type_id = $this->input->post('pallet_type_id');
            $location_id = $this->input->post('location_id');
            $search = $this->input->post('search');
            
            $result = $this->Dispatchinfo->GetAvailableStock($pallet_type_id, $location_id, $search);
            echo json_encode($result);
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    public function ExportDispatchList() {
        $this->load->library('excel');
        
        $global_search = $this->input->get('search');
        $start_date = $this->input->get('start_date');
        $end_date = $this->input->get('end_date');
        $customer_filter = $this->input->get('customer_filter');
        $status_filter = $this->input->get('status_filter');
        
        $data = $this->Dispatchinfo->GetDispatchListExport($global_search, $start_date, $end_date, $customer_filter, $status_filter);
        
        $this->excel->setActiveSheetIndex(0);
        $this->excel->getActiveSheet()->setTitle('Dispatch List');
        
        $headers = array(
            'Dispatch No', 
            'Date', 
            'Customer', 
            'Vehicle No', 
            'Driver Name', 
            'Total Pallets', 
            'Total Qty', 
            'Status', 
            'PO Reference',
            'Created Date'
        );
        $this->excel->getActiveSheet()->fromArray($headers, NULL, 'A1');
        
        $row = 2;
        foreach ($data as $dispatch) {
            $status_text = '';
            switch ($dispatch->status) {
                case 1: $status_text = 'Draft'; break;
                case 2: $status_text = 'Confirmed'; break;
                case 3: $status_text = 'Loading'; break;
                case 4: $status_text = 'Dispatched'; break;
                case 5: $status_text = 'Delivered'; break;
                case 6: $status_text = 'Cancelled'; break;
                case 7: $status_text = 'Deleted'; break;
                default: $status_text = 'Unknown';
            }
            
            $this->excel->getActiveSheet()->setCellValue('A' . $row, $dispatch->dispatch_no);
            $this->excel->getActiveSheet()->setCellValue('B' . $row, $dispatch->dispatch_date);
            $this->excel->getActiveSheet()->setCellValue('C' . $row, $dispatch->customer_name);
            $this->excel->getActiveSheet()->setCellValue('D' . $row, $dispatch->vehicle_no);
            $this->excel->getActiveSheet()->setCellValue('E' . $row, $dispatch->driver_name);
            $this->excel->getActiveSheet()->setCellValue('F' . $row, $dispatch->total_pallets);
            $this->excel->getActiveSheet()->setCellValue('G' . $row, $dispatch->total_qty);
            $this->excel->getActiveSheet()->setCellValue('H' . $row, $status_text);
            $this->excel->getActiveSheet()->setCellValue('I' . $row, $dispatch->po_no);
            $this->excel->getActiveSheet()->setCellValue('J' . $row, $dispatch->insertdatetime);
            $row++;
        }
        
        foreach(range('A','J') as $columnID) {
            $this->excel->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
        
        $filename = 'Dispatch_List_' . date('Y-m-d_H-i-s') . '.xls';
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        $objWriter->save('php://output');
    }
    
    public function PrintAdviceNote($dispatch_id) {
        if (!$this->checkMenuAccess('Dispatch')) {
            redirect('login');
        }
        
        $dispatch = $this->Dispatchinfo->GetDispatchById($dispatch_id);
        
        if (!$dispatch) {
            show_error('Dispatch not found', 404);
        }
        
        $data['dispatch'] = $dispatch;
        $this->load->view('dispatch/print_advice_note', $data);
    }
    
    public function PrintDeliveryNote($dispatch_id) {
        if (!$this->checkMenuAccess('Dispatch')) {
            redirect('login');
        }
        
        $dispatch = $this->Dispatchinfo->GetDispatchById($dispatch_id);
        
        if (!$dispatch) {
            show_error('Dispatch not found', 404);
        }
        
        $data['dispatch'] = $dispatch;
        $this->load->view('dispatch/print_delivery_note', $data);
    }
    


    // Add this to your Dispatch controller
public function UpdateDeliveryPOrderDateFromModal() {
    header('Content-Type: application/json');
    
    try {
        $delivery_porder_detail_id = $this->input->post('delivery_porder_detail_id');
        $new_date = $this->input->post('new_date');
        $porder_id = $this->input->post('porder_id');
        $reason = $this->input->post('reason');
        
        if (empty($delivery_porder_detail_id) || empty($new_date)) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Required parameters are missing!'
            ));
            return;
        }
        
        $result = $this->Dispatchinfo->UpdateDeliveryPOrderDateFromModal(
            $delivery_porder_detail_id, 
            $new_date, 
            $porder_id, 
            $reason
        );
        echo json_encode($result);
        
    } catch (Exception $e) {
        echo json_encode(array(
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ));
    }
}



}
?>
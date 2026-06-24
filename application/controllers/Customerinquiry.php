<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Customerinquiry extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Customerinquiryinfo');
        $this->load->model('Customerinfo');
        $this->load->model('Commeninfo');
        $this->load->model('Palletinfo');
    }
    
    public function index(){
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $result['customerlist'] = $this->Customerinfo->GetCustomerList();
        $result['pallettypes'] = $this->Palletinfo->Getpallettypes();

        $this->load->view('customerinquiry',$result);
    }
   
    public function Customerinquiryinsertupdate(){
        $this->Customerinquiryinfo->Customerinquiryinsertupdate();
    }
    
    public function Customerinquiryedit(){
        $this->Customerinquiryinfo->Customerinquiryedit();
    }
    
    public function Customerinquirystatus($x, $y){
        $this->Customerinquiryinfo->Customerinquirystatus($x, $y);
    }
    
    public function Customerinquiryapprove($x){
        $this->Customerinquiryinfo->Customerinquiryapprove($x);
    }
    
    public function Customerinquiryjobedit(){
        $this->Customerinquiryinfo->Customerinquiryjobedit();
    }
    
    public function Customerinquiryjoblistedit(){
        $this->Customerinquiryinfo->Customerinquiryjoblistedit();
    }
    
    public function Customerinquiryviewjoblist(){
        $this->Customerinquiryinfo->Customerinquiryviewjoblist();
    }

    public function get_inquiry_details($id) {
        $this->db->select('ci.*, cm.customer_name');
        $this->db->from('tbl_customer_inquiry_master ci');
        $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = ci.customer_id', 'left');
        $this->db->where('ci.idtbl_customer_inquiry', $id);
        $this->db->where('ci.status !=', 7); // Not deleted
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            $data = $query->row_array();
            $data['inquiry_date'] = date('Y-m-d', strtotime($data['inquiry_date']));
            $data['insertdatetime'] = date('Y-m-d H:i:s', strtotime($data['insertdatetime']));
            
            // Get status text
           // In get_inquiry_details method, update status_map:
$status_map = array(
    1 => 'Pending',
    2 => 'Approved',
    3 => 'Processing',
    4 => 'Dispatched',
    5 => 'Completed',
    6 => 'Cancelled',
    7 => 'Deleted',
    8 => 'Quoted',
    9 => 'INQUIRY_HANDOVER_DELIVERED'
);
            $data['status_text'] = isset($status_map[$data['status']]) ? $status_map[$data['status']] : 'Unknown';
            
            $response = [
                'success' => true,
                'data' => $data
            ];
        } else {
            $response = [
                'success' => false,
                'message' => 'Inquiry not found'
            ];
        }
        
        header('Content-Type: application/json');
        echo json_encode($response);
    }

    // Get all inquiries for DataTable
    public function get_inquiries() {
        $result = $this->Customerinquiryinfo->GetAllCustomerInquiries();
        echo json_encode($result);
    }

    // Get only approved inquiries
    public function get_approved_inquiries() {
        $result = $this->Customerinquiryinfo->GetApprovedCustomerInquiries();
        echo json_encode($result);
    }

    // Update status via AJAX
    public function update_status() {
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        
        if (empty($id) || empty($status)) {
            echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
            return;
        }
        
        $this->db->trans_begin();
        $updatedatetime = date('Y-m-d H:i:s');
        
        $data = array(
            'status' => $status,
            'updatedatetime' => $updatedatetime
        );
        
        $this->db->where('idtbl_customer_inquiry', $id);
        $this->db->update('tbl_customer_inquiry_master', $data);
        
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            echo json_encode(['success' => false, 'message' => 'Failed to update status']);
        } else {
            $this->db->trans_commit();
            echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
        }
    }

    // Delete inquiry
    public function delete_inquiry($id) {
        $this->db->trans_begin();
        $updatedatetime = date('Y-m-d H:i:s');
        
        $data = array(
            'status' => 7, // Deleted
            'updatedatetime' => $updatedatetime
        );
        
        $this->db->where('idtbl_customer_inquiry', $id);
        $this->db->update('tbl_customer_inquiry_master', $data);
        
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            redirect('Customerinquiry');
        } else {
            $this->db->trans_commit();
            redirect('Customerinquiry');
        }
    }

    // Get delivery locations by customer ID (NEW)
    public function get_delivery_locations($customer_id) {
        $this->load->model('Customerinquiryinfo');
        $locations = $this->Customerinquiryinfo->GetDeliveryLocationsByCustomer($customer_id);
        
        header('Content-Type: application/json');
        echo json_encode($locations);
    }

    // Get approved inquiries for quotation (status = 2 and status != 8)
    public function get_approved_inquiries_for_quotation() {
        $result = $this->Customerinquiryinfo->GetApprovedInquiriesForQuotation();
        echo json_encode($result);
    }

    // Update inquiry status to Quoted
    public function update_to_quoted($inquiry_id) {
        $result = $this->Customerinquiryinfo->update_inquiry_to_quoted($inquiry_id);
        echo json_encode(['success' => $result, 'message' => $result ? 'Status updated to Quoted' : 'Failed to update status']);
    }
}
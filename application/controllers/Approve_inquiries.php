<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Approve_inquiries extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Customerinquiryinfo');
        $this->load->model('Commeninfo');
    }
    
    public function index() {
        // Check permissions
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        $this->load->view('approved_inquiries', $result);
    }
   
    // Get approved inquiries via AJAX for DataTable (using scripts file instead)
    public function get_approved_inquiries_ajax() {
        // This is just for backward compatibility - we'll use scripts file
        $response = array(
            'success' => true,
            'message' => 'Use scripts file for DataTable',
            'data' => array()
        );
        echo json_encode($response);
    }
    
    public function get_inquiry_details() {
        $id = $this->input->get('id');
        
        $this->db->select('ci.*, cm.customer_name');
        $this->db->from('tbl_customer_inquiry_master ci');
        $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = ci.customer_id', 'left');
        $this->db->where('ci.idtbl_customer_inquiry', $id);
        $this->db->where('ci.status', 2); // Approved = 2
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            $data = $query->row_array();
            
            // Format dates
            $data['inquiry_date'] = date('Y-m-d', strtotime($data['inquiry_date']));
            $data['insertdatetime'] = date('Y-m-d H:i:s', strtotime($data['insertdatetime']));
            
            // Get status text
            $data['status_text'] = $this->getStatusText($data['status']);
            
            $response = [
                'success' => true,
                'data' => $data
            ];
        } else {
            $response = [
                'success' => false,
                'message' => 'Inquiry not found or not approved'
            ];
        }
        
        header('Content-Type: application/json');
        echo json_encode($response);
    }
    
    public function Customerinquiryviewjoblist() {
        $recordID = $this->input->post('recordID');
        
        if (empty($recordID)) {
            echo '<tr><td colspan="3" class="text-center">No items found</td></tr>';
            return;
        }
        
        $html = '';
        $this->db->select('ci.*, pt.pallet_name, pt.length, pt.width');
        $this->db->from('tbl_customer_inquiry_items ci');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = ci.pallet_type_id', 'left');
        $this->db->where('ci.inquiry_id', $recordID);
        $this->db->where('ci.status', 1); // Active items
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $rowlist) {
                $html .= '
                <tr>
                    <td>' . $rowlist->pallet_name . ' (' . $rowlist->length . '×' . $rowlist->width . ')</td>
                    <td class="text-center"><span class="badge badge-primary">' . $rowlist->quantity . '</span></td>
                    <td>' . ($rowlist->comments ?: '-') . '</td>
                </tr>';
            }
        } else {
            $html = '<tr><td colspan="3" class="text-center">No items found</td></tr>';
        }
        
        echo $html;
    }
    
    // Helper function to get status text
    private function getStatusText($status) {
        $statusMap = array(
            1 => 'Pending',
            2 => 'Approved',
            3 => 'Processing',
            4 => 'Dispatched',
            5 => 'Completed',
            6 => 'Cancelled',
            7 => 'Deleted',
            8 => 'Quoted'
        );
        return isset($statusMap[$status]) ? $statusMap[$status] : 'Unknown';
    }
}
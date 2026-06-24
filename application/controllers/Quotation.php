<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Quotation extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Quotationinfo');
        $this->load->model('Customerinfo');
        $this->load->model('Commeninfo');
        $this->load->model('Customerinquiryinfo');
    }


    public function print_quotation($id) {
    // Get quotation data
    $data_result = $this->Quotationinfo->get_quotation_for_print($id);
    
    if (!$data_result['success']) {
        echo "Error: " . $data_result['message'];
        return;
    }
    
    // Debug output
    echo "<pre>";
    echo "Data loaded successfully!\n";
    echo "Quotation No: " . $data_result['quotation']['quotation_no'] . "\n";
    echo "Customer: " . $data_result['quotation']['customer_name'] . "\n";
    echo "Items Count: " . count($data_result['items']) . "\n";
    echo "</pre>";
    
    // Load the view
    $this->load->view('print_quotation', array(
        'quotation' => $data_result['quotation'],
        'items' => $data_result['items']
    ));
}
   
    
    public function index(){
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $result['approved_inquiries'] = $this->Customerinquiryinfo->GetApprovedInquiriesForQuotation();
        $this->load->view('quotation',$result);
    }
    
    public function get_inquiry_details($id) {
        $data = $this->Quotationinfo->get_inquiry_with_items($id);
        echo json_encode($data);
    }
    
    public function save_quotation() {
        $result = $this->Quotationinfo->save_quotation();
        echo json_encode($result);
    }
    
    public function get_quotation_details($id) {
        $data = $this->Quotationinfo->get_quotation_details($id);
        echo json_encode($data);
    }
    
  
    
    public function delete_quotation($id) {
        $result = $this->Quotationinfo->delete_quotation($id);
        echo json_encode($result);
    }
    
    // === THIS IS WHERE PO CREATION TRIGGERS ===
    public function update_status($id, $status) {
        $result = $this->Quotationinfo->update_quotation_status($id, $status);
        echo json_encode($result);
    }
    
    public function edit_quotation($id) {
        $data = $this->Quotationinfo->get_quotation_details($id);
        echo json_encode($data);
    }
    
    public function update_quotation() {
        $result = $this->Quotationinfo->update_quotation();
        echo json_encode($result);
    }
}
?>
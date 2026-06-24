<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Invoicegrn extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $this->load->model('Invoicegrninfo');
    }
    
    public function Invoicegrnlist(){
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        // Get menu access permissions for Invoice GRN Management
        $menuprivilegearray = $result['menuaccess'];
        
        // Initialize with default values
        $result['addcheck'] = 0;
        $result['editcheck'] = 0;
        $result['statuscheck'] = 0;
        $result['deletecheck'] = 0;
        
        // Check privileges for Invoice GRN Management (assume Menu ID = 15)
        foreach($menuprivilegearray as $menu){
            if($menu->menuid == 15){ // Invoice GRN Management menu ID
                $result['addcheck'] = $menu->add;
                $result['editcheck'] = $menu->edit;
                $result['statuscheck'] = $menu->statuschange;
                $result['deletecheck'] = $menu->remove;
                break;
            }
        }
        
        $this->load->view('invoicegrnlist', $result);
    }
    
    public function Newinvoicegrn(){
        $result['suppliers'] = $this->Invoicegrninfo->Getsuppliers();
        $result['grnlist'] = $this->Invoicegrninfo->Getactvegrnlist();
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $this->load->view('newinvoicegrn', $result);
    }
    
    public function Generateinvoicenumber(){
        $this->Invoicegrninfo->Generateinvoicenumber();
    }
    
    public function Saveinvoicegrn(){
        $result = $this->Invoicegrninfo->Saveinvoicegrn();
        echo json_encode($result);
    }
    
    public function Viewinvoicegrn($id){
        $result['invoicedata'] = $this->Invoicegrninfo->Getinvoicefordisplay($id);
        $result['invoiceitems'] = $this->Invoicegrninfo->Getinvoiceitems($id);
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $this->load->view('viewinvoicegrn', $result);
    }
    
    public function Updateinvoicegrnstatus(){
        $invoiceId = $this->input->post('invoice_id');
        $status = $this->input->post('status');
        
        $result = $this->Invoicegrninfo->Updateinvoicegrnstatus($invoiceId, $status);
        echo json_encode($result);
    }
    
    public function Deleteinvoicegrn(){
        $invoiceId = $this->input->post('invoice_id');
        
        $result = $this->Invoicegrninfo->Deleteinvoicegrn($invoiceId);
        echo json_encode($result);
    }
    
    public function Editinvoicegrn($invoiceId) {
        $result['invoicedata'] = $this->Invoicegrninfo->Getinvoicefordisplay($invoiceId);
        $result['invoiceitems'] = $this->Invoicegrninfo->Getinvoiceitems($invoiceId);
        $result['suppliers'] = $this->Invoicegrninfo->Getsuppliers();
        $result['grnlist'] = $this->Invoicegrninfo->Getactvegrnlist();
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $this->load->view('editinvoicegrn', $result);
    }
    
    public function Updateinvoicegrn() {
        $result = $this->Invoicegrninfo->Updateinvoicegrn();
        echo json_encode($result);
    }
    
    // Get GRN items by GRN ID
    public function Getgrnitems() {
        $grnId = $this->input->post('grn_id');
        $result = $this->Invoicegrninfo->Getgrnitems($grnId);
        echo json_encode($result);
    }
    
    // DataTables server-side processing
    public function Getinvoicegrnlist() {
        // Set headers for JSON response
        header('Content-Type: application/json');
        
        // Get POST data from DataTables
        $draw = $this->input->post('draw');
        $start = $this->input->post('start');
        $length = $this->input->post('length');
        $search = $this->input->post('search');
        $order = $this->input->post('order');
        
        // Get filtered data
        $data = $this->Invoicegrninfo->Getinvoicegrnlist_datatable($start, $length, $search, $order);
        $total_records = $this->Invoicegrninfo->CountAllinvoicegrn();
        $total_filtered = $this->Invoicegrninfo->CountFilteredinvoicegrn($search);
        
        // Prepare response
        $response = array(
            "draw" => intval($draw),
            "recordsTotal" => intval($total_records),
            "recordsFiltered" => intval($total_filtered),
            "data" => $data
        );
        
        echo json_encode($response);
    }
    
    // PDF Generation
    public function Pdf($invoiceId) {
        $this->load->library('pdf');
        
        $invoicedata = $this->Invoicegrninfo->Getinvoicefordisplay($invoiceId);
        $invoiceitems = $this->Invoicegrninfo->Getinvoiceitems($invoiceId);
        
        if (!$invoicedata) {
            show_404();
        }
        
        $data = array(
            'invoice' => $invoicedata,
            'items' => $invoiceitems->result_array()
        );
        
        $html = $this->load->view('invoicegrn_pdf', $data, true);
        
        $this->pdf->generate($html, 'Invoice_GRN_' . $invoicedata->invoice_number . '.pdf');
    }
}
?>
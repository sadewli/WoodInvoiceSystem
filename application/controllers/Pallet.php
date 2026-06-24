<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Pallet extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $this->load->model('Palletinfo');
        
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
    }
    

 // Get GRN Payment Details (AJAX)
    public function GetGRNPaymentDetails() {
        $grn_id = $this->input->get('grn_id', TRUE);
        
        if (empty($grn_id)) {
            echo json_encode(array(
                'success' => false,
                'message' => 'GRN ID is required'
            ));
            return;
        }
        
        $payment_summary = $this->Grinfo->GetGRNPaymentSummary($grn_id);
        $payment_history = $this->Grinfo->GetGRNPaymentHistory($grn_id);
        $payment_methods = $this->Grinfo->GetPaymentMethods();
        
        $response = array(
            'success' => true,
            'payment_summary' => $payment_summary,
            'payment_history' => $payment_history->result_array(),
            'payment_methods' => $payment_methods->result_array()
        );
        
        echo json_encode($response);
    }

    // Save Payment (AJAX)
    public function SavePayment() {
        $result = $this->Grinfo->SavePayment();
        echo json_encode($result);
    }













    // ==================================================
    // PALLET TYPES MANAGEMENT FUNCTIONS
    // ==================================================
    
    public function Pallettypes() {
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $this->load->view('pallet_types', $result);
    }
    
    public function Createpallettype() {
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $this->load->view('create_pallet_type', $result);
    }
    
    public function Savepallettype() {
        $result = $this->Palletinfo->Savepallettype();
        echo json_encode($result);
    }
    
    public function Viewpallettype($id) {
        $result['pallettype'] = $this->Palletinfo->Getpallettypebyid($id);
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $this->load->view('view_pallet_type', $result);
    }
    
    public function Editpallettype($id) {
        $result['pallettype'] = $this->Palletinfo->Getpallettypebyid($id);
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $this->load->view('edit_pallet_type', $result);
    }
    
    public function Updatepallettype() {
        $result = $this->Palletinfo->Updatepallettype();
        echo json_encode($result);
    }
    
    public function Updatepalletstatus($id, $status) {
        $result = $this->Palletinfo->UpdatepallettypeStatus($id, $status);
        echo json_encode($result);
    }
    
    public function Deletepallettype($id) {
        $result = $this->Palletinfo->Deletepallettype($id);
        echo json_encode($result);
    }
    
    public function Getpallettypelist() {
        header('Content-Type: application/json');
        
        $draw = $this->input->post('draw');
        $start = $this->input->post('start');
        $length = $this->input->post('length');
        $search = $this->input->post('search');
        $order = $this->input->post('order');
        
        $data = $this->Palletinfo->Getpallettypelist_datatable($start, $length, $search, $order);
        $total_records = $this->Palletinfo->CountAllpallettypes();
        $total_filtered = $this->Palletinfo->CountFilteredpallettypes($search);
        
        $response = array(
            "draw" => intval($draw),
            "recordsTotal" => intval($total_records),
            "recordsFiltered" => intval($total_filtered),
            "data" => $data
        );
        
        echo json_encode($response);
    }
    
    // ==================================================
    // BUILT PALLETS MANAGEMENT FUNCTIONS
    // ==================================================
    
    public function Builtpallets(){
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $this->load->view('built_pallets', $result);
    }
    
    public function Viewpallet($id){
        $result['pallettdata'] = $this->Palletinfo->Getpalletfordisplay($id);
        $result['palletitems'] = $this->Palletinfo->Getpalletitems($id);
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $this->load->view('view_pallet', $result);
    }
    
     public function Editpallet($id){
        $result['pallettdata'] = $this->Palletinfo->Getpalletfordisplay($id);
        $result['palletitems'] = $this->Palletinfo->Getpalletitems($id);
        $result['pallettypes'] = $this->Palletinfo->Getpallettypes();
        $result['piecetypes'] = $this->Palletinfo->Getpiecetypes();
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $this->load->view('edit_pallet_full', $result);
    }
    
    public function Updatepalletfull(){
        $result = $this->Palletinfo->Updatepalletfull();
        echo json_encode($result);
    }

    public function Getpalletitemsdata($id){
        $items = $this->Palletinfo->Getpalletitemsdata($id);
        echo json_encode($items);
    }

    public function Deletepalletitemfull(){
        $result = $this->Palletinfo->Deletepalletitemfull();
        echo json_encode($result);
    }

    // Pallet Building Functions
    public function Buildpallet(){
        $result['customers'] = $this->Palletinfo->Getcustomers();
        $result['pallettypes'] = $this->Palletinfo->Getpallettypes();
        $result['piecetypes'] = $this->Palletinfo->Getpiecetypes();
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $this->load->view('buildpallet_new', $result);
    }
    
    // Pallet Management Functions
    public function GetPalletDetails($id){
        $result = $this->Palletinfo->GetPalletDetails($id);
        echo json_encode($result);
    }

    public function Deletepallet($id){
        $result = $this->Palletinfo->SoftDeletepallet($id);
        echo json_encode($result);
    }

    public function Generatepalletid(){
        $this->Palletinfo->Generatepalletid();
    }
    
    // Check if Pallet ID already exists
    public function CheckPalletIDExists() {
        $pallet_id = $this->input->post('pallet_id');
        $result = $this->Palletinfo->CheckPalletIDExists($pallet_id);
        echo json_encode($result);
    }
    
    public function Calculatepiececft(){
        $this->Palletinfo->Calculatepiececft();
    }
    
    public function Savepallet(){
        $result = $this->Palletinfo->Savepallet();
        echo json_encode($result);
    }

    public function Getpalletlist() {
        header('Content-Type: application/json');
        
        $draw = $this->input->post('draw');
        $start = $this->input->post('start');
        $length = $this->input->post('length');
        $search = $this->input->post('search');
        $order = $this->input->post('order');
        
        $data = $this->Palletinfo->Getpalletlist_datatable($start, $length, $search, $order);
        $total_records = $this->Palletinfo->CountAllpallets();
        $total_filtered = $this->Palletinfo->CountFilteredpallets($search);
        
        $response = array(
            "draw" => intval($draw),
            "recordsTotal" => intval($total_records),
            "recordsFiltered" => intval($total_filtered),
            "data" => $data
        );
        
        echo json_encode($response);
    }
}
?>
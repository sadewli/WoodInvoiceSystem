<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Itemprice extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Itempriceinfo');
        $this->load->model('Commeninfo');
        $this->load->model('Customerinfo');
        $this->load->model('Palletinfo');
    }
    
    public function index(){
        $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $data['customers'] = $this->Customerinfo->GetCustomerList();
        
        $this->load->view('itemprice', $data);
    }
   
    public function Itempriceinsertupdate(){
        $this->Itempriceinfo->Itempriceinsertupdate();
    }
    
    public function Itempriceedit(){
        $this->Itempriceinfo->Itempriceedit();
    }
    
    public function Itempricestatus($x, $y){
        $this->Itempriceinfo->Itempricestatus($x, $y);
        redirect('Itemprice');
    }
    
    public function GetItemPriceList(){
        $result = $this->Itempriceinfo->GetItemPriceList();
        echo json_encode($result);
    }
    
    // Get approved inquiry pallet types for customer
    public function get_inquiry_pallets($customer_id) {
        $pallets = $this->Itempriceinfo->get_approved_inquiry_pallets($customer_id);
        
        $options = '<option value="">Select Pallet Type</option>';
        foreach ($pallets as $pallet) {
            $options .= '<option value="' . $pallet['idtbl_pallet_types'] . '">' 
                . $pallet['pallet_name'] . ' (' . $pallet['length'] . '×' . $pallet['width'] . ')' 
                . '</option>';
        }
        
        echo $options;
    }
}
?>
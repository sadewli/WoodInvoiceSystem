<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Cuslocation extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $this->load->model('Cuslocationinfo');
    }
    
    // Customer Delivery Locations Management Page
    public function CustomerDeliveryLocations(){
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        $menuprivilegearray = $result['menuaccess'];
        
        $result['addcheck'] = 0;
        $result['editcheck'] = 0;
        $result['statuscheck'] = 0;
        $result['deletecheck'] = 0;
        
        // Assuming Menu ID = 13 for Customer Delivery Locations
        foreach($menuprivilegearray as $menu){
            if($menu->menuid == 13){
                $result['addcheck'] = $menu->add;
                $result['editcheck'] = $menu->edit;
                $result['statuscheck'] = $menu->statuschange;
                $result['deletecheck'] = $menu->remove;
                break;
            }
        }
        
        $this->load->model('Cuslocationinfo');
        $result['customers'] = $this->Cuslocationinfo->GetActiveCustomers();
        
        $this->load->view('customerDeliveryLocations', $result);
    }
    
    // AJAX Functions for Customer Delivery Locations
    public function CustomerLocationInsertUpdate(){
        $this->load->model('Cuslocationinfo');
        $result = $this->Cuslocationinfo->CustomerLocationInsertUpdate();
        echo json_encode($result);
    }
    
    public function CustomerLocationEdit(){
        $this->load->model('Cuslocationinfo');
        $result = $this->Cuslocationinfo->CustomerLocationEdit();
        echo json_encode($result);
    }
    
    public function CustomerLocationStatus(){
        $this->load->model('Cuslocationinfo');
        $recordID = $this->input->post('recordID');
        $type = $this->input->post('type');
        $result = $this->Cuslocationinfo->CustomerLocationStatus($recordID, $type);
        echo json_encode($result);
    }
    
    public function SetDefaultLocation(){
        $this->load->model('Cuslocationinfo');
        $recordID = $this->input->post('recordID');
        $customer_id = $this->input->post('customer_id');
        $result = $this->Cuslocationinfo->SetDefaultLocation($recordID, $customer_id);
        echo json_encode($result);
    }
    
    // Get Active Customers for dropdown
    public function GetActiveCustomers(){
        $this->load->model('Cuslocationinfo');
        $result = $this->Cuslocationinfo->GetActiveCustomers();
        echo json_encode($result);
    }
    
    // Get Locations by Customer ID
    public function GetLocationsByCustomer(){
        $customer_id = $this->input->post('customer_id');
        $this->load->model('Cuslocationinfo');
        $result = $this->Cuslocationinfo->GetLocationsByCustomer($customer_id);
        echo json_encode($result);
    }
}
?>
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Customer extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $this->load->model('Customerinfo');
    }
    
    public function Customermanagement(){
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        // Get menu access permissions for Customer Management (Menu ID = 16)
        $menuprivilegearray = $result['menuaccess'];
        
        // Initialize with default values
        $result['addcheck'] = 0;
        $result['editcheck'] = 0;
        $result['statuscheck'] = 0;
        $result['deletecheck'] = 0;
        
        // Check privileges for Customer Management (Menu ID = 16)
        foreach($menuprivilegearray as $menu){
            if($menu->menuid == 16){ // Customer Management menu ID
                $result['addcheck'] = $menu->add;
                $result['editcheck'] = $menu->edit;
                $result['statuscheck'] = $menu->statuschange;
                $result['deletecheck'] = $menu->remove;
                break;
            }
        }
        
        $this->load->view('customermanagement', $result);
    }
    
    public function Customerinsertupdate(){
        $this->load->model('Customerinfo');
        $result = $this->Customerinfo->Customerinsertupdate();
        echo json_encode($result);
    }
    
    public function Customeredit(){
        $this->load->model('Customerinfo');
        $result = $this->Customerinfo->Customeredit();
        echo json_encode($result);
    }
    
    public function Customerstatus(){
        $this->load->model('Customerinfo');
        $recordID = $this->input->post('recordID');
        $type = $this->input->post('type');
        $result = $this->Customerinfo->Customerstatus($recordID, $type);
        echo json_encode($result);
    }
    
    public function Getcustomerdetails(){
        $this->load->model('Customerinfo');
        $result = $this->Customerinfo->Getcustomerdetails();
        echo json_encode($result);
    }
}
?>
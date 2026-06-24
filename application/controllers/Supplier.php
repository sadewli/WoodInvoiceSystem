<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Supplier extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $this->load->model('Supplierinfo');
    }
    
    public function Suppliermanagement(){
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        // Assuming Menu ID = 11 for Supplier Management (adjust as needed)
        $menuprivilegearray = $result['menuaccess'];
        
        // Initialize with default values
        $result['addcheck'] = 0;
        $result['editcheck'] = 0;
        $result['statuscheck'] = 0;
        $result['deletecheck'] = 0;
        
        // Check privileges for Supplier Management
        foreach($menuprivilegearray as $menu){
            if($menu->menuid == 11){ // Adjust menu ID accordingly
                $result['addcheck'] = $menu->add;
                $result['editcheck'] = $menu->edit;
                $result['statuscheck'] = $menu->statuschange;
                $result['deletecheck'] = $menu->remove;
                break;
            }
        }
        
        // Get categories for dropdown
        $this->load->model('Supplierinfo');
        $result['categories'] = $this->Supplierinfo->GetActiveCategories();
        
        $this->load->view('suppliermanagement', $result);
    }
    
    public function Supplierinsertupdate(){
        $this->load->model('Supplierinfo');
        $result = $this->Supplierinfo->Supplierinsertupdate();
        echo json_encode($result);
    }
    
    public function Supplieredit(){
        $this->load->model('Supplierinfo');
        $result = $this->Supplierinfo->Supplieredit();
        echo json_encode($result);
    }
    
    public function Supplierstatus(){
        $this->load->model('Supplierinfo');
        $recordID = $this->input->post('recordID');
        $type = $this->input->post('type');
        $result = $this->Supplierinfo->Supplierstatus($recordID, $type);
        echo json_encode($result);
    }
}
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Suppliercategory extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $this->load->model('Suppliercategoryinfo');
    }
    
    public function Suppliercategorymanagement(){
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        // Assuming Menu ID = 10 for Supplier Category Management (adjust as needed)
        $menuprivilegearray = $result['menuaccess'];
        
        // Initialize with default values
        $result['addcheck'] = 0;
        $result['editcheck'] = 0;
        $result['statuscheck'] = 0;
        $result['deletecheck'] = 0;
        
        // Check privileges for Supplier Category Management
        foreach($menuprivilegearray as $menu){
            if($menu->menuid == 10){ // Adjust menu ID accordingly
                $result['addcheck'] = $menu->add;
                $result['editcheck'] = $menu->edit;
                $result['statuscheck'] = $menu->statuschange;
                $result['deletecheck'] = $menu->remove;
                break;
            }
        }
        
        $this->load->view('suppliercategorymanagement', $result);
    }
    
    public function Suppliercategoryinsertupdate(){
        $this->load->model('Suppliercategoryinfo');
        $result = $this->Suppliercategoryinfo->Suppliercategoryinsertupdate();
        echo json_encode($result);
    }
    
    public function Suppliercategoryedit(){
        $this->load->model('Suppliercategoryinfo');
        $result = $this->Suppliercategoryinfo->Suppliercategoryedit();
        echo json_encode($result);
    }
    
    public function Suppliercategorystatus(){
        $this->load->model('Suppliercategoryinfo');
        $recordID = $this->input->post('recordID');
        $type = $this->input->post('type');
        $result = $this->Suppliercategoryinfo->Suppliercategorystatus($recordID, $type);
        echo json_encode($result);
    }
}
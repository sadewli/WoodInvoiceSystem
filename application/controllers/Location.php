<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Location extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $this->load->model('Locationinfo');
    }
    
    public function Locationmanagement(){
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        // Get menu access permissions for Location Management
        // Assuming Menu ID = 9 for Location Management (adjust as needed)
        $menuprivilegearray = $result['menuaccess'];
        
        // Initialize with default values
        $result['addcheck'] = 0;
        $result['editcheck'] = 0;
        $result['statuscheck'] = 0;
        $result['deletecheck'] = 0;
        
        // Check privileges for Location Management
        foreach($menuprivilegearray as $menu){
            if($menu->menuid == 9){ // Location Management menu ID
                $result['addcheck'] = $menu->add;
                $result['editcheck'] = $menu->edit;
                $result['statuscheck'] = $menu->statuschange;
                $result['deletecheck'] = $menu->remove;
                break;
            }
        }
        
        $this->load->view('locationmanagement', $result);
    }
    
    public function Locationinsertupdate(){
        $this->load->model('Locationinfo');
        $result = $this->Locationinfo->Locationinsertupdate();
        echo json_encode($result);
    }
    
    public function Locationedit(){
        $this->load->model('Locationinfo');
        $result = $this->Locationinfo->Locationedit();
        echo json_encode($result);
    }
    
    public function Locationstatus(){
        $this->load->model('Locationinfo');
        $recordID = $this->input->post('recordID');
        $type = $this->input->post('type');
        $result = $this->Locationinfo->Locationstatus($recordID, $type);
        echo json_encode($result);
    }
    
    public function Getlocationdetails(){
        $this->load->model('Locationinfo');
        $result = $this->Locationinfo->Getlocationdetails();
        echo json_encode($result);
    }
}
?>
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Woodtype extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $this->load->model('Woodtypeinfo');
    }
    
    public function Woodtypemanagement(){
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        // Get menu access permissions for Wood Type Management (Menu ID = 13)
        $menuprivilegearray = $result['menuaccess'];
        
        // Initialize with default values
        $result['addcheck'] = 0;
        $result['editcheck'] = 0;
        $result['statuscheck'] = 0;
        $result['deletecheck'] = 0;
        
        // Check privileges for Wood Type Management (Menu ID = 13)
        foreach($menuprivilegearray as $menu){
            if($menu->menuid == 13){ // Wood Type Management menu ID
                $result['addcheck'] = $menu->add;
                $result['editcheck'] = $menu->edit;
                $result['statuscheck'] = $menu->statuschange;
                $result['deletecheck'] = $menu->remove;
                break;
            }
        }
        
        $this->load->view('woodtypemanagement', $result);
    }
    
    public function Woodtypeinsertupdate(){
        $this->load->model('Woodtypeinfo');
        $result = $this->Woodtypeinfo->Woodtypeinsertupdate();
        echo json_encode($result);
    }
    
    public function Woodtypeedit(){
        $this->load->model('Woodtypeinfo');
        $result = $this->Woodtypeinfo->Woodtypeedit();
        echo json_encode($result);
    }
    
    public function Woodtypestatus(){
        $this->load->model('Woodtypeinfo');
        $recordID = $this->input->post('recordID');
        $type = $this->input->post('type');
        $result = $this->Woodtypeinfo->Woodtypestatus($recordID, $type);
        echo json_encode($result);
    }
}
?>
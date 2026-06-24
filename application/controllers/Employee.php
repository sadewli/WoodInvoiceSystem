<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Employee extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $this->load->model('Employeeinfo');
    }
    
    public function Employeemanagement(){
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        $menuprivilegearray = $result['menuaccess'];
        
        // Initialize with default values
        $result['addcheck'] = 0;
        $result['editcheck'] = 0;
        $result['statuscheck'] = 0;
        $result['deletecheck'] = 0;
        
        // Check privileges for Employee Management - CORRECTED to ID 19
        foreach($menuprivilegearray as $menu){
            if($menu->menuid == 19){ // Employee Management menu ID is 19
                $result['addcheck'] = $menu->add;
                $result['editcheck'] = $menu->edit;
                $result['statuscheck'] = $menu->statuschange;
                $result['deletecheck'] = $menu->remove;
                break;
            }
        }
        
        $this->load->view('employeemanagement', $result);
    }
    
    public function Employeeinsertupdate(){
        $result = $this->Employeeinfo->Employeeinsertupdate();
        echo json_encode($result);
    }
    
    public function Employeeedit(){
        $result = $this->Employeeinfo->Employeeedit();
        echo json_encode($result);
    }
    
    public function Employeestatus(){
        $recordID = $this->input->post('recordID');
        $type = $this->input->post('type');
        $result = $this->Employeeinfo->Employeestatus($recordID, $type);
        echo json_encode($result);
    }
    
    public function Getemployeedetails(){
        $result = $this->Employeeinfo->Getemployeedetails();
        echo json_encode($result);
    }
}
?>
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class MonthEndStock extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $this->load->model('MonthEndStockinfo');
    }
    
    public function Index(){
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        $menuprivilegearray = $result['menuaccess'];
        
        // Initialize with default values
        $result['addcheck'] = 0;
        $result['editcheck'] = 0;
        $result['deletecheck'] = 0;
        
        // Check privileges for Month End Stock Report
        foreach($menuprivilegearray as $menu){
            if($menu->menuid == 28){ // Month End Stock Report menu ID
                $result['addcheck'] = $menu->add;
                $result['editcheck'] = $menu->edit;
                $result['deletecheck'] = $menu->remove;
                break;
            }
        }
        
        $this->load->view('monthendstock', $result);
    }
    
    public function SaveMonthEndReport(){
        $result = $this->MonthEndStockinfo->SaveMonthEndReport();
        echo json_encode($result);
    }
    
    public function GetMonthEndReport(){
        $month = $this->input->post('month');
        $year = $this->input->post('year');
        $result = $this->MonthEndStockinfo->GetMonthEndReport($month, $year);
        echo json_encode($result);
    }
    
    public function GetInStockDetails(){
        $month = $this->input->post('month');
        $year = $this->input->post('year');
        $result = $this->MonthEndStockinfo->GetInStockDetails($month, $year);
        echo json_encode($result);
    }
    
    public function GetOutStockDetails(){
        $month = $this->input->post('month');
        $year = $this->input->post('year');
        $result = $this->MonthEndStockinfo->GetOutStockDetails($month, $year);
        echo json_encode($result);
    }
    
    public function DeleteMonthEndReport(){
        $id = $this->input->post('id');
        $result = $this->MonthEndStockinfo->DeleteMonthEndReport($id);
        echo json_encode($result);
    }
    
    public function GetAllReports(){
        $result = $this->MonthEndStockinfo->GetAllReports();
        echo json_encode($result);
    }
}
?>
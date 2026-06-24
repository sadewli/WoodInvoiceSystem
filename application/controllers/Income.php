<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Income extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $this->load->model('Incomeinfo');
    }
    
    // MAIN CATEGORIES MANAGEMENT
    public function IncomeMainCategory(){
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        $menuprivilegearray = $result['menuaccess'];
        
        $result['addcheck'] = 0;
        $result['editcheck'] = 0;
        $result['statuscheck'] = 0;
        $result['deletecheck'] = 0;
        
        foreach($menuprivilegearray as $menu){
            if($menu->menuid == 10){
                $result['addcheck'] = $menu->add;
                $result['editcheck'] = $menu->edit;
                $result['statuscheck'] = $menu->statuschange;
                $result['deletecheck'] = $menu->remove;
                break;
            }
        }
        
        $this->load->view('incomeMainCategory', $result);
    }
    
    // SUB CATEGORIES MANAGEMENT
    public function IncomeSubCategory(){
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        $menuprivilegearray = $result['menuaccess'];
        
        $result['addcheck'] = 0;
        $result['editcheck'] = 0;
        $result['statuscheck'] = 0;
        $result['deletecheck'] = 0;
        
        foreach($menuprivilegearray as $menu){
            if($menu->menuid == 11){
                $result['addcheck'] = $menu->add;
                $result['editcheck'] = $menu->edit;
                $result['statuscheck'] = $menu->statuschange;
                $result['deletecheck'] = $menu->remove;
                break;
            }
        }
        
        $this->load->model('Incomeinfo');
        $result['main_categories'] = $this->Incomeinfo->GetActiveMainCategories();
        
        $this->load->view('incomeSubCategory', $result);
    }
    
    // INCOME TRANSACTION MANAGEMENT (නව page එක)
    public function IncomeTransaction(){
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        $menuprivilegearray = $result['menuaccess'];
        
        $result['addcheck'] = 0;
        $result['editcheck'] = 0;
        $result['statuscheck'] = 0;
        $result['deletecheck'] = 0;
        
        // Assuming Menu ID = 12 for Income Transactions
        foreach($menuprivilegearray as $menu){
            if($menu->menuid == 12){
                $result['addcheck'] = $menu->add;
                $result['editcheck'] = $menu->edit;
                $result['statuscheck'] = $menu->statuschange;
                $result['deletecheck'] = $menu->remove;
                break;
            }
        }
        
        $this->load->model('Incomeinfo');
        $result['main_categories'] = $this->Incomeinfo->GetActiveMainCategories();
        
        $this->load->view('incomeTransaction', $result);
    }
    
    // AJAX Functions for Sub Categories
    public function IncomeSubCategoryinsertupdate(){
        $this->load->model('Incomeinfo');
        $result = $this->Incomeinfo->IncomeSubCategoryinsertupdate();
        echo json_encode($result);
    }
    
    public function IncomeSubCategoryedit(){
        $this->load->model('Incomeinfo');
        $result = $this->Incomeinfo->IncomeSubCategoryedit();
        echo json_encode($result);
    }
    
    public function IncomeSubCategorystatus(){
        $this->load->model('Incomeinfo');
        $recordID = $this->input->post('recordID');
        $type = $this->input->post('type');
        $result = $this->Incomeinfo->IncomeSubCategorystatus($recordID, $type);
        echo json_encode($result);
    }
    
    // AJAX Functions for Main Categories
    public function IncomeMainCategoryinsertupdate(){
        $this->load->model('Incomeinfo');
        $result = $this->Incomeinfo->IncomeMainCategoryinsertupdate();
        echo json_encode($result);
    }
    
    public function IncomeMainCategoryedit(){
        $this->load->model('Incomeinfo');
        $result = $this->Incomeinfo->IncomeMainCategoryedit();
        echo json_encode($result);
    }
    
    public function IncomeMainCategorystatus(){
        $this->load->model('Incomeinfo');
        $recordID = $this->input->post('recordID');
        $type = $this->input->post('type');
        $result = $this->Incomeinfo->IncomeMainCategorystatus($recordID, $type);
        echo json_encode($result);
    }
    
    // AJAX Functions for Income Transactions (නව functions)
    public function IncomeTransactioninsertupdate(){
        $this->load->model('Incomeinfo');
        $result = $this->Incomeinfo->IncomeTransactioninsertupdate();
        echo json_encode($result);
    }
    
    public function IncomeTransactionedit(){
        $this->load->model('Incomeinfo');
        $result = $this->Incomeinfo->IncomeTransactionedit();
        echo json_encode($result);
    }
    
    public function IncomeTransactionstatus(){
        $this->load->model('Incomeinfo');
        $recordID = $this->input->post('recordID');
        $type = $this->input->post('type');
        $result = $this->Incomeinfo->IncomeTransactionstatus($recordID, $type);
        echo json_encode($result);
    }
    
    // Get Active Main Categories for dropdown
    public function GetActiveMainCategories(){
        $this->load->model('Incomeinfo');
        $result = $this->Incomeinfo->GetActiveMainCategories();
        echo json_encode($result);
    }
    
    // Get Sub Categories by Main Category ID
    public function GetSubCategoriesByMain(){
        $main_category_id = $this->input->post('main_category_id');
        $this->load->model('Incomeinfo');
        $result = $this->Incomeinfo->GetSubCategoriesByMain($main_category_id);
        echo json_encode($result);
    }
}
?>
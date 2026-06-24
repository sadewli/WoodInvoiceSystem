<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Tax extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $this->load->model('Taxinfo');
    }
    
    // Tax Management Page
    public function TaxManagement(){
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        $menuprivilegearray = $result['menuaccess'];
        
        $result['addcheck'] = 0;
        $result['editcheck'] = 0;
        $result['statuscheck'] = 0;
        $result['deletecheck'] = 0;
        
        // Assuming Menu ID = 39 for Tax Management
        foreach($menuprivilegearray as $menu){
            if($menu->menuid == 39){
                $result['addcheck'] = $menu->add;
                $result['editcheck'] = $menu->edit;
                $result['statuscheck'] = $menu->statuschange;
                $result['deletecheck'] = $menu->remove;
                break;
            }
        }
        
        $this->load->view('taxManagement', $result);
    }
    
    // SS Management Page
    public function SSManagement(){
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        $menuprivilegearray = $result['menuaccess'];
        
        $result['addcheck'] = 0;
        $result['editcheck'] = 0;
        $result['statuscheck'] = 0;
        $result['deletecheck'] = 0;
        
        // Assuming Menu ID = 40 for SS Management
        foreach($menuprivilegearray as $menu){
            if($menu->menuid == 40){
                $result['addcheck'] = $menu->add;
                $result['editcheck'] = $menu->edit;
                $result['statuscheck'] = $menu->statuschange;
                $result['deletecheck'] = $menu->remove;
                break;
            }
        }
        
        $this->load->view('ssManagement', $result);
    }
    
    // ============ TAX AJAX FUNCTIONS ============
    public function TaxInsertUpdate(){
        $this->load->model('Taxinfo');
        $result = $this->Taxinfo->TaxInsertUpdate();
        echo json_encode($result);
    }
    
    public function TaxEdit(){
        $this->load->model('Taxinfo');
        $result = $this->Taxinfo->TaxEdit();
        echo json_encode($result);
    }
    
    public function TaxStatus(){
        $this->load->model('Taxinfo');
        $recordID = $this->input->post('recordID');
        $type = $this->input->post('type');
        $result = $this->Taxinfo->TaxStatus($recordID, $type);
        echo json_encode($result);
    }
    
    // ============ SS AJAX FUNCTIONS ============
    public function SSInsertUpdate(){
        $this->load->model('Taxinfo');
        $result = $this->Taxinfo->SSInsertUpdate();
        echo json_encode($result);
    }
    
    public function SSEdit(){
        $this->load->model('Taxinfo');
        $result = $this->Taxinfo->SSEdit();
        echo json_encode($result);
    }
    
    public function SSStatus(){
        $this->load->model('Taxinfo');
        $recordID = $this->input->post('recordID');
        $type = $this->input->post('type');
        $result = $this->Taxinfo->SSStatus($recordID, $type);
        echo json_encode($result);
    }
    
    // ============ GET FUNCTIONS FOR DROPDOWNS ============
    public function GetActiveTaxes(){
        $this->load->model('Taxinfo');
        $result = $this->Taxinfo->GetActiveTaxes();
        echo json_encode($result);
    }
    
    public function GetActiveSS(){
        $this->load->model('Taxinfo');
        $result = $this->Taxinfo->GetActiveSS();
        echo json_encode($result);
    }
    
    // ============ BULK OPERATIONS ============
    public function DeleteTax(){
        $this->load->model('Taxinfo');
        $recordID = $this->input->post('recordID');
        $result = $this->Taxinfo->DeleteTax($recordID);
        echo json_encode($result);
    }
    
    public function DeleteSS(){
        $this->load->model('Taxinfo');
        $recordID = $this->input->post('recordID');
        $result = $this->Taxinfo->DeleteSS($recordID);
        echo json_encode($result);
    }
}
?>
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Incometransaction extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $this->load->model('Incometransactioninfo');
    }
    
    // Income Transaction Management Page
    public function IncomeTransaction(){
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        // Assuming Menu ID = 12 for Income Transaction Management
        $menuprivilegearray = $result['menuaccess'];
        
        // Initialize with default values
        $result['addcheck'] = 0;
        $result['editcheck'] = 0;
        $result['statuscheck'] = 0;
        $result['deletecheck'] = 0;
        
        // Check privileges for Income Transaction Management
        foreach($menuprivilegearray as $menu){
            if($menu->menuid == 12){ // Income Transaction menu ID
                $result['addcheck'] = $menu->add;
                $result['editcheck'] = $menu->edit;
                $result['statuscheck'] = $menu->statuschange;
                $result['deletecheck'] = $menu->remove;
                break;
            }
        }
        
        // Load necessary data for dropdowns
        $result['main_categories'] = $this->Incometransactioninfo->GetActiveMainCategories();
        $result['supplier_categories'] = $this->Incometransactioninfo->GetActiveSupplierCategories();
        
        $this->load->view('incomeTransaction', $result);
    }
    
    // AJAX: Insert or Update Income Transaction
    public function IncomeTransactioninsertupdate(){
        $result = $this->Incometransactioninfo->IncomeTransactioninsertupdate();
        echo json_encode($result);
    }
    
    // AJAX: Edit Income Transaction
    public function IncomeTransactionedit(){
        $result = $this->Incometransactioninfo->IncomeTransactionedit();
        echo json_encode($result);
    }
    
    // AJAX: Delete/Cancel Income Transaction
    public function IncomeTransactionstatus(){
        $recordID = $this->input->post('recordID');
        $type = $this->input->post('type');
        $result = $this->Incometransactioninfo->IncomeTransactionstatus($recordID, $type);
        echo json_encode($result);
    }
    
    // AJAX: Get Sub Categories based on Main Category
    public function GetSubCategoriesByMain(){
        $main_category_id = $this->input->post('main_category_id');
        $result = $this->Incometransactioninfo->GetSubCategoriesByMain($main_category_id);
        echo json_encode($result);
    }
    
    // AJAX: Get Suppliers based on Supplier Category
    public function GetSuppliersByCategory(){
        $supplier_category_id = $this->input->post('supplier_category_id');
        $result = $this->Incometransactioninfo->GetSuppliersByCategory($supplier_category_id);
        echo json_encode($result);
    }
    
    // AJAX: Calculate Total Amount
    public function CalculateTotalAmount(){
        $amount = $this->input->post('amount');
        $tax_amount = $this->input->post('tax_amount');
        
        $amount = floatval($amount);
        $tax_amount = floatval($tax_amount);
        $total_amount = $amount + $tax_amount;
        
        echo json_encode(array(
            'status' => 'success',
            'total_amount' => number_format($total_amount, 2, '.', ''),
            'formatted_total' => 'Rs. ' . number_format($total_amount, 2)
        ));
    }
}
?>
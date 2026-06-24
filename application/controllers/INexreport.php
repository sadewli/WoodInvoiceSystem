<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class INexreport extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $this->load->model('INexreportinfo');
    }
    
    // Income & Expense Report Page
    public function IncomeExpenseReport(){
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        // Assuming Menu ID = 36 for Income & Expense Report
        $menuprivilegearray = $result['menuaccess'];
        
        // Initialize with default values
        $result['addcheck'] = 0;
        $result['editcheck'] = 0;
        $result['statuscheck'] = 0;
        $result['deletecheck'] = 0;
        
        // Check privileges for Income & Expense Report
        foreach($menuprivilegearray as $menu){
            if($menu->menuid == 36){ // Income & Expense Report menu ID
                $result['addcheck'] = $menu->add;
                $result['editcheck'] = $menu->edit;
                $result['statuscheck'] = $menu->statuschange;
                $result['deletecheck'] = $menu->remove;
                break;
            }
        }
        
        // Set default date range (current month)
        $result['start_date'] = date('Y-m-01'); // First day of current month
        $result['end_date'] = date('Y-m-d'); // Today
        
        $this->load->view('iNexreport', $result);
    }
    
    // AJAX: Get Income & Expense Summary
    public function GetIncomeExpenseSummary(){
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $report_type = $this->input->post('report_type'); // 'summary' or 'detailed'
        
        $result = $this->INexreportinfo->GetIncomeExpenseSummary($start_date, $end_date, $report_type);
        echo json_encode($result);
    }
    
    // AJAX: Get Combined Transactions with Pagination
    public function GetCombinedTransactions(){
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $page = $this->input->post('page') ? intval($this->input->post('page')) : 1;
        $limit = $this->input->post('limit') ? intval($this->input->post('limit')) : 10;
        
        $result = $this->INexreportinfo->GetCombinedTransactions($start_date, $end_date, $page, $limit);
        echo json_encode($result);
    }
    
    // AJAX: Get Detailed Income Transactions with Pagination
    public function GetDetailedIncome(){
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $page = $this->input->post('page') ? intval($this->input->post('page')) : 1;
        $limit = $this->input->post('limit') ? intval($this->input->post('limit')) : 10;
        
        $result = $this->INexreportinfo->GetDetailedIncome($start_date, $end_date, $page, $limit);
        echo json_encode($result);
    }
    
    // AJAX: Get Detailed Expense Transactions with Pagination
    public function GetDetailedExpense(){
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $page = $this->input->post('page') ? intval($this->input->post('page')) : 1;
        $limit = $this->input->post('limit') ? intval($this->input->post('limit')) : 10;
        
        $result = $this->INexreportinfo->GetDetailedExpense($start_date, $end_date, $page, $limit);
        echo json_encode($result);
    }
    
    // AJAX: Get Income by Category
    public function GetIncomeByCategory(){
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        
        $result = $this->INexreportinfo->GetIncomeByCategory($start_date, $end_date);
        echo json_encode($result);
    }
    
    // AJAX: Get Expense by Category
    public function GetExpenseByCategory(){
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        
        $result = $this->INexreportinfo->GetExpenseByCategory($start_date, $end_date);
        echo json_encode($result);
    }
    
    // AJAX: Get Total Counts for Pagination
    public function GetTransactionCounts(){
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $report_type = $this->input->post('report_type'); // 'combined', 'income', 'expense'
        
        $result = $this->INexreportinfo->GetTransactionCounts($start_date, $end_date, $report_type);
        echo json_encode($result);
    }
}
?>
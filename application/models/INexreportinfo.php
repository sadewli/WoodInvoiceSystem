<?php
class INexreportinfo extends CI_Model {
    
    // Get Income & Expense Summary
    public function GetIncomeExpenseSummary($start_date, $end_date, $report_type = 'summary'){
        $this->db->trans_begin();
        
        try {
            // Validate dates
            if(empty($start_date) || empty($end_date)) {
                return array(
                    'status' => 'error',
                    'message' => 'Start date and end date are required'
                );
            }
            
            if($start_date > $end_date) {
                return array(
                    'status' => 'error',
                    'message' => 'Start date cannot be greater than end date'
                );
            }
            
            // Get Total Income
            $this->db->select("
                SUM(total_amount) as total_income,
                COUNT(*) as income_count,
                SUM(amount) as income_amount,
                SUM(tax_amount) as income_tax
            ");
            $this->db->from('tbl_income_transaction');
            $this->db->where('transaction_date >=', $start_date);
            $this->db->where('transaction_date <=', $end_date);
            $this->db->where('status', 1); // Only active transactions
            $income_result = $this->db->get()->row();
            
            // Get Total Expense
            $this->db->select("
                SUM(total_amount) as total_expense,
                COUNT(*) as expense_count,
                SUM(amount) as expense_amount,
                SUM(tax_amount) as expense_tax
            ");
            $this->db->from('tbl_expense_transaction');
            $this->db->where('transaction_date >=', $start_date);
            $this->db->where('transaction_date <=', $end_date);
            $this->db->where('status', 1); // Only active transactions
            $expense_result = $this->db->get()->row();
            
            // Calculate net balance
            $total_income = $income_result->total_income ?: 0;
            $total_expense = $expense_result->total_expense ?: 0;
            $net_balance = $total_income - $total_expense;
            
            // Get daily totals for chart
            $daily_totals = $this->GetDailyTotals($start_date, $end_date);
            
            // Get top income categories
            $top_income_categories = $this->GetTopIncomeCategories($start_date, $end_date);
            
            // Get top expense categories
            $top_expense_categories = $this->GetTopExpenseCategories($start_date, $end_date);
            
            $this->db->trans_commit();
            
            return array(
                'status' => 'success',
                'data' => array(
                    'summary' => array(
                        'total_income' => $total_income,
                        'income_count' => $income_result->income_count ?: 0,
                        'income_amount' => $income_result->income_amount ?: 0,
                        'income_tax' => $income_result->income_tax ?: 0,
                        'total_expense' => $total_expense,
                        'expense_count' => $expense_result->expense_count ?: 0,
                        'expense_amount' => $expense_result->expense_amount ?: 0,
                        'expense_tax' => $expense_result->expense_tax ?: 0,
                        'net_balance' => $net_balance,
                        'profit_loss' => $net_balance >= 0 ? 'Profit' : 'Loss',
                        'profit_loss_amount' => abs($net_balance)
                    ),
                    'daily_totals' => $daily_totals,
                    'top_income_categories' => $top_income_categories,
                    'top_expense_categories' => $top_expense_categories,
                    'date_range' => array(
                        'start_date' => $start_date,
                        'end_date' => $end_date,
                        'days_count' => $this->dateDiff($start_date, $end_date)
                    )
                )
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'message' => 'Error generating report: ' . $e->getMessage()
            );
        }
    }
    
    // Get Combined Transactions with Pagination
    public function GetCombinedTransactions($start_date, $end_date, $page = 1, $limit = 10){
        try {
            // Calculate offset
            $offset = ($page - 1) * $limit;
            
            // Get Income Transactions with pagination
            $this->db->select("
                'Income' as type,
                it.idtbl_income_transaction as id,
                it.transaction_date,
                imc.main_category_name as main_category,
                isc.sub_category_name as sub_category,
                sc.category_name as supplier_category_name,
                s.supplier_name as supplier_name,
                NULL as payment_method,
                it.amount,
                it.tax_amount,
                it.total_amount,
                it.description,
                DATE_FORMAT(it.insertdatetime, '%Y-%m-%d %H:%i:%s') as recorded_at
            ");
            $this->db->from('tbl_income_transaction it');
            $this->db->join('tbl_income_main_categories imc', 'imc.id = it.main_category_id', 'left');
            $this->db->join('tbl_income_sub_categories isc', 'isc.id = it.sub_category_id', 'left');
            $this->db->join('tbl_supplier_category sc', 'sc.category_id = it.supplier_category_id', 'left');
            $this->db->join('tbl_supplier s', 's.supplier_id = it.supplier_id', 'left');
            $this->db->where('it.transaction_date >=', $start_date);
            $this->db->where('it.transaction_date <=', $end_date);
            $this->db->where('it.status', 1);
            
            $income_query = $this->db->get_compiled_select();
            
            $this->db->reset_query();
            
            // Get Expense Transactions with pagination
            $this->db->select("
                'Expense' as type,
                et.idtbl_expense_transaction as id,
                et.transaction_date,
                emc.main_category_name as main_category,
                esc.sub_category_name as sub_category,
                sc.category_name as supplier_category_name,
                s.supplier_name as supplier_name,
                pm.payment_method_name as payment_method,
                et.amount,
                et.tax_amount,
                et.total_amount,
                et.description,
                DATE_FORMAT(et.insertdatetime, '%Y-%m-%d %H:%i:%s') as recorded_at
            ");
            $this->db->from('tbl_expense_transaction et');
            $this->db->join('tbl_expense_main_categories emc', 'emc.id = et.main_category_id', 'left');
            $this->db->join('tbl_expense_sub_categories esc', 'esc.id = et.sub_category_id', 'left');
            $this->db->join('tbl_supplier_category sc', 'sc.category_id = et.supplier_category_id', 'left');
            $this->db->join('tbl_supplier s', 's.supplier_id = et.supplier_id', 'left');
            $this->db->join('tbl_payment_method pm', 'pm.payment_method_id = et.payment_method_id', 'left');
            $this->db->where('et.transaction_date >=', $start_date);
            $this->db->where('et.transaction_date <=', $end_date);
            $this->db->where('et.status', 1);
            
            $expense_query = $this->db->get_compiled_select();
            
            $this->db->reset_query();
            
            // Combine both queries with pagination
            $combined_query = "($income_query) UNION ALL ($expense_query) ORDER BY transaction_date DESC, id DESC LIMIT $offset, $limit";
            $query = $this->db->query($combined_query);
            
            $transactions = array();
            if($query->num_rows() > 0){
                foreach($query->result() as $row){
                    $transactions[] = array(
                        'type' => $row->type,
                        'id' => $row->id,
                        'transaction_date' => $row->transaction_date,
                        'main_category' => $row->main_category ?: '-',
                        'sub_category' => $row->sub_category ?: '-',
                        'supplier_category' => $row->supplier_category_name ?: '-',
                        'supplier' => $row->supplier_name ?: '-',
                        'payment_method' => $row->payment_method ?: '-',
                        'amount' => $row->amount,
                        'tax_amount' => $row->tax_amount,
                        'total_amount' => $row->total_amount,
                        'description' => $row->description,
                        'recorded_at' => $row->recorded_at
                    );
                }
            }
            
            // Get total count for pagination
            $total_count = $this->getCombinedTransactionCount($start_date, $end_date);
            
            return array(
                'status' => 'success',
                'data' => $transactions,
                'pagination' => array(
                    'current_page' => $page,
                    'per_page' => $limit,
                    'total_records' => $total_count,
                    'total_pages' => ceil($total_count / $limit),
                    'has_previous' => $page > 1,
                    'has_next' => $page < ceil($total_count / $limit)
                )
            );
            
        } catch (Exception $e) {
            return array(
                'status' => 'error',
                'message' => 'Error loading combined transactions: ' . $e->getMessage()
            );
        }
    }
    
    // Get Detailed Income Transactions with Pagination
    public function GetDetailedIncome($start_date, $end_date, $page = 1, $limit = 10){
        try {
            // Calculate offset
            $offset = ($page - 1) * $limit;
            
            $this->db->select("
                it.idtbl_income_transaction as id,
                it.transaction_date,
                imc.main_category_name,
                isc.sub_category_name,
                sc.category_name as supplier_category_name,
                s.supplier_name,
                it.amount,
                it.tax_amount,
                it.total_amount,
                it.description,
                DATE_FORMAT(it.insertdatetime, '%Y-%m-%d %H:%i:%s') as recorded_at
            ");
            $this->db->from('tbl_income_transaction it');
            $this->db->join('tbl_income_main_categories imc', 'imc.id = it.main_category_id', 'left');
            $this->db->join('tbl_income_sub_categories isc', 'isc.id = it.sub_category_id', 'left');
            $this->db->join('tbl_supplier_category sc', 'sc.category_id = it.supplier_category_id', 'left');
            $this->db->join('tbl_supplier s', 's.supplier_id = it.supplier_id', 'left');
            $this->db->where('it.transaction_date >=', $start_date);
            $this->db->where('it.transaction_date <=', $end_date);
            $this->db->where('it.status', 1);
            $this->db->order_by('it.transaction_date', 'DESC');
            $this->db->order_by('it.idtbl_income_transaction', 'DESC');
            $this->db->limit($limit, $offset);
            
            $query = $this->db->get();
            
            $transactions = array();
            if($query->num_rows() > 0){
                foreach($query->result() as $row){
                    $transactions[] = array(
                        'id' => $row->id,
                        'transaction_date' => $row->transaction_date,
                        'main_category' => $row->main_category_name,
                        'sub_category' => $row->sub_category_name,
                        'supplier_category' => $row->supplier_category_name,
                        'supplier' => $row->supplier_name,
                        'amount' => $row->amount,
                        'tax_amount' => $row->tax_amount,
                        'total_amount' => $row->total_amount,
                        'description' => $row->description,
                        'recorded_at' => $row->recorded_at
                    );
                }
            }
            
            // Get total count
            $total_count = $this->getIncomeTransactionCount($start_date, $end_date);
            
            return array(
                'status' => 'success',
                'data' => $transactions,
                'pagination' => array(
                    'current_page' => $page,
                    'per_page' => $limit,
                    'total_records' => $total_count,
                    'total_pages' => ceil($total_count / $limit),
                    'has_previous' => $page > 1,
                    'has_next' => $page < ceil($total_count / $limit)
                )
            );
            
        } catch (Exception $e) {
            return array(
                'status' => 'error',
                'message' => 'Error loading income transactions: ' . $e->getMessage()
            );
        }
    }
    
    // Get Detailed Expense Transactions with Pagination
    public function GetDetailedExpense($start_date, $end_date, $page = 1, $limit = 10){
        try {
            // Calculate offset
            $offset = ($page - 1) * $limit;
            
            $this->db->select("
                et.idtbl_expense_transaction as id,
                et.transaction_date,
                emc.main_category_name,
                esc.sub_category_name,
                sc.category_name as supplier_category_name,
                s.supplier_name,
                pm.payment_method_name,
                et.amount,
                et.tax_amount,
                et.total_amount,
                et.description,
                DATE_FORMAT(et.insertdatetime, '%Y-%m-%d %H:%i:%s') as recorded_at
            ");
            $this->db->from('tbl_expense_transaction et');
            $this->db->join('tbl_expense_main_categories emc', 'emc.id = et.main_category_id', 'left');
            $this->db->join('tbl_expense_sub_categories esc', 'esc.id = et.sub_category_id', 'left');
            $this->db->join('tbl_supplier_category sc', 'sc.category_id = et.supplier_category_id', 'left');
            $this->db->join('tbl_supplier s', 's.supplier_id = et.supplier_id', 'left');
            $this->db->join('tbl_payment_method pm', 'pm.payment_method_id = et.payment_method_id', 'left');
            $this->db->where('et.transaction_date >=', $start_date);
            $this->db->where('et.transaction_date <=', $end_date);
            $this->db->where('et.status', 1);
            $this->db->order_by('et.transaction_date', 'DESC');
            $this->db->order_by('et.idtbl_expense_transaction', 'DESC');
            $this->db->limit($limit, $offset);
            
            $query = $this->db->get();
            
            $transactions = array();
            if($query->num_rows() > 0){
                foreach($query->result() as $row){
                    $transactions[] = array(
                        'id' => $row->id,
                        'transaction_date' => $row->transaction_date,
                        'main_category' => $row->main_category_name,
                        'sub_category' => $row->sub_category_name,
                        'supplier_category' => $row->supplier_category_name,
                        'supplier' => $row->supplier_name,
                        'payment_method' => $row->payment_method_name,
                        'amount' => $row->amount,
                        'tax_amount' => $row->tax_amount,
                        'total_amount' => $row->total_amount,
                        'description' => $row->description,
                        'recorded_at' => $row->recorded_at
                    );
                }
            }
            
            // Get total count
            $total_count = $this->getExpenseTransactionCount($start_date, $end_date);
            
            return array(
                'status' => 'success',
                'data' => $transactions,
                'pagination' => array(
                    'current_page' => $page,
                    'per_page' => $limit,
                    'total_records' => $total_count,
                    'total_pages' => ceil($total_count / $limit),
                    'has_previous' => $page > 1,
                    'has_next' => $page < ceil($total_count / $limit)
                )
            );
            
        } catch (Exception $e) {
            return array(
                'status' => 'error',
                'message' => 'Error loading expense transactions: ' . $e->getMessage()
            );
        }
    }
    
    // Get Income by Category
    public function GetIncomeByCategory($start_date, $end_date){
        $this->db->select("
            imc.main_category_name,
            isc.sub_category_name,
            COUNT(*) as transaction_count,
            SUM(it.amount) as total_amount,
            SUM(it.tax_amount) as total_tax,
            SUM(it.total_amount) as grand_total
        ");
        $this->db->from('tbl_income_transaction it');
        $this->db->join('tbl_income_main_categories imc', 'imc.id = it.main_category_id', 'left');
        $this->db->join('tbl_income_sub_categories isc', 'isc.id = it.sub_category_id', 'left');
        $this->db->where('it.transaction_date >=', $start_date);
        $this->db->where('it.transaction_date <=', $end_date);
        $this->db->where('it.status', 1);
        $this->db->group_by('it.main_category_id, it.sub_category_id');
        $this->db->order_by('grand_total', 'DESC');
        
        $query = $this->db->get();
        
        $categories = array();
        if($query->num_rows() > 0){
            foreach($query->result() as $row){
                $categories[] = array(
                    'main_category' => $row->main_category_name,
                    'sub_category' => $row->sub_category_name,
                    'transaction_count' => $row->transaction_count,
                    'total_amount' => $row->total_amount,
                    'total_tax' => $row->total_tax,
                    'grand_total' => $row->grand_total
                );
            }
        }
        
        return $categories;
    }
    
    // Get Expense by Category
    public function GetExpenseByCategory($start_date, $end_date){
        $this->db->select("
            emc.main_category_name,
            esc.sub_category_name,
            COUNT(*) as transaction_count,
            SUM(et.amount) as total_amount,
            SUM(et.tax_amount) as total_tax,
            SUM(et.total_amount) as grand_total
        ");
        $this->db->from('tbl_expense_transaction et');
        $this->db->join('tbl_expense_main_categories emc', 'emc.id = et.main_category_id', 'left');
        $this->db->join('tbl_expense_sub_categories esc', 'esc.id = et.sub_category_id', 'left');
        $this->db->where('et.transaction_date >=', $start_date);
        $this->db->where('et.transaction_date <=', $end_date);
        $this->db->where('et.status', 1);
        $this->db->group_by('et.main_category_id, et.sub_category_id');
        $this->db->order_by('grand_total', 'DESC');
        
        $query = $this->db->get();
        
        $categories = array();
        if($query->num_rows() > 0){
            foreach($query->result() as $row){
                $categories[] = array(
                    'main_category' => $row->main_category_name,
                    'sub_category' => $row->sub_category_name,
                    'transaction_count' => $row->transaction_count,
                    'total_amount' => $row->total_amount,
                    'total_tax' => $row->total_tax,
                    'grand_total' => $row->grand_total
                );
            }
        }
        
        return $categories;
    }
    
    // Get Transaction Counts for Pagination
    public function GetTransactionCounts($start_date, $end_date, $report_type){
        $counts = array();
        
        if($report_type == 'combined' || $report_type == 'income') {
            $counts['income'] = $this->getIncomeTransactionCount($start_date, $end_date);
        }
        
        if($report_type == 'combined' || $report_type == 'expense') {
            $counts['expense'] = $this->getExpenseTransactionCount($start_date, $end_date);
        }
        
        if($report_type == 'combined') {
            $counts['combined'] = $this->getCombinedTransactionCount($start_date, $end_date);
        }
        
        return array(
            'status' => 'success',
            'data' => $counts
        );
    }
    
    // Helper: Get Income Transaction Count
    private function getIncomeTransactionCount($start_date, $end_date){
        $this->db->from('tbl_income_transaction');
        $this->db->where('transaction_date >=', $start_date);
        $this->db->where('transaction_date <=', $end_date);
        $this->db->where('status', 1);
        return $this->db->count_all_results();
    }
    
    // Helper: Get Expense Transaction Count
    private function getExpenseTransactionCount($start_date, $end_date){
        $this->db->from('tbl_expense_transaction');
        $this->db->where('transaction_date >=', $start_date);
        $this->db->where('transaction_date <=', $end_date);
        $this->db->where('status', 1);
        return $this->db->count_all_results();
    }
    
    // Helper: Get Combined Transaction Count
    private function getCombinedTransactionCount($start_date, $end_date){
        $income_count = $this->getIncomeTransactionCount($start_date, $end_date);
        $expense_count = $this->getExpenseTransactionCount($start_date, $end_date);
        return $income_count + $expense_count;
    }
    
    // Get Daily Totals for Chart
    private function GetDailyTotals($start_date, $end_date){
        $daily_totals = array();
        $current_date = $start_date;
        
        while($current_date <= $end_date){
            // Income for the day
            $this->db->select("SUM(total_amount) as daily_income");
            $this->db->from('tbl_income_transaction');
            $this->db->where('transaction_date', $current_date);
            $this->db->where('status', 1);
            $income = $this->db->get()->row()->daily_income ?: 0;
            
            // Expense for the day
            $this->db->select("SUM(total_amount) as daily_expense");
            $this->db->from('tbl_expense_transaction');
            $this->db->where('transaction_date', $current_date);
            $this->db->where('status', 1);
            $expense = $this->db->get()->row()->daily_expense ?: 0;
            
            $daily_totals[] = array(
                'date' => $current_date,
                'income' => $income,
                'expense' => $expense,
                'net' => $income - $expense
            );
            
            $current_date = date('Y-m-d', strtotime($current_date . ' +1 day'));
        }
        
        return $daily_totals;
    }
    
    // Get Top Income Categories
    private function GetTopIncomeCategories($start_date, $end_date, $limit = 5){
        $this->db->select("
            imc.main_category_name,
            SUM(it.total_amount) as total
        ");
        $this->db->from('tbl_income_transaction it');
        $this->db->join('tbl_income_main_categories imc', 'imc.id = it.main_category_id');
        $this->db->where('it.transaction_date >=', $start_date);
        $this->db->where('it.transaction_date <=', $end_date);
        $this->db->where('it.status', 1);
        $this->db->group_by('it.main_category_id');
        $this->db->order_by('total', 'DESC');
        $this->db->limit($limit);
        
        $query = $this->db->get();
        
        $categories = array();
        if($query->num_rows() > 0){
            foreach($query->result() as $row){
                $categories[] = array(
                    'category' => $row->main_category_name,
                    'total' => $row->total
                );
            }
        }
        
        return $categories;
    }
    
    // Get Top Expense Categories
    private function GetTopExpenseCategories($start_date, $end_date, $limit = 5){
        $this->db->select("
            emc.main_category_name,
            SUM(et.total_amount) as total
        ");
        $this->db->from('tbl_expense_transaction et');
        $this->db->join('tbl_expense_main_categories emc', 'emc.id = et.main_category_id');
        $this->db->where('et.transaction_date >=', $start_date);
        $this->db->where('et.transaction_date <=', $end_date);
        $this->db->where('et.status', 1);
        $this->db->group_by('et.main_category_id');
        $this->db->order_by('total', 'DESC');
        $this->db->limit($limit);
        
        $query = $this->db->get();
        
        $categories = array();
        if($query->num_rows() > 0){
            foreach($query->result() as $row){
                $categories[] = array(
                    'category' => $row->main_category_name,
                    'total' => $row->total
                );
            }
        }
        
        return $categories;
    }
    
    // Helper function to calculate date difference
    private function dateDiff($date1, $date2){
        $date1 = new DateTime($date1);
        $date2 = new DateTime($date2);
        $interval = $date1->diff($date2);
        return $interval->days + 1; // +1 to include both start and end dates
    }
}
?>
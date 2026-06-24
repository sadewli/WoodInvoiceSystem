<?php
class Expensetransactioninfo extends CI_Model {

     public function ExpenseTransactioninsertupdate(){
        $this->db->trans_begin();
        
        $transaction_date = $this->input->post('transaction_date');
        $main_category_id = $this->input->post('main_category_id');
        $sub_category_id = $this->input->post('sub_category_id');
        $supplier_category_id = $this->input->post('supplier_category_id');
        $supplier_id = $this->input->post('supplier_id');
        $amount = $this->input->post('amount');
        $tax_amount = $this->input->post('tax_amount');
        $total_amount = $this->input->post('total_amount');
        $payment_method_id = $this->input->post('payment_method_id');
        $description = trim($this->input->post('description'));
        
        // Payment details
        $payment_date = $this->input->post('payment_date');
        $account_no = $this->input->post('account_no');
        $bank_name = $this->input->post('bank_name');
        $branch_name = $this->input->post('branch_name');
        $cheque_no = $this->input->post('cheque_no');
        $cheque_date = $this->input->post('cheque_date');
        $card_holder_name = $this->input->post('card_holder_name');
        $card_no = $this->input->post('card_no');
        $expiry_date = $this->input->post('expiry_date');
        $cvv = $this->input->post('cvv');
        $wallet_name = $this->input->post('wallet_name');
        $wallet_no = $this->input->post('wallet_no');
        $reference_no = $this->input->post('reference_no');
        
        $recordOption = $this->input->post('recordOption');
        $recordID = $this->input->post('recordID');
        
        $current_datetime = date('Y-m-d H:i:s');
        
        // Clean and convert amounts
        $amount = $this->cleanAmount($amount);
        $tax_amount = $this->cleanAmount($tax_amount);
        $total_amount = $this->cleanAmount($total_amount);
        
        // Validation
        if(empty($transaction_date)) {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'Transaction date is required',
                'type' => 'warning'
            );
        }
        
        if(empty($main_category_id) || $main_category_id == '') {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'Please select main category',
                'type' => 'warning'
            );
        }
        
        if(empty($sub_category_id) || $sub_category_id == '') {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'Please select sub category',
                'type' => 'warning'
            );
        }
        
        if(empty($payment_method_id) || $payment_method_id == '') {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'Please select payment method',
                'type' => 'warning'
            );
        }
        
        if($amount <= 0) {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'Amount must be greater than 0',
                'type' => 'warning'
            );
        }
        
        if($total_amount <= 0) {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'Total expense must be greater than 0',
                'type' => 'warning'
            );
        }
        
        // Validate total amount = amount + tax (with tolerance)
        $calculated_total = $amount + $tax_amount;
        if(abs($total_amount - $calculated_total) > 0.01) {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'Total expense should be equal to Amount + Tax',
                'type' => 'warning'
            );
        }
        
        if(empty($payment_date)) {
            $payment_date = $transaction_date;
        }
        
        if($recordOption == 1){
            // INSERT NEW TRANSACTION
            $data = array(
                'transaction_date' => $transaction_date,
                'main_category_id' => $main_category_id,
                'sub_category_id' => $sub_category_id,
                'supplier_category_id' => (!empty($supplier_category_id)) ? $supplier_category_id : NULL,
                'supplier_id' => (!empty($supplier_id)) ? $supplier_id : NULL,
                'amount' => $amount,
                'tax_amount' => $tax_amount,
                'total_amount' => $total_amount,
                'payment_method_id' => $payment_method_id,
                'description' => (!empty($description)) ? $description : '-',
                'status' => 1,
                'insertdatetime' => $current_datetime
            );
            
            $this->db->insert('tbl_expense_transaction', $data);
            $insert_id = $this->db->insert_id();
            
            if ($insert_id > 0) {
                // Insert payment details
                $payment_data = array(
                    'expense_transaction_id' => $insert_id,
                    'payment_method_id' => $payment_method_id,
                    'account_no' => (!empty($account_no)) ? $account_no : NULL,
                    'bank_name' => (!empty($bank_name)) ? $bank_name : NULL,
                    'branch_name' => (!empty($branch_name)) ? $branch_name : NULL,
                    'cheque_no' => (!empty($cheque_no)) ? $cheque_no : NULL,
                    'cheque_date' => (!empty($cheque_date)) ? $cheque_date : NULL,
                    'card_holder_name' => (!empty($card_holder_name)) ? $card_holder_name : NULL,
                    'card_no' => (!empty($card_no)) ? $card_no : NULL,
                    'expiry_date' => (!empty($expiry_date)) ? $expiry_date : NULL,
                    'cvv' => (!empty($cvv)) ? $cvv : NULL,
                    'wallet_name' => (!empty($wallet_name)) ? $wallet_name : NULL,
                    'wallet_no' => (!empty($wallet_no)) ? $wallet_no : NULL,
                    'reference_no' => (!empty($reference_no)) ? $reference_no : NULL,
                    'payment_date' => $payment_date,
                    'payment_amount' => $total_amount,
                    'description' => (!empty($description)) ? $description : '-',
                    'status' => 1
                );
                
                $this->db->insert('tbl_expense_payment', $payment_data);
                
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Success',
                    'message' => 'Expense transaction added successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to add expense transaction',
                    'type' => 'error'
                );
            }
            
        } else {
            // UPDATE EXISTING TRANSACTION
            if(empty($recordID)) {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Record ID is required for update',
                    'type' => 'error'
                );
            }
            
            // Check if transaction exists and is active
            $this->db->where('idtbl_expense_transaction', $recordID);
            $this->db->where('status', 1);
            $check_query = $this->db->get('tbl_expense_transaction');
            
            if($check_query->num_rows() == 0) {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Expense transaction not found or has been cancelled',
                    'type' => 'error'
                );
            }
            
            $data = array(
                'transaction_date' => $transaction_date,
                'main_category_id' => $main_category_id,
                'sub_category_id' => $sub_category_id,
                'supplier_category_id' => (!empty($supplier_category_id)) ? $supplier_category_id : NULL,
                'supplier_id' => (!empty($supplier_id)) ? $supplier_id : NULL,
                'amount' => $amount,
                'tax_amount' => $tax_amount,
                'total_amount' => $total_amount,
                'payment_method_id' => $payment_method_id,
                'description' => (!empty($description)) ? $description : '-',
                'updatedatetime' => $current_datetime
            );
            
            $this->db->where('idtbl_expense_transaction', $recordID);
            $this->db->where('status', 1);
            $this->db->update('tbl_expense_transaction', $data);
            
            // Check if payment record exists
            $this->db->where('expense_transaction_id', $recordID);
            $payment_check = $this->db->get('tbl_expense_payment');
            
            $payment_data = array(
                'payment_method_id' => $payment_method_id,
                'account_no' => (!empty($account_no)) ? $account_no : NULL,
                'bank_name' => (!empty($bank_name)) ? $bank_name : NULL,
                'branch_name' => (!empty($branch_name)) ? $branch_name : NULL,
                'cheque_no' => (!empty($cheque_no)) ? $cheque_no : NULL,
                'cheque_date' => (!empty($cheque_date)) ? $cheque_date : NULL,
                'card_holder_name' => (!empty($card_holder_name)) ? $card_holder_name : NULL,
                'card_no' => (!empty($card_no)) ? $card_no : NULL,
                'expiry_date' => (!empty($expiry_date)) ? $expiry_date : NULL,
                'cvv' => (!empty($cvv)) ? $cvv : NULL,
                'wallet_name' => (!empty($wallet_name)) ? $wallet_name : NULL,
                'wallet_no' => (!empty($wallet_no)) ? $wallet_no : NULL,
                'reference_no' => (!empty($reference_no)) ? $reference_no : NULL,
                'payment_date' => $payment_date,
                'payment_amount' => $total_amount,
                'updated_at' => $current_datetime
            );
            
            if($payment_check->num_rows() > 0) {
                // Update existing payment record
                $this->db->where('expense_transaction_id', $recordID);
                $this->db->update('tbl_expense_payment', $payment_data);
            } else {
                // Insert new payment record
                $payment_data['expense_transaction_id'] = $recordID;
                $payment_data['description'] = (!empty($description)) ? $description : '-';
                $payment_data['status'] = 1;
                $this->db->insert('tbl_expense_payment', $payment_data);
            }
            
            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Success',
                    'message' => 'Expense transaction updated successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to update expense transaction',
                    'type' => 'error'
                );
            }
        }
    }
    
    private function cleanAmount($amount) {
        if (empty($amount) || $amount === '' || $amount === null) {
            return 0.00;
        }
        // Remove commas and any other non-numeric characters except decimal point
        $amount = str_replace(',', '', $amount);
        $amount = preg_replace('/[^0-9.-]/', '', $amount);
        return floatval($amount);
    }
    
    public function ExpenseTransactionedit(){
        $recordID = $this->input->post('recordID');
        
        if(empty($recordID)) {
            return array(
                'status' => 'error',
                'message' => 'Record ID is required'
            );
        }
        
        $this->db->select('t.*, 
                          mc.main_category_name, 
                          sc.sub_category_name,
                          s.supplier_name,
                          scat.category_name as supplier_category_name,
                          pm.payment_method_name,
                          ep.account_no,
                          ep.bank_name,
                          ep.branch_name,
                          ep.cheque_no,
                          ep.cheque_date,
                          ep.card_holder_name,
                          ep.card_no,
                          ep.expiry_date,
                          ep.cvv,
                          ep.wallet_name,
                          ep.wallet_no,
                          ep.reference_no,
                          ep.payment_date');
        $this->db->from('tbl_expense_transaction t');
        $this->db->join('tbl_expense_main_categories mc', 'mc.id = t.main_category_id', 'left');
        $this->db->join('tbl_expense_sub_categories sc', 'sc.id = t.sub_category_id', 'left');
        $this->db->join('tbl_supplier s', 's.supplier_id = t.supplier_id', 'left');
        $this->db->join('tbl_supplier_category scat', 'scat.category_id = t.supplier_category_id', 'left');
        $this->db->join('tbl_payment_method pm', 'pm.payment_method_id = t.payment_method_id', 'left');
        $this->db->join('tbl_expense_payment ep', 'ep.expense_transaction_id = t.idtbl_expense_transaction AND ep.status = 1', 'left');
        $this->db->where('t.idtbl_expense_transaction', $recordID);
        $this->db->where('t.status', 1);
        
        $respond = $this->db->get();
        
        if($respond->num_rows() > 0){
            $row = $respond->row();
            return array(
                'status' => 'success',
                'data' => array(
                    'id' => $row->idtbl_expense_transaction,
                    'transaction_date' => $row->transaction_date,
                    'main_category_id' => $row->main_category_id,
                    'main_category_name' => $row->main_category_name,
                    'sub_category_id' => $row->sub_category_id,
                    'sub_category_name' => $row->sub_category_name,
                    'supplier_category_id' => $row->supplier_category_id,
                    'supplier_category_name' => $row->supplier_category_name,
                    'supplier_id' => $row->supplier_id,
                    'supplier_name' => $row->supplier_name,
                    'amount' => $row->amount, // Return raw value, not formatted
                    'tax_amount' => $row->tax_amount, // Return raw value, not formatted
                    'total_amount' => $row->total_amount, // Return raw value, not formatted
                    'payment_method_id' => $row->payment_method_id,
                    'payment_method_name' => $row->payment_method_name,
                    'account_no' => $row->account_no,
                    'bank_name' => $row->bank_name,
                    'branch_name' => $row->branch_name,
                    'cheque_no' => $row->cheque_no,
                    'cheque_date' => $row->cheque_date,
                    'card_holder_name' => $row->card_holder_name,
                    'card_no' => $row->card_no,
                    'expiry_date' => $row->expiry_date,
                    'cvv' => $row->cvv,
                    'wallet_name' => $row->wallet_name,
                    'wallet_no' => $row->wallet_no,
                    'reference_no' => $row->reference_no,
                    'payment_date' => $row->payment_date,
                    'description' => $row->description,
                    'status' => $row->status
                )
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'Expense transaction not found or has been cancelled'
            );
        }
    }
    

    
    

   
    
    public function ExpenseTransactionstatus($recordID, $type){
        $this->db->trans_begin();

        $userID = $_SESSION['userid'];
        $updatedatetime = date('Y-m-d H:i:s');

        // First check if record exists
        $this->db->where('idtbl_expense_transaction', $recordID);
        $check_record = $this->db->get('tbl_expense_transaction');
        
        if($check_record->num_rows() == 0) {
            return array(
                'status' => 'error',
                'title' => 'Record Not Found',
                'message' => 'Expense transaction not found',
                'type' => 'error'
            );
        }

        if($type == 2){
            // Cancel transaction (status = 2)
            $data = array(
                'status' => 2,
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_expense_transaction', $recordID);
            $this->db->where('status', 1); // Only cancel active transactions
            $this->db->update('tbl_expense_transaction', $data);
            
            // Also cancel payment record
            $payment_data = array(
                'status' => 2,
                'updated_at' => $updatedatetime
            );
            
            $this->db->where('expense_transaction_id', $recordID);
            $this->db->update('tbl_expense_payment', $payment_data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Cancelled',
                    'message' => 'Expense transaction cancelled successfully',
                    'type' => 'warning'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to cancel expense transaction',
                    'type' => 'error'
                );
            }
        }
        else if($type == 3){
            // Delete transaction (status = 3)
            $data = array(
                'status' => 3,
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_expense_transaction', $recordID);
            $this->db->update('tbl_expense_transaction', $data);
            
            // Also delete payment record
            $payment_data = array(
                'status' => 3,
                'updated_at' => $updatedatetime
            );
            
            $this->db->where('expense_transaction_id', $recordID);
            $this->db->update('tbl_expense_payment', $payment_data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Deleted',
                    'message' => 'Expense transaction deleted successfully',
                    'type' => 'error'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to delete expense transaction',
                    'type' => 'error'
                );
            }
        }
    }
    
    // ==================== HELPER FUNCTIONS ====================
    
    public function GetActiveMainCategories(){
        $this->db->select('id, main_category_name');
        $this->db->from('tbl_expense_main_categories');
        $this->db->where('status', 1);
        $this->db->order_by('main_category_name', 'ASC');
        
        $query = $this->db->get();
        
        $categories = array();
        if($query->num_rows() > 0){
            foreach($query->result() as $row){
                $categories[] = array(
                    'id' => $row->id,
                    'main_category_name' => $row->main_category_name
                );
            }
            
            return array(
                'status' => 'success',
                'data' => $categories
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'No active main categories found'
            );
        }
    }
    
    public function GetActiveSupplierCategories(){
        $this->db->select('category_id, category_name');
        $this->db->from('tbl_supplier_category');
        $this->db->where('status', 1);
        $this->db->order_by('category_name', 'ASC');
        
        $query = $this->db->get();
        
        $categories = array();
        if($query->num_rows() > 0){
            foreach($query->result() as $row){
                $categories[] = array(
                    'category_id' => $row->category_id,
                    'category_name' => $row->category_name
                );
            }
            
            return array(
                'status' => 'success',
                'data' => $categories
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'No active supplier categories found'
            );
        }
    }
    
    public function GetActivePaymentMethods(){
        $this->db->select('payment_method_id, payment_method_name');
        $this->db->from('tbl_payment_method');
        $this->db->where('status', 1);
        $this->db->order_by('payment_method_name', 'ASC');
        
        $query = $this->db->get();
        
        $methods = array();
        if($query->num_rows() > 0){
            foreach($query->result() as $row){
                $methods[] = array(
                    'payment_method_id' => $row->payment_method_id,
                    'payment_method_name' => $row->payment_method_name
                );
            }
            
            return array(
                'status' => 'success',
                'data' => $methods
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'No active payment methods found'
            );
        }
    }
    
    public function GetSubCategoriesByMain($main_category_id){
        $this->db->select('id, sub_category_name');
        $this->db->from('tbl_expense_sub_categories');
        $this->db->where('main_category_id', $main_category_id);
        $this->db->where('status', 1);
        $this->db->order_by('sub_category_name', 'ASC');
        
        $query = $this->db->get();
        
        $sub_categories = array();
        if($query->num_rows() > 0){
            foreach($query->result() as $row){
                $sub_categories[] = array(
                    'id' => $row->id,
                    'sub_category_name' => $row->sub_category_name
                );
            }
            
            return array(
                'status' => 'success',
                'data' => $sub_categories
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'No sub categories found for this main category'
            );
        }
    }
    
    public function GetSuppliersByCategory($supplier_category_id = null){
        $this->db->select('s.supplier_id, s.supplier_name');
        $this->db->from('tbl_supplier s');
        
        if(!empty($supplier_category_id)) {
            $this->db->where('s.category_id', $supplier_category_id);
        }
        
        $this->db->where('s.status', 1);
        $this->db->order_by('s.supplier_name', 'ASC');
        
        $query = $this->db->get();
        
        $suppliers = array();
        if($query->num_rows() > 0){
            foreach($query->result() as $row){
                $suppliers[] = array(
                    'supplier_id' => $row->supplier_id,
                    'supplier_name' => $row->supplier_name
                );
            }
            
            return array(
                'status' => 'success',
                'data' => $suppliers
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'No suppliers found'
            );
        }
    }
}
?>
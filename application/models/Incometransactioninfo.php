<?php
class Incometransactioninfo extends CI_Model {
    public function IncomeTransactioninsertupdate(){
        $this->db->trans_begin();
        
        $transaction_date = $this->input->post('transaction_date');
        $main_category_id = $this->input->post('main_category_id');
        $sub_category_id = $this->input->post('sub_category_id');
        $supplier_category_id = $this->input->post('supplier_category_id');
        $supplier_id = $this->input->post('supplier_id');
        $amount = $this->input->post('amount');
        $tax_amount = $this->input->post('tax_amount');
        $total_amount = $this->input->post('total_amount');
        $description = trim($this->input->post('description'));
        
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
                'message' => 'Total income must be greater than 0',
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
                'message' => 'Total income should be equal to Amount + Tax',
                'type' => 'warning'
            );
        }
        
        if($recordOption == 1){
            // INSERT NEW TRANSACTION
            $data = array(
                'transaction_date' => $transaction_date,
                'main_category_id' => $main_category_id,
                'sub_category_id' => $sub_category_id,
                'supplier_category_id' => (!empty($supplier_category_id) && $supplier_category_id != '') ? $supplier_category_id : NULL,
                'supplier_id' => (!empty($supplier_id) && $supplier_id != '') ? $supplier_id : NULL,
                'amount' => $amount,
                'tax_amount' => $tax_amount,
                'total_amount' => $total_amount,
                'description' => (!empty($description)) ? $description : '-',
                'status' => 1,
                'insertdatetime' => $current_datetime
            );
            
            $this->db->insert('tbl_income_transaction', $data);
            $insert_id = $this->db->insert_id();
            
            if ($insert_id > 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Success',
                    'message' => 'Income transaction added successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to add income transaction',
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
            $this->db->where('idtbl_income_transaction', $recordID);
            $this->db->where('status', 1);
            $check_query = $this->db->get('tbl_income_transaction');
            
            if($check_query->num_rows() == 0) {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Income transaction not found or has been cancelled',
                    'type' => 'error'
                );
            }
            
            $data = array(
                'transaction_date' => $transaction_date,
                'main_category_id' => $main_category_id,
                'sub_category_id' => $sub_category_id,
                'supplier_category_id' => (!empty($supplier_category_id) && $supplier_category_id != '') ? $supplier_category_id : NULL,
                'supplier_id' => (!empty($supplier_id) && $supplier_id != '') ? $supplier_id : NULL,
                'amount' => $amount,
                'tax_amount' => $tax_amount,
                'total_amount' => $total_amount,
                'description' => (!empty($description)) ? $description : '-',
                'updatedatetime' => $current_datetime
            );
            
            $this->db->where('idtbl_income_transaction', $recordID);
            $this->db->where('status', 1);
            $this->db->update('tbl_income_transaction', $data);
            
            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Success',
                    'message' => 'Income transaction updated successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to update income transaction',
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
        $amount = floatval($amount);
        return round($amount, 2);
    }
    
    public function IncomeTransactionedit(){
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
                          scat.category_name as supplier_category_name');
        $this->db->from('tbl_income_transaction t');
        $this->db->join('tbl_income_main_categories mc', 'mc.id = t.main_category_id', 'left');
        $this->db->join('tbl_income_sub_categories sc', 'sc.id = t.sub_category_id', 'left');
        $this->db->join('tbl_supplier s', 's.supplier_id = t.supplier_id', 'left');
        $this->db->join('tbl_supplier_category scat', 'scat.category_id = t.supplier_category_id', 'left');
        $this->db->where('t.idtbl_income_transaction', $recordID);
        $this->db->where('t.status', 1);
        
        $respond = $this->db->get();
        
        if($respond->num_rows() > 0){
            $row = $respond->row();
            return array(
                'status' => 'success',
                'data' => array(
                    'id' => $row->idtbl_income_transaction,
                    'transaction_date' => $row->transaction_date,
                    'main_category_id' => $row->main_category_id,
                    'main_category_name' => $row->main_category_name,
                    'sub_category_id' => $row->sub_category_id,
                    'sub_category_name' => $row->sub_category_name,
                    'supplier_category_id' => $row->supplier_category_id,
                    'supplier_category_name' => $row->supplier_category_name,
                    'supplier_id' => $row->supplier_id,
                    'supplier_name' => $row->supplier_name,
                    'amount' => number_format($row->amount, 2, '.', ''),
                    'tax_amount' => number_format($row->tax_amount, 2, '.', ''),
                    'total_amount' => number_format($row->total_amount, 2, '.', ''),
                    'description' => $row->description,
                    'status' => $row->status
                )
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'Income transaction not found or has been cancelled'
            );
        }
    } 
   
    public function IncomeTransactionstatus($recordID, $type){
        $this->db->trans_begin();

        $updatedatetime = date('Y-m-d H:i:s');

        // First check if record exists
        $this->db->where('idtbl_income_transaction', $recordID);
        $check_record = $this->db->get('tbl_income_transaction');
        
        if($check_record->num_rows() == 0) {
            return array(
                'status' => 'error',
                'title' => 'Record Not Found',
                'message' => 'Income transaction not found',
                'type' => 'error'
            );
        }

        if($type == 2){
            // Cancel transaction (status = 2)
            $data = array(
                'status' => 2,
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_income_transaction', $recordID);
            $this->db->where('status', 1); // Only cancel active transactions
            $this->db->update('tbl_income_transaction', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Cancelled',
                    'message' => 'Income transaction cancelled successfully',
                    'type' => 'warning'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to cancel income transaction',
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

            $this->db->where('idtbl_income_transaction', $recordID);
            $this->db->update('tbl_income_transaction', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Deleted',
                    'message' => 'Income transaction deleted successfully',
                    'type' => 'error'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to delete income transaction',
                    'type' => 'error'
                );
            }
        }
    }
    
    // ==================== HELPER FUNCTIONS ====================
    
    public function GetActiveMainCategories(){
        $this->db->select('id, main_category_name');
        $this->db->from('tbl_income_main_categories');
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
    
    public function GetSubCategoriesByMain($main_category_id){
        $this->db->select('id, sub_category_name');
        $this->db->from('tbl_income_sub_categories');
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
        
        if(!empty($supplier_category_id) && $supplier_category_id != '') {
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
<?php
class Incomeinfo extends CI_Model {
    
    // ==================== MAIN CATEGORIES FUNCTIONS ====================
    
    public function IncomeMainCategoryinsertupdate(){
        $this->db->trans_begin();
        
        $userID = $_SESSION['userid'];
        $main_category_name = $this->input->post('main_category_name');
        $description = $this->input->post('description');
        
        $recordOption = $this->input->post('recordOption');
        if(!empty($this->input->post('recordID'))){ 
            $recordID = $this->input->post('recordID'); 
        }
        
        $updatedatetime = date('Y-m-d H:i:s');
        
        if($recordOption == 1){
            // Check for duplicate main category name
            if(!empty(trim($main_category_name)) && trim($main_category_name) != '-') {
                $this->db->where('main_category_name', $main_category_name);
                $this->db->where('status !=', 3);
                $check = $this->db->get('tbl_income_main_categories');
                
                if($check->num_rows() > 0){
                    $this->db->trans_rollback();
                    return array(
                        'status' => 'error',
                        'title' => 'Duplicate Entry',
                        'message' => 'Main category name already exists. Please use a different name.',
                        'type' => 'warning'
                    );
                }
            }
            
            // Insert new main category
            $data = array(
                'main_category_name' => (!empty(trim($main_category_name))) ? trim($main_category_name) : '-',
                'description' => (!empty(trim($description))) ? trim($description) : '-',
                'status' => '1',
                'insertdatetime' => $updatedatetime
            );
            
            $this->db->insert('tbl_income_main_categories', $data);
            
            if ($this->db->affected_rows() > 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Main Category Added',
                    'message' => 'Main Category Added Successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Insert Error',
                    'message' => 'Failed to insert main category record',
                    'type' => 'error'
                );
            }
            
        } else {
            // Check for duplicate main category name (excluding current record)
            if(!empty(trim($main_category_name)) && trim($main_category_name) != '-') {
                $this->db->where('main_category_name', $main_category_name);
                $this->db->where('id !=', $recordID);
                $this->db->where('status !=', 3);
                $check = $this->db->get('tbl_income_main_categories');
                
                if($check->num_rows() > 0){
                    $this->db->trans_rollback();
                    return array(
                        'status' => 'error',
                        'title' => 'Duplicate Entry',
                        'message' => 'Main category name already exists. Please use a different name.',
                        'type' => 'warning'
                    );
                }
            }
            
            // Update existing main category
            $data = array(
                'main_category_name' => (!empty(trim($main_category_name))) ? trim($main_category_name) : '-',
                'description' => (!empty(trim($description))) ? trim($description) : '-',
                'updatedatetime' => $updatedatetime
            );
            
            $this->db->where('id', $recordID);
            $this->db->update('tbl_income_main_categories', $data);
            
            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Main Category Updated',
                    'message' => 'Main Category Updated Successfully',
                    'type' => 'info'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Update Error',
                    'message' => 'Failed to update main category record',
                    'type' => 'error'
                );
            }
        }
    }
    
    public function IncomeMainCategoryedit(){
        $recordID = $this->input->post('recordID');
        
        if(empty($recordID)) {
            return array(
                'status' => 'error',
                'message' => 'Record ID is required'
            );
        }
        
        $this->db->select('*');
        $this->db->from('tbl_income_main_categories');
        $this->db->where('id', $recordID);
        
        $respond = $this->db->get();
        
        if($respond->num_rows() > 0){
            $row = $respond->row();
            return array(
                'status' => 'success',
                'data' => array(
                    'id' => $row->id,
                    'main_category_name' => $row->main_category_name,
                    'description' => $row->description,
                    'status' => $row->status
                )
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'Main category not found'
            );
        }
    }
    
    public function IncomeMainCategorystatus($recordID, $type){
        $this->db->trans_begin();

        $userID = $_SESSION['userid'];
        $updatedatetime = date('Y-m-d H:i:s');

        // First check if record exists
        $this->db->where('id', $recordID);
        $check_record = $this->db->get('tbl_income_main_categories');
        
        if($check_record->num_rows() == 0) {
            return array(
                'status' => 'error',
                'title' => 'Record Not Found',
                'message' => 'Main category not found in the database',
                'type' => 'error'
            );
        }

        if($type == 1){
            // Activate main category
            $data = array(
                'status' => '1',
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('id', $recordID);
            $this->db->update('tbl_income_main_categories', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Main Category Activated',
                    'message' => 'Main Category Activated Successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while activating the main category',
                    'type' => 'error'
                );
            }
        }
        else if($type == 2){
            // Deactivate main category
            $data = array(
                'status' => '2',
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('id', $recordID);
            $this->db->update('tbl_income_main_categories', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Main Category Deactivated',
                    'message' => 'Main Category Deactivated Successfully',
                    'type' => 'warning'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while deactivating the main category',
                    'type' => 'error'
                );
            }
        }
        else if($type == 3){
            // Delete main category
            // First check if there are sub categories under this main category
            $this->db->where('main_category_id', $recordID);
            $this->db->where('status !=', 3);
            $check_sub_categories = $this->db->get('tbl_income_sub_categories');
            
            if($check_sub_categories->num_rows() > 0) {
                return array(
                    'status' => 'error',
                    'title' => 'Cannot Delete',
                    'message' => 'Cannot delete main category. There are active sub categories under this category.',
                    'type' => 'error'
                );
            }
            
            $data = array(
                'status' => '3',
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('id', $recordID);
            $this->db->update('tbl_income_main_categories', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Main Category Deleted',
                    'message' => 'Main Category Deleted Successfully',
                    'type' => 'error'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while deleting the main category',
                    'type' => 'error'
                );
            }
        }
    }
    
    // ==================== SUB CATEGORIES FUNCTIONS ====================
    
    public function IncomeSubCategoryinsertupdate(){
        $this->db->trans_begin();
        
        $userID = $_SESSION['userid'];
        $main_category_id = $this->input->post('main_category_id');
        $sub_category_name = trim($this->input->post('sub_category_name'));
        $description = trim($this->input->post('description'));
        
        $recordOption = $this->input->post('recordOption');
        $recordID = $this->input->post('recordID');
        
        $current_datetime = date('Y-m-d H:i:s');
        
        // Validate required fields
        if(empty($main_category_id) || $main_category_id == '') {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'Please select a main category',
                'type' => 'warning'
            );
        }
        
        if(empty($sub_category_name) || $sub_category_name == '') {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'Sub category name is required',
                'type' => 'warning'
            );
        }
        
        if($recordOption == 1){
            // INSERT NEW SUB CATEGORY
            
            // Check for duplicate sub category name under same main category
            $this->db->where('main_category_id', $main_category_id);
            $this->db->where('sub_category_name', $sub_category_name);
            $this->db->where('status !=', 3); // Not deleted
            $check = $this->db->get('tbl_income_sub_categories');
            
            if($check->num_rows() > 0){
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Duplicate Entry',
                    'message' => 'Sub category name already exists under this main category',
                    'type' => 'warning'
                );
            }
            
            // Insert data
            $data = array(
                'main_category_id' => $main_category_id,
                'sub_category_name' => $sub_category_name,
                'description' => (!empty($description)) ? $description : '-',
                'status' => 1,
                'insertdatetime' => $current_datetime
            );
            
            $this->db->insert('tbl_income_sub_categories', $data);
            $insert_id = $this->db->insert_id();
            
            if ($insert_id > 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Success',
                    'message' => 'Sub category added successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to add sub category',
                    'type' => 'error'
                );
            }
            
        } else {
            // UPDATE EXISTING SUB CATEGORY
            
            if(empty($recordID)) {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Record ID is required for update',
                    'type' => 'error'
                );
            }
            
            // Check for duplicate sub category name (excluding current record)
            $this->db->where('main_category_id', $main_category_id);
            $this->db->where('sub_category_name', $sub_category_name);
            $this->db->where('id !=', $recordID);
            $this->db->where('status !=', 3);
            $check = $this->db->get('tbl_income_sub_categories');
            
            if($check->num_rows() > 0){
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Duplicate Entry',
                    'message' => 'Sub category name already exists under this main category',
                    'type' => 'warning'
                );
            }
            
            // Update data
            $data = array(
                'main_category_id' => $main_category_id,
                'sub_category_name' => $sub_category_name,
                'description' => (!empty($description)) ? $description : '-',
                'updatedatetime' => $current_datetime
            );
            
            $this->db->where('id', $recordID);
            $this->db->update('tbl_income_sub_categories', $data);
            
            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Success',
                    'message' => 'Sub category updated successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to update sub category',
                    'type' => 'error'
                );
            }
        }
    }
    
    public function IncomeSubCategoryedit(){
        $recordID = $this->input->post('recordID');
        
        if(empty($recordID)) {
            return array(
                'status' => 'error',
                'message' => 'Record ID is required'
            );
        }
        
        $this->db->select('s.*, m.main_category_name');
        $this->db->from('tbl_income_sub_categories s');
        $this->db->join('tbl_income_main_categories m', 'm.id = s.main_category_id', 'left');
        $this->db->where('s.id', $recordID);
        
        $respond = $this->db->get();
        
        if($respond->num_rows() > 0){
            $row = $respond->row();
            return array(
                'status' => 'success',
                'data' => array(
                    'id' => $row->id,
                    'main_category_id' => $row->main_category_id,
                    'main_category_name' => $row->main_category_name,
                    'sub_category_name' => $row->sub_category_name,
                    'description' => $row->description,
                    'status' => $row->status
                )
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'Sub category not found'
            );
        }
    }
    
    public function IncomeSubCategorystatus($recordID, $type){
        $this->db->trans_begin();

        $userID = $_SESSION['userid'];
        $updatedatetime = date('Y-m-d H:i:s');

        // First check if record exists
        $this->db->where('id', $recordID);
        $check_record = $this->db->get('tbl_income_sub_categories');
        
        if($check_record->num_rows() == 0) {
            return array(
                'status' => 'error',
                'title' => 'Record Not Found',
                'message' => 'Sub category not found',
                'type' => 'error'
            );
        }

        if($type == 1){
            // Activate (status = 1)
            $data = array(
                'status' => 1,
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('id', $recordID);
            $this->db->update('tbl_income_sub_categories', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Activated',
                    'message' => 'Sub category activated successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to activate sub category',
                    'type' => 'error'
                );
            }
        }
        else if($type == 2){
            // Deactivate (status = 2)
            $data = array(
                'status' => 2,
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('id', $recordID);
            $this->db->update('tbl_income_sub_categories', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Deactivated',
                    'message' => 'Sub category deactivated successfully',
                    'type' => 'warning'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to deactivate sub category',
                    'type' => 'error'
                );
            }
        }
        else if($type == 3){
            // Delete (status = 3)
            $data = array(
                'status' => 3,
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('id', $recordID);
            $this->db->update('tbl_income_sub_categories', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Deleted',
                    'message' => 'Sub category deleted successfully',
                    'type' => 'error'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to delete sub category',
                    'type' => 'error'
                );
            }
        }
    }
    
    // ==================== INCOME TRANSACTION FUNCTIONS ====================
    
    public function IncomeTransactioninsertupdate(){
        $this->db->trans_begin();
        
        $userID = $_SESSION['userid'];
        $transaction_date = $this->input->post('transaction_date');
        $main_category_id = $this->input->post('main_category_id');
        $sub_category_id = $this->input->post('sub_category_id');
        $amount = $this->input->post('amount');
        $tax_amount = $this->input->post('tax_amount') ? $this->input->post('tax_amount') : 0;
        $total_amount = $this->input->post('total_amount');
        $description = trim($this->input->post('description'));
        
        $recordOption = $this->input->post('recordOption');
        $recordID = $this->input->post('recordID');
        
        $current_datetime = date('Y-m-d H:i:s');
        
        // Validate required fields
        if(empty($transaction_date) || $transaction_date == '') {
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
                'message' => 'Main category is required',
                'type' => 'warning'
            );
        }
        
        if(empty($sub_category_id) || $sub_category_id == '') {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'Sub category is required',
                'type' => 'warning'
            );
        }
        
        if(empty($amount) || $amount <= 0) {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'Amount must be greater than 0',
                'type' => 'warning'
            );
        }
        
        if(empty($total_amount) || $total_amount <= 0) {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'Total amount must be greater than 0',
                'type' => 'warning'
            );
        }
        
        // Validate that total amount equals amount + tax
        $calculated_total = floatval($amount) + floatval($tax_amount);
        $input_total = floatval($total_amount);
        
        if(abs($calculated_total - $input_total) > 0.01) {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'Total amount should equal Amount + Tax Amount',
                'type' => 'warning'
            );
        }
        
        if($recordOption == 1){
            // INSERT NEW TRANSACTION
            
            // Insert data
            $data = array(
                'transaction_date' => $transaction_date,
                'main_category_id' => $main_category_id,
                'sub_category_id' => $sub_category_id,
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
            
            // Update data
            $data = array(
                'transaction_date' => $transaction_date,
                'main_category_id' => $main_category_id,
                'sub_category_id' => $sub_category_id,
                'amount' => $amount,
                'tax_amount' => $tax_amount,
                'total_amount' => $total_amount,
                'description' => (!empty($description)) ? $description : '-',
                'updatedatetime' => $current_datetime
            );
            
            $this->db->where('idtbl_income_transaction', $recordID);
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
    
    public function IncomeTransactionedit(){
        $recordID = $this->input->post('recordID');
        
        if(empty($recordID)) {
            return array(
                'status' => 'error',
                'message' => 'Record ID is required'
            );
        }
        
        $this->db->select('t.*, mc.main_category_name, sc.sub_category_name');
        $this->db->from('tbl_income_transaction t');
        $this->db->join('tbl_income_main_categories mc', 'mc.id = t.main_category_id', 'left');
        $this->db->join('tbl_income_sub_categories sc', 'sc.id = t.sub_category_id', 'left');
        $this->db->where('t.idtbl_income_transaction', $recordID);
        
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
                    'amount' => $row->amount,
                    'tax_amount' => $row->tax_amount,
                    'total_amount' => $row->total_amount,
                    'description' => $row->description,
                    'status' => $row->status
                )
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'Income transaction not found'
            );
        }
    }
    
    public function IncomeTransactionstatus($recordID, $type){
        $this->db->trans_begin();

        $userID = $_SESSION['userid'];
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

        if($type == 1){
            // Activate (status = 1)
            $data = array(
                'status' => 1,
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_income_transaction', $recordID);
            $this->db->update('tbl_income_transaction', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Activated',
                    'message' => 'Income transaction activated successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to activate income transaction',
                    'type' => 'error'
                );
            }
        }
        else if($type == 2){
            // Cancel (status = 2)
            $data = array(
                'status' => 2,
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_income_transaction', $recordID);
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
            // Delete (status = 3)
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
                'message' => 'No active sub categories found for this main category'
            );
        }
    }
    
    public function GetMainCategoryDetails($main_category_id){
        $this->db->select('*');
        $this->db->from('tbl_income_main_categories');
        $this->db->where('id', $main_category_id);
        
        $query = $this->db->get();
        
        if($query->num_rows() > 0){
            $row = $query->row();
            return array(
                'status' => 'success',
                'data' => array(
                    'id' => $row->id,
                    'main_category_name' => $row->main_category_name,
                    'description' => $row->description
                )
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'Main category not found'
            );
        }
    }
}
?>
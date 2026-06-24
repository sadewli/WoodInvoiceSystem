<?php
class Expenseinfo extends CI_Model {
    
    // ==================== MAIN CATEGORIES FUNCTIONS ====================
    
    public function ExpenseMainCategoryinsertupdate(){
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
                $check = $this->db->get('tbl_expense_main_categories');
                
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
            
            $this->db->insert('tbl_expense_main_categories', $data);
            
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
                $check = $this->db->get('tbl_expense_main_categories');
                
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
            $this->db->update('tbl_expense_main_categories', $data);
            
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
    
    public function ExpenseMainCategoryedit(){
        $recordID = $this->input->post('recordID');
        
        if(empty($recordID)) {
            return array(
                'status' => 'error',
                'message' => 'Record ID is required'
            );
        }
        
        $this->db->select('*');
        $this->db->from('tbl_expense_main_categories');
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
    
    public function ExpenseMainCategorystatus($recordID, $type){
        $this->db->trans_begin();

        $userID = $_SESSION['userid'];
        $updatedatetime = date('Y-m-d H:i:s');

        // First check if record exists
        $this->db->where('id', $recordID);
        $check_record = $this->db->get('tbl_expense_main_categories');
        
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
            $this->db->update('tbl_expense_main_categories', $data);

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
            $this->db->update('tbl_expense_main_categories', $data);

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
            $check_sub_categories = $this->db->get('tbl_expense_sub_categories');
            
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
            $this->db->update('tbl_expense_main_categories', $data);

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
    
    public function ExpenseSubCategoryinsertupdate(){
        $this->db->trans_begin();
        
        $userID = $_SESSION['userid'];
        $main_category_id = $this->input->post('main_category_id');
        $sub_category_name = $this->input->post('sub_category_name');
        $description = $this->input->post('description');
        
        $recordOption = $this->input->post('recordOption');
        if(!empty($this->input->post('recordID'))){ 
            $recordID = $this->input->post('recordID'); 
        }
        
        $updatedatetime = date('Y-m-d H:i:s');
        
        // Validate main category
        if(empty($main_category_id)) {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'Please select a main category',
                'type' => 'warning'
            );
        }
        
        if($recordOption == 1){
            // Check for duplicate sub category name
            if(!empty(trim($sub_category_name)) && trim($sub_category_name) != '-') {
                $this->db->where('sub_category_name', $sub_category_name);
                $this->db->where('main_category_id', $main_category_id);
                $this->db->where('status !=', 3);
                $check = $this->db->get('tbl_expense_sub_categories');
                
                if($check->num_rows() > 0){
                    $this->db->trans_rollback();
                    return array(
                        'status' => 'error',
                        'title' => 'Duplicate Entry',
                        'message' => 'Sub category name already exists under this main category. Please use a different name.',
                        'type' => 'warning'
                    );
                }
            }
            
            // Insert new sub category
            $data = array(
                'main_category_id' => $main_category_id,
                'sub_category_name' => (!empty(trim($sub_category_name))) ? trim($sub_category_name) : '-',
                'description' => (!empty(trim($description))) ? trim($description) : '-',
                'status' => '1',
                'insertdatetime' => $updatedatetime
            );
            
            $this->db->insert('tbl_expense_sub_categories', $data);
            
            if ($this->db->affected_rows() > 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Sub Category Added',
                    'message' => 'Sub Category Added Successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Insert Error',
                    'message' => 'Failed to insert sub category record',
                    'type' => 'error'
                );
            }
            
        } else {
            // Check for duplicate sub category name (excluding current record)
            if(!empty(trim($sub_category_name)) && trim($sub_category_name) != '-') {
                $this->db->where('sub_category_name', $sub_category_name);
                $this->db->where('main_category_id', $main_category_id);
                $this->db->where('id !=', $recordID);
                $this->db->where('status !=', 3);
                $check = $this->db->get('tbl_expense_sub_categories');
                
                if($check->num_rows() > 0){
                    $this->db->trans_rollback();
                    return array(
                        'status' => 'error',
                        'title' => 'Duplicate Entry',
                        'message' => 'Sub category name already exists under this main category. Please use a different name.',
                        'type' => 'warning'
                    );
                }
            }
            
            // Update existing sub category
            $data = array(
                'main_category_id' => $main_category_id,
                'sub_category_name' => (!empty(trim($sub_category_name))) ? trim($sub_category_name) : '-',
                'description' => (!empty(trim($description))) ? trim($description) : '-',
                'updatedatetime' => $updatedatetime
            );
            
            $this->db->where('id', $recordID);
            $this->db->update('tbl_expense_sub_categories', $data);
            
            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Sub Category Updated',
                    'message' => 'Sub Category Updated Successfully',
                    'type' => 'info'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Update Error',
                    'message' => 'Failed to update sub category record',
                    'type' => 'error'
                );
            }
        }
    }
    
    public function ExpenseSubCategoryedit(){
        $recordID = $this->input->post('recordID');
        
        if(empty($recordID)) {
            return array(
                'status' => 'error',
                'message' => 'Record ID is required'
            );
        }
        
        $this->db->select('s.*, m.main_category_name');
        $this->db->from('tbl_expense_sub_categories s');
        $this->db->join('tbl_expense_main_categories m', 'm.id = s.main_category_id', 'left');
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
    
    public function ExpenseSubCategorystatus($recordID, $type){
        $this->db->trans_begin();

        $userID = $_SESSION['userid'];
        $updatedatetime = date('Y-m-d H:i:s');

        // First check if record exists
        $this->db->where('id', $recordID);
        $check_record = $this->db->get('tbl_expense_sub_categories');
        
        if($check_record->num_rows() == 0) {
            return array(
                'status' => 'error',
                'title' => 'Record Not Found',
                'message' => 'Sub category not found in the database',
                'type' => 'error'
            );
        }

        if($type == 1){
            // Activate sub category
            $data = array(
                'status' => '1',
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('id', $recordID);
            $this->db->update('tbl_expense_sub_categories', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Sub Category Activated',
                    'message' => 'Sub Category Activated Successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while activating the sub category',
                    'type' => 'error'
                );
            }
        }
        else if($type == 2){
            // Deactivate sub category
            $data = array(
                'status' => '2',
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('id', $recordID);
            $this->db->update('tbl_expense_sub_categories', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Sub Category Deactivated',
                    'message' => 'Sub Category Deactivated Successfully',
                    'type' => 'warning'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while deactivating the sub category',
                    'type' => 'error'
                );
            }
        }
        else if($type == 3){
            // Delete sub category
            $data = array(
                'status' => '3',
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('id', $recordID);
            $this->db->update('tbl_expense_sub_categories', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Sub Category Deleted',
                    'message' => 'Sub Category Deleted Successfully',
                    'type' => 'error'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while deleting the sub category',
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
        
        if($query->num_rows() > 0){
            $categories = array();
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
        $this->db->from('tbl_expense_sub_categories');
        $this->db->where('main_category_id', $main_category_id);
        $this->db->where('status', 1);
        $this->db->order_by('sub_category_name', 'ASC');
        
        $query = $this->db->get();
        
        if($query->num_rows() > 0){
            $sub_categories = array();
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
}
?>
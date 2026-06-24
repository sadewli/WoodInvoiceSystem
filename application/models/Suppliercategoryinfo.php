<?php
class Suppliercategoryinfo extends CI_Model {
    
    public function Suppliercategoryinsertupdate(){
        $this->db->trans_begin();
        
        $userID = $_SESSION['userid'];
        $category_name = $this->input->post('category_name');
        $description = $this->input->post('description');
        
        $recordOption = $this->input->post('recordOption');
        if(!empty($this->input->post('recordID'))){ 
            $recordID = $this->input->post('recordID'); 
        }
        
        $updatedatetime = date('Y-m-d H:i:s');
        
        if($recordOption == 1){
            // Check for duplicate category name
            if(!empty(trim($category_name)) && trim($category_name) != '-') {
                $this->db->where('category_name', $category_name);
                $this->db->where('status !=', 3);
                $check = $this->db->get('tbl_supplier_category');
                
                if($check->num_rows() > 0){
                    $this->db->trans_rollback();
                    return array(
                        'status' => 'error',
                        'title' => 'Duplicate Entry',
                        'message' => 'Category name already exists. Please use a different name.',
                        'type' => 'warning'
                    );
                }
            }
            
            // Insert new category with default values
            $data = array(
                'category_name' => (!empty(trim($category_name))) ? trim($category_name) : '-',
                'description' => (!empty(trim($description))) ? trim($description) : '-',
                'status' => '1',
                'insertdatetime' => $updatedatetime
            );
            
            $this->db->insert('tbl_supplier_category', $data);
            
            if ($this->db->affected_rows() > 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Category Added',
                    'message' => 'Supplier Category Added Successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Insert Error',
                    'message' => 'Failed to insert category record',
                    'type' => 'error'
                );
            }
            
        } else {
            // Check for duplicate category name (excluding current record)
            if(!empty(trim($category_name)) && trim($category_name) != '-') {
                $this->db->where('category_name', $category_name);
                $this->db->where('category_id !=', $recordID);
                $this->db->where('status !=', 3);
                $check = $this->db->get('tbl_supplier_category');
                
                if($check->num_rows() > 0){
                    $this->db->trans_rollback();
                    return array(
                        'status' => 'error',
                        'title' => 'Duplicate Entry',
                        'message' => 'Category name already exists. Please use a different name.',
                        'type' => 'warning'
                    );
                }
            }
            
            // Update existing category with default values
            $data = array(
                'category_name' => (!empty(trim($category_name))) ? trim($category_name) : '-',
                'description' => (!empty(trim($description))) ? trim($description) : '-',
                'updatedatetime' => $updatedatetime
            );
            
            $this->db->where('category_id', $recordID);
            $this->db->update('tbl_supplier_category', $data);
            
            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Category Updated',
                    'message' => 'Supplier Category Updated Successfully',
                    'type' => 'info'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Update Error',
                    'message' => 'Failed to update category record',
                    'type' => 'error'
                );
            }
        }
    }

    // පෙර Suppliercategoryinfo model එකට මෙම function එක එකතු කරන්න
public function GetActiveCategories(){
    $this->db->select('category_id, category_name');
    $this->db->from('tbl_supplier_category');
    $this->db->where('status', 1);
    $this->db->order_by('category_name', 'ASC');
    
    $query = $this->db->get();
    return $query->result();
}
    
    public function Suppliercategoryedit(){
        $recordID = $this->input->post('recordID');
        
        if(empty($recordID)) {
            return array(
                'status' => 'error',
                'message' => 'Record ID is required'
            );
        }
        
        $this->db->select('*');
        $this->db->from('tbl_supplier_category');
        $this->db->where('category_id', $recordID);
        
        $respond = $this->db->get();
        
        if($respond->num_rows() > 0){
            $row = $respond->row();
            return array(
                'status' => 'success',
                'data' => array(
                    'id' => $row->category_id,
                    'category_name' => $row->category_name,
                    'description' => $row->description,
                    'status' => $row->status
                )
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'Category not found. Record ID: ' . $recordID
            );
        }
    }
    
    public function Suppliercategorystatus($recordID, $type){
        $this->db->trans_begin();

        $userID = $_SESSION['userid'];
        $updatedatetime = date('Y-m-d H:i:s');

        // First check if record exists
        $this->db->where('category_id', $recordID);
        $check_record = $this->db->get('tbl_supplier_category');
        
        if($check_record->num_rows() == 0) {
            return array(
                'status' => 'error',
                'title' => 'Record Not Found',
                'message' => 'Category not found in the database',
                'type' => 'error'
            );
        }

        if($type == 1){
            // Activate category
            $data = array(
                'status' => '1',
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('category_id', $recordID);
            $this->db->update('tbl_supplier_category', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Category Activated',
                    'message' => 'Supplier Category Activated Successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while activating the category',
                    'type' => 'error'
                );
            }
        }
        else if($type == 2){
            // Deactivate category
            $data = array(
                'status' => '2',
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('category_id', $recordID);
            $this->db->update('tbl_supplier_category', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Category Deactivated',
                    'message' => 'Supplier Category Deactivated Successfully',
                    'type' => 'warning'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while deactivating the category',
                    'type' => 'error'
                );
            }
        }
        else if($type == 3){
            // Delete category
            $data = array(
                'status' => '3',
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('category_id', $recordID);
            $this->db->update('tbl_supplier_category', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Category Deleted',
                    'message' => 'Supplier Category Deleted Successfully',
                    'type' => 'error'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while deleting the category',
                    'type' => 'error'
                );
            }
        }
    }
}
<?php
class Supplierinfo extends CI_Model {
    
    public function GetActiveCategories() {
        $this->db->select('category_id, category_name');
        $this->db->from('tbl_supplier_category');
        $this->db->where('status', 1); // Active categories only
        $this->db->order_by('category_name', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }
    
    public function Supplierinsertupdate(){
        $this->db->trans_begin();
        
        $userID = $_SESSION['userid'];
        $supplier_name = $this->input->post('supplier_name');
        $supplier_type = $this->input->post('supplier_type');
        $category_id = $this->input->post('category_id');
        $phone = $this->input->post('phone');
        $address_line1 = $this->input->post('address_line1');
        $address_line2 = $this->input->post('address_line2');
        $address_line3 = $this->input->post('address_line3');
        
        $recordOption = $this->input->post('recordOption');
        if(!empty($this->input->post('recordID'))){ 
            $recordID = $this->input->post('recordID'); 
        }
        
        $updatedatetime = date('Y-m-d H:i:s');
        
        if($recordOption == 1){
            // Check for duplicate supplier name
            if(!empty(trim($supplier_name))) {
                $this->db->where('supplier_name', trim($supplier_name));
                $this->db->where('status !=', 3);
                $check = $this->db->get('tbl_supplier');
                
                if($check->num_rows() > 0){
                    $this->db->trans_rollback();
                    return array(
                        'status' => 'error',
                        'title' => 'Duplicate Entry',
                        'message' => 'Supplier name already exists. Please use a different name.',
                        'type' => 'warning'
                    );
                }
            }
            
            // Insert new supplier
            $data = array(
                'supplier_name' => trim($supplier_name),
                'supplier_type' => $supplier_type,
                'category_id' => !empty($category_id) ? $category_id : NULL,
                'status' => '1',
                'insertdatetime' => $updatedatetime
            );
            
            $this->db->insert('tbl_supplier', $data);
            $supplier_id = $this->db->insert_id();
            
            if ($supplier_id > 0) {
                // Insert into appropriate table based on supplier type
                $contact_data = array(
                    'supplier_id' => $supplier_id,
                    'phone' => !empty(trim($phone)) ? trim($phone) : NULL,
                    'address_line1' => !empty(trim($address_line1)) ? trim($address_line1) : NULL,
                    'address_line2' => !empty(trim($address_line2)) ? trim($address_line2) : NULL,
                    'address_line3' => !empty(trim($address_line3)) ? trim($address_line3) : NULL
                );
                
                if($supplier_type == 'inside') {
                    $this->db->insert('tbl_supplier_inside', $contact_data);
                } else {
                    $this->db->insert('tbl_supplier_outside', $contact_data);
                }
                
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Supplier Added',
                    'message' => 'Supplier Added Successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Insert Error',
                    'message' => 'Failed to insert supplier record',
                    'type' => 'error'
                );
            }
            
        } else {
            // Check for duplicate supplier name (excluding current record)
            if(!empty(trim($supplier_name))) {
                $this->db->where('supplier_name', trim($supplier_name));
                $this->db->where('supplier_id !=', $recordID);
                $this->db->where('status !=', 3);
                $check = $this->db->get('tbl_supplier');
                
                if($check->num_rows() > 0){
                    $this->db->trans_rollback();
                    return array(
                        'status' => 'error',
                        'title' => 'Duplicate Entry',
                        'message' => 'Supplier name already exists. Please use a different name.',
                        'type' => 'warning'
                    );
                }
            }
            
            // Get current supplier type
            $this->db->select('supplier_type');
            $this->db->from('tbl_supplier');
            $this->db->where('supplier_id', $recordID);
            $current_type_query = $this->db->get();
            $current_type = $current_type_query->row()->supplier_type;
            
            // Update supplier
            $data = array(
                'supplier_name' => trim($supplier_name),
                'supplier_type' => $supplier_type,
                'category_id' => !empty($category_id) ? $category_id : NULL,
                'updatedatetime' => $updatedatetime
            );
            
            $this->db->where('supplier_id', $recordID);
            $this->db->update('tbl_supplier', $data);
            
            // Update or move contact information
            $contact_data = array(
                'phone' => !empty(trim($phone)) ? trim($phone) : NULL,
                'address_line1' => !empty(trim($address_line1)) ? trim($address_line1) : NULL,
                'address_line2' => !empty(trim($address_line2)) ? trim($address_line2) : NULL,
                'address_line3' => !empty(trim($address_line3)) ? trim($address_line3) : NULL
            );
            
            // If supplier type changed, move data between tables
            if($current_type != $supplier_type) {
                // Delete from old table
                if($current_type == 'inside') {
                    $this->db->where('supplier_id', $recordID);
                    $this->db->delete('tbl_supplier_inside');
                } else {
                    $this->db->where('supplier_id', $recordID);
                    $this->db->delete('tbl_supplier_outside');
                }
                
                // Insert into new table
                $contact_data['supplier_id'] = $recordID;
                if($supplier_type == 'inside') {
                    $this->db->insert('tbl_supplier_inside', $contact_data);
                } else {
                    $this->db->insert('tbl_supplier_outside', $contact_data);
                }
            } else {
                // Update in same table
                if($supplier_type == 'inside') {
                    $this->db->where('supplier_id', $recordID);
                    $this->db->update('tbl_supplier_inside', $contact_data);
                } else {
                    $this->db->where('supplier_id', $recordID);
                    $this->db->update('tbl_supplier_outside', $contact_data);
                }
            }
            
            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Supplier Updated',
                    'message' => 'Supplier Updated Successfully',
                    'type' => 'info'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Update Error',
                    'message' => 'Failed to update supplier record',
                    'type' => 'error'
                );
            }
        }
    }
    
    public function Supplieredit(){
        $recordID = $this->input->post('recordID');
        
        if(empty($recordID)) {
            return array(
                'status' => 'error',
                'message' => 'Record ID is required'
            );
        }
        
        // Get supplier basic info
        $this->db->select('*');
        $this->db->from('tbl_supplier');
        $this->db->where('supplier_id', $recordID);
        
        $respond = $this->db->get();
        
        if($respond->num_rows() > 0){
            $row = $respond->row();
            
            // Get contact info based on supplier type
            $contact_info = array();
            if($row->supplier_type == 'inside') {
                $this->db->select('*');
                $this->db->from('tbl_supplier_inside');
                $this->db->where('supplier_id', $recordID);
                $contact_query = $this->db->get();
                if($contact_query->num_rows() > 0) {
                    $contact_info = $contact_query->row_array();
                }
            } else {
                $this->db->select('*');
                $this->db->from('tbl_supplier_outside');
                $this->db->where('supplier_id', $recordID);
                $contact_query = $this->db->get();
                if($contact_query->num_rows() > 0) {
                    $contact_info = $contact_query->row_array();
                }
            }
            
            return array(
                'status' => 'success',
                'data' => array(
                    'id' => $row->supplier_id,
                    'supplier_name' => $row->supplier_name,
                    'supplier_type' => $row->supplier_type,
                    'category_id' => $row->category_id,
                    'status' => $row->status,
                    'phone' => isset($contact_info['phone']) ? $contact_info['phone'] : '',
                    'address_line1' => isset($contact_info['address_line1']) ? $contact_info['address_line1'] : '',
                    'address_line2' => isset($contact_info['address_line2']) ? $contact_info['address_line2'] : '',
                    'address_line3' => isset($contact_info['address_line3']) ? $contact_info['address_line3'] : ''
                )
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'Supplier not found. Record ID: ' . $recordID
            );
        }
    }
    
    public function Supplierstatus($recordID, $type){
        $this->db->trans_begin();

        $userID = $_SESSION['userid'];
        $updatedatetime = date('Y-m-d H:i:s');

        // First check if record exists
        $this->db->where('supplier_id', $recordID);
        $check_record = $this->db->get('tbl_supplier');
        
        if($check_record->num_rows() == 0) {
            return array(
                'status' => 'error',
                'title' => 'Record Not Found',
                'message' => 'Supplier not found in the database',
                'type' => 'error'
            );
        }

        if($type == 1){
            // Activate supplier
            $data = array(
                'status' => '1',
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('supplier_id', $recordID);
            $this->db->update('tbl_supplier', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Supplier Activated',
                    'message' => 'Supplier Activated Successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while activating the supplier',
                    'type' => 'error'
                );
            }
        }
        else if($type == 2){
            // Deactivate supplier
            $data = array(
                'status' => '2',
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('supplier_id', $recordID);
            $this->db->update('tbl_supplier', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Supplier Deactivated',
                    'message' => 'Supplier Deactivated Successfully',
                    'type' => 'warning'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while deactivating the supplier',
                    'type' => 'error'
                );
            }
        }
        else if($type == 3){
            // Delete supplier
            $data = array(
                'status' => '3',
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('supplier_id', $recordID);
            $this->db->update('tbl_supplier', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Supplier Deleted',
                    'message' => 'Supplier Deleted Successfully',
                    'type' => 'error'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while deleting the supplier',
                    'type' => 'error'
                );
            }
        }
    }
}
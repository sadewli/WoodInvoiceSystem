<?php
class Taxinfo extends CI_Model {
    
    // ==================== TAX CRUD OPERATIONS ====================
    
    // CREATE or UPDATE Tax
    public function TaxInsertUpdate(){
        $this->db->trans_begin();
        
        $userID = $_SESSION['userid'];
        $name = trim($this->input->post('name'));
        $rate = trim($this->input->post('rate'));
        
        $recordOption = $this->input->post('recordOption');
        $recordID = $this->input->post('recordID');
        
        $current_datetime = date('Y-m-d H:i:s');
        
        // Validation
        if(empty($name)) {
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'Tax name is required',
                'type' => 'warning'
            );
        }
        
        if(empty($rate) || !is_numeric($rate) || $rate < 0 || $rate > 100) {
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'Tax rate must be a valid percentage (0-100)',
                'type' => 'warning'
            );
        }
        
        if($recordOption == 1){ // INSERT
            // Check duplicate
            $this->db->where('name', $name);
            $this->db->where('status !=', 3);
            if($this->db->get('taxes')->num_rows() > 0){
                return array(
                    'status' => 'error',
                    'title' => 'Duplicate Entry',
                    'message' => 'Tax name already exists',
                    'type' => 'warning'
                );
            }
            
            $data = array(
                'name' => $name,
                'rate' => $rate,
                'status' => 1,
                'insertdatetime' => $current_datetime
            );
            
            $this->db->insert('taxes', $data);
            $insert_id = $this->db->insert_id();
            
            if ($insert_id > 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Success',
                    'message' => 'Tax added successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to add tax',
                    'type' => 'error'
                );
            }
            
        } else { // UPDATE
            if(empty($recordID)) {
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Record ID is required',
                    'type' => 'error'
                );
            }
            
            // Check duplicate (exclude current)
            $this->db->where('name', $name);
            $this->db->where('id !=', $recordID);
            $this->db->where('status !=', 3);
            if($this->db->get('taxes')->num_rows() > 0){
                return array(
                    'status' => 'error',
                    'title' => 'Duplicate Entry',
                    'message' => 'Tax name already exists',
                    'type' => 'warning'
                );
            }
            
            $data = array(
                'name' => $name,
                'rate' => $rate,
                'updatedatetime' => $current_datetime
            );
            
            $this->db->where('id', $recordID);
            $this->db->update('taxes', $data);
            
            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Success',
                    'message' => 'Tax updated successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to update tax',
                    'type' => 'error'
                );
            }
        }
    }
    
    // READ - Get single tax record
    public function TaxEdit(){
        $recordID = $this->input->post('recordID');
        
        if(empty($recordID)) {
            return array(
                'status' => 'error',
                'message' => 'Record ID is required'
            );
        }
        
        $this->db->select('*');
        $this->db->from('taxes');
        $this->db->where('id', $recordID);
        
        $respond = $this->db->get();
        
        if($respond->num_rows() > 0){
            $row = $respond->row();
            return array(
                'status' => 'success',
                'data' => array(
                    'id' => $row->id,
                    'name' => $row->name,
                    'rate' => $row->rate,
                    'status' => $row->status
                )
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'Tax not found'
            );
        }
    }
    
    // UPDATE Status (Activate/Deactivate)
    public function TaxStatus($recordID, $type){
        $this->db->trans_begin();

        $updatedatetime = date('Y-m-d H:i:s');

        // Check if record exists
        $this->db->where('id', $recordID);
        $check_record = $this->db->get('taxes');
        
        if($check_record->num_rows() == 0) {
            return array(
                'status' => 'error',
                'title' => 'Record Not Found',
                'message' => 'Tax not found',
                'type' => 'error'
            );
        }

        $data = array(
            'status' => ($type == 1) ? 1 : 2,
            'updatedatetime' => $updatedatetime
        );

        $this->db->where('id', $recordID);
        $this->db->update('taxes', $data);

        if ($this->db->affected_rows() >= 0) {
            $this->db->trans_commit();
            $action = ($type == 1) ? 'activated' : 'deactivated';
            return array(
                'status' => 'success',
                'title' => ucfirst($action),
                'message' => 'Tax ' . $action . ' successfully',
                'type' => ($type == 1) ? 'success' : 'warning'
            );
        } else {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Error',
                'message' => 'Failed to change tax status',
                'type' => 'error'
            );
        }
    }
    
    // DELETE Tax (Soft Delete - status = 3)
    public function DeleteTax($recordID){
        $this->db->trans_begin();

        $updatedatetime = date('Y-m-d H:i:s');

        // Check if record exists
        $this->db->where('id', $recordID);
        $check_record = $this->db->get('taxes');
        
        if($check_record->num_rows() == 0) {
            return array(
                'status' => 'error',
                'title' => 'Record Not Found',
                'message' => 'Tax not found',
                'type' => 'error'
            );
        }

        $data = array(
            'status' => 3,
            'updatedatetime' => $updatedatetime
        );

        $this->db->where('id', $recordID);
        $this->db->update('taxes', $data);

        if ($this->db->affected_rows() >= 0) {
            $this->db->trans_commit();
            return array(
                'status' => 'success',
                'title' => 'Deleted',
                'message' => 'Tax deleted successfully',
                'type' => 'error'
            );
        } else {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Error',
                'message' => 'Failed to delete tax',
                'type' => 'error'
            );
        }
    }
    
    // ==================== SS CRUD OPERATIONS ====================
    
    // CREATE or UPDATE SS
    public function SSInsertUpdate(){
        $this->db->trans_begin();
        
        $name = trim($this->input->post('name'));
        $rate = trim($this->input->post('rate'));
        
        $recordOption = $this->input->post('recordOption');
        $recordID = $this->input->post('recordID');
        
        $current_datetime = date('Y-m-d H:i:s');
        
        // Validation
        if(empty($name)) {
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'SS name is required',
                'type' => 'warning'
            );
        }
        
        if(empty($rate) || !is_numeric($rate) || $rate < 0 || $rate > 100) {
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'SS rate must be a valid percentage (0-100)',
                'type' => 'warning'
            );
        }
        
        if($recordOption == 1){ // INSERT
            // Check duplicate
            $this->db->where('name', $name);
            $this->db->where('status !=', 3);
            if($this->db->get('ss_table')->num_rows() > 0){
                return array(
                    'status' => 'error',
                    'title' => 'Duplicate Entry',
                    'message' => 'SS name already exists',
                    'type' => 'warning'
                );
            }
            
            $data = array(
                'name' => $name,
                'rate' => $rate,
                'status' => 1,
                'insertdatetime' => $current_datetime
            );
            
            $this->db->insert('ss_table', $data);
            $insert_id = $this->db->insert_id();
            
            if ($insert_id > 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Success',
                    'message' => 'SS added successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to add SS',
                    'type' => 'error'
                );
            }
            
        } else { // UPDATE
            if(empty($recordID)) {
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Record ID is required',
                    'type' => 'error'
                );
            }
            
            // Check duplicate (exclude current)
            $this->db->where('name', $name);
            $this->db->where('id !=', $recordID);
            $this->db->where('status !=', 3);
            if($this->db->get('ss_table')->num_rows() > 0){
                return array(
                    'status' => 'error',
                    'title' => 'Duplicate Entry',
                    'message' => 'SS name already exists',
                    'type' => 'warning'
                );
            }
            
            $data = array(
                'name' => $name,
                'rate' => $rate,
                'updatedatetime' => $current_datetime
            );
            
            $this->db->where('id', $recordID);
            $this->db->update('ss_table', $data);
            
            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Success',
                    'message' => 'SS updated successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to update SS',
                    'type' => 'error'
                );
            }
        }
    }
    
    // READ - Get single SS record
    public function SSEdit(){
        $recordID = $this->input->post('recordID');
        
        if(empty($recordID)) {
            return array(
                'status' => 'error',
                'message' => 'Record ID is required'
            );
        }
        
        $this->db->select('*');
        $this->db->from('ss_table');
        $this->db->where('id', $recordID);
        
        $respond = $this->db->get();
        
        if($respond->num_rows() > 0){
            $row = $respond->row();
            return array(
                'status' => 'success',
                'data' => array(
                    'id' => $row->id,
                    'name' => $row->name,
                    'rate' => $row->rate,
                    'status' => $row->status
                )
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'SS not found'
            );
        }
    }
    
    // UPDATE Status (Activate/Deactivate)
    public function SSStatus($recordID, $type){
        $this->db->trans_begin();

        $updatedatetime = date('Y-m-d H:i:s');

        // Check if record exists
        $this->db->where('id', $recordID);
        $check_record = $this->db->get('ss_table');
        
        if($check_record->num_rows() == 0) {
            return array(
                'status' => 'error',
                'title' => 'Record Not Found',
                'message' => 'SS not found',
                'type' => 'error'
            );
        }

        $data = array(
            'status' => ($type == 1) ? 1 : 2,
            'updatedatetime' => $updatedatetime
        );

        $this->db->where('id', $recordID);
        $this->db->update('ss_table', $data);

        if ($this->db->affected_rows() >= 0) {
            $this->db->trans_commit();
            $action = ($type == 1) ? 'activated' : 'deactivated';
            return array(
                'status' => 'success',
                'title' => ucfirst($action),
                'message' => 'SS ' . $action . ' successfully',
                'type' => ($type == 1) ? 'success' : 'warning'
            );
        } else {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Error',
                'message' => 'Failed to change SS status',
                'type' => 'error'
            );
        }
    }
    
    // DELETE SS (Soft Delete - status = 3)
    public function DeleteSS($recordID){
        $this->db->trans_begin();

        $updatedatetime = date('Y-m-d H:i:s');

        // Check if record exists
        $this->db->where('id', $recordID);
        $check_record = $this->db->get('ss_table');
        
        if($check_record->num_rows() == 0) {
            return array(
                'status' => 'error',
                'title' => 'Record Not Found',
                'message' => 'SS not found',
                'type' => 'error'
            );
        }

        $data = array(
            'status' => 3,
            'updatedatetime' => $updatedatetime
        );

        $this->db->where('id', $recordID);
        $this->db->update('ss_table', $data);

        if ($this->db->affected_rows() >= 0) {
            $this->db->trans_commit();
            return array(
                'status' => 'success',
                'title' => 'Deleted',
                'message' => 'SS deleted successfully',
                'type' => 'error'
            );
        } else {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Error',
                'message' => 'Failed to delete SS',
                'type' => 'error'
            );
        }
    }
    
    // ==================== HELPER FUNCTIONS ====================
    
    // Get all active taxes for dropdown
    public function GetActiveTaxes(){
        $this->db->select('id, name, rate');
        $this->db->from('taxes');
        $this->db->where('status', 1);
        $this->db->order_by('name', 'ASC');
        
        $query = $this->db->get();
        
        $taxes = array();
        if($query->num_rows() > 0){
            foreach($query->result() as $row){
                $taxes[] = array(
                    'id' => $row->id,
                    'name' => $row->name,
                    'rate' => $row->rate
                );
            }
        }
        
        return $taxes;
    }
    
    // Get all active SS for dropdown
    public function GetActiveSS(){
        $this->db->select('id, name, rate');
        $this->db->from('ss_table');
        $this->db->where('status', 1);
        $this->db->order_by('name', 'ASC');
        
        $query = $this->db->get();
        
        $ss_list = array();
        if($query->num_rows() > 0){
            foreach($query->result() as $row){
                $ss_list[] = array(
                    'id' => $row->id,
                    'name' => $row->name,
                    'rate' => $row->rate
                );
            }
        }
        
        return $ss_list;
    }
    
    // Get all taxes (for reports)
    public function GetAllTaxes(){
        $this->db->select('*');
        $this->db->from('taxes');
        $this->db->where('status !=', 3);
        $this->db->order_by('name', 'ASC');
        
        return $this->db->get()->result_array();
    }
    
    // Get all SS (for reports)
    public function GetAllSS(){
        $this->db->select('*');
        $this->db->from('ss_table');
        $this->db->where('status !=', 3);
        $this->db->order_by('name', 'ASC');
        
        return $this->db->get()->result_array();
    }
    
    // Get tax by ID
    public function GetTaxById($id){
        $this->db->select('*');
        $this->db->from('taxes');
        $this->db->where('id', $id);
        $this->db->where('status', 1);
        
        $query = $this->db->get();
        return ($query->num_rows() > 0) ? $query->row_array() : false;
    }
    
    // Get SS by ID
    public function GetSSById($id){
        $this->db->select('*');
        $this->db->from('ss_table');
        $this->db->where('id', $id);
        $this->db->where('status', 1);
        
        $query = $this->db->get();
        return ($query->num_rows() > 0) ? $query->row_array() : false;
    }
    
    // Check if tax exists
    public function CheckTaxExists($name, $exclude_id = null){
        $this->db->where('name', $name);
        $this->db->where('status !=', 3);
        
        if($exclude_id){
            $this->db->where('id !=', $exclude_id);
        }
        
        return $this->db->get('taxes')->num_rows() > 0;
    }
    
    // Check if SS exists
    public function CheckSSExists($name, $exclude_id = null){
        $this->db->where('name', $name);
        $this->db->where('status !=', 3);
        
        if($exclude_id){
            $this->db->where('id !=', $exclude_id);
        }
        
        return $this->db->get('ss_table')->num_rows() > 0;
    }
}
?>
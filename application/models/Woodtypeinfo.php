<?php
class Woodtypeinfo extends CI_Model {
    
    public function Woodtypeinsertupdate(){
        $this->db->trans_begin();
        
        $userID = $_SESSION['userid'];
        $woodtypename = $this->input->post('woodtypename');
        $description = $this->input->post('description');
        
        $recordOption = $this->input->post('recordOption');
        if(!empty($this->input->post('recordID'))){ 
            $recordID = $this->input->post('recordID'); 
        }
        
        $updatedatetime = date('Y-m-d H:i:s');
        
        if($recordOption == 1){
            // Check for duplicate wood type name (only if not empty or default)
            if(!empty(trim($woodtypename)) && trim($woodtypename) != '-') {
                $this->db->where('wood_type_name', $woodtypename);
                $this->db->where('status !=', 3);
                $check = $this->db->get('tbl_wood_type');
                
                if($check->num_rows() > 0){
                    $this->db->trans_rollback();
                    return array(
                        'status' => 'error',
                        'title' => 'Duplicate Entry',
                        'message' => 'Wood type name already exists. Please use a different name.',
                        'type' => 'warning'
                    );
                }
            }
            
            // Insert new wood type with default values
            $data = array(
                'wood_type_name' => (!empty(trim($woodtypename))) ? trim($woodtypename) : '-',
                'description' => (!empty(trim($description))) ? trim($description) : '-',
                'status' => '1',
                'insertdatetime' => $updatedatetime
            );
            $this->db->insert('tbl_wood_type', $data);
            
        } else {
            // Update existing wood type with default values
            $data = array(
                'wood_type_name' => (!empty(trim($woodtypename))) ? trim($woodtypename) : '-',
                'description' => (!empty(trim($description))) ? trim($description) : '-',
                'updatedatetime' => $updatedatetime
            );
            $this->db->where('idtbl_wood_type', $recordID);
            $this->db->update('tbl_wood_type', $data);
        }
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === TRUE) {
            $this->db->trans_commit();
            return array(
                'status' => 'success',
                'title' => ($recordOption == 1) ? 'Wood Type Added' : 'Wood Type Updated',
                'message' => ($recordOption == 1) ? 'Wood Type Added Successfully' : 'Wood Type Updated Successfully',
                'type' => ($recordOption == 1) ? 'success' : 'info'
            );
        } else {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Record Error',
                'message' => 'An error occurred while saving the wood type',
                'type' => 'error'
            );
        }
    }
    
    public function Woodtypeedit(){
        $recordID = $this->input->post('recordID');
        
        // Debug: Check if recordID is received
        if(empty($recordID)) {
            return array(
                'status' => 'error',
                'message' => 'Record ID is required'
            );
        }
        
        $this->db->select('*');
        $this->db->from('tbl_wood_type');
        $this->db->where('idtbl_wood_type', $recordID);
        // Remove status check to allow editing of inactive records too
        
        $respond = $this->db->get();
        
        if($respond->num_rows() > 0){
            $row = $respond->row();
            return array(
                'status' => 'success',
                'data' => array(
                    'id' => $row->idtbl_wood_type,
                    'woodtypename' => $row->wood_type_name,
                    'description' => $row->description,
                    'status' => $row->status
                )
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'Wood type not found. Record ID: ' . $recordID
            );
        }
    }
    
    public function Woodtypestatus($recordID, $type){
        $this->db->trans_begin();

        $userID = $_SESSION['userid'];
        $updatedatetime = date('Y-m-d H:i:s');

        // First check if record exists
        $this->db->where('idtbl_wood_type', $recordID);
        $check_record = $this->db->get('tbl_wood_type');
        
        if($check_record->num_rows() == 0) {
            return array(
                'status' => 'error',
                'title' => 'Record Not Found',
                'message' => 'Wood type not found in the database',
                'type' => 'error'
            );
        }

        if($type == 1){
            // Activate wood type
            $data = array(
                'status' => '1',
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_wood_type', $recordID);
            $this->db->update('tbl_wood_type', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Wood Type Activated',
                    'message' => 'Wood Type Activated Successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while activating the wood type',
                    'type' => 'error'
                );
            }
        }
        else if($type == 2){
            // Deactivate wood type
            $data = array(
                'status' => '2',
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_wood_type', $recordID);
            $this->db->update('tbl_wood_type', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Wood Type Deactivated',
                    'message' => 'Wood Type Deactivated Successfully',
                    'type' => 'warning'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while deactivating the wood type',
                    'type' => 'error'
                );
            }
        }
        else if($type == 3){
            // Delete wood type
            $data = array(
                'status' => '3',
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_wood_type', $recordID);
            $this->db->update('tbl_wood_type', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Wood Type Deleted',
                    'message' => 'Wood Type Deleted Successfully',
                    'type' => 'error'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while deleting the wood type',
                    'type' => 'error'
                );
            }
        }
    }
}
?>
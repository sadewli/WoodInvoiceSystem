<?php
class Locationinfo extends CI_Model {
    
    public function Locationinsertupdate(){
        $this->db->trans_begin();
        
        $userID = $_SESSION['userid'];
        $location_name = $this->input->post('location_name');
        $description = $this->input->post('description');
        
        $recordOption = $this->input->post('recordOption');
        if(!empty($this->input->post('recordID'))){ 
            $recordID = $this->input->post('recordID'); 
        }
        
        $updatedatetime = date('Y-m-d H:i:s');
        
        if($recordOption == 1){
            // Check for duplicate location name
            if(!empty(trim($location_name)) && trim($location_name) != '-') {
                $this->db->where('location_name', $location_name);
                $this->db->where('status !=', 3);
                $check = $this->db->get('tbl_location_master');
                
                if($check->num_rows() > 0){
                    $this->db->trans_rollback();
                    return array(
                        'status' => 'error',
                        'title' => 'Duplicate Entry',
                        'message' => 'Location name already exists. Please use a different name.',
                        'type' => 'warning'
                    );
                }
            }
            
            // Insert new location with default values
            $data = array(
                'location_name' => (!empty(trim($location_name))) ? trim($location_name) : '-',
                'description' => (!empty(trim($description))) ? trim($description) : '-',
                'status' => '1',
                'insertdatetime' => $updatedatetime
            );
            
            $this->db->insert('tbl_location_master', $data);
            
            if ($this->db->affected_rows() > 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Location Added',
                    'message' => 'Location Added Successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Insert Error',
                    'message' => 'Failed to insert location record',
                    'type' => 'error'
                );
            }
            
        } else {
            // Check for duplicate location name (excluding current record)
            if(!empty(trim($location_name)) && trim($location_name) != '-') {
                $this->db->where('location_name', $location_name);
                $this->db->where('idtbl_location !=', $recordID);
                $this->db->where('status !=', 3);
                $check = $this->db->get('tbl_location_master');
                
                if($check->num_rows() > 0){
                    $this->db->trans_rollback();
                    return array(
                        'status' => 'error',
                        'title' => 'Duplicate Entry',
                        'message' => 'Location name already exists. Please use a different name.',
                        'type' => 'warning'
                    );
                }
            }
            
            // Update existing location with default values
            $data = array(
                'location_name' => (!empty(trim($location_name))) ? trim($location_name) : '-',
                'description' => (!empty(trim($description))) ? trim($description) : '-',
                'updatedatetime' => $updatedatetime
            );
            
            $this->db->where('idtbl_location', $recordID);
            $this->db->update('tbl_location_master', $data);
            
            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Location Updated',
                    'message' => 'Location Updated Successfully',
                    'type' => 'info'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Update Error',
                    'message' => 'Failed to update location record',
                    'type' => 'error'
                );
            }
        }
    }
    
    public function Locationedit(){
        $recordID = $this->input->post('recordID');
        
        if(empty($recordID)) {
            return array(
                'status' => 'error',
                'message' => 'Record ID is required'
            );
        }
        
        $this->db->select('*');
        $this->db->from('tbl_location_master');
        $this->db->where('idtbl_location', $recordID);
        
        $respond = $this->db->get();
        
        if($respond->num_rows() > 0){
            $row = $respond->row();
            return array(
                'status' => 'success',
                'data' => array(
                    'id' => $row->idtbl_location,
                    'location_name' => $row->location_name,
                    'description' => $row->description,
                    'status' => $row->status
                )
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'Location not found. Record ID: ' . $recordID
            );
        }
    }
    
    public function Getlocationdetails(){
        $locationID = $this->input->post('location_id');
        
        $this->db->select('*');
        $this->db->from('tbl_location_master');
        $this->db->where('idtbl_location', $locationID);
        $this->db->where('status', 1);
        
        $respond = $this->db->get();
        
        if($respond->num_rows() > 0){
            $row = $respond->row();
            return array(
                'status' => 'success',
                'data' => array(
                    'id' => $row->idtbl_location,
                    'location_name' => $row->location_name,
                    'description' => $row->description
                )
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'Location not found'
            );
        }
    }
    
    public function Locationstatus($recordID, $type){
        $this->db->trans_begin();

        $userID = $_SESSION['userid'];
        $updatedatetime = date('Y-m-d H:i:s');

        // First check if record exists
        $this->db->where('idtbl_location', $recordID);
        $check_record = $this->db->get('tbl_location_master');
        
        if($check_record->num_rows() == 0) {
            return array(
                'status' => 'error',
                'title' => 'Record Not Found',
                'message' => 'Location not found in the database',
                'type' => 'error'
            );
        }

        if($type == 1){
            // Activate location
            $data = array(
                'status' => '1',
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_location', $recordID);
            $this->db->update('tbl_location_master', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Location Activated',
                    'message' => 'Location Activated Successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while activating the location',
                    'type' => 'error'
                );
            }
        }
        else if($type == 2){
            // Deactivate location
            $data = array(
                'status' => '0',
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_location', $recordID);
            $this->db->update('tbl_location_master', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Location Deactivated',
                    'message' => 'Location Deactivated Successfully',
                    'type' => 'warning'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while deactivating the location',
                    'type' => 'error'
                );
            }
        }
        else if($type == 3){
            // Delete location
            $data = array(
                'status' => '3',
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_location', $recordID);
            $this->db->update('tbl_location_master', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Location Deleted',
                    'message' => 'Location Deleted Successfully',
                    'type' => 'error'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while deleting the location',
                    'type' => 'error'
                );
            }
        }
    }
}
?>
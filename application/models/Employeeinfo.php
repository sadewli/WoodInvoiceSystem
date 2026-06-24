<?php
class Employeeinfo extends CI_Model {
    
    public function Employeeinsertupdate(){
        $this->db->trans_begin();
        
        $userID = $_SESSION['userid'];
        $employee_name = $this->input->post('employee_name');
        $note = $this->input->post('note');
        
        $recordOption = $this->input->post('recordOption');
        if(!empty($this->input->post('recordID'))){ 
            $recordID = $this->input->post('recordID'); 
        }
        
        $updatedatetime = date('Y-m-d H:i:s');
        
        if($recordOption == 1){
            // Check for duplicate employee name (only if not empty)
            if(!empty(trim($employee_name)) && trim($employee_name) != '-') {
                $this->db->where('employee_name', $employee_name);
                $this->db->where('status !=', 3);
                $check = $this->db->get('tbl_employee_master');
                
                if($check->num_rows() > 0){
                    $this->db->trans_rollback();
                    return array(
                        'status' => 'error',
                        'title' => 'Duplicate Entry',
                        'message' => 'Employee name already exists. Please use a different name.',
                        'type' => 'warning'
                    );
                }
            }
            
            // Insert new employee with default values
            $data = array(
                'employee_name' => (!empty(trim($employee_name))) ? trim($employee_name) : '-',
                'note' => (!empty(trim($note))) ? trim($note) : '-',
                'status' => '1',
                'insertdatetime' => $updatedatetime
            );
            
            $this->db->insert('tbl_employee_master', $data);
            
            if ($this->db->affected_rows() > 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Employee Added',
                    'message' => 'Employee Added Successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Insert Error',
                    'message' => 'Failed to insert employee record',
                    'type' => 'error'
                );
            }
            
        } else {
            // Check for duplicate employee name (excluding current record, only if not empty)
            if(!empty(trim($employee_name)) && trim($employee_name) != '-') {
                $this->db->where('employee_name', $employee_name);
                $this->db->where('idtbl_employee_master !=', $recordID);
                $this->db->where('status !=', 3);
                $check = $this->db->get('tbl_employee_master');
                
                if($check->num_rows() > 0){
                    $this->db->trans_rollback();
                    return array(
                        'status' => 'error',
                        'title' => 'Duplicate Entry',
                        'message' => 'Employee name already exists. Please use a different name.',
                        'type' => 'warning'
                    );
                }
            }
            
            // Update existing employee with default values
            $data = array(
                'employee_name' => (!empty(trim($employee_name))) ? trim($employee_name) : '-',
                'note' => (!empty(trim($note))) ? trim($note) : '-',
                'updatedatetime' => $updatedatetime
            );
            
            $this->db->where('idtbl_employee_master', $recordID);
            $this->db->update('tbl_employee_master', $data);
            
            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Employee Updated',
                    'message' => 'Employee Updated Successfully',
                    'type' => 'info'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Update Error',
                    'message' => 'Failed to update employee record',
                    'type' => 'error'
                );
            }
        }
    }
    
    public function Employeeedit(){
        $recordID = $this->input->post('recordID');
        
        // Debug: Check if recordID is received
        if(empty($recordID)) {
            return array(
                'status' => 'error',
                'message' => 'Record ID is required'
            );
        }
        
        $this->db->select('*');
        $this->db->from('tbl_employee_master');
        $this->db->where('idtbl_employee_master', $recordID);
        
        $respond = $this->db->get();
        
        if($respond->num_rows() > 0){
            $row = $respond->row();
            return array(
                'status' => 'success',
                'data' => array(
                    'id' => $row->idtbl_employee_master,
                    'employee_name' => $row->employee_name,
                    'note' => $row->note,
                    'status' => $row->status
                )
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'Employee not found. Record ID: ' . $recordID
            );
        }
    }
    
    public function Getemployeedetails(){
        $employeeID = $this->input->post('employee_id');
        
        $this->db->select('*');
        $this->db->from('tbl_employee_master');
        $this->db->where('idtbl_employee_master', $employeeID);
        $this->db->where('status', 1);
        
        $respond = $this->db->get();
        
        if($respond->num_rows() > 0){
            $row = $respond->row();
            return array(
                'status' => 'success',
                'data' => array(
                    'id' => $row->idtbl_employee_master,
                    'employee_name' => $row->employee_name,
                    'note' => $row->note
                )
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'Employee not found'
            );
        }
    }
    
    public function Employeestatus($recordID, $type){
        $this->db->trans_begin();

        $userID = $_SESSION['userid'];
        $updatedatetime = date('Y-m-d H:i:s');

        // First check if record exists
        $this->db->where('idtbl_employee_master', $recordID);
        $check_record = $this->db->get('tbl_employee_master');
        
        if($check_record->num_rows() == 0) {
            return array(
                'status' => 'error',
                'title' => 'Record Not Found',
                'message' => 'Employee not found in the database',
                'type' => 'error'
            );
        }

        if($type == 1){
            // Activate employee
            $data = array(
                'status' => '1',
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_employee_master', $recordID);
            $this->db->update('tbl_employee_master', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Employee Activated',
                    'message' => 'Employee Activated Successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while activating the employee',
                    'type' => 'error'
                );
            }
        }
        else if($type == 2){
            // Deactivate employee
            $data = array(
                'status' => '2',
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_employee_master', $recordID);
            $this->db->update('tbl_employee_master', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Employee Deactivated',
                    'message' => 'Employee Deactivated Successfully',
                    'type' => 'warning'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while deactivating the employee',
                    'type' => 'error'
                );
            }
        }
        else if($type == 3){
            // Delete employee
            $data = array(
                'status' => '3',
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('idtbl_employee_master', $recordID);
            $this->db->update('tbl_employee_master', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Employee Deleted',
                    'message' => 'Employee Deleted Successfully',
                    'type' => 'error'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Record Error',
                    'message' => 'An error occurred while deleting the employee',
                    'type' => 'error'
                );
            }
        }
    }
}
?>
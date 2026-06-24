<?php
class Cuslocationinfo extends CI_Model {
    
    // ==================== CUSTOMER DELIVERY LOCATIONS FUNCTIONS ====================
    
    public function CustomerLocationInsertUpdate(){
        $this->db->trans_begin();
        
        $userID = $_SESSION['userid'];
        $customer_id = $this->input->post('customer_id');
        $location_name = trim($this->input->post('location_name'));
        $address_line_01 = trim($this->input->post('address_line_01'));
        $address_line_02 = trim($this->input->post('address_line_02'));
        $address_line_03 = trim($this->input->post('address_line_03'));
        $city = trim($this->input->post('city'));
        $note = trim($this->input->post('note'));
        $is_default = $this->input->post('is_default') ? 1 : 0;
        
        $recordOption = $this->input->post('recordOption');
        $recordID = $this->input->post('recordID');
        
        $current_datetime = date('Y-m-d H:i:s');
        
        // Validate required fields
        if(empty($customer_id) || $customer_id == '') {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'Please select a customer',
                'type' => 'warning'
            );
        }
        
        if(empty($location_name) || $location_name == '') {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'Location name is required',
                'type' => 'warning'
            );
        }
        
        // Validate at least one address line
        if(empty($address_line_01) && empty($address_line_02) && empty($address_line_03)) {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'At least one address line is required',
                'type' => 'warning'
            );
        }
        
        if($recordOption == 1){
            // INSERT NEW LOCATION
            
            // Check for duplicate location name for same customer
            $this->db->where('customer_id', $customer_id);
            $this->db->where('location_name', $location_name);
            $this->db->where('status !=', 3); // Not deleted
            $check = $this->db->get('tbl_customer_delivery_locations');
            
            if($check->num_rows() > 0){
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Duplicate Entry',
                    'message' => 'Location name already exists for this customer',
                    'type' => 'warning'
                );
            }
            
            // If this is default location, unset other defaults for this customer
            if($is_default == 1) {
                $this->db->where('customer_id', $customer_id);
                $this->db->update('tbl_customer_delivery_locations', array('is_default' => 0));
            }
            
            // Insert data
            $data = array(
                'customer_id' => $customer_id,
                'location_name' => $location_name,
                'address_line_01' => (!empty($address_line_01)) ? $address_line_01 : '-',
                'address_line_02' => (!empty($address_line_02)) ? $address_line_02 : '-',
                'address_line_03' => (!empty($address_line_03)) ? $address_line_03 : '-',
                'city' => (!empty($city)) ? $city : '-',
                'note' => $note,
                'is_default' => $is_default,
                'status' => 1,
                'insertdatetime' => $current_datetime
            );
            
            $this->db->insert('tbl_customer_delivery_locations', $data);
            $insert_id = $this->db->insert_id();
            
            if ($insert_id > 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Success',
                    'message' => 'Delivery location added successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to add delivery location',
                    'type' => 'error'
                );
            }
            
        } else {
            // UPDATE EXISTING LOCATION
            
            if(empty($recordID)) {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Record ID is required for update',
                    'type' => 'error'
                );
            }
            
            // Check for duplicate location name (excluding current record)
            $this->db->where('customer_id', $customer_id);
            $this->db->where('location_name', $location_name);
            $this->db->where('id !=', $recordID);
            $this->db->where('status !=', 3);
            $check = $this->db->get('tbl_customer_delivery_locations');
            
            if($check->num_rows() > 0){
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Duplicate Entry',
                    'message' => 'Location name already exists for this customer',
                    'type' => 'warning'
                );
            }
            
            // If this is default location, unset other defaults for this customer
            if($is_default == 1) {
                $this->db->where('customer_id', $customer_id);
                $this->db->where('id !=', $recordID);
                $this->db->update('tbl_customer_delivery_locations', array('is_default' => 0));
            }
            
            // Update data
            $data = array(
                'customer_id' => $customer_id,
                'location_name' => $location_name,
                'address_line_01' => (!empty($address_line_01)) ? $address_line_01 : '-',
                'address_line_02' => (!empty($address_line_02)) ? $address_line_02 : '-',
                'address_line_03' => (!empty($address_line_03)) ? $address_line_03 : '-',
                'city' => (!empty($city)) ? $city : '-',
                'note' => $note,
                'is_default' => $is_default,
                'updatedatetime' => $current_datetime
            );
            
            $this->db->where('id', $recordID);
            $this->db->update('tbl_customer_delivery_locations', $data);
            
            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Success',
                    'message' => 'Delivery location updated successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to update delivery location',
                    'type' => 'error'
                );
            }
        }
    }
    
    public function CustomerLocationEdit(){
        $recordID = $this->input->post('recordID');
        
        if(empty($recordID)) {
            return array(
                'status' => 'error',
                'message' => 'Record ID is required'
            );
        }
        
        $this->db->select('l.*, c.customer_name, c.customer_code');
        $this->db->from('tbl_customer_delivery_locations l');
        $this->db->join('tbl_customer_master c', 'c.idtbl_customer_master = l.customer_id', 'left');
        $this->db->where('l.id', $recordID);
        
        $respond = $this->db->get();
        
        if($respond->num_rows() > 0){
            $row = $respond->row();
            return array(
                'status' => 'success',
                'data' => array(
                    'id' => $row->id,
                    'customer_id' => $row->customer_id,
                    'customer_name' => $row->customer_name,
                    'customer_code' => $row->customer_code,
                    'location_name' => $row->location_name,
                    'address_line_01' => $row->address_line_01,
                    'address_line_02' => $row->address_line_02,
                    'address_line_03' => $row->address_line_03,
                    'city' => $row->city,
                    'note' => $row->note,
                    'is_default' => $row->is_default,
                    'status' => $row->status
                )
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'Delivery location not found'
            );
        }
    }
    
    public function CustomerLocationStatus($recordID, $type){
        $this->db->trans_begin();

        $userID = $_SESSION['userid'];
        $updatedatetime = date('Y-m-d H:i:s');

        // First check if record exists
        $this->db->where('id', $recordID);
        $check_record = $this->db->get('tbl_customer_delivery_locations');
        
        if($check_record->num_rows() == 0) {
            return array(
                'status' => 'error',
                'title' => 'Record Not Found',
                'message' => 'Delivery location not found',
                'type' => 'error'
            );
        }

        $record = $check_record->row();
        
        if($type == 1){
            // Activate (status = 1)
            $data = array(
                'status' => 1,
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('id', $recordID);
            $this->db->update('tbl_customer_delivery_locations', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Activated',
                    'message' => 'Delivery location activated successfully',
                    'type' => 'success'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to activate delivery location',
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
            $this->db->update('tbl_customer_delivery_locations', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Deactivated',
                    'message' => 'Delivery location deactivated successfully',
                    'type' => 'warning'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to deactivate delivery location',
                    'type' => 'error'
                );
            }
        }
        else if($type == 3){
            // Delete (status = 3)
            // Check if this is default location
            if($record->is_default == 1) {
                return array(
                    'status' => 'error',
                    'title' => 'Cannot Delete',
                    'message' => 'Cannot delete default delivery location. Please set another location as default first.',
                    'type' => 'error'
                );
            }
            
            $data = array(
                'status' => 3,
                'updatedatetime' => $updatedatetime
            );

            $this->db->where('id', $recordID);
            $this->db->update('tbl_customer_delivery_locations', $data);

            if ($this->db->affected_rows() >= 0) {
                $this->db->trans_commit();
                return array(
                    'status' => 'success',
                    'title' => 'Deleted',
                    'message' => 'Delivery location deleted successfully',
                    'type' => 'error'
                );
            } else {
                $this->db->trans_rollback();
                return array(
                    'status' => 'error',
                    'title' => 'Error',
                    'message' => 'Failed to delete delivery location',
                    'type' => 'error'
                );
            }
        }
    }
    
    public function SetDefaultLocation($recordID, $customer_id){
        $this->db->trans_begin();

        $updatedatetime = date('Y-m-d H:i:s');

        // First check if record exists
        $this->db->where('id', $recordID);
        $check_record = $this->db->get('tbl_customer_delivery_locations');
        
        if($check_record->num_rows() == 0) {
            return array(
                'status' => 'error',
                'title' => 'Record Not Found',
                'message' => 'Delivery location not found',
                'type' => 'error'
            );
        }

        // Unset all defaults for this customer
        $data_reset = array(
            'is_default' => 0,
            'updatedatetime' => $updatedatetime
        );

        $this->db->where('customer_id', $customer_id);
        $this->db->update('tbl_customer_delivery_locations', $data_reset);
        
        // Set new default
        $data_set = array(
            'is_default' => 1,
            'updatedatetime' => $updatedatetime
        );

        $this->db->where('id', $recordID);
        $this->db->update('tbl_customer_delivery_locations', $data_set);

        if ($this->db->affected_rows() >= 0) {
            $this->db->trans_commit();
            return array(
                'status' => 'success',
                'title' => 'Default Location Set',
                'message' => 'Default delivery location set successfully',
                'type' => 'success'
            );
        } else {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'title' => 'Error',
                'message' => 'Failed to set default location',
                'type' => 'error'
            );
        }
    }
    
    // ==================== HELPER FUNCTIONS ====================
    
    public function GetActiveCustomers(){
        $this->db->select('idtbl_customer_master as id, customer_code, customer_name');
        $this->db->from('tbl_customer_master');
        $this->db->where('status', 1);
        $this->db->order_by('customer_name', 'ASC');
        
        $query = $this->db->get();
        
        $customers = array();
        if($query->num_rows() > 0){
            foreach($query->result() as $row){
                $customers[] = array(
                    'id' => $row->id,
                    'customer_code' => $row->customer_code,
                    'customer_name' => $row->customer_name
                );
            }
            
            return array(
                'status' => 'success',
                'data' => $customers
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'No active customers found'
            );
        }
    }
    
    public function GetLocationsByCustomer($customer_id){
        $this->db->select('id, location_name, address_line_01, address_line_02, address_line_03, city, is_default');
        $this->db->from('tbl_customer_delivery_locations');
        $this->db->where('customer_id', $customer_id);
        $this->db->where('status', 1);
        $this->db->order_by('is_default', 'DESC');
        $this->db->order_by('location_name', 'ASC');
        
        $query = $this->db->get();
        
        $locations = array();
        if($query->num_rows() > 0){
            foreach($query->result() as $row){
                $locations[] = array(
                    'id' => $row->id,
                    'location_name' => $row->location_name,
                    'address_line_01' => $row->address_line_01,
                    'address_line_02' => $row->address_line_02,
                    'address_line_03' => $row->address_line_03,
                    'city' => $row->city,
                    'is_default' => $row->is_default
                );
            }
            
            return array(
                'status' => 'success',
                'data' => $locations
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'No delivery locations found for this customer'
            );
        }
    }
    
    public function GetCustomerDetails($customer_id){
        $this->db->select('*');
        $this->db->from('tbl_customer_master');
        $this->db->where('idtbl_customer_master', $customer_id);
        
        $query = $this->db->get();
        
        if($query->num_rows() > 0){
            $row = $query->row();
            return array(
                'status' => 'success',
                'data' => array(
                    'id' => $row->idtbl_customer_master,
                    'customer_code' => $row->customer_code,
                    'customer_name' => $row->customer_name,
                    'contact_person' => $row->contact_person,
                    'address' => $row->address,
                    'phone' => $row->phone
                )
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'Customer not found'
            );
        }
    }
}
?>
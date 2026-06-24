<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customerinfo extends CI_Model {
    
    public function __construct() {
        parent::__construct();
    }
    
    // ==================================================
    // CRUD FUNCTIONS
    // ==================================================
    
    public function Customerinsertupdate() {
        try {
            $recordOption = $this->input->post('recordOption');
            $recordID = $this->input->post('recordID');
            
            // Prepare data array based on ACTUAL table structure (NO EMAIL)
            $data = array(
                'customer_code' => trim($this->input->post('customer_code')),
                'customer_name' => trim($this->input->post('customer_name')),
                'contact_person' => $this->input->post('contact_person') ? trim($this->input->post('contact_person')) : NULL,
                'address' => $this->input->post('address') ? trim($this->input->post('address')) : NULL,
                'phone' => $this->input->post('phone') ? trim($this->input->post('phone')) : NULL,
                'note' => $this->input->post('note') ? trim($this->input->post('note')) : NULL,
                'status' => 1, // Default active status
                'updatedatetime' => date('Y-m-d H:i:s')
            );
            
            if($recordOption == '1') { // Insert new record
                // Check if customer code already exists
                $check_result = $this->CheckCustomerCode($data['customer_code'], NULL);
                if(!$check_result['available']) {
                    return array(
                        'status' => 'error',
                        'title' => 'Error!',
                        'message' => 'Customer code already exists!',
                        'type' => 'error'
                    );
                }
                
                $data['insertdatetime'] = date('Y-m-d H:i:s');
                $this->db->insert('tbl_customer_master', $data);
                $insert_id = $this->db->insert_id();
                
                if($insert_id) {
                    return array(
                        'status' => 'success',
                        'title' => 'Success!',
                        'message' => 'Customer added successfully!',
                        'type' => 'success',
                        'id' => $insert_id
                    );
                } else {
                    throw new Exception('Failed to insert customer');
                }
                
            } else { // Update existing record
                // Check if customer code already exists for another customer
                $check_result = $this->CheckCustomerCode($data['customer_code'], $recordID);
                if(!$check_result['available']) {
                    return array(
                        'status' => 'error',
                        'title' => 'Error!',
                        'message' => 'Customer code already exists for another customer!',
                        'type' => 'error'
                    );
                }
                
                $this->db->where('idtbl_customer_master', $recordID);
                $result = $this->db->update('tbl_customer_master', $data);
                
                if($result) {
                    return array(
                        'status' => 'success',
                        'title' => 'Success!',
                        'message' => 'Customer updated successfully!',
                        'type' => 'success'
                    );
                } else {
                    throw new Exception('Failed to update customer');
                }
            }
            
        } catch(Exception $e) {
            return array(
                'status' => 'error',
                'title' => 'Error!',
                'message' => 'An error occurred: ' . $e->getMessage(),
                'type' => 'error'
            );
        }
    }
    
    public function Customeredit() {
        try {
            $recordID = $this->input->post('recordID');
            
            $this->db->select('*');
            $this->db->from('tbl_customer_master');
            $this->db->where('idtbl_customer_master', $recordID);
            $this->db->where_in('status', [1, 2]); // Active and inactive only
            
            $query = $this->db->get();
            
            if($query->num_rows() > 0) {
                $data = $query->row_array();
                
                return array(
                    'status' => 'success',
                    'data' => array(
                        'id' => $data['idtbl_customer_master'],
                        'customer_code' => $data['customer_code'],
                        'customer_name' => $data['customer_name'],
                        'contact_person' => $data['contact_person'],
                        'address' => $data['address'],
                        'phone' => $data['phone'],
                        'note' => $data['note'],
                        'status' => $data['status'],
                        'insertdatetime' => $data['insertdatetime'],
                        'updatedatetime' => $data['updatedatetime']
                    )
                );
            } else {
                return array(
                    'status' => 'error',
                    'message' => 'Customer not found!'
                );
            }
            
        } catch(Exception $e) {
            return array(
                'status' => 'error',
                'message' => 'An error occurred: ' . $e->getMessage()
            );
        }
    }
    
    public function Customerstatus($recordID, $type) {
        try {
            // Validate type
            if(!in_array($type, [1, 2, 3])) {
                throw new Exception('Invalid status type');
            }
            
            // Check if customer exists
            $this->db->where('idtbl_customer_master', $recordID);
            $customer = $this->db->get('tbl_customer_master')->row();
            
            if(!$customer) {
                throw new Exception('Customer not found!');
            }
            
            // Update status
            $data = array(
                'status' => $type,
                'updatedatetime' => date('Y-m-d H:i:s')
            );
            
            $this->db->where('idtbl_customer_master', $recordID);
            $result = $this->db->update('tbl_customer_master', $data);
            
            if($result) {
                $messages = [
                    1 => ['title' => 'Activated!', 'message' => 'Customer activated successfully!', 'type' => 'success'],
                    2 => ['title' => 'Deactivated!', 'message' => 'Customer deactivated successfully!', 'type' => 'warning'],
                    3 => ['title' => 'Deleted!', 'message' => 'Customer deleted successfully!', 'type' => 'error']
                ];
                
                return array(
                    'status' => 'success',
                    'title' => $messages[$type]['title'],
                    'message' => $messages[$type]['message'],
                    'type' => $messages[$type]['type']
                );
            } else {
                throw new Exception('Failed to update customer status');
            }
            
        } catch(Exception $e) {
            return array(
                'status' => 'error',
                'title' => 'Error!',
                'message' => 'An error occurred: ' . $e->getMessage(),
                'type' => 'error'
            );
        }
    }
    
    public function CheckCustomerCode($customer_code, $recordID = NULL) {
        try {
            $this->db->select('customer_code');
            $this->db->from('tbl_customer_master');
            $this->db->where('customer_code', $customer_code);
            $this->db->where_in('status', [1, 2]); // Check only active and inactive
            
            if($recordID) {
                $this->db->where('idtbl_customer_master !=', $recordID);
            }
            
            $query = $this->db->get();
            
            if($query->num_rows() > 0) {
                return array(
                    'available' => false,
                    'message' => 'Customer code already exists!'
                );
            } else {
                return array(
                    'available' => true,
                    'message' => 'Customer code is available'
                );
            }
            
        } catch(Exception $e) {
            return array(
                'available' => false,
                'message' => 'Error checking customer code: ' . $e->getMessage()
            );
        }
    }
    
    // ==================================================
    // DATATABLE FUNCTIONS
    // ==================================================
    
    public function GetCustomerListDatatable() {
        try {
            $start = $this->input->post('start') ?: 0;
            $length = $this->input->post('length') ?: 10;
            $search_value = $this->input->post('search')['value'] ?: '';
            $order_column = $this->input->post('order')[0]['column'] ?: 1;
            $order_dir = $this->input->post('order')[0]['dir'] ?: 'asc';
            
            // Column mapping for ordering (according to table columns)
            $columns = array(
                0 => 'idtbl_customer_master',
                1 => 'customer_code',
                2 => 'customer_name',
                3 => 'contact_person',
                4 => 'phone',
                5 => 'status',
                6 => 'insertdatetime'
            );
            
            $order_by = isset($columns[$order_column]) ? $columns[$order_column] : 'customer_name';
            
            // Build query
            $this->db->select('
                idtbl_customer_master,
                customer_code,
                customer_name,
                contact_person,
                address,
                phone,
                note,
                status,
                DATE_FORMAT(insertdatetime, "%Y-%m-%d %H:%i") as insertdatetime,
                DATE_FORMAT(updatedatetime, "%Y-%m-%d %H:%i") as updatedatetime
            ');
            $this->db->from('tbl_customer_master');
            
            // Apply search filter
            if(!empty($search_value)) {
                $this->db->group_start();
                $this->db->like('customer_code', $search_value);
                $this->db->or_like('customer_name', $search_value);
                $this->db->or_like('contact_person', $search_value);
                $this->db->or_like('phone', $search_value);
                $this->db->or_like('address', $search_value);
                $this->db->or_like('note', $search_value);
                $this->db->group_end();
            }
            
            // Show only active and inactive customers (not deleted)
            $this->db->where_in('status', [1, 2]);
            
            // Get total count without limit
            $total_records_query = $this->db->get_compiled_select();
            
            // Apply ordering
            $this->db->order_by($order_by, $order_dir);
            
            // Apply limit for pagination
            if($length != -1) {
                $this->db->limit($length, $start);
            }
            
            $query = $this->db->get();
            $data = $query->result_array();
            
            // Get total filtered count
            $this->db->from('tbl_customer_master');
            if(!empty($search_value)) {
                $this->db->group_start();
                $this->db->like('customer_code', $search_value);
                $this->db->or_like('customer_name', $search_value);
                $this->db->or_like('contact_person', $search_value);
                $this->db->or_like('phone', $search_value);
                $this->db->or_like('address', $search_value);
                $this->db->or_like('note', $search_value);
                $this->db->group_end();
            }
            $this->db->where_in('status', [1, 2]);
            $total_filtered = $this->db->count_all_results();
            
            // Get total records (without search)
            $total_records = $this->db->where_in('status', [1, 2])->count_all('tbl_customer_master');
            
            // Format data for datatable
            $formatted_data = array();
            $counter = $start + 1;
            
            foreach($data as $row) {
                $formatted_row = array(
                    '0' => $counter++,
                    '1' => $row['customer_code'] ?: '-',
                    '2' => $row['customer_name'] ?: '-',
                    '3' => $row['contact_person'] ?: '-',
                    '4' => $row['phone'] ?: '-',
                    '5' => $row['status'],
                    '6' => '', // Actions column
                    'id' => $row['idtbl_customer_master'],
                    'address' => $row['address'],
                    'note' => $row['note'],
                    'insertdatetime' => $row['insertdatetime'],
                    'updatedatetime' => $row['updatedatetime']
                );
                
                $formatted_data[] = $formatted_row;
            }
            
            return array(
                'draw' => intval($this->input->post('draw')),
                'recordsTotal' => $total_records,
                'recordsFiltered' => $total_filtered,
                'data' => $formatted_data
            );
            
        } catch(Exception $e) {
            return array(
                'draw' => intval($this->input->post('draw')),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => array(),
                'error' => $e->getMessage()
            );
        }
    }
    
    // ==================================================
    // UTILITY FUNCTIONS
    // ==================================================
    
    public function GetCustomerList() {
        $this->db->select('*');
        $this->db->from('tbl_customer_master');
        $this->db->where('status', 1); // Active customers only
        $this->db->order_by('customer_name', 'ASC');
        return $this->db->get();
    }
    
    public function GetAllActiveCustomers() {
        $this->db->select('idtbl_customer_master, customer_name, customer_code, contact_person, phone');
        $this->db->from('tbl_customer_master');
        $this->db->where('status', 1);
        $this->db->order_by('customer_name', 'ASC');
        return $this->db->get();
    }
    
    public function GetCustomerDetails($customer_id) {
        $this->db->select('*');
        $this->db->from('tbl_customer_master');
        $this->db->where('idtbl_customer_master', $customer_id);
        $this->db->where_in('status', [1, 2]);
        return $this->db->get()->row();
    }
    
    public function GetCustomerByCode($customer_code) {
        $this->db->select('*');
        $this->db->from('tbl_customer_master');
        $this->db->where('customer_code', $customer_code);
        $this->db->where('status', 1);
        return $this->db->get()->row();
    }
    
    public function SearchCustomers($search_term) {
        $this->db->select('idtbl_customer_master, customer_code, customer_name, contact_person, phone');
        $this->db->from('tbl_customer_master');
        $this->db->where('status', 1);
        $this->db->group_start();
        $this->db->like('customer_code', $search_term);
        $this->db->or_like('customer_name', $search_term);
        $this->db->or_like('contact_person', $search_term);
        $this->db->or_like('phone', $search_term);
        $this->db->group_end();
        $this->db->order_by('customer_name', 'ASC');
        $this->db->limit(20);
        return $this->db->get();
    }
    
    public function GetCustomerCountByStatus($status = 1) {
        $this->db->where('status', $status);
        return $this->db->count_all_results('tbl_customer_master');
    }
    
    public function GetRecentCustomers($limit = 10) {
        $this->db->select('*');
        $this->db->from('tbl_customer_master');
        $this->db->where('status', 1);
        $this->db->order_by('insertdatetime', 'DESC');
        $this->db->limit($limit);
        return $this->db->get();
    }
}
?>
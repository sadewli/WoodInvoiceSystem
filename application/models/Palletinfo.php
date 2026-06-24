<?php
class Palletinfo extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
    }

  public function GetPaymentMethods() {
        $this->db->select('payment_method_id, payment_method_name');
        $this->db->from('tbl_payment_method');
        $this->db->where('status', 1);
        $this->db->order_by('payment_method_name', 'ASC');
        return $this->db->get();
    }

    // Get GRN payment summary
    public function GetGRNPaymentSummary($grn_id) {
        $this->db->select('
            gm.total_amount,
            COALESCE(SUM(gp.payment_amount), 0) as total_paid,
            (gm.total_amount - COALESCE(SUM(gp.payment_amount), 0)) as remaining_balance,
            gm.total_paid as master_paid,
            gm.remaining_balance as master_balance,
            COUNT(gp.idtbl_grn_payment) as payment_count,
            MAX(gp.payment_date) as last_payment_date
        ');
        $this->db->from('tbl_grn_master gm');
        $this->db->join('tbl_grn_payment gp', 'gm.idtbl_grn_master = gp.grn_master_id AND gp.status = 1', 'left');
        $this->db->where('gm.idtbl_grn_master', $grn_id);
        $this->db->where('gm.delete_status', 0);
        $this->db->group_by('gm.idtbl_grn_master');
        
        return $this->db->get()->row();
    }

    // Get payment history for a GRN
    public function GetGRNPaymentHistory($grn_id) {
        $this->db->select('*');
        $this->db->from('tbl_grn_payment');
        $this->db->where('grn_master_id', $grn_id);
        $this->db->where('status', 1);
        $this->db->order_by('payment_date DESC, insertdatetime DESC');
        return $this->db->get();
    }

    // Save payment
    public function SavePayment() {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            
            $grn_master_id = $this->input->post('grn_master_id', TRUE);
            $payment_amount = floatval($this->input->post('payment_amount', TRUE));
            $payment_method = $this->input->post('payment_method', TRUE);
            $payment_date = $this->input->post('payment_date', TRUE);
            $paid_by = $this->input->post('paid_by', TRUE);
            $remarks = $this->input->post('remarks', TRUE);
            
            // Validate required fields
            if (empty($grn_master_id) || $payment_amount <= 0) {
                throw new Exception('Valid GRN ID and Payment Amount are required!');
            }
            
            // Get current GRN total
            $this->db->select('total_amount, total_paid, remaining_balance');
            $this->db->from('tbl_grn_master');
            $this->db->where('idtbl_grn_master', $grn_master_id);
            $this->db->where('delete_status', 0);
            $grn_data = $this->db->get()->row();
            
            if (!$grn_data) {
                throw new Exception('GRN not found or deleted!');
            }
            
            // Calculate new totals
            $new_total_paid = $grn_data->total_paid + $payment_amount;
            $new_remaining_balance = $grn_data->total_amount - $new_total_paid;
            
            // Prevent overpayment
            if ($new_total_paid > $grn_data->total_amount) {
                throw new Exception('Payment amount exceeds remaining balance! Maximum allowed: ' . 
                    number_format($grn_data->remaining_balance, 2));
            }
            
            // Prepare payment data
            $payment_data = array(
                'grn_master_id' => $grn_master_id,
                'payment_amount' => $payment_amount,
                'payment_method' => $payment_method,
                'payment_date' => $payment_date,
                'paid_by' => $paid_by,
                'remarks' => $remarks,
                'status' => 1,
                'insertdatetime' => $currentDateTime
            );
            
            // Add payment method specific fields
            switch ($payment_method) {
                case 'Bank Transfer':
                    $payment_data['bank_name'] = $this->input->post('bank_name', TRUE);
                    $payment_data['account_no'] = $this->input->post('account_no', TRUE);
                    $payment_data['reference_no'] = $this->input->post('reference_no', TRUE);
                    break;
                    
                case 'Cheque':
                    $payment_data['cheque_no'] = $this->input->post('cheque_no', TRUE);
                    $payment_data['bank_name'] = $this->input->post('cheque_bank_name', TRUE);
                    $payment_data['cheque_date'] = $this->input->post('cheque_date', TRUE);
                    break;
                    
                case 'Credit Card':
                case 'Debit Card':
                    $payment_data['card_no'] = $this->input->post('card_no', TRUE);
                    $payment_data['reference_no'] = $this->input->post('card_reference_no', TRUE);
                    break;
                    
                case 'Digital Wallet':
                    $payment_data['wallet_name'] = $this->input->post('wallet_name', TRUE);
                    $payment_data['reference_no'] = $this->input->post('wallet_reference_no', TRUE);
                    break;
                    
                case 'Cash':
                case 'Other':
                    // No additional fields needed
                    break;
            }
            
            // Save payment record
            $this->db->insert('tbl_grn_payment', $payment_data);
            
            // Update GRN master with new totals
            $update_data = array(
                'total_paid' => $new_total_paid,
                'remaining_balance' => $new_remaining_balance,
                'last_payment_date' => $payment_date,
                'updatedatetime' => $currentDateTime
            );
            
            $this->db->where('idtbl_grn_master', $grn_master_id);
            $this->db->update('tbl_grn_master', $update_data);
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed!');
            }
            
            return array(
                'success' => true,
                'message' => 'Payment saved successfully!',
                'payment_id' => $this->db->insert_id(),
                'new_total_paid' => $new_total_paid,
                'new_remaining_balance' => $new_remaining_balance,
                'payment_amount' => $payment_amount
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            error_log('Payment Save Error: ' . $e->getMessage());
            
            return array(
                'success' => false,
                'message' => 'Error saving payment: ' . $e->getMessage()
            );
        }
    }
















    // ==================================================
    // PALLET TYPES MANAGEMENT FUNCTIONS
    // ==================================================
   
    public function Savepallettype() {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            
            $pallet_name = $this->input->post('pallet_name', TRUE);
            $length = $this->input->post('length', TRUE);
            $width = $this->input->post('width', TRUE);
            $description = $this->input->post('description', TRUE);
            
            if (empty($pallet_name) || empty($length) || empty($width)) {
                throw new Exception('Required fields are missing! Pallet Name, Length and Width are required.');
            }
            
            // Check if pallet type name already exists
            $this->db->where('pallet_name', $pallet_name);
            $existing = $this->db->get('tbl_pallet_types');
            
            if ($existing->num_rows() > 0) {
                throw new Exception('Pallet Type name already exists! Please use a different name.');
            }
            
            $pallet_type_data = array(
                'pallet_name' => $pallet_name,
                'length' => floatval($length),
                'width' => floatval($width),
                'description' => $description,
                'status' => 1,
                'insertdatetime' => $currentDateTime
            );
            
            $this->db->insert('tbl_pallet_types', $pallet_type_data);
            
            if ($this->db->affected_rows() === 0) {
                throw new Exception('Failed to create pallet type!');
            }
            
            $pallet_type_id = $this->db->insert_id();
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed!');
            }
            
            return array(
                'success' => true,
                'message' => 'Pallet type created successfully!',
                'pallet_type_id' => $pallet_type_id,
                'pallet_name' => $pallet_name
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error creating pallet type: ' . $e->getMessage()
            );
        }
    }
    
    public function GetAllPalletTypes() {
        $this->db->select('*');
        $this->db->from('tbl_pallet_types');
        $this->db->where('status !=', 3); // Exclude deleted
        $this->db->order_by('pallet_name', 'ASC');
        
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            return array(
                'success' => true,
                'data' => $query->result_array()
            );
        } else {
            return array(
                'success' => false,
                'message' => 'No pallet types found'
            );
        }
    }
    
    public function Getpallettypebyid($id) {
        $this->db->where('idtbl_pallet_types', $id);
        $query = $this->db->get('tbl_pallet_types');
        return $query->row();
    }
    
    public function Updatepallettype() {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            
            $id = $this->input->post('id', TRUE);
            $pallet_name = $this->input->post('pallet_name', TRUE);
            $length = $this->input->post('length', TRUE);
            $width = $this->input->post('width', TRUE);
            $description = $this->input->post('description', TRUE);
            $status = $this->input->post('status', TRUE);
            
            if (empty($id) || empty($pallet_name) || empty($length) || empty($width)) {
                throw new Exception('Required fields are missing!');
            }
            
            // Check if pallet type name already exists (excluding current record)
            $this->db->where('pallet_name', $pallet_name);
            $this->db->where('idtbl_pallet_types !=', $id);
            $existing = $this->db->get('tbl_pallet_types');
            
            if ($existing->num_rows() > 0) {
                throw new Exception('Pallet Type name already exists! Please use a different name.');
            }
            
            $pallet_type_data = array(
                'pallet_name' => $pallet_name,
                'length' => floatval($length),
                'width' => floatval($width),
                'description' => $description,
                'status' => intval($status),
                'updatedatetime' => $currentDateTime
            );
            
            $this->db->where('idtbl_pallet_types', $id);
            $this->db->update('tbl_pallet_types', $pallet_type_data);
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed!');
            }
            
            return array(
                'success' => true,
                'message' => 'Pallet type updated successfully!'
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error updating pallet type: ' . $e->getMessage()
            );
        }
    }
    
    public function UpdatepallettypeStatus($id, $status) {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            
            $update_data = array(
                'status' => intval($status),
                'updatedatetime' => $currentDateTime
            );
            
            $this->db->where('idtbl_pallet_types', $id);
            $this->db->update('tbl_pallet_types', $update_data);
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed!');
            }
            
            return array(
                'success' => true,
                'message' => 'Pallet type status updated successfully!'
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error updating status: ' . $e->getMessage()
            );
        }
    }
    
    public function Deletepallettype($id) {
        $this->db->trans_start();
        
        try {
            // First check if pallet type is used in any pallets
            $this->db->where('pallet_type_id', $id);
            $this->db->where('status !=', 3); // Not deleted
            $pallets_using = $this->db->get('tbl_pallet_master');
            
            if ($pallets_using->num_rows() > 0) {
                throw new Exception('Cannot delete pallet type! It is being used in existing pallets.');
            }
            
            // Soft delete by changing status to 3
            $this->db->where('idtbl_pallet_types', $id);
            $this->db->update('tbl_pallet_types', array(
                'status' => 3,
                'updatedatetime' => date('Y-m-d H:i:s')
            ));
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed!');
            }
            
            return array(
                'success' => true,
                'message' => 'Pallet type deleted successfully!'
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error deleting pallet type: ' . $e->getMessage()
            );
        }
    }
    
    public function Getpallettypes() {
        $this->db->select('*');
        $this->db->from('tbl_pallet_types');
        $this->db->where('status !=', 3); // Not deleted
        $this->db->order_by('pallet_name', 'ASC');
        return $this->db->get();
    }
    
    public function Getpallettypelist_datatable($start = 0, $length = 10, $search = null, $order = null) {
        $this->db->select('idtbl_pallet_types, pallet_name, length, width, description, status, insertdatetime, updatedatetime');
        $this->db->from('tbl_pallet_types');
        $this->db->where('status !=', 3); // Exclude deleted
        
        if (!empty($search['value'])) {
            $search_value = $this->db->escape_like_str($search['value']);
            $this->db->group_start();
            $this->db->like('pallet_name', $search_value);
            $this->db->or_like('description', $search_value);
            $this->db->group_end();
        }
        
        if (!empty($order)) {
            $order_column = $order[0]['column'];
            $order_dir = $order[0]['dir'];
            
            $columns = array(
                0 => 'idtbl_pallet_types',
                1 => 'pallet_name',
                2 => 'length',
                3 => 'width',
                4 => 'status',
                5 => 'insertdatetime'
            );
            
            if (isset($columns[$order_column])) {
                $this->db->order_by($columns[$order_column], $order_dir);
            } else {
                $this->db->order_by('insertdatetime', 'DESC');
            }
        } else {
            $this->db->order_by('insertdatetime', 'DESC');
        }
        
        if ($length != -1) {
            $this->db->limit($length, $start);
        }
        
        $query = $this->db->get();
        return $query->result();
    }
    
    public function CountAllpallettypes() {
        $this->db->from('tbl_pallet_types');
        $this->db->where('status !=', 3);
        return $this->db->count_all_results();
    }
    
    public function CountFilteredpallettypes($search = null) {
        $this->db->select('COUNT(*) as count');
        $this->db->from('tbl_pallet_types');
        $this->db->where('status !=', 3);
        
        if (!empty($search['value'])) {
            $search_value = $this->db->escape_like_str($search['value']);
            $this->db->group_start();
            $this->db->like('pallet_name', $search_value);
            $this->db->or_like('description', $search_value);
            $this->db->group_end();
        }
        
        $query = $this->db->get();
        return $query->row()->count;
    } 
  

 
    
 
    
    // ==================================================
    // PALLET BUILDING FUNCTIONS
    // ==================================================

    // Save Pallet (WITHOUT Wood Type)
    public function Savepallet() {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            
            $pallet_id = $this->input->post('pallet_id', TRUE);
            $pallet_date = $this->input->post('pallet_date', TRUE);
            $pallet_type_id = $this->input->post('pallet_type_id', TRUE);
            $pallet_length = $this->input->post('pallet_length', TRUE);
            $pallet_width = $this->input->post('pallet_width', TRUE);
            $total_cft = $this->input->post('total_cft', TRUE);
            
            if (empty($pallet_id) || empty($pallet_date) || empty($pallet_type_id)) {
                throw new Exception('Required fields are missing! Pallet ID, Date and Pallet Type are required.');
            }
            
            // Check if pallet ID already exists
            $this->db->where('pallet_id', $pallet_id);
            $this->db->where('status !=', 3); // Not deleted
            $existing = $this->db->get('tbl_pallet_master');
            
            if ($existing->num_rows() > 0) {
                throw new Exception('Pallet ID already exists! Please use a different Pallet ID.');
            }
            
            // Get items data from arrays
            $piece_type_ids = $this->input->post('piece_type_id');
            $piece_sizes = $this->input->post('piece_size');
            $widths = $this->input->post('width');
            $heights = $this->input->post('height');
            $lengths = $this->input->post('length');
            $quantities = $this->input->post('quantity');
            $cft_per_units = $this->input->post('cft_per_unit');
            $total_cfts = $this->input->post('total_cft_item');
            
            // Validate that items are provided
            if (!is_array($piece_type_ids) || empty($piece_type_ids[0])) {
                throw new Exception('No pallet items provided! Please add at least one piece.');
            }
            
            // Calculate total length in inches
            $total_length_inches = 0;
            $total_cft_calculated = 0;
            
            for ($i = 0; $i < count($piece_type_ids); $i++) {
                if (empty($piece_type_ids[$i]) || empty($quantities[$i])) continue;
                
                $item_length = floatval($lengths[$i]);
                $item_quantity = intval($quantities[$i]);
                $total_length_inches += ($item_length * $item_quantity);
                
                if (isset($total_cfts[$i])) {
                    $total_cft_calculated += floatval($total_cfts[$i]);
                }
            }
            
            $total_length_feet = $total_length_inches / 12;
            
            // Use calculated CFT if provided total is 0
            if (empty($total_cft) || floatval($total_cft) == 0) {
                $total_cft = $total_cft_calculated;
            }
            
            // Insert Pallet Master
            $pallet_master_data = array(
                'pallet_id' => $pallet_id,
                'pallet_date' => $pallet_date,
                'pallet_type_id' => intval($pallet_type_id),
                'pallet_length' => floatval($pallet_length),
                'pallet_width' => floatval($pallet_width),
                'total_cft' => floatval($total_cft),
                'total_length_inches' => floatval($total_length_inches),
                'total_length_feet' => floatval($total_length_feet),
                'status' => 1,
                'insertdatetime' => $currentDateTime
            );
            
            $this->db->insert('tbl_pallet_master', $pallet_master_data);
            
            if ($this->db->affected_rows() === 0) {
                throw new Exception('Failed to create pallet master record!');
            }
            
            $pallet_master_id = $this->db->insert_id();
            
            if (!$pallet_master_id) {
                throw new Exception('Failed to get pallet master ID!');
            }
            
            // Insert Pallet Items WITHOUT Wood Type
            for ($i = 0; $i < count($piece_type_ids); $i++) {
                if (empty($piece_type_ids[$i]) || empty($quantities[$i])) continue;
                
                $item_length = floatval($lengths[$i]);
                $item_quantity = intval($quantities[$i]);
                $item_total_length_inches = $item_length * $item_quantity;
                $item_total_length_feet = $item_total_length_inches / 12;
                
                $pallet_item_data = array(
                    'pallet_master_id' => $pallet_master_id,
                    'piece_type_id' => intval($piece_type_ids[$i]),
                    'piece_size' => $piece_sizes[$i] ?? '',
                    'width' => floatval($widths[$i]),
                    'height' => floatval($heights[$i]),
                    'length' => $item_length,
                    'quantity' => $item_quantity,
                    'cft_per_unit' => floatval($cft_per_units[$i]),
                    'total_cft' => floatval($total_cfts[$i]),
                    'total_length_inches' => floatval($item_total_length_inches),
                    'total_length_feet' => floatval($item_total_length_feet),
                    'insertdatetime' => $currentDateTime,
                    'delete_status' => 0
                );
                
                $this->db->insert('tbl_pallet_items', $pallet_item_data);
            }
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed!');
            }
            
            return array(
                'success' => true,
                'message' => 'Pallet built successfully!',
                'pallet_id' => $pallet_master_id,
                'pallet_number' => $pallet_id,
                'total_cft' => number_format($total_cft, 4),
                'items_count' => count($piece_type_ids)
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error building pallet: ' . $e->getMessage()
            );
        }
    }

    // Check if Pallet ID already exists
    public function CheckPalletIDExists($pallet_id) {
        $this->db->where('pallet_id', $pallet_id);
        $this->db->where('status !=', 3); // Not deleted
        $query = $this->db->get('tbl_pallet_master');
        
        if ($query->num_rows() > 0) {
            // Pallet ID exists, get details
            $pallet = $query->row();
            return array(
                'exists' => true,
                'pallet_id' => $pallet->pallet_id,
                'pallet_type' => $this->getPalletTypeName($pallet->pallet_type_id),
                'created_date' => $pallet->pallet_date,
                'message' => 'Pallet ID already exists in the system!'
            );
        } else {
            return array(
                'exists' => false,
                'message' => 'Pallet ID is available'
            );
        }
    }
    
    private function getPalletTypeName($pallet_type_id) {
        $this->db->select('pallet_name');
        $this->db->where('idtbl_pallet_types', $pallet_type_id);
        $query = $this->db->get('tbl_pallet_types');
        return $query->num_rows() > 0 ? $query->row()->pallet_name : 'Unknown';
    }
    
    // Other essential functions
    public function Getcustomers(){
        $this->db->select('*');
        $this->db->from('tbl_customer_master');
        $this->db->where('status', 1);
        $this->db->order_by('customer_name', 'ASC');
        return $this->db->get();
    }
  
    
    public function Getpiecetypes(){
        return $this->db->get_where('tbl_pieces_type', array('status' => 1));
    }
    
    public function Generatepalletid(){
        $year = date('Y');
        $month = date('m');
        
        $this->db->select('pallet_id');
        $this->db->from('tbl_pallet_master');
        $this->db->like('pallet_id', 'PAL-' . $year . $month, 'after');
        $this->db->order_by('idtbl_pallet_master', 'DESC');
        $this->db->limit(1);
        
        $result = $this->db->get();
        
        if($result->num_rows() > 0){
            $lastNumber = $result->row()->pallet_id;
            $lastSeq = intval(substr($lastNumber, -3));
            $newSeq = str_pad($lastSeq + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newSeq = '001';
        }
        
        $palletId = 'PAL-' . $year . $month . $newSeq;
        
        echo json_encode(array('pallet_id' => $palletId));
    }
    
    public function Calculatepiececft(){
        $width = $this->input->post('width', TRUE);
        $height = $this->input->post('height', TRUE);
        $length = $this->input->post('length', TRUE);
        
        if(empty($width) || empty($height) || empty($length)) {
            echo json_encode(array(
                'cft_per_unit' => '0.0000',
                'total_length_inches' => '0.0000',
                'total_length_feet' => '0.0000',
                'calculation' => 'Please enter all dimensions'
            ));
            return;
        }
        
        $width = floatval($width);
        $height = floatval($height);
        $length = floatval($length);
        
        $cubic_feet = ($width * $height * $length) / 1728;
        $total_length_inches = $length; // For single piece
        $total_length_feet = $length / 12; // Convert to feet
        
        echo json_encode(array(
            'cft_per_unit' => number_format($cubic_feet, 4),
            'total_length_inches' => number_format($total_length_inches, 4),
            'total_length_feet' => number_format($total_length_feet, 4),
            'calculation' => "($width″ × $height″ × $length″) ÷ 1728 = " . number_format($cubic_feet, 4) . " ft³"
        ));
    }
    
    public function Getpalletfordisplay($palletID){
        $this->db->select('pm.*, pt.pallet_name, pt.length as pallet_type_length, pt.width as pallet_type_width');
        $this->db->from('tbl_pallet_master pm');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = pm.pallet_type_id');
        $this->db->where('pm.idtbl_pallet_master', $palletID);
        
        $query = $this->db->get();
        return $query->row();
    }

    public function Getpalletitems($palletID){
        $this->db->select('pi.*, pt.piece_type_name, pt.length as piece_std_length, pt.width as piece_std_width, pt.height as piece_std_height');
        $this->db->from('tbl_pallet_items pi');
        $this->db->join('tbl_pieces_type pt', 'pt.idtbl_pieces_type = pi.piece_type_id', 'left');
        $this->db->where('pi.pallet_master_id', $palletID);
        $this->db->where('pi.delete_status', 0);
        $this->db->order_by('pi.idtbl_pallet_items', 'ASC');
        
        return $this->db->get();
    }

    public function Getpalletitemsdata($palletID){
        $this->db->select('pi.*, pt.piece_type_name, pt.length as piece_std_length, pt.width as piece_std_width, pt.height as piece_std_height');
        $this->db->from('tbl_pallet_items pi');
        $this->db->join('tbl_pieces_type pt', 'pt.idtbl_pieces_type = pi.piece_type_id', 'left');
        $this->db->where('pi.pallet_master_id', $palletID);
        $this->db->where('pi.delete_status', 0);
        $this->db->order_by('pi.idtbl_pallet_items', 'ASC');
        
        $query = $this->db->get();
        $result = $query->result_array();
        
        // Convert to simple array format
        $items = array();
        foreach ($result as $item) {
            // Get piece size from piece_size column or generate from dimensions
            $piece_size = $item['piece_size'];
            if (empty($piece_size)) {
                $piece_size = $item['width'] . '″×' . $item['height'] . '″×' . $item['length'] . '″';
            }
            
            $items[] = array(
                'idtbl_pallet_items' => $item['idtbl_pallet_items'],
                'piece_type_id' => $item['piece_type_id'],
                'piece_type_name' => $item['piece_type_name'] ?? '',
                'piece_size' => $piece_size,
                'width' => floatval($item['width']),
                'height' => floatval($item['height']),
                'length' => floatval($item['length']),
                'quantity' => intval($item['quantity']),
                'cft_per_unit' => floatval($item['cft_per_unit']),
                'total_cft' => floatval($item['total_cft']),
                'total_length_inches' => floatval($item['total_length_inches']),
                'total_length_feet' => floatval($item['total_length_feet']),
                'piece_std_length' => $item['piece_std_length'] ?? 0,
                'piece_std_width' => $item['piece_std_width'] ?? 0,
                'piece_std_height' => $item['piece_std_height'] ?? 0
            );
        }
        
        return $items;
    }

    // DataTables functions
    public function Getpalletlist_datatable($start = 0, $length = 10, $search = null, $order = null) {
        $this->db->select('pm.idtbl_pallet_master, pm.pallet_id, pt.pallet_name, pm.pallet_length, pm.pallet_width, pm.total_cft, pm.total_length_inches, pm.total_length_feet, pm.pallet_date, pm.insertdatetime');
        $this->db->from('tbl_pallet_master pm');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = pm.pallet_type_id');
        $this->db->where('pm.status', 1); // Only active pallets
        
        if (!empty($search['value'])) {
            $search_value = $this->db->escape_like_str($search['value']);
            $this->db->group_start();
            $this->db->like('pm.pallet_id', $search_value);
            $this->db->or_like('pt.pallet_name', $search_value);
            $this->db->or_like('pm.total_cft', $search_value);
            $this->db->or_like('pm.total_length_feet', $search_value);
            $this->db->group_end();
        }
        
        if (!empty($order)) {
            $order_column = $order[0]['column'];
            $order_dir = $order[0]['dir'];
            
            $columns = array(
                0 => 'pm.idtbl_pallet_master',
                1 => 'pm.pallet_id',
                2 => 'pt.pallet_name',
                3 => 'pm.pallet_length',
                4 => 'pm.total_cft',
                5 => 'pm.total_length_inches',
                6 => 'pm.total_length_feet',
                7 => 'pm.pallet_date',
                8 => 'pm.insertdatetime'
            );
            
            if (isset($columns[$order_column])) {
                $this->db->order_by($columns[$order_column], $order_dir);
            } else {
                $this->db->order_by('pm.insertdatetime', 'DESC');
            }
        } else {
            $this->db->order_by('pm.insertdatetime', 'DESC');
        }
        
        if ($length != -1) {
            $this->db->limit($length, $start);
        }
        
        $query = $this->db->get();
        return $query->result();
    }
    
    public function CountAllpallets() {
        $this->db->from('tbl_pallet_master');
        $this->db->where('status', 1);
        return $this->db->count_all_results();
    }
    
    public function CountFilteredpallets($search = null) {
        $this->db->select('COUNT(*) as count');
        $this->db->from('tbl_pallet_master pm');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = pm.pallet_type_id');
        $this->db->where('pm.status', 1);
        
        if (!empty($search['value'])) {
            $search_value = $this->db->escape_like_str($search['value']);
            $this->db->group_start();
            $this->db->like('pm.pallet_id', $search_value);
            $this->db->or_like('pt.pallet_name', $search_value);
            $this->db->or_like('pm.total_cft', $search_value);
            $this->db->or_like('pm.total_length_feet', $search_value);
            $this->db->group_end();
        }
        
        $query = $this->db->get();
        return $query->row()->count;
    }
    
    // Soft Delete Pallet
    public function SoftDeletepallet($id) {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            
            // Soft delete pallet items
            $this->db->where('pallet_master_id', $id);
            $this->db->update('tbl_pallet_items', array(
                'delete_status' => 1,
                'updatedatetime' => $currentDateTime
            ));
            
            // Soft delete pallet master
            $this->db->where('idtbl_pallet_master', $id);
            $this->db->update('tbl_pallet_master', array(
                'status' => 3, // 3 = Deleted
                'updatedatetime' => $currentDateTime
            ));
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed!');
            }
            
            return array(
                'success' => true,
                'message' => 'Pallet deleted successfully!'
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            );
        }
    }

    // ==================================================
    // UPDATE PALLET FUNCTIONS
    // ==================================================

    public function Updatepalletfull() {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            
            // Get post data
            $pallet_master_id = $this->input->post('pallet_master_id', TRUE);
            $pallet_id = $this->input->post('pallet_id', TRUE);
            $pallet_date = $this->input->post('pallet_date', TRUE);
            $pallet_type_id = $this->input->post('pallet_type_id', TRUE);
            $pallet_length = $this->input->post('pallet_length', TRUE);
            $pallet_width = $this->input->post('pallet_width', TRUE);
            $total_cft = $this->input->post('total_cft', TRUE);
            
            // Validate
            if (empty($pallet_master_id) || empty($pallet_id) || empty($pallet_date) || empty($pallet_type_id)) {
                throw new Exception('Required fields are missing!');
            }
            
            // Check if pallet ID already exists (excluding current)
            $this->db->where('pallet_id', $pallet_id);
            $this->db->where('idtbl_pallet_master !=', $pallet_master_id);
            $this->db->where('status !=', 3);
            $existing = $this->db->get('tbl_pallet_master');
            
            if ($existing->num_rows() > 0) {
                throw new Exception('Pallet ID already exists! Please use a different Pallet ID.');
            }
            
            // Get items data
            $piece_type_ids = $this->input->post('piece_type_id');
            $piece_sizes = $this->input->post('piece_size');
            $widths = $this->input->post('width');
            $heights = $this->input->post('height');
            $lengths = $this->input->post('length');
            $quantities = $this->input->post('quantity');
            $cft_per_units = $this->input->post('cft_per_unit');
            $total_cfts = $this->input->post('total_cft_item');
            
            if (!is_array($piece_type_ids) || empty($piece_type_ids[0])) {
                throw new Exception('No pallet items provided! Please add at least one piece.');
            }
            
            // Calculate total length
            $total_length_inches = 0;
            $total_cft_calculated = 0;
            
            for ($i = 0; $i < count($piece_type_ids); $i++) {
                if (empty($piece_type_ids[$i]) || empty($quantities[$i])) continue;
                
                $item_length = floatval($lengths[$i]);
                $item_quantity = intval($quantities[$i]);
                $total_length_inches += ($item_length * $item_quantity);
                
                if (isset($total_cfts[$i])) {
                    $total_cft_calculated += floatval($total_cfts[$i]);
                }
            }
            
            $total_length_feet = $total_length_inches / 12;
            
            // Use calculated CFT if provided total is 0
            if (empty($total_cft) || floatval($total_cft) == 0) {
                $total_cft = $total_cft_calculated;
            }
            
            // Update Pallet Master
            $pallet_master_data = array(
                'pallet_id' => $pallet_id,
                'pallet_date' => $pallet_date,
                'pallet_type_id' => intval($pallet_type_id),
                'pallet_length' => floatval($pallet_length),
                'pallet_width' => floatval($pallet_width),
                'total_cft' => floatval($total_cft),
                'total_length_inches' => floatval($total_length_inches),
                'total_length_feet' => floatval($total_length_feet),
                'updatedatetime' => $currentDateTime
            );
            
            $this->db->where('idtbl_pallet_master', $pallet_master_id);
            $this->db->update('tbl_pallet_master', $pallet_master_data);
            
            // Soft delete existing items
            $this->db->where('pallet_master_id', $pallet_master_id);
            $this->db->update('tbl_pallet_items', array(
                'delete_status' => 1,
                'updatedatetime' => $currentDateTime
            ));
            
            // Insert new items
            for ($i = 0; $i < count($piece_type_ids); $i++) {
                if (empty($piece_type_ids[$i]) || empty($quantities[$i])) continue;
                
                $item_length = floatval($lengths[$i]);
                $item_quantity = intval($quantities[$i]);
                $item_total_length_inches = $item_length * $item_quantity;
                $item_total_length_feet = $item_total_length_inches / 12;
                
                $pallet_item_data = array(
                    'pallet_master_id' => $pallet_master_id,
                    'piece_type_id' => intval($piece_type_ids[$i]),
                    'piece_size' => $piece_sizes[$i] ?? '',
                    'width' => floatval($widths[$i]),
                    'height' => floatval($heights[$i]),
                    'length' => $item_length,
                    'quantity' => $item_quantity,
                    'cft_per_unit' => floatval($cft_per_units[$i]),
                    'total_cft' => floatval($total_cfts[$i]),
                    'total_length_inches' => floatval($item_total_length_inches),
                    'total_length_feet' => floatval($item_total_length_feet),
                    'delete_status' => 0,
                    'insertdatetime' => $currentDateTime
                );
                
                $this->db->insert('tbl_pallet_items', $pallet_item_data);
            }
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed!');
            }
            
            return array(
                'success' => true,
                'message' => 'Pallet updated successfully!',
                'pallet_id' => $pallet_master_id,
                'pallet_number' => $pallet_id,
                'total_cft' => number_format($total_cft, 4),
                'items_count' => count($piece_type_ids)
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error updating pallet: ' . $e->getMessage()
            );
        }
    }

    public function Deletepalletitemfull() {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            $pallet_item_id = $this->input->post('pallet_item_id', TRUE);
            
            if (empty($pallet_item_id)) {
                throw new Exception('Pallet item ID is required!');
            }
            
            // Get pallet master ID before deleting
            $this->db->select('pallet_master_id');
            $this->db->where('idtbl_pallet_items', $pallet_item_id);
            $query = $this->db->get('tbl_pallet_items');
            
            if ($query->num_rows() == 0) {
                throw new Exception('Pallet item not found!');
            }
            
            $pallet_master_id = $query->row()->pallet_master_id;
            
            // Soft delete the item
            $this->db->where('idtbl_pallet_items', $pallet_item_id);
            $this->db->update('tbl_pallet_items', array(
                'delete_status' => 1,
                'updatedatetime' => $currentDateTime
            ));
            
            // Update pallet master totals
            $this->updatePalletTotals($pallet_master_id);
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed!');
            }
            
            return array(
                'success' => true,
                'message' => 'Pallet item deleted successfully!'
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error deleting pallet item: ' . $e->getMessage()
            );
        }
    }

    // Helper function to update pallet totals
    private function updatePalletTotals($pallet_master_id) {
        // Recalculate totals
        $this->db->select('SUM(total_cft) as total_cft, SUM(total_length_inches) as total_length_inches, SUM(total_length_feet) as total_length_feet');
        $this->db->where('pallet_master_id', $pallet_master_id);
        $this->db->where('delete_status', 0);
        $totals_query = $this->db->get('tbl_pallet_items');
        
        if ($totals_query->num_rows() > 0) {
            $totals = $totals_query->row();
            
            // Update pallet master
            $this->db->where('idtbl_pallet_master', $pallet_master_id);
            $this->db->update('tbl_pallet_master', array(
                'total_cft' => $totals->total_cft ?: 0,
                'total_length_inches' => $totals->total_length_inches ?: 0,
                'total_length_feet' => $totals->total_length_feet ?: 0,
                'updatedatetime' => date('Y-m-d H:i:s')
            ));
        }
    }

    // Get Pallet Details
    public function GetPalletDetails($id) {
        $pallet = $this->Getpalletfordisplay($id);
        $items = $this->Getpalletitems($id);
        
        if ($pallet) {
            $pallet_items = array();
            foreach ($items->result() as $item) {
                // Get piece size
                $piece_size = $item->piece_size;
                if (empty($piece_size)) {
                    $piece_size = $item->width . '″×' . $item->height . '″×' . $item->length . '″';
                }
                
                $pallet_items[] = array(
                    'piece_type_id' => $item->piece_type_id,
                    'piece_type_name' => $item->piece_type_name ?? '',
                    'piece_size' => $piece_size,
                    'width' => $item->width,
                    'height' => $item->height,
                    'length' => $item->length,
                    'quantity' => $item->quantity,
                    'cft_per_unit' => $item->cft_per_unit,
                    'total_cft' => $item->total_cft,
                    'total_length_inches' => $item->total_length_inches,
                    'total_length_feet' => $item->total_length_feet
                );
            }
            
            return array(
                'success' => true,
                'pallet' => $pallet,
                'items' => $pallet_items
            );
        } else {
            return array(
                'success' => false,
                'message' => 'Pallet not found'
            );
        }
    }
}
?>
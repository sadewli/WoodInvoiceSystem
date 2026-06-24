<?php
class Grinfo extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Grinfo.php එකේ Getgrnitems function එක නිවැරදි කරන්න
public function Getgrnitems($grnID){
    $this->db->select('gi.*, wt.wood_type_name, pt.piece_type_name');
    $this->db->from('tbl_grn_items gi');
    $this->db->join('tbl_wood_type wt', 'wt.idtbl_wood_type = gi.wood_type_id', 'left');
    $this->db->join('tbl_grn_pieces_type pt', 'pt.idtbl_pieces_type = gi.piece_type_id', 'left');
    $this->db->where('gi.grn_master_id', $grnID);
    $this->db->where('gi.delete_status', 0);
    $this->db->order_by('gi.idtbl_grn_items', 'ASC');
    
    $query = $this->db->get();
    
    // Debug: Check query results
    error_log('Getgrnitems Query: ' . $this->db->last_query());
    error_log('Number of items found: ' . $query->num_rows());
    
    return $query;
}

// GRN Edit කරන්න පුළුවන්ද යන්න check කරන function එකක් එක් කරන්න
public function CanEditGRN($grnId) {
    $this->db->select('status, delete_status');
    $this->db->from('tbl_grn_master');
    $this->db->where('idtbl_grn_master', $grnId);
    $query = $this->db->get();
    
    if ($query->num_rows() == 0) {
        return false;
    }
    
    $grn = $query->row();
    
    // GRN deleted ද යන්න check කරන්න
    if ($grn->delete_status == 1) {
        return false;
    }
    
    // GRN invoiced ද යන්න check කරන්න
    if ($grn->status == 2) { // 2 = Invoiced
        return false;
    }
    
    return true;
}


public function Savegrn() {
    $this->db->trans_start();
    
    try {
        $currentDateTime = date('Y-m-d H:i:s');
        
        $grn_number = $this->input->post('grn_number', TRUE);
        $grn_date = $this->input->post('grn_date', TRUE);
        $supplier_id = $this->input->post('supplier_id', TRUE);
        $total_cft = $this->input->post('total_cft', TRUE);
        $total_amount = $this->input->post('total_amount', TRUE);
        
        // Get item arrays WITH piece_type_id
        $wood_type_ids = $this->input->post('wood_type_id');
        $piece_type_ids = $this->input->post('piece_type_id');
        $widths = $this->input->post('width');
        $heights = $this->input->post('height');
        $lengths = $this->input->post('length');
        $quantities = $this->input->post('quantity');
        $cft_per_units = $this->input->post('cft_per_unit');
        $total_cfts = $this->input->post('total_cft_item');
        $rates = $this->input->post('rate');
        $amounts = $this->input->post('amount');
        
        // Calculate rate per CFT for master record
        $rate_per_cft = ($total_cft > 0) ? ($total_amount / $total_cft) : 0;
        
        $grn_master_data = array(
            'grn_number' => $grn_number,
            'grn_date' => $grn_date,
            'supplier_id' => intval($supplier_id),
            'total_cft' => floatval($total_cft),
            'rate_per_cft' => floatval($rate_per_cft),
            'total_amount' => floatval($total_amount),
            'status' => 1,
            'delete_status' => 0,
            'insertdatetime' => $currentDateTime,
            'updatedatetime' => $currentDateTime
        );
        
        $this->db->insert('tbl_grn_master', $grn_master_data);
        $grn_master_id = $this->db->insert_id();
        
        $grn_items_batch = array();
        $total_length_inches = 0;
        $total_quantity = 0;
        
        foreach ($wood_type_ids as $index => $wood_type_id) {
            if (empty($wood_type_id) || empty($quantities[$index])) {
                continue;
            }
            
            if (empty($widths[$index]) || empty($heights[$index]) || empty($lengths[$index])) {
                continue;
            }
            
            // Handle piece_type_id
            $piece_type_id = null;
            if (isset($piece_type_ids[$index]) && !empty($piece_type_ids[$index])) {
                $piece_type_id = intval($piece_type_ids[$index]);
            }
            
            $piece_size = $widths[$index] . '"×' . $heights[$index] . '"×' . $lengths[$index] . '"';
            
            // Calculate total length in inches
            $item_total_length_inches = floatval($lengths[$index]) * intval($quantities[$index]);
            $total_length_inches += $item_total_length_inches;
            $total_quantity += intval($quantities[$index]);
            
            // Prepare item data WITH piece_type_id
            $grn_item_data = array(
                'grn_master_id' => $grn_master_id,
                'wood_type_id' => intval($wood_type_id),
                'piece_type_id' => $piece_type_id, // NEW FIELD
                'piece_size' => $piece_size,
                'width' => floatval($widths[$index]),
                'height' => floatval($heights[$index]),
                'length' => floatval($lengths[$index]),
                'quantity' => intval($quantities[$index]),
                'cft_per_unit' => floatval($cft_per_units[$index]),
                'total_cft' => floatval($total_cfts[$index]),
                'total_length_inches' => floatval($item_total_length_inches),
                'rate_per_cft' => floatval($rates[$index]),
                'amount' => floatval($amounts[$index]),
                'delete_status' => 0,
                'insertdatetime' => $currentDateTime
            );
            
            $this->db->insert('tbl_grn_items', $grn_item_data);
            $grn_items_batch[] = $grn_item_data;
        }
        
        // Insert into grn_invoice table
        $grn_invoice_data = array(
            'grn_master_id' => $grn_master_id,
            'total_quantity' => $total_quantity,
            'total_cft' => floatval($total_cft),
            'total_length_inches' => floatval($total_length_inches),
            'total_amount' => floatval($total_amount),
            'delete_status' => 0,
            'insertdatetime' => $currentDateTime,
            'updatedatetime' => $currentDateTime
        );
        
        $this->db->insert('tbl_grn_invoice', $grn_invoice_data);
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            throw new Exception('Database transaction failed!');
        }
        
        return array(
            'success' => true,
            'message' => 'GRN saved successfully!',
            'grn_id' => $grn_master_id,
            'grn_number' => $grn_number,
            'items_count' => count($grn_items_batch)
        );
        
    } catch (Exception $e) {
        $this->db->trans_rollback();
        error_log('GRN Save Error: ' . $e->getMessage());
        
        return array(
            'success' => false,
            'message' => 'Error saving GRN: ' . $e->getMessage()
        );
    }
}
    // In Grinfo.php model, update the SavePayment method to handle advance payments correctly:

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
        
        // Get advance payment fields
        $advance_amount = floatval($this->input->post('advance_amount', TRUE));
        $advance_date = $this->input->post('advance_date', TRUE);
        
        // Determine payment type
        $payment_type = 'full';
        if ($advance_amount > 0) {
            $payment_type = 'advance';
        } elseif ($payment_amount > 0) {
            // Check if this is partial or full payment
            $grn_total = $this->GetGRNTotal($grn_master_id);
            $payment_type = ($payment_amount < $grn_total) ? 'partial' : 'full';
        }
        
        // Validate required fields
        if (empty($grn_master_id)) {
            throw new Exception('GRN ID is required!');
        }
        
        // For advance payment, validate advance fields
        if ($payment_type === 'advance') {
            if ($advance_amount <= 0 || empty($advance_date)) {
                throw new Exception('For advance payment, Advance Amount and Advance Date are required!');
            }
        } elseif ($payment_amount <= 0) {
            throw new Exception('Payment Amount is required!');
        }
        
        // Get GRN total
        $grn_data = $this->db->select('total_amount, grn_number')
            ->from('tbl_grn_master')
            ->where('idtbl_grn_master', $grn_master_id)
            ->where('delete_status', 0)
            ->get()->row();
        
        if (!$grn_data) {
            throw new Exception('GRN not found or deleted!');
        }
        
        // Calculate current total paid including advance payments
        $current_paid = $this->db->select('COALESCE(SUM(payment_amount + advance_amount), 0) as total_paid')
            ->from('tbl_grn_payment')
            ->where('grn_master_id', $grn_master_id)
            ->where('status', 1)
            ->get()->row();
        
        $current_total_paid = floatval($current_paid->total_paid);
        $grn_total = floatval($grn_data->total_amount);
        
        // Calculate new total based on payment type
        if ($payment_type === 'advance') {
            $new_payment = $advance_amount;
        } else {
            $new_payment = $payment_amount;
        }
        
        $new_total_paid = $current_total_paid + $new_payment;
        $remaining_balance = $grn_total - $new_total_paid;
        
        // Prevent overpayment
        if ($new_total_paid > $grn_total) {
            $max_allowed = $grn_total - $current_total_paid;
            throw new Exception('Payment exceeds remaining balance! Maximum allowed: Rs. ' . number_format($max_allowed, 2));
        }
        
        // Prepare payment data
        $payment_data = array(
            'grn_master_id' => $grn_master_id,
            'payment_amount' => ($payment_type === 'advance') ? 0 : $payment_amount,
            'advance_amount' => ($payment_type === 'advance') ? $advance_amount : 0,
            'payment_method' => $payment_method,
            'payment_date' => $payment_date,
            'advance_date' => ($payment_type === 'advance') ? $advance_date : null,
            'paid_by' => $paid_by,
            'remarks' => $remarks,
            'payment_type' => $payment_type,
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
                $payment_data['card_holder'] = $this->input->post('card_holder_name', TRUE);
                $payment_data['reference_no'] = $this->input->post('card_reference_no', TRUE);
                break;
                
            case 'Digital Wallet':
                $payment_data['wallet_name'] = $this->input->post('wallet_name', TRUE);
                $payment_data['reference_no'] = $this->input->post('wallet_reference_no', TRUE);
                break;
        }
        
        // Insert payment record
        $this->db->insert('tbl_grn_payment', $payment_data);
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            throw new Exception('Database transaction failed!');
        }
        
        return array(
            'success' => true,
            'message' => 'Payment saved successfully!',
            'payment_id' => $this->db->insert_id(),
            'payment_type' => $payment_type,
            'new_total_paid' => $new_total_paid,
            'remaining_balance' => $remaining_balance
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
// Get GRN piece types for dropdown
public function GetGrnPieceTypes() {
    $this->db->select('*');
    $this->db->from('tbl_grn_pieces_type');
    $this->db->where('status', 1); // Active piece types only
    $this->db->order_by('piece_type_name', 'ASC');
    return $this->db->get();
}

// Get GRN piece type details by ID
public function GetGrnPieceTypeDetails($piece_type_id) {
    $this->db->select('*');
    $this->db->from('tbl_grn_pieces_type');
    $this->db->where('idtbl_pieces_type', $piece_type_id);
    $this->db->where('status', 1);
    
    $query = $this->db->get();
    
    if ($query->num_rows() > 0) {
        return array(
            'success' => true,
            'data' => $query->row()
        );
    } else {
        return array(
            'success' => false,
            'message' => 'Piece type not found'
        );
    }
}

  

// Update GRN method with piece type support
public function Updategrn() {
    $this->db->trans_start();
    
    try {
        $currentDateTime = date('Y-m-d H:i:s');
        $grn_id = $this->input->post('grn_id');
        
        if (empty($grn_id)) {
            throw new Exception('GRN ID is required!');
        }
        
        $grn_date = $this->input->post('grn_date', TRUE);
        $supplier_id = $this->input->post('supplier_id', TRUE);
        $total_cft = $this->input->post('total_cft', TRUE);
        $total_amount = $this->input->post('total_amount', TRUE);
        
        if (empty($grn_date) || empty($supplier_id)) {
            throw new Exception('GRN Date and Supplier are required!');
        }
        
        // Get POST arrays
        $wood_type_ids = $this->input->post('wood_type_id');
        $piece_type_ids = $this->input->post('piece_type_id');
        $widths = $this->input->post('width');
        $heights = $this->input->post('height');
        $lengths = $this->input->post('length');
        $quantities = $this->input->post('quantity');
        $cft_per_units = $this->input->post('cft_per_unit');
        $total_cfts = $this->input->post('total_cft_item');
        $rates = $this->input->post('rate');
        $amounts = $this->input->post('amount');
        
        if (!is_array($wood_type_ids) || count($wood_type_ids) === 0) {
            throw new Exception('No GRN items provided! Please add at least one item.');
        }
        
        // Calculate rate per CFT for master record
        $rate_per_cft = ($total_cft > 0) ? ($total_amount / $total_cft) : 0;
        
        // Update GRN master record
        $grn_master_data = array(
            'grn_date' => $grn_date,
            'supplier_id' => intval($supplier_id),
            'total_cft' => floatval($total_cft),
            'rate_per_cft' => floatval($rate_per_cft),
            'total_amount' => floatval($total_amount),
            'updatedatetime' => $currentDateTime
        );
        
        $this->db->where('idtbl_grn_master', $grn_id);
        $this->db->where('delete_status', 0);
        $this->db->update('tbl_grn_master', $grn_master_data);
        
        // 1. Mark old items as deleted
        $this->db->where('grn_master_id', $grn_id)
            ->update('tbl_grn_items', array(
                'delete_status' => 1,
                'updatedatetime' => $currentDateTime
            ));
        
        // 2. Insert new items
        $total_length_inches = 0;
        $total_quantity = 0;
        $valid_items_count = 0;
        
        for ($i = 0; $i < count($wood_type_ids); $i++) {
            if (empty($wood_type_ids[$i]) || empty($quantities[$i])) {
                continue;
            }
            
            if (empty($widths[$i]) || empty($heights[$i]) || empty($lengths[$i])) {
                continue;
            }
            
            $wood_type_id = intval($wood_type_ids[$i]);
            $piece_type_id = !empty($piece_type_ids[$i]) ? intval($piece_type_ids[$i]) : null;
            $width = floatval($widths[$i]);
            $height = floatval($heights[$i]);
            $length = floatval($lengths[$i]);
            $quantity = intval($quantities[$i]);
            $cft_per_unit = floatval($cft_per_units[$i]);
            $total_cft_item = floatval($total_cfts[$i]);
            $rate = floatval($rates[$i]);
            $amount = floatval($amounts[$i]);
            
            $piece_size = $width . '"×' . $height . '"×' . $length . '"';
            
            // Calculate total length in inches
            $item_total_length_inches = $length * $quantity;
            $total_length_inches += $item_total_length_inches;
            $total_quantity += $quantity;
            $valid_items_count++;
            
            $grn_item_data = array(
                'grn_master_id' => $grn_id,
                'wood_type_id' => $wood_type_id,
                'piece_type_id' => $piece_type_id,
                'piece_size' => $piece_size,
                'width' => $width,
                'height' => $height,
                'length' => $length,
                'quantity' => $quantity,
                'cft_per_unit' => $cft_per_unit,
                'total_cft' => $total_cft_item,
                'total_length_inches' => $item_total_length_inches,
                'rate_per_cft' => $rate,
                'amount' => $amount,
                'delete_status' => 0,
                'insertdatetime' => $currentDateTime,
                'updatedatetime' => $currentDateTime
            );
            
            $this->db->insert('tbl_grn_items', $grn_item_data);
        }
        
        if ($valid_items_count === 0) {
            throw new Exception('No valid GRN items to insert! Please check item data.');
        }
        
        // 3. Update or insert grn_invoice table
        $this->db->select('id')->from('tbl_grn_invoice')->where('grn_master_id', $grn_id);
        $invoice_exists = $this->db->get()->row();
        
        $grn_invoice_data = array(
            'total_quantity' => $total_quantity,
            'total_cft' => floatval($total_cft),
            'total_length_inches' => floatval($total_length_inches),
            'total_amount' => floatval($total_amount),
            'updatedatetime' => $currentDateTime
        );
        
        if ($invoice_exists) {
            $this->db->where('grn_master_id', $grn_id)
                ->update('tbl_grn_invoice', $grn_invoice_data);
        } else {
            $grn_invoice_data['grn_master_id'] = $grn_id;
            $grn_invoice_data['insertdatetime'] = $currentDateTime;
            $this->db->insert('tbl_grn_invoice', $grn_invoice_data);
        }
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            throw new Exception('Database transaction failed!');
        }
        
        return array(
            'success' => true,
            'message' => 'GRN updated successfully!',
            'grn_id' => $grn_id,
            'items_count' => $valid_items_count
        );
        
    } catch (Exception $e) {
        $this->db->trans_rollback();
        error_log('GRN Update Error: ' . $e->getMessage());
        
        return array(
            'success' => false,
            'message' => 'Error updating GRN: ' . $e->getMessage()
        );
    }
}


    // Add these methods to your Grinfo model

// Get all piece types
public function GetAllPieceTypes() {
    $this->db->select('*');
    $this->db->from('tbl_grn_pieces_type');
    $this->db->where('status', 1);
    $this->db->order_by('piece_type_name', 'ASC');
    return $this->db->get();
}

// Get piece type by ID
public function GetPieceTypeById($piece_type_id) {
    $this->db->select('*');
    $this->db->from('tbl_grn_pieces_type');
    $this->db->where('idtbl_pieces_type', $piece_type_id);
    $this->db->where('status', 1);
    return $this->db->get()->row();
}

// Update GRN Invoice when GRN is updated
private function UpdateGRNInvoice($grn_master_id, $total_cft, $total_amount, $total_quantity, $total_length_inches) {
    $currentDateTime = date('Y-m-d H:i:s');
    
    // Check if invoice exists
    $this->db->select('id')->from('tbl_grn_invoice')->where('grn_master_id', $grn_master_id);
    $invoice_exists = $this->db->get()->row();
    
    $invoice_data = array(
        'total_quantity' => $total_quantity,
        'total_cft' => floatval($total_cft),
        'total_length_inches' => floatval($total_length_inches),
        'total_amount' => floatval($total_amount),
        'updatedatetime' => $currentDateTime
    );
    
    if ($invoice_exists) {
        $this->db->where('grn_master_id', $grn_master_id)
                 ->update('tbl_grn_invoice', $invoice_data);
    } else {
        $invoice_data['grn_master_id'] = $grn_master_id;
        $invoice_data['insertdatetime'] = $currentDateTime;
        $this->db->insert('tbl_grn_invoice', $invoice_data);
    }
    
    return true;
}

    
    // Save Advance Payment Only (NEW METHOD)
    public function SaveAdvancePayment() {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            
            $grn_master_id = $this->input->post('grn_master_id', TRUE);
            $advance_amount = floatval($this->input->post('advance_amount', TRUE));
            $advance_date = $this->input->post('advance_date', TRUE);
            $payment_method = $this->input->post('payment_method', TRUE);
            $paid_by = $this->input->post('paid_by', TRUE);
            $remarks = $this->input->post('remarks', TRUE);
            
            // Validate required fields for advance payment
            if (empty($grn_master_id) || $advance_amount <= 0 || empty($advance_date)) {
                throw new Exception('GRN ID, Advance Amount and Advance Date are required!');
            }
            
            // Get current GRN total
            $this->db->select('total_amount, grn_number');
            $this->db->from('tbl_grn_master');
            $this->db->where('idtbl_grn_master', $grn_master_id);
            $this->db->where('delete_status', 0);
            $grn_data = $this->db->get()->row();
            
            if (!$grn_data) {
                throw new Exception('GRN not found or deleted!');
            }
            
            // Calculate current total paid from payment history
            $this->db->select('COALESCE(SUM(payment_amount), 0) as current_total_paid');
            $this->db->from('tbl_grn_payment');
            $this->db->where('grn_master_id', $grn_master_id);
            $this->db->where('status', 1);
            $current_payment = $this->db->get()->row();
            
            $current_total_paid = floatval($current_payment->current_total_paid);
            $grn_total = floatval($grn_data->total_amount);
            
            // For advance payment, we're adding to the total paid
            $new_total_paid = $current_total_paid + $advance_amount;
            $new_remaining_balance = $grn_total - $new_total_paid;
            
            // Prevent overpayment (advance cannot exceed total)
            if ($new_total_paid > $grn_total) {
                $max_advance = $grn_total - $current_total_paid;
                throw new Exception('Advance amount exceeds remaining balance! Maximum advance allowed: Rs. ' . 
                    number_format($max_advance, 2));
            }
            
            // Prepare advance payment data
            $payment_data = array(
                'grn_master_id' => $grn_master_id,
                'payment_amount' => 0.00, // For advance, regular payment amount is 0
                'advance_amount' => $advance_amount,
                'advance_date' => $advance_date,
                'payment_method' => $payment_method,
                'payment_date' => $advance_date, // Use advance date as payment date
                'paid_by' => $paid_by,
                'remarks' => $remarks,
                'payment_type' => 'advance',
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
                    $payment_data['card_holder'] = $this->input->post('card_holder_name', TRUE);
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
            
            // Save advance payment record
            $this->db->insert('tbl_grn_payment', $payment_data);
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed!');
            }
            
            return array(
                'success' => true,
                'message' => 'Advance payment saved successfully!',
                'payment_id' => $this->db->insert_id(),
                'payment_type' => 'advance',
                'advance_amount' => $advance_amount,
                'advance_date' => $advance_date,
                'new_total_paid' => $new_total_paid,
                'new_remaining_balance' => $new_remaining_balance
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            error_log('Advance Payment Save Error: ' . $e->getMessage());
            
            return array(
                'success' => false,
                'message' => 'Error saving advance payment: ' . $e->getMessage()
            );
        }
    }
    
   
    
    // Helper methods
    private function GetGRNData($grn_master_id) {
        $this->db->select('total_amount, grn_number');
        $this->db->from('tbl_grn_master');
        $this->db->where('idtbl_grn_master', $grn_master_id);
        $this->db->where('delete_status', 0);
        return $this->db->get()->row();
    }
    
    private function GetCurrentTotalPaid($grn_master_id) {
        $this->db->select('COALESCE(SUM(payment_amount + advance_amount), 0) as current_total_paid');
        $this->db->from('tbl_grn_payment');
        $this->db->where('grn_master_id', $grn_master_id);
        $this->db->where('status', 1);
        $result = $this->db->get()->row();
        return floatval($result->current_total_paid);
    }
    
    private function GetGRNTotal($grn_master_id) {
        $this->db->select('total_amount');
        $this->db->from('tbl_grn_master');
        $this->db->where('idtbl_grn_master', $grn_master_id);
        $this->db->where('delete_status', 0);
        $result = $this->db->get()->row();
        return floatval($result->total_amount);
    }
    
    // Get Payment by ID - UPDATED FOR ADVANCE
    public function GetPaymentById($payment_id) {
        $this->db->select('
            gp.*,
            gm.grn_number,
            s.supplier_name
        ');
        $this->db->from('tbl_grn_payment gp');
        $this->db->join('tbl_grn_master gm', 'gm.idtbl_grn_master = gp.grn_master_id AND gm.delete_status = 0', 'left');
        $this->db->join('tbl_supplier s', 's.supplier_id = gm.supplier_id AND s.status = 1', 'left');
        $this->db->where('gp.idtbl_grn_payment', $payment_id);
        $this->db->where('gp.status', 1);
        return $this->db->get()->row();
    }
    
    // Get GRN Payment Summary - UPDATED FOR ADVANCE PAYMENTS
    public function GetGRNPaymentSummary($grn_id) {
        // Get GRN total amount
        $this->db->select('total_amount, grn_number');
        $this->db->from('tbl_grn_master');
        $this->db->where('idtbl_grn_master', $grn_id);
        $this->db->where('delete_status', 0);
        $grn_data = $this->db->get()->row();
        
        if (!$grn_data) {
            return null;
        }
        
        // Calculate total paid from payment history (including advance payments)
        $this->db->select('
            COALESCE(SUM(payment_amount + advance_amount), 0) as total_paid,
            COUNT(idtbl_grn_payment) as payment_count,
            MAX(payment_date) as last_payment_date,
            SUM(CASE WHEN payment_type = "advance" THEN 1 ELSE 0 END) as advance_payment_count,
            SUM(CASE WHEN payment_type = "advance" THEN advance_amount ELSE 0 END) as total_advance_paid
        ');
        $this->db->from('tbl_grn_payment');
        $this->db->where('grn_master_id', $grn_id);
        $this->db->where('status', 1);
        $payment_data = $this->db->get()->row();
        
        $total_amount = floatval($grn_data->total_amount);
        $total_paid = floatval($payment_data->total_paid);
        $remaining_balance = $total_amount - $total_paid;
        $total_advance_paid = floatval($payment_data->total_advance_paid);
        
        return (object) array(
            'total_amount' => $total_amount,
            'total_paid' => $total_paid,
            'remaining_balance' => $remaining_balance,
            'payment_count' => intval($payment_data->payment_count),
            'last_payment_date' => $payment_data->last_payment_date,
            'advance_payment_count' => intval($payment_data->advance_payment_count),
            'total_advance_paid' => $total_advance_paid,
            'grn_number' => $grn_data->grn_number
        );
    }

    
    // Get GRN list for DataTables with pagination
    public function Getgrnlist_datatable($start = 0, $length = 10, $search = null, $order = null, $global_search = null, $start_date = null, $end_date = null, $supplier_type = null, $payment_status = null) {
        $this->db->select("
            gm.idtbl_grn_master,
            gm.grn_number,
            gm.grn_date,
            gm.total_amount,
            gm.status,
            gm.delete_status,
            s.supplier_name,
            s.supplier_type,
            CASE 
                WHEN s.supplier_type = 'inside' THEN si.phone
                ELSE so.phone
            END as phone
        ");
        $this->db->from('tbl_grn_master gm');
        $this->db->join('tbl_supplier s', 's.supplier_id = gm.supplier_id AND s.status = 1', 'left');
        $this->db->join('tbl_supplier_inside si', 's.supplier_id = si.supplier_id AND s.supplier_type = "inside"', 'left');
        $this->db->join('tbl_supplier_outside so', 's.supplier_id = so.supplier_id AND s.supplier_type = "outside"', 'left');
        $this->db->where('gm.delete_status', 0);
        
        // Apply global search filter
        if (!empty($global_search)) {
            $this->db->group_start();
            $this->db->like('gm.grn_number', $global_search);
            $this->db->or_like('s.supplier_name', $global_search);
            $this->db->or_like('si.phone', $global_search);
            $this->db->or_like('so.phone', $global_search);
            $this->db->group_end();
        }
        
        // Apply date filter - ONLY if dates are provided
        if (!empty($start_date) && $start_date !== '00/00/0000') {
            $this->db->where('gm.grn_date >=', $start_date);
        }
        
        if (!empty($end_date) && $end_date !== '00/00/0000') {
            $this->db->where('gm.grn_date <=', $end_date);
        }
        
        // Apply supplier type filter
        if (!empty($supplier_type)) {
            $this->db->where('s.supplier_type', $supplier_type);
        }
        
        // Apply DataTables search if provided
        if (!empty($search['value'])) {
            $this->db->group_start();
            $this->db->like('gm.grn_number', $search['value']);
            $this->db->or_like('s.supplier_name', $search['value']);
            $this->db->group_end();
        }
        
        // Get total count before limit for filtered records
        $total_query = clone $this->db;
        $total_records_filtered = $total_query->count_all_results();
        
        // Apply DataTables ORDER BY
        if (!empty($order) && isset($order[0]['column']) && isset($order[0]['dir'])) {
            $column_index = intval($order[0]['column']);
            $dir = strtoupper($order[0]['dir']) === 'ASC' ? 'ASC' : 'DESC';
            
            // Map column index to actual column name
            $columns = array(
                0 => 'gm.grn_number',
                1 => 'gm.grn_date',
                2 => 's.supplier_name',
                3 => 'gm.status',
                4 => 'gm.total_amount'
            );
            
            if (isset($columns[$column_index])) {
                $this->db->order_by($columns[$column_index], $dir);
            } else {
                // Default ordering
                $this->db->order_by('gm.grn_date', 'DESC');
                $this->db->order_by('gm.insertdatetime', 'DESC');
            }
        } else {
            // Default ordering
            $this->db->order_by('gm.grn_date', 'DESC');
            $this->db->order_by('gm.insertdatetime', 'DESC');
        }
        
        // Apply LIMIT for pagination
        if ($length != -1) {
            $this->db->limit($length, $start);
        }
        
        $query = $this->db->get();
        $results = $query->result();
        
        // Add payment information to each result
        foreach ($results as &$row) {
            $payment_summary = $this->GetGRNPaymentSummary($row->idtbl_grn_master);
            
            $row->total_paid = $payment_summary ? $payment_summary->total_paid : 0;
            $row->remaining_balance = $payment_summary ? $payment_summary->remaining_balance : $row->total_amount;
            $row->payment_count = $payment_summary ? $payment_summary->payment_count : 0;
            $row->last_payment_date = $payment_summary ? $payment_summary->last_payment_date : null;
        }
        
        // Apply payment status filter after getting results
        if (!empty($payment_status) && $payment_status !== 'all') {
            $filtered_results = [];
            foreach ($results as $row) {
                $totalAmount = floatval($row->total_amount);
                $totalPaid = floatval($row->total_paid);
                
                $include = false;
                switch($payment_status) {
                    case 'unpaid':
                        if ($totalPaid == 0) $include = true;
                        break;
                    case 'partial':
                        if ($totalPaid > 0 && $totalPaid < $totalAmount) $include = true;
                        break;
                    case 'full':
                        if ($totalPaid >= $totalAmount) $include = true;
                        break;
                    default:
                        $include = true;
                }
                
                if ($include) {
                    $filtered_results[] = $row;
                }
            }
            return $filtered_results;
        }
        
        return $results;
    }

    // Count ALL records (without any filters)
    public function CountAllgrn() {
        $this->db->select('COUNT(*) as total');
        $this->db->from('tbl_grn_master gm');
        $this->db->where('gm.delete_status', 0);
        $query = $this->db->get();
        return $query->row()->total;
    }

    // Count filtered records (with all filters applied)
    public function CountFilteredgrn($search = null, $global_search = null, $start_date = null, $end_date = null, $supplier_type = null, $payment_status = null) {
        $this->db->select('COUNT(DISTINCT gm.idtbl_grn_master) as total');
        $this->db->from('tbl_grn_master gm');
        $this->db->join('tbl_supplier s', 's.supplier_id = gm.supplier_id AND s.status = 1', 'left');
        $this->db->join('tbl_supplier_inside si', 's.supplier_id = si.supplier_id AND s.supplier_type = "inside"', 'left');
        $this->db->join('tbl_supplier_outside so', 's.supplier_id = so.supplier_id AND s.supplier_type = "outside"', 'left');
        $this->db->where('gm.delete_status', 0);
        
        // Apply global search filter
        if (!empty($global_search)) {
            $this->db->group_start();
            $this->db->like('gm.grn_number', $global_search);
            $this->db->or_like('s.supplier_name', $global_search);
            $this->db->or_like('si.phone', $global_search);
            $this->db->or_like('so.phone', $global_search);
            $this->db->group_end();
        }
        
        // Apply date filter - ONLY if dates are provided
        if (!empty($start_date) && $start_date !== '00/00/0000') {
            $this->db->where('gm.grn_date >=', $start_date);
        }
        
        if (!empty($end_date) && $end_date !== '00/00/0000') {
            $this->db->where('gm.grn_date <=', $end_date);
        }
        
        // Apply supplier type filter
        if (!empty($supplier_type)) {
            $this->db->where('s.supplier_type', $supplier_type);
        }
        
        // Apply DataTables search if provided
        if (!empty($search['value'])) {
            $this->db->group_start();
            $this->db->like('gm.grn_number', $search['value']);
            $this->db->or_like('s.supplier_name', $search['value']);
            $this->db->group_end();
        }
        
        $query = $this->db->get();
        $total = $query->row()->total;
        
        // Note: Payment status filter is applied in PHP, not SQL
        return $total;
    }
    

    
    
    // Get paginated payment history
    public function GetPaginatedPaymentHistory($grn_id, $limit = 5, $offset = 0) {
        $this->db->select('*');
        $this->db->from('tbl_grn_payment');
        $this->db->where('grn_master_id', $grn_id);
        $this->db->where('status', 1);
        $this->db->order_by('payment_date DESC, insertdatetime DESC');
        $this->db->limit($limit, $offset);
        return $this->db->get();
    }

    // Count payment history records
    public function CountPaymentHistory($grn_id) {
        $this->db->select('COUNT(*) as total');
        $this->db->from('tbl_grn_payment');
        $this->db->where('grn_master_id', $grn_id);
        $this->db->where('status', 1);
        $query = $this->db->get();
        return $query->row()->total;
    }

    // Update payment process
    public function UpdatePaymentProcess() {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            $payment_id = $this->input->post('payment_id', TRUE);
            
            if (empty($payment_id)) {
                throw new Exception('Payment ID is required!');
            }
            
            $payment_amount = floatval($this->input->post('payment_amount', TRUE));
            $payment_method = $this->input->post('payment_method', TRUE);
            $payment_date = $this->input->post('payment_date', TRUE);
            $paid_by = $this->input->post('paid_by', TRUE);
            $remarks = $this->input->post('remarks', TRUE);
            
            // Get current payment to validate
            $this->db->select('*');
            $this->db->from('tbl_grn_payment');
            $this->db->where('idtbl_grn_payment', $payment_id);
            $this->db->where('status', 1);
            $current_payment = $this->db->get()->row();
            
            if (!$current_payment) {
                throw new Exception('Payment record not found!');
            }
            
            // Get GRN details
            $this->db->select('total_amount');
            $this->db->from('tbl_grn_master');
            $this->db->where('idtbl_grn_master', $current_payment->grn_master_id);
            $this->db->where('delete_status', 0);
            $grn_data = $this->db->get()->row();
            
            if (!$grn_data) {
                throw new Exception('GRN not found!');
            }
            
            // Calculate total paid excluding current payment
            $this->db->select('COALESCE(SUM(payment_amount), 0) as current_total_paid');
            $this->db->from('tbl_grn_payment');
            $this->db->where('grn_master_id', $current_payment->grn_master_id);
            $this->db->where('status', 1);
            $this->db->where('idtbl_grn_payment !=', $payment_id);
            $other_payments = $this->db->get()->row();
            
            $other_total_paid = floatval($other_payments->current_total_paid);
            $grn_total = floatval($grn_data->total_amount);
            
            // Check if new total would exceed GRN total
            $new_total = $other_total_paid + $payment_amount;
            if ($new_total > $grn_total) {
                $max_allowed = $grn_total - $other_total_paid;
                throw new Exception('Payment amount exceeds remaining balance! Maximum allowed: Rs. ' . 
                    number_format($max_allowed, 2));
            }
            
            // Prepare update data
            $update_data = array(
                'payment_amount' => $payment_amount,
                'payment_method' => $payment_method,
                'payment_date' => $payment_date,
                'paid_by' => $paid_by,
                'remarks' => $remarks,
                'updatedatetime' => $currentDateTime
            );
            
            // Add payment method specific fields
            switch ($payment_method) {
                case 'Bank Transfer':
                    $update_data['bank_name'] = $this->input->post('bank_name', TRUE);
                    $update_data['account_no'] = $this->input->post('account_no', TRUE);
                    $update_data['reference_no'] = $this->input->post('reference_no', TRUE);
                    $update_data['cheque_no'] = '-';
                    $update_data['cheque_date'] = NULL;
                    $update_data['card_holder'] = '-';
                    $update_data['wallet_name'] = '-';
                    $update_data['wallet_id'] = '-';
                    break;
                    
                case 'Cheque':
                    $update_data['cheque_no'] = $this->input->post('cheque_no', TRUE);
                    $update_data['bank_name'] = $this->input->post('cheque_bank_name', TRUE);
                    $update_data['cheque_date'] = $this->input->post('cheque_date', TRUE);
                    $update_data['account_no'] = '-';
                    $update_data['reference_no'] = '-';
                    $update_data['card_holder'] = '-';
                    $update_data['wallet_name'] = '-';
                    $update_data['wallet_id'] = '-';
                    break;
                    
                case 'Credit Card':
                case 'Debit Card':
                    $update_data['card_holder'] = $this->input->post('card_holder_name', TRUE);
                    $update_data['reference_no'] = $this->input->post('card_reference_no', TRUE);
                    $update_data['bank_name'] = '-';
                    $update_data['account_no'] = '-';
                    $update_data['cheque_no'] = '-';
                    $update_data['cheque_date'] = NULL;
                    $update_data['wallet_name'] = '-';
                    $update_data['wallet_id'] = '-';
                    break;
                    
                case 'Digital Wallet':
                    $update_data['wallet_name'] = $this->input->post('wallet_name', TRUE);
                    $update_data['reference_no'] = $this->input->post('wallet_reference_no', TRUE);
                    $update_data['bank_name'] = '-';
                    $update_data['account_no'] = '-';
                    $update_data['cheque_no'] = '-';
                    $update_data['cheque_date'] = NULL;
                    $update_data['card_holder'] = '-';
                    break;
                    
                case 'Cash':
                case 'Other':
                    $update_data['bank_name'] = '-';
                    $update_data['account_no'] = '-';
                    $update_data['reference_no'] = '-';
                    $update_data['cheque_no'] = '-';
                    $update_data['cheque_date'] = NULL;
                    $update_data['card_holder'] = '-';
                    $update_data['wallet_name'] = '-';
                    $update_data['wallet_id'] = '-';
                    break;
            }
            
            $this->db->where('idtbl_grn_payment', $payment_id);
            $this->db->update('tbl_grn_payment', $update_data);
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed!');
            }
            
            return array(
                'success' => true,
                'message' => 'Payment updated successfully!',
                'payment_id' => $payment_id
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            error_log('Payment Update Error: ' . $e->getMessage());
            
            return array(
                'success' => false,
                'message' => 'Error updating payment: ' . $e->getMessage()
            );
        }
    }

    // Delete payment (soft delete)
    public function DeletePayment($payment_id) {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            
            $this->db->where('idtbl_grn_payment', $payment_id);
            $this->db->where('status', 1);
            $result = $this->db->update('tbl_grn_payment', array(
                'status' => 0,
                'updatedatetime' => $currentDateTime
            ));
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed!');
            }
            
            return $result;
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            error_log('Payment Delete Error: ' . $e->getMessage());
            return false;
        }
    }

    // Update payment
    public function UpdatePayment($payment_id, $data) {
        $this->db->where('idtbl_grn_payment', $payment_id);
        $this->db->where('status', 1);
        return $this->db->update('tbl_grn_payment', $data);
    }

    // Refresh GRN Data Method
    public function refreshGRNData() {
        // This method provides data for auto-refresh functionality
        // Currently returns a simple success message with timestamp
        return array(
            'success' => true,
            'message' => 'Refresh functionality available',
            'timestamp' => date('Y-m-d H:i:s')
        );
    }

    // Get suppliers by type
    public function Getsuppliersbytype($type = null){
        $this->db->select("
            s.supplier_id,
            s.supplier_name,
            s.supplier_type,
            CASE 
                WHEN s.supplier_type = 'inside' THEN si.phone
                ELSE so.phone
            END as phone,
            CASE 
                WHEN s.supplier_type = 'inside' THEN CONCAT(
                    COALESCE(si.address_line1, ''), ' ',
                    COALESCE(si.address_line2, ''), ' ',
                    COALESCE(si.address_line3, '')
                )
                ELSE CONCAT(
                    COALESCE(so.address_line1, ''), ' ',
                    COALESCE(so.address_line2, ''), ' ',
                    COALESCE(so.address_line3, '')
                )
            END as address
        ");
        $this->db->from('tbl_supplier s');
        $this->db->join('tbl_supplier_inside si', 's.supplier_id = si.supplier_id AND s.supplier_type = "inside"', 'left');
        $this->db->join('tbl_supplier_outside so', 's.supplier_id = so.supplier_id AND s.supplier_type = "outside"', 'left');
        $this->db->where('s.status', 1);
        
        if ($type) {
            if ($type == 'internal' || $type == 'inside') {
                $this->db->where('s.supplier_type', 'inside');
            } elseif ($type == 'external' || $type == 'outside') {
                $this->db->where('s.supplier_type', 'outside');
            }
        }
        
        $this->db->order_by('s.supplier_name', 'ASC');
        return $this->db->get();
    }

    // Get GRN list for export with filters
    public function Getgrnlist_export($global_search = null, $start_date = null, $end_date = null, $supplier_type = null, $status_filter = null) {
        $this->db->select("
            gm.*, 
            s.supplier_name, 
            s.supplier_type,
            s.supplier_code,
            CASE 
                WHEN s.supplier_type = 'inside' THEN si.phone
                ELSE so.phone
            END as phone,
            CASE 
                WHEN s.supplier_type = 'inside' THEN CONCAT(
                    COALESCE(si.address_line1, ''), ' ',
                    COALESCE(si.address_line2, ''), ' ',
                    COALESCE(si.address_line3, '')
                )
                ELSE CONCAT(
                    COALESCE(so.address_line1, ''), ' ',
                    COALESCE(so.address_line2, ''), ' ',
                    COALESCE(so.address_line3, '')
                )
            END as address
        ");
        $this->db->from('tbl_grn_master gm');
        $this->db->join('tbl_supplier s', 's.supplier_id = gm.supplier_id AND s.status = 1', 'left');
        $this->db->join('tbl_supplier_inside si', 's.supplier_id = si.supplier_id AND s.supplier_type = "inside"', 'left');
        $this->db->join('tbl_supplier_outside so', 's.supplier_id = so.supplier_id AND s.supplier_type = "outside"', 'left');
        $this->db->where('gm.delete_status', 0);
        
        // Apply filters
        if (!empty($global_search)) {
            $search_terms = $this->db->escape_like_str($global_search);
            $this->db->group_start();
            $this->db->like('gm.grn_number', $search_terms);
            $this->db->or_like('s.supplier_name', $search_terms);
            $this->db->group_end();
        }
        
        // Apply date filter - ONLY if dates are provided
        if (!empty($start_date) && $start_date !== '00/00/0000') {
            $this->db->where('gm.grn_date >=', $start_date);
        }
        
        if (!empty($end_date) && $end_date !== '00/00/0000') {
            $this->db->where('gm.grn_date <=', $end_date);
        }
        
        if (!empty($supplier_type)) {
            $this->db->where('s.supplier_type', $supplier_type);
        }
        
        if (!empty($status_filter) && $status_filter !== 'all') {
            $this->db->where('gm.status', $status_filter);
        }
        
        $this->db->order_by('gm.insertdatetime', 'DESC');
        return $this->db->get()->result();
    }

    // Get GRN for display
    public function Getgrnfordisplay($grnID){
        $this->db->select("
            gm.*, 
            s.supplier_name, 
            s.supplier_type,
            CASE 
                WHEN s.supplier_type = 'inside' THEN si.phone
                ELSE so.phone
            END as phone,
            CASE 
                WHEN s.supplier_type = 'inside' THEN CONCAT(
                    COALESCE(si.address_line1, ''), ' ',
                    COALESCE(si.address_line2, ''), ' ',
                    COALESCE(si.address_line3, '')
                )
                ELSE CONCAT(
                    COALESCE(so.address_line1, ''), ' ',
                    COALESCE(so.address_line2, ''), ' ',
                    COALESCE(so.address_line3, '')
                )
            END as address
        ");
        $this->db->from('tbl_grn_master gm');
        $this->db->join('tbl_supplier s', 's.supplier_id = gm.supplier_id AND s.status = 1');
        $this->db->join('tbl_supplier_inside si', 's.supplier_id = si.supplier_id AND s.supplier_type = "inside"', 'left');
        $this->db->join('tbl_supplier_outside so', 's.supplier_id = so.supplier_id AND s.supplier_type = "outside"', 'left');
        $this->db->where('gm.idtbl_grn_master', $grnID);
        $this->db->where('gm.delete_status', 0);
        
        $query = $this->db->get();
        return $query->row();
    }

    // Generate default GRN number for suggestion
    public function GenerateDefaultGRNNumber() {
        $year = date('Y');
        $month = date('m');
        
        $this->db->select('grn_number');
        $this->db->from('tbl_grn_master');
        $this->db->where('delete_status', 0);
        $this->db->like('grn_number', 'GRN-' . $year . $month, 'after');
        $this->db->order_by('idtbl_grn_master', 'DESC');
        $this->db->limit(1);
        
        $result = $this->db->get();
        
        if($result->num_rows() > 0){
            $lastNumber = $result->row()->grn_number;
            $lastSeq = intval(substr($lastNumber, -3));
            $newSeq = str_pad($lastSeq + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newSeq = '001';
        }
        
        return 'GRN-' . $year . $month . $newSeq;
    }

    // Check GRN number availability
    public function CheckGRNNumberAvailability($grn_number) {
        if (empty($grn_number)) {
            return array(
                'available' => false,
                'message' => 'GRN number is required'
            );
        }
        
        $this->db->select('grn_number');
        $this->db->from('tbl_grn_master');
        $this->db->where('grn_number', $grn_number);
        $this->db->where('delete_status', 0);
        
        $result = $this->db->get();
        
        if ($result->num_rows() > 0) {
            return array(
                'available' => false,
                'message' => 'GRN number already exists'
            );
        } else {
            return array(
                'available' => true,
                'message' => 'GRN number is available'
            );
        }
    }

    // Generate suggested GRN number
    public function GenerateSuggestedGRNNumber(){
        $default_number = $this->GenerateDefaultGRNNumber();
        
        echo json_encode(array('grn_number' => $default_number));
    }


    // Update GRN Status
    public function Updategrnstatus($grnId, $status) {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            
            $data = array(
                'status' => intval($status),
                'updatedatetime' => $currentDateTime
            );
            
            $this->db->where('idtbl_grn_master', $grnId);
            $this->db->where('delete_status', 0);
            $update_result = $this->db->update('tbl_grn_master', $data);
            
            if ($this->db->affected_rows() === 0) {
                throw new Exception('GRN not found or already deleted!');
            }
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE || !$update_result) {
                throw new Exception('Error updating GRN status!');
            }
            
            $status_text = $this->getStatusText($status);
            return array(
                'success' => true,
                'message' => 'GRN status updated to ' . $status_text . '!'
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            error_log('GRN Status Update Error: ' . $e->getMessage());
            
            return array(
                'success' => false,
                'message' => 'Error updating GRN status: ' . $e->getMessage()
            );
        }
    }

    // Delete GRN
    public function Deletegrn($grnId) {
        $this->db->trans_start();
        
        try {
            // First, check if GRN exists and is not already deleted
            $this->db->select('status, delete_status, grn_number')
                ->from('tbl_grn_master')
                ->where('idtbl_grn_master', $grnId);
            
            $grn_details = $this->db->get()->row();
            
            if (!$grn_details) {
                throw new Exception('GRN not found!');
            }
            
            if ($grn_details->delete_status == 1) {
                throw new Exception('GRN is already deleted!');
            }
            
            $currentDateTime = date('Y-m-d H:i:s');
            
            // Update GRN master as deleted
            $master_data = array(
                'status' => 3, // Deleted
                'delete_status' => 1,
                'updatedatetime' => $currentDateTime
            );
            
            $this->db->where('idtbl_grn_master', $grnId);
            $this->db->update('tbl_grn_master', $master_data);
            
            // Update GRN items as deleted
            $items_data = array(
                'delete_status' => 1,
                'updatedatetime' => $currentDateTime
            );
            
            $this->db->where('grn_master_id', $grnId);
            $this->db->update('tbl_grn_items', $items_data);
            
            // Update GRN invoice as deleted
            $this->db->where('grn_master_id', $grnId);
            $this->db->update('tbl_grn_invoice', array(
                'delete_status' => 1,
                'updatedatetime' => $currentDateTime
            ));
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed during deletion!');
            }
            
            return array(
                'success' => true,
                'message' => 'GRN ' . $grn_details->grn_number . ' has been deleted successfully!',
                'grn_number' => $grn_details->grn_number
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            error_log('GRN Delete Error: ' . $e->getMessage());
            
            return array(
                'success' => false,
                'message' => 'Error deleting GRN: ' . $e->getMessage()
            );
        }
    }

 
   
    // Get wood types
    public function Getwoodtypes(){
        $this->db->select('idtbl_wood_type, wood_type_name');
        $this->db->from('tbl_wood_type');
        $this->db->where('status', 1);
        $this->db->order_by('wood_type_name', 'ASC');
        return $this->db->get();
    }

    // Calculate CFT
    public function Calculatecft(){
        $width = $this->input->post('width', TRUE);
        $height = $this->input->post('height', TRUE);
        $length = $this->input->post('length', TRUE);
        $quantity = $this->input->post('quantity', TRUE);
        $rate = $this->input->post('rate', TRUE);
        
        if(empty($width) || empty($height) || empty($length)) {
            echo json_encode(array(
                'cft_per_unit' => '0.0000',
                'total_cft' => '0.0000',
                'total_length_inches' => '0.0000',
                'amount' => '0.00',
                'calculation' => 'Please enter all dimensions'
            ));
            return;
        }
        
        $width = floatval($width);
        $height = floatval($height);
        $length = floatval($length);
        $quantity = intval($quantity) ?: 1;
        $rate = floatval($rate) ?: 0;
        
        // Calculate CFT per unit (width × height × length in inches) / 1728
        $cubic_feet_per_unit = ($width * $height * $length) / 1728;
        $total_cft = $cubic_feet_per_unit * $quantity;
        
        // Calculate total length in inches
        $total_length_inches = $length * $quantity;
        
        // Calculate amount based on length in feet and rate
        $length_in_feet = $length / 12; // Convert inches to feet
        $amount = $length_in_feet * $rate * $quantity;
        
        $calculation = "CFT: (${width}″ × ${height}″ × ${length}″) ÷ 1728 = " . number_format($cubic_feet_per_unit, 4) . " ft³ × ${quantity} pcs = " . number_format($total_cft, 4) . " ft³ | ";
        $calculation .= "Length: ${length}″ × ${quantity} pcs = " . number_format($total_length_inches, 2) . "″ = " . number_format($total_length_inches/12, 2) . " ft | ";
        $calculation .= "Amount: ${length}″ ÷ 12 = " . number_format($length_in_feet, 2) . " ft × Rs. " . number_format($rate, 2) . " × ${quantity} pcs = Rs. " . number_format($amount, 2);
        
        echo json_encode(array(
            'cft_per_unit' => number_format($cubic_feet_per_unit, 4),
            'total_cft' => number_format($total_cft, 4),
            'total_length_inches' => number_format($total_length_inches, 4),
            'amount' => number_format($amount, 2),
            'calculation' => $calculation
        ));
    }

    // Get status text
    private function getStatusText($status) {
        switch(intval($status)) {
            case 1: return 'Not Invoiced';
            case 2: return 'Invoiced';
            case 3: return 'Deleted';
            default: return 'Unknown';
        }
    }

    // PAYMENT METHODS

    // Get payment methods
    public function GetPaymentMethods() {
        $this->db->select('payment_method_id, payment_method_name');
        $this->db->from('tbl_payment_method');
        $this->db->where('status', 1);
        $this->db->order_by('payment_method_name', 'ASC');
        return $this->db->get();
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

    
}
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Invoice_model extends CI_Model {

    /**
     * Create invoice header + line items
     */
    public function create_invoice($header, $items) {
        $this->db->trans_start();

        $this->db->insert('invoices', [
            'invoice_no'     => $header['invoice_no'], 
            'customer_name'  => $header['customer_name'],
            'contact_number' => $header['contact_number'],
            'address'        => $header['address'],
            'invoice_date'   => !empty($header['invoice_date']) ? $header['invoice_date'] : date('Y-m-d H:i:s'),
            'delete_status'  => 0 
        ]);

        $invoice_id = $this->db->insert_id();

        // Insert items (each may have different wood types)
        foreach ($items as $it) {
            $this->db->insert('invoice_items', [
                'invoice_id'    => $invoice_id,
                'wood_type'     => $it['wood_type'] ?? '',
                'log_id'        => $it['log_id'] ?? null,
                'circumference' => (float)($it['circumference'] ?? 0),
                'length_ft'     => (float)($it['length_ft'] ?? 0),
                'rate'          => (float)($it['rate'] ?? 0)
            ]);
        }

        // Calculate totals on the server side
        $sum = $this->db
            ->select('SUM(cubic_feet) AS total_cubic_feet, SUM(amount) AS total_amount', FALSE)
            ->from('invoice_items')
            ->where('invoice_id', $invoice_id)
            ->get()
            ->row_array();

        $this->db->update('invoices', [
            'total_cubic_feet' => $sum['total_cubic_feet'] ?: 0,
            'total_amount'     => $sum['total_amount'] ?: 0
        ], ['id' => $invoice_id]);

        $this->db->trans_complete();
        if (!$this->db->trans_status()) {
            return false;
        }

        return $invoice_id;
    }

    public function list_invoices($limit = 50, $offset = 0, $q = '', $sort_by = 'invoice_no', $sort_dir = 'DESC', $search_field = '')
    {       
        $this->db->where('delete_status', 0);
        
        // 🔍 Apply filtering
        if (!empty($q)) {
            $this->db->group_start();

            if (!empty($search_field)) {
                if ($search_field === 'invoice_no') {
                    $this->db->like('CAST(invoice_no AS CHAR)', $q);
                } elseif ($search_field === 'wood_type') {
                    $this->db->where("id IN (
                        SELECT invoice_id 
                        FROM invoice_items 
                        WHERE wood_type LIKE '%" . $this->db->escape_like_str($q) . "%'
                    )", NULL, FALSE);
                } else {
                    $this->db->like($search_field, $q);
                }
            } else {
                $this->db
                    ->like('CAST(invoice_no AS CHAR)', $q)
                    ->or_like('customer_name', $q)
                    ->or_like('contact_number', $q)
                    ->or_like('address', $q);
            }

            $this->db->group_end();
        }

        // ✅ Safe sorting
        $allowed_sort = ['invoice_no', 'invoice_date', 'customer_name', 'total_cubic_feet', 'total_amount', 'payment_status'];
        $allowed_dir = ['ASC', 'DESC'];

        if (!in_array($sort_by, $allowed_sort)) {
            $sort_by = 'invoice_no';
        }
        if (!in_array(strtoupper($sort_dir), $allowed_dir)) {
            $sort_dir = 'DESC';
        }

        if ($sort_by === 'invoice_no') {
            $this->db->order_by('CAST(invoice_no AS UNSIGNED)', $sort_dir);
            $this->db->order_by('invoice_date', 'DESC');
        } else {
            $this->db->order_by($sort_by, $sort_dir);
            if ($sort_by !== 'invoice_date') {
                $this->db->order_by('invoice_date', 'DESC');
            }
        }

        // 🧾 Fetch invoice data with payment columns
        $rows = $this->db
            ->select('id, invoice_no, invoice_date, customer_name, contact_number, address, 
                     total_cubic_feet, total_amount, total_paid, remaining_balance, payment_status')
            ->get('invoices', $limit, $offset)
            ->result_array();

        // 🪵 Append wood type summary for each invoice
        foreach ($rows as &$row) {
            $sub = $this->db
                ->select('GROUP_CONCAT(DISTINCT wood_type SEPARATOR ", ") AS types', FALSE)
                ->where('invoice_id', $row['id'])
                ->get('invoice_items')
                ->row_array();

            $row['wood_type'] = $sub['types'] ?: '-';
            
            // ✅ Calculate payment status if not already set
            if (empty($row['payment_status'])) {
                $this->calculate_and_update_payment_status($row['id']);
            }
        }

        return $rows;
    }
    
    /**
     * Calculate and update payment status for an invoice
     */
    private function calculate_and_update_payment_status($invoice_id) {
        // Get total amount
        $invoice = $this->db->select('total_amount')->from('invoices')->where('id', $invoice_id)->get()->row();
        
        if (!$invoice) return;
        
        $total_amount = floatval($invoice->total_amount);
        
        // Calculate total paid from payments
        $this->db->select('COALESCE(SUM(payment_amount), 0) as total_paid');
        $this->db->from('wood_invoices_payments');
        $this->db->where('invoice_id', $invoice_id);
        $this->db->where('status', 1);
        $payment_result = $this->db->get()->row();
        
        $total_paid = floatval($payment_result->total_paid);
        $remaining_balance = $total_amount - $total_paid;
        
        // Determine payment status
        $payment_status = 'unpaid';
        if ($total_paid >= $total_amount) {
            $payment_status = 'paid';
        } elseif ($total_paid > 0) {
            $payment_status = 'partial';
        }
        
        // Update invoice with calculated values
        $this->db->where('id', $invoice_id);
        $this->db->update('invoices', [
            'total_paid' => $total_paid,
            'remaining_balance' => $remaining_balance,
            'payment_status' => $payment_status
        ]);
        
        return [
            'total_amount' => $total_amount,
            'total_paid' => $total_paid,
            'remaining_balance' => $remaining_balance,
            'payment_status' => $payment_status
        ];
    }
    
    /**
     * Get invoice payment summary - UPDATED
     */
    public function get_invoice_payment_summary($invoice_id) {
        // First, ensure payment status is calculated
        $calculated = $this->calculate_and_update_payment_status($invoice_id);
        
        if (!$calculated) {
            return null;
        }
        
        // Get payment history count
        $this->db->select('COUNT(id) as payment_count, MAX(payment_date) as last_payment_date');
        $this->db->from('wood_invoices_payments');
        $this->db->where('invoice_id', $invoice_id);
        $this->db->where('status', 1);
        $payment_data = $this->db->get()->row();
        
        return (object) array(
            'total_amount' => $calculated['total_amount'] ?? 0,
            'total_paid' => $calculated['total_paid'],
            'remaining_balance' => $calculated['remaining_balance'],
            'payment_status' => $calculated['payment_status'],
            'payment_count' => intval($payment_data->payment_count ?? 0),
            'last_payment_date' => $payment_data->last_payment_date ?? null
        );
    }
    
    /**
     * Get invoice details for payment (NEW METHOD)
     */
    public function get_invoice_details($invoice_id) {
        $this->db->select('*');
        $this->db->from('invoices');
        $this->db->where('id', $invoice_id);
        $this->db->where('delete_status', 0);
        $query = $this->db->get();
        
        if ($query->num_rows() == 0) {
            return null;
        }
        
        $invoice = $query->row();
        
        // Get invoice items for additional details
        $this->db->select('GROUP_CONCAT(DISTINCT wood_type SEPARATOR ", ") as wood_types');
        $this->db->from('invoice_items');
        $this->db->where('invoice_id', $invoice_id);
        $items = $this->db->get()->row();
        
        $invoice->wood_types = $items->wood_types ?? '';
        
        return $invoice;
    }
    
    /**
     * Save payment - UPDATED to update invoice status
     */
    public function save_payment($data) {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            
            $invoice_id = $data['invoice_id'];
            $payment_amount = floatval($data['payment_amount']);
            
            // Get current invoice total
            $this->db->select('total_amount');
            $this->db->from('invoices');
            $this->db->where('id', $invoice_id);
            $invoice_data = $this->db->get()->row();
            
            if (!$invoice_data) {
                throw new Exception('Invoice not found!');
            }
            
            // Calculate current total paid from payment history
            $this->db->select('COALESCE(SUM(payment_amount), 0) as current_total_paid');
            $this->db->from('wood_invoices_payments');
            $this->db->where('invoice_id', $invoice_id);
            $this->db->where('status', 1);
            $current_payment = $this->db->get()->row();
            
            $current_total_paid = floatval($current_payment->current_total_paid);
            $invoice_total = floatval($invoice_data->total_amount);
            
            // Calculate new totals
            $new_total_paid = $current_total_paid + $payment_amount;
            $new_remaining_balance = $invoice_total - $new_total_paid;
            
            // Prevent overpayment
            if ($new_total_paid > $invoice_total) {
                $max_allowed = $invoice_total - $current_total_paid;
                throw new Exception('Payment amount exceeds remaining balance! Maximum allowed: Rs. ' . 
                    number_format($max_allowed, 2));
            }
            
            // Prepare payment data
            $payment_data = array(
                'invoice_id' => $invoice_id,
                'payment_amount' => $payment_amount,
                'payment_method' => $data['payment_method'],
                'payment_date' => $data['payment_date'],
                'paid_by' => $data['paid_by'],
                'remarks' => $data['remarks'],
                'status' => 1,
                'created_at' => $currentDateTime
            );
            
            // Add payment method specific fields
            switch ($data['payment_method']) {
                case 'Bank Transfer':
                    $payment_data['bank_name'] = $data['bank_name'] ?? '-';
                    $payment_data['account_no'] = $data['account_no'] ?? '-';
                    $payment_data['reference_no'] = $data['reference_no'] ?? '-';
                    break;
                    
                case 'Cheque':
                    $payment_data['cheque_no'] = $data['cheque_no'] ?? '-';
                    $payment_data['bank_name'] = $data['bank_name'] ?? '-';
                    $payment_data['cheque_date'] = $data['cheque_date'] ?? NULL;
                    break;
                    
                case 'Credit Card':
                case 'Debit Card':
                    $payment_data['card_holder'] = $data['card_holder'] ?? '-';
                    $payment_data['reference_no'] = $data['reference_no'] ?? '-';
                    break;
                    
                case 'Digital Wallet':
                    $payment_data['digital_wallet_type'] = $data['wallet_name'] ?? '-';
                    $payment_data['reference_no'] = $data['reference_no'] ?? '-';
                    break;
            }
            
            // Save payment record
            $this->db->insert('wood_invoices_payments', $payment_data);
            $payment_id = $this->db->insert_id();
            
            // Update invoice payment status
            $new_payment_status = 'unpaid';
            if ($new_total_paid >= $invoice_total) {
                $new_payment_status = 'paid';
            } elseif ($new_total_paid > 0) {
                $new_payment_status = 'partial';
            }
            
            $this->db->where('id', $invoice_id);
            $this->db->update('invoices', array(
                'total_paid' => $new_total_paid,
                'remaining_balance' => $new_remaining_balance,
                'payment_status' => $new_payment_status
            ));
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed!');
            }
            
            return array(
                'success' => true,
                'message' => 'Payment saved successfully!',
                'payment_id' => $payment_id,
                'new_total_paid' => $new_total_paid,
                'new_remaining_balance' => $new_remaining_balance,
                'payment_status' => $new_payment_status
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
    
    /**
     * Update payment - UPDATED
     */
    public function update_payment($payment_id, $data) {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            
            // Get current payment to validate
            $this->db->select('*');
            $this->db->from('wood_invoices_payments');
            $this->db->where('id', $payment_id);
            $this->db->where('status', 1);
            $current_payment = $this->db->get()->row();
            
            if (!$current_payment) {
                throw new Exception('Payment record not found!');
            }
            
            $invoice_id = $current_payment->invoice_id;
            $payment_amount = floatval($data['payment_amount']);
            
            // Get invoice details
            $this->db->select('total_amount');
            $this->db->from('invoices');
            $this->db->where('id', $invoice_id);
            $invoice_data = $this->db->get()->row();
            
            if (!$invoice_data) {
                throw new Exception('Invoice not found!');
            }
            
            // Calculate total paid excluding current payment
            $this->db->select('COALESCE(SUM(payment_amount), 0) as current_total_paid');
            $this->db->from('wood_invoices_payments');
            $this->db->where('invoice_id', $invoice_id);
            $this->db->where('status', 1);
            $this->db->where('id !=', $payment_id);
            $other_payments = $this->db->get()->row();
            
            $other_total_paid = floatval($other_payments->current_total_paid);
            $invoice_total = floatval($invoice_data->total_amount);
            
            // Check if new total would exceed invoice total
            $new_total = $other_total_paid + $payment_amount;
            if ($new_total > $invoice_total) {
                $max_allowed = $invoice_total - $other_total_paid;
                throw new Exception('Payment amount exceeds remaining balance! Maximum allowed: Rs. ' . 
                    number_format($max_allowed, 2));
            }
            
            // Prepare update data
            $update_data = array(
                'payment_amount' => $payment_amount,
                'payment_method' => $data['payment_method'],
                'payment_date' => $data['payment_date'],
                'paid_by' => $data['paid_by'],
                'remarks' => $data['remarks'],
                'updated_at' => $currentDateTime
            );
            
            // Add payment method specific fields
            switch ($data['payment_method']) {
                case 'Bank Transfer':
                    $update_data['bank_name'] = $data['bank_name'] ?? '-';
                    $update_data['account_no'] = $data['account_no'] ?? '-';
                    $update_data['reference_no'] = $data['reference_no'] ?? '-';
                    $update_data['cheque_no'] = '-';
                    $update_data['cheque_date'] = NULL;
                    $update_data['card_holder'] = '-';
                    $update_data['digital_wallet_type'] = '-';
                    break;
                    
                case 'Cheque':
                    $update_data['cheque_no'] = $data['cheque_no'] ?? '-';
                    $update_data['bank_name'] = $data['bank_name'] ?? '-';
                    $update_data['cheque_date'] = $data['cheque_date'] ?? NULL;
                    $update_data['account_no'] = '-';
                    $update_data['reference_no'] = '-';
                    $update_data['card_holder'] = '-';
                    $update_data['digital_wallet_type'] = '-';
                    break;
                    
                case 'Credit Card':
                case 'Debit Card':
                    $update_data['card_holder'] = $data['card_holder'] ?? '-';
                    $update_data['reference_no'] = $data['reference_no'] ?? '-';
                    $update_data['bank_name'] = '-';
                    $update_data['account_no'] = '-';
                    $update_data['cheque_no'] = '-';
                    $update_data['cheque_date'] = NULL;
                    $update_data['digital_wallet_type'] = '-';
                    break;
                    
                case 'Digital Wallet':
                    $update_data['digital_wallet_type'] = $data['wallet_name'] ?? '-';
                    $update_data['reference_no'] = $data['reference_no'] ?? '-';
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
                    $update_data['digital_wallet_type'] = '-';
                    break;
            }
            
            $this->db->where('id', $payment_id);
            $this->db->update('wood_invoices_payments', $update_data);
            
            // Recalculate invoice payment totals
            $this->db->select('COALESCE(SUM(payment_amount), 0) as total_paid');
            $this->db->from('wood_invoices_payments');
            $this->db->where('invoice_id', $invoice_id);
            $this->db->where('status', 1);
            $total_result = $this->db->get()->row();
            
            $total_paid = floatval($total_result->total_paid);
            $remaining_balance = $invoice_total - $total_paid;
            
            // Update payment status
            $payment_status = 'unpaid';
            if ($total_paid >= $invoice_total) {
                $payment_status = 'paid';
            } elseif ($total_paid > 0) {
                $payment_status = 'partial';
            }
            
            $this->db->where('id', $invoice_id);
            $this->db->update('invoices', array(
                'total_paid' => $total_paid,
                'remaining_balance' => $remaining_balance,
                'payment_status' => $payment_status
            ));
            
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
    
    /**
     * Delete payment - UPDATED
     */
    public function delete_payment($payment_id) {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            
            // Get payment details before deletion
            $this->db->select('invoice_id, payment_amount');
            $this->db->from('wood_invoices_payments');
            $this->db->where('id', $payment_id);
            $payment = $this->db->get()->row();
            
            if (!$payment) {
                throw new Exception('Payment not found!');
            }
            
            // Mark payment as deleted
            $this->db->where('id', $payment_id);
            $this->db->update('wood_invoices_payments', array(
                'status' => 0,
                'updated_at' => $currentDateTime
            ));
            
            // Recalculate invoice payment totals
            $this->db->select('total_amount');
            $this->db->from('invoices');
            $this->db->where('id', $payment->invoice_id);
            $invoice_data = $this->db->get()->row();
            
            $this->db->select('COALESCE(SUM(payment_amount), 0) as total_paid');
            $this->db->from('wood_invoices_payments');
            $this->db->where('invoice_id', $payment->invoice_id);
            $this->db->where('status', 1);
            $total_result = $this->db->get()->row();
            
            $total_paid = floatval($total_result->total_paid);
            $invoice_total = floatval($invoice_data->total_amount);
            $remaining_balance = $invoice_total - $total_paid;
            
            // Update payment status
            $payment_status = 'unpaid';
            if ($total_paid >= $invoice_total) {
                $payment_status = 'paid';
            } elseif ($total_paid > 0) {
                $payment_status = 'partial';
            }
            
            $this->db->where('id', $payment->invoice_id);
            $this->db->update('invoices', array(
                'total_paid' => $total_paid,
                'remaining_balance' => $remaining_balance,
                'payment_status' => $payment_status
            ));
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed!');
            }
            
            return true;
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            error_log('Payment Delete Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get payment history for an invoice
     */
    public function get_payment_history($invoice_id, $limit = null, $offset = null) {
        $this->db->select('*');
        $this->db->from('wood_invoices_payments');
        $this->db->where('invoice_id', $invoice_id);
        $this->db->where('status', 1);
        $this->db->order_by('payment_date DESC, created_at DESC');
        
        if ($limit !== null) {
            $this->db->limit($limit, $offset);
        }
        
        return $this->db->get();
    }
    
    /**
     * Count payment history records
     */
    public function count_payment_history($invoice_id) {
        $this->db->select('COUNT(*) as total');
        $this->db->from('wood_invoices_payments');
        $this->db->where('invoice_id', $invoice_id);
        $this->db->where('status', 1);
        $query = $this->db->get();
        return $query->row()->total;
    }
    
    /**
     * Get payment by ID
     */
    public function get_payment_by_id($payment_id) {
        $this->db->select('
            wp.*,
            i.invoice_no,
            i.customer_name
        ');
        $this->db->from('wood_invoices_payments wp');
        $this->db->join('invoices i', 'i.id = wp.invoice_id', 'left');
        $this->db->where('wp.id', $payment_id);
        $this->db->where('wp.status', 1);
        return $this->db->get()->row();
    }
    
    public function update_invoice($invoice_id, $header, $items) {
        $this->db->trans_start();

        $this->db->update('invoices', [
            'invoice_no'     => $header['invoice_no'], 
            'customer_name'  => $header['customer_name'],
            'contact_number' => $header['contact_number'],
            'address'        => $header['address'],
            'invoice_date'   => !empty($header['invoice_date']) ? $header['invoice_date'] : date('Y-m-d H:i:s')
        ], ['id' => $invoice_id]);

        // Remove old items before adding new ones
        $this->db->delete('invoice_items', ['invoice_id' => $invoice_id]);

        // Insert updated items
        foreach ($items as $it) {
            $this->db->insert('invoice_items', [
                'invoice_id'    => $invoice_id,
                'wood_type'     => $it['wood_type'] ?? '',
                'log_id'        => $it['log_id'] ?? null,
                'circumference' => (float)($it['circumference'] ?? 0),
                'length_ft'     => (float)($it['length_ft'] ?? 0),
                'rate'          => (float)($it['rate'] ?? 0)
            ]);
        }

        // Recalculate totals
        $sum = $this->db
            ->select('SUM(cubic_feet) AS total_cubic_feet, SUM(amount) AS total_amount', FALSE)
            ->from('invoice_items')
            ->where('invoice_id', $invoice_id)
            ->get()->row_array();

        $this->db->update('invoices', [
            'total_cubic_feet' => $sum['total_cubic_feet'] ?: 0,
            'total_amount'     => $sum['total_amount'] ?: 0
        ], ['id' => $invoice_id]);

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    /**
     * Get invoice header + items
     */
    public function get_invoice($invoice_id) {
        $header = $this->db->get_where('invoices', ['id' => $invoice_id])->row_array();
        if (!$header) return null;

        // ✅ backward compatibility
        if (!empty($header['invoice_date'])) {
            $header['date_time'] = $header['invoice_date'];
        }

        $items = $this->db
            ->order_by('id', 'DESC')
            ->get_where('invoice_items', ['invoice_id' => $invoice_id])
            ->result_array();

        return ['invoice' => $header, 'items' => $items];
    }

    /**
     * Delete invoice (cascade deletes items)
     */
    public function delete_invoice($invoice_id){
        return $this->db->update('invoices', ['delete_status' => 1], ['id' => $invoice_id]);
    }

    public function get_last_invoice_no() {
        $this->db->select('invoice_no');
        $this->db->where('delete_status', 0); 
        $this->db->order_by('CAST(invoice_no AS UNSIGNED)', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get('invoices');
        return $query->row('invoice_no');
    }

    /**
     * Check if an invoice number already exists
     */
    public function is_invoice_no_exists($invoice_no, $exclude_id = null)
    {
        if (empty($invoice_no)) return false;

        $this->db->where('invoice_no', $invoice_no);
        if (!empty($exclude_id)) {
            $this->db->where('id !=', $exclude_id);
        }

        $this->db->where('delete_status', 0);
        return $this->db->count_all_results('invoices') > 0;
    }
}
?>
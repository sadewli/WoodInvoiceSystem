<?php
class Invoicegrninfo extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    public function Getsuppliers(){
        $this->db->select('*');
        $this->db->from('tbl_supplier');
        $this->db->where('status', 1);
        $this->db->order_by('supplier_name', 'ASC');
        return $this->db->get();
    }
    
    public function Getactvegrnlist(){
        $this->db->select('gm.idtbl_grn_master, gm.grn_number, gm.grn_date, s.supplier_name');
        $this->db->from('tbl_grn_master gm');
        $this->db->join('tbl_supplier s', 's.idtbl_supplier = gm.supplier_id');
        $this->db->where('gm.status', 1);
        $this->db->where('gm.delete_status', 0);
        $this->db->order_by('gm.grn_date', 'DESC');
        return $this->db->get();
    }
    
    public function Getgrnitems($grnId){
        $this->db->select('gi.*, wt.wood_type_name');
        $this->db->from('tbl_grn_items gi');
        $this->db->join('tbl_wood_type wt', 'wt.idtbl_wood_type = gi.wood_type_id');
        $this->db->where('gi.grn_master_id', $grnId);
        $this->db->where('gi.delete_status', 0);
        
        $query = $this->db->get();
        
        if($query->num_rows() > 0){
            return array(
                'status' => 'success',
                'data' => $query->result_array()
            );
        } else {
            return array(
                'status' => 'error',
                'message' => 'No items found for this GRN'
            );
        }
    }
    
    public function Generateinvoicenumber(){
        $year = date('Y');
        $month = date('m');
        
        $this->db->select('invoice_number');
        $this->db->from('tbl_invoice_master');
        $this->db->like('invoice_number', 'INV-' . $year . $month, 'after');
        $this->db->order_by('idtbl_invoice_master', 'DESC');
        $this->db->limit(1);
        
        $result = $this->db->get();
        
        if($result->num_rows() > 0){
            $lastNumber = $result->row()->invoice_number;
            $lastSeq = intval(substr($lastNumber, -3));
            $newSeq = str_pad($lastSeq + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newSeq = '001';
        }
        
        $invoiceNumber = 'INV-' . $year . $month . $newSeq;
        
        echo json_encode(array('invoice_number' => $invoiceNumber));
    }
    
    public function Saveinvoicegrn() {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            
            $invoice_number = $this->input->post('invoice_number', TRUE);
            $invoice_date = $this->input->post('invoice_date', TRUE);
            $grn_master_id = $this->input->post('grn_master_id', TRUE);
            $supplier_id = $this->input->post('supplier_id', TRUE);
            $total_amount = $this->input->post('total_amount', TRUE);
            $tax_amount = $this->input->post('tax_amount', TRUE);
            $grand_total = $this->input->post('grand_total', TRUE);
            $payment_status = $this->input->post('payment_status', TRUE);
            
            if (empty($invoice_number) || empty($invoice_date) || empty($grn_master_id) || empty($supplier_id)) {
                throw new Exception('Required fields are missing! Invoice Number, Date, GRN and Supplier are required.');
            }
            
            $grn_item_ids = $this->input->post('grn_item_id');
            $wood_type_ids = $this->input->post('wood_type_id');
            $quantities = $this->input->post('quantity');
            $rates = $this->input->post('rate');
            $amounts = $this->input->post('amount');
            
            if (empty($grn_item_ids) || !is_array($grn_item_ids) || count($grn_item_ids) === 0) {
                throw new Exception('No invoice items provided! Please add at least one item.');
            }
            
            $invoice_master_data = array(
                'invoice_number' => $invoice_number,
                'invoice_date' => $invoice_date,
                'grn_master_id' => intval($grn_master_id),
                'supplier_id' => intval($supplier_id),
                'total_amount' => floatval($total_amount),
                'tax_amount' => floatval($tax_amount),
                'grand_total' => floatval($grand_total),
                'payment_status' => $payment_status,
                'status' => 1,
                'insertdatetime' => $currentDateTime,
                'updatedatetime' => $currentDateTime
            );
            
            $this->db->insert('tbl_invoice_master', $invoice_master_data);
            
            if ($this->db->affected_rows() === 0) {
                throw new Exception('Failed to create invoice master record!');
            }
            
            $invoice_master_id = $this->db->insert_id();
            
            if (!$invoice_master_id) {
                throw new Exception('Failed to get invoice master ID!');
            }
            
            $invoice_items_batch = array();
            
            foreach ($grn_item_ids as $index => $grn_item_id) {
                if (empty($grn_item_id) || empty($quantities[$index])) {
                    continue;
                }
                
                $invoice_items_batch[] = array(
                    'invoice_id' => $invoice_master_id,
                    'grn_item_id' => intval($grn_item_id),
                    'wood_type_id' => intval($wood_type_ids[$index]),
                    'quantity' => intval($quantities[$index]),
                    'rate' => floatval($rates[$index]),
                    'amount' => floatval($amounts[$index]),
                    'insertdatetime' => $currentDateTime
                );
            }
            
            if (empty($invoice_items_batch)) {
                throw new Exception('No valid invoice items to insert!');
            }
            
            $this->db->insert_batch('tbl_invoice_items', $invoice_items_batch);
            
            if ($this->db->affected_rows() !== count($invoice_items_batch)) {
                throw new Exception('Failed to insert all invoice items! Expected: ' . count($invoice_items_batch) . ', Inserted: ' . $this->db->affected_rows());
            }
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed!');
            }
            
            return array(
                'success' => true,
                'message' => 'Invoice saved successfully!',
                'invoice_id' => $invoice_master_id,
                'invoice_number' => $invoice_number,
                'items_count' => count($invoice_items_batch)
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            error_log('Invoice Save Error: ' . $e->getMessage());
            
            return array(
                'success' => false,
                'message' => 'Error saving invoice: ' . $e->getMessage()
            );
        }
    }
    
    public function Updateinvoicegrn() {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            $invoice_id = $this->input->post('invoice_id');
            
            $invoice_date = $this->input->post('invoice_date', TRUE);
            $grn_master_id = $this->input->post('grn_master_id', TRUE);
            $supplier_id = $this->input->post('supplier_id', TRUE);
            $total_amount = $this->input->post('total_amount', TRUE);
            $tax_amount = $this->input->post('tax_amount', TRUE);
            $grand_total = $this->input->post('grand_total', TRUE);
            $payment_status = $this->input->post('payment_status', TRUE);
            
            if (empty($invoice_id) || empty($invoice_date) || empty($grn_master_id) || empty($supplier_id)) {
                throw new Exception('Required fields are missing! Invoice ID, Date, GRN and Supplier are required.');
            }
            
            $grn_item_ids = $this->input->post('grn_item_id');
            $wood_type_ids = $this->input->post('wood_type_id');
            $quantities = $this->input->post('quantity');
            $rates = $this->input->post('rate');
            $amounts = $this->input->post('amount');
            
            if (empty($grn_item_ids) || !is_array($grn_item_ids) || count($grn_item_ids) === 0) {
                throw new Exception('No invoice items provided! Please add at least one item.');
            }
            
            $invoice_master_data = array(
                'invoice_date' => $invoice_date,
                'grn_master_id' => intval($grn_master_id),
                'supplier_id' => intval($supplier_id),
                'total_amount' => floatval($total_amount),
                'tax_amount' => floatval($tax_amount),
                'grand_total' => floatval($grand_total),
                'payment_status' => $payment_status,
                'updatedatetime' => $currentDateTime
            );
            
            $this->db->where('idtbl_invoice_master', $invoice_id);
            $this->db->update('tbl_invoice_master', $invoice_master_data);
            
            $this->db->where('invoice_id', $invoice_id);
            $this->db->delete('tbl_invoice_items');
            
            $invoice_items_batch = array();
            
            foreach ($grn_item_ids as $index => $grn_item_id) {
                if (empty($grn_item_id) || empty($quantities[$index])) {
                    continue;
                }
                
                $invoice_items_batch[] = array(
                    'invoice_id' => $invoice_id,
                    'grn_item_id' => intval($grn_item_id),
                    'wood_type_id' => intval($wood_type_ids[$index]),
                    'quantity' => intval($quantities[$index]),
                    'rate' => floatval($rates[$index]),
                    'amount' => floatval($amounts[$index]),
                    'insertdatetime' => $currentDateTime
                );
            }
            
            if (empty($invoice_items_batch)) {
                throw new Exception('No valid invoice items to insert!');
            }
            
            $this->db->insert_batch('tbl_invoice_items', $invoice_items_batch);
            
            if ($this->db->affected_rows() !== count($invoice_items_batch)) {
                throw new Exception('Failed to insert all invoice items! Expected: ' . count($invoice_items_batch) . ', Inserted: ' . $this->db->affected_rows());
            }
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed!');
            }
            
            return array(
                'success' => true,
                'message' => 'Invoice updated successfully!',
                'invoice_id' => $invoice_id,
                'items_count' => count($invoice_items_batch)
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            error_log('Invoice Update Error: ' . $e->getMessage());
            
            return array(
                'success' => false,
                'message' => 'Error updating invoice: ' . $e->getMessage()
            );
        }
    }
    
    // DataTables server-side processing functions
    public function Getinvoicegrnlist_datatable($start = 0, $length = 10, $search = null, $order = null) {
        $this->db->select('im.*, gm.grn_number, s.supplier_name, s.supplier_type');
        $this->db->from('tbl_invoice_master im');
        $this->db->join('tbl_grn_master gm', 'gm.idtbl_grn_master = im.grn_master_id');
        $this->db->join('tbl_supplier s', 's.idtbl_supplier = im.supplier_id');
        $this->db->where('im.status', 1);
        
        // Search condition
        if (!empty($search['value'])) {
            $search_value = $this->db->escape_like_str($search['value']);
            $this->db->group_start();
            $this->db->like('im.invoice_number', $search_value);
            $this->db->or_like('gm.grn_number', $search_value);
            $this->db->or_like('s.supplier_name', $search_value);
            $this->db->or_like('im.total_amount', $search_value);
            $this->db->or_like('im.grand_total', $search_value);
            $this->db->or_like('im.payment_status', $search_value);
            $this->db->group_end();
        }
        
        // Order condition
        if (!empty($order)) {
            $order_column = $order[0]['column'];
            $order_dir = $order[0]['dir'];
            
            $columns = array(
                0 => 'im.invoice_number',
                1 => 'im.invoice_date',
                2 => 's.supplier_name',
                3 => 'gm.grn_number',
                4 => 'im.total_amount',
                5 => 'im.tax_amount',
                6 => 'im.grand_total',
                7 => 'im.payment_status',
                8 => 'im.insertdatetime'
            );
            
            if (isset($columns[$order_column])) {
                $this->db->order_by($columns[$order_column], $order_dir);
            } else {
                $this->db->order_by('im.idtbl_invoice_master', 'DESC');
            }
        } else {
            $this->db->order_by('im.idtbl_invoice_master', 'DESC');
        }
        
        // Limit condition
        if ($length != -1) {
            $this->db->limit($length, $start);
        }
        
        $query = $this->db->get();
        return $query->result();
    }
    
    public function CountAllinvoicegrn() {
        $this->db->from('tbl_invoice_master');
        $this->db->where('status', 1);
        return $this->db->count_all_results();
    }
    
    public function CountFilteredinvoicegrn($search = null) {
        $this->db->select('COUNT(*) as count');
        $this->db->from('tbl_invoice_master im');
        $this->db->join('tbl_grn_master gm', 'gm.idtbl_grn_master = im.grn_master_id');
        $this->db->join('tbl_supplier s', 's.idtbl_supplier = im.supplier_id');
        $this->db->where('im.status', 1);
        
        if (!empty($search['value'])) {
            $search_value = $this->db->escape_like_str($search['value']);
            $this->db->group_start();
            $this->db->like('im.invoice_number', $search_value);
            $this->db->or_like('gm.grn_number', $search_value);
            $this->db->or_like('s.supplier_name', $search_value);
            $this->db->or_like('im.total_amount', $search_value);
            $this->db->or_like('im.grand_total', $search_value);
            $this->db->or_like('im.payment_status', $search_value);
            $this->db->group_end();
        }
        
        $query = $this->db->get();
        return $query->row()->count;
    }
    
    public function Getinvoicefordisplay($invoiceID){
        $this->db->select('im.*, gm.grn_number, gm.grn_date, s.supplier_name, s.supplier_type, s.contact_person, s.phone, s.address');
        $this->db->from('tbl_invoice_master im');
        $this->db->join('tbl_grn_master gm', 'gm.idtbl_grn_master = im.grn_master_id');
        $this->db->join('tbl_supplier s', 's.idtbl_supplier = im.supplier_id');
        $this->db->where('im.idtbl_invoice_master', $invoiceID);
        
        $query = $this->db->get();
        return $query->row();
    }
    
    public function Getinvoiceitems($invoiceID){
        $this->db->select('ii.*, gi.piece_size, gi.width, gi.height, gi.length, gi.quantity as grn_quantity, gi.cft_per_unit, gi.total_cft, wt.wood_type_name');
        $this->db->from('tbl_invoice_items ii');
        $this->db->join('tbl_grn_items gi', 'gi.idtbl_grn_items = ii.grn_item_id');
        $this->db->join('tbl_wood_type wt', 'wt.idtbl_wood_type = ii.wood_type_id');
        $this->db->where('ii.invoice_id', $invoiceID);
        
        return $this->db->get();
    }
    
    public function Updateinvoicegrnstatus($invoiceId, $status) {
        $this->db->trans_start();
        
        $data = array(
            'status' => $status,
            'updatedatetime' => date('Y-m-d H:i:s')
        );
        
        $this->db->where('idtbl_invoice_master', $invoiceId);
        $update_result = $this->db->update('tbl_invoice_master', $data);
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE || !$update_result) {
            return array(
                'success' => false,
                'message' => 'Error updating invoice status!'
            );
        } else {
            return array(
                'success' => true,
                'message' => 'Invoice status updated successfully!'
            );
        }
    }
    
    public function Deleteinvoicegrn($invoiceId) {
        $this->db->trans_start();
        
        $data = array(
            'status' => 0,
            'updatedatetime' => date('Y-m-d H:i:s')
        );
        
        $this->db->where('idtbl_invoice_master', $invoiceId);
        $update_result = $this->db->update('tbl_invoice_master', $data);
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE || !$update_result) {
            return array(
                'success' => false,
                'message' => 'Error deleting invoice!'
            );
        } else {
            return array(
                'success' => true,
                'message' => 'Invoice deleted successfully!'
            );
        }
    }
}
?>
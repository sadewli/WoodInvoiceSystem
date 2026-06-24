<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Quotationinfo extends CI_Model {
    
    public function __construct() {
        parent::__construct();
    }


    public function get_quotation_for_print($quotation_id) {
    try {
        // Get quotation basic info
        $this->db->select('q.*, cm.customer_name, cm.contact_person, cm.phone, cm.address, cm.customer_code');
        $this->db->from('tbl_quotation q');
        $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = q.customer_id');
        $this->db->where('q.idtbl_quotation', $quotation_id);
        $master_query = $this->db->get();
        
        if ($master_query->num_rows() == 0) {
            throw new Exception('Quotation not found');
        }
        
        $quotation = $master_query->row_array();
        
        // Get items
        $this->db->select('qi.*, cdl.location_name as delivery_location');
        $this->db->from('tbl_quotation_items qi');
        $this->db->join('tbl_customer_delivery_locations cdl', 'cdl.id = qi.delivery_location_id', 'left');
        $this->db->where('qi.quotation_id', $quotation_id);
        $items_query = $this->db->get();
        
        $items = $items_query->result_array();
        
        return array(
            'success' => true,
            'quotation' => $quotation,
            'items' => $items
        );
        
    } catch (Exception $e) {
        return array('success' => false, 'message' => $e->getMessage());
    }
}
  
  
    public function get_inquiry_with_items($inquiry_id) {
        $this->db->trans_begin();
        
        try {
            $this->db->select('ci.*, cm.customer_name');
            $this->db->from('tbl_customer_inquiry_master ci');
            $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = ci.customer_id');
            $this->db->where('ci.idtbl_customer_inquiry', $inquiry_id);
            $this->db->where('ci.status', 2);
            $inquiry_query = $this->db->get();
            
            if ($inquiry_query->num_rows() == 0) {
                throw new Exception('Inquiry not found or not approved');
            }
            
            $inquiry = $inquiry_query->row_array();
            
            $this->db->select('cii.*, pt.pallet_name, pt.length, pt.width, cdl.location_name');
            $this->db->from('tbl_customer_inquiry_items cii');
            $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = cii.pallet_type_id', 'left');
            $this->db->join('tbl_customer_delivery_locations cdl', 'cdl.id = cii.delivery_location_id', 'left');
            $this->db->where('cii.inquiry_id', $inquiry_id);
            $this->db->where('cii.status', 1);
            $items_query = $this->db->get();
            
            $items = $items_query->result_array();
            
            $result = array(
                'success' => true,
                'inquiry' => array(
                    'id' => $inquiry['idtbl_customer_inquiry'],
                    'inquiry_no' => $inquiry['inquiry_no'],
                    'inquiry_date' => date('Y-m-d', strtotime($inquiry['inquiry_date'])),
                    'customer_id' => $inquiry['customer_id'],
                    'customer_name' => $inquiry['customer_name']
                ),
                'items' => $items
            );
            
            $this->db->trans_commit();
            return $result;
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => $e->getMessage()
            );
        }
    }
    
    public function save_quotation() {
        $this->db->trans_begin();
        
        try {
            $post_data = $this->input->post();
            
            if (empty($post_data['customer_id']) || empty($post_data['inquiry_id']) || empty($post_data['items'])) {
                throw new Exception('Required data is missing');
            }
            
            $insertdatetime = date('Y-m-d H:i:s');
            
            // Generate quotation number
            $this->db->select('MAX(idtbl_quotation) as max_id');
            $max_id_query = $this->db->get('tbl_quotation');
            $max_id = 1;
            if ($max_id_query->num_rows() > 0 && $max_id_query->row()->max_id) {
                $max_id = $max_id_query->row()->max_id + 1;
            }
            $quotation_no = 'QUO' . date('Ym') . str_pad($max_id, 4, '0', STR_PAD_LEFT);
            
            $quotation_data = array(
                'quotation_no' => $quotation_no,
                'quotation_date' => $post_data['quotation_date'],
                'inquiry_id' => $post_data['inquiry_id'],
                'customer_id' => $post_data['customer_id'],
                'valid_until' => $post_data['valid_until'],
                'subtotal' => $post_data['subtotal'],
                'discount' => $post_data['discount'] ?: 0,
                'tax' => $post_data['tax'] ?: 0,
                'total_amount' => $post_data['total_amount'],
                'notes' => $post_data['notes'] ?: '',
                'status' => 1,
                'created_by' => $this->session->userdata('user_id') ?? 1,
                'insertdatetime' => $insertdatetime
            );
            
            $this->db->insert('tbl_quotation', $quotation_data);
            $quotation_id = $this->db->insert_id();
            
            if (!$quotation_id) {
                throw new Exception('Failed to insert quotation master.');
            }
            
            $items = json_decode($post_data['items'], true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception('Invalid JSON format for items.');
            }
            
            foreach ($items as $item) {
                $item_data = array(
                    'quotation_id' => $quotation_id,
                    'pallet_type_id' => $item['pallet_type_id'],
                    'pallet_name' => $item['pallet_name'] ?? 'Unknown Pallet',
                    'length' => $item['length'] ?? 0,
                    'width' => $item['width'] ?? 0,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['total_price'],
                    'delivery_location_id' => $item['delivery_location_id'] ?? null,
                    'insertdatetime' => $insertdatetime
                );
                
                $this->db->insert('tbl_quotation_items', $item_data);
            }
            
            // Update inquiry status to Quoted (8)
            $this->load->model('Customerinquiryinfo');
            $this->Customerinquiryinfo->update_inquiry_to_quoted($post_data['inquiry_id']);
            
            $this->db->trans_commit();
            
            return array(
                'success' => true,
                'message' => 'Quotation saved successfully!',
                'quotation_id' => $quotation_id,
                'quotation_no' => $quotation_no
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error saving quotation: ' . $e->getMessage()
            );
        }
    }
    
    public function get_quotation_details($quotation_id) {
        $this->db->trans_begin();
        
        try {
            $this->db->select('q.*, cm.customer_name');
            $this->db->from('tbl_quotation q');
            $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = q.customer_id');
            $this->db->where('q.idtbl_quotation', $quotation_id);
            $master_query = $this->db->get();
            
            if ($master_query->num_rows() == 0) {
                throw new Exception('Quotation not found');
            }
            
            $quotation = $master_query->row_array();
            
            $this->db->select('qi.*, cdl.location_name as delivery_location');
            $this->db->from('tbl_quotation_items qi');
            $this->db->join('tbl_customer_delivery_locations cdl', 'cdl.id = qi.delivery_location_id', 'left');
            $this->db->where('qi.quotation_id', $quotation_id);
            $items_query = $this->db->get();
            
            $items = $items_query->result_array();
            
            $result = array(
                'success' => true,
                'quotation' => $quotation,
                'items' => $items
            );
            
            $this->db->trans_commit();
            return $result;
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error loading quotation'
            );
        }
    }
    
    public function delete_quotation($quotation_id) {
        $this->db->trans_begin();
        
        try {
            $this->db->select('status, inquiry_id');
            $this->db->where('idtbl_quotation', $quotation_id);
            $query = $this->db->get('tbl_quotation');
            
            if ($query->num_rows() == 0) {
                throw new Exception('Quotation not found');
            }
            
            $quotation = $query->row();
            
            if ($quotation->status != 1) {
                throw new Exception('Only draft quotations can be deleted');
            }
            
            $this->db->where('idtbl_quotation', $quotation_id);
            $this->db->update('tbl_quotation', array(
                'status' => 3,
                'updatedatetime' => date('Y-m-d H:i:s')
            ));
            
            if ($quotation->inquiry_id) {
                $this->db->where('idtbl_customer_inquiry', $quotation->inquiry_id);
                $this->db->update('tbl_customer_inquiry_master', array(
                    'status' => 2,
                    'updatedatetime' => date('Y-m-d H:i:s')
                ));
            }
            
            $this->db->trans_commit();
            
            return array(
                'success' => true,
                'message' => 'Quotation deleted successfully'
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error deleting quotation: ' . $e->getMessage()
            );
        }
    }
    
    // === IMPORTANT: THIS IS WHERE PO CREATION HAPPENS ===
    public function update_quotation_status($quotation_id, $status) {
        $this->db->trans_begin();
        
        try {
            // Get quotation details
            $this->db->select('*');
            $this->db->from('tbl_quotation');
            $this->db->where('idtbl_quotation', $quotation_id);
            $quotation_query = $this->db->get();
            
            if ($quotation_query->num_rows() == 0) {
                throw new Exception('Quotation not found');
            }
            
            $quotation = $quotation_query->row_array();
            
            // Check if already confirmed
            if ($quotation['status'] == 2 && $status == 2) {
                throw new Exception('Quotation is already confirmed');
            }
            
            // Update quotation status
            $this->db->where('idtbl_quotation', $quotation_id);
            $this->db->update('tbl_quotation', array(
                'status' => $status,
                'updatedatetime' => date('Y-m-d H:i:s')
            ));
            
            // === ONLY CREATE PO IF STATUS = 2 (Confirmed) ===
            if ($status == 2) {
                $po_id = $this->create_purchase_order($quotation);
                
                // Update inquiry status to Processing (3)
                if ($quotation['inquiry_id']) {
                    $this->db->where('idtbl_customer_inquiry', $quotation['inquiry_id']);
                    $this->db->update('tbl_customer_inquiry_master', array(
                        'status' => 3,
                        'updatedatetime' => date('Y-m-d H:i:s')
                    ));
                }
                
                // Get PO number for success message
                $this->db->select('po_no');
                $this->db->from('tbl_po_order');
                $this->db->where('idtbl_po_order', $po_id);
                $po_query = $this->db->get();
                $po_no = $po_query->row()->po_no ?? '';
                
                $this->db->trans_commit();
                
                return array(
                    'success' => true,
                    'message' => 'Quotation confirmed! Purchase Order ' . $po_no . ' created.',
                    'po_id' => $po_id,
                    'po_no' => $po_no
                );
            }
            
            $this->db->trans_commit();
            return array('success' => true, 'message' => 'Quotation status updated');
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            );
        }
    }
    
    // === SIMPLE PO CREATION - SAVES ONLY TO PO TABLES ===
    private function create_purchase_order($quotation) {
        $insertdatetime = date('Y-m-d H:i:s');
        
        // Generate PO number
        $this->db->select('MAX(idtbl_po_order) as max_id');
        $max_id_query = $this->db->get('tbl_po_order');
        $max_id = 1;
        if ($max_id_query->num_rows() > 0 && $max_id_query->row()->max_id) {
            $max_id = $max_id_query->row()->max_id + 1;
        }
        $po_no = 'PO' . date('Ym') . str_pad($max_id, 4, '0', STR_PAD_LEFT);
        
        // Create PO master record
        $po_data = array(
            'po_no' => $po_no,
            'po_date' => date('Y-m-d'),
            'quotation_id' => $quotation['idtbl_quotation'],
            'customer_id' => $quotation['customer_id'],
            'inquiry_id' => $quotation['inquiry_id'],
            'total_amount' => $quotation['total_amount'],
            'status' => 1, // Active
            'created_by' => $this->session->userdata('user_id') ?? 1,
            'insertdatetime' => $insertdatetime
        );
        
        $this->db->insert('tbl_po_order', $po_data);
        $po_id = $this->db->insert_id();
        
        if (!$po_id) {
            throw new Exception('Failed to create purchase order');
        }
        
        // Get quotation items
        $this->db->select('*');
        $this->db->from('tbl_quotation_items');
        $this->db->where('quotation_id', $quotation['idtbl_quotation']);
        $items_query = $this->db->get();
        $items = $items_query->result_array();
        
        // Copy items to PO items
        foreach ($items as $item) {
            $po_item_data = array(
                'po_order_id' => $po_id,
                'pallet_type_id' => $item['pallet_type_id'],
                'pallet_name' => $item['pallet_name'],
                'length' => $item['length'],
                'width' => $item['width'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total_price' => $item['total_price'],
                'delivery_location_id' => $item['delivery_location_id'],
                'insertdatetime' => $insertdatetime
            );
            
            $this->db->insert('tbl_po_order_items', $po_item_data);
        }
        
        return $po_id;
    }
    
    public function update_quotation() {
        $this->db->trans_begin();
        
        try {
            $post_data = $this->input->post();
            
            if (empty($post_data['quotation_id'])) {
                throw new Exception('Quotation ID is required');
            }
            
            // Check if quotation can be edited
            $this->db->select('status');
            $this->db->where('idtbl_quotation', $post_data['quotation_id']);
            $status_query = $this->db->get('tbl_quotation');
            if ($status_query->num_rows() > 0 && $status_query->row()->status != 1) {
                throw new Exception('Only draft quotations can be edited');
            }
            
            $quotation_data = array(
                'quotation_date' => $post_data['quotation_date'],
                'valid_until' => $post_data['valid_until'],
                'subtotal' => $post_data['subtotal'],
                'discount' => $post_data['discount'] ?: 0,
                'tax' => $post_data['tax'] ?: 0,
                'total_amount' => $post_data['total_amount'],
                'notes' => $post_data['notes'] ?: '',
                'updatedatetime' => date('Y-m-d H:i:s')
            );
            
            $this->db->where('idtbl_quotation', $post_data['quotation_id']);
            $this->db->update('tbl_quotation', $quotation_data);
            
            // Delete existing items and insert new ones
            $this->db->where('quotation_id', $post_data['quotation_id']);
            $this->db->delete('tbl_quotation_items');
            
            $items = json_decode($post_data['items'], true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception('Invalid JSON format for items.');
            }
            
            foreach ($items as $item) {
                $item_data = array(
                    'quotation_id' => $post_data['quotation_id'],
                    'pallet_type_id' => $item['pallet_type_id'],
                    'pallet_name' => $item['pallet_name'] ?? 'Unknown Pallet',
                    'length' => $item['length'] ?? 0,
                    'width' => $item['width'] ?? 0,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['total_price'],
                    'delivery_location_id' => $item['delivery_location_id'] ?? null,
                    'insertdatetime' => date('Y-m-d H:i:s')
                );
                
                $this->db->insert('tbl_quotation_items', $item_data);
            }
            
            $this->db->trans_commit();
            return array('success' => true, 'message' => 'Quotation updated successfully');
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error updating quotation: ' . $e->getMessage()
            );
        }
    }
}
?>
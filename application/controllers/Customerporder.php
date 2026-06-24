<?php
defined('BASEPATH') or exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Customerporder extends CI_Controller
{
    // Status Constants
    const STATUS_ACTIVE = 1;
    const STATUS_INACTIVE = 2;
    const STATUS_PROCESSING = 3;
    const STATUS_DISPATCHED = 4;
    const STATUS_COMPLETED = 5;
    const STATUS_CANCELLED = 6;
    const STATUS_DELETED = 7;
    
    // PO Order Status Constants
    const PO_ACTIVE = 1;
    const PO_COMPLETED = 2;
    const PO_CANCELLED = 3;
    const PO_DELETED = 4;
    const PO_COMPLETED_FINAL = 5; // When delivery order is confirmed
    
    // Confirmation Status
    const CONFIRMATION_PENDING = 0;
    const CONFIRMATION_CONFIRMED = 1;
    
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Customerporderinfo');
        $this->load->model('Commeninfo');
        $this->load->model('Customerinfo');
        $this->load->model('Palletinfo');
        
        // Check if user is logged in
        if (!$this->session->userdata('userid')) {
            redirect('login');
        }
    }

    /**
 * Get items by date range for filtering
 */
public function getItemsByDateRange()
{
    $from_date = $this->input->post('from_date');
    $to_date = $this->input->post('to_date');
    $status = $this->input->post('status');
    
    if (!$from_date || !$to_date) {
        echo json_encode(['status' => false, 'message' => 'Date range is required']);
        return;
    }
    
    try {
        $this->db->select('
            p.idtbl_delivery_porder as order_id,
            p.podate as order_date,
            p.status as order_status,
            p.total_qty,
            cm.customer_name,
            pd.idtbl_delivery_porder_detail as item_id,
            pd.item_date,
            pd.quantity,
            pd.delivery_location_name,
            pt.pallet_name,
            pt.length,
            pt.width,
            CONCAT(pt.length, "×", pt.width) as size,
            cdl.location_name
        ');
        $this->db->from('tbl_delivery_porder p');
        $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = p.tbl_customer_idtbl_customer');
        $this->db->join('tbl_delivery_porder_detail pd', 'pd.tbl_delivery_porder_idtbl_delivery_porder = p.idtbl_delivery_porder');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = pd.pallet_type_id');
        $this->db->join('tbl_customer_delivery_locations cdl', 'cdl.id = pd.delivery_location_id', 'left');
        
        // Date range condition (based on item_date)
        $this->db->where('pd.item_date >=', $from_date);
        $this->db->where('pd.item_date <=', $to_date);
        
        // Status filter
        if ($status && $status != '') {
            $this->db->where('p.status', $status);
        }
        
        // Exclude deleted orders and items
        $this->db->where('p.status !=', 7); // Not deleted
        $this->db->where('p.status !=', 6); // Not cancelled
        $this->db->where('pd.status', 1); // Active items only
        
        $this->db->order_by('p.podate', 'DESC');
        $this->db->order_by('p.idtbl_delivery_porder', 'DESC');
        $this->db->order_by('pd.item_date', 'ASC');
        
        $query = $this->db->get();
        $items = $query->result_array();
        
        if ($items) {
            // Format the data
            $formatted_items = [];
            foreach ($items as $item) {
                $formatted_items[] = [
                    'order_id' => $item['order_id'],
                    'order_number' => 'DO-' . str_pad($item['order_id'], 5, '0', STR_PAD_LEFT),
                    'order_date' => $item['order_date'],
                    'order_status' => $item['order_status'],
                    'customer_name' => $item['customer_name'],
                    'item_id' => $item['item_id'],
                    'item_date' => $item['item_date'],
                    'quantity' => $item['quantity'],
                    'delivery_location_name' => $item['delivery_location_name'] ?: $item['location_name'] ?: null,
                    'pallet_name' => $item['pallet_name'],
                    'size' => $item['size'],
                    'total_qty' => $item['total_qty']
                ];
            }
            
            echo json_encode([
                'status' => true,
                'items' => $formatted_items,
                'item_count' => count($formatted_items),
                'from_date' => $from_date,
                'to_date' => $to_date
            ]);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'No items found for the selected date range',
                'item_count' => 0
            ]);
        }
        
    } catch (Exception $e) {
        echo json_encode([
            'status' => false,
            'message' => 'Error fetching items: ' . $e->getMessage()
        ]);
    }
}

    /**
 * Get pallet types with quantities from PO order items
 */
public function getPalletTypesByInquiry()
{
    $inquiry_id = $this->input->post('inquiry_id');
    
    if (!$inquiry_id) {
        echo json_encode(['error' => 'No inquiry ID provided']);
        return;
    }
    
    // Debug: Log the inquiry ID
    error_log("DEBUG: Inquiry ID received: " . $inquiry_id);
    
    // Get PO order ID for this inquiry
    $this->db->select('idtbl_po_order');
    $this->db->from('tbl_po_order');
    $this->db->where('inquiry_id', $inquiry_id);
    $this->db->where('status !=', 4); // Not deleted
    $this->db->where('status !=', 3); // Not cancelled
    $po_order = $this->db->get()->row();
    
    error_log("DEBUG: PO Order query result: " . ($po_order ? 'Found' : 'Not found'));
    
    if (!$po_order) {
        // Try alternative: maybe inquiry_id IS the po_order_id itself
        error_log("DEBUG: Trying direct PO lookup for ID: " . $inquiry_id);
        
        $this->db->select('idtbl_po_order');
        $this->db->from('tbl_po_order');
        $this->db->where('idtbl_po_order', $inquiry_id);
        $this->db->where('status !=', 4); // Not deleted
        $this->db->where('status !=', 3); // Not cancelled
        $po_order = $this->db->get()->row();
        
        if (!$po_order) {
            echo json_encode(['error' => 'No PO order found for this inquiry']);
            return;
        }
    }
    
    $po_order_id = $po_order->idtbl_po_order;
    error_log("DEBUG: PO Order ID: " . $po_order_id);
    
    // Get ALL pallet types with quantities from PO order items (not grouped by location)
    $this->db->select('
        poi.idtbl_po_order_items,
        poi.pallet_type_id, 
        pt.pallet_name, 
        pt.length, 
        pt.width,
        poi.quantity as po_quantity,
        poi.delivery_location_id,
        cdl.location_name,
        cdl.address_line_01,
        CONCAT(pt.length, "×", pt.width) as size
    ');
    $this->db->from('tbl_po_order_items poi');
    $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = poi.pallet_type_id');
    $this->db->join('tbl_customer_delivery_locations cdl', 'cdl.id = poi.delivery_location_id', 'left');
    $this->db->where('poi.po_order_id', $po_order_id);
    $this->db->where('pt.status', 1); // Active pallet types
    $this->db->order_by('pt.pallet_name', 'ASC');
    
    // Debug the query
    $query = $this->db->get();
    error_log("DEBUG: PO Items query: " . $this->db->last_query());
    error_log("DEBUG: PO Items found: " . $query->num_rows());
    
    $po_items = $query->result();
    
    // If no items found, try a simpler query
    if (empty($po_items)) {
        error_log("DEBUG: Trying simpler query without joins");
        
        $this->db->select('*');
        $this->db->from('tbl_po_order_items');
        $this->db->where('po_order_id', $po_order_id);
        $simple_result = $this->db->get();
        
        error_log("DEBUG: Simple query result count: " . $simple_result->num_rows());
        
        if ($simple_result->num_rows() > 0) {
            foreach ($simple_result->result() as $row) {
                error_log("DEBUG: Item found - Pallet Type ID: " . $row->pallet_type_id . ", Quantity: " . $row->quantity);
            }
        }
    }
    
    echo json_encode([
        'po_items' => $po_items,
        'debug' => [
            'inquiry_id' => $inquiry_id,
            'po_order_id' => $po_order_id,
            'item_count' => count($po_items),
            'query' => $this->db->last_query()
        ]
    ]);
}
    /**
 * Get delivery order items for date editing with date status
 */
public function getOrderItemsForDateEdit()
{
    $order_id = $this->input->post('order_id');
    
    if (!$order_id) {
        echo json_encode(['status' => false, 'message' => 'Order ID is required']);
        return;
    }
    
    $this->db->select('
        pd.idtbl_delivery_porder_detail,
        pd.pallet_type_id,
        pd.quantity,
        pd.item_date,
        pd.notes,
        pd.delivery_location_id,
        pd.delivery_location_name,
        pd.date_status,
        pt.pallet_name,
        pt.length,
        pt.width,
        CONCAT(pt.length, "×", pt.width) as size,
        cdl.location_name as delivery_location_name_full,
        cdl.address_line_01,
        cdl.address_line_02,
        cdl.address_line_03,
        p.status as order_status,
        p.confirmedstatus
    ');
    $this->db->from('tbl_delivery_porder_detail pd');
    $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = pd.pallet_type_id', 'left');
    $this->db->join('tbl_customer_delivery_locations cdl', 'cdl.id = pd.delivery_location_id', 'left');
    $this->db->join('tbl_delivery_porder p', 'p.idtbl_delivery_porder = pd.tbl_delivery_porder_idtbl_delivery_porder', 'left');
    $this->db->where('pd.tbl_delivery_porder_idtbl_delivery_porder', $order_id);
    $this->db->where('pd.status', 1);
    $this->db->order_by('pd.idtbl_delivery_porder_detail', 'ASC');
    
    $items = $this->db->get()->result();
    
    if ($items) {
        echo json_encode([
            'status' => true,
            'order_id' => $order_id,
            'items' => $items,
            'item_count' => count($items)
        ]);
    } else {
        echo json_encode(['status' => false, 'message' => 'No items found for this order']);
    }
}

    /**
 * Update item dates with status tracking
 */
public function updateItemDates()
{
    $order_id = $this->input->post('order_id');
    $item_dates = $this->input->post('item_dates');
    
    if (!$order_id || !$item_dates) {
        echo json_encode(['status' => false, 'message' => 'Order ID and item dates are required']);
        return;
    }
    
    $this->db->trans_begin();
    $userID = $this->session->userdata('userid');
    $updatedatetime = date('Y-m-d H:i:s');
    
    try {
        // Verify order exists
        $this->db->select('status');
        $this->db->from('tbl_delivery_porder');
        $this->db->where('idtbl_delivery_porder', $order_id);
        $this->db->where('status !=', self::STATUS_DELETED);
        $order = $this->db->get()->row();
        
        if (!$order) {
            throw new Exception('Order not found');
        }
        
        $updated_count = 0;
        $changed_count = 0;
        
        // Update each item date
        foreach ($item_dates as $item_id => $item_data) {
            $item_id = intval($item_id);
            $new_date = $item_data['item_date'];
            
            if (!$new_date) {
                continue; // Skip if no date provided
            }
            
            // Validate date format (YYYY-MM-DD)
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $new_date)) {
                throw new Exception('Invalid date format for item ID: ' . $item_id . '. Use YYYY-MM-DD format.');
            }
            
            // Check if date is valid (not like 2023-13-45)
            $date_parts = explode('-', $new_date);
            if (count($date_parts) !== 3) {
                throw new Exception('Invalid date format for item ID: ' . $item_id);
            }
            
            $year = intval($date_parts[0]);
            $month = intval($date_parts[1]);
            $day = intval($date_parts[2]);
            
            // Basic date validation
            if (!checkdate($month, $day, $year)) {
                throw new Exception('Invalid date for item ID: ' . $item_id . ' - ' . $new_date);
            }
            
            // Get current item details
            $this->db->select('item_date, date_status');
            $this->db->from('tbl_delivery_porder_detail');
            $this->db->where('idtbl_delivery_porder_detail', $item_id);
            $this->db->where('tbl_delivery_porder_idtbl_delivery_porder', $order_id);
            $this->db->where('status', 1);
            $current_item = $this->db->get()->row();
            
            if (!$current_item) {
                continue; // Skip if item not found
            }
            
            $original_date = $current_item->item_date;
            $date_changed = false;
            
            // Check if date is actually changing
            if ($original_date && $original_date != '0000-00-00' && $original_date != $new_date) {
                $date_changed = true;
                
                // Log the date change in history table
                $history_data = array(
                    'delivery_porder_detail_id' => $item_id,
                    'original_date' => $original_date,
                    'changed_date' => $new_date,
                    'changed_by' => $userID,
                    'reason' => 'Date updated via edit dates feature',
                    'insertdatetime' => $updatedatetime
                );
                
                $this->db->insert('tbl_delivery_porder_changed_date', $history_data);
            }
            
            $update_data = array(
                'item_date' => $new_date,
                'updatedatetime' => $updatedatetime
            );
            
            // Update date_status based on change
            if ($date_changed) {
                $update_data['date_status'] = 2; // Changed
                $changed_count++;
            } elseif ($current_item->date_status == 1) {
                $update_data['date_status'] = 1; // Keep as Active
            }
            
            // Update the specific item
            $this->db->where('idtbl_delivery_porder_detail', $item_id);
            $this->db->where('tbl_delivery_porder_idtbl_delivery_porder', $order_id);
            $this->db->where('status', 1);
            $this->db->update('tbl_delivery_porder_detail', $update_data);
            
            if ($this->db->affected_rows() > 0) {
                $updated_count++;
            }
        }
        
        $this->db->trans_commit();
        
        echo json_encode([
            'status' => true,
            'message' => 'Item dates updated successfully',
            'updated_count' => $updated_count,
            'changed_count' => $changed_count,
            'order_status' => $order->status,
            'note' => $changed_count > 0 ? 
                $changed_count . ' item(s) marked as "Changed" date status' : 
                'No date changes detected'
        ]);
        
    } catch (Exception $e) {
        $this->db->trans_rollback();
        echo json_encode(['status' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }

}



    

    // Add these methods to your existing Customerporder.php controller:

/**
 * Cancel order and revert PO status to Active (1)
 */
public function cancelOrder()
{
    $order_id = $this->input->post('order_id');
    
    if (!$order_id) {
        echo json_encode(['status' => false, 'message' => 'Order ID is required']);
        return;
    }
    
    $this->db->trans_begin();
    $userID = $this->session->userdata('userid');
    $updatedatetime = date('Y-m-d H:i:s');
    
    try {
        // Get delivery order details to find related PO order
        $this->db->select('po_order_id, inquiry_id, status');
        $this->db->from('tbl_delivery_porder');
        $this->db->where('idtbl_delivery_porder', $order_id);
        $delivery_order = $this->db->get()->row();
        
        if (!$delivery_order) {
            throw new Exception('Delivery order not found');
        }
        
        // Only allow cancellation if order is not already completed or dispatched
        if ($delivery_order->status == 5 || $delivery_order->status == 4) {
            throw new Exception('Cannot cancel already dispatched or completed orders');
        }
        
        $po_order_id = $delivery_order->po_order_id;
        $inquiry_id = $delivery_order->inquiry_id;
        
        // Update delivery order to Cancelled (status 6)
        $delivery_data = array(
            'status' => self::STATUS_CANCELLED,
            'updatedatetime' => $updatedatetime,
            'tbl_user_idtbl_user' => $userID
        );
        
        $this->db->where('idtbl_delivery_porder', $order_id);
        $this->db->where('status !=', self::STATUS_COMPLETED);
        $this->db->where('status !=', self::STATUS_DISPATCHED);
        $this->db->update('tbl_delivery_porder', $delivery_data);
        
        if ($this->db->affected_rows() == 0) {
            throw new Exception('Failed to update delivery order status');
        }
        
        // Update PO Order status back to 1 (Active)
        if ($po_order_id) {
            $po_data = array(
                'status' => self::PO_ACTIVE, // 1 = Active
                'updatedatetime' => $updatedatetime
            );
            
            $this->db->where('idtbl_po_order', $po_order_id);
            $this->db->update('tbl_po_order', $po_data);
            
            if ($this->db->affected_rows() == 0) {
                throw new Exception('PO Order not found');
            }
        }
        
        // Also update inquiry PO order if different
        if ($inquiry_id && $inquiry_id != $po_order_id) {
            $this->db->where('idtbl_po_order', $inquiry_id);
            $this->db->update('tbl_po_order', [
                'status' => self::PO_ACTIVE,
                'updatedatetime' => $updatedatetime
            ]);
        }
        
        $this->db->trans_commit();
        
        echo json_encode([
            'status' => true, 
            'message' => 'Order cancelled successfully. PO Order status reverted to Active.',
            'updates' => [
                'delivery_order' => 'Cancelled',
                'po_order' => $po_order_id ? 'Reverted to Active (Status 1)' : 'No PO linked'
            ]
        ]);
        
    } catch (Exception $e) {
        $this->db->trans_rollback();
        echo json_encode(['status' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}


/**
 * Get order date for editing (AJAX)
 */
public function getOrderDate()
{
    $order_id = $this->input->post('order_id');
    
    if (!$order_id) {
        echo json_encode(['status' => false, 'message' => 'Order ID is required']);
        return;
    }
    
    $this->db->select('podate, status');
    $this->db->from('tbl_delivery_porder');
    $this->db->where('idtbl_delivery_porder', $order_id);
    $this->db->where('status !=', self::STATUS_DELETED);
    $order = $this->db->get()->row();
    
    if ($order) {
        // Check if order can be date edited (not Dispatched, Completed, or Deleted)
        if (in_array($order->status, [self::STATUS_DISPATCHED, self::STATUS_COMPLETED, self::STATUS_DELETED])) {
            echo json_encode([
                'status' => false, 
                'message' => 'Date cannot be edited for Dispatched, Completed, or Deleted orders'
            ]);
        } else {
            echo json_encode([
                'status' => true,
                'current_date' => $order->podate,
                'order_status' => $order->status
            ]);
        }
    } else {
        echo json_encode(['status' => false, 'message' => 'Order not found']);
    }
}

/**
 * Update order date (AJAX)
 */
public function updateOrderDate()
{
    $order_id = $this->input->post('order_id');
    $new_date = $this->input->post('new_date');
    
    if (!$order_id || !$new_date) {
        echo json_encode(['status' => false, 'message' => 'Order ID and Date are required']);
        return;
    }
    
    $userID = $this->session->userdata('userid');
    $updatedatetime = date('Y-m-d H:i:s');
    
    // Validate date format
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $new_date)) {
        echo json_encode(['status' => false, 'message' => 'Invalid date format. Use YYYY-MM-DD']);
        return;
    }
    
    try {
        // Check current status before updating
        $this->db->select('status');
        $this->db->from('tbl_delivery_porder');
        $this->db->where('idtbl_delivery_porder', $order_id);
        $this->db->where('status !=', self::STATUS_DELETED);
        $order = $this->db->get()->row();
        
        if (!$order) {
            throw new Exception('Order not found');
        }
        
        // Check if order can be date edited
        if (in_array($order->status, [self::STATUS_DISPATCHED, self::STATUS_COMPLETED, self::STATUS_DELETED])) {
            throw new Exception('Date cannot be edited for Dispatched, Completed, or Deleted orders');
        }
        
        // Update the order date
        $data = array(
            'podate' => $new_date,
            'updatedatetime' => $updatedatetime,
            'tbl_user_idtbl_user' => $userID
        );
        
        $this->db->where('idtbl_delivery_porder', $order_id);
        $this->db->where('status !=', self::STATUS_DELETED);
        $result = $this->db->update('tbl_delivery_porder', $data);
        
        if ($result) {
            echo json_encode([
                'status' => true, 
                'message' => 'Order date updated successfully',
                'new_date' => $new_date
            ]);
        } else {
            throw new Exception('Failed to update order date');
        }
        
    } catch (Exception $e) {
        echo json_encode(['status' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}

    // In Customerporder.php controller, update the Porderinsert method call:
public function Porderinsert()
{
    $result = $this->Customerporderinfo->Porderinsert();
    
    // Ensure proper JSON encoding
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

    public function confirmOrder()
{
    $this->db->trans_begin(); // Start transaction
    $order_id = $this->input->post('order_id');
    
    if (!$order_id) {
        echo json_encode(['status' => false, 'message' => 'Order ID is required']);
        return;
    }
    
    $userID = $this->session->userdata('userid');
    $updatedatetime = date('Y-m-d H:i:s');
    
    try {
        // Step 1: Get Delivery Order details to find po_order_id
        $this->db->select('po_order_id, inquiry_id, tbl_customer_idtbl_customer');
        $this->db->from('tbl_delivery_porder');
        $this->db->where('idtbl_delivery_porder', $order_id);
        $this->db->where('confirmedstatus', 0); // Only confirm if pending
        $delivery_order = $this->db->get()->row();
        
        if (!$delivery_order) {
            throw new Exception('Delivery order not found or already confirmed');
        }
        
        $po_order_id = $delivery_order->po_order_id;
        $inquiry_id = $delivery_order->inquiry_id;
        $customer_id = $delivery_order->tbl_customer_idtbl_customer;
        
        error_log("DEBUG - PO Order ID: " . $po_order_id . ", Inquiry ID: " . $inquiry_id);
        
        // Step 2: Update Delivery Order to Confirmed
        $delivery_data = array(
            'confirmedstatus' => '1',
            'status' => 3, // Also set status to Processing (3)
            'updatedatetime' => $updatedatetime,
            'tbl_user_idtbl_user' => $userID
        );
        
        $this->db->where('idtbl_delivery_porder', $order_id);
        $this->db->where('confirmedstatus', 0); // Only confirm if pending
        $this->db->update('tbl_delivery_porder', $delivery_data);
        
        if ($this->db->affected_rows() == 0) {
            throw new Exception('Failed to update delivery order');
        }
        
        // Step 3: Update PO Order status to 5 (Handover)
        if ($po_order_id) {
            $po_data = array(
                'status' => 5, // Handover
                'updatedatetime' => $updatedatetime
            );
            
            $this->db->where('idtbl_po_order', $po_order_id);
            $this->db->where('status', 2); // Only update if currently Completed (status 2)
            $this->db->update('tbl_po_order', $po_data);
            
            error_log("DEBUG - PO Order " . $po_order_id . " updated to status 5 (Handover)");
            
            if ($this->db->affected_rows() == 0) {
                error_log("DEBUG - PO Order not found or not in Completed status: " . $po_order_id);
            }
        } else {
            error_log("DEBUG - No PO Order ID found for delivery order: " . $order_id);
        }
        
        // Step 4: Also update inquiry PO order if different
        if ($inquiry_id && $inquiry_id != $po_order_id) {
            $inquiry_data = array(
                'status' => 5, // Handover
                'updatedatetime' => $updatedatetime
            );
            
            $this->db->where('idtbl_po_order', $inquiry_id);
            $this->db->where('status', 2); // Only update if currently Completed
            $this->db->update('tbl_po_order', $inquiry_data);
            
            error_log("DEBUG - Inquiry PO Order " . $inquiry_id . " updated to status 5");
        }
        
        // Commit transaction
        $this->db->trans_commit();
        
        echo json_encode([
            'status' => true, 
            'message' => 'Order confirmed successfully. PO Order status updated to Handover.',
            'updates' => [
                'delivery_order' => 'Confirmed & Processing',
                'po_order' => $po_order_id ? 'Updated to Handover (Status 5)' : 'No PO linked',
                'inquiry' => $inquiry_id && $inquiry_id != $po_order_id ? 'Updated to Handover' : 'Same as PO order'
            ]
        ]);
        
    } catch (Exception $e) {
        // Rollback transaction on error
        $this->db->trans_rollback();
        
        echo json_encode([
            'status' => false, 
            'message' => 'Error confirming order: ' . $e->getMessage()
        ]);
    }
}




    /**
     * SIMPLE PDF GENERATION - Direct Method
     */
    public function generate_pdf($id = null)
    {
        // If no ID provided, show error
        if (!$id) {
            echo "Error: Delivery Order ID is required<br>";
            echo "Usage: http://localhost/wood_invoice_ci3/Customerporder/generate_pdf/5";
            return;
        }
        
        echo "<h2>Testing PDF Generation for Order ID: $id</h2>";
        
        // Load database
        $this->load->database();
        
        // Get delivery order details
        $this->db->select('p.*, cm.customer_name, cm.contact_person, cm.address, cm.phone');
        $this->db->from('tbl_delivery_porder p');
        $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = p.tbl_customer_idtbl_customer');
        $this->db->where('p.idtbl_delivery_porder', $id);
        $this->db->where('p.status !=', 7);
        $order = $this->db->get()->row();
        
        if (!$order) {
            echo "<p style='color:red;'>Error: Delivery Order #$id not found</p>";
            return;
        }
        
        echo "<p style='color:green;'>✓ Found Order: DO-" . str_pad($order->idtbl_delivery_porder, 5, '0', STR_PAD_LEFT) . "</p>";
        echo "<p>Customer: " . htmlspecialchars($order->customer_name) . "</p>";
        echo "<p>Date: " . $order->podate . "</p>";
        echo "<p>Total Pallets: " . $order->total_qty . "</p>";
        
        // Get items
        $this->db->select('pd.*, pt.pallet_name, pt.length, pt.width');
        $this->db->from('tbl_delivery_porder_detail pd');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = pd.pallet_type_id');
        $this->db->where('pd.tbl_delivery_porder_idtbl_delivery_porder', $id);
        $items = $this->db->get()->result();
        
        echo "<h3>Items (" . count($items) . "):</h3>";
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>#</th><th>Pallet</th><th>Size</th><th>Qty</th><th>Status</th></tr>";
        
        foreach ($items as $index => $item) {
            $statusText = $this->getItemStatusText($item->status);
            $statusClass = $this->getItemStatusClass($item->status);
            
            echo "<tr>";
            echo "<td>" . ($index + 1) . "</td>";
            echo "<td>" . htmlspecialchars($item->pallet_name) . "</td>";
            echo "<td>" . $item->length . "×" . $item->width . "</td>";
            echo "<td>" . $item->quantity . "</td>";
            echo "<td>" . $statusText . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        echo "<hr>";
        echo "<h3>Next Steps:</h3>";
        echo "<ol>";
        echo "<li>Install DomPDF: <code>composer require dompdf/dompdf</code></li>";
        echo "<li>Create PDF library in <code>application/libraries/Pdf.php</code></li>";
        echo "<li>Create view file in <code>application/views/customerporderpdf.php</code></li>";
        echo "</ol>";
        
        echo "<p><a href='" . base_url('Customerporder') . "'>Back to Delivery Orders</a></p>";
    }


  
    // Get delivery locations for an inquiry (NEW METHOD)
    public function getDeliveryLocationsByInquiry()
    {
        $inquiry_id = $this->input->post('inquiry_id');
        
        if (!$inquiry_id) {
            echo json_encode([]);
            return;
        }
        
        // Get delivery locations from PO order items
        $this->db->distinct();
        $this->db->select('cdl.id as location_id, cdl.location_name, cdl.address_line_01');
        $this->db->from('tbl_po_order_items cii');
        $this->db->join('tbl_customer_delivery_locations cdl', 'cdl.id = cii.delivery_location_id', 'left');
        $this->db->where('cii.po_order_id', $inquiry_id);
        $this->db->where('cii.delivery_location_id IS NOT NULL'); // Only items with delivery location
        $this->db->order_by('cdl.location_name', 'ASC');
        $locations = $this->db->get()->result();
        
        echo json_encode($locations);
    }

  
    
    // Get all ACTIVE PO orders (status = 1) - Active PO orders
    private function getActivePOOrders()
    {
        $this->db->select('ci.idtbl_po_order as inquiry_id, 
                          ci.po_no, 
                          ci.po_date,
                          cm.idtbl_customer_master as customer_id,
                          cm.customer_name,
                          COUNT(cii.idtbl_po_order_items) as item_count');
        $this->db->from('tbl_po_order ci');
        $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = ci.customer_id');
        $this->db->join('tbl_po_order_items cii', 'cii.po_order_id = ci.idtbl_po_order', 'left');
        $this->db->where('ci.status', 1); // Active PO orders (status = 1)
        $this->db->where('ci.status !=', 7); // Not deleted
        $this->db->where('ci.status !=', 4); // Not deleted
        $this->db->group_by('ci.idtbl_po_order, cm.idtbl_customer_master');
        $this->db->order_by('ci.po_date', 'DESC');
        return $this->db->get()->result();
    }

    public function index()
    {
        $data['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $data['pallettypes'] = $this->Palletinfo->Getpallettypes();
        
        // Get all ACTIVE PO orders
        $data['approved_inquiries'] = $this->getActivePOOrders();
        
        $this->load->view('customerporder', $data);
    }

    // Get customers with ACTIVE PO orders (AJAX - when inquiry is selected)
    public function getCustomersByInquiry()
    {
        $inquiry_id = $this->input->post('inquiry_id');
        
        if (!$inquiry_id) {
            echo json_encode([]);
            return;
        }
        
        // Get customer details for this PO order
        $this->db->select('cm.idtbl_customer_master, cm.customer_name, cm.address, cm.phone');
        $this->db->from('tbl_po_order ci');
        $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = ci.customer_id');
        $this->db->where('ci.idtbl_po_order', $inquiry_id);
        $this->db->where('ci.status', 1); // Active
        $this->db->where('ci.status !=', 7); // Not deleted
        $this->db->where('ci.status !=', 4); // Not deleted
        $customer = $this->db->get()->row();
        
        if ($customer) {
            echo json_encode(['status' => true, 'customer' => $customer]);
        } else {
            echo json_encode(['status' => false, 'message' => 'Customer not found']);
        }
    }

    // Get all pallet types (for edit mode)
    public function getAllPalletTypes()
    {
        $this->db->select('*');
        $this->db->from('tbl_pallet_types');
        $this->db->where('status', 1);
        $this->db->order_by('pallet_name', 'ASC');
        $pallets = $this->db->get()->result();
        
        echo json_encode($pallets);
    }



    // Get order for edit
    public function getOrderForEdit()
    {
        $order_id = $this->input->post('order_id');
        
        if (!$order_id) {
            echo json_encode(['status' => false, 'message' => 'Order ID is required']);
            return;
        }
        
        $result = $this->Customerporderinfo->getOrderForEdit($order_id);
        echo json_encode($result);
    }

    // Update order
    public function updateOrder()
    {
        $result = $this->Customerporderinfo->updateOrder();
        echo json_encode($result);
    }

    // Mark as Dispatched
    public function markAsDispatched()
    {
        $order_id = $this->input->post('order_id');
        
        if (!$order_id) {
            echo json_encode(['status' => false, 'message' => 'Order ID is required']);
            return;
        }
        
        $userID = $this->session->userdata('userid');
        $updatedatetime = date('Y-m-d H:i:s');
        
        $data = array(
            'status' => 4, // Dispatched
            'updatedatetime' => $updatedatetime,
            'tbl_user_idtbl_user' => $userID
        );
        
        $this->db->where('idtbl_delivery_porder', $order_id);
        $this->db->where('status', 3); // Only mark as dispatched if currently Processing
        $result = $this->db->update('tbl_delivery_porder', $data);
        
        if ($result) {
            echo json_encode(['status' => true, 'message' => 'Order marked as dispatched']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Error marking order as dispatched']);
        }
    }

    // Mark as Processing
    public function markAsProcessing()
    {
        $order_id = $this->input->post('order_id');
        
        if (!$order_id) {
            echo json_encode(['status' => false, 'message' => 'Order ID is required']);
            return;
        }
        
        $userID = $this->session->userdata('userid');
        $updatedatetime = date('Y-m-d H:i:s');
        
        $data = array(
            'status' => 3, // Processing
            'updatedatetime' => $updatedatetime,
            'tbl_user_idtbl_user' => $userID
        );
        
        $this->db->where('idtbl_delivery_porder', $order_id);
        $this->db->where('status', 1); // Only mark as processing if currently Active
        $result = $this->db->update('tbl_delivery_porder', $data);
        
        if ($result) {
            echo json_encode(['status' => true, 'message' => 'Order marked as processing']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Error marking order as processing']);
        }
    }

    // Mark as Completed
    public function markAsCompleted()
    {
        $order_id = $this->input->post('order_id');
        
        if (!$order_id) {
            echo json_encode(['status' => false, 'message' => 'Order ID is required']);
            return;
        }
        
        $userID = $this->session->userdata('userid');
        $updatedatetime = date('Y-m-d H:i:s');
        
        $data = array(
            'status' => 5, // Completed
            'updatedatetime' => $updatedatetime,
            'tbl_user_idtbl_user' => $userID
        );
        
        $this->db->where('idtbl_delivery_porder', $order_id);
        $this->db->where('status', 4); // Only mark as completed if currently Dispatched
        $result = $this->db->update('tbl_delivery_porder', $data);
        
        if ($result) {
            echo json_encode(['status' => true, 'message' => 'Order marked as completed']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Error marking order as completed']);
        }
    }

    // Delete order (AJAX) - Update status to 7 (Deleted)
    public function deleteOrder()
    {
        $order_id = $this->input->post('order_id');
        
        if (!$order_id) {
            echo json_encode(['status' => false, 'message' => 'Order ID is required']);
            return;
        }
        
        $data = array(
            'status' => 7, // Deleted
            'updatedatetime' => date('Y-m-d H:i:s')
        );
        
        $this->db->where('idtbl_delivery_porder', $order_id);
        $result = $this->db->update('tbl_delivery_porder', $data);
        
        if ($result) {
            echo json_encode(['status' => true, 'message' => 'Order deleted successfully']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Error deleting order']);
        }
    }

    // View order details
    public function PorderdetailsView()
    {
        $recordID = $this->input->post('recordID');
        if (!$recordID) {
            echo '<div class="alert alert-danger">Invalid Order ID.</div>';
            return;
        }

        // Get order details - CORRECT TABLE NAMES
        $this->db->select('p.*, cm.customer_name, cm.address, cm.phone, ci.po_no');
        $this->db->from('tbl_delivery_porder p');
        $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = p.tbl_customer_idtbl_customer');
        $this->db->join('tbl_po_order ci', 'ci.idtbl_po_order = p.inquiry_id', 'left');
        $this->db->where('p.idtbl_delivery_porder', $recordID);
        $this->db->where('p.status !=', 7); // Not deleted
        $order = $this->db->get()->row();

        if (!$order) {
            echo '<div class="alert alert-danger">Order not found.</div>';
            return;
        }

        // Get order items with date - CORRECT TABLE NAMES
        $this->db->select('pd.*, pt.pallet_name, pt.length, pt.width, 
                          CONCAT(pt.length, "×", pt.width) as size');
        $this->db->from('tbl_delivery_porder_detail pd');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = pd.pallet_type_id');
        $this->db->where('pd.tbl_delivery_porder_idtbl_delivery_porder', $recordID);
        $items = $this->db->get()->result();

        // Get status text
        $statusText = $this->getStatusText($order->status);
        $statusClass = $this->getStatusClass($order->status);

        // Get created by user
        $createdUser = '';
        if ($order->tbl_user_idtbl_user) {
            $this->db->select('username');
            $this->db->from('tbl_user');
            $this->db->where('idtbl_user', $order->tbl_user_idtbl_user);
            $user = $this->db->get()->row();
            $createdUser = $user ? $user->username : 'Unknown';
        }

        // Generate HTML
        $html = '<div class="card border-0">
            <div class="card-header bg-info text-white py-2">
                <h6 class="mb-0"><i class="fas fa-file-invoice mr-2"></i>Delivery Order Details</h6>
            </div>
            <div class="card-body p-3">
                <!-- Order Header -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td width="40%"><strong>Order ID:</strong></td>
                                <td><span class="badge badge-dark">DO-' . str_pad($order->idtbl_delivery_porder, 5, '0', STR_PAD_LEFT) . '</span></td>
                            </tr>
                            <tr>
                                <td><strong>Order Date:</strong></td>
                                <td>' . date('Y-m-d', strtotime($order->podate)) . '</td>
                            </tr>
                            <tr>
                                <td><strong>Customer:</strong></td>
                                <td><strong>' . htmlspecialchars($order->customer_name) . '</strong></td>
                            </tr>
                            <tr>
                                <td><strong>PO No:</strong></td>
                                <td>' . ($order->po_no ? htmlspecialchars($order->po_no) : '-') . '</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td width="40%"><strong>Contact:</strong></td>
                                <td>' . ($order->phone ? htmlspecialchars($order->phone) : '-') . '</td>
                            </tr>
                            <tr>
                                <td><strong>Total Pallets:</strong></td>
                                <td><span class="badge badge-primary">' . $order->total_qty . '</span></td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td><span class="badge ' . $statusClass . '">' . $statusText . '</span></td>
                            </tr>
                            <tr>
                                <td><strong>Confirmed:</strong></td>
                                <td>' . ($order->confirmedstatus == 1 ? 
                                    '<span class="badge badge-success"><i class="fas fa-check mr-1"></i>Yes</span>' : 
                                    '<span class="badge badge-warning"><i class="fas fa-clock mr-1"></i>Pending</span>') . '</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <!-- Order Items -->
                <h6 class="border-bottom pb-2 mb-3"><i class="fas fa-list mr-2"></i>Order Items</h6>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Pallet Type</th>
                                <th class="text-center">Size</th>
                                <th class="text-center">Item Date</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-center">Item Status</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>';

        $counter = 1;
        foreach ($items as $item) {
            $itemDate = $item->item_date && $item->item_date != '0000-00-00' ? 
                       date('Y-m-d', strtotime($item->item_date)) : date('Y-m-d', strtotime($order->podate));
            
            // Get item status
            $itemStatusText = $this->getItemStatusText($item->status);
            $itemStatusClass = $this->getItemStatusClass($item->status);
            
            $html .= '<tr>
                <td>' . $counter++ . '</td>
                <td>' . htmlspecialchars($item->pallet_name) . '</td>
                <td class="text-center">' . htmlspecialchars($item->size) . '</td>
                <td class="text-center">' . $itemDate . '</td>
                <td class="text-center">' . intval($item->quantity) . '</td>
                <td class="text-center"><span class="badge ' . $itemStatusClass . '">' . $itemStatusText . '</span></td>
                <td>' . ($item->notes ? htmlspecialchars($item->notes) : '-') . '</td>
            </tr>';
        }

        $html .= '</tbody>
                    </table>
                </div>
                
                <!-- Order Footer -->
                <div class="row mt-4">
                    <div class="col-md-8">
                        <strong>Remarks:</strong><br>
                        <div class="border p-2 mt-1 rounded bg-light">' . 
                        ($order->remarks ? nl2br(htmlspecialchars($order->remarks)) : 'No remarks') . '</div>
                    </div>
                    <div class="col-md-4 text-right">
                        <div class="mt-3">
                            <small class="text-muted">Created by: ' . $createdUser . '</small><br>
                            <small class="text-muted">Created on: ' . date('Y-m-d H:i', strtotime($order->insertdatetime)) . '</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="card-footer bg-light py-2">
                <div class="d-flex justify-content-between">
                    <div>
                        <button type="button" class="btn btn-sm btn-primary btn-print-view" 
                                data-id="' . $order->idtbl_delivery_porder . '">
                            <i class="fas fa-print mr-1"></i> Print
                        </button>
                        <button type="button" class="btn btn-sm btn-info btn-close-view" data-dismiss="modal">
                            <i class="fas fa-times mr-1"></i> Close
                        </button>
                    </div>
                    <div>
                        <span class="text-muted mr-3">ID: ' . $order->idtbl_delivery_porder . '</span>
                    </div>
                </div>
            </div>
        </div>';

        echo $html;
    }

    

    // Get status text for display
    private function getStatusText($status)
    {
        $statusMap = array(
            1 => 'Active',
            2 => 'Inactive',
            3 => 'Processing',
            4 => 'Dispatched',
            5 => 'Completed',
            6 => 'Cancelled',
            7 => 'Deleted'
        );
        return isset($statusMap[$status]) ? $statusMap[$status] : 'Unknown';
    }

    // Get status CSS class
    private function getStatusClass($status)
    {
        $classMap = array(
            1 => 'badge-primary',
            2 => 'badge-secondary',
            3 => 'badge-info',
            4 => 'badge-warning',
            5 => 'badge-success',
            6 => 'badge-danger',
            7 => 'badge-dark'
        );
        return isset($classMap[$status]) ? $classMap[$status] : 'badge-secondary';
    }

    // Get item status text for display
    private function getItemStatusText($status)
    {
        $statusMap = array(
            1 => 'Active',
            2 => 'Inactive',
            3 => 'Processing',
            4 => 'Dispatched',
            5 => 'Deleted'
        );
        return isset($statusMap[$status]) ? $statusMap[$status] : 'Unknown';
    }

    // Get item status CSS class
    private function getItemStatusClass($status)
    {
        $classMap = array(
            1 => 'badge-primary',
            2 => 'badge-secondary',
            3 => 'badge-info',
            4 => 'badge-warning',
            5 => 'badge-danger'
        );
        return isset($classMap[$status]) ? $classMap[$status] : 'badge-secondary';
    }

    // ==================== DAILY MATERIAL SUMMARY SECTION ====================

    // Daily Material Summary - Get Delivery Orders by date
    public function getPOsByDate()
    {
        $date = $this->input->post('date');

        if (!$date) {
            echo json_encode(['status' => false, 'message' => 'Date is required']);
            return;
        }

        // Get all confirmed Delivery Orders for the date
        $this->db->select('p.idtbl_delivery_porder as id, 
                          c.customer_name, 
                          p.podate, 
                          p.total_qty, 
                          p.remarks,
                          p.confirmedstatus');
        $this->db->from('tbl_delivery_porder p');
        $this->db->join('tbl_customer_master c', 'c.idtbl_customer_master = p.tbl_customer_idtbl_customer');
        $this->db->where('p.podate', $date);
        $this->db->where('p.status !=', 7); // Not deleted
        $this->db->where('p.status !=', 6); // Not cancelled
        $this->db->where('p.confirmedstatus', 1); // Only confirmed delivery orders
        $this->db->order_by('c.customer_name', 'ASC');

        $query = $this->db->get();
        $delivery_orders = $query->result_array();

        if (empty($delivery_orders)) {
            echo json_encode(['status' => false, 'message' => 'No confirmed delivery orders found for selected date']);
            return;
        }

        // Format data for dropdown
        $formatted_orders = [];
        foreach ($delivery_orders as $order) {
            $formatted_orders[] = [
                'id' => $order['id'],
                'customer' => $order['customer_name'],
                'po_number' => 'DO-' . str_pad($order['id'], 5, '0', STR_PAD_LEFT),
                'total_qty' => $order['total_qty'],
                'date' => $order['podate']
            ];
        }

        echo json_encode(['status' => true, 'data' => $formatted_orders]);
    }

    // Generate material summary for selected Delivery Orders
    public function generateMaterialSummary()
    {
        $po_ids = $this->input->post('po_ids');

        if (!$po_ids || empty($po_ids)) {
            echo json_encode(['status' => false, 'message' => 'No delivery orders selected']);
            return;
        }

        // Initialize arrays
        $material_summary = [];
        $all_materials = [];
        $total_grand_qty = 0;

        foreach ($po_ids as $po_id) {
            // Get Delivery Order details
            $this->db->select('p.idtbl_delivery_porder, c.customer_name, p.podate, p.total_qty');
            $this->db->from('tbl_delivery_porder p');
            $this->db->join('tbl_customer_master c', 'c.idtbl_customer_master = p.tbl_customer_idtbl_customer');
            $this->db->where('p.idtbl_delivery_porder', $po_id);
            $this->db->where('p.status !=', 7); // Not deleted
            $delivery_order = $this->db->get()->row_array();

            if (!$delivery_order) {
                continue;
            }

            // Get Delivery Order items
            $this->db->select('pd.pallet_type_id, pd.quantity, 
                             pt.pallet_name, pt.length, pt.width');
            $this->db->from('tbl_delivery_porder_detail pd');
            $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = pd.pallet_type_id');
            $this->db->where('pd.tbl_delivery_porder_idtbl_delivery_porder', $po_id);
            $this->db->where('pd.status', 1); // Active items
            $items = $this->db->get()->result_array();

            $order_materials = [];
            $order_total_qty = 0;

            foreach ($items as $item) {
                $size = $item['length'] . '×' . $item['width'];
                
                // Add to order materials
                $order_materials[] = [
                    'pallet_id' => $item['pallet_type_id'],
                    'pallet_name' => $item['pallet_name'],
                    'size' => $size,
                    'required_qty' => $item['quantity'],
                    'unit' => 'Pcs'
                ];
                
                $order_total_qty += $item['quantity'];
                
                // Create key for aggregation
                $key = $item['pallet_type_id'] . '_' . $size;
                
                // Aggregate for total summary
                if (isset($all_materials[$key])) {
                    $all_materials[$key]['required_qty'] += $item['quantity'];
                } else {
                    $all_materials[$key] = [
                        'pallet_id' => $item['pallet_type_id'],
                        'pallet_name' => $item['pallet_name'],
                        'size' => $size,
                        'required_qty' => $item['quantity'],
                        'unit' => 'Pcs'
                    ];
                }
                
                $total_grand_qty += $item['quantity'];
            }

            $material_summary[] = [
                'order_id' => $delivery_order['idtbl_delivery_porder'],
                'order_number' => 'DO-' . str_pad($delivery_order['idtbl_delivery_porder'], 5, '0', STR_PAD_LEFT),
                'customer_name' => $delivery_order['customer_name'],
                'order_date' => $delivery_order['podate'],
                'total_qty' => $order_total_qty,
                'materials' => $order_materials
            ];
        }

        // Convert aggregated materials to array
        $aggregated_summary = array_values($all_materials);

        echo json_encode([
            'status' => true, 
            'data' => $material_summary,
            'aggregated' => $aggregated_summary,
            'total_grand_qty' => $total_grand_qty,
            'selected_order_count' => count($material_summary)
        ]);
    }

    // Print material summary as PDF
    public function printMaterialSummary()
    {
        $date = $this->input->get('date');
        $po_ids = $this->input->get('po_ids');

        if (!$po_ids || !$date) {
            show_error('No delivery orders selected or date missing');
        }

        $order_ids_array = explode(',', $po_ids);

        // Get material summary data
        $material_data = [];
        $total_materials = [];
        $grand_total = 0;
        
        foreach ($order_ids_array as $order_id) {
            // Get Delivery Order details
            $this->db->select('p.idtbl_delivery_porder, c.customer_name, p.podate, p.total_qty');
            $this->db->from('tbl_delivery_porder p');
            $this->db->join('tbl_customer_master c', 'c.idtbl_customer_master = p.tbl_customer_idtbl_customer');
            $this->db->where('p.idtbl_delivery_porder', $order_id);
            $this->db->where('p.status !=', 7); // Not deleted
            $delivery_order = $this->db->get()->row_array();

            if (!$delivery_order) {
                continue;
            }

            // Get Delivery Order items
            $this->db->select('pd.*, pt.pallet_name, pt.length, pt.width');
            $this->db->from('tbl_delivery_porder_detail pd');
            $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = pd.pallet_type_id');
            $this->db->where('pd.tbl_delivery_porder_idtbl_delivery_porder', $order_id);
            $this->db->where('pd.status', 1); // Active items
            $items = $this->db->get()->result_array();

            $order_items = [];
            $order_total = 0;
            
            foreach ($items as $item) {
                $size = $item['length'] . '×' . $item['width'];
                
                // Add to order items
                $order_items[] = [
                    'pallet_name' => $item['pallet_name'],
                    'size' => $size,
                    'quantity' => $item['quantity']
                ];
                
                $order_total += $item['quantity'];
                
                // Aggregate totals
                $key = $item['pallet_name'] . '_' . $size;
                if (isset($total_materials[$key])) {
                    $total_materials[$key]['quantity'] += $item['quantity'];
                } else {
                    $total_materials[$key] = [
                        'pallet_name' => $item['pallet_name'],
                        'size' => $size,
                        'quantity' => $item['quantity']
                    ];
                }
                
                $grand_total += $item['quantity'];
            }

            $material_data[] = [
                'order' => [
                    'id' => $delivery_order['idtbl_delivery_porder'],
                    'order_number' => 'DO-' . str_pad($delivery_order['idtbl_delivery_porder'], 5, '0', STR_PAD_LEFT),
                    'customer_name' => $delivery_order['customer_name'],
                    'podate' => $delivery_order['podate'],
                    'total_qty' => $order_total
                ],
                'items' => $order_items
            ];
        }

        $data = [
            'date' => $date,
            'material_data' => $material_data,
            'total_materials' => array_values($total_materials),
            'grand_total' => $grand_total,
            'generated_date' => date('Y-m-d H:i:s'),
            'selected_order_count' => count($material_data)
        ];

        // Load PDF library
        $this->load->library('pdf');
        
        // Load view
        $html = $this->load->view('material_summary_pdf', $data, true);
        
        // Generate PDF
        $this->pdf->loadHtml($html);
        $this->pdf->setPaper('A4', 'portrait');
        $this->pdf->render();
        
        // Output PDF
        $this->pdf->stream("daily_material_summary_{$date}.pdf", array("Attachment" => false));
    }
}
<?php
class Dispatchinfo extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
    }

    public function GetDeliveryPOrderDetails($porder_id) {
    $this->db->select('dp.*, cm.customer_name, cm.contact_person, cm.address, cm.phone');
    $this->db->from('tbl_delivery_porder dp');
    $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = dp.tbl_customer_idtbl_customer', 'left');
    $this->db->where('dp.idtbl_delivery_porder', $porder_id);
    
    $query = $this->db->get();
    $porder = $query->row();
    
    if (!$porder) {
        return array(
            'success' => false,
            'message' => 'Delivery PO order not found'
        );
    }
    
    $this->db->select("
        dpd.*, 
        pt.pallet_name, 
        pt.length, 
        pt.width,
        cdl.location_name as delivery_location_full_name,
        cdl.address_line_01,
        cdl.address_line_02,
        cdl.address_line_03,
        cdl.city
    ");
    
    $this->db->from('tbl_delivery_porder_detail dpd');
    $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = dpd.pallet_type_id', 'left');
    $this->db->join('tbl_customer_delivery_locations cdl', 'cdl.id = dpd.delivery_location_id', 'left');
    $this->db->where('dpd.tbl_delivery_porder_idtbl_delivery_porder', $porder_id);
    $this->db->where('dpd.status !=', 5); // Not deleted
    $this->db->order_by('dpd.item_date', 'ASC');
    $this->db->order_by('dpd.pallet_type_id', 'ASC');
    
    $items_query = $this->db->get();
    $items = $items_query->result_array();
    
    foreach ($items as &$item) {
        // FIX: Dispatch ගණන ගන්න ආකාරය
        $this->db->select('SUM(di.quantity) as dispatched_qty');
        $this->db->from('tbl_dispatch_items di');
        $this->db->join('tbl_dispatch_master dm', 'dm.idtbl_dispatch_master = di.dispatch_master_id');
        $this->db->where('dm.porder_id', $porder_id);
        $this->db->where('di.pallet_type_id', $item['pallet_type_id']);
        $this->db->where('dm.delete_status', 0);
        $this->db->where('di.delete_status', 0);
        $this->db->where('dm.status', 4); // Dispatched status
        
        $dispatch_query = $this->db->get();
        $dispatch_data = $dispatch_query->row();
        
        $item['dispatched_qty'] = $dispatch_data ? ($dispatch_data->dispatched_qty || 0) : 0;
        $item['balance_qty'] = max(0, $item['quantity'] - $item['dispatched_qty']);
        
        // FIX: Item status එක display කරන්න ආකාරය
        if ($item['status'] == 4) {
            $item['status_display'] = 'Dispatched';
            $item['status_class'] = 'badge-warning';
        } elseif ($item['status'] == 3) {
            $item['status_display'] = 'Processing';
            $item['status_class'] = 'badge-info';
        } elseif ($item['status'] == 2) {
            $item['status_display'] = 'Completed';
            $item['status_class'] = 'badge-success';
        } elseif ($item['status'] == 6) {
            $item['status_display'] = 'Cancelled';
            $item['status_class'] = 'badge-danger';
        } else {
            $item['status_display'] = 'Active';
            $item['status_class'] = 'badge-primary';
        }
    }
    
    return array(
        'success' => true,
        'data' => $porder,
        'items' => $items
    );
}

    // ==================================================
// NEW FUNCTIONS FOR DATE-BASED DISPATCH
// ==================================================

public function GetDeliveryPOrderItemsForDispatch($porder_id, $dispatch_date, $use_date_filter = false) {
    $this->db->select("
        dpd.idtbl_delivery_porder_detail,
        dpd.pallet_type_id,
        dpd.quantity,
        dpd.item_date,
        dpd.date_status,
        dpd.notes,
        dpd.delivery_location_id,
        dpd.delivery_location_name,
        dpd.status,
        pt.pallet_name,
        pt.length,
        pt.width,
        COALESCE(SUM(fs.available_qty), 0) as available_qty,
        GROUP_CONCAT(CONCAT(fs.location_id, ':', lm.location_name, '(', fs.available_qty, ')') SEPARATOR '|') as stock_locations,
        cdl.location_name as delivery_location_full_name,
        cdl.address_line_01,
        cdl.address_line_02,
        cdl.address_line_03,
        cdl.city
    ");
    
    $this->db->from('tbl_delivery_porder_detail dpd');
    $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = dpd.pallet_type_id', 'left');
    $this->db->join('tbl_customer_delivery_locations cdl', 'cdl.id = dpd.delivery_location_id', 'left');
    $this->db->join('tbl_finish_stock fs', 'fs.pallet_type_id = dpd.pallet_type_id AND fs.available_qty > 0', 'left');
    $this->db->join('tbl_location_master lm', 'lm.idtbl_location = fs.location_id', 'left');
    $this->db->where('dpd.tbl_delivery_porder_idtbl_delivery_porder', $porder_id);
    $this->db->where('dpd.status !=', 5); // Not deleted
    
    // CRITICAL: Only show items that are NOT already dispatched
    $this->db->where('dpd.status !=', 4); // Not dispatched
    $this->db->where('dpd.status !=', 3); // Not processing
    
    if ($use_date_filter && !empty($dispatch_date)) {
        // When date filter is checked: Only load items matching the dispatch date
        $this->db->where('dpd.item_date', $dispatch_date);
    } else {
        // When date filter is NOT checked: Load all active items
        $this->db->where('dpd.status', 1); // Only active items
    }
    
    $this->db->group_by('dpd.idtbl_delivery_porder_detail');
    $this->db->group_by('pt.idtbl_pallet_types');
    $this->db->group_by('cdl.id');
    
    $query = $this->db->get();
    $results = $query->result_array();
    
    return array(
        'success' => true,
        'data' => $results,
        'count' => count($results)
    );
}

public function UpdateDeliveryPOrderDetailStatus($delivery_porder_detail_ids, $status = 4) {
    $this->db->trans_start();
    
    try {
        $currentDateTime = date('Y-m-d H:i:s');
        $detail_ids = is_array($delivery_porder_detail_ids) ? $delivery_porder_detail_ids : explode(',', $delivery_porder_detail_ids);
        
        // Update each detail record to status 4 = Dispatched
        foreach ($detail_ids as $detail_id) {
            $this->db->where('idtbl_delivery_porder_detail', $detail_id);
            $this->db->update('tbl_delivery_porder_detail', array(
                'status' => $status,
                'updatedatetime' => $currentDateTime
            ));
        }
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            throw new Exception('Failed to update delivery PO detail status!');
        }
        
        return array(
            'success' => true,
            'message' => 'Delivery PO detail(s) status updated to ' . $status . ' (Dispatched)',
            'updated_count' => count($detail_ids)
        );
        
    } catch (Exception $e) {
        $this->db->trans_rollback();
        return array(
            'success' => false,
            'message' => 'Error updating detail status: ' . $e->getMessage()
        );
    }
}

public function CheckAndUpdateDeliveryPOrderMasterStatus($delivery_porder_id) {
    $this->db->select('COUNT(*) as total_items, SUM(CASE WHEN status = 4 THEN 1 ELSE 0 END) as dispatched_items');
    $this->db->from('tbl_delivery_porder_detail');
    $this->db->where('tbl_delivery_porder_idtbl_delivery_porder', $delivery_porder_id);
    $this->db->where('status !=', 5); // Exclude deleted items
    
    $query = $this->db->get();
    $result = $query->row();
    
    $total_items = $result->total_items ?: 0;
    $dispatched_items = $result->dispatched_items ?: 0;
    
    // If ALL items are dispatched, update master status to 4 (Dispatched)
    if ($total_items > 0 && $dispatched_items >= $total_items) {
        $this->db->where('idtbl_delivery_porder', $delivery_porder_id);
        $this->db->update('tbl_delivery_porder', array(
            'status' => 4, // Dispatched
            'updatedatetime' => date('Y-m-d H:i:s')
        ));
        return true;
    }
    
    return false;
}
public function SaveDispatch($dispatch_data, $dispatch_items) {
    $this->db->trans_start();
    
    try {
        $currentDateTime = date('Y-m-d H:i:s');
        
        $dispatch_data = json_decode($dispatch_data, true);
        $dispatch_items = json_decode($dispatch_items, true);
        
        if (empty($dispatch_data)) {
            throw new Exception('Invalid dispatch data!');
        }
        
        if (empty($dispatch_data['dispatch_no'])) {
            throw new Exception('Dispatch number is required!');
        }
        
        // Check if dispatch number already exists
        $this->db->where('dispatch_no', $dispatch_data['dispatch_no']);
        $existing = $this->db->get('tbl_dispatch_master');
        
        if ($existing->num_rows() > 0) {
            throw new Exception('Dispatch number already exists!');
        }
        
        $customer_id = intval($dispatch_data['customer_id']);
        $po_order_ids = !empty($dispatch_data['po_order_id']) ? explode(',', $dispatch_data['po_order_id']) : [];
        $porder_ids = !empty($dispatch_data['porder_id']) ? explode(',', $dispatch_data['porder_id']) : [];
        $use_date_filter = isset($dispatch_data['date_based_filter_pref']) && $dispatch_data['date_based_filter_pref'] == 1;
        
        $total_pallets = count($dispatch_items) || 0;
        $total_qty = 0;
        $delivery_porder_detail_ids = [];
        
        if (!empty($dispatch_items)) {
            foreach ($dispatch_items as $item) {
                $total_qty += intval($item['quantity']) || 0;
                
                // Collect delivery_porder_detail_ids for status update
                if (!empty($item['po_order_item_id']) && !empty($item['source']) && $item['source'] === 'po_reference') {
                    $delivery_porder_detail_ids[] = $item['po_order_item_id'];
                }
            }
        }
        
        // Insert dispatch master
        $master_data = array(
            'dispatch_no' => $dispatch_data['dispatch_no'],
            'dispatch_date' => $dispatch_data['dispatch_date'],
            'customer_id' => $customer_id,
            'po_order_id' => !empty($dispatch_data['po_order_id']) ? $dispatch_data['po_order_id'] : null,
            'porder_id' => !empty($dispatch_data['porder_id']) ? $dispatch_data['porder_id'] : null,
            'vehicle_no' => $dispatch_data['vehicle_no'] ?? '',
            'driver_name' => $dispatch_data['driver_name'] ?? '',
            'total_pallets' => $total_pallets,
            'total_qty' => $total_qty,
            'status' => 1,
            'remarks' => $dispatch_data['remarks'] ?? '',
            'delete_status' => 0,
            'insertdatetime' => $currentDateTime,
            'updatedatetime' => $currentDateTime
        );
        
        $this->db->insert('tbl_dispatch_master', $master_data);
        $dispatch_master_id = $this->db->insert_id();
        
        if (!$dispatch_master_id) {
            throw new Exception('Failed to save dispatch master record!');
        }
        
        // Insert dispatch items and update stock
        if (!empty($dispatch_items)) {
            foreach ($dispatch_items as $item) {
                $this->processDispatchItem($dispatch_master_id, $item, $currentDateTime);
            }
        }
        
        // ========== CRITICAL: Update delivery_porder_detail status ==========
        if (!empty($delivery_porder_detail_ids) && !empty($porder_ids)) {
            // Update each detail record to status 4 (Dispatched)
            foreach ($delivery_porder_detail_ids as $detail_id) {
                $this->db->where('idtbl_delivery_porder_detail', $detail_id);
                $this->db->update('tbl_delivery_porder_detail', array(
                    'status' => 4, // Dispatched
                    'updatedatetime' => $currentDateTime
                ));
            }
            
            // Check if all items in delivery order are dispatched
            foreach ($porder_ids as $porder_id) {
                $this->CheckAndUpdateDeliveryPOrderMasterStatus($porder_id);
            }
        }
        
        // ========== Update PO Order status ==========
        if (!empty($po_order_ids)) {
            foreach ($po_order_ids as $po_order_id) {
                $this->checkAndUpdatePOOrderStatus($po_order_id);
            }
        }
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            throw new Exception('Database transaction failed!');
        }
        
        return array(
            'success' => true,
            'message' => 'Dispatch saved successfully!',
            'dispatch_id' => $dispatch_master_id,
            'dispatch_no' => $dispatch_data['dispatch_no'],
            'total_pallets' => $total_pallets,
            'total_qty' => $total_qty,
            'updated_details_count' => count($delivery_porder_detail_ids)
        );
        
    } catch (Exception $e) {
        $this->db->trans_rollback();
        return array(
            'success' => false,
            'message' => 'Error saving dispatch: ' . $e->getMessage()
        );
    }
}

 
public function GetDeliveryPOrderItemsForDate($porder_id, $dispatch_date) {
    $this->db->select("
        dpd.idtbl_delivery_porder_detail,
        dpd.pallet_type_id,
        dpd.quantity,
        dpd.item_date,
        dpd.date_status,
        dpd.notes,
        dpd.delivery_location_id,
        dpd.delivery_location_name,
        dpd.status as item_status,
        pt.pallet_name,
        pt.length,
        pt.width,
        COALESCE(SUM(fs.available_qty), 0) as available_qty,
        GROUP_CONCAT(CONCAT(fs.location_id, ':', lm.location_name, '(', fs.available_qty, ')') SEPARATOR '|') as stock_locations,
        cdl.location_name as delivery_location_full_name,
        cdl.address_line_01,
        cdl.address_line_02,
        cdl.address_line_03,
        cdl.city
    ");
    
    $this->db->from('tbl_delivery_porder_detail dpd');
    $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = dpd.pallet_type_id', 'left');
    $this->db->join('tbl_customer_delivery_locations cdl', 'cdl.id = dpd.delivery_location_id', 'left');
    $this->db->join('tbl_finish_stock fs', 'fs.pallet_type_id = dpd.pallet_type_id AND fs.available_qty > 0', 'left');
    $this->db->join('tbl_location_master lm', 'lm.idtbl_location = fs.location_id', 'left');
    $this->db->where('dpd.tbl_delivery_porder_idtbl_delivery_porder', $porder_id);
    
    // CRITICAL: Only show items for the selected date
    $this->db->where('dpd.item_date', $dispatch_date);
    
    // CRITICAL: Only show active items (not deleted)
    $this->db->where('dpd.status', 1); // 1 = Active
    
    // CRITICAL: Show both Active (1) and Changed (2) date statuses
    $this->db->where_in('dpd.date_status', [1, 2]);
    
    $this->db->group_by('dpd.idtbl_delivery_porder_detail');
    $this->db->group_by('pt.idtbl_pallet_types');
    $this->db->group_by('cdl.id');
    
    $query = $this->db->get();
    $results = $query->result_array();
    
    return array(
        'success' => true,
        'data' => $results,
        'count' => count($results)
    );
}
    public function UpdateDeliveryPOrderDate($delivery_porder_detail_id, $new_date, $dispatch_id = null, $reason = null) {
    $this->db->trans_start();
    
    try {
        $currentDateTime = date('Y-m-d H:i:s');
        
        // Get the original record
        $this->db->select('item_date, date_status');
        $this->db->from('tbl_delivery_porder_detail');
        $this->db->where('idtbl_delivery_porder_detail', $delivery_porder_detail_id);
        $original = $this->db->get()->row();
        
        if (!$original) {
            throw new Exception('Delivery PO detail not found!');
        }
        
        // ========== FIX: Save the change history ==========
        $history_data = array(
            'delivery_porder_detail_id' => $delivery_porder_detail_id,
            'original_date' => $original->item_date,
            'changed_date' => $new_date,
            'dispatch_id' => $dispatch_id,
            'reason' => $reason,
            'changed_by' => $this->session->userdata('user_id') ?: null,
            'insertdatetime' => $currentDateTime
        );
        
        $this->db->insert('tbl_delivery_porder_changed_date', $history_data);
        
        // ========== FIX: UPDATE date_status TO 02 ==========
        // Update the original record with date_status = 2 (Changed)
        $update_data = array(
            'item_date' => $new_date,
            'date_status' => 2, // CRITICAL: Set to 2 for Changed
            'updatedatetime' => $currentDateTime
        );
        
        $this->db->where('idtbl_delivery_porder_detail', $delivery_porder_detail_id);
        $update_result = $this->db->update('tbl_delivery_porder_detail', $update_data);
        
        if (!$update_result) {
            throw new Exception('Database update failed: ' . $this->db->error());
        }
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            throw new Exception('Transaction failed!');
        }
        
        return array(
            'success' => true,
            'message' => 'Date updated successfully! Date status set to 02 (Changed).',
            'original_date' => $original->item_date,
            'new_date' => $new_date,
            'date_status' => 2 // Return new status
        );
        
    } catch (Exception $e) {
        $this->db->trans_rollback();
        return array(
            'success' => false,
            'message' => 'Error updating date: ' . $e->getMessage()
        );
    }
}
   

    // ==================================================
    // NEW FUNCTIONS FOR DATE FILTERS AND STATUS UPDATES
    // ==================================================

    public function GetPOOrdersByDate($customer_id, $selected_date) {
        $this->db->select("
            po.idtbl_po_order,
            po.po_no,
            po.po_date,
            po.status,
            CONCAT(po.po_no, ' - ', DATE_FORMAT(po.po_date, '%d-%m-%Y'), 
                   ' (Status: ', CASE po.status 
                        WHEN 1 THEN 'Active' 
                        WHEN 2 THEN 'Completed'
                        WHEN 3 THEN 'Cancelled'
                        WHEN 4 THEN 'Deleted'
                        WHEN 5 THEN 'Havedo'
                        ELSE 'Unknown'
                   END, ')') as display_text
        ");
        
        $this->db->from('tbl_po_order po');
        $this->db->where('po.customer_id', $customer_id);
        $this->db->where_in('po.status', [1, 5]); // Active or Havedo
        
        // Filter by po_date if provided
        if (!empty($selected_date)) {
            $this->db->where('DATE(po.po_date)', $selected_date);
        }
        
        $this->db->order_by('po.po_date', 'DESC');
        $this->db->order_by('po.po_no', 'DESC');
        
        $query = $this->db->get();
        $results = $query->result_array();
        
        return array(
            'success' => true,
            'data' => $results,
            'count' => count($results)
        );
    }

    public function UpdatePOrderStatus($porder_ids, $new_status) {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            $porder_ids_array = explode(',', $porder_ids);
            
            // Update tbl_delivery_porder status
            $this->db->where_in('idtbl_delivery_porder', $porder_ids_array);
            $this->db->update('tbl_delivery_porder', array(
                'status' => $new_status,
                'updatedatetime' => $currentDateTime
            ));
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Failed to update PO reference status!');
            }
            
            return array(
                'success' => true,
                'message' => 'PO Reference(s) status updated to ' . $new_status . ' (Dispatched)',
                'updated_count' => count($porder_ids_array)
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error updating PO reference status: ' . $e->getMessage()
            );
        }
    }

    public function UpdatePOOrderStatus($po_order_ids, $new_status) {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            $po_order_ids_array = explode(',', $po_order_ids);
            
            // Update tbl_po_order status
            $this->db->where_in('idtbl_po_order', $po_order_ids_array);
            $this->db->update('tbl_po_order', array(
                'status' => $new_status,
                'updatedatetime' => $currentDateTime
            ));
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Failed to update PO order status!');
            }
            
            return array(
                'success' => true,
                'message' => 'PO Order(s) status updated to ' . $new_status . ' (Dispatch)',
                'updated_count' => count($po_order_ids_array)
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error updating PO order status: ' . $e->getMessage()
            );
        }
    }

    public function GetDeliveryPOrderItemDate($delivery_porder_detail_id) {
        $this->db->select('item_date, date_status');
        $this->db->from('tbl_delivery_porder_detail');
        $this->db->where('idtbl_delivery_porder_detail', $delivery_porder_detail_id);
        
        $query = $this->db->get();
        $result = $query->row();
        
        if ($result) {
            return array(
                'success' => true,
                'item_date' => $result->item_date,
                'date_status' => $result->date_status
            );
        }
        
        return array(
            'success' => false,
            'message' => 'Delivery PO detail not found'
        );
    }

    // ==================================================
    // EXISTING FUNCTIONS WITH UPDATES FOR FILTERING
    // ==================================================

    public function GetDeliveryPOrders($customer_id) {
        $this->db->select("
            dp.idtbl_delivery_porder,
            dp.podate,
            dp.status,
            dp.confirmedstatus,
            dp.po_order_id,
            CONCAT('DPO-', dp.idtbl_delivery_porder, ' - ', DATE_FORMAT(dp.podate, '%d-%m-%Y'), 
                   ' (Status: ', CASE dp.status 
                        WHEN 1 THEN 'Active' 
                        WHEN 2 THEN 'Inactive'
                        WHEN 3 THEN 'Processing'
                        WHEN 4 THEN 'Dispatched'
                        WHEN 5 THEN 'Completed'
                        WHEN 6 THEN 'Cancelled'
                        ELSE 'Unknown'
                   END, ')') as display_text
        ");
        
        $this->db->from('tbl_delivery_porder dp');
        $this->db->where('dp.tbl_customer_idtbl_customer', $customer_id);
        $this->db->where('dp.status', 3); // Only status = 3 (Processing)
        $this->db->where('dp.confirmedstatus', 1); // Only confirmedstatus = 1 (Confirmed)
        $this->db->order_by('dp.podate', 'DESC');
        $this->db->order_by('dp.idtbl_delivery_porder', 'DESC');
        
        $query = $this->db->get();
        $results = $query->result_array();
        
        return array(
            'success' => true,
            'data' => $results
        );
    }
public function GetDeliveryPOrdersByDate($customer_id, $selected_date) {
    $this->db->select("
        dp.idtbl_delivery_porder,
        dp.podate,
        dp.status,
        dp.confirmedstatus,
        dp.po_order_id,
        CONCAT('DPO-', dp.idtbl_delivery_porder, ' - ', DATE_FORMAT(dp.podate, '%d-%m-%Y'), 
               ' (Status: ', CASE dp.status 
                    WHEN 1 THEN 'Active' 
                    WHEN 2 THEN 'Inactive'
                    WHEN 3 THEN 'Processing'
                    WHEN 4 THEN 'Dispatched'
                    WHEN 5 THEN 'Completed'
                    WHEN 6 THEN 'Cancelled'
                    ELSE 'Unknown'
               END, ', Confirmed: ', CASE dp.confirmedstatus
                    WHEN 1 THEN 'Yes'
                    ELSE 'No'
               END, ')') as display_text
    ");
        
        $this->db->from('tbl_delivery_porder dp');
        $this->db->join('tbl_delivery_porder_detail dpd', 'dpd.tbl_delivery_porder_idtbl_delivery_porder = dp.idtbl_delivery_porder', 'left');
        $this->db->where('dp.tbl_customer_idtbl_customer', $customer_id);
        $this->db->where('dp.status', 3); // Only status = 3 (Processing)
        $this->db->where('dp.confirmedstatus', 1); // Only confirmedstatus = 1 (Confirmed)
        
        // Filter by date if provided
        if (!empty($selected_date)) {
            $this->db->where("(
                dpd.item_date = '" . $this->db->escape_str($selected_date) . "' 
                OR dpd.item_date IS NULL
                OR dpd.date_status = 2
            )");
        }
        
        $this->db->group_by('dp.idtbl_delivery_porder');
        $this->db->order_by('dp.podate', 'DESC');
        $this->db->order_by('dp.idtbl_delivery_porder', 'DESC');
        
        $query = $this->db->get();
        $results = $query->result_array();
        
        return array(
            'success' => true,
            'data' => $results,
            'count' => count($results)
        );
    }

 

    public function GetDeliveryPOrderDateHistory($delivery_porder_detail_id) {
        $this->db->select("
            h.*,
            u.username as changed_by_name,
            dm.dispatch_no,
            dm.dispatch_date
        ");
        
        $this->db->from('tbl_delivery_porder_changed_date h');
        $this->db->join('tbl_delivery_porder_detail dpd', 'dpd.idtbl_delivery_porder_detail = h.delivery_porder_detail_id', 'left');
        $this->db->join('tbl_dispatch_master dm', 'dm.idtbl_dispatch_master = h.dispatch_id', 'left');
        $this->db->join('tbl_user u', 'u.idtbl_user = h.changed_by', 'left');
        $this->db->where('h.delivery_porder_detail_id', $delivery_porder_detail_id);
        $this->db->order_by('h.insertdatetime', 'DESC');
        
        $query = $this->db->get();
        $results = $query->result_array();
        
        return array(
            'success' => true,
            'data' => $results,
            'count' => count($results)
        );
    }

    // ==================================================
    // EXISTING FUNCTIONS (KEPT AS IS)
    // ==================================================

    public function UpdateDispatch($dispatch_id, $dispatch_data) {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            
            // Update dispatch master
            $dispatch_data['updatedatetime'] = $currentDateTime;
            $this->db->where('idtbl_dispatch_master', $dispatch_id);
            $this->db->where('delete_status', 0);
            
            $this->db->update('tbl_dispatch_master', $dispatch_data);
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Failed to update dispatch!');
            }
            
            // Recalculate totals
            $this->recalculateDispatchTotals($dispatch_id);
            
            return array(
                'success' => true,
                'message' => 'Dispatch updated successfully!'
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error updating dispatch: ' . $e->getMessage()
            );
        }
    }
    
    public function UpdateDispatchItems($dispatch_id, $dispatch_items) {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            
            // Get existing items for stock restoration
            $existing_items = $this->db->get_where('tbl_dispatch_items', 
                array('dispatch_master_id' => $dispatch_id, 'delete_status' => 0)
            )->result();
            
            // Restore stock for existing items
            foreach ($existing_items as $existing_item) {
                $this->restoreStockForItem($existing_item);
            }
            
            // Soft delete all existing items
            $this->db->where('dispatch_master_id', $dispatch_id);
            $this->db->update('tbl_dispatch_items', array(
                'delete_status' => 1,
                'updatedatetime' => $currentDateTime
            ));
            
            // Add new items
            $total_qty = 0;
            $total_pallets = count($dispatch_items);
            
            foreach ($dispatch_items as $item) {
                $pallet_type_id = intval($item['pallet_type_id']);
                $location_id = intval($item['location_id']);
                $quantity = intval($item['quantity']);
                $delivery_location_id = !empty($item['delivery_location_id']) ? intval($item['delivery_location_id']) : null;
                
                // Check stock availability
                $available_stock = $this->checkAvailableStock($pallet_type_id, $location_id);
                
                if ($available_stock < $quantity) {
                    throw new Exception('Insufficient stock for item: ' . 
                        $item['pallet_name'] . ' (Available: ' . $available_stock . ', Requested: ' . $quantity . ')');
                }
                
                // Insert new dispatch item
                $item_data = array(
                    'dispatch_master_id' => $dispatch_id,
                    'pallet_type_id' => $pallet_type_id,
                    'location_id' => $location_id,
                    'delivery_location_id' => $delivery_location_id,
                    'quantity' => $quantity,
                    'status' => 1,
                    'delete_status' => 0,
                    'insertdatetime' => $currentDateTime,
                    'updatedatetime' => $currentDateTime
                );
                
                $this->db->insert('tbl_dispatch_items', $item_data);
                $new_item_id = $this->db->insert_id();
                
                if (!$new_item_id) {
                    throw new Exception('Failed to save dispatch item!');
                }
                
                // Update stock
                $this->updateStockForItem($pallet_type_id, $location_id, $quantity, $dispatch_id);
                
                $total_qty += $quantity;
            }
            
            // Update dispatch master totals
            $this->db->where('idtbl_dispatch_master', $dispatch_id);
            $this->db->update('tbl_dispatch_master', array(
                'total_pallets' => $total_pallets,
                'total_qty' => $total_qty,
                'updatedatetime' => $currentDateTime
            ));
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Failed to update dispatch items!');
            }
            
            return array(
                'success' => true,
                'message' => 'Dispatch items updated successfully!',
                'total_pallets' => $total_pallets,
                'total_qty' => $total_qty
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            
            // Restore original stock if transaction failed
            if (!empty($existing_items)) {
                foreach ($existing_items as $item) {
                    $this->updateStockForItem($item->pallet_type_id, $item->location_id, $item->quantity, $dispatch_id);
                }
            }
            
            return array(
                'success' => false,
                'message' => 'Error updating dispatch items: ' . $e->getMessage()
            );
        }
    }
    
    private function restoreStockForItem($item) {
        $this->db->where('pallet_type_id', $item->pallet_type_id);
        $this->db->where('location_id', $item->location_id);
        $stock = $this->db->get('tbl_finish_stock')->row();
        
        if ($stock) {
            $new_qty = $stock->available_qty + $item->quantity;
            $this->db->where('pallet_type_id', $item->pallet_type_id);
            $this->db->where('location_id', $item->location_id);
            $this->db->update('tbl_finish_stock', array(
                'available_qty' => $new_qty,
                'updatedatetime' => date('Y-m-d H:i:s')
            ));
            
            // Add to history
            $history_data = array(
                'dispatch_master_id' => $item->dispatch_master_id,
                'pallet_type_id' => $item->pallet_type_id,
                'location_id' => $item->location_id,
                'qty_before' => $stock->available_qty,
                'qty_dispatched' => -$item->quantity,
                'qty_after' => $new_qty,
                'action_type' => 'UPDATE_RESTORE',
                'remarks' => 'Dispatch update - stock restored',
                'insertdatetime' => date('Y-m-d H:i:s')
            );
            
            $this->db->insert('tbl_dispatch_stock_history', $history_data);
        }
    }
    
    private function updateStockForItem($pallet_type_id, $location_id, $quantity, $dispatch_id) {
        $this->db->where('pallet_type_id', $pallet_type_id);
        $this->db->where('location_id', $location_id);
        $stock = $this->db->get('tbl_finish_stock')->row();
        
        if ($stock) {
            $new_qty = $stock->available_qty - $quantity;
            $this->db->where('pallet_type_id', $pallet_type_id);
            $this->db->where('location_id', $location_id);
            $this->db->update('tbl_finish_stock', array(
                'available_qty' => $new_qty,
                'updatedatetime' => date('Y-m-d H:i:s')
            ));
            
            // Add to history
            $history_data = array(
                'dispatch_master_id' => $dispatch_id,
                'pallet_type_id' => $pallet_type_id,
                'location_id' => $location_id,
                'qty_before' => $stock->available_qty,
                'qty_dispatched' => $quantity,
                'qty_after' => $new_qty,
                'action_type' => 'UPDATE_DISPATCH',
                'remarks' => 'Dispatch update - stock dispatched',
                'insertdatetime' => date('Y-m-d H:i:s')
            );
            
            $this->db->insert('tbl_dispatch_stock_history', $history_data);
        }
    }
    
    private function checkAvailableStock($pallet_type_id, $location_id) {
        $this->db->where('pallet_type_id', $pallet_type_id);
        $this->db->where('location_id', $location_id);
        $stock = $this->db->get('tbl_finish_stock')->row();
        
        return $stock ? $stock->available_qty : 0;
    }
    
    private function recalculateDispatchTotals($dispatch_id) {
        // Calculate total quantity
        $this->db->select('SUM(quantity) as total_qty, COUNT(*) as total_items');
        $this->db->from('tbl_dispatch_items');
        $this->db->where('dispatch_master_id', $dispatch_id);
        $this->db->where('delete_status', 0);
        $totals = $this->db->get()->row();
        
        // Update dispatch master
        $this->db->where('idtbl_dispatch_master', $dispatch_id);
        $this->db->update('tbl_dispatch_master', array(
            'total_qty' => $totals->total_qty ?: 0,
            'total_pallets' => $totals->total_items ?: 0,
            'updatedatetime' => date('Y-m-d H:i:s')
        ));
    }
    
    public function GetDispatchById($id) {
        $this->db->select("
            dm.*,
            cm.customer_name,
            cm.address,
            cm.phone,
            cm.contact_person
        ");
        
        $this->db->from('tbl_dispatch_master dm');
        $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = dm.customer_id', 'left');
        $this->db->where('dm.idtbl_dispatch_master', $id);
        $this->db->where('dm.delete_status', 0);
        
        $dispatch = $this->db->get()->row();
        
        if ($dispatch) {
            // Get dispatch items
            $this->db->select("
                di.*,
                pt.pallet_name,
                pt.length,
                pt.width,
                lm.location_name,
                cdl.location_name as delivery_location_name,
                cdl.address_line_01 as delivery_address_line_01,
                cdl.address_line_02 as delivery_address_line_02,
                cdl.address_line_03 as delivery_address_line_03,
                cdl.city as delivery_city
            ");
            
            $this->db->from('tbl_dispatch_items di');
            $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = di.pallet_type_id', 'left');
            $this->db->join('tbl_location_master lm', 'lm.idtbl_location = di.location_id', 'left');
            $this->db->join('tbl_customer_delivery_locations cdl', 'cdl.id = di.delivery_location_id', 'left');
            $this->db->where('di.dispatch_master_id', $id);
            $this->db->where('di.delete_status', 0);
            $this->db->order_by('di.idtbl_dispatch_items', 'ASC');
            
            $items = $this->db->get()->result();
            $dispatch->items = $items;
        }
        
        return $dispatch;
    }
    
    public function GetPOOrders($customer_id) {
        $this->db->select("
            po.idtbl_po_order,
            po.po_no,
            po.po_date,
            po.status,
            CONCAT(po.po_no, ' - ', DATE_FORMAT(po.po_date, '%d-%m-%Y'), 
                   ' (Status: ', CASE po.status 
                        WHEN 1 THEN 'Active' 
                        WHEN 2 THEN 'Completed'
                        WHEN 3 THEN 'Cancelled'
                        WHEN 4 THEN 'Deleted'
                        WHEN 5 THEN 'Havedo'
                        ELSE 'Unknown'
                   END, ')') as display_text
        ");
        
        $this->db->from('tbl_po_order po');
        $this->db->where('po.customer_id', $customer_id);
        $this->db->where_in('po.status', [1, 5]); // Active or Havedo
        $this->db->order_by('po.po_date', 'DESC');
        $this->db->order_by('po.po_no', 'DESC');
        
        $query = $this->db->get();
        return array(
            'success' => true,
            'data' => $query->result_array()
        );
    }
    
    public function GetCustomers() {
        $this->db->select('idtbl_customer_master, customer_name');
        $this->db->from('tbl_customer_master');
        $this->db->where('status', 1);
        $this->db->order_by('customer_name', 'ASC');
        return $this->db->get();
    }
    
    public function GetCustomerDeliveryLocations($customer_id) {
        $this->db->select("
            id,
            location_name,
            address_line_01,
            address_line_02,
            address_line_03,
            city,
            is_default
        ");
        
        $this->db->from('tbl_customer_delivery_locations');
        $this->db->where('customer_id', $customer_id);
        $this->db->where('status', 1);
        $this->db->order_by('is_default', 'DESC');
        $this->db->order_by('location_name', 'ASC');
        
        $query = $this->db->get();
        return array(
            'success' => true,
            'data' => $query->result_array()
        );
    }
    
    public function GetAvailableStock($pallet_type_id = null, $location_id = null, $search = null) {
        $this->db->select("
            fs.idtbl_finish_stock,
            fs.pallet_type_id,
            fs.location_id,
            fs.available_qty,
            pt.pallet_name,
            pt.length,
            pt.width,
            lm.location_name
        ");
        
        $this->db->from('tbl_finish_stock fs');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = fs.pallet_type_id AND pt.status = 1', 'left');
        $this->db->join('tbl_location_master lm', 'lm.idtbl_location = fs.location_id AND lm.status = 1', 'left');
        $this->db->where('fs.available_qty >', 0);
        
        if (!empty($pallet_type_id) && $pallet_type_id != 'all') {
            $this->db->where('fs.pallet_type_id', $pallet_type_id);
        }
        
        if (!empty($location_id) && $location_id != 'all') {
            $this->db->where('fs.location_id', $location_id);
        }
        
        if (!empty($search)) {
            $search = $this->db->escape_like_str($search);
            $this->db->group_start();
            $this->db->like('pt.pallet_name', $search);
            $this->db->or_like('lm.location_name', $search);
            $this->db->group_end();
        }
        
        $this->db->order_by('pt.pallet_name', 'ASC');
        $this->db->order_by('lm.location_name', 'ASC');
        
        $query = $this->db->get();
        $results = $query->result_array();
        
        return array(
            'success' => true,
            'data' => $results
        );
    }

   
    // Add this to your Dispatchinfo model
public function UpdateDeliveryPOrderDateFromModal($delivery_porder_detail_id, $new_date, $porder_id = null, $reason = null) {
    $this->db->trans_start();
    
    try {
        $currentDateTime = date('Y-m-d H:i:s');
        
        // Get the original record
        $this->db->select('item_date, date_status');
        $this->db->from('tbl_delivery_porder_detail');
        $this->db->where('idtbl_delivery_porder_detail', $delivery_porder_detail_id);
        $original = $this->db->get()->row();
        
        if (!$original) {
            throw new Exception('Delivery PO detail not found!');
        }
        
        // Save the change history
        $history_data = array(
            'delivery_porder_detail_id' => $delivery_porder_detail_id,
            'original_date' => $original->item_date,
            'changed_date' => $new_date,
            'dispatch_id' => null, // Will be updated when dispatch is saved
            'reason' => $reason,
            'changed_by' => $this->session->userdata('user_id') ?: null,
            'insertdatetime' => $currentDateTime
        );
        
        $this->db->insert('tbl_delivery_porder_changed_date', $history_data);
        
        // Update the original record
        $update_data = array(
            'item_date' => $new_date,
            'date_status' => 2, // Changed
            'updatedatetime' => $currentDateTime
        );
        
        $this->db->where('idtbl_delivery_porder_detail', $delivery_porder_detail_id);
        $this->db->update('tbl_delivery_porder_detail', $update_data);
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            throw new Exception('Failed to update date!');
        }
        
        return array(
            'success' => true,
            'message' => 'Date updated successfully!',
            'original_date' => $original->item_date,
            'new_date' => $new_date,
            'date_status' => 2
        );
        
    } catch (Exception $e) {
        $this->db->trans_rollback();
        return array(
            'success' => false,
            'message' => 'Error updating date: ' . $e->getMessage()
        );
    }
}




    // ==================================================
    // DISPATCH LIST DATATABLE FUNCTION
    // ==================================================
    
    public function GetDispatchListDatatable($start, $length, $search, $order, $global_search, $start_date, $end_date, $customer_filter, $status_filter) {
        try {
            // Get total records count
            $this->db->select('COUNT(*) as total');
            $this->db->from('tbl_dispatch_master dm');
            $this->db->where('dm.delete_status', 0);
            $total_records_query = $this->db->get();
            $total_records = $total_records_query->row()->total;
            
            // Main query with filters
            $this->db->select("
                dm.idtbl_dispatch_master,
                dm.dispatch_no,
                DATE(dm.dispatch_date) as dispatch_date,
                cm.customer_name,
                cm.phone as customer_phone,
                dm.vehicle_no,
                dm.driver_name,
                dm.total_pallets,
                dm.total_qty,
                dm.status,
                dm.insertdatetime,
                dm.remarks,
                dm.po_order_id,
                dm.porder_id
            ");
            
            $this->db->from('tbl_dispatch_master dm');
            $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = dm.customer_id', 'left');
            $this->db->where('dm.delete_status', 0);
            
            // Apply global search
            if (!empty($global_search)) {
                $this->db->group_start();
                $this->db->like('dm.dispatch_no', $global_search);
                $this->db->or_like('cm.customer_name', $global_search);
                $this->db->or_like('dm.vehicle_no', $global_search);
                $this->db->or_like('dm.driver_name', $global_search);
                $this->db->or_like('cm.phone', $global_search);
                $this->db->or_like('dm.remarks', $global_search);
                $this->db->group_end();
            }
            
            // Apply date filter
            if (!empty($start_date)) {
                $this->db->where('DATE(dm.dispatch_date) >=', $start_date);
            }
            if (!empty($end_date)) {
                $this->db->where('DATE(dm.dispatch_date) <=', $end_date);
            }
            
            // Apply customer filter
            if (!empty($customer_filter) && $customer_filter != 'all') {
                $this->db->where('dm.customer_id', $customer_filter);
            }
            
            // Apply status filter
            if (!empty($status_filter) && $status_filter != 'all') {
                $this->db->where('dm.status', $status_filter);
            }
            
            // Get filtered count
            $filtered_query = $this->db->get();
            $total_filtered = $filtered_query->num_rows();
            
            // Re-run query with DataTables search
            $this->db->select("
                dm.idtbl_dispatch_master,
                dm.dispatch_no,
                DATE(dm.dispatch_date) as dispatch_date,
                cm.customer_name,
                cm.phone as customer_phone,
                dm.vehicle_no,
                dm.driver_name,
                dm.total_pallets,
                dm.total_qty,
                dm.status,
                dm.insertdatetime,
                dm.remarks,
                dm.po_order_id,
                dm.porder_id
            ");
            
            $this->db->from('tbl_dispatch_master dm');
            $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = dm.customer_id', 'left');
            $this->db->where('dm.delete_status', 0);
            
            // Re-apply filters
            if (!empty($global_search)) {
                $this->db->group_start();
                $this->db->like('dm.dispatch_no', $global_search);
                $this->db->or_like('cm.customer_name', $global_search);
                $this->db->or_like('dm.vehicle_no', $global_search);
                $this->db->or_like('dm.driver_name', $global_search);
                $this->db->or_like('cm.phone', $global_search);
                $this->db->or_like('dm.remarks', $global_search);
                $this->db->group_end();
            }
            
            if (!empty($start_date)) {
                $this->db->where('DATE(dm.dispatch_date) >=', $start_date);
            }
            if (!empty($end_date)) {
                $this->db->where('DATE(dm.dispatch_date) <=', $end_date);
            }
            
            if (!empty($customer_filter) && $customer_filter != 'all') {
                $this->db->where('dm.customer_id', $customer_filter);
            }
            
            if (!empty($status_filter) && $status_filter != 'all') {
                $this->db->where('dm.status', $status_filter);
            }
            
            // Apply DataTables column search
            if (!empty($search['value'])) {
                $search_value = $this->db->escape_like_str($search['value']);
                $this->db->group_start();
                $this->db->like('dm.dispatch_no', $search_value);
                $this->db->or_like('cm.customer_name', $search_value);
                $this->db->or_like('dm.vehicle_no', $search_value);
                $this->db->or_like('dm.driver_name', $search_value);
                $this->db->or_like('dm.remarks', $search_value);
                $this->db->group_end();
            }
            
            // Apply ordering
            if (!empty($order)) {
                $order_column_index = intval($order[0]['column']);
                $order_dir = $order[0]['dir'];
                
                $columns = array(
                    0 => 'dm.dispatch_no',
                    1 => 'dm.dispatch_date',
                    2 => 'cm.customer_name',
                    3 => 'dm.vehicle_no',
                    4 => 'dm.driver_name',
                    5 => 'dm.total_qty',
                    6 => 'dm.status',
                    7 => 'dm.insertdatetime'
                );
                
                if (isset($columns[$order_column_index])) {
                    $this->db->order_by($columns[$order_column_index], $order_dir);
                } else {
                    $this->db->order_by('dm.insertdatetime', 'DESC');
                }
            } else {
                $this->db->order_by('dm.insertdatetime', 'DESC');
            }
            
            // Apply pagination
            if ($length != -1) {
                $this->db->limit($length, $start);
            }
            
            $query = $this->db->get();
            $data = $query->result_array();
            
            // Format the data for DataTables
            $formatted_data = array();
            foreach ($data as $row) {
                // Format PO references
                $po_references = $this->formatPOReferences($row['po_order_id'], $row['porder_id']);
                
                // Generate action buttons with TWO PDF buttons
                $actions = $this->generateActionButtons($row['idtbl_dispatch_master'], $row['dispatch_no']);
                
                // Format status badge
                $status_badge = $this->getStatusBadge($row['status']);
                
                $formatted_data[] = array(
                    'DT_RowId' => 'row_' . $row['idtbl_dispatch_master'],
                    'dispatch_no' => '<a href="' . base_url('Dispatch/ViewDispatch/' . $row['idtbl_dispatch_master']) . '" class="text-primary font-weight-bold">' . $row['dispatch_no'] . '</a>',
                    'dispatch_date' => date('Y-m-d', strtotime($row['dispatch_date'])),
                    'customer_name' => $row['customer_name'] . '<br><small class="text-muted">' . $row['customer_phone'] . '</small>',
                    'vehicle_no' => $row['vehicle_no'] ?: '<span class="text-muted">N/A</span>',
                    'driver_name' => $row['driver_name'] ?: '<span class="text-muted">N/A</span>',
                    'total_qty' => '<span class="badge badge-info">' . $row['total_qty'] . '</span>',
                    'status' => $status_badge,
                    'insertdatetime' => date('Y-m-d H:i', strtotime($row['insertdatetime'])),
                    'po_references' => $po_references,
                    'actions' => $actions
                );
            }
            
            return array(
                'data' => $formatted_data,
                'total_records' => $total_records,
                'total_filtered' => $total_filtered
            );
            
        } catch (Exception $e) {
            return array(
                'data' => array(),
                'total_records' => 0,
                'total_filtered' => 0,
                'error' => $e->getMessage()
            );
        }
    }
    
    // ==================================================
    // HELPER FUNCTIONS FOR DATATABLE
    // ==================================================
    
    private function getStatusBadge($status) {
        $status_text = '';
        $badge_class = '';
        
        switch(intval($status)) {
            case 1:
                $status_text = 'Active';
                $badge_class = 'badge-primary';
                break;
            case 2:
                $status_text = 'In Process';
                $badge_class = 'badge-info';
                break;
            case 3:
                $status_text = 'Invoiced';
                $badge_class = 'badge-success';
                break;
            case 4:
                $status_text = 'Dispatched';
                $badge_class = 'badge-warning';
                break;
            case 5:
                $status_text = 'Delivered';
                $badge_class = 'badge-success';
                break;
            case 6:
                $status_text = 'Cancelled';
                $badge_class = 'badge-danger';
                break;
            case 7:
                $status_text = 'Deleted';
                $badge_class = 'badge-dark';
                break;
            default:
                $status_text = 'Unknown';
                $badge_class = 'badge-secondary';
        }
        
        return '<span class="badge ' . $badge_class . '">' . $status_text . '</span>';
    }
    
    private function formatPOReferences($po_order_id, $porder_id) {
        $references = '';
        
        if (!empty($po_order_id)) {
            $po_orders = explode(',', $po_order_id);
            foreach ($po_orders as $po) {
                $references .= '<span class="badge badge-info mr-1 mb-1">PO-' . $po . '</span>';
            }
        }
        
        if (!empty($porder_id)) {
            $po_refs = explode(',', $porder_id);
            foreach ($po_refs as $ref) {
                $references .= '<span class="badge badge-warning mr-1 mb-1">REF-' . $ref . '</span>';
            }
        }
        
        return empty($references) ? '<span class="text-muted">-</span>' : $references;
    }
    
    private function generateActionButtons($dispatch_id, $dispatch_no) {
        // TWO SEPARATE PDF BUTTONS - Advice Note and Delivery Note
        $buttons = '
        <div class="btn-group btn-group-sm" role="group">
            <button type="button" class="btn btn-info btn-view" data-id="' . $dispatch_id . '" title="View Details">
                <i class="fas fa-eye"></i>
            </button>
            <button type="button" class="btn btn-warning btn-edit" data-id="' . $dispatch_id . '" title="Edit Dispatch">
                <i class="fas fa-edit"></i>
            </button>
            <button type="button" class="btn btn-success btn-advice-pdf" data-id="' . $dispatch_id . '" data-no="' . $dispatch_no . '" title="Download Advice Note PDF">
                <i class="fas fa-file-alt"></i>
            </button>
            <button type="button" class="btn btn-primary btn-delivery-pdf" data-id="' . $dispatch_id . '" data-no="' . $dispatch_no . '" title="Download Delivery Note PDF">
                <i class="fas fa-truck"></i>
            </button>
            <button type="button" class="btn btn-danger btn-delete" data-id="' . $dispatch_id . '" title="Delete Dispatch">
                <i class="fas fa-trash"></i>
            </button>
        </div>';
        
        return $buttons;
    }
    
    // ==================================================
    // OTHER FUNCTIONS REMAIN THE SAME
    // ==================================================
    
    public function GetDispatchSummary($start_date = null, $end_date = null, $customer_id = null) {
        $this->db->select("
            COUNT(*) as total_dispatch,
            SUM(CASE WHEN status IN (1,2,3) THEN 1 ELSE 0 END) as total_pending,
            SUM(CASE WHEN status = 4 THEN 1 ELSE 0 END) as total_dispatched,
            SUM(CASE WHEN status = 5 THEN 1 ELSE 0 END) as total_delivered,
            SUM(CASE WHEN DATE(dispatch_date) = CURDATE() THEN 1 ELSE 0 END) as today_dispatch
        ");
        
        $this->db->from('tbl_dispatch_master');
        $this->db->where('delete_status', 0);
        
        if (!empty($start_date)) {
            $this->db->where('DATE(dispatch_date) >=', $start_date);
        }
        
        if (!empty($end_date)) {
            $this->db->where('DATE(dispatch_date) <=', $end_date);
        }
        
        if (!empty($customer_id)) {
            $this->db->where('customer_id', $customer_id);
        }
        
        $query = $this->db->get();
        $result = $query->row();
        
        return array(
            'success' => true,
            'data' => $result
        );
    }
    
 

    private function processDispatchItem($dispatch_master_id, $item, $currentDateTime) {
        $pallet_type_id = intval($item['pallet_type_id']);
        $location_id = intval($item['location_id']);
        $quantity = intval($item['quantity']);
        $delivery_location_id = !empty($item['delivery_location_id']) ? intval($item['delivery_location_id']) : null;
        
        // Check available stock
        $this->db->where('pallet_type_id', $pallet_type_id);
        $this->db->where('location_id', $location_id);
        $stock = $this->db->get('tbl_finish_stock')->row();
        
        if (!$stock) {
            throw new Exception('No stock available for pallet type ID ' . $pallet_type_id . ' at location ID ' . $location_id);
        }
        
        if ($stock->available_qty < $quantity) {
            throw new Exception('Insufficient stock for pallet: ' . 
                ($item['pallet_name'] ?? 'Unknown') . 
                ' at ' . ($item['location_name'] ?? 'Unknown') . 
                ' (Available: ' . $stock->available_qty . ', Requested: ' . $quantity . ')');
        }
        
        // Insert dispatch item
        $item_data = array(
            'dispatch_master_id' => $dispatch_master_id,
            'pallet_type_id' => $pallet_type_id,
            'location_id' => $location_id,
            'delivery_location_id' => $delivery_location_id,
            'quantity' => $quantity,
            'status' => 1,
            'delete_status' => 0,
            'insertdatetime' => $currentDateTime,
            'updatedatetime' => $currentDateTime
        );
        
        $this->db->insert('tbl_dispatch_items', $item_data);
        $dispatch_item_id = $this->db->insert_id();
        
        if (!$dispatch_item_id) {
            throw new Exception('Failed to save dispatch item!');
        }
        
        // Update finish stock
        $new_qty = $stock->available_qty - $quantity;
        $this->db->where('pallet_type_id', $pallet_type_id);
        $this->db->where('location_id', $location_id);
        $this->db->update('tbl_finish_stock', array(
            'available_qty' => $new_qty,
            'updatedatetime' => $currentDateTime
        ));
        
        // Add to dispatch stock history
        $history_data = array(
            'dispatch_master_id' => $dispatch_master_id,
            'pallet_type_id' => $pallet_type_id,
            'location_id' => $location_id,
            'qty_before' => $stock->available_qty,
            'qty_dispatched' => $quantity,
            'qty_after' => $new_qty,
            'action_type' => 'DISPATCH',
            'remarks' => 'Initial dispatch',
            'insertdatetime' => $currentDateTime
        );
        
        $this->db->insert('tbl_dispatch_stock_history', $history_data);
        
        return $dispatch_item_id;
    }
    
    public function DeleteDispatch($dispatch_id) {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            
            // Get dispatch items for stock restoration
            $this->db->select('*');
            $this->db->from('tbl_dispatch_items');
            $this->db->where('dispatch_master_id', $dispatch_id);
            $this->db->where('delete_status', 0);
            $items = $this->db->get()->result();
            
            // Restore stock for each item
            foreach ($items as $item) {
                $this->db->where('pallet_type_id', $item->pallet_type_id);
                $this->db->where('location_id', $item->location_id);
                $stock = $this->db->get('tbl_finish_stock')->row();
                
                if ($stock) {
                    $new_qty = $stock->available_qty + $item->quantity;
                    $this->db->where('pallet_type_id', $item->pallet_type_id);
                    $this->db->where('location_id', $item->location_id);
                    $this->db->update('tbl_finish_stock', array(
                        'available_qty' => $new_qty,
                        'updatedatetime' => $currentDateTime
                    ));
                    
                    // Add to history
                    $history_data = array(
                        'dispatch_master_id' => $dispatch_id,
                        'pallet_type_id' => $item->pallet_type_id,
                        'location_id' => $item->location_id,
                        'qty_before' => $stock->available_qty,
                        'qty_dispatched' => -$item->quantity,
                        'qty_after' => $new_qty,
                        'action_type' => 'DELETE_RESTORE',
                        'remarks' => 'Dispatch deleted - stock restored',
                        'insertdatetime' => $currentDateTime
                    );
                    
                    $this->db->insert('tbl_dispatch_stock_history', $history_data);
                }
            }
            
            // Soft delete dispatch items
            $this->db->where('dispatch_master_id', $dispatch_id);
            $this->db->update('tbl_dispatch_items', array(
                'delete_status' => 1,
                'updatedatetime' => $currentDateTime
            ));
            
            // Soft delete dispatch master
            $this->db->where('idtbl_dispatch_master', $dispatch_id);
            $this->db->update('tbl_dispatch_master', array(
                'delete_status' => 1,
                'status' => 7,
                'updatedatetime' => $currentDateTime
            ));
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Failed to delete dispatch!');
            }
            
            return array(
                'success' => true,
                'message' => 'Dispatch deleted successfully!'
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error deleting dispatch: ' . $e->getMessage()
            );
        }
    }
    
    public function UpdateDispatchStatus($dispatch_id, $status) {
        try {
            $this->db->where('idtbl_dispatch_master', $dispatch_id);
            $this->db->update('tbl_dispatch_master', array(
                'status' => $status,
                'updatedatetime' => date('Y-m-d H:i:s')
            ));
            
            return array(
                'success' => true,
                'message' => 'Dispatch status updated successfully!'
            );
            
        } catch (Exception $e) {
            return array(
                'success' => false,
                'message' => 'Error updating status: ' . $e->getMessage()
            );
        }
    }
    
    public function BulkUpdateStatus($dispatch_ids, $status) {
        try {
            $this->db->where_in('idtbl_dispatch_master', $dispatch_ids);
            $this->db->update('tbl_dispatch_master', array(
                'status' => $status,
                'updatedatetime' => date('Y-m-d H:i:s')
            ));
            
            $count = count($dispatch_ids);
            
            return array(
                'success' => true,
                'message' => $count . ' dispatch order(s) status updated successfully!'
            );
            
        } catch (Exception $e) {
            return array(
                'success' => false,
                'message' => 'Error updating status: ' . $e->getMessage()
            );
        }
    }
    
    public function BulkDeleteDispatch($dispatch_ids) {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            $success_count = 0;
            
            foreach ($dispatch_ids as $dispatch_id) {
                // Get dispatch items for stock restoration
                $this->db->select('*');
                $this->db->from('tbl_dispatch_items');
                $this->db->where('dispatch_master_id', $dispatch_id);
                $this->db->where('delete_status', 0);
                $items = $this->db->get()->result();
                
                // Restore stock for each item
                foreach ($items as $item) {
                    $this->db->where('pallet_type_id', $item->pallet_type_id);
                    $this->db->where('location_id', $item->location_id);
                    $stock = $this->db->get('tbl_finish_stock')->row();
                    
                    if ($stock) {
                        $new_qty = $stock->available_qty + $item->quantity;
                        $this->db->where('pallet_type_id', $item->pallet_type_id);
                        $this->db->where('location_id', $item->location_id);
                        $this->db->update('tbl_finish_stock', array(
                            'available_qty' => $new_qty,
                            'updatedatetime' => $currentDateTime
                        ));
                    }
                }
                
                // Soft delete dispatch items
                $this->db->where('dispatch_master_id', $dispatch_id);
                $this->db->update('tbl_dispatch_items', array(
                    'delete_status' => 1,
                    'updatedatetime' => $currentDateTime
                ));
                
                // Soft delete dispatch master
                $this->db->where('idtbl_dispatch_master', $dispatch_id);
                $this->db->update('tbl_dispatch_master', array(
                    'delete_status' => 1,
                    'status' => 7,
                    'updatedatetime' => $currentDateTime
                ));
                
                $success_count++;
            }
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed!');
            }
            
            return array(
                'success' => true,
                'message' => $success_count . ' dispatch order(s) deleted successfully!'
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error deleting dispatches: ' . $e->getMessage()
            );
        }
    }
    
    public function GenerateDispatchNo() {
        $year = date('Y');
        $month = date('m');
        
        $this->db->select('dispatch_no');
        $this->db->from('tbl_dispatch_master');
        $this->db->like('dispatch_no', 'DISP-' . $year . $month, 'after');
        $this->db->order_by('idtbl_dispatch_master', 'DESC');
        $this->db->limit(1);
        
        $result = $this->db->get();
        
        if($result->num_rows() > 0){
            $lastNumber = $result->row()->dispatch_no;
            $lastSeq = intval(substr($lastNumber, -3));
            $newSeq = str_pad($lastSeq + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newSeq = '001';
        }
        
        $dispatchNo = 'DISP-' . $year . $month . $newSeq;
        
        return array(
            'success' => true,
            'dispatch_no' => $dispatchNo
        );
    }
    


    public function GetDispatchListSimple($global_search = '', $start_date = '', $end_date = '', $customer_filter = '', $status_filter = '') {
    try {
        $this->db->select("
            dm.idtbl_dispatch_master,
            dm.dispatch_no,
            DATE(dm.dispatch_date) as dispatch_date,
            cm.customer_name,
            dm.vehicle_no,
            dm.driver_name,
            dm.total_pallets,
            dm.total_qty,
            dm.status,
            dm.insertdatetime,
            dm.remarks,
            dm.po_order_id,
            dm.porder_id
        ");
        
        $this->db->from('tbl_dispatch_master dm');
        $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = dm.customer_id', 'left');
        $this->db->where('dm.delete_status', 0);
        
        // Apply global search
        if (!empty($global_search)) {
            $this->db->group_start();
            $this->db->like('dm.dispatch_no', $global_search);
            $this->db->or_like('cm.customer_name', $global_search);
            $this->db->or_like('dm.vehicle_no', $global_search);
            $this->db->or_like('dm.driver_name', $global_search);
            $this->db->or_like('dm.remarks', $global_search);
            $this->db->group_end();
        }
        
        // Apply date filter
        if (!empty($start_date)) {
            $this->db->where('DATE(dm.dispatch_date) >=', $start_date);
        }
        if (!empty($end_date)) {
            $this->db->where('DATE(dm.dispatch_date) <=', $end_date);
        }
        
        // Apply customer filter
        if (!empty($customer_filter) && $customer_filter != 'all') {
            $this->db->where('dm.customer_id', $customer_filter);
        }
        
        // Apply status filter
        if (!empty($status_filter) && $status_filter != 'all') {
            $this->db->where('dm.status', $status_filter);
        }
        
        $this->db->order_by('dm.insertdatetime', 'DESC');
        
        $query = $this->db->get();
        $data = $query->result_array();
        
        // Get total count
        $this->db->select('COUNT(*) as total');
        $this->db->from('tbl_dispatch_master dm');
        $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = dm.customer_id', 'left');
        $this->db->where('dm.delete_status', 0);
        
        // Reapply filters for count
        if (!empty($global_search)) {
            $this->db->group_start();
            $this->db->like('dm.dispatch_no', $global_search);
            $this->db->or_like('cm.customer_name', $global_search);
            $this->db->or_like('dm.vehicle_no', $global_search);
            $this->db->or_like('dm.driver_name', $global_search);
            $this->db->or_like('dm.remarks', $global_search);
            $this->db->group_end();
        }
        
        if (!empty($start_date)) {
            $this->db->where('DATE(dm.dispatch_date) >=', $start_date);
        }
        if (!empty($end_date)) {
            $this->db->where('DATE(dm.dispatch_date) <=', $end_date);
        }
        
        if (!empty($customer_filter) && $customer_filter != 'all') {
            $this->db->where('dm.customer_id', $customer_filter);
        }
        
        if (!empty($status_filter) && $status_filter != 'all') {
            $this->db->where('dm.status', $status_filter);
        }
        
        $count_query = $this->db->get();
        $total_records = $count_query->row()->total;
        
        // Format data for DataTables
        $formatted_data = array();
        foreach ($data as $row) {
            $formatted_data[] = array(
                'idtbl_dispatch_master' => $row['idtbl_dispatch_master'],
                'dispatch_no' => $row['dispatch_no'],
                'dispatch_date' => $row['dispatch_date'],
                'customer_name' => $row['customer_name'],
                'vehicle_no' => $row['vehicle_no'],
                'driver_name' => $row['driver_name'],
                'total_pallets' => $row['total_pallets'],
                'total_qty' => $row['total_qty'],
                'status' => $row['status'],
                'insertdatetime' => $row['insertdatetime'],
                'remarks' => $row['remarks'],
                'po_order_id' => $row['po_order_id'],
                'porder_id' => $row['porder_id']
            );
        }
        
        return array(
            'data' => $formatted_data,
            'total_records' => $total_records
        );
        
    } catch (Exception $e) {
        return array(
            'data' => array(),
            'total_records' => 0,
            'error' => $e->getMessage()
        );
    }
    }
    public function GetDispatchListExport($global_search, $start_date, $end_date, $customer_filter, $status_filter) {
    $this->db->select("
        dm.dispatch_no,
        DATE(dm.dispatch_date) as dispatch_date,
        cm.customer_name,
        dm.vehicle_no,
        dm.driver_name,
        dm.total_pallets,
        dm.total_qty,
        dm.status,
        dm.insertdatetime,
        dm.remarks
    ");
    
    $this->db->from('tbl_dispatch_master dm');
    $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = dm.customer_id', 'left');
    $this->db->where('dm.delete_status', 0);
    
    if (!empty($global_search)) {
        $this->db->group_start();
        $this->db->like('dm.dispatch_no', $global_search);
        $this->db->or_like('cm.customer_name', $global_search);
        $this->db->or_like('dm.vehicle_no', $global_search);
        $this->db->or_like('dm.driver_name', $global_search);
        $this->db->group_end();
    }
    
    if (!empty($start_date)) {
        $this->db->where('DATE(dm.dispatch_date) >=', $start_date);
    }
    
    if (!empty($end_date)) {
        $this->db->where('DATE(dm.dispatch_date) <=', $end_date);
    }
    
    if (!empty($customer_filter) && $customer_filter !== 'all') {
        $this->db->where('dm.customer_id', $customer_filter);
    }
    
    if (!empty($status_filter) && $status_filter !== 'all') {
        $this->db->where('dm.status', $status_filter);
    }
    
    $this->db->order_by('dm.insertdatetime', 'DESC');
    
    return $this->db->get()->result();
}
   
private function updatePOOrderItemStatus($po_order_item_id, $dispatched_qty, $scheduled_qty) {
    $currentDateTime = date('Y-m-d H:i:s');
    
    // Check if column exists in the table
    $table_fields = $this->db->list_fields('tbl_po_order_items');
    
    $updateData = array();
    
    // Check for updatedatetime or updated_at column
    if (in_array('updatedatetime', $table_fields)) {
        $updateData['updatedatetime'] = $currentDateTime;
    } elseif (in_array('updated_at', $table_fields)) {
        $updateData['updated_at'] = $currentDateTime;
    }
    
    // Add notes if column exists
    if (in_array('notes', $table_fields)) {
        // Get existing notes
        $this->db->select('notes');
        $this->db->where('idtbl_po_order_items', $po_order_item_id);
        $existing_item = $this->db->get('tbl_po_order_items')->row();
        
        $noteText = "Dispatched: " . $dispatched_qty . " of " . $scheduled_qty . " on " . date('Y-m-d H:i:s');
        
        if (!empty($existing_item->notes)) {
            $updateData['notes'] = $existing_item->notes . " | " . $noteText;
        } else {
            $updateData['notes'] = $noteText;
        }
    }
    
    // Update only if we have data to update
    if (!empty($updateData)) {
        $this->db->where('idtbl_po_order_items', $po_order_item_id);
        $this->db->update('tbl_po_order_items', $updateData);
        
        return true;
    }
    
    return false;
}
    // In Disinvoiceinfo model, update this function:
public function GetCustomerDraftDispatches($customer_id) {
    try {
        $this->db->select("
            dm.idtbl_dispatch_master,
            dm.dispatch_no,
            dm.dispatch_date,
            dm.total_qty,
            dm.vehicle_no,
            dm.driver_name,
            dm.status as dispatch_status,
            dm.insertdatetime,
            cm.customer_name
        ");
        
        $this->db->from('tbl_dispatch_master dm');
        $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = dm.customer_id', 'left');
        $this->db->where('dm.customer_id', $customer_id);
        $this->db->where('dm.delete_status', 0);
        $this->db->where('dm.status', 1); // Only status 1 (Active)
        
        $query = $this->db->get();
        
        if ($query === FALSE) {
            throw new Exception('Database Error: ' . $this->db->error()['message']);
        }
        
        $data = $query->result_array();
        $count = count($data);
        
        // Check if each dispatch is already invoiced
        foreach ($data as &$item) {
            $item['invoiced_status'] = $this->CheckIfDispatchInvoiced($item['idtbl_dispatch_master']);
        }
        
        return array(
            'success' => true,
            'data' => $data,
            'count' => $count
        );
        
    } catch (Exception $e) {
        return array(
            'success' => false,
            'message' => 'Error loading dispatches: ' . $e->getMessage(),
            'data' => array(),
            'count' => 0
        );
    }
}

  
  

    // ==================================================
    // HELPER FUNCTIONS
    // ==================================================
    
 
    
    private function checkAndUpdatePOOrderStatus($po_order_id) {
        $currentDateTime = date('Y-m-d H:i:s');
        
        $this->db->select('SUM(poi.quantity) as total_quantity');
        $this->db->from('tbl_po_order_items poi');
        $this->db->where('poi.po_order_id', $po_order_id);
        $total_query = $this->db->get();
        $total_data = $total_query->row();
        $total_quantity = $total_data ? ($total_data->total_quantity || 0) : 0;
        
        $this->db->select('SUM(di.quantity) as total_dispatched');
        $this->db->from('tbl_dispatch_items di');
        $this->db->join('tbl_dispatch_master dm', 'dm.idtbl_dispatch_master = di.dispatch_master_id');
        $this->db->where('dm.po_order_id', $po_order_id);
        $this->db->where('dm.delete_status', 0);
        $this->db->where('di.delete_status', 0);
        $dispatched_query = $this->db->get();
        $dispatched_data = $dispatched_query->row();
        $total_dispatched = $dispatched_data ? ($dispatched_data->total_dispatched || 0) : 0;
        
        if ($total_dispatched >= $total_quantity && $total_quantity > 0) {
            $new_status = 2;
        } else {
            $new_status = 5;
        }
        
        $this->db->where('idtbl_po_order', $po_order_id);
        $this->db->update('tbl_po_order', array(
            'status' => $new_status,
            'updatedatetime' => $currentDateTime
        ));
    }
    
    private function updateDeliveryPOrderStatus($delivery_porder_id) {
        $currentDateTime = date('Y-m-d H:i:s');
        
        $this->db->select('SUM(dpd.quantity) as total_quantity');
        $this->db->from('tbl_delivery_porder_detail dpd');
        $this->db->where('dpd.tbl_delivery_porder_idtbl_delivery_porder', $delivery_porder_id);
        $this->db->where('dpd.status !=', 5);
        $total_query = $this->db->get();
        $total_data = $total_query->row();
        $total_quantity = $total_data ? ($total_data->total_quantity || 0) : 0;
        
        $this->db->select('SUM(di.quantity) as total_dispatched');
        $this->db->from('tbl_dispatch_items di');
        $this->db->join('tbl_dispatch_master dm', 'dm.idtbl_dispatch_master = di.dispatch_master_id');
        $this->db->where('dm.porder_id', $delivery_porder_id);
        $this->db->where('dm.delete_status', 0);
        $this->db->where('di.delete_status', 0);
        $dispatched_query = $this->db->get();
        $dispatched_data = $dispatched_query->row();
        $total_dispatched = $dispatched_data ? ($dispatched_data->total_dispatched || 0) : 0;
        
        if ($total_dispatched >= $total_quantity && $total_quantity > 0) {
            $new_status = 4;
        } else {
            $new_status = 3;
        }
        
        $this->db->where('idtbl_delivery_porder', $delivery_porder_id);
        $this->db->update('tbl_delivery_porder', array(
            'status' => $new_status,
            'updatedatetime' => $currentDateTime
        ));
    }
    
   
   
    
    public function GetPODetails($po_order_id) {
        $this->db->select("
            poi.idtbl_po_order_items,
            poi.pallet_type_id,
            poi.quantity as requested_qty,
            poi.delivery_location_id,
            poi.unit_price,
            poi.total_price,
            pt.pallet_name,
            pt.length,
            pt.width,
            COALESCE(SUM(fs.available_qty), 0) as available_qty,
            GROUP_CONCAT(CONCAT(fs.location_id, ':', lm.location_name, '(', fs.available_qty, ')') SEPARATOR '|') as stock_locations,
            cdl.location_name as delivery_location_name
        ");
        
        $this->db->from('tbl_po_order_items poi');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = poi.pallet_type_id', 'left');
        $this->db->join('tbl_customer_delivery_locations cdl', 'cdl.id = poi.delivery_location_id', 'left');
        $this->db->join('tbl_finish_stock fs', 'fs.pallet_type_id = poi.pallet_type_id AND fs.available_qty > 0', 'left');
        $this->db->join('tbl_location_master lm', 'lm.idtbl_location = fs.location_id', 'left');
        $this->db->where('poi.po_order_id', $po_order_id);
        $this->db->group_by('poi.idtbl_po_order_items');
        $this->db->group_by('pt.idtbl_pallet_types');
        $this->db->group_by('cdl.id');
        
        $query = $this->db->get();
        $results = $query->result_array();
        
        return array(
            'success' => true,
            'data' => $results,
            'po_order_id' => $po_order_id
        );
    }
    

    

    
    public function GetCustomerDetails($customer_id) {
        $this->db->select('*');
        $this->db->from('tbl_customer_master');
        $this->db->where('idtbl_customer_master', $customer_id);
        $this->db->where('status', 1);
        
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            return array(
                'success' => true,
                'data' => $query->row()
            );
        }
        
        return array(
            'success' => false,
            'message' => 'Customer not found'
        );
    }
    

    
    public function GetPalletTypes() {
        $this->db->select('*');
        $this->db->from('tbl_pallet_types');
        $this->db->where('status', 1);
        $this->db->order_by('pallet_name', 'ASC');
        return $this->db->get();
    }
    
    public function GetLocations() {
        $this->db->select('idtbl_location, location_name');
        $this->db->from('tbl_location_master');
        $this->db->where('status', 1);
        $this->db->order_by('location_name', 'ASC');
        return $this->db->get();
    }
 


}
?>
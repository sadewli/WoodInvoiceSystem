<?php
class Customerporderinfo extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Create delivery production order
     */
    public function Porderinsert()
    {
        $this->db->trans_begin();
        $userID = $this->session->userdata('userid');

        $tableData = $this->input->post('tableData');
        $orderdate = $this->input->post('orderdate');
        $inquiry_id = $this->input->post('inquiry_id');
        $customer_id = $this->input->post('customer_id');
        $po_order_id = $this->input->post('po_order_id');
        $remark = $this->input->post('remark');
        $total_qty = 0;
        $updatedatetime = date('Y-m-d H:i:s');

        try {
            // Validate required fields
            if (empty($orderdate)) {
                throw new Exception('Order date is required');
            }
            
            if (empty($customer_id)) {
                throw new Exception('Customer ID is required');
            }

            // STEP 1: Insert main delivery order
            $data = array(
                'podate' => $orderdate,
                'tbl_customer_idtbl_customer' => $customer_id,
                'inquiry_id' => !empty($inquiry_id) ? $inquiry_id : NULL,
                'po_order_id' => !empty($po_order_id) ? $po_order_id : NULL,
                'total_qty' => 0, // Will update after calculating
                'status' => 1, // Active
                'confirmedstatus' => 0, // Not confirmed
                'insertdatetime' => $updatedatetime,
                'updatedatetime' => $updatedatetime,
                'tbl_user_idtbl_user' => $userID,
                'remarks' => !empty($remark) ? $remark : NULL,
            );

            $this->db->insert('tbl_delivery_porder', $data);
            $porderid = $this->db->insert_id();

            if (!$porderid) {
                throw new Exception('Failed to create delivery order');
            }

            // STEP 2: Insert order items
            if (!empty($tableData) && is_array($tableData) && count($tableData) > 0) {
                foreach ($tableData as $index => $item) {
                    // Validate item data
                    if (empty($item['pallet_type_id']) || empty($item['quantity'])) {
                        continue; // Skip invalid items
                    }
                    
                    $item_date = !empty($item['item_date']) ? $item['item_date'] : $orderdate;
                    $pallet_type_id = intval($item['pallet_type_id']);
                    $quantity = intval($item['quantity']);
                    
                    if ($quantity <= 0) {
                        continue; // Skip items with zero or negative quantity
                    }
                    
                    // Get delivery location data
                    $delivery_location_id = !empty($item['delivery_location_id']) && $item['delivery_location_id'] !== 'null' 
                        ? intval($item['delivery_location_id']) 
                        : NULL;
                    
                    $delivery_location_name = NULL;
                    if (!empty($item['delivery_location_name']) && $item['delivery_location_name'] !== 'null') {
                        $delivery_location_name = $this->db->escape_str($item['delivery_location_name']);
                    } elseif ($delivery_location_id) {
                        // If we have location ID but no name, get it from database
                        $location = $this->db->select('location_name')
                                            ->from('tbl_customer_delivery_locations')
                                            ->where('id', $delivery_location_id)
                                            ->get()
                                            ->row();
                        if ($location) {
                            $delivery_location_name = $location->location_name;
                        }
                    }
                    
                    $total_qty += $quantity;
                    
                    $item_data = array(
                        'tbl_delivery_porder_idtbl_delivery_porder' => $porderid,
                        'pallet_type_id' => $pallet_type_id,
                        'quantity' => $quantity,
                        'item_date' => $item_date,
                        'notes' => !empty($item['notes']) ? $this->db->escape_str($item['notes']) : NULL,
                        'delivery_location_id' => $delivery_location_id,
                        'delivery_location_name' => $delivery_location_name,
                        'status' => 1, // Active status for items
                        'insertdatetime' => $updatedatetime,
                        'updatedatetime' => $updatedatetime,
                    );
                    
                    $this->db->insert('tbl_delivery_porder_detail', $item_data);
                }
            }
            
            // Update total quantity in main order
            $this->db->where('idtbl_delivery_porder', $porderid)
                    ->update('tbl_delivery_porder', ['total_qty' => $total_qty]);

            // STEP 3: Update PO order status if po_order_id exists
            if (!empty($po_order_id)) {
                $this->db->where('idtbl_po_order', $po_order_id)
                        ->where('status', 1) // Only update if currently Active
                        ->update('tbl_po_order', [
                            'status' => 2, // Completed
                            'updatedatetime' => $updatedatetime
                        ]);
            }

            $this->db->trans_commit();
            
            return [
                'status' => 1, 
                'message' => 'Delivery Order Created Successfully.', 
                'order_id' => $porderid
            ];
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return [
                'status' => 0, 
                'message' => 'Error Creating Delivery Order: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get order for edit
     */
    public function getOrderForEdit($order_id)
    {
        try {
            $order_id = intval($order_id);
            
            $this->db->select('p.*, 
                              cm.customer_name, 
                              cm.idtbl_customer_master as customer_id, 
                              cm.phone,
                              cm.address,
                              ci.idtbl_po_order as inquiry_id, 
                              ci.po_no as inquiry_po_no,
                              po.idtbl_po_order as po_order_id, 
                              po.po_no as po_order_po_no');
            $this->db->from('tbl_delivery_porder p');
            $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = p.tbl_customer_idtbl_customer', 'left');
            $this->db->join('tbl_po_order ci', 'ci.idtbl_po_order = p.inquiry_id', 'left');
            $this->db->join('tbl_po_order po', 'po.idtbl_po_order = p.po_order_id', 'left');
            $this->db->where('p.idtbl_delivery_porder', $order_id);
            $this->db->where('p.status !=', 7); // Not deleted
            
            $order = $this->db->get()->row();

            if (!$order) {
                return [
                    'status' => false, 
                    'message' => 'Order not found'
                ];
            }

            // Get order items with status
            $this->db->select('pd.*, 
                              pt.pallet_name, 
                              pt.length, 
                              pt.width,
                              CONCAT(pt.length, "×", pt.width) as size,
                              pd.delivery_location_id,
                              pd.delivery_location_name,
                              cdl.location_name,
                              cdl.address_line_01,
                              cdl.address_line_02,
                              cdl.address_line_03');
            $this->db->from('tbl_delivery_porder_detail pd');
            $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = pd.pallet_type_id', 'left');
            $this->db->join('tbl_customer_delivery_locations cdl', 'cdl.id = pd.delivery_location_id', 'left');
            $this->db->where('pd.tbl_delivery_porder_idtbl_delivery_porder', $order_id);
            $this->db->where('pd.status', 1);
            $this->db->order_by('pd.idtbl_delivery_porder_detail', 'ASC');
            $items = $this->db->get()->result();

            return [
                'status' => true,
                'order' => $order,
                'items' => $items
            ];
            
        } catch (Exception $e) {
            return [
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Update order
     */
    public function updateOrder()
    {
        $this->db->trans_begin();
        $userID = $this->session->userdata('userid');

        $order_id = $this->input->post('order_id');
        $orderdate = $this->input->post('orderdate');
        $remark = $this->input->post('remark');
        $tableData = $this->input->post('tableData');
        $total_qty = 0;
        $updatedatetime = date('Y-m-d H:i:s');

        try {
            // Validate required fields
            $order_id = intval($order_id);
            if (empty($order_id)) {
                throw new Exception('Invalid Order ID');
            }
            
            if (empty($orderdate)) {
                throw new Exception('Order date is required');
            }

            // Get current delivery order
            $current_order = $this->db->select('inquiry_id, po_order_id, status')
                                     ->from('tbl_delivery_porder')
                                     ->where('idtbl_delivery_porder', $order_id)
                                     ->where('status !=', 7) // Not deleted
                                     ->get()
                                     ->row();
            
            if (!$current_order) {
                throw new Exception('Order not found');
            }
            
            // Check if order can be edited (only Active status = 1)
            if ($current_order->status != 1) {
                throw new Exception('Only Active orders can be edited');
            }

            // Update main order
            $data = array(
                'podate' => $orderdate,
                'remarks' => !empty($remark) ? $remark : NULL,
                'updatedatetime' => $updatedatetime,
                'tbl_user_idtbl_user' => $userID
            );

            $this->db->where('idtbl_delivery_porder', $order_id);
            $this->db->where('status !=', 7);
            $this->db->update('tbl_delivery_porder', $data);

            // Delete existing items (soft delete)
            $this->db->where('tbl_delivery_porder_idtbl_delivery_porder', $order_id)
                    ->update('tbl_delivery_porder_detail', [
                        'status' => 0,
                        'updatedatetime' => $updatedatetime
                    ]);

            // Insert updated items
            if (!empty($tableData) && is_array($tableData)) {
                foreach ($tableData as $item) {
                    // Validate item data
                    if (empty($item['pallet_type_id']) || empty($item['quantity'])) {
                        continue;
                    }
                    
                    $item_date = !empty($item['item_date']) ? $item['item_date'] : $orderdate;
                    $pallet_type_id = intval($item['pallet_type_id']);
                    $quantity = intval($item['quantity']);
                    
                    if ($quantity <= 0) {
                        continue;
                    }
                    
                    $total_qty += $quantity;
                    
                    $item_data = array(
                        'tbl_delivery_porder_idtbl_delivery_porder' => $order_id,
                        'pallet_type_id' => $pallet_type_id,
                        'quantity' => $quantity,
                        'item_date' => $item_date,
                        'notes' => !empty($item['notes']) ? $this->db->escape_str($item['notes']) : NULL,
                        'delivery_location_id' => !empty($item['delivery_location_id']) ? intval($item['delivery_location_id']) : NULL,
                        'delivery_location_name' => !empty($item['delivery_location_name']) ? $this->db->escape_str($item['delivery_location_name']) : NULL,
                        'status' => 1, // Active status for items
                        'insertdatetime' => $updatedatetime,
                        'updatedatetime' => $updatedatetime,
                    );
                    
                    $this->db->insert('tbl_delivery_porder_detail', $item_data);
                }
            }
            
            // Update total quantity
            $this->db->where('idtbl_delivery_porder', $order_id)
                    ->update('tbl_delivery_porder', ['total_qty' => $total_qty]);

            $this->db->trans_commit();
            
            return [
                'status' => 1, 
                'message' => 'Order Updated Successfully'
            ];
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return [
                'status' => 0, 
                'message' => 'Error Updating Order: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get ACTIVE PO orders (status = 1)
     */
    public function getActivePOOrders()
    {
        try {
            $this->db->select('ci.idtbl_po_order as inquiry_id, 
                              ci.po_no, 
                              ci.po_date,
                              cm.idtbl_customer_master as customer_id,
                              cm.customer_name,
                              COALESCE(COUNT(cii.idtbl_po_order_items), 0) as item_count');
            $this->db->from('tbl_po_order ci');
            $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = ci.customer_id', 'left');
            $this->db->join('tbl_po_order_items cii', 'cii.po_order_id = ci.idtbl_po_order AND cii.status = 1', 'left');
            $this->db->where('ci.status', 1); // Active PO orders
            $this->db->where('ci.status !=', 7); // Not deleted
            $this->db->where('ci.status !=', 4); // Not deleted
            $this->db->group_by('ci.idtbl_po_order, cm.idtbl_customer_master, ci.po_no, ci.po_date, cm.customer_name');
            $this->db->order_by('ci.po_date', 'DESC');
            $this->db->order_by('ci.idtbl_po_order', 'DESC');
            
            return $this->db->get()->result();
            
        } catch (Exception $e) {
            error_log('Error in getActivePOOrders: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get customers by inquiry
     */
    public function getCustomersByInquiry($inquiry_id)
    {
        try {
            $inquiry_id = intval($inquiry_id);
            
            $this->db->select('cm.idtbl_customer_master, cm.customer_name, cm.address, cm.phone');
            $this->db->from('tbl_po_order ci');
            $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = ci.customer_id', 'left');
            $this->db->where('ci.idtbl_po_order', $inquiry_id);
            $this->db->where('ci.status', 1); // Active
            $this->db->where('ci.status !=', 7); // Not deleted
            $this->db->where('ci.status !=', 4); // Not deleted
            
            return $this->db->get()->row();
            
        } catch (Exception $e) {
            error_log('Error in getCustomersByInquiry: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get pallet types by inquiry
     */
    public function getPalletTypesByInquiry($inquiry_id)
    {
        try {
            $inquiry_id = intval($inquiry_id);
            
            $this->db->select('DISTINCT pt.idtbl_pallet_types, 
                              pt.pallet_name, 
                              pt.length, 
                              pt.width,
                              CONCAT(pt.length, "×", pt.width) as size,
                              COALESCE(SUM(cii.quantity), 0) as inquiry_quantity');
            $this->db->from('tbl_po_order_items cii');
            $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = cii.pallet_type_id AND pt.status = 1', 'left');
            $this->db->where('cii.po_order_id', $inquiry_id);
            $this->db->where('cii.status', 1);
            $this->db->group_by('pt.idtbl_pallet_types, pt.pallet_name, pt.length, pt.width');
            $this->db->order_by('pt.pallet_name', 'ASC');
            
            return $this->db->get()->result();
            
        } catch (Exception $e) {
            error_log('Error in getPalletTypesByInquiry: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get all pallet types
     */
    public function getAllPalletTypes()
    {
        try {
            $this->db->select('*');
            $this->db->from('tbl_pallet_types');
            $this->db->where('status', 1);
            $this->db->order_by('pallet_name', 'ASC');
            
            return $this->db->get()->result();
            
        } catch (Exception $e) {
            error_log('Error in getAllPalletTypes: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get delivery order full details
     */
    public function getDeliveryOrderFullDetails($delivery_order_id)
    {
        try {
            $delivery_order_id = intval($delivery_order_id);
            
            // Get delivery order main details
            $this->db->select('
                p.*,
                cm.customer_name,
                cm.contact_person,
                cm.address,
                cm.phone,
                ci.po_no as inquiry_po_no,
                po.po_no as po_order_no,
                po.po_date
            ');
            
            $this->db->from('tbl_delivery_porder p');
            $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = p.tbl_customer_idtbl_customer', 'left');
            $this->db->join('tbl_po_order ci', 'ci.idtbl_po_order = p.inquiry_id', 'left');
            $this->db->join('tbl_po_order po', 'po.idtbl_po_order = p.po_order_id', 'left');
            $this->db->where('p.idtbl_delivery_porder', $delivery_order_id);
            $this->db->where('p.status !=', 7); // Not deleted
            
            $query = $this->db->get();
            $delivery_order = $query->row();
            
            if ($delivery_order) {
                // Get delivery order items with status
                $delivery_order->items = $this->getDeliveryOrderItemsWithLocation($delivery_order_id);
            }
            
            return $delivery_order;
            
        } catch (Exception $e) {
            error_log('Error in getDeliveryOrderFullDetails: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Get delivery order items with location and status
     */
    public function getDeliveryOrderItemsWithLocation($delivery_order_id)
    {
        try {
            $delivery_order_id = intval($delivery_order_id);
            
            $this->db->select('
                pd.*,
                pt.pallet_name,
                pt.length,
                pt.width,
                CONCAT(pt.length, "×", pt.width) as size,
                cdl.location_name as delivery_location_name,
                cdl.address_line_01,
                cdl.address_line_02,
                cdl.address_line_03
            ');
            
            $this->db->from('tbl_delivery_porder_detail pd');
            $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = pd.pallet_type_id AND pt.status = 1', 'left');
            $this->db->join('tbl_customer_delivery_locations cdl', 'cdl.id = pd.delivery_location_id AND cdl.status = 1', 'left');
            $this->db->where('pd.tbl_delivery_porder_idtbl_delivery_porder', $delivery_order_id);
            $this->db->where('pd.status', 1);
            $this->db->order_by('pd.idtbl_delivery_porder_detail', 'ASC');
            
            return $this->db->get()->result();
            
        } catch (Exception $e) {
            error_log('Error in getDeliveryOrderItemsWithLocation: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get confirmed delivery orders for dispatch reference
     */
    public function getConfirmedDeliveryOrders($customer_id)
    {
        try {
            $customer_id = intval($customer_id);
            
            $this->db->select('
                p.idtbl_delivery_porder,
                p.podate,
                p.total_qty,
                p.confirmedstatus,
                CONCAT("DO-", LPAD(p.idtbl_delivery_porder, 5, "0"), " - ", DATE_FORMAT(p.podate, "%Y-%m-%d")) as display_text,
                cm.customer_name,
                ci.po_no,
                ci.idtbl_po_order as inquiry_id
            ');
            
            $this->db->from('tbl_delivery_porder p');
            $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = p.tbl_customer_idtbl_customer', 'left');
            $this->db->join('tbl_po_order ci', 'ci.idtbl_po_order = p.inquiry_id', 'left');
            $this->db->where('p.tbl_customer_idtbl_customer', $customer_id);
            $this->db->where('p.confirmedstatus', 1);
            $this->db->where('p.status !=', 7); // Not deleted
            $this->db->where('p.status', 1); // Active status
            $this->db->order_by('p.podate', 'DESC');
            $this->db->order_by('p.idtbl_delivery_porder', 'DESC');
            
            return $this->db->get()->result_array();
            
        } catch (Exception $e) {
            error_log('Error in getConfirmedDeliveryOrders: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get pallet types by inquiry with delivery location
     */
    public function getPalletTypesByInquiryWithLocation($inquiry_id)
    {
        try {
            $inquiry_id = intval($inquiry_id);
            
            // Get PO order ID for this inquiry
            $po_order = $this->db->select('idtbl_po_order')
                                ->from('tbl_po_order')
                                ->where('inquiry_id', $inquiry_id)
                                ->where('status !=', 4) // Not deleted
                                ->where('status !=', 3) // Not cancelled
                                ->get()
                                ->row();
            
            if (!$po_order) {
                return [];
            }
            
            $po_order_id = $po_order->idtbl_po_order;
            
            // Get pallet types from PO order items grouped by delivery location
            $this->db->select('
                pt.idtbl_pallet_types, 
                pt.pallet_name, 
                pt.length, 
                pt.width,
                poi.delivery_location_id,
                cdl.location_name,
                cdl.address_line_01,
                cdl.address_line_02,
                cdl.address_line_03,
                CONCAT(pt.length, "×", pt.width) as size,
                COALESCE(SUM(poi.quantity), 0) as inquiry_quantity
            ');
            $this->db->from('tbl_po_order_items poi');
            $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = poi.pallet_type_id AND pt.status = 1', 'left');
            $this->db->join('tbl_customer_delivery_locations cdl', 'cdl.id = poi.delivery_location_id AND cdl.status = 1', 'left');
            $this->db->where('poi.po_order_id', $po_order_id);
            $this->db->where('poi.status', 1);
            $this->db->group_by('pt.idtbl_pallet_types, pt.pallet_name, pt.length, pt.width, poi.delivery_location_id, cdl.location_name, cdl.address_line_01, cdl.address_line_02, cdl.address_line_03');
            $this->db->order_by('cdl.location_name', 'ASC');
            $this->db->order_by('pt.pallet_name', 'ASC');
            
            return $this->db->get()->result();
            
        } catch (Exception $e) {
            error_log('Error in getPalletTypesByInquiryWithLocation: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get order items with delivery location details and status
     */
    public function getOrderItemsWithLocation($order_id)
    {
        try {
            $order_id = intval($order_id);
            
            $this->db->select('
                pd.*, 
                pt.pallet_name, 
                pt.length, 
                pt.width,
                CONCAT(pt.length, "×", pt.width) as size,
                pd.delivery_location_id,
                pd.delivery_location_name,
                cdl.location_name,
                cdl.address_line_01,
                cdl.address_line_02,
                cdl.address_line_03
            ');
            $this->db->from('tbl_delivery_porder_detail pd');
            $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = pd.pallet_type_id AND pt.status = 1', 'left');
            $this->db->join('tbl_customer_delivery_locations cdl', 'cdl.id = pd.delivery_location_id AND cdl.status = 1', 'left');
            $this->db->where('pd.tbl_delivery_porder_idtbl_delivery_porder', $order_id);
            $this->db->where('pd.status', 1);
            $this->db->order_by('pd.idtbl_delivery_porder_detail', 'ASC');
            
            return $this->db->get()->result();
            
        } catch (Exception $e) {
            error_log('Error in getOrderItemsWithLocation: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Mark as Dispatched
     */
    public function markAsDispatched($order_id)
    {
        try {
            $this->db->trans_begin();
            $order_id = intval($order_id);
            
            $userID = $this->session->userdata('userid');
            $updatedatetime = date('Y-m-d H:i:s');
            
            // Get delivery order details
            $order = $this->db->select('inquiry_id, confirmedstatus, status')
                             ->from('tbl_delivery_porder')
                             ->where('idtbl_delivery_porder', $order_id)
                             ->get()
                             ->row();
            
            if (!$order) {
                throw new Exception('Order not found');
            }
            
            // Check if order is confirmed before dispatching
            if ($order->confirmedstatus != 1) {
                throw new Exception('Order must be confirmed before dispatching');
            }
            
            // Check if order is in Processing status
            if ($order->status != 3) {
                throw new Exception('Only Processing orders can be dispatched');
            }
            
            $inquiry_id = $order->inquiry_id;
            
            // Update delivery order to Dispatched (status 4)
            $data = array(
                'status' => 4, // Dispatched
                'updatedatetime' => $updatedatetime,
                'tbl_user_idtbl_user' => $userID
            );
            
            $this->db->where('idtbl_delivery_porder', $order_id);
            $this->db->update('tbl_delivery_porder', $data);
            
            if ($this->db->affected_rows() == 0) {
                throw new Exception('Failed to update order status to dispatched');
            }
            
            // Update PO order status to 4 (Dispatched) to match
            if ($inquiry_id) {
                $this->db->where('idtbl_po_order', $inquiry_id)
                        ->update('tbl_po_order', [
                            'status' => 4, // Dispatched
                            'updatedatetime' => $updatedatetime
                        ]);
            }
            
            $this->db->trans_commit();
            
            return [
                'status' => true, 
                'message' => 'Order marked as dispatched',
                'inquiry_updated' => $inquiry_id ? 'Yes' : 'No'
            ];
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return [
                'status' => false, 
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Mark as Completed
     */
    public function markAsCompleted($order_id)
    {
        try {
            $this->db->trans_begin();
            $order_id = intval($order_id);
            
            $userID = $this->session->userdata('userid');
            $updatedatetime = date('Y-m-d H:i:s');
            
            // Get delivery order details
            $order = $this->db->select('inquiry_id, status')
                             ->from('tbl_delivery_porder')
                             ->where('idtbl_delivery_porder', $order_id)
                             ->get()
                             ->row();
            
            if (!$order) {
                throw new Exception('Order not found');
            }
            
            // Check if order is in Dispatched status
            if ($order->status != 4) {
                throw new Exception('Only Dispatched orders can be marked as completed');
            }
            
            $inquiry_id = $order->inquiry_id;
            
            // Update delivery order to Completed (status 5)
            $data = array(
                'status' => 5, // Completed
                'updatedatetime' => $updatedatetime,
                'tbl_user_idtbl_user' => $userID
            );
            
            $this->db->where('idtbl_delivery_porder', $order_id);
            $this->db->update('tbl_delivery_porder', $data);
            
            if ($this->db->affected_rows() == 0) {
                throw new Exception('Failed to update order status to completed');
            }
            
            // Update PO order status to 5 (Completed) to match
            if ($inquiry_id) {
                $this->db->where('idtbl_po_order', $inquiry_id)
                        ->update('tbl_po_order', [
                            'status' => 5, // Completed
                            'updatedatetime' => $updatedatetime
                        ]);
            }
            
            $this->db->trans_commit();
            
            return [
                'status' => true, 
                'message' => 'Order marked as completed',
                'inquiry_updated' => $inquiry_id ? 'Yes' : 'No'
            ];
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return [
                'status' => false, 
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get material summary with delivery location
     */
    public function getMaterialSummaryWithLocation($date, $po_ids)
    {
        try {
            $material_summary = [];
            $all_materials = [];
            $total_grand_qty = 0;

            foreach ($po_ids as $po_id) {
                $po_id = intval($po_id);
                
                // Get Delivery Order details
                $delivery_order = $this->db->select('p.idtbl_delivery_porder, c.customer_name, p.podate, p.total_qty')
                                          ->from('tbl_delivery_porder p')
                                          ->join('tbl_customer_master c', 'c.idtbl_customer_master = p.tbl_customer_idtbl_customer', 'left')
                                          ->where('p.idtbl_delivery_porder', $po_id)
                                          ->where('p.status !=', 7)
                                          ->get()
                                          ->row_array();

                if (!$delivery_order) {
                    continue;
                }

                // Get Delivery Order items WITH LOCATION
                $items = $this->db->select('pd.pallet_type_id, pd.quantity, 
                                           pt.pallet_name, pt.length, pt.width,
                                           pd.delivery_location_id, pd.delivery_location_name')
                                 ->from('tbl_delivery_porder_detail pd')
                                 ->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = pd.pallet_type_id AND pt.status = 1', 'left')
                                 ->where('pd.tbl_delivery_porder_idtbl_delivery_porder', $po_id)
                                 ->where('pd.status', 1)
                                 ->get()
                                 ->result_array();

                $order_materials = [];
                $order_total_qty = 0;

                foreach ($items as $item) {
                    $size = $item['length'] . '×' . $item['width'];
                    $location = $item['delivery_location_name'] ?: 'No Location';
                    
                    // Add to order materials
                    $order_materials[] = [
                        'pallet_id' => $item['pallet_type_id'],
                        'pallet_name' => $item['pallet_name'],
                        'size' => $size,
                        'delivery_location' => $location,
                        'required_qty' => intval($item['quantity']),
                        'unit' => 'Pcs'
                    ];
                    
                    $order_total_qty += intval($item['quantity']);
                    
                    // Create key for aggregation with location
                    $key = $item['pallet_type_id'] . '_' . $size . '_' . $location;
                    
                    // Aggregate for total summary
                    if (isset($all_materials[$key])) {
                        $all_materials[$key]['required_qty'] += intval($item['quantity']);
                    } else {
                        $all_materials[$key] = [
                            'pallet_id' => $item['pallet_type_id'],
                            'pallet_name' => $item['pallet_name'],
                            'size' => $size,
                            'delivery_location' => $location,
                            'required_qty' => intval($item['quantity']),
                            'unit' => 'Pcs'
                        ];
                    }
                    
                    $total_grand_qty += intval($item['quantity']);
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

            return [
                'material_summary' => $material_summary,
                'aggregated_summary' => $aggregated_summary,
                'total_grand_qty' => $total_grand_qty
            ];
            
        } catch (Exception $e) {
            error_log('Error in getMaterialSummaryWithLocation: ' . $e->getMessage());
            return [
                'material_summary' => [],
                'aggregated_summary' => [],
                'total_grand_qty' => 0
            ];
        }
    }
}
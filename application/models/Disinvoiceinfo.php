<?php
class Disinvoiceinfo extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
    }

    public function GetTaxById($tax_id) {
    $this->db->select('*');
    $this->db->from('taxes');
    $this->db->where('id', $tax_id);
    $this->db->where('status', 1);
    return $this->db->get()->row();
}

public function GetSSById($ss_id) {
    $this->db->select('*');
    $this->db->from('ss_table');
    $this->db->where('id', $ss_id);
    $this->db->where('status', 1);
    return $this->db->get()->row();
}

public function GetInvoiceTotalAmount($invoice_id) {
    $this->db->select('total_amount');
    $this->db->from('tbl_invoice_master');
    $this->db->where('idtbl_invoice_master', $invoice_id);
    $result = $this->db->get()->row();
    return $result ? floatval($result->total_amount) : 0;
}
    // Model එකට මේ functions ටික add කරන්න
public function GetInvoiceForEdit($invoice_id) {
    try {
        // Ensure invoice tables exist
        $this->CreateInvoiceTablesIfNeeded();
        
        // Get invoice master
        $this->db->select("
            im.*,
            cm.customer_name,
            cm.contact_person,
            cm.address,
            cm.phone,
            cm.customer_code,
            t.name as tax_name,
            t.rate as tax_rate,
            ss.name as ss_name,
            ss.rate as ss_rate
        ");
        
        $this->db->from('tbl_invoice_master im');
        $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = im.customer_id', 'left');
        $this->db->join('taxes t', 't.id = im.tax_id', 'left');
        $this->db->join('ss_table ss', 'ss.id = im.ss_id', 'left');
        $this->db->where('im.idtbl_invoice_master', $invoice_id);
        
        $invoice = $this->db->get()->row();
        
        if (!$invoice) {
            return null;
        }
        
        // Get invoice items
        $this->db->select("*");
        $this->db->from('tbl_invoice_items');
        $this->db->where('invoice_id', $invoice_id);
        $this->db->order_by('idtbl_invoice_items', 'ASC');
        
        $invoice->items = $this->db->get()->result();
        
        // Get associated dispatches
        if ($invoice->dispatch_ids) {
            $dispatch_ids = explode(',', $invoice->dispatch_ids);
            $this->db->select('idtbl_dispatch_master, dispatch_no, dispatch_date, total_qty, status');
            $this->db->from('tbl_dispatch_master');
            $this->db->where_in('idtbl_dispatch_master', $dispatch_ids);
            $invoice->dispatches = $this->db->get()->result();
        }
        
        return $invoice;
        
    } catch (Exception $e) {
        error_log('Error getting invoice for edit: ' . $e->getMessage());
        return null;
    }
}

public function UpdateInvoice($invoice_id, $invoice_data, $invoice_items) {
    $this->db->trans_start();
    
    try {
        $currentDateTime = date('Y-m-d H:i:s');
        $user_id = $this->session->userdata('user_id') ?: 1;
        
        // Check if invoice exists and is editable
        $this->db->select('invoice_status, payment_status, dispatch_ids');
        $this->db->from('tbl_invoice_master');
        $this->db->where('idtbl_invoice_master', $invoice_id);
        $existing_invoice = $this->db->get()->row();
        
        if (!$existing_invoice) {
            throw new Exception('Invoice not found!');
        }
        
        // Check if invoice can be edited
        if ($existing_invoice->invoice_status != 2) {
            throw new Exception('Only finalized invoices can be edited!');
        }
        
        if ($existing_invoice->payment_status == 3) {
            throw new Exception('Cannot edit paid invoices!');
        }
        
        // Update invoice master
        $master_data = array(
            'tax_id' => isset($invoice_data['tax_id']) ? intval($invoice_data['tax_id']) : null,
            'tax_amount' => isset($invoice_data['tax_amount']) ? floatval($invoice_data['tax_amount']) : 0,
            'ss_id' => isset($invoice_data['ss_id']) ? intval($invoice_data['ss_id']) : null,
            'ss_amount' => isset($invoice_data['ss_amount']) ? floatval($invoice_data['ss_amount']) : 0,
            'discount_amount' => isset($invoice_data['discount_amount']) ? floatval($invoice_data['discount_amount']) : 0,
            'remarks' => isset($invoice_data['remarks']) ? $invoice_data['remarks'] : '',
            'updatedatetime' => $currentDateTime
        );
        
        $this->db->where('idtbl_invoice_master', $invoice_id);
        $this->db->update('tbl_invoice_master', $master_data);
        
        // Recalculate totals
        $this->RecalculateInvoiceTotals($invoice_id);
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            throw new Exception('Transaction failed!');
        }
        
        return array(
            'success' => true,
            'message' => 'Invoice updated successfully!',
            'invoice_id' => $invoice_id
        );
        
    } catch (Exception $e) {
        $this->db->trans_rollback();
        return array(
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        );
    }
}

private function RecalculateInvoiceTotals($invoice_id) {
    // Calculate total amount from items
    $this->db->select('COALESCE(SUM(total_price), 0) as total_amount');
    $this->db->from('tbl_invoice_items');
    $this->db->where('invoice_id', $invoice_id);
    $item_total = $this->db->get()->row()->total_amount;
    
    // Get tax and discount info
    $this->db->select('tax_amount, ss_amount, discount_amount');
    $this->db->from('tbl_invoice_master');
    $this->db->where('idtbl_invoice_master', $invoice_id);
    $invoice_info = $this->db->get()->row();
    
    $subtotal = floatval($item_total);
    $tax_amount = floatval($invoice_info->tax_amount);
    $ss_amount = floatval($invoice_info->ss_amount);
    $discount_amount = floatval($invoice_info->discount_amount);
    
    $net_amount = $subtotal + $tax_amount + $ss_amount - $discount_amount;
    
    // Update invoice with new totals
    $this->db->where('idtbl_invoice_master', $invoice_id);
    $this->db->update('tbl_invoice_master', array(
        'total_amount' => $subtotal,
        'net_amount' => $net_amount,
        'updatedatetime' => date('Y-m-d H:i:s')
    ));
    
    return $net_amount;
}
    // ==================================================
    // GET CUSTOMER ACTIVE DISPATCHES (Status=1)
    // ==================================================
    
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
            $this->db->where('dm.status', 1); // Only status 1 = Active
            
            $query = $this->db->get();
            
            if ($query === FALSE) {
                throw new Exception('Database Error: ' . $this->db->error()['message']);
            }
            
            $data = $query->result_array();
            $count = count($data);
            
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
    // CHECK DISPATCH INVOICED (Simple status check)
    // ==================================================
    
    public function CheckDispatchInvoiced($dispatch_id) {
        try {
            // Simply check if dispatch status is 3 (invoiced)
            $this->db->select('status, dispatch_no');
            $this->db->from('tbl_dispatch_master');
            $this->db->where('idtbl_dispatch_master', $dispatch_id);
            $query = $this->db->get();
            
            if ($query->num_rows() > 0) {
                $dispatch = $query->row();
                
                // Define status labels
                $status_labels = array(
                    1 => 'Active',
                    2 => 'In Process',
                    3 => 'Invoiced',
                    4 => 'Dispatched',
                    5 => 'Delivered',
                    6 => 'Cancelled',
                    7 => 'Deleted'
                );
                
                $status_text = isset($status_labels[$dispatch->status]) ? 
                    $status_labels[$dispatch->status] : 'Unknown';
                
                return array(
                    'invoiced' => ($dispatch->status == 3),
                    'status' => $dispatch->status,
                    'status_text' => $status_text,
                    'dispatch_no' => $dispatch->dispatch_no
                );
            }
            
            return array(
                'invoiced' => false,
                'status' => null,
                'status_text' => 'Not Found'
            );
            
        } catch (Exception $e) {
            return array(
                'invoiced' => false,
                'status' => null,
                'status_text' => 'Error',
                'error' => $e->getMessage()
            );
        }
    }
    
    // ==================================================
    // SAVE DISPATCH INVOICE NEW (UPDATED)
    // ==================================================
    
    public function SaveDispatchInvoiceNew($invoice_data, $invoice_items) {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            $user_id = $this->session->userdata('user_id') ?: 1;
            
            // Debug log
            error_log('=== SaveDispatchInvoiceNew ===');
            error_log('Invoice Data: ' . print_r($invoice_data, true));
            error_log('Invoice Items count: ' . count($invoice_items));
            
            // Validate required data
            if (empty($invoice_data) || !isset($invoice_data['dispatch_ids'])) {
                throw new Exception('No dispatch IDs provided!');
            }
            
            // Get dispatch IDs
            $dispatch_ids = $invoice_data['dispatch_ids'];
            
            // If dispatch_ids is a string, convert to array
            if (is_string($dispatch_ids)) {
                $dispatch_ids = explode(',', $dispatch_ids);
            }
            
            // Remove empty values and trim
            $dispatch_ids = array_filter(array_map('trim', $dispatch_ids));
            
            if (empty($dispatch_ids)) {
                throw new Exception('No valid dispatch IDs provided!');
            }
            
            error_log('Dispatch IDs: ' . print_r($dispatch_ids, true));
            
            // Check if any dispatch is not active (status != 1)
            foreach ($dispatch_ids as $dispatch_id) {
                $this->db->select('status, dispatch_no');
                $this->db->from('tbl_dispatch_master');
                $this->db->where('idtbl_dispatch_master', $dispatch_id);
                $dispatch_check = $this->db->get()->row();
                
                if (!$dispatch_check) {
                    throw new Exception('Dispatch ID ' . $dispatch_id . ' not found!');
                }
                
                if ($dispatch_check->status != 1) {
                    $status_labels = array(
                        1 => 'Active',
                        2 => 'In Process',
                        3 => 'Invoiced',
                        4 => 'Dispatched',
                        5 => 'Delivered',
                        6 => 'Cancelled',
                        7 => 'Deleted'
                    );
                    
                    $current_status = isset($status_labels[$dispatch_check->status]) ? 
                        $status_labels[$dispatch_check->status] : 'Unknown';
                    
                    throw new Exception('Dispatch ' . $dispatch_check->dispatch_no . ' is already ' . $current_status . '! Please select Active dispatches only (Status=1).');
                }
            }
            
            // Ensure invoice tables exist
            $this->CreateInvoiceTablesIfNeeded();
            
            // Generate invoice number
            $invoice_no = $this->GenerateInvoiceNumber();
            
            // Calculate totals from items
            $total_amount = 0;
            if (!empty($invoice_items)) {
                foreach ($invoice_items as $item) {
                    if (isset($item['total_price'])) {
                        $total_amount += floatval($item['total_price']);
                    }
                }
            }
            
            $tax_amount = isset($invoice_data['tax_amount']) ? floatval($invoice_data['tax_amount']) : 0;
            $discount_amount = isset($invoice_data['discount_amount']) ? floatval($invoice_data['discount_amount']) : 0;
            $ss_amount = isset($invoice_data['ss_amount']) ? floatval($invoice_data['ss_amount']) : 0;
            $net_amount = $total_amount + $tax_amount + $ss_amount - $discount_amount;
            
            // Save invoice master
            $master_data = array(
                'invoice_no' => $invoice_no,
                'invoice_date' => $invoice_data['invoice_date'],
                'customer_id' => $invoice_data['customer_id'],
                'dispatch_ids' => implode(',', $dispatch_ids), // Comma separated dispatch IDs
                'total_amount' => $total_amount,
                'tax_id' => isset($invoice_data['tax_id']) ? intval($invoice_data['tax_id']) : null,
                'tax_amount' => $tax_amount,
                'ss_id' => isset($invoice_data['ss_id']) ? intval($invoice_data['ss_id']) : null,
                'ss_amount' => $ss_amount,
                'discount_amount' => $discount_amount,
                'net_amount' => $net_amount,
                'payment_status' => 1, // Unpaid
                'invoice_status' => 2, // Finalized
                'remarks' => isset($invoice_data['remarks']) ? $invoice_data['remarks'] : '',
                'created_by' => $user_id,
                'insertdatetime' => $currentDateTime
            );
            
            error_log('Master Data: ' . print_r($master_data, true));
            
            $this->db->insert('tbl_invoice_master', $master_data);
            $invoice_master_id = $this->db->insert_id();
            
            if (!$invoice_master_id) {
                throw new Exception('Failed to save invoice master!');
            }
            
            error_log('Invoice Master ID: ' . $invoice_master_id);
            
            // Save invoice items
            if (!empty($invoice_items)) {
                foreach ($invoice_items as $item) {
                    $item_data = array(
                        'invoice_id' => $invoice_master_id,
                        'dispatch_id' => isset($item['dispatch_id']) ? intval($item['dispatch_id']) : 0,
                        'dispatch_item_id' => isset($item['dispatch_item_id']) ? intval($item['dispatch_item_id']) : null,
                        'pallet_type_id' => isset($item['pallet_type_id']) ? intval($item['pallet_type_id']) : 0,
                        'pallet_name' => isset($item['pallet_name']) ? $item['pallet_name'] : 'Unknown',
                        'length' => isset($item['length']) ? floatval($item['length']) : 0,
                        'width' => isset($item['width']) ? floatval($item['width']) : 0,
                        'quantity' => isset($item['quantity']) ? intval($item['quantity']) : 0,
                        'unit_price' => isset($item['unit_price']) ? floatval($item['unit_price']) : 0,
                        'total_price' => isset($item['total_price']) ? floatval($item['total_price']) : 0,
                        'insertdatetime' => $currentDateTime
                    );
                    
                    $this->db->insert('tbl_invoice_items', $item_data);
                }
                error_log('Saved ' . count($invoice_items) . ' items');
            }
            
            // Update dispatch status for all selected dispatches to 3 (invoiced)
            foreach ($dispatch_ids as $dispatch_id) {
                $this->db->where('idtbl_dispatch_master', $dispatch_id);
                $this->db->update('tbl_dispatch_master', array(
                    'status' => 3, // Changed to 3=invoiced
                    'updatedatetime' => $currentDateTime
                ));
            }
            
            error_log('Updated ' . count($dispatch_ids) . ' dispatches to status 3 (invoiced)');
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Transaction failed!');
            }
            
            return array(
                'success' => true,
                'message' => 'Invoice saved successfully!',
                'invoice_no' => $invoice_no,
                'invoice_id' => $invoice_master_id,
                'net_amount' => $net_amount,
                'dispatch_count' => count($dispatch_ids)
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            error_log('Save Invoice Error: ' . $e->getMessage());
            return array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            );
        }
    }
    
    // ==================================================
    // GET DISPATCH WITH QUOTATION PRICES (UPDATED)
    // ==================================================
    
    public function GetDispatchWithQuotationPrices($dispatch_id) {
        try {
            // First check if dispatch status is 1 (Active)
            $this->db->select('status, dispatch_no');
            $this->db->from('tbl_dispatch_master');
            $this->db->where('idtbl_dispatch_master', $dispatch_id);
            $dispatch_check = $this->db->get()->row();
            
            if (!$dispatch_check) {
                return array(
                    'success' => false,
                    'message' => 'Dispatch not found!'
                );
            }
            
            // Check if dispatch status is not 1 (Active)
            if ($dispatch_check->status != 1) {
                $status_labels = array(
                    1 => 'Active',
                    2 => 'In Process',
                    3 => 'Invoiced',
                    4 => 'Dispatched',
                    5 => 'Delivered',
                    6 => 'Cancelled',
                    7 => 'Deleted'
                );
                
                $current_status = isset($status_labels[$dispatch_check->status]) ? 
                    $status_labels[$dispatch_check->status] : 'Unknown';
                
                return array(
                    'success' => false,
                    'message' => 'Dispatch ' . $dispatch_check->dispatch_no . ' is already ' . $current_status . '! Please select an Active dispatch (Status=1).'
                );
            }
            
            // Get dispatch master details
            $this->db->select("
                dm.idtbl_dispatch_master,
                dm.dispatch_no,
                dm.dispatch_date,
                dm.customer_id,
                dm.vehicle_no,
                dm.driver_name,
                dm.total_qty,
                dm.status,
                cm.customer_name,
                cm.contact_person,
                cm.address,
                cm.phone
            ");
            
            $this->db->from('tbl_dispatch_master dm');
            $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = dm.customer_id', 'left');
            $this->db->where('dm.idtbl_dispatch_master', $dispatch_id);
            $this->db->where('dm.delete_status', 0);
            
            $dispatch = $this->db->get()->row();
            
            if (!$dispatch) {
                return array(
                    'success' => false,
                    'message' => 'Dispatch not found!'
                );
            }
            
            // Get dispatch items
            $this->db->select("
                di.idtbl_dispatch_items,
                di.pallet_type_id,
                di.quantity,
                pt.pallet_name,
                pt.length,
                pt.width,
                lm.location_name,
                cdl.location_name as delivery_location_name
            ");
            
            $this->db->from('tbl_dispatch_items di');
            $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = di.pallet_type_id', 'left');
            $this->db->join('tbl_location_master lm', 'lm.idtbl_location = di.location_id', 'left');
            $this->db->join('tbl_customer_delivery_locations cdl', 'cdl.id = di.delivery_location_id', 'left');
            $this->db->where('di.dispatch_master_id', $dispatch_id);
            $this->db->where('di.delete_status', 0);
            $this->db->order_by('di.idtbl_dispatch_items', 'ASC');
            
            $items = $this->db->get()->result_array();
            
            if (empty($items)) {
                return array(
                    'success' => false,
                    'message' => 'No items found in this dispatch!'
                );
            }
            
            // Get prices for each item
            $total_amount = 0;
            foreach ($items as &$item) {
                $price_data = $this->GetPriceForPalletType($dispatch->customer_id, $item['pallet_type_id']);
                
                $item['unit_price'] = $price_data['unit_price'];
                $item['total_price'] = $price_data['unit_price'] * $item['quantity'];
                $item['quotation_no'] = $price_data['quotation_no'];
                $item['quotation_date'] = $price_data['quotation_date'];
                
                $total_amount += $item['total_price'];
            }
            
            return array(
                'success' => true,
                'dispatch' => $dispatch,
                'items' => $items,
                'total_items' => count($items),
                'total_qty' => array_sum(array_column($items, 'quantity')),
                'total_amount' => $total_amount,
                'summary' => array(
                    'customer_name' => $dispatch->customer_name,
                    'dispatch_no' => $dispatch->dispatch_no,
                    'dispatch_date' => $dispatch->dispatch_date
                )
            );
            
        } catch (Exception $e) {
            return array(
                'success' => false,
                'message' => 'Error loading dispatch: ' . $e->getMessage()
            );
        }
    }
    
    // ==================================================
    // HELPER FUNCTIONS
    // ==================================================
    
    public function GetDispatchBasicInfo($dispatch_id) {
        $this->db->select('dispatch_no, dispatch_date, total_qty, vehicle_no, driver_name, status');
        $this->db->from('tbl_dispatch_master');
        $this->db->where('idtbl_dispatch_master', $dispatch_id);
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            return $query->row_array();
        }
        
        return null;
    }
    
    public function GenerateInvoiceNumber() {
        $year = date('Y');
        $month = date('m');
        
        $this->db->select('invoice_no');
        $this->db->from('tbl_invoice_master');
        $this->db->where('YEAR(insertdatetime)', $year);
        $this->db->where('MONTH(insertdatetime)', $month);
        $this->db->order_by('idtbl_invoice_master', 'DESC');
        $this->db->limit(1);
        
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            $last_no = $query->row()->invoice_no;
            if (preg_match('/INV-(\d{6})(\d{3})/', $last_no, $matches)) {
                $last_seq = intval($matches[2]);
                $new_seq = str_pad($last_seq + 1, 3, '0', STR_PAD_LEFT);
                return 'INV-' . $year . $month . $new_seq;
            }
        }
        
        return 'INV-' . $year . $month . '001';
    }
    
    public function CreateInvoiceTablesIfNeeded() {
        $tables = $this->db->list_tables();
        
        // Create tbl_invoice_master if not exists
        if (!in_array('tbl_invoice_master', $tables)) {
            $this->CreateInvoiceMasterTable();
        }
        
        // Create tbl_invoice_items if not exists
        if (!in_array('tbl_invoice_items', $tables)) {
            $this->CreateInvoiceItemsTable();
        }
        
        // Create tbl_disinvoice_payment if not exists
        if (!in_array('tbl_disinvoice_payment', $tables)) {
            $this->CreateDisinvoicePaymentTable();
        }
        
        return true;
    }
    
    private function CreateInvoiceMasterTable() {
        $sql = "CREATE TABLE IF NOT EXISTS `tbl_invoice_master` (
            `idtbl_invoice_master` INT(11) NOT NULL AUTO_INCREMENT,
            `invoice_no` VARCHAR(50) NOT NULL,
            `invoice_date` DATE NOT NULL,
            `customer_id` INT(11) NOT NULL,
            `dispatch_ids` TEXT DEFAULT NULL COMMENT 'Comma separated dispatch IDs',
            `total_amount` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
            `tax_id` INT(11) DEFAULT NULL,
            `tax_amount` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
            `ss_id` INT(11) DEFAULT NULL,
            `ss_amount` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
            `discount_amount` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
            `net_amount` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
            `payment_status` TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=Unpaid, 2=Partial, 3=Paid, 4=Cancelled',
            `invoice_status` TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=Draft, 2=Finalized, 3=Cancelled',
            `remarks` TEXT DEFAULT NULL,
            `created_by` INT(11) DEFAULT NULL,
            `insertdatetime` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `updatedatetime` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`idtbl_invoice_master`),
            UNIQUE KEY `invoice_no` (`invoice_no`),
            KEY `customer_id` (`customer_id`),
            KEY `invoice_date` (`invoice_date`),
            KEY `payment_status` (`payment_status`),
            KEY `invoice_status` (`invoice_status`),
            KEY `tax_id` (`tax_id`),
            KEY `ss_id` (`ss_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
        
        return $this->db->query($sql);
    }
    
    private function CreateInvoiceItemsTable() {
        $sql = "CREATE TABLE IF NOT EXISTS `tbl_invoice_items` (
            `idtbl_invoice_items` INT(11) NOT NULL AUTO_INCREMENT,
            `invoice_id` INT(11) NOT NULL,
            `dispatch_id` INT(11) NOT NULL,
            `dispatch_item_id` INT(11) DEFAULT NULL,
            `pallet_type_id` INT(11) NOT NULL,
            `pallet_name` VARCHAR(255) NOT NULL,
            `length` DECIMAL(8,2) NOT NULL DEFAULT 0.00,
            `width` DECIMAL(8,2) NOT NULL DEFAULT 0.00,
            `quantity` INT(11) NOT NULL DEFAULT 0,
            `unit_price` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
            `total_price` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
            `insertdatetime` DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`idtbl_invoice_items`),
            KEY `invoice_id` (`invoice_id`),
            KEY `dispatch_id` (`dispatch_id`),
            KEY `pallet_type_id` (`pallet_type_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
        
        return $this->db->query($sql);
    }
    
    private function CreateDisinvoicePaymentTable() {
        $sql = "CREATE TABLE IF NOT EXISTS `tbl_disinvoice_payment` (
            `inpayment_id` INT(11) NOT NULL AUTO_INCREMENT,
            `disinvoice_id` INT(11) NOT NULL DEFAULT 0 COMMENT 'Reference to tbl_invoice_master',
            `payment_date` DATE NOT NULL,
            `payment_method` VARCHAR(50) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Cash',
            `payment_amount` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
            `bank_name` VARCHAR(200) COLLATE utf8mb4_general_ci DEFAULT '-',
            `account_no` VARCHAR(100) COLLATE utf8mb4_general_ci DEFAULT '-',
            `reference_no` VARCHAR(100) COLLATE utf8mb4_general_ci DEFAULT '-',
            `cheque_no` VARCHAR(100) COLLATE utf8mb4_general_ci DEFAULT '-',
            `cheque_date` DATE DEFAULT NULL,
            `card_no` VARCHAR(100) COLLATE utf8mb4_general_ci DEFAULT '-',
            `card_holder` VARCHAR(200) COLLATE utf8mb4_general_ci DEFAULT '-',
            `expiry_date` VARCHAR(20) COLLATE utf8mb4_general_ci DEFAULT '-',
            `digital_wallet_type` VARCHAR(100) COLLATE utf8mb4_general_ci DEFAULT '-',
            `wallet_id` VARCHAR(100) COLLATE utf8mb4_general_ci DEFAULT '-',
            `paid_by` VARCHAR(200) COLLATE utf8mb4_general_ci DEFAULT '-',
            `remarks` TEXT COLLATE utf8mb4_general_ci,
            `created_by` INT(11) DEFAULT 0,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            `status` TINYINT(1) DEFAULT 1 COMMENT '1=Active, 0=Cancelled',
            PRIMARY KEY (`inpayment_id`),
            KEY `disinvoice_id` (`disinvoice_id`),
            KEY `payment_date` (`payment_date`),
            KEY `payment_method` (`payment_method`),
            CONSTRAINT `fk_disinvoice_payments_master` FOREIGN KEY (`disinvoice_id`) 
                REFERENCES `tbl_invoice_master` (`idtbl_invoice_master`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
        
        return $this->db->query($sql);
    }
    
    private function GetPriceForPalletType($customer_id, $pallet_type_id) {
        try {
            // First try to get from tbl_quotation_items
            if ($this->db->table_exists('tbl_quotation_items')) {
                $this->db->select('
                    q.quotation_no,
                    q.quotation_date,
                    qi.unit_price
                ');
                $this->db->from('tbl_quotation q');
                $this->db->join('tbl_quotation_items qi', 'qi.quotation_id = q.idtbl_quotation');
                $this->db->where('q.customer_id', $customer_id);
                $this->db->where('qi.pallet_type_id', $pallet_type_id);
                $this->db->where('q.status', 2); // Confirmed
                $this->db->order_by('q.quotation_date', 'DESC');
                $this->db->limit(1);
                
                $query = $this->db->get();
                
                if ($query->num_rows() > 0) {
                    $row = $query->row();
                    return array(
                        'unit_price' => floatval($row->unit_price),
                        'quotation_no' => $row->quotation_no,
                        'quotation_date' => $row->quotation_date
                    );
                }
            }
            
            // Default prices based on pallet type
            return $this->GetDefaultPrice($pallet_type_id);
            
        } catch (Exception $e) {
            // Return safe default price
            return array(
                'unit_price' => 1500.00,
                'quotation_no' => 'Default',
                'quotation_date' => null
            );
        }
    }
    
    private function GetDefaultPrice($pallet_type_id) {
        $default_prices = array(
            1 => 1500.00,
            2 => 1800.00,
            3 => 1200.00,
            4 => 900.00,
            5 => 2000.00
        );
        
        $unit_price = isset($default_prices[$pallet_type_id]) ? 
            $default_prices[$pallet_type_id] : 1500.00;
        
        return array(
            'unit_price' => $unit_price,
            'quotation_no' => 'Default Price',
            'quotation_date' => null
        );
    }
    
    // ==================================================
    // EXISTING FUNCTIONS (Keep as they are)
    // ==================================================
    
    public function GetCustomers() {
        $this->db->select('idtbl_customer_master, customer_name');
        $this->db->from('tbl_customer_master');
        $this->db->where('status', 1);
        $this->db->order_by('customer_name', 'ASC');
        return $this->db->get();
    }
    
    public function GetCustomerDetails($customer_id) {
        try {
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
        } catch (Exception $e) {
            return array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            );
        }
    }
    
    public function GetTaxOptions() {
        try {
            $this->db->select('id, name, rate, status');
            $this->db->from('taxes');
            $this->db->where('status', 1);
            $this->db->order_by('id', 'DESC');
            $query = $this->db->get();
            
            if ($query->num_rows() > 0) {
                return array(
                    'success' => true,
                    'data' => $query->result_array()
                );
            }
            
            return array(
                'success' => true,
                'data' => array(),
                'message' => 'No taxes found'
            );
            
        } catch (Exception $e) {
            return array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            );
        }
    }
    
    public function GetSSOptions() {
        try {
            $this->db->select('id, name, rate, status');
            $this->db->from('ss_table');
            $this->db->where('status', 1);
            $this->db->order_by('id', 'DESC');
            $query = $this->db->get();
            
            if ($query->num_rows() > 0) {
                return array(
                    'success' => true,
                    'data' => $query->result_array()
                );
            }
            
            return array(
                'success' => true,
                'data' => array(),
                'message' => 'No SS charges found'
            );
            
        } catch (Exception $e) {
            return array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            );
        }
    }
    
    public function GetInvoiceListDatatable($start, $length, $search, $order) {
        try {
            // Ensure invoice tables exist
            $this->CreateInvoiceTablesIfNeeded();
            
            // Build query
            $this->db->select("
                im.idtbl_invoice_master,
                im.invoice_no,
                im.invoice_date,
                im.customer_id,
                im.total_amount,
                im.tax_amount,
                im.ss_amount,
                im.discount_amount,
                im.net_amount,
                im.payment_status,
                im.invoice_status,
                im.remarks,
                im.insertdatetime,
                cm.customer_name,
                cm.contact_person,
                cm.phone
            ");
            
            $this->db->from('tbl_invoice_master im');
            $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = im.customer_id', 'left');
            
            // Apply search
            if (!empty($search['value'])) {
                $search_value = $search['value'];
                $this->db->group_start();
                $this->db->like('im.invoice_no', $search_value);
                $this->db->or_like('cm.customer_name', $search_value);
                $this->db->or_like('cm.contact_person', $search_value);
                $this->db->or_like('im.remarks', $search_value);
                $this->db->group_end();
            }
            
            // Get total records count
            $total_records = $this->db->count_all_results('', FALSE);
            
            // Apply ordering
            if (!empty($order)) {
                $order_column = $order[0]['column'];
                $order_dir = $order[0]['dir'];
                
                $columns = array(
                    0 => 'im.invoice_no',
                    1 => 'im.invoice_date',
                    2 => 'cm.customer_name',
                    3 => 'im.total_amount',
                    4 => 'im.net_amount',
                    5 => 'im.payment_status',
                    6 => 'im.insertdatetime'
                );
                
                if (isset($columns[$order_column])) {
                    $this->db->order_by($columns[$order_column], $order_dir);
                }
            } else {
                $this->db->order_by('im.idtbl_invoice_master', 'DESC');
            }
            
            // Apply limit
            if ($length != -1) {
                $this->db->limit($length, $start);
            }
            
            $query = $this->db->get();
            $data = $query->result_array();
            
            // Format data
            foreach ($data as &$row) {
                $row['invoice_date'] = date('Y-m-d', strtotime($row['invoice_date']));
                $row['total_amount'] = number_format($row['total_amount'], 2);
                $row['net_amount'] = number_format($row['net_amount'], 2);
                $row['insertdatetime'] = date('Y-m-d H:i', strtotime($row['insertdatetime']));
                
                // Status labels
                $payment_status_labels = array(
                    1 => '<span class="badge badge-danger">Unpaid</span>',
                    2 => '<span class="badge badge-warning">Partial</span>',
                    3 => '<span class="badge badge-success">Paid</span>',
                    4 => '<span class="badge badge-secondary">Cancelled</span>'
                );
                
                $invoice_status_labels = array(
                    1 => '<span class="badge badge-info">Draft</span>',
                    2 => '<span class="badge badge-success">Finalized</span>',
                    3 => '<span class="badge badge-secondary">Cancelled</span>'
                );
                
                $row['payment_status_label'] = isset($payment_status_labels[$row['payment_status']]) ? 
                    $payment_status_labels[$row['payment_status']] : 'Unknown';
                $row['invoice_status_label'] = isset($invoice_status_labels[$row['invoice_status']]) ? 
                    $invoice_status_labels[$row['invoice_status']] : 'Unknown';
            }
            
            return array(
                'total_records' => $total_records,
                'total_filtered' => $total_records,
                'data' => $data
            );
            
        } catch (Exception $e) {
            return array(
                'total_records' => 0,
                'total_filtered' => 0,
                'data' => array(),
                'error' => $e->getMessage()
            );
        }
    }
    
    public function GetInvoiceById($invoice_id) {
        try {
            // Ensure invoice tables exist
            $this->CreateInvoiceTablesIfNeeded();
            
            // Get invoice master
            $this->db->select("
                im.*,
                cm.customer_name,
                cm.contact_person,
                cm.address,
                cm.phone,
                cm.customer_code,
                t.name as tax_name,
                t.rate as tax_rate,
                ss.name as ss_name,
                ss.rate as ss_rate
            ");
            
            $this->db->from('tbl_invoice_master im');
            $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = im.customer_id', 'left');
            $this->db->join('taxes t', 't.id = im.tax_id', 'left');
            $this->db->join('ss_table ss', 'ss.id = im.ss_id', 'left');
            $this->db->where('im.idtbl_invoice_master', $invoice_id);
            
            $invoice = $this->db->get()->row();
            
            if (!$invoice) {
                return null;
            }
            
            // Get invoice items
            $this->db->select("*");
            $this->db->from('tbl_invoice_items');
            $this->db->where('invoice_id', $invoice_id);
            $this->db->order_by('idtbl_invoice_items', 'ASC');
            
            $invoice->items = $this->db->get()->result();
            
            return $invoice;
            
        } catch (Exception $e) {
            error_log('Error getting invoice: ' . $e->getMessage());
            return null;
        }
    }
    
    public function DeleteInvoice($invoice_id) {
        $this->db->trans_start();
        
        try {
            // Check if invoice exists
            $this->db->select('invoice_status');
            $this->db->from('tbl_invoice_master');
            $this->db->where('idtbl_invoice_master', $invoice_id);
            $invoice = $this->db->get()->row();
            
            if (!$invoice) {
                throw new Exception('Invoice not found!');
            }
            
            // Soft delete invoice
            $this->db->where('idtbl_invoice_master', $invoice_id);
            $this->db->update('tbl_invoice_master', array(
                'invoice_status' => 3, // Cancelled
                'updatedatetime' => date('Y-m-d H:i:s')
            ));
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Transaction failed!');
            }
            
            return array(
                'success' => true,
                'message' => 'Invoice deleted successfully!'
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
    // PAYMENT FUNCTIONS (Keep as they are)
    // ==================================================
    
    public function GetInvoicePaymentSummary($invoice_id) {
        try {
            // Get invoice total amount
            $this->db->select('net_amount');
            $this->db->from('tbl_invoice_master');
            $this->db->where('idtbl_invoice_master', $invoice_id);
            $invoice_data = $this->db->get()->row();
            
            if (!$invoice_data) {
                return array(
                    'success' => false,
                    'message' => 'Invoice not found'
                );
            }
            
            // Calculate total paid from payment history
            $this->db->select('
                COALESCE(SUM(payment_amount), 0) as total_paid,
                COUNT(inpayment_id) as payment_count,
                MAX(payment_date) as last_payment_date
            ');
            $this->db->from('tbl_disinvoice_payment');
            $this->db->where('disinvoice_id', $invoice_id);
            $this->db->where('status', 1);
            $payment_data = $this->db->get()->row();
            
            $total_amount = floatval($invoice_data->net_amount);
            $total_paid = floatval($payment_data->total_paid);
            $remaining_balance = $total_amount - $total_paid;
            
            // Get payment methods
            $payment_methods = $this->GetPaymentMethods();
            
            return array(
                'success' => true,
                'payment_summary' => array(
                    'total_amount' => $total_amount,
                    'total_paid' => $total_paid,
                    'remaining_balance' => $remaining_balance,
                    'payment_count' => intval($payment_data->payment_count),
                    'last_payment_date' => $payment_data->last_payment_date
                ),
                'payment_methods' => $payment_methods->result_array()
            );
            
        } catch (Exception $e) {
            return array(
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            );
        }
    }
    
    public function GetPaginatedPaymentHistory($invoice_id, $limit = 5, $offset = 0) {
        try {
            $this->db->select('*');
            $this->db->from('tbl_disinvoice_payment');
            $this->db->where('disinvoice_id', $invoice_id);
            $this->db->where('status', 1);
            $this->db->order_by('payment_date DESC, created_at DESC');
            $this->db->limit($limit, $offset);
            $query = $this->db->get();
            return $query->result_array();
            
        } catch (Exception $e) {
            return array();
        }
    }
    
    public function CountPaymentHistory($invoice_id) {
        $this->db->select('COUNT(*) as total');
        $this->db->from('tbl_disinvoice_payment');
        $this->db->where('disinvoice_id', $invoice_id);
        $this->db->where('status', 1);
        $query = $this->db->get();
        return $query->row()->total;
    }
    
    public function GetPaymentMethods() {
        $this->db->select('payment_method_id, payment_method_name');
        $this->db->from('tbl_payment_method');
        $this->db->where('status', 1);
        $this->db->order_by('payment_method_name', 'ASC');
        return $this->db->get();
    }
    
    public function GetPaymentById($payment_id) {
        $this->db->select('
            dp.*,
            im.invoice_no,
            cm.customer_name
        ');
        $this->db->from('tbl_disinvoice_payment dp');
        $this->db->join('tbl_invoice_master im', 'im.idtbl_invoice_master = dp.disinvoice_id', 'left');
        $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = im.customer_id', 'left');
        $this->db->where('dp.inpayment_id', $payment_id);
        $this->db->where('dp.status', 1);
        return $this->db->get()->row();
    }
    
    public function SavePayment() {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            
            $disinvoice_id = $this->input->post('disinvoice_id', TRUE);
            $payment_amount = floatval($this->input->post('payment_amount', TRUE));
            $payment_method = $this->input->post('payment_method', TRUE);
            $payment_date = $this->input->post('payment_date', TRUE);
            $paid_by = $this->input->post('paid_by', TRUE);
            $remarks = $this->input->post('remarks', TRUE);
            
            // Validate required fields
            if (empty($disinvoice_id) || $payment_amount <= 0) {
                throw new Exception('Valid Invoice ID and Payment Amount are required!');
            }
            
            // Get current invoice total
            $this->db->select('net_amount, invoice_no');
            $this->db->from('tbl_invoice_master');
            $this->db->where('idtbl_invoice_master', $disinvoice_id);
            $invoice_data = $this->db->get()->row();
            
            if (!$invoice_data) {
                throw new Exception('Invoice not found!');
            }
            
            // Calculate current total paid from payment history
            $this->db->select('COALESCE(SUM(payment_amount), 0) as current_total_paid');
            $this->db->from('tbl_disinvoice_payment');
            $this->db->where('disinvoice_id', $disinvoice_id);
            $this->db->where('status', 1);
            $current_payment = $this->db->get()->row();
            
            $current_total_paid = floatval($current_payment->current_total_paid);
            $invoice_total = floatval($invoice_data->net_amount);
            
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
                'disinvoice_id' => $disinvoice_id,
                'payment_amount' => $payment_amount,
                'payment_method' => $payment_method,
                'payment_date' => $payment_date,
                'paid_by' => $paid_by,
                'remarks' => $remarks,
                'status' => 1,
                'created_by' => $this->session->userdata('user_id') ?: 1,
                'created_at' => $currentDateTime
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
            
            // Save payment record
            $this->db->insert('tbl_disinvoice_payment', $payment_data);
            $payment_id = $this->db->insert_id();
            
            // Update invoice payment status
            $payment_status = 1; // Unpaid
            if ($new_total_paid >= $invoice_total) {
                $payment_status = 3; // Paid
            } elseif ($new_total_paid > 0) {
                $payment_status = 2; // Partial
            }
            
            $this->db->where('idtbl_invoice_master', $disinvoice_id);
            $this->db->update('tbl_invoice_master', array(
                'payment_status' => $payment_status,
                'updatedatetime' => $currentDateTime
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
                'payment_amount' => $payment_amount,
                'payment_status' => $payment_status
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error saving payment: ' . $e->getMessage()
            );
        }
    }
    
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
            $this->db->from('tbl_disinvoice_payment');
            $this->db->where('inpayment_id', $payment_id);
            $this->db->where('status', 1);
            $current_payment = $this->db->get()->row();
            
            if (!$current_payment) {
                throw new Exception('Payment record not found!');
            }
            
            // Get invoice details
            $this->db->select('net_amount');
            $this->db->from('tbl_invoice_master');
            $this->db->where('idtbl_invoice_master', $current_payment->disinvoice_id);
            $invoice_data = $this->db->get()->row();
            
            if (!$invoice_data) {
                throw new Exception('Invoice not found!');
            }
            
            // Calculate total paid excluding current payment
            $this->db->select('COALESCE(SUM(payment_amount), 0) as current_total_paid');
            $this->db->from('tbl_disinvoice_payment');
            $this->db->where('disinvoice_id', $current_payment->disinvoice_id);
            $this->db->where('status', 1);
            $this->db->where('inpayment_id !=', $payment_id);
            $other_payments = $this->db->get()->row();
            
            $other_total_paid = floatval($other_payments->current_total_paid);
            $invoice_total = floatval($invoice_data->net_amount);
            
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
                'payment_method' => $payment_method,
                'payment_date' => $payment_date,
                'paid_by' => $paid_by,
                'remarks' => $remarks,
                'updated_at' => $currentDateTime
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
            
            $this->db->where('inpayment_id', $payment_id);
            $this->db->update('tbl_disinvoice_payment', $update_data);
            
            // Update invoice payment status
            $new_total_paid = $other_total_paid + $payment_amount;
            $payment_status = 1; // Unpaid
            if ($new_total_paid >= $invoice_total) {
                $payment_status = 3; // Paid
            } elseif ($new_total_paid > 0) {
                $payment_status = 2; // Partial
            }
            
            $this->db->where('idtbl_invoice_master', $current_payment->disinvoice_id);
            $this->db->update('tbl_invoice_master', array(
                'payment_status' => $payment_status,
                'updatedatetime' => $currentDateTime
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
            return array(
                'success' => false,
                'message' => 'Error updating payment: ' . $e->getMessage()
            );
        }
    }
    
    public function DeletePayment($payment_id) {
        $this->db->trans_start();
        
        try {
            $currentDateTime = date('Y-m-d H:i:s');
            
            // Get payment details
            $this->db->select('disinvoice_id, payment_amount');
            $this->db->from('tbl_disinvoice_payment');
            $this->db->where('inpayment_id', $payment_id);
            $payment = $this->db->get()->row();
            
            // Soft delete payment
            $this->db->where('inpayment_id', $payment_id);
            $this->db->where('status', 1);
            $this->db->update('tbl_disinvoice_payment', array(
                'status' => 0,
                'updated_at' => $currentDateTime
            ));
            
            // Recalculate payment status for invoice
            if ($payment) {
                $this->UpdateInvoicePaymentStatus($payment->disinvoice_id);
            }
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed!');
            }
            
            return true;
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return false;
        }
    }
    
    private function UpdateInvoicePaymentStatus($invoice_id) {
        // Calculate total paid
        $this->db->select('COALESCE(SUM(payment_amount), 0) as total_paid');
        $this->db->from('tbl_disinvoice_payment');
        $this->db->where('disinvoice_id', $invoice_id);
        $this->db->where('status', 1);
        $payment_data = $this->db->get()->row();
        
        $total_paid = floatval($payment_data->total_paid);
        
        // Get invoice total
        $this->db->select('net_amount');
        $this->db->from('tbl_invoice_master');
        $this->db->where('idtbl_invoice_master', $invoice_id);
        $invoice_data = $this->db->get()->row();
        
        $invoice_total = floatval($invoice_data->net_amount);
        
        // Determine payment status
        $payment_status = 1; // Unpaid
        if ($total_paid >= $invoice_total) {
            $payment_status = 3; // Paid
        } elseif ($total_paid > 0) {
            $payment_status = 2; // Partial
        }
        
        // Update invoice
        $this->db->where('idtbl_invoice_master', $invoice_id);
        $this->db->update('tbl_invoice_master', array(
            'payment_status' => $payment_status,
            'updatedatetime' => date('Y-m-d H:i:s')
        ));
    }
}
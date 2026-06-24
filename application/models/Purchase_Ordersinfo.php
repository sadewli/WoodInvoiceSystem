<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Purchase_Ordersinfo extends CI_Model {
    
    public function __construct() {
        parent::__construct();
    }
public function get_purchase_order_for_print($po_id) {
    try {
        // Get PO master details with customer and quotation info
        $this->db->select('po.*, 
            cm.customer_name, 
            cm.contact_person, 
            cm.phone, 
            cm.address,
            q.quotation_no, 
            q.quotation_date, 
            q.valid_until, 
            q.notes as quotation_notes,
            u.name as created_by_name');
        $this->db->from('tbl_po_order po');
        $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = po.customer_id', 'left');
        $this->db->join('tbl_quotation q', 'q.idtbl_quotation = po.quotation_id', 'left');
        $this->db->join('tbl_user u', 'u.idtbl_user = po.created_by', 'left');
        $this->db->where('po.idtbl_po_order', $po_id);
        $master_query = $this->db->get();
        
        if ($master_query->num_rows() == 0) {
            return array(
                'success' => false,
                'message' => 'Purchase order not found'
            );
        }
        
        $po = $master_query->row_array();
        
        // Get status text
        $po['status_text'] = $this->get_purchase_order_status_text($po['status']);
        
        // Get PO items with delivery location
        $this->db->select('poi.*, 
            pt.pallet_name, 
            cdl.location_name, 
            cdl.address_line_01, 
            cdl.address_line_02, 
            cdl.address_line_03,
            cdl.city');
        $this->db->from('tbl_po_order_items poi');
        $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = poi.pallet_type_id', 'left');
        $this->db->join('tbl_customer_delivery_locations cdl', 'cdl.id = poi.delivery_location_id', 'left');
        $this->db->where('poi.po_order_id', $po_id);
        $items_query = $this->db->get();
        
        $items = $items_query->result_array();
        
        // Get dispatch records if any
        $this->db->select('dm.*');
        $this->db->from('tbl_dispatch_master dm');
        $this->db->where('dm.porder_id', $po_id);
        $this->db->where('dm.delete_status', 0);
        $dispatch_query = $this->db->get();
        $dispatch_records = $dispatch_query->result_array();
        
        return array(
            'success' => true,
            'po' => $po,
            'items' => $items,
            'dispatch_records' => $dispatch_records
        );
        
    } catch (Exception $e) {
        return array(
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        );
    }
}

// Add this helper method for status text
private function get_purchase_order_status_text($status) {
    $status_map = array(
        1 => 'ACTIVE',
        2 => 'COMPLETED', 
        3 => 'CANCELLED',
        4 => 'DELETED',
        5 => 'HAVEDO'
    );
    
    return isset($status_map[$status]) ? $status_map[$status] : 'UNKNOWN';
}
  
    
    // Also add this helper function if not exists  
    private function get_purchase_order_status_class($status) {
        $class_map = array(
            1 => 'primary',
            2 => 'success',
            3 => 'danger',
            4 => 'secondary',
            5 => 'warning'
        );
        
        return isset($class_map[$status]) ? $class_map[$status] : 'secondary';
    }
    
    // Get all purchase orders for DataTable - UPDATED VERSION
    public function get_all_purchase_orders_datatable() {
        $draw = intval($this->input->post('draw'));
        $start = intval($this->input->post('start'));
        $length = intval($this->input->post('length'));
        $search = $this->input->post('search')['value'] ?? '';
        $order_column = intval($this->input->post('order')[0]['column'] ?? 0);
        $order_dir = $this->input->post('order')[0]['dir'] ?? 'desc';
        
        // Get filter parameters
        $status_filter = $this->input->post('status_filter') ?? '';
        $date_from = $this->input->post('date_from') ?? '';
        $date_to = $this->input->post('date_to') ?? '';
        $customer_filter = $this->input->post('customer_filter') ?? '';
        
        $columns = array(
            0 => 'po.idtbl_po_order',
            1 => 'po.po_date',
            2 => 'po.po_no',
            3 => 'cm.customer_name',
            4 => 'q.quotation_no',
            5 => 'po.total_amount',
            6 => 'po.status',
            7 => 'po.idtbl_po_order'
        );
        
        $this->db->select('SQL_CALC_FOUND_ROWS po.*, cm.customer_name, q.quotation_no', FALSE);
        $this->db->from('tbl_po_order po');
        $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = po.customer_id', 'left');
        $this->db->join('tbl_quotation q', 'q.idtbl_quotation = po.quotation_id', 'left');
        $this->db->where('po.status !=', 4); // Not deleted (soft delete)
        
        // Apply filters
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('po.po_no', $search);
            $this->db->or_like('cm.customer_name', $search);
            $this->db->or_like('q.quotation_no', $search);
            $this->db->or_like('po.po_date', $search);
            $this->db->or_like('po.total_amount', $search);
            $this->db->group_end();
        }
        
        if (!empty($status_filter) && $status_filter !== 'all') {
            $this->db->where('po.status', $status_filter);
        }
        
        if (!empty($date_from)) {
            $this->db->where('po.po_date >=', $date_from);
        }
        
        if (!empty($date_to)) {
            $this->db->where('po.po_date <=', $date_to);
        }
        
        if (!empty($customer_filter) && $customer_filter !== 'all') {
            $this->db->where('po.customer_id', $customer_filter);
        }
        
        if (isset($columns[$order_column])) {
            $this->db->order_by($columns[$order_column], $order_dir);
        } else {
            $this->db->order_by('po.idtbl_po_order', 'desc');
        }
        
        if ($length != -1) {
            $this->db->limit($length, $start);
        }
        
        $query = $this->db->get();
        $results = $query->result_array();
        
        $count_query = $this->db->query('SELECT FOUND_ROWS() as total');
        $total_records = $count_query->row()->total;
        $total_filtered = $total_records;
        
        $data = array();
        $counter = $start + 1;
        
        foreach ($results as $row) {
            $status_badge = $this->get_purchase_order_status_badge($row['status']);
            
          // In the get_all_purchase_orders_datatable() function, action buttons section:
$action_buttons = '
<div class="btn-group" role="group">
    <button type="button" class="btn btn-info btn-sm btnView mr-1" 
            data-id="' . $row['idtbl_po_order'] . '"
            title="View">
        <i class="fas fa-eye"></i>
    </button>
    <button type="button" class="btn btn-primary btn-sm btnPrint mr-1" 
            data-id="' . $row['idtbl_po_order'] . '"
            title="Print">
        <i class="fas fa-print"></i>
    </button>';
    
// Only show Havedo button for Active status
if ($row['status'] == 1) {
    $action_buttons .= '
    <button type="button" class="btn btn-warning btn-sm btnHavedo mr-1" 
            data-id="' . $row['idtbl_po_order'] . '"
            title="Mark as Havedo">
        <i class="fas fa-clock"></i>
    </button>';
}

// Only allow delete for active orders
if ($row['status'] == 1) {
    $action_buttons .= '
    <button type="button" class="btn btn-danger btn-sm btnDelete mr-1" 
            data-id="' . $row['idtbl_po_order'] . '"
            title="Delete">
        <i class="fas fa-trash"></i>
    </button>';
}

$action_buttons .= '</div>';
            
            // Format dates
            $po_date = date('Y-m-d', strtotime($row['po_date']));
            
            $data[] = array(
                $counter++,
                $po_date,
                $row['po_no'],
                $row['customer_name'],
                $row['quotation_no'] ?? '-',
                'Rs. ' . number_format($row['total_amount'], 2),
                $status_badge,
                $action_buttons
            );
        }
        
        $output = array(
            "draw" => $draw,
            "recordsTotal" => intval($total_records),
            "recordsFiltered" => intval($total_filtered),
            "data" => $data
        );
        
        return $output;
    }
    
    // Get purchase order details by ID - UPDATED VERSION
    public function get_purchase_order_details($po_id) {
        $this->db->trans_begin();
        
        try {
            // Get PO master details
            $this->db->select('po.*, cm.customer_name, cm.contact_person, cm.phone, cm.address, 
                               q.quotation_no, q.quotation_date, q.valid_until, q.notes as quotation_notes');
            $this->db->from('tbl_po_order po');
            $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = po.customer_id', 'left');
            $this->db->join('tbl_quotation q', 'q.idtbl_quotation = po.quotation_id', 'left');
            $this->db->where('po.idtbl_po_order', $po_id);
            $master_query = $this->db->get();
            
            if ($master_query->num_rows() == 0) {
                throw new Exception('Purchase order not found');
            }
            
            $purchase_order = $master_query->row_array();
            
            // Get PO items with delivery location
            $this->db->select('poi.*, pt.pallet_name, cdl.location_name, 
                              cdl.address_line_01, cdl.address_line_02, cdl.address_line_03,
                              cdl.city');
            $this->db->from('tbl_po_order_items poi');
            $this->db->join('tbl_pallet_types pt', 'pt.idtbl_pallet_types = poi.pallet_type_id', 'left');
            $this->db->join('tbl_customer_delivery_locations cdl', 'cdl.id = poi.delivery_location_id', 'left');
            $this->db->where('poi.po_order_id', $po_id);
            $items_query = $this->db->get();
            
            $items = $items_query->result_array();
            
            // Get related dispatch records if any
            $this->db->select('dm.*');
            $this->db->from('tbl_dispatch_master dm');
            $this->db->where('dm.porder_id', $po_id);
            $this->db->where('dm.delete_status', 0);
            $dispatch_query = $this->db->get();
            $dispatch_records = $dispatch_query->result_array();
            
            $result = array(
                'success' => true,
                'purchase_order' => $purchase_order,
                'items' => $items,
                'dispatch_records' => $dispatch_records,
                'status_text' => $this->get_purchase_order_status_text($purchase_order['status']),
                'status_class' => $this->get_purchase_order_status_class($purchase_order['status'])
            );
            
            $this->db->trans_commit();
            return $result;
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error loading purchase order: ' . $e->getMessage()
            );
        }
    }
    
    // NEW: Filter purchase orders with multiple criteria
    public function filter_purchase_orders($filters) {
        $this->db->select('po.*, cm.customer_name, q.quotation_no');
        $this->db->from('tbl_po_order po');
        $this->db->join('tbl_customer_master cm', 'cm.idtbl_customer_master = po.customer_id', 'left');
        $this->db->join('tbl_quotation q', 'q.idtbl_quotation = po.quotation_id', 'left');
        $this->db->where('po.status !=', 4);
        
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $this->db->group_start();
            $this->db->like('po.po_no', $search);
            $this->db->or_like('cm.customer_name', $search);
            $this->db->or_like('q.quotation_no', $search);
            $this->db->or_like('po.po_date', $search);
            $this->db->group_end();
        }
        
        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $this->db->where('po.status', $filters['status']);
        }
        
        if (!empty($filters['date_from'])) {
            $this->db->where('po.po_date >=', $filters['date_from']);
        }
        
        if (!empty($filters['date_to'])) {
            $this->db->where('po.po_date <=', $filters['date_to']);
        }
        
        if (!empty($filters['customer_id']) && $filters['customer_id'] !== 'all') {
            $this->db->where('po.customer_id', $filters['customer_id']);
        }
        
        $this->db->order_by('po.idtbl_po_order', 'desc');
        $query = $this->db->get();
        
        return $query->result_array();
    }
    
    // NEW: Get filter options
    public function get_filter_options() {
        $options = array();
        
        // Get customers for filter
        $this->db->select('idtbl_customer_master, customer_name');
        $this->db->from('tbl_customer_master');
        $this->db->where('status', 1);
        $this->db->order_by('customer_name', 'asc');
        $query = $this->db->get();
        $options['customers'] = $query->result_array();
        
        // Get status counts
        $this->db->select('status, COUNT(*) as count');
        $this->db->from('tbl_po_order');
        $this->db->where('status !=', 4);
        $this->db->group_by('status');
        $query = $this->db->get();
        $options['status_counts'] = $query->result_array();
        
        return $options;
    }
    
    // NEW: Update purchase order to Havedo status
    public function update_to_havedo($po_id) {
        $this->db->trans_begin();
        
        try {
            // Check if PO exists and is active
            $this->db->select('status');
            $this->db->from('tbl_po_order');
            $this->db->where('idtbl_po_order', $po_id);
            $query = $this->db->get();
            
            if ($query->num_rows() == 0) {
                throw new Exception('Purchase order not found');
            }
            
            $current_status = $query->row()->status;
            
            if ($current_status != 1) {
                throw new Exception('Only active purchase orders can be marked as Havedo');
            }
            
            // Update status to Havedo (5)
            $this->db->where('idtbl_po_order', $po_id);
            $this->db->update('tbl_po_order', array(
                'status' => 5,
                'updatedatetime' => date('Y-m-d H:i:s')
            ));
            
            $this->db->trans_commit();
            
            return array(
                'success' => true,
                'message' => 'Purchase order marked as Havedo successfully'
            );
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Error updating purchase order: ' . $e->getMessage()
            );
        }
    }
    
    // Helper function for status badge - UPDATED VERSION
    private function get_purchase_order_status_badge($status) {
        $status_map = array(
            1 => array('text' => 'Active', 'class' => 'primary'),
            2 => array('text' => 'Completed', 'class' => 'success'),
            3 => array('text' => 'Cancelled', 'class' => 'danger'),
            4 => array('text' => 'Deleted', 'class' => 'secondary'),
            5 => array('text' => 'Havedo', 'class' => 'warning')
        );
        
        $status_info = isset($status_map[$status]) ? $status_map[$status] : array('text' => 'Unknown', 'class' => 'secondary');
        
        return '<span class="badge badge-' . $status_info['class'] . '">' . $status_info['text'] . '</span>';
    }
    

    // Get dashboard statistics - UPDATED VERSION
    public function get_dashboard_statistics() {
        $statistics = array();
        
        // Total purchase orders (excluding deleted)
        $this->db->select('COUNT(*) as total');
        $this->db->from('tbl_po_order');
        $this->db->where('status !=', 4);
        $total_query = $this->db->get();
        $statistics['total'] = $total_query->row()->total;
        
        // Active purchase orders
        $this->db->select('COUNT(*) as active');
        $this->db->from('tbl_po_order');
        $this->db->where('status', 1);
        $active_query = $this->db->get();
        $statistics['active'] = $active_query->row()->active;
        
        // Completed purchase orders
        $this->db->select('COUNT(*) as completed');
        $this->db->from('tbl_po_order');
        $this->db->where('status', 2);
        $completed_query = $this->db->get();
        $statistics['completed'] = $completed_query->row()->completed;
        
        // Cancelled purchase orders
        $this->db->select('COUNT(*) as cancelled');
        $this->db->from('tbl_po_order');
        $this->db->where('status', 3);
        $cancelled_query = $this->db->get();
        $statistics['cancelled'] = $cancelled_query->row()->cancelled;
        
        // Havedo purchase orders
        $this->db->select('COUNT(*) as havedo');
        $this->db->from('tbl_po_order');
        $this->db->where('status', 5);
        $havedo_query = $this->db->get();
        $statistics['havedo'] = $havedo_query->row()->havedo;
        
        // Total amount (excluding deleted)
        $this->db->select('SUM(total_amount) as total_amount');
        $this->db->from('tbl_po_order');
        $this->db->where('status !=', 4);
        $amount_query = $this->db->get();
        $statistics['total_amount'] = $amount_query->row()->total_amount ?? 0;
        
        // This month's purchase orders
        $this_month = date('Y-m');
        $this->db->select('COUNT(*) as this_month');
        $this->db->from('tbl_po_order');
        $this->db->where('status !=', 4);
        $this->db->like('po_date', $this_month);
        $month_query = $this->db->get();
        $statistics['this_month'] = $month_query->row()->this_month;
        
        // Today's purchase orders
        $today = date('Y-m-d');
        $this->db->select('COUNT(*) as today');
        $this->db->from('tbl_po_order');
        $this->db->where('status !=', 4);
        $this->db->where('po_date', $today);
        $today_query = $this->db->get();
        $statistics['today'] = $today_query->row()->today;
        
        // Active amount
        $this->db->select('SUM(total_amount) as active_amount');
        $this->db->from('tbl_po_order');
        $this->db->where('status', 1);
        $active_amount_query = $this->db->get();
        $statistics['active_amount'] = $active_amount_query->row()->active_amount ?? 0;
        
        // Completed amount
        $this->db->select('SUM(total_amount) as completed_amount');
        $this->db->from('tbl_po_order');
        $this->db->where('status', 2);
        $completed_amount_query = $this->db->get();
        $statistics['completed_amount'] = $completed_amount_query->row()->completed_amount ?? 0;
        
        // Havedo amount
        $this->db->select('SUM(total_amount) as havedo_amount');
        $this->db->from('tbl_po_order');
        $this->db->where('status', 5);
        $havedo_amount_query = $this->db->get();
        $statistics['havedo_amount'] = $havedo_amount_query->row()->havedo_amount ?? 0;
        
        return $statistics;
    }
}
?>
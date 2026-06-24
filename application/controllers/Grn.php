<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Grn extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Userinfo');
        $this->load->model('Commeninfo');
        $this->load->model('Grinfo');
    }

    // Grn.php Controller එකට මේ function එක එක් කරන්න
public function DeleteGRNItem() {
    header('Content-Type: application/json');
    
    $itemId = $this->input->post('item_id');
    $grnId = $this->input->post('grn_id');
    
    if (empty($itemId) || empty($grnId)) {
        echo json_encode(array(
            'success' => false,
            'message' => 'Item ID and GRN ID are required'
        ));
        return;
    }
    
    $this->db->trans_start();
    
    try {
        // Check if GRN can be edited
        $canEdit = $this->Grinfo->CanEditGRN($grnId);
        if (!$canEdit) {
            throw new Exception('Cannot edit this GRN. It may be invoiced or deleted.');
        }
        
        // Soft delete the item
        $this->db->where('idtbl_grn_items', $itemId);
        $this->db->where('grn_master_id', $grnId);
        $this->db->update('tbl_grn_items', array(
            'delete_status' => 1,
            'updatedatetime' => date('Y-m-d H:i:s')
        ));
        
        if ($this->db->affected_rows() === 0) {
            throw new Exception('Item not found or already deleted');
        }
        
        // Recalculate GRN totals
        $this->RecalculateGRNTotals($grnId);
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            throw new Exception('Database transaction failed');
        }
        
        echo json_encode(array(
            'success' => true,
            'message' => 'Item deleted successfully'
        ));
        
    } catch (Exception $e) {
        $this->db->trans_rollback();
        echo json_encode(array(
            'success' => false,
            'message' => $e->getMessage()
        ));
    }
}

// Recalculate GRN totals function
private function RecalculateGRNTotals($grnId) {
    // Calculate totals from active items
    $this->db->select('SUM(total_cft) as total_cft, SUM(amount) as total_amount');
    $this->db->from('tbl_grn_items');
    $this->db->where('grn_master_id', $grnId);
    $this->db->where('delete_status', 0);
    $totals = $this->db->get()->row();
    
    // Update GRN master
    $this->db->where('idtbl_grn_master', $grnId);
    $this->db->update('tbl_grn_master', array(
        'total_cft' => $totals->total_cft ?: 0,
        'total_amount' => $totals->total_amount ?: 0,
        'rate_per_cft' => ($totals->total_cft > 0) ? ($totals->total_amount / $totals->total_cft) : 0,
        'updatedatetime' => date('Y-m-d H:i:s')
    ));
    
    // Update GRN invoice
    $this->db->where('grn_master_id', $grnId);
    $this->db->update('tbl_grn_invoice', array(
        'total_cft' => $totals->total_cft ?: 0,
        'total_amount' => $totals->total_amount ?: 0,
        'updatedatetime' => date('Y-m-d H:i:s')
    ));
    
    return true;
}

// Existing UpdateGRN function එක Update කරන්න
public function UpdateGRN() {
    header('Content-Type: application/json');
    
    $this->db->trans_start();
    
    try {
        $currentDateTime = date('Y-m-d H:i:s');
        
        // Get basic data
        $grn_id = $this->input->post('grn_id', TRUE);
        $grn_number = $this->input->post('grn_number', TRUE);
        $grn_date = $this->input->post('grn_date', TRUE);
        $supplier_id = $this->input->post('supplier_id', TRUE);
        $total_cft = $this->input->post('total_cft', TRUE);
        $total_amount = $this->input->post('total_amount', TRUE);
        
        // Validate required fields
        if (empty($grn_id)) {
            throw new Exception("GRN ID is required for update!");
        }
        
        if (empty($grn_number) || empty($grn_date) || empty($supplier_id)) {
            throw new Exception("GRN Number, Date and Supplier are required!");
        }
        
        // Check if GRN can be edited
        $canEdit = $this->Grinfo->CanEditGRN($grn_id);
        if (!$canEdit) {
            throw new Exception("Cannot edit this GRN. It may be invoiced or deleted!");
        }
        
        // Get new items from form
        $new_items = $this->input->post('new_items');
        
        // 1. UPDATE GRN MASTER
        $rate_per_cft_master = ($total_cft > 0 && $total_amount > 0) 
            ? ($total_amount / $total_cft) 
            : 0;
        
        $master_data = array(
            'grn_date' => $grn_date,
            'supplier_id' => intval($supplier_id),
            'total_cft' => floatval($total_cft),
            'rate_per_cft' => floatval($rate_per_cft_master),
            'total_amount' => floatval($total_amount),
            'updatedatetime' => $currentDateTime
        );
        
        $this->db->where('idtbl_grn_master', $grn_id);
        $this->db->update('tbl_grn_master', $master_data);
        
        // 2. ADD NEW ITEMS
        $new_items_count = 0;
        if (!empty($new_items) && is_array($new_items)) {
            foreach ($new_items as $item) {
                if (empty($item['wood_type_id']) || empty($item['width']) || empty($item['height']) || empty($item['length'])) {
                    continue;
                }
                
                // Calculate CFT
                $width = floatval($item['width']);
                $height = floatval($item['height']);
                $length = floatval($item['length']);
                $quantity = intval($item['quantity'] ?: 1);
                $amount = floatval($item['amount'] ?: 0);
                
                $cft_per_unit = ($width * $height * $length) / 1728;
                $total_cft_item = $cft_per_unit * $quantity;
                $total_length_inches = $length * $quantity;
                $rate_per_cft_item = ($cft_per_unit > 0) ? ($amount / $cft_per_unit) : 0;
                
                $piece_size = $width . '"×' . $height . '"×' . $length . '"';
                
                $item_data = array(
                    'grn_master_id' => $grn_id,
                    'wood_type_id' => intval($item['wood_type_id']),
                    'piece_type_id' => !empty($item['piece_type_id']) ? intval($item['piece_type_id']) : null,
                    'piece_size' => $piece_size,
                    'width' => $width,
                    'height' => $height,
                    'length' => $length,
                    'quantity' => $quantity,
                    'cft_per_unit' => $cft_per_unit,
                    'total_cft' => $total_cft_item,
                    'total_length_inches' => $total_length_inches,
                    'rate_per_cft' => $rate_per_cft_item,
                    'amount' => $amount,
                    'delete_status' => 0,
                    'insertdatetime' => $currentDateTime,
                    'updatedatetime' => $currentDateTime
                );
                
                $this->db->insert('tbl_grn_items', $item_data);
                $new_items_count++;
            }
        }
        
        // 3. UPDATE GRN INVOICE
        $this->RecalculateGRNTotals($grn_id);
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            throw new Exception("Database transaction failed!");
        }
        
        // SUCCESS RESPONSE
        $response = array(
            'success' => true,
            'message' => 'GRN updated successfully!',
            'grn_id' => $grn_id,
            'grn_number' => $grn_number,
            'new_items_count' => $new_items_count
        );
        
        echo json_encode($response);
        
    } catch (Exception $e) {
        $this->db->trans_rollback();
        
        $response = array(
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        );
        
        echo json_encode($response);
    }
}
// Edit GRN page - Direct load
public function Editgrn($grnId = null) {
    // Check if user has edit privileges
    $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
    
    // Get edit permission
    $hasEditPermission = false;
    foreach($result['menuaccess'] as $menu) {
        if($menu->menuid == 9 && $menu->edit == 1) {
            $hasEditPermission = true;
            break;
        }
    }
    
    if (!$hasEditPermission) {
        $this->session->set_flashdata('error', 'You do not have permission to edit GRN');
        redirect('Grn/Grnlist');
        return;
    }
    
    // Check if GRN exists and is not deleted
    $grnData = $this->Grinfo->Getgrnfordisplay($grnId);
    if (!$grnData) {
        show_404();
        return;
    }
    
    // Check if GRN is already invoiced (cannot edit invoiced GRN)
    if ($grnData->status == 2) {
        $this->session->set_flashdata('error', 'Cannot edit an invoiced GRN. Please contact administrator.');
        redirect('Grn/Grnlist');
        return;
    }
    
    // Check if GRN is deleted
    if ($grnData->delete_status == 1) {
        $this->session->set_flashdata('error', 'Cannot edit a deleted GRN');
        redirect('Grn/Grnlist');
        return;
    }
    
    $result['grndata'] = $grnData;
    $result['grnitems'] = $this->Grinfo->Getgrnitems($grnId);
    $result['suppliers'] = $this->Grinfo->Getsuppliersbytype();
    $result['woodtypes'] = $this->Grinfo->Getwoodtypes();
    $result['piecetypes'] = $this->Grinfo->GetGrnPieceTypes();
    $result['editcheck'] = $hasEditPermission ? 1 : 0;
    
    $this->load->view('updategrn', $result);
}
    // Load Edit GRN Form
public function LoadEditGrnForm($grnId) {
    if (!$this->input->is_ajax_request()) {
        redirect('Grn/Grnlist');
    }
    
    // Check if user has edit privileges
    $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
    $hasEditPermission = false;
    foreach($result['menuaccess'] as $menu) {
        if($menu->menuid == 9 && $menu->edit == 1) {
            $hasEditPermission = true;
            break;
        }
    }
    
    if (!$hasEditPermission) {
        echo json_encode(array(
            'success' => false,
            'message' => 'You do not have permission to edit GRN'
        ));
        return;
    }
    
    // Check if GRN exists and is not deleted
    $grnData = $this->Grinfo->Getgrnfordisplay($grnId);
    if (!$grnData) {
        echo json_encode(array(
            'success' => false,
            'message' => 'GRN not found'
        ));
        return;
    }
    
    // Check if GRN is already invoiced
    if ($grnData->status == 2) {
        echo json_encode(array(
            'success' => false,
            'message' => 'Cannot edit an invoiced GRN. Please contact administrator.'
        ));
        return;
    }
    
    // Check if GRN is deleted
    if ($grnData->delete_status == 1) {
        echo json_encode(array(
            'success' => false,
            'message' => 'Cannot edit a deleted GRN'
        ));
        return;
    }
    
    $result['grndata'] = $grnData;
    $result['grnitems'] = $this->Grinfo->Getgrnitems($grnId);
    $result['suppliers'] = $this->Grinfo->Getsuppliersbytype();
    $result['woodtypes'] = $this->Grinfo->Getwoodtypes();
    $result['piecetypes'] = $this->Grinfo->GetGrnPieceTypes();
    $result['editcheck'] = $hasEditPermission ? 1 : 0;
    
    // Load the update form view
    $html = $this->load->view('updategrn', $result, TRUE);
    
    echo json_encode(array(
        'success' => true,
        'html' => $html,
        'grn_number' => $grnData->grn_number
    ));
}
   
 


    public function Savegrn() {
    header('Content-Type: application/json');
    
    $this->db->trans_start();
    
    try {
        $currentDateTime = date('Y-m-d H:i:s');
        
        // Get basic data
        $grn_number = $this->input->post('grn_number', TRUE);
        $grn_date = $this->input->post('grn_date', TRUE);
        $supplier_id = $this->input->post('supplier_id', TRUE);
        $total_cft = $this->input->post('total_cft', TRUE);
        $total_amount = $this->input->post('total_amount', TRUE);
        
        // Validate required fields
        if (empty($grn_number)) {
            throw new Exception("GRN number is required!");
        }
        
        if (empty($grn_date) || empty($supplier_id)) {
            throw new Exception("GRN Date and Supplier are required!");
        }
        
        // Check if GRN number already exists
        $this->db->where('grn_number', $grn_number);
        $this->db->where('delete_status', 0);
        $existing = $this->db->get('tbl_grn_master');
        
        if ($existing->num_rows() > 0) {
            throw new Exception("GRN number '$grn_number' already exists!");
        }
        
        // Get item arrays
        $wood_type_ids = $this->input->post('wood_type_id');
        $piece_type_ids = $this->input->post('piece_type_id');
        $widths = $this->input->post('width');
        $heights = $this->input->post('height');
        $lengths = $this->input->post('length');
        $quantities = $this->input->post('quantity');
        $cft_per_units = $this->input->post('cft_per_unit');
        $total_cfts = $this->input->post('total_cft_item');
        $rate_per_cfts = $this->input->post('rate_per_cft');
        $amounts = $this->input->post('amount');
        
        // Validate items
        if (!is_array($wood_type_ids) || count($wood_type_ids) == 0) {
            throw new Exception("No GRN items provided!");
        }
        
        // 1. SAVE GRN MASTER
        $rate_per_cft_master = ($total_cft > 0 && $total_amount > 0) 
            ? ($total_amount / $total_cft) 
            : 0;
        
        $master_data = array(
            'grn_number' => $grn_number,
            'grn_date' => $grn_date,
            'supplier_id' => intval($supplier_id),
            'total_cft' => floatval($total_cft),
            'rate_per_cft' => floatval($rate_per_cft_master),
            'total_amount' => floatval($total_amount),
            'status' => 1,
            'delete_status' => 0,
            'insertdatetime' => $currentDateTime,
            'updatedatetime' => $currentDateTime
        );
        
        $this->db->insert('tbl_grn_master', $master_data);
        $grn_master_id = $this->db->insert_id();
        
        if (!$grn_master_id) {
            throw new Exception("Failed to create GRN master record!");
        }
        
        // 2. SAVE GRN ITEMS (WITH piece_type_id)
        $total_length_inches = 0;
        $total_quantity = 0;
        $items_saved = 0;
        
        for ($i = 0; $i < count($wood_type_ids); $i++) {
            // Skip if empty
            if (empty($wood_type_ids[$i])) continue;
            if (empty($quantities[$i]) || intval($quantities[$i]) <= 0) continue;
            if (empty($widths[$i]) || empty($heights[$i]) || empty($lengths[$i])) continue;
            if (empty($amounts[$i]) || floatval($amounts[$i]) <= 0) continue;
            
            // Handle piece_type_id
            $piece_type_id = null;
            if (isset($piece_type_ids[$i]) && !empty($piece_type_ids[$i]) && $piece_type_ids[$i] !== '') {
                $piece_type_id = intval($piece_type_ids[$i]);
            }
            
            // Create piece size string
            $piece_size = $widths[$i] . '"×' . $heights[$i] . '"×' . $lengths[$i] . '"';
            
            // Calculate total length in inches
            $item_total_length_inches = floatval($lengths[$i]) * intval($quantities[$i]);
            
            // Prepare item data WITH piece_type_id
            $item_data = array(
                'grn_master_id' => $grn_master_id,
                'wood_type_id' => intval($wood_type_ids[$i]),
                'piece_type_id' => $piece_type_id,
                'piece_size' => $piece_size,
                'width' => floatval($widths[$i]),
                'height' => floatval($heights[$i]),
                'length' => floatval($lengths[$i]),
                'quantity' => intval($quantities[$i]),
                'cft_per_unit' => floatval($cft_per_units[$i]),
                'total_cft' => floatval($total_cfts[$i]),
                'total_length_inches' => floatval($item_total_length_inches),
                'rate_per_cft' => floatval($rate_per_cfts[$i]),
                'amount' => floatval($amounts[$i]),
                'delete_status' => 0,
                'insertdatetime' => $currentDateTime,
                'updatedatetime' => $currentDateTime
            );
            
            // Insert item
            $this->db->insert('tbl_grn_items', $item_data);
            $items_saved++;
            
            // Update totals
            $total_length_inches += $item_total_length_inches;
            $total_quantity += intval($quantities[$i]);
        }
        
        if ($items_saved == 0) {
            throw new Exception("No valid items were saved!");
        }
        
        // 3. SAVE GRN INVOICE
        $invoice_data = array(
            'grn_master_id' => $grn_master_id,
            'total_quantity' => $total_quantity,
            'total_cft' => floatval($total_cft),
            'total_length_inches' => floatval($total_length_inches),
            'total_amount' => floatval($total_amount),
            'delete_status' => 0,
            'insertdatetime' => $currentDateTime,
            'updatedatetime' => $currentDateTime
        );
        
        $this->db->insert('tbl_grn_invoice', $invoice_data);
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            throw new Exception("Database transaction failed!");
        }
        
        // SUCCESS RESPONSE
        $response = array(
            'success' => true,
            'message' => 'GRN saved successfully!',
            'grn_id' => $grn_master_id,
            'grn_number' => $grn_number,
            'items_count' => $items_saved
        );
        
        echo json_encode($response);
        
    } catch (Exception $e) {
        $this->db->trans_rollback();
        
        $response = array(
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        );
        
        echo json_encode($response);
    }
}   

// Add this method for piece type details:
public function GetPieceTypeDetails() {
    $piece_type_id = $this->input->post('piece_type_id');
    $result = $this->Grinfo->GetGrnPieceTypeDetails($piece_type_id);
    echo json_encode($result);
}

   


    // GRN List Page
    public function Grnlist(){
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        // Get menu access permissions for GRN List (Menu ID = 9)
        $menuprivilegearray = $result['menuaccess'];
        
        // Initialize with default values
        $result['addcheck'] = 0;
        $result['editcheck'] = 0;
        $result['statuscheck'] = 0;
        $result['deletecheck'] = 0;
        
        // Check privileges for GRN List
        foreach($menuprivilegearray as $menu){
            if($menu->menuid == 9){ // GRN List menu ID = 9
                $result['addcheck'] = $menu->add;
                $result['editcheck'] = $menu->edit;
                $result['statuscheck'] = $menu->statuschange;
                $result['deletecheck'] = $menu->remove;
                break;
            }
        }
        
        $this->load->view('grnlist', $result);
    }

    // DataTables server-side processing - UPDATED TO USE MODEL
    public function Getgrnlist() {
        // Set headers for JSON response
        header('Content-Type: application/json');
        
        try {
            // Get POST data from DataTables
            $draw = intval($this->input->post('draw'));
            $start = intval($this->input->post('start'));
            $length = intval($this->input->post('length'));
            $search = $this->input->post('search');
            $order = $this->input->post('order');
            
            // Get additional filters
            $global_search = $this->input->post('global_search');
            $date_range = $this->input->post('date_range');
            $start_date = $this->input->post('start_date');
            $end_date = $this->input->post('end_date');
            $supplier_type = $this->input->post('supplier_type');
            $payment_status = $this->input->post('payment_status');
            
            // If date_range is 'all', clear the date filters
            if ($date_range === 'all') {
                $start_date = '';
                $end_date = '';
            }
            
            // Get data from model WITH PAGINATION PARAMETERS
            $data = $this->Grinfo->Getgrnlist_datatable($start, $length, $search, $order, $global_search, $start_date, $end_date, $supplier_type, $payment_status);
            
            // Get total records WITHOUT FILTERS for recordsTotal
            $total_records = $this->Grinfo->CountAllgrn();
            
            // Get filtered records count WITH FILTERS for recordsFiltered
            $total_filtered = $this->Grinfo->CountFilteredgrn($search, $global_search, $start_date, $end_date, $supplier_type, $payment_status);
            
            // Prepare DataTables response format
            $response = array(
                "draw" => $draw,
                "recordsTotal" => intval($total_records),
                "recordsFiltered" => intval($total_filtered),
                "data" => $data
            );
            
            echo json_encode($response);
            
        } catch (Exception $e) {
            // Return error response
            $response = array(
                "draw" => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => array(),
                "error" => "Server error: " . $e->getMessage()
            );
            echo json_encode($response);
        }
    }

    // New GRN Page
    public function Newgrn(){
        $supplier_type = $this->input->get('supplier_type');
        $result['suppliers'] = $this->Grinfo->Getsuppliersbytype($supplier_type);
        $result['woodtypes'] = $this->Grinfo->Getwoodtypes();
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $result['selected_supplier_type'] = $supplier_type;
        
        // Get GRN piece types
        $result['piecetypes'] = $this->Grinfo->GetGrnPieceTypes();
        
        // Generate and pass default GRN number
        $result['default_grn_number'] = $this->Grinfo->GenerateDefaultGRNNumber();
        
        $this->load->view('newgrn', $result);
    }


   

    // Get paginated payment history (AJAX)
    public function GetPaginatedPaymentHistory() {
        $grn_id = $this->input->get('grn_id', TRUE);
        $page = $this->input->get('page', TRUE) ?: 1;
        $per_page = $this->input->get('per_page', TRUE) ?: 5;
        
        if (empty($grn_id)) {
            echo json_encode(array(
                'success' => false,
                'message' => 'GRN ID is required'
            ));
            return;
        }
        
        $offset = ($page - 1) * $per_page;
        $payment_history = $this->Grinfo->GetPaginatedPaymentHistory($grn_id, $per_page, $offset);
        $total_records = $this->Grinfo->CountPaymentHistory($grn_id);
        $total_pages = ceil($total_records / $per_page);
        
        $response = array(
            'success' => true,
            'data' => $payment_history->result_array(),
            'pagination' => array(
                'current_page' => intval($page),
                'per_page' => intval($per_page),
                'total_records' => intval($total_records),
                'total_pages' => intval($total_pages)
            )
        );
        
        echo json_encode($response);
    }

    // Edit payment (AJAX) - Get payment details
    public function EditPayment() {
        $payment_id = $this->input->post('payment_id', TRUE);
        
        if (empty($payment_id)) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Payment ID is required'
            ));
            return;
        }
        
        $payment = $this->Grinfo->GetPaymentById($payment_id);
        
        if (!$payment) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Payment record not found'
            ));
            return;
        }
        
        $response = array(
            'success' => true,
            'payment' => $payment
        );
        
        echo json_encode($response);
    }

    // Update payment (AJAX)
    public function UpdatePayment() {
        $result = $this->Grinfo->UpdatePaymentProcess();
        echo json_encode($result);
    }

    // Delete payment (AJAX)
    public function DeletePayment() {
        $payment_id = $this->input->post('payment_id', TRUE);
        
        if (empty($payment_id)) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Payment ID is required'
            ));
            return;
        }
        
        $result = $this->Grinfo->DeletePayment($payment_id);
        
        if ($result) {
            echo json_encode(array(
                'success' => true,
                'message' => 'Payment deleted successfully'
            ));
        } else {
            echo json_encode(array(
                'success' => false,
                'message' => 'Failed to delete payment'
            ));
        }
    }

    // AJAX method to get filtered suppliers
    public function GetFilteredSuppliers() {
        $type = $this->input->get('type', TRUE);
        
        // Map filter types to database values
        $filter_type = '';
        if ($type === 'inside') {
            $filter_type = 'inside';
        } elseif ($type === 'outside') {
            $filter_type = 'outside';
        }
        
        $suppliers = $this->Grinfo->Getsuppliersbytype($filter_type);
        
        $options = '<option value="">Select Supplier</option>';
        if ($suppliers->num_rows() > 0) {
            foreach ($suppliers->result() as $supplier) {
                $supplier_type_display = ($supplier->supplier_type == 'inside') ? 'Inside' : 'Outside';
                $display_info = htmlspecialchars($supplier->supplier_name) . ' (' . $supplier_type_display . ')';
                
                // Add phone if available
                if (!empty($supplier->phone) && $supplier->phone != '-') {
                    $display_info .= ' - ' . htmlspecialchars($supplier->phone);
                }
                
                $options .= '<option value="' . $supplier->supplier_id . '" data-type="' . $supplier->supplier_type . '">' . 
                           $display_info . '</option>';
            }
        } else {
            $options .= '<option value="" disabled>No suppliers found</option>';
        }
        
        echo $options;
    }
    
    // Export to Excel with filters
    public function Exportgrnlist() {
        $this->load->library('excel');
        
        // Get filters
        $global_search = $this->input->get('global_search');
        $date_range = $this->input->get('date_range');
        $start_date = $this->input->get('start_date');
        $end_date = $this->input->get('end_date');
        $supplier_type = $this->input->get('supplier_type');
        $status_filter = $this->input->get('status_filter');
        
        // If date_range is 'all', clear the date filters
        if ($date_range === 'all') {
            $start_date = '';
            $end_date = '';
        }
        
        // Get data with filters
        $data = $this->Grinfo->Getgrnlist_export($global_search, $start_date, $end_date, $supplier_type, $status_filter);
        
        // Create Excel file
        $this->excel->setActiveSheetIndex(0);
        $this->excel->getActiveSheet()->setTitle('GRN List');
        
        // Set headers
        $headers = array(
            'GRN No', 
            'Date', 
            'Supplier', 
            'Supplier Type', 
            'Contact Person', 
            'Phone', 
            'Total CFT', 
            'Total Amount', 
            'Status', 
            'Created Date'
        );
        $this->excel->getActiveSheet()->fromArray($headers, NULL, 'A1');
        
        // Style the headers
        $this->excel->getActiveSheet()->getStyle('A1:J1')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A1:J1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $this->excel->getActiveSheet()->getStyle('A1:J1')->getFill()->getStartColor()->setARGB('FFCCCCCC');
        
        // Add data
        $row = 2;
        foreach ($data as $grn) {
            $status_text = '';
            switch ($grn->status) {
                case 1: $status_text = 'Not Invoiced'; break;
                case 2: $status_text = 'Invoiced'; break;
                case 3: $status_text = 'Deleted'; break;
                default: $status_text = 'Unknown';
            }
            
            $this->excel->getActiveSheet()->setCellValue('A' . $row, $grn->grn_number);
            $this->excel->getActiveSheet()->setCellValue('B' . $row, $grn->grn_date);
            $this->excel->getActiveSheet()->setCellValue('C' . $row, $grn->supplier_name);
            $this->excel->getActiveSheet()->setCellValue('D' . $row, $grn->supplier_type == 'inside' ? 'Inside' : 'Outside');
            $this->excel->getActiveSheet()->setCellValue('E' . $row, $grn->contact_person);
            $this->excel->getActiveSheet()->setCellValue('F' . $row, $grn->phone);
            $this->excel->getActiveSheet()->setCellValue('G' . $row, $grn->total_cft);
            $this->excel->getActiveSheet()->setCellValue('H' . $row, $grn->total_amount);
            $this->excel->getActiveSheet()->setCellValue('I' . $row, $status_text);
            $this->excel->getActiveSheet()->setCellValue('J' . $row, $grn->insertdatetime);
            $row++;
        }
        
        // Auto-size columns
        foreach(range('A','J') as $columnID) {
            $this->excel->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
        
        // Set file name and headers
        $filename = 'GRN_List_' . date('Y-m-d_H-i-s') . '.xls';
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        header('Cache-Control: max-age=1');
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
        header('Cache-Control: cache, must-revalidate');
        header('Pragma: public');
        
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        $objWriter->save('php://output');
    }

    // Check GRN Number Availability
    public function CheckGRNNumber() {
        $grn_number = $this->input->post('grn_number', TRUE);
        
        $result = $this->Grinfo->CheckGRNNumberAvailability($grn_number);
        echo json_encode($result);
    }

    // Update GRN Status
    public function Updategrnstatus(){
        $grnId = $this->input->post('grn_id');
        $status = $this->input->post('status');
        
        $result = $this->Grinfo->Updategrnstatus($grnId, $status);
        echo json_encode($result);
    }

    // Delete GRN (Mark as Deleted)
    public function Deletegrn(){
        $grnId = $this->input->post('grn_id');
        
        $result = $this->Grinfo->Deletegrn($grnId);
        echo json_encode($result);
    }
    
    // View GRN Page
    public function Viewgrn($id){
        $result['grndata'] = $this->Grinfo->Getgrnfordisplay($id);
        $result['grnitems'] = $this->Grinfo->Getgrnitems($id);
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        $this->load->view('viewgrn', $result);
    }
    
    // Generate Suggested GRN Number
    public function GenerateSuggestedGRNNumber(){
        $this->Grinfo->GenerateSuggestedGRNNumber();
    }
    

    
    // Calculate CFT
    public function Calculatecft(){
        $this->Grinfo->Calculatecft();
    }
    
    // Generate GRN PDF
    public function GenerateGRNPdf($grnId) {
        // Load PDF library
        $this->load->library('Pdf');
        
        // Get GRN data
        $grnData = $this->Grinfo->Getgrnfordisplay($grnId);
        $grnItems = $this->Grinfo->Getgrnitems($grnId);
        
        if (!$grnData) {
            show_404();
        }
        
        // Prepare data for PDF
        $data = array(
            'grn' => $grnData,
            'items' => $grnItems->result_array()
        );
        
        // Load PDF view
        $html = $this->load->view('grn_pdf_template', $data, TRUE);
        
        // Generate PDF
        $this->pdf->createPDF($html, 'GRN_' . $grnData->grn_number, true, 'A4', 'portrait');
    }

    // Get Suppliers by Type (AJAX)
    public function GetSuppliersByType() {
        $type = $this->input->get('type');
        $suppliers = $this->Grinfo->Getsuppliersbytype($type);
        
        $options = '<option value="">Select Supplier</option>';
        foreach ($suppliers->result() as $supplier) {
            $options .= '<option value="' . $supplier->supplier_id . '" data-type="' . $supplier->supplier_type . '">' . 
                       $supplier->supplier_name . ' (' . ($supplier->supplier_type == 'inside' ? 'Inside' : 'Outside') . ')</option>';
        }
        
        echo $options;
    }

    // Get GRN Payment Details (AJAX)
    public function GetGRNPaymentDetails() {
        $grn_id = $this->input->get('grn_id', TRUE);
        
        if (empty($grn_id)) {
            echo json_encode(array(
                'success' => false,
                'message' => 'GRN ID is required'
            ));
            return;
        }
        
        $payment_summary = $this->Grinfo->GetGRNPaymentSummary($grn_id);
        $payment_history = $this->Grinfo->GetGRNPaymentHistory($grn_id);
        $payment_methods = $this->Grinfo->GetPaymentMethods();
        
        $response = array(
            'success' => true,
            'payment_summary' => $payment_summary,
            'payment_history' => $payment_history->result_array(),
            'payment_methods' => $payment_methods->result_array()
        );
        
        echo json_encode($response);
    }


   // Controller එකේ SavePayment method එක update කරන්න
public function SavePayment() {
    // Debug: Log all POST data
    error_log('SavePayment called');
    error_log('POST Data: ' . print_r($this->input->post(), true));
    error_log('FILES Data: ' . print_r($_FILES, true));
    
    $result = $this->Grinfo->SavePayment();
    
    // Debug: Log the result
    error_log('SavePayment Result: ' . print_r($result, true));
    
    echo json_encode($result);
}
    
    
    // NEW: Save Advance Payment Only (AJAX)
    public function SaveAdvancePayment() {
        $result = $this->Grinfo->SaveAdvancePayment();
        echo json_encode($result);
    }
}
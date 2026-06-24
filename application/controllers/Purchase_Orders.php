<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Purchase_Orders extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Purchase_Ordersinfo');
        $this->load->model('Commeninfo');
        $this->load->model('Customerinfo');
        $this->load->model('Quotationinfo');
    }

  
public function print_purchase_order($po_id) {
    // Load model
    $this->load->model('Purchase_Ordersinfo');
    
    // Get data
    $data_result = $this->Purchase_Ordersinfo->get_purchase_order_for_print($po_id);
    
    if (!$data_result['success']) {
        // Show error
        echo "<div style='padding: 20px; font-family: Arial;'>";
        echo "<h2 style='color: red;'>Error Loading Purchase Order</h2>";
        echo "<p><strong>Error:</strong> " . $data_result['message'] . "</p>";
        echo "<p><a href='" . base_url('Purchase_Orders') . "'>Back to Purchase Orders</a></p>";
        echo "</div>";
        return;
    }
    
    // Prepare data for view
    $data['po'] = $data_result['po'];
    $data['items'] = $data_result['items'];
    $data['dispatch_records'] = $data_result['dispatch_records'];
    
    // Check if DomPDF is available
    $pdf_lib_path = APPPATH . 'libraries/Pdf.php';
    $dompdf_path = APPPATH . 'third_party/dompdf/autoload.inc.php';
    
    if (file_exists($pdf_lib_path) && file_exists($dompdf_path)) {
        try {
            // Load PDF library
            $this->load->library('pdf');
            
            // Load HTML
            $html = $this->load->view('po_pdf', $data, TRUE);
            
            // Generate PDF
            $this->pdf->loadHtml($html);
            $this->pdf->setPaper('A4', 'portrait');
            $this->pdf->render();
            
            // Output
            $filename = "Purchase_Order_" . $data['po']['po_no'] . ".pdf";
            $this->pdf->stream($filename, array("Attachment" => false));
            
        } catch (Exception $e) {
            // Fallback to HTML
            $this->load->view('po_pdf', $data);
        }
    } else {
        // Show HTML version
        $this->load->view('po_pdf', $data);
    }
}
    

    
    // Alternative: Print with auto print
    public function print_auto($id) {
        $data['purchase_order'] = $this->Purchase_Ordersinfo->get_purchase_order_for_print($id);
        $data['auto_print'] = true;
        
        if (empty($data['purchase_order']['master'])) {
            show_error('Purchase order not found');
        }
        
        $this->load->view('print_purchase_order', $data);
    }
    
    public function index() {
        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        $this->load->view('purchase_orders', $result);
    }


    // Purchase_Orders.php controller එකට මේ functions එකතු කරන්න

// NEW: Update purchase order to Havedo status
public function update_to_havedo($id) {
    $result = $this->Purchase_Ordersinfo->update_to_havedo($id);
    echo json_encode($result);
}

// NEW: Get filter options
public function get_filter_options() {
    $data = $this->Purchase_Ordersinfo->get_filter_options();
    echo json_encode($data);
}

// NEW: Export to Excel
public function export_excel() {
    $filters = array(
        'search' => $this->input->post('search'),
        'status' => $this->input->post('status'),
        'date_from' => $this->input->post('date_from'),
        'date_to' => $this->input->post('date_to'),
        'customer_id' => $this->input->post('customer_id')
    );
    
    $data = $this->Purchase_Ordersinfo->filter_purchase_orders($filters);
    
    // Create Excel file
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="purchase_orders_' . date('Y-m-d') . '.xls"');
    header('Cache-Control: max-age=0');
    
    echo '<table border="1">';
    echo '<tr><th colspan="7">Purchase Orders Report</th></tr>';
    echo '<tr><th>#</th><th>PO No</th><th>Customer</th><th>PO Date</th><th>Total Amount</th><th>Status</th><th>Quotation No</th></tr>';
    
    $counter = 1;
    foreach ($data as $row) {
        $status_text = $this->get_purchase_order_status_text($row['status']);
        echo '<tr>';
        echo '<td>' . $counter++ . '</td>';
        echo '<td>' . $row['po_no'] . '</td>';
        echo '<td>' . $row['customer_name'] . '</td>';
        echo '<td>' . $row['po_date'] . '</td>';
        echo '<td>Rs. ' . number_format($row['total_amount'], 2) . '</td>';
        echo '<td>' . $status_text . '</td>';
        echo '<td>' . ($row['quotation_no'] ?? '-') . '</td>';
        echo '</tr>';
    }
    
    echo '</table>';
}

// NEW: Helper function for status text
private function get_purchase_order_status_text($status) {
    $status_map = array(
        1 => 'Active',
        2 => 'Completed',
        3 => 'Cancelled',
        4 => 'Deleted',
        5 => 'Havedo'
    );
    
    return isset($status_map[$status]) ? $status_map[$status] : 'Unknown';
}






    // Get all purchase orders via DataTable
    public function get_purchase_orders() {
        $result = $this->Purchase_Ordersinfo->get_all_purchase_orders_datatable();
        echo json_encode($result);
    }
    
    // Get purchase order details
    public function get_purchase_order_details($id) {
        $data = $this->Purchase_Ordersinfo->get_purchase_order_details($id);
        echo json_encode($data);
    }
    
    // Update purchase order status
    public function update_status($id, $status) {
        $result = $this->Purchase_Ordersinfo->update_purchase_order_status($id, $status);
        echo json_encode($result);
    }
    

    // Delete purchase order (soft delete)
    public function delete_purchase_order($id) {
        $result = $this->Purchase_Ordersinfo->delete_purchase_order($id);
        echo json_encode($result);
    }
    
    // Get purchase orders by quotation ID
    public function get_by_quotation($quotation_id) {
        $data = $this->Purchase_Ordersinfo->get_purchase_orders_by_quotation($quotation_id);
        echo json_encode($data);
    }
    
    // Get purchase orders by customer ID
    public function get_by_customer($customer_id) {
        $data = $this->Purchase_Ordersinfo->get_purchase_orders_by_customer($customer_id);
        echo json_encode($data);
    }
    
    // Get purchase orders by status
    public function get_by_status($status) {
        $data = $this->Purchase_Ordersinfo->get_purchase_orders_by_status($status);
        echo json_encode($data);
    }
    
    // Search purchase orders
    public function search() {
        $search_term = $this->input->post('search_term');
        $data = $this->Purchase_Ordersinfo->search_purchase_orders($search_term);
        echo json_encode($data);
    }
    
    // Get dashboard statistics
    public function get_statistics() {
        $data = $this->Purchase_Ordersinfo->get_dashboard_statistics();
        echo json_encode($data);
    }
    

    // NEW: Filter purchase orders
    public function filter_purchase_orders() {
        $filters = array(
            'search' => $this->input->post('search'),
            'status' => $this->input->post('status'),
            'date_from' => $this->input->post('date_from'),
            'date_to' => $this->input->post('date_to'),
            'customer_id' => $this->input->post('customer_id')
        );
        
        $data = $this->Purchase_Ordersinfo->filter_purchase_orders($filters);
        echo json_encode($data);
    }

    

}
?>
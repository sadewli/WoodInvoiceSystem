<?php
/*
 * DataTables server-side processing script for Purchase Orders
 * URL: <?php echo base_url() ?>scripts/purchase_orderslist.php
 */

// Database configuration
$host = "localhost";
$user = "root"; // Your MySQL username
$pass = "";     // Your MySQL password
$db   = "wood_invoice"; // Your database name

// Create connection
$mysqli = new mysqli($host, $user, $pass, $db);

// Check connection
if ($mysqli->connect_error) {
    die(json_encode([
        "error" => "Connection failed: " . $mysqli->connect_error,
        "draw" => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
        "recordsTotal" => 0,
        "recordsFiltered" => 0,
        "data" => []
    ]));
}

// Set charset
$mysqli->set_charset("utf8");

// Get DataTables parameters
$draw = isset($_POST['draw']) ? intval($_POST['draw']) : 0;
$start = isset($_POST['start']) ? intval($_POST['start']) : 0;
$length = isset($_POST['length']) ? intval($_POST['length']) : 10;
$searchValue = isset($_POST['search']['value']) ? $mysqli->real_escape_string($_POST['search']['value']) : '';
$orderColumn = isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 0;
$orderDir = isset($_POST['order'][0]['dir']) ? $mysqli->real_escape_string($_POST['order'][0]['dir']) : 'desc';

// Define columns
$columns = array(
    0 => 'po.idtbl_po_order',
    1 => 'po.po_date',
    2 => 'po.po_no',
    3 => 'cm.customer_name',
    4 => 'q.quotation_no',
    5 => 'po.total_amount',
    6 => 'po.status',
    7 => 'po.idtbl_po_order' // for actions
);

// Status mapping for search and display
$statusMap = array(
    1 => 'Active',
    2 => 'Completed',
    3 => 'Cancelled',
    4 => 'Deleted'
);

$statusClassMap = array(
    1 => 'badge-primary',
    2 => 'badge-success',
    3 => 'badge-danger',
    4 => 'badge-secondary'
);

// Base query
$query = "SELECT SQL_CALC_FOUND_ROWS po.*, cm.customer_name, q.quotation_no
          FROM tbl_po_order po
          LEFT JOIN tbl_customer_master cm ON cm.idtbl_customer_master = po.customer_id
          LEFT JOIN tbl_quotation q ON q.idtbl_quotation = po.quotation_id
          WHERE po.status != 4"; // Not deleted

// Add search filter if provided
if (!empty($searchValue)) {
    $searchLower = strtolower($searchValue);
    
    // Check if search value matches any status text
    $statusSearch = '';
    foreach ($statusMap as $num => $text) {
        if (stripos($text, $searchValue) !== false) {
            if ($statusSearch !== '') {
                $statusSearch .= ',';
            }
            $statusSearch .= $num;
        }
    }
    
    $query .= " AND (po.idtbl_po_order LIKE '%$searchValue%' 
                  OR po.po_no LIKE '%$searchValue%'
                  OR cm.customer_name LIKE '%$searchValue%' 
                  OR q.quotation_no LIKE '%$searchValue%'
                  OR po.po_date LIKE '%$searchValue%'
                  OR po.total_amount LIKE '%$searchValue%'";
    
    if (!empty($statusSearch)) {
        $query .= " OR po.status IN ($statusSearch)";
    } else {
        // Also search by numeric status
        if (is_numeric($searchValue)) {
            $query .= " OR po.status = $searchValue";
        }
    }
    
    $query .= ")";
}

// Add order by
$orderColumnIndex = isset($columns[$orderColumn]) ? $columns[$orderColumn] : 'po.idtbl_po_order';
$query .= " ORDER BY " . $orderColumnIndex . " " . $orderDir;

// Add limit for pagination
$query .= " LIMIT $start, $length";

// Execute query
$result = $mysqli->query($query);

// Check for query errors
if (!$result) {
    die(json_encode([
        "error" => "Query failed: " . $mysqli->error,
        "draw" => $draw,
        "recordsTotal" => 0,
        "recordsFiltered" => 0,
        "data" => []
    ]));
}

// Get total records
$totalResult = $mysqli->query("SELECT FOUND_ROWS() as total");
if ($totalResult) {
    $totalRow = $totalResult->fetch_assoc();
    $totalRecords = $totalRow['total'];
} else {
    $totalRecords = 0;
}

// Get filtered records count
$totalFiltered = $totalRecords;

// Prepare data array
$data = array();
$counter = $start + 1;

while ($row = $result->fetch_assoc()) {
    // Get status text and class
    $statusNum = intval($row['status']);
    $statusText = isset($statusMap[$statusNum]) ? $statusMap[$statusNum] : 'Unknown';
    $badgeClass = isset($statusClassMap[$statusNum]) ? $statusClassMap[$statusNum] : 'badge-secondary';
    
    $statusBadge = '<span class="badge ' . $badgeClass . '">' . $statusText . '</span>';
    
    // Format dates
    $formattedDate = date('Y-m-d', strtotime($row['po_date']));
    
    // Format total amount
    $formattedTotal = 'Rs. ' . number_format($row['total_amount'], 2);
    
    // Action buttons based on status
    $actionButtons = '<div class="btn-group" role="group">';
    
    // View button - always shown
    $actionButtons .= '<button type="button" class="btn btn-info btn-sm btnView mr-1" 
                      data-id="' . $row['idtbl_po_order'] . '" 
                      title="View">
                      <i class="fas fa-eye"></i></button>';
    
    // Print button - always shown
    $actionButtons .= '<button type="button" class="btn btn-primary btn-sm btnPrint mr-1" 
                      data-id="' . $row['idtbl_po_order'] . '" 
                      title="Print">
                      <i class="fas fa-print"></i></button>';
    
    // Only show complete button for Active status
    if ($statusNum == 1) {
        $actionButtons .= '<button type="button" class="btn btn-success btn-sm btnComplete mr-1" 
                          data-id="' . $row['idtbl_po_order'] . '" 
                          title="Mark as Completed">
                          <i class="fas fa-check-circle"></i></button>';
    }
    
    // Only show delete button for Active status
    if ($statusNum == 1) {
        $actionButtons .= '<button type="button" class="btn btn-danger btn-sm btnDelete mr-1" 
                          data-id="' . $row['idtbl_po_order'] . '" 
                          title="Delete">
                          <i class="fas fa-trash"></i></button>';
    }
    
    $actionButtons .= '</div>';
    
    // Add to data array
    $data[] = array(
        $counter, // Serial number
        $formattedDate, // PO Date
        $row['po_no'], // PO Number
        $row['customer_name'], // Customer
        $row['quotation_no'] ?? '-', // Quotation No
        $formattedTotal, // Total Amount
        $statusBadge, // Status with badge
        $actionButtons // Actions
    );
    
    $counter++;
}

// Close connection
$mysqli->close();

// Prepare response
$response = array(
    "draw" => $draw,
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $totalFiltered,
    "data" => $data
);

// Send JSON response
header('Content-Type: application/json');
echo json_encode($response);
?>
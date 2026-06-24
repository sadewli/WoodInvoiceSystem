<?php
/*
 * DataTables server-side processing script for Quotations
 * URL: <?php echo base_url() ?>scripts/quotationlist.php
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
    0 => 'q.idtbl_quotation',
    1 => 'q.quotation_date',
    2 => 'q.quotation_no',
    3 => 'cm.customer_name',
    4 => 'q.total_amount',
    5 => 'q.status',
    6 => 'q.idtbl_quotation' // for actions
);

// Status mapping for search and display
$statusMap = array(
    1 => 'Draft',
    2 => 'Confirmed',
    3 => 'Deleted',
    4 => 'Cancelled'
);

$statusClassMap = array(
    1 => 'badge-warning',
    2 => 'badge-success',
    3 => 'badge-secondary',
    4 => 'badge-danger'
);

// Base query
$query = "SELECT SQL_CALC_FOUND_ROWS q.*, cm.customer_name
          FROM tbl_quotation q
          LEFT JOIN tbl_customer_master cm ON cm.idtbl_customer_master = q.customer_id
          WHERE q.status != 3"; // Not deleted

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
    
    $query .= " AND (q.idtbl_quotation LIKE '%$searchValue%' 
                  OR q.quotation_no LIKE '%$searchValue%'
                  OR cm.customer_name LIKE '%$searchValue%' 
                  OR q.quotation_date LIKE '%$searchValue%'
                  OR q.total_amount LIKE '%$searchValue%'";
    
    if (!empty($statusSearch)) {
        $query .= " OR q.status IN ($statusSearch)";
    } else {
        // Also search by numeric status
        if (is_numeric($searchValue)) {
            $query .= " OR q.status = $searchValue";
        }
    }
    
    $query .= ")";
}

// Add order by
$orderColumnIndex = isset($columns[$orderColumn]) ? $columns[$orderColumn] : 'q.idtbl_quotation';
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
    $formattedDate = date('Y-m-d', strtotime($row['quotation_date']));
    $formattedValidUntil = date('Y-m-d', strtotime($row['valid_until']));
    
    // Format total amount
    $formattedTotal = 'Rs. ' . number_format($row['total_amount'], 2);
    
    // Action buttons based on status
    $actionButtons = '<div class="btn-group" role="group">';
    
    // View button - always shown
    $actionButtons .= '<button type="button" class="btn btn-info btn-sm btnView mr-1" 
                      data-id="' . $row['idtbl_quotation'] . '" 
                      title="View">
                      <i class="fas fa-eye"></i></button>';
    
    // Print button - always shown
    $actionButtons .= '<button type="button" class="btn btn-primary btn-sm btnPrint mr-1" 
                      data-id="' . $row['idtbl_quotation'] . '" 
                      title="Print">
                      <i class="fas fa-print"></i></button>';
    
    // Only show edit/confirm/delete for Draft status
    if ($statusNum == 1) {
        // Confirm button
        $actionButtons .= '<button type="button" class="btn btn-success btn-sm btnConfirm mr-1" 
                          data-id="' . $row['idtbl_quotation'] . '" 
                          title="Confirm">
                          <i class="fas fa-check"></i></button>';
        
        // Edit button
        $actionButtons .= '<button type="button" class="btn btn-warning btn-sm btnEdit mr-1" 
                          data-id="' . $row['idtbl_quotation'] . '" 
                          title="Edit">
                          <i class="fas fa-edit"></i></button>';
        
        // Delete button
        $actionButtons .= '<button type="button" class="btn btn-danger btn-sm btnDelete mr-1" 
                          data-id="' . $row['idtbl_quotation'] . '" 
                          title="Delete">
                          <i class="fas fa-trash"></i></button>';
    }
    
    $actionButtons .= '</div>';
    
    // Add to data array
    $data[] = array(
        $counter, // Serial number
        $formattedDate, // Date
        $row['quotation_no'], // Quotation No
        $row['customer_name'], // Customer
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
<?php
/*
 * DataTables server-side processing script for Customer Inquiries
 * Updated for numeric status values (1-9) and delivery locations
 * Fixed: Added status 9 = INQUIRY_HANDOVER_DELIVERED
 * Removed confirmation popups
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
    0 => 'ci.idtbl_customer_inquiry',
    1 => 'ci.inquiry_date',
    2 => 'cm.customer_name',
    3 => 'ci.status',
    4 => 'total_items',
    5 => 'ci.idtbl_customer_inquiry' // for actions
);

// Status mapping for search and display - UPDATED to include status 9
$statusMap = array(
    1 => 'Pending',
    2 => 'Approved',
    3 => 'Processing',
    4 => 'Dispatched',
    5 => 'Completed',
    6 => 'Cancelled',
    7 => 'Deleted',
    8 => 'Quoted',
    9 => 'INQUIRY_HANDOVER_DELIVERED'
);

$statusClassMap = array(
    1 => 'badge-warning',
    2 => 'badge-success',
    3 => 'badge-info',
    4 => 'badge-primary',
    5 => 'badge-success',
    6 => 'badge-danger',
    7 => 'badge-secondary',
    8 => 'badge-info',
    9 => 'badge-primary' // Added class for status 9
);

// Base query
$query = "SELECT SQL_CALC_FOUND_ROWS ci.*, cm.customer_name, 
          (SELECT COUNT(*) FROM tbl_customer_inquiry_items WHERE inquiry_id = ci.idtbl_customer_inquiry AND status = 1) as total_items
          FROM tbl_customer_inquiry_master ci
          LEFT JOIN tbl_customer_master cm ON cm.idtbl_customer_master = ci.customer_id
          WHERE ci.status != 7"; // Not deleted (7 = Deleted)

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
    
    $query .= " AND (ci.idtbl_customer_inquiry LIKE '%$searchValue%' 
                  OR cm.customer_name LIKE '%$searchValue%' 
                  OR ci.inquiry_date LIKE '%$searchValue%'
                  OR ci.inquiry_no LIKE '%$searchValue%'";
    
    if (!empty($statusSearch)) {
        $query .= " OR ci.status IN ($statusSearch)";
    } else {
        // Also search by numeric status
        if (is_numeric($searchValue)) {
            $query .= " OR ci.status = $searchValue";
        }
    }
    
    $query .= ")";
}

// Add order by
$orderColumnIndex = isset($columns[$orderColumn]) ? $columns[$orderColumn] : 'ci.idtbl_customer_inquiry';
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
    
    // Format date
    $formattedDate = date('Y-m-d', strtotime($row['inquiry_date']));
    
    // Get inquiry number or generate one
    $inquiryNo = !empty($row['inquiry_no']) ? $row['inquiry_no'] : 'INQ' . str_pad($row['idtbl_customer_inquiry'], 6, '0', STR_PAD_LEFT);
    
    // Action buttons based on status
    $actionButtons = '<div class="btn-group" role="group">';
    
    // View button - always shown
    $actionButtons .= '<button type="button" class="btn btn-info btn-sm btnView mr-1" 
                      data-id="' . $row['idtbl_customer_inquiry'] . '" 
                      data-customer="' . htmlspecialchars($row['customer_name']) . '" 
                      data-inquiry-id="' . $inquiryNo . '"
                      data-date="' . $formattedDate . '"
                      data-status="' . $statusNum . '"
                      title="View Details">
                      <i class="fas fa-eye"></i></button>';
    
    // Edit button - only for Pending (1) and Approved (2) status
    if ($statusNum == 1 || $statusNum == 2) {
        $actionButtons .= '<button type="button" class="btn btn-warning btn-sm btnEdit mr-1" 
                          data-id="' . $row['idtbl_customer_inquiry'] . '" 
                          title="Edit">
                          <i class="fas fa-edit"></i></button>';
    }
    
    // Approve/Unapprove button - REMOVED CONFIRMATION
    $approveText = ($statusNum == 2) ? 'Unapprove' : 'Approve';
    $approveClass = ($statusNum == 2) ? 'btn-warning' : 'btn-success';
    $actionButtons .= '<button type="button" class="btn ' . $approveClass . ' btn-sm btnApprove mr-1" 
                      data-id="' . $row['idtbl_customer_inquiry'] . '" 
                      data-approved="' . ($statusNum == 2 ? '1' : '0') . '"
                      title="' . $approveText . '">
                      <i class="fas fa-check"></i></button>';
    
    // Status change dropdown for non-deleted inquiries
    if ($statusNum != 7) {
        $actionButtons .= '
        <div class="btn-group mr-1" role="group">
            <button type="button" class="btn btn-primary btn-sm dropdown-toggle" 
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-cogs"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-right">
                <a class="dropdown-item btnStatusAction" href="#" 
                   data-id="' . $row['idtbl_customer_inquiry'] . '" 
                   data-action="1">Pending</a>
                <a class="dropdown-item btnStatusAction" href="#" 
                   data-id="' . $row['idtbl_customer_inquiry'] . '" 
                   data-action="2">Approved</a>
                <a class="dropdown-item btnStatusAction" href="#" 
                   data-id="' . $row['idtbl_customer_inquiry'] . '" 
                   data-action="3">Processing</a>
                <a class="dropdown-item btnStatusAction" href="#" 
                   data-id="' . $row['idtbl_customer_inquiry'] . '" 
                   data-action="4">Dispatched</a>
                <a class="dropdown-item btnStatusAction" href="#" 
                   data-id="' . $row['idtbl_customer_inquiry'] . '" 
                   data-action="5">Complete</a>
                <a class="dropdown-item btnStatusAction" href="#" 
                   data-id="' . $row['idtbl_customer_inquiry'] . '" 
                   data-action="6">Cancel</a>
                <a class="dropdown-item btnStatusAction" href="#" 
                   data-id="' . $row['idtbl_customer_inquiry'] . '" 
                   data-action="8">Quoted</a>
                <a class="dropdown-item btnStatusAction" href="#" 
                   data-id="' . $row['idtbl_customer_inquiry'] . '" 
                   data-action="9">Havedo</a>
            </div>
        </div>';
    }
    
    // Delete button for non-deleted inquiries - REMOVED CONFIRMATION
    if ($statusNum != 7) {
        $actionButtons .= '<button type="button" class="btn btn-danger btn-sm btnDelete" 
                          data-id="' . $row['idtbl_customer_inquiry'] . '" 
                          title="Delete">
                          <i class="fas fa-trash"></i></button>';
    }
    
    $actionButtons .= '</div>';
    
    // Add to data array
    $data[] = array(
        $counter, // Serial number
        $formattedDate, // Date
        $row['customer_name'], // Customer
        $statusBadge, // Status with badge
        '<span class="badge badge-primary">' . $row['total_items'] . '</span>', // Total items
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
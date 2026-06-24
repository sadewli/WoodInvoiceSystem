<?php
/*
 * DataTables server-side processing script for Approved Inquiries
 * URL: <?php echo base_url() ?>scripts/approvedinquirieslist.php
 * Loads ONLY status = 2 (Approved) inquiries
 */

// Set error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration - Change these according to your setup
$host = "localhost";
$user = "root";     // Your MySQL username
$pass = "";         // Your MySQL password
$db   = "wood_invoice"; // Your database name

// Create connection
$mysqli = new mysqli($host, $user, $pass, $db);

// Check connection
if ($mysqli->connect_error) {
    error_log("Database Connection Failed: " . $mysqli->connect_error);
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

// Set headers for JSON response
header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');

// Get DataTables parameters
$draw = isset($_POST['draw']) ? intval($_POST['draw']) : 0;
$start = isset($_POST['start']) ? intval($_POST['start']) : 0;
$length = isset($_POST['length']) ? intval($_POST['length']) : 10;
$searchValue = isset($_POST['search']['value']) ? $mysqli->real_escape_string($_POST['search']['value']) : '';
$orderColumn = isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 0;
$orderDir = isset($_POST['order'][0]['dir']) ? $mysqli->real_escape_string($_POST['order'][0]['dir']) : 'desc';

// Get additional filter parameters
$fromDate = isset($_GET['from_date']) ? $mysqli->real_escape_string($_GET['from_date']) : '';
$toDate = isset($_GET['to_date']) ? $mysqli->real_escape_string($_GET['to_date']) : '';

// Log received parameters (for debugging)
error_log("DataTables Parameters - Draw: $draw, Start: $start, Length: $length, Search: $searchValue");

// Define columns
$columns = array(
    0 => 'ci.idtbl_customer_inquiry',
    1 => 'ci.inquiry_date',
    2 => 'cm.customer_name',
    3 => 'ci.status',
    4 => 'ci.idtbl_customer_inquiry',
    5 => 'ci.idtbl_customer_inquiry'
);

// Base query - ONLY APPROVED INQUIRIES (status = 2)
$query = "SELECT SQL_CALC_FOUND_ROWS 
            ci.idtbl_customer_inquiry,
            ci.inquiry_no,
            ci.inquiry_date,
            cm.customer_name,
            ci.status,
            ci.insertdatetime,
            (SELECT COUNT(*) FROM tbl_customer_inquiry_items 
             WHERE inquiry_id = ci.idtbl_customer_inquiry AND status = 1) as total_items
          FROM tbl_customer_inquiry_master ci
          LEFT JOIN tbl_customer_master cm ON cm.idtbl_customer_master = ci.customer_id
          WHERE ci.status = 2 AND ci.status != 7"; // ONLY APPROVED and not deleted

// Add date range filter if provided
if (!empty($fromDate) && !empty($toDate)) {
    $query .= " AND ci.inquiry_date BETWEEN '$fromDate' AND '$toDate'";
}

// Add search filter if provided
if (!empty($searchValue)) {
    $query .= " AND (ci.idtbl_customer_inquiry LIKE '%$searchValue%' 
                  OR ci.inquiry_no LIKE '%$searchValue%'
                  OR cm.customer_name LIKE '%$searchValue%' 
                  OR ci.inquiry_date LIKE '%$searchValue%')";
}

// Apply ordering
$orderColumnIndex = isset($columns[$orderColumn]) ? $columns[$orderColumn] : 'ci.idtbl_customer_inquiry';
$query .= " ORDER BY $orderColumnIndex $orderDir";

// Add limit for pagination
if ($length != -1) {
    $query .= " LIMIT $start, $length";
}

error_log("SQL Query: " . $query); // Log the query for debugging

// Execute query
$result = $mysqli->query($query);

// Check for query errors
if (!$result) {
    error_log("Query Error: " . $mysqli->error);
    echo json_encode([
        "draw" => $draw,
        "recordsTotal" => 0,
        "recordsFiltered" => 0,
        "data" => [],
        "error" => "Query error: " . $mysqli->error
    ]);
    exit;
}

// Get total records without filters
$totalRecordsQuery = "SELECT COUNT(*) as total 
                      FROM tbl_customer_inquiry_master 
                      WHERE status = 2 AND status != 7";
$totalResult = $mysqli->query($totalRecordsQuery);
$totalRecords = 0;
if ($totalResult) {
    $totalRow = $totalResult->fetch_assoc();
    $totalRecords = $totalRow['total'];
}

// Get filtered records count
$filteredQuery = "SELECT COUNT(*) as total 
                  FROM tbl_customer_inquiry_master ci
                  LEFT JOIN tbl_customer_master cm ON cm.idtbl_customer_master = ci.customer_id
                  WHERE ci.status = 2 AND ci.status != 7";
                  
if (!empty($fromDate) && !empty($toDate)) {
    $filteredQuery .= " AND ci.inquiry_date BETWEEN '$fromDate' AND '$toDate'";
}

if (!empty($searchValue)) {
    $filteredQuery .= " AND (ci.idtbl_customer_inquiry LIKE '%$searchValue%' 
                         OR ci.inquiry_no LIKE '%$searchValue%'
                         OR cm.customer_name LIKE '%$searchValue%' 
                         OR ci.inquiry_date LIKE '%$searchValue%')";
}

$filteredResult = $mysqli->query($filteredQuery);
$totalFiltered = $totalRecords;
if ($filteredResult) {
    $filteredRow = $filteredResult->fetch_assoc();
    $totalFiltered = $filteredRow['total'];
}

// Prepare data array
$data = array();
$counter = $start + 1;

while ($row = $result->fetch_assoc()) {
    // Format date
    $formattedDate = date('Y-m-d', strtotime($row['inquiry_date']));
    
    // Get inquiry number
    $inquiryNo = !empty($row['inquiry_no']) ? $row['inquiry_no'] : 'INQ' . str_pad($row['idtbl_customer_inquiry'], 6, '0', STR_PAD_LEFT);
    
    // Get total items count
    $totalItems = isset($row['total_items']) ? $row['total_items'] : 0;
    
    // Create status badge (Always Approved for this page)
    $statusBadge = '<span class="badge badge-success">Approved</span>';
    
    // Create action buttons
    $actionButtons = '<div class="btn-group" role="group">';
    $actionButtons .= '<button type="button" class="btn btn-info btn-sm btnView" 
                      data-id="' . $row['idtbl_customer_inquiry'] . '" 
                      data-customer="' . htmlspecialchars($row['customer_name']) . '" 
                      data-inquiry-id="' . $inquiryNo . '"
                      data-date="' . $formattedDate . '"
                      title="View Details">
                      <i class="fas fa-eye"></i></button>';
    $actionButtons .= '</div>';
    
    // Add to data array
    $data[] = array(
        $counter, // Serial number
        $formattedDate, // Date
        $row['customer_name'] ?: 'N/A', // Customer
        $statusBadge, // Status
        '<span class="badge badge-primary">' . $totalItems . '</span>', // Items count
        $actionButtons // Actions
    );
    
    $counter++;
}

// Close connection
$mysqli->close();

// Prepare final response
$response = array(
    "draw" => $draw,
    "recordsTotal" => intval($totalRecords),
    "recordsFiltered" => intval($totalFiltered),
    "data" => $data
);

// Output JSON response
echo json_encode($response);
exit;
?>
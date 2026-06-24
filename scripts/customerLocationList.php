<?php
// Database connection
require('config.php');

// Create connection
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get DataTables parameters
$draw = isset($_POST['draw']) ? $_POST['draw'] : 1;
$start = isset($_POST['start']) ? $_POST['start'] : 0;
$length = isset($_POST['length']) ? $_POST['length'] : 10;
$searchValue = isset($_POST['search']['value']) ? $_POST['search']['value'] : '';
$orderColumn = isset($_POST['order'][0]['column']) ? $_POST['order'][0]['column'] : 0;
$orderDir = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'DESC';

// Define column mapping
$columns = array(
    0 => 'l.id',
    1 => 'c.customer_name',
    2 => 'c.customer_code',
    3 => 'l.location_name',
    4 => 'l.address_line_01',
    5 => 'l.city',
    6 => 'l.is_default',
    7 => 'l.status',
    8 => 'l.id' // Actions column
);

$orderColumnName = isset($columns[$orderColumn]) ? $columns[$orderColumn] : 'l.id';

// Build base query
$query = "SELECT SQL_CALC_FOUND_ROWS 
            l.id,
            l.customer_id,
            c.customer_name,
            c.customer_code,
            l.location_name,
            l.address_line_01,
            l.address_line_02,
            l.address_line_03,
            l.city,
            l.note,
            l.is_default,
            l.status
          FROM tbl_customer_delivery_locations l
          INNER JOIN tbl_customer_master c ON c.idtbl_customer_master = l.customer_id
          WHERE l.status != 3"; // Not deleted

// Add search
if (!empty($searchValue)) {
    $searchValue = $conn->real_escape_string($searchValue);
    $query .= " AND (
                c.customer_name LIKE '%$searchValue%' OR 
                c.customer_code LIKE '%$searchValue%' OR 
                l.location_name LIKE '%$searchValue%' OR 
                l.address_line_01 LIKE '%$searchValue%' OR 
                l.address_line_02 LIKE '%$searchValue%' OR 
                l.address_line_03 LIKE '%$searchValue%' OR 
                l.city LIKE '%$searchValue%' OR
                l.note LIKE '%$searchValue%'
               )";
}

// Add order
$query .= " ORDER BY $orderColumnName $orderDir";

// Add limit
$query .= " LIMIT $start, $length";

// Execute query
$result = $conn->query($query);

if (!$result) {
    // If query fails, return error
    echo json_encode(array(
        "draw" => intval($draw),
        "recordsTotal" => 0,
        "recordsFiltered" => 0,
        "data" => array(),
        "error" => $conn->error
    ));
    $conn->close();
    exit();
}

// Get total records
$totalRecordsQuery = $conn->query("SELECT COUNT(*) as total FROM tbl_customer_delivery_locations WHERE status != 3");
$totalRecords = $totalRecordsQuery->fetch_assoc()['total'];

// Get filtered total
$filteredQuery = "SELECT COUNT(*) as filtered 
                  FROM tbl_customer_delivery_locations l
                  INNER JOIN tbl_customer_master c ON c.idtbl_customer_master = l.customer_id
                  WHERE l.status != 3";
                  
if (!empty($searchValue)) {
    $filteredQuery .= " AND (
                       c.customer_name LIKE '%$searchValue%' OR 
                       c.customer_code LIKE '%$searchValue%' OR 
                       l.location_name LIKE '%$searchValue%' OR 
                       l.address_line_01 LIKE '%$searchValue%' OR 
                       l.address_line_02 LIKE '%$searchValue%' OR 
                       l.address_line_03 LIKE '%$searchValue%' OR 
                       l.city LIKE '%$searchValue%' OR
                       l.note LIKE '%$searchValue%'
                      )";
}

$filteredResult = $conn->query($filteredQuery);
$filteredRecords = $filteredResult->fetch_assoc()['filtered'];

// Prepare data array
$data = array();
while ($row = $result->fetch_assoc()) {
    $data[] = array(
        'id' => $row['id'],
        'customer_id' => $row['customer_id'],
        'customer_name' => $row['customer_name'],
        'customer_code' => $row['customer_code'],
        'location_name' => $row['location_name'],
        'address_line_01' => $row['address_line_01'],
        'address_line_02' => $row['address_line_02'],
        'address_line_03' => $row['address_line_03'],
        'city' => $row['city'],
        'note' => $row['note'],
        'is_default' => $row['is_default'],
        'status' => $row['status']
    );
}

// Return JSON response
echo json_encode(array(
    "draw" => intval($draw),
    "recordsTotal" => intval($totalRecords),
    "recordsFiltered" => intval($filteredRecords),
    "data" => $data
));

$conn->close();
?>
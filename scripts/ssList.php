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
    0 => 'id',
    1 => 'name',
    2 => 'rate',
    3 => 'status',
    4 => 'id' // Actions column
);

$orderColumnName = isset($columns[$orderColumn]) ? $columns[$orderColumn] : 'id';

// Build base query
$query = "SELECT SQL_CALC_FOUND_ROWS 
            id,
            name,
            rate,
            status
          FROM ss_table
          WHERE status != 3"; // Not deleted

// Add search
if (!empty($searchValue)) {
    $searchValue = $conn->real_escape_string($searchValue);
    $query .= " AND (
                name LIKE '%$searchValue%' OR 
                rate LIKE '%$searchValue%'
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
$totalRecordsQuery = $conn->query("SELECT COUNT(*) as total FROM ss_table WHERE status != 3");
$totalRecords = $totalRecordsQuery->fetch_assoc()['total'];

// Get filtered total
$filteredQuery = "SELECT COUNT(*) as filtered 
                  FROM ss_table
                  WHERE status != 3";
                  
if (!empty($searchValue)) {
    $filteredQuery .= " AND (
                       name LIKE '%$searchValue%' OR 
                       rate LIKE '%$searchValue%'
                      )";
}

$filteredResult = $conn->query($filteredQuery);
$filteredRecords = $filteredResult->fetch_assoc()['filtered'];

// Prepare data array
$data = array();
while ($row = $result->fetch_assoc()) {
    $data[] = array(
        'id' => $row['id'],
        'name' => $row['name'],
        'rate' => $row['rate'],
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
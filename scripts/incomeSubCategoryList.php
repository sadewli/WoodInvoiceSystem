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
$orderDir = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'ASC';

// Define column mapping
$columns = array(
    0 => 's.id',
    1 => 'm.main_category_name',
    2 => 's.sub_category_name',
    3 => 's.description',
    4 => 's.status'
);

$orderColumnName = isset($columns[$orderColumn]) ? $columns[$orderColumn] : 's.id';

// Build base query
$query = "SELECT SQL_CALC_FOUND_ROWS 
            s.id, 
            m.main_category_name, 
            s.sub_category_name, 
            s.description, 
            s.status 
          FROM tbl_income_sub_categories s
          LEFT JOIN tbl_income_main_categories m ON m.id = s.main_category_id
          WHERE s.status IN (1, 2)"; // Only active and inactive, not deleted

// Add search
if (!empty($searchValue)) {
    $searchValue = $conn->real_escape_string($searchValue);
    $query .= " AND (s.sub_category_name LIKE '%$searchValue%' 
               OR m.main_category_name LIKE '%$searchValue%' 
               OR s.description LIKE '%$searchValue%')";
}

// Add order
$query .= " ORDER BY $orderColumnName $orderDir";

// Add limit
$query .= " LIMIT $start, $length";

// Debug: Uncomment to see the query
// error_log("Sub Category Query: " . $query);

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
$totalRecordsQuery = $conn->query("SELECT COUNT(*) as total FROM tbl_income_sub_categories WHERE status IN (1, 2)");
$totalRecords = $totalRecordsQuery->fetch_assoc()['total'];

// Get filtered total
$filteredQuery = "SELECT COUNT(*) as filtered 
                  FROM tbl_income_sub_categories s
                  LEFT JOIN tbl_income_main_categories m ON m.id = s.main_category_id
                  WHERE s.status IN (1, 2)";
                  
if (!empty($searchValue)) {
    $filteredQuery .= " AND (s.sub_category_name LIKE '%$searchValue%' 
                       OR m.main_category_name LIKE '%$searchValue%' 
                       OR s.description LIKE '%$searchValue%')";
}

$filteredResult = $conn->query($filteredQuery);
$filteredRecords = $filteredResult->fetch_assoc()['filtered'];

// Prepare data array
$data = array();
while ($row = $result->fetch_assoc()) {
    $data[] = array(
        'id' => $row['id'],
        'main_category_name' => $row['main_category_name'] ? $row['main_category_name'] : '-',
        'sub_category_name' => $row['sub_category_name'] ? $row['sub_category_name'] : '-',
        'description' => $row['description'] ? $row['description'] : '-',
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
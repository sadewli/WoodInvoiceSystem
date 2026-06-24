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
    0 => 'idtbl_pieces_type',
    1 => 'piece_type_name',
    2 => 'length',
    3 => 'cft_per_unit',
    4 => 'description',
    5 => 'status',
    6 => 'idtbl_pieces_type'
);

$orderColumnName = isset($columns[$orderColumn]) ? $columns[$orderColumn] : 'idtbl_pieces_type';

// Build base query
$query = "SELECT SQL_CALC_FOUND_ROWS 
            idtbl_pieces_type as id,
            piece_type_name,
            length,
            width,
            height,
            cft_per_unit,
            description,
            status
          FROM tbl_grn_pieces_type
          WHERE status != 3";

// Add search
if (!empty($searchValue)) {
    $searchValue = $conn->real_escape_string($searchValue);
    $query .= " AND (
                piece_type_name LIKE '%$searchValue%' OR 
                description LIKE '%$searchValue%' OR 
                CONCAT(length, ' × ', width, ' × ', height) LIKE '%$searchValue%'
               )";
}

// Add order
$query .= " ORDER BY $orderColumnName $orderDir";

// Add limit
$query .= " LIMIT $start, $length";

// Execute query
$result = $conn->query($query);

if (!$result) {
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
$totalRecordsQuery = $conn->query("SELECT COUNT(*) as total FROM tbl_grn_pieces_type WHERE status != 3");
$totalRecords = $totalRecordsQuery->fetch_assoc()['total'];

// Get filtered total
$filteredQuery = "SELECT COUNT(*) as filtered 
                  FROM tbl_grn_pieces_type
                  WHERE status != 3";
                  
if (!empty($searchValue)) {
    $filteredQuery .= " AND (
                       piece_type_name LIKE '%$searchValue%' OR 
                       description LIKE '%$searchValue%' OR 
                       CONCAT(length, ' × ', width, ' × ', height) LIKE '%$searchValue%'
                      )";
}

$filteredResult = $conn->query($filteredQuery);
$filteredRecords = $filteredResult->fetch_assoc()['filtered'];

// Prepare data array
$data = array();
while ($row = $result->fetch_assoc()) {
    $data[] = array(
        'id' => $row['id'],
        'piece_type_name' => $row['piece_type_name'],
        'length' => $row['length'],
        'width' => $row['width'],
        'height' => $row['height'],
        'dimensions' => $row['length'] . ' × ' . $row['width'] . ' × ' . $row['height'],
        'cft_per_unit' => $row['cft_per_unit'],
        'description' => $row['description'],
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
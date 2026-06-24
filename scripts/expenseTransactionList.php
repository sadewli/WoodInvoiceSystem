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
    0 => 't.idtbl_expense_transaction',
    1 => 't.transaction_date',
    2 => 'mc.main_category_name',
    3 => 'sc.sub_category_name',
    4 => 's.supplier_name',
    5 => 't.amount',
    6 => 't.tax_amount',
    7 => 't.total_amount',
    8 => 'pm.payment_method_name',
    9 => 't.status'
);

$orderColumnName = isset($columns[$orderColumn]) ? $columns[$orderColumn] : 't.idtbl_expense_transaction';

// Build base query
$query = "SELECT SQL_CALC_FOUND_ROWS 
            t.idtbl_expense_transaction as id,
            DATE_FORMAT(t.transaction_date, '%Y-%m-%d') as transaction_date,
            mc.main_category_name,
            sc.sub_category_name,
            s.supplier_name,
            pm.payment_method_name,
            t.amount,
            t.tax_amount,
            t.total_amount,
            t.description,
            t.status
          FROM tbl_expense_transaction t
          LEFT JOIN tbl_expense_main_categories mc ON mc.id = t.main_category_id
          LEFT JOIN tbl_expense_sub_categories sc ON sc.id = t.sub_category_id
          LEFT JOIN tbl_supplier s ON s.supplier_id = t.supplier_id
          LEFT JOIN tbl_payment_method pm ON pm.payment_method_id = t.payment_method_id
          WHERE t.status IN (1, 2)"; // Only active and cancelled, not deleted

// Add search
if (!empty($searchValue)) {
    $searchValue = $conn->real_escape_string($searchValue);
    $query .= " AND (
                mc.main_category_name LIKE '%$searchValue%' OR 
                sc.sub_category_name LIKE '%$searchValue%' OR 
                s.supplier_name LIKE '%$searchValue%' OR 
                pm.payment_method_name LIKE '%$searchValue%' OR
                DATE_FORMAT(t.transaction_date, '%Y-%m-%d') LIKE '%$searchValue%' OR
                t.description LIKE '%$searchValue%' OR
                t.amount LIKE '%$searchValue%' OR
                t.tax_amount LIKE '%$searchValue%' OR
                t.total_amount LIKE '%$searchValue%'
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
$totalRecordsQuery = $conn->query("SELECT COUNT(*) as total FROM tbl_expense_transaction WHERE status IN (1, 2)");
$totalRecords = $totalRecordsQuery->fetch_assoc()['total'];

// Get filtered total
$filteredQuery = "SELECT COUNT(*) as filtered 
                  FROM tbl_expense_transaction t
                  LEFT JOIN tbl_expense_main_categories mc ON mc.id = t.main_category_id
                  LEFT JOIN tbl_expense_sub_categories sc ON sc.id = t.sub_category_id
                  LEFT JOIN tbl_supplier s ON s.supplier_id = t.supplier_id
                  LEFT JOIN tbl_payment_method pm ON pm.payment_method_id = t.payment_method_id
                  WHERE t.status IN (1, 2)";
                  
if (!empty($searchValue)) {
    $filteredQuery .= " AND (
                       mc.main_category_name LIKE '%$searchValue%' OR 
                       sc.sub_category_name LIKE '%$searchValue%' OR 
                       s.supplier_name LIKE '%$searchValue%' OR 
                       pm.payment_method_name LIKE '%$searchValue%' OR
                       DATE_FORMAT(t.transaction_date, '%Y-%m-%d') LIKE '%$searchValue%' OR
                       t.description LIKE '%$searchValue%' OR
                       t.amount LIKE '%$searchValue%' OR
                       t.tax_amount LIKE '%$searchValue%' OR
                       t.total_amount LIKE '%$searchValue%'
                      )";
}

$filteredResult = $conn->query($filteredQuery);
$filteredRecords = $filteredResult->fetch_assoc()['filtered'];

// Prepare data array
$data = array();
while ($row = $result->fetch_assoc()) {
    $data[] = array(
        'id' => $row['id'],
        'transaction_date' => $row['transaction_date'],
        'main_category_name' => $row['main_category_name'] ? $row['main_category_name'] : '-',
        'sub_category_name' => $row['sub_category_name'] ? $row['sub_category_name'] : '-',
        'supplier_name' => $row['supplier_name'] ? $row['supplier_name'] : '-',
        'payment_method_name' => $row['payment_method_name'] ? $row['payment_method_name'] : '-',
        'amount' => $row['amount'],
        'tax_amount' => $row['tax_amount'],
        'total_amount' => $row['total_amount'],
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
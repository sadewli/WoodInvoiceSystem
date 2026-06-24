<?php
// Database connection
require('config.php');

// Create connection
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get parameters
$draw = isset($_POST['draw']) ? $_POST['draw'] : 1;
$start = isset($_POST['start']) ? $_POST['start'] : 0;
$length = isset($_POST['length']) ? $_POST['length'] : 10;
$searchValue = isset($_POST['search']['value']) ? $_POST['search']['value'] : '';
$orderColumn = isset($_POST['order'][0]['column']) ? $_POST['order'][0]['column'] : 0;
$orderDir = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'DESC';
$start_date = isset($_POST['start_date']) ? $_POST['start_date'] : date('Y-m-01');
$end_date = isset($_POST['end_date']) ? $_POST['end_date'] : date('Y-m-d');
$report_type = isset($_POST['report_type']) ? $_POST['report_type'] : 'summary';

// Validate dates
if(empty($start_date) || empty($end_date)) {
    $start_date = date('Y-m-01');
    $end_date = date('Y-m-d');
}

// Get combined income and expense data
$data = array();

// Get income transactions
$income_query = "SELECT 
    'Income' as type,
    it.idtbl_income_transaction as id,
    it.transaction_date,
    imc.main_category_name as main_category,
    isc.sub_category_name as sub_category,
    sc.category_name as supplier_category,
    s.supplier_name as supplier,
    NULL as payment_method,
    it.amount,
    it.tax_amount,
    it.total_amount,
    it.description,
    DATE_FORMAT(it.insertdatetime, '%Y-%m-%d %H:%i:%s') as recorded_at
FROM tbl_income_transaction it
LEFT JOIN tbl_income_main_categories imc ON imc.id = it.main_category_id
LEFT JOIN tbl_income_sub_categories isc ON isc.id = it.sub_category_id
LEFT JOIN tbl_supplier_category sc ON sc.category_id = it.supplier_category_id
LEFT JOIN tbl_supplier s ON s.supplier_id = it.supplier_id
WHERE it.transaction_date BETWEEN '$start_date' AND '$end_date'
AND it.status = 1";

// Get expense transactions
$expense_query = "SELECT 
    'Expense' as type,
    et.idtbl_expense_transaction as id,
    et.transaction_date,
    emc.main_category_name as main_category,
    esc.sub_category_name as sub_category,
    sc.category_name as supplier_category,
    s.supplier_name as supplier,
    pm.payment_method_name as payment_method,
    et.amount,
    et.tax_amount,
    et.total_amount,
    et.description,
    DATE_FORMAT(et.insertdatetime, '%Y-%m-%d %H:%i:%s') as recorded_at
FROM tbl_expense_transaction et
LEFT JOIN tbl_expense_main_categories emc ON emc.id = et.main_category_id
LEFT JOIN tbl_expense_sub_categories esc ON esc.id = et.sub_category_id
LEFT JOIN tbl_supplier_category sc ON sc.category_id = et.supplier_category_id
LEFT JOIN tbl_supplier s ON s.supplier_id = et.supplier_id
LEFT JOIN tbl_payment_method pm ON pm.payment_method_id = et.payment_method_id
WHERE et.transaction_date BETWEEN '$start_date' AND '$end_date'
AND et.status = 1";

// Combine queries
$combined_query = "($income_query) UNION ALL ($expense_query) ORDER BY transaction_date DESC, id DESC";

// Execute query
$result = $conn->query($combined_query);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[] = array(
            'type' => $row['type'],
            'id' => $row['id'],
            'transaction_date' => $row['transaction_date'],
            'main_category' => $row['main_category'] ?: '-',
            'sub_category' => $row['sub_category'] ?: '-',
            'supplier_category' => $row['supplier_category'] ?: '-',
            'supplier' => $row['supplier'] ?: '-',
            'payment_method' => $row['payment_method'] ?: '-',
            'amount' => $row['amount'],
            'tax_amount' => $row['tax_amount'],
            'total_amount' => $row['total_amount'],
            'description' => $row['description'],
            'recorded_at' => $row['recorded_at']
        );
    }
}

// Get totals
$income_total = $conn->query("SELECT SUM(total_amount) as total FROM tbl_income_transaction WHERE transaction_date BETWEEN '$start_date' AND '$end_date' AND status = 1")->fetch_assoc()['total'];
$expense_total = $conn->query("SELECT SUM(total_amount) as total FROM tbl_expense_transaction WHERE transaction_date BETWEEN '$start_date' AND '$end_date' AND status = 1")->fetch_assoc()['total'];

$summary = array(
    'total_income' => $income_total ?: 0,
    'total_expense' => $expense_total ?: 0,
    'net_balance' => ($income_total ?: 0) - ($expense_total ?: 0),
    'period' => $start_date . ' to ' . $end_date
);

// Return JSON response
echo json_encode(array(
    "draw" => intval($draw),
    "recordsTotal" => count($data),
    "recordsFiltered" => count($data),
    "data" => $data,
    "summary" => $summary
));

$conn->close();
?>
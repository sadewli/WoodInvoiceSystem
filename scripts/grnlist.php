<?php
/*
 * DataTables server-side processing script for GRN List
 */

// DB table to use
$table = 'tbl_grn_master';

// Table's primary key
$primaryKey = 'idtbl_grn_master';

// Array of database columns which should be read and sent back to DataTables.
$columns = array(
    array('db' => '`gm`.`idtbl_grn_master`', 'dt' => 'idtbl_grn_master', 'field' => 'idtbl_grn_master'),
    array('db' => '`gm`.`grn_number`', 'dt' => 'grn_number', 'field' => 'grn_number'),
    array('db' => '`gm`.`grn_date`', 'dt' => 'grn_date', 'field' => 'grn_date'),
    array('db' => '`gm`.`total_amount`', 'dt' => 'total_amount', 'field' => 'total_amount'),
    array('db' => '`gm`.`status`', 'dt' => 'status', 'field' => 'status'),
    array('db' => '`gm`.`delete_status`', 'dt' => 'delete_status', 'field' => 'delete_status'),
    array('db' => '`s`.`supplier_name`', 'dt' => 'supplier_name', 'field' => 'supplier_name'),
    array('db' => '`s`.`supplier_type`', 'dt' => 'supplier_type', 'field' => 'supplier_type'),
    array(
        'db' => "CASE 
            WHEN `s`.`supplier_type` = 'inside' THEN `si`.`phone`
            ELSE `so`.`phone`
        END",
        'dt' => 'phone', 
        'field' => 'phone'
    )
);

// SQL server connection information
require('config.php');
$sql_details = array(
    'user' => $db_username,
    'pass' => $db_password,
    'db'   => $db_name,
    'host' => $db_host
);

require('ssp.customized.class.php');

// Additional WHERE clause
$extraWhere = "`gm`.`delete_status` = 0";

// Get search parameters from DataTables
$search_value = $_POST['search']['value'] ?? '';
$global_search = $_POST['global_search'] ?? '';
$start_date = $_POST['start_date'] ?? '';
$end_date = $_POST['end_date'] ?? '';
$supplier_type = $_POST['supplier_type'] ?? '';
$payment_status = $_POST['payment_status'] ?? 'all';

// Apply global search filter
if (!empty($global_search)) {
    $extraWhere .= " AND (
        `gm`.`grn_number` LIKE '%" . $global_search . "%' OR
        `s`.`supplier_name` LIKE '%" . $global_search . "%' OR
        `si`.`phone` LIKE '%" . $global_search . "%' OR
        `so`.`phone` LIKE '%" . $global_search . "%'
    )";
}

// Apply date filter
if (!empty($start_date) && !empty($end_date)) {
    $extraWhere .= " AND `gm`.`grn_date` >= '" . $start_date . "'";
    $extraWhere .= " AND `gm`.`grn_date` <= '" . $end_date . "'";
} elseif (!empty($start_date)) {
    $extraWhere .= " AND `gm`.`grn_date` >= '" . $start_date . "'";
} elseif (!empty($end_date)) {
    $extraWhere .= " AND `gm`.`grn_date` <= '" . $end_date . "'";
}

// Apply supplier type filter
if (!empty($supplier_type)) {
    $extraWhere .= " AND `s`.`supplier_type` = '" . $supplier_type . "'";
}

// Apply DataTables search if provided
if (!empty($search_value)) {
    $extraWhere .= " AND (
        `gm`.`grn_number` LIKE '%" . $search_value . "%' OR
        `s`.`supplier_name` LIKE '%" . $search_value . "%'
    )";
}

// JOIN query
$joinQuery = "FROM `tbl_grn_master` AS `gm`
              LEFT JOIN `tbl_supplier` AS `s` ON `s`.`supplier_id` = `gm`.`supplier_id` AND `s`.`status` = 1
              LEFT JOIN `tbl_supplier_inside` AS `si` ON `s`.`supplier_id` = `si`.`supplier_id` AND `s`.`supplier_type` = 'inside'
              LEFT JOIN `tbl_supplier_outside` AS `so` ON `s`.`supplier_id` = `so`.`supplier_id` AND `s`.`supplier_type` = 'outside'";

// Execute SSP query
$result = SSP::simple($_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere);

// Calculate payment information for each GRN and add to response
foreach ($result['data'] as &$row) {
    $grn_id = $row['idtbl_grn_master'];
    
    // Get total paid from payment history - අලුතින් advance_amount එකත් එක්කරලා
    $pdo = new PDO("mysql:host={$sql_details['host']};dbname={$sql_details['db']}", $sql_details['user'], $sql_details['pass']);
    
    // Get total paid (regular + advance)
    $stmt = $pdo->prepare("SELECT COALESCE(SUM(payment_amount + advance_amount), 0) as total_paid FROM tbl_grn_payment WHERE grn_master_id = ? AND status = 1");
    $stmt->execute([$grn_id]);
    $payment_data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Get last payment date
    $stmt2 = $pdo->prepare("SELECT MAX(payment_date) as last_payment_date FROM tbl_grn_payment WHERE grn_master_id = ? AND status = 1");
    $stmt2->execute([$grn_id]);
    $last_payment = $stmt2->fetch(PDO::FETCH_ASSOC);
    
    // Get payment count
    $stmt3 = $pdo->prepare("SELECT COUNT(*) as payment_count FROM tbl_grn_payment WHERE grn_master_id = ? AND status = 1");
    $stmt3->execute([$grn_id]);
    $payment_count = $stmt3->fetch(PDO::FETCH_ASSOC);
    
    // Get advance payment count and total
    $stmt4 = $pdo->prepare("SELECT 
        SUM(CASE WHEN payment_type = 'advance' THEN 1 ELSE 0 END) as advance_payment_count,
        SUM(CASE WHEN payment_type = 'advance' THEN advance_amount ELSE 0 END) as total_advance_paid
        FROM tbl_grn_payment 
        WHERE grn_master_id = ? AND status = 1");
    $stmt4->execute([$grn_id]);
    $advance_data = $stmt4->fetch(PDO::FETCH_ASSOC);
    
    $total_amount = floatval($row['total_amount']);
    $total_paid = floatval($payment_data['total_paid'] ?? 0);
    $remaining_balance = $total_amount - $total_paid;
    $total_advance_paid = floatval($advance_data['total_advance_paid'] ?? 0);
    $advance_payment_count = intval($advance_data['advance_payment_count'] ?? 0);
    
    // Apply payment status filter in PHP
    $include_row = true;
    if ($payment_status !== 'all') {
        switch($payment_status) {
            case 'unpaid':
                $include_row = ($total_paid == 0);
                break;
            case 'partial':
                $include_row = ($total_paid > 0 && $total_paid < $total_amount);
                break;
            case 'full':
                $include_row = ($total_paid >= $total_amount);
                break;
        }
    }
    
    // Remove row if it doesn't match payment status filter
    if (!$include_row) {
        $row = null;
        continue;
    }
    
    // Add payment information to row
    $row['total_paid'] = $total_paid;
    $row['remaining_balance'] = $remaining_balance;
    $row['last_payment_date'] = $last_payment['last_payment_date'] ?? null;
    $row['payment_count'] = $payment_count['payment_count'] ?? 0;
    $row['total_advance_paid'] = $total_advance_paid;
    $row['advance_payment_count'] = $advance_payment_count;
}

// Remove null rows (filtered out by payment status)
$result['data'] = array_filter($result['data']);
$result['data'] = array_values($result['data']); // Reindex array

// Update recordsTotal and recordsFiltered to match filtered data count
$result['recordsTotal'] = count($result['data']);
$result['recordsFiltered'] = count($result['data']);

echo json_encode($result);
?>
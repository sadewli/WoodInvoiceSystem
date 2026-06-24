<?php
/*
 * DataTables server-side processing script for Invoices
 */

// DB table to use
$table = 'invoices';

// Table's primary key
$primaryKey = 'id';

// Array of database columns which should be read and sent back to DataTables.
$columns = array(
    array('db' => '`i`.`id`', 'dt' => 'id', 'field' => 'id'),
    array('db' => '`i`.`invoice_no`', 'dt' => 'invoice_no', 'field' => 'invoice_no'),
    array('db' => '`i`.`invoice_date`', 'dt' => 'invoice_date', 'field' => 'invoice_date'),
    array('db' => '`i`.`customer_name`', 'dt' => 'customer_name', 'field' => 'customer_name'),
    array('db' => '`i`.`contact_number`', 'dt' => 'contact_number', 'field' => 'contact_number'),
    array('db' => 'GROUP_CONCAT(DISTINCT ii.wood_type SEPARATOR ", ")', 'dt' => 'wood_type', 'field' => 'wood_type'),
    array('db' => '`i`.`total_cubic_feet`', 'dt' => 'total_cubic_feet', 'field' => 'total_cubic_feet'),
    array('db' => '`i`.`total_amount`', 'dt' => 'total_amount', 'field' => 'total_amount'),
    array('db' => '`i`.`total_paid`', 'dt' => 'total_paid', 'field' => 'total_paid'),
    array('db' => '`i`.`payment_status`', 'dt' => 'payment_status', 'field' => 'payment_status')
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
$extraWhere = "`i`.`delete_status` = 0";

// Get search parameters
$search_field = $_POST['search_field'] ?? '';
$search_value = $_POST['q'] ?? '';
$payment_status = $_POST['payment_status'] ?? '';

// Apply search filters
if (!empty($search_value)) {
    if (!empty($search_field)) {
        if ($search_field === 'invoice_no') {
            $extraWhere .= " AND `i`.`invoice_no` LIKE '%" . $search_value . "%'";
        } elseif ($search_field === 'wood_type') {
            $extraWhere .= " AND `ii`.`wood_type` LIKE '%" . $search_value . "%'";
        } else {
            $extraWhere .= " AND `i`.`$search_field` LIKE '%" . $search_value . "%'";
        }
    } else {
        $extraWhere .= " AND (
            `i`.`invoice_no` LIKE '%" . $search_value . "%' OR
            `i`.`customer_name` LIKE '%" . $search_value . "%' OR
            `i`.`contact_number` LIKE '%" . $search_value . "%' OR
            `i`.`address` LIKE '%" . $search_value . "%' OR
            `ii`.`wood_type` LIKE '%" . $search_value . "%'
        )";
    }
}

// Apply payment status filter
if (!empty($payment_status) && $payment_status !== 'all') {
    $extraWhere .= " AND `i`.`payment_status` = '" . $payment_status . "'";
}

// JOIN query
$joinQuery = "FROM `invoices` AS `i`
              LEFT JOIN `invoice_items` AS `ii` ON `ii`.`invoice_id` = `i`.`id`";

// Group by
$groupBy = "`i`.`id`";

echo json_encode(
    SSP::simple($_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere, $groupBy)
);
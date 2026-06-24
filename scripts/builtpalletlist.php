<?php
/*
 * DataTables server-side processing script for Pallet List
 */

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// DB table to use
$table = 'tbl_pallet_master';

// Table's primary key
$primaryKey = 'idtbl_pallet_master';

// Array of database columns which should be read and sent back to DataTables.
$columns = array(
    array('db' => '`pm`.`idtbl_pallet_master`', 'dt' => 0, 'field' => 'idtbl_pallet_master'),
    array('db' => '`pm`.`pallet_id`', 'dt' => 1, 'field' => 'pallet_id'),
    array('db' => '`cm`.`customer_name`', 'dt' => 2, 'field' => 'customer_name'),
    array('db' => '`pt`.`pallet_name`', 'dt' => 3, 'field' => 'pallet_name'),
    array('db' => '`pm`.`total_cft`', 'dt' => 4, 'field' => 'total_cft'),
    array('db' => '`pm`.`pallet_date`', 'dt' => 5, 'field' => 'pallet_date'),
    array('db' => '`pm`.`insertdatetime`', 'dt' => 6, 'field' => 'insertdatetime')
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

$joinQuery = "FROM `tbl_pallet_master` AS `pm` 
              LEFT JOIN `tbl_customer_master` AS `cm` ON `cm`.`idtbl_customer_master` = `pm`.`customer_id`
              LEFT JOIN `tbl_pallet_types` AS `pt` ON `pt`.`idtbl_pallet_types` = `pm`.`pallet_type_id`";
$extraWhere = "`pm`.`delete_status` = 0"; // Only show non-deleted pallets

// Add custom search conditions if needed
if (isset($_POST['search']['value']) && !empty($_POST['search']['value'])) {
    $searchValue = $_POST['search']['value'];
    $extraWhere .= " AND (
        `pm`.`pallet_id` LIKE '%" . $searchValue . "%' OR 
        `cm`.`customer_name` LIKE '%" . $searchValue . "%' OR
        `pt`.`pallet_name` LIKE '%" . $searchValue . "%' OR
        `pm`.`total_cft` LIKE '%" . $searchValue . "%'
    )";
}

echo json_encode(
    SSP::simple($_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere)
);
?>
<?php

/*
 * DataTables server-side processing script for Dispatch List
 */

// DB table to use
$table = 'tbl_dispatch_master';

// Table's primary key
$primaryKey = 'idtbl_dispatch_master';

// Array of database columns which should be read and sent back to DataTables.
$columns = array(
    array('db' => '`dm`.`dispatch_no`', 'dt' => 0, 'field' => 'dispatch_no'),
    array('db' => '`dm`.`dispatch_date`', 'dt' => 1, 'field' => 'dispatch_date'),
    array('db' => '`cm`.`customer_name`', 'dt' => 2, 'field' => 'customer_name'),
    array('db' => '`dm`.`vehicle_no`', 'dt' => 3, 'field' => 'vehicle_no'),
    array('db' => '`dm`.`driver_name`', 'dt' => 4, 'field' => 'driver_name'),
    array('db' => '`dm`.`total_pallets`', 'dt' => 5, 'field' => 'total_pallets'),
    array('db' => '`dm`.`total_qty`', 'dt' => 6, 'field' => 'total_qty'),
    array('db' => '`dm`.`status`', 'dt' => 7, 'field' => 'status'),
    array('db' => '`dm`.`idtbl_dispatch_master`', 'dt' => 8, 'field' => 'idtbl_dispatch_master')
);

// SQL server connection information
require('config.php');
$sql_details = array(
	'user' => $db_username,
	'pass' => $db_password,
	'db'   => $db_name,
	'host' => $db_host
);

require('ssp.customized.class.php' );

$joinQuery = "FROM `tbl_dispatch_master` AS `dm` 
              LEFT JOIN `tbl_customer_master` AS `cm` 
              ON `cm`.`idtbl_customer_master` = `dm`.`customer_id`";

// Build WHERE clause based on filters
$extraWhere = "`dm`.`delete_status` = 0";

// Add date filter
if(isset($_POST['dateFrom']) && !empty($_POST['dateFrom']) && 
   isset($_POST['dateTo']) && !empty($_POST['dateTo'])) {
    $extraWhere .= " AND `dm`.`dispatch_date` BETWEEN '" . $_POST['dateFrom'] . "' AND '" . $_POST['dateTo'] . "'";
}

// Add search filter
if(isset($_POST['search']) && !empty($_POST['search'])) {
    $search = $_POST['search'];
    $extraWhere .= " AND (`dm`.`dispatch_no` LIKE '%" . $search . "%' OR 
                         `cm`.`customer_name` LIKE '%" . $search . "%' OR 
                         `dm`.`vehicle_no` LIKE '%" . $search . "%' OR 
                         `dm`.`driver_name` LIKE '%" . $search . "%')";
}

echo json_encode(
	SSP::simple( $_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere)
);
<?php

/*
 * DataTables server-side processing script for Stock Log
 */

// DB table to use
$table = 'tbl_pallet_stock_log';

// Table's primary key
$primaryKey = 'idtbl_pallet_stock_log';

// Array of database columns which should be read and sent back to DataTables.
$columns = array(
    array('db' => '`sl`.`insertdatetime`', 'dt' => 0, 'field' => 'insertdatetime'),
    array('db' => '`ps`.`length`', 'dt' => 1, 'field' => 'length'),
    array('db' => '`ps`.`width`', 'dt' => 2, 'field' => 'width'),
    array('db' => '`ps`.`height`', 'dt' => 3, 'field' => 'height'),
    array('db' => '`wt`.`wood_type_name`', 'dt' => 4, 'field' => 'wood_type_name'),
    array('db' => '`sl`.`quantity_change`', 'dt' => 5, 'field' => 'quantity_change'),
    array('db' => '`sl`.`reason`', 'dt' => 6, 'field' => 'reason'),
    array('db' => '`sl`.`remarks`', 'dt' => 7, 'field' => 'remarks'),
    array('db' => '`sl`.`remaining_stock`', 'dt' => 8, 'field' => 'remaining_stock')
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

$joinQuery = "FROM `tbl_pallet_stock_log` AS `sl` 
              JOIN `tbl_pallet_size` AS `ps` ON (`ps`.`idtbl_pallet_size` = `sl`.`pallet_size_id`)
              JOIN `tbl_wood_type` AS `wt` ON (`wt`.`idtbl_wood_type` = `ps`.`wood_type_id`)";

// Build extra where clause based on filters
$extraWhere = "";
if (isset($_POST['dateFrom']) && !empty($_POST['dateFrom'])) {
    $extraWhere .= "DATE(sl.insertdatetime) >= '" . $_POST['dateFrom'] . "'";
}
if (isset($_POST['dateTo']) && !empty($_POST['dateTo'])) {
    if ($extraWhere != "") $extraWhere .= " AND ";
    $extraWhere .= "DATE(sl.insertdatetime) <= '" . $_POST['dateTo'] . "'";
}
if (isset($_POST['reason']) && !empty($_POST['reason'])) {
    if ($extraWhere != "") $extraWhere .= " AND ";
    $extraWhere .= "sl.reason = '" . $_POST['reason'] . "'";
}

echo json_encode(
	SSP::simple( $_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere)
);
<?php
/*
 * DataTables server-side processing script for Stock Report
 */

// DB table to use
$table = 'tbl_monthly_log_stock';

// Table's primary key
$primaryKey = 'id';

// Array of database columns which should be read and sent back to DataTables.
$columns = array(
    array('db' => '`mls`.`id`', 'dt' => 0, 'field' => 'id'),
    array('db' => '`mls`.`process_date`', 'dt' => 1, 'field' => 'process_date'),
    array('db' => '`mls`.`month`', 'dt' => 2, 'field' => 'month'),
    array('db' => '`mls`.`balance`', 'dt' => 3, 'field' => 'balance'),
    array('db' => '`mls`.`insertdatetime`', 'dt' => 4, 'field' => 'insertdatetime')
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

$joinQuery = "FROM `tbl_monthly_log_stock` AS `mls`";
$extraWhere = "1=1";

echo json_encode(
	SSP::simple( $_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere)
);
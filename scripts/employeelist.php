<?php

/*
 * DataTables server-side processing script for Employee
 */

// DB table to use
$table = 'tbl_employee_master';

// Table's primary key
$primaryKey = 'idtbl_employee_master';

// Array of database columns which should be read and sent back to DataTables.
$columns = array(
    array('db' => '`e`.`idtbl_employee_master`', 'dt' => 0, 'field' => 'idtbl_employee_master'),
    array('db' => '`e`.`employee_name`', 'dt' => 1, 'field' => 'employee_name'),
    array('db' => '`e`.`note`', 'dt' => 2, 'field' => 'note'),
    array('db' => '`e`.`status`', 'dt' => 3, 'field' => 'status')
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

$joinQuery = "FROM `tbl_employee_master` AS `e`";
$extraWhere = "`e`.`status` IN (1, 2)";

echo json_encode(
	SSP::simple( $_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere)
);
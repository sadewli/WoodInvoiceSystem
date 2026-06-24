<?php

/*
 * DataTables server-side processing script for Wood Types
 */

// DB table to use
$table = 'tbl_wood_type';

// Table's primary key
$primaryKey = 'idtbl_wood_type';

// Array of database columns which should be read and sent back to DataTables.
$columns = array(
    array('db' => '`wt`.`idtbl_wood_type`', 'dt' => 0, 'field' => 'idtbl_wood_type'),
    array('db' => '`wt`.`wood_type_name`', 'dt' => 1, 'field' => 'wood_type_name'),
    array('db' => '`wt`.`description`', 'dt' => 2, 'field' => 'description'),
    array('db' => '`wt`.`status`', 'dt' => 3, 'field' => 'status')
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

$joinQuery = "FROM `tbl_wood_type` AS `wt`";
$extraWhere = "`wt`.`status` IN (1, 2)";

echo json_encode(
	SSP::simple( $_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere)
);
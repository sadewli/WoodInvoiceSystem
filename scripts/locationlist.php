<?php

/*
 * DataTables server-side processing script for Location
 */

// DB table to use
$table = 'tbl_location_master';

// Table's primary key
$primaryKey = 'idtbl_location';

// Array of database columns which should be read and sent back to DataTables.
$columns = array(
    array('db' => '`l`.`idtbl_location`', 'dt' => 0, 'field' => 'idtbl_location'),
    array('db' => '`l`.`location_name`', 'dt' => 1, 'field' => 'location_name'),
    array('db' => '`l`.`description`', 'dt' => 2, 'field' => 'description'),
    array('db' => '`l`.`status`', 'dt' => 3, 'field' => 'status')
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

$joinQuery = "FROM `tbl_location_master` AS `l`";
$extraWhere = "`l`.`status` IN (1, 0)"; // Active (1) and Inactive (0), not Deleted (3)

echo json_encode(
	SSP::simple( $_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere)
);
<?php

/*
 * DataTables server-side processing script for Supplier Category
 */

// DB table to use
$table = 'tbl_supplier_category';

// Table's primary key
$primaryKey = 'category_id';

// Array of database columns which should be read and sent back to DataTables.
$columns = array(
    array('db' => '`sc`.`category_id`', 'dt' => 0, 'field' => 'category_id'),
    array('db' => '`sc`.`category_name`', 'dt' => 1, 'field' => 'category_name'),
    array('db' => '`sc`.`description`', 'dt' => 2, 'field' => 'description'),
    array('db' => '`sc`.`status`', 'dt' => 3, 'field' => 'status')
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

$joinQuery = "FROM `tbl_supplier_category` AS `sc`";
$extraWhere = "`sc`.`status` IN (1, 2)"; // Active (1) and Inactive (2), not Deleted (3)

echo json_encode(
	SSP::simple( $_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere)
);
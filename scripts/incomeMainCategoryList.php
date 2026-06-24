<?php

/*
 * DataTables server-side processing script for Income Main Categories
 */

// DB table to use
$table = 'tbl_income_main_categories';

// Table's primary key
$primaryKey = 'id';

// Array of database columns which should be read and sent back to DataTables.
$columns = array(
    array('db' => '`m`.`id`', 'dt' => 0, 'field' => 'id'),
    array('db' => '`m`.`main_category_name`', 'dt' => 1, 'field' => 'main_category_name'),
    array('db' => '`m`.`description`', 'dt' => 2, 'field' => 'description'),
    array('db' => '`m`.`status`', 'dt' => 3, 'field' => 'status')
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

$joinQuery = "FROM `tbl_income_main_categories` AS `m`";
$extraWhere = "`m`.`status` IN (1, 2)"; // Active (1) and Inactive (2), not Deleted (3)

echo json_encode(
    SSP::simple( $_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere)
);
<?php

/*
 * DataTables server-side processing script for GRN Pieces Types
 */

// DB table to use
$table = 'tbl_grn_pieces_type';

// Table's primary key
$primaryKey = 'idtbl_pieces_type';

// Array of database columns which should be read and sent back to DataTables.
$columns = array(
    array('db' => '`pt`.`idtbl_pieces_type`', 'dt' => 0, 'field' => 'idtbl_pieces_type'),
    array('db' => '`pt`.`piece_type_name`', 'dt' => 1, 'field' => 'piece_type_name'),
    array('db' => '`pt`.`length`', 'dt' => 2, 'field' => 'length'),
    array('db' => '`pt`.`width`', 'dt' => 3, 'field' => 'width'),
    array('db' => '`pt`.`height`', 'dt' => 4, 'field' => 'height'),
    array('db' => '`pt`.`cft_per_unit`', 'dt' => 5, 'field' => 'cft_per_unit'),
    array('db' => '`pt`.`description`', 'dt' => 6, 'field' => 'description'),
    array('db' => '`pt`.`status`', 'dt' => 7, 'field' => 'status')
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

$joinQuery = "FROM `tbl_grn_pieces_type` AS `pt`";
$extraWhere = "`pt`.`status` IN (1, 2)"; // Only show active and inactive, not deleted

// Add user ID filter if needed
if (isset($_POST['userID']) && !empty($_POST['userID'])) {
    // You can add user-specific filtering here if needed
    // For example: $extraWhere .= " AND `pt`.`user_id` = '" . $_POST['userID'] . "'";
}

echo json_encode(
    SSP::simple($_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere)
);
?>
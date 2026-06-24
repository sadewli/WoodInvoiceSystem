<?php
/*
 * DataTables server-side processing script for Item Profile.
 */

// DB table to use
$table = 'tbl_mainitem_profile';

// Table's primary key
$primaryKey = 'idtbl_mainitem_profile';

// Array of database columns which should be read and sent back to DataTables
$columns = array(
    array(
        'db' => '`u`.`idtbl_mainitem_profile`',
        'dt' => 'idtbl_mainitem_profile',
        'field' => 'idtbl_mainitem_profile',
    ),
    array(
        'db' => '`c`.`name`',
        'dt' => 'customer_name',
        'field' => 'name',
    ),
    array(
        'db' => '`mi`.`itemname`',
        'dt' => 'item_name',
        'field' => 'itemname',
    ),
    array(
        'db' => '`u`.`idtbl_mainitem_profile`',
        'dt' => 'action',
        'field' => 'idtbl_mainitem_profile',
        'formatter' => function($d, $row) {
            return $d; // This will be handled by JavaScript render function
        }
    )
);

// SQL server connection information
require('config.php');
$sql_details = array(
    'user' => $db_username,
    'pass' => $db_password,
    'db'   => $db_name,
    'host' => $db_host
);

// Join query
$joinQuery = "FROM `tbl_mainitem_profile` AS `u` 
              LEFT JOIN `tbl_mainitems` AS `mi` ON `mi`.`idtbl_mainitems` = `u`.`tbl_mainitems_idtbl_mainitems`
              LEFT JOIN `tbl_customer` AS `c` ON `c`.`idtbl_customer` = `mi`.`tbl_customer_idtbl_customer`";

// Extra where clause
$extraWhere = "`u`.`status` = 1";

require('ssp.customized.class.php');

echo json_encode(
    SSP::simple($_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere)
);
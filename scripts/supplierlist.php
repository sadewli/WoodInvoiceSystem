<?php

/*
 * DataTables server-side processing script for Supplier
 */

// DB table to use
$table = 'tbl_supplier';

// Table's primary key
$primaryKey = 'supplier_id';

// Array of database columns which should be read and sent back to DataTables.
$columns = array(
    array('db' => '`s`.`supplier_id`', 'dt' => 0, 'field' => 'supplier_id'),
    array('db' => '`s`.`supplier_name`', 'dt' => 1, 'field' => 'supplier_name'),
    array('db' => '`s`.`supplier_type`', 'dt' => 2, 'field' => 'supplier_type'),
    array('db' => '`sc`.`category_name`', 'dt' => 3, 'field' => 'category_name'),
    array(
        'db' => 'CASE 
                    WHEN `s`.`supplier_type` = "inside" THEN `si`.`phone`
                    WHEN `s`.`supplier_type` = "outside" THEN `so`.`phone`
                    ELSE NULL 
                 END',
        'dt' => 4, 
        'field' => 'phone',
        'as' => 'phone'
    ),
    array('db' => '`s`.`status`', 'dt' => 5, 'field' => 'status')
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

$joinQuery = "FROM `tbl_supplier` AS `s`
              LEFT JOIN `tbl_supplier_category` AS `sc` ON `s`.`category_id` = `sc`.`category_id`
              LEFT JOIN `tbl_supplier_inside` AS `si` ON `s`.`supplier_id` = `si`.`supplier_id` AND `s`.`supplier_type` = 'inside'
              LEFT JOIN `tbl_supplier_outside` AS `so` ON `s`.`supplier_id` = `so`.`supplier_id` AND `s`.`supplier_type` = 'outside'";

$extraWhere = "`s`.`status` IN (1, 2)"; // Active (1) and Inactive (2), not Deleted (3)

echo json_encode(
	SSP::simple( $_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere)
);
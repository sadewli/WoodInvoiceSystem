<?php
/*
 * DataTables server-side processing script for User Privilege
 */

// DB table to use
$table = 'tbl_privilege';

// Table's primary key
$primaryKey = 'idtbl_privilege';

// Column definitions
$columns = array(
    array( 'db' => '`u`.`idtbl_privilege`', 'dt' => 0, 'field' => 'idtbl_privilege' ),
    array( 'db' => '`ua`.`name`', 'dt' => 1, 'field' => 'name' ),
    array( 'db' => '`ub`.`menu_name`', 'dt' => 2, 'field' => 'menu_name' ),
    array( 'db' => '`u`.`can_add`', 'dt' => 3, 'field' => 'can_add' ),
    array( 'db' => '`u`.`can_edit`', 'dt' => 4, 'field' => 'can_edit' ),
    array( 'db' => '`u`.`can_statuschange`', 'dt' => 5, 'field' => 'can_statuschange' ),
    array( 'db' => '`u`.`can_remove`', 'dt' => 6, 'field' => 'can_remove' ),
    array( 'db' => '`u`.`status`', 'dt' => 7, 'field' => 'status' )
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

$joinQuery = "FROM `tbl_privilege` AS `u` 
              JOIN `tbl_user` AS `ua` ON (`ua`.`idtbl_user` = `u`.`tbl_user_idtbl_user`) 
              JOIN `tbl_menu_list` AS `ub` ON (`ub`.`idtbl_menu_list` = `u`.`tbl_menu_list_idtbl_menu_list`)";

if($_POST['userID'] == 1){
    $extraWhere = "`u`.`status` IN (1, 2)";
} else {
    $extraWhere = "`u`.`status` IN (1, 2) AND `ua`.`idtbl_user` != 1";
}

echo json_encode(
	SSP::simple( $_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere)
);
?>
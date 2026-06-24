<?php
/*
 * DataTables server-side processing script for Customer Master
 * Updated to match your SSP class structure
 */

// DB table to use
$table = 'tbl_customer_master';

// Table's primary key
$primaryKey = 'idtbl_customer_master';

// Array of database columns which should be read and sent back to DataTables.
// The `db` parameter represents the column name in the database
// The `dt` parameter represents the DataTables column identifier
$columns = array(
    array(
        'db' => 'idtbl_customer_master',
        'dt' => 0,
        'field' => 'idtbl_customer_master',
        'formatter' => function($d, $row) {
            // This will be replaced with serial number in JavaScript
            return $d;
        }
    ),
    array(
        'db' => 'customer_code',
        'dt' => 1,
        'field' => 'customer_code'
    ),
    array(
        'db' => 'customer_name',
        'dt' => 2,
        'field' => 'customer_name'
    ),
    array(
        'db' => 'contact_person',
        'dt' => 3,
        'field' => 'contact_person',
        'formatter' => function($d, $row) {
            return $d ? $d : '<span class="text-muted">-</span>';
        }
    ),
    array(
        'db' => 'phone',
        'dt' => 4,
        'field' => 'phone',
        'formatter' => function($d, $row) {
            return $d ? $d : '<span class="text-muted">-</span>';
        }
    ),
    array(
        'db' => 'status',
        'dt' => 5,
        'field' => 'status',
        'formatter' => function($d, $row) {
            if($d == 1) {
                return '<span class="badge badge-success">Active</span>';
            } else if($d == 2) {
                return '<span class="badge badge-warning">Inactive</span>';
            } else {
                return '<span class="badge badge-danger">Deleted</span>';
            }
        }
    ),
    array(
        'db' => 'idtbl_customer_master',
        'dt' => 6,
        'field' => 'actions',
        'formatter' => function($d, $row) {
            $status = $row['status'];
            
            $buttons = '<div class="btn-group btn-group-sm" role="group">';
            
            // View Button
            $buttons .= '<button class="btn btn-info btn-sm btnView mr-1" data-id="' . $d . '" title="View Details">';
            $buttons .= '<i class="fas fa-eye"></i>';
            $buttons .= '</button>';
            
            // Edit Button
            $buttons .= '<button class="btn btn-primary btn-sm btnEdit mr-1" data-id="' . $d . '" title="Edit">';
            $buttons .= '<i class="fas fa-edit"></i>';
            $buttons .= '</button>';
            
            // Status Buttons
            if($status == 1) {
                $buttons .= '<button class="btn btn-warning btn-sm btnStatus mr-1" data-id="' . $d . '" data-type="2" title="Deactivate">';
                $buttons .= '<i class="fas fa-pause"></i>';
                $buttons .= '</button>';
            } else if($status == 2) {
                $buttons .= '<button class="btn btn-success btn-sm btnStatus mr-1" data-id="' . $d . '" data-type="1" title="Activate">';
                $buttons .= '<i class="fas fa-play"></i>';
                $buttons .= '</button>';
            }
            
            // Delete Button
            if($status != 3) {
                $buttons .= '<button class="btn btn-danger btn-sm btnDelete" data-id="' . $d . '" data-type="3" title="Delete">';
                $buttons .= '<i class="fas fa-trash"></i>';
                $buttons .= '</button>';
            }
            
            $buttons .= '</div>';
            return $buttons;
        }
    ),
    array(
        'db' => 'address',
        'dt' => 7,
        'field' => 'address'
    ),
    array(
        'db' => 'note',
        'dt' => 8,
        'field' => 'note'
    ),
    array(
        'db' => 'insertdatetime',
        'dt' => 9,
        'field' => 'insertdatetime',
        'formatter' => function($d, $row) {
            return $d ? date('Y-m-d H:i', strtotime($d)) : '-';
        }
    ),
    array(
        'db' => 'updatedatetime',
        'dt' => 10,
        'field' => 'updatedatetime',
        'formatter' => function($d, $row) {
            return $d ? date('Y-m-d H:i', strtotime($d)) : '-';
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

require('ssp.customized.class.php');

// Extra WHERE clause (only show active and inactive customers, not deleted)
$extraWhere = "status IN (1, 2)";

echo json_encode(
    SSP::simple($_POST, $sql_details, $table, $primaryKey, $columns, null, $extraWhere)
);
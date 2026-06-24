<?php
/*
 * DataTables server-side processing script for Dispatch List
 * This file should be placed in the "scripts" folder
 */

// DB table to use
$table = 'tbl_dispatch_master';

// Table's primary key
$primaryKey = 'idtbl_dispatch_master';

// Array of database columns
$columns = array(
    array('db' => '`dm`.`idtbl_dispatch_master`', 'dt' => 0, 'field' => 'idtbl_dispatch_master'),
    array('db' => '`dm`.`dispatch_no`', 'dt' => 1, 'field' => 'dispatch_no'),
    array('db' => '`dm`.`dispatch_date`', 'dt' => 2, 'field' => 'dispatch_date'),
    array('db' => '`cm`.`customer_name`', 'dt' => 3, 'field' => 'customer_name'),
    array('db' => '`dm`.`vehicle_no`', 'dt' => 4, 'field' => 'vehicle_no'),
    array('db' => '`dm`.`driver_name`', 'dt' => 5, 'field' => 'driver_name'),
    array('db' => '`dm`.`total_pallets`', 'dt' => 6, 'field' => 'total_pallets'),
    array('db' => '`dm`.`total_qty`', 'dt' => 7, 'field' => 'total_qty'),
    array('db' => '`dm`.`status`', 'dt' => 8, 'field' => 'status')
);

// SQL server connection
require('config.php');
$sql_details = array(
    'user' => $db_username,
    'pass' => $db_password,
    'db'   => $db_name,
    'host' => $db_host
);

require('ssp.customized.class.php');

// Base query with joins
$joinQuery = "FROM `tbl_dispatch_master` AS `dm`
              LEFT JOIN `tbl_customer_master` AS `cm` ON `dm`.`customer_id` = `cm`.`idtbl_customer_master`";

// Start with delete_status filter
$extraWhere = "`dm`.`delete_status` = 0";

// Get POST parameters
$global_search = isset($_POST['global_search']) ? trim($_POST['global_search']) : '';
$start_date = isset($_POST['start_date']) ? trim($_POST['start_date']) : '';
$end_date = isset($_POST['end_date']) ? trim($_POST['end_date']) : '';
$customer_filter = isset($_POST['customer_filter']) ? intval($_POST['customer_filter']) : 0;
$status_filter = isset($_POST['status_filter']) ? trim($_POST['status_filter']) : 'all';
$vehicle_filter = isset($_POST['vehicle_filter']) ? trim($_POST['vehicle_filter']) : '';

// Apply text search filter
if (!empty($global_search)) {
    $search = $global_search;
    $extraWhere .= " AND (`dm`.`dispatch_no` LIKE '%{$search}%' OR 
                          `cm`.`customer_name` LIKE '%{$search}%' OR
                          `dm`.`vehicle_no` LIKE '%{$search}%' OR
                          `dm`.`driver_name` LIKE '%{$search}%')";
}

// Apply date range filter
if (!empty($start_date)) {
    $extraWhere .= " AND `dm`.`dispatch_date` >= '" . $start_date . "'";
}

if (!empty($end_date)) {
    $extraWhere .= " AND `dm`.`dispatch_date` <= '" . $end_date . "'";
}

// Apply customer filter
if ($customer_filter > 0) {
    $extraWhere .= " AND `dm`.`customer_id` = " . $customer_filter;
}

// Apply status filter
if ($status_filter !== 'all') {
    $extraWhere .= " AND `dm`.`status` = '" . $status_filter . "'";
}

// Apply vehicle filter
if (!empty($vehicle_filter)) {
    $extraWhere .= " AND `dm`.`vehicle_no` LIKE '%{$vehicle_filter}%'";
}

// Use SSP class for server-side processing
$result = SSP::simple($_POST, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere);

// Modify the response to include additional data
foreach ($result['data'] as &$row) {
    // Add status text and badge
    $status = intval($row['status']);
    switch($status) {
        case 1: 
            $row['status_text'] = 'Draft';
            $row['status_badge'] = 'badge-secondary';
            break;
        case 2: 
            $row['status_text'] = 'Confirmed';
            $row['status_badge'] = 'badge-info';
            break;
        case 3: 
            $row['status_text'] = 'Loading';
            $row['status_badge'] = 'badge-warning';
            break;
        case 4: 
            $row['status_text'] = 'Dispatched';
            $row['status_badge'] = 'badge-primary';
            break;
        case 5: 
            $row['status_text'] = 'Delivered';
            $row['status_badge'] = 'badge-success';
            break;
        case 6: 
            $row['status_text'] = 'Cancelled';
            $row['status_badge'] = 'badge-danger';
            break;
        case 7: 
            $row['status_text'] = 'Deleted';
            $row['status_badge'] = 'badge-dark';
            break;
        default: 
            $row['status_text'] = 'Unknown';
            $row['status_badge'] = 'badge-secondary';
    }
    
    // Format dates
    if (!empty($row['dispatch_date'])) {
        $row['dispatch_date'] = date('Y-m-d', strtotime($row['dispatch_date']));
    }
}

header('Content-Type: application/json');
echo json_encode($result);
?>
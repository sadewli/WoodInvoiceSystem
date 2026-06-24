<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "wood_invoice";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8");

// Get request parameters
$draw = isset($_POST['draw']) ? intval($_POST['draw']) : 1;
$start = isset($_POST['start']) ? intval($_POST['start']) : 0;
$length = isset($_POST['length']) ? intval($_POST['length']) : 10;
$searchValue = isset($_POST['search']['value']) ? $conn->real_escape_string($_POST['search']['value']) : '';
$orderColumn = isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 1;
$orderDir = isset($_POST['order'][0]['dir']) ? $conn->real_escape_string($_POST['order'][0]['dir']) : 'DESC';

// Column mapping
$columns = array(
    0 => 'p.idtbl_delivery_porder',
    1 => 'p.podate',
    2 => 'cm.customer_name',
    3 => 'ci.po_no',
    4 => 'po.po_no',
    5 => 'p.total_qty',
    6 => 'p.status',
    7 => 'p.idtbl_delivery_porder'
);

// Base query - status != 7 (Deleted)
$sql = "SELECT p.idtbl_delivery_porder, p.podate, cm.customer_name, 
               ci.po_no, po.po_no, p.total_qty, p.status, p.confirmedstatus, p.remarks,
               p.tbl_user_idtbl_user, p.po_order_id, p.inquiry_id
        FROM tbl_delivery_porder p
        LEFT JOIN tbl_customer_master cm ON cm.idtbl_customer_master = p.tbl_customer_idtbl_customer
        LEFT JOIN tbl_po_order ci ON ci.idtbl_po_order = p.inquiry_id
        LEFT JOIN tbl_po_order po ON po.idtbl_po_order = p.po_order_id
        WHERE p.status != 7";

// Search condition
if (!empty($searchValue)) {
    $sql .= " AND (
                p.idtbl_delivery_porder LIKE '%$searchValue%' OR 
                cm.customer_name LIKE '%$searchValue%' OR 
                ci.po_no LIKE '%$searchValue%' OR 
                po.po_no LIKE '%$searchValue%' OR
                p.podate LIKE '%$searchValue%' OR 
                p.remarks LIKE '%$searchValue%'
              )";
}

// Order by
$orderColumnName = isset($columns[$orderColumn]) ? $columns[$orderColumn] : 'p.podate';
$sql .= " ORDER BY $orderColumnName $orderDir";

// Get total records count
$countSql = "SELECT COUNT(*) as total FROM ($sql) as count_table";
$countResult = $conn->query($countSql);
$totalRecords = $countResult ? $countResult->fetch_assoc()['total'] : 0;

// Limit for pagination
$sql .= " LIMIT $start, $length";

// Execute query
$result = $conn->query($sql);

// Prepare data array
$data = array();

if ($result && $result->num_rows > 0) {
    // Status mapping for display
    $statusMap = array(
        1 => array('text' => 'Active', 'class' => 'primary', 'icon' => 'fa-circle'),
        2 => array('text' => 'Inactive', 'class' => 'secondary', 'icon' => 'fa-ban'),
        3 => array('text' => 'Processing', 'class' => 'info', 'icon' => 'fa-cogs'),
        4 => array('text' => 'Dispatched', 'class' => 'warning', 'icon' => 'fa-truck'),
        5 => array('text' => 'Completed', 'class' => 'success', 'icon' => 'fa-check-circle'),
        6 => array('text' => 'Cancelled', 'class' => 'danger', 'icon' => 'fa-ban'),
        7 => array('text' => 'Deleted', 'class' => 'dark', 'icon' => 'fa-trash')
    );

    while ($row = $result->fetch_assoc()) {
        // Format order ID
        $orderId = 'DO-' . str_pad($row['idtbl_delivery_porder'], 5, '0', STR_PAD_LEFT);
        
        // Format date
        $orderDate = date('Y-m-d', strtotime($row['podate']));
        
        // Customer name
        $customerName = htmlspecialchars($row['customer_name'] ?? '-');
        
        // PO number (from inquiry_id reference)
        $poNo = $row['po_no'] ? htmlspecialchars($row['po_no']) : '-';
        
        // PO number (from po_order_id reference)
        $poNo2 = $row['po_no'] ? htmlspecialchars($row['po_no']) : '-';
        
        // Total quantity
        $totalQty = intval($row['total_qty']);
        
        // Status badge
        $statusNum = intval($row['status']);
        $statusInfo = isset($statusMap[$statusNum]) ? $statusMap[$statusNum] : $statusMap[1];
        $statusBadge = '<span class="badge badge-' . $statusInfo['class'] . '">' . 
                       '<i class="fas ' . $statusInfo['icon'] . ' mr-1"></i>' . $statusInfo['text'] . '</span>';
        
        // Confirmed status badge
        if ($row['confirmedstatus'] == 1) {
            $statusBadge .= ' <span class="badge badge-success"><i class="fas fa-check mr-1"></i>Confirmed</span>';
        } else {
            $statusBadge .= ' <span class="badge badge-warning"><i class="fas fa-clock mr-1"></i>Pending</span>';
        }
        
        // Actions buttons
        $orderIdValue = $row['idtbl_delivery_porder'];
        $statusValue = $statusNum;
        $confirmedValue = $row['confirmedstatus'];
        
        $actions = '<div class="btn-group btn-group-sm" role="group">';
        
        // View button (always shown for all statuses except Deleted)
        if ($statusValue != 7) {
            $actions .= '<button class="btn btn-info btn-view" data-id="' . $orderIdValue . '" title="View Details">
                            <i class="fas fa-eye"></i>
                         </button>';
        }
        
        // Edit button (only for Active status and not confirmed)
        if ($statusValue == 1 && $confirmedValue == 0) {
            $actions .= '<button class="btn btn-warning btn-edit" data-id="' . $orderIdValue . '" title="Edit">
                            <i class="fas fa-edit"></i>
                         </button>';
        }
        
        // Confirm button (only for Active status and not confirmed)
        if ($statusValue == 1 && $confirmedValue == 0) {
            $actions .= '<button class="btn btn-success btn-confirm" data-id="' . $orderIdValue . '" title="Confirm Delivery Order">
                            <i class="fas fa-check"></i>
                         </button>';
        }
        
        // Cancel button (only for Active or Processing and confirmed, but not dispatched/completed)
        if (($statusValue == 1 || $statusValue == 3) && $confirmedValue == 1) {
            $actions .= '<button class="btn btn-danger btn-cancel" data-id="' . $orderIdValue . '" title="Cancel Order">
                            <i class="fas fa-ban"></i>
                         </button>';
        }
        
        // Edit Dates button (show for all statuses except Deleted and Cancelled)
        if ($statusValue != 7 && $statusValue != 6) {
            $actions .= '<button class="btn btn-secondary btn-edit-dates" data-id="' . $orderIdValue . '" title="Edit Item Dates">
                            <i class="fas fa-calendar-edit"></i>
                         </button>';
        }
        
        // Processing button (only for Active and confirmed)
        if ($statusValue == 1 && $confirmedValue == 1) {
            $actions .= '<button class="btn btn-info btn-processing" data-id="' . $orderIdValue . '" title="Mark as Processing">
                            <i class="fas fa-cogs"></i>
                         </button>';
        }
        
        // Dispatch button (only for Processing status)
        if ($statusValue == 3) {
            $actions .= '<button class="btn btn-warning btn-dispatch" data-id="' . $orderIdValue . '" title="Mark as Dispatched">
                            <i class="fas fa-truck"></i>
                         </button>';
        }
        
        // Complete button (only for Dispatched status)
        if ($statusValue == 4) {
            $actions .= '<button class="btn btn-success btn-complete" data-id="' . $orderIdValue . '" title="Mark as Completed">
                            <i class="fas fa-check-circle"></i>
                         </button>';
        }
        
        // Print button (shown for all except Deleted)
        if ($statusValue != 7) {
            $actions .= '<a href="../../Customerporder/generate_pdf/' . $orderIdValue . '" class="btn btn-primary" 
                         target="_blank" title="Print PDF">
                            <i class="fas fa-print"></i>
                         </a>';
        }
        
        // Delete button (only for Active status and not confirmed)
        if ($statusValue == 1 && $confirmedValue == 0) {
            $actions .= '<button class="btn btn-danger btn-delete" data-id="' . $orderIdValue . '" title="Delete">
                            <i class="fas fa-trash"></i>
                         </button>';
        }
        
        $actions .= '</div>';
        
        // Add to data array
        $data[] = array(
            $orderId,
            $orderDate,
            $customerName,
            $poNo,
            $poNo2,
            $totalQty,
            $statusBadge,
            $actions
        );
    }
}

// Get filtered records count
$filteredRecords = $totalRecords;

// Prepare JSON response
$response = array(
    "draw" => $draw,
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $filteredRecords,
    "data" => $data
);

// Close connection
$conn->close();

// Send JSON response
header('Content-Type: application/json; charset=utf-8');
echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
exit;
?>
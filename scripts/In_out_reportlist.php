<?php
/*
 * DataTables server-side processing script for In-Out Report
 * 
 * IN Data Source: tbl_grn_master, tbl_grn_items
 * OUT Data Source: tbl_finished_pallet_inventory
 */

// DB connection
require('config.php');
$sql_details = array(
    'user' => $db_username,
    'pass' => $db_password,
    'db'   => $db_name,
    'host' => $db_host
);

// Get parameters
$month = $_GET['month'] ?? date('Y-m');
$report_type = $_GET['type'] ?? 'in'; // 'in' or 'out'
$page = isset($_POST['start']) ? intval($_POST['start']) : 0;
$per_page = isset($_POST['length']) ? intval($_POST['length']) : 10;
$search_value = $_POST['search']['value'] ?? '';

// Prepare the response array
$response = array(
    "draw" => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
    "recordsTotal" => 0,
    "recordsFiltered" => 0,
    "data" => array()
);

try {
    if ($report_type === 'in') {
        // IN DATA - From tbl_grn_master and tbl_grn_items only
        $response = $this->get_grn_data($sql_details, $month, $page, $per_page, $search_value);
    } else if ($report_type === 'out') {
        // OUT DATA - From tbl_finished_pallet_inventory only
        $response = $this->get_finished_pallet_data($sql_details, $month, $page, $per_page, $search_value);
    }
} catch (Exception $e) {
    $response["error"] = "Error: " . $e->getMessage();
}

// Return JSON response
echo json_encode($response);
exit;

/**
 * Get IN data from GRN tables only
 */
function get_grn_data($sql_details, $month, $start, $length, $search) {
    $conn = new mysqli($sql_details['host'], $sql_details['user'], $sql_details['pass'], $sql_details['db']);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    // Get total records count
    $total_query = "SELECT COUNT(DISTINCT gm.idtbl_grn_master) as total 
                    FROM tbl_grn_master gm 
                    INNER JOIN tbl_grn_items gi ON gm.idtbl_grn_master = gi.grn_master_id
                    WHERE DATE_FORMAT(gm.grn_date, '%Y-%m') = ? 
                    AND gm.status = 1 
                    AND gi.delete_status = 0";
    
    $stmt = $conn->prepare($total_query);
    $stmt->bind_param("s", $month);
    $stmt->execute();
    $total_result = $stmt->get_result();
    $total_row = $total_result->fetch_assoc();
    $total_records = $total_row['total'] ?? 0;
    $stmt->close();
    
    // Build main query for IN data
    $query = "SELECT 
                gm.idtbl_grn_master as id,
                gm.grn_date,
                gm.grn_number,
                'GRN' as type,
                gi.quantity,
                gi.total_cft,
                DATE_FORMAT(gm.grn_date, '%d/%m/%Y') as formatted_date,
                'Raw Material' as description
              FROM tbl_grn_master gm
              INNER JOIN tbl_grn_items gi ON gm.idtbl_grn_master = gi.grn_master_id
              WHERE DATE_FORMAT(gm.grn_date, '%Y-%m') = ?
              AND gm.status = 1
              AND gi.delete_status = 0";
    
    // Add search if provided
    if (!empty($search)) {
        $search_term = "%" . $conn->real_escape_string($search) . "%";
        $query .= " AND (
                    gm.grn_number LIKE ? OR
                    gi.quantity LIKE ? OR
                    gi.total_cft LIKE ?
                )";
    }
    
    // Add ordering and pagination
    $query .= " ORDER BY gm.grn_date ASC, gm.idtbl_grn_master ASC";
    
    if ($length != -1) {
        $query .= " LIMIT ?, ?";
    }
    
    $stmt = $conn->prepare($query);
    
    if (!empty($search)) {
        if ($length != -1) {
            $stmt->bind_param("ssssii", $month, $search_term, $search_term, $search_term, $start, $length);
        } else {
            $stmt->bind_param("ssss", $month, $search_term, $search_term, $search_term);
        }
    } else {
        if ($length != -1) {
            $stmt->bind_param("sii", $month, $start, $length);
        } else {
            $stmt->bind_param("s", $month);
        }
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = array();
    $counter = $start + 1;
    
    while ($row = $result->fetch_assoc()) {
        $data[] = array(
            "DT_RowId" => "in_" . $row['id'],
            "counter" => $counter++,
            "date" => $row['formatted_date'],
            "reference" => $row['grn_number'],
            "type" => $row['type'],
            "description" => $row['description'],
            "quantity" => number_format($row['quantity'], 0),
            "cft" => number_format($row['total_cft'], 3),
            "actions" => $this->get_in_actions($row['id'])
        );
    }
    
    $stmt->close();
    $conn->close();
    
    return array(
        "draw" => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
        "recordsTotal" => $total_records,
        "recordsFiltered" => $total_records,
        "data" => $data
    );
}

/**
 * Get OUT data from Finished Pallet Inventory only
 */
function get_finished_pallet_data($sql_details, $month, $start, $length, $search) {
    $conn = new mysqli($sql_details['host'], $sql_details['user'], $sql_details['pass'], $sql_details['db']);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    // Get total records count
    $total_query = "SELECT COUNT(*) as total 
                    FROM tbl_finished_pallet_inventory fpi
                    WHERE DATE_FORMAT(fpi.production_date, '%Y-%m') = ? 
                    AND fpi.status = 1 
                    AND fpi.delete_status = 0";
    
    $stmt = $conn->prepare($total_query);
    $stmt->bind_param("s", $month);
    $stmt->execute();
    $total_result = $stmt->get_result();
    $total_row = $total_result->fetch_assoc();
    $total_records = $total_row['total'] ?? 0;
    $stmt->close();
    
    // Build main query for OUT data
    $query = "SELECT 
                fpi.id as id,
                fpi.production_date,
                fpi.production_id,
                'Finished Pallet' as type,
                fpi.pallet_qty as quantity,
                DATE_FORMAT(fpi.production_date, '%d/%m/%Y') as formatted_date,
                'Pallet Production' as description
              FROM tbl_finished_pallet_inventory fpi
              WHERE DATE_FORMAT(fpi.production_date, '%Y-%m') = ?
              AND fpi.status = 1
              AND fpi.delete_status = 0";
    
    // Add search if provided
    if (!empty($search)) {
        $search_term = "%" . $conn->real_escape_string($search) . "%";
        $query .= " AND (
                    fpi.production_id LIKE ? OR
                    fpi.pallet_qty LIKE ?
                )";
    }
    
    // Add ordering and pagination
    $query .= " ORDER BY fpi.production_date ASC, fpi.id ASC";
    
    if ($length != -1) {
        $query .= " LIMIT ?, ?";
    }
    
    $stmt = $conn->prepare($query);
    
    if (!empty($search)) {
        if ($length != -1) {
            $stmt->bind_param("sssii", $month, $search_term, $search_term, $start, $length);
        } else {
            $stmt->bind_param("sss", $month, $search_term, $search_term);
        }
    } else {
        if ($length != -1) {
            $stmt->bind_param("sii", $month, $start, $length);
        } else {
            $stmt->bind_param("s", $month);
        }
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = array();
    $counter = $start + 1;
    
    while ($row = $result->fetch_assoc()) {
        $data[] = array(
            "DT_RowId" => "out_" . $row['id'],
            "counter" => $counter++,
            "date" => $row['formatted_date'],
            "reference" => $row['production_id'],
            "type" => $row['type'],
            "description" => $row['description'],
            "quantity" => number_format($row['quantity'], 0),
            "cft" => $this->calculate_pallet_cft($row['quantity'], $row['id']),
            "actions" => $this->get_out_actions($row['id'])
        );
    }
    
    $stmt->close();
    $conn->close();
    
    return array(
        "draw" => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
        "recordsTotal" => $total_records,
        "recordsFiltered" => $total_records,
        "data" => $data
    );
}

/**
 * Calculate CFT for pallets (simplified calculation)
 * In production, this would need actual dimensions from pallet types
 */
function calculate_pallet_cft($quantity, $pallet_id) {
    // This is a simplified calculation
    // In real scenario, you would join with pallet_types table to get actual dimensions
    $average_cft_per_pallet = 2.5; // Default average CFT per pallet
    $total_cft = $quantity * $average_cft_per_pallet;
    return number_format($total_cft, 3);
}

/**
 * Generate action buttons for IN records
 */
function get_in_actions($id) {
    return '<div class="btn-group btn-group-sm">
                <button class="btn btn-info btn-sm btnView" data-id="' . $id . '" data-type="in" data-toggle="tooltip" title="View Details">
                    <i class="fas fa-eye"></i>
                </button>
            </div>';
}

/**
 * Generate action buttons for OUT records
 */
function get_out_actions($id) {
    return '<div class="btn-group btn-group-sm">
                <button class="btn btn-info btn-sm btnView" data-id="' . $id . '" data-type="out" data-toggle="tooltip" title="View Details">
                    <i class="fas fa-eye"></i>
                </button>
            </div>';
}

// Note: The functions above need to be adjusted for actual CFT calculation
// For accurate CFT calculation, you would need to join with pallet_types table
// But as per requirements, only tbl_finished_pallet_inventory should be used
?>
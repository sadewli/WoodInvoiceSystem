<?php
// scripts/palletlist.php
header('Content-Type: application/json');

// Database connection (adjust according to your setup)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "your_database_name";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

// Get DataTables parameters
$draw = $_POST['draw'];
$start = $_POST['start'];
$length = $_POST['length'];
$search_value = $_POST['search']['value'];
$order_column = $_POST['order'][0]['column'];
$order_dir = $_POST['order'][0]['dir'];

// Build query
$query = "SELECT SQL_CALC_FOUND_ROWS 
          pt.idtbl_pallet_types, 
          pt.pallet_name, 
          pt.length, 
          pt.width, 
          pt.status,
          pt.insertdatetime
          FROM tbl_pallet_types pt 
          WHERE pt.status != 3";

// Search
if (!empty($search_value)) {
    $query .= " AND (pt.pallet_name LIKE '%$search_value%' OR pt.description LIKE '%$search_value%')";
}

// Order
$columns = array(
    0 => 'pt.idtbl_pallet_types',
    1 => 'pt.pallet_name',
    2 => 'pt.length',
    3 => 'pt.width',
    4 => 'pt.status',
    5 => 'pt.insertdatetime'
);

if (isset($columns[$order_column])) {
    $query .= " ORDER BY " . $columns[$order_column] . " " . $order_dir;
} else {
    $query .= " ORDER BY pt.insertdatetime DESC";
}

// Limit
$query .= " LIMIT $start, $length";

$result = $conn->query($query);

// Get total records
$total_result = $conn->query("SELECT FOUND_ROWS() as total");
$total_data = $total_result->fetch_assoc();
$total_records = $total_data['total'];

// Get filtered total
$filtered_total = $total_records;

$data = array();
while ($row = $result->fetch_assoc()) {
    // Status badge
    $status_badge = '';
    if ($row['status'] == 1) {
        $status_badge = '<span class="badge badge-success">Active</span>';
    } elseif ($row['status'] == 2) {
        $status_badge = '<span class="badge badge-warning">Inactive</span>';
    } else {
        $status_badge = '<span class="badge badge-danger">Deleted</span>';
    }
    
    // Action buttons
    $actions = '<div class="btn-group btn-group-sm">' .
               '<a href="' . base_url() . 'Pallet/Viewpallettype/' . $row['idtbl_pallet_types'] . '" class="btn btn-info btn-sm" title="View"><i class="fas fa-eye"></i></a>' .
               '<a href="' . base_url() . 'Pallet/Editpallettype/' . $row['idtbl_pallet_types'] . '" class="btn btn-primary btn-sm" title="Edit"><i class="fas fa-edit"></i></a>' .
               '<button onclick="buildPalletFromType(' . $row['idtbl_pallet_types'] . ')" class="btn btn-success btn-sm" title="Build Pallet"><i class="fas fa-hammer"></i></button>' .
               ($row['status'] == 1 ? 
                   '<button onclick="updateStatus(' . $row['idtbl_pallet_types'] . ', 2)" class="btn btn-warning btn-sm" title="Deactivate"><i class="fas fa-times"></i></button>' :
                   '<button onclick="updateStatus(' . $row['idtbl_pallet_types'] . ', 1)" class="btn btn-success btn-sm" title="Activate"><i class="fas fa-check"></i></button>') .
               '<button onclick="deletePalletType(' . $row['idtbl_pallet_types'] . ')" class="btn btn-danger btn-sm" title="Delete"><i class="fas fa-trash"></i></button>' .
               '</div>';
    
    $data[] = array(
        $row['idtbl_pallet_types'],
        $row['pallet_name'],
        number_format($row['length'], 2),
        number_format($row['width'], 2),
        $status_badge,
        $row['idtbl_pallet_types'], // For actions
        $actions
    );
}

$response = array(
    "draw" => intval($draw),
    "recordsTotal" => intval($total_records),
    "recordsFiltered" => intval($filtered_total),
    "data" => $data
);

echo json_encode($response);

$conn->close();

function base_url() {
    return "http://localhost/your_project/";
}
?>
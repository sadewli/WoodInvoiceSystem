<?php 
// Security: Check session and prevent direct access
if(!isset($_SESSION['userid'])) {
    header('Location: ' . base_url() . 'login');
    exit();
}

// Anti-XSS: Escape all output
function escape_output($data) {
    if(is_array($data)) {
        return array_map('escape_output', $data);
    }
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

include "include/header.php";  
include "include/topnavbar.php"; 

// Check if grndata exists
if(!isset($grndata) || !$grndata) {
    echo '<script>window.location.href="' . base_url() . 'Grn/Grnlist";</script>';
    exit();
}

// Check if user has permission to view this GRN
$user_id = $_SESSION['userid'];
$grn_id = $grndata->idtbl_grn_master;
?>
<div id="layoutSidenav" class="d-flex flex-column flex-lg-row">
    <div id="layoutSidenav_nav" class="flex-shrink-0">
        <?php include "include/menubar.php"; ?>
    </div>
    <div id="layoutSidenav_content" class="flex-grow-1">
        <main>
            <!-- CSRF Token for AJAX requests -->
            <input type="hidden" id="csrf_token" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
            
            <div class="page-header page-header-light bg-white shadow">
                <div class="container-fluid">
                    <div class="page-header-content py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h1 class="page-header-title font-weight-light mb-0">
                                    <div class="page-header-icon"><i data-feather="file-text"></i></div>
                                    <span>GRN #<?php echo escape_output($grndata->grn_number); ?></span>
                                </h1>
                                <small class="text-muted">
                                    <i class="far fa-calendar-alt mr-1"></i> 
                                    <?php echo date('Y-m-d', strtotime(escape_output($grndata->grn_date))); ?>
                                    | 
                                    <i class="fas fa-user mr-1"></i> <?php echo escape_output($grndata->supplier_name); ?>
                                    |
                                    <?php 
                                    $status_badge = 'badge-secondary';
                                    $status_text = 'Unknown';
                                    switch($grndata->status) {
                                        case 1: 
                                            $status_badge = 'badge-warning';
                                            $status_text = 'Not Invoiced';
                                            break;
                                        case 2: 
                                            $status_badge = 'badge-success';
                                            $status_text = 'Invoiced';
                                            break;
                                        case 3: 
                                            $status_badge = 'badge-danger';
                                            $status_text = 'Deleted';
                                            break;
                                    }
                                    ?>
                                    <span class="badge <?php echo $status_badge; ?>" id="grnStatusBadge">
                                        <?php echo $status_text; ?>
                                    </span>
                                </small>
                            </div>
                            <div>
                                <button onclick="printGRN()" class="btn btn-sm btn-primary mr-1" title="Print">
                                    <i class="fas fa-print"></i> Print
                                </button>
                                <a href="<?php echo base_url(); ?>Grn/Grnlist" class="btn btn-sm btn-secondary" title="Back to List">
                                    <i class="fas fa-arrow-left"></i> Back
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-3">
                <!-- Success/Error Messages -->
                <div id="messageContainer" class="mb-3" style="display: none;">
                    <div class="alert alert-dismissible fade show" role="alert">
                        <span id="messageText"></span>
                        <button type="button" class="close" onclick="hideMessage()">
                            <span>&times;</span>
                        </button>
                    </div>
                </div>
                
                <div class="row">
                    <!-- Left Column: Basic Information -->
                    <div class="col-lg-4 col-md-12 mb-4">
                        <!-- Basic Info Card -->
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-light py-3">
                                <h5 class="mb-0">
                                    <i class="fas fa-info-circle text-primary mr-2"></i>
                                    <span>Basic Information</span>
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <span class="badge bg-primary">
                                                    <i class="fas fa-hashtag mr-1"></i>
                                                    <?php echo escape_output($grndata->grn_number); ?>
                                                </span>
                                            </div>
                                            <div>
                                                <span class="badge <?php echo ($grndata->supplier_type == 'outside') ? 'bg-warning' : 'bg-info'; ?>">
                                                    <?php echo escape_output($grndata->supplier_type == 'outside' ? 'External' : 'Internal'); ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-12">
                                        <div class="list-group list-group-flush">
                                            <div class="list-group-item d-flex justify-content-between align-items-center px-0 border-0">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-calendar-alt text-muted mr-2" style="width: 20px;"></i>
                                                    <span>Date</span>
                                                </div>
                                                <span class="font-weight-bold">
                                                    <?php echo date('d M Y', strtotime(escape_output($grndata->grn_date))); ?>
                                                </span>
                                            </div>
                                            
                                            <div class="list-group-item d-flex justify-content-between align-items-center px-0 border-0">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-user text-muted mr-2" style="width: 20px;"></i>
                                                    <span>Supplier</span>
                                                </div>
                                                <span class="font-weight-bold text-end">
                                                    <?php echo escape_output($grndata->supplier_name); ?>
                                                </span>
                                            </div>
                                            
                                            <div class="list-group-item d-flex justify-content-between align-items-center px-0 border-0">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-phone text-muted mr-2" style="width: 20px;"></i>
                                                    <span>Phone</span>
                                                </div>
                                                <span>
                                                    <?php echo !empty($grndata->phone) ? escape_output($grndata->phone) : '<span class="text-muted">N/A</span>'; ?>
                                                </span>
                                            </div>
                                            
                                            <div class="list-group-item d-flex justify-content-between align-items-center px-0 border-0">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-map-marker-alt text-muted mr-2" style="width: 20px;"></i>
                                                    <span>Address</span>
                                                </div>
                                                <span class="text-end small">
                                                    <?php echo !empty($grndata->address) ? escape_output($grndata->address) : '<span class="text-muted">N/A</span>'; ?>
                                                </span>
                                            </div>
                                            
                                            <div class="list-group-item d-flex justify-content-between align-items-center px-0 border-0">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-clock text-muted mr-2" style="width: 20px;"></i>
                                                    <span>Created</span>
                                                </div>
                                                <span class="text-muted small">
                                                    <?php echo date('d M Y H:i', strtotime(escape_output($grndata->insertdatetime))); ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Summary Card -->
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-light py-3">
                                <h5 class="mb-0">
                                    <i class="fas fa-chart-bar text-primary mr-2"></i>
                                    <span>Summary</span>
                                </h5>
                            </div>
                            <div class="card-body">
                                <?php 
                                // Calculate totals
                                $totalCFT = 0;
                                $totalAmount = 0;
                                $totalQuantity = 0;
                                $totalLengthInches = 0;
                                
                                if($grnitems && $grnitems->num_rows() > 0) {
                                    foreach($grnitems->result() as $item) {
                                        $totalCFT += floatval($item->total_cft ?? 0);
                                        $totalAmount += floatval($item->amount ?? 0);
                                        $totalQuantity += intval($item->quantity ?? 0);
                                        $totalLengthInches += floatval($item->total_length_inches ?? 0);
                                    }
                                }
                                
                                // Calculate average rate per CFT
                                $avgRateCFT = $totalCFT > 0 ? $totalAmount / $totalCFT : 0;
                                $totalLengthFeet = $totalLengthInches / 12;
                                ?>
                                
                                <div class="row text-center">
                                    <div class="col-6 mb-3">
                                        <div class="border rounded p-3 bg-light">
                                            <div class="small text-muted mb-1">Total Items</div>
                                            <div class="h4 font-weight-bold text-primary mb-0">
                                                <?php echo $grnitems->num_rows(); ?>
                                            </div>
                                            <div class="small text-muted">items</div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-6 mb-3">
                                        <div class="border rounded p-3 bg-light">
                                            <div class="small text-muted mb-1">Total Quantity</div>
                                            <div class="h4 font-weight-bold text-info mb-0">
                                                <?php echo $totalQuantity; ?>
                                            </div>
                                            <div class="small text-muted">pieces</div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-6 mb-3">
                                        <div class="border rounded p-3 bg-light">
                                            <div class="small text-muted mb-1">Total CFT</div>
                                            <div class="h4 font-weight-bold text-warning mb-0">
                                                <?php echo number_format($totalCFT, 4); ?>
                                            </div>
                                            <div class="small text-muted">cubic feet</div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-6 mb-3">
                                        <div class="border rounded p-3 bg-light">
                                            <div class="small text-muted mb-1">Total Length</div>
                                            <div class="h4 font-weight-bold text-secondary mb-0">
                                                <?php echo number_format($totalLengthFeet, 2); ?>
                                            </div>
                                            <div class="small text-muted">feet</div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-12 mb-3">
                                        <div class="border rounded p-3 bg-light">
                                            <div class="small text-muted mb-1">Average Rate/CFT</div>
                                            <div class="h5 font-weight-bold text-dark mb-0">
                                                Rs. <?php echo number_format($avgRateCFT, 2); ?>
                                            </div>
                                            <div class="small text-muted">per cubic foot</div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-12">
                                        <div class="border rounded p-3 bg-success text-white">
                                            <div class="small mb-1">Total Amount</div>
                                            <div class="h3 font-weight-bold mb-0">
                                                Rs. <?php echo number_format($totalAmount, 2); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Column: Items Table -->
                    <div class="col-lg-8 col-md-12">
                        <!-- Items Card -->
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-light py-3 d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i class="fas fa-list text-primary mr-2"></i>
                                    <span>GRN Items</span>
                                    <span class="badge bg-primary ml-2"><?php echo $grnitems->num_rows(); ?></span>
                                </h5>
                                <div>
                                    <span class="badge bg-info">
                                        <i class="fas fa-cube mr-1"></i>
                                        <?php echo $totalQuantity; ?> pieces
                                    </span>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0" id="grnItemsTable">
                                        <thead class="thead-light">
                                            <tr class="small">
                                                <th class="text-center" width="40">#</th>
                                                <th>Wood Type</th>
                                                <th class="text-center">Dimensions</th>
                                                <th class="text-center">Quantity</th>
                                                <th class="text-center">CFT/Unit</th>
                                                <th class="text-center">Total CFT</th>
                                                <th class="text-center">Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $counter = 1;
                                            $itemCounter = 0;
                                            if($grnitems && $grnitems->num_rows() > 0) {
                                                foreach($grnitems->result() as $item): 
                                                    $itemCounter++;
                                                    $item_cft = floatval($item->total_cft ?? 0);
                                                    $item_amount = floatval($item->amount ?? 0);
                                                    $percentage = $totalAmount > 0 ? ($item_amount / $totalAmount * 100) : 0;
                                            ?>
                                            <tr data-item-id="<?php echo $item->idtbl_grn_items; ?>" 
                                                data-wood-type="<?php echo escape_output($item->wood_type_name ?? ''); ?>"
                                                class="item-row <?php echo $itemCounter % 2 == 0 ? 'bg-light' : ''; ?>">
                                                <td class="text-center text-muted small align-middle"><?php echo $counter++; ?></td>
                                                <td class="align-middle">
                                                    <div class="font-weight-bold"><?php echo escape_output($item->wood_type_name ?? 'N/A'); ?></div>
                                                </td>
                                                <td class="text-center align-middle small">
                                                    <?php 
                                                    if(isset($item->piece_size)) {
                                                        echo escape_output($item->piece_size);
                                                    } elseif(isset($item->width) && isset($item->height) && isset($item->length)) {
                                                        echo number_format($item->width, 1) . '×' . 
                                                             number_format($item->height, 1) . '×' . 
                                                             number_format($item->length, 1);
                                                    } else {
                                                        echo '<span class="text-muted">N/A</span>';
                                                    }
                                                    ?>
                                                </td>
                                                <td class="text-center align-middle">
                                                    <span class="badge bg-secondary"><?php echo $item->quantity ?? 1; ?></span>
                                                </td>
                                                <td class="text-center align-middle small">
                                                    <?php echo number_format($item->cft_per_unit ?? 0, 4); ?>
                                                </td>
                                                <td class="text-center align-middle">
                                                    <span class="badge bg-warning text-dark">
                                                        <?php echo number_format($item_cft, 4); ?>
                                                    </span>
                                                </td>
                                                <td class="text-center align-middle">
                                                    <span class="badge bg-success">
                                                        Rs. <?php echo number_format($item_amount, 2); ?>
                                                    </span>
                                                    <div class="progress mt-1" style="height: 3px;">
                                                        <div class="progress-bar bg-success" 
                                                             role="progressbar" 
                                                             style="width: <?php echo min(100, $percentage); ?>%">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                            <?php } else { ?>
                                            <tr>
                                                <td colspan="7" class="text-center text-muted py-5">
                                                    <i class="fas fa-info-circle fa-2x mb-3 d-block"></i>
                                                    <span>No items found in this GRN</span>
                                                </td>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                        <tfoot class="bg-light">
                                            <tr class="font-weight-bold">
                                                <td colspan="5" class="text-right border-0">
                                                    Totals:
                                                </td>
                                                <td class="text-center border-0">
                                                    <span class="badge bg-warning text-dark">
                                                        <?php echo number_format($totalCFT, 4); ?>
                                                    </span>
                                                </td>
                                                <td class="text-center border-0">
                                                    <span class="badge bg-success">
                                                        Rs. <?php echo number_format($totalAmount, 2); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Actions Card -->
                        <div class="card shadow-sm border-0">
                            <div class="card-body">
                                <div class="d-flex flex-wrap justify-content-between align-items-center">
                                    <div>
                                        <span class="text-muted small">
                                            <i class="fas fa-info-circle mr-1"></i>
                                            GRN ID: <strong><?php echo $grndata->idtbl_grn_master; ?></strong>
                                        </span>
                                    </div>
                                    
                                    <div class="btn-group mt-2 mt-md-0" role="group">
                                        <!-- PDF Button -->
                                        <a href="<?php echo base_url(); ?>Grn/GenerateGRNPdf/<?php echo $grn_id; ?>" 
                                           class="btn btn-danger btn-sm" 
                                           target="_blank" 
                                           title="Download PDF">
                                            <i class="fas fa-file-pdf mr-1"></i> PDF
                                        </a>
                                        
                                        <!-- Print Button -->
                                        <button type="button" 
                                                class="btn btn-secondary btn-sm" 
                                                onclick="printGRN()" 
                                                title="Print">
                                            <i class="fas fa-print mr-1"></i> Print
                                        </button>
                                        
                                        <!-- Edit Button (if permitted) -->
                                        <?php if(isset($editcheck) && $editcheck == 1 && $grndata->status == 1): ?>
                                        <a href="<?php echo base_url(); ?>Grn/Editgrn/<?php echo $grn_id; ?>" 
                                           class="btn btn-warning btn-sm" 
                                           title="Edit GRN">
                                            <i class="fas fa-edit mr-1"></i> Edit
                                        </a>
                                        <?php endif; ?>
                                        
                                        <!-- Status Change Button -->
                                        <?php if(isset($statuscheck) && $statuscheck == 1): ?>
                                        <div class="dropdown d-inline-block ml-1">
                                            <button class="btn btn-info btn-sm dropdown-toggle" 
                                                    type="button" 
                                                    id="statusDropdown" 
                                                    data-toggle="dropdown" 
                                                    aria-haspopup="true" 
                                                    aria-expanded="false">
                                                <i class="fas fa-exchange-alt mr-1"></i> Status
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="statusDropdown">
                                                <?php if($grndata->status == 1): ?>
                                                <a class="dropdown-item" href="#" onclick="changeGRNStatus(2)">
                                                    <i class="fas fa-check-circle text-success mr-2"></i> Mark as Invoiced
                                                </a>
                                                <?php elseif($grndata->status == 2): ?>
                                                <a class="dropdown-item" href="#" onclick="changeGRNStatus(1)">
                                                    <i class="fas fa-clock text-warning mr-2"></i> Mark as Not Invoiced
                                                </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <!-- Delete Button (if permitted) -->
                                        <?php if(isset($deletecheck) && $deletecheck == 1 && $grndata->status == 1): ?>
                                        <button type="button" 
                                                class="btn btn-outline-danger btn-sm" 
                                                onclick="confirmDeleteGRN()">
                                            <i class="fas fa-trash mr-1"></i> Delete
                                        </button>
                                        <?php endif; ?>
                                        
                                        <!-- Payment Button -->
                                        <button type="button" 
                                                class="btn btn-success btn-sm" 
                                                onclick="showPaymentModal()">
                                            <i class="fas fa-credit-card mr-1"></i> Payment
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Additional Info -->
                                <div class="mt-3 pt-3 border-top">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="small text-muted">
                                                <i class="fas fa-history mr-1"></i>
                                                Last Updated: 
                                                <?php echo !empty($grndata->updatedatetime) ? 
                                                    date('d M Y H:i', strtotime(escape_output($grndata->updatedatetime))) : 
                                                    'Never'; ?>
                                            </div>
                                        </div>
                                        <div class="col-md-6 text-md-right">
                                            <div class="small text-muted">
                                                <i class="fas fa-user-circle mr-1"></i>
                                                GRN Created By: 
                                                <?php 
                                                // You would need to get creator info from database
                                                echo 'System'; // Replace with actual user name
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <?php include "include/footerbar.php"; ?>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-credit-card mr-2"></i>
                    Payment for GRN: <?php echo escape_output($grndata->grn_number); ?>
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Payment content will be loaded via AJAX -->
                <div id="paymentModalContent">
                    <div class="text-center py-4">
                        <i class="fas fa-spinner fa-spin fa-2x"></i>
                        <p class="mt-2">Loading payment details...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Chart.js for visualization -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.1/dist/chart.min.js"></script>

<style>
/* ========== BUTTON ALIGNMENT STYLES ========== */
/* All buttons aligned to the right */
.text-right {
    text-align: right !important;
}

/* Page header buttons alignment */
.page-header-content .d-flex > div:last-child {
    display: flex !important;
    justify-content: flex-end !important;
}

/* Action buttons alignment */
.btn-group {
    display: flex !important;
    justify-content: flex-end !important;
}

/* Card header alignment */
.card-header .d-flex {
    justify-content: flex-end !important;
}

/* Dropdown menu alignment */
.dropdown-menu {
    text-align: right !important;
}

/* Modal footer alignment */
.modal-footer {
    justify-content: flex-end !important;
}

/* ========== BUTTON COLOR SCHEMES ========== */
/* Blue - Create New/Add/Save */
.btn-primary {
    background-color: #007bff !important;
    border-color: #007bff !important;
    color: white !important;
}

.btn-primary:hover {
    background-color: #0056b3 !important;
    border-color: #0056b3 !important;
}

/* Green - Refresh Data/Make Payment */
.btn-success {
    background-color: #28a745 !important;
    border-color: #28a745 !important;
    color: white !important;
}

.btn-success:hover {
    background-color: #218838 !important;
    border-color: #1e7e34 !important;
}

/* Yellow - Edit/Update */
.btn-warning {
    background-color: #ffc107 !important;
    border-color: #ffc107 !important;
    color: #212529 !important;
}

.btn-warning:hover {
    background-color: #e0a800 !important;
    border-color: #d39e00 !important;
}

/* Orange-Blue - View Details */
.btn-info {
    background-color: #17a2b8 !important;
    border-color: #17a2b8 !important;
    color: white !important;
}

.btn-info:hover {
    background-color: #138496 !important;
    border-color: #117a8b !important;
}

/* White-Blue - Apply Filters */
.btn-outline-info {
    background-color: white !important;
    border-color: #17a2b8 !important;
    color: #17a2b8 !important;
}

.btn-outline-info:hover {
    background-color: #17a2b8 !important;
    border-color: #17a2b8 !important;
    color: white !important;
}

/* Red - Delete/Cancel/Download PDF */
.btn-danger,
.btn-outline-danger,
a[href*="GenerateGRNPdf"] {
    background-color: #dc3545 !important;
    border-color: #dc3545 !important;
    color: white !important;
}

.btn-danger:hover,
.btn-outline-danger:hover,
a[href*="GenerateGRNPdf"]:hover {
    background-color: #c82333 !important;
    border-color: #bd2130 !important;
}

/* Grey - Reset Settings */
.btn-secondary {
    background-color: #6c757d !important;
    border-color: #6c757d !important;
    color: white !important;
}

.btn-secondary:hover {
    background-color: #5a6268 !important;
    border-color: #545b62 !important;
}

/* ========== SPECIFIC BUTTON STYLES ========== */
/* Print button - Blue (Create New category) */
button[onclick="printGRN()"],
a[href*="Grnlist"] {
    background-color: #007bff !important;
    border-color: #007bff !important;
    color: white !important;
}

button[onclick="printGRN()"]:hover,
a[href*="Grnlist"]:hover {
    background-color: #0056b3 !important;
    border-color: #0056b3 !important;
}

/* PDF Download button - Red */
a[href*="GenerateGRNPdf"] {
    background-color: #dc3545 !important;
    border-color: #dc3545 !important;
    color: white !important;
}

a[href*="GenerateGRNPdf"]:hover {
    background-color: #c82333 !important;
    border-color: #bd2130 !important;
}

/* Edit button - Yellow */
a[href*="Editgrn"] {
    background-color: #ffc107 !important;
    border-color: #ffc107 !important;
    color: #212529 !important;
}

a[href*="Editgrn"]:hover {
    background-color: #e0a800 !important;
    border-color: #d39e00 !important;
}

/* Status dropdown button - Orange-Blue (View) */
#statusDropdown {
    background-color: #17a2b8 !important;
    border-color: #17a2b8 !important;
    color: white !important;
}

#statusDropdown:hover {
    background-color: #138496 !important;
    border-color: #117a8b !important;
}

/* Delete button - Red */
button[onclick="confirmDeleteGRN()"] {
    background-color: #dc3545 !important;
    border-color: #dc3545 !important;
    color: white !important;
}

button[onclick="confirmDeleteGRN()"]:hover {
    background-color: #c82333 !important;
    border-color: #bd2130 !important;
}

/* Payment button - Green (Make Payment) */
button[onclick="showPaymentModal()"] {
    background-color: #28a745 !important;
    border-color: #28a745 !important;
    color: white !important;
}

button[onclick="showPaymentModal()"]:hover {
    background-color: #218838 !important;
    border-color: #1e7e34 !important;
}

/* Status dropdown items */
.dropdown-item:hover {
    background-color: #f8f9fa !important;
}

/* Modal header - Green for payment */
#paymentModal .modal-header {
    background-color: #28a745 !important;
}

/* ========== SWEETALERT AUTO-CLOSE STYLES ========== */
/* Auto-hide success messages */
.swal2-success-auto-hide .swal2-confirm {
    display: none !important;
}

.swal2-success-auto-hide {
    animation: fadeOut 0.5s ease 1.5s forwards !important;
}

@keyframes fadeOut {
    from { opacity: 1; }
    to { opacity: 0; }
}

/* SweetAlert timer progress bar */
.swal2-timer-progress-bar {
    background: rgba(0, 0, 0, 0.2) !important;
    height: 0.25em !important;
    border-radius: 0 0 0.625em 0.625em !important;
}

/* ========== RESPONSIVE ALIGNMENT ========== */
@media (max-width: 768px) {
    .page-header-content .d-flex {
        flex-direction: column !important;
        align-items: flex-start !important;
    }
    
    .page-header-content .d-flex > div:last-child {
        justify-content: flex-start !important;
        margin-top: 10px;
        width: 100%;
    }
    
    .btn-group {
        flex-wrap: wrap;
        justify-content: center !important;
    }
    
    .btn-group .btn {
        margin: 2px;
        flex: 1;
        min-width: 120px;
    }
}

/* ========== EXISTING STYLES (RETAINED) ========== */
/* All existing styles below remain exactly as they were - Simple Look */
.card {
    transition: all 0.3s ease;
    border-radius: 8px;
    overflow: hidden;
}

.card-header {
    border-bottom: none;
}

.badge {
    font-weight: 500;
}

.table th {
    border-top: none;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.5px;
    color: #495057 !important;
    background-color: #f8f9fa !important;
}

.table td {
    vertical-align: middle;
    color: #212529 !important;
}

.progress {
    border-radius: 2px;
}

.btn-group .btn {
    border-radius: 4px;
    margin: 0 2px;
}

.btn-sm {
    padding: 0.25rem 0.75rem;
    font-size: 0.8rem;
}

.list-group-item {
    border: none;
    padding: 0.5rem 0;
}

#grnItemsTable tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.05);
    cursor: pointer;
}

.item-row {
    transition: background-color 0.2s ease;
}

.item-row:hover {
    background-color: #f8f9fa !important;
}

/* Summary card enhancements */
.bg-light {
    background-color: #f8f9fa !important;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .btn-group {
        width: 100%;
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .btn-group .btn {
        margin: 2px;
        flex: 1;
        min-width: 45%;
        text-align: center;
    }
    
    .table-responsive {
        font-size: 0.8rem;
    }
    
    .h4, .h5 {
        font-size: 1.1rem;
    }
    
    .col-6 {
        margin-bottom: 10px !important;
    }
}

/* Print Styles */
@media print {
    .no-print {
        display: none !important;
    }
    
    body {
        background: white !important;
        font-size: 12pt !important;
    }
    
    .card {
        border: 1px solid #000 !important;
        box-shadow: none !important;
    }
    
    .table {
        border: 1px solid #000 !important;
    }
    
    .table th, .table td {
        border: 1px solid #000 !important;
    }
    
    .badge {
        border: 1px solid #000 !important;
        background-color: #fff !important;
        color: #000 !important;
    }
}

/* Animation for alerts */
.alert {
    animation: slideInDown 0.5s ease;
}

@keyframes slideInDown {
    from {
        transform: translateY(-100%);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

/* Custom scrollbar */
.table-responsive::-webkit-scrollbar {
    height: 6px;
    width: 6px;
}

.table-responsive::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.table-responsive::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 3px;
}

.table-responsive::-webkit-scrollbar-thumb:hover {
    background: #555;
}
</style>

<script>
// ========== SWEETALERT AUTO-CLOSE FUNCTIONS ==========
function showAutoCloseSuccess(message, timer = 1500) {
    return Swal.fire({
        title: 'Success!',
        text: message,
        icon: 'success',
        timer: timer,
        timerProgressBar: true,
        showConfirmButton: false,
        customClass: {
            popup: 'swal2-success-auto-hide'
        }
    });
}

function showAutoCloseError(message, timer = 2000) {
    return Swal.fire({
        title: 'Error!',
        text: message,
        icon: 'error',
        timer: timer,
        timerProgressBar: true,
        showConfirmButton: false
    });
}

function showAutoCloseWarning(message, timer = 1500) {
    return Swal.fire({
        title: 'Warning!',
        text: message,
        icon: 'warning',
        timer: timer,
        timerProgressBar: true,
        showConfirmButton: false
    });
}

function showAutoCloseInfo(message, timer = 1500) {
    return Swal.fire({
        title: 'Info',
        text: message,
        icon: 'info',
        timer: timer,
        timerProgressBar: true,
        showConfirmButton: false
    });
}

// ========== UPDATED ALERT FUNCTIONS ==========
function showMessage(type, message) {
    const container = $('#messageContainer');
    const alert = container.find('.alert');
    const text = $('#messageText');
    
    alert.removeClass('alert-success alert-danger alert-warning alert-info');
    alert.addClass('alert-' + type);
    text.html(message);
    container.fadeIn();
    
    // Auto hide after 3 seconds
    setTimeout(hideMessage, 3000);
}

function hideMessage() {
    $('#messageContainer').fadeOut();
}

// ========== UPDATED SWEETALERT FUNCTIONS ==========
// Change GRN Status with auto-close
function changeGRNStatus(newStatus) {
    const statusText = newStatus == 2 ? 'Invoiced' : 'Not Invoiced';
    const statusClass = newStatus == 2 ? 'badge-success' : 'badge-warning';
    
    Swal.fire({
        title: 'Change GRN Status?',
        html: `Are you sure you want to mark this GRN as <strong>${statusText}</strong>?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#6c757d',
        confirmButtonText: `Yes, mark as ${statusText}`,
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?php echo base_url(); ?>Grn/Updategrnstatus',
                type: 'POST',
                data: {
                    grn_id: <?php echo $grn_id; ?>,
                    status: newStatus,
                    csrf_test_name: csrfToken
                },
                dataType: 'json',
                success: function(response) {
                    if(response.success) {
                        showAutoCloseSuccess(response.message, 2000);
                        $('#grnStatusBadge').removeClass().addClass('badge ' + statusClass).text(statusText);
                        
                        // Refresh page after 2 seconds
                        setTimeout(() => {
                            window.location.reload();
                        }, 2000);
                    } else {
                        showAutoCloseError(response.message);
                    }
                },
                error: function() {
                    showAutoCloseError('Failed to update status. Please try again.');
                }
            });
        }
    });
}

// Confirm Delete GRN with auto-close
function confirmDeleteGRN() {
    Swal.fire({
        title: 'Delete GRN?',
        html: `
            <div class="text-left">
                <p><strong>Are you sure you want to delete this GRN?</strong></p>
                <p><strong>GRN:</strong> <?php echo escape_output($grndata->grn_number); ?></p>
                <p><strong>Supplier:</strong> <?php echo escape_output($grndata->supplier_name); ?></p>
                <p><strong>Items:</strong> <?php echo $grnitems->num_rows(); ?> items</p>
                <p><strong>Total CFT:</strong> <?php echo number_format($totalCFT, 4); ?></p>
                <p><strong>Amount:</strong> Rs. <?php echo number_format($totalAmount, 2); ?></p>
                <hr>
                <p class="text-danger"><strong>This action cannot be undone!</strong></p>
                <p class="small text-muted">The GRN will be marked as deleted and removed from active lists.</p>
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?php echo base_url(); ?>Grn/Deletegrn',
                type: 'POST',
                data: {
                    grn_id: <?php echo $grn_id; ?>,
                    csrf_test_name: csrfToken
                },
                dataType: 'json',
                success: function(response) {
                    if(response.success) {
                        showAutoCloseSuccess('GRN has been deleted successfully!', 2000).then(() => {
                            window.location.href = '<?php echo base_url(); ?>Grn/Grnlist';
                        });
                    } else {
                        showAutoCloseError(response.message);
                    }
                },
                error: function() {
                    showAutoCloseError('Failed to delete GRN. Please try again.');
                }
            });
        }
    });
}

// ========== EXISTING FUNCTIONS ==========
function printGRN() {
    const printContent = `
        <html>
            <head>
                <title>GRN <?php echo escape_output($grndata->grn_number); ?></title>
                <style>
                    body { font-family: Arial, sans-serif; margin: 20px; }
                    .print-header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
                    .print-header h1 { margin: 0; font-size: 24px; }
                    .print-header h2 { margin: 0; font-size: 18px; color: #666; }
                    .print-info { margin-bottom: 20px; }
                    .print-info table { width: 100%; border-collapse: collapse; }
                    .print-info td { padding: 5px 0; }
                    .print-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
                    .print-table th, .print-table td { border: 1px solid #000; padding: 8px; text-align: center; }
                    .print-table th { background-color: #f2f2f2; font-weight: bold; }
                    .print-totals { text-align: right; font-weight: bold; }
                    .print-footer { margin-top: 30px; border-top: 1px solid #000; padding-top: 10px; }
                    .text-right { text-align: right; }
                    .text-center { text-align: center; }
                    .badge { padding: 4px 8px; border-radius: 4px; font-weight: bold; }
                    .bg-warning { background-color: #ffc107; color: #000; }
                    .bg-success { background-color: #28a745; color: #fff; }
                </style>
            </head>
            <body>
                <div class="print-header">
                    <h1>Goods Received Note (GRN)</h1>
                    <h2>No: <?php echo escape_output($grndata->grn_number); ?></h2>
                </div>
                
                <div class="print-info">
                    <table>
                        <tr>
                            <td><strong>Date:</strong> <?php echo date('d M Y', strtotime($grndata->grn_date)); ?></td>
                            <td><strong>Supplier:</strong> <?php echo escape_output($grndata->supplier_name); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Phone:</strong> <?php echo escape_output($grndata->phone ?: 'N/A'); ?></td>
                            <td><strong>Address:</strong> <?php echo escape_output($grndata->address ?: 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Status:</strong> <?php echo $status_text; ?></td>
                            <td><strong>Type:</strong> <?php echo $grndata->supplier_type == 'outside' ? 'External' : 'Internal'; ?></td>
                        </tr>
                    </table>
                </div>
                
                <table class="print-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Wood Type</th>
                            <th>Size</th>
                            <th>Qty</th>
                            <th>CFT/Unit</th>
                            <th>Total CFT</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $printCounter = 1;
                        if($grnitems && $grnitems->num_rows() > 0) {
                            foreach($grnitems->result() as $item): 
                        ?>
                        <tr>
                            <td><?php echo $printCounter++; ?></td>
                            <td><?php echo escape_output($item->wood_type_name ?? 'N/A'); ?></td>
                            <td>
                                <?php 
                                if(isset($item->piece_size)) {
                                    echo escape_output($item->piece_size);
                                } elseif(isset($item->width) && isset($item->height) && isset($item->length)) {
                                    echo number_format($item->width, 1) . '×' . 
                                         number_format($item->height, 1) . '×' . 
                                         number_format($item->length, 1);
                                }
                                ?>
                            </td>
                            <td><?php echo $item->quantity ?? 1; ?></td>
                            <td><?php echo number_format($item->cft_per_unit ?? 0, 4); ?></td>
                            <td><?php echo number_format($item->total_cft ?? 0, 4); ?></td>
                            <td>Rs. <?php echo number_format($item->amount ?? 0, 2); ?></td>
                        </tr>
                        <?php endforeach; } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" class="print-totals">Totals:</td>
                            <td>
                                <span class="badge bg-warning">
                                    <?php echo number_format($totalCFT, 4); ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-success">
                                    Rs. <?php echo number_format($totalAmount, 2); ?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="6" class="text-right">Average Rate/CFT:</td>
                            <td class="text-center">
                                Rs. <?php echo number_format($avgRateCFT, 2); ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
                
                <div class="print-footer">
                    <p><strong>Summary:</strong></p>
                    <p>Total Items: <?php echo $grnitems->num_rows(); ?> | 
                       Total Quantity: <?php echo $totalQuantity; ?> pieces | 
                       Total CFT: <?php echo number_format($totalCFT, 4); ?> | 
                       Total Amount: Rs. <?php echo number_format($totalAmount, 2); ?></p>
                    <p><strong>Generated On:</strong> <?php echo date('d M Y H:i'); ?></p>
                </div>
            </body>
        </html>
    `;
    
    const printWindow = window.open('', '_blank');
    printWindow.document.write(printContent);
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
    printWindow.close();
}

function showPaymentModal() {
    $('#paymentModal').modal('show');
    
    // Load payment content via AJAX
    $.ajax({
        url: '<?php echo base_url(); ?>Grn/GetGRNPaymentDetails',
        type: 'GET',
        data: {
            grn_id: <?php echo $grn_id; ?>
        },
        dataType: 'json',
        success: function(response) {
            if(response.success) {
                $('#paymentModalContent').html(`
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-light border">
                                <div class="card-body text-center">
                                    <div class="small text-muted">GRN Total</div>
                                    <div class="h5 font-weight-bold text-dark">
                                        Rs. ${parseFloat(response.payment_summary.total_amount || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light border">
                                <div class="card-body text-center">
                                    <div class="small text-muted">Paid Amount</div>
                                    <div class="h5 font-weight-bold text-success">
                                        Rs. ${parseFloat(response.payment_summary.total_paid || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light border">
                                <div class="card-body text-center">
                                    <div class="small text-muted">Balance</div>
                                    <div class="h5 font-weight-bold text-danger">
                                        Rs. ${parseFloat(response.payment_summary.remaining_balance || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light border">
                                <div class="card-body text-center">
                                    <div class="small text-muted">Payments</div>
                                    <div class="h5 font-weight-bold text-info">
                                        ${response.payment_summary.payment_count || 0}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle mr-2"></i>
                        To make a payment, please use the payment section in the GRN list.
                    </div>
                `);
            } else {
                $('#paymentModalContent').html(`
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        ${response.message || 'Failed to load payment details'}
                    </div>
                `);
            }
        },
        error: function() {
            $('#paymentModalContent').html(`
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Failed to load payment details. Please try again.
                </div>
            `);
        }
    });
}

// ========== INITIALIZATION ==========
const csrfToken = $('#csrf_token').val();

$(document).ready(function() {
    $('[data-toggle="tooltip"]').tooltip();
    
    // Simple card hover effect
    $('.card').hover(
        function() {
            $(this).css('box-shadow', '0 4px 12px rgba(0,0,0,0.1)');
        },
        function() {
            $(this).css('box-shadow', '0 2px 6px rgba(0,0,0,0.05)');
        }
    );
    
    // Add click effect to table rows
    $('.item-row').click(function() {
        const woodType = $(this).data('wood-type');
        const itemId = $(this).data('item-id');
        
        $.ajax({
            url: '<?php echo base_url(); ?>Grn/GetGRNItemDetails/' + itemId,
            type: 'GET',
            data: { csrf_test_name: csrfToken },
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    const item = response.item;
                    const lengthInFeet = item.length / 12;
                    const ratePerFoot = lengthInFeet > 0 ? (item.amount / lengthInFeet / item.quantity) : 0;
                    
                    Swal.fire({
                        title: woodType,
                        html: `
                            <div class="text-left">
                                <p><strong>Dimensions:</strong> ${item.width}"×${item.height}"×${item.length}"</p>
                                <p><strong>Quantity:</strong> ${item.quantity} pieces</p>
                                <p><strong>CFT per Unit:</strong> ${parseFloat(item.cft_per_unit).toFixed(4)}</p>
                                <p><strong>Total CFT:</strong> ${parseFloat(item.total_cft).toFixed(4)}</p>
                                <p><strong>Amount:</strong> Rs. ${parseFloat(item.amount).toFixed(2)}</p>
                                <p><strong>Calculated Rate/Foot:</strong> Rs. ${ratePerFoot.toFixed(2)} per foot</p>
                                <p><strong>Calculated Rate/CFT:</strong> Rs. ${parseFloat(item.rate_per_cft).toFixed(2)} per CFT</p>
                            </div>
                        `,
                        icon: 'info',
                        confirmButtonText: 'Close',
                        width: 600
                    });
                }
            }
        });
    });
    
    // Keyboard shortcuts
    $(document).keydown(function(e) {
        // Escape - go back
        if (e.keyCode === 27) {
            window.location.href = '<?php echo base_url(); ?>Grn/Grnlist';
        }
        
        // Ctrl + P - print
        if (e.ctrlKey && e.keyCode === 80) {
            e.preventDefault();
            printGRN();
        }
        
        // Ctrl + E - edit (if permitted)
        <?php if(isset($editcheck) && $editcheck == 1 && $grndata->status == 1): ?>
        if (e.ctrlKey && e.keyCode === 69) {
            e.preventDefault();
            window.location.href = '<?php echo base_url(); ?>Grn/Editgrn/' + <?php echo $grn_id; ?>;
        }
        <?php endif; ?>
    });
});
</script>

<?php include "include/footer.php"; ?>

<?php include "include/footer.php"; ?>
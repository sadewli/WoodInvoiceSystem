<?php 
include "include/header.php";  
include "include/topnavbar.php"; 
?>
<div id="layoutSidenav" class="d-flex flex-column flex-lg-row">
    <div id="layoutSidenav_nav" class="flex-shrink-0">
        <?php include "include/menubar.php"; ?>
    </div>
    <div id="layoutSidenav_content" class="flex-grow-1">
        <main>
            <div class="page-header page-header-light bg-white shadow">
                <div class="container-fluid">
                    <div class="page-header-content py-3 text-center text-lg-left">
                        <h1 class="page-header-title font-weight-light mb-0">
                            <div class="page-header-icon"><i data-feather="truck"></i></div>
                            <span>New Goods Receival Note (GRN)</span>
                        </h1>
                        <div id="dataStatus" class="small text-muted mt-1">
                            <i class="fas fa-database"></i> 
                            <span id="dataStatusText">No saved data</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-body p-2">
                        <form id="grnForm" method="post">
                            <!-- BASIC INFORMATION -->
                            <div class="form-section mb-4">
                                <h6 class="section-title text-primary mb-3">
                                    <i class="fas fa-info-circle mr-2"></i>BASIC INFORMATION
                                </h6>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">GRN No: <span class="text-danger"></span></label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" class="form-control form-control-sm" id="grn_number" name="grn_number" 
                                                       value="<?php echo isset($default_grn_number) ? $default_grn_number : ''; ?>" 
                                                       placeholder="Enter GRN Number" required>
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-outline-info btn-sm" onclick="checkGRNNumber()" title="Check GRN Number Availability">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <small class="form-text text-muted" id="grnNumberHelp">
                                                Enter unique GRN number (e.g., GRN-202401-001)
                                            </small>
                                            <div class="mt-1" id="grnNumberStatus"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Date: <span class="text-danger"></span></label>
                                            <input type="date" class="form-control form-control-sm" id="grn_date" name="grn_date" value="<?php echo date('Y-m-d'); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Supplier: <span class="text-danger"></span></label>
                                            <div class="input-group input-group-sm">
                                                <select class="form-control form-control-sm" id="supplier_id" name="supplier_id" required>
                                                    <option value="">Select Supplier</option>
                                                    <?php 
                                                    foreach($suppliers->result() as $supplier): 
                                                        $supplier_type_display = ($supplier->supplier_type == 'inside') ? 'Inside' : 'Outside';
                                                        $display_info = $supplier->supplier_name . ' (' . $supplier_type_display . ')';
                                                        
                                                        if (!empty($supplier->phone) && $supplier->phone != '-') {
                                                            $display_info .= ' - ' . $supplier->phone;
                                                        }
                                                    ?>
                                                        <option value="<?php echo $supplier->supplier_id; ?>" data-type="<?php echo $supplier->supplier_type; ?>">
                                                            <?php echo htmlspecialchars($display_info); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-outline-info btn-sm" onclick="showSupplierFilter()" title="Filter Suppliers">
                                                        <i class="fas fa-filter"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="supplier-filter-options mt-1" style="display: none;">
                                                <div class="btn-group btn-group-sm w-100" role="group">
                                                    <button type="button" class="btn btn-outline-primary active supplier-filter-btn" data-filter="all">
                                                        <i class="fas fa-list"></i> All
                                                    </button>
                                                    <button type="button" class="btn btn-outline-primary supplier-filter-btn" data-filter="outside">
                                                        <i class="fas fa-external-link-alt"></i> Outside
                                                    </button>
                                                    <button type="button" class="btn btn-outline-primary supplier-filter-btn" data-filter="inside">
                                                        <i class="fas fa-home"></i> Inside
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- SELECT WOOD & PIECES -->
                            <div class="form-section mb-4">
                                <h6 class="section-title text-primary mb-3">
                                    <i class="fas fa-tree mr-2"></i>SELECT WOOD & PIECES
                                </h6>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Wood Type: <span class="text-danger"></span></label>
                                            <select class="form-control form-control-sm" id="wood_type_id" name="wood_type_id" required>
                                                <option value="">Select Wood Type</option>
                                                <?php foreach($woodtypes->result() as $wood): ?>
                                                    <option value="<?php echo $wood->idtbl_wood_type; ?>"><?php echo htmlspecialchars($wood->wood_type_name); ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Piece Type: <span class="text-danger"></span></label>
                                            <select class="form-control form-control-sm" id="piece_type_id" name="piece_type_id">
                                                <option value="">Select Piece Type (Optional)</option>
                                                <?php foreach($piecetypes->result() as $piece): 
                                                    $dimensions = $piece->length . '"×' . $piece->width . '"×' . $piece->height . '"';
                                                    $cft = number_format($piece->cft_per_unit, 4);
                                                    $display = $piece->piece_type_name . ' - ' . $dimensions . ' (' . $cft . ' CFT)';
                                                ?>
                                                    <option value="<?php echo $piece->idtbl_pieces_type; ?>" 
                                                            data-length="<?php echo $piece->length; ?>"
                                                            data-width="<?php echo $piece->width; ?>"
                                                            data-height="<?php echo $piece->height; ?>"
                                                            data-cft="<?php echo $piece->cft_per_unit; ?>">
                                                        <?php echo htmlspecialchars($display); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Width (in): <span class="text-danger"></span></label>
                                            <input type="number" class="form-control form-control-sm" id="width" name="width" step="0.01" placeholder="Width" min="0.01" required>
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Height (in): <span class="text-danger"></span></label>
                                            <input type="number" class="form-control form-control-sm" id="height" name="height" step="0.01" placeholder="Height" min="0.01" required>
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Length (in): <span class="text-danger"></span></label>
                                            <input type="number" class="form-control form-control-sm" id="length" name="length" step="0.01" placeholder="Length" min="0.01" required>
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Qty: <span class="text-danger"></span></label>
                                            <input type="number" class="form-control form-control-sm" id="quantity" name="quantity" value="1" min="1" required>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Amount (Rs.): <span class="text-danger"></span></label>
                                            <div class="input-group input-group-sm">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Rs.</span>
                                                </div>
                                                <input type="number" class="form-control form-control-sm" id="amount" name="amount" step="0.01" placeholder="Amount" min="0" value="0" required>
                                            </div>
                                            <!-- Hidden fields for database -->
                                            <input type="hidden" id="rate" name="rate" value="0">
                                            <input type="hidden" id="rate_per_cft" name="rate_per_cft" value="0.00">
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-12 text-right">
                                        <button type="button" class="btn btn-primary btn-sm" onclick="addToGRN()">
                                            <i class="fas fa-plus"></i> ADD TO GRN
                                        </button>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-12">
                                        <div class="alert alert-info p-2 mb-0">
                                            <small>
                                                <strong>Calculation:</strong> 
                                                <span id="calculationDisplay">Enter dimensions to see CFT calculation</span>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Hidden fields for form submission -->
                            <input type="hidden" id="total_cft" name="total_cft" value="0">
                            <input type="hidden" id="total_amount" name="total_amount" value="0">

                            <!-- ACTION BUTTONS -->
                            <div class="form-section text-right">
                                <button type="button" class="btn btn-danger btn-sm mr-2" onclick="cancelGRN()">
                                    <i class="fas fa-times"></i> CANCEL
                                </button>
                                <?php if(isset($addcheck) && $addcheck == 1): ?>
                                <button type="button" class="btn btn-success btn-sm" onclick="saveGRN()" id="saveBtn">
                                    <i class="fas fa-save"></i> SAVE GRN  (Ctrl+Enter)
                                </button>
                                <?php else: ?>
                                <button type="button" class="btn btn-success btn-sm" onclick="saveGRN()" id="saveBtn" disabled>
                                    <i class="fas fa-ban"></i> NO PERMISSION
                                </button>
                                <?php endif; ?>
                            </div>
                            
                            <!-- GRN ITEMS -->
                            <div class="form-section mb-4">
                                <h6 class="section-title text-primary mb-3">
                                    <i class="fas fa-list mr-2"></i>GRN ITEMS 
                                    <span class="badge badge-info" id="itemsCount">0 items</span>
                                </h6>
                                
                                <!-- GRN Items Table -->
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-sm" id="grnItemsTable">
                                        <thead class="thead-light">
                                            <tr>
                                                <th class="small font-weight-bold">No</th>
                                                <th class="small font-weight-bold">Wood Type</th>
                                                <th class="small font-weight-bold">Piece Size</th>
                                                <th class="small font-weight-bold">Width</th>
                                                <th class="small font-weight-bold">Height</th>
                                                <th class="small font-weight-bold">Length</th>
                                                <th class="small font-weight-bold">Qty</th>
                                                <th class="small font-weight-bold">CFT/Unit</th>
                                                <th class="small font-weight-bold">Total CFT</th>
                                                <th class="small font-weight-bold">Total Length (in)</th>
                                                <th class="small font-weight-bold">Length (ft)</th>
                                                <th class="small font-weight-bold">Amount (Rs.)</th>
                                                <th class="small font-weight-bold text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="grnItemsBody">
                                            <!-- Items will be added here dynamically -->
                                        </tbody>
                                        <tfoot class="thead-light">
                                            <tr>
                                                <th colspan="10" class="text-right font-weight-bold">TOTALS:</th>
                                                <th class="text-right font-weight-bold" id="footerTotalLengthFeet">0.00</th>
                                                <th class="text-right font-weight-bold" id="footerTotalAmount">0.00</th>
                                                <th></th>
                                            </tr>
                                            <tr>
                                                <td colspan="10" class="text-right font-weight-bold">GRAND TOTAL CFT:</td>
                                                <td colspan="2" class="text-left font-weight-bold text-primary" id="footerTotalCFT">0.0000 CFT</td>
                                                <th></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                
                                <!-- Batch Operations -->
                                <div class="row mt-3">
                                    <div class="col-md-12">
                                        <div class="card border-info">
                                            <div class="card-header py-1 bg-info text-white">
                                                <h6 class="mb-0"><i class="fas fa-bolt mr-2"></i>Quick Actions</h6>
                                            </div>
                                            <div class="card-body py-2">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <button type="button" class="btn btn-success btn-sm btn-block" onclick="manualSave()" title="Ctrl+S">
                                                            <i class="fas fa-save"></i> Save to Browser
                                                        </button>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <button type="button" class="btn btn-warning btn-sm btn-block" onclick="resetForm()">
                                                            <i class="fas fa-redo"></i> Reset Form
                                                        </button>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <button type="button" class="btn btn-danger btn-sm btn-block" onclick="clearLocalStorage()">
                                                            <i class="fas fa-trash-alt"></i> Clear Browser Data
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
        <?php include "include/footerbar.php"; ?>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>

<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
/* ========== AUTO-HIDE NOTIFICATION STYLES ========== */
.swal2-popup-auto-hide {
    border-radius: 10px !important;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2) !important;
    max-width: 400px !important;
    padding: 1.5rem !important;
}

.swal2-title-auto-hide {
    color: #495057 !important;
    font-weight: 600 !important;
    font-size: 1.3rem !important;
    margin-bottom: 0.5rem !important;
}

/* Toast notification styles */
.swal2-toast {
    background-color: #fff !important;
    border: 1px solid #dee2e6 !important;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    border-radius: 8px !important;
}

.swal2-toast .swal2-title {
    font-size: 1rem !important;
    font-weight: 500 !important;
    margin: 0 !important;
}

.swal2-toast .swal2-html-container {
    margin: 0 !important;
    font-size: 0.9rem !important;
}

/* Success toast */
.swal2-toast.swal2-icon-success {
    border-left: 4px solid #28a745 !important;
}

.swal2-icon-success.swal2-icon-show {
    color: #28a745 !important;
}

/* Warning toast */
.swal2-toast.swal2-icon-warning {
    border-left: 4px solid #ffc107 !important;
}

.swal2-icon-warning.swal2-icon-show {
    color: #ffc107 !important;
}

/* Error toast */
.swal2-toast.swal2-icon-error {
    border-left: 4px solid #dc3545 !important;
}

.swal2-icon-error.swal2-icon-show {
    color: #dc3545 !important;
}

/* Info toast */
.swal2-toast.swal2-icon-info {
    border-left: 4px solid #17a2b8 !important;
}

.swal2-icon-info.swal2-icon-show {
    color: #17a2b8 !important;
}

/* Progress bar customization */
.swal2-timer-progress-bar {
    background: rgba(0, 123, 255, 0.3) !important;
    height: 3px !important;
    border-radius: 0 0 8px 8px !important;
}

/* Make sure confirm dialogs still look good */
.swal2-popup-custom {
    border-radius: 10px !important;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2) !important;
    max-width: 500px !important;
}

.swal2-title-custom {
    color: #007bff !important;
    font-weight: 600 !important;
    font-size: 1.5rem !important;
}

/* Add smooth animation for auto-hide */
@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.swal2-toast {
    animation: slideInRight 0.3s ease-out !important;
}

/* Loading overlay */
.swal2-loading {
    border: none !important;
    background: transparent !important;
}

/* ========== EXISTING STYLES ========== */
.form-section {
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    padding: 1rem;
    margin-bottom: 1.5rem;
    background-color: #f8f9fa;
}

.section-title {
    color: #495057;
    font-weight: 600;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #007bff;
}

.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.table th {
    background-color: #e9ecef;
    color: #495057;
    font-weight: 600;
}

.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

.form-control-sm {
    height: calc(1.8125rem + 2px);
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

.text-center {
    text-align: center;
}

.table tfoot {
    background-color: #f8f9fa;
    font-weight: bold;
}

.text-danger {
    color: #dc3545 !important;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .form-section {
        padding: 0.5rem;
    }
    
    .section-title {
        font-size: 0.9rem;
    }
    
    .table-responsive {
        font-size: 0.8rem;
    }
    
    .swal2-popup-auto-hide,
    .swal2-popup-custom {
        max-width: 90% !important;
        margin: 0 auto !important;
    }
    
    .swal2-title-auto-hide,
    .swal2-title-custom {
        font-size: 1.1rem !important;
    }
}

/* Improved form layout */
.form-group {
    margin-bottom: 0.75rem;
}

.input-group-sm .btn {
    padding: 0.25rem 0.5rem;
}

.alert-info {
    background-color: #e7f3ff;
    border-color: #b3d9ff;
}

/* Form validation */
input:invalid, select:invalid {
    border-color: #dc3545;
}

input:valid, select:valid {
    border-color: #28a745;
}

/* Piece Type dropdown styling */
#piece_type_id option {
    padding: 5px;
}

#piece_type_id option:first-child {
    color: #6c757d;
    font-style: italic;
}

/* Required field asterisk */
.text-danger[title="Required"] {
    font-size: 0.8em;
    vertical-align: super;
}

/* Action button in table */
#grnItemsTable .btn-sm {
    min-width: 30px;
    padding: 0.2rem 0.4rem;
}

/* Specific button overrides for consistency */
#saveBtn {
    min-width: 120px;
}

/* Disabled button styling */
.btn:disabled {
    opacity: 0.65;
    cursor: not-allowed;
}

/* Quick actions card */
.card.border-info .card-header {
    background: linear-gradient(45deg, #17a2b8, #138496) !important;
}

/* Calculation display */
#calculationDisplay {
    font-family: 'Courier New', monospace;
    color: #495057;
    background-color: #f8f9fa;
    padding: 2px 5px;
    border-radius: 3px;
    border: 1px solid #dee2e6;
}
</style>

<script>
let grnItems = [];
let itemCounter = 1;

// Custom Toast function with auto-hide
function showAutoHideToast(title, message, icon = 'success', duration = 1500) {
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: icon,
        title: title,
        text: message,
        showConfirmButton: false,
        timer: duration,
        timerProgressBar: true,
        background: '#fff',
        customClass: {
            popup: 'swal2-toast-custom',
            title: 'swal2-toast-title'
        }
    });
}

// Custom loading notification
function showLoadingNotification(message = 'Please wait...') {
    Swal.fire({
        title: message,
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
}

$(document).ready(function() {
    // Set default GRN number
    <?php if(isset($default_grn_number) && !empty($default_grn_number)): ?>
    $('#grn_number').val('<?php echo $default_grn_number; ?>');
    <?php endif; ?>
    
    // Load saved items
    loadSavedItems();
    
    // Auto-calculate CFT
    $('#width, #height, #length, #quantity').on('input', calculateCFT);
    
    // Handle piece type selection
    $('#piece_type_id').on('change', function() {
        const selected = $(this).find('option:selected');
        if (selected.val() && selected.data('width')) {
            $('#width').val(selected.data('width')).prop('readonly', true);
            $('#height').val(selected.data('height')).prop('readonly', true);
            $('#length').val(selected.data('length')).prop('readonly', true);
            calculateCFT();
        } else {
            $('#width, #height, #length').prop('readonly', false);
        }
    });
});

function calculateCFT() {
    const width = parseFloat($('#width').val()) || 0;
    const height = parseFloat($('#height').val()) || 0;
    const length = parseFloat($('#length').val()) || 0;
    const quantity = parseInt($('#quantity').val()) || 1;
    
    if (width > 0 && height > 0 && length > 0) {
        const cftPerUnit = (width * height * length) / 1728;
        const totalCFT = cftPerUnit * quantity;
        const totalLengthInches = length * quantity;
        const totalLengthFeet = totalLengthInches / 12;
        
        $('#calculationDisplay').html(
            `<strong>CFT:</strong> (${width}″ × ${height}″ × ${length}″) ÷ 1728 = <strong>${cftPerUnit.toFixed(4)} ft³</strong> × ${quantity} pcs = <strong>${totalCFT.toFixed(4)} ft³</strong>`
        );
        
        return { cftPerUnit, totalCFT, totalLengthInches, totalLengthFeet };
    }
    
    $('#calculationDisplay').text('Enter dimensions to see CFT calculation');
    return { cftPerUnit: 0, totalCFT: 0, totalLengthInches: 0, totalLengthFeet: 0 };
}

// Function to add item WITH auto-hide notification
function addToGRN() {
    const woodTypeId = $('#wood_type_id').val();
    const woodTypeName = $('#wood_type_id option:selected').text();
    const pieceTypeId = $('#piece_type_id').val();
    const pieceTypeName = $('#piece_type_id option:selected').text();
    const width = parseFloat($('#width').val()) || 0;
    const height = parseFloat($('#height').val()) || 0;
    const length = parseFloat($('#length').val()) || 0;
    const quantity = parseInt($('#quantity').val()) || 1;
    const amount = parseFloat($('#amount').val()) || 0;
    
    // Validation with auto-hide notifications
    if (!woodTypeId) {
        showAutoHideToast('Warning', 'Please select wood type', 'warning', 2000);
        return;
    }
    
    if (width <= 0 || height <= 0 || length <= 0) {
        showAutoHideToast('Warning', 'Please enter valid dimensions', 'warning', 2000);
        return;
    }
    
    if (amount <= 0) {
        showAutoHideToast('Warning', 'Please enter valid amount', 'warning', 2000);
        return;
    }
    
    // Calculate CFT
    const calc = calculateCFT();
    
    // Calculate rates
    const ratePerCft = calc.cftPerUnit > 0 ? (amount / calc.cftPerUnit) : 0;
    const lengthInFeet = length / 12;
    const ratePerFoot = lengthInFeet > 0 ? (amount / lengthInFeet / quantity) : 0;
    
    const pieceSize = `${width}"×${height}"×${length}"`;
    
    const item = {
        id: itemCounter++,
        wood_type_id: woodTypeId,
        wood_type_name: woodTypeName,
        piece_type_id: pieceTypeId || null,
        piece_type_name: pieceTypeName || 'Custom',
        piece_size: pieceSize,
        width: width,
        height: height,
        length: length,
        quantity: quantity,
        cft_per_unit: parseFloat(calc.cftPerUnit.toFixed(4)),
        total_cft: parseFloat(calc.totalCFT.toFixed(4)),
        total_length_inches: parseFloat(calc.totalLengthInches.toFixed(4)),
        total_length_feet: parseFloat(calc.totalLengthFeet.toFixed(2)),
        rate: parseFloat(ratePerFoot.toFixed(2)),
        rate_per_cft: parseFloat(ratePerCft.toFixed(2)),
        amount: parseFloat(amount.toFixed(2))
    };
    
    grnItems.push(item);
    renderItemsTable();
    saveToLocalStorage();
    clearForm();
    
    // Auto-hide success notification
    showAutoHideToast('Success', 'Item added to GRN', 'success', 1500);
}

function clearForm() {
    $('#wood_type_id').val('');
    $('#piece_type_id').val('');
    $('#width').val('');
    $('#height').val('');
    $('#length').val('');
    $('#quantity').val('1');
    $('#amount').val('0');
    $('#calculationDisplay').text('Enter dimensions to see CFT calculation');
    $('#wood_type_id').focus();
}

function renderItemsTable() {
    const tbody = $('#grnItemsBody');
    tbody.empty();
    
    let totalCFT = 0;
    let totalAmount = 0;
    let totalLengthFeet = 0;
    
    grnItems.forEach((item, index) => {
        totalCFT += item.total_cft;
        totalAmount += item.amount;
        totalLengthFeet += item.total_length_feet;
        
        const row = `
            <tr>
                <td>${index + 1}</td>
                <td>${item.wood_type_name}</td>
                <td>${item.piece_size}</td>
                <td class="text-right">${item.width.toFixed(2)}</td>
                <td class="text-right">${item.height.toFixed(2)}</td>
                <td class="text-right">${item.length.toFixed(2)}</td>
                <td class="text-center">${item.quantity}</td>
                <td class="text-right">${item.cft_per_unit.toFixed(4)}</td>
                <td class="text-right">${item.total_cft.toFixed(4)}</td>
                <td class="text-right">${item.total_length_inches.toFixed(2)}</td>
                <td class="text-right">${item.total_length_feet.toFixed(2)}</td>
                <td class="text-right">${item.amount.toFixed(2)}</td>
                <td class="text-center">
                    <button class="btn btn-sm btn-danger" onclick="removeItem(${index})" title="Remove item">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        tbody.append(row);
    });
    
    // Update totals
    $('#footerTotalCFT').text(totalCFT.toFixed(4) + ' CFT');
    $('#footerTotalAmount').text('Rs. ' + totalAmount.toFixed(2));
    $('#footerTotalLengthFeet').text(totalLengthFeet.toFixed(2));
    $('#total_cft').val(totalCFT.toFixed(4));
    $('#total_amount').val(totalAmount.toFixed(2));
    $('#itemsCount').text(grnItems.length + ' items');
    
    // Update data status
    const dataStatusText = grnItems.length > 0 
        ? `${grnItems.length} items saved to browser` 
        : 'No saved data';
    $('#dataStatusText').text(dataStatusText);
}

// Function to remove item WITH auto-hide confirmation
function removeItem(index) {
    Swal.fire({
        title: 'Remove Item?',
        text: 'Are you sure you want to remove this item from GRN?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, remove it',
        cancelButtonText: 'Cancel',
        customClass: {
            popup: 'swal2-popup-custom',
            title: 'swal2-title-custom'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            grnItems.splice(index, 1);
            renderItemsTable();
            saveToLocalStorage();
            
            // Auto-hide success notification
            showAutoHideToast('Removed', 'Item removed from GRN', 'success', 1500);
        }
    });
}

function saveToLocalStorage() {
    localStorage.setItem('grnItems', JSON.stringify(grnItems));
    localStorage.setItem('grnItemCounter', itemCounter);
}

function loadSavedItems() {
    const saved = localStorage.getItem('grnItems');
    const counter = localStorage.getItem('grnItemCounter');
    
    if (saved) {
        grnItems = JSON.parse(saved);
        itemCounter = parseInt(counter) || 1;
        renderItemsTable();
        
        if (grnItems.length > 0) {
            // Auto-hide session restored notification
            setTimeout(() => {
                showAutoHideToast('Session Restored', `${grnItems.length} items loaded`, 'info', 2000);
            }, 500);
        }
    }
}

// Function to clear local storage WITH auto-hide notification
function clearLocalStorage() {
    if (grnItems.length === 0) {
        showAutoHideToast('Info', 'No data to clear', 'info', 1500);
        return;
    }
    
    Swal.fire({
        title: 'Clear All Data?',
        text: 'This will remove all saved items from browser storage',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, clear all',
        cancelButtonText: 'Cancel',
        customClass: {
            popup: 'swal2-popup-custom',
            title: 'swal2-title-custom'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            localStorage.removeItem('grnItems');
            localStorage.removeItem('grnItemCounter');
            grnItems = [];
            itemCounter = 1;
            renderItemsTable();
            
            // Auto-hide success notification
            showAutoHideToast('Cleared', 'All data cleared', 'success', 1500);
        }
    });
}

// Function to reset form
function resetForm() {
    if ($('#grn_number').val() || $('#supplier_id').val() || grnItems.length > 0) {
        Swal.fire({
            title: 'Reset Form?',
            text: 'This will clear all form data including items',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, reset',
            cancelButtonText: 'Cancel',
            customClass: {
                popup: 'swal2-popup-custom',
                title: 'swal2-title-custom'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Clear form
                $('#grn_number').val('');
                $('#supplier_id').val('');
                $('#wood_type_id').val('');
                $('#piece_type_id').val('');
                $('#width').val('');
                $('#height').val('');
                $('#length').val('');
                $('#quantity').val('1');
                $('#amount').val('0');
                
                // Clear items
                grnItems = [];
                itemCounter = 1;
                renderItemsTable();
                saveToLocalStorage();
                
                // Auto-hide success notification
                showAutoHideToast('Reset', 'Form has been reset', 'success', 1500);
            }
        });
    } else {
        showAutoHideToast('Info', 'Form is already empty', 'info', 1500);
    }
}

// Manual save to browser
function manualSave() {
    if (grnItems.length === 0) {
        showAutoHideToast('Warning', 'No items to save', 'warning', 1500);
        return;
    }
    
    saveToLocalStorage();
    showAutoHideToast('Saved', `Saved ${grnItems.length} items to browser`, 'success', 1500);
}

// Function to save GRN WITH auto-hide notifications
function saveGRN() {
    <?php if(isset($addcheck) && $addcheck == 1): ?>
    
    const grnNumber = $('#grn_number').val().trim();
    if (!grnNumber) {
        showAutoHideToast('Error', 'Please enter GRN number', 'error', 2000);
        return;
    }
    
    if (grnItems.length === 0) {
        showAutoHideToast('Error', 'Please add at least one item', 'error', 2000);
        return;
    }
    
    if (!$('#supplier_id').val()) {
        showAutoHideToast('Error', 'Please select supplier', 'error', 2000);
        return;
    }
    
    if (!$('#grn_date').val()) {
        showAutoHideToast('Error', 'Please select GRN date', 'error', 2000);
        return;
    }
    
    // Prepare FormData
    const formData = new FormData();
    
    // Add basic fields
    formData.append('grn_number', grnNumber);
    formData.append('grn_date', $('#grn_date').val());
    formData.append('supplier_id', $('#supplier_id').val());
    formData.append('total_cft', $('#total_cft').val());
    formData.append('total_amount', $('#total_amount').val());
    
    // Add CSRF token if needed
    <?php if($this->config->item('csrf_protection')): ?>
    formData.append('<?php echo $this->security->get_csrf_token_name(); ?>', '<?php echo $this->security->get_csrf_hash(); ?>');
    <?php endif; ?>
    
    // Add all items WITH piece_type_id
    grnItems.forEach((item, index) => {
        formData.append('wood_type_id[]', item.wood_type_id);
        formData.append('piece_type_id[]', item.piece_type_id || '');
        formData.append('width[]', item.width);
        formData.append('height[]', item.height);
        formData.append('length[]', item.length);
        formData.append('quantity[]', item.quantity);
        formData.append('cft_per_unit[]', item.cft_per_unit);
        formData.append('total_cft_item[]', item.total_cft);
        formData.append('rate_per_cft[]', item.rate_per_cft);
        formData.append('amount[]', item.amount);
    });
    
    // Disable save button
    const saveBtn = $('#saveBtn');
    const originalText = saveBtn.html();
    saveBtn.html('<i class="fas fa-spinner fa-spin"></i> SAVING...').prop('disabled', true);
    
    // Send AJAX request
    $.ajax({
        url: '<?php echo base_url(); ?>Grn/Savegrn',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
            saveBtn.html(originalText).prop('disabled', false);
            
            if (response.success) {
                // Clear local storage
                localStorage.removeItem('grnItems');
                localStorage.removeItem('grnItemCounter');
                
                // Show auto-hide success notification
                Swal.fire({
                    title: 'Success!',
                    html: `
                        <div class="text-center">
                            <i class="fas fa-check-circle text-success mb-3" style="font-size: 3rem;"></i>
                            <p class="mb-1"><strong>GRN Saved Successfully!</strong></p>
                            <p class="mb-2">GRN Number: <strong>${response.grn_number}</strong></p>
                            <p class="mb-0">Items: <strong>${response.items_count}</strong></p>
                        </div>
                    `,
                    icon: 'success',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true,
                    customClass: {
                        popup: 'swal2-popup-auto-hide',
                        title: 'swal2-title-auto-hide'
                    }
                }).then(() => {
                    // Redirect to GRN list after notification disappears
                    window.location.href = '<?php echo base_url(); ?>Grn/Grnlist';
                });
                
            } else {
                // Auto-hide error notification
                showAutoHideToast('Error', response.message, 'error', 2500);
            }
        },
        error: function(xhr, status, error) {
            saveBtn.html(originalText).prop('disabled', false);
            
            // Auto-hide error notification
            showAutoHideToast('Error', 'Failed to save GRN. Please try again.', 'error', 2500);
        }
    });
    
    <?php else: ?>
    showAutoHideToast('Permission Denied', 'You do not have permission to save GRN', 'error', 2000);
    <?php endif; ?>
}

// Function to cancel GRN WITH auto-hide confirmation
function cancelGRN() {
    if ($('#grn_number').val() || $('#supplier_id').val() || grnItems.length > 0) {
        Swal.fire({
            title: 'Cancel GRN?',
            text: 'All unsaved data will be lost',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, cancel',
            cancelButtonText: 'Continue editing',
            customClass: {
                popup: 'swal2-popup-custom',
                title: 'swal2-title-custom'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Clear local storage
                localStorage.removeItem('grnItems');
                localStorage.removeItem('grnItemCounter');
                
                // Auto-hide notification
                showAutoHideToast('Cancelled', 'GRN cancelled', 'info', 1500);
                
                // Redirect after a short delay
                setTimeout(() => {
                    window.location.href = '<?php echo base_url(); ?>Grn/Grnlist';
                }, 1000);
            }
        });
    } else {
        window.location.href = '<?php echo base_url(); ?>Grn/Grnlist';
    }
}

// Function to check GRN number WITH auto-hide notifications
function checkGRNNumber() {
    const grnNumber = $('#grn_number').val().trim();
    
    if (!grnNumber) {
        showAutoHideToast('Warning', 'Please enter GRN number first', 'warning', 2000);
        return;
    }
    
    // Show loading notification
    const loadingToast = Swal.fire({
        title: 'Checking...',
        text: 'Please wait',
        allowOutsideClick: false,
        showConfirmButton: false,
        timer: 1500,
        timerProgressBar: true,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    $.ajax({
        url: '<?php echo base_url(); ?>Grn/CheckGRNNumber',
        type: 'POST',
        data: { grn_number: grnNumber },
        dataType: 'json',
        success: function(response) {
            loadingToast.then(() => {
                if (response.available) {
                    // Auto-hide success notification
                    showAutoHideToast('Available', `GRN number is available`, 'success', 2000);
                } else {
                    // Auto-hide warning notification
                    showAutoHideToast('Not Available', response.message, 'warning', 2500);
                }
            });
        },
        error: function() {
            loadingToast.then(() => {
                // Auto-hide error notification
                showAutoHideToast('Error', 'Failed to check GRN number', 'error', 2000);
            });
        }
    });
}

// Function to show supplier filter
function showSupplierFilter() {
    $('.supplier-filter-options').slideToggle(300);
}

// Add supplier filter functionality
$(document).on('click', '.supplier-filter-btn', function() {
    const filter = $(this).data('filter');
    
    // Update active state
    $('.supplier-filter-btn').removeClass('active');
    $(this).addClass('active');
    
    // Filter suppliers
    $('#supplier_id option').each(function() {
        if (filter === 'all') {
            $(this).show();
        } else {
            const supplierType = $(this).data('type');
            if (supplierType === filter) {
                $(this).show();
            } else {
                $(this).hide();
            }
        }
    });
    
    // Reset selection if current selection is hidden
    const selectedOption = $('#supplier_id option:selected');
    if (!selectedOption.is(':visible')) {
        $('#supplier_id').val('');
    }
    
    // Auto-hide notification
    showAutoHideToast('Filter Applied', `Showing ${filter} suppliers`, 'info', 1500);
});

// Keyboard shortcuts
$(document).keydown(function(e) {
    // Ctrl+S to save GRN
    if (e.ctrlKey && e.key === 's') {
        e.preventDefault();
        saveGRN();
    }
    
    // Ctrl+A to add item
    if (e.ctrlKey && e.key === 'a') {
        e.preventDefault();
        addToGRN();
    }
    
    // Escape to clear form
    if (e.key === 'Escape') {
        e.preventDefault();
        clearForm();
    }
});

// Auto-save when leaving page
window.addEventListener('beforeunload', function(e) {
    if (grnItems.length > 0) {
        saveToLocalStorage();
    }
});

// Initialize tooltips
$(function () {
    $('[title]').tooltip();
});
</script>
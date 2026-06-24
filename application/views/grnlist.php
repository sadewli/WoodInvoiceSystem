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
                            <div class="page-header-icon"><i data-feather="list"></i></div>
                            <span>GRN List</span>
                        </h1>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-body p-2">
                        <!-- Search and Filter Section -->
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold">Search:</label>
                                    <div class="input-group input-group-sm">
                                        <input type="text" class="form-control" id="globalSearch" placeholder="Search GRN, supplier...">
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-primary" type="button" id="searchBtn">
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold">Date Range:</label>
                                    <select class="form-control form-control-sm" id="dateRangeFilter">
                                        <option value="all" selected>All Dates</option>
                                        <option value="today">Today</option>
                                        <option value="yesterday">Yesterday</option>
                                        <option value="this_week">This Week</option>
                                        <option value="last_week">Last Week</option>
                                        <option value="this_month">This Month</option>
                                        <option value="last_month">Last Month</option>
                                        <option value="this_year">This Year</option>
                                        <option value="last_year">Last Year</option>
                                        <option value="custom">Custom Range</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2" id="startDateSection" style="display: none;">
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold">From Date:</label>
                                    <input type="date" class="form-control form-control-sm" id="startDate" value="">
                                </div>
                            </div>
                            <div class="col-md-2" id="endDateSection" style="display: none;">
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold">To Date:</label>
                                    <input type="date" class="form-control form-control-sm" id="endDate" value="<?php echo date('Y-m-d'); ?>">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold">Supplier Type:</label>
                                    <select class="form-control form-control-sm" id="supplierTypeFilter">
                                        <option value="">All Suppliers</option>
                                        <option value="outside">External (Outside)</option>
                                        <option value="inside">Internal (Inside)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold">Payment Status:</label>
                                    <select class="form-control form-control-sm" id="paymentStatusFilter">
                                        <option value="all">All Status</option>
                                        <option value="unpaid">Unpaid</option>
                                        <option value="partial">Partially Paid</option>
                                        <option value="full">Fully Paid</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold text-white">.</label>
                                    <button type="button" class="btn btn-outline-secondary btn-sm btn-block" id="resetBtn" title="Reset Filters">
                                        <i class="fas fa-redo"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <a href="<?php echo base_url(); ?>Grn/Newgrn" class="btn btn-primary btn-sm" id="newGrnBtn" <?php if(isset($addcheck) && $addcheck==0){echo 'disabled';} ?>>
                                    <i class="fas fa-plus"></i> New GRN
                                </a>
                                <button type="button" class="btn btn-outline-info btn-sm ml-2" id="applyFiltersBtn">
                                    <i class="fas fa-filter"></i> Apply Filters
                                </button>
                                <button type="button" class="btn btn-outline-success btn-sm ml-2" id="refreshBtn">
                                    <i class="fas fa-sync-alt"></i> Refresh
                                </button>
                            </div>
                        </div>

                        <!-- GRN List Table -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-sm nowrap w-100" id="dataTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th>GRN No</th>
                                        <th>Date</th>
                                        <th>Supplier</th>
                                        <th>Payment Status</th>
                                        <th>Total Paid (LKR)</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Data will be loaded via AJAX -->
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="4" class="text-right">Total:</th>
                                        <th class="text-right font-weight-bold text-success" id="totalPaidFooter">Rs. 0.00</th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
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
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap4.min.css">

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap4.min.js"></script>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="paymentModalLabel">
                    <i class="fas fa-credit-card mr-2"></i>GRN Payment
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Payment Summary -->
                <div class="card mb-3">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0"><i class="fas fa-chart-bar mr-2"></i>Payment Summary</h6>
                    </div>
                    <div class="card-body p-2">
                        <div class="row" id="paymentSummary">
                            <div class="col-md-3 text-center">
                                <div class="border rounded p-2 bg-light">
                                    <small class="text-muted d-block">GRN Total</small>
                                    <h4 class="font-weight-bold text-dark mb-0" id="summaryGrnTotal">Rs. 0.00</h4>
                                </div>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="border rounded p-2 bg-light">
                                    <small class="text-muted d-block">Paid Amount</small>
                                    <h4 class="font-weight-bold text-success mb-0" id="summaryPaidAmount">Rs. 0.00</h4>
                                </div>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="border rounded p-2 bg-light">
                                    <small class="text-muted d-block">Remaining Balance</small>
                                    <h4 class="font-weight-bold text-danger mb-0" id="summaryRemainingBalance">Rs. 0.00</h4>
                                </div>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="border rounded p-2 bg-light">
                                    <small class="text-muted d-block">Payment Count</small>
                                    <h4 class="font-weight-bold text-info mb-0" id="summaryPaymentCount">0</h4>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6 text-center">
                                <div class="border rounded p-2 bg-warning">
                                    <small class="text-muted d-block">Advance Payments</small>
                                    <h5 class="font-weight-bold mb-0" id="summaryAdvanceCount">0</h5>
                                    <small class="text-muted" id="summaryAdvanceTotal">Rs. 0.00</small>
                                </div>
                            </div>
                            <div class="col-md-6 text-center">
                                <div class="border rounded p-2 bg-light">
                                    <small class="text-muted d-block">Regular Payments</small>
                                    <h5 class="font-weight-bold mb-0" id="summaryRegularCount">0</h5>
                                    <small class="text-muted" id="summaryRegularTotal">Rs. 0.00</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Payment History -->
                <div class="card mb-3" id="paymentHistorySection" style="display: none;">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0"><i class="fas fa-history mr-2"></i>Payment History</h6>
                    </div>
                    <div class="card-body p-2">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered" id="paymentHistoryTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                        <th>Method</th>
                                        <th>Reference</th>
                                        <th>Paid By</th>
                                        <th>Remarks</th>
                                        <th class="text-center" style="width: 120px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="paymentHistoryBody">
                                    <!-- Payment history will be loaded here -->
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="d-flex justify-content-between align-items-center mt-2" id="paymentPagination" style="display: none;">
                            <div class="small text-muted" id="paymentPaginationInfo">
                                Showing 0 to 0 of 0 entries
                            </div>
                            <nav>
                                <ul class="pagination pagination-sm mb-0" id="paymentPaginationLinks">
                                    <!-- Pagination links will be generated here -->
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
                
                <!-- Payment Type Selection -->
                <div class="card mb-3">
                    <div class="card-header bg-light py-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0"><i class="fas fa-money-check-alt mr-2"></i></h6>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="paymentType" id="paymentTypeRegular" value="regular" checked>
                                <label class="form-check-label" for="paymentTypeRegular">Regular Payment</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="paymentType" id="paymentTypeAdvance" value="advance">
                                <label class="form-check-label" for="paymentTypeAdvance">Advance Payment</label>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-2">
                        <form id="paymentForm">
                            <input type="hidden" id="paymentGrnId" name="grn_master_id" value="">
                            <input type="hidden" id="paymentGrnNumber" name="grn_number" value="">
                            
                            <!-- Regular Payment Section -->
                            <div id="regularPaymentSection">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Payment Date <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control form-control-sm" id="payment_date" name="payment_date" value="<?php echo date('Y-m-d'); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Payment Method <span class="text-danger">*</span></label>
                                            <select class="form-control form-control-sm" id="payment_method" name="payment_method" required>
                                                <option value="">Select Payment Method</option>
                                                <option value="Cash" selected>Cash</option>
                                                <option value="Bank Transfer">Bank Transfer</option>
                                                <option value="Cheque">Cheque</option>
                                                <option value="Credit Card">Credit Card</option>
                                                <option value="Debit Card">Debit Card</option>
                                                <option value="Digital Wallet">Digital Wallet</option>
                                                <option value="Other">Other</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Payment Amount (LKR) <span class="text-danger">*</span></label>
                                            <div class="input-group input-group-sm">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Rs.</span>
                                                </div>
                                                <input type="number" class="form-control form-control-sm" id="payment_amount" name="payment_amount" 
                                                       step="0.01" min="0.01" placeholder="Enter amount" required value="">
                                            </div>
                                            <small class="form-text text-muted" id="maxPaymentHint">Maximum: Rs. 0.00</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Paid By</label>
                                            <input type="text" class="form-control form-control-sm" id="paid_by" name="paid_by" placeholder="Enter payer name" value="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Advance Payment Section -->
                            <div id="advancePaymentSection" style="display: none;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Advance Date <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control form-control-sm" id="advance_date" name="advance_date" value="<?php echo date('Y-m-d'); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Payment Method <span class="text-danger">*</span></label>
                                            <select class="form-control form-control-sm" id="advance_payment_method" name="payment_method" required>
                                                <option value="">Select Payment Method</option>
                                                <option value="Cash" selected>Cash</option>
                                                <option value="Bank Transfer">Bank Transfer</option>
                                                <option value="Cheque">Cheque</option>
                                                <option value="Credit Card">Credit Card</option>
                                                <option value="Debit Card">Debit Card</option>
                                                <option value="Digital Wallet">Digital Wallet</option>
                                                <option value="Other">Other</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Advance Amount (LKR) <span class="text-danger">*</span></label>
                                            <div class="input-group input-group-sm">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Rs.</span>
                                                </div>
                                                <input type="number" class="form-control form-control-sm" id="advance_amount" name="advance_amount" 
                                                       step="0.01" min="0.01" placeholder="Enter advance amount" required value="">
                                            </div>
                                            <small class="form-text text-muted" id="maxAdvanceHint">Maximum: Rs. 0.00</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Paid By</label>
                                            <input type="text" class="form-control form-control-sm" id="advance_paid_by" name="paid_by" placeholder="Enter payer name" value="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Common Fields for both payment types -->
                            <div id="paymentMethodFields">
                                <!-- Fields will be dynamically shown here based on selected payment method -->
                            </div>
                            
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Remarks</label>
                                <textarea class="form-control form-control-sm" id="remarks" name="remarks" rows="2" placeholder="Any additional remarks"></textarea>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                    <i class="fas fa-times"></i> Close
                </button>
                <button type="button" class="btn btn-primary btn-sm" id="savePaymentBtn">
                    <i class="fas fa-save"></i> Save Payment
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Payment Modal -->
<div class="modal fade" id="editPaymentModal" tabindex="-1" role="dialog" aria-labelledby="editPaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title" id="editPaymentModalLabel">
                    <i class="fas fa-edit mr-2"></i>Edit Payment
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editPaymentForm">
                    <input type="hidden" id="editPaymentId" name="payment_id" value="">
                    <input type="hidden" id="editGrnId" name="grn_master_id" value="">
                    
                    <!-- Payment Type Selection for Edit -->
                    <div class="card mb-3">
                        <div class="card-header bg-light py-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">Payment Type</h6>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="editPaymentType" id="editPaymentTypeRegular" value="regular" checked>
                                    <label class="form-check-label" for="editPaymentTypeRegular">Regular Payment</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="editPaymentType" id="editPaymentTypeAdvance" value="advance">
                                    <label class="form-check-label" for="editPaymentTypeAdvance">Advance Payment</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Regular Payment Fields for Edit -->
                    <div id="editRegularPaymentSection">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold">Payment Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control form-control-sm" id="edit_payment_date" name="payment_date" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold">Payment Method <span class="text-danger">*</span></label>
                                    <select class="form-control form-control-sm" id="edit_payment_method" name="payment_method" required>
                                        <option value="">Select Payment Method</option>
                                        <option value="Cash">Cash</option>
                                        <option value="Bank Transfer">Bank Transfer</option>
                                        <option value="Cheque">Cheque</option>
                                        <option value="Credit Card">Credit Card</option>
                                        <option value="Debit Card">Debit Card</option>
                                        <option value="Digital Wallet">Digital Wallet</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold">Payment Amount (LKR) <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Rs.</span>
                                        </div>
                                        <input type="number" class="form-control form-control-sm" id="edit_payment_amount" name="payment_amount" 
                                               step="0.01" min="0.01" placeholder="Enter amount" required>
                                    </div>
                                    <small class="form-text text-muted" id="editMaxPaymentHint">Maximum: Rs. 0.00</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold">Paid By</label>
                                    <input type="text" class="form-control form-control-sm" id="edit_paid_by" name="paid_by" placeholder="Enter payer name">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Advance Payment Fields for Edit -->
                    <div id="editAdvancePaymentSection" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold">Advance Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control form-control-sm" id="edit_advance_date" name="advance_date" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold">Payment Method <span class="text-danger">*</span></label>
                                    <select class="form-control form-control-sm" id="edit_advance_payment_method" name="payment_method" required>
                                        <option value="">Select Payment Method</option>
                                        <option value="Cash">Cash</option>
                                        <option value="Bank Transfer">Bank Transfer</option>
                                        <option value="Cheque">Cheque</option>
                                        <option value="Credit Card">Credit Card</option>
                                        <option value="Debit Card">Debit Card</option>
                                        <option value="Digital Wallet">Digital Wallet</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold">Advance Amount (LKR) <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Rs.</span>
                                        </div>
                                        <input type="number" class="form-control form-control-sm" id="edit_advance_amount" name="advance_amount" 
                                               step="0.01" min="0.01" placeholder="Enter advance amount" required>
                                    </div>
                                    <small class="form-text text-muted" id="editMaxAdvanceHint">Maximum: Rs. 0.00</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold">Paid By</label>
                                    <input type="text" class="form-control form-control-sm" id="edit_advance_paid_by" name="paid_by" placeholder="Enter payer name">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Dynamic Fields based on Payment Method -->
                    <div id="editPaymentMethodFields">
                        <!-- Fields will be dynamically shown here based on selected payment method -->
                    </div>
                    
                    <div class="form-group mb-2">
                        <label class="small font-weight-bold">Remarks</label>
                        <textarea class="form-control form-control-sm" id="edit_remarks" name="remarks" rows="2" placeholder="Any additional remarks"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button type="button" class="btn btn-primary btn-sm" id="updatePaymentBtn">
                    <i class="fas fa-save"></i> Update Payment
                </button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    var addcheck = <?php echo isset($addcheck) ? $addcheck : 0; ?>;
    var editcheck = <?php echo isset($editcheck) ? $editcheck : 0; ?>;
    var statuscheck = <?php echo isset($statuscheck) ? $statuscheck : 0; ?>;
    var deletecheck = <?php echo isset($deletecheck) ? $deletecheck : 0; ?>;
    
    // Date Range Filter Functionality
    function updateDateRange() {
        const dateRange = $('#dateRangeFilter').val();
        const today = new Date();
        const yesterday = new Date(today);
        yesterday.setDate(yesterday.getDate() - 1);
        
        if (dateRange === 'custom') {
            $('#startDateSection').show();
            $('#endDateSection').show();
            return;
        } else {
            $('#startDateSection').hide();
            $('#endDateSection').hide();
        }
        
        let startDate = '';
        let endDate = today.toISOString().split('T')[0];
        
        switch(dateRange) {
            case 'all':
                $('#startDate').val('');
                $('#endDate').val('');
                return;
                
            case 'today':
                startDate = endDate;
                break;
                
            case 'yesterday':
                startDate = yesterday.toISOString().split('T')[0];
                endDate = startDate;
                break;
                
            case 'this_week':
                // Get Monday of current week
                const day = today.getDay();
                const diff = today.getDate() - day + (day === 0 ? -6 : 1); // adjust when day is Sunday
                const monday = new Date(today.setDate(diff));
                startDate = monday.toISOString().split('T')[0];
                break;
                
            case 'last_week':
                const lastWeek = new Date(today);
                lastWeek.setDate(lastWeek.getDate() - 7);
                const lastDay = lastWeek.getDay();
                const lastDiff = lastWeek.getDate() - lastDay + (lastDay === 0 ? -6 : 1);
                const lastMonday = new Date(lastWeek.setDate(lastDiff));
                const lastSunday = new Date(lastMonday);
                lastSunday.setDate(lastMonday.getDate() + 6);
                
                startDate = lastMonday.toISOString().split('T')[0];
                endDate = lastSunday.toISOString().split('T')[0];
                break;
                
            case 'this_month':
                startDate = today.getFullYear() + '-' + String(today.getMonth() + 1).padStart(2, '0') + '-01';
                break;
                
            case 'last_month':
                const lastMonth = new Date(today.getFullYear(), today.getMonth() - 1, 1);
                const lastMonthEnd = new Date(today.getFullYear(), today.getMonth(), 0);
                startDate = lastMonth.toISOString().split('T')[0];
                endDate = lastMonthEnd.toISOString().split('T')[0];
                break;
                
            case 'this_year':
                startDate = today.getFullYear() + '-01-01';
                break;
                
            case 'last_year':
                startDate = (today.getFullYear() - 1) + '-01-01';
                endDate = (today.getFullYear() - 1) + '-12-31';
                break;
        }
        
        $('#startDate').val(startDate);
        $('#endDate').val(endDate);
    }
    
    var dataTable = $('#dataTable').DataTable({
        "destroy": true,
        "processing": true,
        "serverSide": true,
        "responsive": true,
        "paging": true,
        "pageLength": 15,
        "lengthMenu": [[15, 25, 50, 100, -1], [15, 25, 50, 100, "All"]],
        "ajax": {
            url: "<?php echo base_url(); ?>Grn/Getgrnlist",
            type: "POST",
            data: function(d) {
                const dateRange = $('#dateRangeFilter').val();
                
                return {
                    // DataTables built-in parameters
                    draw: d.draw,
                    start: d.start,
                    length: d.length,
                    order: d.order,
                    search: d.search,
                    columns: d.columns,
                    
                    // Our custom filters
                    global_search: $('#globalSearch').val() || '',
                    date_range: dateRange,
                    start_date: dateRange === 'all' ? '' : $('#startDate').val() || '',
                    end_date: dateRange === 'all' ? '' : $('#endDate').val() || '',
                    supplier_type: $('#supplierTypeFilter').val() || '',
                    payment_status: $('#paymentStatusFilter').val() || 'all',
                    userID: '<?php echo isset($_SESSION['userid']) ? $_SESSION['userid'] : ''; ?>'
                };
            },
            dataSrc: function(json) {
                // Check if response has error
                if (json.error) {
                    console.error('Server Error:', json.error);
                    return [];
                }
                return json.data;
            },
            error: function(xhr, status, error) {
                console.error('DataTables AJAX Error:', status, error);
                console.error('Response Text:', xhr.responseText);
                
                var table = $('#dataTable').DataTable();
                table.clear().draw();
                
                var errorRow = '<tr>' +
                    '<td colspan="6" class="text-center text-danger p-3">' +
                    '<i class="fas fa-exclamation-triangle fa-2x mb-2"></i><br>' +
                    '<strong>Error Loading Data</strong><br>' +
                    '<small class="text-muted">Please check console for details</small>' +
                    '</td>' +
                    '</tr>';
                
                $('#dataTable tbody').html(errorRow);
            }
        },
        "columns": [
            { 
                "data": "grn_number",
                "className": "font-weight-bold text-primary"
            },
            { 
                "data": "grn_date",
                "render": function(data, type, row) {
                    if (data) {
                        return new Date(data).toLocaleDateString('en-CA');
                    }
                    return '';
                }
            },
            { 
                "data": "supplier_name",
                "render": function(data, type, row) {
                    const supplierType = row.supplier_type === 'inside' ? 
                        '<span class="badge badge-info ml-1">Inside</span>' : 
                        '<span class="badge badge-warning ml-1">Outside</span>';
                    return (data || '') + supplierType;
                }
            },
            { 
                "data": "total_amount",
                "className": "text-center",
                "render": function(data, type, row) {
                    const totalAmount = parseFloat(row.total_amount) || 0;
                    const totalPaid = parseFloat(row.total_paid) || 0;
                    const balance = totalAmount - totalPaid;
                    
                    let statusBadge = '';
                    let statusText = '';
                    
                    if (totalPaid >= totalAmount) {
                        statusBadge = 'badge-success';
                        statusText = 'Fully Paid';
                    } else if (totalPaid > 0) {
                        statusBadge = 'badge-warning';
                        statusText = 'Partially Paid';
                    } else {
                        statusBadge = 'badge-secondary';
                        statusText = 'Unpaid';
                    }
                    
                    const progressPercent = totalAmount > 0 ? (totalPaid / totalAmount * 100) : 0;
                    
                    return `
                        <div class="d-flex flex-column align-items-center">
                            <span class="badge ${statusBadge}">${statusText}</span>
                            <div class="progress w-100 mt-1" style="height: 5px;">
                                <div class="progress-bar bg-success" role="progressbar" 
                                     style="width: ${progressPercent}%" 
                                     aria-valuenow="${progressPercent}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100"></div>
                            </div>
                            <small class="text-muted mt-1">${progressPercent.toFixed(1)}% Paid</small>
                        </div>
                    `;
                }
            },
            { 
                "data": "total_paid",
                "className": "text-right font-weight-bold",
                "render": function(data, type, row) {
                    const totalAmount = parseFloat(row.total_amount) || 0;
                    const totalPaid = parseFloat(data) || 0;
                    
                    return `
                        <div>
                            <span class="text-success">Rs. ${totalPaid.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</span>
                            <br>
                            <small class="text-muted">of Rs. ${totalAmount.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</small>
                        </div>
                    `;
                }
            },
            {
                "data": null,
                "className": "text-center",
                "orderable": false,
                "render": function(data, type, row) {
                    var buttons = '';
                    
                    // View button - always visible
                    buttons += '<a href="<?php echo base_url(); ?>Grn/Viewgrn/' + row.idtbl_grn_master + '" class="btn btn-info btn-sm mr-1" title="View GRN"><i class="fas fa-eye"></i></a>';
                    
                    // PDF button - always visible
                    buttons += '<a href="<?php echo base_url(); ?>Grn/GenerateGRNPdf/' + row.idtbl_grn_master + '" class="btn btn-danger btn-sm mr-1" title="Download PDF" target="_blank"><i class="fas fa-file-pdf"></i></a>';
                    
                    // Edit button - only for Not Invoiced GRNs (status 1) - FIXED LINK
                    if(editcheck == 1 && row.status == 1) {
                        buttons += '<a href="<?php echo base_url(); ?>Grn/Editgrn/' + row.idtbl_grn_master + '" class="btn btn-warning btn-sm mr-1 btn-edit-grn" data-id="' + row.idtbl_grn_master + '" title="Edit GRN"><i class="fas fa-edit"></i></a>';
                    } else {
                        buttons += '<button class="btn btn-warning btn-sm mr-1 d-none" disabled><i class="fas fa-edit"></i></button>';
                    }
                    
                    // Payment button - always visible
                    buttons += '<button class="btn btn-success btn-sm mr-1 btn-payment" data-id="' + row.idtbl_grn_master + '" data-number="' + (row.grn_number || '') + '" title="Make Payment"><i class="fas fa-credit-card"></i></button>';
                    
                    // Delete button - only for Not Invoiced GRNs (status 1)
                    if(deletecheck == 1 && row.status == 1) {
                        buttons += '<button class="btn btn-danger btn-sm btn-delete" data-id="' + row.idtbl_grn_master + '" title="Delete GRN"><i class="fas fa-trash"></i></button>';
                    } else {
                        buttons += '<button class="btn btn-danger btn-sm d-none" disabled><i class="fas fa-trash"></i></button>';
                    }
                    
                    return '<div class="btn-group btn-group-sm">' + buttons + '</div>';
                }
            }
        ],
        "order": [[1, "desc"]],
        "language": {
            "emptyTable": "No GRN records found",
            "info": "Showing _START_ to _END_ of _TOTAL_ GRNs",
            "infoEmpty": "Showing 0 to 0 of 0 GRNs",
            "infoFiltered": "(filtered from _MAX_ total GRNs)",
            "lengthMenu": "Show _MENU_ GRNs",
            "loadingRecords": "Loading...",
            "processing": "Processing...",
            "search": "Search:",
            "zeroRecords": "No matching GRNs found",
            "paginate": {
                "first": "First",
                "last": "Last",
                "next": "Next",
                "previous": "Previous"
            },
            "aria": {
                "sortAscending": ": activate to sort column ascending",
                "sortDescending": ": activate to sort column descending"
            }
        },
        "responsive": true,
        "drawCallback": function(settings) {
            updateFooterTotals();
            showFilterStatus();
        },
        "initComplete": function(settings, json) {
            // Initialize date range
            updateDateRange();
            
            // Apply initial filters
            dataTable.ajax.reload();
        }
    });
    // Function to fix the length menu display issue
    function fixLengthMenuDisplay() {
        setTimeout(function() {
            // Find the length menu select element
            var lengthMenu = $('.dataTables_length select');
            
            // Update the display text for each option
            lengthMenu.find('option').each(function() {
                var value = $(this).val();
                var text = $(this).text();
                
                if (text === '-1') {
                    $(this).text('All');
                } else if (text === '15' || text === '25' || text === '50' || text === '100') {
                    // Keep the number as is
                    $(this).text(text + ' GRNs');
                }
            });
            
            // Also update the selected option display
            var selectedValue = lengthMenu.val();
            if (selectedValue === '-1') {
                $('.dataTables_length label').contents().filter(function() {
                    return this.nodeType === 3;
                }).last().replaceWith(' All GRNs per page');
            }
        }, 100);
    }

    // Function to show current filter status
    function showFilterStatus() {
        var filterText = '';
        
        if ($('#globalSearch').val()) {
            filterText += 'Search: "' + $('#globalSearch').val() + '" | ';
        }
        if ($('#supplierTypeFilter').val()) {
            filterText += 'Supplier: ' + $('#supplierTypeFilter option:selected').text() + ' | ';
        }
        if ($('#paymentStatusFilter').val() !== 'all') {
            filterText += 'Payment: ' + $('#paymentStatusFilter option:selected').text() + ' | ';
        }
        
        // Date range filter text
        const dateRange = $('#dateRangeFilter').val();
        if (dateRange !== 'all') {
            if (dateRange === 'custom') {
                if ($('#startDate').val() || $('#endDate').val()) {
                    let dateText = 'Custom: ';
                    if ($('#startDate').val()) dateText += $('#startDate').val();
                    if ($('#startDate').val() && $('#endDate').val()) dateText += ' to ';
                    if ($('#endDate').val()) dateText += $('#endDate').val();
                    filterText += dateText;
                }
            } else {
                filterText += 'Date: ' + $('#dateRangeFilter option:selected').text();
            }
        }
        
        // Remove trailing separator
        filterText = filterText.replace(/\s*\|\s*$/, '');
        
        // Update filter status in table info
        var infoDiv = $('.dataTables_info');
        if (filterText) {
            if (!infoDiv.find('.filter-status').length) {
                infoDiv.append('<span class="filter-status small text-muted ml-2">(' + filterText + ')</span>');
            } else {
                infoDiv.find('.filter-status').text('(' + filterText + ')');
            }
        } else {
            infoDiv.find('.filter-status').remove();
        }
    }

    // Update footer totals
    function updateFooterTotals() {
        var totalPaid = 0;
        
        dataTable.rows({search: 'applied'}).every(function() {
            var data = this.data();
            totalPaid += parseFloat(data.total_paid) || 0;
        });
        
        $('#totalPaidFooter').text('Rs. ' + totalPaid.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    }

    // Apply filters function
    function applyFilters() {
        dataTable.ajax.reload();
        
        // Show success message
        Swal.fire({
            title: 'Filters Applied!',
            text: 'GRN list filtered successfully',
            icon: 'success',
            timer: 1500,
            showConfirmButton: false
        });
    }

    // Reset filters function
    function resetFilters() {
        $('#globalSearch').val('');
        $('#supplierTypeFilter').val('');
        $('#paymentStatusFilter').val('all');
        $('#dateRangeFilter').val('all');
        $('#startDate').val('');
        $('#endDate').val('');
        $('#startDateSection').hide();
        $('#endDateSection').hide();
        
        updateDateRange();
        dataTable.ajax.reload();
        
        Swal.fire({
            title: 'Filters Reset!',
            text: 'Showing all GRN records',
            icon: 'success',
            timer: 1500,
            showConfirmButton: false
        });
    }

    // Refresh table function
    function refreshTable() {
        dataTable.ajax.reload();
        fixLengthMenuDisplay();
        Swal.fire({
            title: 'Refreshed!',
            text: 'GRN list updated',
            icon: 'success',
            timer: 1000,
            showConfirmButton: false
        });
    }

    // Delete GRN function
    function deleteGRN(id) {
        Swal.fire({
            title: 'Delete GRN?',
            html: `
                <div class="text-left">
                    <p><strong>This action will:</strong></p>
                    <ul>
                        <li>Mark the GRN as deleted</li>
                        <li>This action cannot be undone!</li>
                    </ul>
                    <p class="text-danger"><strong>Please confirm before proceeding.</strong></p>
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?php echo base_url(); ?>Grn/Deletegrn',
                    type: 'POST',
                    data: {
                        grn_id: id
                    },
                    dataType: 'json',
                    success: function(response) {
                        if(response.success) {
                            Swal.fire({
                                title: 'Deleted!',
                                html: `
                                    <div class="text-left">
                                        <p><strong>GRN has been deleted successfully!</strong></p>
                                        <p><strong>GRN Number:</strong> ${response.grn_number}</p>
                                    </div>
                                `,
                                icon: 'success',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                dataTable.ajax.reload(); // Refresh Payment Summary
                            });
                        } else {
                            Swal.fire({
                                title: 'Error!',
                                text: response.message,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Failed to delete GRN',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    }

    // PAYMENT FUNCTIONS WITH ADVANCE PAYMENT
    
    // Toggle payment type in modal
    function togglePaymentType() {
        const paymentType = $('input[name="paymentType"]:checked').val();
        
        if (paymentType === 'advance') {
            $('#regularPaymentSection').hide();
            $('#advancePaymentSection').show();
            // Update payment method fields for advance
            const advanceMethod = $('#advance_payment_method').val();
            updatePaymentMethodFields(advanceMethod, 'advance');
        } else {
            $('#regularPaymentSection').show();
            $('#advancePaymentSection').hide();
            // Update payment method fields for regular
            const regularMethod = $('#payment_method').val();
            updatePaymentMethodFields(regularMethod, 'regular');
        }
    }
    
    // Toggle edit payment type
    function toggleEditPaymentType() {
        const paymentType = $('input[name="editPaymentType"]:checked').val();
        
        if (paymentType === 'advance') {
            $('#editRegularPaymentSection').hide();
            $('#editAdvancePaymentSection').show();
            // Update payment method fields for advance
            const advanceMethod = $('#edit_advance_payment_method').val();
            updateEditPaymentMethodFields(advanceMethod, 'advance');
        } else {
            $('#editRegularPaymentSection').show();
            $('#editAdvancePaymentSection').hide();
            // Update payment method fields for regular
            const regularMethod = $('#edit_payment_method').val();
            updateEditPaymentMethodFields(regularMethod, 'regular');
        }
    }
    
  // In your JavaScript file, update the updatePaymentMethodFields function:

function updatePaymentMethodFields(method, type = 'regular') {
    const fieldsDiv = $('#paymentMethodFields');
    fieldsDiv.empty();
    
    let fields = '';
    
    switch(method) {
        case 'Bank Transfer':
            fields = `
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Bank Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="bank_name" placeholder="Enter bank name" value="">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Account No <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="account_no" placeholder="Enter account number" value="">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Reference No <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="reference_no" placeholder="Enter reference number" value="">
                        </div>
                    </div>
                </div>
            `;
            break;
            
        case 'Cheque':
            fields = `
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Cheque No <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="cheque_no" placeholder="Enter cheque number" value="">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Bank Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="cheque_bank_name" placeholder="Enter bank name" value="">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Cheque Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control form-control-sm" name="cheque_date" value="">
                        </div>
                    </div>
                </div>
            `;
            break;
            
        case 'Credit Card':
        case 'Debit Card':
            fields = `
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Card Holder Name</label>
                            <input type="text" class="form-control form-control-sm" name="card_holder_name" placeholder="Enter card holder name">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Reference No <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="card_reference_no" placeholder="Enter transaction reference">
                        </div>
                    </div>
                </div>
            `;
            break;
            
        case 'Digital Wallet':
            fields = `
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Wallet Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="wallet_name" placeholder="e.g., PayPal, Google Pay" value="">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Reference ID <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="wallet_reference_no" placeholder="Enter transaction ID" value="">
                        </div>
                    </div>
                </div>
            `;
            break;
            
        case 'Cash':
        case 'Other':
            fields = '<div class="alert alert-info p-2 small mb-0">No additional information required for this payment method.</div>';
            break;
    }
    
    fieldsDiv.html(fields);
}

// Update the payment summary display:
function updatePaymentSummary(response) {
    const summary = response.payment_summary;
    
    $('#summaryGrnTotal').text('Rs. ' + parseFloat(summary.total_amount || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    $('#summaryPaidAmount').text('Rs. ' + parseFloat(summary.total_paid || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    $('#summaryRemainingBalance').text('Rs. ' + parseFloat(summary.remaining_balance || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    $('#summaryPaymentCount').text(summary.payment_count || 0);
    
    // Update advance payment summary
    $('#summaryAdvanceCount').text(summary.advance_payment_count || 0);
    $('#summaryAdvanceTotal').text('Rs. ' + parseFloat(summary.total_advance_paid || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    
    // Calculate regular payments
    const regularPaymentCount = (summary.payment_count || 0) - (summary.advance_payment_count || 0);
    const regularPaymentTotal = (summary.total_paid || 0) - (summary.total_advance_paid || 0);
    $('#summaryRegularCount').text(regularPaymentCount);
    $('#summaryRegularTotal').text('Rs. ' + parseFloat(regularPaymentTotal).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
}
    // Update edit payment method fields
    function updateEditPaymentMethodFields(method, type = 'regular') {
        const fieldsDiv = $('#editPaymentMethodFields');
        fieldsDiv.empty();
        
        // Get current payment data
        const currentPaymentData = window.currentPaymentData || {};
        
        let fields = '';
        
        switch(method) {
            case 'Bank Transfer':
                fields = `
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Bank Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="bank_name" 
                                       placeholder="Enter bank name" value="${currentPaymentData.bank_name || ''}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Account No <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="account_no" 
                                       placeholder="Enter account number" value="${currentPaymentData.account_no || ''}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Reference No <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="reference_no" 
                                       placeholder="Enter reference number" value="${currentPaymentData.reference_no || ''}">
                            </div>
                        </div>
                    </div>
                `;
                break;
                
            case 'Cheque':
                fields = `
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Cheque No <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="cheque_no" 
                                       placeholder="Enter cheque number" value="${currentPaymentData.cheque_no || ''}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Bank Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="cheque_bank_name" 
                                       placeholder="Enter bank name" value="${currentPaymentData.bank_name || ''}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Cheque Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control form-control-sm" name="cheque_date" 
                                       value="${currentPaymentData.cheque_date || ''}">
                            </div>
                        </div>
                    </div>
                `;
                break;
                
            case 'Credit Card':
            case 'Debit Card':
                fields = `
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Card Holder Name</label>
                                <input type="text" class="form-control form-control-sm" name="card_holder_name" 
                                       placeholder="Enter card holder name" value="${currentPaymentData.card_holder || ''}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Reference No <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="card_reference_no" 
                                       placeholder="Enter reference number" value="${currentPaymentData.reference_no || ''}">
                            </div>
                        </div>
                    </div>
                `;
                break;
                
            case 'Digital Wallet':
                fields = `
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Wallet Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="wallet_name" 
                                       placeholder="e.g., PayPal, Google Pay" value="${currentPaymentData.wallet_name || ''}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Reference ID <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="wallet_reference_no" 
                                       placeholder="Enter transaction ID" value="${currentPaymentData.reference_no || ''}">
                            </div>
                        </div>
                    </div>
                `;
                break;
                
            case 'Cash':
            case 'Other':
                // No additional fields needed
                fields = '<div class="alert alert-info p-2 small mb-0">No additional information required for this payment method.</div>';
                break;
        }
        
        fieldsDiv.html(fields);
    }
    
    // Load paginated payment history
    function loadPaymentHistory(grnId, page = 1) {
        $.ajax({
            url: '<?php echo base_url(); ?>Grn/GetPaginatedPaymentHistory',
            type: 'GET',
            data: {
                grn_id: grnId,
                page: page,
                per_page: 5
            },
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    renderPaymentHistory(response.data, response.pagination, page);
                }
            },
            error: function() {
                console.error('Failed to load payment history');
            }
        });
    }

    function renderPaymentHistory(data, pagination, currentPage) {
        const tbody = $('#paymentHistoryBody');
        tbody.empty();
        
        if (data.length > 0) {
            data.forEach(function(payment) {
                let reference = '';
                let referenceTooltip = '';
                let paymentTypeBadge = '';
                let paymentAmount = '';
                
                // Determine payment type and amount
                if (payment.payment_type === 'advance') {
                    paymentTypeBadge = 'badge-warning';
                    paymentAmount = parseFloat(payment.advance_amount || 0);
                } else {
                    paymentTypeBadge = payment.payment_type === 'partial' ? 'badge-info' : 'badge-primary';
                    paymentAmount = parseFloat(payment.payment_amount || 0);
                }
                
                switch(payment.payment_method) {
                    case 'Bank Transfer':
                        reference = payment.reference_no || '';
                        referenceTooltip = `Bank: ${payment.bank_name || ''} | Account: ${payment.account_no || ''}`;
                        break;
                    case 'Cheque':
                        reference = payment.cheque_no || '';
                        referenceTooltip = `Bank: ${payment.bank_name || ''} | Date: ${payment.cheque_date || ''}`;
                        break;
                    case 'Credit Card':
                    case 'Debit Card':
                        reference = payment.reference_no || '';
                        referenceTooltip = `Card Holder: ${payment.card_holder || ''}`;
                        break;
                    case 'Digital Wallet':
                        reference = payment.reference_no || '';
                        referenceTooltip = `Wallet: ${payment.wallet_name || ''}`;
                        break;
                    default:
                        reference = '-';
                        referenceTooltip = '';
                }
                
                const row = `
                    <tr data-payment-id="${payment.idtbl_grn_payment}">
                        <td>${payment.payment_type === 'advance' ? (payment.advance_date || '') : (payment.payment_date || '')}</td>
                        <td>
                            <span class="badge ${paymentTypeBadge}" title="${payment.payment_type || ''} Payment">
                                ${payment.payment_type === 'advance' ? 'Advance' : payment.payment_type}
                            </span>
                        </td>
                        <td class="text-right font-weight-bold">
                            <span class="badge badge-light">Rs. ${paymentAmount.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</span>
                        </td>
                        <td>
                            <span class="badge badge-secondary" title="${payment.payment_method || ''}">
                                ${payment.payment_method || ''}
                            </span>
                        </td>
                        <td title="${referenceTooltip}">
                            ${reference || '-'}
                            ${referenceTooltip ? '<br><small class="text-muted">' + referenceTooltip + '</small>' : ''}
                        </td>
                        <td>${payment.paid_by || '-'}</td>
                        <td>${payment.remarks || '-'}</td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-info btn-sm btn-view-payment" data-payment-id="${payment.idtbl_grn_payment}" title="View Full Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-warning btn-sm btn-edit-payment" data-payment-id="${payment.idtbl_grn_payment}" title="Edit Payment">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-danger btn-sm btn-delete-payment" data-payment-id="${payment.idtbl_grn_payment}" title="Delete Payment">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
                tbody.append(row);
            });
            
            renderPaymentPagination(pagination, currentPage);
            $('#paymentPagination').show();
            $('#paymentHistorySection').show();
        } else {
            const row = `
                <tr>
                    <td colspan="8" class="text-center text-muted py-3">
                        <i class="fas fa-info-circle mr-2"></i>No payment history found
                    </td>
                </tr>
            `;
            tbody.append(row);
            $('#paymentPagination').hide();
            $('#paymentHistorySection').show();
        }
    }

    function renderPaymentPagination(pagination, currentPage) {
        const infoDiv = $('#paymentPaginationInfo');
        const linksDiv = $('#paymentPaginationLinks');
        
        // Update info text
        const start = ((currentPage - 1) * pagination.per_page) + 1;
        const end = Math.min(start + pagination.per_page - 1, pagination.total_records);
        infoDiv.text(`Showing ${start} to ${end} of ${pagination.total_records} entries`);
        
        // Generate pagination links
        linksDiv.empty();
        
        // Previous button
        const prevDisabled = currentPage <= 1 ? 'disabled' : '';
        linksDiv.append(`
            <li class="page-item ${prevDisabled}">
                <a class="page-link" href="#" data-page="${currentPage - 1}" title="Previous">
                    <span>&laquo;</span>
                </a>
            </li>
        `);
        
        // Page numbers
        const maxVisiblePages = 5;
        let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
        let endPage = Math.min(pagination.total_pages, startPage + maxVisiblePages - 1);
        
        if (endPage - startPage + 1 < maxVisiblePages) {
            startPage = Math.max(1, endPage - maxVisiblePages + 1);
        }
        
        for (let i = startPage; i <= endPage; i++) {
            const active = i == currentPage ? 'active' : '';
            linksDiv.append(`
                <li class="page-item ${active}">
                    <a class="page-link" href="#" data-page="${i}">${i}</a>
                </li>
            `);
        }
        
        // Next button
        const nextDisabled = currentPage >= pagination.total_pages ? 'disabled' : '';
        linksDiv.append(`
            <li class="page-item ${nextDisabled}">
                <a class="page-link" href="#" data-page="${currentPage + 1}" title="Next">
                    <span>&raquo;</span>
                </a>
            </li>
        `);
    }

    // Enhanced view payment details function with advance payment
    function viewPaymentDetails(paymentId) {
        $.ajax({
            url: '<?php echo base_url(); ?>Grn/EditPayment',
            type: 'POST',
            data: { payment_id: paymentId },
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    const payment = response.payment;
                    
                    // Build detailed information based on payment method and type
                    let detailsHtml = '';
                    
                    // Common details
                    detailsHtml += `
                        <div class="text-left">
                            <div class="alert ${payment.payment_type === 'advance' ? 'alert-warning' : 'alert-primary'} small mb-3">
                                <i class="fas ${payment.payment_type === 'advance' ? 'fa-money-bill-wave' : 'fa-info-circle'} mr-2"></i>
                                <strong>Payment ID:</strong> ${payment.idtbl_grn_payment} | 
                                <strong>GRN ID:</strong> ${payment.grn_master_id} |
                                <strong>Type:</strong> ${payment.payment_type === 'advance' ? 'Advance Payment' : payment.payment_type + ' Payment'}
                            </div>
                            
                            <table class="table table-sm table-bordered">
                    `;
                    
                    // Add payment type specific fields
                    if (payment.payment_type === 'advance') {
                        detailsHtml += `
                            <tr>
                                <th width="40%">Advance Date:</th>
                                <td>${payment.advance_date || ''}</td>
                            </tr>
                            <tr>
                                <th>Advance Amount:</th>
                                <td class="font-weight-bold text-warning">
                                    Rs. ${parseFloat(payment.advance_amount || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}
                                </td>
                            </tr>
                        `;
                    } else {
                        detailsHtml += `
                            <tr>
                                <th width="40%">Payment Date:</th>
                                <td>${payment.payment_date || ''}</td>
                            </tr>
                            <tr>
                                <th>Payment Amount:</th>
                                <td class="font-weight-bold text-success">
                                    Rs. ${parseFloat(payment.payment_amount || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}
                                </td>
                            </tr>
                        `;
                    }
                    
                    // Continue with common fields
                    detailsHtml += `
                                <tr>
                                    <th>Payment Method:</th>
                                    <td><span class="badge badge-info">${payment.payment_method || ''}</span></td>
                                </tr>
                                <tr>
                                    <th>Paid By:</th>
                                    <td>${payment.paid_by || '-'}</td>
                                </tr>
                                <tr>
                                    <th>Remarks:</th>
                                    <td>${payment.remarks || '-'}</td>
                                </tr>
                                <tr>
                                    <th>Created Date:</th>
                                    <td>${payment.insertdatetime || ''}</td>
                                </tr>
                                <tr>
                                    <th>Last Updated:</th>
                                    <td>${payment.updatedatetime || '-'}</td>
                                </tr>
                    `;
                    
                    // Method-specific details
                    switch(payment.payment_method) {
                        case 'Bank Transfer':
                            detailsHtml += `
                                <tr class="table-info">
                                    <th colspan="2" class="text-center">Bank Transfer Details</th>
                                </tr>
                                <tr>
                                    <th>Bank Name:</th>
                                    <td class="font-weight-bold">${payment.bank_name || '-'}</td>
                                </tr>
                                <tr>
                                    <th>Account Number:</th>
                                    <td class="font-weight-bold text-primary">${payment.account_no || '-'}</td>
                                </tr>
                                <tr>
                                    <th>Reference Number:</th>
                                    <td class="font-weight-bold">${payment.reference_no || '-'}</td>
                                </tr>
                            `;
                            break;
                            
                        case 'Cheque':
                            detailsHtml += `
                                <tr class="table-info">
                                    <th colspan="2" class="text-center">Cheque Details</th>
                                </tr>
                                <tr>
                                    <th>Cheque Number:</th>
                                    <td class="font-weight-bold">${payment.cheque_no || '-'}</td>
                                </tr>
                                <tr>
                                    <th>Bank Name:</th>
                                    <td>${payment.bank_name || '-'}</td>
                                </tr>
                                <tr>
                                    <th>Cheque Date:</th>
                                    <td>${payment.cheque_date || '-'}</td>
                                </tr>
                            `;
                            break;
                            
                        case 'Credit Card':
                        case 'Debit Card':
                            detailsHtml += `
                                <tr class="table-info">
                                    <th colspan="2" class="text-center">Card Details</th>
                                </tr>
                                <tr>
                                    <th>Card Holder:</th>
                                    <td>${payment.card_holder || '-'}</td>
                                </tr>
                                <tr>
                                    <th>Reference Number:</th>
                                    <td class="font-weight-bold">${payment.reference_no || '-'}</td>
                                </tr>
                            `;
                            break;
                            
                        case 'Digital Wallet':
                            detailsHtml += `
                                <tr class="table-info">
                                    <th colspan="2" class="text-center">Digital Wallet Details</th>
                                </tr>
                                <tr>
                                    <th>Wallet Name:</th>
                                    <td>${payment.wallet_name || '-'}</td>
                                </tr>
                                <tr>
                                    <th>Reference Number:</th>
                                    <td class="font-weight-bold">${payment.reference_no || '-'}</td>
                                </tr>
                            `;
                            break;
                            
                        case 'Cash':
                            detailsHtml += `
                                <tr class="table-info">
                                    <th colspan="2" class="text-center">Cash Payment Details</th>
                                </tr>
                                <tr>
                                    <th>Payment Type:</th>
                                    <td>Cash Payment</td>
                                </tr>
                            `;
                            break;
                    }
                    
                    detailsHtml += `</table></div>`;
                    
                    Swal.fire({
                        title: `${payment.payment_type === 'advance' ? 'Advance' : payment.payment_type} Payment Details`,
                        html: detailsHtml,
                        icon: 'info',
                        confirmButtonText: 'Close',
                        width: 700,
                        showCloseButton: true,
                        customClass: {
                            container: 'payment-details-modal'
                        }
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: response.message,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error!',
                    text: 'Failed to load payment details',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        });
    }

    function showPaymentModal(grnId, grnNumber) {
        // Reset form with empty values
        $('#paymentForm')[0].reset();
        $('#paymentGrnId').val(grnId || '');
        $('#paymentGrnNumber').val(grnNumber || '');
        $('#payment_date').val('<?php echo date('Y-m-d'); ?>');
        $('#advance_date').val('<?php echo date('Y-m-d'); ?>');
        $('#payment_method').val('Cash');
        $('#advance_payment_method').val('Cash');
        $('#payment_amount').val('');
        $('#advance_amount').val('');
        $('#paid_by').val('');
        $('#advance_paid_by').val('');
        $('#remarks').val('');
        
        // Set to regular payment by default
        $('input[name="paymentType"][value="regular"]').prop('checked', true);
        togglePaymentType();
        
        // Show loading
        $('#paymentModalLabel').html('<i class="fas fa-spinner fa-spin mr-2"></i>Loading Payment Details...');
        $('#paymentModal').modal('show');
        
        // Load payment summary
        $.ajax({
            url: '<?php echo base_url(); ?>Grn/GetGRNPaymentDetails',
            type: 'GET',
            data: { grn_id: grnId },
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    updatePaymentSummary(response);
                    // Load paginated payment history
                    loadPaymentHistory(grnId);
                    $('#paymentModalLabel').html('<i class="fas fa-credit-card mr-2"></i>GRN Payment - ' + (grnNumber || ''));
                    
                    // Set maximum payment amounts
                    const maxAmount = response.payment_summary.remaining_balance || 0;
                    $('#payment_amount').attr('max', maxAmount);
                    $('#advance_amount').attr('max', maxAmount);
                    $('#maxPaymentHint').text('Maximum: Rs. ' + parseFloat(maxAmount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                    $('#maxAdvanceHint').text('Maximum: Rs. ' + parseFloat(maxAmount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                    
                    // Show payment method fields
                    updatePaymentMethodFields('Cash', 'regular');
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: response.message || 'Failed to load payment details',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $('#paymentModal').modal('hide');
                    });
                }
            },
            error: function() {
                Swal.fire({
                    title: 'Error!',
                    text: 'Failed to load payment details',
                    icon: 'error',
                    confirmButtonText: 'OK'
                }).then(() => {
                    $('#paymentModal').modal('hide');
                });
            }
        });
    }


   // Updated savePayment function with debugging
function savePayment() {
    console.log('savePayment function called'); // Debug line
    
    const paymentType = $('input[name="paymentType"]:checked').val();
    console.log('Payment Type:', paymentType); // Debug line
    
    const formData = new FormData($('#paymentForm')[0]);
    
    // Debug: Show form data
    for (let pair of formData.entries()) {
        console.log(pair[0] + ': ' + pair[1]);
    }
    
    // Add payment type to form data
    formData.append('payment_type', paymentType);
    console.log('Added payment_type to formData:', paymentType); // Debug line
    
    let amount = 0;
    let amountField = null;
    let maxAmount = 0;
    
    if (paymentType === 'advance') {
        amount = parseFloat($('#advance_amount').val()) || 0;
        amountField = $('#advance_amount');
        maxAmount = parseFloat(amountField.attr('max')) || 0;
        console.log('Advance Amount:', amount, 'Max Amount:', maxAmount); // Debug line
    } else {
        amount = parseFloat($('#payment_amount').val()) || 0;
        amountField = $('#payment_amount');
        maxAmount = parseFloat(amountField.attr('max')) || 0;
        console.log('Regular Amount:', amount, 'Max Amount:', maxAmount); // Debug line
    }
    
    // Validate payment amount
    if (amount <= 0) {
        console.log('Validation failed: Amount is <= 0'); // Debug line
        Swal.fire({
            title: 'Invalid Amount!',
            text: 'Please enter a valid payment amount',
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        if (amountField) amountField.focus();
        return;
    }
    
    if (amount > maxAmount) {
        console.log('Validation failed: Amount exceeds max'); // Debug line
        Swal.fire({
            title: 'Overpayment!',
            text: 'Payment amount exceeds remaining balance. Maximum allowed: Rs. ' + maxAmount.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}),
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        if (amountField) amountField.focus();
        return;
    }
    
    // Validate payment method specific fields
    const paymentMethod = paymentType === 'advance' ? $('#advance_payment_method').val() : $('#payment_method').val();
    console.log('Payment Method:', paymentMethod); // Debug line
    
    let valid = true;
    let errorMessage = '';
    
    switch(paymentMethod) {
        case 'Bank Transfer':
            if (!$('input[name="bank_name"]').val() || !$('input[name="account_no"]').val() || !$('input[name="reference_no"]').val()) {
                valid = false;
                errorMessage = 'Please fill all required fields for Bank Transfer';
            }
            break;
        case 'Cheque':
            if (!$('input[name="cheque_no"]').val() || !$('input[name="cheque_bank_name"]').val() || !$('input[name="cheque_date"]').val()) {
                valid = false;
                errorMessage = 'Please fill all required fields for Cheque';
            }
            break;
        case 'Credit Card':
        case 'Debit Card':
            if (!$('input[name="card_reference_no"]').val()) {
                valid = false;
                errorMessage = 'Please fill all required fields for ' + paymentMethod;
            }
            break;
        case 'Digital Wallet':
            if (!$('input[name="wallet_name"]').val() || !$('input[name="wallet_reference_no"]').val()) {
                valid = false;
                errorMessage = 'Please fill all required fields for Digital Wallet';
            }
            break;
        default:
            // Cash and Other don't need validation
            console.log('No validation needed for method:', paymentMethod); // Debug line
    }
    
    if (!valid) {
        console.log('Validation failed:', errorMessage); // Debug line
        Swal.fire({
            title: 'Validation Error!',
            text: errorMessage,
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    // Disable save button
    $('#savePaymentBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
    console.log('Making AJAX request...'); // Debug line
    
    // Use the correct URL based on payment type
    const ajaxUrl = '<?php echo base_url(); ?>Grn/SavePayment';
    console.log('AJAX URL:', ajaxUrl); // Debug line
    
    $.ajax({
        url: ajaxUrl,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
            console.log('AJAX Success Response:', response); // Debug line
            
            if(response.success) {
                const paymentTypeText = response.payment_type === 'advance' ? 'Advance' : response.payment_type;
                console.log('Payment saved successfully:', paymentTypeText); // Debug line
                
                Swal.fire({
                    title: 'Success!',
                    html: `
                        <div class="text-left">
                            <p><strong>${paymentTypeText} payment saved successfully!</strong></p>
                            <p><strong>Amount:</strong> Rs. ${parseFloat(response.payment_type === 'advance' ? response.advance_amount : response.payment_amount || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</p>
                            <p><strong>Total Paid:</strong> Rs. ${parseFloat(response.new_total_paid || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</p>
                            <p><strong>Remaining Balance:</strong> Rs. ${parseFloat(response.new_remaining_balance || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</p>
                        </div>
                    `,
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(() => {
                    $('#paymentModal').modal('hide');
                    dataTable.ajax.reload(); // Refresh Payment Summary
                });
            } else {
                console.log('Server returned error:', response.message); // Debug line
                Swal.fire({
                    title: 'Error!',
                    text: response.message,
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
            $('#savePaymentBtn').prop('disabled', false).html('<i class="fas fa-save"></i> Save Payment');
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', status, error); // Debug line
            console.error('Response Text:', xhr.responseText); // Debug line
            
            Swal.fire({
                title: 'Error!',
                html: `
                    <div class="text-left">
                        <p><strong>Failed to save payment!</strong></p>
                        <p>Status: ${status}</p>
                        <p>Error: ${error}</p>
                        <p>Please check console for details.</p>
                    </div>
                `,
                icon: 'error',
                confirmButtonText: 'OK'
            });
            $('#savePaymentBtn').prop('disabled', false).html('<i class="fas fa-save"></i> Save Payment');
        }
    });
}

    // Edit payment with advance support
    function editPayment(paymentId) {
        $.ajax({
            url: '<?php echo base_url(); ?>Grn/EditPayment',
            type: 'POST',
            data: { payment_id: paymentId },
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    const payment = response.payment;
                    
                    // Store payment data globally for form population
                    window.currentPaymentData = {
                        bank_name: payment.bank_name || '',
                        account_no: payment.account_no || '',
                        reference_no: payment.reference_no || '',
                        cheque_no: payment.cheque_no || '',
                        card_holder: payment.card_holder || '',
                        wallet_name: payment.wallet_name || '',
                        cheque_date: payment.cheque_date || ''
                    };
                    
                    // Set payment type
                    if (payment.payment_type === 'advance') {
                        $('input[name="editPaymentType"][value="advance"]').prop('checked', true);
                        toggleEditPaymentType();
                        
                        // Populate advance fields
                        $('#edit_advance_date').val(payment.advance_date);
                        $('#edit_advance_payment_method').val(payment.payment_method);
                        $('#edit_advance_amount').val(payment.advance_amount);
                        $('#edit_advance_paid_by').val(payment.paid_by);
                    } else {
                        $('input[name="editPaymentType"][value="regular"]').prop('checked', true);
                        toggleEditPaymentType();
                        
                        // Populate regular fields
                        $('#edit_payment_date').val(payment.payment_date);
                        $('#edit_payment_method').val(payment.payment_method);
                        $('#edit_payment_amount').val(payment.payment_amount);
                        $('#edit_paid_by').val(payment.paid_by);
                    }
                    
                    // Common fields
                    $('#editPaymentId').val(payment.idtbl_grn_payment);
                    $('#editGrnId').val(payment.grn_master_id);
                    $('#edit_remarks').val(payment.remarks);
                    
                    // Load max payment amount
                    const grnId = $('#paymentGrnId').val();
                    $.ajax({
                        url: '<?php echo base_url(); ?>Grn/GetGRNPaymentDetails',
                        type: 'GET',
                        data: { grn_id: grnId },
                        dataType: 'json',
                        success: function(grnResponse) {
                            if(grnResponse.success) {
                                const paymentAmount = payment.payment_type === 'advance' ? parseFloat(payment.advance_amount || 0) : parseFloat(payment.payment_amount || 0);
                                const maxAmount = grnResponse.payment_summary.remaining_balance + paymentAmount;
                                
                                if (payment.payment_type === 'advance') {
                                    $('#edit_advance_amount').attr('max', maxAmount);
                                    $('#editMaxAdvanceHint').text('Maximum: Rs. ' + parseFloat(maxAmount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                                } else {
                                    $('#edit_payment_amount').attr('max', maxAmount);
                                    $('#editMaxPaymentHint').text('Maximum: Rs. ' + parseFloat(maxAmount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                                }
                            }
                        }
                    });
                    
                    // Show edit modal
                    $('#editPaymentModal').modal('show');
                    
                    // Update payment method fields
                    const paymentMethod = payment.payment_method || 'Cash';
                    if (payment.payment_type === 'advance') {
                        updateEditPaymentMethodFields(paymentMethod, 'advance');
                    } else {
                        updateEditPaymentMethodFields(paymentMethod, 'regular');
                    }
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: response.message,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error!',
                    text: 'Failed to load payment details: ' + error,
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        });
    }

    // Update payment with advance support
    function updatePayment() {
        const paymentType = $('input[name="editPaymentType"]:checked').val();
        const formData = new FormData($('#editPaymentForm')[0]);
        
        // Add payment type to form data
        formData.append('payment_type', paymentType);
        
        let amount = 0;
        let amountField = '';
        let maxAmount = 0;
        
        if (paymentType === 'advance') {
            amount = parseFloat($('#edit_advance_amount').val()) || 0;
            amountField = $('#edit_advance_amount');
            maxAmount = parseFloat(amountField.attr('max')) || 0;
        } else {
            amount = parseFloat($('#edit_payment_amount').val()) || 0;
            amountField = $('#edit_payment_amount');
            maxAmount = parseFloat(amountField.attr('max')) || 0;
        }
        
        // Validate payment amount
        if (amount <= 0) {
            Swal.fire({
                title: 'Invalid Amount!',
                text: 'Please enter a valid payment amount',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            amountField.focus();
            return;
        }
        
        if (amount > maxAmount) {
            Swal.fire({
                title: 'Overpayment!',
                text: 'Payment amount exceeds remaining balance. Maximum allowed: Rs. ' + maxAmount.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}),
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            amountField.focus();
            return;
        }
        
        // Validate required fields based on payment method
        const paymentMethod = paymentType === 'advance' ? $('#edit_advance_payment_method').val() : $('#edit_payment_method').val();
        let valid = true;
        let errorMessage = '';
        
        switch(paymentMethod) {
            case 'Bank Transfer':
                if (!$('input[name="bank_name"]').val() || !$('input[name="account_no"]').val() || !$('input[name="reference_no"]').val()) {
                    valid = false;
                    errorMessage = 'Please fill all required fields for Bank Transfer';
                }
                break;
            case 'Cheque':
                if (!$('input[name="cheque_no"]').val() || !$('input[name="cheque_bank_name"]').val() || !$('input[name="cheque_date"]').val()) {
                    valid = false;
                    errorMessage = 'Please fill all required fields for Cheque';
                }
                break;
            case 'Credit Card':
            case 'Debit Card':
                if (!$('input[name="card_reference_no"]').val()) {
                    valid = false;
                    errorMessage = 'Please fill all required fields for ' + paymentMethod;
                }
                break;
            case 'Digital Wallet':
                if (!$('input[name="wallet_name"]').val() || !$('input[name="wallet_reference_no"]').val()) {
                    valid = false;
                    errorMessage = 'Please fill all required fields for Digital Wallet';
                }
                break;
        }
        
        if (!valid) {
            Swal.fire({
                title: 'Validation Error!',
                text: errorMessage,
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            return;
        }
        
        // Disable update button
        $('#updatePaymentBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');
        
        $.ajax({
            url: '<?php echo base_url(); ?>Grn/UpdatePayment',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: response.message,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $('#editPaymentModal').modal('hide');
                        // Refresh Payment Summary (GRN list table)
                        dataTable.ajax.reload();
                        
                        // Reload payment history and summary in modal if still open
                        const grnId = $('#paymentGrnId').val();
                        if ($('#paymentModal').is(':visible') && grnId) {
                            const currentPage = $('#paymentPaginationLinks .page-item.active .page-link').data('page') || 1;
                            loadPaymentHistory(grnId, currentPage);
                            
                            // Reload payment summary in modal
                            $.ajax({
                                url: '<?php echo base_url(); ?>Grn/GetGRNPaymentDetails',
                                type: 'GET',
                                data: { grn_id: grnId },
                                dataType: 'json',
                                success: function(summaryResponse) {
                                    if(summaryResponse.success) {
                                        updatePaymentSummary(summaryResponse);
                                    }
                                }
                            });
                        }
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: response.message,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
                $('#updatePaymentBtn').prop('disabled', false).html('<i class="fas fa-save"></i> Update Payment');
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error!',
                    text: 'Failed to update payment: ' + error,
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                $('#updatePaymentBtn').prop('disabled', false).html('<i class="fas fa-save"></i> Update Payment');
            }
        });
    }

    // Edit GRN function
function editGRN(grnId) {
    // Show loading
    Swal.fire({
        title: 'Loading GRN...',
        text: 'Please wait while loading GRN details',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Load GRN data via AJAX
    $.ajax({
        url: '<?php echo base_url(); ?>Grn/Editgrn/' + grnId,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            Swal.close();
            
            if (response.success) {
                const grnData = response.data.grn_data;
                const grnItems = response.data.grn_items;
                
                // Store GRN ID globally
                window.currentEditingGRNId = grnId;
                
                // Redirect to newgrn page with edit parameters
                const editParams = new URLSearchParams({
                    edit: 'true',
                    id: grnId,
                    grn_number: grnData.grn_number || '',
                    supplier_id: grnData.supplier_id || '',
                    grn_date: grnData.grn_date || '',
                    supplier_type: grnData.supplier_type || ''
                }).toString();
                
                window.location.href = '<?php echo base_url(); ?>Grn/Newgrn?' + editParams;
                
            } else {
                Swal.fire({
                    title: 'Error!',
                    text: response.message,
                    icon: 'error',
                    confirmButtonText: 'OK',
                    customClass: {
                        popup: 'swal2-popup-custom',
                        title: 'swal2-title-custom',
                        confirmButton: 'swal2-confirm-button-custom'
                    }
                });
            }
        },
        error: function(xhr, status, error) {
            Swal.close();
            Swal.fire({
                title: 'Error!',
                text: 'Failed to load GRN: ' + error,
                icon: 'error',
                confirmButtonText: 'OK',
                customClass: {
                    popup: 'swal2-popup-custom',
                    title: 'swal2-title-custom',
                    confirmButton: 'swal2-confirm-button-custom'
                }
            });
        }
    });
}

// Edit GRN button click event
$('#dataTable').on('click', '.btn-edit-grn', function() {
    const grnId = $(this).data('id');
    editGRN(grnId);
});

    // Delete payment
    function deletePayment(paymentId) {
        Swal.fire({
            title: 'Delete Payment?',
            text: 'Are you sure you want to delete this payment? This action cannot be undone!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?php echo base_url(); ?>Grn/DeletePayment',
                    type: 'POST',
                    data: { payment_id: paymentId },
                    dataType: 'json',
                    success: function(response) {
                        if(response.success) {
                            Swal.fire({
                                title: 'Deleted!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                // Refresh Payment Summary (GRN list table)
                                dataTable.ajax.reload();
                                
                                // Reload payment history and summary in modal if still open
                                const grnId = $('#paymentGrnId').val();
                                if ($('#paymentModal').is(':visible') && grnId) {
                                    const currentPage = $('#paymentPaginationLinks .page-item.active .page-link').data('page') || 1;
                                    loadPaymentHistory(grnId, currentPage);
                                    
                                    // Reload payment summary in modal
                                    $.ajax({
                                        url: '<?php echo base_url(); ?>Grn/GetGRNPaymentDetails',
                                        type: 'GET',
                                        data: { grn_id: grnId },
                                        dataType: 'json',
                                        success: function(summaryResponse) {
                                            if(summaryResponse.success) {
                                                updatePaymentSummary(summaryResponse);
                                            }
                                        }
                                    });
                                }
                            });
                        } else {
                            Swal.fire({
                                title: 'Error!',
                                text: response.message,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Failed to delete payment',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    }

    // EDIT GRN FUNCTIONS

    // Edit GRN button click event
    $('#dataTable').on('click', '.btn-edit-grn', function() {
        const grnId = $(this).data('id');
        
        // Show loading
        Swal.fire({
            title: 'Loading...',
            text: 'Please wait while loading GRN details',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        // Load edit form via AJAX
        $.ajax({
            url: '<?php echo base_url(); ?>Grn/LoadEditGrnForm/' + grnId,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                Swal.close();
                
                if (response.success) {
                    // Append modal HTML to body
                    $('body').append(response.html);
                    
                    // Show modal
                    $('#editGrnModal').modal('show');
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: response.message,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            },
            error: function(xhr, status, error) {
                Swal.close();
                Swal.fire({
                    title: 'Error!',
                    text: 'Failed to load edit form: ' + error,
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        });
    });

    // Event Listeners
    $('#searchBtn').on('click', applyFilters);
    $('#applyFiltersBtn').on('click', applyFilters);
    $('#resetBtn').on('click', resetFilters);
    $('#refreshBtn').on('click', refreshTable);
    $('#savePaymentBtn').on('click', savePayment);
    $('#updatePaymentBtn').on('click', updatePayment);

    // Payment type change events
    $('input[name="paymentType"]').on('change', togglePaymentType);
    $('input[name="editPaymentType"]').on('change', toggleEditPaymentType);

    // Payment method change events
    $('#payment_method, #advance_payment_method').on('change', function() {
        const type = $(this).attr('id') === 'advance_payment_method' ? 'advance' : 'regular';
        updatePaymentMethodFields($(this).val(), type);
    });
    
    $('#edit_payment_method, #edit_advance_payment_method').on('change', function() {
        const type = $(this).attr('id') === 'edit_advance_payment_method' ? 'advance' : 'regular';
        updateEditPaymentMethodFields($(this).val(), type);
    });

    // Date range change event
    $('#dateRangeFilter').on('change', function() {
        updateDateRange();
        if ($(this).val() !== 'custom') {
            applyFilters();
        }
    });

    // Payment button click event
    $('#dataTable').on('click', '.btn-payment', function() {
        const grnId = $(this).data('id');
        const grnNumber = $(this).data('number');
        showPaymentModal(grnId, grnNumber);
    });

    // Delete GRN event
    $('#dataTable').on('click', '.btn-delete', function() {
        const id = $(this).data('id');
        deleteGRN(id);
    });

    // Payment history events
    $(document).on('click', '.page-link', function(e) {
        e.preventDefault();
        const page = $(this).data('page');
        const grnId = $('#paymentGrnId').val();
        if (page && grnId) {
            loadPaymentHistory(grnId, page);
        }
    });

    $(document).on('click', '.btn-view-payment', function() {
        const paymentId = $(this).data('payment-id');
        viewPaymentDetails(paymentId);
    });

    $(document).on('click', '.btn-edit-payment', function() {
        const paymentId = $(this).data('payment-id');
        editPayment(paymentId);
    });

    $(document).on('click', '.btn-delete-payment', function() {
        const paymentId = $(this).data('payment-id');
        deletePayment(paymentId);
    });

    // Auto-apply filters when Enter key is pressed in search
    $('#globalSearch').keypress(function(e) {
        if (e.which == 13) {
            applyFilters();
        }
    });

    // Auto-apply filters when dropdown changes
    $('#supplierTypeFilter, #paymentStatusFilter').on('change', function() {
        applyFilters();
    });

    // Auto-apply filters when custom date inputs change (with slight delay)
    $('#startDate, #endDate').on('change', function() {
        if ($('#dateRangeFilter').val() === 'custom') {
            clearTimeout(window.dateFilterTimeout);
            window.dateFilterTimeout = setTimeout(applyFilters, 500);
        }
    });
    
    // Initialize date range on page load
    updateDateRange();
    
    // Add CSS to fix length menu display
    $('head').append(`
        <style>
            .dataTables_length label {
                white-space: nowrap;
                margin-bottom: 0;
            }
            
            .dataTables_length select {
                margin: 0 5px;
                padding: 3px 8px;
                height: 28px;
                font-size: 13px;
            }
            
            .dataTables_info {
                padding-top: 8px;
            }
            
            .dataTables_paginate .pagination {
                margin: 8px 0 0 0;
            }
            
            .filter-status {
                font-style: italic;
                color: #6c757d;
                margin-left: 10px;
            }
            
            /* Ensure numbers display correctly in the length menu */
            .dataTables_length select option {
                padding: 5px;
            }
            
            /* Fix for DataTables pagination text */
            .dataTables_wrapper .dataTables_info,
            .dataTables_wrapper .dataTables_paginate,
            .dataTables_wrapper .dataTables_length {
                font-size: 13px;
            }
            
            /* Payment History Actions */
            .btn-group-sm > .btn {
                padding: 0.2rem 0.3rem;
                margin: 0 1px;
            }
            
            .btn-group-sm > .btn i {
                font-size: 0.65rem;
            }
            
            /* Pagination styling for payment history */
            #paymentPagination .pagination {
                margin: 0;
            }
            
            #paymentPagination .page-link {
                padding: 0.25rem 0.5rem;
                font-size: 0.75rem;
                border: 1px solid #dee2e6;
            }
            
            #paymentPagination .page-item.active .page-link {
                background-color: #007bff;
                border-color: #007bff;
            }
            
            #paymentPagination .page-item.disabled .page-link {
                color: #6c757d;
                pointer-events: none;
                background-color: #fff;
                border-color: #dee2e6;
            }
            
            /* Payment history table styling */
            #paymentHistoryTable th:nth-child(8),
            #paymentHistoryTable td:nth-child(8) {
                width: 120px;
                min-width: 120px;
            }
            
            /* Payment type badges */
            .badge-warning {
                background-color: #ffc107 !important;
            }
            
            /* Edit payment modal */
            #editPaymentMethodFields .form-group {
                margin-bottom: 0.5rem;
            }
            
            /* Payment details modal */
            .payment-details-modal .swal2-popup {
                max-width: 750px !important;
            }
            
            /* Tooltip for reference column */
            [title] {
                cursor: help;
            }
            
            /* Table hover effects */
            #paymentHistoryTable tbody tr:hover {
                background-color: rgba(0, 123, 255, 0.05);
                transition: background-color 0.3s ease;
            }
            
            /* Payment summary cards */
            #paymentSummary h4 {
                font-size: 1rem;
                margin-bottom: 0;
            }
            
            #paymentSummary .bg-light {
                transition: all 0.3s ease;
            }
            
            #paymentSummary .bg-light:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            }
            
            /* Advance payment section */
            #advancePaymentSection .form-group,
            #editAdvancePaymentSection .form-group {
                margin-bottom: 0.5rem;
            }
            
            /* Payment type selection */
            .form-check-inline {
                margin-right: 0.5rem;
            }
            
            .form-check-input:checked {
                background-color: #007bff;
                border-color: #007bff;
            }
            
            /* Edit GRN modal specific styles */
            #editGrnModal .modal-dialog {
                max-width: 95%;
            }
            
            #itemsTable th, #itemsTable td {
                padding: 0.3rem;
                vertical-align: middle;
            }
            
            #itemsTable input[type="text"] {
                background-color: #f8f9fa;
            }
            
            #itemsTable .remove-item {
                padding: 0.15rem 0.3rem;
            }
            
            /* Responsive adjustments */
            @media (max-width: 768px) {
                #editGrnModal .modal-dialog {
                    max-width: 100%;
                    margin: 0.5rem;
                }
                
                #itemsTable {
                    font-size: 0.8rem;
                }
                
                /* Date range filter responsive */
                #dateRangeFilter {
                    margin-bottom: 10px;
                }
                
                #startDateSection, #endDateSection {
                    margin-bottom: 10px;
                }
                
                /* Payment type selection responsive */
                .form-check-inline {
                    display: block;
                    margin-bottom: 5px;
                }
            }
            
            /* Date range filter styling */
            #dateRangeFilter {
                background-color: #f8f9fa;
                border: 1px solid #ced4da;
            }
            
            #dateRangeFilter:focus {
                border-color: #80bdff;
                box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
            }
            
            /* Custom date inputs styling */
            #startDateSection, #endDateSection {
                animation: fadeIn 0.3s ease;
            }
            
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(-10px); }
                to { opacity: 1; transform: translateY(0); }
            }
        </style>
    `);
});
</script>
<style>
/* ========== BUTTON ALIGNMENT STYLES ========== */
/* All buttons aligned to the right */
.text-right {
    text-align: right !important;
}

/* Search and Filter row alignment */
.row.mb-3 .col-md-12 {
    display: flex;
    justify-content: flex-end !important;
}

/* Action buttons container */
.row.mb-3 .col-md-12 .btn {
    margin-left: 8px !important;
}

/* Table actions alignment */
#dataTable td:last-child .btn-group {
    display: flex !important;
    justify-content: flex-end !important;
    float: right !important;
}

/* Footer total alignment */
.table tfoot th.text-right {
    text-align: right !important;
}

/* Pagination alignment */
.dataTables_paginate {
    text-align: right !important;
}

.dataTables_paginate .pagination {
    justify-content: flex-end !important;
}

/* Search filter alignment */
.dataTables_filter {
    text-align: right !important;
}

/* Modal footer alignment */
.modal-footer {
    justify-content: flex-end !important;
}

.modal-footer .btn {
    margin-left: 8px !important;
}

/* Payment history buttons alignment */
#paymentHistoryTable td:last-child .btn-group {
    display: flex !important;
    justify-content: flex-end !important;
}


/* Green - Refresh Data/Make Payment */
.btn-success,
button[onclick="location.reload()"],
#refreshBtn,
.btn-payment {
    background-color: #28a745 !important;
    border-color: #28a745 !important;
    color: white !important;
}

.btn-success:hover,
.btn-success:focus,
button[onclick="location.reload()"]:hover,
#refreshBtn:hover,
.btn-payment:hover {
    background-color: #218838 !important;
    border-color: #1e7e34 !important;
    color: white !important;
}

/* Yellow - Edit/Update */
.btn-warning,
.btn-edit-grn,
.btn-edit-payment {
    background-color: #ffc107 !important;
    border-color: #ffc107 !important;
    color: #212529 !important;
}

.btn-warning:hover,
.btn-warning:focus,
.btn-edit-grn:hover,
.btn-edit-payment:hover {
    background-color: #e0a800 !important;
    border-color: #d39e00 !important;
    color: #212529 !important;
}

/* Orange-Blue - View Details */
.btn-info,
a[href*="Viewgrn"],
.btn-view-payment {
    background-color: #17a2b8 !important;
    border-color: #17a2b8 !important;
    color: white !important;
}

.btn-info:hover,
.btn-info:focus,
a[href*="Viewgrn"]:hover,
.btn-view-payment:hover {
    background-color: #138496 !important;
    border-color: #117a8b !important;
    color: white !important;
}

/* White-Blue - Apply Filters */
.btn-outline-info,
#applyFiltersBtn {
    background-color: white !important;
    border-color: #17a2b8 !important;
    color: #17a2b8 !important;
}

.btn-outline-info:hover,
.btn-outline-info:focus,
#applyFiltersBtn:hover {
    background-color: #17a2b8 !important;
    border-color: #17a2b8 !important;
    color: white !important;
}

/* Red - Delete/Cancel/Download PDF */
.btn-danger,
.btn-delete,
.btn-delete-payment,
#resetBtn,
a[href*="GenerateGRNPdf"] {
    background-color: #dc3545 !important;
    border-color: #dc3545 !important;
    color: white !important;
}

.btn-danger:hover,
.btn-danger:focus,
.btn-delete:hover,
.btn-delete-payment:hover,
#resetBtn:hover,
a[href*="GenerateGRNPdf"]:hover {
    background-color: #c82333 !important;
    border-color: #bd2130 !important;
    color: white !important;
}

/* Grey - Reset Settings */
.btn-outline-secondary,
#resetBtn {
    background-color: #6c757d !important;
    border-color: #6c757d !important;
    color: white !important;
}

.btn-outline-secondary:hover,
.btn-outline-secondary:focus,
#resetBtn:hover {
    background-color: #5a6268 !important;
    border-color: #545b62 !important;
    color: white !important;
}

/* Payment Save/Update buttons - Blue (Save category) */
#savePaymentBtn,
#updatePaymentBtn {
    background-color: #007bff !important;
    border-color: #007bff !important;
    color: white !important;
}

#savePaymentBtn:hover,
#updatePaymentBtn:hover {
    background-color: #0056b3 !important;
    border-color: #0056b3 !important;
}

/* Payment modal cancel buttons - Red */
#paymentModal .modal-footer .btn-secondary,
#editPaymentModal .modal-footer .btn-secondary {
    background-color: #dc3545 !important;
    border-color: #dc3545 !important;
    color: white !important;
}

#paymentModal .modal-footer .btn-secondary:hover,
#editPaymentModal .modal-footer .btn-secondary:hover {
    background-color: #c82333 !important;
    border-color: #bd2130 !important;
}

/* Search button - White-Blue (Apply Filters) */
#searchBtn {
    background-color: white !important;
    border-color: #17a2b8 !important;
    color: #17a2b8 !important;
}

#searchBtn:hover {
    background-color: #17a2b8 !important;
    border-color: #17a2b8 !important;
    color: white !important;
}

/* ========== SWEETALERT AUTO-CLOSE STYLES ========== */
/* Auto-hide success messages after 1-2 seconds */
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
    .row.mb-3 .col-md-12 {
        flex-wrap: wrap;
        justify-content: center !important;
    }
    
    .row.mb-3 .col-md-12 .btn {
        margin: 4px !important;
        flex: 1;
        min-width: 120px;
    }
    
    #dataTable td:last-child .btn-group {
        justify-content: center !important;
        flex-wrap: wrap;
    }
    
    .dataTables_filter,
    .dataTables_paginate {
        text-align: center !important;
    }
    
    .dataTables_paginate .pagination {
        justify-content: center !important;
    }
}

/* ========== EXISTING STYLES (RETAINED) ========== */
/* All existing styles below remain exactly as they were */
.btn-group-sm > .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
}

.btn-group-sm > .btn i {
    font-size: 0.7rem;
}

.table td {
    vertical-align: middle;
}

.badge {
    font-size: 0.7rem;
    padding: 0.3em 0.6em;
}

.nowrap {
    white-space: nowrap;
}

.table tfoot {
    background-color: #f8f9fa;
    font-weight: bold;
}

.input-group-sm .form-control {
    height: calc(1.8125rem + 2px);
}

.input-group-sm .btn {
    height: calc(1.8125rem + 2px);
}

.input-group-sm .btn-outline-primary {
    border-color: #007bff;
    color: #007bff;
}

.input-group-sm .btn-outline-primary:hover {
    background-color: #007bff;
    color: white;
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.075);
}

/* Status badges */
.badge-secondary { background-color: #6c757d; }
.badge-success { background-color: #28a745; }
.badge-danger { background-color: #dc3545; }
.badge-info { background-color: #17a2b8; }
.badge-warning { background-color: #ffc107; color: #212529; }
.badge-primary { background-color: #007bff; }

.btn-pdf {
    background-color: #dc3545;
    border-color: #dc3545;
    color: white;
}

.btn-pdf:hover {
    background-color: #c82333;
    border-color: #bd2130;
}

.form-group {
    margin-bottom: 0.5rem;
}

.small.font-weight-bold {
    font-size: 0.8rem;
}

.card-body.p-2 {
    padding: 1rem !important;
}

.btn-outline-info:hover, 
.btn-outline-success:hover,
.btn-outline-danger:hover {
    transform: translateY(-1px);
    transition: all 0.2s ease;
}

/* Date column styling */
.table td:nth-child(2) {
    white-space: nowrap;
    min-width: 100px;
}

/* Payment status column styling */
.table td:nth-child(4) {
    min-width: 150px;
}

/* Total Paid column styling */
.table td:nth-child(5) {
    min-width: 130px;
}

/* Progress bar styling */
.progress {
    background-color: #e9ecef;
}

.progress-bar {
    transition: width 0.6s ease;
}

/* Payment modal styling */
.modal-content {
    border: none;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

.modal-header {
    border-bottom: 2px solid #dee2e6;
}

.modal-footer {
    border-top: 2px solid #dee2e6;
}

#paymentSummary h4 {
    font-size: 1.1rem;
}

#paymentHistoryTable {
    font-size: 0.8rem;
}

#paymentHistoryTable th {
    background-color: #f8f9fa;
    font-weight: 600;
    padding: 0.3rem;
}

#paymentHistoryTable td {
    padding: 0.3rem;
}

/* Pagination styling */
.dataTables_wrapper .dataTables_paginate .paginate_button {
    padding: 0.3rem 0.6rem !important;
    margin: 0 2px !important;
    border: 1px solid #dee2e6 !important;
    border-radius: 3px !important;
    background: white !important;
    color: #007bff !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background: #007bff !important;
    color: white !important;
    border-color: #007bff !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background: #e9ecef !important;
    border-color: #dee2e6 !important;
    color: #0056b3 !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
    background: #0069d9 !important;
    border-color: #0062cc !important;
    color: white !important;
}

/* Pagination info styling */
.dataTables_info {
    padding-top: 0.5rem;
    font-size: 0.85rem;
    color: #6c757d;
}

/* Length menu styling - FIXED */
.dataTables_length label {
    display: inline-flex;
    align-items: center;
    margin-bottom: 0;
    font-size: 13px;
}

.dataTables_length select {
    padding: 2px 8px;
    height: 26px;
    font-size: 12px;
    margin: 0 5px;
    border: 1px solid #ced4da;
    border-radius: 3px;
}

/* Search box styling */
.dataTables_filter input {
    padding: 0.2rem 0.5rem;
    height: 1.8rem;
    font-size: 0.8rem;
}

@media (max-width: 768px) {
    .btn-group-sm > .btn {
        padding: 0.2rem 0.4rem;
        margin: 1px;
    }
    
    .table-responsive {
        font-size: 0.8rem;
    }
    
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 10px;
    }
    
    .dataTables_wrapper .dataTables_paginate {
        margin-top: 10px;
    }
    
    .dataTables_length label {
        flex-wrap: wrap;
    }
}
</style>

<?php include "include/footer.php"; ?>
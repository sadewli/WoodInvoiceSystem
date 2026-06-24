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
                    <div class="page-header-content py-3">
                        <div class="row align-items-center justify-content-between">
                            <div class="col-auto">
                                <h1 class="page-header-title font-weight-light">
                                    <div class="page-header-icon"><i data-feather="file-text"></i></div>
                                    <span>DISPATCH INVOICES</span>
                                </h1>
                            </div>
                            <div class="col-auto">
                                <div class="btn-group" role="group">
                                    <a href="<?php echo base_url(); ?>Disinvoice/NewInvoice" class="btn btn-primary">
                                        <i class="fas fa-plus-circle mr-1"></i> CREATE NEW INVOICE
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-header bg-light py-2">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h6 class="mb-0">
                                    <i class="fas fa-list mr-2 text-primary"></i>INVOICE LIST
                                </h6>
                            </div>
                            <div class="col-md-4 text-right">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-info" onclick="refreshTable()" title="Refresh">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-success" onclick="exportToExcel()" title="Export to Excel">
                                        <i class="fas fa-file-excel"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="printReport()" title="Print">
                                        <i class="fas fa-print"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Search and Filter Section -->
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <div class="form-group mb-2 mb-md-0">
                                    <label class="small font-weight-bold">Date From:</label>
                                    <input type="date" class="form-control form-control-sm" id="dateFrom" value="<?php echo date('Y-m-01'); ?>">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-2 mb-md-0">
                                    <label class="small font-weight-bold">Date To:</label>
                                    <input type="date" class="form-control form-control-sm" id="dateTo" value="<?php echo date('Y-m-d'); ?>">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-2 mb-md-0">
                                    <label class="small font-weight-bold">Customer:</label>
                                    <select class="form-control form-control-sm select2" id="filterCustomer">
                                        <option value="">All Customers</option>
                                        <?php foreach($customers->result() as $customer): ?>
                                            <option value="<?php echo $customer->idtbl_customer_master; ?>">
                                                <?php echo $customer->customer_name; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-2 mb-md-0">
                                    <label class="small font-weight-bold">Payment Status:</label>
                                    <select class="form-control form-control-sm" id="filterPaymentStatus">
                                        <option value="">All Status</option>
                                        <option value="1">Unpaid</option>
                                        <option value="2">Partial</option>
                                        <option value="3">Paid</option>
                                        <option value="4">Cancelled</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-group mb-2 mb-md-0">
                                    <label class="small font-weight-bold">Search:</label>
                                    <div class="input-group input-group-sm">
                                        <input type="text" class="form-control" id="globalSearch" placeholder="Search by invoice no, customer, remarks...">
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-primary" type="button" onclick="applyFilters()">
                                                <i class="fas fa-search"></i> Search
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-2 mb-md-0">
                                    <label class="small font-weight-bold">Invoice Status:</label>
                                    <select class="form-control form-control-sm" id="filterInvoiceStatus">
                                        <option value="">All Status</option>
                                        <option value="1">Draft</option>
                                        <option value="2">Finalized</option>
                                        <option value="3">Cancelled</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 text-right align-self-end">
                                <button class="btn btn-sm btn-primary" onclick="applyFilters()">
                                    <i class="fas fa-filter mr-1"></i> Apply Filters
                                </button>
                                <button class="btn btn-sm btn-outline-secondary" onclick="resetFilters()">
                                    <i class="fas fa-redo mr-1"></i> Reset
                                </button>
                            </div>
                        </div>
                        
                        <!-- Summary Cards -->
                        <div class="row mb-4">
                            <div class="col-md-3 mb-2">
                                <div class="card border-left-primary shadow-sm h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                    Total Invoices
                                                </div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalInvoices">0</div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-file-invoice fa-2x text-gray-300"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <div class="card border-left-success shadow-sm h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                    Total Amount
                                                </div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalAmount">LKR 0.00</div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <div class="card border-left-warning shadow-sm h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                    Unpaid Invoices
                                                </div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="unpaidInvoices">0</div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-clock fa-2x text-gray-300"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <div class="card border-left-info shadow-sm h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                    This Month
                                                </div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="monthInvoices">0</div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Invoices Table -->
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered table-hover" id="invoicesTable" style="width:100%">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="5%">#</th>
                                        <th width="15%">Invoice No</th>
                                        <th width="10%">Date</th>
                                        <th width="20%">Customer</th>
                                        <th width="10%" class="text-right">Amount</th>
                                        <th width="10%" class="text-right">Net Amount</th>
                                        <th width="10%">Payment Status</th>
                                        <th width="10%">Invoice Status</th>
                                        <th width="10%">Created</th>
                                        <th width="15%" class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Data will be loaded by DataTables -->
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="4" class="text-right">TOTALS:</th>
                                        <th class="text-right" id="footerTotalAmount">0.00</th>
                                        <th class="text-right" id="footerNetAmount">0.00</th>
                                        <th colspan="4"></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Confirm Delete
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this invoice?</p>
                <p class="small text-muted">This action cannot be undone.</p>
                <input type="hidden" id="deleteInvoiceId">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Cancel
                </button>
                <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                    <i class="fas fa-trash mr-1"></i> Delete
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="paymentModalLabel">
                    <i class="fas fa-credit-card mr-2"></i>Invoice Payment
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
                                    <small class="text-muted d-block">Invoice Total</small>
                                    <h4 class="font-weight-bold text-dark mb-0" id="summaryInvoiceTotal">Rs. 0.00</h4>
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
                                        <th>Amount</th>
                                        <th>Method</th>
                                        <th>Reference</th>
                                        <th>Paid By</th>
                                        <th>Remarks</th>
                                        <th class="text-center" style="width: 140px;">Actions</th>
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
                
                <!-- Payment Form -->
                <div class="card">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0"><i class="fas fa-money-check-alt mr-2"></i>New Payment</h6>
                    </div>
                    <div class="card-body p-2">
                        <form id="paymentForm">
                            <input type="hidden" id="paymentInvoiceId" name="disinvoice_id" value="">
                            <input type="hidden" id="paymentInvoiceNo" name="invoice_no" value="">
                            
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
                            
                            <!-- Dynamic Fields based on Payment Method -->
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
                    <input type="hidden" id="editInvoiceId" name="disinvoice_id" value="">
                    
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

<?php include "include/footerscripts.php"; ?>

<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap4.min.css">
<!-- Select2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap4-theme@1.0.0/dist/select2-bootstrap4.min.css">

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap4.min.js"></script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize select2
    $('.select2').select2({
        width: '100%',
        theme: 'bootstrap4',
        placeholder: 'Select Customer'
    });
    
    // Initialize DataTable
    initializeDataTable();
    
    // Apply filters on page load
    applyFilters();
    
    // Initialize payment method fields
    updatePaymentMethodFields();
    updateEditPaymentMethodFields();
});

let invoicesTable;

function initializeDataTable() {
    invoicesTable = $('#invoicesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '<?php echo base_url(); ?>Disinvoice/GetInvoiceList',
            type: 'POST',
            data: function(d) {
                // Add custom filters
                d.dateFrom = $('#dateFrom').val();
                d.dateTo = $('#dateTo').val();
                d.customerId = $('#filterCustomer').val();
                d.paymentStatus = $('#filterPaymentStatus').val();
                d.invoiceStatus = $('#filterInvoiceStatus').val();
                d.search = $('#globalSearch').val();
            }
        },
        columns: [
            { 
                data: null,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                },
                orderable: false
            },
            { 
                data: 'invoice_no',
                render: function(data, type, row) {
                    return '<span class="font-weight-bold text-primary">' + data + '</span>';
                }
            },
            { 
                data: 'invoice_date',
                render: function(data, type, row) {
                    return data;
                }
            },
            { 
                data: 'customer_name',
                render: function(data, type, row) {
                    let contact = row.contact_person ? '<br><small class="text-muted">' + row.contact_person + '</small>' : '';
                    return '<div>' + data + contact + '</div>';
                }
            },
            { 
                data: 'total_amount',
                className: 'text-right',
                render: function(data, type, row) {
                    return '<span class="font-weight-bold">LKR ' + data + '</span>';
                }
            },
            { 
                data: 'net_amount',
                className: 'text-right',
                render: function(data, type, row) {
                    return '<span class="font-weight-bold text-success">LKR ' + data + '</span>';
                }
            },
            { 
                data: 'payment_status_label',
                render: function(data, type, row) {
                    return data;
                }
            },
            { 
                data: 'invoice_status_label',
                render: function(data, type, row) {
                    return data;
                }
            },
            { 
                data: 'insertdatetime',
                render: function(data, type, row) {
                    return '<small>' + data + '</small>';
                }
            },
            { 
                data: null,
                className: 'text-center',
                orderable: false,
                render: function(data, type, row) {
                    let actions = '<div class="btn-group btn-group-sm" role="group">';
                    
                    // View button
                    actions += '<a href="<?php echo base_url(); ?>Disinvoice/ViewInvoice/' + row.idtbl_invoice_master + '" class="btn btn-info btn-sm" title="View Invoice">';
                    actions += '<i class="fas fa-eye"></i>';
                    actions += '</a>';
                    
                    // EDIT BUTTON - Show for finalized invoices (status 2) that are not paid (status != 3)
                    if (row.invoice_status == 2 && row.payment_status != 3) {
                        actions += '<a href="<?php echo base_url(); ?>Disinvoice/EditInvoice/' + row.idtbl_invoice_master + '" class="btn btn-warning btn-sm" title="Edit Invoice">';
                        actions += '<i class="fas fa-edit"></i>';
                        actions += '</a>';
                    } else {
                        actions += '<button type="button" class="btn btn-warning btn-sm" disabled title="';
                        if (row.invoice_status != 2) actions += 'Only finalized invoices can be edited';
                        else if (row.payment_status == 3) actions += 'Cannot edit paid invoices';
                        else actions += 'Cannot edit this invoice';
                        actions += '">';
                        actions += '<i class="fas fa-edit"></i>';
                        actions += '</button>';
                    }
                    
                    // Payment button (always visible)
                    actions += '<button type="button" class="btn btn-success btn-sm btn-payment" data-id="' + row.idtbl_invoice_master + '" data-number="' + row.invoice_no + '" title="Manage Payment">';
                    actions += '<i class="fas fa-credit-card"></i>';
                    actions += '</button>';
                    
                    // Print button
                    actions += '<a href="<?php echo base_url(); ?>Disinvoice/PrintInvoice/' + row.idtbl_invoice_master + '" target="_blank" class="btn btn-secondary btn-sm" title="Print Invoice">';
                    actions += '<i class="fas fa-print"></i>';
                    actions += '</a>';
                    
                    // Delete button (only for draft invoices)
                    if (row.invoice_status == 1) { // Draft status
                        actions += '<button type="button" class="btn btn-danger btn-sm" onclick="showDeleteModal(' + row.idtbl_invoice_master + ')" title="Delete Invoice">';
                        actions += '<i class="fas fa-trash"></i>';
                        actions += '</button>';
                    } else {
                        actions += '<button type="button" class="btn btn-danger btn-sm" disabled title="Cannot delete finalized invoice">';
                        actions += '<i class="fas fa-trash"></i>';
                        actions += '</button>';
                    }
                    
                    actions += '</div>';
                    return actions;
                }
            }
        ],
        order: [[1, 'desc']], // Sort by invoice date descending
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
        language: {
            processing: '<div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>',
            search: '_INPUT_',
            searchPlaceholder: 'Search...',
            lengthMenu: '_MENU_ records per page',
            zeroRecords: 'No invoices found',
            info: 'Showing _START_ to _END_ of _TOTAL_ invoices',
            infoEmpty: 'No invoices available',
            infoFiltered: '(filtered from _MAX_ total invoices)',
            paginate: {
                first: '<i class="fas fa-angle-double-left"></i>',
                previous: '<i class="fas fa-angle-left"></i>',
                next: '<i class="fas fa-angle-right"></i>',
                last: '<i class="fas fa-angle-double-right"></i>'
            }
        },
        drawCallback: function(settings) {
            updateSummary();
            updateFooterTotals();
        },
        initComplete: function() {
            // Add custom filter inputs
            $('#invoicesTable_filter').prepend('<div class="dataTables_length" style="display: inline-block; margin-right: 10px;"></div>');
        }
    });
}

function applyFilters() {
    // Reload DataTable with new filters
    invoicesTable.ajax.reload(null, false);
    
    // Update summary
    updateSummary();
    
    showToast('Filters applied successfully!', 'success');
}

function resetFilters() {
    $('#dateFrom').val('<?php echo date('Y-m-01'); ?>');
    $('#dateTo').val('<?php echo date('Y-m-d'); ?>');
    $('#filterCustomer').val('').trigger('change');
    $('#filterPaymentStatus').val('');
    $('#filterInvoiceStatus').val('');
    $('#globalSearch').val('');
    
    applyFilters();
    
    showToast('Filters reset to default!', 'info');
}

function refreshTable() {
    invoicesTable.ajax.reload(null, false);
    showToast('Table refreshed successfully!', 'success');
}

function updateSummary() {
    // Get current filtered data
    $.ajax({
        url: '<?php echo base_url(); ?>Disinvoice/GetInvoiceList',
        type: 'POST',
        data: {
            draw: 1,
            start: 0,
            length: -1, // Get all records
            dateFrom: $('#dateFrom').val(),
            dateTo: $('#dateTo').val(),
            customerId: $('#filterCustomer').val(),
            paymentStatus: $('#filterPaymentStatus').val(),
            invoiceStatus: $('#filterInvoiceStatus').val(),
            search: $('#globalSearch').val()
        },
        dataType: 'json',
        success: function(response) {
            let totalInvoices = response.recordsTotal || 0;
            let totalAmount = 0;
            let unpaidCount = 0;
            let monthCount = 0;
            let currentMonth = '<?php echo date('Y-m'); ?>';
            
            if (response.data && response.data.length > 0) {
                response.data.forEach(function(invoice) {
                    // Extract numeric values from formatted strings
                    let amountStr = invoice.net_amount || '0.00';
                    let amount = parseFloat(amountStr.replace(/[^0-9.-]+/g, '')) || 0;
                    totalAmount += amount;
                    
                    // Count unpaid (status 1 = Unpaid)
                    if (invoice.payment_status == 1) {
                        unpaidCount++;
                    }
                    
                    // Count this month
                    if (invoice.invoice_date && invoice.invoice_date.startsWith(currentMonth)) {
                        monthCount++;
                    }
                });
            }
            
            // Update summary cards
            $('#totalInvoices').text(totalInvoices);
            $('#totalAmount').text('LKR ' + totalAmount.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,'));
            $('#unpaidInvoices').text(unpaidCount);
            $('#monthInvoices').text(monthCount);
        },
        error: function() {
            console.error('Error updating summary');
        }
    });
}

function updateFooterTotals() {
    let totalAmount = 0;
    let netAmount = 0;
    
    // Calculate totals from current page data
    invoicesTable.rows({ search: 'applied' }).data().each(function(row) {
        let totalStr = row.total_amount || '0.00';
        let netStr = row.net_amount || '0.00';
        
        totalAmount += parseFloat(totalStr.replace(/[^0-9.-]+/g, '')) || 0;
        netAmount += parseFloat(netStr.replace(/[^0-9.-]+/g, '')) || 0;
    });
    
    $('#footerTotalAmount').text('LKR ' + totalAmount.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,'));
    $('#footerNetAmount').text('LKR ' + netAmount.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,'));
}

function showDeleteModal(invoiceId) {
    $('#deleteInvoiceId').val(invoiceId);
    $('#deleteModal').modal('show');
}

function confirmDelete() {
    let invoiceId = $('#deleteInvoiceId').val();
    
    if (!invoiceId) {
        showToast('Invalid invoice ID!', 'error');
        return;
    }
    
    $.ajax({
        url: '<?php echo base_url(); ?>Disinvoice/DeleteInvoice',
        type: 'POST',
        data: { invoice_id: invoiceId },
        dataType: 'json',
        beforeSend: function() {
            $('#deleteModal').modal('hide');
            showLoading('Deleting invoice...');
        },
        success: function(response) {
            hideLoading();
            
            if (response.success) {
                showToast(response.message, 'success');
                refreshTable();
            } else {
                showToast(response.message, 'error');
            }
        },
        error: function(xhr, status, error) {
            hideLoading();
            showToast('Error deleting invoice: ' + error, 'error');
            console.error('Delete error:', error, xhr.responseText);
        }
    });
}

function exportToExcel() {
    // Collect filter data
    let filters = {
        dateFrom: $('#dateFrom').val(),
        dateTo: $('#dateTo').val(),
        customerId: $('#filterCustomer').val(),
        paymentStatus: $('#filterPaymentStatus').val(),
        invoiceStatus: $('#filterInvoiceStatus').val(),
        search: $('#globalSearch').val()
    };
    
    // Create download link
    let params = new URLSearchParams(filters).toString();
    let url = '<?php echo base_url(); ?>Disinvoice/ExportToExcel?' + params;
    
    // Trigger download
    window.open(url, '_blank');
    
    showToast('Export started...', 'info');
}

function printReport() {
    // Collect filter data
    let filters = {
        dateFrom: $('#dateFrom').val(),
        dateTo: $('#dateTo').val(),
        customerId: $('#filterCustomer').val(),
        paymentStatus: $('#filterPaymentStatus').val(),
        invoiceStatus: $('#filterInvoiceStatus').val(),
        search: $('#globalSearch').val()
    };
    
    // Create print URL
    let params = new URLSearchParams(filters).toString();
    let url = '<?php echo base_url(); ?>Disinvoice/PrintReport?' + params;
    
    // Open print window
    window.open(url, '_blank');
    
    showToast('Opening print preview...', 'info');
}

function showPaymentModal(invoiceId, invoiceNo) {
    // Reset form with empty values
    $('#paymentForm')[0].reset();
    $('#paymentInvoiceId').val(invoiceId || '');
    $('#paymentInvoiceNo').val(invoiceNo || '');
    $('#payment_date').val('<?php echo date('Y-m-d'); ?>');
    $('#payment_method').val('Cash');
    $('#payment_amount').val('');
    $('#paid_by').val('');
    $('#remarks').val('');
    
    // Show loading
    $('#paymentModalLabel').html('<i class="fas fa-spinner fa-spin mr-2"></i>Loading Payment Details...');
    $('#paymentModal').modal('show');
    
    // Load payment summary
    $.ajax({
        url: '<?php echo base_url(); ?>Disinvoice/GetInvoicePaymentDetails',
        type: 'GET',
        data: { invoice_id: invoiceId },
        dataType: 'json',
        success: function(response) {
            if(response.success) {
                updatePaymentSummary(response);
                // Load paginated payment history
                loadPaymentHistory(invoiceId);
                $('#paymentModalLabel').html('<i class="fas fa-credit-card mr-2"></i>Invoice Payment - ' + (invoiceNo || ''));
                
                // Set maximum payment amount
                const maxAmount = response.payment_summary.remaining_balance || 0;
                $('#payment_amount').attr('max', maxAmount);
                $('#maxPaymentHint').text('Maximum: Rs. ' + parseFloat(maxAmount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                
                // Show payment method fields
                updatePaymentMethodFields();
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

function updatePaymentSummary(response) {
    const summary = response.payment_summary;
    
    $('#summaryInvoiceTotal').text('Rs. ' + parseFloat(summary.total_amount || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    $('#summaryPaidAmount').text('Rs. ' + parseFloat(summary.total_paid || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    $('#summaryRemainingBalance').text('Rs. ' + parseFloat(summary.remaining_balance || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    $('#summaryPaymentCount').text(summary.payment_count || 0);
}

function loadPaymentHistory(invoiceId, page = 1) {
    $.ajax({
        url: '<?php echo base_url(); ?>Disinvoice/GetPaginatedPaymentHistory',
        type: 'GET',
        data: {
            invoice_id: invoiceId,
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
                <tr data-payment-id="${payment.inpayment_id}">
                    <td>${payment.payment_date || ''}</td>
                    <td class="text-right font-weight-bold">
                        <span class="badge badge-light">Rs. ${parseFloat(payment.payment_amount || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</span>
                    </td>
                    <td>
                        <span class="badge badge-info" title="${payment.payment_method || ''}">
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
                            <button class="btn btn-info btn-sm btn-view-payment" data-payment-id="${payment.inpayment_id}" title="View Full Details">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-warning btn-sm btn-edit-payment" data-payment-id="${payment.inpayment_id}" title="Edit Payment">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-danger btn-sm btn-delete-payment" data-payment-id="${payment.inpayment_id}" title="Delete Payment">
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
                <td colspan="7" class="text-center text-muted py-3">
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

function updatePaymentMethodFields() {
    const method = $('#payment_method').val() || 'Cash';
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

function updateEditPaymentMethodFields() {
    const method = $('#edit_payment_method').val() || 'Cash';
    const fieldsDiv = $('#editPaymentMethodFields');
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


function populateEditPaymentFields(payment) {
    switch(payment.payment_method) {
        case 'Bank Transfer':
            $('input[name="bank_name"]').val(payment.bank_name || '');
            $('input[name="account_no"]').val(payment.account_no || '');
            $('input[name="reference_no"]').val(payment.reference_no || '');
            break;
            
        case 'Cheque':
            $('input[name="cheque_no"]').val(payment.cheque_no || '');
            $('input[name="cheque_bank_name"]').val(payment.bank_name || '');
            $('input[name="cheque_date"]').val(payment.cheque_date || '');
            break;
            
        case 'Credit Card':
        case 'Debit Card':
            $('input[name="card_holder_name"]').val(payment.card_holder || '');
            $('input[name="card_reference_no"]').val(payment.reference_no || '');
            break;
            
        case 'Digital Wallet':
            $('input[name="wallet_name"]').val(payment.wallet_name || '');
            $('input[name="wallet_reference_no"]').val(payment.reference_no || '');
            break;
    }
}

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
                url: '<?php echo base_url(); ?>Disinvoice/DeleteInvoicePayment',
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
                            // Refresh Payment Summary (invoice list table)
                            invoicesTable.ajax.reload();
                            
                            // Reload payment history and summary in modal if still open
                            const invoiceId = $('#paymentInvoiceId').val();
                            if ($('#paymentModal').is(':visible') && invoiceId) {
                                const currentPage = $('#paymentPaginationLinks .page-item.active .page-link').data('page') || 1;
                                loadPaymentHistory(invoiceId, currentPage);
                                
                                // Reload payment summary in modal
                                $.ajax({
                                    url: '<?php echo base_url(); ?>Disinvoice/GetInvoicePaymentDetails',
                                    type: 'GET',
                                    data: { invoice_id: invoiceId },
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

function viewPaymentDetails(paymentId) {
    $.ajax({
        url: '<?php echo base_url(); ?>Disinvoice/EditInvoicePayment',
        type: 'POST',
        data: { payment_id: paymentId },
        dataType: 'json',
        success: function(response) {
            if(response.success) {
                const payment = response.payment;
                
                // Build detailed information based on payment method
                let detailsHtml = '';
                
                // Common details
                detailsHtml += `
                    <div class="text-left">
                        <div class="alert alert-primary small mb-3">
                            <i class="fas fa-info-circle mr-2"></i>
                            <strong>Payment ID:</strong> ${payment.inpayment_id} | 
                            <strong>Invoice ID:</strong> ${payment.disinvoice_id}
                        </div>
                        
                        <table class="table table-sm table-bordered">
                            <tr>
                                <th width="40%">Payment Date:</th>
                                <td>${payment.payment_date || ''}</td>
                            </tr>
                            <tr>
                                <th>Amount:</th>
                                <td class="font-weight-bold text-success">
                                    Rs. ${parseFloat(payment.payment_amount || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}
                                </td>
                            </tr>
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
                                <td>${payment.created_at || ''}</td>
                            </tr>
                            <tr>
                                <th>Last Updated:</th>
                                <td>${payment.updated_at || '-'}</td>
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
                            <tr>
                                <th>Payment Type:</th>
                                <td>Bank Transfer / Online Transfer</td>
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
                            <tr>
                                <th>Payment Type:</th>
                                <td>Cheque Payment</td>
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
                            <tr>
                                <th>Payment Type:</th>
                                <td>${payment.payment_method} Payment</td>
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
                            <tr>
                                <th>Payment Type:</th>
                                <td>Digital Wallet Payment</td>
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
                            <tr>
                                <th>Transaction Type:</th>
                                <td>Physical Cash Handover</td>
                            </tr>
                        `;
                        break;
                        
                    case 'Other':
                        detailsHtml += `
                            <tr class="table-info">
                                <th colspan="2" class="text-center">Other Payment Details</th>
                            </tr>
                            <tr>
                                <th>Payment Type:</th>
                                <td>Other Payment Method</td>
                            </tr>
                            <tr>
                                <th>Reference:</th>
                                <td>${payment.reference_no || '-'}</td>
                            </tr>
                        `;
                        break;
                }
                
                detailsHtml += `</table></div>`;
                
                Swal.fire({
                    title: 'Payment Details',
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


// ==================================================
// FIXED PAYMENT FUNCTIONS
// ==================================================

function savePayment() {
    // Check if form is valid
    if (!$('#paymentForm')[0].checkValidity()) {
        // Trigger form validation
        $('#paymentForm').find(':input').each(function() {
            if ($(this).prop('required') && !$(this).val()) {
                $(this).addClass('is-invalid');
            }
        });
        return;
    }
    
    const formData = new FormData($('#paymentForm')[0]);
    const paymentAmount = parseFloat($('#payment_amount').val()) || 0;
    const maxAmount = parseFloat($('#payment_amount').attr('max')) || 0;
    
    console.log("Payment Amount:", paymentAmount);
    console.log("Max Amount:", maxAmount);
    
    // Validate payment amount
    if (paymentAmount <= 0) {
        Swal.fire({
            title: 'Invalid Amount!',
            text: 'Please enter a valid payment amount',
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        $('#payment_amount').focus().addClass('is-invalid');
        return;
    }
    
    if (paymentAmount > maxAmount) {
        Swal.fire({
            title: 'Overpayment!',
            text: 'Payment amount exceeds remaining balance. Maximum allowed: Rs. ' + 
                  maxAmount.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}),
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        $('#payment_amount').focus().addClass('is-invalid');
        return;
    }
    
    // Validate required fields based on payment method
    const paymentMethod = $('#payment_method').val();
    let valid = true;
    let errorMessage = '';
    let errorField = null;
    
    switch(paymentMethod) {
        case 'Bank Transfer':
            if (!$('input[name="bank_name"]').val()) {
                valid = false;
                errorMessage = 'Bank Name is required for Bank Transfer';
                errorField = $('input[name="bank_name"]');
            } else if (!$('input[name="account_no"]').val()) {
                valid = false;
                errorMessage = 'Account Number is required for Bank Transfer';
                errorField = $('input[name="account_no"]');
            } else if (!$('input[name="reference_no"]').val()) {
                valid = false;
                errorMessage = 'Reference Number is required for Bank Transfer';
                errorField = $('input[name="reference_no"]');
            }
            break;
        case 'Cheque':
            if (!$('input[name="cheque_no"]').val()) {
                valid = false;
                errorMessage = 'Cheque Number is required for Cheque';
                errorField = $('input[name="cheque_no"]');
            } else if (!$('input[name="cheque_bank_name"]').val()) {
                valid = false;
                errorMessage = 'Bank Name is required for Cheque';
                errorField = $('input[name="cheque_bank_name"]');
            } else if (!$('input[name="cheque_date"]').val()) {
                valid = false;
                errorMessage = 'Cheque Date is required for Cheque';
                errorField = $('input[name="cheque_date"]');
            }
            break;
        case 'Credit Card':
        case 'Debit Card':
            if (!$('input[name="card_reference_no"]').val()) {
                valid = false;
                errorMessage = 'Reference Number is required for ' + paymentMethod;
                errorField = $('input[name="card_reference_no"]');
            }
            break;
        case 'Digital Wallet':
            if (!$('input[name="wallet_reference_no"]').val()) {
                valid = false;
                errorMessage = 'Reference ID is required for Digital Wallet';
                errorField = $('input[name="wallet_reference_no"]');
            }
            break;
    }
    
    if (!valid) {
        Swal.fire({
            title: 'Validation Error!',
            text: errorMessage,
            icon: 'warning',
            confirmButtonText: 'OK'
        }).then(() => {
            if (errorField) {
                errorField.focus().addClass('is-invalid');
            }
        });
        return;
    }
    
    // Disable save button
    $('#savePaymentBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
    
    console.log("Submitting payment form...");
    
    $.ajax({
        url: '<?php echo base_url(); ?>Disinvoice/SaveInvoicePayment',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
            console.log("Save payment response:", response);
            
            $('#savePaymentBtn').prop('disabled', false).html('<i class="fas fa-save"></i> Save Payment');
            
            if(response.success) {
                Swal.fire({
                    title: 'Success!',
                    html: `
                        <div class="text-left">
                            <p><strong>Payment saved successfully!</strong></p>
                            <p><strong>Amount:</strong> Rs. ${parseFloat(response.payment_amount || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</p>
                            <p><strong>Total Paid:</strong> Rs. ${parseFloat(response.new_total_paid || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</p>
                            <p><strong>Remaining Balance:</strong> Rs. ${parseFloat(response.new_remaining_balance || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</p>
                        </div>
                    `,
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(() => {
                    $('#paymentModal').modal('hide');
                    invoicesTable.ajax.reload(); // Refresh invoice list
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
            console.error("Save payment error:", error, xhr.responseText);
            $('#savePaymentBtn').prop('disabled', false).html('<i class="fas fa-save"></i> Save Payment');
            Swal.fire({
                title: 'Error!',
                text: 'Failed to save payment: ' + error,
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    });
}

function updatePayment() {
    // Check if form is valid
    if (!$('#editPaymentForm')[0].checkValidity()) {
        // Trigger form validation
        $('#editPaymentForm').find(':input').each(function() {
            if ($(this).prop('required') && !$(this).val()) {
                $(this).addClass('is-invalid');
            }
        });
        return;
    }
    
    const formData = new FormData($('#editPaymentForm')[0]);
    const paymentAmount = parseFloat($('#edit_payment_amount').val()) || 0;
    const maxAmount = parseFloat($('#edit_payment_amount').attr('max')) || 0;
    
    console.log("Update Payment Amount:", paymentAmount);
    console.log("Max Amount:", maxAmount);
    
    // Validate payment amount
    if (paymentAmount <= 0) {
        Swal.fire({
            title: 'Invalid Amount!',
            text: 'Please enter a valid payment amount',
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        $('#edit_payment_amount').focus().addClass('is-invalid');
        return;
    }
    
    if (paymentAmount > maxAmount) {
        Swal.fire({
            title: 'Overpayment!',
            text: 'Payment amount exceeds remaining balance. Maximum allowed: Rs. ' + 
                  maxAmount.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}),
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        $('#edit_payment_amount').focus().addClass('is-invalid');
        return;
    }
    
    // Validate required fields based on payment method
    const paymentMethod = $('#edit_payment_method').val();
    let valid = true;
    let errorMessage = '';
    let errorField = null;
    
    switch(paymentMethod) {
        case 'Bank Transfer':
            if (!$('input[name="bank_name"]').val()) {
                valid = false;
                errorMessage = 'Bank Name is required for Bank Transfer';
                errorField = $('input[name="bank_name"]');
            } else if (!$('input[name="account_no"]').val()) {
                valid = false;
                errorMessage = 'Account Number is required for Bank Transfer';
                errorField = $('input[name="account_no"]');
            } else if (!$('input[name="reference_no"]').val()) {
                valid = false;
                errorMessage = 'Reference Number is required for Bank Transfer';
                errorField = $('input[name="reference_no"]');
            }
            break;
        case 'Cheque':
            if (!$('input[name="cheque_no"]').val()) {
                valid = false;
                errorMessage = 'Cheque Number is required for Cheque';
                errorField = $('input[name="cheque_no"]');
            } else if (!$('input[name="cheque_bank_name"]').val()) {
                valid = false;
                errorMessage = 'Bank Name is required for Cheque';
                errorField = $('input[name="cheque_bank_name"]');
            } else if (!$('input[name="cheque_date"]').val()) {
                valid = false;
                errorMessage = 'Cheque Date is required for Cheque';
                errorField = $('input[name="cheque_date"]');
            }
            break;
        case 'Credit Card':
        case 'Debit Card':
            if (!$('input[name="card_reference_no"]').val()) {
                valid = false;
                errorMessage = 'Reference Number is required for ' + paymentMethod;
                errorField = $('input[name="card_reference_no"]');
            }
            break;
        case 'Digital Wallet':
            if (!$('input[name="wallet_reference_no"]').val()) {
                valid = false;
                errorMessage = 'Reference ID is required for Digital Wallet';
                errorField = $('input[name="wallet_reference_no"]');
            }
            break;
    }
    
    if (!valid) {
        Swal.fire({
            title: 'Validation Error!',
            text: errorMessage,
            icon: 'warning',
            confirmButtonText: 'OK'
        }).then(() => {
            if (errorField) {
                errorField.focus().addClass('is-invalid');
            }
        });
        return;
    }
    
    // Disable update button
    $('#updatePaymentBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');
    
    console.log("Submitting update payment form...");
    
    $.ajax({
        url: '<?php echo base_url(); ?>Disinvoice/UpdateInvoicePayment',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
            console.log("Update payment response:", response);
            
            $('#updatePaymentBtn').prop('disabled', false).html('<i class="fas fa-save"></i> Update Payment');
            
            if(response.success) {
                Swal.fire({
                    title: 'Success!',
                    text: response.message,
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(() => {
                    $('#editPaymentModal').modal('hide');
                    
                    // Refresh Payment Summary (invoice list table)
                    invoicesTable.ajax.reload();
                    
                    // Reload payment history and summary in modal if still open
                    const invoiceId = $('#paymentInvoiceId').val();
                    if ($('#paymentModal').is(':visible') && invoiceId) {
                        const currentPage = $('#paymentPaginationLinks .page-item.active .page-link').data('page') || 1;
                        loadPaymentHistory(invoiceId, currentPage);
                        
                        // Reload payment summary in modal
                        $.ajax({
                            url: '<?php echo base_url(); ?>Disinvoice/GetInvoicePaymentDetails',
                            type: 'GET',
                            data: { invoice_id: invoiceId },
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
        error: function(xhr, status, error) {
            console.error("Update payment error:", error, xhr.responseText);
            $('#updatePaymentBtn').prop('disabled', false).html('<i class="fas fa-save"></i> Update Payment');
            Swal.fire({
                title: 'Error!',
                text: 'Failed to update payment: ' + error,
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    });
}

// ==================================================
// EDIT PAYMENT MODAL - FIXED VERSION
// ==================================================

function editPayment(paymentId) {
    console.log("Loading payment for edit:", paymentId);
    
    // Clear any previous form data
    $('#editPaymentForm')[0].reset();
    $('.is-invalid').removeClass('is-invalid');
    
    // Show loading
    $('#editPaymentModalLabel').html('<i class="fas fa-spinner fa-spin mr-2"></i>Loading Payment Details...');
    
    $.ajax({
        url: '<?php echo base_url(); ?>Disinvoice/EditInvoicePayment',
        type: 'POST',
        data: { payment_id: paymentId },
        dataType: 'json',
        beforeSend: function() {
            showLoading('Loading payment details...');
        },
        success: function(response) {
            hideLoading();
            
            console.log("Edit payment response:", response);
            
            if(response.success && response.payment) {
                const payment = response.payment;
                
                // Populate basic form fields
                $('#editPaymentId').val(payment.inpayment_id);
                $('#editInvoiceId').val(payment.disinvoice_id);
                $('#edit_payment_date').val(payment.payment_date);
                $('#edit_payment_method').val(payment.payment_method);
                $('#edit_payment_amount').val(payment.payment_amount);
                $('#edit_paid_by').val(payment.paid_by || '');
                $('#edit_remarks').val(payment.remarks || '');
                
                // Store original payment data for method-specific fields
                window.currentPaymentData = {
                    bank_name: payment.bank_name || '',
                    account_no: payment.account_no || '',
                    reference_no: payment.reference_no || '',
                    cheque_no: payment.cheque_no || '',
                    cheque_date: payment.cheque_date || '',
                    card_holder: payment.card_holder || '',
                    wallet_id: payment.wallet_id || ''
                };
                
                console.log("Current payment data:", window.currentPaymentData);
                
                // Load max payment amount
                const invoiceId = $('#paymentInvoiceId').val();
                $.ajax({
                    url: '<?php echo base_url(); ?>Disinvoice/GetInvoicePaymentDetails',
                    type: 'GET',
                    data: { invoice_id: invoiceId },
                    dataType: 'json',
                    success: function(invoiceResponse) {
                        if(invoiceResponse.success) {
                            const maxAmount = invoiceResponse.payment_summary.remaining_balance + parseFloat(payment.payment_amount);
                            $('#edit_payment_amount').attr('max', maxAmount);
                            $('#editMaxPaymentHint').text('Maximum: Rs. ' + parseFloat(maxAmount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                        }
                    }
                });
                
                // Update payment method fields and show modal
                updateEditPaymentMethodFields();
                $('#editPaymentModal').modal('show');
                $('#editPaymentModalLabel').html('<i class="fas fa-edit mr-2"></i>Edit Payment');
                
                // Populate existing data after fields are created
                setTimeout(() => {
                    populateEditPaymentFields(payment.payment_method);
                }, 500);
                
            } else {
                Swal.fire({
                    title: 'Error!',
                    text: response.message || 'Failed to load payment details',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        },
        error: function(xhr, status, error) {
            hideLoading();
            console.error('Error loading payment:', error, xhr.responseText);
            Swal.fire({
                title: 'Error!',
                text: 'Failed to load payment details: ' + error,
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    });
}

function populateEditPaymentFields(paymentMethod) {
    if (!window.currentPaymentData) return;
    
    console.log("Populating fields for method:", paymentMethod);
    console.log("Current data:", window.currentPaymentData);
    
    switch(paymentMethod) {
        case 'Bank Transfer':
            $('input[name="bank_name"]').val(window.currentPaymentData.bank_name || '');
            $('input[name="account_no"]').val(window.currentPaymentData.account_no || '');
            $('input[name="reference_no"]').val(window.currentPaymentData.reference_no || '');
            break;
            
        case 'Cheque':
            $('input[name="cheque_no"]').val(window.currentPaymentData.cheque_no || '');
            $('input[name="cheque_bank_name"]').val(window.currentPaymentData.bank_name || '');
            if (window.currentPaymentData.cheque_date) {
                $('input[name="cheque_date"]').val(window.currentPaymentData.cheque_date);
            }
            break;
            
        case 'Credit Card':
        case 'Debit Card':
            $('input[name="card_holder_name"]').val(window.currentPaymentData.card_holder || '');
            $('input[name="card_reference_no"]').val(window.currentPaymentData.reference_no || '');
            break;
            
        case 'Digital Wallet':
            $('input[name="wallet_reference_no"]').val(window.currentPaymentData.wallet_id || '');
            break;
    }
}

// ==================================================
// FIXED EVENT LISTENERS
// ==================================================

// Remove previous event listeners and add new ones
$(document).off('click', '#savePaymentBtn').on('click', '#savePaymentBtn', savePayment);
$(document).off('click', '#updatePaymentBtn').on('click', '#updatePaymentBtn', updatePayment);

// Clear form validation on input
$(document).on('input', 'input, select, textarea', function() {
    $(this).removeClass('is-invalid');
});

// Payment method change - populate fields for edit modal
$('#edit_payment_method').on('change', function() {
    const method = $(this).val();
    updateEditPaymentMethodFields();
    
    // After fields are created, populate with existing data if available
    setTimeout(() => {
        populateEditPaymentFields(method);
    }, 300);
});

// Initialize when modal opens
$('#editPaymentModal').on('shown.bs.modal', function() {
    const method = $('#edit_payment_method').val();
    if (method && window.currentPaymentData) {
        populateEditPaymentFields(method);
    }
});



// ==================================================
// HELPER FUNCTIONS
// ==================================================

function showToast(message, type = 'info') {
    // Create toast container if not exists
    if (!$('#toastContainer').length) {
        $('body').append('<div id="toastContainer" style="position: fixed; top: 20px; right: 20px; z-index: 9999;"></div>');
    }
    
    // Determine toast class
    let toastClass = 'bg-primary';
    let icon = 'info-circle';
    
    switch(type) {
        case 'success':
            toastClass = 'bg-success';
            icon = 'check-circle';
            break;
        case 'error':
            toastClass = 'bg-danger';
            icon = 'exclamation-circle';
            break;
        case 'warning':
            toastClass = 'bg-warning';
            icon = 'exclamation-triangle';
            break;
        case 'info':
        default:
            toastClass = 'bg-info';
            icon = 'info-circle';
    }
    
    // Create toast
    let toastId = 'toast-' + Date.now();
    let toast = `
        <div id="${toastId}" class="toast ${toastClass} text-white" role="alert" aria-live="assertive" aria-atomic="true" data-delay="3000">
            <div class="toast-header ${toastClass} text-white">
                <i class="fas fa-${icon} mr-2"></i>
                <strong class="mr-auto">Notification</strong>
                <button type="button" class="ml-2 mb-1 close text-white" data-dismiss="toast" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="toast-body">
                ${message}
            </div>
        </div>
    `;
    
    // Add toast to container
    $('#toastContainer').append(toast);
    
    // Show and auto-remove
    $('#' + toastId).toast('show');
    setTimeout(function() {
        $('#' + toastId).toast('dispose').remove();
    }, 3000);
}

function showLoading(message = 'Processing...') {
    // Create loading overlay if not exists
    if (!$('#loadingOverlay').length) {
        $('body').append(`
            <div id="loadingOverlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; display: flex; align-items: center; justify-content: center;">
                <div class="text-center">
                    <div class="spinner-border text-light" style="width: 3rem; height: 3rem;" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <div class="mt-3 text-white">${message}</div>
                </div>
            </div>
        `);
    } else {
        $('#loadingOverlay').show();
    }
}

function hideLoading() {
    $('#loadingOverlay').hide();
}

// ==================================================
// EVENT LISTENERS
// ==================================================

// Payment button click event
$(document).on('click', '.btn-payment', function() {
    const invoiceId = $(this).data('id');
    const invoiceNo = $(this).data('number');
    showPaymentModal(invoiceId, invoiceNo);
});

// Payment method change events
$('#payment_method').on('change', updatePaymentMethodFields);
$('#edit_payment_method').on('change', updateEditPaymentMethodFields);

// Payment history pagination
$(document).on('click', '.page-link', function(e) {
    e.preventDefault();
    const page = $(this).data('page');
    const invoiceId = $('#paymentInvoiceId').val();
    if (page && invoiceId) {
        loadPaymentHistory(invoiceId, page);
    }
});

// Payment history action buttons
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

// Save payment button
$('#savePaymentBtn').on('click', savePayment);

// Update payment button
$('#updatePaymentBtn').on('click', updatePayment);

// Auto-apply filters when Enter key is pressed in search
$('#globalSearch').keypress(function(e) {
    if (e.which == 13) {
        applyFilters();
    }
});

// Auto-apply filters when dropdown changes
$('#filterPaymentStatus, #filterInvoiceStatus').on('change', function() {
    applyFilters();
});

// Auto-apply filters when date inputs change (with slight delay)
$('#dateFrom, #dateTo').on('change', function() {
    clearTimeout(window.dateFilterTimeout);
    window.dateFilterTimeout = setTimeout(applyFilters, 500);
});

// Auto-refresh every 30 seconds
setInterval(function() {
    if ($('#invoicesTable').is(':visible')) {
        refreshTable();
    }
}, 30000);

// Initialize default dates
if (!$('#dateTo').val()) {
    $('#dateTo').val('<?php echo date('Y-m-d'); ?>');
}
</script>

<style>
.dataTables_wrapper {
    padding: 10px 0;
}

.dataTables_length select {
    width: 70px;
    display: inline-block;
}

.table th {
    font-size: 0.85rem;
    font-weight: 600;
    border-top: none;
}

.table td {
    font-size: 0.85rem;
    vertical-align: middle;
}

.card {
    border: 1px solid rgba(0,0,0,.125);
}

.badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
}

.btn-group-sm > .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
    margin: 0 1px;
}

/* Action buttons specific */
.btn-group-sm > .btn {
    min-width: 32px;
}

/* Hover effects */
.table-hover tbody tr:hover {
    background-color: rgba(0,123,255,.05);
}

/* Status colors */
.badge-danger { background-color: #dc3545; }
.badge-warning { background-color: #ffc107; color: #212529; }
.badge-success { background-color: #28a745; }
.badge-info { background-color: #17a2b8; }
.badge-secondary { background-color: #6c757d; }

/* Card border colors */
.border-left-primary { border-left: 4px solid #007bff !important; }
.border-left-success { border-left: 4px solid #28a745 !important; }
.border-left-warning { border-left: 4px solid #ffc107 !important; }
.border-left-info { border-left: 4px solid #17a2b8 !important; }

/* Toast styling */
.toast {
    min-width: 300px;
    margin-bottom: 10px;
    box-shadow: 0 0.25rem 0.75rem rgba(0,0,0,.1);
}

/* Modal styling */
.modal-sm {
    max-width: 400px;
}

/* Payment modal specific */
#paymentSummary h4 {
    font-size: 1.1rem;
    margin-bottom: 0;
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

/* Payment history actions */
#paymentHistoryTable .btn-group-sm > .btn {
    padding: 0.2rem 0.3rem;
    margin: 0 1px;
}

#paymentHistoryTable .btn-group-sm > .btn i {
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

/* Payment method fields */
#paymentMethodFields .form-group,
#editPaymentMethodFields .form-group {
    margin-bottom: 0.5rem;
}

/* Progress bars for payment status */
.payment-progress {
    height: 20px;
    margin-bottom: 5px;
}

.payment-progress-bar {
    transition: width 0.6s ease;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .btn-group {
        margin-top: 10px;
    }
    
    .table-responsive {
        font-size: 0.8rem;
    }
    
    .dataTables_length,
    .dataTables_filter {
        float: none !important;
        text-align: left !important;
        margin-bottom: 10px;
    }
    
    .toast {
        min-width: 250px;
        font-size: 0.9rem;
    }
    
    /* Payment modal responsive */
    #paymentSummary .col-md-3 {
        margin-bottom: 10px;
    }
    
    #paymentMethodFields .row > div,
    #editPaymentMethodFields .row > div {
        margin-bottom: 10px;
    }
    
    /* Action buttons responsive */
    .btn-group-sm > .btn {
        padding: 0.2rem 0.4rem;
        margin: 1px;
    }
    
    /* Hide some action buttons on mobile */
    .btn-group-sm > .btn:nth-child(3),
    .btn-group-sm > .btn:nth-child(4) {
        display: none;
    }
}

/* Loading overlay */
#loadingOverlay {
    z-index: 9999;
}

/* Select2 customization */
.select2-container--bootstrap4 .select2-selection--single {
    height: calc(1.5em + .5rem + 2px) !important;
    padding: .25rem .5rem !important;
    font-size: .875rem !important;
    line-height: 1.5 !important;
}

.select2-container--bootstrap4 .select2-selection--single .select2-selection__arrow {
    height: calc(1.5em + .5rem + 2px) !important;
}

/* Print specific styles */
@media print {
    .btn-group,
    .dataTables_length,
    .dataTables_filter,
    .dataTables_paginate,
    .card-header .text-right {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    .table th,
    .table td {
        border: 1px solid #dee2e6 !important;
    }



/* Add validation styles */
.is-invalid {
    border-color: #dc3545 !important;
    padding-right: calc(1.5em + .75rem);
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right calc(.375em + .1875rem) center;
    background-size: calc(.75em + .375rem) calc(.75em + .375rem);
}

.is-invalid:focus {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

/* Make sure buttons are properly sized */
#savePaymentBtn, #updatePaymentBtn {
    min-width: 120px;
}

/* Modal button spacing */
.modal-footer .btn {
    margin-left: 5px;
}



</style>
<?php include "include/footer.php"; ?>
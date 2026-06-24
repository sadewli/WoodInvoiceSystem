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
                            <span>MS - TS DISPATCH SYSTEM</span>
                        </h1>
                        <div class="small text-muted mt-1">
                            <i class="fas fa-shipping-fast"></i> New Dispatch - Create Dispatch Order
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white py-2">
                        <h6 class="mb-0">
                            <i class="fas fa-truck-loading mr-2"></i>NEW DISPATCH ORDER
                        </h6>
                    </div>
                    <div class="card-body p-2">
                        <!-- Dispatch Information Section -->
                        <div class="card mb-3 border-primary">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-info-circle mr-2 text-primary"></i>📋 DISPATCH INFORMATION</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6" style="display: none;">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Dispatch No:</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" id="dispatch_no" readonly>
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary" type="button" onclick="generateDispatchNo()">
                                                        <i class="fas fa-sync-alt"></i> Generate
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Dispatch Date: <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" id="dispatch_date" value="<?php echo date('Y-m-d'); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Customer: <span class="text-danger">*</span></label>
                                            <select class="form-control select2" id="customer_id" required>
                                                <option value="">Select Customer</option>
                                                <?php foreach($customers->result() as $customer): ?>
                                                    <option value="<?php echo $customer->idtbl_customer_master; ?>">
                                                        <?php echo $customer->customer_name; ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">PO Orders (Inquiry Based):</label>
                                            
                                            <!-- Date Based Filter for PO Orders -->
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" id="dateBasedFilterPO" onchange="toggleDateFilterPO()">
                                                <label class="form-check-label font-weight-bold text-primary" for="dateBasedFilterPO">
                                                    <i class="fas fa-calendar-check"></i> Date Based Filter (po_date)
                                                </label>
                                            </div>
                                            
                                            <!-- Date Selector for PO Orders (Hidden by default) -->
                                            <div id="dateFilterContainerPO" class="mb-2" style="display: none;">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">
                                                            <i class="fas fa-calendar-alt"></i> PO Date:
                                                        </span>
                                                    </div>
                                                    <input type="date" class="form-control" id="filter_date_po" value="<?php echo date('Y-m-d'); ?>">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-outline-secondary" type="button" onclick="applyDateFilterPO()">
                                                            <i class="fas fa-filter"></i> Apply
                                                        </button>
                                                    </div>
                                                </div>
                                                <small class="form-text text-muted">
                                                    <i class="fas fa-info-circle"></i> Filters tbl_po_order.po_date
                                                </small>
                                            </div>
                                            
                                            <div class="input-group">
                                                <select class="form-control select2" id="po_order_id" multiple="multiple" disabled>
                                                    <option value="">Select Active PO Order(s)</option>
                                                </select>
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-success" type="button" onclick="loadPOOrderData()" id="loadPOOrderBtn" disabled>
                                                        <i class="fas fa-plus"></i> Load Items
                                                    </button>
                                                </div>
                                            </div>
                                            <small class="form-text text-muted" id="poOrderInfoText">
                                                <i class="fas fa-info-circle"></i> From tbl_po_order (status = 1 or 5)
                                            </small>
                                            <div id="selectedPOOrders" class="mt-1 small"></div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">PO References (Delivery Order Based):</label>
                                            
                                            <!-- Date Based Checkbox -->
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" id="dateBasedFilterPRef" onchange="toggleDateFilterPRef()">
                                                <label class="form-check-label font-weight-bold text-primary" for="dateBasedFilterPRef">
                                                    <i class="fas fa-calendar-check"></i> Date Based Filter (item_date)
                                                </label>
                                            </div>
                                            
                                            <!-- Date Selector (Hidden by default) -->
                                            <div id="dateFilterContainerPRef" class="mb-2" style="display: none;">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">
                                                            <i class="fas fa-calendar-alt"></i> Item Date:
                                                        </span>
                                                    </div>
                                                    <input type="date" class="form-control" id="filter_date_pref" value="<?php echo date('Y-m-d'); ?>">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-outline-secondary" type="button" onclick="applyDateFilterPRef()">
                                                            <i class="fas fa-filter"></i> Apply
                                                        </button>
                                                    </div>
                                                </div>
                                                <small class="form-text text-muted">
                                                    <i class="fas fa-info-circle"></i> Filters tbl_delivery_porder_detail.item_date
                                                </small>
                                            </div>
                                            
                                            <!-- PO Reference Select Box -->
                                            <div class="input-group">
                                                <select class="form-control select2" id="porder_id" multiple="multiple" disabled>
                                                    <option value="">Select PO Reference(s)</option>
                                                </select>
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-info" type="button" onclick="viewPOrderDetails()" id="viewPOBtn" disabled>
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <button class="btn btn-outline-success" type="button" onclick="loadPOData()" id="loadPOBtn" disabled>
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <small class="form-text text-muted" id="porderInfoText">
                                                <i class="fas fa-info-circle"></i> From tbl_delivery_porder (status=3, confirmedstatus=1)
                                            </small>
                                            <div id="selectedPORefs" class="mt-1 small"></div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Vehicle No:</label>
                                            <input type="text" class="form-control" id="vehicle_no" placeholder="Enter vehicle number">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Driver Name:</label>
                                            <input type="text" class="form-control" id="driver_name" placeholder="Enter driver name">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Remarks:</label>
                                            <textarea class="form-control" id="remarks" rows="2" placeholder="Enter any remarks"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Dispatch Items Table -->
                        <div class="card mb-3 border-success">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h6 class="mb-0"><i class="fas fa-boxes mr-2 text-success"></i>📦 DISPATCH ITEMS</h6>
                                <div class="d-flex align-items-center">
                                    <button class="btn btn-warning btn-sm mr-2" onclick="clearDispatchItems()">
                                        <i class="fas fa-redo mr-1"></i> Restart
                                    </button>
                                    <button class="btn btn-success btn-sm mr-2" onclick="saveDispatch()">
                                        <i class="fas fa-save mr-1"></i> Save Dispatch
                                    </button>
                                    <button class="btn btn-danger btn-sm mr-2" onclick="clearDispatchForm()">
                                        <i class="fas fa-times mr-1"></i> Cancel
                                    </button>
                                    <small class="mr-2">Page:</small>
                                    <select class="form-control form-control-sm mr-2" id="pageSize" style="width: 70px;">
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                    </select>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="selectAllItems">
                                    <label class="form-check-label font-weight-bold" for="selectAllItems">
                                        Select All Items
                                    </label>
                                </div>
                                
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover">
                                        <thead class="thead-light">
                                            <tr>
                                                <th width="4%"></th>
                                                <th width="4%">#</th>
                                                <th width="14%">Pallet Name/Size</th>
                                                <th width="8%">Scheduled Qty</th>
                                                <th width="10%">Source</th>
                                                <th width="10%">Date Status</th>
                                                <th width="14%">Stock Location</th>
                                                <th width="14%">Delivery Location</th>
                                                <th width="10%">Dispatch Qty</th>
                                                <th width="6%">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="dispatchItemsBody"></tbody>
                                    </table>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <div class="small text-muted" id="itemsInfo">Showing 0 to 0 of 0 entries</div>
                                        <div class="small text-info" id="selectedItemsInfo">Selected: 0 items</div>
                                        <div class="small text-success" id="stockInfo">
                                            <i class="fas fa-box-open"></i> Stock loaded from tbl_finish_stock
                                        </div>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <nav aria-label="Items pagination">
                                            <ul class="pagination pagination-sm justify-content-end mb-0" id="itemsPagination"></ul>
                                        </nav>
                                    </div>
                                </div>
                                <div class="text-center" id="noDispatchItems">
                                    <p class="text-muted">No dispatch items loaded. Select PO order(s) and click "Load Items" button.</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Dispatch Summary -->
                        <div class="card border-info">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-chart-bar mr-2 text-info"></i>📈 DISPATCH SUMMARY</h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-md-2">
                                        <div class="card bg-light">
                                            <div class="card-body">
                                                <h6 class="card-title">Total Items</h6>
                                                <h2 id="summaryTotalItems" class="text-primary">0</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="card bg-light">
                                            <div class="card-body">
                                                <h6 class="card-title">Total Quantity</h6>
                                                <h2 id="summaryTotalQty" class="text-danger">0</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="card bg-light">
                                            <div class="card-body">
                                                <h6 class="card-title">PO Orders</h6>
                                                <h2 id="summaryPOOrdersCount" class="text-info">0</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="card bg-light">
                                            <div class="card-body">
                                                <h6 class="card-title">PO References</h6>
                                                <h2 id="summaryPORefsCount" class="text-warning">0</h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="card bg-light">
                                            <div class="card-body">
                                                <h6 class="card-title">Customer</h6>
                                                <h6 id="summaryCustomer" class="text-success">-</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="card bg-light">
                                            <div class="card-body">
                                                <h6 class="card-title">Dispatch Date</h6>
                                                <h6 id="summaryDispatchDate" class="text-success"><?php echo date('Y-m-d'); ?></h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="alert alert-light">
                                            <h6><i class="fas fa-clipboard-check mr-2"></i>Dispatch Sources:</h6>
                                            <p class="mb-1"><strong>PO Orders:</strong> <span id="summaryPOOrders" class="badge badge-info">None</span></p>
                                            <p class="mb-1"><strong>PO References:</strong> <span id="summaryPORefs" class="badge badge-warning">None</span></p>
                                            <p class="mb-1"><strong>PO Orders Date Filter:</strong> <span id="summaryDateFilterPO" class="badge badge-secondary">Disabled</span></p>
                                            <p class="mb-0"><strong>PO Refs Date Filter:</strong> <span id="summaryDateFilterPRef" class="badge badge-secondary">Disabled</span></p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="alert alert-light">
                                            <h6><i class="fas fa-database mr-2"></i>Stock Information:</h6>
                                            <p class="mb-1"><strong>Stock Source:</strong> <code>tbl_finish_stock</code></p>
                                            <p class="mb-1"><strong>All Stock Verified:</strong> <span id="stockVerified" class="badge badge-success">Yes</span></p>
                                            <p class="mb-0" id="insufficientStockAlert" style="display: none;">
                                                <i class="fas fa-exclamation-triangle text-warning"></i> 
                                                <strong>Stock Check:</strong> Some items have insufficient stock
                                            </p>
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

<!-- PO Details Modal -->
<div class="modal fade" id="porderDetailsModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-file-invoice mr-2"></i>PO REFERENCE DETAILS</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="porder-header mb-3">
                    <h6 class="font-weight-bold" id="poNumber"></h6>
                    <p class="mb-1" id="poDate"></p>
                    <p class="mb-1" id="poCustomer"></p>
                    <p class="mb-1" id="poStatus"></p>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Pallet Type</th>
                                <th>Size</th>
                                <th>Order Qty</th>
                                <th>Dispatched</th>
                                <th>Balance</th>
                                <th>Delivery Location</th>
                                <th>Date Status</th>
                                <th>Item Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="porderDetailsBody"></tbody>
                    </table>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        
                    </div>
                    <div class="col-md-6">
                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle"></i> Note:</h6>
                            <p class="mb-0 small">Delivery location is pre-selected from PO item configuration.</p>
                        </div>
                    </div>
                </div>
                <div class="text-center" id="noPOrderDetails">
                    <p class="text-muted">No PO reference details found.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Date Change Modal -->
<div class="modal fade" id="dateChangeModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title"><i class="fas fa-calendar-edit mr-2"></i>Change Delivery Date</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <strong>Important:</strong> Changing date will update date_status to "02 = Changed" and save to tbl_delivery_porder_changed_date
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">Item Details:</label>
                            <div id="dateChangeItemDetails" class="border p-2 bg-light"></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">Current Date:</label>
                            <input type="text" class="form-control" id="currentDate" readonly>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Current Status:</label>
                            <div id="currentStatus" class="border p-2 bg-light"></div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">New Date: <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="newDate" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">Reason for Change:</label>
                            <textarea class="form-control" id="dateChangeReason" rows="3" placeholder="Enter reason for date change..."></textarea>
                        </div>
                    </div>
                </div>
                
                <!-- Date Change History -->
                <div class="mt-3">
                    <h6><i class="fas fa-history mr-2"></i>Date Change History</h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Original Date</th>
                                    <th>Changed Date</th>
                                    <th>Changed By</th>
                                    <th>Date Changed</th>
                                    <th>Reason</th>
                                </tr>
                            </thead>
                            <tbody id="dateChangeHistoryBody"></tbody>
                        </table>
                    </div>
                    <div class="text-center" id="noDateHistory">
                        <p class="text-muted">No date change history found.</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning" onclick="saveDateChange()">
                    <i class="fas fa-save mr-1"></i> Save Date Change
                </button>
            </div>
        </div>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>

<!-- Select2 CSS & JS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- SweetAlert2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Global variables
let dispatchItems = [];
let currentPage = 1;
let pageSize = 10;
let customerDeliveryLocations = [];
let selectedPOOrders = [];
let selectedPORefs = [];
let isDateBasedFilterPO = false;
let isDateBasedFilterPRef = false;
let currentDateChangeItemId = null;
let currentPOrderId = null;

// Helper function to format date
function formatDate(dateString) {
    if (!dateString) return '';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-GB'); // DD/MM/YYYY format
}

// Helper function to get status text
function getStatusText(status) {
    const statusMap = {
        1: 'Active',
        2: 'Inactive',
        3: 'Processing',
        4: 'Dispatched',
        5: 'Completed',
        6: 'Cancelled',
        7: 'Deleted'
    };
    return statusMap[status] || 'Unknown';
}

// Helper function to get date status text
function getDateStatusText(status) {
    const statusMap = {
        1: '01 = Active',
        2: '02 = Changed',
        3: '03 = Deleted'
    };
    return statusMap[status] || 'Unknown';
}

$(document).ready(function() {
    $('.select2').select2({ width: '100%' });
    
    // Initialize multiple select for PO orders and references
    $('#po_order_id').select2({
        placeholder: "Select Active PO Order(s)",
        allowClear: true,
        width: '100%'
    });
    
    $('#porder_id').select2({
        placeholder: "Select PO Reference(s)",
        allowClear: true,
        width: '100%'
    });
    
    generateDispatchNo();
    $('#dispatch_date').val('<?php echo date("Y-m-d"); ?>');
    $('#summaryDispatchDate').text('<?php echo date("Y-m-d"); ?>');
    $('#filter_date_po').val('<?php echo date("Y-m-d"); ?>');
    $('#filter_date_pref').val('<?php echo date("Y-m-d"); ?>');
    
    $('#customer_id').on('change', function() {
        const customerId = $(this).val();
        if (customerId) {
            if (isDateBasedFilterPO) {
                loadPOOrdersWithDate();
            } else {
                loadPOOrders(customerId);
            }
            
            if (isDateBasedFilterPRef) {
                loadDeliveryPOrdersWithDate();
            } else {
                loadDeliveryPOrders(customerId);
            }
            
            loadCustomerDeliveryLocations(customerId);
            $('#po_order_id').prop('disabled', false);
            $('#porder_id').prop('disabled', false);
            const customerName = $('#customer_id option:selected').text();
            $('#summaryCustomer').text(customerName);
            dispatchItems = [];
            updateDispatchItemsTable();
            updateSummary();
        } else {
            $('#po_order_id').val('').prop('disabled', true);
            $('#porder_id').val('').prop('disabled', true);
            $('#loadPOOrderBtn').prop('disabled', true);
            $('#viewPOBtn').prop('disabled', true);
            $('#loadPOBtn').prop('disabled', true);
            $('#summaryCustomer').text('-');
            $('#summaryPOOrders').text('None');
            $('#summaryPORefs').text('None');
            dispatchItems = [];
            updateDispatchItemsTable();
            updateSummary();
        }
    });
    
    $('#po_order_id').on('change', function() {
        const poOrderIds = $(this).val();
        $('#loadPOOrderBtn').prop('disabled', !poOrderIds || poOrderIds.length === 0);
        selectedPOOrders = poOrderIds || [];
        updateSelectedPOOrdersDisplay();
        updateSummaryDisplay();
    });
    
    $('#porder_id').on('change', function() {
        const porderIds = $(this).val();
        $('#viewPOBtn').prop('disabled', !porderIds || porderIds.length === 0);
        $('#loadPOBtn').prop('disabled', !porderIds || porderIds.length === 0);
        selectedPORefs = porderIds || [];
        updateSelectedPORefsDisplay();
        updateSummaryDisplay();
    });
    
    $('#dispatch_date').on('change', function() {
        const dispatchDate = $(this).val();
        $('#summaryDispatchDate').text(dispatchDate);
    });
    
    $('#vehicle_no').on('change', function() {
        const vehicleNo = $(this).val();
        $('#summaryVehicle').text(vehicleNo || 'Not set');
    });
    
    $('#filter_date_po').on('change', function() {
        if (isDateBasedFilterPO) {
            applyDateFilterPO();
        }
    });
    
    $('#filter_date_pref').on('change', function() {
        if (isDateBasedFilterPRef) {
            applyDateFilterPRef();
        }
    });
    
    $('#pageSize').on('change', function() {
        pageSize = parseInt($(this).val());
        currentPage = 1;
        updateDispatchItemsTable();
    });
    
    $('#selectAllItems').on('change', function() {
        const isChecked = $(this).prop('checked');
        dispatchItems.forEach(item => item.selected = isChecked);
        updateDispatchItemsTable();
        updateSelectedItemsInfo();
    });
});

// ========== DATE FILTER FUNCTIONS ==========

function toggleDateFilterPO() {
    isDateBasedFilterPO = $('#dateBasedFilterPO').prop('checked');
    const $dateContainer = $('#dateFilterContainerPO');
    const customerId = $('#customer_id').val();
    
    if (isDateBasedFilterPO) {
        $dateContainer.slideDown();
        $('#summaryDateFilterPO').removeClass('badge-secondary').addClass('badge-primary').text('Enabled');
        
        // Clear existing PO orders when enabling date filter
        $('#po_order_id').val('').trigger('change');
        
        if (customerId) {
            loadPOOrdersWithDate();
        } else {
            $('#poOrderInfoText').html('<i class="fas fa-exclamation-triangle text-warning"></i> Please select a customer first');
        }
    } else {
        $dateContainer.slideUp();
        $('#summaryDateFilterPO').removeClass('badge-primary').addClass('badge-secondary').text('Disabled');
        
        // Reload without date filter
        if (customerId) {
            loadPOOrders(customerId);
        }
    }
}

function applyDateFilterPO() {
    const selectedDate = $('#filter_date_po').val();
    if (selectedDate && isDateBasedFilterPO) {
        loadPOOrdersWithDate(selectedDate);
    }
}

function toggleDateFilterPRef() {
    isDateBasedFilterPRef = $('#dateBasedFilterPRef').prop('checked');
    const $dateContainer = $('#dateFilterContainerPRef');
    const customerId = $('#customer_id').val();
    
    if (isDateBasedFilterPRef) {
        $dateContainer.slideDown();
        $('#summaryDateFilterPRef').removeClass('badge-secondary').addClass('badge-primary').text('Enabled');
        
        // Clear existing PO references when enabling date filter
        $('#porder_id').val('').trigger('change');
        
        if (customerId) {
            loadDeliveryPOrdersWithDate();
        } else {
            $('#porderInfoText').html('<i class="fas fa-exclamation-triangle text-warning"></i> Please select a customer first');
        }
    } else {
        $dateContainer.slideUp();
        $('#summaryDateFilterPRef').removeClass('badge-primary').addClass('badge-secondary').text('Disabled');
        
        // Reload without date filter
        if (customerId) {
            loadDeliveryPOrders(customerId);
        }
    }
}

function applyDateFilterPRef() {
    const selectedDate = $('#filter_date_pref').val();
    if (selectedDate && isDateBasedFilterPRef) {
        loadDeliveryPOrdersWithDate(selectedDate);
    }
}

// ========== HELPER FUNCTIONS ==========

function generateDispatchNo() {
    $.ajax({
        url: '<?php echo base_url(); ?>Dispatch/GenerateDispatchNo',
        type: 'POST',
        dataType: 'json',
        success: function(response) {
            if (response.success) $('#dispatch_no').val(response.dispatch_no);
        }
    });
}

function loadCustomerDeliveryLocations(customerId) {
    $.ajax({
        url: '<?php echo base_url(); ?>Dispatch/GetCustomerDeliveryLocations',
        type: 'POST',
        data: { customer_id: customerId },
        dataType: 'json',
        success: function(response) {
            customerDeliveryLocations = response.success ? response.data : [];
            if (customerDeliveryLocations.length > 0) {
                const defaultLocation = customerDeliveryLocations.find(loc => loc.is_default == 1);
                const locationText = defaultLocation ? 
                    `${customerDeliveryLocations.length} delivery locations available (Default: ${defaultLocation.location_name})` :
                    `${customerDeliveryLocations.length} delivery locations available`;
                $('#customerDeliveryLocationsInfo').remove();
                $('#customer_id').parent().append(`
                    <small id="customerDeliveryLocationsInfo" class="form-text text-success">
                        <i class="fas fa-map-marker-alt"></i> ${locationText}
                    </small>
                `);
            } else {
                $('#customerDeliveryLocationsInfo').remove();
                $('#customer_id').parent().append(`
                    <small id="customerDeliveryLocationsInfo" class="form-text text-warning">
                        <i class="fas fa-exclamation-triangle"></i> No delivery locations found for this customer
                    </small>
                `);
            }
        }
    });
}

function getLocationText(location) {
    let text = location.location_name;
    if (location.address_line_01 && location.address_line_01 !== '-') text += `, ${location.address_line_01}`;
    if (location.city && location.city !== '-') text += `, ${location.city}`;
    if (location.is_default == 1) text += ' (Default)';
    return text;
}

// ========== PO ORDERS (INQUIRY BASED) FUNCTIONS ==========

function loadPOOrders(customerId) {
    $.ajax({
        url: '<?php echo base_url(); ?>Dispatch/GetPOOrders',
        type: 'POST',
        data: { customer_id: customerId },
        dataType: 'json',
        success: function(response) {
            const $select = $('#po_order_id');
            $select.empty();
            
            if (response.success && response.data.length > 0) {
                response.data.forEach(function(po) {
                    $select.append(new Option(po.display_text, po.idtbl_po_order));
                });
                $('#poOrderInfoText').html('<i class="fas fa-info-circle"></i> From tbl_po_order (status = 1 or 5)');
            } else {
                $select.append(new Option('No active PO orders found', ''));
                $('#poOrderInfoText').html('<i class="fas fa-exclamation-triangle text-warning"></i> No active PO orders available');
            }
            
            selectedPOOrders = [];
            $select.val(null).trigger('change');
            $('#loadPOOrderBtn').prop('disabled', true);
            updateSelectedPOOrdersDisplay();
        }
    });
}

function loadPOOrdersWithDate(selectedDate = null) {
    const customerId = $('#customer_id').val();
    if (!customerId) {
        $('#poOrderInfoText').html('<i class="fas fa-exclamation-triangle text-warning"></i> Please select a customer first');
        return;
    }
    
    if (!selectedDate) {
        selectedDate = $('#filter_date_po').val() || '<?php echo date("Y-m-d"); ?>';
    }
    
    $.ajax({
        url: '<?php echo base_url(); ?>Dispatch/GetPOOrdersByDate',
        type: 'POST',
        data: {
            customer_id: customerId,
            selected_date: selectedDate
        },
        dataType: 'json',
        beforeSend: function() {
            $('#po_order_id').html('<option value="">Loading...</option>').prop('disabled', true);
        },
        success: function(response) {
            const $select = $('#po_order_id');
            $select.empty();
            
            if (response.success && response.data.length > 0) {
                response.data.forEach(function(po) {
                    $select.append(new Option(po.display_text, po.idtbl_po_order));
                });
                $('#poOrderInfoText').html(`
                    <i class="fas fa-info-circle"></i> 
                    Filtered by po_date: ${selectedDate} (${response.count} PO orders)
                `);
            } else {
                $select.append(new Option('No PO orders found for selected date', ''));
                $('#poOrderInfoText').html(`
                    <i class="fas fa-exclamation-triangle text-warning"></i> 
                    No PO orders found for po_date: ${selectedDate}
                `);
            }
            
            $select.prop('disabled', false);
            selectedPOOrders = [];
            $select.val(null).trigger('change');
            $('#loadPOOrderBtn').prop('disabled', true);
            updateSelectedPOOrdersDisplay();
        },
        error: function() {
            const $select = $('#po_order_id');
            $select.empty().append(new Option('Error loading data', '')).prop('disabled', false);
        }
    });
}

// ========== PO REFERENCES (DELIVERY ORDER BASED) FUNCTIONS ==========

function loadDeliveryPOrders(customerId) {
    $.ajax({
        url: '<?php echo base_url(); ?>Dispatch/GetDeliveryPOrders',
        type: 'POST',
        data: { customer_id: customerId },
        dataType: 'json',
        beforeSend: function() {
            $('#porder_id').html('<option value="">Loading...</option>').prop('disabled', true);
        },
        success: function(response) {
            const $select = $('#porder_id');
            $select.empty();
            
            if (response.success && response.data.length > 0) {
                response.data.forEach(function(porder) {
                    // Show both status and confirmedstatus in display
                    $select.append(new Option(
                        porder.display_text, 
                        porder.idtbl_delivery_porder
                    ));
                });
                $('#porderInfoText').html('<i class="fas fa-info-circle"></i> From tbl_delivery_porder (status=3, confirmedstatus=1)');
            } else {
                $select.append(new Option('No PO references found', ''));
                $('#porderInfoText').html('<i class="fas fa-exclamation-triangle text-warning"></i> No confirmed PO references available (status=3, confirmedstatus=1)');
            }
            
            $select.prop('disabled', false);
            selectedPORefs = [];
            $select.val(null).trigger('change');
            $('#viewPOBtn').prop('disabled', true);
            $('#loadPOBtn').prop('disabled', true);
            updateSelectedPORefsDisplay();
        }
    });
}

function loadDeliveryPOrdersWithDate(selectedDate = null) {
    const customerId = $('#customer_id').val();
    if (!customerId) {
        $('#porderInfoText').html('<i class="fas fa-exclamation-triangle text-warning"></i> Please select a customer first');
        return;
    }
    
    if (!selectedDate) {
        selectedDate = $('#filter_date_pref').val() || '<?php echo date("Y-m-d"); ?>';
    }
    
    $.ajax({
        url: '<?php echo base_url(); ?>Dispatch/GetDeliveryPOrdersByDate',
        type: 'POST',
        data: {
            customer_id: customerId,
            selected_date: selectedDate
        },
        dataType: 'json',
        beforeSend: function() {
            $('#porder_id').html('<option value="">Loading...</option>').prop('disabled', true);
        },
        success: function(response) {
            const $select = $('#porder_id');
            $select.empty();
            
            if (response.success && response.data.length > 0) {
                response.data.forEach(function(porder) {
                    $select.append(new Option(porder.display_text, porder.idtbl_delivery_porder));
                });
                $('#porderInfoText').html(`
                    <i class="fas fa-info-circle"></i> 
                    Filtered by item_date: ${selectedDate} (${response.count} PO references, status=3, confirmedstatus=1)
                `);
            } else {
                $select.append(new Option('No PO references found for selected date', ''));
                $('#porderInfoText').html(`
                    <i class="fas fa-exclamation-triangle text-warning"></i> 
                    No PO references found for item_date: ${selectedDate} (status=3, confirmedstatus=1)
                `);
            }
            
            $select.prop('disabled', false);
            selectedPORefs = [];
            $select.val(null).trigger('change');
            $('#viewPOBtn').prop('disabled', true);
            $('#loadPOBtn').prop('disabled', true);
            updateSelectedPORefsDisplay();
        },
        error: function() {
            const $select = $('#porder_id');
            $select.empty().append(new Option('Error loading data', '')).prop('disabled', false);
        }
    });
}

// ========== DISPLAY FUNCTIONS ==========

function updateSelectedPOOrdersDisplay() {
    const $display = $('#selectedPOOrders');
    $display.empty();
    
    if (selectedPOOrders.length === 0) {
        $display.html('<span class="text-muted">No PO orders selected</span>');
        return;
    }
    
    let html = '<span class="font-weight-bold text-primary">Selected: </span>';
    selectedPOOrders.forEach((id, index) => {
        const option = $('#po_order_id option[value="' + id + '"]').text();
        const poNo = option.split(' - ')[0];
        html += `<span class="badge badge-info mr-1 mb-1">${poNo}</span>`;
    });
    html += `<span class="ml-2 text-success">${selectedPOOrders.length} PO order(s)</span>`;
    
    $display.html(html);
}

function updateSelectedPORefsDisplay() {
    const $display = $('#selectedPORefs');
    $display.empty();
    
    if (selectedPORefs.length === 0) {
        $display.html('<span class="text-muted">No PO references selected</span>');
        return;
    }
    
    let html = '<span class="font-weight-bold text-primary">Selected: </span>';
    selectedPORefs.forEach((id, index) => {
        const option = $('#porder_id option[value="' + id + '"]').text();
        const poNo = option.split(' - ')[0];
        html += `<span class="badge badge-warning mr-1 mb-1">${poNo}</span>`;
    });
    html += `<span class="ml-2 text-success">${selectedPORefs.length} PO reference(s)</span>`;
    
    $display.html(html);
}

function updateSummaryDisplay() {
    $('#summaryPOOrdersCount').text(selectedPOOrders.length);
    $('#summaryPORefsCount').text(selectedPORefs.length);
    
    let poOrdersText = selectedPOOrders.length > 0 ? 
        `${selectedPOOrders.length} order(s)` : 'None';
    let poRefsText = selectedPORefs.length > 0 ? 
        `${selectedPORefs.length} reference(s)` : 'None';
    
    $('#summaryPOOrders').text(poOrdersText);
    $('#summaryPORefs').text(poRefsText);
}

// ========== LOAD ITEMS FUNCTIONS ==========

function loadPOOrderData() {
    if (!selectedPOOrders || selectedPOOrders.length === 0) {
        Swal.fire('Error!', 'Please select at least one PO order', 'error');
        return;
    }
    
    Swal.fire({
        title: 'Loading PO Order Items...',
        html: `<div class="text-left">
            <p><strong>Loading items from ${selectedPOOrders.length} PO order(s)</strong></p>
            <p><i class="fas fa-spinner fa-spin"></i> Please wait while we fetch items...</p>
        </div>`,
        allowOutsideClick: false,
        showConfirmButton: false
    });
    
    let allItems = [];
    let completedRequests = 0;
    
    selectedPOOrders.forEach((poOrderId, index) => {
        $.ajax({
            url: '<?php echo base_url(); ?>Dispatch/GetPODetails',
            type: 'POST',
            data: { po_order_id: poOrderId },
            dataType: 'json',
            success: function(response) {
                completedRequests++;
                
                if (response.success && response.data) {
                    const itemsData = response.data;
                    itemsData.forEach(item => {
                        let stockLocations = [];
                        if (item.stock_locations) {
                            const locationStrings = item.stock_locations.split('|');
                            locationStrings.forEach(locStr => {
                                if (locStr.trim()) {
                                    const match = locStr.match(/(.*?)\s*\((\d+)\)/);
                                    if (match) stockLocations.push({
                                        location_name: match[1].trim(),
                                        available_qty: parseInt(match[2]),
                                        location_id: 0
                                    });
                                }
                            });
                        }
                        
                        allItems.push({
                            id: 'PO-' + item.idtbl_po_order_items + '-' + poOrderId,
                            po_order_id: poOrderId,
                            po_order_item_id: item.idtbl_po_order_items,
                            pallet_type_id: item.pallet_type_id,
                            pallet_name: item.pallet_name,
                            length: item.length,
                            width: item.width,
                            scheduled_qty: parseInt(item.requested_qty) || 0,
                            available_qty: parseInt(item.available_qty) || 0,
                            dispatch_qty: Math.min(parseInt(item.requested_qty) || 0, parseInt(item.available_qty) || 0),
                            selected_location_id: '',
                            selected_location_name: '',
                            stock_locations: stockLocations,
                            delivery_location_id: item.delivery_location_id,
                            delivery_location_name: item.delivery_location_name || '',
                            delivery_location_editable: true,
                            source: 'po_order',
                            source_po_id: poOrderId,
                            date_status: 1, // Active by default for PO orders
                            selected: true,
                            dispatch_status: 'pending',
                            status: 1
                        });
                    });
                }
                
                if (completedRequests === selectedPOOrders.length) {
                    Swal.close();
                    
                    if (allItems.length > 0) {
                        dispatchItems = allItems;
                        getStockLocationsForItems();
                        updateDispatchItemsTable();
                        
                        Swal.fire({
                            title: 'PO Items Loaded! ✅',
                            html: `<div class="text-left">
                                <p><strong>Loaded ${allItems.length} items from ${selectedPOOrders.length} PO order(s)</strong></p>
                                <div class="alert alert-success mt-2">
                                    <i class="fas fa-check-circle"></i> 
                                    <strong>Multiple PO Support:</strong> You can dispatch items from multiple PO orders in one dispatch
                                </div>
                            </div>`,
                            icon: 'success',
                            timer: 3000,
                            showConfirmButton: false
                        });
                    } else {
                        Swal.fire({
                            title: 'No Items Found',
                            html: `<div class="text-left"><p>No items found in the selected PO orders.</p></div>`,
                            icon: 'warning',
                            showConfirmButton: true
                        });
                    }
                }
            },
            error: function() {
                completedRequests++;
                if (completedRequests === selectedPOOrders.length) {
                    Swal.fire('Error!', 'Failed to load some PO items', 'error');
                }
            }
        });
    });
}

function loadPOData() {
    if (!selectedPORefs || selectedPORefs.length === 0) {
        Swal.fire('Error!', 'Please select at least one PO reference', 'error');
        return;
    }
    
    const dispatchDate = isDateBasedFilterPRef ? $('#filter_date_pref').val() : $('#dispatch_date').val();
    const useDateFilter = isDateBasedFilterPRef;
    
    Swal.fire({
        title: 'Loading PO Reference Data...',
        html: `<div class="text-left">
            <p><strong>Loading items from ${selectedPORefs.length} PO reference(s)</strong></p>
            <p><i class="fas fa-calendar-alt"></i> Date Filter: ${useDateFilter ? 'ENABLED (' + dispatchDate + ')' : 'DISABLED (All items)'}</p>
            <p><i class="fas fa-info-circle"></i> ${useDateFilter ? 'Loading only items matching the selected date' : 'Loading all active items (date not checked)'}</p>
            <p><i class="fas fa-spinner fa-spin"></i> Fetching scheduled items...</p>
        </div>`,
        allowOutsideClick: false,
        showConfirmButton: false
    });
    
    let allItems = [];
    let completedRequests = 0;
    
    selectedPORefs.forEach((porderId, index) => {
        $.ajax({
            url: '<?php echo base_url(); ?>Dispatch/GetDeliveryPOrderItemsForDispatch',
            type: 'POST',
            data: { 
                porder_id: porderId, 
                dispatch_date: dispatchDate,
                use_date_filter: useDateFilter ? 1 : 0
            },
            dataType: 'json',
            success: function(response) {
                completedRequests++;
                
                if (response.success && response.data.length > 0) {
                    response.data.forEach(item => {
                        let stockLocations = [];
                        if (item.stock_locations) {
                            const locationStrings = item.stock_locations.split('|');
                            locationStrings.forEach(locStr => {
                                if (locStr.trim()) {
                                    const match = locStr.match(/(.*?)\s*\((\d+)\)/);
                                    if (match) stockLocations.push({
                                        location_name: match[1].trim(),
                                        available_qty: parseInt(match[2]),
                                        location_id: 0
                                    });
                                }
                            });
                        }
                        
                        allItems.push({
                            id: 'PREF-' + item.idtbl_delivery_porder_detail + '-' + porderId,
                            porder_id: porderId,
                            po_order_item_id: item.idtbl_delivery_porder_detail,
                            pallet_type_id: item.pallet_type_id,
                            pallet_name: item.pallet_name,
                            length: item.length,
                            width: item.width,
                            scheduled_qty: parseInt(item.quantity) || 0,
                            available_qty: parseInt(item.available_qty) || 0,
                            dispatch_qty: Math.min(parseInt(item.quantity) || 0, parseInt(item.available_qty) || 0),
                            selected_location_id: '',
                            selected_location_name: '',
                            stock_locations: stockLocations,
                            delivery_location_id: item.delivery_location_id || '',
                            delivery_location_name: item.delivery_location_full_name || '',
                            delivery_location_editable: true,
                            source: 'po_reference',
                            source_porder_id: porderId,
                            date_status: parseInt(item.date_status) || 1,
                            item_date: item.item_date || '',
                            selected: true,
                            dispatch_status: 'pending',
                            status: parseInt(item.status) || 1
                        });
                    });
                }
                
                if (completedRequests === selectedPORefs.length) {
                    Swal.close();
                    
                    if (allItems.length > 0) {
                        // Merge with existing items
                        dispatchItems = [...dispatchItems, ...allItems];
                        getStockLocationsForItems();
                        updateDispatchItemsTable();
                        
                        Swal.fire({
                            title: 'Success! ✅',
                            html: `<div class="text-left">
                                <p><strong>Loaded ${allItems.length} items from ${selectedPORefs.length} PO reference(s)</strong></p>
                                <div class="alert ${useDateFilter ? 'alert-info' : 'alert-warning'} mt-2">
                                    <i class="fas fa-info-circle"></i> 
                                    <strong>Date Filter:</strong> ${useDateFilter ? 
                                        'ENABLED - Only items matching date: ' + dispatchDate : 
                                        'DISABLED - All active items loaded'}
                                </div>
                                <p class="small text-muted">
                                    <i class="fas fa-database"></i> 
                                    Items saved to tbl_dispatch_master, details updated in tbl_delivery_porder_detail
                                </p>
                            </div>`,
                            icon: 'success',
                            timer: 3000,
                            showConfirmButton: false
                        });
                    } else {
                        Swal.fire({
                            title: 'No Items Found',
                            html: `<div class="text-left">
                                <p><strong>No items found matching your criteria:</strong></p>
                                <ul>
                                    <li>PO References: ${selectedPORefs.length}</li>
                                    <li>Date Filter: ${useDateFilter ? 'Enabled (' + dispatchDate + ')' : 'Disabled'}</li>
                                    <li>Status: Not dispatched (status != 4)</li>
                                </ul>
                                <p class="text-info">Try changing the date or disable date filter.</p>
                            </div>`,
                            icon: 'info',
                            showConfirmButton: true
                        });
                    }
                }
            },
            error: function() {
                completedRequests++;
                if (completedRequests === selectedPORefs.length) {
                    Swal.fire('Error!', 'Failed to load some PO data', 'error');
                }
            }
        });
    });
}

// ========== DISPATCH ITEMS TABLE FUNCTIONS ==========

function updateDispatchItemsTable() {
    const $body = $('#dispatchItemsBody');
    $body.empty();
    const startIndex = (currentPage - 1) * pageSize;
    const endIndex = Math.min(startIndex + pageSize, dispatchItems.length);
    const paginatedData = dispatchItems.slice(startIndex, endIndex);
    
    if (paginatedData.length > 0) {
        paginatedData.forEach((item, index) => {
            const globalIndex = startIndex + index;
            let deliveryLocationOptions = '';
            if (customerDeliveryLocations.length > 0) {
                customerDeliveryLocations.forEach(location => {
                    const locationText = getLocationText(location);
                    const isSelected = item.delivery_location_id == location.id;
                    deliveryLocationOptions += `<option value="${location.id}" ${isSelected ? 'selected' : ''}>${locationText}</option>`;
                });
            }
            if (!item.delivery_location_id && customerDeliveryLocations.length > 0) {
                item.delivery_location_id = customerDeliveryLocations[0].id;
                item.delivery_location_name = getLocationText(customerDeliveryLocations[0]);
            }
            
            // Get source badge
            let sourceBadge = '';
            if (item.source === 'po_order') {
                const poOption = $('#po_order_id option[value="' + item.source_po_id + '"]').text();
                const poNo = poOption ? poOption.split(' - ')[0] : 'PO-' + item.source_po_id;
                sourceBadge = `<span class="badge badge-info">${poNo}</span>`;
            } else if (item.source === 'po_reference') {
                const poOption = $('#porder_id option[value="' + item.source_porder_id + '"]').text();
                const poNo = poOption ? poOption.split(' - ')[0] : 'REF-' + item.source_porder_id;
                sourceBadge = `<span class="badge badge-warning">${poNo}</span>`;
            }
            
            // Date status badge - Show code and text
            const dateStatusBadge = item.date_status === 2 ? 
                `<span class="badge badge-warning" title="02 = Changed">
                    <i class="fas fa-calendar-times"></i> 02 = Changed
                </span>` : 
                `<span class="badge badge-success" title="01 = Active">
                    <i class="fas fa-calendar-check"></i> 01 = Active
                </span>`;
            
            // Date change button (only for PO references)
            const dateChangeButton = item.source === 'po_reference' ?
                `<button class="btn btn-sm btn-outline-warning" onclick="openDateChangeModal(${item.po_order_item_id}, '${item.pallet_name} (${item.length}×${item.width})', ${item.porder_id})" title="Change Date">
                    <i class="fas fa-calendar-edit"></i>
                </button>` : '';
            
            const row = `
                <tr class="${item.available_qty < item.dispatch_qty ? 'table-warning' : ''}">
                    <td><input type="checkbox" class="item-checkbox" data-index="${globalIndex}" ${item.selected ? 'checked' : ''} ${item.status === 3 ? 'disabled' : ''}></td>
                    <td>${globalIndex + 1}</td>
                    <td><strong>${item.pallet_name}</strong><br><small class="text-muted">${item.length}×${item.width}</small></td>
                    <td><span class="badge badge-primary">${item.scheduled_qty}</span></td>
                    <td>${sourceBadge}</td>
                    <td>${dateStatusBadge}</td>
                    <td>
                        <select class="form-control form-control-sm location-select" data-index="${globalIndex}" ${item.available_qty === 0 || item.status === 3 ? 'disabled' : ''}>
                            <option value="">Select Stock Location</option>
                            ${item.stock_locations ? item.stock_locations.map(loc => 
                                `<option value="${loc.location_id}" data-max="${loc.available_qty}" ${item.selected_location_id == loc.location_id ? 'selected' : ''}>
                                    ${loc.location_name} (${loc.available_qty})
                                </option>`).join('') : ''}
                        </select>
                    </td>
                    <td>
                        <select class="form-control form-control-sm delivery-location-select" data-index="${globalIndex}" ${item.status === 3 ? 'disabled' : ''}>
                            ${deliveryLocationOptions}
                        </select>
                        ${item.delivery_location_name ? `<small class="text-muted d-block mt-1"><i class="fas fa-info-circle"></i> PO Default: ${item.delivery_location_name}</small>` : ''}
                    </td>
                    <td>
                        <input type="number" class="form-control form-control-sm dispatch-qty" data-index="${globalIndex}" min="1" max="${Math.min(item.available_qty, item.scheduled_qty)}" value="${item.dispatch_qty || Math.min(item.available_qty, item.scheduled_qty)}" ${item.available_qty === 0 || item.status === 3 ? 'disabled' : ''}>
                        ${item.available_qty < item.scheduled_qty ? `<small class="text-muted d-block">Max: ${Math.min(item.available_qty, item.scheduled_qty)}</small>` : ''}
                    </td>
                    <td>${dateChangeButton}</td>
                </tr>
            `;
            $body.append(row);
        });
        $('#noDispatchItems').hide();
        $('.item-checkbox').on('change', function() {
            const index = $(this).data('index');
            dispatchItems[index].selected = $(this).prop('checked');
            updateSelectedItemsInfo();
        });
        $('.location-select').on('change', function() {
            const index = $(this).data('index');
            const locationId = $(this).val();
            const selectedOption = $(this).find('option:selected');
            const maxQty = selectedOption.data('max') || 0;
            dispatchItems[index].selected_location_id = locationId;
            dispatchItems[index].selected_location_name = selectedOption.text().split(' (')[0];
            const scheduledQty = dispatchItems[index].scheduled_qty;
            const actualMax = Math.min(maxQty, scheduledQty);
            $(`.dispatch-qty[data-index="${index}"]`).attr('max', actualMax).val(Math.min(dispatchItems[index].dispatch_qty || scheduledQty, actualMax));
            dispatchItems[index].dispatch_qty = parseInt($(`.dispatch-qty[data-index="${index}"]`).val()) || 0;
            updateSummary();
            checkStockSufficiency();
        });
        $('.delivery-location-select').on('change', function() {
            const index = $(this).data('index');
            const deliveryLocationId = $(this).val();
            dispatchItems[index].delivery_location_id = deliveryLocationId;
            if (deliveryLocationId) {
                const selectedLocation = customerDeliveryLocations.find(loc => loc.id == deliveryLocationId);
                if (selectedLocation) dispatchItems[index].delivery_location_name = getLocationText(selectedLocation);
            } else {
                dispatchItems[index].delivery_location_name = '';
            }
        });
        $('.dispatch-qty').on('change', function() {
            const index = $(this).data('index');
            const qty = parseInt($(this).val()) || 0;
            const maxQty = parseInt($(this).attr('max')) || 0;
            const scheduledQty = dispatchItems[index].scheduled_qty;
            if (qty < 1) $(this).val(1);
            if (qty > maxQty) $(this).val(maxQty);
            if (qty > scheduledQty) $(this).val(scheduledQty);
            dispatchItems[index].dispatch_qty = parseInt($(this).val()) || 0;
            updateSummary();
            checkStockSufficiency();
        });
        const totalItems = dispatchItems.length;
        const startItem = totalItems > 0 ? startIndex + 1 : 0;
        const endItem = totalItems > 0 ? endIndex : 0;
        $('#itemsInfo').text(`Showing ${startItem} to ${endItem} of ${totalItems} entries`);
        generatePagination(totalItems);
    } else {
        $('#noDispatchItems').show();
        $('#itemsInfo').text('Showing 0 to 0 of 0 entries');
        $('#itemsPagination').empty();
    }
    updateSummary();
    updateSelectedItemsInfo();
    checkStockSufficiency();
}

function getStockLocationsForItems() {
    if (dispatchItems.length === 0) return;
    const palletTypeIds = [...new Set(dispatchItems.map(item => item.pallet_type_id))];
    $.ajax({
        url: '<?php echo base_url(); ?>Dispatch/GetAvailableStock',
        type: 'POST',
        data: { pallet_type_id: 'all', location_id: 'all', search: '' },
        dataType: 'json',
        success: function(stockResponse) {
            if (stockResponse.success && stockResponse.data.length > 0) {
                const stockByPalletType = {};
                stockResponse.data.forEach(stock => {
                    if (!stockByPalletType[stock.pallet_type_id]) stockByPalletType[stock.pallet_type_id] = [];
                    stockByPalletType[stock.pallet_type_id].push({
                        location_id: stock.location_id,
                        location_name: stock.location_name,
                        available_qty: stock.available_qty
                    });
                });
                dispatchItems.forEach(item => {
                    if (stockByPalletType[item.pallet_type_id]) {
                        item.stock_locations = stockByPalletType[item.pallet_type_id];
                        item.available_qty = stockByPalletType[item.pallet_type_id].reduce((total, loc) => total + loc.available_qty, 0);
                        if (!item.selected_location_id && item.stock_locations.length > 0) {
                            item.selected_location_id = item.stock_locations[0].location_id;
                            item.selected_location_name = item.stock_locations[0].location_name;
                        }
                        if (item.dispatch_qty > item.available_qty) item.dispatch_qty = item.available_qty;
                    } else {
                        item.available_qty = 0;
                        item.dispatch_qty = 0;
                        item.stock_locations = [];
                    }
                });
                updateDispatchItemsTable();
                checkStockSufficiency();
            }
        }
    });
}

function generatePagination(totalItems) {
    const totalPages = Math.ceil(totalItems / pageSize);
    const $pagination = $('#itemsPagination');
    $pagination.empty();
    if (totalPages <= 1) return;
    const prevDisabled = currentPage === 1 ? 'disabled' : '';
    $pagination.append(`<li class="page-item ${prevDisabled}"><a class="page-link" href="#" onclick="changePage(${currentPage - 1})" ${prevDisabled}>&laquo;</a></li>`);
    const maxVisiblePages = 5;
    let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
    let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);
    if (endPage - startPage + 1 < maxVisiblePages) startPage = Math.max(1, endPage - maxVisiblePages + 1);
    if (startPage > 1) {
        $pagination.append(`<li class="page-item"><a class="page-link" href="#" onclick="changePage(1)">1</a></li>`);
        if (startPage > 2) $pagination.append('<li class="page-item disabled"><span class="page-link">...</span></li>');
    }
    for (let i = startPage; i <= endPage; i++) {
        const active = i === currentPage ? 'active' : '';
        $pagination.append(`<li class="page-item ${active}"><a class="page-link" href="#" onclick="changePage(${i})">${i}</a></li>`);
    }
    if (endPage < totalPages) {
        if (endPage < totalPages - 1) $pagination.append('<li class="page-item disabled"><span class="page-link">...</span></li>');
        $pagination.append(`<li class="page-item"><a class="page-link" href="#" onclick="changePage(${totalPages})">${totalPages}</a></li>`);
    }
    const nextDisabled = currentPage === totalPages ? 'disabled' : '';
    $pagination.append(`<li class="page-item ${nextDisabled}"><a class="page-link" href="#" onclick="changePage(${currentPage + 1})" ${nextDisabled}>&raquo;</a></li>`);
}

function changePage(page) {
    if (page < 1 || page > Math.ceil(dispatchItems.length / pageSize)) return;
    currentPage = page;
    updateDispatchItemsTable();
}

function checkStockSufficiency() {
    if (dispatchItems.length === 0) return;
    const insufficientItems = dispatchItems.filter(item => item.selected && item.available_qty < item.dispatch_qty);
    if (insufficientItems.length > 0) {
        $('#insufficientStockAlert').show();
        $('#stockVerified').removeClass('badge-success').addClass('badge-warning').text('No');
    } else {
        $('#insufficientStockAlert').hide();
        $('#stockVerified').removeClass('badge-warning').addClass('badge-success').text('Yes');
    }
}

function updateSelectedItemsInfo() {
    const selectedCount = dispatchItems.filter(item => item.selected).length;
    const totalItems = dispatchItems.length;
    $('#selectedItemsInfo').text(`Selected: ${selectedCount} of ${totalItems} items`);
    if (selectedCount === 0) {
        $('#selectAllItems').prop('checked', false);
        $('#selectAllItems').prop('indeterminate', false);
    } else if (selectedCount === totalItems) {
        $('#selectAllItems').prop('checked', true);
        $('#selectAllItems').prop('indeterminate', false);
    } else {
        $('#selectAllItems').prop('checked', false);
        $('#selectAllItems').prop('indeterminate', true);
    }
}

function updateSummary() {
    const selectedItems = dispatchItems.filter(item => item.selected);
    const totalItems = selectedItems.length;
    const totalQty = selectedItems.reduce((total, item) => total + (item.dispatch_qty || 0), 0);
    $('#summaryTotalItems').text(totalItems);
    $('#summaryTotalQty').text(totalQty);
}

// ========== PO REFERENCE DETAILS MODAL ==========

function viewPOrderDetails() {
    if (!selectedPORefs || selectedPORefs.length === 0) {
        Swal.fire('Error!', 'Please select at least one PO reference', 'error');
        return;
    }
    
    currentPOrderId = selectedPORefs[0];
    
    $.ajax({
        url: '<?php echo base_url(); ?>Dispatch/GetPOrderFullDetails',
        type: 'POST',
        data: { porder_id: currentPOrderId },
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                const po = response.data;
                const items = response.items || [];
                
                $('#porderDetailsModal .modal-title').html(`
                    <i class="fas fa-file-invoice mr-2"></i>
                    PO REFERENCE DETAILS (${selectedPORefs.length} selected)
                `);
                
                // FIX: Status display එක නිවැරදි කරන්න
                $('#poNumber').text('PO Reference: DPO-' + po.idtbl_delivery_porder + ' (1 of ' + selectedPORefs.length + ')');
                $('#poDate').text('Date: ' + po.podate);
                $('#poCustomer').text('Customer: ' + po.customer_name);
                
                // FIX: Master status display
                let masterStatusBadge = '';
                switch(parseInt(po.status)) {
                    case 1: masterStatusBadge = '<span class="badge badge-primary">Active</span>'; break;
                    case 2: masterStatusBadge = '<span class="badge badge-secondary">Inactive</span>'; break;
                    case 3: masterStatusBadge = '<span class="badge badge-info">Processing</span>'; break;
                    case 4: masterStatusBadge = '<span class="badge badge-warning">Dispatched</span>'; break;
                    case 5: masterStatusBadge = '<span class="badge badge-success">Completed</span>'; break;
                    case 6: masterStatusBadge = '<span class="badge badge-danger">Cancelled</span>'; break;
                    case 7: masterStatusBadge = '<span class="badge badge-dark">Deleted</span>'; break;
                    default: masterStatusBadge = '<span class="badge badge-secondary">Unknown</span>';
                }
                $('#poStatus').html('Status: ' + masterStatusBadge);
                
                const $body = $('#porderDetailsBody');
                $body.empty();
                
                if (items.length > 0) {
                    let totalItems = 0;
                    let totalQty = 0;
                    let totalDispatched = 0;
                    let totalBalance = 0;
                    
                    items.forEach(function(item, index) {
                        const deliveryLocation = item.delivery_location_full_name || (item.delivery_location_name || 'Not Set');
                        const dateStatusBadge = item.date_status === 2 ? 
                            `<span class="badge badge-warning">Changed</span>` : 
                            `<span class="badge badge-success">Active</span>`;
                        
                        // FIX: Item status display - එකටම තියෙන data එක භාවිතා කරන්න
                        const itemStatusBadge = `<span class="badge ${item.status_class || 'badge-primary'}">${item.status_display || 'Active'}</span>`;
                        
                        totalItems++;
                        totalQty += parseInt(item.quantity) || 0;
                        totalDispatched += parseInt(item.dispatched_qty) || 0;
                        totalBalance += parseInt(item.balance_qty) || 0;
                        
                        const row = `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${item.pallet_name}</td>
                                <td>${item.length}×${item.width}</td>
                                <td><span class="badge badge-primary">${item.quantity}</span></td>
                                <td>${item.dispatched_qty > 0 ? `<span class="badge badge-warning">${item.dispatched_qty} Dispatched</span>` : '<span class="badge badge-secondary">0</span>'}</td>
                                <td>${item.balance_qty > 0 ? `<span class="badge badge-info">${item.balance_qty}</span>` : '<span class="badge badge-success">0</span>'}</td>
                                <td><small>${deliveryLocation}</small>${item.address_line_01 && item.address_line_01 !== '-' ? `<br><small class="text-muted">${item.address_line_01}</small>` : ''}</td>
                                <td>${dateStatusBadge}</td>
                                <td>${item.item_date || '-'}</td>
                                <td>${itemStatusBadge}</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-warning" onclick="openDateChangeModalFromDetails(${item.idtbl_delivery_porder_detail}, '${item.pallet_name} (${item.length}×${item.width})', ${currentPOrderId})" title="Edit Date">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                        $body.append(row);
                    });
                    
                    $('#noPOrderDetails').hide();
                    
                    // FIX: Summary එක update කරන්න
                    $('#poTotalItems').text(totalItems);
                    $('#poTotalQty').text(totalQty);
                    $('#poDispatchedQty').text(totalDispatched);
                    $('#poBalanceQty').text(totalBalance);
                    
                } else {
                    $('#noPOrderDetails').show();
                }
                
                
                
                $('#porderDetailsModal').modal('show');
            } else {
                Swal.fire('Error!', 'Failed to load PO details', 'error');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading PO details:', error);
            Swal.fire('Error!', 'Failed to load PO details: ' + error, 'error');
        }
    });
}

function getDeliveryPOStatusBadge(status) {
    const statusNum = parseInt(status);
    switch(statusNum) {
        case 1: return '<span class="badge badge-primary">Active</span>';
        case 2: return '<span class="badge badge-secondary">Inactive</span>';
        case 3: return '<span class="badge badge-info">Processing</span>';
        case 4: return '<span class="badge badge-warning">Dispatched</span>';
        case 5: return '<span class="badge badge-success">Completed</span>';
        case 6: return '<span class="badge badge-danger">Cancelled</span>';
        case 7: return '<span class="badge badge-dark">Deleted</span>';
        default: return '<span class="badge badge-secondary">Unknown</span>';
    }
}

function getDeliveryItemStatusBadge(status) {
    const statusNum = parseInt(status);
    switch(statusNum) {
        case 1: return '<span class="badge badge-primary">Active</span>';
        case 2: return '<span class="badge badge-success">Completed</span>';
        case 3: return '<span class="badge badge-info">Dispatched</span>';
        case 4: return '<span class="badge badge-danger">Cancelled</span>';
        case 5: return '<span class="badge badge-dark">Deleted</span>';
        default: return '<span class="badge badge-secondary">Active</span>';
    }
}

function openDateChangeModalFromDetails(itemId, itemDetails, porderId) {
    currentDateChangeItemId = itemId;
    currentPOrderId = porderId;
    
    // Set item details
    $('#dateChangeItemDetails').html(itemDetails);
    
    // Set current date from the item
    $.ajax({
        url: '<?php echo base_url(); ?>Dispatch/GetDeliveryPOrderItemDate',
        type: 'POST',
        data: { delivery_porder_detail_id: itemId },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                $('#currentDate').val(response.item_date);
                $('#newDate').val(response.item_date);
                
                const statusText = getDateStatusText(response.date_status);
                const statusClass = response.date_status === 2 ? 'badge-warning' : 'badge-success';
                $('#currentStatus').html(`
                    <span class="badge ${statusClass}">${statusText}</span>
                `);
            }
        }
    });
    
    $('#dateChangeReason').val('');
    
    // Load date change history
    loadDateChangeHistory(itemId);
    
    $('#dateChangeModal').modal('show');
    $('#porderDetailsModal').modal('hide');
}

function openDateChangeModal(itemId, itemDetails, porderId) {
    currentDateChangeItemId = itemId;
    currentPOrderId = porderId;
    
    // Set item details
    $('#dateChangeItemDetails').html(itemDetails);
    
    // Set current date
    const currentDate = isDateBasedFilterPRef ? $('#filter_date_pref').val() : $('#dispatch_date').val();
    $('#currentDate').val(currentDate);
    $('#newDate').val(currentDate);
    $('#dateChangeReason').val('');
    
    // Get current status from the item in dispatchItems array
    const currentItem = dispatchItems.find(item => item.po_order_item_id == itemId);
    if (currentItem) {
        const statusText = getDateStatusText(currentItem.date_status);
        const statusClass = currentItem.date_status === 2 ? 'badge-warning' : 'badge-success';
        $('#currentStatus').html(`
            <span class="badge ${statusClass}">${statusText}</span>
        `);
    }
    
    // Load date change history
    loadDateChangeHistory(itemId);
    
    $('#dateChangeModal').modal('show');
}

function loadDateChangeHistory(itemId) {
    $.ajax({
        url: '<?php echo base_url(); ?>Dispatch/GetDeliveryPOrderDateHistory',
        type: 'POST',
        data: { delivery_porder_detail_id: itemId },
        dataType: 'json',
        success: function(response) {
            const $body = $('#dateChangeHistoryBody');
            $body.empty();
            
            if (response.success && response.data.length > 0) {
                $('#noDateHistory').hide();
                response.data.forEach(function(history, index) {
                    const row = `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${history.original_date}</td>
                            <td>${history.changed_date}</td>
                            <td>${history.changed_by_name || 'System'}</td>
                            <td>${history.insertdatetime}</td>
                            <td><small>${history.reason || '-'}</small></td>
                        </tr>
                    `;
                    $body.append(row);
                });
            } else {
                $('#noDateHistory').show();
            }
        }
    });
}

function saveDateChange() {
    const newDate = $('#newDate').val();
    const reason = $('#dateChangeReason').val();
    const dispatchId = $('#dispatch_id') ? $('#dispatch_id').val() : null;
    
    if (!newDate) {
        Swal.fire('Error!', 'Please select a new date!', 'error');
        return;
    }
    
    Swal.fire({
        title: 'Confirm Date Change',
        html: `<div class="text-left">
            <p><strong>Are you sure you want to change the date?</strong></p>
            <p>Old Date: ${$('#currentDate').val()}</p>
            <p>New Date: ${newDate}</p>
            <p class="text-danger"><i class="fas fa-exclamation-triangle"></i> <strong>Important:</strong> This will update date_status to "02 = Changed"</p>
            <p class="text-warning">This action cannot be undone!</p>
        </div>`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#ffc107',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Change Date'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading state
            Swal.fire({
                title: 'Updating Date...',
                text: 'Please wait...',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => Swal.showLoading()
            });
            
            console.log('Sending AJAX request with data:', {
                delivery_porder_detail_id: currentDateChangeItemId,
                new_date: newDate,
                dispatch_id: dispatchId,
                reason: reason
            });
            
            $.ajax({
                url: '<?php echo base_url(); ?>Dispatch/UpdateDeliveryPOrderDate',
                type: 'POST',
                data: {
                    delivery_porder_detail_id: currentDateChangeItemId,
                    new_date: newDate,
                    dispatch_id: dispatchId,
                    reason: reason
                },
                dataType: 'json',
                success: function(response) {
                    console.log('AJAX Response:', response);
                    
                    if (response.success) {
                        Swal.fire({
                            title: 'Date Changed! ✅',
                            html: `<div class="text-left">
                                <p><strong>Date successfully updated!</strong></p>
                                <p>Original: ${response.original_date}</p>
                                <p>New: ${response.new_date}</p>
                                <p class="text-warning"><i class="fas fa-exclamation-triangle"></i> 
                                    <strong>Date status updated to: 02 = Changed</strong></p>
                                <p class="text-info"><i class="fas fa-database"></i> 
                                    Record saved to tbl_delivery_porder_changed_date table</p>
                            </div>`,
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            $('#dateChangeModal').modal('hide');
                            
                            // Update the item in dispatchItems array
                            const itemIndex = dispatchItems.findIndex(item => item.po_order_item_id == currentDateChangeItemId);
                            if (itemIndex !== -1) {
                                dispatchItems[itemIndex].date_status = 2; // Changed
                                dispatchItems[itemIndex].item_date = newDate; // Update date
                                updateDispatchItemsTable();
                            }
                            
                            // Refresh the PO references list if date based filter is enabled
                            if (isDateBasedFilterPRef) {
                                loadDeliveryPOrdersWithDate(newDate);
                            }
                            
                            // Re-open PO details modal if it was open
                            if (currentPOrderId) {
                                setTimeout(() => {
                                    viewPOrderDetails();
                                }, 500);
                            }
                        });
                    } else {
                        Swal.fire({
                            title: 'Update Failed!',
                            html: `<div class="text-left">
                                <p><strong>Error updating date:</strong></p>
                                <p class="text-danger">${response.message}</p>
                                <p class="text-info"><i class="fas fa-info-circle"></i> Please check the console for details.</p>
                            </div>`,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.log('AJAX Error:', {
                        xhr: xhr,
                        status: status,
                        error: error,
                        responseText: xhr.responseText
                    });
                    
                    Swal.fire({
                        title: 'Server Error!',
                        html: `<div class="text-left">
                            <p><strong>Failed to update date:</strong></p>
                            <p class="text-danger">${error}</p>
                            <p>Status: ${xhr.status}</p>
                            <p class="text-info"><i class="fas fa-info-circle"></i> Please check browser console for details.</p>
                        </div>`,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        }
    });
}

// ========== STATUS UPDATE FUNCTIONS ==========

function updatePOrderStatus(porderIds) {
    $.ajax({
        url: '<?php echo base_url(); ?>Dispatch/UpdatePOrderStatus',
        type: 'POST',
        data: { 
            porder_ids: porderIds.join(','),
            new_status: 4 // Dispatched
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                console.log('PO References status updated to 4 (Dispatched)');
            }
        }
    });
}

function updatePOOrderStatus(poOrderIds) {
    $.ajax({
        url: '<?php echo base_url(); ?>Dispatch/UpdatePOOrderStatus',
        type: 'POST',
        data: { 
            po_order_ids: poOrderIds.join(','),
            new_status: 6 // Dispatch
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                console.log('PO Orders status updated to 6 (Dispatch)');
            }
        }
    });
}

// ========== DISPATCH SAVE FUNCTIONS ==========

function clearDispatchItems() {
    if (dispatchItems.length === 0) {
        Swal.fire('Info', 'No items to clear', 'info');
        return;
    }
    Swal.fire({
        title: 'Clear Items?',
        text: 'This will clear all loaded dispatch items. Continue?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Clear Items',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            dispatchItems = [];
            currentPage = 1;
            updateDispatchItemsTable();
            updateSummary();
            Swal.fire('Cleared!', 'All items have been cleared', 'success');
        }
    });
}

function saveDispatch() {
    if (!$('#customer_id').val()) {
        Swal.fire('Error!', 'Please select a customer!', 'error');
        return;
    }
    if (!$('#dispatch_date').val()) {
        Swal.fire('Error!', 'Dispatch date is required!', 'error');
        return;
    }
    const selectedItems = dispatchItems.filter(item => item.selected);
    if (selectedItems.length === 0) {
        Swal.fire({
            title: 'No Items Selected!',
            text: 'Do you want to save dispatch without any items?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Save Without Items',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) proceedWithSave([]);
        });
        return;
    }
    const validationErrors = [];
    selectedItems.forEach((item, index) => {
        if (!item.selected_location_id) validationErrors.push(`Item ${index + 1}: Please select a stock location`);
        if (!item.delivery_location_id) validationErrors.push(`Item ${index + 1}: Delivery location is required`);
        if (item.dispatch_qty < 1) validationErrors.push(`Item ${index + 1}: Dispatch quantity must be at least 1`);
        if (item.dispatch_qty > item.available_qty) validationErrors.push(`Item ${index + 1}: Dispatch quantity (${item.dispatch_qty}) exceeds available stock (${item.available_qty})`);
    });
    if (validationErrors.length > 0) {
        Swal.fire({
            title: 'Validation Errors!',
            html: `<div class="text-left"><p>The following errors were found:</p><ul class="text-danger">${validationErrors.map(error => `<li>${error}</li>`).join('')}</ul></div>`,
            icon: 'error',
            width: 600
        });
        return;
    }
    const insufficientItems = selectedItems.filter(item => item.dispatch_qty > item.available_qty);
    if (insufficientItems.length > 0) {
        Swal.fire({
            title: 'Insufficient Stock!',
            html: `<div class="text-left"><p>The following items have insufficient stock:</p><ul class="text-warning">${insufficientItems.map(item => `<li>${item.pallet_name}: Available ${item.available_qty}, Requested ${item.dispatch_qty}</li>`).join('')}</ul><p>Please adjust the dispatch quantities.</p></div>`,
            icon: 'warning',
            width: 600
        });
        return;
    }
    proceedWithSave(selectedItems);
}

function proceedWithSave(selectedItems) {
    if (!$('#dispatch_no').val()) {
        generateDispatchNo();
        setTimeout(() => saveDispatchToServer(selectedItems), 500);
        return;
    }
    saveDispatchToServer(selectedItems);
}

function saveDispatchToServer(selectedItems) {
    const dispatchData = {
        dispatch_no: $('#dispatch_no').val(),
        dispatch_date: $('#dispatch_date').val(),
        customer_id: $('#customer_id').val(),
        inquiry_id: $('#inquiry_id').val() || '',
        po_order_id: selectedPOOrders.join(','), // Comma separated PO order IDs
        porder_id: selectedPORefs.join(','), // Comma separated PO reference IDs
        vehicle_no: $('#vehicle_no').val(),
        driver_name: $('#driver_name').val(),
        remarks: $('#remarks').val(),
        date_based_filter_po: isDateBasedFilterPO ? 1 : 0,
        filter_date_po: isDateBasedFilterPO ? $('#filter_date_po').val() : null,
        date_based_filter_pref: isDateBasedFilterPRef ? 1 : 0,
        filter_date_pref: isDateBasedFilterPRef ? $('#filter_date_pref').val() : null
    };
    
    const dispatchItemsData = selectedItems.map(item => ({
        pallet_type_id: item.pallet_type_id,
        location_id: item.selected_location_id,
        delivery_location_id: item.delivery_location_id,
        pallet_name: item.pallet_name,
        location_name: item.selected_location_name,
        delivery_location_name: item.delivery_location_name,
        length: item.length,
        width: item.width,
        quantity: item.dispatch_qty,
        scheduled_qty: item.scheduled_qty,
        source: item.source,
        source_po_id: item.source_po_id || null,
        source_porder_id: item.source_porder_id || null,
        po_order_item_id: item.po_order_item_id || null,
        item_date: item.item_date || null,
        date_status: item.date_status || 1
    }));
    
    Swal.fire({
        title: 'Saving Dispatch...',
        html: `<div class="text-left">
            <p><strong>Saving to database:</strong></p>
            <p>Dispatch No: ${dispatchData.dispatch_no}</p>
            <p>Items: ${selectedItems.length}</p>
            <p>PO Orders: ${selectedPOOrders.length}</p>
            <p>PO References: ${selectedPORefs.length}</p>
            <p>PO References Date Filter: ${isDateBasedFilterPRef ? 'ENABLED (' + $('#filter_date_pref').val() + ')' : 'DISABLED'}</p>
            <p><i class="fas fa-database"></i> <strong>Will update:</strong></p>
            <ul class="small">
                <li>tbl_dispatch_master (Main dispatch record)</li>
                <li>tbl_dispatch_items (Dispatch items)</li>
                <li>tbl_delivery_porder_detail (Status to 4 = Dispatched)</li>
                <li>tbl_po_order (Status update if all items dispatched)</li>
            </ul>
            <p><i class="fas fa-spinner fa-spin"></i> Processing...</p>
        </div>`,
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => Swal.showLoading()
    });
    
    $.ajax({
        url: '<?php echo base_url(); ?>Dispatch/SaveDispatch',
        type: 'POST',
        data: { 
            dispatch_data: JSON.stringify(dispatchData), 
            dispatch_items: JSON.stringify(dispatchItemsData) 
        },
        dataType: 'json',
        success: function(response) {
            Swal.close();
            if (response.success) {
                Swal.fire({
                    title: '🎉 Successfully Saved!',
                    html: `<div class="text-left">
                        <p><strong>Dispatch saved successfully!</strong></p><hr>
                        <p><strong>Dispatch No:</strong> ${response.dispatch_no}</p>
                        <p><strong>Selected Items:</strong> ${selectedItems.length}</p>
                        <p><strong>Total Quantity:</strong> ${response.total_qty}</p>
                        ${selectedPORefs.length > 0 ? `
                        <div class="alert alert-success mt-2">
                            <i class="fas fa-check-circle"></i> 
                            <strong>PO References Updated:</strong>
                            <ul class="mb-0">
                                <li>${response.updated_details_count || 0} detail record(s) set to status 4 (Dispatched)</li>
                                <li>Master delivery order status checked (only updates if ALL items dispatched)</li>
                                <li>Saved to tbl_dispatch_master table</li>
                            </ul>
                        </div>` : ''}
                        ${selectedPOOrders.length > 0 ? `<p><strong>PO Orders:</strong> ${selectedPOOrders.length} order(s) - Status updated if all items dispatched</p>` : ''}
                        ${isDateBasedFilterPRef ? `<p><strong>Date Filter Applied:</strong> ENABLED (${$('#filter_date_pref').val()})</p>` : ''}
                    </div>`,
                    icon: 'success',
                    confirmButtonText: 'Go to Dispatch List',
                    width: 700
                }).then(() => {
                    window.location.href = '<?php echo base_url(); ?>Dispatch/DispatchList';
                });
            } else {
                Swal.fire({
                    title: 'Error!',
                    html: `<div class="text-left"><p><strong>Error saving dispatch:</strong></p><p class="text-danger">${response.message}</p></div>`,
                    icon: 'error',
                    width: 600
                });
            }
        },
        error: function(xhr) {
            Swal.fire({
                title: '⚠️ Server Error!',
                html: `<div class="text-left"><p><strong>Error saving dispatch!</strong></p><p class="text-danger">${xhr.responseText || 'Unknown error'}</p></div>`,
                icon: 'error',
                width: 600
            });
        }
    });
}

function clearDispatchForm() {
    Swal.fire({
        title: '🗑️ Clear Everything?',
        html: `<div class="text-left"><p><strong>This will clear:</strong></p><ul><li>All form data</li><li>${dispatchItems.length} loaded items</li><li>Customer selection</li><li>PO orders selection (${selectedPOOrders.length})</li><li>PO references selection (${selectedPORefs.length})</li><li>Delivery locations data</li><li>Date filter settings</li></ul><p class="text-danger">This action cannot be undone!</p></div>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, Clear Everything',
        cancelButtonText: 'Cancel',
        width: 500
    }).then((result) => {
        if (result.isConfirmed) {
            $('#dispatch_date').val('<?php echo date("Y-m-d"); ?>');
            $('#customer_id').val('').trigger('change.select2');
            $('#po_order_id').val('').prop('disabled', true).trigger('change.select2');
            $('#porder_id').val('').prop('disabled', true).trigger('change.select2');
            $('#vehicle_no').val('');
            $('#driver_name').val('');
            $('#remarks').val('');
            $('#dateBasedFilterPO').prop('checked', false);
            $('#dateBasedFilterPRef').prop('checked', false);
            $('#dateFilterContainerPO').hide();
            $('#dateFilterContainerPRef').hide();
            $('#filter_date_po').val('<?php echo date("Y-m-d"); ?>');
            $('#filter_date_pref').val('<?php echo date("Y-m-d"); ?>');
            dispatchItems = [];
            customerDeliveryLocations = [];
            selectedPOOrders = [];
            selectedPORefs = [];
            isDateBasedFilterPO = false;
            isDateBasedFilterPRef = false;
            currentPage = 1;
            updateDispatchItemsTable();
            updateSummary();
            updateSummaryDisplay();
            $('#summaryCustomer').text('-');
            $('#summaryDateFilterPO').removeClass('badge-primary').addClass('badge-secondary').text('Disabled');
            $('#summaryDateFilterPRef').removeClass('badge-primary').addClass('badge-secondary').text('Disabled');
            $('#insufficientStockAlert').hide();
            $('#stockVerified').removeClass('badge-warning').addClass('badge-success').text('Yes');
            $('#customerDeliveryLocationsInfo').remove();
            $('#selectedPOOrders').empty();
            $('#selectedPORefs').empty();
            generateDispatchNo();
            Swal.fire({
                title: 'Cleared! ✅',
                text: 'All data has been cleared.',
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
            });
        }
    });
}
</script>

<style>
/* ========== BUTTON ALIGNMENT & SPACING STYLES ========== */
.card-header .btn-group,
.card-header .d-flex,
.card-header .text-right,
.dataTables_wrapper .dt-buttons,
.dataTables_wrapper .dataTables_filter,
.dataTables_wrapper .dataTables_paginate,
.modal-footer,
#itemsPagination {
    display: flex;
    justify-content: flex-end !important;
    align-items: center;
    gap: 4px !important;
    margin-left: auto !important;
}

.btn-group-sm > .btn,
.d-flex > .btn,
.dt-button,
.paginate_button {
    margin: 0 2px !important;
}

td:last-child,
th:last-child {
    text-align: right !important;
}

td:last-child .btn-group {
    justify-content: flex-end !important;
    gap: 3px;
}

.input-group-append {
    margin-left: -1px !important;
}

.input-group-append .btn {
    margin: 0 !important;
    border-radius: 0 0.25rem 0.25rem 0 !important;
}

.card-body .row:last-child {
    justify-content: flex-end !important;
}

.card-body .row:last-child .col-md-6.text-right {
    display: flex;
    justify-content: flex-end !important;
    gap: 4px;
}

/* ========== BUTTON COLOR SCHEMES ========== */
.btn-primary,
.btn-success,
a[href*="Createpallettype"],
button[onclick="saveDispatch()"] {
    background-color: #007bff !important;
    border-color: #007bff !important;
    color: white !important;
}

button[onclick="location.reload()"],
.btn-excel,
.dt-button.buttons-excel {
    background-color: #28a745 !important;
    border-color: #28a745 !important;
    color: white !important;
}

.btn-warning,
button[onclick="clearDispatchItems()"] {
    background-color: #ffc107 !important;
    border-color: #ffc107 !important;
    color: #212529 !important;
}

.btn-info,
button[onclick="viewPOrderDetails()"] {
    background-color: #17a2b8 !important;
    border-color: #17a2b8 !important;
    color: white !important;
}

.btn-outline-info,
button[onclick="loadPOData()"],
button[onclick="loadPOOrderData()"] {
    background-color: white !important;
    border-color: #17a2b8 !important;
    color: #17a2b8 !important;
}

.btn-danger,
button[onclick="clearDispatchForm()"],
.btn-pdf,
.dt-button.buttons-pdf {
    background-color: #dc3545 !important;
    border-color: #dc3545 !important;
    color: white !important;
}

.btn-secondary,
.btn-outline-secondary,
button[onclick="generateDispatchNo()"] {
    background-color: #6c757d !important;
    border-color: #6c757d !important;
    color: white !important;
}

.btn-outline-warning {
    background-color: white !important;
    border-color: #ffc107 !important;
    color: #ffc107 !important;
}

/* ========== DATE FILTER STYLES ========== */
#dateFilterContainerPO,
#dateFilterContainerPRef {
    background-color: #f8f9fa;
    padding: 10px;
    border-radius: 5px;
    border: 1px solid #dee2e6;
}

#dateFilterContainerPO .input-group-text,
#dateFilterContainerPRef .input-group-text {
    background-color: #e9ecef;
    border-color: #ced4da;
}

.form-check-input:checked {
    background-color: #007bff;
    border-color: #007bff;
}

/* ========== RESPONSIVE STYLES ========== */
@media (max-width: 768px) {
    .card-header .btn-group,
    .card-header .d-flex,
    .dataTables_wrapper .dt-buttons,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_paginate {
        justify-content: center !important;
        flex-wrap: wrap;
        gap: 3px !important;
    }
    
    .btn-group-sm > .btn,
    .d-flex > .btn {
        margin: 1px !important;
        padding: 0.2rem 0.4rem !important;
    }
    
    td:last-child .btn-group {
        justify-content: center !important;
        flex-wrap: wrap;
    }
    
    .table-responsive {
        font-size: 0.8rem;
    }
    
    .col-md-2 {
        margin-bottom: 15px;
    }
    
    .modal-dialog {
        margin: 0.5rem;
    }
    
    .modal-body {
        padding: 1rem;
    }
    
    .table td, .table th {
        padding: 0.3rem;
    }
}

/* ========== OTHER STYLES ========== */
.select2-container--default .select2-selection--single,
.select2-container--default .select2-selection--multiple {
    height: 38px;
    min-height: 38px;
    padding: 5px;
    border: 1px solid #ced4da;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice {
    background-color: #007bff;
    color: white;
    border: 1px solid #0056b3;
    padding: 2px 8px;
    margin-top: 3px;
    font-size: 0.8rem;
}

.table th { 
    font-weight: 600; 
    background-color: #f8f9fa; 
    font-size: 0.8rem;
    padding: 0.5rem;
}

.table td { 
    vertical-align: middle; 
    padding: 0.5rem;
    font-size: 0.85rem;
}

.badge { 
    font-size: 0.7rem; 
    padding: 0.3em 0.6em; 
    font-weight: 500;
}

.form-control-sm { 
    padding: 0.25rem 0.5rem; 
    font-size: 0.8rem; 
    height: calc(1.5em + 0.5rem + 2px);
}
</style>

<?php include "include/footer.php"; ?>
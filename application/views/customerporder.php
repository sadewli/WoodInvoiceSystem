<?php include "include/header.php"; ?>
<?php include "include/topnavbar.php"; ?>

<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <?php include "include/menubar.php"; ?>
    </div>
    <div id="layoutSidenav_content">
        <main>
            <div class="page-header page-header-light bg-white shadow">
                <div class="container-fluid">
                    <div class="page-header-content py-3">
                        <h1 class="page-header-title font-weight-light">
                            <div class="page-header-icon"><i class="fas fa-truck"></i></div>
                            <span>Delivery Production Orders</span>
                        </h1>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-2">
                <!-- Success Alert -->
                <div id="successAlert" class="alert alert-success alert-dismissible fade show" style="display: none;">
                    <span id="successMessage"></span>
                    <button type="button" class="close" onclick="$('#successAlert').hide()">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                
                <!-- Error Alert -->
                <div id="errorAlert" class="alert alert-danger alert-dismissible fade show" style="display: none;">
                    <span id="errorMessage"></span>
                    <button type="button" class="close" onclick="$('#errorAlert').hide()">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                
                <!-- Info Alert -->
                <div id="infoAlert" class="alert alert-info alert-dismissible fade show" style="display: none;">
                    <span id="infoMessage"></span>
                    <button type="button" class="close" onclick="$('#infoAlert').hide()">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                
                <div class="card">
                    <div class="card-body p-0 p-2">
                        <div class="row">
                            <div class="col-12 text-right mb-3">
                                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#createOrderModal">
                                    <i class="fas fa-plus mr-2"></i>Create Delivery Order
                                </button>
                                <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#dailyMaterialModal">
                                    <i class="fas fa-clipboard-list mr-2"></i>Daily Material Summary
                                </button>
                                <!-- Add this button in the button group section (around line 53) -->
<button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#dateFilterSummaryModal">
    <i class="fas fa-filter mr-2"></i>Date Filter Summary
</button>
                                <hr>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-sm" id="dataTable">
                                        <thead class="thead-light">
                                            <tr>
                                                <th width="10%" class="text-center">Order ID</th>
                                                <th width="12%" class="text-center">Date</th>
                                                <th width="18%">Customer</th>
                                                <th width="15%" class="text-center">PO No</th>
                                                <th width="10%" class="text-center">Total Pallets</th>
                                                <th width="15%" class="text-center">Date Status</th>
                                                <th width="15%" class="text-center">Status</th>
                                                <th width="15%" class="text-center">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Data loaded via DataTable -->
                                        </tbody>
                                    </table>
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

<!-- Create Order Modal -->
<div class="modal fade" id="createOrderModal" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white p-2">
                <h5 class="modal-title"><i class="fas fa-plus-circle mr-2"></i>Create Delivery Production Order</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-4">
                        <form id="createOrderForm" autocomplete="off">
                            <input type="hidden" name="inquiry_id" id="inquiry_id">
                            <input type="hidden" name="customer_id" id="customer_id">
                            <input type="hidden" name="po_order_id" id="po_order_id">
                            
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">Order Date*</label>
                                <input type="date" class="form-control form-control-sm" name="orderdate" id="orderdate" 
                                       value="<?php echo date('Y-m-d') ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">Active PO Order*</label>
                                <select class="form-control form-control-sm" name="inquiry_select" id="inquiry_select" required>
                                    <option value="">Select Active PO Order</option>
                                    <?php if (!empty($approved_inquiries)): ?>
                                        <?php foreach ($approved_inquiries as $inquiry): ?>
                                            <?php 
                                            // Get PO details for this inquiry
                                            $this->db->select('po.idtbl_po_order, po.po_no');
                                            $this->db->from('tbl_po_order po');
                                            $this->db->where('po.inquiry_id', $inquiry->inquiry_id);
                                            $this->db->where('po.status !=', 4);
                                            $this->db->where('po.status !=', 3);
                                            $po_order = $this->db->get()->row();
                                            $po_number = $po_order ? $po_order->po_no : $inquiry->po_no;
                                            $po_order_id = $po_order ? $po_order->idtbl_po_order : $inquiry->inquiry_id;
                                            ?>
                                            <option value="<?php echo $inquiry->inquiry_id; ?>" 
                                                    data-customer-id="<?php echo $inquiry->customer_id; ?>"
                                                    data-customer-name="<?php echo htmlspecialchars($inquiry->customer_name); ?>"
                                                    data-po-number="<?php echo htmlspecialchars($po_number); ?>"
                                                    data-po-order-id="<?php echo $po_order_id; ?>">
                                                <?php echo htmlspecialchars($inquiry->po_no ?: 'PO-' . $inquiry->inquiry_id); ?> - 
                                                <?php echo htmlspecialchars($inquiry->customer_name); ?> 
                                                (<?php echo date('Y-m-d', strtotime($inquiry->po_date)); ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <small class="text-muted">Select an active PO order (status = 1)</small>
                            </div>
                            
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">Customer</label>
                                <input type="text" class="form-control form-control-sm" id="customer_display" readonly 
                                       placeholder="Customer will auto-fill">
                                <small class="text-muted" id="customer_info"></small>
                            </div>
                            
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">PO Number</label>
                                <input type="text" class="form-control form-control-sm" id="po_number_display" readonly 
                                       placeholder="PO number will auto-fill">
                            </div>
                            
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">Pallet Type*</label>
                                <select class="form-control form-control-sm" name="pallet_type" id="pallet_type" required disabled>
                                    <option value="">Select PO Order First</option>
                                </select>
                                <small class="text-muted" id="pallet_info"></small>
                            </div>
                            
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">Item Date*</label>
                                <input type="date" class="form-control form-control-sm" name="item_date" id="item_date" 
                                       value="<?php echo date('Y-m-d') ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">Quantity*</label>
                                <input type="number" class="form-control form-control-sm" name="quantity" id="quantity" 
                                       min="1" required value="1">
                            </div>
                            
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">Notes</label>
                                <textarea class="form-control form-control-sm" name="notes" id="notes" rows="2" placeholder="Optional notes..."></textarea>
                            </div>
                            
                            <div class="form-group text-right">
                                <button type="button" id="btnAddItem" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus mr-1"></i> Add to List
                                </button>
                                <button type="button" id="btnClearItemForm" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-times mr-1"></i> Clear
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <div class="col-8">
                        <div class="card">
                            <div class="card-header bg-light py-2">
                                <h6 class="mb-0 font-weight-bold">Order Items</h6>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                                    <table class="table table-bordered table-sm mb-0" id="tblOrderItems">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Pallet Type</th>
                                                <th class="text-center">Size</th>
                                                <th class="text-center">Location</th>
                                                <th class="text-center">Date</th>
                                                <th class="text-center">Quantity</th>
                                                <th>Notes</th>
                                                <th class="text-center">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="orderItemsBody">
                                            <!-- Items added here -->
                                        </tbody>
                                    </table>
                                </div>
                                <div class="p-2 bg-light border-top">
                                    <div class="row">
                                        <div class="col-6">
                                            <strong>Total Pallets: <span id="totalPallets">0</span></strong>
                                        </div>
                                        <div class="col-6 text-right">
                                            <small class="text-muted" id="itemCount">No items added</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="form-group">
                            <label class="small font-weight-bold text-dark">Remarks</label>
                            <textarea name="remark" id="remark" class="form-control form-control-sm" rows="2" placeholder="Order remarks..."></textarea>
                        </div>
                        <div class="form-group text-right mt-3">
                            <button type="button" id="btnCreateOrder" class="btn btn-success btn-sm">
                                <i class="fas fa-save mr-1"></i> Create Order
                            </button>
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                                <i class="fas fa-times mr-1"></i> Cancel
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Order Modal -->
<div class="modal fade" id="editOrderModal" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white p-2">
                <h5 class="modal-title"><i class="fas fa-edit mr-2"></i>Edit Delivery Production Order</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="edit_order_id">
                <div class="row">
                    <div class="col-4">
                        <form id="editOrderForm" autocomplete="off">
                            <input type="hidden" name="edit_inquiry_id" id="edit_inquiry_id">
                            <input type="hidden" name="edit_customer_id" id="edit_customer_id">
                            <input type="hidden" name="edit_po_order_id" id="edit_po_order_id">
                            
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">Order Date*</label>
                                <input type="date" class="form-control form-control-sm" name="edit_orderdate" id="edit_orderdate" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">Active PO Order*</label>
                                <select class="form-control form-control-sm" name="edit_inquiry_select" id="edit_inquiry_select" required disabled>
                                    <option value="">Loading...</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">Customer</label>
                                <input type="text" class="form-control form-control-sm" id="edit_customer_display" readonly>
                            </div>
                            
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">PO Number</label>
                                <input type="text" class="form-control form-control-sm" id="edit_po_number_display" readonly>
                            </div>
                            
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">Pallet Type*</label>
                                <select class="form-control form-control-sm" name="edit_pallet_type" id="edit_pallet_type" required>
                                    <option value="">Select Pallet Type</option>
                                    <?php if (!empty($pallettypes)): ?>
                                        <?php foreach ($pallettypes->result() as $pallet): ?>
                                            <option value="<?php echo $pallet->idtbl_pallet_types; ?>">
                                                <?php echo htmlspecialchars($pallet->pallet_name) . ' (' . $pallet->length . '×' . $pallet->width . ')' ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">Item Date*</label>
                                <input type="date" class="form-control form-control-sm" name="edit_item_date" id="edit_item_date" 
                                       value="<?php echo date('Y-m-d') ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">Quantity*</label>
                                <input type="number" class="form-control form-control-sm" name="edit_quantity" id="edit_quantity" min="1" required value="1">
                            </div>
                            
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">Notes</label>
                                <textarea class="form-control form-control-sm" name="edit_notes" id="edit_notes" rows="2" placeholder="Optional notes..."></textarea>
                            </div>
                            
                            <div class="form-group text-right">
                                <button type="button" id="btnAddEditItem" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus mr-1"></i> Add Item
                                </button>
                                <button type="button" id="btnClearEditForm" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-times mr-1"></i> Clear
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <div class="col-8">
                        <div class="card">
                            <div class="card-header bg-light py-2">
                                <h6 class="mb-0 font-weight-bold">Order Items</h6>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                                    <table class="table table-bordered table-sm mb-0">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Pallet Type</th>
                                                <th class="text-center">Size</th>
                                                <th class="text-center">Location</th>
                                                <th class="text-center">Date</th>
                                                <th class="text-center">Quantity</th>
                                                <th>Notes</th>
                                                <th class="text-center">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="edit_orderItemsBody">
                                            <!-- Edit items here -->
                                        </tbody>
                                    </table>
                                </div>
                                <div class="p-2 bg-light border-top">
                                    <div class="row">
                                        <div class="col-6">
                                            <strong>Total Pallets: <span id="edit_totalPallets">0</span></strong>
                                        </div>
                                        <div class="col-6 text-right">
                                            <small class="text-muted" id="edit_itemCount">No items added</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="form-group">
                            <label class="small font-weight-bold text-dark">Remarks</label>
                            <textarea name="edit_remark" id="edit_remark" class="form-control form-control-sm" rows="2" placeholder="Order remarks..."></textarea>
                        </div>
                        <div class="form-group text-right mt-3">
                            <button type="button" id="btnUpdateOrder" class="btn btn-success btn-sm">
                                <i class="fas fa-save mr-1"></i> Update Order
                            </button>
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                                <i class="fas fa-times mr-1"></i> Cancel
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- View Order Modal -->
<div class="modal fade" id="viewOrderModal" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white p-2">
                <h5 class="modal-title"><i class="fas fa-eye mr-2"></i>Delivery Order Details</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="viewOrderContent">
                <!-- Content loaded via AJAX -->
            </div>
            <div class="modal-footer p-2">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Daily Material Summary Modal -->
<div class="modal fade" id="dailyMaterialModal" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-info text-white p-2">
                <h5 class="modal-title"><i class="fas fa-clipboard-list mr-2"></i>Daily Material Summary</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12">
                        <!-- Date Selection -->
                        <div class="form-row mb-3">
                            <div class="col-md-4">
                                <label class="small font-weight-bold text-dark">Select Date *</label>
                                <input type="date" class="form-control form-control-sm" id="dailyMaterialDate"
                                    value="<?php echo date('Y-m-d') ?>" required>
                            </div>
                            <div class="col-md-2">
                                <button type="button" id="btnLoadPOs" class="btn btn-primary btn-sm mt-4">
                                    <i class="fas fa-search mr-1"></i> Load POs
                                </button>
                            </div>
                        </div>

                        <!-- PO Selection Section -->
                        <div id="poSelectionSection" style="display: none;">
                            <div class="card border-primary">
                                <div class="card-header bg-light py-2">
                                    <h6 class="mb-0 font-weight-bold">Select Production Orders</h6>
                                    <small class="text-muted">Hold Ctrl (Windows) or Cmd (Mac) to select multiple orders</small>
                                </div>
                                <div class="card-body p-2">
                                    <div class="form-group mb-0">
                                        <select class="form-control form-control-sm" id="poList" multiple
                                            style="height: 200px;">
                                            <!-- POs loaded here -->
                                        </select>
                                    </div>
                                    <div class="mt-2">
                                        <small id="selectedCount" class="text-info font-weight-bold">0 orders selected</small>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group text-right mt-3">
                                <button type="button" id="btnGenerateMaterialSummary" class="btn btn-success btn-sm" disabled>
                                    <i class="fas fa-calculator mr-1"></i> Generate Summary
                                </button>
                                <button type="button" id="btnClearMaterialSelection" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-times mr-1"></i> Clear
                                </button>
                            </div>
                        </div>

                        <!-- Material Summary Section -->
                        <div id="materialSummarySection" style="display: none;">
                            <div class="card border-success">
                                <div class="card-header bg-success text-white py-2">
                                    <h6 class="mb-0"><i class="fas fa-list-alt mr-2"></i>Daily Pallet Requirement Summary</h6>
                                </div>
                                <div class="card-body p-2">
                                    <!-- Summary Header -->
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <strong>Date:</strong> <span id="summaryDate"></span><br>
                                            <strong>Selected POs:</strong> <span id="summaryPOCount" class="badge badge-primary"></span>
                                        </div>
                                        <div class="col-md-6 text-right">
                                            <strong>Generated:</strong> <span id="summaryGeneratedTime"></span>
                                        </div>
                                    </div>
                                    
                                    <!-- Aggregated Summary Table -->
                                    <h6 class="text-center text-primary mb-3">Aggregated Material Requirements</h6>
                                    <div class="table-responsive mb-4">
                                        <table class="table table-bordered table-sm small" id="tblMaterialSummary">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th width="5%" class="text-center">#</th>
                                                    <th width="35%">Pallet Type</th>
                                                    <th width="25%">Size</th>
                                                    <th width="15%" class="text-center">Required Qty</th>
                                                    <th width="20%" class="text-center">Unit</th>
                                                </tr>
                                            </thead>
                                            <tbody id="materialSummaryBody">
                                                <!-- Material summary loaded here -->
                                            </tbody>
                                            <tfoot id="materialSummaryFooter" style="display: none;">
                                                <tr class="table-info">
                                                    <td colspan="3" class="text-right font-weight-bold">Total:</td>
                                                    <td class="text-center font-weight-bold" id="totalRequiredQty">0</td>
                                                    <td class="text-center font-weight-bold">Pcs</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                                <div class="card-footer bg-light py-2">
                                    <div class="text-right">
                                        <button type="button" id="btnPrintSummary" class="btn btn-warning btn-sm">
                                            <i class="fas fa-print mr-1"></i> Print Summary
                                        </button>
                                        <button type="button" id="btnClearSummary" class="btn btn-secondary btn-sm">
                                            <i class="fas fa-times mr-1"></i> Clear
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Date Filter Summary Modal -->
<div class="modal fade" id="dateFilterSummaryModal" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-success text-white p-2">
                <h5 class="modal-title"><i class="fas fa-filter mr-2"></i>Date Filter Summary</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12">
                        <!-- Date Range Selection -->
                        <div class="card border-primary mb-3">
                            <div class="card-header bg-light py-2">
                                <h6 class="mb-0 font-weight-bold"><i class="fas fa-calendar-alt mr-2"></i>Select Date Range</h6>
                            </div>
                            <div class="card-body p-3">
                                <div class="form-row">
                                    <div class="col-md-3 mb-2">
                                        <label class="small font-weight-bold text-dark">From Date *</label>
                                        <input type="date" class="form-control form-control-sm" id="filterFromDate"
                                            value="<?php echo date('Y-m-01') ?>" required>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label class="small font-weight-bold text-dark">To Date *</label>
                                        <input type="date" class="form-control form-control-sm" id="filterToDate"
                                            value="<?php echo date('Y-m-d') ?>" required>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label class="small font-weight-bold text-dark">Status</label>
                                        <select class="form-control form-control-sm" id="filterStatus">
                                            <option value="">All Status</option>
                                            <option value="1">Active</option>
                                            <option value="2">Inactive</option>
                                            <option value="3">Processing</option>
                                            <option value="4">Dispatched</option>
                                            <option value="5">Completed</option>
                                            <option value="6">Cancelled</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label class="small font-weight-bold text-dark">&nbsp;</label>
                                        <div>
                                            <button type="button" id="btnFilterDates" class="btn btn-primary btn-sm btn-block">
                                                <i class="fas fa-search mr-1"></i> Filter Items
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        Select a date range to filter delivery order items. Items will be grouped by order.
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Filter Results Section -->
                        <div id="filterResultsSection" style="display: none;">
                            <div class="card border-info">
                                <div class="card-header bg-info text-white py-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0"><i class="fas fa-list-alt mr-2"></i>Filtered Items</h6>
                                        <div>
                                            <span id="filteredCount" class="badge badge-light">0 items</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                        <table class="table table-bordered table-sm mb-0" id="tblFilteredItems">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th width="5%" class="text-center">
                                                        <input type="checkbox" id="selectAllItems" title="Select All">
                                                    </th>
                                                    <th width="10%" class="text-center">Order ID</th>
                                                    <th width="12%" class="text-center">Order Date</th>
                                                    <th width="20%">Customer</th>
                                                    <th width="15%">Pallet Type</th>
                                                    <th width="10%" class="text-center">Item Date</th>
                                                    <th width="8%" class="text-center">Quantity</th>
                                                    <th width="10%" class="text-center">Status</th>
                                                    <th width="10%" class="text-center">Location</th>
                                                </tr>
                                            </thead>
                                            <tbody id="filteredItemsBody">
                                                <!-- Filtered items loaded here -->
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="p-2 bg-light border-top">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="checkbox" id="groupByOrder" checked>
                                                    <label class="form-check-label small" for="groupByOrder">
                                                        Group by Delivery Order
                                                    </label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="checkbox" id="includeLocation" checked>
                                                    <label class="form-check-label small" for="includeLocation">
                                                        Include Location
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 text-right">
                                                <small class="text-muted" id="selectedItemsCount">0 items selected</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-light py-2">
                                    <div class="text-right">
                                        <button type="button" id="btnGenerateFilterSummary" class="btn btn-success btn-sm" disabled>
                                            <i class="fas fa-file-alt mr-1"></i> Generate Summary
                                        </button>
                                        <button type="button" id="btnClearFilter" class="btn btn-secondary btn-sm">
                                            <i class="fas fa-times mr-1"></i> Clear
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Summary Section -->
                        <div id="dateFilterSummarySection" style="display: none;">
                            <div class="card border-success">
                                <div class="card-header bg-success text-white py-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0"><i class="fas fa-file-pdf mr-2"></i>Date Filter Summary Report</h6>
                                        <div>
                                            <span class="badge badge-light" id="summaryPeriod"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body p-2">
                                    <!-- Summary Header -->
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <div class="summary-header">
                                                <h6 class="text-primary mb-2">Summary Details</h6>
                                                <table class="table table-sm table-borderless">
                                                    <tr>
                                                        <td width="40%"><strong>Period:</strong></td>
                                                        <td id="summaryPeriodDetail"></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Total Orders:</strong></td>
                                                        <td><span class="badge badge-primary" id="summaryOrderCount">0</span></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Total Items:</strong></td>
                                                        <td><span class="badge badge-info" id="summaryItemCount">0</span></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Total Quantity:</strong></td>
                                                        <td><span class="badge badge-success" id="summaryTotalQty">0</span></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Generated:</strong></td>
                                                        <td id="summaryGeneratedTime"></td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="summary-options">
                                                <h6 class="text-primary mb-2">Report Options</h6>
                                                <div class="form-group mb-2">
                                                    <label class="small font-weight-bold">Group By:</label>
                                                    <select class="form-control form-control-sm" id="summaryGroupBy">
                                                        <option value="order">Delivery Order</option>
                                                        <option value="pallet">Pallet Type</option>
                                                        <option value="customer">Customer</option>
                                                        <option value="location">Delivery Location</option>
                                                        <option value="date">Item Date</option>
                                                    </select>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label class="small font-weight-bold">Sort By:</label>
                                                    <select class="form-control form-control-sm" id="summarySortBy">
                                                        <option value="order_date">Order Date</option>
                                                        <option value="item_date">Item Date</option>
                                                        <option value="customer">Customer</option>
                                                        <option value="quantity">Quantity</option>
                                                    </select>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="showDetails" checked>
                                                    <label class="form-check-label small" for="showDetails">
                                                        Show Item Details
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Summary Content -->
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-sm" id="tblDateFilterSummary">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th width="5%" class="text-center">#</th>
                                                            <th width="15%">Order ID</th>
                                                            <th width="15%">Customer</th>
                                                            <th width="15%">Pallet Type</th>
                                                            <th width="10%" class="text-center">Item Date</th>
                                                            <th width="10%" class="text-center">Delivery Location</th>
                                                            <th width="10%" class="text-center">Quantity</th>
                                                            <th width="10%" class="text-center">Status</th>
                                                            <th width="10%" class="text-center">Order Date</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="dateFilterSummaryBody">
                                                        <!-- Summary content loaded here -->
                                                    </tbody>
                                                    <tfoot id="dateFilterSummaryFooter" style="display: none;">
                                                        <tr class="table-info font-weight-bold">
                                                            <td colspan="5" class="text-right">Total:</td>
                                                            <td class="text-center" id="summaryFooterLocation">-</td>
                                                            <td class="text-center" id="summaryFooterQty">0</td>
                                                            <td class="text-center">-</td>
                                                            <td class="text-center">-</td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Aggregated Summary (if grouped) -->
                                    <div id="aggregatedSummarySection" style="display: none;">
                                        <hr>
                                        <h6 class="text-center text-primary mb-3">Aggregated Summary</h6>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-sm" id="tblAggregatedSummary">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th width="5%" class="text-center">#</th>
                                                        <th width="25%">Group</th>
                                                        <th width="20%">Details</th>
                                                        <th width="15%" class="text-center">Orders</th>
                                                        <th width="15%" class="text-center">Items</th>
                                                        <th width="20%" class="text-center">Total Quantity</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="aggregatedSummaryBody">
                                                    <!-- Aggregated summary loaded here -->
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-light py-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <small class="text-muted" id="reportInfo"></small>
                                        </div>
                                        <div>
                                            <button type="button" id="btnPrintDateFilterSummary" class="btn btn-warning btn-sm">
                                                <i class="fas fa-print mr-1"></i> Print Summary
                                            </button>
                                            <button type="button" id="btnExportSummary" class="btn btn-info btn-sm">
                                                <i class="fas fa-file-excel mr-1"></i> Export
                                            </button>
                                            <button type="button" id="btnNewFilter" class="btn btn-primary btn-sm">
                                                <i class="fas fa-filter mr-1"></i> New Filter
                                            </button>
                                            <button type="button" id="btnCloseFilterSummary" class="btn btn-secondary btn-sm">
                                                <i class="fas fa-times mr-1"></i> Close
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "include/footerscripts.php"; ?>

<script>
$(document).ready(function () {
    // Alert functions
    function showSuccess(message) {
        $('#successMessage').html(message);
        $('#successAlert').show().delay(8000).fadeOut();
    }
    
    function showError(message) {
        $('#errorMessage').text(message);
        $('#errorAlert').show().delay(8000).fadeOut();
    }
    
    function showInfo(message) {
        $('#infoMessage').text(message);
        $('#infoAlert').show().delay(5000).fadeOut();
    }
    
    // Initialize DataTable with updated column mapping for Date Status
    var orderTable = $('#dataTable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "<?php echo base_url(); ?>scripts/delivery_order_list.php",
            "type": "POST",
            "dataType": "json"
        },
        "columns": [
            { "data": 0, "className": "text-center font-weight-bold" },
            { "data": 1, "className": "text-center" },
            { "data": 2 },
            { "data": 3, "className": "text-center" },
            { "data": 4, "className": "text-center font-weight-bold" },
            { "data": 5, "className": "text-center" },
            { "data": 6, "className": "text-center" },
            { "data": 7, "className": "text-center", "orderable": false }
        ],
        "order": [[0, "desc"]],
        "responsive": true,
        "pageLength": 10
    });

    // ==================== CREATE ORDER FUNCTIONS ====================

    // When inquiry is selected
    $('#inquiry_select').change(function() {
        var selectedOption = $(this).find('option:selected');
        var inquiryId = $(this).val();
        var customerId = selectedOption.data('customer-id');
        var customerName = selectedOption.data('customer-name');
        var poNumber = selectedOption.data('po-number');
        var poOrderId = selectedOption.data('po-order-id');
        
        if (!inquiryId) {
            resetForm();
            return;
        }
        
        // Set hidden fields
        $('#inquiry_id').val(inquiryId);
        $('#customer_id').val(customerId);
        $('#po_order_id').val(poOrderId);
        $('#customer_display').val(customerName);
        $('#po_number_display').val(poNumber || 'No PO found');
        
        if (poNumber) {
            $('#customer_info').html('<i class="fas fa-user-check text-success mr-1"></i> Customer loaded from PO order<br>' +
                                    '<i class="fas fa-file-invoice text-info mr-1"></i> PO: ' + poNumber);
        } else {
            $('#customer_info').html('<i class="fas fa-user-check text-success mr-1"></i> Customer loaded from PO order<br>' +
                                    '<i class="fas fa-exclamation-triangle text-warning mr-1"></i> No PO found');
        }
        
        // Load pallet types for this PO order
        loadPalletTypesByInquiry(inquiryId);
    });

function loadPalletTypesByInquiry(inquiryId) {
    $('#pallet_type').html('<option value="">Loading pallet types...</option>').prop('disabled', true);
    $('#pallet_info').html('<i class="fas fa-spinner fa-spin mr-1"></i> Loading pallet types from PO order items...');
    
    $.ajax({
        url: '<?php echo base_url(); ?>Customerporder/getPalletTypesByInquiry',
        type: 'POST',
        dataType: 'json',
        data: { inquiry_id: inquiryId },
        success: function(response) {
            var options = '<option value="">Select Pallet Type</option>';
            
            if (response.po_items && response.po_items.length > 0) {
                // Store the PO items data globally for validation
                window.poItemsData = response.po_items;
                
                // Group items by location first, then by pallet type
                var locationGroups = {};
                
                $.each(response.po_items, function(i, item) {
                    var locationId = item.delivery_location_id || 'no_location';
                    var locationName = item.location_name || 'No Location Specified';
                    var palletId = item.pallet_type_id;
                    var quantity = parseInt(item.po_quantity) || 0;
                    
                    if (!locationGroups[locationId]) {
                        locationGroups[locationId] = {
                            location_id: locationId,
                            location_name: locationName,
                            pallets: {}
                        };
                    }
                    
                    // Check if this pallet type already exists in this location
                    if (!locationGroups[locationId].pallets[palletId]) {
                        locationGroups[locationId].pallets[palletId] = {
                            id: item.pallet_type_id,
                            name: item.pallet_name,
                            length: item.length,
                            width: item.width,
                            size: item.size,
                            total_quantity: quantity
                        };
                    } else {
                        // Sum quantities for the same pallet type in the same location
                        locationGroups[locationId].pallets[palletId].total_quantity += quantity;
                    }
                });
                
                // Create options grouped by location
                $.each(locationGroups, function(locationId, locationGroup) {
                    var locationName = locationGroup.location_name;
                    
                    // Add location group header
                    options += '<optgroup label="' + locationName + '">';
                    
                    // Add pallets for this location
                    $.each(locationGroup.pallets, function(palletId, pallet) {
                        var optionText = pallet.name + ' (' + pallet.size + ')';
                        if (pallet.total_quantity > 0) {
                            optionText += ' - Available: ' + pallet.total_quantity;
                        }
                        
                        options += '<option value="' + pallet.id + '" ' +
                                   'data-location-id="' + locationId + '" ' +
                                   'data-location-name="' + locationName + '" ' +
                                   'data-available-qty="' + pallet.total_quantity + '" ' +
                                   'data-size="' + pallet.size + '" ' +
                                   'data-pallet-name="' + pallet.name + '">' + 
                                   optionText + 
                                   '</option>';
                    });
                    
                    options += '</optgroup>';
                });
                
                $('#pallet_type').html(options).prop('disabled', false);
                
                // Calculate totals
                var totalPallets = 0;
                var totalLocations = 0;
                $.each(locationGroups, function(locationId, locationGroup) {
                    totalLocations++;
                    totalPallets += Object.keys(locationGroup.pallets).length;
                });
                
                $('#pallet_info').html('<i class="fas fa-check text-success mr-1"></i> Found ' + 
                                      totalPallets + ' pallet type(s) across ' + 
                                      totalLocations + ' delivery location(s) from PO order items');
            } else {
                // Fallback to all pallet types
                window.poItemsData = [];
                loadAllPalletTypes();
            }
        },
        error: function() {
            // Fallback to all pallet types
            window.poItemsData = [];
            loadAllPalletTypes();
        }
    });
}
function loadAllPalletTypes() {
    $.ajax({
        url: '<?php echo base_url(); ?>Customerporder/getAllPalletTypes',
        type: 'GET',
        dataType: 'json',
        success: function(pallets) {
            var options = '<option value="">Select Pallet Type</option>';
            if (pallets && pallets.length > 0) {
                window.poItemsData = []; // Reset PO items data
                $.each(pallets, function(i, pallet) {
                    var size = (pallet.length && pallet.width) ? pallet.length + '×' + pallet.width : 'N/A';
                    
                    options += '<option value="' + pallet.idtbl_pallet_types + '" ' +
                               'data-pallet-name="' + pallet.pallet_name + '" ' +
                               'data-size="' + size + '" ' +
                               'data-available-qty="0" ' +
                               'data-delivery-location-id="" ' +
                               'data-location-name="No Location" ' +
                               'data-address="">' +
                               pallet.pallet_name + ' (' + size + ') - Available: 0' +
                               '</option>';
                });
                $('#pallet_type').html(options).prop('disabled', false);
                $('#pallet_info').html('<i class="fas fa-exclamation-triangle text-warning mr-1"></i> ' + 
                                      'Loaded ' + pallets.length + ' pallet types (no PO order items found)');
            } else {
                $('#pallet_type').html('<option value="">No pallet types available</option>').prop('disabled', true);
                $('#pallet_info').html('<i class="fas fa-exclamation-triangle text-danger mr-1"></i> No pallet types found');
            }
        },
        error: function() {
            $('#pallet_type').html('<option value="">Error loading pallet types</option>').prop('disabled', true);
            $('#pallet_info').html('<i class="fas fa-times-circle text-danger mr-1"></i> Error loading data');
        }
    });
}

    function resetForm() {
        $('#inquiry_id').val('');
        $('#customer_id').val('');
        $('#po_order_id').val('');
        $('#customer_display').val('');
        $('#po_number_display').val('');
        $('#customer_info').html('');
        $('#pallet_type').html('<option value="">Select PO Order First</option>').prop('disabled', true);
        $('#pallet_info').html('');
        $('#orderItemsBody').empty();
        updateOrderSummary();
    }

    // Clear item form
    $('#btnClearItemForm').click(function() {
        $('#pallet_type').val('');
        $('#item_date').val('<?php echo date('Y-m-d') ?>');
        $('#quantity').val('1');
        $('#notes').val('');
        showInfo('Item form cleared');
    });

// Add item to order list with quantity validation
$('#btnAddItem').click(function() {
    var palletType = $('#pallet_type').val();
    var selectedOption = $('#pallet_type option:selected');
    var palletText = selectedOption.text();
    var itemDate = $('#item_date').val();
    var quantity = parseInt($('#quantity').val());
    var notes = $('#notes').val();
    
    // Validation
    if (!$('#inquiry_select').val()) {
        showError('Please select an active PO order first');
        $('#inquiry_select').focus();
        return;
    }
    
    if (!palletType || !palletType.trim()) {
        showError('Please select a pallet type');
        $('#pallet_type').focus();
        return;
    }
    
    if (!quantity || quantity < 1) {
        showError('Please enter a valid quantity (minimum 1)');
        $('#quantity').focus();
        return;
    }
    
    if (!itemDate) {
        showError('Please select an item date');
        $('#item_date').focus();
        return;
    }
    
    // Extract information from option
    var palletName = selectedOption.data('pallet-name') || '';
    var size = selectedOption.data('size') || '';
    var availableQty = parseInt(selectedOption.data('available-qty')) || 0;
    var locationId = selectedOption.data('location-id') || '';
    var locationName = selectedOption.data('location-name') || '';
    
    // If locationId is 'no_location', set to null
    if (locationId === 'no_location') {
        locationId = null;
        locationName = 'No Location';
    }
    
    // Calculate already added quantity for this pallet type
    var alreadyAddedQty = 0;
    $('#orderItemsBody tr').each(function() {
        var existingPalletId = $(this).find('.item-pallet-id').text().trim();
        var existingDate = $(this).find('.item-date').text().trim();
        var existingLocationId = $(this).find('.item-location-id').text().trim();
        
        // Only count if same pallet, same date, and same location
        if (existingPalletId === palletType && existingDate === itemDate && existingLocationId === String(locationId)) {
            var existingQty = parseInt($(this).find('td:eq(4)').text().split('<')[0].trim()) || 0;
            alreadyAddedQty += existingQty;
        }
    });
    
    // Calculate remaining available quantity
    var remainingQty = availableQty - alreadyAddedQty;
    
    // Validate quantity doesn't exceed available
    if (quantity > remainingQty) {
        showError('Quantity exceeds available limit!<br>' +
                 'Available in PO: ' + availableQty + '<br>' +
                 'Already added: ' + alreadyAddedQty + '<br>' +
                 'Remaining available: ' + remainingQty + '<br>' +
                 'Requested: ' + quantity);
        $('#quantity').val(remainingQty > 0 ? remainingQty : 1);
        $('#quantity').focus();
        return;
    }
    
    // Check if this pallet type already exists for the same date and location
    var duplicate = false;
    $('#orderItemsBody tr').each(function() {
        var existingPalletId = $(this).find('.item-pallet-id').text().trim();
        var existingDate = $(this).find('.item-date').text().trim();
        var existingLocationId = $(this).find('.item-location-id').text().trim();
        if (existingPalletId === palletType && existingDate === itemDate && existingLocationId === String(locationId)) {
            duplicate = true;
            return false;
        }
    });
    
    if (duplicate) {
        if (confirm('This pallet type already exists for the same date and location. Do you want to update the quantity instead?')) {
            $('#orderItemsBody tr').each(function() {
                var existingPalletId = $(this).find('.item-pallet-id').text().trim();
                var existingDate = $(this).find('.item-date').text().trim();
                var existingLocationId = $(this).find('.item-location-id').text().trim();
                if (existingPalletId === palletType && existingDate === itemDate && existingLocationId === String(locationId)) {
                    // Calculate new total quantity
                    var existingQty = parseInt($(this).find('td:eq(4)').text().split('<')[0].trim()) || 0;
                    var newTotalQty = existingQty + quantity;
                    
                    // Check if new total exceeds available
                    if (newTotalQty > availableQty) {
                        showError('Cannot update quantity!<br>' +
                                 'Available in PO: ' + availableQty + '<br>' +
                                 'Current in list: ' + existingQty + '<br>' +
                                 'Adding: ' + quantity + '<br>' +
                                 'Total would be: ' + newTotalQty + ' (exceeds limit)');
                        return false;
                    }
                    
                    // Update quantity
                    $(this).find('td:eq(4)').html(newTotalQty + 
                        (availableQty > 0 ? '<br><small class="text-muted text-info">PO: ' + availableQty + '</small>' : ''));
                    
                    // Update notes if provided
                    if (notes && notes.trim()) {
                        var existingNotes = $(this).find('td:eq(5)').text();
                        if (existingNotes === '-' || !existingNotes.trim()) {
                            $(this).find('td:eq(5)').text(notes);
                            $(this).find('.item-notes').text(notes);
                        } else if (existingNotes !== notes) {
                            $(this).find('td:eq(5)').text(existingNotes + '; ' + notes);
                            $(this).find('.item-notes').text(existingNotes + '; ' + notes);
                        }
                    }
                    
                    showSuccess('Quantity updated: ' + existingQty + ' + ' + quantity + ' = ' + newTotalQty);
                    return false;
                }
            });
        } else {
            return;
        }
    } else {
        // Add new row with location information
        var locationDisplay = locationName && locationName !== 'No Location Specified' ? 
            '<br><small class="text-muted text-primary"><i class="fas fa-map-marker-alt mr-1"></i>' + locationName + '</small>' : '';
        
        var row = '<tr>';
        row += '<td>' + (palletName || palletText.split(' (')[0]) + locationDisplay + '</td>';
        row += '<td class="text-center">' + size + '</td>';
        row += '<td class="text-center">' + (locationName || '-') + '</td>';
        row += '<td class="text-center item-date-cell">' + itemDate + '</td>';
        row += '<td class="text-center">' + quantity + 
               (availableQty > 0 ? '<br><small class="text-muted text-info">PO: ' + availableQty + '</small>' : '') + 
               '</td>';
        row += '<td>' + (notes || '-') + '</td>';
        row += '<td class="text-center">';
        row += '<button type="button" class="btn btn-warning btn-sm btn-edit-item mr-1" title="Edit">';
        row += '<i class="fas fa-edit"></i></button>';
        row += '<button type="button" class="btn btn-danger btn-sm btn-remove-item" title="Remove">';
        row += '<i class="fas fa-trash"></i></button>';
        row += '</td>';
        // Hidden fields for data storage
        row += '<td class="d-none item-pallet-id">' + palletType + '</td>';
        row += '<td class="d-none item-date">' + itemDate + '</td>';
        row += '<td class="d-none item-notes">' + (notes || '') + '</td>';
        row += '<td class="d-none item-location-id">' + (locationId || '') + '</td>';
        row += '<td class="d-none item-location-name">' + (locationName || '') + '</td>';
        row += '<td class="d-none item-available-qty">' + availableQty + '</td>';
        row += '</tr>';
        
        $('#orderItemsBody').append(row);
        showSuccess('Item added to order' + 
                   (locationName && locationName !== 'No Location Specified' ? ' (' + locationName + ')' : '') +
                   '<br>Quantity: ' + quantity + ' / Available: ' + availableQty);
    }
    
    // Clear form
    $('#pallet_type').val('');
    $('#quantity').val('1');
    $('#item_date').val('<?php echo date('Y-m-d') ?>');
    $('#notes').val('');
    updateOrderSummary();
});

    // Remove item from list
    $(document).on('click', '.btn-remove-item', function() {
        $(this).closest('tr').remove();
        updateOrderSummary();
        showInfo('Item removed from order');
    });

  // Edit item in list
$(document).on('click', '.btn-edit-item', function() {
    var row = $(this).closest('tr');
    var palletId = row.find('.item-pallet-id').text();
    var quantity = parseInt(row.find('td:eq(4)').text().split('<')[0].trim());
    var itemDate = row.find('.item-date').text();
    var notes = row.find('.item-notes').text();
    var availableQty = parseInt(row.find('.item-available-qty').text()) || 0;
    
    // Load selected pallet type
    $('#pallet_type').val(palletId).trigger('change');
    $('#quantity').val(quantity);
    $('#item_date').val(itemDate);
    $('#notes').val(notes);
    
    // Update validation with the restored available quantity
    $('#quantity').attr('max', availableQty);
    
    // Remove the row
    row.remove();
    updateOrderSummary();
    showInfo('Item loaded for editing. Available: ' + availableQty);
});

    function prepareTableData() {
        var tableData = [];
        $('#orderItemsBody tr').each(function() {
            var row = $(this);
            
            // Get quantity
            var qtyText = row.find('td:eq(4)').text();
            var quantity = parseInt(qtyText.split('<')[0].trim()) || 0;
            
            // Get item date from hidden field
            var itemDate = row.find('.item-date').text().trim();
            
            // If item date is empty, use order date
            if (!itemDate) {
                itemDate = $('#orderdate').val();
            }
            
            // Get other data
            var palletTypeId = row.find('.item-pallet-id').text().trim();
            var notes = row.find('.item-notes').text().trim();
            var locationId = row.find('.item-location-id').text().trim();
            var locationName = row.find('.item-location-name').text().trim();
            
            // Prepare the data object
            var itemData = {
                pallet_type_id: palletTypeId,
                quantity: quantity,
                item_date: itemDate,
                notes: notes
            };
            
            // Add location data if available
            if (locationId && locationId.trim() !== '' && locationId !== 'null') {
                itemData.delivery_location_id = locationId;
            }
            
            if (locationName && locationName.trim() !== '' && locationName !== 'No Location Specified') {
                itemData.delivery_location_name = locationName;
            }
            
            tableData.push(itemData);
        });
        
        return tableData;
    }

    // Function to update quantity field placeholder and validation
function updateQuantityValidation() {
    var selectedOption = $('#pallet_type option:selected');
    if (selectedOption.length > 0 && selectedOption.val() !== '') {
        var availableQty = parseInt(selectedOption.data('available-qty')) || 0;
        var locationName = selectedOption.data('location-name') || '';
        
        // Update placeholder and title
        $('#quantity').attr('placeholder', 'Max: ' + availableQty);
        $('#quantity').attr('title', 'Available quantity: ' + availableQty + (locationName ? ' at ' + locationName : ''));
        
        // Update max attribute for HTML5 validation
        $('#quantity').attr('max', availableQty);
        
        // Show available quantity info
        var infoText = availableQty > 0 ? 
            '<span class="text-success"><i class="fas fa-check-circle mr-1"></i>Available: ' + availableQty + '</span>' :
            '<span class="text-danger"><i class="fas fa-exclamation-triangle mr-1"></i>No quantity available in PO</span>';
        
        if (!locationName || locationName === 'No Location Specified') {
            infoText += '<br><small class="text-muted">No specific delivery location</small>';
        } else {
            infoText += '<br><small class="text-info"><i class="fas fa-map-marker-alt mr-1"></i>' + locationName + '</small>';
        }
        
        // Update pallet info with availability
        $('#pallet_info').html(infoText);
    } else {
        // Reset validation
        $('#quantity').removeAttr('placeholder').removeAttr('title').removeAttr('max');
        $('#pallet_info').html('');
    }
}

// Update validation when pallet type changes
$('#pallet_type').change(function() {
    updateQuantityValidation();
});

// Real-time validation as user types quantity
$('#quantity').on('input', function() {
    var selectedOption = $('#pallet_type option:selected');
    if (selectedOption.length > 0 && selectedOption.val() !== '') {
        var availableQty = parseInt(selectedOption.data('available-qty')) || 0;
        var quantity = parseInt($(this).val()) || 0;
        
        if (availableQty > 0 && quantity > availableQty) {
            $(this).addClass('is-invalid');
            $('#pallet_info').html('<span class="text-danger"><i class="fas fa-exclamation-circle mr-1"></i>Quantity exceeds available ' + availableQty + '</span>');
        } else {
            $(this).removeClass('is-invalid');
            updateQuantityValidation();
        }
    }
});

    function updateOrderSummary() {
        var totalPallets = 0;
        var itemCount = 0;
        
        $('#orderItemsBody tr').each(function() {
            var qtyText = $(this).find('td:eq(4)').text();
            var qty = parseInt(qtyText.split('<')[0].trim()) || 0;
            totalPallets += qty;
            itemCount++;
        });
        
        $('#totalPallets').text(totalPallets);
        $('#itemCount').text(itemCount + ' item(s)');
    }

    // Create order
    $('#btnCreateOrder').click(function() {
        if ($('#orderItemsBody tr').length === 0) {
            showError('Please add at least one pallet to the order');
            return;
        }
        
        if (!$('#inquiry_select').val()) {
            showError('Please select an active PO order');
            $('#inquiry_select').focus();
            return;
        }
        
        if (!$('#orderdate').val()) {
            showError('Please select order date');
            $('#orderdate').focus();
            return;
        }
        
        // Prepare table data with delivery location
        var tableData = prepareTableData();
        
        var orderData = {
            orderdate: $('#orderdate').val(),
            inquiry_id: $('#inquiry_id').val(),
            customer_id: $('#customer_id').val(),
            po_order_id: $('#po_order_id').val(),
            remark: $('#remark').val(),
            tableData: tableData
        };
        
        $('#btnCreateOrder').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Creating...');
        
        $.ajax({
            url: '<?php echo base_url(); ?>Customerporder/Porderinsert',
            type: 'POST',
            dataType: 'json',
            data: orderData,
            success: function(response) {
                if (response.status == 1) {
                    showSuccess('<strong>✅ Delivery Order Created Successfully!</strong><br>' +
                               'Delivery Order ID: DO-' + response.order_id + '<br>' +
                               'PO Order status updated to Completed (Status 2)');
                    $('#createOrderModal').modal('hide');
                    orderTable.ajax.reload();
                } else {
                    showError('Error: ' + (response.message || 'Unknown error'));
                }
                $('#btnCreateOrder').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Create Order');
            },
            error: function(xhr, status, error) {
                showError('Error creating order: ' + error);
                $('#btnCreateOrder').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Create Order');
            }
        });
    });

    // ==================== EDIT ORDER FUNCTIONS ====================

    // Load edit order modal
    $(document).on('click', '.btn-edit', function() {
        var orderId = $(this).data('id');
        
        $('#editOrderModal').modal('show');
        $('#edit_orderItemsBody').empty();
        $('#edit_totalPallets').text('0');
        $('#edit_itemCount').text('No items added');
        
        $.ajax({
            url: '<?php echo base_url(); ?>Customerporder/getOrderForEdit',
            type: 'POST',
            dataType: 'json',
            data: { order_id: orderId },
            success: function(response) {
                if (response.status) {
                    loadEditOrderModal(response.order, response.items);
                } else {
                    showError(response.message);
                    $('#editOrderModal').modal('hide');
                }
            },
            error: function() {
                showError('Error loading order details');
                $('#editOrderModal').modal('hide');
            }
        });
    });

    function loadEditOrderModal(order, items) {
        // Clear edit modal
        $('#edit_orderItemsBody').empty();
        
        // Set order details
        $('#edit_order_id').val(order.idtbl_delivery_porder);
        $('#edit_orderdate').val(order.podate);
        $('#edit_remark').val(order.remarks || '');
        
        // Set inquiry, customer, and PO details
        $('#edit_inquiry_id').val(order.inquiry_id || '');
        $('#edit_customer_id').val(order.customer_id || '');
        $('#edit_po_order_id').val(order.po_order_id || '');
        $('#edit_customer_display').val(order.customer_name || '');
        $('#edit_po_number_display').val(order.po_no || 'No PO');
        
        // Load ACTIVE PO orders dropdown for edit mode
        $.ajax({
            url: '<?php echo base_url(); ?>Customerporder/getActivePOOrders',
            type: 'GET',
            dataType: 'json',
            success: function(inquiries) {
                var options = '<option value="">Select Active PO Order</option>';
                $.each(inquiries, function(i, inquiry) {
                    var selected = (order.inquiry_id == inquiry.inquiry_id) ? 'selected' : '';
                    options += '<option value="' + inquiry.inquiry_id + '" ' +
                               'data-customer-id="' + inquiry.customer_id + '" ' +
                               'data-customer-name="' + inquiry.customer_name + '" ' + selected + '>' +
                               (inquiry.po_no || 'PO-' + inquiry.inquiry_id) + ' - ' +
                               inquiry.customer_name +
                               '</option>';
                });
                $('#edit_inquiry_select').html(options);
            }
        });
        
        // Load items into edit table
        var totalPallets = 0;
        $.each(items, function(index, item) {
            // Use item date if available, otherwise use order date
            var itemDate = item.item_date && item.item_date !== '0000-00-00' ? item.item_date : order.podate;
            var size = (item.length && item.width) ? item.length + '×' + item.width : item.size || '';
            
            var row = '<tr>';
            row += '<td>' + item.pallet_name + '</td>';
            row += '<td class="text-center">' + size + '</td>';
            row += '<td class="text-center">' + (item.delivery_location_name || '-') + '</td>';
            row += '<td class="text-center edit-item-date-cell">' + itemDate + '</td>';
            row += '<td class="text-center">' + item.quantity + '</td>';
            row += '<td>' + (item.notes || '-') + '</td>';
            row += '<td class="text-center">';
            row += '<button type="button" class="btn btn-warning btn-sm btn-edit-edit-item mr-1">';
            row += '<i class="fas fa-edit"></i></button>';
            row += '<button type="button" class="btn btn-danger btn-sm btn-remove-edit-item">';
            row += '<i class="fas fa-trash"></i></button>';
            row += '</td>';
            // Hidden fields
            row += '<td class="d-none edit-item-pallet-id">' + item.pallet_type_id + '</td>';
            row += '<td class="d-none edit-item-date">' + itemDate + '</td>';
            row += '<td class="d-none edit-item-notes">' + (item.notes || '') + '</td>';
            row += '</tr>';
            
            $('#edit_orderItemsBody').append(row);
            totalPallets += parseInt(item.quantity);
        });
        
        $('#edit_totalPallets').text(totalPallets);
        $('#edit_itemCount').text(items.length + ' item(s)');
    }

    // Remove item from edit list
    $(document).on('click', '.btn-remove-edit-item', function() {
        $(this).closest('tr').remove();
        updateEditOrderSummary();
        showInfo('Item removed from order');
    });

    // Edit item in edit list
    $(document).on('click', '.btn-edit-edit-item', function() {
        var row = $(this).closest('tr');
        var palletId = row.find('.edit-item-pallet-id').text();
        var quantity = parseInt(row.find('td:eq(4)').text());
        var itemDate = row.find('.edit-item-date').text();
        var notes = row.find('.edit-item-notes').text();
        
        // Load selected pallet type
        $('#edit_pallet_type').val(palletId).trigger('change');
        $('#edit_quantity').val(quantity);
        $('#edit_item_date').val(itemDate);
        $('#edit_notes').val(notes);
        
        // Remove the row
        row.remove();
        updateEditOrderSummary();
        showInfo('Item loaded for editing');
    });

    // Add item to edit list
    $('#btnAddEditItem').click(function() {
        var palletType = $('#edit_pallet_type').val();
        var selectedOption = $('#edit_pallet_type option:selected');
        var palletText = selectedOption.text();
        var itemDate = $('#edit_item_date').val();
        var quantity = parseInt($('#edit_quantity').val());
        var notes = $('#edit_notes').val();
        
        // Validation
        if (!palletType || !palletType.trim()) {
            showError('Please select a pallet type');
            $('#edit_pallet_type').focus();
            return;
        }
        
        if (!quantity || quantity < 1) {
            showError('Please enter a valid quantity (minimum 1)');
            $('#edit_quantity').focus();
            return;
        }
        
        if (!itemDate) {
            showError('Please select an item date');
            $('#edit_item_date').focus();
            return;
        }
        
        // Extract information from option
        var palletName = palletText.split(' (')[0];
        var size = palletText.match(/\(([^)]+)\)/);
        size = size ? size[1] : '';
        
        // Check if this pallet type already exists for the same date
        var duplicate = false;
        $('#edit_orderItemsBody tr').each(function() {
            var existingPalletId = $(this).find('.edit-item-pallet-id').text().trim();
            var existingDate = $(this).find('.edit-item-date').text().trim();
            if (existingPalletId === palletType && existingDate === itemDate) {
                duplicate = true;
                return false;
            }
        });
        
        if (duplicate) {
            if (confirm('This pallet type already exists for the same date. Do you want to update the quantity instead?')) {
                $('#edit_orderItemsBody tr').each(function() {
                    var existingPalletId = $(this).find('.edit-item-pallet-id').text().trim();
                    var existingDate = $(this).find('.edit-item-date').text().trim();
                    if (existingPalletId === palletType && existingDate === itemDate) {
                        // Update quantity
                        var existingQty = parseInt($(this).find('td:eq(4)').text()) || 0;
                        var newQty = existingQty + quantity;
                        $(this).find('td:eq(4)').text(newQty);
                        
                        // Update notes if provided
                        if (notes && notes.trim()) {
                            var existingNotes = $(this).find('td:eq(5)').text();
                            if (existingNotes === '-' || !existingNotes.trim()) {
                                $(this).find('td:eq(5)').text(notes);
                                $(this).find('.edit-item-notes').text(notes);
                            } else if (existingNotes !== notes) {
                                $(this).find('td:eq(5)').text(existingNotes + '; ' + notes);
                                $(this).find('.edit-item-notes').text(existingNotes + '; ' + notes);
                            }
                        }
                        showInfo('Quantity updated for existing pallet');
                        return false;
                    }
                });
            } else {
                return;
            }
        } else {
            // Add new row
            var row = '<tr>';
            row += '<td>' + palletName + '</td>';
            row += '<td class="text-center">' + size + '</td>';
            row += '<td class="text-center">-</td>';
            row += '<td class="text-center edit-item-date-cell">' + itemDate + '</td>';
            row += '<td class="text-center">' + quantity + '</td>';
            row += '<td>' + (notes || '-') + '</td>';
            row += '<td class="text-center">';
            row += '<button type="button" class="btn btn-warning btn-sm btn-edit-edit-item mr-1">';
            row += '<i class="fas fa-edit"></i></button>';
            row += '<button type="button" class="btn btn-danger btn-sm btn-remove-edit-item">';
            row += '<i class="fas fa-trash"></i></button>';
            row += '</td>';
            // Hidden fields
            row += '<td class="d-none edit-item-pallet-id">' + palletType + '</td>';
            row += '<td class="d-none edit-item-date">' + itemDate + '</td>';
            row += '<td class="d-none edit-item-notes">' + (notes || '') + '</td>';
            row += '</tr>';
            
            $('#edit_orderItemsBody').append(row);
            showSuccess('Item added to order');
        }
        
        // Clear edit form
        $('#edit_quantity').val('1');
        $('#edit_item_date').val('<?php echo date('Y-m-d') ?>');
        $('#edit_notes').val('');
        $('#edit_pallet_type').val('').trigger('change');
        updateEditOrderSummary();
    });

    // Update edit order summary
    function updateEditOrderSummary() {
        var totalPallets = 0;
        var itemCount = 0;
        
        $('#edit_orderItemsBody tr').each(function() {
            var qty = parseInt($(this).find('td:eq(4)').text()) || 0;
            totalPallets += qty;
            itemCount++;
        });
        
        $('#edit_totalPallets').text(totalPallets);
        $('#edit_itemCount').text(itemCount + ' item(s)');
    }

    // Update order
    $('#btnUpdateOrder').click(function() {
        if ($('#edit_orderItemsBody tr').length === 0) {
            showError('Please add at least one pallet to the order');
            return;
        }
        
        if (!$('#edit_orderdate').val()) {
            showError('Please select order date');
            $('#edit_orderdate').focus();
            return;
        }
        
        // Prepare table data
        var tableData = [];
        $('#edit_orderItemsBody tr').each(function() {
            var row = $(this);
            
            // Get quantity
            var quantity = parseInt(row.find('td:eq(4)').text()) || 0;
            
            // Get item date from hidden field
            var itemDate = row.find('.edit-item-date').text().trim();
            
            // If item date is empty, use order date
            if (!itemDate) {
                itemDate = $('#edit_orderdate').val();
            }
            
            // Get other data
            var palletTypeId = row.find('.edit-item-pallet-id').text().trim();
            var notes = row.find('.edit-item-notes').text().trim();
            
            tableData.push({
                pallet_type_id: palletTypeId,
                quantity: quantity,
                item_date: itemDate,
                notes: notes
            });
        });
        
        var orderData = {
            order_id: $('#edit_order_id').val(),
            orderdate: $('#edit_orderdate').val(),
            remark: $('#edit_remark').val(),
            tableData: tableData
        };
        
        $('#btnUpdateOrder').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Updating...');
        
        $.ajax({
            url: '<?php echo base_url(); ?>Customerporder/updateOrder',
            type: 'POST',
            dataType: 'json',
            data: orderData,
            success: function(response) {
                if (response.status == 1) {
                    showSuccess(response.message);
                    $('#editOrderModal').modal('hide');
                    orderTable.ajax.reload();
                } else {
                    showError('Error: ' + (response.message || 'Unknown error'));
                }
                $('#btnUpdateOrder').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Update Order');
            },
            error: function(xhr, status, error) {
                showError('Error updating order: ' + error);
                $('#btnUpdateOrder').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Update Order');
            }
        });
    });

    // ==================== ORDER ACTIONS ====================

    // Confirm order
    $(document).on('click', '.btn-confirm', function() {
        var orderId = $(this).data('id');
        var button = $(this);
        
        var confirmMessage = 'Are you sure you want to confirm this delivery order?\n\n' +
                           '✅ <strong>This will update:</strong>\n' +
                           '1. Delivery Order → Confirmed & Processing\n' +
                           '2. Related PO Order → Handover (Status 5)\n\n' +
                           '<span class="text-danger">This action cannot be undone!</span>';
        
        if (confirm(confirmMessage.replace(/<[^>]*>/g, ''))) {
            button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
            
            $.ajax({
                url: '<?php echo base_url(); ?>Customerporder/confirmOrder',
                type: 'POST',
                dataType: 'json',
                data: { order_id: orderId },
                success: function(response) {
                    if (response.status) {
                        var successMsg = '<strong>✅ Order Confirmed Successfully!</strong><br>';
                        successMsg += 'Delivery Order marked as Confirmed & Processing<br>';
                        successMsg += 'PO Order status updated to Handover (Status 5)';
                        
                        if (response.updates) {
                            successMsg += '<br><small class="text-muted">';
                            successMsg += '• ' + response.updates.delivery_order + '<br>';
                            successMsg += '• ' + response.updates.po_order;
                            successMsg += '</small>';
                        }
                        
                        showSuccess(successMsg);
                        orderTable.ajax.reload();
                    } else {
                        showError(response.message || 'Error confirming order');
                        button.prop('disabled', false).html('<i class="fas fa-check"></i>');
                    }
                },
                error: function(xhr, status, error) {
                    showError('Error confirming order: ' + error);
                    button.prop('disabled', false).html('<i class="fas fa-check"></i>');
                }
            });
        }
    });

    // Cancel order
    $(document).on('click', '.btn-cancel', function() {
        var orderId = $(this).data('id');
        var button = $(this);
        
        var confirmMessage = 'Are you sure you want to cancel this delivery order?\n\n' +
                           '⚠️  <strong>This will:</strong>\n' +
                           '1. Cancel the Delivery Order\n' +
                           '2. Revert Related PO Order status back to Active (1)\n' +
                           '3. Make the PO available for new Delivery Orders\n\n' +
                           '<span class="text-danger">This action cannot be undone!</span>';
        
        if (confirm(confirmMessage.replace(/<[^>]*>/g, ''))) {
            button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
            
            $.ajax({
                url: '<?php echo base_url(); ?>Customerporder/cancelOrder',
                type: 'POST',
                dataType: 'json',
                data: { order_id: orderId },
                success: function(response) {
                    if (response.status) {
                        var successMsg = '<strong>✅ Order Cancelled Successfully!</strong><br>';
                        successMsg += 'Delivery Order marked as Cancelled<br>';
                        successMsg += 'PO Order status reverted to Active (Status 1)';
                        
                        if (response.updates) {
                            successMsg += '<br><small class="text-muted">';
                            successMsg += '• ' + response.updates.delivery_order + '<br>';
                            successMsg += '• ' + response.updates.po_order;
                            successMsg += '</small>';
                        }
                        
                        showSuccess(successMsg);
                        orderTable.ajax.reload();
                    } else {
                        showError(response.message || 'Error cancelling order');
                        button.prop('disabled', false).html('<i class="fas fa-ban"></i>');
                    }
                },
                error: function(xhr, status, error) {
                    showError('Error cancelling order: ' + error);
                    button.prop('disabled', false).html('<i class="fas fa-ban"></i>');
                }
            });
        }
    });

    // Edit item dates
    $(document).on('click', '.btn-edit-dates', function() {
        var orderId = $(this).data('id');
        
        // Load items for date editing
        $.ajax({
            url: '<?php echo base_url(); ?>Customerporder/getOrderItemsForDateEdit',
            type: 'POST',
            dataType: 'json',
            data: { order_id: orderId },
            success: function(response) {
                if (response.status) {
                    showEditDatesModal(response);
                } else {
                    showError(response.message || 'Error loading items for date editing');
                }
            },
            error: function() {
                showError('Error loading items for date editing');
            }
        });
    });

    // Mark as Processing
    $(document).on('click', '.btn-processing', function() {
        var orderId = $(this).data('id');
        var button = $(this);
        
        if (confirm('Mark this order as Processing?')) {
            button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
            
            $.ajax({
                url: '<?php echo base_url(); ?>Customerporder/markAsProcessing',
                type: 'POST',
                dataType: 'json',
                data: { order_id: orderId },
                success: function(response) {
                    if (response.status) {
                        showSuccess(response.message);
                        orderTable.ajax.reload();
                    } else {
                        showError(response.message || 'Error updating status');
                        button.prop('disabled', false).html('<i class="fas fa-cogs"></i>');
                    }
                },
                error: function() {
                    showError('Error updating status');
                    button.prop('disabled', false).html('<i class="fas fa-cogs"></i>');
                }
            });
        }
    });

    // Mark as Dispatched
    $(document).on('click', '.btn-dispatch', function() {
        var orderId = $(this).data('id');
        var button = $(this);
        
        if (confirm('Mark this order as Dispatched?')) {
            button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
            
            $.ajax({
                url: '<?php echo base_url(); ?>Customerporder/markAsDispatched',
                type: 'POST',
                dataType: 'json',
                data: { order_id: orderId },
                success: function(response) {
                    if (response.status) {
                        showSuccess(response.message);
                        orderTable.ajax.reload();
                    } else {
                        showError(response.message || 'Error updating status');
                        button.prop('disabled', false).html('<i class="fas fa-truck"></i>');
                    }
                },
                error: function() {
                    showError('Error updating status');
                    button.prop('disabled', false).html('<i class="fas fa-truck"></i>');
                }
            });
        }
    });

    // Mark as Completed
    $(document).on('click', '.btn-complete', function() {
        var orderId = $(this).data('id');
        var button = $(this);
        
        if (confirm('Mark this order as Completed?')) {
            button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
            
            $.ajax({
                url: '<?php echo base_url(); ?>Customerporder/markAsCompleted',
                type: 'POST',
                dataType: 'json',
                data: { order_id: orderId },
                success: function(response) {
                    if (response.status) {
                        showSuccess(response.message);
                        orderTable.ajax.reload();
                    } else {
                        showError(response.message || 'Error updating status');
                        button.prop('disabled', false).html('<i class="fas fa-check-circle"></i>');
                    }
                },
                error: function() {
                    showError('Error updating status');
                    button.prop('disabled', false).html('<i class="fas fa-check-circle"></i>');
                }
            });
        }
    });

    // Delete order
    $(document).on('click', '.btn-delete', function() {
        var orderId = $(this).data('id');
        var button = $(this);
        
        if (confirm('Are you sure you want to delete this delivery order?\n\nThis action cannot be undone.')) {
            button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
            
            $.ajax({
                url: '<?php echo base_url(); ?>Customerporder/deleteOrder',
                type: 'POST',
                dataType: 'json',
                data: { order_id: orderId },
                success: function(response) {
                    if (response.status) {
                        showSuccess(response.message);
                        orderTable.ajax.reload();
                    } else {
                        showError(response.message || 'Error deleting order');
                        button.prop('disabled', false).html('<i class="fas fa-trash"></i>');
                    }
                },
                error: function() {
                    showError('Error deleting order');
                    button.prop('disabled', false).html('<i class="fas fa-trash"></i>');
                }
            });
        }
    });

    // View order details
    $(document).on('click', '.btn-view', function() {
        var orderId = $(this).data('id');
        
        $('#viewOrderContent').html('<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-2x"></i><br>Loading...</div>');
        
        $.ajax({
            url: '<?php echo base_url(); ?>Customerporder/PorderdetailsView',
            type: 'POST',
            data: { recordID: orderId },
            success: function(response) {
                $('#viewOrderContent').html(response);
                $('#viewOrderModal').modal('show');
                
                // Add print functionality
                $('.btn-print-view').click(function() {
                    var orderId = $(this).data('id');
                    window.open('<?php echo base_url(); ?>Customerporder/generate_pdf/' + orderId, '_blank');
                });
            },
            error: function() {
                $('#viewOrderContent').html('<div class="alert alert-danger">Error loading order details.</div>');
            }
        });
    });



    // ==================== DATE FILTER SUMMARY FUNCTIONS ====================

// Filter items by date range
$('#btnFilterDates').click(function() {
    var fromDate = $('#filterFromDate').val();
    var toDate = $('#filterToDate').val();
    var status = $('#filterStatus').val();
    
    if (!fromDate || !toDate) {
        showError('Please select both from and to dates');
        return;
    }
    
    if (new Date(fromDate) > new Date(toDate)) {
        showError('From date cannot be after To date');
        return;
    }
    
    $('#btnFilterDates').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Filtering...');
    
    $.ajax({
        url: '<?php echo base_url(); ?>Customerporder/getItemsByDateRange',
        type: 'POST',
        dataType: 'json',
        data: {
            from_date: fromDate,
            to_date: toDate,
            status: status
        },
        success: function(response) {
            $('#btnFilterDates').prop('disabled', false).html('<i class="fas fa-search mr-1"></i> Filter Items');
            
            if (response.status) {
                displayFilteredItems(response.items, fromDate, toDate);
                showSuccess('Found ' + response.item_count + ' items in selected date range');
            } else {
                showError(response.message || 'No items found for selected date range');
                $('#filterResultsSection').hide();
            }
        },
        error: function(xhr, status, error) {
            $('#btnFilterDates').prop('disabled', false).html('<i class="fas fa-search mr-1"></i> Filter Items');
            showError('Error filtering items: ' + error);
        }
    });
});

// Display filtered items
function displayFilteredItems(items, fromDate, toDate) {
    var html = '';
    var itemCount = items.length;
    
    if (items && items.length > 0) {
        // Group items by order for better organization
        var ordersMap = {};
        
        $.each(items, function(index, item) {
            var orderId = item.order_id;
            if (!ordersMap[orderId]) {
                ordersMap[orderId] = {
                    order_number: item.order_number,
                    order_date: item.order_date,
                    customer_name: item.customer_name,
                    status: item.order_status,
                    items: []
                };
            }
            ordersMap[orderId].items.push(item);
        });
        
        var orderIndex = 0;
        $.each(ordersMap, function(orderId, orderData) {
            // Add order header row
            var statusClass = getStatusClass(orderData.status);
            var statusText = getStatusText(orderData.status);
            
            html += '<tr class="order-group-header">';
            html += '<td colspan="9" class="small font-weight-bold">';
            html += '<i class="fas fa-file-invoice mr-2"></i>';
            html += orderData.order_number + ' - ' + orderData.customer_name;
            html += ' <span class="badge ' + statusClass + ' ml-2">' + statusText + '</span>';
            html += ' <span class="text-muted ml-2">' + orderData.order_date + '</span>';
            html += '</td>';
            html += '</tr>';
            
            // Add items for this order
            $.each(orderData.items, function(itemIndex, item) {
                var itemStatusClass = getStatusClass(item.item_status || item.order_status);
                var itemStatusText = getStatusText(item.item_status || item.order_status);
                var location = item.delivery_location_name || item.location_name || '-';
                
                html += '<tr class="item-row" data-order-id="' + orderId + '" data-item-id="' + item.item_id + '">';
                html += '<td class="text-center">';
                html += '<input type="checkbox" class="item-checkbox" data-order-id="' + orderId + '" ';
                html += 'data-item-id="' + item.item_id + '" data-quantity="' + item.quantity + '">';
                html += '</td>';
                html += '<td class="text-center font-weight-bold">' + orderData.order_number + '</td>';
                html += '<td class="text-center">' + orderData.order_date + '</td>';
                html += '<td>' + orderData.customer_name + '</td>';
                html += '<td>' + item.pallet_name + ' (' + item.size + ')</td>';
                html += '<td class="text-center">' + item.item_date + '</td>';
                html += '<td class="text-center font-weight-bold">' + item.quantity + '</td>';
                html += '<td class="text-center"><span class="badge ' + itemStatusClass + '">' + itemStatusText + '</span></td>';
                html += '<td class="text-center">' + location + '</td>';
                html += '</tr>';
                
                orderIndex++;
            });
        });
        
        $('#filteredItemsBody').html(html);
        $('#filteredCount').text(itemCount + ' items in ' + Object.keys(ordersMap).length + ' orders');
        $('#filterResultsSection').show();
        updateSelectedCount();
    } else {
        html = '<tr><td colspan="9" class="text-center py-4 text-muted">No items found for selected date range</td></tr>';
        $('#filteredItemsBody').html(html);
        $('#filteredCount').text('0 items');
        $('#filterResultsSection').show();
    }
}

// Select/Deselect all items
$('#selectAllItems').change(function() {
    var isChecked = $(this).prop('checked');
    $('.item-checkbox').prop('checked', isChecked);
    updateSelectedCount();
});

// Update selected items count
function updateSelectedCount() {
    var selectedCount = $('.item-checkbox:checked').length;
    var selectedQty = 0;
    
    $('.item-checkbox:checked').each(function() {
        selectedQty += parseInt($(this).data('quantity')) || 0;
    });
    
    $('#selectedItemsCount').html('<strong>' + selectedCount + '</strong> items selected (' + selectedQty + ' pallets)');
    
    if (selectedCount > 0) {
        $('#btnGenerateFilterSummary').prop('disabled', false);
    } else {
        $('#btnGenerateFilterSummary').prop('disabled', true);
    }
}

// Handle individual checkbox changes
$(document).on('change', '.item-checkbox', function() {
    updateSelectedCount();
});

// Generate filter summary
$('#btnGenerateFilterSummary').click(function() {
    var selectedItems = [];
    var groupByOrder = $('#groupByOrder').prop('checked');
    
    $('.item-checkbox:checked').each(function() {
        var orderId = $(this).data('order-id');
        var itemId = $(this).data('item-id');
        var quantity = parseInt($(this).data('quantity')) || 0;
        
        // Get row data
        var row = $(this).closest('tr');
        var orderNumber = row.find('td:eq(1)').text();
        var orderDate = row.find('td:eq(2)').text();
        var customerName = row.find('td:eq(3)').text();
        var palletInfo = row.find('td:eq(4)').text();
        var itemDate = row.find('td:eq(5)').text();
        var location = row.find('td:eq(8)').text();
        var status = row.find('td:eq(7) .badge').text();
        
        // Extract pallet name and size
        var palletParts = palletInfo.split(' (');
        var palletName = palletParts[0];
        var size = palletParts.length > 1 ? palletParts[1].replace(')', '') : '';
        
        selectedItems.push({
            order_id: orderId,
            item_id: itemId,
            order_number: orderNumber,
            order_date: orderDate,
            customer_name: customerName,
            pallet_name: palletName,
            size: size,
            item_date: itemDate,
            quantity: quantity,
            location: location,
            status: status,
            group_key: groupByOrder ? orderId : customerName
        });
    });
    
    if (selectedItems.length === 0) {
        showError('Please select at least one item');
        return;
    }
    
    generateDateFilterSummary(selectedItems);
});

// Generate the summary report
function generateDateFilterSummary(items) {
    var fromDate = $('#filterFromDate').val();
    var toDate = $('#filterToDate').val();
    var status = $('#filterStatus').val();
    var statusText = $('#filterStatus option:selected').text();
    var groupBy = $('#summaryGroupBy').val();
    var sortBy = $('#summarySortBy').val();
    var showDetails = $('#showDetails').prop('checked');
    
    // Calculate totals
    var totalQty = 0;
    var orderIds = [];
    var customerNames = [];
    var palletTypes = [];
    
    $.each(items, function(i, item) {
        totalQty += parseInt(item.quantity) || 0;
        if (orderIds.indexOf(item.order_id) === -1) orderIds.push(item.order_id);
        if (customerNames.indexOf(item.customer_name) === -1) customerNames.push(item.customer_name);
        
        var palletKey = item.pallet_name + ' (' + item.size + ')';
        if (palletTypes.indexOf(palletKey) === -1) palletTypes.push(palletKey);
    });
    
    // Update summary header
    var periodText = fromDate + ' to ' + toDate;
    if (status) {
        periodText += ' (' + statusText + ')';
    }
    
    $('#summaryPeriod').text(periodText);
    $('#summaryPeriodDetail').text(periodText);
    $('#summaryOrderCount').text(orderIds.length);
    $('#summaryItemCount').text(items.length);
    $('#summaryTotalQty').text(totalQty);
    $('#summaryGeneratedTime').text(new Date().toLocaleString());
    
    // Generate summary table based on grouping
    var summaryHtml = '';
    var aggregatedHtml = '';
    var aggregatedData = {};
    
    // Sort items
    items.sort(function(a, b) {
        switch(sortBy) {
            case 'order_date':
                return new Date(a.order_date) - new Date(b.order_date);
            case 'item_date':
                return new Date(a.item_date) - new Date(b.item_date);
            case 'customer':
                return a.customer_name.localeCompare(b.customer_name);
            case 'quantity':
                return b.quantity - a.quantity;
            default:
                return a.order_number.localeCompare(b.order_number);
        }
    });
    
    if (groupBy === 'order') {
        // Group by order
        var ordersMap = {};
        $.each(items, function(i, item) {
            if (!ordersMap[item.order_id]) {
                ordersMap[item.order_id] = {
                    order_number: item.order_number,
                    order_date: item.order_date,
                    customer_name: item.customer_name,
                    status: item.status,
                    items: [],
                    total_qty: 0
                };
            }
            ordersMap[item.order_id].items.push(item);
            ordersMap[item.order_id].total_qty += parseInt(item.quantity) || 0;
        });
        
        var orderIndex = 1;
        $.each(ordersMap, function(orderId, orderData) {
            // Add order header
            summaryHtml += '<tr class="order-group-header">';
            summaryHtml += '<td colspan="9" class="small font-weight-bold">';
            summaryHtml += '<i class="fas fa-file-invoice mr-2"></i>';
            summaryHtml += orderData.order_number + ' - ' + orderData.customer_name;
            summaryHtml += ' <span class="badge badge-info ml-2">' + orderData.order_date + '</span>';
            summaryHtml += ' <span class="badge badge-success ml-2">Total: ' + orderData.total_qty + ' pallets</span>';
            summaryHtml += '</td>';
            summaryHtml += '</tr>';
            
            // Add order items
            $.each(orderData.items, function(itemIdx, item) {
                summaryHtml += '<tr>';
                summaryHtml += '<td class="text-center">' + orderIndex + '.' + (itemIdx + 1) + '</td>';
                summaryHtml += '<td>' + item.order_number + '</td>';
                summaryHtml += '<td>' + item.customer_name + '</td>';
                summaryHtml += '<td>' + item.pallet_name + ' (' + item.size + ')</td>';
                summaryHtml += '<td class="text-center">' + item.item_date + '</td>';
                summaryHtml += '<td class="text-center">' + (item.location || '-') + '</td>';
                summaryHtml += '<td class="text-center font-weight-bold">' + item.quantity + '</td>';
                summaryHtml += '<td class="text-center"><span class="badge badge-secondary">' + item.status + '</span></td>';
                summaryHtml += '<td class="text-center">' + item.order_date + '</td>';
                summaryHtml += '</tr>';
            });
            
            orderIndex++;
            
            // Add to aggregated data
            aggregatedData[orderData.order_number] = {
                group_name: orderData.order_number,
                details: orderData.customer_name + ' (' + orderData.order_date + ')',
                orders: 1,
                items: orderData.items.length,
                total_qty: orderData.total_qty
            };
        });
        
    } else if (groupBy === 'pallet') {
        // Group by pallet type
        var palletsMap = {};
        $.each(items, function(i, item) {
            var palletKey = item.pallet_name + ' (' + item.size + ')';
            if (!palletsMap[palletKey]) {
                palletsMap[palletKey] = {
                    pallet_name: item.pallet_name,
                    size: item.size,
                    items: [],
                    total_qty: 0,
                    orders: [],
                    customers: []
                };
            }
            palletsMap[palletKey].items.push(item);
            palletsMap[palletKey].total_qty += parseInt(item.quantity) || 0;
            if (palletsMap[palletKey].orders.indexOf(item.order_number) === -1) {
                palletsMap[palletKey].orders.push(item.order_number);
            }
            if (palletsMap[palletKey].customers.indexOf(item.customer_name) === -1) {
                palletsMap[palletKey].customers.push(item.customer_name);
            }
        });
        
        var palletIndex = 1;
        $.each(palletsMap, function(palletKey, palletData) {
            // Add pallet header
            summaryHtml += '<tr class="pallet-group-header">';
            summaryHtml += '<td colspan="9" class="small font-weight-bold">';
            summaryHtml += '<i class="fas fa-pallet mr-2"></i>';
            summaryHtml += palletData.pallet_name + ' (' + palletData.size + ')';
            summaryHtml += ' <span class="badge badge-info ml-2">' + palletData.orders.length + ' orders</span>';
            summaryHtml += ' <span class="badge badge-success ml-2">Total: ' + palletData.total_qty + ' pallets</span>';
            summaryHtml += '</td>';
            summaryHtml += '</tr>';
            
            // Add pallet items
            $.each(palletData.items, function(itemIdx, item) {
                summaryHtml += '<tr>';
                summaryHtml += '<td class="text-center">' + palletIndex + '.' + (itemIdx + 1) + '</td>';
                summaryHtml += '<td>' + item.order_number + '</td>';
                summaryHtml += '<td>' + item.customer_name + '</td>';
                summaryHtml += '<td>' + item.pallet_name + ' (' + item.size + ')</td>';
                summaryHtml += '<td class="text-center">' + item.item_date + '</td>';
                summaryHtml += '<td class="text-center">' + (item.location || '-') + '</td>';
                summaryHtml += '<td class="text-center font-weight-bold">' + item.quantity + '</td>';
                summaryHtml += '<td class="text-center"><span class="badge badge-secondary">' + item.status + '</span></td>';
                summaryHtml += '<td class="text-center">' + item.order_date + '</td>';
                summaryHtml += '</tr>';
            });
            
            palletIndex++;
            
            // Add to aggregated data
            aggregatedData[palletKey] = {
                group_name: palletData.pallet_name,
                details: palletData.size + ' | ' + palletData.customers.length + ' customers',
                orders: palletData.orders.length,
                items: palletData.items.length,
                total_qty: palletData.total_qty
            };
        });
        
    } else if (groupBy === 'customer') {
        // Group by customer
        var customersMap = {};
        $.each(items, function(i, item) {
            if (!customersMap[item.customer_name]) {
                customersMap[item.customer_name] = {
                    customer_name: item.customer_name,
                    items: [],
                    total_qty: 0,
                    orders: []
                };
            }
            customersMap[item.customer_name].items.push(item);
            customersMap[item.customer_name].total_qty += parseInt(item.quantity) || 0;
            if (customersMap[item.customer_name].orders.indexOf(item.order_number) === -1) {
                customersMap[item.customer_name].orders.push(item.order_number);
            }
        });
        
        var customerIndex = 1;
        $.each(customersMap, function(customerName, customerData) {
            // Add customer header
            summaryHtml += '<tr class="customer-group-header">';
            summaryHtml += '<td colspan="9" class="small font-weight-bold">';
            summaryHtml += '<i class="fas fa-user mr-2"></i>';
            summaryHtml += customerData.customer_name;
            summaryHtml += ' <span class="badge badge-info ml-2">' + customerData.orders.length + ' orders</span>';
            summaryHtml += ' <span class="badge badge-success ml-2">Total: ' + customerData.total_qty + ' pallets</span>';
            summaryHtml += '</td>';
            summaryHtml += '</tr>';
            
            // Add customer items
            $.each(customerData.items, function(itemIdx, item) {
                summaryHtml += '<tr>';
                summaryHtml += '<td class="text-center">' + customerIndex + '.' + (itemIdx + 1) + '</td>';
                summaryHtml += '<td>' + item.order_number + '</td>';
                summaryHtml += '<td>' + item.customer_name + '</td>';
                summaryHtml += '<td>' + item.pallet_name + ' (' + item.size + ')</td>';
                summaryHtml += '<td class="text-center">' + item.item_date + '</td>';
                summaryHtml += '<td class="text-center">' + (item.location || '-') + '</td>';
                summaryHtml += '<td class="text-center font-weight-bold">' + item.quantity + '</td>';
                summaryHtml += '<td class="text-center"><span class="badge badge-secondary">' + item.status + '</span></td>';
                summaryHtml += '<td class="text-center">' + item.order_date + '</td>';
                summaryHtml += '</tr>';
            });
            
            customerIndex++;
            
            // Add to aggregated data
            aggregatedData[customerName] = {
                group_name: customerData.customer_name,
                details: customerData.orders.length + ' orders',
                orders: customerData.orders.length,
                items: customerData.items.length,
                total_qty: customerData.total_qty
            };
        });
        
    } else {
        // No grouping - simple list
        $.each(items, function(i, item) {
            summaryHtml += '<tr>';
            summaryHtml += '<td class="text-center">' + (i + 1) + '</td>';
            summaryHtml += '<td>' + item.order_number + '</td>';
            summaryHtml += '<td>' + item.customer_name + '</td>';
            summaryHtml += '<td>' + item.pallet_name + ' (' + item.size + ')</td>';
            summaryHtml += '<td class="text-center">' + item.item_date + '</td>';
            summaryHtml += '<td class="text-center">' + (item.location || '-') + '</td>';
            summaryHtml += '<td class="text-center font-weight-bold">' + item.quantity + '</td>';
            summaryHtml += '<td class="text-center"><span class="badge badge-secondary">' + item.status + '</span></td>';
            summaryHtml += '<td class="text-center">' + item.order_date + '</td>';
            summaryHtml += '</tr>';
        });
    }
    
    // Update summary table
    $('#dateFilterSummaryBody').html(summaryHtml);
    
    // Show/hide aggregated summary
    if (groupBy !== 'none' && Object.keys(aggregatedData).length > 0) {
        // Generate aggregated summary
        var aggIndex = 1;
        $.each(aggregatedData, function(groupKey, data) {
            aggregatedHtml += '<tr>';
            aggregatedHtml += '<td class="text-center">' + aggIndex + '</td>';
            aggregatedHtml += '<td>' + data.group_name + '</td>';
            aggregatedHtml += '<td>' + data.details + '</td>';
            aggregatedHtml += '<td class="text-center">' + data.orders + '</td>';
            aggregatedHtml += '<td class="text-center">' + data.items + '</td>';
            aggregatedHtml += '<td class="text-center font-weight-bold">' + data.total_qty + '</td>';
            aggregatedHtml += '</tr>';
            aggIndex++;
        });
        
        $('#aggregatedSummaryBody').html(aggregatedHtml);
        $('#aggregatedSummarySection').show();
    } else {
        $('#aggregatedSummarySection').hide();
    }
    
    // Update footer
    $('#summaryFooterQty').text(totalQty);
    $('#summaryFooterLocation').text(items.length + ' items');
    $('#dateFilterSummaryFooter').show();
    
    // Update report info
    $('#reportInfo').html('<i class="fas fa-info-circle mr-1"></i> ' + 
                         items.length + ' items from ' + orderIds.length + ' orders. ' +
                         'Grouped by: ' + groupBy.charAt(0).toUpperCase() + groupBy.slice(1));
    
    // Show summary section
    $('#dateFilterSummarySection').show();
    $('html, body').animate({
        scrollTop: $('#dateFilterSummarySection').offset().top
    }, 500);
}

// Clear filter
$('#btnClearFilter').click(function() {
    $('#filteredItemsBody').empty();
    $('#filteredCount').text('0 items');
    $('#selectedItemsCount').text('0 items selected');
    $('#btnGenerateFilterSummary').prop('disabled', true);
    $('#selectAllItems').prop('checked', false);
    $('#filterResultsSection').hide();
});

// Print summary
$('#btnPrintDateFilterSummary').click(function() {
    printDateFilterSummary();
});

// Export summary
$('#btnExportSummary').click(function() {
    exportDateFilterSummary();
});

// New filter
$('#btnNewFilter').click(function() {
    $('#dateFilterSummarySection').hide();
    $('#filterResultsSection').hide();
    $('#filteredItemsBody').empty();
    $('#selectAllItems').prop('checked', false);
    updateSelectedCount();
});

// Close filter summary
$('#btnCloseFilterSummary').click(function() {
    $('#dateFilterSummaryModal').modal('hide');
});

// Utility functions for status
function getStatusClass(status) {
    var statusMap = {
        1: 'badge-primary',
        2: 'badge-secondary',
        3: 'badge-info',
        4: 'badge-warning',
        5: 'badge-success',
        6: 'badge-danger',
        7: 'badge-dark'
    };
    return statusMap[status] || 'badge-secondary';
}

function getStatusText(status) {
    var statusMap = {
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

// Print function
function printDateFilterSummary() {
    var printWindow = window.open('', '_blank');
    var fromDate = $('#filterFromDate').val();
    var toDate = $('#filterToDate').val();
    var title = 'Date Filter Summary Report - ' + fromDate + ' to ' + toDate;
    
    var printContent = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>${title}</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .print-header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
                .print-title { font-size: 24px; font-weight: bold; color: #333; }
                .print-subtitle { font-size: 14px; color: #666; margin-top: 5px; }
                .print-info { margin: 20px 0; }
                .print-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                .print-table th { background-color: #f5f5f5; border: 1px solid #ddd; padding: 8px; text-align: left; font-weight: bold; }
                .print-table td { border: 1px solid #ddd; padding: 8px; }
                .print-total { font-weight: bold; background-color: #f0f0f0; }
                .print-group { background-color: #f9f9f9; font-weight: bold; }
                .print-footer { margin-top: 30px; text-align: center; font-size: 12px; color: #666; border-top: 1px solid #ddd; padding-top: 10px; }
                @media print {
                    @page { size: landscape; margin: 0.5cm; }
                    body { margin: 0; }
                }
            </style>
        </head>
        <body>
            <div class="print-header">
                <div class="print-title">Date Filter Summary Report</div>
                <div class="print-subtitle">Period: ${fromDate} to ${toDate}</div>
                <div class="print-subtitle">Generated: ${new Date().toLocaleString()}</div>
            </div>
            
            <div class="print-info">
                <strong>Report Summary:</strong><br>
                Orders: ${$('#summaryOrderCount').text()}<br>
                Items: ${$('#summaryItemCount').text()}<br>
                Total Quantity: ${$('#summaryTotalQty').text()} pallets<br>
                Grouped By: ${$('#summaryGroupBy option:selected').text()}
            </div>
            
            <table class="print-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Pallet Type</th>
                        <th>Item Date</th>
                        <th>Location</th>
                        <th>Quantity</th>
                        <th>Status</th>
                        <th>Order Date</th>
                    </tr>
                </thead>
                <tbody>
    `;
    
    // Add table rows
    $('#tblDateFilterSummary tbody tr').each(function() {
        if ($(this).hasClass('order-group-header') || $(this).hasClass('pallet-group-header') || 
            $(this).hasClass('customer-group-header') || $(this).hasClass('location-group-header') || 
            $(this).hasClass('date-group-header')) {
            // Group header
            var colspan = $(this).find('td').attr('colspan') || 9;
            printContent += `<tr class="print-group"><td colspan="${colspan}">${$(this).text()}</td></tr>`;
        } else {
            // Regular row
            var cells = '';
            $(this).find('td').each(function() {
                cells += '<td>' + $(this).text() + '</td>';
            });
            printContent += '<tr>' + cells + '</tr>';
        }
    });
    
    // Add footer
    printContent += `
                </tbody>
                <tfoot>
                    <tr class="print-total">
                        <td colspan="6" style="text-align: right;">Total:</td>
                        <td>${$('#summaryTotalQty').text()}</td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
            
            <div class="print-footer">
                Generated by Wood Invoice System &copy; ${new Date().getFullYear()}
            </div>
        </body>
        </html>
    `;
    
    printWindow.document.write(printContent);
    printWindow.document.close();
    printWindow.focus();
    
    // Auto-print after a short delay
    setTimeout(function() {
        printWindow.print();
        printWindow.close();
    }, 500);
}

// Export function (basic CSV export)
function exportDateFilterSummary() {
    var fromDate = $('#filterFromDate').val();
    var toDate = $('#filterToDate').val();
    var filename = 'date_filter_summary_' + fromDate + '_to_' + toDate + '.csv';
    
    var csvContent = "data:text/csv;charset=utf-8,";
    
    // Add header
    csvContent += "Order ID,Customer,Pallet Type,Size,Item Date,Delivery Location,Quantity,Status,Order Date\n";
    
    // Add data rows
    $('#tblDateFilterSummary tbody tr').each(function() {
        if (!$(this).hasClass('order-group-header') && !$(this).hasClass('pallet-group-header') && 
            !$(this).hasClass('customer-group-header') && !$(this).hasClass('location-group-header') && 
            !$(this).hasClass('date-group-header')) {
            var row = [];
            $(this).find('td').each(function(i) {
                if (i !== 0) { // Skip the # column
                    row.push('"' + $(this).text().replace(/"/g, '""') + '"');
                }
            });
            csvContent += row.join(',') + "\n";
        }
    });
    
    // Create download link
    var encodedUri = encodeURI(csvContent);
    var link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", filename);
    document.body.appendChild(link);
    
    link.click();
    document.body.removeChild(link);
    
    showSuccess('Summary exported successfully as CSV');
}

// Reset modal when closed
$('#dateFilterSummaryModal').on('hidden.bs.modal', function() {
    $('#filterResultsSection').hide();
    $('#dateFilterSummarySection').hide();
    $('#filteredItemsBody').empty();
    $('#dateFilterSummaryBody').empty();
    $('#aggregatedSummaryBody').empty();
    $('#selectAllItems').prop('checked', false);
    $('#btnGenerateFilterSummary').prop('disabled', true);
    updateSelectedCount();
});
    
// ==================== EDIT DATES FUNCTIONS ====================

// Function to show edit dates modal
function showEditDatesModal(data) {
    var modalHtml = '<div class="modal fade" id="editDatesModal" tabindex="-1" role="dialog">';
    modalHtml += '<div class="modal-dialog modal-lg" role="document">';
    modalHtml += '<div class="modal-content">';
    modalHtml += '<div class="modal-header bg-info text-white p-2">';
    modalHtml += '<h5 class="modal-title"><i class="fas fa-calendar-edit mr-2"></i>Edit Item Dates - Order DO-' + 
                 String(data.order_id).padStart(5, '0') + '</h5>';
    modalHtml += '<button type="button" class="close text-white" data-dismiss="modal">&times;</button>';
    modalHtml += '</div>';
    modalHtml += '<div class="modal-body">';
    modalHtml += '<div class="alert alert-info small">';
    modalHtml += '<i class="fas fa-info-circle mr-2"></i>';
    modalHtml += 'You can update the dispatch date for each item individually. ';
    modalHtml += 'Dates can be set for past, present, or future. ';
    modalHtml += '<strong>Note:</strong> Changing dates will update Date Status to "Changed"';
    modalHtml += '</div>';
    
    modalHtml += '<form id="editDatesForm">';
    modalHtml += '<input type="hidden" name="order_id" value="' + data.order_id + '">';
    modalHtml += '<div class="table-responsive">';
    modalHtml += '<table class="table table-sm table-bordered">';
    modalHtml += '<thead class="thead-light">';
    modalHtml += '<tr>';
    modalHtml += '<th width="5%">#</th>';
    modalHtml += '<th width="20%">Pallet Type</th>';
    modalHtml += '<th width="15%">Size</th>';
    modalHtml += '<th width="15%">Delivery Location</th>';
    modalHtml += '<th width="10%">Qty</th>';
    modalHtml += '<th width="10%">Date Status</th>';
    modalHtml += '<th width="25%">Item Date</th>';
    modalHtml += '</tr>';
    modalHtml += '</thead>';
    modalHtml += '<tbody>';
    
    // Date Status mapping for display
    var dateStatusMap = {
        1: {text: 'Active', class: 'success'},
        2: {text: 'Changed', class: 'warning'},
        3: {text: 'Deleted', class: 'danger'}
    };
    
    $.each(data.items, function(index, item) {
        var currentDate = item.item_date && item.item_date !== '0000-00-00' ? 
                         item.item_date : '<?php echo date("Y-m-d"); ?>';
        var location = item.delivery_location_name_full || 
                      item.delivery_location_name || 'No Location';
        var dateStatus = item.date_status || 1;
        var dateStatusInfo = dateStatusMap[dateStatus] || dateStatusMap[1];
        
        modalHtml += '<tr>';
        modalHtml += '<td>' + (index + 1) + '</td>';
        modalHtml += '<td>' + (item.pallet_name || 'N/A') + '</td>';
        modalHtml += '<td>' + (item.size || 'N/A') + '</td>';
        modalHtml += '<td><small>' + location + '</small></td>';
        modalHtml += '<td class="text-center">' + item.quantity + '</td>';
        modalHtml += '<td class="text-center">';
        modalHtml += '<span class="badge badge-' + dateStatusInfo.class + '">';
        modalHtml += dateStatusInfo.text;
        modalHtml += '</span>';
        modalHtml += '</td>';
        modalHtml += '<td>';
        modalHtml += '<input type="date" class="form-control form-control-sm item-date-input" ';
        modalHtml += 'name="item_dates[' + item.idtbl_delivery_porder_detail + '][item_date]" ';
        modalHtml += 'value="' + currentDate + '" ';
        modalHtml += 'data-item-id="' + item.idtbl_delivery_porder_detail + '" ';
        modalHtml += 'data-original-date="' + currentDate + '" ';
        modalHtml += 'data-date-status="' + dateStatus + '" ';
        modalHtml += 'required>';
        modalHtml += '<input type="hidden" name="item_dates[' + item.idtbl_delivery_porder_detail + '][item_id]" ';
        modalHtml += 'value="' + item.idtbl_delivery_porder_detail + '">';
        modalHtml += '</td>';
        modalHtml += '</tr>';
    });
    
    modalHtml += '</tbody>';
    modalHtml += '</table>';
    modalHtml += '</div>';
    modalHtml += '</form>';
    modalHtml += '</div>';
    modalHtml += '<div class="modal-footer p-2">';
    modalHtml += '<button type="button" class="btn btn-success btn-sm" id="btnSaveDates">';
    modalHtml += '<i class="fas fa-save mr-1"></i> Save Dates</button>';
    modalHtml += '<button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">';
    modalHtml += '<i class="fas fa-times mr-1"></i> Close</button>';
    modalHtml += '</div>';
    modalHtml += '</div></div></div>';
    
    // Remove existing modal if any
    $('#editDatesModal').remove();
    
    // Append new modal to body
    $('body').append(modalHtml);
    
    // Show modal
    $('#editDatesModal').modal('show');
    
    // Handle save button click
    $('#btnSaveDates').off('click').on('click', function() {
        saveItemDates(data.order_id);
    });
}

// Function to save item dates
function saveItemDates(orderId) {
    var formData = $('#editDatesForm').serializeArray();
    var itemDates = {};
    
    // Process form data
    $.each(formData, function(i, field) {
        if (field.name.startsWith('item_dates[')) {
            var matches = field.name.match(/item_dates\[(\d+)\]\[(\w+)\]/);
            if (matches) {
                var itemId = matches[1];
                var fieldName = matches[2];
                
                if (!itemDates[itemId]) {
                    itemDates[itemId] = {};
                }
                itemDates[itemId][fieldName] = field.value;
            }
        }
    });
    
    // Validate dates - allow any valid date (past, present, future)
    var valid = true;
    var errorMessages = [];
    
    $.each(itemDates, function(itemId, data) {
        if (!data.item_date || data.item_date.trim() === '') {
            valid = false;
            errorMessages.push('Please select a date for all items');
            return false;
        }
        
        // Validate date format (YYYY-MM-DD)
        var dateRegex = /^\d{4}-\d{2}-\d{2}$/;
        if (!dateRegex.test(data.item_date)) {
            valid = false;
            errorMessages.push('Invalid date format for item ID ' + itemId + '. Use YYYY-MM-DD format.');
            return false;
        }
        
        // Check if date is valid (not like 2023-13-45)
        var dateParts = data.item_date.split('-');
        var year = parseInt(dateParts[0], 10);
        var month = parseInt(dateParts[1], 10);
        var day = parseInt(dateParts[2], 10);
        
        var dateObj = new Date(year, month - 1, day);
        if (dateObj.getFullYear() !== year || 
            dateObj.getMonth() !== month - 1 || 
            dateObj.getDate() !== day) {
            valid = false;
            errorMessages.push('Invalid date for item ID ' + itemId);
            return false;
        }
    });
    
    if (!valid) {
        showError(errorMessages.join('<br>'));
        return;
    }
    
    $('#btnSaveDates').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Saving...');
    
    $.ajax({
        url: '<?php echo base_url(); ?>Customerporder/updateItemDates',
        type: 'POST',
        dataType: 'json',
        data: {
            order_id: orderId,
            item_dates: itemDates
        },
        success: function(response) {
            $('#btnSaveDates').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Save Dates');
            
            if (response.status) {
                var successMsg = '✅ Item dates updated successfully!<br>';
                successMsg += response.updated_count + ' item(s) modified';
                if (response.changed_count > 0) {
                    successMsg += '<br><small class="text-warning">' + response.changed_count + ' item(s) marked as "Changed" date status</small>';
                }
                showSuccess(successMsg);
                $('#editDatesModal').modal('hide');
                orderTable.ajax.reload(); // Refresh the table
            } else {
                showError(response.message || 'Error updating dates');
            }
        },
        error: function(xhr, status, error) {
            $('#btnSaveDates').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Save Dates');
            showError('Error updating dates: ' + error);
        }
    });
}

    // ==================== DAILY MATERIAL SUMMARY FUNCTIONS ====================

    // Load POs for selected date
    $('#btnLoadPOs').click(function() {
        var date = $('#dailyMaterialDate').val();
        
        if (!date) {
            showError('Please select a date');
            return;
        }
        
        $('#btnLoadPOs').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Loading...');
        
        $.ajax({
            url: '<?php echo base_url(); ?>Customerporder/getPOsByDate',
            type: 'POST',
            dataType: 'json',
            data: { date: date },
            success: function(response) {
                $('#btnLoadPOs').prop('disabled', false).html('<i class="fas fa-search mr-1"></i> Load POs');
                
                if (response.status) {
                    // Populate PO dropdown
                    var options = '';
                    if (response.data && response.data.length > 0) {
                        $.each(response.data, function(i, po) {
                            options += '<option value="' + po.id + '">' + 
                                       po.po_number + ' - ' + po.customer + 
                                       ' (' + po.total_qty + ' pallets)</option>';
                        });
                    } else {
                        options = '<option value="">No POs found for selected date</option>';
                    }
                    
                    $('#poList').html(options);
                    $('#poSelectionSection').show();
                    $('#materialSummarySection').hide();
                    showSuccess('Found ' + response.data.length + ' POs for ' + date);
                } else {
                    showInfo(response.message || 'No POs found');
                    $('#poSelectionSection').hide();
                }
            },
            error: function(xhr, status, error) {
                $('#btnLoadPOs').prop('disabled', false).html('<i class="fas fa-search mr-1"></i> Load POs');
                showError('Error loading POs: ' + error);
            }
        });
    });

    // Update selected PO count
    $('#poList').change(function() {
        var selectedCount = $('#poList option:selected').length;
        $('#selectedCount').text(selectedCount + ' order(s) selected');
        
        if (selectedCount > 0) {
            $('#btnGenerateMaterialSummary').prop('disabled', false);
        } else {
            $('#btnGenerateMaterialSummary').prop('disabled', true);
        }
    });

    // Clear material selection
    $('#btnClearMaterialSelection').click(function() {
        $('#poList').val('');
        $('#selectedCount').text('0 orders selected');
        $('#btnGenerateMaterialSummary').prop('disabled', true);
        $('#materialSummarySection').hide();
        $('#poSelectionSection').hide();
    });

    // Generate material summary
    $('#btnGenerateMaterialSummary').click(function() {
        var selectedPOs = $('#poList').val();
        var date = $('#dailyMaterialDate').val();
        
        if (!selectedPOs || selectedPOs.length === 0) {
            showError('Please select at least one PO');
            return;
        }
        
        $('#btnGenerateMaterialSummary').prop('disabled', true)
            .html('<i class="fas fa-spinner fa-spin mr-1"></i> Generating...');
        
        $.ajax({
            url: '<?php echo base_url(); ?>Customerporder/generateMaterialSummary',
            type: 'POST',
            dataType: 'json',
            data: { po_ids: selectedPOs },
            success: function(response) {
                $('#btnGenerateMaterialSummary').prop('disabled', false)
                    .html('<i class="fas fa-calculator mr-1"></i> Generate Summary');
                
                if (response.status) {
                    // Update summary header
                    $('#summaryDate').text(date);
                    $('#summaryPOCount').text(response.selected_order_count + ' POs');
                    $('#summaryGeneratedTime').text(new Date().toLocaleTimeString());
                    
                    // Display aggregated summary
                    displayMaterialSummary(response.aggregated);
                    
                    // Show summary section
                    $('#materialSummarySection').show();
                    showSuccess('Material summary generated successfully');
                } else {
                    showError(response.message || 'Error generating summary');
                }
            },
            error: function(xhr, status, error) {
                $('#btnGenerateMaterialSummary').prop('disabled', false)
                    .html('<i class="fas fa-calculator mr-1"></i> Generate Summary');
                showError('Error generating summary: ' + error);
            }
        });
    });

    // Display aggregated material summary
    function displayMaterialSummary(materials) {
        var html = '';
        var totalQty = 0;
        
        if (materials && materials.length > 0) {
            $.each(materials, function(i, material) {
                totalQty += parseInt(material.required_qty) || 0;
                
                html += '<tr>';
                html += '<td class="text-center">' + (i + 1) + '</td>';
                html += '<td>' + (material.pallet_name || 'N/A') + '</td>';
                html += '<td>' + (material.size || 'N/A') + '</td>';
                html += '<td class="text-center font-weight-bold">' + material.required_qty + '</td>';
                html += '<td class="text-center">' + (material.unit || 'Pcs') + '</td>';
                html += '</tr>';
            });
        } else {
            html = '<tr><td colspan="5" class="text-center py-3 text-muted">No materials found</td></tr>';
        }
        
        $('#materialSummaryBody').html(html);
        $('#totalRequiredQty').text(totalQty);
        
        if (totalQty > 0) {
            $('#materialSummaryFooter').show();
        } else {
            $('#materialSummaryFooter').hide();
        }
    }

    // Print summary
    $('#btnPrintSummary').click(function() {
        var date = $('#dailyMaterialDate').val();
        var selectedPOs = $('#poList').val();
        
        if (!selectedPOs || selectedPOs.length === 0) {
            showError('No POs selected for printing');
            return;
        }
        
        // Create comma-separated string of PO IDs
        var poIdsString = selectedPOs.join(',');
        
        // Open print window
        var printUrl = '<?php echo base_url(); ?>Customerporder/printMaterialSummary?date=' + 
                       encodeURIComponent(date) + '&po_ids=' + encodeURIComponent(poIdsString);
        
        window.open(printUrl, '_blank');
    });

    // Clear summary
    $('#btnClearSummary').click(function() {
        $('#materialSummarySection').hide();
        $('#poSelectionSection').show();
        $('#materialSummaryBody').empty();
        $('#totalRequiredQty').text('0');
        $('#materialSummaryFooter').hide();
    });

    // Reset modal when closed
    $('#dailyMaterialModal').on('hidden.bs.modal', function() {
        $('#poSelectionSection').hide();
        $('#materialSummarySection').hide();
        $('#materialSummaryBody').empty();
        $('#totalRequiredQty').text('0');
        $('#materialSummaryFooter').hide();
        $('#poList').val('');
        $('#selectedCount').text('0 orders selected');
        $('#btnGenerateMaterialSummary').prop('disabled', true);
    });

    // ==================== UTILITY FUNCTIONS ====================

    // Reset create order modal when closed
    $('#createOrderModal').on('hidden.bs.modal', function() {
        resetForm();
        $('#orderItemsBody').empty();
        $('#totalPallets').text('0');
        $('#itemCount').text('No items added');
        $('#remark').val('');
        $('#orderdate').val('<?php echo date('Y-m-d') ?>');
        $('#item_date').val('<?php echo date('Y-m-d') ?>');
        $('#inquiry_select').val('');
        $('#customer_display').val('');
        $('#po_number_display').val('');
    });

    // Initial update of item count
    updateOrderSummary();
});
</script>


<style>
/* Date Filter Summary Styles */
.summary-header {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 5px;
    border-left: 4px solid #28a745;
}

.summary-options {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 5px;
    border-left: 4px solid #007bff;
}

.date-range-badge {
    font-size: 0.9em;
    padding: 4px 10px;
    border-radius: 20px;
}

.item-highlight {
    background-color: #e8f4fd !important;
    transition: background-color 0.3s;
}

.item-highlight:hover {
    background-color: #d1ecf1 !important;
}

.filter-controls {
    background: #f8f9fa;
    border-radius: 5px;
    padding: 10px;
    margin-bottom: 15px;
}

.summary-total-row {
    background-color: #e7f3fe !important;
    font-weight: bold;
}

.order-group-header {
    background-color: #e8f5e8 !important;
    font-weight: bold;
}

.pallet-group-header {
    background-color: #fff3cd !important;
    font-weight: bold;
}

.customer-group-header {
    background-color: #f8d7da !important;
    font-weight: bold;
}

.location-group-header {
    background-color: #d1ecf1 !important;
    font-weight: bold;
}

.date-group-header {
    background-color: #e2e3e5 !important;
    font-weight: bold;
}

/* Print-specific styles */
@media print {
    .modal-content {
        box-shadow: none !important;
        border: 1px solid #dee2e6 !important;
    }
    
    .no-print {
        display: none !important;
    }
    
    .print-only {
        display: block !important;
    }
    
    table {
        page-break-inside: auto !important;
    }
    
    tr {
        page-break-inside: avoid !important;
        page-break-after: auto !important;
    }
}

.print-only {
    display: none;
}
</style>
<?php include "include/footer.php"; ?>
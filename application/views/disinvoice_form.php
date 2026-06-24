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
                            <div class="page-header-icon"><i data-feather="file-text"></i></div>
                            <span>CREATE DISPATCH INVOICE</span>
                        </h1>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white py-2">
                        <h6 class="mb-0">
                            <i class="fas fa-file-invoice mr-2"></i>NEW INVOICE
                        </h6>
                    </div>
                    <div class="card-body">
                        <!-- Basic Form -->
                        <div class="row">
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
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">Invoice Date: <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="invoice_date" value="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-2">
                            <!-- Select Multiple Dispatches -->
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label class="font-weight-bold">Select Active Dispatches (Status=1): <span class="text-danger">*</span></label>
                                    <select class="form-control select2 short-dispatch" id="dispatch_ids" name="dispatch_ids[]" multiple="multiple" disabled style="width: 100%;">
                                        <option value="">Select Active Dispatches</option>
                                    </select>
                                    <div class="mt-2">
                                        <button class="btn btn-outline-success btn-sm" type="button" onclick="loadDispatchData()" id="loadDispatchBtn" disabled style="width: 100px;">
                                            <i class="fas fa-plus mr-1"></i> Load Items
                                        </button>
                                        <button class="btn btn-outline-danger btn-sm ml-1" type="button" onclick="clearDispatchSelection()" style="width: 100px;">
                                            <i class="fas fa-times mr-1"></i> Clear
                                        </button>
                                    </div>
                                    <div id="dispatchInfo" class="mt-1 small text-muted"></div>
                                    <div id="selectedDispatches" class="mt-2 small"></div>
                                </div>
                            </div>
                            
                            <!-- Remarks - Longer Width -->
                            <div class="col-md-7">
                                <div class="form-group">
                                    <label class="font-weight-bold">Remarks:</label>
                                    <textarea class="form-control long-remarks" id="remarks" rows="2" placeholder="Optional remarks"></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <!-- TAX AND SS SECTION -->
                        <div class="row mt-3">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="font-weight-bold">Tax (VAT):</label>
                                    <div class="input-group">
                                        <select class="form-control select2 short-dropdown" id="tax_id" onchange="updateTaxRate()">
                                            <option value="">No Tax</option>
                                        </select>
                                    </div>
                                    <div id="tax_rate_display" class="mt-1 small text-muted"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="font-weight-bold">SS Charge:</label>
                                    <div class="input-group">
                                        <select class="form-control select2 short-dropdown" id="ss_id" onchange="updateSSRate()">
                                            <option value="">No SS Charge</option>
                                        </select>
                                    </div>
                                    <div id="ss_rate_display" class="mt-1 small text-muted"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="font-weight-bold">Discount Amount:</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control" id="discount_amount" value="0.00" min="0" step="0.01" onchange="calculateTotals()">
                                        <div class="input-group-append">
                                            <span class="input-group-text">LKR</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="font-weight-bold">Discount (%):</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control" id="discount_percent" value="0" min="0" max="100" step="0.01" onchange="calculateDiscountFromPercent()">
                                        <div class="input-group-append">
                                            <span class="input-group-text">%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- INVOICE CART SECTION -->
                        <div id="invoiceCartSection" style="display: none;">
                            <div class="card mt-3 border-warning">
                                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0"><i class="fas fa-shopping-cart mr-2 text-warning"></i>INVOICE CART 
                                        <span class="badge badge-primary ml-2" id="cartItemsCount">0 items</span>
                                        <span class="badge badge-info ml-2" id="cartDispatchesCount">0 dispatches</span>
                                    </h6>
                                    <button class="btn btn-sm btn-outline-danger" onclick="clearCart()" title="Clear Cart">
                                        <i class="fas fa-trash mr-1"></i> Clear Cart
                                    </button>
                                </div>
                                <div class="card-body">
                                    <!-- Cart Items Table -->
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th width="3%">#</th>
                                                    <th width="5%">Dispatch</th>
                                                    <th width="25%">Pallet</th>
                                                    <th width="8%" class="text-center">Qty</th>
                                                    <th width="15%" class="text-right">Unit Price</th>
                                                    <th width="15%" class="text-right">Total</th>
                                                    <th width="10%">Source</th>
                                                    <th width="14%">Location</th>
                                                    <th width="5%" class="text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="cartItemsBody"></tbody>
                                            <tfoot id="cartItemsFooter" style="display: none;">
                                                <tr class="table-secondary">
                                                    <td colspan="3" class="text-right font-weight-bold">CART TOTALS:</td>
                                                    <td class="text-center font-weight-bold" id="cartTotalQty">0</td>
                                                    <td class="text-right font-weight-bold">-</td>
                                                    <td class="text-right font-weight-bold" id="cartTotalAmount">0.00</td>
                                                    <td colspan="3"></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                    
                                    <!-- Cart Summary -->
                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <div class="alert alert-warning p-2">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group mb-1">
                                                            <label class="small font-weight-bold">Tax ID:</label>
                                                            <input type="text" class="form-control form-control-sm bg-white" id="cart_tax_id" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group mb-1">
                                                            <label class="small font-weight-bold">SS ID:</label>
                                                            <input type="text" class="form-control form-control-sm bg-white" id="cart_ss_id" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-md-12">
                                                        <div class="form-group mb-0">
                                                            <label class="small font-weight-bold">Dispatches in Cart:</label>
                                                            <div id="cartDispatchList" class="small"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="table-responsive">
                                                <table class="table table-sm">
                                                    <tbody>
                                                        <tr>
                                                            <td class="text-right font-weight-bold" width="50%">Cart Sub Total:</td>
                                                            <td width="50%">
                                                                <div class="input-group input-group-sm">
                                                                    <input type="text" class="form-control bg-light text-right font-weight-bold" id="cart_sub_total" value="0.00" readonly>
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text">LKR</span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-right font-weight-bold">Discount:</td>
                                                            <td>
                                                                <div class="input-group input-group-sm">
                                                                    <input type="text" class="form-control bg-light text-right font-weight-bold" id="cart_discount_display" value="0.00" readonly>
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text">LKR</span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-right font-weight-bold">Tax (VAT):</td>
                                                            <td>
                                                                <div class="input-group input-group-sm">
                                                                    <input type="text" class="form-control bg-light text-right font-weight-bold" id="cart_tax_amount_display" value="0.00" readonly>
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text">LKR</span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-right font-weight-bold">Tax (SS):</td>
                                                            <td>
                                                                <div class="input-group input-group-sm">
                                                                    <input type="text" class="form-control bg-light text-right font-weight-bold" id="cart_ss_amount_display" value="0.00" readonly>
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text">LKR</span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="border-top">
                                                            <td class="text-right font-weight-bold" style="font-size: 1.1em;">CART TOTAL:</td>
                                                            <td>
                                                                <div class="input-group input-group-sm">
                                                                    <input type="text" class="form-control bg-light text-right font-weight-bold text-success" style="font-size: 1.1em;" id="cart_grand_total" value="0.00" readonly>
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text">LKR</span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Cart Actions -->
                                    <div class="text-right mt-3">
                                        <button class="btn btn-success btn-lg" onclick="saveInvoice()">
                                            <i class="fas fa-file-invoice mr-2"></i> CREATE INVOICE
                                        </button>
                                        <button class="btn btn-warning btn-lg ml-2" onclick="addMoreToCart()">
                                            <i class="fas fa-plus-circle mr-2"></i> ADD MORE
                                        </button>
                                        <button class="btn btn-secondary btn-lg ml-2" onclick="resetCartForm()">
                                            <i class="fas fa-redo mr-2"></i> RESET CART
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Remove Item Modal -->
<div class="modal fade" id="removeItemModal" tabindex="-1" role="dialog" aria-labelledby="removeItemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="removeItemModalLabel">
                    <i class="fas fa-trash mr-2"></i>Remove Item
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to remove this item from cart?</p>
                <input type="hidden" id="removeItemIndex">
                <div class="alert alert-warning p-2 small">
                    <strong>Item:</strong> <span id="removeItemName"></span><br>
                    <strong>Dispatch:</strong> <span id="removeItemDispatch"></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Cancel
                </button>
                <button type="button" class="btn btn-danger" onclick="confirmRemoveItem()">
                    <i class="fas fa-trash mr-1"></i> Remove
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Remove Dispatch Modal -->
<div class="modal fade" id="removeDispatchModal" tabindex="-1" role="dialog" aria-labelledby="removeDispatchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="removeDispatchModalLabel">
                    <i class="fas fa-truck mr-2"></i>Remove Dispatch
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to remove all items from this dispatch?</p>
                <input type="hidden" id="removeDispatchId">
                <div class="alert alert-warning p-2 small">
                    <strong>Dispatch:</strong> <span id="removeDispatchName"></span><br>
                    <strong>Items Count:</strong> <span id="removeDispatchItemCount"></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Cancel
                </button>
                <button type="button" class="btn btn-danger" onclick="confirmRemoveDispatch()">
                    <i class="fas fa-trash mr-1"></i> Remove All
                </button>
            </div>
        </div>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>

<script>
// Global variables
let cartItems = [];
let cartSubTotal = 0;
let allTaxes = [];
let allSS = [];
let selectedDispatchData = {};
let cartDispatchIds = [];

$(document).ready(function() {
    $('.select2').select2({ width: '100%' });
    
    $('#dispatch_ids').select2({
        width: '100%',
        placeholder: "Select Active Dispatches (Status=1)",
        allowClear: true
    });
    
    loadTaxOptions();
    loadSSOptions();
    
    $('#customer_id').on('change', function() {
        const customerId = $(this).val();
        if (customerId) {
            loadCustomerActiveDispatches(customerId);
        } else {
            $('#dispatch_ids').empty().append('<option value="">Select Active Dispatches</option>');
            $('#dispatch_ids').prop('disabled', true);
            $('#loadDispatchBtn').prop('disabled', true);
            $('#dispatchInfo').html('');
            $('#selectedDispatches').html('');
            resetCart();
        }
    });
    
    $('#dispatch_ids').on('change', function() {
        const selectedDispatches = $(this).val();
        updateSelectedDispatchesDisplay(selectedDispatches);
        $('#loadDispatchBtn').prop('disabled', !selectedDispatches || selectedDispatches.length === 0);
    });
});

function loadTaxOptions() {
    $('#tax_rate_display').html('<i class="fas fa-spinner fa-spin"></i> Loading...');
    
    $.ajax({
        url: '<?php echo base_url(); ?>Disinvoice/GetTaxOptions',
        type: 'POST',
        dataType: 'json',
        success: function(response) {
            const $select = $('#tax_id');
            $select.empty().append('<option value="">No Tax</option>');
            allTaxes = response.data || [];
            
            if (response.success && allTaxes.length > 0) {
                allTaxes.forEach(function(tax) {
                    if (tax.status == 1) {
                        const optionText = `${tax.name} (${tax.rate}%)`;
                        $select.append(new Option(optionText, tax.id, false, false));
                    }
                });
                
                const activeTaxes = allTaxes.filter(tax => tax.status == 1);
                if (activeTaxes.length > 0) {
                    const defaultTax = activeTaxes[0];
                    $select.val(defaultTax.id).trigger('change');
                    $('#selected_tax_id').val(defaultTax.id);
                    $('#cart_tax_id').val(defaultTax.id);
                }
                
                $select.trigger('change.select2');
            } else {
                $('#tax_rate_display').html('<span class="text-warning">No active taxes found</span>');
            }
        },
        error: function() {
            console.error('Failed to load tax options');
            $('#tax_rate_display').html('<span class="text-danger">Failed to load taxes</span>');
        }
    });
}

function loadSSOptions() {
    $('#ss_rate_display').html('<i class="fas fa-spinner fa-spin"></i> Loading...');
    
    $.ajax({
        url: '<?php echo base_url(); ?>Disinvoice/GetSSOptions',
        type: 'POST',
        dataType: 'json',
        success: function(response) {
            const $select = $('#ss_id');
            $select.empty().append('<option value="">No SS Charge</option>');
            allSS = response.data || [];
            
            if (response.success && allSS.length > 0) {
                allSS.forEach(function(ss) {
                    if (ss.status == 1) {
                        const optionText = `${ss.name} (${ss.rate}%)`;
                        $select.append(new Option(optionText, ss.id, false, false));
                    }
                });
                
                const activeSS = allSS.filter(ss => ss.status == 1);
                if (activeSS.length > 0) {
                    const defaultSS = activeSS[0];
                    $select.val(defaultSS.id).trigger('change');
                    $('#selected_ss_id').val(defaultSS.id);
                    $('#cart_ss_id').val(defaultSS.id);
                }
                
                $select.trigger('change.select2');
            } else {
                $('#ss_rate_display').html('<span class="text-warning">No active SS charges found</span>');
            }
        },
        error: function() {
            console.error('Failed to load SS options');
            $('#ss_rate_display').html('<span class="text-danger">Failed to load SS charges</span>');
        }
    });
}

function loadCustomerActiveDispatches(customerId) {
    $('#dispatchInfo').html('<i class="fas fa-spinner fa-spin"></i> Loading active dispatches...');
    $('#dispatch_ids').empty().append('<option value="">Select Active Dispatches</option>');
    $('#dispatch_ids').prop('disabled', true);
    
    $.ajax({
        url: '<?php echo base_url(); ?>Disinvoice/GetCustomerDraftDispatches',
        type: 'POST',
        data: { customer_id: customerId },
        dataType: 'json',
        success: function(response) {
            const $select = $('#dispatch_ids');
            $select.empty();
            
            if (response.success && response.data && response.data.length > 0) {
                let activeCount = 0;
                response.data.forEach(function(dispatch) {
                    // Show only status=1 (Active) dispatches
                    if (dispatch.dispatch_status == 1) {
                        const optionText = `${dispatch.dispatch_no} - ${dispatch.dispatch_date} (Qty: ${dispatch.total_qty})`;
                        $select.append(new Option(optionText, dispatch.idtbl_dispatch_master));
                        
                        // Store dispatch details
                        selectedDispatchData[dispatch.idtbl_dispatch_master] = {
                            dispatch_no: dispatch.dispatch_no,
                            dispatch_date: dispatch.dispatch_date,
                            total_qty: dispatch.total_qty,
                            vehicle_no: dispatch.vehicle_no,
                            driver_name: dispatch.driver_name,
                            status: dispatch.dispatch_status
                        };
                        activeCount++;
                    }
                });
                
                if (activeCount > 0) {
                    $select.prop('disabled', false);
                    $('#dispatchInfo').html(`<i class="fas fa-check text-success"></i> ${activeCount} active dispatches available (Status=1)`);
                } else {
                    $select.append(new Option('No active dispatches available', ''));
                    $select.prop('disabled', true);
                    $('#dispatchInfo').html('<i class="fas fa-exclamation-triangle text-warning"></i> No active dispatches available (Status=1)');
                }
            } else {
                $select.append(new Option('No active dispatches found', ''));
                $select.prop('disabled', true);
                $('#dispatchInfo').html('<i class="fas fa-exclamation-triangle text-warning"></i> No active dispatches available (Status=1)');
            }
            $select.trigger('change.select2');
            $('#loadDispatchBtn').prop('disabled', true);
        },
        error: function(xhr, status, error) {
            $('#dispatchInfo').html('<i class="fas fa-times text-danger"></i> Error loading dispatches');
            console.error('Error loading dispatches:', error);
        }
    });
}

function updateTaxRate() {
    const taxId = $('#tax_id').val();
    const $display = $('#tax_rate_display');
    
    if (!taxId) {
        $display.html('');
        $('#selected_tax_id').val('');
        $('#cart_tax_id').val('');
        calculateCartTotals();
        return;
    }
    
    const selectedTax = allTaxes.find(tax => tax.id == taxId);
    
    if (selectedTax) {
        $display.html(`<span class="text-success">${selectedTax.name}: ${selectedTax.rate}%</span>`);
        $('#selected_tax_id').val(selectedTax.id);
        $('#cart_tax_id').val(selectedTax.id);
    } else {
        $display.html('<span class="text-danger">Tax not found</span>');
        $('#selected_tax_id').val('');
        $('#cart_tax_id').val('');
    }
    
    calculateCartTotals();
}

function updateSSRate() {
    const ssId = $('#ss_id').val();
    const $display = $('#ss_rate_display');
    
    if (!ssId) {
        $display.html('');
        $('#selected_ss_id').val('');
        $('#cart_ss_id').val('');
        calculateCartTotals();
        return;
    }
    
    const selectedSS = allSS.find(ss => ss.id == ssId);
    
    if (selectedSS) {
        $display.html(`<span class="text-success">${selectedSS.name}: ${selectedSS.rate}%</span>`);
        $('#selected_ss_id').val(selectedSS.id);
        $('#cart_ss_id').val(selectedSS.id);
    } else {
        $display.html('<span class="text-danger">SS charge not found</span>');
        $('#selected_ss_id').val('');
        $('#cart_ss_id').val('');
    }
    
    calculateCartTotals();
}

function calculateDiscountFromPercent() {
    const discountPercent = parseFloat($('#discount_percent').val()) || 0;
    const discountAmount = (cartSubTotal * discountPercent) / 100;
    $('#discount_amount').val(discountAmount.toFixed(2));
    calculateCartTotals();
}

function updateSelectedDispatchesDisplay(selectedIds) {
    const $display = $('#selectedDispatches');
    $display.empty();
    
    if (!selectedIds || selectedIds.length === 0) {
        $display.html('<span class="text-muted">No dispatches selected</span>');
        return;
    }
    
    let html = '<span class="font-weight-bold text-primary">Selected: </span>';
    selectedIds.forEach((id, index) => {
        const dispatch = selectedDispatchData[id];
        if (dispatch) {
            html += `<span class="badge badge-info mr-1">${dispatch.dispatch_no} (${dispatch.total_qty})</span>`;
        }
    });
    html += `<span class="ml-2 text-success">${selectedIds.length} dispatch(es)</span>`;
    
    $display.html(html);
}

function clearDispatchSelection() {
    $('#dispatch_ids').val(null).trigger('change');
    $('#selectedDispatches').html('<span class="text-muted">No dispatches selected</span>');
}

function loadDispatchData() {
    const dispatchIds = $('#dispatch_ids').val();
    if (!dispatchIds || dispatchIds.length === 0) {
        alert('Please select at least one dispatch!');
        return;
    }
    
    // Check if dispatch is already in cart
    let hasDuplicate = false;
    dispatchIds.forEach(dispatchId => {
        if (cartDispatchIds.includes(dispatchId.toString())) {
            hasDuplicate = true;
            const dispatch = selectedDispatchData[dispatchId];
            alert(`Dispatch "${dispatch.dispatch_no}" is already in your cart!`);
        }
    });
    
    if (hasDuplicate) {
        return;
    }
    
    // Load dispatch details
    loadMultipleDispatchDetails(dispatchIds);
}

function loadMultipleDispatchDetails(dispatchIds) {
    $('#loadDispatchBtn').html('<i class="fas fa-spinner fa-spin"></i> Loading...').prop('disabled', true);
    
    let allItems = [];
    let dispatchDetails = [];
    let pendingLoads = dispatchIds.length;
    let hasErrors = false;
    
    dispatchIds.forEach(dispatchId => {
        $.ajax({
            url: '<?php echo base_url(); ?>Disinvoice/GetDispatchWithQuotationPrices',
            type: 'POST',
            data: { dispatch_id: dispatchId },
            dataType: 'json',
            success: function(response) {
                pendingLoads--;
                
                if (response.success) {
                    const dispatchInfo = selectedDispatchData[dispatchId];
                    response.items.forEach(item => {
                        item.dispatch_id = dispatchId;
                        item.dispatch_no = dispatchInfo.dispatch_no;
                        item.dispatch_date = dispatchInfo.dispatch_date;
                        allItems.push(item);
                    });
                    
                    dispatchDetails.push({
                        dispatch_id: dispatchId,
                        dispatch_no: dispatchInfo.dispatch_no,
                        dispatch_date: dispatchInfo.dispatch_date,
                        total_qty: response.dispatch.total_qty,
                        total_amount: response.total_amount,
                        vehicle_no: response.dispatch.vehicle_no,
                        driver_name: response.dispatch.driver_name
                    });
                } else {
                    hasErrors = true;
                    alert(response.message); // Show error message from server
                }
                
                if (pendingLoads === 0) {
                    $('#loadDispatchBtn').html('<i class="fas fa-plus mr-1"></i> Load Items').prop('disabled', false);
                    
                    if (!hasErrors && allItems.length > 0) {
                        addItemsToCart(allItems, dispatchDetails, dispatchIds);
                    } else if (!hasErrors) {
                        alert('No items found in selected dispatches!');
                    }
                }
            },
            error: function(xhr, status, error) {
                pendingLoads--;
                hasErrors = true;
                console.error('Error loading dispatch details:', error);
                alert('Error loading dispatch details. Please try again.');
                
                if (pendingLoads === 0) {
                    $('#loadDispatchBtn').html('<i class="fas fa-plus mr-1"></i> Load Items').prop('disabled', false);
                }
            }
        });
    });
}

function addItemsToCart(items, dispatchDetails, dispatchIds) {
    items.forEach(item => {
        cartItems.push(item);
    });
    
    dispatchIds.forEach(id => {
        if (!cartDispatchIds.includes(id.toString())) {
            cartDispatchIds.push(id.toString());
        }
    });
    
    updateCartDisplay();
    $('#dispatch_ids').val(null).trigger('change');
    $('#selectedDispatches').html('<span class="text-muted">No dispatches selected</span>');
    
    const itemCount = items.length;
    const dispatchCount = dispatchIds.length;
    showToast(`Added ${itemCount} items from ${dispatchCount} dispatch(es) to cart`, 'success');
}

function updateCartDisplay() {
    const $body = $('#cartItemsBody');
    $body.empty();
    
    if (cartItems.length > 0) {
        let itemIndex = 1;
        let totalQty = 0;
        cartSubTotal = 0;
        
        const itemsByDispatch = {};
        cartItems.forEach(item => {
            if (!itemsByDispatch[item.dispatch_no]) {
                itemsByDispatch[item.dispatch_no] = [];
            }
            itemsByDispatch[item.dispatch_no].push(item);
        });
        
        Object.keys(itemsByDispatch).forEach(dispatchNo => {
            const dispatchItems = itemsByDispatch[dispatchNo];
            const dispatchId = dispatchItems[0].dispatch_id;
            
            $body.append(`
                <tr class="table-warning">
                    <td colspan="9" class="font-weight-bold">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-truck mr-2"></i>Dispatch: ${dispatchNo}
                                <span class="badge badge-light ml-2">${dispatchItems.length} items</span>
                            </div>
                            <div>
                                <button class="btn btn-xs btn-outline-danger" onclick="showRemoveDispatchModal('${dispatchId}', '${dispatchNo}', ${dispatchItems.length})">
                                    <i class="fas fa-times"></i> Remove All
                                </button>
                            </div>
                        </div>
                    </td>
                </tr>
            `);
            
            dispatchItems.forEach(item => {
                const rowIndex = itemIndex - 1;
                const row = `
                    <tr>
                        <td>${itemIndex++}</td>
                        <td><small class="text-muted">${item.dispatch_no}</small></td>
                        <td>${item.pallet_name}</td>
                        <td class="text-center">${item.quantity}</td>
                        <td class="text-right">${item.unit_price.toFixed(2)}</td>
                        <td class="text-right font-weight-bold">${item.total_price.toFixed(2)}</td>
                        <td><small>${item.quotation_no || 'Default'}</small></td>
                        <td><small>${item.delivery_location_name || item.location_name || '-'}</small></td>
                        <td class="text-center">
                            <button class="btn btn-xs btn-outline-danger" onclick="showRemoveItemModal(${rowIndex})" title="Remove Item">
                                <i class="fas fa-times"></i>
                            </button>
                        </td>
                    </tr>
                `;
                $body.append(row);
                totalQty += item.quantity;
                cartSubTotal += item.total_price;
            });
        });
        
        $('#cartItemsFooter').show();
        $('#cartTotalQty').text(totalQty);
        $('#cartTotalAmount').text(cartSubTotal.toFixed(2));
        updateCartCounts();
        updateCartDispatchList();
        $('#invoiceCartSection').show();
        calculateCartTotals();
    } else {
        $('#invoiceCartSection').hide();
        $('#cartItemsFooter').hide();
    }
}

function updateCartCounts() {
    $('#cartItemsCount').text(`${cartItems.length} items`);
    $('#cartDispatchesCount').text(`${cartDispatchIds.length} dispatches`);
}

function updateCartDispatchList() {
    const $list = $('#cartDispatchList');
    $list.empty();
    
    if (cartDispatchIds.length > 0) {
        cartDispatchIds.forEach(id => {
            const dispatch = selectedDispatchData[id];
            if (dispatch) {
                $list.append(`<span class="badge badge-info mr-1 mb-1">${dispatch.dispatch_no}</span>`);
            }
        });
    } else {
        $list.html('<span class="text-muted">No dispatches in cart</span>');
    }
}

function calculateCartTotals() {
    let subTotal = cartSubTotal || 0;
    let discount = parseFloat($('#discount_amount').val()) || 0;
    
    let taxRate = 0;
    const taxId = $('#tax_id').val();
    if (taxId) {
        const selectedTax = allTaxes.find(tax => tax.id == taxId);
        if (selectedTax) {
            taxRate = parseFloat(selectedTax.rate);
        }
    }
    
    let ssRate = 0;
    const ssId = $('#ss_id').val();
    if (ssId) {
        const selectedSS = allSS.find(ss => ss.id == ssId);
        if (selectedSS) {
            ssRate = parseFloat(selectedSS.rate);
        }
    }
    
    const taxableAmount = subTotal - discount;
    const taxAmount = (taxableAmount * taxRate) / 100;
    const ssAmount = (taxableAmount * ssRate) / 100;
    const grandTotal = taxableAmount + taxAmount + ssAmount;
    
    $('#cart_sub_total').val(subTotal.toFixed(2));
    $('#cart_discount_display').val(discount.toFixed(2));
    $('#cart_tax_amount_display').val(taxAmount.toFixed(2));
    $('#cart_ss_amount_display').val(ssAmount.toFixed(2));
    $('#cart_grand_total').val(grandTotal.toFixed(2));
}

function showRemoveItemModal(index) {
    if (index >= 0 && index < cartItems.length) {
        const item = cartItems[index];
        $('#removeItemIndex').val(index);
        $('#removeItemName').text(item.pallet_name);
        $('#removeItemDispatch').text(item.dispatch_no);
        $('#removeItemModal').modal('show');
    }
}

function confirmRemoveItem() {
    const index = $('#removeItemIndex').val();
    if (index >= 0 && index < cartItems.length) {
        const item = cartItems[index];
        cartItems.splice(index, 1);
        
        const itemsFromSameDispatch = cartItems.filter(i => i.dispatch_id === item.dispatch_id);
        if (itemsFromSameDispatch.length === 0) {
            const dispatchIndex = cartDispatchIds.indexOf(item.dispatch_id.toString());
            if (dispatchIndex !== -1) {
                cartDispatchIds.splice(dispatchIndex, 1);
            }
        }
        
        updateCartDisplay();
        $('#removeItemModal').modal('hide');
        showToast('Item removed from cart', 'success');
    }
}

function showRemoveDispatchModal(dispatchId, dispatchNo, itemCount) {
    $('#removeDispatchId').val(dispatchId);
    $('#removeDispatchName').text(dispatchNo);
    $('#removeDispatchItemCount').text(itemCount);
    $('#removeDispatchModal').modal('show');
}

function confirmRemoveDispatch() {
    const dispatchId = $('#removeDispatchId').val();
    cartItems = cartItems.filter(item => item.dispatch_id != dispatchId);
    
    const dispatchIndex = cartDispatchIds.indexOf(dispatchId.toString());
    if (dispatchIndex !== -1) {
        cartDispatchIds.splice(dispatchIndex, 1);
    }
    
    updateCartDisplay();
    $('#removeDispatchModal').modal('hide');
    showToast(`All items from dispatch removed from cart`, 'success');
}

function clearCart() {
    if (cartItems.length === 0) {
        alert('Cart is already empty!');
        return;
    }
    
    if (confirm('Are you sure you want to clear the cart? All items will be removed.')) {
        cartItems = [];
        cartDispatchIds = [];
        cartSubTotal = 0;
        updateCartDisplay();
        showToast('Cart cleared successfully', 'success');
    }
}

function addMoreToCart() {
    $('html, body').animate({
        scrollTop: $("#customer_id").offset().top - 100
    }, 500);
    $('#dispatch_ids').select2('open');
}

function resetCartForm() {
    if (confirm('Are you sure you want to reset the cart form? All items will remain in cart.')) {
        $('#customer_id').val('').trigger('change');
        $('#dispatch_ids').val(null).trigger('change');
        $('#dispatch_ids').prop('disabled', true);
        $('#remarks').val('');
        $('#discount_amount').val('0.00');
        $('#discount_percent').val('0');
        $('#selectedDispatches').html('');
        $('#dispatchInfo').html('');
        $('#loadDispatchBtn').prop('disabled', true);
        
        showToast('Form reset, cart items preserved', 'info');
    }
}

function resetCart() {
    cartItems = [];
    cartDispatchIds = [];
    cartSubTotal = 0;
    updateCartDisplay();
}

function saveInvoice() {
    const customerId = $('#customer_id').val();
    const invoiceDate = $('#invoice_date').val();
    
    if (!customerId || !invoiceDate) {
        alert('Please select customer and invoice date!');
        return;
    }
    
    if (cartItems.length === 0) {
        alert('Cart is empty! Add some items first.');
        return;
    }
    
    const taxId = $('#tax_id').val();
    const ssId = $('#ss_id').val();
    const discountAmount = parseFloat($('#discount_amount').val()) || 0;
    const taxAmount = parseFloat($('#cart_tax_amount_display').val()) || 0;
    const ssAmount = parseFloat($('#cart_ss_amount_display').val()) || 0;
    const netAmount = parseFloat($('#cart_grand_total').val()) || 0;
    const remarks = $('#remarks').val();
    const dispatchIdsString = cartDispatchIds.join(',');
    
    const invoiceData = {
        dispatch_ids: dispatchIdsString,
        invoice_date: invoiceDate,
        customer_id: customerId,
        tax_id: taxId,
        ss_id: ssId,
        discount_amount: discountAmount,
        tax_amount: taxAmount,
        ss_amount: ssAmount,
        net_amount: netAmount,
        remarks: remarks
    };
    
    const dispatchCount = cartDispatchIds.length;
    const itemCount = cartItems.length;
    const totalQty = cartItems.reduce((sum, item) => sum + item.quantity, 0);
    
    const confirmMessage = `
        CREATE INVOICE
        
        Customer: ${$('#customer_id option:selected').text()}
        Dispatches: ${dispatchCount}
        Items: ${itemCount}
        Total Quantity: ${totalQty}
        Net Amount: LKR ${netAmount.toFixed(2)}
        
        Are you sure you want to create this invoice?
    `;
    
    if (confirm(confirmMessage)) {
        $.ajax({
            url: '<?php echo base_url(); ?>Disinvoice/SaveDispatchInvoice',
            type: 'POST',
            data: {
                invoice_data: JSON.stringify(invoiceData),
                invoice_items: JSON.stringify(cartItems)
            },
            dataType: 'json',
            beforeSend: function() {
                $('button').prop('disabled', true);
                $('.btn-success').html('<i class="fas fa-spinner fa-spin mr-2"></i> Creating...');
            },
            success: function(response) {
                $('button').prop('disabled', false);
                $('.btn-success').html('<i class="fas fa-file-invoice mr-2"></i> CREATE INVOICE');
                
                console.log('Server response:', response);
                
                if (response.success) {
                    alert(`Invoice created successfully!\n\nInvoice No: ${response.invoice_no}\nTotal: LKR ${response.net_amount}\nDispatches: ${dispatchCount}`);
                    
                    resetCart();
                    $('#customer_id').val('').trigger('change');
                    $('#invoice_date').val('<?php echo date('Y-m-d'); ?>');
                    $('#remarks').val('');
                    $('#discount_amount').val('0.00');
                    $('#discount_percent').val('0');
                    
                    window.location.href = '<?php echo base_url(); ?>Disinvoice/InvoiceList';
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                $('button').prop('disabled', false);
                $('.btn-success').html('<i class="fas fa-file-invoice mr-2"></i> CREATE INVOICE');
                
                console.error('Error saving invoice:', error);
                console.error('Response:', xhr.responseText);
                
                alert('Error creating invoice: ' + error + '\n\nCheck console for details.');
            }
        });
    }
}

function showToast(message, type = 'info') {
    if (!$('#toastContainer').length) {
        $('body').append('<div id="toastContainer" style="position: fixed; top: 20px; right: 20px; z-index: 9999;"></div>');
    }
    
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
    
    let toastId = 'toast-' + Date.now();
    let toast = `
        <div id="${toastId}" class="toast ${toastClass} text-white" role="alert" aria-live="assertive" aria-atomic="true" data-delay="3000">
            <div class="toast-header ${toastClass} text-white">
                <i class="fas fa-${icon} mr-2"></i>
                <strong class="mr-auto">Cart Notification</strong>
                <button type="button" class="ml-2 mb-1 close text-white" data-dismiss="toast" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="toast-body">
                ${message}
            </div>
        </div>
    `;
    
    $('#toastContainer').append(toast);
    $('#' + toastId).toast('show');
    setTimeout(function() {
        $('#' + toastId).toast('dispose').remove();
    }, 3000);
}
</script>

<style>
.select2-container--default .select2-selection--single,
.select2-container--default .select2-selection--multiple {
    height: 38px;
    min-height: 38px;
    padding: 5px;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice {
    background-color: #007bff;
    color: white;
    border: 1px solid #0056b3;
    padding: 2px 8px;
    margin-top: 3px;
}

.select2-container .select2-selection--single .select2-selection__rendered {
    padding-left: 8px;
}

.short-dispatch {
    max-width: 280px !important;
}

.select2-container--default .short-dispatch + .select2-container {
    width: 280px !important;
}

.long-remarks {
    width: 100% !important;
    min-width: 300px !important;
    height: 78px;
}

.short-dropdown {
    min-width: 180px !important;
    max-width: 220px;
}

.select2-container--default .short-dropdown + .select2-container {
    width: 180px !important;
}

#loadDispatchBtn {
    width: 120px;
    padding: 5px 10px;
    font-size: 0.875rem;
}

.table.table-sm input[readonly] {
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    color: #495057;
    font-weight: bold;
}

#cart_grand_total {
    background-color: #d4edda !important;
    color: #155724 !important;
    font-size: 1.1em;
}

.form-group {
    margin-bottom: 0.75rem;
}

.alert-info, .alert-warning {
    padding: 0.75rem;
    margin-bottom: 0;
}

.col-md-5 .form-group {
    margin-bottom: 0.5rem;
}

.table-warning {
    background-color: #fff3cd !important;
}

.btn-lg {
    padding: 0.5rem 1.5rem;
    font-size: 1rem;
}

.btn-xs {
    padding: 0.1rem 0.3rem;
    font-size: 0.75rem;
}

.toast {
    min-width: 250px;
    margin-bottom: 10px;
    box-shadow: 0 0.25rem 0.75rem rgba(0,0,0,.1);
}

@media (max-width: 768px) {
    .short-dispatch {
        max-width: 100% !important;
    }
    
    .select2-container--default .short-dispatch + .select2-container {
        width: 100% !important;
    }
    
    .long-remarks {
        min-width: 100% !important;
        height: auto;
    }
    
    #loadDispatchBtn {
        width: 100%;
        margin-bottom: 5px;
    }
    
    .btn-lg {
        width: 100%;
        margin-bottom: 10px;
    }
    
    .card-body .row > div {
        margin-bottom: 15px;
    }
    
    .table-responsive {
        font-size: 0.8rem;
    }
    
    .table th, .table td {
        padding: 0.3rem;
    }
}
</style>
<?php include "include/footer.php"; ?>
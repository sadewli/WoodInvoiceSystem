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
                            <i class="fas fa-edit"></i> Edit Dispatch - <?php echo $dispatch->dispatch_no; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-white py-2">
                        <h6 class="mb-0">
                            <i class="fas fa-edit mr-2"></i>EDIT DISPATCH ORDER #<?php echo $dispatch->dispatch_no; ?>
                        </h6>
                    </div>
                    <div class="card-body p-2">
                        <!-- Dispatch Information Section -->
                        <div class="card mb-3 border-warning">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-info-circle mr-2 text-warning"></i>📋 DISPATCH INFORMATION</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Dispatch No:</label>
                                            <input type="text" class="form-control bg-light" id="dispatch_no" value="<?php echo $dispatch->dispatch_no; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Dispatch Date: <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" id="dispatch_date" value="<?php echo date('Y-m-d', strtotime($dispatch->dispatch_date)); ?>" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Customer:</label>
                                            <input type="text" class="form-control bg-light" value="<?php echo $dispatch->customer_name; ?>" readonly>
                                            <input type="hidden" id="customer_id" value="<?php echo $dispatch->customer_id; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Current Status:</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control bg-light" value="<?php 
                                                    switch($dispatch->status) {
                                                        case 1: echo 'Active'; break;
                                                        case 2: echo 'In Process'; break;
                                                        case 3: echo 'Invoiced'; break;
                                                        case 4: echo 'Dispatched'; break;
                                                        case 5: echo 'Delivered'; break;
                                                        case 6: echo 'Cancelled'; break;
                                                        default: echo 'Unknown';
                                                    }
                                                ?>" readonly>
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-info" type="button" data-toggle="modal" data-target="#statusModal">
                                                        <i class="fas fa-sync-alt"></i> Change
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Vehicle No:</label>
                                            <input type="text" class="form-control" id="vehicle_no" value="<?php echo $dispatch->vehicle_no; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Driver Name:</label>
                                            <input type="text" class="form-control" id="driver_name" value="<?php echo $dispatch->driver_name; ?>">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Remarks:</label>
                                            <textarea class="form-control" id="remarks" rows="2"><?php echo $dispatch->remarks; ?></textarea>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- PO References Section -->
                                <div class="row mt-3">
                                    <div class="col-md-12">
                                        <div class="card border-info">
                                            <div class="card-header bg-info text-white py-1">
                                                <h6 class="mb-0"><i class="fas fa-file-invoice mr-1"></i> PO REFERENCES</h6>
                                            </div>
                                            <div class="card-body p-2">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="small font-weight-bold">PO Orders:</label>
                                                            <div id="current_po_orders" class="mt-1">
                                                                <?php 
                                                                if (!empty($dispatch->po_order_id)) {
                                                                    $po_ids = explode(',', $dispatch->po_order_id);
                                                                    foreach ($po_ids as $po_id) {
                                                                        echo '<span class="badge badge-info mr-1 mb-1">PO-' . $po_id . '</span>';
                                                                    }
                                                                } else {
                                                                    echo '<span class="text-muted">None</span>';
                                                                }
                                                                ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="small font-weight-bold">PO References:</label>
                                                            <div id="current_porder_refs" class="mt-1">
                                                                <?php 
                                                                if (!empty($dispatch->porder_id)) {
                                                                    $porder_ids = explode(',', $dispatch->porder_id);
                                                                    foreach ($porder_ids as $porder_id) {
                                                                        echo '<span class="badge badge-warning mr-1 mb-1">REF-' . $porder_id . '</span>';
                                                                    }
                                                                } else {
                                                                    echo '<span class="text-muted">None</span>';
                                                                }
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
                        </div>
                        
                        <!-- Dispatch Items Table with Delete Button -->
                        <div class="card mb-3 border-success">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h6 class="mb-0"><i class="fas fa-boxes mr-2 text-success"></i>📦 EDIT DISPATCH ITEMS</h6>
                                <div>
                                    <button class="btn btn-primary btn-sm" onclick="showAddItemModal()">
                                        <i class="fas fa-plus mr-1"></i> Add New Item
                                    </button>
                                    <button class="btn btn-success btn-sm" onclick="saveDispatchUpdates()">
                                        <i class="fas fa-save mr-1"></i> Save Changes
                                    </button>
                                    <button class="btn btn-danger btn-sm" onclick="cancelEdit()">
                                        <i class="fas fa-times mr-1"></i> Cancel
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i> <strong>Note:</strong> You can edit quantities, delete items, or add new items. Changes will update stock automatically.
                                </div>
                                
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover">
                                        <thead class="thead-light">
                                            <tr>
                                                <th width="5%">#</th>
                                                <th width="20%">Pallet Type</th>
                                                <th width="15%">Size</th>
                                                <th width="15%">Stock Location</th>
                                                <th width="20%">Delivery Location</th>
                                                <th width="15%">Quantity</th>
                                                <th width="10%">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="dispatchItemsBody">
                                            <?php 
                                            $i = 1;
                                            foreach ($dispatch->items as $item): 
                                                $delivery_location_name = !empty($item->delivery_location_name) ? $item->delivery_location_name : 'Main Address';
                                            ?>
                                                <tr id="item_row_<?php echo $item->idtbl_dispatch_items; ?>">
                                                    <td><?php echo $i++; ?></td>
                                                    <td>
                                                        <strong><?php echo $item->pallet_name; ?></strong>
                                                        <input type="hidden" name="item_id[]" value="<?php echo $item->idtbl_dispatch_items; ?>">
                                                        <input type="hidden" name="pallet_type_id[]" value="<?php echo $item->pallet_type_id; ?>">
                                                    </td>
                                                    <td><?php echo $item->length; ?> × <?php echo $item->width; ?></td>
                                                    <td>
                                                        <?php echo $item->location_name; ?>
                                                        <input type="hidden" name="location_id[]" value="<?php echo $item->location_id; ?>">
                                                    </td>
                                                    <td>
                                                        <select class="form-control form-control-sm delivery-location-select" 
                                                                data-item-id="<?php echo $item->idtbl_dispatch_items; ?>"
                                                                onchange="updateDeliveryLocation(this, <?php echo $item->idtbl_dispatch_items; ?>)">
                                                            <option value="">Select Delivery Location</option>
                                                            <!-- Delivery locations will be loaded via AJAX -->
                                                        </select>
                                                        <small class="text-muted current-location">Current: <?php echo $delivery_location_name; ?></small>
                                                        <input type="hidden" class="current-delivery-location" 
                                                               value="<?php echo $item->delivery_location_id; ?>">
                                                    </td>
                                                    <td>
                                                        <div class="input-group input-group-sm">
                                                            <input type="number" class="form-control form-control-sm item-quantity" 
                                                                   value="<?php echo $item->quantity; ?>" 
                                                                   min="1" 
                                                                   data-item-id="<?php echo $item->idtbl_dispatch_items; ?>"
                                                                   data-pallet-id="<?php echo $item->pallet_type_id; ?>"
                                                                   data-location-id="<?php echo $item->location_id; ?>"
                                                                   onchange="validateQuantity(this, <?php echo $item->idtbl_dispatch_items; ?>)">
                                                            <div class="input-group-append">
                                                                <span class="input-group-text">
                                                                    <i class="fas fa-box"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <small class="text-muted available-stock" id="available_<?php echo $item->idtbl_dispatch_items; ?>">
                                                            Checking stock...
                                                        </small>
                                                    </td>
                                                    <td>
                                                        <button type="button" class="btn btn-danger btn-sm btn-delete-item" 
                                                                onclick="removeItem(<?php echo $item->idtbl_dispatch_items; ?>, <?php echo $dispatch->idtbl_dispatch_master; ?>)"
                                                                title="Remove Item">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-info btn-sm btn-update-item" 
                                                                onclick="updateItem(<?php echo $item->idtbl_dispatch_items; ?>)"
                                                                title="Update Item" style="display: none;">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                            <?php if (empty($dispatch->items)): ?>
                                                <tr id="no_items_row">
                                                    <td colspan="7" class="text-center text-muted">
                                                        <i class="fas fa-exclamation-circle"></i> No items found in this dispatch.
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                        <tfoot id="newItemsSection" style="display: none;">
                                            <tr class="table-info">
                                                <td colspan="7" class="font-weight-bold">
                                                    <i class="fas fa-plus-circle"></i> NEW ITEMS (Not saved yet)
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="alert alert-light">
                                            <h6><i class="fas fa-calculator"></i> Summary</h6>
                                            <p class="mb-1">Total Items: <span id="totalItemsCount" class="badge badge-info"><?php echo count($dispatch->items); ?></span></p>
                                            <p class="mb-1">Total Quantity: <span id="totalQuantity" class="badge badge-success"><?php echo $dispatch->total_qty; ?></span></p>
                                            <p class="mb-0">Modified Items: <span id="modifiedItemsCount" class="badge badge-warning">0</span></p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="alert alert-light">
                                            <h6><i class="fas fa-database"></i> Stock Information</h6>
                                            <p class="mb-1"><span id="stockCheckStatus" class="badge badge-success">All items in stock</span></p>
                                            <p class="mb-0" id="insufficientStockWarning" style="display: none;">
                                                <i class="fas fa-exclamation-triangle text-danger"></i> 
                                                Some items have insufficient stock
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="card border-primary">
                            <div class="card-body text-center">
                                <button class="btn btn-success btn-lg mr-3" onclick="saveDispatchUpdates()">
                                    <i class="fas fa-save mr-2"></i> SAVE ALL CHANGES
                                </button>
                                <button class="btn btn-warning btn-lg mr-3" onclick="resetAllChanges()">
                                    <i class="fas fa-redo mr-2"></i> RESET CHANGES
                                </button>
                                <button class="btn btn-danger btn-lg" onclick="cancelEdit()">
                                    <i class="fas fa-times mr-2"></i> CANCEL
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <?php include "include/footerbar.php"; ?>
    </div>
</div>

<!-- Add New Item Modal -->
<div class="modal fade" id="addItemModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-plus-circle mr-2"></i>ADD NEW ITEM</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">Pallet Type <span class="text-danger">*</span></label>
                            <select class="form-control" id="new_pallet_type">
                                <option value="">Select Pallet Type</option>
                                <?php foreach($pallet_types->result() as $pallet): ?>
                                    <option value="<?php echo $pallet->idtbl_pallet_types; ?>">
                                        <?php echo $pallet->pallet_name . ' (' . $pallet->length . '×' . $pallet->width . ')'; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">Stock Location <span class="text-danger">*</span></label>
                            <select class="form-control" id="new_location">
                                <option value="">Select Location</option>
                                <?php foreach($locations->result() as $location): ?>
                                    <option value="<?php echo $location->idtbl_location; ?>">
                                        <?php echo $location->location_name; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">Delivery Location</label>
                            <select class="form-control" id="new_delivery_location">
                                <option value="">Select Delivery Location</option>
                                <!-- Will be loaded via AJAX -->
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">Quantity <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="new_quantity" min="1" value="1">
                            <small class="text-muted" id="available_stock_info">Select pallet type and location first</small>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info mt-3">
                    <i class="fas fa-info-circle"></i> Stock will be automatically deducted when you save the dispatch.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="addNewItem()">Add Item</button>
            </div>
        </div>
    </div>
</div>

<!-- Status Change Modal -->
<div class="modal fade" id="statusModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-sync-alt mr-2"></i>CHANGE DISPATCH STATUS</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Select New Status</label>
                    <select class="form-control" id="new_status">
                        <option value="1" <?php echo $dispatch->status == 1 ? 'selected' : ''; ?>>Active</option>
                        <option value="2" <?php echo $dispatch->status == 2 ? 'selected' : ''; ?>>In Process</option>
                        <option value="3" <?php echo $dispatch->status == 3 ? 'selected' : ''; ?>>Invoiced</option>
                        <option value="4" <?php echo $dispatch->status == 4 ? 'selected' : ''; ?>>Dispatched</option>
                        <option value="5" <?php echo $dispatch->status == 5 ? 'selected' : ''; ?>>Delivered</option>
                        <option value="6" <?php echo $dispatch->status == 6 ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                </div>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> Changing status may affect stock and reporting.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-info" onclick="updateDispatchStatus()">Update Status</button>
            </div>
        </div>
    </div>
</div>

<!-- Confirm Delete Modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-trash mr-2"></i>CONFIRM DELETE</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to remove this item from the dispatch?</p>
                <p class="text-success"><strong>Note:</strong> Stock will be automatically restored.</p>
                <input type="hidden" id="delete_item_id">
                <input type="hidden" id="delete_dispatch_id">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="confirmItemDelete()">Delete Item</button>
            </div>
        </div>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>

<!-- SweetAlert2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    const dispatchId = <?php echo $dispatch->idtbl_dispatch_master; ?>;
    
    // Load delivery locations for existing items
    loadCustomerDeliveryLocations();
    
    // Check stock for all items
    checkAllItemsStock();
    
    // Load delivery locations for customer
    function loadCustomerDeliveryLocations() {
        const customerId = $('#customer_id').val();
        if (!customerId) return;
        
        $.ajax({
            url: '<?php echo base_url(); ?>Dispatch/GetCustomerDeliveryLocations',
            type: 'POST',
            data: { customer_id: customerId },
            dataType: 'json',
            success: function(response) {
                if (response.success && response.data.length > 0) {
                    // Update existing items
                    $('.delivery-location-select').each(function() {
                        const $select = $(this);
                        const currentValue = $select.siblings('.current-delivery-location').val();
                        
                        $select.empty();
                        $select.append('<option value="">Select Delivery Location</option>');
                        
                        response.data.forEach(function(location) {
                            const selected = location.id == currentValue ? 'selected' : '';
                            const optionText = location.location_name + 
                                (location.address_line_01 && location.address_line_01 !== '-' ? ', ' + location.address_line_01 : '') +
                                (location.city && location.city !== '-' ? ', ' + location.city : '');
                            
                            $select.append('<option value="' + location.id + '" ' + selected + '>' + optionText + '</option>');
                        });
                    });
                    
                    // Update new item modal
                    const $newSelect = $('#new_delivery_location');
                    $newSelect.empty();
                    $newSelect.append('<option value="">Select Delivery Location</option>');
                    response.data.forEach(function(location) {
                        const optionText = location.location_name + 
                            (location.address_line_01 && location.address_line_01 !== '-' ? ', ' + location.address_line_01 : '') +
                            (location.city && location.city !== '-' ? ', ' + location.city : '');
                        
                        $newSelect.append('<option value="' + location.id + '">' + optionText + '</option>');
                    });
                }
            }
        });
    }
    
    // Event listeners for new item modal
    $('#new_pallet_type, #new_location').on('change', function() {
        checkNewItemStock();
    });
    
    $('#new_quantity').on('change', function() {
        checkNewItemStock();
    });
});

let modifiedItems = [];
let removedItems = [];
let newItems = [];

function checkAllItemsStock() {
    $('.item-quantity').each(function() {
        const $input = $(this);
        const itemId = $input.data('item-id');
        const palletId = $input.data('pallet-id');
        const locationId = $input.data('location-id');
        const currentQty = parseInt($input.val());
        
        checkItemStock(itemId, palletId, locationId, currentQty);
    });
}

function checkItemStock(itemId, palletId, locationId, requestedQty) {
    $.ajax({
        url: '<?php echo base_url(); ?>Dispatch/GetAvailableStockForEdit',
        type: 'POST',
        data: {
            pallet_type_id: palletId,
            location_id: locationId,
            dispatch_id: <?php echo $dispatch->idtbl_dispatch_master; ?>,
            exclude_item_id: itemId
        },
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data.length > 0) {
                const stock = response.data[0];
                const availableQty = stock.actual_available_qty || stock.available_qty;
                const $availableSpan = $('#available_' + itemId);
                
                if (availableQty >= requestedQty) {
                    $availableSpan.html('<i class="fas fa-check text-success"></i> Available: ' + availableQty);
                    $availableSpan.removeClass('text-danger').addClass('text-success');
                } else {
                    $availableSpan.html('<i class="fas fa-times text-danger"></i> Available: ' + availableQty + ' (Insufficient)');
                    $availableSpan.removeClass('text-success').addClass('text-danger');
                }
            }
        }
    });
}

function checkNewItemStock() {
    const palletId = $('#new_pallet_type').val();
    const locationId = $('#new_location').val();
    const quantity = parseInt($('#new_quantity').val()) || 1;
    
    if (!palletId || !locationId) {
        $('#available_stock_info').text('Select pallet type and location first').removeClass('text-danger').addClass('text-muted');
        return;
    }
    
    $.ajax({
        url: '<?php echo base_url(); ?>Dispatch/GetAvailableStockForEdit',
        type: 'POST',
        data: {
            pallet_type_id: palletId,
            location_id: locationId,
            dispatch_id: <?php echo $dispatch->idtbl_dispatch_master; ?>
        },
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data.length > 0) {
                const stock = response.data[0];
                const availableQty = stock.actual_available_qty || stock.available_qty;
                
                if (availableQty >= quantity) {
                    $('#available_stock_info').html('<i class="fas fa-check text-success"></i> Available: ' + availableQty + ' units');
                    $('#available_stock_info').removeClass('text-danger').addClass('text-success');
                    $('#new_quantity').attr('max', availableQty);
                } else {
                    $('#available_stock_info').html('<i class="fas fa-times text-danger"></i> Available: ' + availableQty + ' units (Insufficient)');
                    $('#available_stock_info').removeClass('text-success').addClass('text-danger');
                    $('#new_quantity').attr('max', availableQty);
                    if (quantity > availableQty) {
                        $('#new_quantity').val(availableQty);
                    }
                }
            } else {
                $('#available_stock_info').text('No stock available').addClass('text-danger');
            }
        }
    });
}

function validateQuantity(input, itemId) {
    const $input = $(input);
    const quantity = parseInt($input.val());
    const palletId = $input.data('pallet-id');
    const locationId = $input.data('location-id');
    
    if (quantity < 1) {
        $input.val(1);
        return;
    }
    
    // Check stock
    checkItemStock(itemId, palletId, locationId, quantity);
    
    // Mark as modified
    if (!modifiedItems.includes(itemId)) {
        modifiedItems.push(itemId);
        updateModifiedCount();
        $input.closest('tr').find('.btn-update-item').show();
    }
}

function updateDeliveryLocation(select, itemId) {
    const $select = $(select);
    const newLocationId = $select.val();
    
    // Mark as modified
    if (!modifiedItems.includes(itemId)) {
        modifiedItems.push(itemId);
        updateModifiedCount();
        $select.closest('tr').find('.btn-update-item').show();
    }
}

function updateItem(itemId) {
    const $row = $('#item_row_' + itemId);
    const quantity = parseInt($row.find('.item-quantity').val());
    const deliveryLocationId = $row.find('.delivery-location-select').val();
    
    // Update the modified items array
    if (!modifiedItems.includes(itemId)) {
        modifiedItems.push(itemId);
    }
    
    // Hide update button
    $row.find('.btn-update-item').hide();
    
    // Show success message
    Swal.fire({
        title: 'Updated!',
        text: 'Item has been marked for update',
        icon: 'success',
        timer: 1500,
        showConfirmButton: false
    });
}

function removeItem(itemId, dispatchId) {
    $('#delete_item_id').val(itemId);
    $('#delete_dispatch_id').val(dispatchId);
    $('#confirmDeleteModal').modal('show');
}

function confirmItemDelete() {
    const itemId = $('#delete_item_id').val();
    const dispatchId = $('#delete_dispatch_id').val();
    
    Swal.fire({
        title: 'Removing Item...',
        text: 'Please wait while we remove the item',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => Swal.showLoading()
    });
    
    $.ajax({
        url: '<?php echo base_url(); ?>Dispatch/RemoveDispatchItem',
        type: 'POST',
        data: {
            item_id: itemId,
            dispatch_id: dispatchId
        },
        dataType: 'json',
        success: function(response) {
            Swal.close();
            if (response.success) {
                // Remove from DOM
                $('#item_row_' + itemId).remove();
                
                // Add to removed items array
                removedItems.push(itemId);
                
                // Update counts
                updateItemCounts();
                
                Swal.fire({
                    title: 'Removed!',
                    text: 'Item has been removed from dispatch',
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false
                });
                
                $('#confirmDeleteModal').modal('hide');
            } else {
                Swal.fire({
                    title: 'Error!',
                    text: response.message,
                    icon: 'error',
                    showConfirmButton: true
                });
            }
        },
        error: function() {
            Swal.fire({
                title: 'Error!',
                text: 'Failed to remove item',
                icon: 'error',
                showConfirmButton: true
            });
        }
    });
}

function showAddItemModal() {
    // Reset form
    $('#new_pallet_type').val('');
    $('#new_location').val('');
    $('#new_delivery_location').val('');
    $('#new_quantity').val(1);
    $('#available_stock_info').text('Select pallet type and location first').removeClass('text-danger').addClass('text-muted');
    
    $('#addItemModal').modal('show');
}

function addNewItem() {
    const palletTypeId = $('#new_pallet_type').val();
    const locationId = $('#new_location').val();
    const deliveryLocationId = $('#new_delivery_location').val();
    const quantity = parseInt($('#new_quantity').val()) || 1;
    
    if (!palletTypeId || !locationId) {
        Swal.fire({
            title: 'Error!',
            text: 'Please select pallet type and location',
            icon: 'error',
            showConfirmButton: true
        });
        return;
    }
    
    if (quantity < 1) {
        Swal.fire({
            title: 'Error!',
            text: 'Quantity must be at least 1',
            icon: 'error',
            showConfirmButton: true
        });
        return;
    }
    
    // Get pallet type name
    const palletName = $('#new_pallet_type option:selected').text().split(' (')[0];
    const locationName = $('#new_location option:selected').text();
    
    // Add to new items array
    const newItem = {
        pallet_type_id: palletTypeId,
        location_id: locationId,
        delivery_location_id: deliveryLocationId,
        quantity: quantity,
        pallet_name: palletName,
        location_name: locationName,
        temp_id: 'temp_' + Date.now()
    };
    
    newItems.push(newItem);
    
    // Add to table
    addNewItemToTable(newItem);
    
    // Close modal
    $('#addItemModal').modal('hide');
    
    // Update counts
    updateItemCounts();
    
    Swal.fire({
        title: 'Added!',
        text: 'New item added to dispatch',
        icon: 'success',
        timer: 1500,
        showConfirmButton: false
    });
}

function addNewItemToTable(item) {
    const $tableBody = $('#dispatchItemsBody');
    const rowCount = $tableBody.find('tr').length - ($('#no_items_row').length > 0 ? 1 : 0);
    const newRowNumber = rowCount + 1 + newItems.length;
    
    // Remove "no items" row if exists
    $('#no_items_row').remove();
    
    // Show new items section
    $('#newItemsSection').show();
    
    // Get delivery location text
    const deliveryLocationText = item.delivery_location_id ? 
        $('#new_delivery_location option[value="' + item.delivery_location_id + '"]').text() : 'Not set';
    
    const newRow = `
    <tr id="new_item_${item.temp_id}" class="table-info">
        <td>${newRowNumber}</td>
        <td>
            <strong>${item.pallet_name}</strong>
            <input type="hidden" name="new_pallet_type_id[]" value="${item.pallet_type_id}">
        </td>
        <td>N/A</td>
        <td>${item.location_name}
            <input type="hidden" name="new_location_id[]" value="${item.location_id}">
        </td>
        <td>
            <span class="text-muted">${deliveryLocationText}</span>
            <input type="hidden" name="new_delivery_location_id[]" value="${item.delivery_location_id || ''}">
        </td>
        <td>
            <div class="input-group input-group-sm">
                <input type="number" class="form-control form-control-sm new-item-quantity" 
                       value="${item.quantity}" min="1" 
                       data-temp-id="${item.temp_id}"
                       onchange="updateNewItemQuantity(this, '${item.temp_id}')">
                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="fas fa-box"></i>
                    </span>
                </div>
            </div>
            <small class="text-muted">New item</small>
        </td>
        <td>
            <button type="button" class="btn btn-danger btn-sm" 
                    onclick="removeNewItem('${item.temp_id}')"
                    title="Remove New Item">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    </tr>`;
    
    // Append after the new items section header
    $('#newItemsSection').after(newRow);
}

function updateNewItemQuantity(input, tempId) {
    const quantity = parseInt($(input).val()) || 1;
    
    // Update in newItems array
    const itemIndex = newItems.findIndex(item => item.temp_id === tempId);
    if (itemIndex !== -1) {
        newItems[itemIndex].quantity = quantity;
    }
}

function removeNewItem(tempId) {
    // Remove from array
    newItems = newItems.filter(item => item.temp_id !== tempId);
    
    // Remove from DOM
    $('#new_item_' + tempId).remove();
    
    // Hide new items section if empty
    if (newItems.length === 0) {
        $('#newItemsSection').hide();
    }
    
    updateItemCounts();
}

function updateItemCounts() {
    const totalItems = $('tbody tr').not('#no_items_row').length - newItems.length;
    const newItemsCount = newItems.length;
    const modifiedCount = modifiedItems.length;
    const removedCount = removedItems.length;
    
    $('#totalItemsCount').text(totalItems + newItemsCount);
    $('#modifiedItemsCount').text(modifiedCount + newItemsCount);
    
    // Update total quantity
    let totalQty = 0;
    $('.item-quantity').each(function() {
        totalQty += parseInt($(this).val()) || 0;
    });
    $('.new-item-quantity').each(function() {
        totalQty += parseInt($(this).val()) || 0;
    });
    
    $('#totalQuantity').text(totalQty);
}

function updateModifiedCount() {
    $('#modifiedItemsCount').text(modifiedItems.length + newItems.length);
}

function saveDispatchUpdates() {
    // Collect all data
    const dispatchId = <?php echo $dispatch->idtbl_dispatch_master; ?>;
    const dispatchDate = $('#dispatch_date').val();
    const vehicleNo = $('#vehicle_no').val();
    const driverName = $('#driver_name').val();
    const remarks = $('#remarks').val();
    
    if (!dispatchDate) {
        Swal.fire({
            title: 'Error!',
            text: 'Dispatch date is required',
            icon: 'error',
            showConfirmButton: true
        });
        return;
    }
    
    // Collect modified items data
    const updatedItems = [];
    $('.item-quantity').each(function() {
        const $input = $(this);
        const itemId = $input.data('item-id');
        const quantity = parseInt($input.val()) || 0;
        const $row = $input.closest('tr');
        const deliveryLocationId = $row.find('.delivery-location-select').val();
        
        if (quantity > 0) {
            updatedItems.push({
                idtbl_dispatch_items: itemId,
                quantity: quantity,
                delivery_location_id: deliveryLocationId || null
            });
        }
    });
    
    // Check if there are any changes
    if (modifiedItems.length === 0 && newItems.length === 0 && removedItems.length === 0) {
        Swal.fire({
            title: 'No Changes',
            text: 'You have not made any changes to save',
            icon: 'info',
            showConfirmButton: true
        });
        return;
    }
    
    Swal.fire({
        title: 'Saving Changes...',
        html: `<div class="text-left">
            <p><strong>Please confirm the following changes:</strong></p>
            <ul>
                ${modifiedItems.length > 0 ? `<li>${modifiedItems.length} item(s) modified</li>` : ''}
                ${newItems.length > 0 ? `<li>${newItems.length} new item(s) added</li>` : ''}
                ${removedItems.length > 0 ? `<li>${removedItems.length} item(s) removed</li>` : ''}
            </ul>
            <p class="text-danger"><strong>Note:</strong> This will update stock levels</p>
        </div>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Save Changes',
        cancelButtonText: 'Cancel',
        width: 500
    }).then((result) => {
        if (result.isConfirmed) {
            performSaveDispatchUpdates(
                dispatchId,
                dispatchDate,
                vehicleNo,
                driverName,
                remarks,
                updatedItems,
                newItems,
                removedItems
            );
        }
    });
}

function performSaveDispatchUpdates(dispatchId, dispatchDate, vehicleNo, driverName, remarks, updatedItems, newItems, removedItems) {
    const dispatchData = {
        dispatch_date: dispatchDate,
        vehicle_no: vehicleNo,
        driver_name: driverName,
        remarks: remarks
    };
    
    Swal.fire({
        title: 'Updating Dispatch...',
        html: '<div class="text-center">' +
              '<i class="fas fa-sync-alt fa-spin fa-3x text-primary mb-3"></i>' +
              '<p>Please wait while we update the dispatch</p>' +
              '</div>',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => Swal.showLoading()
    });
    
    $.ajax({
        url: '<?php echo base_url(); ?>Dispatch/UpdateDispatch',
        type: 'POST',
        data: {
            dispatch_id: dispatchId,
            dispatch_data: JSON.stringify(dispatchData),
            dispatch_items: JSON.stringify(updatedItems.concat(newItems)),
            removed_items: JSON.stringify(removedItems)
        },
        dataType: 'json',
        success: function(response) {
            Swal.close();
            if (response.success) {
                Swal.fire({
                    title: 'Success!',
                    html: `<div class="text-left">
                        <p><strong>Dispatch updated successfully!</strong></p>
                        <p>Dispatch No: <?php echo $dispatch->dispatch_no; ?></p>
                        <p>Total Quantity: ${response.total_qty}</p>
                        <div class="alert alert-success mt-2">
                            <i class="fas fa-check-circle"></i> 
                            Stock levels have been updated accordingly
                        </div>
                    </div>`,
                    icon: 'success',
                    confirmButtonText: 'Go to Dispatch List',
                    width: 500
                }).then(() => {
                    window.location.href = '<?php echo base_url('Dispatch/DispatchList'); ?>';
                });
            } else {
                Swal.fire({
                    title: 'Error!',
                    html: `<div class="text-left">
                        <p><strong>Error updating dispatch:</strong></p>
                        <p class="text-danger">${response.message}</p>
                        <div class="alert alert-danger mt-2">
                            <i class="fas fa-exclamation-triangle"></i> 
                            Please check stock availability and try again
                        </div>
                    </div>`,
                    icon: 'error',
                    width: 500
                });
            }
        },
        error: function(xhr) {
            Swal.fire({
                title: 'Server Error!',
                text: 'Failed to update dispatch. Please try again.',
                icon: 'error',
                showConfirmButton: true
            });
        }
    });
}

function resetAllChanges() {
    Swal.fire({
        title: 'Reset All Changes?',
        text: 'This will reset all modifications, new items, and removed items.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, Reset All',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            location.reload();
        }
    });
}

function cancelEdit() {
    Swal.fire({
        title: 'Cancel Editing?',
        text: 'All unsaved changes will be lost.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, Cancel',
        cancelButtonText: 'Continue Editing'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '<?php echo base_url('Dispatch/ViewDispatch/' . $dispatch->idtbl_dispatch_master); ?>';
        }
    });
}

function updateDispatchStatus() {
    const newStatus = $('#new_status').val();
    const dispatchId = <?php echo $dispatch->idtbl_dispatch_master; ?>;
    
    Swal.fire({
        title: 'Updating Status...',
        text: 'Please wait',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => Swal.showLoading()
    });
    
    $.ajax({
        url: '<?php echo base_url(); ?>Dispatch/UpdateDispatchStatus',
        type: 'POST',
        data: {
            dispatch_id: dispatchId,
            status: newStatus
        },
        dataType: 'json',
        success: function(response) {
            Swal.close();
            if (response.success) {
                Swal.fire({
                    title: 'Success!',
                    text: response.message,
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false
                });
                $('#statusModal').modal('hide');
                setTimeout(() => location.reload(), 2000);
            } else {
                Swal.fire({
                    title: 'Error!',
                    text: response.message,
                    icon: 'error',
                    showConfirmButton: true
                });
            }
        },
        error: function() {
            Swal.fire({
                title: 'Error!',
                text: 'Failed to update status',
                icon: 'error',
                showConfirmButton: true
            });
        }
    });
}
</script>

<style>
.table-info {
    background-color: #d1ecf1 !important;
}
.btn-update-item {
    transition: all 0.3s ease;
}
.available-stock {
    font-size: 11px;
    display: block;
    margin-top: 2px;
}
.current-location {
    font-size: 11px;
    display: block;
    margin-top: 2px;
}
.new-item-quantity {
    background-color: #f8f9fa;
}
.card-header.bg-warning {
    background-color: #ffc107 !important;
}
</style>

<?php include "include/footer.php"; ?>
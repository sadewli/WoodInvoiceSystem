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
                            <div class="page-header-icon"><i data-feather="edit"></i></div>
                            <span>Edit Goods Receival Note (GRN)</span>
                            <span class="badge badge-primary ml-2">GRN No: <?php echo isset($grndata->grn_number) ? $grndata->grn_number : ''; ?></span>
                        </h1>
                        <div id="dataStatus" class="small text-muted mt-1">
                            <i class="fas fa-database"></i> 
                            <span id="dataStatusText">
                                <?php 
                                if(isset($grnitems) && $grnitems->num_rows() > 0) {
                                    echo $grnitems->num_rows() . ' items found';
                                } else {
                                    echo 'No items found';
                                }
                                ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-body p-2">
                        <form id="grnForm" method="post">
                            <input type="hidden" id="grn_id" name="grn_id" value="<?php echo isset($grndata->idtbl_grn_master) ? $grndata->idtbl_grn_master : ''; ?>">
                            <input type="hidden" id="original_grn_number" name="original_grn_number" value="<?php echo isset($grndata->grn_number) ? $grndata->grn_number : ''; ?>">
                            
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
                                                       value="<?php echo isset($grndata->grn_number) ? $grndata->grn_number : ''; ?>" 
                                                       placeholder="Enter GRN Number" required readonly>
                                            </div>
                                            <small class="form-text text-muted" id="grnNumberHelp">
                                                GRN number cannot be changed during editing
                                            </small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Date: <span class="text-danger"></span></label>
                                            <input type="date" class="form-control form-control-sm" id="grn_date" name="grn_date" 
                                                   value="<?php echo isset($grndata->grn_date) ? $grndata->grn_date : date('Y-m-d'); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Supplier: <span class="text-danger"></span></label>
                                            <div class="input-group input-group-sm">
                                                <select class="form-control form-control-sm" id="supplier_id" name="supplier_id" required>
                                                    <option value="">Select Supplier</option>
                                                    <?php 
                                                    if(isset($suppliers) && $suppliers->num_rows() > 0):
                                                    foreach($suppliers->result() as $supplier): 
                                                        $supplier_type_display = ($supplier->supplier_type == 'inside') ? 'Inside' : 'Outside';
                                                        $display_info = $supplier->supplier_name . ' (' . $supplier_type_display . ')';
                                                        
                                                        if (!empty($supplier->phone) && $supplier->phone != '-') {
                                                            $display_info .= ' - ' . $supplier->phone;
                                                        }
                                                        
                                                        $selected = '';
                                                        if(isset($grndata->supplier_id) && $grndata->supplier_id == $supplier->supplier_id) {
                                                            $selected = 'selected';
                                                        }
                                                    ?>
                                                        <option value="<?php echo $supplier->supplier_id; ?>" data-type="<?php echo $supplier->supplier_type; ?>" <?php echo $selected; ?>>
                                                            <?php echo htmlspecialchars($display_info); ?>
                                                        </option>
                                                    <?php endforeach; endif; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- SELECT WOOD & PIECES -->
                            <div class="form-section mb-4">
                                <h6 class="section-title text-primary mb-3">
                                    <i class="fas fa-tree mr-2"></i>ADD NEW ITEMS
                                </h6>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Wood Type: <span class="text-danger"></span></label>
                                            <select class="form-control form-control-sm" id="wood_type_id" name="wood_type_id">
                                                <option value="">Select Wood Type</option>
                                                <?php 
                                                if(isset($woodtypes) && $woodtypes->num_rows() > 0):
                                                foreach($woodtypes->result() as $wood): ?>
                                                    <option value="<?php echo $wood->idtbl_wood_type; ?>"><?php echo htmlspecialchars($wood->wood_type_name); ?></option>
                                                <?php endforeach; endif; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Piece Type: <span class="text-danger"></span></label>
                                            <select class="form-control form-control-sm" id="piece_type_id" name="piece_type_id">
                                                <option value="">Select Piece Type (Optional)</option>
                                                <?php 
                                                if(isset($piecetypes) && $piecetypes->num_rows() > 0):
                                                foreach($piecetypes->result() as $piece): 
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
                                                <?php endforeach; endif; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Width (in):</label>
                                            <input type="number" class="form-control form-control-sm" id="width" name="width" step="0.01" placeholder="Width" min="0.01">
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Height (in):</label>
                                            <input type="number" class="form-control form-control-sm" id="height" name="height" step="0.01" placeholder="Height" min="0.01">
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Length (in):</label>
                                            <input type="number" class="form-control form-control-sm" id="length" name="length" step="0.01" placeholder="Length" min="0.01">
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Qty:</label>
                                            <input type="number" class="form-control form-control-sm" id="quantity" name="quantity" value="1" min="1">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Amount (Rs.):</label>
                                            <div class="input-group input-group-sm">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Rs.</span>
                                                </div>
                                                <input type="number" class="form-control form-control-sm" id="amount" name="amount" step="0.01" placeholder="Amount" min="0" value="0">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-12 text-right">
                                        <button type="button" class="btn btn-primary btn-sm" onclick="addToGRN()">
                                            <i class="fas fa-plus"></i> ADD NEW ITEM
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
                                <a href="<?php echo base_url(); ?>Grn/Grnlist" class="btn btn-secondary btn-sm mr-2">
                                    <i class="fas fa-arrow-left"></i> BACK TO LIST
                                </a>
                                <?php if(isset($editcheck) && $editcheck == 1): ?>
                                <button type="button" class="btn btn-success btn-sm" onclick="updateGRN()" id="updateBtn">
                                    <i class="fas fa-save"></i> UPDATE GRN
                                </button>
                                <?php else: ?>
                                <button type="button" class="btn btn-success btn-sm" onclick="updateGRN()" id="updateBtn" disabled>
                                    <i class="fas fa-ban"></i> NO EDIT PERMISSION
                                </button>
                                <?php endif; ?>
                            </div>
                            
                            <!-- EXISTING GRN ITEMS -->
                            <div class="form-section mb-4">
                                <h6 class="section-title text-primary mb-3">
                                    <i class="fas fa-list mr-2"></i>EXISTING GRN ITEMS 
                                    <span class="badge badge-info" id="itemsCount">0 items</span>
                                    <small class="text-muted ml-2">(Click item to edit/delete)</small>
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
                                                <th class="small font-weight-bold">Amount (Rs.)</th>
                                                <th class="small font-weight-bold text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="grnItemsBody">
                                            <?php 
                                            if(isset($grnitems) && $grnitems->num_rows() > 0):
                                                $item_counter = 1;
                                                $total_cft = 0;
                                                $total_amount = 0;
                                                foreach($grnitems->result() as $item):
                                                    $total_cft += $item->total_cft;
                                                    $total_amount += $item->amount;
                                            ?>
                                            <tr id="existingItem_<?php echo $item->idtbl_grn_items; ?>">
                                                <td><?php echo $item_counter++; ?></td>
                                                <td><?php echo htmlspecialchars($item->wood_type_name); ?></td>
                                                <td><?php echo htmlspecialchars($item->piece_size); ?></td>
                                                <td class="text-right"><?php echo number_format($item->width, 2); ?></td>
                                                <td class="text-right"><?php echo number_format($item->height, 2); ?></td>
                                                <td class="text-right"><?php echo number_format($item->length, 2); ?></td>
                                                <td class="text-center"><?php echo $item->quantity; ?></td>
                                                <td class="text-right"><?php echo number_format($item->cft_per_unit, 4); ?></td>
                                                <td class="text-right"><?php echo number_format($item->total_cft, 4); ?></td>
                                                <td class="text-right"><?php echo number_format($item->amount, 2); ?></td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-sm btn-warning" onclick="editExistingItem(<?php echo $item->idtbl_grn_items; ?>)" title="Edit Item">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-danger" onclick="deleteExistingItem(<?php echo $item->idtbl_grn_items; ?>)" title="Delete Item">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                            <?php else: ?>
                                            <tr>
                                                <td colspan="11" class="text-center text-muted">No items found for this GRN</td>
                                            </tr>
                                            <?php endif; ?>
                                        </tbody>
                                        <tfoot class="thead-light">
                                            <tr>
                                                <th colspan="8" class="text-right font-weight-bold">TOTALS:</th>
                                                <th class="text-right font-weight-bold"><?php echo number_format($total_cft, 4); ?> CFT</th>
                                                <th class="text-right font-weight-bold">Rs. <?php echo number_format($total_amount, 2); ?></th>
                                                <th></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                
                                <!-- NEW ITEMS SECTION (Added via form) -->
                                <div class="mt-4">
                                    <h6 class="section-title text-success mb-3">
                                        <i class="fas fa-plus-circle mr-2"></i>NEW ITEMS TO ADD
                                    </h6>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm" id="newItemsTable">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th class="small">No</th>
                                                    <th class="small">Wood Type</th>
                                                    <th class="small">Piece Size</th>
                                                    <th class="small">Width</th>
                                                    <th class="small">Height</th>
                                                    <th class="small">Length</th>
                                                    <th class="small">Qty</th>
                                                    <th class="small">CFT/Unit</th>
                                                    <th class="small">Total CFT</th>
                                                    <th class="small">Amount (Rs.)</th>
                                                    <th class="small text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="newItemsBody">
                                                <!-- New items will be added here -->
                                            </tbody>
                                        </table>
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

.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

.table th {
    background-color: #e9ecef;
    color: #495057;
    font-weight: 600;
}

#newItemsTable th {
    background-color: #d4edda;
}

.existing-item {
    background-color: #fff3cd;
}

.new-item {
    background-color: #d4edda;
}
</style>

<script>
let newItems = [];
let itemCounter = 1;

$(document).ready(function() {
    // Update totals from existing items
    updateTotals();
    
    // Auto-calculate CFT for new items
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

// Calculate CFT for display
function calculateCFT() {
    const width = parseFloat($('#width').val()) || 0;
    const height = parseFloat($('#height').val()) || 0;
    const length = parseFloat($('#length').val()) || 0;
    const quantity = parseInt($('#quantity').val()) || 1;
    
    if (width > 0 && height > 0 && length > 0) {
        const cftPerUnit = (width * height * length) / 1728;
        const totalCFT = cftPerUnit * quantity;
        
        $('#calculationDisplay').text(
            `CFT: (${width}″ × ${height}″ × ${length}″) ÷ 1728 = ${cftPerUnit.toFixed(4)} ft³ × ${quantity} pcs = ${totalCFT.toFixed(4)} ft³`
        );
        
        return { cftPerUnit, totalCFT };
    }
    
    $('#calculationDisplay').text('Enter dimensions to see CFT calculation');
    return { cftPerUnit: 0, totalCFT: 0 };
}

// Add new item to GRN
function addToGRN() {
    const woodTypeId = $('#wood_type_id').val();
    const woodTypeName = $('#wood_type_id option:selected').text();
    const pieceTypeId = $('#piece_type_id').val();
    const width = parseFloat($('#width').val()) || 0;
    const height = parseFloat($('#height').val()) || 0;
    const length = parseFloat($('#length').val()) || 0;
    const quantity = parseInt($('#quantity').val()) || 1;
    const amount = parseFloat($('#amount').val()) || 0;
    
    // Validation
    if (!woodTypeId) {
        showToast('Warning', 'Please select wood type', 'warning');
        return;
    }
    
    if (width <= 0 || height <= 0 || length <= 0) {
        showToast('Warning', 'Please enter valid dimensions', 'warning');
        return;
    }
    
    if (amount <= 0) {
        showToast('Warning', 'Please enter valid amount', 'warning');
        return;
    }
    
    // Calculate CFT
    const calc = calculateCFT();
    const pieceSize = `${width}"×${height}"×${length}"`;
    
    const item = {
        id: itemCounter++,
        wood_type_id: woodTypeId,
        wood_type_name: woodTypeName,
        piece_type_id: pieceTypeId || null,
        piece_size: pieceSize,
        width: width,
        height: height,
        length: length,
        quantity: quantity,
        cft_per_unit: parseFloat(calc.cftPerUnit.toFixed(4)),
        total_cft: parseFloat(calc.totalCFT.toFixed(4)),
        amount: parseFloat(amount.toFixed(2))
    };
    
    newItems.push(item);
    renderNewItems();
    clearForm();
    
    showToast('Success', 'Item added to new items list', 'success');
}

// Clear form
function clearForm() {
    $('#wood_type_id').val('');
    $('#piece_type_id').val('');
    $('#width').val('');
    $('#height').val('');
    $('#length').val('');
    $('#quantity').val('1');
    $('#amount').val('0');
    $('#calculationDisplay').text('Enter dimensions to see CFT calculation');
}

// Render new items table
function renderNewItems() {
    const tbody = $('#newItemsBody');
    tbody.empty();
    
    if (newItems.length === 0) {
        tbody.html('<tr><td colspan="11" class="text-center text-muted">No new items added yet</td></tr>');
        return;
    }
    
    newItems.forEach((item, index) => {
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
                <td class="text-right">${item.amount.toFixed(2)}</td>
                <td class="text-center">
                    <button class="btn btn-sm btn-danger" onclick="removeNewItem(${index})">
                        <i class="fas fa-times"></i>
                    </button>
                </td>
            </tr>
        `;
        tbody.append(row);
    });
    
    // Update items count
    const totalItems = parseInt($('#grnItemsTable tbody tr').length - 1) + newItems.length;
    $('#itemsCount').text(totalItems + ' items');
}

// Remove new item
function removeNewItem(index) {
    newItems.splice(index, 1);
    renderNewItems();
    showToast('Removed', 'Item removed from new items', 'info');
}

// Update totals
function updateTotals() {
    // Calculate totals from existing items
    let totalCft = 0;
    let totalAmount = 0;
    
    // Add totals from existing items (PHP generated)
    <?php if(isset($total_cft) && isset($total_amount)): ?>
    totalCft = <?php echo $total_cft; ?>;
    totalAmount = <?php echo $total_amount; ?>;
    <?php endif; ?>
    
    // Add totals from new items
    newItems.forEach(item => {
        totalCft += item.total_cft;
        totalAmount += item.amount;
    });
    
    $('#total_cft').val(totalCft.toFixed(4));
    $('#total_amount').val(totalAmount.toFixed(2));
    
    return { totalCft, totalAmount };
}

// Edit existing item
function editExistingItem(itemId) {
    // This would open a modal to edit the existing item
    // For now, we'll just show a message
    showToast('Info', 'Edit feature coming soon. Currently you can only add new items or delete existing ones.', 'info');
}

// Delete existing item
function deleteExistingItem(itemId) {
    Swal.fire({
        title: 'Delete Item?',
        text: 'Are you sure you want to delete this item?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Send AJAX request to delete item
            $.ajax({
                url: '<?php echo base_url(); ?>Grn/DeleteGRNItem',
                type: 'POST',
                data: { 
                    item_id: itemId,
                    grn_id: $('#grn_id').val()
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Remove row from table
                        $(`#existingItem_${itemId}`).remove();
                        updateTotals();
                        showToast('Success', response.message, 'success');
                    } else {
                        showToast('Error', response.message, 'error');
                    }
                },
                error: function() {
                    showToast('Error', 'Failed to delete item', 'error');
                }
            });
        }
    });
}

// Update GRN
function updateGRN() {
    const grnId = $('#grn_id').val();
    const grnNumber = $('#grn_number').val();
    const grnDate = $('#grn_date').val();
    const supplierId = $('#supplier_id').val();
    
    // Validation
    if (!grnId || !grnNumber || !grnDate || !supplierId) {
        showToast('Error', 'Please fill all required fields', 'error');
        return;
    }
    
    // Check if there are any changes
    const totals = updateTotals();
    if (totals.totalCft <= 0) {
        showToast('Warning', 'GRN must have at least one item', 'warning');
        return;
    }
    
    // Prepare form data
    const formData = new FormData();
    formData.append('grn_id', grnId);
    formData.append('grn_number', grnNumber);
    formData.append('grn_date', grnDate);
    formData.append('supplier_id', supplierId);
    formData.append('total_cft', totals.totalCft.toFixed(4));
    formData.append('total_amount', totals.totalAmount.toFixed(2));
    
    // Add new items
    newItems.forEach((item, index) => {
        formData.append('new_items[' + index + '][wood_type_id]', item.wood_type_id);
        formData.append('new_items[' + index + '][piece_type_id]', item.piece_type_id || '');
        formData.append('new_items[' + index + '][width]', item.width);
        formData.append('new_items[' + index + '][height]', item.height);
        formData.append('new_items[' + index + '][length]', item.length);
        formData.append('new_items[' + index + '][quantity]', item.quantity);
        formData.append('new_items[' + index + '][amount]', item.amount);
    });
    
    // Show loading
    Swal.fire({
        title: 'Updating GRN...',
        text: 'Please wait',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Send AJAX request
    $.ajax({
        url: '<?php echo base_url(); ?>Grn/UpdateGRN',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
            Swal.close();
            
            if (response.success) {
                Swal.fire({
                    title: 'Success!',
                    html: `
                        <div class="text-left">
                            <p><strong>GRN updated successfully!</strong></p>
                            <p><strong>GRN Number:</strong> ${response.grn_number}</p>
                            <p><strong>Items Added:</strong> ${response.new_items_count || 0}</p>
                        </div>
                    `,
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(() => {
                    // Reload page to show updated items
                    window.location.reload();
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
            Swal.close();
            Swal.fire({
                title: 'Error!',
                text: 'Failed to update GRN: ' + error,
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    });
}

// Toast notification
function showToast(title, message, icon = 'info') {
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
        }
    });
    
    Toast.fire({
        icon: icon,
        title: title,
        text: message
    });
}

// Keyboard shortcut for adding items
$(document).keydown(function(e) {
    if (e.ctrlKey && e.key === 'Enter') {
        e.preventDefault();
        addToGRN();
    }
});
</script>

<?php include "include/footer.php"; ?>
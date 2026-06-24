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
                            <span>Edit Pallet - <?php echo $pallettdata->pallet_id; ?></span>
                        </h1>
                        <div class="page-header-actions">
                            <span class="small text-muted">
                                <i class="fas fa-info-circle"></i> 
                                Last updated: <?php echo date('Y-m-d H:i', strtotime($pallettdata->updatedatetime ?: $pallettdata->insertdatetime)); ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-body p-2">
                        <form id="editPalletForm" method="post">
                            <input type="hidden" id="pallet_master_id" name="pallet_master_id" value="<?php echo $pallettdata->idtbl_pallet_master; ?>">
                            
                            <!-- PALLET CONFIGURATION -->
                            <div class="form-section mb-4">
                                <h6 class="section-title text-primary mb-3">
                                    <i class="fas fa-cog mr-2"></i>PALLET CONFIGURATION
                                </h6>
                                
                                <!-- Row 1: Pallet Date, Pallet ID -->
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Pallet Date: <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control form-control-sm" id="pallet_date" name="pallet_date" 
                                                value="<?php echo $pallettdata->pallet_date; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Pallet ID:</label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" class="form-control form-control-sm" id="pallet_id" name="pallet_id" 
                                                    value="<?php echo $pallettdata->pallet_id; ?>" required readonly>
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-outline-info btn-sm" onclick="checkPalletID()" title="Check Pallet ID Status">
                                                        <i class="fas fa-search"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <small class="form-text text-muted">Pallet ID cannot be changed</small>
                                            <div id="palletIdStatus" class="small mt-1"></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Row 2: Pallet Type, Length, Width -->
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Pallet Type: <span class="text-danger">*</span></label>
                                            <select class="form-control form-control-sm" id="pallet_type_id" name="pallet_type_id" required>
                                                <option value="">Select Pallet Type</option>
                                                <?php foreach($pallettypes->result() as $pallettype): ?>
                                                    <option value="<?php echo $pallettype->idtbl_pallet_types; ?>" 
                                                        data-length="<?php echo $pallettype->length; ?>" 
                                                        data-width="<?php echo $pallettype->width; ?>"
                                                        <?php if($pallettdata->pallet_type_id == $pallettype->idtbl_pallet_types) echo 'selected'; ?>>
                                                        <?php echo $pallettype->pallet_name; ?> (<?php echo $pallettype->length; ?>×<?php echo $pallettype->width; ?>)
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Pallet Length (in):</label>
                                            <input type="number" class="form-control form-control-sm" id="pallet_length" name="pallet_length" 
                                                value="<?php echo $pallettdata->pallet_length; ?>" step="0.01" min="0" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Pallet Width (in):</label>
                                            <input type="number" class="form-control form-control-sm" id="pallet_width" name="pallet_width" 
                                                value="<?php echo $pallettdata->pallet_width; ?>" step="0.01" min="0" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ADD PIECE TO PALLET -->
                            <div class="form-section mb-4">
                                <h6 class="section-title text-primary mb-3">
                                    <i class="fas fa-plus-circle mr-2"></i>ADD PIECE TO PALLET
                                </h6>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Piece Type: <span class="text-danger">*</span></label>
                                            <select class="form-control form-control-sm" id="piece_type_id" name="piece_type_id">
                                                <option value="">Select Piece Type</option>
                                                <?php foreach($piecetypes->result() as $piece): ?>
                                                    <option value="<?php echo $piece->idtbl_pieces_type; ?>" 
                                                        data-width="<?php echo $piece->width; ?>" 
                                                        data-height="<?php echo $piece->height; ?>" 
                                                        data-length="<?php echo $piece->length; ?>">
                                                        <?php echo $piece->piece_type_name; ?> (<?php echo $piece->width; ?>×<?php echo $piece->height; ?>×<?php echo $piece->length; ?>)
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Quantity: <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control form-control-sm" id="quantity" name="quantity" value="1" min="1">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">CFT/Unit:</label>
                                            <input type="text" class="form-control form-control-sm" id="cft_per_unit" name="cft_per_unit" readonly value="0.0000">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold text-white">.</label>
                                            <button type="button" class="btn btn-success btn-sm btn-block" onclick="addToPallet()">
                                                <i class="fas fa-plus"></i> ADD PIECE
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="alert alert-light p-2 mb-0">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <small>
                                                        <strong>Dimensions:</strong> 
                                                        <span id="dimensionsDisplay">Select piece type</span>
                                                    </small>
                                                </div>
                                                <div class="col-md-3">
                                                    <small>
                                                        <strong>CFT/Unit:</strong> 
                                                        <span id="cftDisplay">0.0000</span>
                                                    </small>
                                                </div>
                                                <div class="col-md-3">
                                                    <small>
                                                        <strong>Total CFT:</strong> 
                                                        <span id="totalCftDisplay">0.00 CFT</span>
                                                    </small>
                                                </div>
                                                <div class="col-md-3">
                                                    <small>
                                                        <strong>Total Length:</strong> 
                                                        <span id="totalLengthDisplay">0.00 ft</span>
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- EXISTING PALLET ITEMS -->
                            <div class="form-section mb-4">
                                <h6 class="section-title text-primary mb-3">
                                    <i class="fas fa-list mr-2"></i>EXISTING PALLET ITEMS
                                    <span class="badge badge-primary ml-2"><?php echo $palletitems->num_rows(); ?> items</span>
                                </h6>
                                
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <button type="button" class="btn btn-warning btn-sm mr-2" onclick="clearAllNewPieces()">
                                            <i class="fas fa-broom"></i> CLEAR NEW ITEMS
                                        </button>
                                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="clearAllData()">
                                            <i class="fas fa-trash-alt"></i> CLEAR ALL DATA
                                        </button>
                                    </div>
                                    <div class="text-right">
                                        <strong>
                                            Pieces: <span id="totalPiecesCount">0</span> | 
                                            CFT: <span id="totalCftCount">0.00</span> | 
                                            Length: <span id="totalLengthCount">0.00 ft</span>
                                        </strong>
                                    </div>
                                </div>
                                
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-sm" id="palletItemsTable">
                                        <thead class="thead-light">
                                            <tr>
                                                <th class="small font-weight-bold">#</th>
                                                <th class="small font-weight-bold">Piece Type</th>
                                                <th class="small font-weight-bold">Dimensions</th>
                                                <th class="small font-weight-bold">CFT/Unit</th>
                                                <th class="small font-weight-bold">Qty</th>
                                                <th class="small font-weight-bold">Total CFT</th>
                                                <th class="small font-weight-bold">Total Length (ft)</th>
                                                <th class="small font-weight-bold text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="palletItemsBody">
                                            <?php 
                                            $counter = 1;
                                            $totalCFT = 0;
                                            $totalPieces = 0;
                                            $totalLengthFeet = 0;
                                            
                                            foreach($palletitems->result() as $item): 
                                                $itemCFT = $item->total_cft ?? 0;
                                                $itemQty = $item->quantity ?? 0;
                                                $itemLengthFeet = $item->total_length_feet ?? 0;
                                                
                                                $totalCFT += $itemCFT;
                                                $totalPieces += $itemQty;
                                                $totalLengthFeet += $itemLengthFeet;
                                                
                                                $piece_size = $item->piece_size;
                                                if (empty($piece_size)) {
                                                    $piece_size = $item->width . '″×' . $item->height . '″×' . $item->length . '″';
                                                }
                                            ?>
                                            <tr data-item-id="<?php echo $item->idtbl_pallet_items; ?>">
                                                <td class="small text-center"><?php echo $counter++; ?></td>
                                                <td class="small"><?php echo $item->piece_type_name ?: 'Custom Piece'; ?></td>
                                                <td class="small font-weight-bold text-primary"><?php echo $piece_size; ?></td>
                                                <td class="small text-right"><?php echo number_format($item->cft_per_unit ?? 0, 4); ?></td>
                                                <td class="small text-center"><?php echo $itemQty; ?></td>
                                                <td class="small text-right font-weight-bold text-success"><?php echo number_format($itemCFT, 4); ?></td>
                                                <td class="small text-right"><?php echo number_format($itemLengthFeet, 4); ?> ft</td>
                                                <td class="text-center">
                                                    <div class="btn-group btn-group-sm">
                                                        <button type="button" class="btn btn-warning btn-sm" onclick="editExistingPiece(<?php echo $item->idtbl_pallet_items; ?>)" title="Edit Piece">
                                                            <i class="fas fa-edit fa-xs"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-danger btn-sm" onclick="removeExistingPiece(<?php echo $item->idtbl_pallet_items; ?>)" title="Remove Piece">
                                                            <i class="fas fa-trash-alt fa-xs"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                        <tfoot class="thead-light">
                                            <tr>
                                                <th colspan="4" class="text-right font-weight-bold">TOTAL:</th>
                                                <th class="text-center font-weight-bold"><?php echo $totalPieces; ?></th>
                                                <th class="text-right font-weight-bold"><?php echo number_format($totalCFT, 4); ?></th>
                                                <th class="text-right font-weight-bold"><?php echo number_format($totalLengthFeet, 4); ?> ft</th>
                                                <th></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>

                            <!-- Hidden fields -->
                            <input type="hidden" id="total_cft" name="total_cft" value="<?php echo $pallettdata->total_cft; ?>">

                            <!-- ACTION BUTTONS -->
                            <div class="form-section text-right">
                                <a href="<?php echo base_url(); ?>Pallet/Viewpallet/<?php echo $pallettdata->idtbl_pallet_master; ?>" class="btn btn-info btn-sm mr-2">
                                    <i class="fas fa-eye"></i> VIEW PALLET
                                </a>
                                <a href="<?php echo base_url(); ?>Pallet/Builtpallets" class="btn btn-secondary btn-sm mr-2">
                                    <i class="fas fa-arrow-left"></i> BACK TO LIST
                                </a>
                                <button type="button" class="btn btn-danger btn-sm mr-2" onclick="cancelEdit()">
                                    <i class="fas fa-times"></i> CANCEL
                                </button>
                                <button type="button" class="btn btn-success btn-sm" onclick="validateAndUpdatePallet()" id="updatePalletBtn">
                                    <i class="fas fa-save"></i> UPDATE PALLET
                                </button>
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

<!-- SweetAlert2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let palletItems = [];
let itemCounter = 1;
let existingItems = <?php echo json_encode($palletitems->result_array()); ?>;
let isPalletIDValid = true;

$(document).ready(function() {
    initializeExistingItems();
    updatePalletDimensions();
    
    $('#piece_type_id').on('change', function() {
        updateDimensionsFromPieceType();
        calculatePieceCFT();
    });
    
    $('#pallet_type_id').on('change', function() {
        updatePalletDimensions();
    });
    
    $('#quantity').on('input', function() {
        calculateTotalCFT();
    });
    
    checkPalletID();
    updateTotalsDisplay();
});

function checkPalletID() {
    const palletId = $('#pallet_id').val().trim();
    
    $.ajax({
        url: '<?php echo base_url(); ?>Pallet/CheckPalletIDExists',
        type: 'POST',
        data: { pallet_id: palletId },
        dataType: 'json',
        success: function(response) {
            if (response.exists) {
                $('#palletIdStatus').html(`
                    <span class="text-success">
                        <i class="fas fa-check-circle"></i> 
                        Pallet ID exists
                    </span>
                `);
                isPalletIDValid = true;
            } else {
                $('#palletIdStatus').html(`
                    <span class="text-warning">
                        <i class="fas fa-exclamation-triangle"></i> 
                        Pallet ID not found
                    </span>
                `);
                isPalletIDValid = false;
            }
        },
        error: function() {
            $('#palletIdStatus').html(`
                <span class="text-warning">
                    <i class="fas fa-exclamation-circle"></i> 
                    Unable to verify
                </span>
            `);
            isPalletIDValid = true;
        }
    });
}

function initializeExistingItems() {
    palletItems = [];
    existingItems.forEach(function(item, index) {
        let pieceSize = item.piece_size;
        if (!pieceSize || pieceSize === '') {
            pieceSize = item.width + '″×' + item.height + '″×' + item.length + '″';
        }
        
        palletItems.push({
            id: itemCounter++,
            piece_type_id: item.piece_type_id,
            piece_type_name: item.piece_type_name,
            piece_size: pieceSize,
            width: parseFloat(item.width),
            height: parseFloat(item.height),
            length: parseFloat(item.length),
            quantity: parseInt(item.quantity),
            cft_per_unit: parseFloat(item.cft_per_unit),
            total_cft: parseFloat(item.total_cft),
            total_length_inches: parseFloat(item.total_length_inches),
            total_length_feet: parseFloat(item.total_length_feet),
            existing_item_id: item.idtbl_pallet_items
        });
    });
    updatePalletItemsTable();
}

function updatePalletDimensions() {
    const selectedOption = $('#pallet_type_id option:selected');
    const length = selectedOption.data('length') || 0;
    const width = selectedOption.data('width') || 0;
    
    $('#pallet_length').val(length);
    $('#pallet_width').val(width);
}

function updateDimensionsFromPieceType() {
    const selectedOption = $('#piece_type_id option:selected');
    const width = selectedOption.data('width') || '';
    const height = selectedOption.data('height') || '';
    const length = selectedOption.data('length') || '';
    
    $('#dimensionsDisplay').text(`${width}"×${height}"×${length}"`);
}

function calculatePieceCFT() {
    const selectedOption = $('#piece_type_id option:selected');
    const width = parseFloat(selectedOption.data('width')) || 0;
    const height = parseFloat(selectedOption.data('height')) || 0;
    const length = parseFloat(selectedOption.data('length')) || 0;
    const quantity = parseInt($('#quantity').val()) || 1;
    
    if (width > 0 && height > 0 && length > 0) {
        const cftPerUnit = (width * height * length) / 1728;
        const totalCFT = cftPerUnit * quantity;
        const totalLengthInches = length * quantity;
        const totalLengthFeet = totalLengthInches / 12;
        
        $('#cft_per_unit').val(cftPerUnit.toFixed(4));
        $('#cftDisplay').text(cftPerUnit.toFixed(4));
        $('#totalCftDisplay').text(totalCFT.toFixed(4) + ' CFT');
        $('#totalLengthDisplay').text(totalLengthFeet.toFixed(4) + ' ft');
        
        return {
            cftPerUnit: cftPerUnit,
            totalCFT: totalCFT,
            totalLengthInches: totalLengthInches,
            totalLengthFeet: totalLengthFeet
        };
    } else {
        $('#cft_per_unit').val('0.0000');
        $('#cftDisplay').text('0.0000');
        $('#totalCftDisplay').text('0.00 CFT');
        $('#totalLengthDisplay').text('0.00 ft');
        return {
            cftPerUnit: 0,
            totalCFT: 0,
            totalLengthInches: 0,
            totalLengthFeet: 0
        };
    }
}

function calculateTotalCFT() {
    return calculatePieceCFT();
}

function addToPallet() {
    const pieceTypeId = $('#piece_type_id').val();
    const pieceTypeName = $('#piece_type_id option:selected').text();
    const quantity = parseInt($('#quantity').val()) || 1;
    
    if (!$('#piece_type_id').val()) {
        Swal.fire({
            title: 'Select Piece Type',
            text: 'Please select piece type',
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    const calculation = calculatePieceCFT();
    
    if (calculation.cftPerUnit <= 0) {
        Swal.fire({
            title: 'Invalid Dimensions',
            text: 'Please select valid piece dimensions',
            icon: 'error',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    const selectedOption = $('#piece_type_id option:selected');
    const width = parseFloat(selectedOption.data('width')) || 0;
    const height = parseFloat(selectedOption.data('height')) || 0;
    const length = parseFloat(selectedOption.data('length')) || 0;
    const pieceSize = `${width}"×${height}"×${length}"`;
    
    const item = {
        id: itemCounter++,
        piece_type_id: pieceTypeId,
        piece_type_name: pieceTypeName,
        piece_size: pieceSize,
        width: width,
        height: height,
        length: length,
        quantity: quantity,
        cft_per_unit: parseFloat(calculation.cftPerUnit.toFixed(4)),
        total_cft: parseFloat(calculation.totalCFT.toFixed(4)),
        total_length_inches: parseFloat(calculation.totalLengthInches.toFixed(4)),
        total_length_feet: parseFloat(calculation.totalLengthFeet.toFixed(4))
    };
    
    palletItems.push(item);
    updatePalletItemsTable();
    clearPieceForm();
    
    Swal.fire({
        title: 'Piece Added!',
        text: 'Piece added to pallet successfully',
        icon: 'success',
        timer: 1500,
        showConfirmButton: false
    });
}

function updatePalletItemsTable() {
    const tbody = $('#palletItemsBody');
    tbody.empty();
    
    let totalCFT = 0;
    let totalPieces = 0;
    let totalLengthFeet = 0;
    
    if (palletItems.length === 0) {
        tbody.append(`
            <tr>
                <td colspan="8" class="text-center text-muted py-3">
                    <i class="fas fa-info-circle mr-2"></i>No pieces in pallet
                </td>
            </tr>
        `);
    } else {
        palletItems.forEach((item, index) => {
            const isExisting = item.hasOwnProperty('existing_item_id');
            
            totalCFT += item.total_cft;
            totalPieces += item.quantity;
            totalLengthFeet += item.total_length_feet;
            
            const row = `
                <tr>
                    <td class="small text-center">${index + 1}</td>
                    <td class="small font-weight-bold">${item.piece_type_name}</td>
                    <td class="small">${item.piece_size}</td>
                    <td class="small text-right">${item.cft_per_unit.toFixed(4)}</td>
                    <td class="small text-center">${item.quantity}</td>
                    <td class="small text-right font-weight-bold text-success">
                        ${item.total_cft.toFixed(4)}
                    </td>
                    <td class="small text-right">${item.total_length_feet.toFixed(4)} ft</td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-warning btn-sm" onclick="editPiece(${index})" title="Edit Piece">
                                <i class="fas fa-edit fa-xs"></i>
                            </button>
                            <button type="button" class="btn btn-danger btn-sm" onclick="removePiece(${index})" title="Remove Piece">
                                <i class="fas fa-trash-alt fa-xs"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
            tbody.append(row);
        });
    }
    
    $('#totalPiecesCount').text(totalPieces);
    $('#totalCftCount').text(totalCFT.toFixed(4));
    $('#totalLengthCount').text(totalLengthFeet.toFixed(4) + ' ft');
    $('#total_cft').val(totalCFT.toFixed(4));
}

function editPiece(index) {
    const item = palletItems[index];
    
    if (item.hasOwnProperty('existing_item_id')) {
        Swal.fire({
            title: 'Cannot Edit Existing Item',
            text: 'Existing items cannot be edited directly. Please remove and re-add if needed.',
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    $('#piece_type_id').val(item.piece_type_id);
    $('#quantity').val(item.quantity);
    
    updateDimensionsFromPieceType();
    calculatePieceCFT();
    
    palletItems.splice(index, 1);
    updatePalletItemsTable();
    
    Swal.fire({
        title: 'Piece Ready for Editing!',
        text: 'Piece has been moved to the form for editing',
        icon: 'info',
        timer: 1500,
        showConfirmButton: false
    });
}

function removePiece(index) {
    const item = palletItems[index];
    const isExisting = item.hasOwnProperty('existing_item_id');
    
    Swal.fire({
        title: 'Remove Piece?',
        html: `
            <div class="text-left">
                <p><strong>Piece Type:</strong> ${item.piece_type_name}</p>
                <p><strong>Quantity:</strong> ${item.quantity}</p>
                <p><strong>Total CFT:</strong> ${item.total_cft.toFixed(4)} CFT</p>
                ${isExisting ? 
                    '<div class="alert alert-danger mt-2"><i class="fas fa-exclamation-triangle"></i> This is an existing item. Removal will be permanent!</div>' : 
                    ''
                }
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: isExisting ? 'Yes, remove permanently!' : 'Yes, remove it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            if (isExisting) {
                removeExistingPiece(item.existing_item_id);
            } else {
                palletItems.splice(index, 1);
                updatePalletItemsTable();
                
                Swal.fire({
                    title: 'Piece Removed!',
                    text: 'Piece has been removed from pallet',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                });
            }
        }
    });
}

function removeExistingPiece(itemId) {
    $.ajax({
        url: '<?php echo base_url(); ?>Pallet/Deletepalletitemfull',
        type: 'POST',
        data: { pallet_item_id: itemId },
        dataType: 'json',
        beforeSend: function() {
            Swal.fire({
                title: 'Removing...',
                text: 'Please wait while we remove the item',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
        },
        success: function(response) {
            if (response.success) {
                palletItems = palletItems.filter(item => !item.hasOwnProperty('existing_item_id') || item.existing_item_id !== itemId);
                updatePalletItemsTable();
                
                Swal.fire({
                    title: 'Item Removed!',
                    text: response.message,
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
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
            Swal.fire({
                title: 'Server Error!',
                text: 'Failed to remove item. Please try again.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    });
}

function clearPieceForm() {
    $('#piece_type_id').val('');
    $('#quantity').val(1);
    $('#cft_per_unit').val('0.0000');
    $('#dimensionsDisplay').text('Select piece type');
    $('#cftDisplay').text('0.0000');
    $('#totalCftDisplay').text('0.00 CFT');
    $('#totalLengthDisplay').text('0.00 ft');
}

function clearAllNewPieces() {
    if (palletItems.length === 0) {
        Swal.fire({
            title: 'No Items',
            text: 'There are no new pieces to clear',
            icon: 'info',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    Swal.fire({
        title: 'Clear All New Items?',
        text: 'This will remove all newly added pieces',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, clear all!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            palletItems = palletItems.filter(item => item.hasOwnProperty('existing_item_id'));
            updatePalletItemsTable();
            clearPieceForm();
            
            Swal.fire({
                title: 'Cleared!',
                text: 'All new items have been removed',
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
            });
        }
    });
}

function clearAllData() {
    Swal.fire({
        title: 'Clear All Data?',
        text: 'This will remove all pieces from pallet',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, clear all!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            palletItems = [];
            updatePalletItemsTable();
            clearPieceForm();
            
            Swal.fire({
                title: 'Cleared!',
                text: 'All data has been removed',
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
            });
        }
    });
}

function validateAndUpdatePallet() {
    if (!isPalletIDValid) {
        Swal.fire({
            title: 'Invalid Pallet ID',
            text: 'Please fix the Pallet ID issue before updating',
            icon: 'error',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    if (palletItems.length === 0) {
        Swal.fire({
            title: 'No Pieces',
            text: 'Please add at least one piece to the pallet',
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    Swal.fire({
        title: 'Update Pallet?',
        text: 'Are you sure you want to update this pallet?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, update it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            updatePallet();
        }
    });
}

function updatePallet() {
    const formData = new FormData(document.getElementById('editPalletForm'));
    
    // Add pallet items to form data
    const newItems = palletItems.filter(item => !item.hasOwnProperty('existing_item_id'));
    formData.append('pallet_items', JSON.stringify(newItems));
    
    $.ajax({
        url: '<?php echo base_url(); ?>Pallet/Validateandeditpalletfull',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        beforeSend: function() {
            $('#updatePalletBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> UPDATING...');
        },
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    title: 'Success!',
                    text: response.message,
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '<?php echo base_url(); ?>Pallet/Viewpallet/' + $('input[name="pallet_master_id"]').val();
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
            $('#updatePalletBtn').prop('disabled', false).html('<i class="fas fa-save"></i> UPDATE PALLET');
        },
        error: function(xhr, status, error) {
            Swal.fire({
                title: 'Server Error!',
                text: 'Failed to update pallet. Please try again.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
            $('#updatePalletBtn').prop('disabled', false).html('<i class="fas fa-save"></i> UPDATE PALLET');
        }
    });
}

function cancelEdit() {
    Swal.fire({
        title: 'Cancel Edit?',
        text: 'Are you sure you want to cancel editing? All unsaved changes will be lost.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, cancel!',
        cancelButtonText: 'Continue editing'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '<?php echo base_url(); ?>Pallet/Viewpallet/' + $('input[name="pallet_master_id"]').val();
        }
    });
}

function updateTotalsDisplay() {
    let totalCFT = 0;
    let totalPieces = 0;
    let totalLengthFeet = 0;
    
    palletItems.forEach(item => {
        totalCFT += item.total_cft;
        totalPieces += item.quantity;
        totalLengthFeet += item.total_length_feet;
    });
    
    $('#totalPiecesCount').text(totalPieces);
    $('#totalCftCount').text(totalCFT.toFixed(4));
    $('#totalLengthCount').text(totalLengthFeet.toFixed(4) + ' ft');
}
</script>
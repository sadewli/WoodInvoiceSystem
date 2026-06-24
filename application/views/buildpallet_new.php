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
                            <div class="page-header-icon"><i data-feather="package"></i></div>
                            <span>Build Pallet from Pieces</span>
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
                        <form id="palletForm" method="post">
                            <!-- PALLET CONFIGURATION -->
                            <div class="form-section mb-4">
                                <h6 class="section-title text-primary mb-3">
                                   
                                </h6>
                                
                                <!-- Row 1: Pallet Date, Pallet ID -->
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Pallet Date: <span class="text-danger"></span></label>
                                            <input type="date" class="form-control form-control-sm" id="pallet_date" name="pallet_date" value="<?php echo date('Y-m-d'); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Pallet ID: <span class="text-danger"></span></label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" class="form-control form-control-sm" id="pallet_id" name="pallet_id" required
                                                    placeholder="Enter or generate Pallet ID" onblur="checkPalletIDExists()">
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="generatePalletID()" title="Generate New Pallet ID">
                                                        <i class="fas fa-sync-alt"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-outline-info btn-sm" onclick="checkPalletIDExistsManual()" title="Check Pallet ID">
                                                        <i class="fas fa-search"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div id="palletIdStatus" class="small mt-1"></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Row 2: Pallet Type, Length, Width -->
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Pallet Type: <span class="text-danger"></span></label>
                                            <select class="form-control form-control-sm" id="pallet_type_id" name="pallet_type_id" required>
                                                <option value="">Select Pallet Type</option>
                                                <?php foreach($pallettypes->result() as $pallettype): ?>
                                                    <option value="<?php echo $pallettype->idtbl_pallet_types; ?>" 
                                                        data-length="<?php echo $pallettype->length; ?>" 
                                                        data-width="<?php echo $pallettype->width; ?>">
                                                        <?php echo $pallettype->pallet_name; ?> (<?php echo $pallettype->length; ?>×<?php echo $pallettype->width; ?>)
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Pallet Length (in):</label>
                                            <input type="number" class="form-control form-control-sm" id="pallet_length" name="pallet_length" step="0.01" min="0" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Pallet Width (in):</label>
                                            <input type="number" class="form-control form-control-sm" id="pallet_width" name="pallet_width" step="0.01" min="0" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ADD PIECE TO PALLET (SIMPLIFIED - NO WOOD TYPE) -->
                            <div class="form-section mb-4">
                                <h6 class="section-title text-primary mb-3">
                                    <i class="fas fa-plus-circle mr-2"></i>ADD PIECE TO PALLET
                                </h6>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Piece Type: <span class="text-danger"></span></label>
                                            <select class="form-control form-control-sm" id="piece_type_id" name="piece_type_id">
                                                <option value="">Select Piece Type</option>
                                                <?php foreach($piecetypes->result() as $piece): ?>
                                                    <option value="<?php echo $piece->idtbl_pieces_type; ?>" 
                                                        data-width="<?php echo $piece->width; ?>" 
                                                        data-height="<?php echo $piece->height; ?>" 
                                                        data-length="<?php echo $piece->length; ?>"
                                                        data-cft="<?php echo ($piece->width * $piece->height * $piece->length) / 1728; ?>">
                                                        <?php echo $piece->piece_type_name; ?> (<?php echo $piece->width; ?>×<?php echo $piece->height; ?>×<?php echo $piece->length; ?>)
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">Quantity: <span class="text-danger"></span></label>
                                            <input type="number" class="form-control form-control-sm" id="quantity" name="quantity" value="1" min="1">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold">CFT/Unit:</label>
                                            <input type="text" class="form-control form-control-sm" id="cft_per_unit" name="cft_per_unit" readonly value="0.0000">
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-2">
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold text-white">.</label>
                                            <button type="button" class="btn btn-success btn-sm btn-block" onclick="addToPallet()">
                                                <i class="fas fa-plus"></i> ADD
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
                            </div><!-- ACTION BUTTONS -->
                            <div class="form-section text-right">
                                <button type="button" class="btn btn-danger btn-sm mr-2" onclick="cancelPallet()">
                                    <i class="fas fa-times"></i> CANCEL
                                </button>
                                <button type="button" class="btn btn-info btn-sm mr-2" onclick="viewBuiltPallets()">
                                    <i class="fas fa-list"></i> VIEW PALLETS
                                </button>
                                <button type="button" class="btn btn-success btn-sm" onclick="validateAndSavePallet()" id="savePalletBtn">
                                    <i class="fas fa-hammer"></i> SAVE PALLET
                                </button>
                            </div>

                            <!-- SELECTED PIECES ITEM (BOM) -->
                            <div class="form-section mb-4">
                                <h6 class="section-title text-primary mb-3">
                                    <i class="fas fa-list mr-2"></i>SELECTED PIECES ITEM (BOM)
                                </h6>
                                
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        
                                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="clearAllData()">
                                            <i class="fas fa-trash-alt"></i> CLEAR DATA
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
                                            <!-- Items will be added here dynamically -->
                                        </tbody>
                                        <tfoot class="thead-light">
                                            <tr>
                                                <th colspan="5" class="text-right font-weight-bold">TOTALS:</th>
                                                <th class="text-right font-weight-bold" id="footerTotalCFT">0.0000</th>
                                                <th class="text-right font-weight-bold" id="footerTotalLength">0.0000 ft</th>
                                                <th></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                
                              

                            <!-- Hidden fields for form submission -->
                            <input type="hidden" id="total_cft" name="total_cft" value="0">

                            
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

<script>
let palletItems = [];
let itemCounter = 1;
let isPalletIDValid = false;

// Initialize on page load
$(document).ready(function() {
    generatePalletID();
    loadPalletItemsFromStorage();
    
    // Auto-update dimensions when piece type changes
    $('#piece_type_id').on('change', function() {
        updateDimensionsFromPieceType();
        calculatePieceCFT();
    });
    
    // Auto-update pallet dimensions when pallet type changes
    $('#pallet_type_id').on('change', function() {
        updatePalletDimensions();
    });
    
    // Auto-calculate when quantity changes
    $('#quantity').on('input', function() {
        calculateTotalCFT();
    });
    
    // Check Pallet ID when user types
    $('#pallet_id').on('input', function() {
        if ($(this).val().trim() !== '') {
            isPalletIDValid = false;
            $('#palletIdStatus').html('<span class="text-warning"><i class="fas fa-clock"></i> Checking...</span>');
        }
    });
    
    // Initialize data status
    updateDataStatus();
    
    // Set initial pallet dimensions
    updatePalletDimensions();
    
    // Check if there's a pallet_type_id parameter in URL
    checkUrlParams();
});

// Check URL parameters for pallet_type_id
function checkUrlParams() {
    const urlParams = new URLSearchParams(window.location.search);
    const palletTypeId = urlParams.get('pallet_type_id');
    
    if (palletTypeId) {
        // Find and select the pallet type
        const $option = $('#pallet_type_id option[value="' + palletTypeId + '"]');
        if ($option.length > 0) {
            $('#pallet_type_id').val(palletTypeId).trigger('change');
            
            // Get pallet type name from selected option
            const palletTypeName = $option.text();
            
            // Show notification
            Swal.fire({
                title: 'Pallet Type Selected! ✅',
                html: `
                    <div class="text-left">
                        <p><strong>Pallet Type:</strong> ${palletTypeName}</p>
                        <p><strong>Dimensions:</strong> ${$option.data('length')}" × ${$option.data('width')}"</p>
                        <p>Pallet dimensions have been automatically filled.</p>
                    </div>
                `,
                icon: 'info',
                timer: 3000,
                showConfirmButton: false,
                position: 'top-end',
                toast: true
            });
        }
    }
}

function generatePalletID() {
    $.ajax({
        url: '<?php echo base_url(); ?>Pallet/Generatepalletid',
        type: 'POST',
        dataType: 'json',
        success: function(response) {
            $('#pallet_id').val(response.pallet_id);
            checkPalletIDExists();
        },
        error: function(xhr, status, error) {
            console.error('Pallet ID Generation Error:', error);
            // Fallback if AJAX fails
            const year = new Date().getFullYear();
            const month = String(new Date().getMonth() + 1).padStart(2, '0');
            const random = Math.floor(Math.random() * 999).toString().padStart(3, '0');
            $('#pallet_id').val('PAL-' + year + month + random);
            checkPalletIDExists();
        }
    });
}

function checkPalletIDExists() {
    const palletId = $('#pallet_id').val().trim();
    
    if (!palletId) {
        $('#palletIdStatus').html('<span class="text-danger"><i class="fas fa-exclamation-circle"></i> Pallet ID is required</span>');
        isPalletIDValid = false;
        return;
    }
    
    // Don't check if it's the default generated ID
    if (palletId.startsWith('PAL-')) {
        $.ajax({
            url: '<?php echo base_url(); ?>Pallet/CheckPalletIDExists',
            type: 'POST',
            data: { pallet_id: palletId },
            dataType: 'json',
            success: function(response) {
                if (response.exists) {
                    $('#palletIdStatus').html(`
                        <span class="text-danger">
                            <i class="fas fa-exclamation-triangle"></i> 
                            <strong>Warning:</strong> This Pallet ID already exists!
                        </span>
                        <br>
                        <small class="text-muted">
                            Pallet Type: ${response.pallet_type} | 
                            Created: ${response.created_date}
                        </small>
                    `);
                    
                    // Show confirmation dialog
                    Swal.fire({
                        title: '⚠️ Pallet ID Already Exists!',
                        html: `
                            <div class="text-left">
                                <p><strong>Pallet ID:</strong> ${response.pallet_id}</p>
                                <p><strong>Pallet Type:</strong> ${response.pallet_type}</p>
                                <p><strong>Created Date:</strong> ${response.created_date}</p>
                                <p class="text-danger mt-3">
                                    <i class="fas fa-exclamation-triangle"></i> 
                                    <strong>This Pallet ID is already in use!</strong>
                                </p>
                                <div class="alert alert-warning p-2 mt-2">
                                    <small>
                                        <i class="fas fa-info-circle"></i> 
                                        Are you sure you want to use this ID? This may cause data duplication.
                                    </small>
                                </div>
                            </div>
                        `,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, Use This ID',
                        cancelButtonText: 'No, Generate New',
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // User confirms to use existing ID
                            isPalletIDValid = true;
                            $('#palletIdStatus').html(`
                                <span class="text-warning">
                                    <i class="fas fa-check-circle"></i> 
                                    Using existing ID (User confirmed)
                                </span>
                            `);
                            Swal.fire({
                                title: 'Confirmed',
                                text: 'You have chosen to use the existing Pallet ID.',
                                icon: 'info',
                                timer: 1500,
                                showConfirmButton: false
                            });
                        } else {
                            // User wants new ID
                            generatePalletID();
                            Swal.fire({
                                title: 'Generating New ID',
                                text: 'Generating a new unique Pallet ID...',
                                icon: 'info',
                                timer: 1000,
                                showConfirmButton: false
                            });
                        }
                    });
                } else {
                    // Pallet ID is available
                    $('#palletIdStatus').html('<span class="text-success"><i class="fas fa-check-circle"></i> Pallet ID is available</span>');
                    isPalletIDValid = true;
                }
            },
            error: function(xhr, status, error) {
                console.error('Pallet ID Check Error:', error);
                $('#palletIdStatus').html('<span class="text-warning"><i class="fas fa-exclamation-triangle"></i> Unable to verify Pallet ID</span>');
                isPalletIDValid = true; // Assume valid if check fails
            }
        });
    } else {
        // Custom ID pattern
        $('#palletIdStatus').html('<span class="text-info"><i class="fas fa-clock"></i> Custom Pallet ID</span>');
        isPalletIDValid = true;
    }
}

function checkPalletIDExistsManual() {
    const palletId = $('#pallet_id').val().trim();
    
    if (!palletId) {
        Swal.fire({
            title: 'Empty Pallet ID',
            text: 'Please enter a Pallet ID to check',
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    $.ajax({
        url: '<?php echo base_url(); ?>Pallet/CheckPalletIDExists',
        type: 'POST',
        data: { pallet_id: palletId },
        dataType: 'json',
        beforeSend: function() {
            $('#palletIdStatus').html('<span class="text-warning"><i class="fas fa-spinner fa-spin"></i> Checking...</span>');
        },
        success: function(response) {
            if (response.exists) {
                Swal.fire({
                    title: '⚠️ Pallet ID Already Exists!',
                    html: `
                        <div class="text-left">
                            <p><strong>Pallet ID:</strong> ${response.pallet_id}</p>
                            <p><strong>Status:</strong> Already exists in system</p>
                            <p><strong>Pallet Type:</strong> ${response.pallet_type}</p>
                            <p><strong>Created Date:</strong> ${response.created_date}</p>
                            <div class="alert alert-danger p-2 mt-2">
                                <i class="fas fa-exclamation-triangle"></i> 
                                This Pallet ID is already in use! Please use a different ID.
                            </div>
                        </div>
                    `,
                    icon: 'warning',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#d33'
                });
                $('#palletIdStatus').html('<span class="text-danger"><i class="fas fa-exclamation-triangle"></i> Pallet ID exists</span>');
                isPalletIDValid = false;
            } else {
                Swal.fire({
                    title: '✅ Pallet ID Available!',
                    html: `
                        <div class="text-left">
                            <p><strong>Pallet ID:</strong> ${palletId}</p>
                            <p><strong>Status:</strong> Available for use</p>
                            <div class="alert alert-success p-2 mt-2">
                                <i class="fas fa-check-circle"></i> 
                                This Pallet ID is available and can be used.
                            </div>
                        </div>
                    `,
                    icon: 'success',
                    confirmButtonText: 'Use This ID',
                    confirmButtonColor: '#28a745'
                });
                $('#palletIdStatus').html('<span class="text-success"><i class="fas fa-check-circle"></i> Pallet ID is available</span>');
                isPalletIDValid = true;
            }
        },
        error: function(xhr, status, error) {
            Swal.fire({
                title: 'Error!',
                text: 'Unable to check Pallet ID. Please try again.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
            $('#palletIdStatus').html('<span class="text-danger"><i class="fas fa-exclamation-circle"></i> Check failed</span>');
        }
    });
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

// SIMPLE ADD TO PALLET FUNCTION - NO WOOD TYPE
function addToPallet() {
    const pieceTypeName = $('#piece_type_id option:selected').text();
    const quantity = parseInt($('#quantity').val()) || 1;
    
    // Basic validation only
    if (!$('#piece_type_id').val()) {
        Swal.fire({
            title: 'Select Piece Type',
            text: 'Please select piece type',
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    // Calculate CFT and Length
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
    
    // Get piece dimensions
    const selectedOption = $('#piece_type_id option:selected');
    const width = parseFloat(selectedOption.data('width')) || 0;
    const height = parseFloat(selectedOption.data('height')) || 0;
    const length = parseFloat(selectedOption.data('length')) || 0;
    const pieceSize = `${width}"×${height}"×${length}"`;
    
    // Create item object WITHOUT WOOD TYPE
    const item = {
        id: itemCounter++,
        piece_type_id: $('#piece_type_id').val(),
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
    
    // Add to pallet items
    palletItems.push(item);
    updatePalletItemsTable();
    savePalletItemsToStorage();
    clearPieceForm();
    
    // Show success message
    Swal.fire({
        title: 'Piece Added!',
        html: `
            <div class="text-left">
                <p><strong>Successfully added to pallet:</strong></p>
                <p>Piece Type: ${pieceTypeName}</p>
                <p>Quantity: ${quantity}</p>
                <p>Total CFT: ${calculation.totalCFT.toFixed(4)}</p>
                <p>Total Length: ${calculation.totalLengthFeet.toFixed(4)} ft</p>
            </div>
        `,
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
    let totalLengthInches = 0;
    let totalLengthFeet = 0;
    
    if (palletItems.length === 0) {
        tbody.append(`
            <tr>
                <td colspan="8" class="text-center text-muted py-3">
                    <i class="fas fa-info-circle mr-2"></i>No pieces added to pallet
                </td>
            </tr>
        `);
    } else {
        palletItems.forEach((item, index) => {
            totalCFT += item.total_cft;
            totalPieces += item.quantity;
            totalLengthInches += item.total_length_inches;
            totalLengthFeet += item.total_length_feet;
            
            const row = `
                <tr>
                    <td class="small">${index + 1}</td>
                    <td class="small font-weight-bold">${item.piece_type_name}</td>
                    <td class="small">${item.piece_size}</td>
                    <td class="small text-right">${item.cft_per_unit.toFixed(4)}</td>
                    <td class="small text-center">${item.quantity}</td>
                    <td class="small text-right font-weight-bold">${item.total_cft.toFixed(4)}</td>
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
    
    // Update footer totals and counters
    $('#footerTotalCFT').text(totalCFT.toFixed(4));
    $('#footerTotalLength').text(totalLengthFeet.toFixed(4) + ' ft');
    $('#totalPiecesCount').text(totalPieces);
    $('#totalCftCount').text(totalCFT.toFixed(4));
    $('#totalLengthCount').text(totalLengthFeet.toFixed(4) + ' ft');
    $('#total_cft').val(totalCFT.toFixed(4));
}

function editPiece(index) {
    const item = palletItems[index];
    
    // Fill the form with item data
    $('#piece_type_id').val(item.piece_type_id);
    $('#quantity').val(item.quantity);
    
    // Update dimensions display
    updateDimensionsFromPieceType();
    calculatePieceCFT();
    
    // Remove the item from the list
    palletItems.splice(index, 1);
    updatePalletItemsTable();
    savePalletItemsToStorage();
    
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
    
    Swal.fire({
        title: 'Remove Piece?',
        html: `
            <div class="text-left">
                <p><strong>Piece Type:</strong> ${item.piece_type_name}</p>
                <p><strong>Quantity:</strong> ${item.quantity}</p>
                <p><strong>Total CFT:</strong> ${item.total_cft.toFixed(4)} CFT</p>
                <p><strong>Total Length:</strong> ${item.total_length_feet.toFixed(4)} ft</p>
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Remove',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            palletItems.splice(index, 1);
            updatePalletItemsTable();
            savePalletItemsToStorage();
            
            Swal.fire({
                title: 'Piece Removed!',
                text: 'Piece has been removed from pallet',
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
            });
        }
    });
}

function clearPieceForm() {
    $('#piece_type_id').val('');
    $('#quantity').val('1');
    $('#cft_per_unit').val('0.0000');
    $('#dimensionsDisplay').text('Select piece type');
    $('#cftDisplay').text('0.0000');
    $('#totalCftDisplay').text('0.00 CFT');
    $('#totalLengthDisplay').text('0.00 ft');
}

function clearAllPieces() {
    if (palletItems.length === 0) {
        Swal.fire({
            title: 'No Pieces!',
            text: 'There are no pieces to clear',
            icon: 'info',
            confirmButtonText: 'OK'
        });
        return;
    }

    Swal.fire({
        title: 'Clear All Pieces?',
        html: `
            <div class="text-left">
                <p><strong>This will remove all ${palletItems.length} pieces from the pallet.</strong></p>
                <p class="text-danger"><strong>This action cannot be undone!</strong></p>
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Clear All',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            palletItems = [];
            updatePalletItemsTable();
            savePalletItemsToStorage();
            
            Swal.fire({
                title: 'All Pieces Cleared!',
                text: 'All pieces have been removed from pallet',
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
        html: `
            <div class="text-left">
                <p><strong>This will completely reset everything:</strong></p>
                <ul>
                    <li>Remove all pieces from pallet</li>
                    <li>Clear all browser storage data</li>
                    <li>Clear all form data</li>
                </ul>
                <p class="text-danger"><strong>This action cannot be undone!</strong></p>
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Clear Everything',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Clear all data
            palletItems = [];
            itemCounter = 1;
            
            // Clear form
            clearPieceForm();
            $('#pallet_type_id').val('');
            $('#pallet_length').val('');
            $('#pallet_width').val('');
            
            // Update display
            updatePalletItemsTable();
            clearLocalStorageSilent();
            generatePalletID();
            
            Swal.fire({
                title: 'All Data Cleared!',
                text: 'All data has been reset',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        }
    });
}

// Local Storage Functions
function loadPalletItemsFromStorage() {
    try {
        const savedItems = localStorage.getItem('palletItems');
        const savedCounter = localStorage.getItem('palletItemCounter');
        
        if (savedItems) {
            palletItems = JSON.parse(savedItems);
            itemCounter = parseInt(savedCounter) || 1;
            updatePalletItemsTable();
            
            if (palletItems.length > 0) {
                showRecoveryMessage();
            }
        }
    } catch (error) {
        console.error('Error loading from localStorage:', error);
        clearLocalStorageSilent();
    }
}

function savePalletItemsToStorage() {
    try {
        localStorage.setItem('palletItems', JSON.stringify(palletItems));
        localStorage.setItem('palletItemCounter', itemCounter.toString());
        updateDataStatus();
        return true;
    } catch (error) {
        console.error('Error saving to localStorage:', error);
        Swal.fire({
            title: 'Storage Error!',
            text: 'Failed to save data to browser storage.',
            icon: 'error',
            confirmButtonText: 'OK'
        });
        return false;
    }
}

function clearLocalStorageSilent() {
    localStorage.removeItem('palletItems');
    localStorage.removeItem('palletItemCounter');
    palletItems = [];
    itemCounter = 1;
    updatePalletItemsTable();
    updateDataStatus();
}

function clearLocalStorage() {
    if (palletItems.length === 0) {
        Swal.fire({
            title: 'No Data!',
            text: 'There is no data in browser storage to clear.',
            icon: 'info',
            confirmButtonText: 'OK'
        });
        return;
    }

    Swal.fire({
        title: 'Clear Browser Data?',
        html: `
            <div class="text-left">
                <p><strong>This will permanently delete ${palletItems.length} pieces from browser storage.</strong></p>
                <p class="text-danger"><strong>This action cannot be undone!</strong></p>
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Clear Data',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            clearLocalStorageSilent();
            Swal.fire({
                title: 'Browser Data Cleared!',
                text: 'All browser storage data has been cleared.',
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
            });
        }
    });
}

function updateDataStatus() {
    const statusText = palletItems.length > 0 
        ? `${palletItems.length} pieces saved in browser (${$('#totalCftCount').text()} CFT, ${$('#totalLengthCount').text()})` 
        : 'No saved data';
    
    $('#dataStatusText').text(statusText);
}

function showRecoveryMessage() {
    Swal.fire({
        title: 'Data Recovered! 🎉',
        html: `
            <div class="text-left">
                <p><strong>Recovered ${palletItems.length} pieces from previous session.</strong></p>
                <div class="mt-3 p-2 bg-light rounded">
                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i> 
                        You can continue working with recovered data or clear it to start fresh.
                    </small>
                </div>
            </div>
        `,
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'Continue Working',
        cancelButtonText: 'Clear All Data',
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        reverseButtons: true
    }).then((result) => {
        if (result.dismiss === Swal.DismissReason.cancel) {
            clearAllData();
        }
    });
}

function manualSave() {
    if (savePalletItemsToStorage()) {
        Swal.fire({
            title: 'Saved! 💾',
            text: 'Pallet data saved to browser storage',
            icon: 'success',
            timer: 1500,
            showConfirmButton: false
        });
    }
}

function viewBuiltPallets() {
    window.location.href = '<?php echo base_url(); ?>Pallet/Builtpallets';
}

function cancelPallet() {
    Swal.fire({
        title: 'Cancel Pallet?',
        text: 'You want to cancel this pallet? All browser data will be lost!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Cancel Pallet',
        cancelButtonText: 'Continue Building'
    }).then((result) => {
        if (result.isConfirmed) {
            clearLocalStorageSilent();
            window.location.href = '<?php echo base_url(); ?>Pallet/Builtpallets';
        }
    });
}

function validateAndSavePallet() {
    // Check if Pallet ID is valid
    if (!isPalletIDValid) {
        Swal.fire({
            title: 'Invalid Pallet ID!',
            html: `
                <div class="text-left">
                    <p>The Pallet ID needs to be verified.</p>
                    <p class="text-danger"><strong>Please check the Pallet ID status before saving.</strong></p>
                    <p>Click the <i class="fas fa-search"></i> button next to Pallet ID to verify.</p>
                </div>
            `,
            icon: 'warning',
            confirmButtonText: 'Check Pallet ID',
            confirmButtonColor: '#3085d6'
        }).then((result) => {
            if (result.isConfirmed) {
                checkPalletIDExistsManual();
            }
        });
        return;
    }
    
    if (palletItems.length === 0) {
        Swal.fire({
            title: 'No Pieces!',
            text: 'Please add at least one piece to pallet',
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    if (!$('#pallet_type_id').val()) {
        Swal.fire({
            title: 'Pallet Type Required!',
            text: 'Please select a pallet type',
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    // Final warning if Pallet ID exists
    const palletId = $('#pallet_id').val().trim();
    $.ajax({
        url: '<?php echo base_url(); ?>Pallet/CheckPalletIDExists',
        type: 'POST',
        data: { pallet_id: palletId },
        dataType: 'json',
        success: function(response) {
            if (response.exists) {
                // Show final warning before saving with existing ID
                Swal.fire({
                    title: '⚠️ Final Warning!',
                    html: `
                        <div class="text-left">
                            <p><strong>Pallet ID:</strong> ${response.pallet_id}</p>
                            <p><strong>Status:</strong> Already exists in system</p>
                            <p><strong>Pallet Type:</strong> ${response.pallet_type}</p>
                            <p><strong>Created Date:</strong> ${response.created_date}</p>
                            <div class="alert alert-danger p-2 mt-2">
                                <i class="fas fa-exclamation-triangle"></i> 
                                <strong>WARNING:</strong> This Pallet ID already exists! Saving will create duplicate data.
                            </div>
                            <div class="alert alert-warning p-2 mt-2">
                                <i class="fas fa-info-circle"></i> 
                                Are you absolutely sure you want to save with this existing Pallet ID?
                            </div>
                        </div>
                    `,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Save Anyway',
                    cancelButtonText: 'No, Change ID',
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#3085d6',
                    reverseButtons: true,
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        savePalletToDatabase();
                    } else {
                        Swal.fire({
                            title: 'Change Pallet ID',
                            text: 'Please enter a new Pallet ID',
                            icon: 'info',
                            input: 'text',
                            inputValue: palletId,
                            showCancelButton: true,
                            confirmButtonText: 'Update',
                            cancelButtonText: 'Cancel'
                        }).then((result) => {
                            if (result.isConfirmed && result.value) {
                                $('#pallet_id').val(result.value);
                                checkPalletIDExists();
                            }
                        });
                    }
                });
            } else {
                // Pallet ID is available, proceed to save
                savePalletToDatabase();
            }
        },
        error: function() {
            // If check fails, proceed with saving
            savePalletToDatabase();
        }
    });
}

function savePalletToDatabase() {
    // Prepare form data
    const formData = new FormData();
    
    // Add basic pallet data
    formData.append('pallet_id', $('#pallet_id').val());
    formData.append('pallet_date', $('#pallet_date').val());
    formData.append('pallet_type_id', $('#pallet_type_id').val());
    formData.append('pallet_length', $('#pallet_length').val());
    formData.append('pallet_width', $('#pallet_width').val());
    formData.append('total_cft', $('#total_cft').val());
    
    // Add items data as arrays (WITHOUT WOOD TYPE)
    palletItems.forEach((item, index) => {
        formData.append('piece_type_id[]', item.piece_type_id);
        formData.append('piece_size[]', item.piece_size);
        formData.append('width[]', item.width);
        formData.append('height[]', item.height);
        formData.append('length[]', item.length);
        formData.append('quantity[]', item.quantity);
        formData.append('cft_per_unit[]', item.cft_per_unit);
        formData.append('total_cft_item[]', item.total_cft);
        // Wood type not included
    });
    
    const submitBtn = $('#savePalletBtn');
    const originalText = submitBtn.html();
    submitBtn.html('<i class="fas fa-spinner fa-spin"></i> SAVING...').prop('disabled', true);
    
    $.ajax({
        url: '<?php echo base_url(); ?>Pallet/Savepallet',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        timeout: 30000,
        success: function(response) {
            submitBtn.html(originalText).prop('disabled', false);
            
            if (response.success) {
                clearLocalStorageSilent();
                
                Swal.fire({
                    title: 'Success! 🎉',
                    html: `
                        <div class="text-left">
                            <p><strong>Pallet built successfully!</strong></p>
                            <p><strong>Pallet ID:</strong> ${response.pallet_number}</p>
                            <p><strong>Total CFT:</strong> ${$('#total_cft').val()}</p>
                            <p><strong>Total Length:</strong> ${$('#totalLengthCount').text()}</p>
                            <p class="text-success mt-2">
                                <i class="fas fa-check-circle"></i> 
                                Pallet has been saved to database.
                            </p>
                        </div>
                    `,
                    icon: 'success',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'View Built Pallets'
                }).then((result) => {
                    window.location.href = '<?php echo base_url(); ?>Pallet/Builtpallets';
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
            submitBtn.html(originalText).prop('disabled', false);
            
            let errorMessage = 'Unknown error occurred';
            if (xhr.responseText) {
                try {
                    const errorResponse = JSON.parse(xhr.responseText);
                    errorMessage = errorResponse.message || xhr.responseText;
                } catch (e) {
                    errorMessage = xhr.responseText.substring(0, 200);
                }
            }
            
            Swal.fire({
                title: 'Server Error!',
                html: `
                    <div class="text-left">
                        <p><strong>Error saving pallet!</strong></p>
                        <p>${errorMessage}</p>
                        <p class="text-info"><strong>Your data is safely stored in browser.</strong></p>
                    </div>
                `,
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    });
}

// Keyboard shortcuts
$(document).keydown(function(e) {
    // Ctrl + S to manually save to browser
    if (e.ctrlKey && e.keyCode === 83) {
        e.preventDefault();
        manualSave();
        return false;
    }
    // Ctrl + Enter to save to database
    else if (e.ctrlKey && e.keyCode === 13) {
        e.preventDefault();
        validateAndSavePallet();
        return false;
    }
    // Escape to cancel
    else if (e.keyCode === 27) {
        e.preventDefault();
        cancelPallet();
        return false;
    }
});

// Auto-save when user leaves the page
$(window).on('beforeunload', function() {
    if (palletItems.length > 0) {
        savePalletItemsToStorage();
    }
});

// Periodic auto-save every 30 seconds
setInterval(function() {
    if (palletItems.length > 0) {
        savePalletItemsToStorage();
    }
}, 30000);

// Check Pallet ID on blur
function checkPalletIDExists() {
    const palletId = $('#pallet_id').val().trim();
    if (palletId) {
        $.ajax({
            url: '<?php echo base_url(); ?>Pallet/CheckPalletIDExists',
            type: 'POST',
            data: { pallet_id: palletId },
            dataType: 'json',
            success: function(response) {
                if (response.exists) {
                    $('#palletIdStatus').html(`
                        <span class="text-danger">
                            <i class="fas fa-exclamation-triangle"></i> 
                            Pallet ID exists!
                        </span>
                    `);
                    isPalletIDValid = false;
                } else {
                    $('#palletIdStatus').html('<span class="text-success"><i class="fas fa-check-circle"></i> Available</span>');
                    isPalletIDValid = true;
                }
            }
        });
    }
}
</script>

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

.text-right {
    text-align: right;
}

.text-center {
    text-align: center;
}

.swal2-popup {
    font-size: 0.875rem !important;
}

.swal2-title {
    font-size: 1.25rem !important;
}

.table tfoot {
    background-color: #f8f9fa;
    font-weight: bold;
}

.text-danger {
    color: #dc3545 !important;
}

.text-success {
    color: #28a745 !important;
}

.text-warning {
    color: #ffc107 !important;
}

.text-muted {
    color: #6c757d !important;
}

#palletIdStatus {
    min-height: 20px;
}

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
    
    .btn-sm {
        padding: 0.2rem 0.4rem;
        margin: 1px;
    }
    
    .row {
        margin-bottom: 0.5rem;
    }
    
    .col-md-4, .col-md-3, .col-md-2 {
        margin-bottom: 0.5rem;
    }
}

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

.alert-secondary {
    background-color: #f8f9fa;
    border-color: #dee2e6;
}

.alert-light {
    background-color: #f8f9fa;
    border-color: #e9ecef;
}

.mb-3 {
    margin-bottom: 1rem !important;
}

.btn {
    margin: 0 2px;
}
</style>

<?php include "include/footer.php"; ?>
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
                            <span>MS - TS PRODUCTION SYSTEM</span>
                        </h1>
                        <div class="small text-muted mt-1">
                            <i class="fas fa-industry"></i> Production Entry - Create Finished Pallets
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white py-2">
                        <h6 class="mb-0">
                            <i class="fas fa-tools mr-2"></i>PRODUCTION ENTRY
                        </h6>
                    </div>
                    <div class="card-body p-2">
                        <form id="productionForm" method="post">
                            <input type="hidden" id="production_id" name="production_id">
                            
                            <div class="row justify-content-center">
                                <div class="col-md-8">
                                    <div class="production-form-container">
                                        <!-- Production ID (Hidden) -->
                                        <div class="form-group row mb-3" style="display: none;">
                                            <label class="col-md-4 col-form-label text-md-right font-weight-bold">
                                                Production ID: 
                                            </label>
                                            <div class="col-md-8">
                                                <div class="input-group">
                                                    <input type="text" class="form-control" id="production_id_display" readonly>
                                                </div>
                                                <div id="productionIdStatus" class="small mt-1"></div>
                                            </div>
                                        </div>

                                        <!-- Date -->
                                        <div class="form-group row mb-3">
                                            <label class="col-md-4 col-form-label text-md-right font-weight-bold">
                                                Date: <span class="text-danger"></span>
                                            </label>
                                            <div class="col-md-8">
                                                <input type="date" class="form-control" id="production_date" name="production_date" value="<?php echo date('Y-m-d'); ?>" required>
                                            </div>
                                        </div>

                                        <!-- Employee -->
                                        <div class="form-group row mb-3">
                                            <label class="col-md-4 col-form-label text-md-right font-weight-bold">
                                                Employee: <span class="text-danger"></span>
                                            </label>
                                            <div class="col-md-8">
                                                <select class="form-control" id="employee_id" name="employee_id" required>
                                                    <option value="">Select Employee</option>
                                                    <?php foreach($employees->result() as $employee): ?>
                                                        <option value="<?php echo $employee->idtbl_employee_master; ?>">
                                                            <?php echo $employee->employee_name; ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Pallet Type -->
                                        <div class="form-group row mb-3">
                                            <label class="col-md-4 col-form-label text-md-right font-weight-bold">
                                                Pallet Type: <span class="text-danger"></span>
                                            </label>
                                            <div class="col-md-8">
                                                <select class="form-control" id="pallet_type_id" name="pallet_type_id" required>
                                                    <option value="">Select Pallet Type</option>
                                                    <?php foreach($pallettypes->result() as $pallettype): ?>
                                                        <option value="<?php echo $pallettype->idtbl_pallet_types; ?>">
                                                            <?php echo $pallettype->pallet_name; ?> (<?php echo $pallettype->length; ?>×<?php echo $pallettype->width; ?>)
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Location -->
                                        <div class="form-group row mb-3">
                                            <label class="col-md-4 col-form-label text-md-right font-weight-bold">
                                                Location: <span class="text-danger"></span>
                                            </label>
                                            <div class="col-md-8">
                                                <select class="form-control" id="location_id" name="location_id" required>
                                                    <option value="">Select Location</option>
                                                    <?php foreach($locations->result() as $location): ?>
                                                        <option value="<?php echo $location->idtbl_location; ?>">
                                                            <?php echo $location->location_name; ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Quantity -->
                                        <div class="form-group row mb-4">
                                            <label class="col-md-4 col-form-label text-md-right font-weight-bold">
                                                Quantity: <span class="text-danger"></span>
                                            </label>
                                            <div class="col-md-8">
                                                <input type="number" class="form-control" id="pallet_qty" name="pallet_qty" value="1" min="1" required>
                                            </div>
                                        </div>

                                        <!-- Action Buttons -->
                                        <div class="form-group row">
                                            <div class="col-md-8 offset-md-4">
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-success btn-lg mr-3" onclick="validateAndSaveProduction()" id="saveProductionBtn">
                                                        <i class="fas fa-save mr-2"></i> SAVE PRODUCTION
                                                    </button>
                                                    <button type="button" class="btn btn-danger btn-lg mr-3" onclick="clearForm()">
                                                        <i class="fas fa-times mr-2"></i> CLEAR
                                                    </button>
                                                    <button type="button" class="btn btn-info btn-lg" onclick="goToProductionList()">
                                                        <i class="fas fa-list mr-2"></i> PRODUCTION LIST
                                                    </button>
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

<script>
$(document).ready(function() {
    // Auto-generate production ID on page load
    generateProductionID();
    
    // Set today's date
    $('#production_date').val('<?php echo date("Y-m-d"); ?>');
});

function generateProductionID() {
    $.ajax({
        url: '<?php echo base_url(); ?>Production/GenerateProductionID',
        type: 'POST',
        dataType: 'json',
        success: function(response) {
            $('#production_id').val(response.production_id);
            $('#production_id_display').val(response.production_id);
        },
        error: function(xhr, status, error) {
            console.error('Production ID Generation Error:', error);
            // Fallback manual generation
            const year = new Date().getFullYear();
            const month = String(new Date().getMonth() + 1).padStart(2, '0');
            const random = Math.floor(Math.random() * 999).toString().padStart(3, '0');
            const productionId = 'PROD-' + year + month + random;
            
            $('#production_id').val(productionId);
            $('#production_id_display').val(productionId);
        }
    });
}

function validateAndSaveProduction() {
    // Basic validation
    if (!$('#employee_id').val()) {
        Swal.fire({
            title: 'Employee Required!',
            text: 'Please select an employee',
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
    
    if (!$('#location_id').val()) {
        Swal.fire({
            title: 'Location Required!',
            text: 'Please select a location',
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    const palletQty = parseInt($('#pallet_qty').val());
    if (palletQty < 1) {
        Swal.fire({
            title: 'Invalid Quantity!',
            text: 'Please enter a valid quantity (minimum 1)',
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    // Generate new Production ID for this entry
    generateProductionID();
    
    // Get the generated ID
    const productionId = $('#production_id').val();
    
    // Final confirmation
    Swal.fire({
        title: 'Confirm Production?',
        html: `
            <div class="text-left">
                <p><strong>Production ID:</strong> ${productionId}</p>
                <p><strong>Date:</strong> ${$('#production_date').val()}</p>
                <p><strong>Employee:</strong> ${$('#employee_id option:selected').text()}</p>
                <p><strong>Pallet Type:</strong> ${$('#pallet_type_id option:selected').text()}</p>
                <p><strong>Location:</strong> ${$('#location_id option:selected').text()}</p>
                <p><strong>Quantity:</strong> ${palletQty}</p>
                <div class="alert alert-info p-2 mt-2">
                    <i class="fas fa-info-circle"></i> 
                    This will create finished pallet(s) in the inventory and update stock.
                </div>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Save Production',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#d33'
    }).then((result) => {
        if (result.isConfirmed) {
            saveProductionToDatabase();
        }
    });
}

function saveProductionToDatabase() {
    // Prepare form data
    const formData = new FormData();
    
    // Add production data
    formData.append('production_id', $('#production_id').val());
    formData.append('production_date', $('#production_date').val());
    formData.append('employee_id', $('#employee_id').val());
    formData.append('pallet_type_id', $('#pallet_type_id').val());
    formData.append('pallet_qty', $('#pallet_qty').val());
    formData.append('location_id', $('#location_id').val());
    
    const submitBtn = $('#saveProductionBtn');
    const originalText = submitBtn.html();
    submitBtn.html('<i class="fas fa-spinner fa-spin mr-2"></i> SAVING...').prop('disabled', true);
    
    $.ajax({
        url: '<?php echo base_url(); ?>Production/SaveProduction',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        timeout: 30000,
        success: function(response) {
            submitBtn.html(originalText).prop('disabled', false);
            
            if (response.success) {
                Swal.fire({
                    title: 'Success! 🎉',
                    html: `
                        <div class="text-left">
                            <p><strong>Production completed successfully!</strong></p>
                            <p><strong>Production ID:</strong> ${response.production_id}</p>
                            <p><strong>Pallet Type:</strong> ${response.pallet_type}</p>
                            <p><strong>Employee:</strong> ${response.employee_name}</p>
                            <p><strong>Location:</strong> ${response.location_name}</p>
                            <p><strong>Quantity Produced:</strong> ${response.pallet_qty}</p>
                            <p class="text-success mt-2">
                                <i class="fas fa-check-circle"></i> 
                                Production has been saved and stock updated.
                            </p>
                        </div>
                    `,
                    icon: 'success',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    // Reset form and generate new ID
                    clearForm();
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
                        <p><strong>Error saving production!</strong></p>
                        <p>${errorMessage}</p>
                    </div>
                `,
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    });
}

function clearForm() {
    Swal.fire({
        title: 'Clear Form?',
        text: 'This will clear all entered data. Are you sure?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Clear',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Reset all inputs
            $('#production_date').val('<?php echo date("Y-m-d"); ?>');
            $('#employee_id').val('');
            $('#pallet_type_id').val('');
            $('#location_id').val('');
            $('#pallet_qty').val('1');
            
            // Generate new Production ID
            generateProductionID();
            
            Swal.fire({
                title: 'Form Cleared!',
                text: 'All form data has been cleared',
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
            });
        }
    });
}

function goToProductionList() {
    window.location.href = '<?php echo base_url(); ?>Production/ProductionList';
}
</script>
<style>
/* ========== BUTTON ALIGNMENT & SPACING STYLES ========== */
/* All action buttons aligned to the right */
.form-group.row .col-md-8.offset-md-4 {
    display: flex;
    justify-content: flex-end !important;
}

/* Button group spacing */
.btn-group {
    gap: 8px !important;
    display: flex !important;
    justify-content: flex-end !important;
}

.btn-group .btn {
    margin: 0 !important;
}

/* Right align all form buttons */
.form-group.row > div:last-child {
    text-align: right !important;
}

/* ========== BUTTON COLOR SCHEMES ========== */
/* Blue - Create New/Add/Save */
.btn-success {
    background-color: #007bff !important;
    border-color: #007bff !important;
    color: white !important;
}

.btn-success:hover {
    background-color: #0056b3 !important;
    border-color: #0056b3 !important;
}

/* Green - No green buttons in this page (Refresh/Make Payment category) */

/* Yellow - Edit/Update - No yellow buttons in this page */

/* Orange-Blue - View Details */
.btn-info {
    background-color: #17a2b8 !important;
    border-color: #17a2b8 !important;
    color: white !important;
}

.btn-info:hover {
    background-color: #138496 !important;
    border-color: #117a8b !important;
}

/* White-Blue - Apply Filters - No filter buttons in this page */

/* Red - Delete/Cancel/Download PDF */
.btn-danger {
    background-color: #dc3545 !important;
    border-color: #dc3545 !important;
    color: white !important;
}

.btn-danger:hover {
    background-color: #c82333 !important;
    border-color: #bd2130 !important;
}

/* Grey - Reset Settings - No grey buttons in this page */

/* ========== SPECIFIC BUTTON STYLES ========== */
/* SAVE PRODUCTION button - Blue (Create/Add/Save category) */
button[onclick="validateAndSaveProduction()"] {
    background-color: #007bff !important;
    border-color: #007bff !important;
    color: white !important;
}

button[onclick="validateAndSaveProduction()"]:hover {
    background-color: #0056b3 !important;
    border-color: #0056b3 !important;
}

/* CLEAR button - Red (Cancel category) */
button[onclick="clearForm()"] {
    background-color: #dc3545 !important;
    border-color: #dc3545 !important;
    color: white !important;
}

button[onclick="clearForm()"]:hover {
    background-color: #c82333 !important;
    border-color: #bd2130 !important;
}

/* PRODUCTION LIST button - Orange-Blue (View Details category) */
button[onclick="goToProductionList()"] {
    background-color: #17a2b8 !important;
    border-color: #17a2b8 !important;
    color: white !important;
}

button[onclick="goToProductionList()"]:hover {
    background-color: #138496 !important;
    border-color: #117a8b !important;
}

/* ========== RESPONSIVE ALIGNMENT ========== */
@media (max-width: 768px) {
    .form-group.row .col-md-8.offset-md-4 {
        justify-content: center !important;
    }
    
    .btn-group {
        flex-direction: column;
        width: 100%;
        gap: 8px !important;
    }
    
    .btn-group .btn {
        width: 100%;
        margin-bottom: 0 !important;
    }
}

/* ========== EXISTING STYLES (RETAINED) ========== */
.production-form-container {
    background: #f8f9fa;
    padding: 30px;
    border-radius: 10px;
    border: 1px solid #dee2e6;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.form-group label {
    font-weight: 600;
    color: #495057;
}

@media (max-width: 768px) {
    .production-form-container {
        padding: 15px;
    }
    
    .form-group.row {
        margin-bottom: 15px;
    }
    
    .col-form-label {
        text-align: left !important;
        margin-bottom: 5px;
    }
}

#productionIdStatus {
    min-height: 20px;
    display: block;
}
</style>

<?php include "include/footer.php"; ?>
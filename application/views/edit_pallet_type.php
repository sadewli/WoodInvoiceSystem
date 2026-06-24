<?php 
include "include/header.php";  
include "include/topnavbar.php"; 

// Check if pallettype exists
if (!isset($pallettype) || $pallettype === null) {
    echo '<div class="alert alert-danger">Pallet type not found!</div>';
    include "include/footer.php";
    exit();
}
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
                            <span>Edit Pallet Type - <?php echo htmlspecialchars($pallettype->pallet_name); ?></span>
                        </h1>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-body p-2">
                        <form id="editPalletTypeForm" method="post" autocomplete="off">
                            <input type="hidden" name="id" value="<?php echo $pallettype->idtbl_pallet_types; ?>">
                            
                            <div class="row justify-content-center">
                                <div class="col-md-8">
                                    <div class="form-section mb-4">
                                        <h6 class="section-title text-primary mb-3">Edit Pallet Type Details</h6>
                                        
                                        <!-- Alert Messages -->
                                        <div id="formAlert"></div>
                                        
                                        <div class="form-group mb-3">
                                            <label class="small font-weight-bold">Pallet Name: <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control form-control-sm" name="pallet_name" id="pallet_name" required 
                                                value="<?php echo htmlspecialchars($pallettype->pallet_name); ?>" 
                                                placeholder="e.g., Standard Pallet, Euro Pallet, etc.">
                                            <small class="form-text text-muted">Unique name for this pallet type</small>
                                        </div>
                                        
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="small font-weight-bold">Length (inches): <span class="text-danger">*</span></label>
                                                    <input type="number" class="form-control form-control-sm" name="length" id="length" 
                                                        step="0.01" min="1" max="1000" required 
                                                        value="<?php echo number_format($pallettype->length, 2); ?>" 
                                                        placeholder="48.00">
                                                    <small class="form-text text-muted">Length in inches</small>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="small font-weight-bold">Width (inches): <span class="text-danger">*</span></label>
                                                    <input type="number" class="form-control form-control-sm" name="width" id="width" 
                                                        step="0.01" min="1" max="1000" required 
                                                        value="<?php echo number_format($pallettype->width, 2); ?>" 
                                                        placeholder="40.00">
                                                    <small class="form-text text-muted">Width in inches</small>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group mb-3">
                                            <label class="small font-weight-bold">Dimensions Display:</label>
                                            <div class="alert alert-light p-2">
                                                <div class="text-center">
                                                    <h5 id="dimensionsDisplay">
                                                        <?php echo number_format($pallettype->length, 2); ?>" × <?php echo number_format($pallettype->width, 2); ?>"
                                                    </h5>
                                                    <small class="text-muted">Length × Width</small>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group mb-3">
                                            <label class="small font-weight-bold">Description:</label>
                                            <textarea class="form-control form-control-sm" name="description" id="description" 
                                                rows="3" placeholder="Description about this pallet type (optional)">
                                                <?php echo htmlspecialchars($pallettype->description); ?>
                                            </textarea>
                                            <small class="form-text text-muted">Optional description about this pallet type</small>
                                        </div>
                                        
                                        <div class="form-group mb-3">
                                            <label class="small font-weight-bold">Status: <span class="text-danger">*</span></label>
                                            <div class="mt-2">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="status" id="status_active" value="1" 
                                                        <?php echo $pallettype->status == 1 ? 'checked' : ''; ?>>
                                                    <label class="form-check-label" for="status_active">
                                                        <span class="badge badge-success">Active</span>
                                                    </label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="status" id="status_inactive" value="2"
                                                        <?php echo $pallettype->status == 2 ? 'checked' : ''; ?>>
                                                    <label class="form-check-label" for="status_inactive">
                                                        <span class="badge badge-warning">Inactive</span>
                                                    </label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="status" id="status_deleted" value="3"
                                                        <?php echo $pallettype->status == 3 ? 'checked' : ''; ?>>
                                                    <label class="form-check-label" for="status_deleted">
                                                        <span class="badge badge-danger">Deleted</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <small class="form-text text-muted">
                                                Active: Available for new pallets<br>
                                                Inactive: Not available for new pallets<br>
                                                Deleted: Hidden from lists
                                            </small>
                                        </div>
                                        
                                        <!-- Additional Info -->
                                        <div class="alert alert-info p-2 mb-3">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <small>
                                                        <strong>Created:</strong><br>
                                                        <?php echo date('Y-m-d H:i:s', strtotime($pallettype->insertdatetime)); ?>
                                                    </small>
                                                </div>
                                                <div class="col-md-6">
                                                    <small>
                                                        <strong>Last Updated:</strong><br>
                                                        <?php 
                                                        if ($pallettype->updatedatetime && $pallettype->updatedatetime != '0000-00-00 00:00:00') {
                                                            echo date('Y-m-d H:i:s', strtotime($pallettype->updatedatetime));
                                                        } else {
                                                            echo '<em class="text-muted">Not updated yet</em>';
                                                        }
                                                        ?>
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="text-center">
                                            <button type="button" class="btn btn-secondary btn-sm mr-2" onclick="cancelEdit()">
                                                <i class="fas fa-times"></i> CANCEL
                                            </button>
                                            <button type="submit" class="btn btn-success btn-sm" id="updateBtn">
                                                <i class="fas fa-save"></i> UPDATE PALLET TYPE
                                            </button>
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

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // Update dimensions display when length/width changes
    $('#length, #width').on('input', function() {
        updateDimensionsDisplay();
    });
    
    // Form submission
    $('#editPalletTypeForm').on('submit', function(e) {
        e.preventDefault();
        updatePalletType();
    });
});

function updateDimensionsDisplay() {
    const length = $('#length').val() || '0.00';
    const width = $('#width').val() || '0.00';
    $('#dimensionsDisplay').text(`${parseFloat(length).toFixed(2)}" × ${parseFloat(width).toFixed(2)}"`);
}

function updatePalletType() {
    // Validate form
    if (!$('#pallet_name').val().trim()) {
        showAlert('Please enter pallet name', 'danger');
        $('#pallet_name').focus();
        return;
    }
    
    if (!$('#length').val() || parseFloat($('#length').val()) <= 0) {
        showAlert('Please enter valid length', 'danger');
        $('#length').focus();
        return;
    }
    
    if (!$('#width').val() || parseFloat($('#width').val()) <= 0) {
        showAlert('Please enter valid width', 'danger');
        $('#width').focus();
        return;
    }
    
    if (!$('input[name="status"]:checked').val()) {
        showAlert('Please select status', 'danger');
        return;
    }
    
    // Show confirmation
    Swal.fire({
        title: 'Update Pallet Type?',
        html: `
            <div class="text-left">
                <p><strong>Pallet Name:</strong> ${$('#pallet_name').val()}</p>
                <p><strong>Dimensions:</strong> ${$('#length').val()}" × ${$('#width').val()}"</p>
                <p><strong>Status:</strong> ${$('input[name="status"]:checked').next('label').text().trim()}</p>
                <div class="alert alert-info mt-2">
                    <small>
                        <i class="fas fa-info-circle"></i>
                        This will update the pallet type in the system.
                    </small>
                </div>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, update it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            submitForm();
        }
    });
}

function submitForm() {
    const submitBtn = $('#updateBtn');
    const originalText = submitBtn.html();
    submitBtn.html('<i class="fas fa-spinner fa-spin"></i> UPDATING...').prop('disabled', true);
    
    const formData = new FormData(document.getElementById('editPalletTypeForm'));
    
    $.ajax({
        url: '<?php echo base_url(); ?>Pallet/Updatepallettype',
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
                    title: 'Success! ✅',
                    html: `
                        <div class="text-left">
                            <p><strong>Pallet type updated successfully!</strong></p>
                            <p>Changes have been saved to the system.</p>
                            <div class="alert alert-success mt-2">
                                <i class="fas fa-check-circle"></i>
                                ${response.message}
                            </div>
                        </div>
                    `,
                    icon: 'success',
                    confirmButtonText: 'View Pallet Type',
                    confirmButtonColor: '#3085d6'
                }).then((result) => {
                    window.location.href = '<?php echo base_url(); ?>Pallet/Viewpallettype/' + $('input[name="id"]').val();
                });
            } else {
                Swal.fire({
                    title: 'Error!',
                    html: `
                        <div class="text-left">
                            <p><strong>Failed to update pallet type!</strong></p>
                            <p>${response.message}</p>
                            <div class="alert alert-danger mt-2">
                                <i class="fas fa-exclamation-circle"></i>
                                Please check the details and try again.
                            </div>
                        </div>
                    `,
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
                        <p><strong>Error updating pallet type!</strong></p>
                        <p>${errorMessage}</p>
                        <div class="alert alert-danger mt-2">
                            <i class="fas fa-server"></i>
                            Please try again or contact support.
                        </div>
                    </div>
                `,
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    });
}

function cancelEdit() {
    Swal.fire({
        title: 'Cancel Editing?',
        text: 'All unsaved changes will be lost!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, cancel',
        cancelButtonText: 'Continue editing'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '<?php echo base_url(); ?>Pallet/Pallettypes';
        }
    });
}

function showAlert(message, type) {
    const alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    `;
    
    $('#formAlert').html(alertHtml);
    
    setTimeout(() => {
        $('.alert').alert('close');
    }, 5000);
}

// Keyboard shortcuts
$(document).keydown(function(e) {
    // Ctrl+S to save
    if (e.ctrlKey && e.keyCode === 83) {
        e.preventDefault();
        $('#editPalletTypeForm').submit();
        return false;
    }
    // Escape to cancel
    else if (e.keyCode === 27) {
        e.preventDefault();
        cancelEdit();
        return false;
    }
});
</script>

<style>
.form-section {
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    padding: 1.5rem;
    background-color: #f8f9fa;
}

.section-title {
    color: #495057;
    font-weight: 600;
    margin-bottom: 1.5rem;
    padding-bottom: 0.75rem;
    border-bottom: 2px solid #007bff;
}

.form-control-sm {
    height: calc(1.8125rem + 2px);
    padding: 0.375rem 0.75rem;
}

.form-check-input:checked {
    background-color: #007bff;
    border-color: #007bff;
}

.form-check-label {
    font-size: 0.875rem;
    cursor: pointer;
}

.badge {
    font-size: 0.75rem;
    padding: 0.4em 0.8em;
}

.alert {
    font-size: 0.875rem;
}

#dimensionsDisplay {
    font-size: 1.5rem;
    font-weight: 600;
    color: #007bff;
    margin: 0;
}

.btn-sm {
    padding: 0.375rem 0.75rem;
    font-size: 0.875rem;
}

@media (max-width: 768px) {
    .form-section {
        padding: 1rem;
    }
    
    #dimensionsDisplay {
        font-size: 1.25rem;
    }
    
    .btn-sm {
        width: 100%;
        margin-bottom: 0.5rem;
    }
}

/* Animation */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.form-section {
    animation: fadeIn 0.3s ease-out;
}
</style>

<?php include "include/footer.php"; ?>
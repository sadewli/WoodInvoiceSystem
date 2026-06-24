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
                            <span>Create New Pallet Type</span>
                        </h1>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-header bg-white py-2">
                        <h6 class="mb-0">
                            <i class="fas fa-info-circle"></i> Pallet Type Information
                        </h6>
                    </div>
                    <div class="card-body">
                        <form id="palletTypeForm">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="pallet_name" class="font-weight-bold">Pallet Type Name <span class="text-danger"></span></label>
                                        <input type="text" class="form-control form-control-sm" id="pallet_name" name="pallet_name" required>
                                        <small class="form-text text-muted">Enter a unique name for this pallet type (e.g., "Standard Pallet", "Export Pallet")</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="length" class="font-weight-bold">Length (inches) <span class="text-danger"></span></label>
                                        <input type="number" class="form-control form-control-sm" id="length" name="length" step="0.01" min="0" required>
                                        <small class="form-text text-muted">Pallet length in inches</small>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="width" class="font-weight-bold">Width (inches) <span class="text-danger"></span></label>
                                        <input type="number" class="form-control form-control-sm" id="width" name="width" step="0.01" min="0" required>
                                        <small class="form-text text-muted">Pallet width in inches</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="description" class="font-weight-bold">Description</label>
                                        <textarea class="form-control form-control-sm" id="description" name="description" rows="3"></textarea>
                                        <small class="form-text text-muted">Optional description or notes</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="fas fa-save"></i> Save Pallet Type
                                    </button>
                                    <a href="<?php echo base_url(); ?>Pallet/Pallettypes" class="btn btn-secondary btn-sm">
                                        <i class="fas fa-times"></i> Cancel
                                    </a>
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

<script>
$(document).ready(function() {
    // Form submission
    $('#palletTypeForm').on('submit', function(e) {
        e.preventDefault();
        
        // Show loading
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.html();
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
        
        $.ajax({
            url: '<?php echo base_url(); ?>Pallet/Savepallettype',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showAlert(response.message, 'success');
                    // Redirect after 2 seconds
                    setTimeout(function() {
                        window.location.href = '<?php echo base_url(); ?>Pallet/Pallettypes';
                    }, 2000);
                } else {
                    showAlert(response.message, 'error');
                    submitBtn.prop('disabled', false).html(originalText);
                }
            },
            error: function(xhr, status, error) {
                showAlert('Error saving pallet type: ' + error, 'error');
                submitBtn.prop('disabled', false).html(originalText);
            }
        });
    });
    
    // Input validation
    $('#length, #width').on('input', function() {
        const value = parseFloat($(this).val());
        if (value < 0) {
            $(this).val(0);
        }
    });
});

function showAlert(message, type) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const alertHtml = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    `;
    
    // Remove any existing alerts
    $('.alert').remove();
    
    // Prepend alert to card body
    $('.card-body').prepend(alertHtml);
    
    // Auto remove after 5 seconds
    setTimeout(function() {
        $('.alert').alert('close');
    }, 5000);
}
</script>

<?php include "include/footer.php"; ?>
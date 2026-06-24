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
                            <div class="page-header-icon"><i data-feather="eye"></i></div>
                            <span>Production Details</span>
                        </h1>
                        <div class="small text-muted mt-1">
                            <i class="fas fa-info-circle"></i> View production information
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white py-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">
                                <i class="fas fa-info-circle mr-2"></i>PRODUCTION DETAILS
                            </h6>
                            <div>
                                <a href="<?php echo base_url(); ?>Production/ProductionList" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-arrow-left mr-1"></i> Back to List
                                </a>
                                <a href="<?php echo base_url(); ?>Production/ProductionEntry" class="btn btn-success btn-sm ml-2">
                                    <i class="fas fa-plus mr-1"></i> New Production
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-3">
                        <?php 
                        // Check if production data exists
                        if(isset($production) && !empty($production)): 
                        ?>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="detail-card mb-3">
                                    <h5 class="card-title border-bottom pb-2 mb-3">Basic Information</h5>
                                    <table class="table table-sm table-borderless">
                                        <tr>
                                            <th width="40%">Production ID:</th>
                                            <td><strong><?php echo $production->production_id; ?></strong></td>
                                        </tr>
                                        <tr>
                                            <th>Production Date:</th>
                                            <td><?php echo date('d/m/Y', strtotime($production->production_date)); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Employee:</th>
                                            <td><?php echo $production->employee_name; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Pallet Type:</th>
                                            <td><?php echo $production->pallet_name; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Location:</th>
                                            <td><?php echo $production->location_name; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Quantity:</th>
                                            <td><span class="badge badge-primary p-2"><?php echo $production->pallet_qty; ?> Pallets</span></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="detail-card mb-3">
                                    <h5 class="card-title border-bottom pb-2 mb-3">System Information</h5>
                                    <table class="table table-sm table-borderless">
                                        <tr>
                                            <th width="40%">Status:</th>
                                            <td>
                                                <?php 
                                                $status = $production->status;
                                                if($status == 1) echo '<span class="badge badge-success">Active</span>';
                                                elseif($status == 2) echo '<span class="badge badge-info">Completed</span>';
                                                elseif($status == 3) echo '<span class="badge badge-danger">Cancelled</span>';
                                                elseif($status == 4) echo '<span class="badge badge-secondary">Deleted</span>';
                                                else echo '<span class="badge badge-secondary">Unknown</span>';
                                                ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Created Date:</th>
                                            <td><?php echo date('d/m/Y H:i:s', strtotime($production->insertdatetime)); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Last Updated:</th>
                                            <td>
                                                <?php 
                                                if($production->updatedatetime) {
                                                    echo date('d/m/Y H:i:s', strtotime($production->updatedatetime));
                                                } else {
                                                    echo 'Not Updated';
                                                }
                                                ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Record ID:</th>
                                            <td><?php echo $production->idtbl_finished_pallet_inventory; ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="action-buttons">
                                    <button type="button" class="btn btn-primary" onclick="printPage()">
                                        <i class="fas fa-print mr-1"></i> Print
                                    </button>
                                    <a href="javascript:void(0);" class="btn btn-info" onclick="exportToPDF()">
                                        <i class="fas fa-file-pdf mr-1"></i> Export PDF
                                    </a>
                                    <button type="button" class="btn btn-warning" onclick="editProduction(<?php echo $production->idtbl_finished_pallet_inventory; ?>)">
                                        <i class="fas fa-edit mr-1"></i> Edit
                                    </button>
                                    <button type="button" class="btn btn-danger" onclick="deleteProduction(<?php echo $production->idtbl_finished_pallet_inventory; ?>, '<?php echo $production->production_id; ?>')">
                                        <i class="fas fa-trash mr-1"></i> Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle"></i> Production record not found!
                        </div>
                        <div class="text-center mt-3">
                            <a href="<?php echo base_url(); ?>Production/ProductionList" class="btn btn-primary">
                                <i class="fas fa-arrow-left mr-1"></i> Back to Production List
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
        <?php include "include/footerbar.php"; ?>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function printPage() {
    window.print();
}

function exportToPDF() {
    Swal.fire({
        title: 'Export PDF',
        text: 'PDF export feature is under development',
        icon: 'info',
        confirmButtonText: 'OK'
    });
}

function editProduction(id) {
    Swal.fire({
        title: 'Edit Production',
        text: 'Edit feature is under development',
        icon: 'info',
        confirmButtonText: 'OK'
    });
}

function deleteProduction(id, production_id) {
    Swal.fire({
        title: 'Delete Production?',
        html: `
            <div class="text-left">
                <p><strong>Production ID:</strong> ${production_id}</p>
                <div class="alert alert-danger p-2 mt-2">
                    <i class="fas fa-exclamation-triangle"></i> 
                    <strong>Warning:</strong> This action cannot be undone!
                </div>
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?php echo base_url(); ?>Production/DeleteProduction',
                type: 'POST',
                data: { 
                    id: id,
                    production_id: production_id
                },
                dataType: 'json',
                beforeSend: function() {
                    Swal.fire({
                        title: 'Deleting...',
                        text: 'Please wait',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading()
                        }
                    });
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            title: 'Success!',
                            html: `
                                <div class="text-left">
                                    <p><strong>Production Deleted Successfully!</strong></p>
                                    <p><strong>Production ID:</strong> ${production_id}</p>
                                    <div class="alert alert-success p-2 mt-2">
                                        <i class="fas fa-check-circle"></i> 
                                        ${response.message}
                                    </div>
                                </div>
                            `,
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = '<?php echo base_url(); ?>Production/ProductionList';
                        });
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            html: `
                                <div class="text-left">
                                    <p><strong>Failed to delete production!</strong></p>
                                    <p>${response.message}</p>
                                </div>
                            `,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        title: 'Server Error!',
                        html: `
                            <div class="text-left">
                                <p><strong>Unable to delete production!</strong></p>
                                <p>Please try again or contact system administrator.</p>
                            </div>
                        `,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        }
    });
}
</script>

<style>
.detail-card {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    border: 1px solid #dee2e6;
}

.card-title {
    color: #495057;
    font-weight: 600;
}

.table-borderless th {
    font-weight: 600;
    color: #6c757d;
}

.table-borderless td {
    color: #212529;
}

.action-buttons .btn {
    margin-right: 10px;
    margin-bottom: 10px;
}

.badge {
    font-size: 0.9em;
    padding: 0.5em 0.8em;
}

@media print {
    .page-header, .card-header, .action-buttons, .menubar, .topnavbar, .footerbar {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    .card-body {
        padding: 0 !important;
    }
}

@media (max-width: 768px) {
    .detail-card {
        padding: 15px;
        margin-bottom: 15px;
    }
    
    .action-buttons .btn {
        width: 100%;
        margin-right: 0;
        margin-bottom: 10px;
    }
}
</style>

<?php include "include/footer.php"; ?>
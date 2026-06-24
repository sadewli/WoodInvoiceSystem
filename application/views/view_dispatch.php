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
                            <span>VIEW DISPATCH ORDER</span>
                        </h1>
                        <div class="small text-muted mt-1">
                            <i class="fas fa-eye"></i> View Dispatch Details - <?php echo $dispatch->dispatch_no; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white py-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">
                                <i class="fas fa-truck-loading mr-2"></i>DISPATCH DETAILS
                            </h6>
                            <div>
                                <a href="<?php echo base_url(); ?>Dispatch/DispatchList" class="btn btn-sm btn-light">
                                    <i class="fas fa-arrow-left mr-1"></i> Back to List
                                </a>
                                <a href="<?php echo base_url(); ?>Dispatch/EditDispatch/<?php echo $dispatch->idtbl_dispatch_master; ?>" class="btn btn-sm btn-warning ml-2">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </a>
                                <?php if($dispatch->status == 1 || $dispatch->status == 2): ?>
                                <a href="<?php echo base_url(); ?>Dispatch/PrintAdviceNote/<?php echo $dispatch->idtbl_dispatch_master; ?>" class="btn btn-sm btn-info ml-2" target="_blank">
                                    <i class="fas fa-print mr-1"></i> Print Advice
                                </a>
                                <?php endif; ?>
                                <?php if($dispatch->status == 4 || $dispatch->status == 5): ?>
                                <a href="<?php echo base_url(); ?>Dispatch/PrintDeliveryNote/<?php echo $dispatch->idtbl_dispatch_master; ?>" class="btn btn-sm btn-success ml-2" target="_blank">
                                    <i class="fas fa-print mr-1"></i> Print Delivery
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Dispatch Header Information -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="card-title border-bottom pb-2">
                                            <i class="fas fa-info-circle mr-2"></i>Basic Information
                                        </h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p class="mb-1"><strong>Dispatch No:</strong><br>
                                                    <span class="badge badge-primary"><?php echo $dispatch->dispatch_no; ?></span>
                                                </p>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="mb-1"><strong>Dispatch Date:</strong><br>
                                                    <span class="text-dark"><?php echo date('Y-m-d', strtotime($dispatch->dispatch_date)); ?></span>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p class="mb-1"><strong>Customer:</strong><br>
                                                    <span class="text-dark"><?php echo $dispatch->customer_name; ?></span>
                                                </p>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="mb-1"><strong>Status:</strong><br>
                                                    <?php 
                                                    $status_badge = '';
                                                    switch($dispatch->status) {
                                                        case 1: $status_badge = '<span class="badge badge-primary">Active</span>'; break;
                                                        case 2: $status_badge = '<span class="badge badge-info">In Process</span>'; break;
                                                        case 3: $status_badge = '<span class="badge badge-secondary">Invoiced</span>'; break;
                                                        case 4: $status_badge = '<span class="badge badge-warning">Dispatched</span>'; break;
                                                        case 5: $status_badge = '<span class="badge badge-success">Delivered</span>'; break;
                                                        case 6: $status_badge = '<span class="badge badge-danger">Cancelled</span>'; break;
                                                        case 7: $status_badge = '<span class="badge badge-dark">Deleted</span>'; break;
                                                        default: $status_badge = '<span class="badge badge-secondary">Unknown</span>';
                                                    }
                                                    echo $status_badge;
                                                    ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="card-title border-bottom pb-2">
                                            <i class="fas fa-shipping-fast mr-2"></i>Shipping Information
                                        </h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p class="mb-1"><strong>Vehicle No:</strong><br>
                                                    <span class="text-dark"><?php echo !empty($dispatch->vehicle_no) ? $dispatch->vehicle_no : 'Not specified'; ?></span>
                                                </p>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="mb-1"><strong>Driver Name:</strong><br>
                                                    <span class="text-dark"><?php echo !empty($dispatch->driver_name) ? $dispatch->driver_name : 'Not specified'; ?></span>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p class="mb-1"><strong>PO Order:</strong><br>
                                                    <?php if(!empty($dispatch->po_no) && $dispatch->po_no != 'N/A'): ?>
                                                        <span class="badge badge-info"><?php echo $dispatch->po_no; ?></span>
                                                    <?php else: ?>
                                                        <span class="text-muted">Not linked</span>
                                                    <?php endif; ?>
                                                </p>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="mb-1"><strong>PO Reference:</strong><br>
                                                    <?php if(!empty($dispatch->podate) && $dispatch->podate != 'N/A'): ?>
                                                        <span class="badge badge-warning">DPO-<?php echo date('Ymd', strtotime($dispatch->podate)); ?></span>
                                                    <?php else: ?>
                                                        <span class="text-muted">Not linked</span>
                                                    <?php endif; ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Dispatch Summary -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card text-center bg-primary text-white">
                                    <div class="card-body py-3">
                                        <h6 class="card-title mb-1">Total Items</h6>
                                        <h2 class="mb-0"><?php echo count($dispatch->items); ?></h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-center bg-success text-white">
                                    <div class="card-body py-3">
                                        <h6 class="card-title mb-1">Total Quantity</h6>
                                        <h2 class="mb-0"><?php echo $dispatch->total_qty; ?></h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-center bg-info text-white">
                                    <div class="card-body py-3">
                                        <h6 class="card-title mb-1">Total Pallets</h6>
                                        <h2 class="mb-0"><?php echo $dispatch->total_pallets; ?></h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-center bg-warning text-white">
                                    <div class="card-body py-3">
                                        <h6 class="card-title mb-1">Created Date</h6>
                                        <h6 class="mb-0"><?php echo date('Y-m-d H:i', strtotime($dispatch->insertdatetime)); ?></h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Dispatch Items Table -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-boxes mr-2"></i>DISPATCH ITEMS (<?php echo count($dispatch->items); ?> items)
                                </h6>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover mb-0">
                                        <thead class="thead-light">
                                            <tr>
                                                <th width="5%">#</th>
                                                <th width="20%">Pallet Type</th>
                                                <th width="10%">Size</th>
                                                <th width="10%" class="text-center">Quantity</th>
                                                <th width="20%">Stock Location</th>
                                                <th width="20%">Delivery Location</th>
                                                <th width="15%">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if(!empty($dispatch->items)): ?>
                                                <?php $counter = 1; ?>
                                                <?php foreach($dispatch->items as $item): ?>
                                                    <tr>
                                                        <td><?php echo $counter++; ?></td>
                                                        <td>
                                                            <strong><?php echo $item->pallet_name; ?></strong>
                                                        </td>
                                                        <td>
                                                            <span class="badge badge-secondary">
                                                                <?php echo $item->length; ?>×<?php echo $item->width; ?>
                                                            </span>
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="badge badge-primary" style="font-size: 1.1em;">
                                                                <?php echo $item->quantity; ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <?php if(!empty($item->location_name)): ?>
                                                                <span class="text-dark"><?php echo $item->location_name; ?></span>
                                                            <?php else: ?>
                                                                <span class="text-muted">Not specified</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?php if(!empty($item->delivery_location_name)): ?>
                                                                <div>
                                                                    <strong><?php echo $item->delivery_location_name; ?></strong>
                                                                    <?php if(!empty($item->delivery_address_line_01) && $item->delivery_address_line_01 != '-'): ?>
                                                                        <br><small class="text-muted"><?php echo $item->delivery_address_line_01; ?></small>
                                                                    <?php endif; ?>
                                                                    <?php if(!empty($item->delivery_city) && $item->delivery_city != '-'): ?>
                                                                        <br><small class="text-muted"><?php echo $item->delivery_city; ?></small>
                                                                    <?php endif; ?>
                                                                </div>
                                                            <?php else: ?>
                                                                <span class="text-muted">Not specified</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?php 
                                                            $item_status = '';
                                                            switch($item->status) {
                                                                case 1: $item_status = '<span class="badge badge-success">Active</span>'; break;
                                                                case 2: $item_status = '<span class="badge badge-info">Dispatched</span>'; break;
                                                                case 3: $item_status = '<span class="badge badge-warning">In Transit</span>'; break;
                                                                case 4: $item_status = '<span class="badge badge-primary">Delivered</span>'; break;
                                                                case 5: $item_status = '<span class="badge badge-danger">Cancelled</span>'; break;
                                                                default: $item_status = '<span class="badge badge-secondary">Active</span>';
                                                            }
                                                            echo $item_status;
                                                            ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="7" class="text-center text-muted py-4">
                                                        <i class="fas fa-box-open fa-2x mb-3"></i><br>
                                                        No items found in this dispatch
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                        <?php if(!empty($dispatch->items)): ?>
                                        <tfoot class="thead-light">
                                            <tr>
                                                <td colspan="3" class="text-right font-weight-bold">TOTALS:</td>
                                                <td class="text-center font-weight-bold">
                                                    <span class="badge badge-primary" style="font-size: 1.1em;">
                                                        <?php echo $dispatch->total_qty; ?>
                                                    </span>
                                                </td>
                                                <td colspan="3"></td>
                                            </tr>
                                        </tfoot>
                                        <?php endif; ?>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Remarks and Additional Information -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-sticky-note mr-2"></i>Remarks</h6>
                                    </div>
                                    <div class="card-body">
                                        <?php if(!empty($dispatch->remarks)): ?>
                                            <p class="mb-0"><?php echo nl2br(htmlspecialchars($dispatch->remarks)); ?></p>
                                        <?php else: ?>
                                            <p class="text-muted mb-0"><i>No remarks added</i></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-history mr-2"></i>Audit Information</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p class="mb-1"><strong>Created Date:</strong></p>
                                                <p class="mb-3"><?php echo date('Y-m-d H:i:s', strtotime($dispatch->insertdatetime)); ?></p>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="mb-1"><strong>Last Updated:</strong></p>
                                                <p class="mb-3">
                                                    <?php if(!empty($dispatch->updatedatetime)): ?>
                                                        <?php echo date('Y-m-d H:i:s', strtotime($dispatch->updatedatetime)); ?>
                                                    <?php else: ?>
                                                        <span class="text-muted">Not updated</span>
                                                    <?php endif; ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <div class="btn-group" role="group">
                                            <a href="<?php echo base_url(); ?>Dispatch/DispatchList" class="btn btn-secondary">
                                                <i class="fas fa-arrow-left mr-1"></i> Back to List
                                            </a>
                                            <a href="<?php echo base_url(); ?>Dispatch/EditDispatch/<?php echo $dispatch->idtbl_dispatch_master; ?>" class="btn btn-warning ml-2">
                                                <i class="fas fa-edit mr-1"></i> Edit Dispatch
                                            </a>
                                            <?php if($dispatch->status == 1 || $dispatch->status == 2): ?>
                                            <a href="<?php echo base_url(); ?>Dispatch/PrintAdviceNote/<?php echo $dispatch->idtbl_dispatch_master; ?>" class="btn btn-info ml-2" target="_blank">
                                                <i class="fas fa-file-pdf mr-1"></i> Print Advice Note
                                            </a>
                                            <?php endif; ?>
                                            <?php if($dispatch->status == 4 || $dispatch->status == 5): ?>
                                            <a href="<?php echo base_url(); ?>Dispatch/PrintDeliveryNote/<?php echo $dispatch->idtbl_dispatch_master; ?>" class="btn btn-success ml-2" target="_blank">
                                                <i class="fas fa-file-alt mr-1"></i> Print Delivery Note
                                            </a>
                                            <?php endif; ?>
                                            <?php if($dispatch->status != 7): ?>
                                            <button type="button" class="btn btn-danger ml-2" onclick="deleteDispatch(<?php echo $dispatch->idtbl_dispatch_master; ?>)">
                                                <i class="fas fa-trash mr-1"></i> Delete
                                            </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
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

<?php include "include/footerscripts.php"; ?>

<!-- SweetAlert2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function deleteDispatch(dispatchId) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this! This dispatch will be marked as deleted.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?php echo base_url(); ?>Dispatch/DeleteDispatch',
                type: 'POST',
                data: { dispatch_id: dispatchId },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            title: 'Deleted!',
                            text: 'Dispatch has been deleted successfully.',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            window.location.href = '<?php echo base_url(); ?>Dispatch/DispatchList';
                        });
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: response.message || 'Failed to delete dispatch.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        title: 'Error!',
                        text: 'An error occurred while deleting the dispatch.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        }
    });
}

function updateDispatchStatus(dispatchId, newStatus) {
    let statusText = '';
    let statusColor = '';
    
    switch(newStatus) {
        case 1: statusText = 'Active'; statusColor = '#007bff'; break;
        case 2: statusText = 'In Process'; statusColor = '#17a2b8'; break;
        case 4: statusText = 'Dispatched'; statusColor = '#ffc107'; break;
        case 5: statusText = 'Delivered'; statusColor = '#28a745'; break;
        case 6: statusText = 'Cancelled'; statusColor = '#dc3545'; break;
    }
    
    Swal.fire({
        title: 'Update Status?',
        html: `Are you sure you want to change status to <span style="color:${statusColor}; font-weight:bold">${statusText}</span>?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: statusColor,
        cancelButtonColor: '#6c757d',
        confirmButtonText: `Yes, change to ${statusText}`,
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?php echo base_url(); ?>Dispatch/UpdateDispatchStatus',
                type: 'POST',
                data: { 
                    dispatch_id: dispatchId,
                    status: newStatus
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            title: 'Updated!',
                            text: `Status changed to ${statusText} successfully.`,
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: response.message || 'Failed to update status.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        title: 'Error!',
                        text: 'An error occurred while updating status.',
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
.card-title {
    font-size: 1rem;
    font-weight: 600;
}
.badge {
    font-size: 0.85em;
    padding: 0.4em 0.8em;
}
.table th {
    background-color: #f8f9fa;
    font-weight: 600;
    border-bottom: 2px solid #dee2e6;
}
.table td {
    vertical-align: middle;
}
.btn-group .btn {
    border-radius: 0.25rem;
}
.btn-group .btn:not(:last-child) {
    border-top-right-radius: 0;
    border-bottom-right-radius: 0;
}
.btn-group .btn:not(:first-child) {
    border-top-left-radius: 0;
    border-bottom-left-radius: 0;
    margin-left: -1px;
}
.table-hover tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.05);
}
.card.bg-light {
    border-left: 4px solid #007bff;
}
.card.bg-primary {
    border: none;
    box-shadow: 0 4px 6px rgba(0, 123, 255, 0.1);
}
.card.bg-success {
    border: none;
    box-shadow: 0 4px 6px rgba(40, 167, 69, 0.1);
}
.card.bg-info {
    border: none;
    box-shadow: 0 4px 6px rgba(23, 162, 184, 0.1);
}
.card.bg-warning {
    border: none;
    box-shadow: 0 4px 6px rgba(255, 193, 7, 0.1);
}
.text-muted {
    color: #6c757d !important;
}
.table-sm td, .table-sm th {
    padding: 0.75rem;
}
.table tfoot {
    background-color: #f8f9fa;
    font-weight: bold;
}
.page-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}
.page-header .page-header-title {
    color: white;
}
.page-header .small.text-muted {
    color: rgba(255, 255, 255, 0.8) !important;
}
.page-header-icon {
    color: rgba(255, 255, 255, 0.8);
}

@media (max-width: 768px) {
    .btn-group {
        display: flex;
        flex-direction: column;
        width: 100%;
    }
    .btn-group .btn {
        width: 100%;
        margin-bottom: 5px;
        border-radius: 0.25rem !important;
        margin-left: 0 !important;
    }
    .btn-group .btn:not(:last-child) {
        margin-right: 0;
    }
    .card-body .row > div[class*="col-"] {
        margin-bottom: 15px;
    }
    .table-responsive {
        font-size: 0.85rem;
    }
}
</style>

<?php include "include/footer.php"; ?>
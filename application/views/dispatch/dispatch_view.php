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
                            <div class="page-header-icon"><i class="fas fa-eye"></i></div>
                            <span>📄 Dispatch Details - <?php echo $dispatch['dispatch_no']; ?></span>
                        </h1>
                        <div class="page-header-actions">
                            <a href="<?php echo base_url(); ?>Dispatch/DispatchManagement" 
                               class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Back to List
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-body p-2">
                        <!-- Dispatch Header -->
                        <div class="row mb-3">
                            <div class="col-md-8">
                                <h5 class="text-primary">
                                    <i class="fas fa-truck-loading"></i> 
                                    Dispatch Information
                                </h5>
                            </div>
                            <div class="col-md-4 text-right">
                                <?php if($menuaccess['editcheck'] == 1): ?>
                                <button type="button" class="btn btn-warning btn-sm" 
                                        data-toggle="modal" data-target="#editDateModal">
                                    <i class="fas fa-calendar-alt"></i> Edit Date
                                </button>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Dispatch Details -->
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <th width="40%">Dispatch No:</th>
                                        <td><?php echo $dispatch['dispatch_no']; ?></td>
                                    </tr>
                                    <tr>
                                        <th>Dispatch Date:</th>
                                        <td>
                                            <span id="dispatchDateDisplay">
                                                <?php echo date('Y-m-d', strtotime($dispatch['dispatch_date'])); ?>
                                            </span>
                                            <?php if($dispatch['date_status'] == 2): ?>
                                            <span class="badge badge-warning ml-2">Changed</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Customer:</th>
                                        <td><?php echo $dispatch['customer_name']; ?></td>
                                    </tr>
                                    <tr>
                                        <th>Contact Person:</th>
                                        <td><?php echo $dispatch['contact_person']; ?></td>
                                    </tr>
                                    <tr>
                                        <th>Phone:</th>
                                        <td><?php echo $dispatch['phone']; ?></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <th width="40%">Vehicle No:</th>
                                        <td><?php echo $dispatch['vehicle_no']; ?></td>
                                    </tr>
                                    <tr>
                                        <th>Driver Name:</th>
                                        <td><?php echo $dispatch['driver_name']; ?></td>
                                    </tr>
                                    <tr>
                                        <th>Total Pallets:</th>
                                        <td><?php echo $dispatch['total_pallets']; ?></td>
                                    </tr>
                                    <tr>
                                        <th>Total Quantity:</th>
                                        <td><?php echo $dispatch['total_qty']; ?></td>
                                    </tr>
                                    <tr>
                                        <th>Status:</th>
                                        <td>
                                            <?php 
                                            $status_labels = [
                                                1 => '<span class="badge badge-primary">Active</span>',
                                                2 => '<span class="badge badge-info">In Process</span>',
                                                3 => '<span class="badge badge-success">Invoiced</span>',
                                                4 => '<span class="badge badge-warning">Dispatched</span>',
                                                5 => '<span class="badge badge-success">Delivered</span>',
                                                6 => '<span class="badge badge-danger">Cancelled</span>',
                                                7 => '<span class="badge badge-secondary">Deleted</span>'
                                            ];
                                            echo isset($status_labels[$dispatch['status']]) ? 
                                                $status_labels[$dispatch['status']] : 
                                                '<span class="badge badge-secondary">Unknown</span>';
                                            ?>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        
                        <!-- Remarks -->
                        <?php if(!empty($dispatch['remarks'])): ?>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="alert alert-info py-2">
                                    <strong><i class="fas fa-comment"></i> Remarks:</strong> 
                                    <?php echo $dispatch['remarks']; ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Dispatch Items -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h5 class="text-success">
                                    <i class="fas fa-pallet"></i> 
                                    Dispatch Items
                                </h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th>#</th>
                                                <th>Pallet/Size</th>
                                                <th>Stock Location</th>
                                                <th>Delivery Location</th>
                                                <th class="text-center">Quantity</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $counter = 1;
                                            foreach($dispatch_items as $item): 
                                            ?>
                                            <tr>
                                                <td><?php echo $counter++; ?></td>
                                                <td>
                                                    <strong><?php echo $item['pallet_name']; ?></strong><br>
                                                    <small class="text-muted">
                                                        <?php echo $item['length'] . '×' . $item['width']; ?>
                                                    </small>
                                                </td>
                                                <td><?php echo $item['stock_location']; ?></td>
                                                <td><?php echo $item['delivery_location']; ?></td>
                                                <td class="text-center">
                                                    <span class="badge badge-primary">
                                                        <?php echo $item['quantity']; ?>
                                                    </span>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Stock History -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header bg-secondary text-white py-2">
                                        <i class="fas fa-history"></i> Stock History
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-striped" id="stockHistoryTable">
                                                <thead>
                                                    <tr>
                                                        <th>Date & Time</th>
                                                        <th>Pallet</th>
                                                        <th>Location</th>
                                                        <th>Qty Before</th>
                                                        <th>Qty Dispatched</th>
                                                        <th>Qty After</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <!-- Will be loaded via AJAX -->
                                                </tbody>
                                            </table>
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

<!-- Edit Date Modal -->
<div class="modal fade" id="editDateModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title">
                    <i class="fas fa-calendar-alt"></i> Edit Dispatch Date
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editDateForm">
                    <div class="form-group">
                        <label class="font-weight-bold">Current Date:</label>
                        <p class="form-control-static">
                            <?php echo date('Y-m-d', strtotime($dispatch['dispatch_date'])); ?>
                        </p>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">New Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" 
                               name="new_date" id="new_date" required 
                               value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Remarks <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="remarks" id="remarks" 
                                  rows="3" required 
                                  placeholder="Reason for date change"></textarea>
                    </div>
                    <input type="hidden" name="dispatch_id" 
                           value="<?php echo $dispatch['idtbl_dispatch_master']; ?>">
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning" id="saveDateChange">
                    <i class="fas fa-save"></i> Save Changes
                </button>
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
        // Load stock history
        loadStockHistory();
        
        function loadStockHistory() {
            $.ajax({
                url: '<?php echo base_url(); ?>Dispatch/GetDispatchStockHistory',
                type: 'POST',
                data: { 
                    dispatch_master_id: <?php echo $dispatch['idtbl_dispatch_master']; ?> 
                },
                dataType: 'json',
                success: function(response) {
                    const tbody = $('#stockHistoryTable tbody');
                    tbody.empty();
                    
                    if(response.length > 0) {
                        response.forEach(function(history) {
                            const date = new Date(history.insertdatetime);
                            const formattedDate = date.toLocaleDateString() + ' ' + 
                                                 date.toLocaleTimeString();
                            
                            tbody.append(`
                                <tr>
                                    <td>${formattedDate}</td>
                                    <td>${history.pallet_name}</td>
                                    <td>${history.location_name}</td>
                                    <td class="text-center">${history.qty_before}</td>
                                    <td class="text-center text-danger">-${history.qty_dispatched}</td>
                                    <td class="text-center">${history.qty_after}</td>
                                    <td>
                                        <span class="badge badge-${history.action_type === 'DISPATCH' ? 'primary' : 'warning'}">
                                            ${history.action_type}
                                        </span>
                                    </td>
                                </tr>
                            `);
                        });
                    } else {
                        tbody.append(`
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    No stock history found
                                </td>
                            </tr>
                        `);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Failed to load stock history:', error);
                }
            });
        }
        
        // Save date change
        $('#saveDateChange').click(function() {
            const formData = $('#editDateForm').serializeArray();
            
            // Validate
            if(!formData.find(f => f.name === 'new_date').value) {
                Swal.fire({
                    icon: 'error',
                    title: 'Date Required',
                    text: 'Please select a new date'
                });
                return;
            }
            
            if(!formData.find(f => f.name === 'remarks').value) {
                Swal.fire({
                    icon: 'error',
                    title: 'Remarks Required',
                    text: 'Please provide a reason for the date change'
                });
                return;
            }
            
            Swal.fire({
                title: 'Confirm Date Change?',
                html: `
                    <div class="text-left">
                        <p><strong>Old Date:</strong> <?php echo date('Y-m-d', strtotime($dispatch['dispatch_date'])); ?></p>
                        <p><strong>New Date:</strong> ${$('#new_date').val()}</p>
                        <p><strong>Remarks:</strong> ${$('#remarks').val()}</p>
                        <p class="text-warning"><i class="fas fa-exclamation-triangle"></i> 
                        This will also update related delivery order dates.</p>
                    </div>
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f59e0b',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, change it!',
                cancelButtonText: 'Cancel',
                width: '500px'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?php echo base_url(); ?>Dispatch/EditDispatchDate',
                        type: 'POST',
                        data: formData,
                        dataType: 'json',
                        beforeSend: function() {
                            $('#saveDateChange').prop('disabled', true).html(
                                '<span class="spinner-border spinner-border-sm" role="status"></span> Saving...'
                            );
                        },
                        success: function(response) {
                            $('#saveDateChange').prop('disabled', false).html(
                                '<i class="fas fa-save"></i> Save Changes'
                            );
                            
                            if(response.status === 'success') {
                                Swal.fire({
                                    title: 'Success!',
                                    text: response.message,
                                    icon: 'success',
                                    confirmButtonColor: '#3085d6'
                                }).then(() => {
                                    // Update display
                                    $('#dispatchDateDisplay').text($('#new_date').val());
                                    $('#editDateModal').modal('hide');
                                    $('#editDateForm')[0].reset();
                                    
                                    // Show changed badge
                                    $('#dispatchDateDisplay').after(
                                        ' <span class="badge badge-warning ml-2">Changed</span>'
                                    );
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: response.message
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            $('#saveDateChange').prop('disabled', false).html(
                                '<i class="fas fa-save"></i> Save Changes'
                            );
                            
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Failed to update date: ' + error
                            });
                        }
                    });
                }
            });
        });
        
        // Reset modal on close
        $('#editDateModal').on('hidden.bs.modal', function() {
            $('#editDateForm')[0].reset();
        });
    });
</script>

<?php include "include/footer.php"; ?>
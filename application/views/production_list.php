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
                            <div class="page-header-icon"><i data-feather="list"></i></div>
                            <span>Finished Production List</span>
                        </h1>
                        <div class="small text-muted mt-1">
                            <i class="fas fa-history"></i> View all production records
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white py-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">
                                <i class="fas fa-table mr-2"></i>PRODUCTION RECORDS
                            </h6>
                            <div>
                                <button type="button" class="btn btn-success btn-sm" id="refreshTable" title="Refresh">
                                    <i class="fas fa-sync-alt mr-1"></i> Refresh
                                </button>
                                <a href="<?php echo base_url(); ?>Production/ProductionEntry" class="btn btn-warning btn-sm ml-2">
                                    <i class="fas fa-plus mr-1"></i> New Production
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-2">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-sm" id="productionTable" width="100%">
                                <thead class="thead-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Production ID</th>
                                        <th>Date</th>
                                        <th>Employee</th>
                                        <th>Pallet Type</th>
                                        <th>Location</th>
                                        <th>Qty</th>
                                        <th>Status</th>
                                        <th>Created Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Data will be loaded via AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <?php include "include/footerbar.php"; ?>
    </div>
</div>

<!-- View Production Modal -->
<div class="modal fade" id="viewProductionModal" tabindex="-1" role="dialog" aria-labelledby="viewProductionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="viewProductionModalLabel">
                    <i class="fas fa-eye mr-2"></i>View Production Details
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="viewProductionContent">
                    <!-- Content will be loaded via AJAX -->
                    <div class="text-center">
                        <div class="spinner-border text-info" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        <p class="mt-2">Loading production details...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Production Modal -->
<div class="modal fade" id="editProductionModal" tabindex="-1" role="dialog" aria-labelledby="editProductionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editProductionModalLabel">
                    <i class="fas fa-edit mr-2"></i>Edit Production
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editProductionForm" method="post">
                <div class="modal-body">
                    <input type="hidden" id="edit_id" name="edit_id">
                    <input type="hidden" id="edit_production_id" name="production_id">
                    
                    <!-- Production ID Display (Readonly) -->
                    <div class="form-group row mb-3">
                        <label class="col-md-4 col-form-label text-md-right font-weight-bold">
                            Production ID: 
                        </label>
                        <div class="col-md-8">
                            <input type="text" class="form-control bg-light" id="display_production_id" readonly>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_production_date" class="font-weight-bold">Production Date: <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="edit_production_date" name="edit_production_date" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_employee_id" class="font-weight-bold">Employee: <span class="text-danger">*</span></label>
                                <select class="form-control" id="edit_employee_id" name="edit_employee_id" required>
                                    <option value="">Select Employee</option>
                                    <?php foreach($employees->result() as $employee): ?>
                                        <option value="<?php echo $employee->idtbl_employee_master; ?>">
                                            <?php echo $employee->employee_name; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_pallet_type_id" class="font-weight-bold">Pallet Type: <span class="text-danger">*</span></label>
                                <select class="form-control" id="edit_pallet_type_id" name="edit_pallet_type_id" required>
                                    <option value="">Select Pallet Type</option>
                                    <?php foreach($pallettypes->result() as $pallettype): ?>
                                        <option value="<?php echo $pallettype->idtbl_pallet_types; ?>" data-length="<?php echo $pallettype->length; ?>" data-width="<?php echo $pallettype->width; ?>">
                                            <?php echo $pallettype->pallet_name; ?> (<?php echo $pallettype->length; ?>×<?php echo $pallettype->width; ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_location_id" class="font-weight-bold">Location: <span class="text-danger">*</span></label>
                                <select class="form-control" id="edit_location_id" name="edit_location_id" required>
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
                                <label for="edit_pallet_qty" class="font-weight-bold">Quantity: <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="edit_pallet_qty" name="edit_pallet_qty" min="1" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_status" class="font-weight-bold">Status: <span class="text-danger">*</span></label>
                                <select class="form-control" id="edit_status" name="edit_status" required>
                                    <option value="1">Active</option>
                                    <option value="2">Completed</option>
                                    <option value="3">Cancelled</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary" id="updateProductionBtn">
                        <i class="fas fa-save mr-1"></i> Update Production
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Status Change Modal -->
<div class="modal fade" id="statusChangeModal" tabindex="-1" role="dialog" aria-labelledby="statusChangeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title" id="statusChangeModalLabel">
                    <i class="fas fa-exchange-alt mr-2"></i>Change Status
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="status_change_id">
                <input type="hidden" id="status_change_production_id">
                
                <div class="text-center">
                    <i class="fas fa-exchange-alt fa-3x text-warning mb-3"></i>
                    <h5 class="font-weight-bold">Change Production Status</h5>
                    <p class="text-muted">Select new status for production:</p>
                    <div class="text-left mb-3">
                        <p><strong>Production ID:</strong> <span id="status_production_id_display" class="text-primary"></span></p>
                        <p><strong>Current Status:</strong> <span id="current_status_display" class="badge"></span></p>
                    </div>
                    
                    <div class="form-group">
                        <label class="font-weight-bold">New Status:</label>
                        <select class="form-control" id="new_status">
                            <option value="1">Active</option>
                            <option value="2">Completed</option>
                            <option value="3">Cancelled</option>
                        </select>
                    </div>
                    
                    <div class="alert alert-info p-2 mt-3">
                        <i class="fas fa-info-circle"></i> 
                        Changing status will update the production record.
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Cancel
                </button>
                <button type="button" class="btn btn-warning" onclick="confirmStatusChange()">
                    <i class="fas fa-sync-alt mr-1"></i> Update Status
                </button>
            </div>
        </div>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>

<!-- DataTables CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.bootstrap4.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap4.min.css"/>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.9/js/responsive.bootstrap4.min.js"></script>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // Initialize DataTable
    initializeDataTable();
    
    // Edit form submission
    $('#editProductionForm').on('submit', function(e) {
        e.preventDefault();
        updateProduction();
    });
    
    // Refresh table button
    $('#refreshTable').on('click', function() {
        productionTable.ajax.reload();
        showSuccessToast('Table refreshed successfully!');
    });
});

// Global variable for DataTable
var productionTable;

function initializeDataTable() {
    productionTable = $('#productionTable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "<?php echo base_url(); ?>Production/GetProductionList",
            "type": "POST",
            "dataSrc": function (json) {
                console.log("DataTable Response:", json);
                return json.data;
            },
            "error": function(xhr, error, thrown) {
                console.error("DataTable Error:", xhr, error, thrown);
                showErrorToast('Error loading data. Please try again.');
            }
        },
        "columns": [
            {"data": "idtbl_finished_pallet_inventory", "visible": false},
            {
                "data": "production_id", 
                "render": function(data, type, row) {
                    return `<span class="font-weight-bold text-primary">${data}</span>`;
                }
            },
            {"data": "production_date"},
            {"data": "employee_name"},
            {"data": "pallet_name"},
            {"data": "location_name"},
            {
                "data": "pallet_qty", 
                "className": "text-center",
                "render": function(data, type, row) {
                    return `<span class="badge badge-primary p-2">${data}</span>`;
                }
            },
            {
                "data": "status", 
                "render": function(data, type, row) {
                    return data; // Already formatted in model
                },
                "className": "text-center"
            },
            {"data": "insertdatetime"},
            {
                "data": null, 
                "render": function(data, type, row) {
                    return `
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-info btn-sm" onclick="viewProduction(${row.idtbl_finished_pallet_inventory})" title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button type="button" class="btn btn-warning btn-sm" onclick="editProduction(${row.idtbl_finished_pallet_inventory})" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-secondary btn-sm" onclick="changeStatus(${row.idtbl_finished_pallet_inventory}, '${row.production_id}', ${row.raw_status})" title="Change Status">
                                <i class="fas fa-exchange-alt"></i>
                            </button>
                            <button type="button" class="btn btn-danger btn-sm" onclick="deleteProduction(${row.idtbl_finished_pallet_inventory}, '${row.production_id}')" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    `;
                },
                "orderable": false,
                "className": "text-center"
            }
        ],
        "order": [[0, "desc"]],
        "pageLength": 25,
        "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "dom": '<"row"<"col-md-6"B><"col-md-6"f>>rt<"row"<"col-md-6"l><"col-md-6"p>>',
        "buttons": [
            {
                extend: 'copy',
                className: 'btn btn-sm btn-secondary',
                text: '<i class="fas fa-copy mr-1"></i> Copy',
                exportOptions: {
                    columns: [1, 2, 3, 4, 5, 6, 7, 8]
                }
            },
            {
                extend: 'excel',
                className: 'btn btn-sm btn-success',
                text: '<i class="fas fa-file-excel mr-1"></i> Excel',
                exportOptions: {
                    columns: [1, 2, 3, 4, 5, 6, 7, 8]
                }
            },
            {
                extend: 'pdf',
                className: 'btn btn-sm btn-danger',
                text: '<i class="fas fa-file-pdf mr-1"></i> PDF',
                exportOptions: {
                    columns: [1, 2, 3, 4, 5, 6, 7, 8]
                }
            },
            {
                extend: 'print',
                className: 'btn btn-sm btn-info',
                text: '<i class="fas fa-print mr-1"></i> Print',
                exportOptions: {
                    columns: [1, 2, 3, 4, 5, 6, 7, 8]
                }
            }
        ],
        "responsive": true,
        "language": {
            "emptyTable": "No production records found",
            "search": "Search:",
            "lengthMenu": "Show _MENU_ records",
            "info": "Showing _START_ to _END_ of _TOTAL_ records",
            "infoEmpty": "Showing 0 to 0 of 0 records",
            "infoFiltered": "(filtered from _MAX_ total records)",
            "paginate": {
                "first": "First",
                "last": "Last",
                "next": "Next",
                "previous": "Previous"
            },
            "processing": '<div class="spinner-border spinner-border-sm text-primary" role="status"><span class="sr-only">Loading...</span></div> Loading...'
        }
    });
    
    // Add custom search input
    $('#productionTable_filter input').addClass('form-control form-control-sm');
    $('#productionTable_filter input').attr('placeholder', 'Search production...');
}

function getStatusText(status) {
    switch(parseInt(status)) {
        case 1: return 'Active';
        case 2: return 'Completed';
        case 3: return 'Cancelled';
        case 4: return 'Deleted';
        default: return 'Unknown';
    }
}

function viewProduction(id) {
    console.log("Viewing production ID:", id);
    
    $.ajax({
        url: '<?php echo base_url(); ?>Production/GetProductionById',
        type: 'POST',
        data: { 
            id: id,
            action: 'view'
        },
        dataType: 'json',
        beforeSend: function() {
            // Show loading in modal
            $('#viewProductionContent').html(`
                <div class="text-center">
                    <div class="spinner-border text-info" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-2">Loading production details...</p>
                </div>
            `);
            $('#viewProductionModal').modal('show');
        },
        success: function(response) {
            console.log("View response:", response);
            
            if (response.success) {
                var production = response.data;
                
                // Get status badge
                var statusBadge = '';
                switch(parseInt(production.status)) {
                    case 1: statusBadge = '<span class="badge badge-success">Active</span>'; break;
                    case 2: statusBadge = '<span class="badge badge-info">Completed</span>'; break;
                    case 3: statusBadge = '<span class="badge badge-danger">Cancelled</span>'; break;
                    case 4: statusBadge = '<span class="badge badge-secondary">Deleted</span>'; break;
                    default: statusBadge = '<span class="badge badge-secondary">Unknown</span>';
                }
                
                // Format the content
                var content = `
                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-item mb-3">
                                <h6 class="text-muted mb-1"><i class="fas fa-id-badge mr-2"></i>Production ID</h6>
                                <h5 class="font-weight-bold text-primary">${production.production_id}</h5>
                            </div>
                            
                            <div class="detail-item mb-3">
                                <h6 class="text-muted mb-1"><i class="fas fa-calendar-alt mr-2"></i>Production Date</h6>
                                <h5>${production.production_date}</h5>
                            </div>
                            
                            <div class="detail-item mb-3">
                                <h6 class="text-muted mb-1"><i class="fas fa-user mr-2"></i>Employee</h6>
                                <h5>${production.employee_name}</h5>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="detail-item mb-3">
                                <h6 class="text-muted mb-1"><i class="fas fa-pallet mr-2"></i>Pallet Type</h6>
                                <h5>${production.pallet_name} (${production.length}×${production.width})</h5>
                            </div>
                            
                            <div class="detail-item mb-3">
                                <h6 class="text-muted mb-1"><i class="fas fa-map-marker-alt mr-2"></i>Location</h6>
                                <h5>${production.location_name || 'Not Assigned'}</h5>
                            </div>
                            
                            <div class="detail-item mb-3">
                                <h6 class="text-muted mb-1"><i class="fas fa-boxes mr-2"></i>Quantity</h6>
                                <h5><span class="badge badge-primary p-2">${production.pallet_qty} Pallets</span></h5>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="card border-info">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0"><i class="fas fa-info-circle mr-2"></i>Status Information</h6>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="mb-0">Current Status: ${statusBadge}</h5>
                                            <small class="text-muted">Last Updated: ${production.updatedatetime}</small>
                                        </div>
                                        <div>
                                            <small class="text-muted">Created: ${production.insertdatetime}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="card border-secondary">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0"><i class="fas fa-database mr-2"></i>System Information</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <small class="text-muted">Record ID:</small>
                                            <p class="mb-2">${production.idtbl_finished_pallet_inventory}</p>
                                        </div>
                                        <div class="col-md-4">
                                            <small class="text-muted">Insert Date:</small>
                                            <p class="mb-2">${production.insertdatetime}</p>
                                        </div>
                                        <div class="col-md-4">
                                            <small class="text-muted">Update Date:</small>
                                            <p class="mb-2">${production.updatedatetime}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                
                $('#viewProductionContent').html(content);
                $('#viewProductionModalLabel').html('<i class="fas fa-eye mr-2"></i>View Production - ' + production.production_id);
                
            } else {
                $('#viewProductionContent').html(`
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        ${response.message || 'Production record not found!'}
                    </div>
                `);
            }
        },
        error: function(xhr, status, error) {
            console.error("View error:", xhr.responseText);
            $('#viewProductionContent').html(`
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Error loading production details. Please try again.
                </div>
            `);
        }
    });
}

function editProduction(id) {
    console.log("Editing production ID:", id);
    
    $.ajax({
        url: '<?php echo base_url(); ?>Production/GetProductionById',
        type: 'POST',
        data: { 
            id: id,
            action: 'edit'
        },
        dataType: 'json',
        beforeSend: function() {
            Swal.fire({
                title: 'Loading...',
                text: 'Fetching production details',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading()
                }
            });
        },
        success: function(response) {
            console.log("Edit response:", response);
            Swal.close();
            
            if (response.success) {
                var production = response.data;
                
                // Fill form fields
                $('#edit_id').val(production.idtbl_finished_pallet_inventory);
                $('#edit_production_id').val(production.production_id);
                $('#display_production_id').val(production.production_id);
                $('#edit_production_date').val(production.production_date);
                $('#edit_employee_id').val(production.employee_id);
                $('#edit_pallet_type_id').val(production.pallet_type_id);
                $('#edit_location_id').val(production.location_id || '');
                $('#edit_pallet_qty').val(production.pallet_qty);
                $('#edit_status').val(production.status);
                
                // Show modal
                $('#editProductionModal').modal('show');
                
                // Update modal title
                $('#editProductionModalLabel').html('<i class="fas fa-edit mr-2"></i>Edit Production - ' + production.production_id);
                
                showSuccessToast('Production details loaded successfully!');
            } else {
                showErrorToast(response.message || 'Failed to load production details!');
            }
        },
        error: function(xhr, status, error) {
            Swal.close();
            console.error("Edit error:", xhr.responseText);
            showErrorToast('Error loading production details. Please try again.');
        }
    });
}

function updateProduction() {
    // Validate form
    if (!$('#edit_production_date').val()) {
        showErrorToast('Production date is required!');
        return;
    }
    if (!$('#edit_employee_id').val()) {
        showErrorToast('Employee is required!');
        return;
    }
    if (!$('#edit_pallet_type_id').val()) {
        showErrorToast('Pallet type is required!');
        return;
    }
    if (!$('#edit_location_id').val()) {
        showErrorToast('Location is required!');
        return;
    }
    if (!$('#edit_pallet_qty').val() || $('#edit_pallet_qty').val() < 1) {
        showErrorToast('Valid quantity is required!');
        return;
    }
    if (!$('#edit_status').val()) {
        showErrorToast('Status is required!');
        return;
    }
    
    var formData = new FormData($('#editProductionForm')[0]);
    var updateBtn = $('#updateProductionBtn');
    var originalText = updateBtn.html();
    
    updateBtn.html('<i class="fas fa-spinner fa-spin mr-1"></i> Updating...').prop('disabled', true);
    
    $.ajax({
        url: '<?php echo base_url(); ?>Production/UpdateProduction',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        beforeSend: function() {
            Swal.fire({
                title: 'Updating...',
                text: 'Please wait while we update the production',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading()
                }
            });
        },
        success: function(response) {
            console.log("Update response:", response);
            Swal.close();
            updateBtn.html(originalText).prop('disabled', false);
            
            if (response.success) {
                showSuccessToast(response.message);
                $('#editProductionModal').modal('hide');
                productionTable.ajax.reload();
            } else {
                showErrorToast(response.message || 'Failed to update production!');
            }
        },
        error: function(xhr, status, error) {
            console.error("Update error:", xhr.responseText);
            Swal.close();
            updateBtn.html(originalText).prop('disabled', false);
            showErrorToast('Server error! Please try again.');
        }
    });
}

function changeStatus(id, production_id, current_status) {
    console.log("Change status:", id, production_id, current_status);
    
    // Set values in modal
    $('#status_change_id').val(id);
    $('#status_change_production_id').val(production_id);
    $('#status_production_id_display').text(production_id);
    
    // Show current status
    var currentStatusText = getStatusText(current_status);
    var currentStatusBadge = '';
    switch(parseInt(current_status)) {
        case 1: currentStatusBadge = '<span class="badge badge-success">Active</span>'; break;
        case 2: currentStatusBadge = '<span class="badge badge-info">Completed</span>'; break;
        case 3: currentStatusBadge = '<span class="badge badge-danger">Cancelled</span>'; break;
        case 4: currentStatusBadge = '<span class="badge badge-secondary">Deleted</span>'; break;
        default: currentStatusBadge = '<span class="badge badge-secondary">Unknown</span>';
    }
    
    $('#current_status_display').html(currentStatusBadge);
    $('#current_status_display').attr('title', currentStatusText);
    
    // Set current status in dropdown
    $('#new_status').val(current_status);
    
    // Show modal
    $('#statusChangeModal').modal('show');
}

function confirmStatusChange() {
    var id = $('#status_change_id').val();
    var production_id = $('#status_change_production_id').val();
    var new_status = $('#new_status').val();
    
    if (!id || !production_id || !new_status) {
        showErrorToast('Required information is missing!');
        return;
    }
    
    Swal.fire({
        title: 'Update Status?',
        html: `
            <div class="text-left">
                <p><strong>Production ID:</strong> ${production_id}</p>
                <p><strong>New Status:</strong> ${getStatusText(new_status)}</p>
                <div class="alert alert-info p-2 mt-2">
                    <i class="fas fa-info-circle"></i> 
                    This will update the production status.
                </div>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Update Status',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33'
    }).then((result) => {
        if (result.isConfirmed) {
            updateProductionStatus(id, production_id, new_status);
        }
    });
}

function updateProductionStatus(id, production_id, status) {
    $.ajax({
        url: '<?php echo base_url(); ?>Production/UpdateProductionStatus',
        type: 'POST',
        data: { 
            id: id,
            production_id: production_id,
            status: status
        },
        dataType: 'json',
        beforeSend: function() {
            Swal.fire({
                title: 'Updating Status...',
                text: 'Please wait',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading()
                }
            });
        },
        success: function(response) {
            Swal.close();
            
            if (response.success) {
                showSuccessToast(response.message);
                $('#statusChangeModal').modal('hide');
                productionTable.ajax.reload();
            } else {
                showErrorToast(response.message || 'Failed to update status!');
            }
        },
        error: function(xhr, status, error) {
            Swal.close();
            showErrorToast('Error updating status. Please try again.');
        }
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
                <div class="alert alert-warning p-2 mt-2">
                    <i class="fas fa-info-circle"></i> 
                    Deleting production will also remove the finished pallets from inventory.
                </div>
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel',
        reverseButtons: true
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
                        showSuccessToast(response.message);
                        productionTable.ajax.reload();
                    } else {
                        showErrorToast(response.message || 'Failed to delete production!');
                    }
                },
                error: function(xhr, status, error) {
                    showErrorToast('Error deleting production. Please try again.');
                }
            });
        }
    });
}

// Utility functions
function showSuccessToast(message) {
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: message,
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });
}

function showErrorToast(message) {
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'error',
        title: message,
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });
}

// Export functions
function exportToExcel() {
    productionTable.button('.buttons-excel').trigger();
}

function exportToPDF() {
    productionTable.button('.buttons-pdf').trigger();
}

function printTable() {
    productionTable.button('.buttons-print').trigger();
}
</script>

<style>
.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter,
.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate {
    padding: 8px;
}

.dataTables_wrapper .dataTables_filter input {
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    padding: 0.375rem 0.75rem;
}

table.dataTable thead th, table.dataTable thead td {
    border-bottom: 2px solid #dee2e6;
    font-weight: 600;
}

table.dataTable tbody th, table.dataTable tbody td {
    padding: 8px;
    vertical-align: middle;
}

table.dataTable tbody tr:hover {
    background-color: #f8f9fa;
}

.dt-buttons .btn {
    margin-right: 5px;
    margin-bottom: 5px;
}

.badge {
    font-size: 0.8em;
    padding: 0.4em 0.6em;
}

.btn-group-sm > .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

.btn-group-sm > .btn {
    margin-right: 2px;
}

.btn-group-sm > .btn:last-child {
    margin-right: 0;
}

/* Modal Styles */
.modal-lg {
    max-width: 800px;
}

.modal-header {
    border-radius: 0;
}

.modal-body {
    max-height: 70vh;
    overflow-y: auto;
}

.detail-item {
    border-left: 3px solid #007bff;
    padding-left: 15px;
}

.detail-item h6 {
    font-size: 0.9rem;
}

.detail-item h5 {
    font-size: 1.1rem;
    margin-bottom: 0;
}

/* Status badges */
.badge-success {
    background-color: #28a745;
}

.badge-info {
    background-color: #17a2b8;
}

.badge-danger {
    background-color: #dc3545;
}

.badge-secondary {
    background-color: #6c757d;
}

.badge-primary {
    background-color: #007bff;
}

.badge-warning {
    background-color: #ffc107;
    color: #212529;
}

@media (max-width: 768px) {
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        text-align: left;
        margin-bottom: 10px;
    }
    
    .dt-buttons {
        margin-bottom: 10px;
    }
    
    .btn-group-sm > .btn {
        padding: 0.2rem 0.4rem;
        margin: 1px;
    }
    
    .modal-lg {
        max-width: 95%;
        margin: 10px auto;
    }
    
    .modal-body {
        padding: 15px;
    }
    
    .btn-group {
        flex-wrap: wrap;
    }
    
    .detail-item {
        margin-bottom: 20px;
    }
}
</style>

<?php include "include/footer.php"; ?>
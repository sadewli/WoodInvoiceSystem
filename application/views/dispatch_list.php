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
                            <span>MS - TS DISPATCH SYSTEM</span>
                        </h1>
                        <div class="small text-muted mt-1">
                            <i class="fas fa-list"></i> Dispatch List - Manage Dispatch Orders
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <!-- Summary Cards -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white shadow">
                            <div class="card-body">
                                <h6 class="card-title">Total Dispatch</h6>
                                <h2 id="totalDispatch" class="mb-0">0</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white shadow">
                            <div class="card-body">
                                <h6 class="card-title">Active</h6>
                                <h2 id="activeDispatch" class="mb-0">0</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white shadow">
                            <div class="card-body">
                                <h6 class="card-title">Dispatched</h6>
                                <h2 id="dispatchedCount" class="mb-0">0</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white shadow">
                            <div class="card-body">
                                <h6 class="card-title">Pending</h6>
                                <h2 id="pendingDispatch" class="mb-0">0</h2>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Filter Card -->
                <div class="card mb-3 shadow-sm">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0">
                            <i class="fas fa-filter mr-2 text-primary"></i>FILTER DISPATCH
                        </h6>
                    </div>
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="small font-weight-bold">Date From</label>
                                    <input type="date" class="form-control form-control-sm" id="start_date">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="small font-weight-bold">Date To</label>
                                    <input type="date" class="form-control form-control-sm" id="end_date">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="small font-weight-bold">Customer</label>
                                    <select class="form-control form-control-sm" id="customer_filter">
                                        <option value="all">All Customers</option>
                                        <?php foreach($customers->result() as $customer): ?>
                                            <option value="<?php echo $customer->idtbl_customer_master; ?>">
                                                <?php echo $customer->customer_name; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="small font-weight-bold">Status</label>
                                    <select class="form-control form-control-sm" id="status_filter">
                                        <option value="all">All Status</option>
                                        <option value="1">Active</option>
                                        <option value="2">In Process</option>
                                        <option value="3">Invoiced</option>
                                        <option value="4">Dispatched</option>
                                        <option value="5">Delivered</option>
                                        <option value="6">Cancelled</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="small font-weight-bold">Search</label>
                                    <input type="text" class="form-control form-control-sm" id="global_search" placeholder="Search dispatch no, customer, vehicle, driver...">
                                </div>
                            </div>
                            <div class="col-md-6 text-right">
                                <button class="btn btn-primary btn-sm mt-4" onclick="applyFilters()">
                                    <i class="fas fa-search mr-1"></i> Apply Filters
                                </button>
                                <button class="btn btn-secondary btn-sm mt-4" onclick="resetFilters()">
                                    <i class="fas fa-redo mr-1"></i> Reset
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Main DataTable Card -->
                <div class="card shadow">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                        <h6 class="mb-0">
                            <i class="fas fa-list-alt mr-2 text-success"></i>DISPATCH LIST
                        </h6>
                        <div class="d-flex align-items-center">
                            <button class="btn btn-success btn-sm mr-2" onclick="location.href='<?php echo base_url('Dispatch/NewDispatch'); ?>'">
                                <i class="fas fa-plus mr-1"></i> New Dispatch
                            </button>
                            <div class="btn-group btn-group-sm mr-2">
                                <button type="button" class="btn btn-info" onclick="exportToExcel()">
                                    <i class="fas fa-file-excel mr-1"></i> Excel
                                </button>
                                <button type="button" class="btn btn-danger" onclick="exportToPDF()">
                                    <i class="fas fa-file-pdf mr-1"></i> PDF
                                </button>
                            </div>
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-warning dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-cog mr-1"></i> Bulk Actions
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="#" onclick="bulkUpdateStatus(4)"><i class="fas fa-truck mr-1"></i> Mark as Dispatched</a>
                                    <a class="dropdown-item" href="#" onclick="bulkUpdateStatus(5)"><i class="fas fa-check-circle mr-1"></i> Mark as Delivered</a>
                                    <a class="dropdown-item" href="#" onclick="bulkUpdateStatus(6)"><i class="fas fa-times-circle mr-1"></i> Mark as Cancelled</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item text-danger" href="#" onclick="bulkDelete()"><i class="fas fa-trash mr-1"></i> Delete Selected</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table id="dispatchTable" class="table table-sm table-hover mb-0" style="width:100%">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="3%">
                                            <input type="checkbox" id="selectAll">
                                        </th>
                                        <th width="10%">Dispatch No</th>
                                        <th width="8%">Date</th>
                                        <th width="15%">Customer</th>
                                        <th width="10%">Vehicle No</th>
                                        <th width="10%">Driver</th>
                                        <th width="8%">Qty</th>
                                        <th width="10%">Status</th>
                                        <th width="12%">PO References</th>
                                        <th width="8%">Created</th>
                                        <th width="16%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <?php include "include/footerbar.php"; ?>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle mr-2"></i>Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this dispatch?</p>
                <p class="text-danger"><strong>Note:</strong> This action will restore stock and cannot be undone!</p>
                <input type="hidden" id="deleteDispatchId">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="confirmDelete()">Delete</button>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Status Update Modal -->
<div class="modal fade" id="bulkStatusModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-sync-alt mr-2"></i>Update Status</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Select New Status</label>
                    <select class="form-control" id="bulkStatus">
                        <option value="1">Active</option>
                        <option value="2">In Process</option>
                        <option value="3">Invoiced</option>
                        <option value="4">Dispatched</option>
                        <option value="5">Delivered</option>
                        <option value="6">Cancelled</option>
                    </select>
                </div>
                <p class="text-muted small" id="selectedCount">0 items selected</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-info" onclick="confirmBulkStatus()">Update</button>
            </div>
        </div>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>

<!-- DataTables -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.bootstrap4.min.css"/>
<script type="text/javascript" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.bootstrap4.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>

<!-- SweetAlert2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    initializeDataTable();
    loadSummary();
    
    // Set default dates
    const today = new Date();
    const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
    $('#start_date').val(firstDay.toISOString().split('T')[0]);
    $('#end_date').val(today.toISOString().split('T')[0]);
    
    // Select all checkbox
    $('#selectAll').on('change', function() {
        $('.row-checkbox').prop('checked', $(this).prop('checked'));
        updateSelectedCount();
    });
});

let dataTable;
let selectedDispatchIds = [];

function initializeDataTable() {
    dataTable = $('#dispatchTable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "<?php echo base_url('Dispatch/GetDispatchList'); ?>",
            "type": "POST",
            "data": function(d) {
                d.global_search = $('#global_search').val();
                d.start_date = $('#start_date').val();
                d.end_date = $('#end_date').val();
                d.customer_filter = $('#customer_filter').val();
                d.status_filter = $('#status_filter').val();
            }
        },
        "columns": [
            {
                "data": null,
                "render": function(data, type, row) {
                    return '<input type="checkbox" class="row-checkbox" value="' + row.DT_RowId.replace('row_', '') + '">';
                },
                "orderable": false
            },
            {"data": "dispatch_no"},
            {"data": "dispatch_date"},
            {"data": "customer_name"},
            {"data": "vehicle_no"},
            {"data": "driver_name"},
            {"data": "total_qty"},
            {"data": "status"},
            {"data": "po_references"},
            {"data": "insertdatetime"},
            {
                "data": "actions",
                "orderable": false,
                "className": "text-center"
            }
        ],
        "order": [[1, 'desc']],
        "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "pageLength": 25,
        "language": {
            "emptyTable": "No dispatch records found",
            "info": "Showing _START_ to _END_ of _TOTAL_ entries",
            "infoEmpty": "Showing 0 to 0 of 0 entries",
            "infoFiltered": "(filtered from _MAX_ total entries)",
            "lengthMenu": "Show _MENU_ entries",
            "loadingRecords": "Loading...",
            "processing": '<div class="spinner-border spinner-border-sm text-primary" role="status"></div> Processing...',
            "search": "Search:",
            "zeroRecords": "No matching records found",
            "paginate": {
                "first": '<i class="fas fa-angle-double-left"></i>',
                "last": '<i class="fas fa-angle-double-right"></i>',
                "next": '<i class="fas fa-angle-right"></i>',
                "previous": '<i class="fas fa-angle-left"></i>'
            }
        },
        "drawCallback": function(settings) {
            // Add event listeners to checkboxes
            $('.row-checkbox').on('change', function() {
                updateSelectedCount();
                if (!$('.row-checkbox').length) {
                    $('#selectAll').prop('checked', false);
                } else {
                    const allChecked = $('.row-checkbox:checked').length === $('.row-checkbox').length;
                    $('#selectAll').prop('checked', allChecked);
                }
            });
            
            // Add event listeners to action buttons
            $('.btn-view').on('click', function() {
                const id = $(this).data('id');
                window.location.href = '<?php echo base_url('Dispatch/ViewDispatch/'); ?>' + id;
            });
            
            $('.btn-edit').on('click', function() {
                const id = $(this).data('id');
                window.location.href = '<?php echo base_url('Dispatch/EditDispatch/'); ?>' + id;
            });
            
            $('.btn-advice-pdf').on('click', function() {
                const id = $(this).data('id');
                const dispatchNo = $(this).data('no');
                generateAdvicePDF(id, dispatchNo);
            });
            
            $('.btn-delivery-pdf').on('click', function() {
                const id = $(this).data('id');
                const dispatchNo = $(this).data('no');
                generateDeliveryPDF(id, dispatchNo);
            });
            
            $('.btn-delete').on('click', function() {
                const id = $(this).data('id');
                showDeleteModal(id);
            });
        }
    });
}

function applyFilters() {
    dataTable.ajax.reload();
    loadSummary();
}

function resetFilters() {
    const today = new Date();
    const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
    $('#start_date').val(firstDay.toISOString().split('T')[0]);
    $('#end_date').val(today.toISOString().split('T')[0]);
    $('#customer_filter').val('all');
    $('#status_filter').val('all');
    $('#global_search').val('');
    applyFilters();
}

function loadSummary() {
    $.ajax({
        url: '<?php echo base_url('Dispatch/GetDispatchSummary'); ?>',
        type: 'POST',
        data: {
            start_date: $('#start_date').val(),
            end_date: $('#end_date').val(),
            customer_id: $('#customer_filter').val() === 'all' ? null : $('#customer_filter').val()
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                $('#totalDispatch').text(response.data.total_dispatch || 0);
                $('#activeDispatch').text(response.data.total_pending || 0);
                $('#dispatchedCount').text(response.data.total_delivered || 0);
                $('#pendingDispatch').text(response.data.today_dispatch || 0);
            }
        }
    });
}

function updateSelectedCount() {
    selectedDispatchIds = [];
    $('.row-checkbox:checked').each(function() {
        selectedDispatchIds.push($(this).val());
    });
    $('#selectedCount').text(selectedDispatchIds.length + ' items selected');
}

function showDeleteModal(id) {
    $('#deleteDispatchId').val(id);
    $('#deleteModal').modal('show');
}

function confirmDelete() {
    const id = $('#deleteDispatchId').val();
    
    $.ajax({
        url: '<?php echo base_url('Dispatch/DeleteDispatch'); ?>',
        type: 'POST',
        data: { dispatch_id: id },
        dataType: 'json',
        beforeSend: function() {
            $('#deleteModal').modal('hide');
            Swal.fire({
                title: 'Deleting...',
                html: 'Please wait while we delete the dispatch',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => Swal.showLoading()
            });
        },
        success: function(response) {
            Swal.close();
            if (response.success) {
                Swal.fire({
                    title: 'Deleted!',
                    text: response.message,
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false
                });
                dataTable.ajax.reload();
                loadSummary();
            } else {
                Swal.fire({
                    title: 'Error!',
                    text: response.message,
                    icon: 'error',
                    showConfirmButton: true
                });
            }
        },
        error: function() {
            Swal.fire({
                title: 'Error!',
                text: 'Failed to delete dispatch',
                icon: 'error',
                showConfirmButton: true
            });
        }
    });
}


// Update these functions in your dispatch_list view JavaScript

function generateAdvicePDF(id, dispatchNo) {
    Swal.fire({
        title: 'Generating Advice Note PDF...',
        html: '<div class="text-center">' +
              '<i class="fas fa-file-alt fa-3x text-success mb-3"></i>' +
              '<p><strong>Advice Note</strong> for dispatch #' + dispatchNo + '</p>' +
              '<p class="small text-muted">Opening in new window...</p>' +
              '</div>',
        allowOutsideClick: false,
        showConfirmButton: false,
        timer: 1500
    });
    
    setTimeout(function() {
        // Open in new tab
        window.open('<?php echo base_url('Dispatch/GenerateAdvicePDF/'); ?>' + id, '_blank');
    }, 1500);
}

function generateDeliveryPDF(id, dispatchNo) {
    Swal.fire({
        title: 'Generating Delivery Note PDF...',
        html: '<div class="text-center">' +
              '<i class="fas fa-truck fa-3x text-primary mb-3"></i>' +
              '<p><strong>Delivery Note</strong> for dispatch #' + dispatchNo + '</p>' +
              '<p class="small text-muted">Opening in new window...</p>' +
              '</div>',
        allowOutsideClick: false,
        showConfirmButton: false,
        timer: 1500
    });
    
    setTimeout(function() {
        // Open in new tab
        window.open('<?php echo base_url('Dispatch/GenerateDeliveryPDF/'); ?>' + id, '_blank');
    }, 1500);
}

// In the DataTables drawCallback function, update the event listeners:
$('.btn-advice-pdf').on('click', function() {
    const id = $(this).data('id');
    const dispatchNo = $(this).data('no');
    generateAdvicePDF(id, dispatchNo);
});

$('.btn-delivery-pdf').on('click', function() {
    const id = $(this).data('id');
    const dispatchNo = $(this).data('no');
    generateDeliveryPDF(id, dispatchNo);
});

function bulkUpdateStatus(status) {
    if (selectedDispatchIds.length === 0) {
        Swal.fire({
            title: 'No Selection',
            text: 'Please select at least one dispatch',
            icon: 'warning',
            showConfirmButton: true
        });
        return;
    }
    
    $('#bulkStatus').val(status);
    $('#bulkStatusModal').modal('show');
}

function confirmBulkStatus() {
    const status = $('#bulkStatus').val();
    
    $.ajax({
        url: '<?php echo base_url('Dispatch/BulkUpdateStatus'); ?>',
        type: 'POST',
        data: { 
            dispatch_ids: selectedDispatchIds,
            status: status
        },
        dataType: 'json',
        beforeSend: function() {
            $('#bulkStatusModal').modal('hide');
            Swal.fire({
                title: 'Updating...',
                html: 'Please wait while we update the status',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => Swal.showLoading()
            });
        },
        success: function(response) {
            Swal.close();
            if (response.success) {
                Swal.fire({
                    title: 'Success!',
                    text: response.message,
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false
                });
                dataTable.ajax.reload();
                selectedDispatchIds = [];
                $('.row-checkbox').prop('checked', false);
                $('#selectAll').prop('checked', false);
                updateSelectedCount();
            } else {
                Swal.fire({
                    title: 'Error!',
                    text: response.message,
                    icon: 'error',
                    showConfirmButton: true
                });
            }
        },
        error: function() {
            Swal.fire({
                title: 'Error!',
                text: 'Failed to update status',
                icon: 'error',
                showConfirmButton: true
            });
        }
    });
}

function bulkDelete() {
    if (selectedDispatchIds.length === 0) {
        Swal.fire({
            title: 'No Selection',
            text: 'Please select at least one dispatch',
            icon: 'warning',
            showConfirmButton: true
        });
        return;
    }
    
    Swal.fire({
        title: 'Confirm Bulk Delete',
        html: '<p>Are you sure you want to delete ' + selectedDispatchIds.length + ' dispatch order(s)?</p>' +
              '<p class="text-danger"><strong>Note:</strong> This action will restore stock and cannot be undone!</p>',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete them!',
        cancelButtonText: 'Cancel',
        width: 500
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?php echo base_url('Dispatch/BulkDeleteDispatch'); ?>',
                type: 'POST',
                data: { dispatch_ids: selectedDispatchIds },
                dataType: 'json',
                beforeSend: function() {
                    Swal.fire({
                        title: 'Deleting...',
                        html: 'Please wait while we delete the dispatch orders',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => Swal.showLoading()
                    });
                },
                success: function(response) {
                    Swal.close();
                    if (response.success) {
                        Swal.fire({
                            title: 'Deleted!',
                            text: response.message,
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        });
                        dataTable.ajax.reload();
                        selectedDispatchIds = [];
                        $('.row-checkbox').prop('checked', false);
                        $('#selectAll').prop('checked', false);
                        updateSelectedCount();
                        loadSummary();
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: response.message,
                            icon: 'error',
                            showConfirmButton: true
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to delete dispatch orders',
                        icon: 'error',
                        showConfirmButton: true
                    });
                }
            });
        }
    });
}

function exportToExcel() {
    // Trigger DataTables Excel export
    $('.buttons-excel').click();
}

function exportToPDF() {
    // Trigger DataTables PDF export
    $('.buttons-pdf').click();
}

// Add DataTables buttons
$(document).ready(function() {
    new $.fn.dataTable.Buttons(dataTable, {
        buttons: [
            {
                extend: 'excel',
                text: '<i class="fas fa-file-excel mr-1"></i> Excel',
                className: 'btn btn-sm btn-info',
                exportOptions: {
                    columns: [1, 2, 3, 4, 5, 6, 7, 8, 9]
                }
            },
            {
                extend: 'pdf',
                text: '<i class="fas fa-file-pdf mr-1"></i> PDF',
                className: 'btn btn-sm btn-danger',
                exportOptions: {
                    columns: [1, 2, 3, 4, 5, 6, 7, 8, 9]
                }
            },
            {
                extend: 'print',
                text: '<i class="fas fa-print mr-1"></i> Print',
                className: 'btn btn-sm btn-secondary',
                exportOptions: {
                    columns: [1, 2, 3, 4, 5, 6, 7, 8, 9]
                }
            }
        ]
    });
    
    dataTable.buttons().container().appendTo('.dt-buttons');
});
</script>

<style>
/* DataTables Custom Styles */
#dispatchTable_wrapper {
    padding: 15px;
}
#dispatchTable th, #dispatchTable td {
    vertical-align: middle;
    font-size: 13px;
}
#dispatchTable thead th {
    border-bottom: 2px solid #dee2e6;
}
.btn-group-sm > .btn {
    padding: 0.25rem 0.5rem;
    font-size: 12px;
}
.badge {
    font-size: 11px;
    padding: 0.25em 0.5em;
}
.card-header {
    background-color: #f8f9fa !important;
    border-bottom: 1px solid #dee2e6;
}
.table-hover tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.05);
}
.dt-buttons {
    margin-bottom: 10px;
}
.dataTables_info {
    padding-top: 0.75rem !important;
}
.dataTables_paginate {
    padding-top: 0.75rem !important;
}
.page-item.active .page-link {
    background-color: #007bff;
    border-color: #007bff;
}
.page-link {
    color: #007bff;
}
.select2-container--default .select2-selection--single {
    height: 31px;
    padding: 2px 10px;
    font-size: 13px;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 27px;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 29px;
}
.form-control-sm {
    height: 31px;
    font-size: 13px;
}
.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 12px;
}
.modal-header {
    padding: 0.75rem 1rem;
}
.modal-body {
    padding: 1rem;
}
.modal-footer {
    padding: 0.75rem 1rem;
}
.swal2-popup {
    font-size: 14px !important;
}
</style>

<?php include "include/footer.php"; ?>
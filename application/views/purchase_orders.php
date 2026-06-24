<?php
include "include/header.php";
include "include/topnavbar.php";
?>
<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <?php include "include/menubar.php"; ?>
    </div>
    <div id="layoutSidenav_content">
        <main>
            <div class="page-header page-header-light bg-white shadow">
                <div class="container-fluid">
                    <div class="page-header-content py-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="shopping-cart"></i></div>
                            <span>Purchase Orders Management</span>
                        </h1>
                        <div class="page-header-subtitle">
                            Manage all purchase orders generated from quotations
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-2">
                <!-- Statistics Cards -->
                <div class="row mb-4" id="statisticsSection">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-left-primary h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                    Total Orders</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalOrders">0</div>
                                                <div class="text-xs text-muted mt-1">Total Amount: <span id="totalAmount">Rs. 0.00</span></div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-list fa-2x text-gray-300"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-left-success h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                    Active Orders</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="activeOrders">0</div>
                                                <div class="text-xs text-muted mt-1">Total Amount: <span id="activeAmount">Rs. 0.00</span></div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-clock fa-2x text-gray-300"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-left-info h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                    Completed Orders</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="completedOrders">0</div>
                                                <div class="text-xs text-muted mt-1">Total Amount: <span id="completedAmount">Rs. 0.00</span></div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-left-warning h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                    Havedo Orders</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="havedoOrders">0</div>
                                                <div class="text-xs text-muted mt-1">Total Amount: <span id="havedoAmount">Rs. 0.00</span></div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-pause-circle fa-2x text-gray-300"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Search and Filter Section -->
                <div class="row mb-3">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group mb-0">
                                            <label class="small font-weight-bold">Search</label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" class="form-control" id="searchInput" placeholder="Search PO No, Customer...">
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-primary" type="button" id="btnSearch">
                                                        <i class="fas fa-search"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group mb-0">
                                            <label class="small font-weight-bold">Status</label>
                                            <select class="form-control form-control-sm" id="statusFilter">
                                                <option value="">All Status</option>
                                                <option value="1">Active</option>
                                                <option value="2">Completed</option>
                                                <option value="3">Cancelled</option>
                                                <option value="5">Havedo</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group mb-0">
                                            <label class="small font-weight-bold">Customer</label>
                                            <select class="form-control form-control-sm" id="customerFilter">
                                                <option value="">All Customers</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group mb-0">
                                            <label class="small font-weight-bold">Date From</label>
                                            <input type="date" class="form-control form-control-sm" id="dateFrom">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group mb-0">
                                            <label class="small font-weight-bold">Date To</label>
                                            <input type="date" class="form-control form-control-sm" id="dateTo">
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <div class="form-group mb-0">
                                            <label class="small font-weight-bold invisible">Actions</label>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <button type="button" id="btnApplyFilters" class="btn btn-primary">
                                                    <i class="fas fa-filter"></i>
                                                </button>
                                                <button type="button" id="btnClearFilters" class="btn btn-outline-secondary">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Purchase Orders List -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header bg-primary text-white py-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="m-0 font-weight-bold">
                                        <i class="fas fa-list mr-2"></i>Purchase Orders List
                                    </h6>
                                    <div>
                                        <button type="button" id="btnRefresh" class="btn btn-sm btn-light">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                        <button type="button" id="btnExport" class="btn btn-sm btn-light ml-1">
                                            <i class="fas fa-file-export"></i> Export
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-sm mb-0" id="tblPurchaseOrders" width="100%">
                                        <thead class="thead-light">
                                            <tr>
                                                <th width="5%">#</th>
                                                <th width="15%">PO Date</th>
                                                <th width="20%">PO Number</th>
                                                <th width="25%">Customer</th>
                                                <th width="15%">Quotation No</th>
                                                <th width="15%">Total Amount</th>
                                                <th width="10%">Status</th>
                                                <th width="20%" class="text-center">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Data will be loaded via DataTable -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        
        <!-- View Purchase Order Modal -->
        <div class="modal fade" id="viewModal" data-backdrop="static" data-keyboard="false" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header p-2 bg-primary text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-file-invoice mr-2"></i>Purchase Order Details
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div id="purchaseOrderDetails">
                            <!-- Details will be loaded here -->
                        </div>
                    </div>
                    <div class="modal-footer p-2">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="btnPrintFromModal">
                            <i class="fas fa-print mr-1"></i> Print
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <?php include "include/footerbar.php"; ?>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // Initialize DataTable with filters
    initializeDataTable();
    
    // Load statistics
    loadStatistics();
    
    // Load filter options
    loadFilterOptions();
    
    // Search button
    $('#btnSearch').click(function() {
        var searchTerm = $('#searchInput').val();
        var table = $('#tblPurchaseOrders').DataTable();
        table.search(searchTerm).draw();
    });
    
    // Enter key in search input
    $('#searchInput').keypress(function(e) {
        if (e.which == 13) {
            $('#btnSearch').click();
        }
    });
    
    // Status filter change
    $('#statusFilter').change(function() {
        reloadDataTable();
    });
    
    // Customer filter change
    $('#customerFilter').change(function() {
        reloadDataTable();
    });
    
    // Date filter change
    $('#dateFrom, #dateTo').change(function() {
        reloadDataTable();
    });
    
    // Apply filters button
    $('#btnApplyFilters').click(function() {
        reloadDataTable();
    });
    
    // Clear filters button
    $('#btnClearFilters').click(function() {
        clearFilters();
    });
    
    // Refresh button
    $('#btnRefresh').click(function() {
        clearFilters();
        reloadDataTable();
        loadStatistics();
    });
    
    // Export button
    $('#btnExport').click(function() {
        exportToExcel();
    });
    
    // Print button in modal
    $('#btnPrintFromModal').click(function() {
        var poId = $(this).data('id');
        if (poId) {
            window.open('<?php echo base_url(); ?>Purchase_Orders/print_purchase_order/' + poId, '_blank');
        }
    });
    
    // Initialize DataTable with server-side processing
    function initializeDataTable() {
        $('#tblPurchaseOrders').DataTable({
            "destroy": true,
            "processing": true,
            "serverSide": true,
            "ajax": {
                "url": "<?php echo base_url() ?>Purchase_Orders/get_purchase_orders",
                "type": "POST",
                "data": function(d) {
                    // Pass filter parameters to server-side
                    d.status_filter = $('#statusFilter').val();
                    d.date_from = $('#dateFrom').val();
                    d.date_to = $('#dateTo').val();
                    d.customer_filter = $('#customerFilter').val();
                }
            },
            "columns": [
                { "data": 0, "className": "text-center" },
                { "data": 1, "className": "text-center" },
                { "data": 2, "className": "text-center" },
                { "data": 3 },
                { "data": 4, "className": "text-center" },
                { "data": 5, "className": "text-right" },
                { "data": 6, "className": "text-center" },
                { 
                    "data": 7, 
                    "className": "text-center",
                    "orderable": false,
                    "searchable": false
                }
            ],
            "order": [[1, "desc"]],
            "responsive": true,
            "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
            "pageLength": 10,
            "language": {
                "emptyTable": "No purchase orders found",
                "processing": '<i class="fas fa-spinner fa-spin"></i> Loading...',
                "search": "Search:",
                "lengthMenu": "Show _MENU_ entries",
                "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                "infoEmpty": "Showing 0 to 0 of 0 entries",
                "infoFiltered": "(filtered from _MAX_ total entries)",
                "zeroRecords": "No matching records found",
                "paginate": {
                    "first": '<i class="fas fa-angle-double-left"></i>',
                    "last": '<i class="fas fa-angle-double-right"></i>',
                    "next": '<i class="fas fa-angle-right"></i>',
                    "previous": '<i class="fas fa-angle-left"></i>'
                }
            }
        });
    }
    
    // Reload DataTable with current filters
    function reloadDataTable() {
        $('#tblPurchaseOrders').DataTable().ajax.reload(null, false);
        loadStatistics();
    }
    
    // Clear all filters
    function clearFilters() {
        $('#searchInput').val('');
        $('#statusFilter').val('');
        $('#customerFilter').val('');
        $('#dateFrom').val('');
        $('#dateTo').val('');
        reloadDataTable();
    }
    
    // Load statistics
    function loadStatistics() {
        $.ajax({
            url: '<?php echo base_url(); ?>Purchase_Orders/get_statistics',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response) {
                    $('#totalOrders').text(response.total);
                    $('#activeOrders').text(response.active);
                    $('#completedOrders').text(response.completed);
                    $('#havedoOrders').text(response.havedo);
                    $('#totalAmount').text('Rs. ' + parseFloat(response.total_amount).toFixed(2));
                    $('#activeAmount').text('Rs. ' + parseFloat(response.active_amount).toFixed(2));
                    $('#completedAmount').text('Rs. ' + parseFloat(response.completed_amount).toFixed(2));
                    $('#havedoAmount').text('Rs. ' + parseFloat(response.havedo_amount).toFixed(2));
                }
            },
            error: function() {
                console.log('Error loading statistics');
            }
        });
    }
    
    // Load filter options (customers)
    function loadFilterOptions() {
        $.ajax({
            url: '<?php echo base_url(); ?>Purchase_Orders/get_filter_options',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response && response.customers) {
                    var customerFilter = $('#customerFilter');
                    customerFilter.empty();
                    customerFilter.append('<option value="">All Customers</option>');
                    
                    response.customers.forEach(function(customer) {
                        customerFilter.append('<option value="' + customer.idtbl_customer_master + '">' + 
                            customer.customer_name + '</option>');
                    });
                }
            },
            error: function() {
                console.log('Error loading filter options');
            }
        });
    }
    
    // Export to Excel
    function exportToExcel() {
        // Get filter parameters
        var filters = {
            search: $('#searchInput').val(),
            status: $('#statusFilter').val(),
            date_from: $('#dateFrom').val(),
            date_to: $('#dateTo').val(),
            customer_id: $('#customerFilter').val()
        };
        
        // Create form for POST request
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?php echo base_url(); ?>Purchase_Orders/export_excel';
        
        // Add filter parameters as hidden inputs
        for (var key in filters) {
            if (filters[key]) {
                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = filters[key];
                form.appendChild(input);
            }
        }
        
        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
    }
    
    // View purchase order button in DataTable
    $(document).on('click', '.btnView', function() {
        var poId = $(this).data('id');
        viewPurchaseOrder(poId);
    });
    
   // Print button in DataTable
$(document).on('click', '.btnPrint', function() {
    var poId = $(this).data('id');
    // Open in new window with auto print option
    var printWindow = window.open('<?php echo base_url(); ?>Purchase_Orders/print_purchase_order/' + poId, '_blank');
    
    // Auto print after window loads (optional)
    setTimeout(function() {
        printWindow.focus();
        // You can call printWindow.print() here if needed
    }, 1000);
});

// Print button in modal
$('#btnPrintFromModal').click(function() {
    var poId = $(this).data('id');
    if (poId) {
        var printWindow = window.open('<?php echo base_url(); ?>Purchase_Orders/print_purchase_order/' + poId, '_blank');
        setTimeout(function() {
            printWindow.focus();
        }, 1000);
    }
});
    // Havedo purchase order button
    $(document).on('click', '.btnHavedo', function() {
        var poId = $(this).data('id');
        havedoPurchaseOrder(poId);
    });
    
    // Delete purchase order button
    $(document).on('click', '.btnDelete', function() {
        var poId = $(this).data('id');
        deletePurchaseOrder(poId);
    });
    
    // View purchase order details
    function viewPurchaseOrder(poId) {
        $.ajax({
            url: '<?php echo base_url(); ?>Purchase_Orders/get_purchase_order_details/' + poId,
            type: 'GET',
            beforeSend: function() {
                $('#purchaseOrderDetails').html('<div class="text-center"><i class="fas fa-spinner fa-spin fa-2x"></i><br>Loading...</div>');
            },
            success: function(response) {
                try {
                    var result = JSON.parse(response);
                    if (result.success) {
                        displayPurchaseOrderDetails(result);
                        $('#btnPrintFromModal').data('id', poId);
                        $('#viewModal').modal('show');
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: result.message || 'Error loading purchase order details'
                        });
                    }
                } catch(e) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error loading purchase order details'
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error loading purchase order details'
                });
            }
        });
    }
    
    // Mark as Havedo
    function havedoPurchaseOrder(poId) {
        Swal.fire({
            title: 'Mark as Havedo',
            html: 'Are you sure you want to mark this purchase order as <strong>Havedo</strong>?<br><br>' +
                  '<small class="text-muted">This status indicates the order is on hold.</small>',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#f0ad4e',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, mark as Havedo',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?php echo base_url(); ?>Purchase_Orders/update_to_havedo/' + poId,
                    type: 'GET',
                    success: function(response) {
                        try {
                            var result = JSON.parse(response);
                            if (result.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Updated!',
                                    text: result.message,
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                                reloadDataTable();
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: result.message || 'Error updating purchase order'
                                });
                            }
                        } catch(e) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Error updating purchase order'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error updating purchase order'
                        });
                    }
                });
            }
        });
    }
    
    // Delete purchase order
    function deletePurchaseOrder(poId) {
        Swal.fire({
            title: 'Delete Purchase Order',
            text: "Are you sure you want to delete this purchase order? This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?php echo base_url(); ?>Purchase_Orders/delete_purchase_order/' + poId,
                    type: 'GET',
                    success: function(response) {
                        try {
                            var result = JSON.parse(response);
                            if (result.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted!',
                                    text: result.message,
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                                reloadDataTable();
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: result.message || 'Error deleting purchase order'
                                });
                            }
                        } catch(e) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Error deleting purchase order'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error deleting purchase order'
                        });
                    }
                });
            }
        });
    }
    
    // Display purchase order details in modal
    function displayPurchaseOrderDetails(data) {
        var po = data.purchase_order;
        var items = data.items;
        var dispatchRecords = data.dispatch_records || [];
        
        var html = '<div class="container-fluid">';
        
        // Header
        html += '<div class="row mb-3">';
        html += '<div class="col-md-6">';
        html += '<h5 class="font-weight-bold">Purchase Order: ' + po.po_no + '</h5>';
        html += '<small class="text-muted">Date: ' + po.po_date + '</small><br>';
        if (po.quotation_no) {
            html += '<small class="text-muted">From Quotation: ' + po.quotation_no + '</small>';
        }
        html += '</div>';
        html += '<div class="col-md-6 text-right">';
        html += '<span class="badge badge-' + data.status_class + '">' + data.status_text + '</span>';
        html += '</div>';
        html += '</div>';
        
        // Customer Details
        html += '<div class="row mb-3">';
        html += '<div class="col-md-12">';
        html += '<div class="card border-light">';
        html += '<div class="card-header bg-light py-1"><strong>Customer Details</strong></div>';
        html += '<div class="card-body p-2">';
        html += '<div class="row">';
        html += '<div class="col-md-6">';
        html += '<strong>' + po.customer_name + '</strong><br>';
        if (po.contact_person && po.contact_person !== '-') {
            html += 'Contact: ' + po.contact_person + '<br>';
        }
        if (po.phone && po.phone !== '-') {
            html += 'Phone: ' + po.phone + '<br>';
        }
        if (po.address && po.address !== '-') {
            html += 'Address: ' + po.address;
        }
        html += '</div>';
        html += '<div class="col-md-6 text-right">';
        html += '<small>Created: ' + po.insertdatetime + '</small><br>';
        if (po.updatedatetime) {
            html += '<small>Last Updated: ' + po.updatedatetime + '</small>';
        }
        html += '</div>';
        html += '</div>';
        html += '</div></div></div></div>';
        
        // Summary
        html += '<div class="row mb-3">';
        html += '<div class="col-md-12">';
        html += '<div class="card border-light">';
        html += '<div class="card-header bg-light py-1"><strong>Order Summary</strong></div>';
        html += '<div class="card-body p-2">';
        html += '<div class="row">';
        html += '<div class="col-md-3">';
        html += '<div class="text-muted small">Total Amount</div>';
        html += '<div class="h5"><strong>Rs. ' + parseFloat(po.total_amount).toFixed(2) + '</strong></div>';
        html += '</div>';
        html += '<div class="col-md-3">';
        html += '<div class="text-muted small">Quotation</div>';
        html += '<div>' + (po.quotation_no || 'N/A') + '</div>';
        html += '</div>';
        html += '<div class="col-md-3">';
        html += '<div class="text-muted small">Quotation Date</div>';
        html += '<div>' + (po.quotation_date || 'N/A') + '</div>';
        html += '</div>';
        html += '<div class="col-md-3">';
        html += '<div class="text-muted small">Valid Until</div>';
        html += '<div>' + (po.valid_until || 'N/A') + '</div>';
        html += '</div>';
        html += '</div></div></div></div></div>';
        
        // Dispatch Records (if any)
        if (dispatchRecords.length > 0) {
            html += '<div class="row mb-3">';
            html += '<div class="col-md-12">';
            html += '<div class="card border-info">';
            html += '<div class="card-header bg-info text-white py-1"><strong>Related Dispatch Records</strong></div>';
            html += '<div class="card-body p-2">';
            html += '<div class="table-responsive">';
            html += '<table class="table table-sm table-bordered">';
            html += '<thead class="thead-light"><tr>';
            html += '<th>Dispatch No</th>';
            html += '<th>Date</th>';
            html += '<th>Vehicle No</th>';
            html += '<th>Driver</th>';
            html += '<th>Total Pallets</th>';
            html += '<th>Status</th>';
            html += '</tr></thead><tbody>';
            
            dispatchRecords.forEach(function(dispatch) {
                html += '<tr>';
                html += '<td>' + dispatch.dispatch_no + '</td>';
                html += '<td>' + dispatch.dispatch_date + '</td>';
                html += '<td>' + dispatch.vehicle_no + '</td>';
                html += '<td>' + dispatch.driver_name + '</td>';
                html += '<td class="text-center">' + dispatch.total_pallets + '</td>';
                html += '<td><span class="badge badge-info">' + getDispatchStatusText(dispatch.status) + '</span></td>';
                html += '</tr>';
            });
            
            html += '</tbody></table></div></div></div></div></div>';
        }
        
        // Items Table
        html += '<div class="row">';
        html += '<div class="col-12">';
        html += '<div class="card border-light">';
        html += '<div class="card-header bg-light py-1"><strong>Order Items</strong></div>';
        html += '<div class="card-body p-0">';
        html += '<div class="table-responsive">';
        html += '<table class="table table-bordered table-sm mb-0">';
        html += '<thead class="thead-light">';
        html += '<tr>';
        html += '<th width="5%">#</th>';
        html += '<th width="20%">Pallet Type</th>';
        html += '<th width="15%" class="text-center">Dimensions</th>';
        html += '<th width="10%" class="text-center">Quantity</th>';
        html += '<th width="15%" class="text-right">Unit Price</th>';
        html += '<th width="15%" class="text-right">Total</th>';
        html += '<th width="20%" class="text-center">Delivery Location</th>';
        html += '</tr></thead><tbody>';
        
        var total = 0;
        items.forEach(function(item, index) {
            // Build delivery location display
            var locationDisplay = '<div class="small">';
            if (item.location_name) {
                locationDisplay += '<strong>' + item.location_name + '</strong><br>';
            }
            if (item.address_line_01 && item.address_line_01 !== '-') {
                locationDisplay += item.address_line_01;
                if (item.address_line_02 && item.address_line_02 !== '-') {
                    locationDisplay += ', ' + item.address_line_02;
                }
                if (item.address_line_03 && item.address_line_03 !== '-') {
                    locationDisplay += ', ' + item.address_line_03;
                }
                if (item.city && item.city !== '-') {
                    locationDisplay += ', ' + item.city;
                }
            } else {
                locationDisplay += 'Default Location';
            }
            locationDisplay += '</div>';
            
            html += '<tr>';
            html += '<td class="text-center">' + (index + 1) + '</td>';
            html += '<td>' + item.pallet_name + '</td>';
            html += '<td class="text-center">' + item.length + ' × ' + item.width + '</td>';
            html += '<td class="text-center">' + item.quantity + '</td>';
            html += '<td class="text-right">Rs. ' + parseFloat(item.unit_price).toFixed(2) + '</td>';
            html += '<td class="text-right">Rs. ' + parseFloat(item.total_price).toFixed(2) + '</td>';
            html += '<td>' + locationDisplay + '</td>';
            html += '</tr>';
            total += parseFloat(item.total_price);
        });
        
        // Total row
        html += '<tr class="table-active">';
        html += '<td colspan="5" class="text-right"><strong>Grand Total:</strong></td>';
        html += '<td class="text-right"><strong>Rs. ' + parseFloat(total).toFixed(2) + '</strong></td>';
        html += '<td></td>';
        html += '</tr>';
        
        html += '</tbody></table></div></div></div></div></div>';
        
        // Notes if any
        if (po.quotation_notes && po.quotation_notes.trim() !== '') {
            html += '<div class="row mt-3">';
            html += '<div class="col-12">';
            html += '<div class="card border-light">';
            html += '<div class="card-header bg-light py-1"><strong>Notes</strong></div>';
            html += '<div class="card-body p-2">';
            html += '<p class="mb-0">' + po.quotation_notes + '</p>';
            html += '</div></div></div></div>';
        }
        
        html += '</div>'; // container-fluid
        
        $('#purchaseOrderDetails').html(html);
    }
    
    // Helper functions
    function getDispatchStatusText(status) {
        var statusMap = {
            1: 'Draft',
            2: 'Confirmed',
            3: 'Loading',
            4: 'Dispatched',
            5: 'Delivered',
            6: 'Cancelled'
        };
        return statusMap[status] || 'Unknown';
    }
});
</script>
<?php include "include/footer.php"; ?>
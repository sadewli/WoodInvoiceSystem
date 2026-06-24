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
                            <div class="page-header-icon"><i data-feather="file-text"></i></div>
                            <span>GRN Invoices</span>
                        </h1>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-body p-2">
                        <!-- Action Buttons -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <a href="<?php echo base_url(); ?>Invoicegrn/Newinvoicegrn" class="btn btn-primary btn-sm" <?php if(isset($addcheck) && $addcheck==0){echo 'disabled';} ?>>
                                    <i class="fas fa-plus"></i> New Invoice
                                </a>
                            </div>
                            <div class="col-md-6 text-right">
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-secondary" onclick="refreshTable()" title="Refresh">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-sm nowrap w-100" id="dataTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Invoice No</th>
                                        <th>Date</th>
                                        <th>Supplier</th>
                                        <th>GRN No</th>
                                        <th>Total Amount</th>
                                        <th>Tax Amount</th>
                                        <th>Grand Total</th>
                                        <th>Payment Status</th>
                                        <th class="text-center">Actions</th>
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

<?php include "include/footerscripts.php"; ?>

<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<script>
$(document).ready(function() {
    var addcheck = <?php echo isset($addcheck) ? $addcheck : 1; ?>;
    var editcheck = <?php echo isset($editcheck) ? $editcheck : 1; ?>;
    var statuscheck = <?php echo isset($statuscheck) ? $statuscheck : 1; ?>;
    var deletecheck = <?php echo isset($deletecheck) ? $deletecheck : 1; ?>;

    // Initialize DataTable with server-side processing
    var dataTable = $('#dataTable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "<?php echo base_url(); ?>Invoicegrn/Getinvoicegrnlist",
            "type": "POST"
        },
        "columns": [
            { 
                "data": "invoice_number",
                "className": "font-weight-bold"
            },
            { 
                "data": "invoice_date",
                "render": function(data, type, row) {
                    return data ? new Date(data).toLocaleDateString('en-CA') : '';
                }
            },
            { 
                "data": "supplier_name",
                "render": function(data, type, row) {
                    return data + ' <small class="text-muted">(' + row.supplier_type + ')</small>';
                }
            },
            { 
                "data": "grn_number",
                "className": "text-center"
            },
            { 
                "data": "total_amount",
                "className": "text-right",
                "render": function(data, type, row) {
                    return data ? 'Rs. ' + parseFloat(data).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}) : 'Rs. 0.00';
                }
            },
            { 
                "data": "tax_amount",
                "className": "text-right",
                "render": function(data, type, row) {
                    return data ? 'Rs. ' + parseFloat(data).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}) : 'Rs. 0.00';
                }
            },
            { 
                "data": "grand_total",
                "className": "text-right font-weight-bold",
                "render": function(data, type, row) {
                    return data ? 'Rs. ' + parseFloat(data).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}) : 'Rs. 0.00';
                }
            },
            {
                "data": "payment_status",
                "className": "text-center",
                "render": function(data, type, row) {
                    var badgeClass = 'secondary';
                    var statusText = data;
                    
                    if(data == 'PAID') {
                        badgeClass = 'success';
                    } else if(data == 'PARTIAL') {
                        badgeClass = 'warning';
                    } else if(data == 'PENDING') {
                        badgeClass = 'danger';
                    }
                    
                    return '<span class="badge badge-' + badgeClass + '">' + statusText + '</span>';
                }
            },
            {
                "data": null,
                "className": "text-center",
                "orderable": false,
                "render": function(data, type, row) {
                    var buttons = '';
                    
                    // View button
                    buttons += '<a href="<?php echo base_url(); ?>Invoicegrn/Viewinvoicegrn/' + row.idtbl_invoice_master + '" class="btn btn-info btn-sm mr-1" title="View Invoice"><i class="fas fa-eye"></i></a>';
                    
                    // PDF button
                    buttons += '<a href="<?php echo base_url(); ?>Invoicegrn/Pdf/' + row.idtbl_invoice_master + '" class="btn btn-danger btn-sm mr-1" title="Download PDF" target="_blank"><i class="fas fa-file-pdf"></i></a>';
                    
                    // Edit button
                    if (editcheck == 1) {
                        buttons += '<a href="<?php echo base_url(); ?>Invoicegrn/Editinvoicegrn/' + row.idtbl_invoice_master + '" class="btn btn-warning btn-sm mr-1" title="Edit Invoice"><i class="fas fa-edit"></i></a>';
                    }
                    
                    // Status buttons
                    if (statuscheck == 1) {
                        if (row.status == 1) {
                            buttons += '<button class="btn btn-secondary btn-sm mr-1 btn-status" data-id="' + row.idtbl_invoice_master + '" data-status="0" title="Deactivate"><i class="fas fa-times"></i></button>';
                        } else {
                            buttons += '<button class="btn btn-success btn-sm mr-1 btn-status" data-id="' + row.idtbl_invoice_master + '" data-status="1" title="Activate"><i class="fas fa-check"></i></button>';
                        }
                    }
                    
                    // Delete button
                    if (deletecheck == 1) {
                        buttons += '<button class="btn btn-danger btn-sm btn-delete" data-id="' + row.idtbl_invoice_master + '" title="Delete"><i class="fas fa-trash"></i></button>';
                    }
                    
                    return '<div class="btn-group btn-group-sm">' + buttons + '</div>';
                }
            }
        ],
        "order": [[0, "desc"]],
        "language": {
            "emptyTable": "No invoice records found",
            "info": "Showing _START_ to _END_ of _TOTAL_ invoices",
            "infoEmpty": "Showing 0 to 0 of 0 invoices",
            "infoFiltered": "(filtered from _MAX_ total invoices)",
            "lengthMenu": "Show _MENU_ invoices",
            "loadingRecords": "Loading...",
            "processing": "Processing...",
            "search": "Search:",
            "zeroRecords": "No matching invoices found"
        },
        "responsive": true,
        "pageLength": 25,
        "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]]
    });

    // Status change
    $('#dataTable').on('click', '.btn-status', function() {
        var id = $(this).data('id');
        var status = $(this).data('status');
        var actionText = status == 1 ? 'activate' : 'deactivate';
        
        Swal.fire({
            title: `${actionText.charAt(0).toUpperCase() + actionText.slice(1)} Invoice?`,
            text: `Are you sure you want to ${actionText} this invoice?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: status == 1 ? '#28a745' : '#ffc107',
            cancelButtonColor: '#6c757d',
            confirmButtonText: `Yes, ${actionText} it!`,
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?php echo base_url(); ?>Invoicegrn/Updateinvoicegrnstatus',
                    type: 'POST',
                    data: {
                        invoice_id: id,
                        status: status
                    },
                    dataType: 'json',
                    success: function(response) {
                        if(response.success) {
                            Swal.fire({
                                title: 'Success!',
                                text: response.message,
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                dataTable.ajax.reload();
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
                    error: function() {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Failed to update invoice status',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    });

    // Delete Invoice
    $('#dataTable').on('click', '.btn-delete', function() {
        var id = $(this).data('id');
        
        Swal.fire({
            title: 'Delete Invoice?',
            text: 'Are you sure you want to delete this invoice? This action cannot be undone!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?php echo base_url(); ?>Invoicegrn/Deleteinvoicegrn',
                    type: 'POST',
                    data: {
                        invoice_id: id
                    },
                    dataType: 'json',
                    success: function(response) {
                        if(response.success) {
                            Swal.fire({
                                title: 'Deleted!',
                                text: response.message,
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                dataTable.ajax.reload();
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
                    error: function() {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Failed to delete invoice',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    });

    // Refresh table
    function refreshTable() {
        dataTable.ajax.reload();
        Swal.fire({
            title: 'Refreshed!',
            text: 'Invoice list updated',
            icon: 'success',
            timer: 1000,
            showConfirmButton: false
        });
    }
});

// Keyboard shortcuts
$(document).keydown(function(e) {
    // Ctrl + R to refresh
    if (e.ctrlKey && e.keyCode == 82) {
        e.preventDefault();
        refreshTable();
    }
});
</script>

<style>
.btn-group-sm > .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
}

.btn-group-sm > .btn i {
    font-size: 0.7rem;
}

.table td {
    vertical-align: middle;
}

.badge {
    font-size: 0.7rem;
    padding: 0.3em 0.6em;
}

.nowrap {
    white-space: nowrap;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .btn-group-sm > .btn {
        padding: 0.2rem 0.4rem;
        margin: 1px;
    }
    
    .table-responsive {
        font-size: 0.8rem;
    }
    
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 10px;
    }
}
</style>
<?php include "include/footer.php"; ?>
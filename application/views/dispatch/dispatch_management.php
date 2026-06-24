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
                            <div class="page-header-icon"><i class="fas fa-truck"></i></div>
                            <span>🚛 Dispatch Management</span>
                        </h1>
                        <div class="page-header-actions">
                            <?php if($addcheck == 1): ?>
                            <a href="<?php echo base_url(); ?>Dispatch/DispatchForm" 
                               class="btn btn-primary btn-sm">
                                <i class="fas fa-plus-circle"></i> New Dispatch
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-body p-2">
                        <!-- Search and Filter -->
                        <div class="row mb-3">
                            <div class="col-md-8">
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fas fa-search"></i>
                                        </span>
                                    </div>
                                    <input type="text" class="form-control" 
                                           id="searchInput" placeholder="Search dispatch...">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group input-group-sm">
                                    <input type="date" class="form-control" id="dateFrom" 
                                           value="<?php echo date('Y-m-d', strtotime('-30 days')); ?>">
                                    <div class="input-group-append">
                                        <span class="input-group-text">to</span>
                                    </div>
                                    <input type="date" class="form-control" id="dateTo" 
                                           value="<?php echo date('Y-m-d'); ?>">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Dispatch List -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-sm nowrap w-100" id="dispatchTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Dispatch No</th>
                                        <th>Date</th>
                                        <th>Customer</th>
                                        <th>Vehicle</th>
                                        <th>Driver</th>
                                        <th>Pallets</th>
                                        <th>Quantity</th>
                                        <th>Status</th>
                                        <th class="text-right">Actions</th>
                                    </tr>
                                </thead>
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

<!-- DataTables -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/dt-1.11.5/datatables.min.css"/>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs4/dt-1.11.5/datatables.min.js"></script>

<!-- SweetAlert2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        // Initialize DataTable
        var dataTable = $('#dispatchTable').DataTable({
            "destroy": true,
            "processing": true,
            "serverSide": true,
            "responsive": true,
            ajax: {
                url: "<?php echo base_url() ?>scripts/dispatchlist.php",
                type: "POST",
                data: function(d) {
                    d.userID = '<?php echo $_SESSION['userid']; ?>';
                    d.dateFrom = $('#dateFrom').val();
                    d.dateTo = $('#dateTo').val();
                    d.search = $('#searchInput').val();
                }
            },
            "order": [[ 0, "desc" ]],
            "columns": [
                { 
                    "data": "dispatch_no",
                    "render": function(data, type, full) {
                        return `<strong class="text-primary">${data}</strong>`;
                    }
                },
                { 
                    "data": "dispatch_date",
                    "render": function(data) {
                        return new Date(data).toLocaleDateString();
                    }
                },
                { "data": "customer_name" },
                { "data": "vehicle_no" },
                { "data": "driver_name" },
                { 
                    "data": "total_pallets",
                    "className": "text-center"
                },
                { 
                    "data": "total_qty",
                    "className": "text-center"
                },
                { 
                    "data": "status",
                    "render": function(data) {
                        const statusMap = {
                            1: '<span class="badge badge-primary">Active</span>',
                            2: '<span class="badge badge-info">In Process</span>',
                            3: '<span class="badge badge-success">Invoiced</span>',
                            4: '<span class="badge badge-warning">Dispatched</span>',
                            5: '<span class="badge badge-success">Delivered</span>',
                            6: '<span class="badge badge-danger">Cancelled</span>',
                            7: '<span class="badge badge-secondary">Deleted</span>'
                        };
                        return statusMap[data] || '<span class="badge badge-secondary">Unknown</span>';
                    }
                },
                {
                    "className": 'text-right',
                    "data": null,
                    "render": function(data, type, full) {
                        let buttons = '';
                        
                        // View button
                        buttons += `<a href="<?php echo base_url(); ?>Dispatch/ViewDispatch/${full.idtbl_dispatch_master}" 
                                   class="btn btn-info btn-sm mr-1" 
                                   title="View Dispatch">
                                   <i class="fas fa-eye"></i>
                                </a>`;
                        
                        // Edit button
                        <?php if($editcheck == 1): ?>
                        if(full.status == 1) { // Only allow edit if active
                            buttons += `<button class="btn btn-primary btn-sm btnEdit mr-1" 
                                       data-id="${full.idtbl_dispatch_master}"
                                       title="Edit Dispatch">
                                       <i class="fas fa-edit"></i>
                                    </button>`;
                        }
                        <?php endif; ?>
                        
                        // Status buttons
                        <?php if($statuscheck == 1): ?>
                        if(full.status == 1) {
                            buttons += `<button class="btn btn-success btn-sm btnDispatch mr-1" 
                                       data-id="${full.idtbl_dispatch_master}"
                                       title="Mark as Dispatched">
                                       <i class="fas fa-truck"></i>
                                    </button>`;
                        } else if(full.status == 4) {
                            buttons += `<button class="btn btn-success btn-sm btnDeliver mr-1" 
                                       data-id="${full.idtbl_dispatch_master}"
                                       title="Mark as Delivered">
                                       <i class="fas fa-check-circle"></i>
                                    </button>`;
                        }
                        <?php endif; ?>
                        
                        // Delete button
                        <?php if($deletecheck == 1): ?>
                        if(full.status != 7) {
                            buttons += `<button class="btn btn-danger btn-sm btnDelete" 
                                       data-id="${full.idtbl_dispatch_master}"
                                       title="Delete Dispatch">
                                       <i class="fas fa-trash"></i>
                                    </button>`;
                        }
                        <?php endif; ?>
                        
                        return `<div class="btn-group btn-group-sm">${buttons}</div>`;
                    }
                }
            ],
            drawCallback: function(settings) {
                $('[title]').tooltip();
            }
        });
        
        // Search functionality
        $('#searchInput').on('keyup', function() {
            dataTable.ajax.reload();
        });
        
        // Date filter functionality
        $('#dateFrom, #dateTo').on('change', function() {
            dataTable.ajax.reload();
        });
        
        // Add event handlers for action buttons
        $(document).on('click', '.btnEdit', function() {
            const dispatchId = $(this).data('id');
            // Redirect to edit page or open modal
            window.location.href = '<?php echo base_url(); ?>Dispatch/DispatchForm?edit=' + dispatchId;
        });
        
        $(document).on('click', '.btnDispatch', function() {
            const dispatchId = $(this).data('id');
            updateDispatchStatus(dispatchId, 4, 'Dispatched');
        });
        
        $(document).on('click', '.btnDeliver', function() {
            const dispatchId = $(this).data('id');
            updateDispatchStatus(dispatchId, 5, 'Delivered');
        });
        
        $(document).on('click', '.btnDelete', function() {
            const dispatchId = $(this).data('id');
            deleteDispatch(dispatchId);
        });
        
        function updateDispatchStatus(dispatchId, newStatus, statusText) {
            Swal.fire({
                title: `Mark as ${statusText}?`,
                text: `Are you sure you want to mark this dispatch as ${statusText.toLowerCase()}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: `Yes, mark as ${statusText}`,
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
                            if(response.status === 'success') {
                                Swal.fire({
                                    title: 'Success!',
                                    text: response.message,
                                    icon: 'success'
                                }).then(() => {
                                    dataTable.ajax.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: response.message
                                });
                            }
                        }
                    });
                }
            });
        }
        
        function deleteDispatch(dispatchId) {
            Swal.fire({
                title: 'Delete Dispatch?',
                text: 'Are you sure you want to delete this dispatch? This action cannot be undone!',
                icon: 'error',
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
                            if(response.status === 'success') {
                                Swal.fire({
                                    title: 'Deleted!',
                                    text: response.message,
                                    icon: 'success'
                                }).then(() => {
                                    dataTable.ajax.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: response.message
                                });
                            }
                        }
                    });
                }
            });
        }
    });
</script>

<?php include "include/footer.php"; ?>
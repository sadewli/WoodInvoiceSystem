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
                    <div class="page-header-content py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h1 class="page-header-title font-weight-light mb-0">
                                    <div class="page-header-icon"><i class="fas fa-hand-holding-usd"></i></div>
                                    <span>💳 SS (Service Charge/Social Security) Management</span>
                                </h1>
                            </div>
                            <div>
                                <?php if($addcheck == 1): ?>
                                <button type="button" class="btn btn-primary btn-sm" id="addNewBtn">
                                    <i class="fas fa-plus-circle"></i> Add New SS
                                </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-body p-2">
                        <!-- SS LIST TABLE -->
                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive pb-3">
                                    <table class="table table-bordered table-striped table-sm nowrap w-100" id="dataTable">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>ID</th>
                                                <th>SS Name</th>
                                                <th>Rate (%)</th>
                                                <th>Status</th>
                                                <th class="text-right">Actions</th>
                                            </tr>
                                        </thead>
                                    </table>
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

<!-- Add/Edit SS Modal -->
<div class="modal fade" id="ssModal" tabindex="-1" role="dialog" aria-labelledby="ssModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="ssModalLabel">
                    <i class="fas fa-hand-holding-usd"></i> Add New SS
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-white">&times;</span>
                </button>
            </div>
            <form id="ssForm" autocomplete="off">
                <div class="modal-body">
                    <div class="container-fluid">
                        <div class="row">
                            <!-- SS Name -->
                            <div class="col-md-6 mb-3">
                                <label class="small font-weight-bold">SS Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="name" id="name" required placeholder="e.g., Service Charge, Social Security Fee">
                                <small class="form-text text-muted">Enter SS name</small>
                            </div>
                            
                            <!-- SS Rate -->
                            <div class="col-md-6 mb-3">
                                <label class="small font-weight-bold">SS Rate (%) <span class="text-danger">*</span></label>
                                <div class="input-group input-group-sm">
                                    <input type="number" class="form-control form-control-sm" name="rate" id="rate" required placeholder="e.g., 5.00" step="0.01" min="0" max="100">
                                    <div class="input-group-append">
                                        <span class="input-group-text">%</span>
                                    </div>
                                </div>
                                <small class="form-text text-muted">Enter SS percentage rate</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                        <i class="fas fa-times"></i> Close
                    </button>
                    <button type="submit" class="btn btn-primary btn-sm" id="submitBtn">
                        <i class="far fa-save"></i> Save SS
                    </button>
                    <input type="hidden" name="recordOption" id="recordOption" value="1">
                    <input type="hidden" name="recordID" id="recordID" value="">
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Details Modal -->
<div class="modal fade" id="viewDetailsModal" tabindex="-1" role="dialog" aria-labelledby="viewDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="viewDetailsModalLabel">
                    <i class="fas fa-eye"></i> SS Details
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-white">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="ssDetails"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                    <i class="fas fa-times"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>

<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        var addcheck = <?php echo isset($addcheck) ? $addcheck : 0; ?>;
        var editcheck = <?php echo isset($editcheck) ? $editcheck : 0; ?>;
        var statuscheck = <?php echo isset($statuscheck) ? $statuscheck : 0; ?>;
        var deletecheck = <?php echo isset($deletecheck) ? $deletecheck : 0; ?>;

        // Initialize DataTable
        var dataTable = $('#dataTable').DataTable({
            "destroy": true,
            "processing": true,
            "serverSide": true,
            "responsive": true,
            "ajax": {
                "url": "<?php echo base_url() ?>scripts/ssList.php",
                "type": "POST",
                "data": function(d) {
                    d.userID = '<?php echo $_SESSION['userid']; ?>';
                },
                "error": function(xhr, error, thrown) {
                    console.log('DataTables error:', error);
                }
            },
            "order": [[ 0, "desc" ]],
            "columns": [
                { "data": "id" },
                { 
                    "data": "name",
                    "render": function(data) {
                        return data ? data : '-';
                    }
                },
                { 
                    "data": "rate",
                    "render": function(data) {
                        return data ? data + '%' : '-';
                    }
                },
                {
                    "data": "status",
                    "render": function(data) {
                        if(data == 1) {
                            return '<span class="badge badge-success">Active</span>';
                        } else if(data == 2) {
                            return '<span class="badge badge-warning">Inactive</span>';
                        } else {
                            return '<span class="badge badge-danger">Deleted</span>';
                        }
                    }
                },
                {
                    "targets": -1,
                    "className": 'text-right',
                    "data": null,
                    "render": function(data, type, full) {
                        var button = '';
                        
                        // View Button
                        button += '<button class="btn btn-info btn-sm btnView mr-1" data-id="' + full['id'] + '" title="View Details"><i class="fas fa-eye"></i></button>';
                        
                        // Edit Button
                        if(editcheck == 1 && full['status'] == 1) {
                            button += '<button class="btn btn-primary btn-sm btnEdit mr-1" data-id="' + full['id'] + '" title="Edit"><i class="fas fa-pen"></i></button>';
                        }
                        
                        // Deactivate/Activate Button
                        if(statuscheck == 1) {
                            if(full['status'] == 1) {
                                button += '<button class="btn btn-warning btn-sm btnStatus mr-1" data-id="' + full['id'] + '" data-type="2" title="Deactivate"><i class="fas fa-ban"></i></button>';
                            } else if(full['status'] == 2) {
                                button += '<button class="btn btn-success btn-sm btnStatus mr-1" data-id="' + full['id'] + '" data-type="1" title="Activate"><i class="fas fa-check"></i></button>';
                            }
                        }
                        
                        // Delete Button
                        if(deletecheck == 1 && full['status'] != 3) {
                            button += '<button class="btn btn-danger btn-sm btnDelete" data-id="' + full['id'] + '" title="Delete"><i class="fas fa-trash-alt"></i></button>';
                        }
                        
                        return '<div class="btn-group btn-group-sm">' + button + '</div>';
                    }
                }
            ],
            "columnDefs": [
                {
                    "targets": [1, 2],
                    "className": "text-truncate"
                }
            ],
            "language": {
                "emptyTable": "No SS found",
                "processing": "Loading...",
                "search": "Search:",
                "lengthMenu": "Show _MENU_ entries",
                "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                "infoEmpty": "Showing 0 to 0 of 0 entries",
                "infoFiltered": "(filtered from _MAX_ total entries)",
                "zeroRecords": "No matching records found"
            }
        });

        // Show Add New SS Modal
        $('#addNewBtn').on('click', function() {
            if(addcheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to add new SS.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            resetForm();
            $('#ssModalLabel').html('<i class="fas fa-plus-circle"></i> Add New SS');
            $('#submitBtn').html('<i class="far fa-save"></i> Save SS');
            $('#recordOption').val('1');
            $('#ssModal').modal('show');
        });

        // Form submission handler
        $('#ssForm').on('submit', function(e) {
            e.preventDefault();
            
            var isEdit = $('#recordOption').val() == '2';
            
            // Form validation
            var errors = [];
            
            if(!$('#name').val()) {
                errors.push('SS name is required');
            }
            
            if(!$('#rate').val()) {
                errors.push('SS rate is required');
            }
            
            // Validate rate
            var rate = parseFloat($('#rate').val());
            if(isNaN(rate) || rate < 0 || rate > 100) {
                errors.push('SS rate must be a valid percentage between 0 and 100');
            }
            
            if(errors.length > 0) {
                Swal.fire({
                    title: 'Validation Error!',
                    html: '<ul class="text-left"><li>' + errors.join('</li><li>') + '</li></ul>',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            var formData = $(this).serialize();
            
            Swal.fire({
                title: isEdit ? 'Update SS?' : 'Add New SS?',
                text: isEdit ? 'Are you sure you want to update this SS?' : 'Are you sure you want to add this new SS?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: isEdit ? 'Yes, update it!' : 'Yes, add it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Processing...',
                        text: 'Please wait',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    $.ajax({
                        type: "POST",
                        url: '<?php echo base_url() ?>Tax/SSInsertUpdate',
                        data: formData,
                        dataType: 'json',
                        success: function(response) {
                            Swal.close();
                            
                            if(response.status == 'success') {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    $('#ssModal').modal('hide');
                                    resetForm();
                                    dataTable.ajax.reload(null, false);
                                });
                            } else {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK'
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.close();
                            Swal.fire({
                                title: 'Error!',
                                text: 'An error occurred: ' + error,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                }
            });
        });

        // View button click
        $('#dataTable tbody').on('click', '.btnView', function() {
            var id = $(this).data('id');
            
            $.ajax({
                type: "POST",
                data: { recordID: id },
                url: '<?php echo base_url() ?>Tax/SSEdit',
                dataType: 'json',
                success: function(response) {
                    if(response.status == 'success') {
                        var detailsHtml = `
                            <div class="row">
                                <div class="col-md-12">
                                    <p><strong>SS ID:</strong> ${response.data.id}</p>
                                    <p><strong>SS Name:</strong> ${response.data.name || '-'}</p>
                                    <p><strong>SS Rate:</strong> <span class="badge badge-primary">${response.data.rate}%</span></p>
                                    <p><strong>Status:</strong> 
                                        ${response.data.status == 1 ? '<span class="badge badge-success">Active</span>' : 
                                          response.data.status == 2 ? '<span class="badge badge-warning">Inactive</span>' : 
                                          '<span class="badge badge-danger">Deleted</span>'}
                                    </p>
                                </div>
                            </div>
                        `;
                        
                        $('#ssDetails').html(detailsHtml);
                        $('#viewDetailsModal').modal('show');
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
                        text: 'Failed to load SS details',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        });

        // Edit button click
        $('#dataTable tbody').on('click', '.btnEdit', function() {
            var id = $(this).data('id');
            
            if(editcheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to edit SS.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            $.ajax({
                type: "POST",
                data: { recordID: id },
                url: '<?php echo base_url() ?>Tax/SSEdit',
                dataType: 'json',
                success: function(response) {
                    if(response.status == 'success') {
                        // Reset form first
                        resetForm();
                        
                        // Set form values
                        $('#recordID').val(response.data.id);
                        $('#name').val(response.data.name);
                        $('#rate').val(response.data.rate);
                        $('#recordOption').val('2');
                        
                        // Update modal title and button
                        $('#ssModalLabel').html('<i class="fas fa-edit"></i> Edit SS');
                        $('#submitBtn').html('<i class="far fa-save"></i> Update SS');
                        
                        $('#ssModal').modal('show');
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
                        text: 'Failed to load SS for editing',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        });

        // Activate/Deactivate button click
        $('#dataTable tbody').on('click', '.btnStatus', function() {
            var id = $(this).data('id');
            var type = $(this).data('type'); // 1=Activate, 2=Deactivate
            
            if(statuscheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to change SS status.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            var actionText = type == 1 ? 'activate' : 'deactivate';
            var actionTitle = type == 1 ? 'Activate SS?' : 'Deactivate SS?';
            var confirmText = type == 1 ? 'Yes, activate it!' : 'Yes, deactivate it!';
            
            Swal.fire({
                title: actionTitle,
                text: 'Are you sure you want to ' + actionText + ' this SS?',
                icon: type == 1 ? 'question' : 'warning',
                showCancelButton: true,
                confirmButtonColor: type == 1 ? '#28a745' : '#f59e0b',
                cancelButtonColor: '#6b7280',
                confirmButtonText: confirmText,
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        data: { recordID: id, type: type },
                        url: '<?php echo base_url() ?>Tax/SSStatus',
                        dataType: 'json',
                        success: function(response) {
                            if(response.status == 'success') {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    dataTable.ajax.reload(null, false);
                                });
                            } else {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK'
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                title: 'Error!',
                                text: 'Failed to change SS status',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                }
            });
        });

        // Delete button click
        $('#dataTable tbody').on('click', '.btnDelete', function() {
            var id = $(this).data('id');
            
            if(deletecheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to delete SS.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            Swal.fire({
                title: 'Delete SS?',
                text: 'Are you sure you want to permanently delete this SS? This action cannot be undone!',
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        data: { recordID: id, type: 3 },
                        url: '<?php echo base_url() ?>Tax/SSStatus',
                        dataType: 'json',
                        success: function(response) {
                            if(response.status == 'success') {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    dataTable.ajax.reload(null, false);
                                });
                            } else {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK'
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                title: 'Error!',
                                text: 'Failed to delete SS',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                }
            });
        });

        // Reset form function
        function resetForm() {
            $('#ssForm')[0].reset();
            $('#recordID').val('');
            $('#recordOption').val('1');
            
            // Reset modal title and button
            $('#ssModalLabel').html('<i class="fas fa-plus-circle"></i> Add New SS');
            $('#submitBtn').html('<i class="far fa-save"></i> Save SS');
        }

        // Modal hidden event - reset form when modal closes
        $('#ssModal').on('hidden.bs.modal', function () {
            resetForm();
        });

        // Initialize permissions
        if(addcheck != 1) {
            $('#addNewBtn').prop('disabled', true);
        }
        
        // Add tooltips
        $('[title]').tooltip({
            trigger: 'hover'
        });
    });
</script>
<?php include "include/footer.php"; ?>
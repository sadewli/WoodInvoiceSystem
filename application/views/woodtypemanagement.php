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
                            <div class="page-header-icon"><i class="fas fa-tree"></i></div>
                            <span>🪵 Wood Type Management</span>
                        </h1>
                    </div>
                </div>
            </div>
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-body p-2">
                        <div class="row">
                            <!-- Form Section -->
                            <div class="col-12 col-md-4 mb-3">
                                <form id="woodtypeForm" autocomplete="off">
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Wood Type Name</label>
                                        <input type="text" class="form-control form-control-sm" name="woodtypename" id="woodtypename" required placeholder="e.g., Teak, Mahogany " <?php if($addcheck==0){echo 'disabled';} ?>>
                                        <small class="form-text text-muted"></small>
                                    </div>
                                    <div class="form-group">
                                        <label class="small font-weight-bold">Description</label>
                                        <textarea class="form-control form-control-sm" name="description" id="description" rows="3" placeholder="" <?php if($addcheck==0){echo 'disabled';} ?>></textarea>
                                        <small class="form-text text-muted"></small>
                                    </div>
                                    <div class="form-group mt-2 text-right">
                                        <button type="submit" id="submitBtn" class="btn btn-primary btn-sm px-4 w-100 w-md-auto" <?php if($addcheck==0){echo 'disabled';} ?>>
                                            <i class="far fa-save"></i>&nbsp;Add Wood Type
                                        </button>
                                        <button type="button" id="cancelBtn" class="btn btn-secondary btn-sm px-4 w-100 w-md-auto mt-2 mt-md-0 d-none" <?php if($addcheck==0){echo 'disabled';} ?>>
                                            <i class="fas fa-times"></i>&nbsp;Cancel
                                        </button>
                                    </div>
                                    <input type="hidden" name="recordOption" id="recordOption" value="1">
                                    <input type="hidden" name="recordID" id="recordID" value="">
                                </form>
                            </div>

                            <!-- Table Section -->
                            <div class="col-12 col-md-8">
                                <div class="table-responsive pb-3">
                                    <table class="table table-bordered table-striped table-sm nowrap w-100" id="dataTable">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>No</th>
                                                <th>Wood Type Name</th>
                                                <th>Description</th>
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
            ajax: {
                url: "<?php echo base_url() ?>scripts/woodtypelist.php",
                type: "POST",
                data: function(d) {
                    d.userID = '<?php echo $_SESSION['userid']; ?>';
                }
            },
            "order": [[ 0, "desc" ]],
            "columns": [
                { "data": "idtbl_wood_type" },
                { 
                    "data": "wood_type_name",
                    "render": function(data, type, full) {
                        // Show default value '-' if wood_type_name is empty or null
                        if (!data || data === '-' || data.trim() === '') {
                            return '<span class="text-muted font-italic">- No Name -</span>';
                        } else {
                            return data;
                        }
                    }
                },
                { 
                    "data": "description",
                    "render": function(data, type, full) {
                        // Show default value '-' if description is empty or null
                        if (!data || data === '-' || data.trim() === '') {
                            return '<span class="text-muted font-italic">- No Description -</span>';
                        } else {
                            return data.length > 50 ? data.substr(0, 50) + '...' : data;
                        }
                    }
                },
                { 
                    "data": "status",
                    "render": function(data, type, full) {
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
                        
                        // View Button - Always visible
                        button += '<button class="btn btn-info btn-sm btnView mr-1" data-id="' + full['idtbl_wood_type'] + '" data-toggle="tooltip" title="View Wood Type"><i class="fas fa-eye"></i></button>';
                        
                        // Edit Button
                        button += '<button class="btn btn-primary btn-sm btnEdit mr-1 ';
                        if(editcheck != 1){ button += 'd-none'; }
                        button += '" data-id="' + full['idtbl_wood_type'] + '" data-toggle="tooltip" title="Edit Wood Type"><i class="fas fa-pen"></i></button>';
                        
                        // Status Buttons
                        if(full['status'] == 1){
                            button += '<button class="btn btn-warning btn-sm btnStatus mr-1 ';
                            if(statuscheck != 1){ button += 'd-none'; }
                            button += '" data-id="' + full['idtbl_wood_type'] + '" data-type="2" data-toggle="tooltip" title="Deactivate Wood Type"><i class="fas fa-pause"></i></button>';
                        } else if(full['status'] == 2) {
                            button += '<button class="btn btn-success btn-sm btnStatus mr-1 ';
                            if(statuscheck != 1){ button += 'd-none'; }
                            button += '" data-id="' + full['idtbl_wood_type'] + '" data-type="1" data-toggle="tooltip" title="Activate Wood Type"><i class="fas fa-play"></i></button>';
                        }
                        
                        // Delete Button
                        button += '<button class="btn btn-danger btn-sm btnDelete ';
                        if(deletecheck != 1){ button += 'd-none'; }
                        button += '" data-id="' + full['idtbl_wood_type'] + '" data-toggle="tooltip" title="Delete Wood Type"><i class="fas fa-trash-alt"></i></button>';
                        
                        return '<div class="btn-group btn-group-sm">' + button + '</div>';
                    }
                }
            ],
            "columnDefs": [
                {
                    "targets": [1, 2], // Wood Type Name and Description columns
                    "className": "text-truncate"
                },
                {
                    "targets": [3], // Status column
                    "className": "text-center"
                }
            ],
            drawCallback: function(settings) {
                $('[data-toggle="tooltip"]').tooltip();
            }
        });

        // Form submission
        $('#woodtypeForm').on('submit', function(e) {
            e.preventDefault();
            
            // Check if user has add permission
            if(addcheck != 1 && $('#recordOption').val() == '1') {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to add new wood types.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#d33',
                    background: '#fff',
                    iconColor: '#ef4444'
                });
                return;
            }
            
            // Check if user has edit permission
            if(editcheck != 1 && $('#recordOption').val() == '2') {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to edit wood types.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#d33',
                    background: '#fff',
                    iconColor: '#ef4444'
                });
                return;
            }
            
            var formData = $(this).serialize();
            var isEdit = $('#recordOption').val() == '2';
            
            Swal.fire({
                title: isEdit ? 'Update Wood Type?' : 'Add New Wood Type?',
                text: isEdit ? 'Are you sure you want to update this wood type?' : 'Are you sure you want to add this new wood type?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: isEdit ? 'Yes, update it!' : 'Yes, add it!',
                cancelButtonText: 'Cancel',
                background: '#fff',
                iconColor: '#3b82f6'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        url: '<?php echo base_url() ?>Woodtype/Woodtypeinsertupdate',
                        data: formData,
                        dataType: 'json',
                        success: function(response) {
                            if(response.status == 'success') {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonColor: '#3085d6',
                                    confirmButtonText: 'OK',
                                    background: '#fff',
                                    iconColor: response.type === 'success' ? '#10b981' : 
                                              response.type === 'info' ? '#3b82f6' : 
                                              response.type === 'warning' ? '#f59e0b' : '#ef4444'
                                }).then(() => {
                                    resetForm();
                                    dataTable.ajax.reload(null, false); // Auto refresh without page reset
                                });
                            } else {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonColor: '#d33',
                                    confirmButtonText: 'OK',
                                    background: '#fff',
                                    iconColor: '#ef4444'
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.fire({
                                title: 'Error!',
                                text: 'An error occurred while processing your request: ' + error,
                                icon: 'error',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#d33',
                                background: '#fff',
                                iconColor: '#ef4444'
                            });
                        }
                    });
                }
            });
        });

        // View wood type details
        $('#dataTable tbody').on('click', '.btnView', function() {
            var id = $(this).data('id');
            
            $.ajax({
                type: "POST",
                data: { recordID: id },
                url: '<?php echo base_url() ?>Woodtype/Woodtypeedit',
                dataType: 'json',
                success: function(response) {
                    if(response.status == 'success') {
                        Swal.fire({
                            title: 'Wood Type Details',
                            html: `
                                <div class="text-left">
                                    <p><strong>Wood Type Name:</strong> ${response.data.woodtypename && response.data.woodtypename !== '-' ? response.data.woodtypename : '<span class="text-muted font-italic">- No Name -</span>'}</p>
                                    <p><strong>Description:</strong> ${response.data.description && response.data.description !== '-' ? response.data.description : '<span class="text-muted font-italic">- No Description -</span>'}</p>
                                    <p><strong>ID:</strong> ${response.data.id}</p>
                                    <p><strong>Status:</strong> ${response.data.status == 1 ? 'Active' : response.data.status == 2 ? 'Inactive' : 'Deleted'}</p>
                                </div>
                            `,
                            icon: 'info',
                            confirmButtonText: 'Close',
                            width: '500px',
                            background: '#fff',
                            iconColor: '#3b82f6'
                        });
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: response.message,
                            icon: 'error',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#d33',
                            background: '#fff',
                            iconColor: '#ef4444'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        title: 'Error!',
                        text: 'An error occurred while loading wood type details: ' + error,
                        icon: 'error',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#d33',
                        background: '#fff',
                        iconColor: '#ef4444'
                    });
                }
            });
        });

        // Edit wood type
        $('#dataTable tbody').on('click', '.btnEdit', function() {
            var id = $(this).data('id');
            
            // Check if user has edit permission
            if(editcheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to edit wood types.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#d33',
                    background: '#fff',
                    iconColor: '#ef4444'
                });
                return;
            }
            
            Swal.fire({
                title: 'Edit Wood Type?',
                text: 'Are you sure you want to edit this wood type?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, edit it!',
                cancelButtonText: 'Cancel',
                background: '#fff',
                iconColor: '#3b82f6'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        data: { recordID: id },
                        url: '<?php echo base_url() ?>Woodtype/Woodtypeedit',
                        dataType: 'json',
                        success: function(response) {
                            if(response.status == 'success') {
                                $('#recordID').val(response.data.id);
                                $('#woodtypename').val(response.data.woodtypename && response.data.woodtypename !== '-' ? response.data.woodtypename : ''); 
                                $('#description').val(response.data.description && response.data.description !== '-' ? response.data.description : '');
                                $('#recordOption').val('2');
                                $('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Update Wood Type');
                                $('#cancelBtn').removeClass('d-none');
                                
                                Swal.fire({
                                    title: 'Ready to Edit',
                                    text: 'Wood type details loaded. Make your changes and click Update Wood Type.',
                                    icon: 'info',
                                    confirmButtonText: 'OK',
                                    background: '#fff',
                                    iconColor: '#3b82f6'
                                });
                            } else {
                                Swal.fire({
                                    title: 'Error!',
                                    text: response.message,
                                    icon: 'error',
                                    confirmButtonText: 'OK',
                                    confirmButtonColor: '#d33',
                                    background: '#fff',
                                    iconColor: '#ef4444'
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.fire({
                                title: 'Error!',
                                text: 'An error occurred while loading wood type for editing: ' + error,
                                icon: 'error',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#d33',
                                background: '#fff',
                                iconColor: '#ef4444'
                            });
                        }
                    });
                }
            });
        });

        // Status change (Activate/Deactivate)
        $('#dataTable tbody').on('click', '.btnStatus', function() {
            var id = $(this).data('id');
            var type = $(this).data('type');
            var actionText = type == 1 ? 'activate' : 'deactivate';
            var actionTitle = type == 1 ? 'Activate' : 'Deactivate';
            
            // Check if user has status change permission
            if(statuscheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to ' + actionText + ' wood types.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#d33',
                    background: '#fff',
                    iconColor: '#ef4444'
                });
                return;
            }
            
            Swal.fire({
                title: `${actionTitle} Wood Type?`,
                text: `Are you sure you want to ${actionText} this wood type?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: type == 1 ? '#28a745' : '#f59e0b',
                cancelButtonColor: '#d33',
                confirmButtonText: `Yes, ${actionText} it!`,
                cancelButtonText: 'Cancel',
                background: '#fff',
                iconColor: type == 1 ? '#10b981' : '#f59e0b'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        data: { recordID: id, type: type },
                        url: '<?php echo base_url() ?>Woodtype/Woodtypestatus',
                        dataType: 'json',
                        success: function(response) {
                            if(response.status == 'success') {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK',
                                    background: '#fff',
                                    iconColor: response.type === 'success' ? '#10b981' : 
                                              response.type === 'warning' ? '#f59e0b' : '#ef4444'
                                }).then(() => {
                                    dataTable.ajax.reload(null, false); // Auto refresh without page reset
                                });
                            } else {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK',
                                    background: '#fff',
                                    iconColor: '#ef4444'
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.fire({
                                title: 'Error!',
                                text: 'An error occurred while changing status: ' + error,
                                icon: 'error',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#d33',
                                background: '#fff',
                                iconColor: '#ef4444'
                            });
                        }
                    });
                }
            });
        });

        // Delete wood type
        $('#dataTable tbody').on('click', '.btnDelete', function() {
            var id = $(this).data('id');
            
            // Check if user has delete permission
            if(deletecheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to delete wood types.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#d33',
                    background: '#fff',
                    iconColor: '#ef4444'
                });
                return;
            }
            
            Swal.fire({
                title: 'Delete Wood Type?',
                text: 'Are you sure you want to permanently delete this wood type? This action cannot be undone!',
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                background: '#fff',
                iconColor: '#ef4444'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        data: { recordID: id, type: 3 },
                        url: '<?php echo base_url() ?>Woodtype/Woodtypestatus',
                        dataType: 'json',
                        success: function(response) {
                            if(response.status == 'success') {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK',
                                    background: '#fff',
                                    iconColor: '#ef4444'
                                }).then(() => {
                                    dataTable.ajax.reload(null, false); // Auto refresh without page reset
                                });
                            } else {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK',
                                    background: '#fff',
                                    iconColor: '#ef4444'
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.fire({
                                title: 'Error!',
                                text: 'An error occurred while deleting: ' + error,
                                icon: 'error',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#d33',
                                background: '#fff',
                                iconColor: '#ef4444'
                            });
                        }
                    });
                }
            });
        });

        // Cancel button
        $('#cancelBtn').on('click', function() {
            Swal.fire({
                title: 'Cancel Editing?',
                text: 'Are you sure you want to cancel editing? All changes will be lost.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, cancel!',
                cancelButtonText: 'Continue editing',
                background: '#fff',
                iconColor: '#f59e0b'
            }).then((result) => {
                if (result.isConfirmed) {
                    resetForm();
                    Swal.fire({
                        title: 'Cancelled!',
                        text: 'Editing has been cancelled.',
                        icon: 'info',
                        confirmButtonText: 'OK',
                        background: '#fff',
                        iconColor: '#3b82f6'
                    });
                }
            });
        });

        function resetForm() {
            $('#woodtypeForm')[0].reset();
            $('#recordID').val('');
            $('#recordOption').val('1');
            $('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Add Wood Type');
            $('#cancelBtn').addClass('d-none');
            
            // Re-enable form fields if user has add permission
            if(addcheck == 1) {
                $('#woodtypename, #description').prop('disabled', false);
                $('#submitBtn').prop('disabled', false);
            }
        }
        
        // Disable form if user doesn't have add permission
        if(addcheck != 1) {
            $('#woodtypename, #description').prop('disabled', true);
            $('#submitBtn').prop('disabled', true);
        }
    });
</script>
<?php include "include/footer.php"; ?>
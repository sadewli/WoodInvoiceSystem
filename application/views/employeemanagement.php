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
                            <div class="page-header-icon"><i class="fas fa-users"></i></div>
                            <span>👥 Employee Management</span>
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
                                <form id="employeeForm" autocomplete="off">
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Employee Name</label>
                                        <input type="text" class="form-control form-control-sm" name="employee_name" id="employee_name" required placeholder="Enter employee name" <?php if($addcheck==0){echo 'disabled';} ?>>
                                        <small class="form-text text-muted">Enter full name of the employee</small>
                                    </div>
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Note</label>
                                        <textarea class="form-control form-control-sm" name="note" id="note" rows="3" placeholder="Enter any notes or remarks" <?php if($addcheck==0){echo 'disabled';} ?>></textarea>
                                        <small class="form-text text-muted">Additional information about the employee</small>
                                    </div>
                                    <div class="form-group mt-2 text-right">
                                        <button type="submit" id="submitBtn" class="btn btn-primary btn-sm px-4 w-100 w-md-auto" <?php if($addcheck==0){echo 'disabled';} ?>>
                                            <i class="far fa-save"></i>&nbsp;Add Employee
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
                                                <th>NO</th>
                                                <th>Employee Name</th>
                                                <th>Note</th>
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
                url: "<?php echo base_url() ?>scripts/employeelist.php",
                type: "POST",
                data: function(d) {
                    d.userID = '<?php echo $_SESSION['userid']; ?>';
                }
            },
            "order": [[ 0, "desc" ]],
            "columns": [
                { "data": "idtbl_employee_master" },
                { 
                    "data": "employee_name",
                    "render": function(data, type, full) {
                        // Show default value '-' if employee_name is empty or null
                        if (!data || data === '-' || data.trim() === '') {
                            return '<span class="text-muted font-italic">- No Name -</span>';
                        } else {
                            return data;
                        }
                    }
                },
                { 
                    "data": "note",
                    "render": function(data, type, full) {
                        // Show default value '-' if note is empty or null
                        if (!data || data === '-' || data.trim() === '') {
                            return '<span class="text-muted font-italic">- No Notes -</span>';
                        } else {
                            // Truncate long notes
                            if (data.length > 50) {
                                return data.substring(0, 50) + '...';
                            }
                            return data;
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
                        button += '<button class="btn btn-info btn-sm btnView mr-1" data-id="' + full['idtbl_employee_master'] + '" data-toggle="tooltip" title="View Employee"><i class="fas fa-eye"></i></button>';
                        
                        // Edit Button
                        button += '<button class="btn btn-primary btn-sm btnEdit mr-1 ';
                        if(editcheck != 1){ button += 'd-none'; }
                        button += '" data-id="' + full['idtbl_employee_master'] + '" data-toggle="tooltip" title="Edit Employee"><i class="fas fa-pen"></i></button>';
                        
                        // Status Buttons
                        if(full['status'] == 1){
                            button += '<button class="btn btn-warning btn-sm btnStatus mr-1 ';
                            if(statuscheck != 1){ button += 'd-none'; }
                            button += '" data-id="' + full['idtbl_employee_master'] + '" data-type="2" data-toggle="tooltip" title="Deactivate Employee"><i class="fas fa-pause"></i></button>';
                        } else if(full['status'] == 2) {
                            button += '<button class="btn btn-success btn-sm btnStatus mr-1 ';
                            if(statuscheck != 1){ button += 'd-none'; }
                            button += '" data-id="' + full['idtbl_employee_master'] + '" data-type="1" data-toggle="tooltip" title="Activate Employee"><i class="fas fa-play"></i></button>';
                        }
                        
                        // Delete Button
                        button += '<button class="btn btn-danger btn-sm btnDelete ';
                        if(deletecheck != 1){ button += 'd-none'; }
                        button += '" data-id="' + full['idtbl_employee_master'] + '" data-toggle="tooltip" title="Delete Employee"><i class="fas fa-trash-alt"></i></button>';
                        
                        return '<div class="btn-group btn-group-sm">' + button + '</div>';
                    }
                }
            ],
            "columnDefs": [
                {
                    "targets": [1, 2], // Employee Name, Note columns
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
        $('#employeeForm').on('submit', function(e) {
            e.preventDefault();
            
            // Check if user has add permission
            if(addcheck != 1 && $('#recordOption').val() == '1') {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to add new employees.',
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
                    text: 'You do not have permission to edit employees.',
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
                title: isEdit ? 'Update Employee?' : 'Add New Employee?',
                text: isEdit ? 'Are you sure you want to update this employee?' : 'Are you sure you want to add this new employee?',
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
                        url: '<?php echo base_url() ?>Employee/Employeeinsertupdate',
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

        // View employee details
        $('#dataTable tbody').on('click', '.btnView', function() {
            var id = $(this).data('id');
            
            $.ajax({
                type: "POST",
                data: { recordID: id },
                url: '<?php echo base_url() ?>Employee/Employeeedit',
                dataType: 'json',
                success: function(response) {
                    if(response.status == 'success') {
                        
                        Swal.fire({
                            title: 'Employee Details',
                            html: `
                                <div class="text-left">
                                    <p><strong>Employee Name:</strong> ${response.data.employee_name && response.data.employee_name !== '-' ? response.data.employee_name : '<span class="text-muted font-italic">- No Name -</span>'}</p>
                                    <p><strong>Note:</strong> ${response.data.note && response.data.note !== '-' ? response.data.note : '<span class="text-muted font-italic">- No Notes -</span>'}</p>
                                    <p><strong>ID:</strong> ${response.data.id}</p>
                                    <p><strong>Status:</strong> ${response.data.status == 1 ? 'Active' : response.data.status == 2 ? 'Inactive' : 'Deleted'}</p>
                                </div>
                            `,
                            icon: 'info',
                            confirmButtonText: 'Close',
                            width: '600px',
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
                        text: 'An error occurred while loading employee details: ' + error,
                        icon: 'error',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#d33',
                        background: '#fff',
                        iconColor: '#ef4444'
                    });
                }
            });
        });

        // Edit employee
        $('#dataTable tbody').on('click', '.btnEdit', function() {
            var id = $(this).data('id');
            
            // Check if user has edit permission
            if(editcheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to edit employees.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#d33',
                    background: '#fff',
                    iconColor: '#ef4444'
                });
                return;
            }
            
            Swal.fire({
                title: 'Edit Employee?',
                text: 'Are you sure you want to edit this employee?',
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
                        url: '<?php echo base_url() ?>Employee/Employeeedit',
                        dataType: 'json',
                        success: function(response) {
                            console.log('Edit response:', response);
                            if(response.status == 'success') {
                                $('#recordID').val(response.data.id);
                                $('#employee_name').val(response.data.employee_name && response.data.employee_name !== '-' ? response.data.employee_name : ''); 
                                $('#note').val(response.data.note && response.data.note !== '-' ? response.data.note : '');
                                $('#recordOption').val('2');
                                $('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Update Employee');
                                $('#cancelBtn').removeClass('d-none');
                                
                                Swal.fire({
                                    title: 'Ready to Edit',
                                    text: 'Employee details loaded. Make your changes and click Update Employee.',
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
                                text: 'An error occurred while loading employee for editing: ' + error,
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
                    text: 'You do not have permission to ' + actionText + ' employees.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#d33',
                    background: '#fff',
                    iconColor: '#ef4444'
                });
                return;
            }
            
            Swal.fire({
                title: `${actionTitle} Employee?`,
                text: `Are you sure you want to ${actionText} this employee?`,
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
                        url: '<?php echo base_url() ?>Employee/Employeestatus',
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

        // Delete employee
        $('#dataTable tbody').on('click', '.btnDelete', function() {
            var id = $(this).data('id');
            
            // Check if user has delete permission
            if(deletecheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to delete employees.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#d33',
                    background: '#fff',
                    iconColor: '#ef4444'
                });
                return;
            }
            
            Swal.fire({
                title: 'Delete Employee?',
                text: 'Are you sure you want to permanently delete this employee? This action cannot be undone!',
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
                        url: '<?php echo base_url() ?>Employee/Employeestatus',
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
            $('#employeeForm')[0].reset();
            $('#recordID').val('');
            $('#recordOption').val('1');
            $('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Add Employee');
            $('#cancelBtn').addClass('d-none');
            
            // Re-enable form fields if user has add permission
            if(addcheck == 1) {
                $('#employee_name, #note').prop('disabled', false);
                $('#submitBtn').prop('disabled', false);
            }
        }
        
        // Disable form if user doesn't have add permission
        if(addcheck != 1) {
            $('#employee_name, #note').prop('disabled', true);
            $('#submitBtn').prop('disabled', true);
        }
    });
</script>
<?php include "include/footer.php"; ?>
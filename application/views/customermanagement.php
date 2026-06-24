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
                            <span>👥 Customer Management</span>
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
                                <form id="customerForm" autocomplete="off">
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Customer ID</label>
                                        <input type="text" class="form-control form-control-sm" name="customer_code" id="customer_code" required placeholder="" <?php if($addcheck==0){echo 'disabled';} ?>>
                                    </div>
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Customer Name</label>
                                        <input type="text" class="form-control form-control-sm" name="customer_name" id="customer_name" required placeholder="" <?php if($addcheck==0){echo 'disabled';} ?>>
                                    </div>
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Contact Person</label>
                                        <input type="text" class="form-control form-control-sm" name="contact_person" id="contact_person" placeholder="" <?php if($addcheck==0){echo 'disabled';} ?>>
                                    </div>
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Address</label>
                                        <textarea class="form-control form-control-sm" name="address" id="address" rows="2" placeholder="" <?php if($addcheck==0){echo 'disabled';} ?>></textarea>
                                    </div>
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Phone</label>
                                        <input type="text" class="form-control form-control-sm" name="phone" id="phone" placeholder="" <?php if($addcheck==0){echo 'disabled';} ?>>
                                    </div>
                                    <div class="form-group">
                                        <label class="small font-weight-bold">Notes</label>
                                        <textarea class="form-control form-control-sm" name="note" id="note" rows="2" placeholder="" <?php if($addcheck==0){echo 'disabled';} ?>></textarea>
                                    </div>
                                    <div class="form-group mt-2 text-right">
                                        <button type="submit" id="submitBtn" class="btn btn-primary btn-sm px-4 w-100 w-md-auto" <?php if($addcheck==0){echo 'disabled';} ?>>
                                            <i class="far fa-save"></i>&nbsp;Add Customer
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
                                                <th>Customer Code</th>
                                                <th>Customer Name</th>
                                                <th>Contact Person</th>
                                                <th>Phone</th>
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
                url: "<?php echo base_url() ?>scripts/customerlist.php",
                type: "POST",
                data: function(d) {
                    d.userID = '<?php echo $_SESSION['userid']; ?>';
                }
            },
            "order": [[ 0, "desc" ]],
            "columns": [
                { "data": "idtbl_customer_master" },
                { "data": "customer_code" },
                { "data": "customer_name" },
                { 
                    "data": "contact_person",
                    "render": function(data, type, full) {
                        return data ? data : '<span class="text-muted">-</span>';
                    }
                },
                { 
                    "data": "phone",
                    "render": function(data, type, full) {
                        return data ? data : '<span class="text-muted">-</span>';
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
                        button += '<button class="btn btn-info btn-sm btnView mr-1" data-id="' + full['idtbl_customer_master'] + '" data-toggle="tooltip" title="View Customer"><i class="fas fa-eye"></i></button>';
                        
                        // Edit Button
                        button += '<button class="btn btn-primary btn-sm btnEdit mr-1 ';
                        if(editcheck != 1){ button += 'd-none'; }
                        button += '" data-id="' + full['idtbl_customer_master'] + '" data-toggle="tooltip" title="Edit Customer"><i class="fas fa-pen"></i></button>';
                        
                        // Status Buttons
                        if(full['status'] == 1){
                            button += '<button class="btn btn-warning btn-sm btnStatus mr-1 ';
                            if(statuscheck != 1){ button += 'd-none'; }
                            button += '" data-id="' + full['idtbl_customer_master'] + '" data-type="2" data-toggle="tooltip" title="Deactivate Customer"><i class="fas fa-pause"></i></button>';
                        } else if(full['status'] == 2) {
                            button += '<button class="btn btn-success btn-sm btnStatus mr-1 ';
                            if(statuscheck != 1){ button += 'd-none'; }
                            button += '" data-id="' + full['idtbl_customer_master'] + '" data-type="1" data-toggle="tooltip" title="Activate Customer"><i class="fas fa-play"></i></button>';
                        }
                        
                        // Delete Button
                        button += '<button class="btn btn-danger btn-sm btnDelete ';
                        if(deletecheck != 1){ button += 'd-none'; }
                        button += '" data-id="' + full['idtbl_customer_master'] + '" data-toggle="tooltip" title="Delete Customer"><i class="fas fa-trash-alt"></i></button>';
                        
                        return '<div class="btn-group btn-group-sm">' + button + '</div>';
                    }
                }
            ],
            "columnDefs": [
                {
                    "targets": [3, 4], // Contact Person, Phone columns
                    "className": "text-truncate"
                },
                {
                    "targets": [5], // Status column
                    "className": "text-center"
                }
            ],
            drawCallback: function(settings) {
                $('[data-toggle="tooltip"]').tooltip();
            }
        });

        // Form submission
        $('#customerForm').on('submit', function(e) {
            e.preventDefault();
            
            // Check if user has add permission
            if(addcheck != 1 && $('#recordOption').val() == '1') {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to add new customers.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            // Check if user has edit permission
            if(editcheck != 1 && $('#recordOption').val() == '2') {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to edit customers.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            var formData = $(this).serialize();
            var isEdit = $('#recordOption').val() == '2';
            
            Swal.fire({
                title: isEdit ? 'Update Customer?' : 'Add New Customer?',
                text: isEdit ? 'Are you sure you want to update this customer?' : 'Are you sure you want to add this new customer?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: isEdit ? 'Yes, update it!' : 'Yes, add it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        url: '<?php echo base_url() ?>Customer/Customerinsertupdate',
                        data: formData,
                        dataType: 'json',
                        success: function(response) {
                            if(response.status == 'success') {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonColor: '#3085d6',
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    resetForm();
                                    dataTable.ajax.reload();
                                });
                            } else {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonColor: '#d33',
                                    confirmButtonText: 'OK'
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.fire({
                                title: 'Error!',
                                text: 'An error occurred while processing your request: ' + error,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                }
            });
        });

        // View customer details
        $('#dataTable tbody').on('click', '.btnView', function() {
            var id = $(this).data('id');
            
            $.ajax({
                type: "POST",
                data: { recordID: id },
                url: '<?php echo base_url() ?>Customer/Customeredit',
                dataType: 'json',
                success: function(response) {
                    if(response.status == 'success') {
                        Swal.fire({
                            title: 'Customer Details',
                            html: `
                                <div class="text-left">
                                    <p><strong>Customer Code:</strong> ${response.data.customer_code}</p>
                                    <p><strong>Customer Name:</strong> ${response.data.customer_name}</p>
                                    <p><strong>Contact Person:</strong> ${response.data.contact_person || 'Not specified'}</p>
                                    <p><strong>Address:</strong> ${response.data.address || 'Not specified'}</p>
                                    <p><strong>Phone:</strong> ${response.data.phone || 'Not specified'}</p>
                                    <p><strong>Notes:</strong> ${response.data.note || 'No notes'}</p>
                                    <p><strong>ID:</strong> ${response.data.id}</p>
                                    <p><strong>Status:</strong> ${response.data.status == 1 ? 'Active' : response.data.status == 2 ? 'Inactive' : 'Deleted'}</p>
                                </div>
                            `,
                            icon: 'info',
                            confirmButtonText: 'Close',
                            width: '600px'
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
                error: function(xhr, status, error) {
                    Swal.fire({
                        title: 'Error!',
                        text: 'An error occurred while loading customer details: ' + error,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        });

        // Edit customer
        $('#dataTable tbody').on('click', '.btnEdit', function() {
            var id = $(this).data('id');
            
            // Check if user has edit permission
            if(editcheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to edit customers.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            Swal.fire({
                title: 'Edit Customer?',
                text: 'Are you sure you want to edit this customer?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, edit it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        data: { recordID: id },
                        url: '<?php echo base_url() ?>Customer/Customeredit',
                        dataType: 'json',
                        success: function(response) {
                            if(response.status == 'success') {
                                $('#recordID').val(response.data.id);
                                $('#customer_code').val(response.data.customer_code); 
                                $('#customer_name').val(response.data.customer_name);
                                $('#contact_person').val(response.data.contact_person);
                                $('#address').val(response.data.address);
                                $('#phone').val(response.data.phone);
                                $('#note').val(response.data.note);
                                $('#recordOption').val('2');
                                $('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Update Customer');
                                $('#cancelBtn').removeClass('d-none');
                                
                                Swal.fire({
                                    title: 'Ready to Edit',
                                    text: 'Customer details loaded. Make your changes and click Update Customer.',
                                    icon: 'info',
                                    confirmButtonText: 'OK'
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
                        error: function(xhr, status, error) {
                            Swal.fire({
                                title: 'Error!',
                                text: 'An error occurred while loading customer for editing: ' + error,
                                icon: 'error',
                                confirmButtonText: 'OK'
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
                    text: 'You do not have permission to ' + actionText + ' customers.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            Swal.fire({
                title: `${actionTitle} Customer?`,
                text: `Are you sure you want to ${actionText} this customer?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: type == 1 ? '#28a745' : '#ffc107',
                cancelButtonColor: '#d33',
                confirmButtonText: `Yes, ${actionText} it!`,
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        data: { recordID: id, type: type },
                        url: '<?php echo base_url() ?>Customer/Customerstatus',
                        dataType: 'json',
                        success: function(response) {
                            if(response.status == 'success') {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    dataTable.ajax.reload();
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
                            Swal.fire({
                                title: 'Error!',
                                text: 'An error occurred while changing status: ' + error,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                }
            });
        });

        // Delete customer
        $('#dataTable tbody').on('click', '.btnDelete', function() {
            var id = $(this).data('id');
            
            // Check if user has delete permission
            if(deletecheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to delete customers.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            Swal.fire({
                title: 'Delete Customer?',
                text: 'Are you sure you want to permanently delete this customer? This action cannot be undone!',
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        data: { recordID: id, type: 3 },
                        url: '<?php echo base_url() ?>Customer/Customerstatus',
                        dataType: 'json',
                        success: function(response) {
                            if(response.status == 'success') {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    dataTable.ajax.reload();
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
                            Swal.fire({
                                title: 'Error!',
                                text: 'An error occurred while deleting: ' + error,
                                icon: 'error',
                                confirmButtonText: 'OK'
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
                cancelButtonText: 'Continue editing'
            }).then((result) => {
                if (result.isConfirmed) {
                    resetForm();
                    Swal.fire({
                        title: 'Cancelled!',
                        text: 'Editing has been cancelled.',
                        icon: 'info',
                        confirmButtonText: 'OK'
                    });
                }
            });
        });

        function resetForm() {
            $('#customerForm')[0].reset();
            $('#recordID').val('');
            $('#recordOption').val('1');
            $('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Add Customer');
            $('#cancelBtn').addClass('d-none');
            
            // Re-enable form fields if user has add permission
            if(addcheck == 1) {
                $('#customer_code, #customer_name, #contact_person, #address, #phone, #note').prop('disabled', false);
                $('#submitBtn').prop('disabled', false);
            }
        }
        
        // Disable form if user doesn't have add permission
        if(addcheck != 1) {
            $('#customer_code, #customer_name, #contact_person, #address, #phone, #note').prop('disabled', true);
            $('#submitBtn').prop('disabled', true);
        }
    });
</script>
<?php include "include/footer.php"; ?>
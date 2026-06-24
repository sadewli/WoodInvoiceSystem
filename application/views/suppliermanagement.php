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
                            <span>🚚 Supplier Management</span>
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
                                <form id="supplierForm" autocomplete="off">
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Supplier Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-sm" name="supplier_name" id="supplier_name" required placeholder="Enter supplier name" <?php if($addcheck==0){echo 'disabled';} ?>>
                                        <small class="form-text text-muted">Enter name of the supplier</small>
                                    </div>
                                    
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Supplier Type <span class="text-danger">*</span></label>
                                        <select class="form-control form-control-sm" name="supplier_type" id="supplier_type" required <?php if($addcheck==0){echo 'disabled';} ?>>
                                            <option value="">Select Type</option>
                                            <option value="inside">Inside</option>
                                            <option value="outside">Outside</option>
                                        </select>
                                        <small class="form-text text-muted">Select supplier type</small>
                                    </div>
                                    
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Supplier Category</label>
                                        <select class="form-control form-control-sm" name="category_id" id="category_id" <?php if($addcheck==0){echo 'disabled';} ?>>
                                            <option value="">Select Category</option>
                                            <?php if(isset($categories) && !empty($categories)): ?>
                                                <?php foreach($categories as $category): ?>
                                                    <option value="<?php echo $category->category_id; ?>">
                                                        <?php echo htmlspecialchars($category->category_name); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                        <small class="form-text text-muted">Select supplier category (optional)</small>
                                    </div>
                                    
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Phone</label>
                                        <input type="text" class="form-control form-control-sm" name="phone" id="phone" placeholder="Enter phone number" <?php if($addcheck==0){echo 'disabled';} ?>>
                                        <small class="form-text text-muted">Enter contact phone number</small>
                                    </div>
                                    
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Address Line 1</label>
                                        <input type="text" class="form-control form-control-sm" name="address_line1" id="address_line1" placeholder="Enter address line 1" <?php if($addcheck==0){echo 'disabled';} ?>>
                                    </div>
                                    
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Address Line 2</label>
                                        <input type="text" class="form-control form-control-sm" name="address_line2" id="address_line2" placeholder="Enter address line 2" <?php if($addcheck==0){echo 'disabled';} ?>>
                                    </div>
                                    
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Address Line 3</label>
                                        <input type="text" class="form-control form-control-sm" name="address_line3" id="address_line3" placeholder="Enter address line 3" <?php if($addcheck==0){echo 'disabled';} ?>>
                                        <small class="form-text text-muted">Enter supplier address details</small>
                                    </div>
                                    
                                    <div class="form-group mt-2 text-right">
                                        <button type="submit" id="submitBtn" class="btn btn-primary btn-sm px-4 w-100 w-md-auto" <?php if($addcheck==0){echo 'disabled';} ?>>
                                            <i class="far fa-save"></i>&nbsp;Add Supplier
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
                                                <th>ID</th>
                                                <th>Supplier Name</th>
                                                <th>Type</th>
                                                <th>Category</th>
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
                url: "<?php echo base_url() ?>scripts/supplierlist.php",
                type: "POST",
                data: function(d) {
                    d.userID = '<?php echo $_SESSION['userid']; ?>';
                }
            },
            "order": [[ 0, "desc" ]],
            "columns": [
                { "data": "supplier_id" },
                { 
                    "data": "supplier_name",
                    "render": function(data, type, full) {
                        if (!data || data.trim() === '') {
                            return '<span class="text-muted font-italic">- No Name -</span>';
                        } else {
                            return data;
                        }
                    }
                },
                { 
                    "data": "supplier_type",
                    "render": function(data, type, full) {
                        if(data == 'inside') {
                            return '<span class="badge badge-primary">Inside</span>';
                        } else {
                            return '<span class="badge badge-secondary">Outside</span>';
                        }
                    }
                },
                { 
                    "data": "category_name",
                    "render": function(data, type, full) {
                        if (!data || data.trim() === '') {
                            return '<span class="text-muted font-italic">- No Category -</span>';
                        } else {
                            return data;
                        }
                    }
                },
                { 
                    "data": "phone",
                    "render": function(data, type, full) {
                        if (!data || data.trim() === '') {
                            return '<span class="text-muted font-italic">- No Phone -</span>';
                        } else {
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
                        button += '<button class="btn btn-info btn-sm btnView mr-1" data-id="' + full['supplier_id'] + '" data-toggle="tooltip" title="View Supplier"><i class="fas fa-eye"></i></button>';
                        
                        // Edit Button
                        button += '<button class="btn btn-primary btn-sm btnEdit mr-1 ';
                        if(editcheck != 1){ button += 'd-none'; }
                        button += '" data-id="' + full['supplier_id'] + '" data-toggle="tooltip" title="Edit Supplier"><i class="fas fa-pen"></i></button>';
                        
                        // Status Buttons
                        if(full['status'] == 1){
                            button += '<button class="btn btn-warning btn-sm btnStatus mr-1 ';
                            if(statuscheck != 1){ button += 'd-none'; }
                            button += '" data-id="' + full['supplier_id'] + '" data-type="2" data-toggle="tooltip" title="Deactivate Supplier"><i class="fas fa-pause"></i></button>';
                        } else if(full['status'] == 2) {
                            button += '<button class="btn btn-success btn-sm btnStatus mr-1 ';
                            if(statuscheck != 1){ button += 'd-none'; }
                            button += '" data-id="' + full['supplier_id'] + '" data-type="1" data-toggle="tooltip" title="Activate Supplier"><i class="fas fa-play"></i></button>';
                        }
                        
                        // Delete Button
                        button += '<button class="btn btn-danger btn-sm btnDelete ';
                        if(deletecheck != 1){ button += 'd-none'; }
                        button += '" data-id="' + full['supplier_id'] + '" data-toggle="tooltip" title="Delete Supplier"><i class="fas fa-trash-alt"></i></button>';
                        
                        return '<div class="btn-group btn-group-sm">' + button + '</div>';
                    }
                }
            ],
            "columnDefs": [
                {
                    "targets": [1, 3, 4],
                    "className": "text-truncate"
                },
                {
                    "targets": [2, 5],
                    "className": "text-center"
                }
            ],
            drawCallback: function(settings) {
                $('[data-toggle="tooltip"]').tooltip();
            }
        });

        // Form submission
        $('#supplierForm').on('submit', function(e) {
            e.preventDefault();
            
            if(addcheck != 1 && $('#recordOption').val() == '1') {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to add new suppliers.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#d33',
                    background: '#fff',
                    iconColor: '#ef4444'
                });
                return;
            }
            
            if(editcheck != 1 && $('#recordOption').val() == '2') {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to edit suppliers.',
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
                title: isEdit ? 'Update Supplier?' : 'Add New Supplier?',
                text: isEdit ? 'Are you sure you want to update this supplier?' : 'Are you sure you want to add this new supplier?',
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
                        url: '<?php echo base_url() ?>Supplier/Supplierinsertupdate',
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
                                    dataTable.ajax.reload(null, false);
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

        // View supplier details
        $('#dataTable tbody').on('click', '.btnView', function() {
            var id = $(this).data('id');
            
            $.ajax({
                type: "POST",
                data: { recordID: id },
                url: '<?php echo base_url() ?>Supplier/Supplieredit',
                dataType: 'json',
                success: function(response) {
                    if(response.status == 'success') {
                        Swal.fire({
                            title: 'Supplier Details',
                            html: `
                                <div class="text-left">
                                    <p><strong>Supplier Name:</strong> ${response.data.supplier_name || '<span class="text-muted font-italic">- No Name -</span>'}</p>
                                    <p><strong>Type:</strong> ${response.data.supplier_type == 'inside' ? '<span class="badge badge-primary">Inside</span>' : '<span class="badge badge-secondary">Outside</span>'}</p>
                                    <p><strong>Category ID:</strong> ${response.data.category_id || '<span class="text-muted font-italic">- No Category -</span>'}</p>
                                    <p><strong>Phone:</strong> ${response.data.phone || '<span class="text-muted font-italic">- No Phone -</span>'}</p>
                                    <p><strong>Address Line 1:</strong> ${response.data.address_line1 || '<span class="text-muted font-italic">- Not Provided -</span>'}</p>
                                    <p><strong>Address Line 2:</strong> ${response.data.address_line2 || '<span class="text-muted font-italic">- Not Provided -</span>'}</p>
                                    <p><strong>Address Line 3:</strong> ${response.data.address_line3 || '<span class="text-muted font-italic">- Not Provided -</span>'}</p>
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
                        text: 'An error occurred while loading supplier details: ' + error,
                        icon: 'error',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#d33',
                        background: '#fff',
                        iconColor: '#ef4444'
                    });
                }
            });
        });

        // Edit supplier
        $('#dataTable tbody').on('click', '.btnEdit', function() {
            var id = $(this).data('id');
            
            if(editcheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to edit suppliers.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#d33',
                    background: '#fff',
                    iconColor: '#ef4444'
                });
                return;
            }
            
            Swal.fire({
                title: 'Edit Supplier?',
                text: 'Are you sure you want to edit this supplier?',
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
                        url: '<?php echo base_url() ?>Supplier/Supplieredit',
                        dataType: 'json',
                        success: function(response) {
                            if(response.status == 'success') {
                                $('#recordID').val(response.data.id);
                                $('#supplier_name').val(response.data.supplier_name || '');
                                $('#supplier_type').val(response.data.supplier_type);
                                $('#category_id').val(response.data.category_id || '');
                                $('#phone').val(response.data.phone || '');
                                $('#address_line1').val(response.data.address_line1 || '');
                                $('#address_line2').val(response.data.address_line2 || '');
                                $('#address_line3').val(response.data.address_line3 || '');
                                $('#recordOption').val('2');
                                $('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Update Supplier');
                                $('#cancelBtn').removeClass('d-none');
                                
                                Swal.fire({
                                    title: 'Ready to Edit',
                                    text: 'Supplier details loaded. Make your changes and click Update Supplier.',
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
                                text: 'An error occurred while loading supplier for editing: ' + error,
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
            
            if(statuscheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to ' + actionText + ' suppliers.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#d33',
                    background: '#fff',
                    iconColor: '#ef4444'
                });
                return;
            }
            
            Swal.fire({
                title: `${actionTitle} Supplier?`,
                text: `Are you sure you want to ${actionText} this supplier?`,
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
                        url: '<?php echo base_url() ?>Supplier/Supplierstatus',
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
                                    dataTable.ajax.reload(null, false);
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

        // Delete supplier
        $('#dataTable tbody').on('click', '.btnDelete', function() {
            var id = $(this).data('id');
            
            if(deletecheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to delete suppliers.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#d33',
                    background: '#fff',
                    iconColor: '#ef4444'
                });
                return;
            }
            
            Swal.fire({
                title: 'Delete Supplier?',
                text: 'Are you sure you want to permanently delete this supplier? This action cannot be undone!',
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
                        url: '<?php echo base_url() ?>Supplier/Supplierstatus',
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
                                    dataTable.ajax.reload(null, false);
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
            $('#supplierForm')[0].reset();
            $('#recordID').val('');
            $('#recordOption').val('1');
            $('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Add Supplier');
            $('#cancelBtn').addClass('d-none');
            
            if(addcheck == 1) {
                $('#supplier_name, #supplier_type, #category_id, #phone, #address_line1, #address_line2, #address_line3').prop('disabled', false);
                $('#submitBtn').prop('disabled', false);
            }
        }
        
        if(addcheck != 1) {
            $('#supplier_name, #supplier_type, #category_id, #phone, #address_line1, #address_line2, #address_line3').prop('disabled', true);
            $('#submitBtn').prop('disabled', true);
        }
    });
</script>
<?php include "include/footer.php"; ?>
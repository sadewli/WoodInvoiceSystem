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
                            <div class="page-header-icon"><i class="fas fa-list-ul"></i></div>
                            <span>📋 Income Sub Categories</span>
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
                                <form id="subCategoryForm" autocomplete="off">
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Main Category <span class="text-danger">*</span></label>
                                        <select class="form-control form-control-sm" name="main_category_id" id="main_category_id" required <?php if($addcheck==0){echo 'disabled';} ?>>
                                            <option value="">Select Main Category</option>
                                            <?php 
                                            if(isset($main_categories) && $main_categories['status'] == 'success') {
                                                foreach($main_categories['data'] as $category) {
                                                    echo '<option value="'.$category['id'].'">'.$category['main_category_name'].'</option>';
                                                }
                                            }
                                            ?>
                                        </select>
                                        <small class="form-text text-muted">Select main category for this sub category</small>
                                    </div>
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Sub Category Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-sm" name="sub_category_name" id="sub_category_name" required placeholder="e.g., Export Sales, Local Sales" <?php if($addcheck==0){echo 'disabled';} ?>>
                                        <small class="form-text text-muted">Enter sub category name under selected main category</small>
                                    </div>
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Description</label>
                                        <textarea class="form-control form-control-sm" name="description" id="description" rows="3" placeholder="Enter description" <?php if($addcheck==0){echo 'disabled';} ?>></textarea>
                                        <small class="form-text text-muted">Additional information about the sub category</small>
                                    </div>
                                    <div class="form-group mt-2 text-right">
                                        <button type="submit" id="submitBtn" class="btn btn-primary btn-sm px-4 w-100 w-md-auto" <?php if($addcheck==0){echo 'disabled';} ?>>
                                            <i class="far fa-save"></i>&nbsp;Add Sub Category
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
                                                <th>Main Category</th>
                                                <th>Sub Category Name</th>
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

        // Load main categories for dropdown
        function loadMainCategories(selectedId = '') {
            $.ajax({
                type: "GET",
                url: '<?php echo base_url() ?>Income/GetActiveMainCategories',
                dataType: 'json',
                success: function(response) {
                    if(response.status == 'success') {
                        var options = '<option value="">Select Main Category</option>';
                        $.each(response.data, function(index, category) {
                            var selected = (category.id == selectedId) ? 'selected' : '';
                            options += '<option value="' + category.id + '" ' + selected + '>' + category.main_category_name + '</option>';
                        });
                        $('#main_category_id').html(options);
                        
                        // Enable/disable based on permissions
                        if(addcheck == 1) {
                            $('#main_category_id').prop('disabled', false);
                        }
                    }
                },
                error: function() {
                    $('#main_category_id').html('<option value="">Error loading categories</option>');
                }
            });
        }

        // Initialize DataTable
        var dataTable = $('#dataTable').DataTable({
            "destroy": true,
            "processing": true,
            "serverSide": true,
            "responsive": true,
            "ajax": {
                "url": "<?php echo base_url() ?>scripts/incomeSubCategoryList.php",
                "type": "POST",
                "data": function(d) {
                    d.userID = '<?php echo $_SESSION['userid']; ?>';
                },
                "error": function(xhr, error, thrown) {
                    console.log('DataTables error:', error);
                    console.log('Response:', xhr.responseText);
                }
            },
            "order": [[ 0, "desc" ]],
            "columns": [
                { "data": "id" },
                { 
                    "data": "main_category_name",
                    "render": function(data, type, full) {
                        if (!data || data === '-' || data.trim() === '') {
                            return '<span class="text-muted font-italic">- No Main Category -</span>';
                        } else {
                            return data;
                        }
                    }
                },
                { 
                    "data": "sub_category_name",
                    "render": function(data, type, full) {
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
                        if (!data || data === '-' || data.trim() === '') {
                            return '<span class="text-muted font-italic">- No Description -</span>';
                        } else {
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
                        
                        // View Button
                        button += '<button class="btn btn-info btn-sm btnView mr-1" data-id="' + full['id'] + '" title="View"><i class="fas fa-eye"></i></button>';
                        
                        // Edit Button
                        if(editcheck == 1) {
                            button += '<button class="btn btn-primary btn-sm btnEdit mr-1" data-id="' + full['id'] + '" title="Edit"><i class="fas fa-pen"></i></button>';
                        }
                        
                        // Status Buttons
                        if(statuscheck == 1) {
                            if(full['status'] == 1){
                                button += '<button class="btn btn-warning btn-sm btnStatus mr-1" data-id="' + full['id'] + '" data-type="2" title="Deactivate"><i class="fas fa-pause"></i></button>';
                            } else if(full['status'] == 2) {
                                button += '<button class="btn btn-success btn-sm btnStatus mr-1" data-id="' + full['id'] + '" data-type="1" title="Activate"><i class="fas fa-play"></i></button>';
                            }
                        }
                        
                        // Delete Button
                        if(deletecheck == 1) {
                            button += '<button class="btn btn-danger btn-sm btnDelete" data-id="' + full['id'] + '" title="Delete"><i class="fas fa-trash-alt"></i></button>';
                        }
                        
                        return '<div class="btn-group btn-group-sm">' + button + '</div>';
                    }
                }
            ],
            "columnDefs": [
                {
                    "targets": [1, 2, 3],
                    "className": "text-truncate"
                },
                {
                    "targets": [4],
                    "className": "text-center"
                }
            ],
            "language": {
                "emptyTable": "No sub categories found",
                "processing": "Loading...",
                "search": "Search:",
                "lengthMenu": "Show _MENU_ entries",
                "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                "infoEmpty": "Showing 0 to 0 of 0 entries",
                "infoFiltered": "(filtered from _MAX_ total entries)",
                "zeroRecords": "No matching records found"
            }
        });

        // Form submission handler
        $('#subCategoryForm').on('submit', function(e) {
            e.preventDefault();
            
            var isEdit = $('#recordOption').val() == '2';
            
            // Check permissions
            if((!isEdit && addcheck != 1) || (isEdit && editcheck != 1)) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to perform this action.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            // Form validation
            if($('#main_category_id').val() === '') {
                Swal.fire({
                    title: 'Validation Error!',
                    text: 'Please select a main category.',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                $('#main_category_id').focus();
                return;
            }
            
            if($('#sub_category_name').val().trim() === '') {
                Swal.fire({
                    title: 'Validation Error!',
                    text: 'Sub category name is required.',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                $('#sub_category_name').focus();
                return;
            }
            
            var formData = $(this).serialize();
            
            Swal.fire({
                title: isEdit ? 'Update Sub Category?' : 'Add New Sub Category?',
                text: isEdit ? 'Are you sure you want to update this sub category?' : 'Are you sure you want to add this new sub category?',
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
                        url: '<?php echo base_url() ?>Income/IncomeSubCategoryinsertupdate',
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
                url: '<?php echo base_url() ?>Income/IncomeSubCategoryedit',
                dataType: 'json',
                success: function(response) {
                    if(response.status == 'success') {
                        Swal.fire({
                            title: 'Sub Category Details',
                            html: `
                                <div class="text-left">
                                    <p><strong>ID:</strong> ${response.data.id}</p>
                                    <p><strong>Main Category:</strong> ${response.data.main_category_name || '-'}</p>
                                    <p><strong>Sub Category Name:</strong> ${response.data.sub_category_name || '-'}</p>
                                    <p><strong>Description:</strong> ${response.data.description || '-'}</p>
                                    <p><strong>Status:</strong> ${response.data.status == 1 ? 'Active' : response.data.status == 2 ? 'Inactive' : 'Deleted'}</p>
                                </div>
                            `,
                            icon: 'info',
                            confirmButtonText: 'Close',
                            width: '500px'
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
                        text: 'Failed to load sub category details',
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
                    text: 'You do not have permission to edit sub categories.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            Swal.fire({
                title: 'Edit Sub Category?',
                text: 'Are you sure you want to edit this sub category?',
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
                        url: '<?php echo base_url() ?>Income/IncomeSubCategoryedit',
                        dataType: 'json',
                        success: function(response) {
                            if(response.status == 'success') {
                                // Load categories first
                                loadMainCategories(response.data.main_category_id);
                                
                                // Set form values
                                $('#recordID').val(response.data.id);
                                $('#sub_category_name').val(response.data.sub_category_name);
                                $('#description').val(response.data.description);
                                $('#recordOption').val('2');
                                $('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Update Sub Category');
                                $('#cancelBtn').removeClass('d-none');
                                
                                // Enable form if disabled
                                if(editcheck == 1) {
                                    $('#main_category_id, #sub_category_name, #description').prop('disabled', false);
                                    $('#submitBtn').prop('disabled', false);
                                }
                                
                                Swal.fire({
                                    title: 'Ready to Edit',
                                    text: 'Sub category loaded for editing.',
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
                        error: function() {
                            Swal.fire({
                                title: 'Error!',
                                text: 'Failed to load sub category for editing',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                }
            });
        });

        // Status button click
        $('#dataTable tbody').on('click', '.btnStatus', function() {
            var id = $(this).data('id');
            var type = $(this).data('type');
            var actionText = type == 1 ? 'activate' : 'deactivate';
            var actionTitle = type == 1 ? 'Activate' : 'Deactivate';
            
            if(statuscheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to change sub category status.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            Swal.fire({
                title: `${actionTitle} Sub Category?`,
                text: `Are you sure you want to ${actionText} this sub category?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: type == 1 ? '#28a745' : '#f59e0b',
                cancelButtonColor: '#d33',
                confirmButtonText: `Yes, ${actionText} it!`,
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        data: { recordID: id, type: type },
                        url: '<?php echo base_url() ?>Income/IncomeSubCategorystatus',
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
                                text: 'Failed to change status',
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
                    text: 'You do not have permission to delete sub categories.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            Swal.fire({
                title: 'Delete Sub Category?',
                text: 'Are you sure you want to permanently delete this sub category? This action cannot be undone!',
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
                        url: '<?php echo base_url() ?>Income/IncomeSubCategorystatus',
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
                                text: 'Failed to delete sub category',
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

        // Reset form function
        function resetForm() {
            $('#subCategoryForm')[0].reset();
            $('#recordID').val('');
            $('#recordOption').val('1');
            $('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Add Sub Category');
            $('#cancelBtn').addClass('d-none');
            
            // Load fresh categories
            loadMainCategories();
            
            // Set permissions
            if(addcheck == 1) {
                $('#main_category_id, #sub_category_name, #description').prop('disabled', false);
                $('#submitBtn').prop('disabled', false);
            } else {
                $('#main_category_id, #sub_category_name, #description').prop('disabled', true);
                $('#submitBtn').prop('disabled', true);
            }
        }

        // Initialize form based on permissions
        if(addcheck != 1) {
            $('#main_category_id, #sub_category_name, #description').prop('disabled', true);
            $('#submitBtn').prop('disabled', true);
        }
        
        // Initial load of main categories
        loadMainCategories();
        
        // Add tooltips
        $('[title]').tooltip({
            trigger: 'hover'
        });
    });
</script>
<?php include "include/footer.php"; ?>
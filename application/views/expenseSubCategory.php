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
                            <span>📊 Expense Sub Categories</span>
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
                                        <input type="text" class="form-control form-control-sm" name="sub_category_name" id="sub_category_name" required placeholder="e.g., Electricity, Water, Telephone" <?php if($addcheck==0){echo 'disabled';} ?>>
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
                                                <th>NO</th>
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

        // Load main categories dynamically
        function loadMainCategories(selectedId = '') {
            $.ajax({
                type: "GET",
                url: '<?php echo base_url() ?>Expense/GetActiveMainCategories',
                dataType: 'json',
                success: function(response) {
                    if(response.status == 'success') {
                        var options = '<option value="">Select Main Category</option>';
                        $.each(response.data, function(index, category) {
                            var selected = (category.id == selectedId) ? 'selected' : '';
                            options += '<option value="' + category.id + '" ' + selected + '>' + category.main_category_name + '</option>';
                        });
                        $('#main_category_id').html(options);
                    }
                }
            });
        }

        // Initialize DataTable
        var dataTable = $('#dataTable').DataTable({
            "destroy": true,
            "processing": true,
            "serverSide": true,
            "responsive": true,
            ajax: {
                url: "<?php echo base_url() ?>scripts/expenseSubCategoryList.php",
                type: "POST",
                data: function(d) {
                    d.userID = '<?php echo $_SESSION['userid']; ?>';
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
                        
                        // View Button - Always visible
                        button += '<button class="btn btn-info btn-sm btnView mr-1" data-id="' + full['id'] + '" data-toggle="tooltip" title="View Sub Category"><i class="fas fa-eye"></i></button>';
                        
                        // Edit Button
                        button += '<button class="btn btn-primary btn-sm btnEdit mr-1 ';
                        if(editcheck != 1){ button += 'd-none'; }
                        button += '" data-id="' + full['id'] + '" data-toggle="tooltip" title="Edit Sub Category"><i class="fas fa-pen"></i></button>';
                        
                        // Status Buttons
                        if(full['status'] == 1){
                            button += '<button class="btn btn-warning btn-sm btnStatus mr-1 ';
                            if(statuscheck != 1){ button += 'd-none'; }
                            button += '" data-id="' + full['id'] + '" data-type="2" data-toggle="tooltip" title="Deactivate Sub Category"><i class="fas fa-pause"></i></button>';
                        } else if(full['status'] == 2) {
                            button += '<button class="btn btn-success btn-sm btnStatus mr-1 ';
                            if(statuscheck != 1){ button += 'd-none'; }
                            button += '" data-id="' + full['id'] + '" data-type="1" data-toggle="tooltip" title="Activate Sub Category"><i class="fas fa-play"></i></button>';
                        }
                        
                        // Delete Button
                        button += '<button class="btn btn-danger btn-sm btnDelete ';
                        if(deletecheck != 1){ button += 'd-none'; }
                        button += '" data-id="' + full['id'] + '" data-toggle="tooltip" title="Delete Sub Category"><i class="fas fa-trash-alt"></i></button>';
                        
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
            drawCallback: function(settings) {
                $('[data-toggle="tooltip"]').tooltip();
            }
        });

        // Form submission
        $('#subCategoryForm').on('submit', function(e) {
            e.preventDefault();
            
            if(addcheck != 1 && $('#recordOption').val() == '1') {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to add new sub categories.',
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
                    text: 'You do not have permission to edit sub categories.',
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
            
            // Validate main category selection
            if($('#main_category_id').val() === '') {
                Swal.fire({
                    title: 'Validation Error!',
                    text: 'Please select a main category.',
                    icon: 'warning',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#f59e0b',
                    background: '#fff',
                    iconColor: '#f59e0b'
                });
                return;
            }
            
            Swal.fire({
                title: isEdit ? 'Update Sub Category?' : 'Add New Sub Category?',
                text: isEdit ? 'Are you sure you want to update this sub category?' : 'Are you sure you want to add this new sub category?',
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
                        url: '<?php echo base_url() ?>Expense/ExpenseSubCategoryinsertupdate',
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

        // View sub category details
        $('#dataTable tbody').on('click', '.btnView', function() {
            var id = $(this).data('id');
            
            $.ajax({
                type: "POST",
                data: { recordID: id },
                url: '<?php echo base_url() ?>Expense/ExpenseSubCategoryedit',
                dataType: 'json',
                success: function(response) {
                    if(response.status == 'success') {
                        Swal.fire({
                            title: 'Sub Category Details',
                            html: `
                                <div class="text-left">
                                    <p><strong>Main Category:</strong> ${response.data.main_category_name && response.data.main_category_name !== '-' ? response.data.main_category_name : '<span class="text-muted font-italic">- No Main Category -</span>'}</p>
                                    <p><strong>Sub Category Name:</strong> ${response.data.sub_category_name && response.data.sub_category_name !== '-' ? response.data.sub_category_name : '<span class="text-muted font-italic">- No Name -</span>'}</p>
                                    <p><strong>Description:</strong> ${response.data.description && response.data.description !== '-' ? response.data.description : '<span class="text-muted font-italic">- No Description -</span>'}</p>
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
                        text: 'An error occurred while loading sub category details: ' + error,
                        icon: 'error',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#d33',
                        background: '#fff',
                        iconColor: '#ef4444'
                    });
                }
            });
        });

        // Edit sub category
        $('#dataTable tbody').on('click', '.btnEdit', function() {
            var id = $(this).data('id');
            
            if(editcheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to edit sub categories.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#d33',
                    background: '#fff',
                    iconColor: '#ef4444'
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
                cancelButtonText: 'Cancel',
                background: '#fff',
                iconColor: '#3b82f6'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        data: { recordID: id },
                        url: '<?php echo base_url() ?>Expense/ExpenseSubCategoryedit',
                        dataType: 'json',
                        success: function(response) {
                            if(response.status == 'success') {
                                loadMainCategories(response.data.main_category_id).then(() => {
                                    $('#recordID').val(response.data.id);
                                    $('#main_category_id').val(response.data.main_category_id);
                                    $('#sub_category_name').val(response.data.sub_category_name && response.data.sub_category_name !== '-' ? response.data.sub_category_name : '');
                                    $('#description').val(response.data.description && response.data.description !== '-' ? response.data.description : '');
                                    $('#recordOption').val('2');
                                    $('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Update Sub Category');
                                    $('#cancelBtn').removeClass('d-none');
                                    
                                    Swal.fire({
                                        title: 'Ready to Edit',
                                        text: 'Sub category details loaded. Make your changes and click Update Sub Category.',
                                        icon: 'info',
                                        confirmButtonText: 'OK',
                                        background: '#fff',
                                        iconColor: '#3b82f6'
                                    });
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
                                text: 'An error occurred while loading sub category for editing: ' + error,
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
                    text: 'You do not have permission to ' + actionText + ' sub categories.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#d33',
                    background: '#fff',
                    iconColor: '#ef4444'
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
                cancelButtonText: 'Cancel',
                background: '#fff',
                iconColor: type == 1 ? '#10b981' : '#f59e0b'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        data: { recordID: id, type: type },
                        url: '<?php echo base_url() ?>Expense/ExpenseSubCategorystatus',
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

        // Delete sub category
        $('#dataTable tbody').on('click', '.btnDelete', function() {
            var id = $(this).data('id');
            
            if(deletecheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to delete sub categories.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#d33',
                    background: '#fff',
                    iconColor: '#ef4444'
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
                cancelButtonText: 'Cancel',
                background: '#fff',
                iconColor: '#ef4444'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        data: { recordID: id, type: 3 },
                        url: '<?php echo base_url() ?>Expense/ExpenseSubCategorystatus',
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
            $('#subCategoryForm')[0].reset();
            $('#recordID').val('');
            $('#recordOption').val('1');
            $('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Add Sub Category');
            $('#cancelBtn').addClass('d-none');
            loadMainCategories();
            
            if(addcheck == 1) {
                $('#main_category_id, #sub_category_name, #description').prop('disabled', false);
                $('#submitBtn').prop('disabled', false);
            }
        }
        
        if(addcheck != 1) {
            $('#main_category_id, #sub_category_name, #description').prop('disabled', true);
            $('#submitBtn').prop('disabled', true);
        }
        
        // Initial load of main categories
        loadMainCategories();
    });
</script>
<?php include "include/footer.php"; ?>
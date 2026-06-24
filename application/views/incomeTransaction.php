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
                                    <div class="page-header-icon"><i class="fas fa-money-bill-wave"></i></div>
                                    <span>💰 Income Transaction Management</span>
                                </h1>
                            </div>
                            <div>
                                <?php if($addcheck == 1): ?>
                                <button type="button" class="btn btn-primary btn-sm" id="addNewBtn">
                                    <i class="fas fa-plus-circle"></i> Add New Income Transaction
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
                        <!-- INCOME LIST TABLE -->
                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive pb-3">
                                    <table class="table table-bordered table-striped table-sm nowrap w-100" id="dataTable">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>ID</th>
                                                <th>Date</th>
                                                <th>Main Category</th>
                                                <th>Sub Category</th>
                                                <th class="text-right">Amount (Rs.)</th>
                                                <th class="text-right">Tax (Rs.)</th>
                                                <th class="text-right">Total Income (Rs.)</th>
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

<!-- Add/Edit Income Transaction Modal -->
<div class="modal fade" id="incomeTransactionModal" tabindex="-1" role="dialog" aria-labelledby="incomeTransactionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="incomeTransactionModalLabel">
                    <i class="fas fa-money-bill-wave"></i> Add New Income Transaction
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-white">&times;</span>
                </button>
            </div>
            <form id="incomeTransactionForm" autocomplete="off">
                <div class="modal-body">
                    <div class="container-fluid">
                        <div class="row">
                            <!-- LEFT SIDE: Transaction and Category Details -->
                            <div class="col-md-6">
                                <!-- Transaction Date -->
                                <div class="mb-3">
                                    <label class="small font-weight-bold">Transaction Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control form-control-sm" name="transaction_date" id="transaction_date" value="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                                
                                <!-- Main Category -->
                                <div class="mb-3">
                                    <label class="small font-weight-bold">Main Category <span class="text-danger">*</span></label>
                                    <select class="form-control form-control-sm" name="main_category_id" id="main_category_id" required>
                                        <option value="">Select Main Category</option>
                                        <?php 
                                        if(isset($main_categories) && $main_categories['status'] == 'success') {
                                            foreach($main_categories['data'] as $category) {
                                                echo '<option value="'.$category['id'].'">'.$category['main_category_name'].'</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                
                                <!-- Sub Category -->
                                <div class="mb-3">
                                    <label class="small font-weight-bold">Sub Category <span class="text-danger">*</span></label>
                                    <select class="form-control form-control-sm" name="sub_category_id" id="sub_category_id" required disabled>
                                        <option value="">Select Sub Category</option>
                                    </select>
                                </div>
                            </div>
                            
                            <!-- RIGHT SIDE: Supplier and Description -->
                            <div class="col-md-6">
                                <!-- Supplier Category -->
                                <div class="mb-3">
                                    <label class="small font-weight-bold">Supplier Category</label>
                                    <select class="form-control form-control-sm" name="supplier_category_id" id="supplier_category_id">
                                        <option value="">Select Supplier Category</option>
                                        <?php 
                                        if(isset($supplier_categories) && $supplier_categories['status'] == 'success') {
                                            foreach($supplier_categories['data'] as $category) {
                                                echo '<option value="'.$category['category_id'].'">'.$category['category_name'].'</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                
                                <!-- Supplier -->
                                <div class="mb-3">
                                    <label class="small font-weight-bold">Supplier</label>
                                    <select class="form-control form-control-sm" name="supplier_id" id="supplier_id" disabled>
                                        <option value="">Select Supplier</option>
                                    </select>
                                </div>
                                
                                <!-- Description -->
                                <div class="mb-3">
                                    <label class="small font-weight-bold">Description</label>
                                    <textarea class="form-control form-control-sm" name="description" id="description" rows="3" placeholder="Enter description"></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Income Amount Section with live auto-calculate -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card border-success mb-3">
                                    <div class="card-header bg-success text-white py-2">
                                        <h6 class="mb-0"><i class="fas fa-calculator"></i> Income Amount Details</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <!-- Amount -->
                                            <div class="col-md-4 mb-2">
                                                <label class="small font-weight-bold">Amount (Rs.) <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control form-control-sm" name="amount" id="amount" required placeholder="0.00">
                                                <small class="form-text text-muted">Enter income amount</small>
                                            </div>
                                            
                                            <!-- Tax Amount -->
                                            <div class="col-md-4 mb-2">
                                                <label class="small font-weight-bold">Tax Amount (Rs.)</label>
                                                <input type="text" class="form-control form-control-sm" name="tax_amount" id="tax_amount" placeholder="0.00">
                                                <small class="form-text text-muted">Enter tax amount (optional)</small>
                                            </div>
                                            
                                            <!-- Total Income -->
                                            <div class="col-md-4 mb-2">
                                                <label class="small font-weight-bold">Total Income (Rs.) <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control form-control-sm" name="total_amount" id="total_amount" required placeholder="0.00" readonly>
                                                <small class="form-text text-muted">Auto-calculated total</small>
                                            </div>
                                        </div>
                                        
                                        <!-- Live calculation status -->
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="alert alert-info py-2 mb-0" id="calcStatus">
                                                    <i class="fas fa-info-circle"></i> Total will update automatically when you enter Amount and Tax
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                        <i class="fas fa-times"></i> Close
                    </button>
                    <button type="submit" class="btn btn-primary btn-sm" id="submitBtn">
                        <i class="far fa-save"></i> Save Income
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
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="viewDetailsModalLabel">
                    <i class="fas fa-eye"></i> Income Transaction Details
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-white">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="transactionDetails"></div>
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

        // Live auto-calculate function
        function calculateTotal() {
            var amount = parseFloat($('#amount').val().replace(/,/g, '')) || 0;
            var tax = parseFloat($('#tax_amount').val().replace(/,/g, '')) || 0;
            var total = amount + tax;
            
            // Format the total for display
            $('#total_amount').val(formatNumber(total));
            
            // Update status message
            if (amount > 0) {
                $('#calcStatus').html('<i class="fas fa-check-circle text-success"></i> Total updated: Rs. ' + formatNumber(total));
                $('#calcStatus').removeClass('alert-info').addClass('alert-success');
            } else {
                $('#calcStatus').html('<i class="fas fa-info-circle"></i> Total will update automatically when you enter Amount and Tax');
                $('#calcStatus').removeClass('alert-success').addClass('alert-info');
            }
        }

        // Format number with commas
        function formatNumber(num) {
            if (!num && num !== 0) return '0.00';
            return parseFloat(num).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        // Format input fields on blur
        function formatInputFields() {
            var amount = $('#amount').val();
            var tax = $('#tax_amount').val();
            
            if (amount) {
                $('#amount').val(formatNumber(parseFloat(amount.replace(/,/g, ''))));
            }
            
            if (tax) {
                $('#tax_amount').val(formatNumber(parseFloat(tax.replace(/,/g, ''))));
            }
            
            calculateTotal();
        }

        // Live calculation on input
        $('#amount, #tax_amount').on('input', function() {
            calculateTotal();
        });

        // Format on blur
        $('#amount, #tax_amount').on('blur', function() {
            formatInputFields();
        });

        // Load sub categories when main category changes
        $('#main_category_id').on('change', function() {
            var mainCategoryId = $(this).val();
            
            if(mainCategoryId) {
                $('#sub_category_id').prop('disabled', true).html('<option value="">Loading...</option>');
                
                $.ajax({
                    url: '<?php echo base_url() ?>Incometransaction/GetSubCategoriesByMain',
                    type: 'POST',
                    data: { main_category_id: mainCategoryId },
                    dataType: 'json',
                    success: function(response) {
                        var options = '<option value="">Select Sub Category</option>';
                        
                        if(response.status == 'success') {
                            $.each(response.data, function(index, subcat) {
                                options += '<option value="' + subcat.id + '">' + subcat.sub_category_name + '</option>';
                            });
                        } else {
                            options = '<option value="">No sub categories found</option>';
                        }
                        
                        $('#sub_category_id').html(options).prop('disabled', false);
                    },
                    error: function(xhr, status, error) {
                        console.log('Sub Category AJAX Error:', error);
                        $('#sub_category_id').html('<option value="">Error loading sub categories</option>').prop('disabled', false);
                    }
                });
            } else {
                $('#sub_category_id').html('<option value="">Select Sub Category</option>').prop('disabled', true);
            }
        });

        // Load suppliers when supplier category changes
        $('#supplier_category_id').on('change', function() {
            var supplierCategoryId = $(this).val();
            
            if(supplierCategoryId && supplierCategoryId != '') {
                $('#supplier_id').prop('disabled', true).html('<option value="">Loading...</option>');
                
                $.ajax({
                    url: '<?php echo base_url() ?>Incometransaction/GetSuppliersByCategory',
                    type: 'POST',
                    data: { supplier_category_id: supplierCategoryId },
                    dataType: 'json',
                    success: function(response) {
                        console.log('Supplier response:', response);
                        var options = '<option value="">Select Supplier</option>';
                        
                        if(response.status == 'success') {
                            $.each(response.data, function(index, supplier) {
                                options += '<option value="' + supplier.supplier_id + '">' + supplier.supplier_name + '</option>';
                            });
                        } else {
                            options = '<option value="">' + response.message + '</option>';
                        }
                        
                        $('#supplier_id').html(options).prop('disabled', false);
                    },
                    error: function(xhr, status, error) {
                        console.log('Supplier AJAX Error:', error, xhr.responseText);
                        $('#supplier_id').html('<option value="">Error loading suppliers</option>').prop('disabled', false);
                    }
                });
            } else {
                $('#supplier_id').html('<option value="">Select Supplier</option>').prop('disabled', true);
            }
        });

        // Initialize DataTable
        var dataTable = $('#dataTable').DataTable({
            "destroy": true,
            "processing": true,
            "serverSide": true,
            "responsive": true,
            "ajax": {
                "url": "<?php echo base_url() ?>scripts/incomeTransactionList.php",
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
                    "data": "transaction_date",
                    "render": function(data) {
                        return data ? data : '-';
                    }
                },
                { 
                    "data": "main_category_name",
                    "render": function(data) {
                        return data ? data : '-';
                    }
                },
                { 
                    "data": "sub_category_name",
                    "render": function(data) {
                        return data ? data : '-';
                    }
                },
                { 
                    "data": "amount",
                    "className": "text-right",
                    "render": function(data) {
                        if(data) {
                            return 'Rs. ' + parseFloat(data).toLocaleString('en-US', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                        }
                        return 'Rs. 0.00';
                    }
                },
                { 
                    "data": "tax_amount",
                    "className": "text-right",
                    "render": function(data) {
                        if(data) {
                            return 'Rs. ' + parseFloat(data).toLocaleString('en-US', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                        }
                        return 'Rs. 0.00';
                    }
                },
                { 
                    "data": "total_amount",
                    "className": "text-right font-weight-bold",
                    "render": function(data) {
                        if(data) {
                            return 'Rs. ' + parseFloat(data).toLocaleString('en-US', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                        }
                        return 'Rs. 0.00';
                    }
                },
                {
                    "data": "status",
                    "render": function(data) {
                        if(data == 1) {
                            return '<span class="badge badge-success">Active</span>';
                        } else if(data == 2) {
                            return '<span class="badge badge-warning">Cancelled</span>';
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
                        
                        // Cancel Button
                        if(statuscheck == 1 && full['status'] == 1) {
                            button += '<button class="btn btn-warning btn-sm btnCancel mr-1" data-id="' + full['id'] + '" title="Cancel Transaction"><i class="fas fa-ban"></i></button>';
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
                }
            ],
            "language": {
                "emptyTable": "No income transactions found",
                "processing": "Loading...",
                "search": "Search:",
                "lengthMenu": "Show _MENU_ entries",
                "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                "infoEmpty": "Showing 0 to 0 of 0 entries",
                "infoFiltered": "(filtered from _MAX_ total entries)",
                "zeroRecords": "No matching records found"
            }
        });

        // Show Add New Transaction Modal
        $('#addNewBtn').on('click', function() {
            if(addcheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to add new income transactions.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            resetForm();
            $('#incomeTransactionModalLabel').html('<i class="fas fa-plus-circle"></i> Add New Income Transaction');
            $('#submitBtn').html('<i class="far fa-save"></i> Save Income');
            $('#recordOption').val('1');
            $('#incomeTransactionModal').modal('show');
        });

        // Form submission handler - FIXED VERSION
        $('#incomeTransactionForm').on('submit', function(e) {
            e.preventDefault();
            e.stopImmediatePropagation();
            
            var isEdit = $('#recordOption').val() == '2';
            
            // Get raw values without formatting
            var amountVal = $('#amount').val().replace(/,/g, '');
            var taxVal = $('#tax_amount').val().replace(/,/g, '');
            var totalVal = $('#total_amount').val().replace(/,/g, '');
            
            // Form validation
            var errors = [];
            
            if(!$('#transaction_date').val()) {
                errors.push('Transaction date is required');
            }
            
            if(!$('#main_category_id').val()) {
                errors.push('Main category is required');
            }
            
            if(!$('#sub_category_id').val() || $('#sub_category_id').val() == '') {
                errors.push('Sub category is required');
            }
            
            var amount = parseFloat(amountVal) || 0;
            if(amount <= 0) {
                errors.push('Amount must be greater than 0');
            }
            
            var total_amount = parseFloat(totalVal) || 0;
            if(total_amount <= 0) {
                errors.push('Total income must be greater than 0');
            }
            
            if(errors.length > 0) {
                Swal.fire({
                    title: 'Validation Error!',
                    html: '<ul class="text-left"><li>' + errors.join('</li><li>') + '</li></ul>',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                return false;
            }
            
            // Prepare form data
            var formData = {
                transaction_date: $('#transaction_date').val(),
                main_category_id: $('#main_category_id').val(),
                sub_category_id: $('#sub_category_id').val(),
                supplier_category_id: $('#supplier_category_id').val() || '',
                supplier_id: $('#supplier_id').val() || '',
                amount: amountVal,
                tax_amount: taxVal || '0.00',
                total_amount: totalVal,
                description: $('#description').val(),
                recordOption: $('#recordOption').val(),
                recordID: $('#recordID').val() || ''
            };
            
            console.log('Form Data to be sent:', formData); // Debug
            
            Swal.fire({
                title: isEdit ? 'Update Income Transaction?' : 'Add New Income Transaction?',
                text: isEdit ? 'Are you sure you want to update this income transaction?' : 'Are you sure you want to add this new income transaction?',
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
                        url: '<?php echo base_url() ?>Incometransaction/IncomeTransactioninsertupdate',
                        data: formData,
                        dataType: 'json',
                        success: function(response) {
                            Swal.close();
                            console.log('Save Response:', response); // Debug
                            
                            if(response.status == 'success') {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    $('#incomeTransactionModal').modal('hide');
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
                            console.log('Save Error:', error, xhr.responseText);
                            Swal.fire({
                                title: 'Server Error!',
                                text: 'An error occurred while saving: ' + error,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                }
            });
            return false;
        });

        // View button click
        $('#dataTable tbody').on('click', '.btnView', function() {
            var id = $(this).data('id');
            
            $.ajax({
                type: "POST",
                data: { recordID: id },
                url: '<?php echo base_url() ?>Incometransaction/IncomeTransactionedit',
                dataType: 'json',
                success: function(response) {
                    if(response.status == 'success') {
                        var detailsHtml = `
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Transaction ID:</strong> ${response.data.id}</p>
                                    <p><strong>Transaction Date:</strong> ${response.data.transaction_date}</p>
                                    <p><strong>Main Category:</strong> ${response.data.main_category_name || '-'}</p>
                                    <p><strong>Sub Category:</strong> ${response.data.sub_category_name || '-'}</p>
                                    <p><strong>Supplier Category:</strong> ${response.data.supplier_category_name || '-'}</p>
                                    <p><strong>Supplier:</strong> ${response.data.supplier_name || '-'}</p>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border-info mt-2">
                                        <div class="card-header bg-info text-white py-1">
                                            <strong>Income Details</strong>
                                        </div>
                                        <div class="card-body p-2">
                                            <p><strong>Amount:</strong> Rs. ${parseFloat(response.data.amount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</p>
                                            <p><strong>Tax Amount:</strong> Rs. ${parseFloat(response.data.tax_amount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</p>
                                            <p class="font-weight-bold"><strong>Total Income:</strong> Rs. ${parseFloat(response.data.total_amount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-12">
                                    <p><strong>Description:</strong> ${response.data.description || '-'}</p>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-12">
                                    <p><strong>Status:</strong> 
                                        ${response.data.status == 1 ? '<span class="badge badge-success">Active</span>' : 
                                          response.data.status == 2 ? '<span class="badge badge-warning">Cancelled</span>' : 
                                          '<span class="badge badge-danger">Deleted</span>'}
                                    </p>
                                </div>
                            </div>
                        `;
                        
                        $('#transactionDetails').html(detailsHtml);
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
                        text: 'Failed to load transaction details',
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
                    text: 'You do not have permission to edit income transactions.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            // Show loading
            Swal.fire({
                title: 'Loading...',
                text: 'Please wait while loading transaction details',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            $.ajax({
                type: "POST",
                data: { recordID: id },
                url: '<?php echo base_url() ?>Incometransaction/IncomeTransactionedit',
                dataType: 'json',
                success: function(response) {
                    Swal.close();
                    
                    if(response.status == 'success') {
                        // Reset form first
                        resetForm();
                        
                        // Set basic form values
                        $('#recordID').val(response.data.id);
                        $('#transaction_date').val(response.data.transaction_date);
                        $('#description').val(response.data.description || '');
                        $('#recordOption').val('2');
                        
                        // Set amount values - Use the formatted values from response
                        $('#amount').val(formatNumber(parseFloat(response.data.amount)));
                        $('#tax_amount').val(formatNumber(parseFloat(response.data.tax_amount)));
                        $('#total_amount').val(formatNumber(parseFloat(response.data.total_amount)));
                        
                        // Calculate total immediately
                        calculateTotal();
                        
                        // Set main category
                        $('#main_category_id').val(response.data.main_category_id).trigger('change');
                        
                        // Wait for sub categories to load
                        setTimeout(function() {
                            if(response.data.sub_category_id) {
                                $('#sub_category_id').val(response.data.sub_category_id);
                            }
                            
                            // Set supplier category if exists
                            if(response.data.supplier_category_id) {
                                $('#supplier_category_id').val(response.data.supplier_category_id).trigger('change');
                                
                                setTimeout(function() {
                                    if(response.data.supplier_id) {
                                        $('#supplier_id').val(response.data.supplier_id);
                                    }
                                }, 500);
                            }
                            
                            // Update modal title and button
                            $('#incomeTransactionModalLabel').html('<i class="fas fa-edit"></i> Edit Income Transaction');
                            $('#submitBtn').html('<i class="far fa-save"></i> Update Income');
                            
                            // Show modal
                            $('#incomeTransactionModal').modal('show');
                            
                        }, 800);
                        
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
                    Swal.close();
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to load transaction for editing: ' + error,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        });

        // Cancel transaction button (in table)
        $('#dataTable tbody').on('click', '.btnCancel', function() {
            var id = $(this).data('id');
            
            if(statuscheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to cancel income transactions.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            Swal.fire({
                title: 'Cancel Income Transaction?',
                text: 'Are you sure you want to cancel this income transaction? This action cannot be undone!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f59e0b',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, cancel it!',
                cancelButtonText: 'No, keep it'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        data: { recordID: id, type: 2 },
                        url: '<?php echo base_url() ?>Incometransaction/IncomeTransactionstatus',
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
                                text: 'Failed to cancel transaction',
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
                    text: 'You do not have permission to delete income transactions.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            Swal.fire({
                title: 'Delete Income Transaction?',
                text: 'Are you sure you want to permanently delete this income transaction? This action cannot be undone!',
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
                        url: '<?php echo base_url() ?>Incometransaction/IncomeTransactionstatus',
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
                                text: 'Failed to delete transaction',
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
            $('#incomeTransactionForm')[0].reset();
            $('#recordID').val('');
            $('#recordOption').val('1');
            
            // Reset date to today
            $('#transaction_date').val('<?php echo date('Y-m-d'); ?>');
            
            // Reset amount fields
            $('#amount').val('');
            $('#tax_amount').val('');
            $('#total_amount').val('');
            
            // Reset dropdowns
            $('#main_category_id').val('');
            $('#sub_category_id').html('<option value="">Select Sub Category</option>').prop('disabled', true);
            $('#supplier_category_id').val('');
            $('#supplier_id').html('<option value="">Select Supplier</option>').prop('disabled', true);
            
            // Reset calculation status
            $('#calcStatus').html('<i class="fas fa-info-circle"></i> Total will update automatically when you enter Amount and Tax');
            $('#calcStatus').removeClass('alert-success').addClass('alert-info');
            
            // Reset modal title and button
            $('#incomeTransactionModalLabel').html('<i class="fas fa-plus-circle"></i> Add New Income Transaction');
            $('#submitBtn').html('<i class="far fa-save"></i> Save Income');
        }

        // Modal hidden event - reset form when modal closes
        $('#incomeTransactionModal').on('hidden.bs.modal', function () {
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
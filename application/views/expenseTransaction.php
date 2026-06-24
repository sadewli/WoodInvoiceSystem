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
                                    <div class="page-header-icon"><i class="fas fa-file-invoice-dollar"></i></div>
                                    <span>💰 Expense Transaction Management</span>
                                </h1>
                            </div>
                            <div>
                                <?php if($addcheck == 1): ?>
                                <button type="button" class="btn btn-primary btn-sm" id="addNewBtn">
                                    <i class="fas fa-plus-circle"></i> Add New Expense Transaction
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
                        <!-- EXPENSE LIST TABLE -->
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
                                                <th>Supplier</th>
                                                <th class="text-right">Amount (Rs.)</th>
                                                <th class="text-right">Tax (Rs.)</th>
                                                <th class="text-right">Total (Rs.)</th>
                                                <th>Payment Method</th>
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

<!-- Add/Edit Expense Transaction Modal -->
<div class="modal fade" id="expenseTransactionModal" tabindex="-1" role="dialog" aria-labelledby="expenseTransactionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="expenseTransactionModalLabel">
                    <i class="fas fa-file-invoice-dollar"></i> Add New Expense Transaction
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-white">&times;</span>
                </button>
            </div>
            <form id="expenseTransactionForm" autocomplete="off">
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
                                
                                <!-- Payment Method -->
                                <div class="mb-3">
                                    <label class="small font-weight-bold">Payment Method <span class="text-danger">*</span></label>
                                    <select class="form-control form-control-sm" name="payment_method_id" id="payment_method_id" required>
                                        <option value="">Select Payment Method</option>
                                        <?php 
                                        if(isset($payment_methods) && $payment_methods['status'] == 'success') {
                                            foreach($payment_methods['data'] as $method) {
                                                echo '<option value="'.$method['payment_method_id'].'">'.$method['payment_method_name'].'</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            
                            <!-- RIGHT SIDE: Supplier and Payment Date -->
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
                                
                                <!-- Payment Date -->
                                <div class="mb-3">
                                    <label class="small font-weight-bold">Payment Date</label>
                                    <input type="date" class="form-control form-control-sm" name="payment_date" id="payment_date" value="<?php echo date('Y-m-d'); ?>">
                                </div>
                                
                                <!-- Description -->
                                <div class="mb-3">
                                    <label class="small font-weight-bold">Description</label>
                                    <textarea class="form-control form-control-sm" name="description" id="description" rows="3" placeholder="Enter description"></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Payment Details Section -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card border-info mb-3" id="paymentDetailsCard">
                                    <div class="card-header bg-info text-white py-2">
                                        <h6 class="mb-0"><i class="fas fa-credit-card"></i> Payment Details</h6>
                                    </div>
                                    <div class="card-body" id="paymentDetailsBody">
                                        <div class="text-center text-muted">
                                            Select a payment method to show details
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Expense Amount Section -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card border-success mb-3">
                                    <div class="card-header bg-success text-white py-2">
                                        <h6 class="mb-0"><i class="fas fa-calculator"></i> Expense Amount Details</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <!-- Amount -->
                                            <div class="col-md-4 mb-2">
                                                <label class="small font-weight-bold">Amount (Rs.) <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control form-control-sm" name="amount" id="amount" required placeholder="0.00">
                                                <small class="form-text text-muted">Enter expense amount</small>
                                            </div>
                                            
                                            <!-- Tax Amount -->
                                            <div class="col-md-4 mb-2">
                                                <label class="small font-weight-bold">Tax Amount (Rs.)</label>
                                                <input type="text" class="form-control form-control-sm" name="tax_amount" id="tax_amount" placeholder="0.00">
                                                <small class="form-text text-muted">Enter tax amount (optional)</small>
                                            </div>
                                            
                                            <!-- Total Expense -->
                                            <div class="col-md-4 mb-2">
                                                <label class="small font-weight-bold">Total Expense (Rs.) <span class="text-danger">*</span></label>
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
                        <i class="far fa-save"></i> Save Expense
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
                    <i class="fas fa-eye"></i> Expense Transaction Details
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
<!-- AutoNumeric for amount formatting -->
<script src="https://cdn.jsdelivr.net/npm/autonumeric@4.5.4"></script>

<script>
    $(document).ready(function() {
        var addcheck = <?php echo isset($addcheck) ? $addcheck : 0; ?>;
        var editcheck = <?php echo isset($editcheck) ? $editcheck : 0; ?>;
        var statuscheck = <?php echo isset($statuscheck) ? $statuscheck : 0; ?>;
        var deletecheck = <?php echo isset($deletecheck) ? $deletecheck : 0; ?>;

        // Remove AutoNumeric and use regular input handling
        // This will fix the empty field issue when editing
        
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
                    url: '<?php echo base_url() ?>Expensetransaction/GetSubCategoriesByMain',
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
                    error: function() {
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
            
            if(supplierCategoryId) {
                $('#supplier_id').prop('disabled', true).html('<option value="">Loading...</option>');
                
                $.ajax({
                    url: '<?php echo base_url() ?>Expensetransaction/GetSuppliersByCategory',
                    type: 'POST',
                    data: { supplier_category_id: supplierCategoryId },
                    dataType: 'json',
                    success: function(response) {
                        var options = '<option value="">Select Supplier</option>';
                        
                        if(response.status == 'success') {
                            $.each(response.data, function(index, supplier) {
                                options += '<option value="' + supplier.supplier_id + '">' + supplier.supplier_name + '</option>';
                            });
                        } else {
                            options = '<option value="">No suppliers found</option>';
                        }
                        
                        $('#supplier_id').html(options).prop('disabled', false);
                    },
                    error: function() {
                        $('#supplier_id').html('<option value="">Error loading suppliers</option>').prop('disabled', false);
                    }
                });
            } else {
                $('#supplier_id').html('<option value="">Select Supplier</option>').prop('disabled', true);
            }
        });

        // Load payment details when payment method changes
        $('#payment_method_id').on('change', function() {
            var paymentMethodId = $(this).val();
            
            var html = '';
            
            switch(paymentMethodId) {
                case '1': // Cash
                    html = `
                        <div class="row">
                            <div class="col-md-12">
                                <p class="text-success"><i class="fas fa-money-bill-wave"></i> Cash Payment</p>
                                <p class="text-muted small">No additional details required for cash payment.</p>
                            </div>
                        </div>
                    `;
                    break;
                    
                case '2': // Bank Transfer
                    html = `
                        <div class="row">
                            <div class="col-md-4">
                                <label class="small font-weight-bold">Account No</label>
                                <input type="text" class="form-control form-control-sm" name="account_no" id="account_no" placeholder="Enter account number">
                            </div>
                            <div class="col-md-4">
                                <label class="small font-weight-bold">Bank Name</label>
                                <input type="text" class="form-control form-control-sm" name="bank_name" id="bank_name" placeholder="Enter bank name">
                            </div>
                            <div class="col-md-4">
                                <label class="small font-weight-bold">Branch Name</label>
                                <input type="text" class="form-control form-control-sm" name="branch_name" id="branch_name" placeholder="Enter branch name">
                            </div>
                            <div class="col-md-12 mt-2">
                                <label class="small font-weight-bold">Reference No</label>
                                <input type="text" class="form-control form-control-sm" name="reference_no" id="reference_no" placeholder="Enter reference number">
                            </div>
                        </div>
                    `;
                    break;
                    
                case '3': // Cheque
                    html = `
                        <div class="row">
                            <div class="col-md-4">
                                <label class="small font-weight-bold">Cheque No</label>
                                <input type="text" class="form-control form-control-sm" name="cheque_no" id="cheque_no" placeholder="Enter cheque number">
                            </div>
                            <div class="col-md-4">
                                <label class="small font-weight-bold">Cheque Date</label>
                                <input type="date" class="form-control form-control-sm" name="cheque_date" id="cheque_date">
                            </div>
                            <div class="col-md-4">
                                <label class="small font-weight-bold">Bank Name</label>
                                <input type="text" class="form-control form-control-sm" name="bank_name" id="bank_name" placeholder="Enter bank name">
                            </div>
                        </div>
                    `;
                    break;
                    
                case '4': // Credit Card
                case '5': // Debit Card
                    html = `
                        <div class="row">
                            <div class="col-md-6">
                                <label class="small font-weight-bold">Card Holder Name</label>
                                <input type="text" class="form-control form-control-sm" name="card_holder_name" id="card_holder_name" placeholder="Enter card holder name">
                            </div>
                            <div class="col-md-6">
                                <label class="small font-weight-bold">Card No</label>
                                <input type="text" class="form-control form-control-sm" name="card_no" id="card_no" placeholder="Enter card number">
                            </div>
                            <div class="col-md-4 mt-2">
                                <label class="small font-weight-bold">Expiry Date</label>
                                <input type="text" class="form-control form-control-sm" name="expiry_date" id="expiry_date" placeholder="MM/YY">
                            </div>
                            <div class="col-md-4 mt-2">
                                <label class="small font-weight-bold">CVV</label>
                                <input type="password" class="form-control form-control-sm" name="cvv" id="cvv" placeholder="Enter CVV" maxlength="4">
                            </div>
                        </div>
                    `;
                    break;
                    
                case '6': // Digital Wallet
                    html = `
                        <div class="row">
                            <div class="col-md-6">
                                <label class="small font-weight-bold">Wallet Name</label>
                                <input type="text" class="form-control form-control-sm" name="wallet_name" id="wallet_name" placeholder="e.g., PayPal, Payoneer">
                            </div>
                            <div class="col-md-6">
                                <label class="small font-weight-bold">Wallet No/Email</label>
                                <input type="text" class="form-control form-control-sm" name="wallet_no" id="wallet_no" placeholder="Enter wallet number or email">
                            </div>
                            <div class="col-md-12 mt-2">
                                <label class="small font-weight-bold">Reference No</label>
                                <input type="text" class="form-control form-control-sm" name="reference_no" id="reference_no" placeholder="Enter reference number">
                            </div>
                        </div>
                    `;
                    break;
                    
                case '7': // Other
                    html = `
                        <div class="row">
                            <div class="col-md-12">
                                <label class="small font-weight-bold">Reference No / Details</label>
                                <input type="text" class="form-control form-control-sm" name="reference_no" id="reference_no" placeholder="Enter reference or details">
                            </div>
                        </div>
                    `;
                    break;
                    
                default:
                    html = `<div class="text-center text-muted">Select a payment method to show details</div>`;
            }
            
            $('#paymentDetailsBody').html(html);
        });

        // Initialize DataTable
        var dataTable = $('#dataTable').DataTable({
            "destroy": true,
            "processing": true,
            "serverSide": true,
            "responsive": true,
            "ajax": {
                "url": "<?php echo base_url() ?>scripts/expenseTransactionList.php",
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
                    "data": "supplier_name",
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
                    "data": "payment_method_name",
                    "render": function(data) {
                        return data ? data : '-';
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
                    "targets": [1, 2, 3, 4, 8],
                    "className": "text-truncate"
                }
            ],
            "language": {
                "emptyTable": "No expense transactions found",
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
                    text: 'You do not have permission to add new expense transactions.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            resetForm();
            $('#expenseTransactionModalLabel').html('<i class="fas fa-plus-circle"></i> Add New Expense Transaction');
            $('#submitBtn').html('<i class="far fa-save"></i> Save Expense');
            $('#recordOption').val('1');
            $('#expenseTransactionModal').modal('show');
        });

        // Form submission handler
        $('#expenseTransactionForm').on('submit', function(e) {
            e.preventDefault();
            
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
            
            if(!$('#sub_category_id').val()) {
                errors.push('Sub category is required');
            }
            
            if(!$('#payment_method_id').val()) {
                errors.push('Payment method is required');
            }
            
            var amount = parseFloat(amountVal) || 0;
            if(amount <= 0) {
                errors.push('Amount must be greater than 0');
            }
            
            var total_amount = parseFloat(totalVal) || 0;
            if(total_amount <= 0) {
                errors.push('Total expense must be greater than 0');
            }
            
            // Validate total amount = amount + tax (with tolerance)
            var tax_amount = parseFloat(taxVal) || 0;
            var calculated_total = amount + tax_amount;
            if(Math.abs(total_amount - calculated_total) > 0.01) {
                errors.push('Total expense should be equal to Amount + Tax');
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
                title: isEdit ? 'Update Expense Transaction?' : 'Add New Expense Transaction?',
                text: isEdit ? 'Are you sure you want to update this expense transaction?' : 'Are you sure you want to add this new expense transaction?',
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
                        url: '<?php echo base_url() ?>Expensetransaction/ExpenseTransactioninsertupdate',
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
                                    $('#expenseTransactionModal').modal('hide');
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
                url: '<?php echo base_url() ?>Expensetransaction/ExpenseTransactionedit',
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
                                    <p><strong>Payment Method:</strong> ${response.data.payment_method_name || '-'}</p>
                                    <p><strong>Payment Date:</strong> ${response.data.payment_date || response.data.transaction_date}</p>
                                    <div class="card border-danger mt-2">
                                        <div class="card-header bg-danger text-white py-1">
                                            <strong>Expense Details</strong>
                                        </div>
                                        <div class="card-body p-2">
                                            <p><strong>Amount:</strong> Rs. ${parseFloat(response.data.amount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</p>
                                            <p><strong>Tax Amount:</strong> Rs. ${parseFloat(response.data.tax_amount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</p>
                                            <p class="font-weight-bold"><strong>Total Expense:</strong> Rs. ${parseFloat(response.data.total_amount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</p>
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

        // Edit button click - FIXED VERSION
        $('#dataTable tbody').on('click', '.btnEdit', function() {
            var id = $(this).data('id');
            
            if(editcheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to edit expense transactions.',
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
                url: '<?php echo base_url() ?>Expensetransaction/ExpenseTransactionedit',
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
                        
                        // Set payment date if exists, otherwise use transaction date
                        if(response.data.payment_date) {
                            $('#payment_date').val(response.data.payment_date);
                        } else {
                            $('#payment_date').val(response.data.transaction_date);
                        }
                        
                        // Set amount values - DIRECTLY SET THE VALUES WITHOUT AutoNumeric
                        $('#amount').val(formatNumber(response.data.amount));
                        $('#tax_amount').val(response.data.tax_amount ? formatNumber(response.data.tax_amount) : '0.00');
                        $('#total_amount').val(formatNumber(response.data.total_amount));
                        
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
                            
                            // Set payment method
                            if(response.data.payment_method_id) {
                                $('#payment_method_id').val(response.data.payment_method_id).trigger('change');
                            }
                            
                            // Wait for payment details to load
                            setTimeout(function() {
                                // Set payment details based on method
                                if(response.data.account_no) $('#account_no').val(response.data.account_no);
                                if(response.data.bank_name) $('#bank_name').val(response.data.bank_name);
                                if(response.data.branch_name) $('#branch_name').val(response.data.branch_name);
                                if(response.data.cheque_no) $('#cheque_no').val(response.data.cheque_no);
                                if(response.data.cheque_date) $('#cheque_date').val(response.data.cheque_date);
                                if(response.data.card_holder_name) $('#card_holder_name').val(response.data.card_holder_name);
                                if(response.data.card_no) $('#card_no').val(response.data.card_no);
                                if(response.data.expiry_date) $('#expiry_date').val(response.data.expiry_date);
                                if(response.data.cvv) $('#cvv').val(response.data.cvv);
                                if(response.data.wallet_name) $('#wallet_name').val(response.data.wallet_name);
                                if(response.data.wallet_no) $('#wallet_no').val(response.data.wallet_no);
                                if(response.data.reference_no) $('#reference_no').val(response.data.reference_no);
                                
                                // Update modal title and button
                                $('#expenseTransactionModalLabel').html('<i class="fas fa-edit"></i> Edit Expense Transaction');
                                $('#submitBtn').html('<i class="far fa-save"></i> Update Expense');
                                
                                // Show modal
                                $('#expenseTransactionModal').modal('show');
                                
                            }, 600);
                            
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
                    text: 'You do not have permission to cancel expense transactions.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            Swal.fire({
                title: 'Cancel Expense Transaction?',
                text: 'Are you sure you want to cancel this expense transaction? This action cannot be undone!',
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
                        url: '<?php echo base_url() ?>Expensetransaction/ExpenseTransactionstatus',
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
                    text: 'You do not have permission to delete expense transactions.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            Swal.fire({
                title: 'Delete Expense Transaction?',
                text: 'Are you sure you want to permanently delete this expense transaction? This action cannot be undone!',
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
                        url: '<?php echo base_url() ?>Expensetransaction/ExpenseTransactionstatus',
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
            $('#expenseTransactionForm')[0].reset();
            $('#recordID').val('');
            $('#recordOption').val('1');
            
            // Reset date to today
            $('#transaction_date').val('<?php echo date('Y-m-d'); ?>');
            $('#payment_date').val('<?php echo date('Y-m-d'); ?>');
            
            // Reset amount fields
            $('#amount').val('0.00');
            $('#tax_amount').val('0.00');
            $('#total_amount').val('0.00');
            
            // Reset dropdowns
            $('#sub_category_id').html('<option value="">Select Sub Category</option>').prop('disabled', true);
            $('#supplier_id').html('<option value="">Select Supplier</option>').prop('disabled', true);
            $('#paymentDetailsBody').html('<div class="text-center text-muted">Select a payment method to show details</div>');
            
            // Reset calculation status
            $('#calcStatus').html('<i class="fas fa-info-circle"></i> Total will update automatically when you enter Amount and Tax');
            $('#calcStatus').removeClass('alert-success').addClass('alert-info');
            
            // Reset modal title and button
            $('#expenseTransactionModalLabel').html('<i class="fas fa-plus-circle"></i> Add New Expense Transaction');
            $('#submitBtn').html('<i class="far fa-save"></i> Save Expense');
        }

        // Modal hidden event - reset form when modal closes
        $('#expenseTransactionModal').on('hidden.bs.modal', function () {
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
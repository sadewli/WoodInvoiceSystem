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
      <div class="page-header-content py-3 d-flex justify-content-between align-items-center flex-wrap">
  <h1 class="page-header-title font-weight-light mb-0 d-flex align-items-center">
    <div class="page-header-icon"><i data-feather="clipboard"></i></div>
    <span>Invoice List</span>
  </h1>
  
  <a class="btn btn-primary" href="<?php echo site_url('invoice'); ?>" <?php if($addcheck==0){echo 'disabled';} ?>>
    New Invoice
  </a>
</div>
     
    </div>
  </div>

  <div class="container-fluid mt-2 p-0 p-md-2">
    <div class="card shadow-sm">
      <div class="card-body p-2">
        <!-- Search and Filter Section -->
        <div class="search-bar mb-3">
          <div class="row">
            <div class="col-md-3 mb-2">
              <select id="search_field" name="search_field" class="form-control form-control-sm">
                <option value="">All Fields</option>
                <option value="invoice_no">Invoice No</option>
                <option value="customer_name">Customer Name</option>
                <option value="contact_number">Contact Number</option>
                <option value="address">Address</option>
                <option value="wood_type">Wood Type</option>
              </select>
            </div>
            
            <div class="col-md-4 mb-2">
              <div class="input-group input-group-sm">
                <input 
                  type="text" 
                  id="search_input"
                  name="q" 
                  placeholder="🔍 Search by name, number, or wood type"
                  class="form-control"
                >
                <div class="input-group-append">
                  <button type="button" id="searchBtn" class="btn btn-primary btn-sm">
                    <i class="fas fa-search"></i> Search
                  </button>
                </div>
              </div>
            </div>
            
            <div class="col-md-1 mb-1">
              <button type="button" id="resetBtn" class="btn btn-outline-secondary btn-sm btn-block">
                <i class="fas fa-redo"></i> Reset
              </button>
            </div>
            
            <div class="col-md-3 mb-2">
              <div class="form-group mb-0">
                <select class="form-control form-control-sm" id="paymentStatusFilter">
                  <option value="all">All Status</option>
                  <option value="unpaid">Unpaid</option>
                  <option value="partial">Partially Paid</option>
                  <option value="paid">Fully Paid</option>
                </select>
              </div>
            </div>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-bordered table-striped table-sm nowrap w-100" id="invoiceDataTable">
            <thead class="thead-light">
              <tr>
                <th>Invoice No</th>
                <th>Date / Time</th>
                <th>Customer</th>
                <th>Contact</th>
                <th>Wood Type</th>
                <th>Total Cubic ft</th>
                <th>Total LKR</th>
                <th>Payment Status</th>
                <th class="text-right">Actions</th>
              </tr>
            </thead>
            <tbody>
              <!-- DataTables will populate this -->
            </tbody>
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

<!-- DataTables CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap4.min.css">

<!-- DataTables JS -->
<script type="text/javascript" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.2.9/js/responsive.bootstrap4.min.js"></script>

<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Payment Modal (Keep your existing payment modal HTML) -->
<div class="modal fade" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <!-- Keep your existing payment modal content -->
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="paymentModalLabel">
                    <i class="fas fa-credit-card mr-2"></i>Invoice Payment
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Payment Summary -->
                <div class="card mb-3">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0"><i class="fas fa-chart-bar mr-2"></i>Payment Summary</h6>
                    </div>
                    <div class="card-body p-2">
                        <div class="row" id="paymentSummary">
                            <div class="col-md-3 text-center">
                                <div class="border rounded p-2 bg-light">
                                    <small class="text-muted d-block">Invoice Total</small>
                                    <h4 class="font-weight-bold text-dark mb-0" id="summaryInvoiceTotal">Rs. 0.00</h4>
                                </div>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="border rounded p-2 bg-light">
                                    <small class="text-muted d-block">Paid Amount</small>
                                    <h4 class="font-weight-bold text-success mb-0" id="summaryPaidAmount">Rs. 0.00</h4>
                                </div>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="border rounded p-2 bg-light">
                                    <small class="text-muted d-block">Remaining Balance</small>
                                    <h4 class="font-weight-bold text-danger mb-0" id="summaryRemainingBalance">Rs. 0.00</h4>
                                </div>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="border rounded p-2 bg-light">
                                    <small class="text-muted d-block">Payment Count</small>
                                    <h4 class="font-weight-bold text-info mb-0" id="summaryPaymentCount">0</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Payment History -->
                <div class="card mb-3" id="paymentHistorySection" style="display: none;">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0"><i class="fas fa-history mr-2"></i>Payment History</h6>
                    </div>
                    <div class="card-body p-2">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered" id="paymentHistoryTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Amount</th>
                                        <th>Method</th>
                                        <th>Reference</th>
                                        <th>Paid By</th>
                                        <th>Remarks</th>
                                        <th class="text-center" style="width: 120px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="paymentHistoryBody">
                                    <!-- Payment history will be loaded here -->
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="d-flex justify-content-between align-items-center mt-2" id="paymentPagination" style="display: none;">
                            <div class="small text-muted" id="paymentPaginationInfo">
                                Showing 0 to 0 of 0 entries
                            </div>
                            <nav>
                                <ul class="pagination pagination-sm mb-0" id="paymentPaginationLinks">
                                    <!-- Pagination links will be generated here -->
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
                
                <!-- Payment Form -->
                <div class="card">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0"><i class="fas fa-money-check-alt mr-2"></i>New Payment</h6>
                    </div>
                    <div class="card-body p-2">
                        <form id="paymentForm">
                            <input type="hidden" id="paymentInvoiceId" name="invoice_id" value="">
                            <input type="hidden" id="paymentInvoiceNo" name="invoice_no" value="">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-2">
                                        <label class="small font-weight-bold">Payment Date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control form-control-sm" id="payment_date" name="payment_date" value="<?php echo date('Y-m-d'); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-2">
                                        <label class="small font-weight-bold">Payment Method <span class="text-danger">*</span></label>
                                        <select class="form-control form-control-sm" id="payment_method" name="payment_method" required>
                                            <option value="">Select Payment Method</option>
                                            <option value="Cash" selected>Cash</option>
                                            <option value="Bank Transfer">Bank Transfer</option>
                                            <option value="Cheque">Cheque</option>
                                            <option value="Credit Card">Credit Card</option>
                                            <option value="Debit Card">Debit Card</option>
                                            <option value="Digital Wallet">Digital Wallet</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-2">
                                        <label class="small font-weight-bold">Payment Amount (LKR) <span class="text-danger">*</span></label>
                                        <div class="input-group input-group-sm">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Rs.</span>
                                            </div>
                                            <input type="number" class="form-control form-control-sm" id="payment_amount" name="payment_amount" 
                                                   step="0.01" min="0.01" placeholder="Enter amount" required value="">
                                        </div>
                                        <small class="form-text text-muted" id="maxPaymentHint">Maximum: Rs. 0.00</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-2">
                                        <label class="small font-weight-bold">Paid By</label>
                                        <input type="text" class="form-control form-control-sm" id="paid_by" name="paid_by" placeholder="Enter payer name" value="">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Dynamic Fields based on Payment Method -->
                            <div id="paymentMethodFields">
                                <!-- Fields will be dynamically shown here based on selected payment method -->
                            </div>
                            
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Remarks</label>
                                <textarea class="form-control form-control-sm" id="remarks" name="remarks" rows="2" placeholder="Any additional remarks"></textarea>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                    <i class="fas fa-times"></i> Close
                </button>
                <button type="button" class="btn btn-primary btn-sm" id="savePaymentBtn">
                    <i class="fas fa-save"></i> Save Payment
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Payment Modal -->
<div class="modal fade" id="editPaymentModal" tabindex="-1" role="dialog" aria-labelledby="editPaymentModalLabel" aria-hidden="true">
    <!-- Keep your existing edit payment modal content -->
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title" id="editPaymentModalLabel">
                    <i class="fas fa-edit mr-2"></i>Edit Payment
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editPaymentForm">
                    <input type="hidden" id="editPaymentId" name="payment_id" value="">
                    <input type="hidden" id="editInvoiceId" name="invoice_id" value="">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Payment Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control form-control-sm" id="edit_payment_date" name="payment_date" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Payment Method <span class="text-danger">*</span></label>
                                <select class="form-control form-control-sm" id="edit_payment_method" name="payment_method" required>
                                    <option value="">Select Payment Method</option>
                                    <option value="Cash">Cash</option>
                                    <option value="Bank Transfer">Bank Transfer</option>
                                    <option value="Cheque">Cheque</option>
                                    <option value="Credit Card">Credit Card</option>
                                    <option value="Debit Card">Debit Card</option>
                                    <option value="Digital Wallet">Digital Wallet</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Payment Amount (LKR) <span class="text-danger">*</span></label>
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rs.</span>
                                    </div>
                                    <input type="number" class="form-control form-control-sm" id="edit_payment_amount" name="payment_amount" 
                                           step="0.01" min="0.01" placeholder="Enter amount" required>
                                </div>
                                <small class="form-text text-muted" id="editMaxPaymentHint">Maximum: Rs. 0.00</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Paid By</label>
                                <input type="text" class="form-control form-control-sm" id="edit_paid_by" name="paid_by" placeholder="Enter payer name">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Dynamic Fields based on Payment Method -->
                    <div id="editPaymentMethodFields">
                        <!-- Fields will be dynamically shown here based on selected payment method -->
                    </div>
                    
                    <div class="form-group mb-2">
                        <label class="small font-weight-bold">Remarks</label>
                        <textarea class="form-control form-control-sm" id="edit_remarks" name="remarks" rows="2" placeholder="Any additional remarks"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button type="button" class="btn btn-primary btn-sm" id="updatePaymentBtn">
                    <i class="fas fa-save"></i> Update Payment
                </button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Global variable to store current payment data
    window.currentPaymentData = {};
    
    // Initialize DataTable
    var dataTable = $('#invoiceDataTable').DataTable({
        "destroy": true,
        "processing": true,
        "serverSide": true,
        "responsive": true,
        "ajax": {
            "url": "<?php echo base_url(); ?>scripts/invoicelist.php",
            "type": "POST",
            "data": function(d) {
                d.userID = '<?php echo $_SESSION['userid']; ?>';
                // Pass search parameters
                d.search_field = $('#search_field').val();
                d.q = $('#search_input').val();
                d.payment_status = $('#paymentStatusFilter').val();
            }
        },
        "order": [[ 0, "desc" ]],
        "columns": [
            { 
                "data": "invoice_no",
                "render": function(data, type, full) {
                    return '<span class="badge badge-light">' + data + '</span>';
                }
            },
            { 
                "data": "invoice_date",
                "render": function(data, type, full) {
                    if (data) {
                        const ts = new Date(data);
                        const timePart = ts.toTimeString().split(' ')[0];
                        if (timePart === '00:00:00') {
                            return ts.toLocaleDateString('en-CA');
                        } else {
                            return ts.toLocaleDateString('en-CA') + ' ' + ts.toLocaleTimeString('en-US', {hour: '2-digit', minute:'2-digit'});
                        }
                    }
                    return '-';
                }
            },
            { "data": "customer_name" },
            { "data": "contact_number" },
            { "data": "wood_type" },
            { 
                "data": "total_cubic_feet",
                "render": function(data, type, full) {
                    return parseFloat(data || 0).toFixed(3);
                }
            },
            { 
                "data": "total_amount",
                "render": function(data, type, full) {
                    return '<b>' + parseFloat(data || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + '</b>';
                }
            },
            { 
                "data": "payment_status",
                "render": function(data, type, full) {
                    let status_class = 'badge-secondary';
                    let status_text = 'Unpaid';
                    
                    if (data === 'paid') {
                        status_class = 'badge-success';
                        status_text = 'Paid';
                    } else if (data === 'partial') {
                        status_class = 'badge-warning';
                        status_text = 'Partial';
                    }
                    
                    const total_amount = parseFloat(full.total_amount) || 0;
                    const total_paid = parseFloat(full.total_paid) || 0;
                    const progress_percent = total_amount > 0 ? (total_paid / total_amount) * 100 : 0;
                    
                    return `
                        <div class="d-flex flex-column align-items-center">
                            <span class="badge ${status_class} mb-1">${status_text}</span>
                            ${total_amount > 0 ? `
                                <div class="progress w-100" style="height: 5px;">
                                    <div class="progress-bar bg-success" role="progressbar" 
                                         style="width: ${progress_percent}%" 
                                         aria-valuenow="${progress_percent}" 
                                         aria-valuemin="0" 
                                         aria-valuemax="100"></div>
                                </div>
                                <small class="text-muted mt-1">${progress_percent.toFixed(1)}% Paid</small>
                            ` : ''}
                        </div>
                    `;
                }
            },
            {
                "targets": -1,
                "className": 'text-right',
                "data": null,
                "render": function(data, type, full) {
                    var addcheck = <?php echo isset($addcheck) ? $addcheck : 0; ?>;
                    var editcheck = <?php echo isset($editcheck) ? $editcheck : 0; ?>;
                    var deletecheck = <?php echo isset($deletecheck) ? $deletecheck : 0; ?>;
                    
                    return `
                        <div class="btn-group btn-group-sm" role="group">
                            <a class="btn btn-info" href="<?php echo site_url('invoice/view/') ?>${full.id}" target="_blank" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a class="btn btn-danger" href="<?php echo site_url('invoice/pdf/') ?>${full.id}" target="_blank" title="PDF">
                                <i class="fas fa-file-pdf"></i>
                            </a>
                            <button class="btn btn-success btn-payment" 
                                    data-id="${full.id}" 
                                    data-number="${full.invoice_no}"
                                    title="Make Payment">
                                <i class="fas fa-credit-card"></i>
                            </button>
                            <a class="btn btn-warning" 
                               href="<?php echo site_url('invoice/edit/') ?>${full.id}" 
                               ${editcheck != 1 ? 'disabled' : ''}
                               title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a class="btn btn-danger" 
                               href="<?php echo site_url('invoice/delete/') ?>${full.id}"
                               onclick="return confirm('Delete invoice #${full.invoice_no}?')" 
                               ${deletecheck != 1 ? 'disabled' : ''}
                               title="Delete">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    `;
                }
            }
        ],
        "language": {
            "processing": "<i class='fas fa-spinner fa-spin'></i> Processing...",
            "emptyTable": "No invoices found",
            "info": "Showing _START_ to _END_ of _TOTAL_ invoices",
            "infoEmpty": "Showing 0 to 0 of 0 invoices",
            "infoFiltered": "(filtered from _MAX_ total invoices)",
            "lengthMenu": "Show _MENU_ invoices",
            "search": "Search:",
            "zeroRecords": "No matching invoices found"
        },
        "drawCallback": function(settings) {
            // Reinitialize tooltips
            $('[data-toggle="tooltip"]').tooltip();
        }
    });

    // Search functionality
    $('#searchBtn').on('click', function(e) {
        e.preventDefault();
        dataTable.ajax.reload();
    });

    $('#resetBtn').on('click', function() {
        $('#search_field').val('');
        $('#search_input').val('');
        $('#paymentStatusFilter').val('all');
        dataTable.ajax.reload();
    });

    $('#paymentStatusFilter').on('change', function() {
        dataTable.ajax.reload();
    });

    // Search field placeholder
    const fieldSelect = document.getElementById("search_field");
    const input = document.getElementById("search_input");
    const placeholders = {
        "": "🔍 Search by name, number, or wood type",
        "invoice_no": "🔍 Search by Invoice No...",
        "customer_name": "🔍 Search by Customer Name...",
        "contact_number": "🔍 Search by Contact Number...",
        "address": "🔍 Search by Address...",
        "wood_type": "🔍 Search by Wood Type..."
    };

    fieldSelect.addEventListener("change", function() {
        input.placeholder = placeholders[this.value] || placeholders[""];
    });

    // Initialize placeholder
    const currentField = fieldSelect.value;
    if (currentField && placeholders[currentField]) {
        input.placeholder = placeholders[currentField];
    }
    
    // ===== PAYMENT FUNCTIONALITY =====
    
    // Function to update payment method fields
    function updatePaymentMethodFields() {
        const method = $('#payment_method').val() || 'Cash';
        const fieldsDiv = $('#paymentMethodFields');
        fieldsDiv.empty();
        
        let fields = '';
        
        switch(method) {
            case 'Bank Transfer':
                fields = `
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Bank Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="bank_name" placeholder="Enter bank name" value="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Account No <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="account_no" placeholder="Enter account number" value="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Reference No <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="reference_no" placeholder="Enter reference number" value="">
                            </div>
                        </div>
                    </div>
                `;
                break;
                
            case 'Cheque':
                fields = `
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Cheque No <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="cheque_no" placeholder="Enter cheque number" value="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Bank Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="cheque_bank_name" placeholder="Enter bank name" value="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Cheque Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control form-control-sm" name="cheque_date" value="">
                            </div>
                        </div>
                    </div>
                `;
                break;
                
            case 'Credit Card':
            case 'Debit Card':
                fields = `
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Card Holder Name</label>
                                <input type="text" class="form-control form-control-sm" name="card_holder_name" placeholder="Enter card holder name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Reference No <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="card_reference_no" placeholder="Enter transaction reference">
                            </div>
                        </div>
                    </div>
                `;
                break;
                
            case 'Digital Wallet':
                fields = `
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Wallet Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="wallet_name" placeholder="e.g., PayPal, Google Pay" value="">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Reference ID <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="wallet_reference_no" placeholder="Enter transaction ID" value="">
                            </div>
                        </div>
                    </div>
                `;
                break;
                
            case 'Cash':
            case 'Other':
                fields = '<div class="alert alert-info p-2 small mb-0">No additional information required for this payment method.</div>';
                break;
        }
        
        fieldsDiv.html(fields);
    }
    
    // Function to update edit payment method fields
    function updateEditPaymentMethodFields() {
        const method = $('#edit_payment_method').val() || 'Cash';
        const fieldsDiv = $('#editPaymentMethodFields');
        fieldsDiv.empty();
        
        let fields = '';
        
        switch(method) {
            case 'Bank Transfer':
                fields = `
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Bank Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="bank_name" 
                                       placeholder="Enter bank name" value="${window.currentPaymentData.bank_name || ''}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Account No <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="account_no" 
                                       placeholder="Enter account number" value="${window.currentPaymentData.account_no || ''}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Reference No <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="reference_no" 
                                       placeholder="Enter reference number" value="${window.currentPaymentData.reference_no || ''}">
                            </div>
                        </div>
                    </div>
                `;
                break;
                
            case 'Cheque':
                fields = `
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Cheque No <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="cheque_no" 
                                       placeholder="Enter cheque number" value="${window.currentPaymentData.cheque_no || ''}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Bank Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="cheque_bank_name" 
                                       placeholder="Enter bank name" value="${window.currentPaymentData.bank_name || ''}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Cheque Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control form-control-sm" name="cheque_date" 
                                       value="${window.currentPaymentData.cheque_date || ''}">
                            </div>
                        </div>
                    </div>
                `;
                break;
                
            case 'Credit Card':
            case 'Debit Card':
                fields = `
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Card Holder Name</label>
                                <input type="text" class="form-control form-control-sm" name="card_holder_name" 
                                       placeholder="Enter card holder name" value="${window.currentPaymentData.card_holder || ''}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Reference No <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="card_reference_no" 
                                       placeholder="Enter reference number" value="${window.currentPaymentData.reference_no || ''}">
                            </div>
                        </div>
                    </div>
                `;
                break;
                
            case 'Digital Wallet':
                fields = `
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Wallet Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="wallet_name" 
                                       placeholder="e.g., PayPal, Google Pay" value="${window.currentPaymentData.wallet_name || ''}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Reference ID <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="wallet_reference_no" 
                                       placeholder="Enter transaction ID" value="${window.currentPaymentData.reference_no || ''}">
                            </div>
                        </div>
                    </div>
                `;
                break;
                
            case 'Cash':
            case 'Other':
                fields = '<div class="alert alert-info p-2 small mb-0">No additional information required for this payment method.</div>';
                break;
        }
        
        fieldsDiv.html(fields);
    }
    
    // Function to load paginated payment history
    function loadPaymentHistory(invoiceId, page = 1) {
        $.ajax({
            url: '<?php echo base_url(); ?>invoice/get_paginated_payment_history',
            type: 'GET',
            data: {
                invoice_id: invoiceId,
                page: page,
                per_page: 5
            },
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    renderPaymentHistory(response.data, response.pagination, page);
                }
            },
            error: function() {
                console.error('Failed to load payment history');
            }
        });
    }
    
    // Function to render payment history
    function renderPaymentHistory(data, pagination, currentPage) {
        const tbody = $('#paymentHistoryBody');
        tbody.empty();
        
        if (data.length > 0) {
            data.forEach(function(payment) {
                let reference = '';
                let referenceTooltip = '';
                
                switch(payment.payment_method) {
                    case 'Bank Transfer':
                        reference = payment.reference_no || '';
                        referenceTooltip = `Bank: ${payment.bank_name || ''} | Account: ${payment.account_no || ''}`;
                        break;
                    case 'Cheque':
                        reference = payment.cheque_no || '';
                        referenceTooltip = `Bank: ${payment.bank_name || ''} | Date: ${payment.cheque_date || ''}`;
                        break;
                    case 'Credit Card':
                    case 'Debit Card':
                        reference = payment.reference_no || '';
                        referenceTooltip = `Card Holder: ${payment.card_holder || ''}`;
                        break;
                    case 'Digital Wallet':
                        reference = payment.reference_no || '';
                        referenceTooltip = `Wallet: ${payment.digital_wallet_type || ''}`;
                        break;
                    default:
                        reference = '-';
                        referenceTooltip = '';
                }
                
                const row = `
                    <tr data-payment-id="${payment.id}">
                        <td>${payment.payment_date || ''}</td>
                        <td class="text-right font-weight-bold">
                            <span class="badge badge-light">Rs. ${parseFloat(payment.payment_amount || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</span>
                        </td>
                        <td>
                            <span class="badge badge-info" title="${payment.payment_method || ''}">
                                ${payment.payment_method || ''}
                            </span>
                        </td>
                        <td title="${referenceTooltip}">
                            ${reference || '-'}
                            ${referenceTooltip ? '<br><small class="text-muted">' + referenceTooltip + '</small>' : ''}
                        </td>
                        <td>${payment.paid_by || '-'}</td>
                        <td>${payment.remarks || '-'}</td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-info btn-sm btn-view-payment" data-payment-id="${payment.id}" title="View Full Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-warning btn-sm btn-edit-payment" data-payment-id="${payment.id}" title="Edit Payment">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-danger btn-sm btn-delete-payment" data-payment-id="${payment.id}" title="Delete Payment">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
                tbody.append(row);
            });
            
            renderPaymentPagination(pagination, currentPage);
            $('#paymentPagination').show();
            $('#paymentHistorySection').show();
        } else {
            const row = `
                <tr>
                    <td colspan="7" class="text-center text-muted py-3">
                        <i class="fas fa-info-circle mr-2"></i>No payment history found
                    </td>
                </tr>
            `;
            tbody.append(row);
            $('#paymentPagination').hide();
            $('#paymentHistorySection').show();
        }
    }
    
    // Function to render payment pagination
    function renderPaymentPagination(pagination, currentPage) {
        const infoDiv = $('#paymentPaginationInfo');
        const linksDiv = $('#paymentPaginationLinks');
        
        // Update info text
        const start = ((currentPage - 1) * pagination.per_page) + 1;
        const end = Math.min(start + pagination.per_page - 1, pagination.total_records);
        infoDiv.text(`Showing ${start} to ${end} of ${pagination.total_records} entries`);
        
        // Generate pagination links
        linksDiv.empty();
        
        // Previous button
        const prevDisabled = currentPage <= 1 ? 'disabled' : '';
        linksDiv.append(`
            <li class="page-item ${prevDisabled}">
                <a class="page-link" href="#" data-page="${currentPage - 1}" title="Previous">
                    <span>&laquo;</span>
                </a>
            </li>
        `);
        
        // Page numbers
        const maxVisiblePages = 5;
        let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
        let endPage = Math.min(pagination.total_pages, startPage + maxVisiblePages - 1);
        
        if (endPage - startPage + 1 < maxVisiblePages) {
            startPage = Math.max(1, endPage - maxVisiblePages + 1);
        }
        
        for (let i = startPage; i <= endPage; i++) {
            const active = i == currentPage ? 'active' : '';
            linksDiv.append(`
                <li class="page-item ${active}">
                    <a class="page-link" href="#" data-page="${i}">${i}</a>
                </li>
            `);
        }
        
        // Next button
        const nextDisabled = currentPage >= pagination.total_pages ? 'disabled' : '';
        linksDiv.append(`
            <li class="page-item ${nextDisabled}">
                <a class="page-link" href="#" data-page="${currentPage + 1}" title="Next">
                    <span>&raquo;</span>
                </a>
            </li>
        `);
    }
    
    // Function to show payment modal
    function showPaymentModal(invoiceId, invoiceNo) {
        // Reset form
        $('#paymentForm')[0].reset();
        $('#paymentInvoiceId').val(invoiceId || '');
        $('#paymentInvoiceNo').val(invoiceNo || '');
        $('#payment_date').val('<?php echo date('Y-m-d'); ?>');
        $('#payment_method').val('Cash');
        $('#payment_amount').val('');
        $('#paid_by').val('');
        $('#remarks').val('');
        
        // Show loading
        $('#paymentModalLabel').html('<i class="fas fa-spinner fa-spin mr-2"></i>Loading Payment Details...');
        $('#paymentModal').modal('show');
        
        // Load payment summary
        $.ajax({
            url: '<?php echo base_url(); ?>invoice/get_payment_details',
            type: 'GET',
            data: { invoice_id: invoiceId },
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    updatePaymentSummary(response);
                    loadPaymentHistory(invoiceId);
                    $('#paymentModalLabel').html('<i class="fas fa-credit-card mr-2"></i>Invoice Payment - ' + (invoiceNo || ''));
                    
                    // Set maximum payment amount
                    const maxAmount = response.payment_summary.remaining_balance || 0;
                    $('#payment_amount').attr('max', maxAmount);
                    $('#maxPaymentHint').text('Maximum: Rs. ' + parseFloat(maxAmount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                    
                    // Show payment method fields
                    updatePaymentMethodFields();
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: response.message || 'Failed to load payment details',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $('#paymentModal').modal('hide');
                    });
                }
            },
            error: function() {
                Swal.fire({
                    title: 'Error!',
                    text: 'Failed to load payment details',
                    icon: 'error',
                    confirmButtonText: 'OK'
                }).then(() => {
                    $('#paymentModal').modal('hide');
                });
            }
        });
    }
    
    // Function to update payment summary
    function updatePaymentSummary(response) {
        const summary = response.payment_summary;
        
        $('#summaryInvoiceTotal').text('Rs. ' + parseFloat(summary.total_amount || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
        $('#summaryPaidAmount').text('Rs. ' + parseFloat(summary.total_paid || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
        $('#summaryRemainingBalance').text('Rs. ' + parseFloat(summary.remaining_balance || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
        $('#summaryPaymentCount').text(summary.payment_count || 0);
    }
    
    // Function to save payment
    function savePayment() {
        const formData = new FormData($('#paymentForm')[0]);
        const paymentAmount = parseFloat($('#payment_amount').val()) || 0;
        const maxAmount = parseFloat($('#payment_amount').attr('max')) || 0;
        
        // Validate payment amount
        if (paymentAmount <= 0) {
            Swal.fire({
                title: 'Invalid Amount!',
                text: 'Please enter a valid payment amount',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            $('#payment_amount').focus();
            return;
        }
        
        if (paymentAmount > maxAmount) {
            Swal.fire({
                title: 'Overpayment!',
                text: 'Payment amount exceeds remaining balance. Maximum allowed: Rs. ' + maxAmount.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}),
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            $('#payment_amount').focus();
            return;
        }
        
        // Validate payment method specific fields
        const paymentMethod = $('#payment_method').val();
        let valid = true;
        let errorMessage = '';
        
        switch(paymentMethod) {
            case 'Bank Transfer':
                if (!$('input[name="bank_name"]').val() || !$('input[name="account_no"]').val() || !$('input[name="reference_no"]').val()) {
                    valid = false;
                    errorMessage = 'Please fill all required fields for Bank Transfer';
                }
                break;
            case 'Cheque':
                if (!$('input[name="cheque_no"]').val() || !$('input[name="cheque_bank_name"]').val() || !$('input[name="cheque_date"]').val()) {
                    valid = false;
                    errorMessage = 'Please fill all required fields for Cheque';
                }
                break;
            case 'Credit Card':
            case 'Debit Card':
                if (!$('input[name="card_reference_no"]').val()) {
                    valid = false;
                    errorMessage = 'Please fill all required fields for ' + paymentMethod;
                }
                break;
            case 'Digital Wallet':
                if (!$('input[name="wallet_name"]').val() || !$('input[name="wallet_reference_no"]').val()) {
                    valid = false;
                    errorMessage = 'Please fill all required fields for Digital Wallet';
                }
                break;
        }
        
        if (!valid) {
            Swal.fire({
                title: 'Validation Error!',
                text: errorMessage,
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            return;
        }
        
        // Disable save button
        $('#savePaymentBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
        
        $.ajax({
            url: '<?php echo base_url(); ?>invoice/save_payment',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    Swal.fire({
                        title: 'Success!',
                        html: `
                            <div class="text-left">
                                <p><strong>Payment saved successfully!</strong></p>
                                <p><strong>Amount:</strong> Rs. ${parseFloat(response.payment_amount || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</p>
                                <p><strong>Total Paid:</strong> Rs. ${parseFloat(response.new_total_paid || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</p>
                                <p><strong>Remaining Balance:</strong> Rs. ${parseFloat(response.new_remaining_balance || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</p>
                            </div>
                        `,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $('#paymentModal').modal('hide');
                        dataTable.ajax.reload(null, false); // Refresh DataTable
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: response.message,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
                $('#savePaymentBtn').prop('disabled', false).html('<i class="fas fa-save"></i> Save Payment');
            },
            error: function() {
                Swal.fire({
                    title: 'Error!',
                    text: 'Failed to save payment',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                $('#savePaymentBtn').prop('disabled', false).html('<i class="fas fa-save"></i> Save Payment');
            }
        });
    }
    
    // Function to edit payment
    function editPayment(paymentId) {
        $.ajax({
            url: '<?php echo base_url(); ?>invoice/edit_payment',
            type: 'POST',
            data: { payment_id: paymentId },
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    const payment = response.payment;
                    
                    // Store payment data globally for form population
                    window.currentPaymentData = {
                        bank_name: payment.bank_name || '',
                        account_no: payment.account_no || '',
                        reference_no: payment.reference_no || '',
                        cheque_no: payment.cheque_no || '',
                        card_holder: payment.card_holder || '',
                        wallet_name: payment.digital_wallet_type || '',
                        cheque_date: payment.cheque_date || ''
                    };
                    
                    // Populate form
                    $('#editPaymentId').val(payment.id);
                    $('#editInvoiceId').val(payment.invoice_id);
                    $('#edit_payment_date').val(payment.payment_date);
                    $('#edit_payment_method').val(payment.payment_method);
                    $('#edit_payment_amount').val(payment.payment_amount);
                    $('#edit_paid_by').val(payment.paid_by);
                    $('#edit_remarks').val(payment.remarks);
                    
                    // Load max payment amount
                    const invoiceId = $('#paymentInvoiceId').val();
                    $.ajax({
                        url: '<?php echo base_url(); ?>invoice/get_payment_details',
                        type: 'GET',
                        data: { invoice_id: invoiceId },
                        dataType: 'json',
                        success: function(invoiceResponse) {
                            if(invoiceResponse.success) {
                                const maxAmount = invoiceResponse.payment_summary.remaining_balance + parseFloat(payment.payment_amount);
                                $('#edit_payment_amount').attr('max', maxAmount);
                                $('#editMaxPaymentHint').text('Maximum: Rs. ' + parseFloat(maxAmount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                            }
                        }
                    });
                    
                    // Show edit modal
                    $('#editPaymentModal').modal('show');
                    updateEditPaymentMethodFields();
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
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error!',
                    text: 'Failed to load payment details: ' + error,
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        });
    }
    
    // Function to update payment
    function updatePayment() {
        const formData = new FormData($('#editPaymentForm')[0]);
        const paymentAmount = parseFloat($('#edit_payment_amount').val()) || 0;
        const maxAmount = parseFloat($('#edit_payment_amount').attr('max')) || 0;
        
        // Validate payment amount
        if (paymentAmount <= 0) {
            Swal.fire({
                title: 'Invalid Amount!',
                text: 'Please enter a valid payment amount',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            $('#edit_payment_amount').focus();
            return;
        }
        
        if (paymentAmount > maxAmount) {
            Swal.fire({
                title: 'Overpayment!',
                text: 'Payment amount exceeds remaining balance. Maximum allowed: Rs. ' + maxAmount.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}),
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            $('#edit_payment_amount').focus();
            return;
        }
        
        // Validate required fields based on payment method
        const paymentMethod = $('#edit_payment_method').val();
        let valid = true;
        let errorMessage = '';
        
        switch(paymentMethod) {
            case 'Bank Transfer':
                if (!$('input[name="bank_name"]').val() || !$('input[name="account_no"]').val() || !$('input[name="reference_no"]').val()) {
                    valid = false;
                    errorMessage = 'Please fill all required fields for Bank Transfer';
                }
                break;
            case 'Cheque':
                if (!$('input[name="cheque_no"]').val() || !$('input[name="cheque_bank_name"]').val() || !$('input[name="cheque_date"]').val()) {
                    valid = false;
                    errorMessage = 'Please fill all required fields for Cheque';
                }
                break;
            case 'Credit Card':
            case 'Debit Card':
                if (!$('input[name="card_reference_no"]').val()) {
                    valid = false;
                    errorMessage = 'Please fill all required fields for ' + paymentMethod;
                }
                break;
            case 'Digital Wallet':
                if (!$('input[name="wallet_name"]').val() || !$('input[name="wallet_reference_no"]').val()) {
                    valid = false;
                    errorMessage = 'Please fill all required fields for Digital Wallet';
                }
                break;
        }
        
        if (!valid) {
            Swal.fire({
                title: 'Validation Error!',
                text: errorMessage,
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            return;
        }
        
        // Disable update button
        $('#updatePaymentBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');
        
        $.ajax({
            url: '<?php echo base_url(); ?>invoice/update_payment',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: response.message,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $('#editPaymentModal').modal('hide');
                        dataTable.ajax.reload(null, false); // Refresh DataTable
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: response.message,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
                $('#updatePaymentBtn').prop('disabled', false).html('<i class="fas fa-save"></i> Update Payment');
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error!',
                    text: 'Failed to update payment: ' + error,
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                $('#updatePaymentBtn').prop('disabled', false).html('<i class="fas fa-save"></i> Update Payment');
            }
        });
    }
    
    // Function to delete payment
    function deletePayment(paymentId) {
        Swal.fire({
            title: 'Delete Payment?',
            text: 'Are you sure you want to delete this payment? This action cannot be undone!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?php echo base_url(); ?>invoice/delete_payment',
                    type: 'POST',
                    data: { payment_id: paymentId },
                    dataType: 'json',
                    success: function(response) {
                        if(response.success) {
                            Swal.fire({
                                title: 'Deleted!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                dataTable.ajax.reload(null, false); // Refresh DataTable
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
                            text: 'Failed to delete payment',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    }
    
    // Function to view payment details
    function viewPaymentDetails(paymentId) {
        $.ajax({
            url: '<?php echo base_url(); ?>invoice/edit_payment',
            type: 'POST',
            data: { payment_id: paymentId },
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    const payment = response.payment;
                    
                    // Build detailed information
                    let detailsHtml = `
                        <div class="text-left">
                            <div class="alert alert-primary small mb-3">
                                <i class="fas fa-info-circle mr-2"></i>
                                <strong>Payment ID:</strong> ${payment.id} | 
                                <strong>Invoice:</strong> ${payment.invoice_no}
                            </div>
                            
                            <table class="table table-sm table-bordered">
                                <tr>
                                    <th width="40%">Payment Date:</th>
                                    <td>${payment.payment_date || ''}</td>
                                </tr>
                                <tr>
                                    <th>Amount:</th>
                                    <td class="font-weight-bold text-success">
                                        Rs. ${parseFloat(payment.payment_amount || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Payment Method:</th>
                                    <td><span class="badge badge-info">${payment.payment_method || ''}</span></td>
                                </tr>
                                <tr>
                                    <th>Paid By:</th>
                                    <td>${payment.paid_by || '-'}</td>
                                </tr>
                                <tr>
                                    <th>Remarks:</th>
                                    <td>${payment.remarks || '-'}</td>
                                </tr>
                    `;
                    
                    // Add method-specific details
                    switch(payment.payment_method) {
                        case 'Bank Transfer':
                            detailsHtml += `
                                <tr class="table-info">
                                    <th colspan="2" class="text-center">Bank Transfer Details</th>
                                </tr>
                                <tr>
                                    <th>Bank Name:</th>
                                    <td>${payment.bank_name || '-'}</td>
                                </tr>
                                <tr>
                                    <th>Account Number:</th>
                                    <td>${payment.account_no || '-'}</td>
                                </tr>
                                <tr>
                                    <th>Reference Number:</th>
                                    <td>${payment.reference_no || '-'}</td>
                                </tr>
                            `;
                            break;
                            
                        case 'Cheque':
                            detailsHtml += `
                                <tr class="table-info">
                                    <th colspan="2" class="text-center">Cheque Details</th>
                                </tr>
                                <tr>
                                    <th>Cheque Number:</th>
                                    <td>${payment.cheque_no || '-'}</td>
                                </tr>
                                <tr>
                                    <th>Bank Name:</th>
                                    <td>${payment.bank_name || '-'}</td>
                                </tr>
                                <tr>
                                    <th>Cheque Date:</th>
                                    <td>${payment.cheque_date || '-'}</td>
                                </tr>
                            `;
                            break;
                    }
                    
                    detailsHtml += `</table></div>`;
                    
                    Swal.fire({
                        title: 'Payment Details',
                        html: detailsHtml,
                        icon: 'info',
                        confirmButtonText: 'Close',
                        width: 700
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
                    text: 'Failed to load payment details',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        });
    }
    
    // Event Listeners
    $(document).on('click', '.btn-payment', function() {
        const invoiceId = $(this).data('id');
        const invoiceNo = $(this).data('number');
        showPaymentModal(invoiceId, invoiceNo);
    });
    
    $('#savePaymentBtn').on('click', savePayment);
    $('#updatePaymentBtn').on('click', updatePayment);
    
    $('#payment_method').on('change', updatePaymentMethodFields);
    $('#edit_payment_method').on('change', updateEditPaymentMethodFields);
    
    $(document).on('click', '.page-link', function(e) {
        e.preventDefault();
        const page = $(this).data('page');
        const invoiceId = $('#paymentInvoiceId').val();
        if (page && invoiceId) {
            loadPaymentHistory(invoiceId, page);
        }
    });
    
    $(document).on('click', '.btn-view-payment', function() {
        const paymentId = $(this).data('payment-id');
        viewPaymentDetails(paymentId);
    });
    
    $(document).on('click', '.btn-edit-payment', function() {
        const paymentId = $(this).data('payment-id');
        editPayment(paymentId);
    });
    
    $(document).on('click', '.btn-delete-payment', function() {
        const paymentId = $(this).data('payment-id');
        deletePayment(paymentId);
    });
    
    // Initialize payment method fields
    updatePaymentMethodFields();
});
</script>

<style>
/* Existing styles with improvements */
.search-bar {
    margin-top: 10px;
}

.btn-group-sm > .btn {
    padding: 0.2rem 0.3rem;
    margin: 0 1px;
}

.btn-group-sm > .btn i {
    font-size: 0.7rem;
}

.table th a {
    color: #000;
    text-decoration: none;
}

.table th a:hover {
    text-decoration: underline;
    color: #0d6efd;
}

/* Payment status badges */
.badge-secondary { background-color: #6c757d; }
.badge-success { background-color: #28a745; }
.badge-danger { background-color: #dc3545; }
.badge-info { background-color: #17a2b8; }
.badge-warning { background-color: #ffc107; color: #212529; }

/* Progress bar */
.progress {
    background-color: #e9ecef;
    height: 5px;
}

.progress-bar {
    transition: width 0.6s ease;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .btn-group-sm > .btn {
        padding: 0.15rem 0.25rem;
        margin: 1px;
    }
    
    .table td, .table th {
        padding: 0.5rem;
        font-size: 0.85rem;
    }
    
    .modal-dialog {
        margin: 0.5rem;
    }
}

/* Payment modal styles */
.modal-content {
    border: none;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

.modal-header {
    border-bottom: 2px solid #dee2e6;
}

.modal-footer {
    border-top: 2px solid #dee2e6;
}

#paymentSummary h4 {
    font-size: 1.1rem;
}

/* Payment history table */
#paymentHistoryTable {
    font-size: 0.8rem;
}

#paymentHistoryTable th {
    background-color: #f8f9fa;
    font-weight: 600;
    padding: 0.3rem;
}

#paymentHistoryTable td {
    padding: 0.3rem;
}

/* Pagination styling */
#paymentPagination .pagination {
    margin: 0;
}

#paymentPagination .page-link {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
    border: 1px solid #dee2e6;
}

#paymentPagination .page-item.active .page-link {
    background-color: #007bff;
    border-color: #007bff;
}

/* Action buttons */
.btn {
    cursor: pointer;
}

.btn[disabled] {
    opacity: 0.5;
    cursor: not-allowed;
}

/* Card styling */
.card {
    margin-bottom: 1rem;
}

.card-header {
    font-weight: 600;
}

/* Form controls */
.form-control-sm {
    height: calc(1.8125rem + 2px);
}

.input-group-sm .form-control {
    height: calc(1.8125rem + 2px);
}

/* Tooltip for reference column */
[title] {
    cursor: help;
}

/* Table hover effects */
.table tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.05);
}

/* Badge improvements */
.badge {
    font-size: 0.7rem;
    padding: 0.3em 0.6em;
}

.badge-light {
    background-color: #f8f9fa;
    color: #212529;
}

/* DataTables responsive */
table.dataTable {
    margin-top: 0 !important;
    margin-bottom: 0 !important;
}

.dataTables_wrapper {
    padding: 0;
}

.dataTables_filter,
.dataTables_length {
    display: none;
}
</style>

<?php include "include/footer.php"; ?>
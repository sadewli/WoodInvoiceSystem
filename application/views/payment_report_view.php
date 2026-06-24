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
                        <h1 class="page-header-title font-weight-light mb-0">
                            <div class="page-header-icon"><i data-feather="check-circle"></i></div>
                            <span>Payment Check Summary Report</span>
                        </h1>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <!-- Report Header -->
                        <div class="text-center mb-4">
                            <h3 class="border-bottom pb-2">PAYMENT CHECK SUMMARY</h3>
                            <div class="row justify-content-center mt-3">
                                <div class="col-md-8">
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle mr-2"></i>
                                        <strong>Payment Flow:</strong> 
                                        <span class="badge badge-warning">Issue = Us → Supplier</span> | 
                                        <span class="badge badge-success">Receive = Customer → Us</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Filter Form -->
                        <form method="GET" action="<?php echo site_url('payment_report'); ?>" class="mb-4">
                            <div class="row">
                                <div class="col-md-3 mb-2">
                                    <label class="small font-weight-bold">Check Type:</label>
                                    <select class="form-control form-control-sm" name="check_type" id="checkType">
                                        <?php foreach($check_types as $key => $label): ?>
                                            <option value="<?php echo $key; ?>" <?php echo ($check_type == $key) ? 'selected' : ''; ?>>
                                                <?php echo $label; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="col-md-3 mb-2" id="materialTypeSection">
                                    <label class="small font-weight-bold">Material Type:</label>
                                    <select class="form-control form-control-sm" name="material_type" id="materialType">
                                        <?php foreach($material_types as $key => $label): ?>
                                            <option value="<?php echo $key; ?>" <?php echo ($material_type == $key) ? 'selected' : ''; ?>>
                                                <?php echo $label; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="col-md-3 mb-2" id="customerSection" style="display: none;">
                                    <label class="small font-weight-bold">Customer:</label>
                                    <select class="form-control form-control-sm" name="customer_id" id="customerId">
                                        <option value="">All Customers</option>
                                        <?php foreach($customers as $customer): ?>
                                            <option value="<?php echo $customer['customer_id']; ?>" 
                                                <?php echo ($customer_id == $customer['customer_id']) ? 'selected' : ''; ?>>
                                                <?php echo $customer['customer_code'] . ' - ' . $customer['customer_name']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="col-md-3 mb-2">
                                    <label class="small font-weight-bold">Payment Method:</label>
                                    <select class="form-control form-control-sm" name="payment_method" id="paymentMethod">
                                        <?php foreach($payment_methods as $method): ?>
                                            <option value="<?php echo $method['value']; ?>" 
                                                <?php echo ($payment_method == $method['value']) ? 'selected' : ''; ?>>
                                                <?php echo $method['label']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-3 mb-2">
                                    <label class="small font-weight-bold">From Date:</label>
                                    <input type="date" class="form-control form-control-sm" name="from_date" 
                                           value="<?php echo $from_date; ?>" required>
                                </div>
                                
                                <div class="col-md-3 mb-2">
                                    <label class="small font-weight-bold">To Date:</label>
                                    <input type="date" class="form-control form-control-sm" name="to_date" 
                                           value="<?php echo $to_date; ?>" required>
                                </div>
                                
                                <div class="col-md-6 mb-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary btn-sm mr-2">
                                        <i class="fas fa-filter"></i> Apply Filter
                                    </button>
                                    <a href="<?php echo site_url('payment_report'); ?>" class="btn btn-outline-secondary btn-sm mr-2">
                                        <i class="fas fa-redo"></i> Clear Filter
                                    </a>
                                    <button type="button" class="btn btn-success btn-sm" id="exportExcel">
                                        <i class="fas fa-file-excel"></i> Export Excel
                                    </button>
                                </div>
                            </div>
                        </form>
                        
                        <hr>
                        
                        <!-- Report Content -->
                        <?php if($check_type == 'ISSUE' || $check_type == 'BOTH'): ?>
                            <!-- ISSUE PAYMENTS SECTION -->
                            <div class="mb-5">
                                <h5 class="text-center border-bottom pb-2">
                                    <i class="fas fa-arrow-up text-warning mr-2"></i>
                                    ISSUE CHECK DETAILS (Us → Supplier)
                                    <?php if($material_type != 'ALL'): ?>
                                        <span class="badge badge-info ml-2"><?php echo $material_type; ?></span>
                                    <?php endif; ?>
                                </h5>
                                
                                <?php if(empty($report_data['issue_payments'])): ?>
                                    <div class="alert alert-warning text-center">
                                        <i class="fas fa-exclamation-triangle mr-2"></i>
                                        No issue payments found for the selected period
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm table-hover">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Issue No</th>
                                                    <th>Issue Date</th>
                                                    <th>Ref No</th>
                                                    <th>Payment Mode</th>
                                                    <th>Material Type</th>
                                                    <th>Supplier</th>
                                                    <th class="text-right">Amount (LKR)</th>
                                                    <th>Checked By</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($report_data['issue_payments'] as $payment): ?>
                                                    <tr>
                                                        <td>
                                                            <span class="badge badge-light"><?php echo $payment['check_no']; ?></span>
                                                        </td>
                                                        <td><?php echo $payment['issue_date']; ?></td>
                                                        <td><?php echo $payment['ref_no']; ?></td>
                                                        <td>
                                                            <span class="badge badge-info"><?php echo $payment['payment_mode']; ?></span>
                                                        </td>
                                                        <td>
                                                            <span class="badge badge-secondary"><?php echo $payment['material_type']; ?></span>
                                                        </td>
                                                        <td><?php echo $payment['supplier_name']; ?></td>
                                                        <td class="text-right font-weight-bold text-danger">
                                                            Rs. <?php echo number_format($payment['payment_amount'], 2); ?>
                                                        </td>
                                                        <td><?php echo $payment['checked_by']; ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                            <tfoot class="bg-light">
                                                <tr>
                                                    <td colspan="6" class="text-right font-weight-bold">
                                                        TOTAL ISSUE CHECK AMOUNT:
                                                    </td>
                                                    <td class="text-right font-weight-bold text-danger">
                                                        Rs. <?php echo number_format($report_data['total_issue'], 2); ?>
                                                    </td>
                                                    <td></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                    
                                    <div class="text-right mt-2">
                                        <button class="btn btn-outline-danger btn-sm" onclick="printIssueReport()">
                                            <i class="fas fa-print"></i> Print Issue Check Report
                                        </button>
                                        <a href="<?php echo site_url('payment_report/export_issue_pdf') . 
                                            '?material_type=' . $material_type . 
                                            '&from_date=' . $from_date . 
                                            '&to_date=' . $to_date; ?>" 
                                           class="btn btn-outline-primary btn-sm" target="_blank">
                                            <i class="fas fa-file-pdf"></i> Export PDF
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if($check_type == 'RECEIVE' || $check_type == 'BOTH'): ?>
                            <!-- RECEIVE PAYMENTS SECTION -->
                            <div class="mb-5">
                                <h5 class="text-center border-bottom pb-2">
                                    <i class="fas fa-arrow-down text-success mr-2"></i>
                                    RECEIVE CHECK DETAILS (Customer → Us)
                                </h5>
                                
                                <?php if(!empty($customer_id)): 
                                    $customer = array_filter($customers, function($c) use ($customer_id) {
                                        return $c['customer_id'] == $customer_id;
                                    });
                                    $customer = reset($customer);
                                ?>
                                    <div class="alert alert-info mb-3">
                                        <i class="fas fa-user mr-2"></i>
                                        <strong>Customer:</strong> 
                                        <?php echo $customer['customer_code'] . ' - ' . $customer['customer_name']; ?>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if(empty($report_data['receive_payments'])): ?>
                                    <div class="alert alert-warning text-center">
                                        <i class="fas fa-exclamation-triangle mr-2"></i>
                                        No receive payments found for the selected period
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm table-hover">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Receive No</th>
                                                    <th>Receive Date</th>
                                                    <th>Ref No</th>
                                                    <th>Payment Mode</th>
                                                    <th>Customer</th>
                                                    <th class="text-right">Amount (LKR)</th>
                                                    <th>Checked By</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($report_data['receive_payments'] as $payment): ?>
                                                    <tr>
                                                        <td>
                                                            <span class="badge badge-light"><?php echo $payment['check_no']; ?></span>
                                                        </td>
                                                        <td><?php echo $payment['receive_date']; ?></td>
                                                        <td><?php echo $payment['ref_no']; ?></td>
                                                        <td>
                                                            <span class="badge badge-info"><?php echo $payment['payment_mode']; ?></span>
                                                        </td>
                                                        <td><?php echo $payment['customer_name']; ?></td>
                                                        <td class="text-right font-weight-bold text-success">
                                                            Rs. <?php echo number_format($payment['payment_amount'], 2); ?>
                                                        </td>
                                                        <td><?php echo $payment['checked_by']; ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                            <tfoot class="bg-light">
                                                <tr>
                                                    <td colspan="5" class="text-right font-weight-bold">
                                                        TOTAL RECEIVE CHECK AMOUNT:
                                                    </td>
                                                    <td class="text-right font-weight-bold text-success">
                                                        Rs. <?php echo number_format($report_data['total_receive'], 2); ?>
                                                    </td>
                                                    <td></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                    
                                    <div class="text-right mt-2">
                                        <button class="btn btn-outline-danger btn-sm" onclick="printReceiveReport()">
                                            <i class="fas fa-print"></i> Print Receive Check Report
                                        </button>
                                        <a href="<?php echo site_url('payment_report/export_receive_pdf') . 
                                            '?customer_id=' . $customer_id . 
                                            '&from_date=' . $from_date . 
                                            '&to_date=' . $to_date; ?>" 
                                           class="btn btn-outline-primary btn-sm" target="_blank">
                                            <i class="fas fa-file-pdf"></i> Export PDF
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if($check_type == 'BOTH'): ?>
                            <!-- SUMMARY SECTION -->
                            <div class="mt-5 pt-4 border-top">
                                <h5 class="text-center border-bottom pb-2">
                                    <i class="fas fa-chart-pie text-primary mr-2"></i>
                                    ISSUE & RECEIVE CHECK SUMMARY
                                </h5>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="card border-warning mb-3">
                                            <div class="card-header bg-warning text-white">
                                                <h6 class="mb-0"><i class="fas fa-arrow-up mr-2"></i>ISSUE SUMMARY</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table class="table table-sm">
                                                        <thead>
                                                            <tr class="bg-light">
                                                                <th>Issue No</th>
                                                                <th>Date</th>
                                                                <th class="text-right">Amount (LKR)</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach($report_data['issue_payments'] as $payment): ?>
                                                                <tr>
                                                                    <td><?php echo $payment['check_no']; ?></td>
                                                                    <td><?php echo $payment['issue_date']; ?></td>
                                                                    <td class="text-right text-danger">
                                                                        Rs. <?php echo number_format($payment['payment_amount'], 2); ?>
                                                                    </td>
                                                                </tr>
                                                            <?php endforeach; ?>
                                                        </tbody>
                                                        <tfoot class="bg-light">
                                                            <tr>
                                                                <td colspan="2" class="font-weight-bold">TOTAL ISSUE:</td>
                                                                <td class="text-right font-weight-bold text-danger">
                                                                    Rs. <?php echo number_format($report_data['total_issue'], 2); ?>
                                                                </td>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="card border-success mb-3">
                                            <div class="card-header bg-success text-white">
                                                <h6 class="mb-0"><i class="fas fa-arrow-down mr-2"></i>RECEIVE SUMMARY</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table class="table table-sm">
                                                        <thead>
                                                            <tr class="bg-light">
                                                                <th>Receive No</th>
                                                                <th>Date</th>
                                                                <th class="text-right">Amount (LKR)</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach($report_data['receive_payments'] as $payment): ?>
                                                                <tr>
                                                                    <td><?php echo $payment['check_no']; ?></td>
                                                                    <td><?php echo $payment['receive_date']; ?></td>
                                                                    <td class="text-right text-success">
                                                                        Rs. <?php echo number_format($payment['payment_amount'], 2); ?>
                                                                    </td>
                                                                </tr>
                                                            <?php endforeach; ?>
                                                        </tbody>
                                                        <tfoot class="bg-light">
                                                            <tr>
                                                                <td colspan="2" class="font-weight-bold">TOTAL RECEIVE:</td>
                                                                <td class="text-right font-weight-bold text-success">
                                                                    Rs. <?php echo number_format($report_data['total_receive'], 2); ?>
                                                                </td>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- NET FLOW SUMMARY -->
                                <div class="row mt-3">
                                    <div class="col-md-8 offset-md-2">
                                        <div class="card border-primary">
                                            <div class="card-header bg-primary text-white">
                                                <h6 class="mb-0"><i class="fas fa-balance-scale mr-2"></i>NET CASH FLOW SUMMARY</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row text-center">
                                                    <div class="col-md-4">
                                                        <div class="border rounded p-3 bg-light">
                                                            <small class="text-muted d-block">Total Issue</small>
                                                            <h4 class="font-weight-bold text-danger mb-0">
                                                                Rs. <?php echo number_format($report_data['total_issue'], 2); ?>
                                                            </h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="border rounded p-3 bg-light">
                                                            <small class="text-muted d-block">Total Receive</small>
                                                            <h4 class="font-weight-bold text-success mb-0">
                                                                Rs. <?php echo number_format($report_data['total_receive'], 2); ?>
                                                            </h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="border rounded p-3 bg-light">
                                                            <small class="text-muted d-block">Net Cash Flow</small>
                                                            <h4 class="font-weight-bold <?php echo ($report_data['net_flow'] >= 0) ? 'text-success' : 'text-danger'; ?> mb-0">
                                                                Rs. <?php echo number_format($report_data['net_flow'], 2); ?>
                                                            </h4>
                                                            <small class="<?php echo ($report_data['net_flow'] >= 0) ? 'text-success' : 'text-danger'; ?>">
                                                                <?php echo ($report_data['net_flow'] >= 0) ? 'Positive Cash Flow' : 'Negative Cash Flow'; ?>
                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer text-center">
                                                <a href="<?php echo site_url('payment_report/export_full_summary_pdf') . 
                                                    '?check_type=' . $check_type . 
                                                    '&material_type=' . $material_type . 
                                                    '&from_date=' . $from_date . 
                                                    '&to_date=' . $to_date . 
                                                    '&customer_id=' . $customer_id; ?>" 
                                                   class="btn btn-primary btn-sm mr-2" target="_blank">
                                                    <i class="fas fa-print"></i> Print Full Summary
                                                </a>
                                                <button class="btn btn-success btn-sm" id="exportFullExcel">
                                                    <i class="fas fa-file-excel"></i> Export Full Report
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
        <?php include "include/footerbar.php"; ?>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>

<script>
$(document).ready(function() {
    // Toggle Material Type and Customer sections based on Check Type
    function toggleSections() {
        const checkType = $('#checkType').val();
        
        if (checkType === 'ISSUE') {
            $('#materialTypeSection').show();
            $('#customerSection').hide();
            $('#materialType').prop('disabled', false);
            $('#customerId').prop('disabled', true);
        } else if (checkType === 'RECEIVE') {
            $('#materialTypeSection').hide();
            $('#customerSection').show();
            $('#materialType').prop('disabled', true);
            $('#customerId').prop('disabled', false);
        } else {
            $('#materialTypeSection').show();
            $('#customerSection').show();
            $('#materialType').prop('disabled', false);
            $('#customerId').prop('disabled', false);
        }
    }
    
    // Initial toggle
    toggleSections();
    
    // On change event
    $('#checkType').on('change', toggleSections);
    
    // Print Issue Report
    window.printIssueReport = function() {
        const materialType = $('#materialType').val();
        const fromDate = $('input[name="from_date"]').val();
        const toDate = $('input[name="to_date"]').val();
        
        const url = '<?php echo site_url("payment_report/export_issue_pdf"); ?>' + 
                   '?material_type=' + materialType + 
                   '&from_date=' + fromDate + 
                   '&to_date=' + toDate;
        
        window.open(url, '_blank');
    };
    
    // Print Receive Report
    window.printReceiveReport = function() {
        const customerId = $('#customerId').val();
        const fromDate = $('input[name="from_date"]').val();
        const toDate = $('input[name="to_date"]').val();
        
        const url = '<?php echo site_url("payment_report/export_receive_pdf"); ?>' + 
                   '?customer_id=' + customerId + 
                   '&from_date=' + fromDate + 
                   '&to_date=' + toDate;
        
        window.open(url, '_blank');
    };
    
    // Export Excel
    $('#exportExcel').on('click', function() {
        const checkType = $('#checkType').val();
        const materialType = $('#materialType').val();
        const customerId = $('#customerId').val();
        const paymentMethod = $('#paymentMethod').val();
        const fromDate = $('input[name="from_date"]').val();
        const toDate = $('input[name="to_date"]').val();
        
        let url = '<?php echo site_url("payment_report/export_excel"); ?>' + 
                 '?check_type=' + checkType + 
                 '&material_type=' + materialType + 
                 '&customer_id=' + customerId + 
                 '&payment_method=' + paymentMethod + 
                 '&from_date=' + fromDate + 
                 '&to_date=' + toDate;
        
        window.location.href = url;
    });
    
    // Export Full Excel
    $('#exportFullExcel').on('click', function() {
        const checkType = $('#checkType').val();
        const materialType = $('#materialType').val();
        const customerId = $('#customerId').val();
        const paymentMethod = $('#paymentMethod').val();
        const fromDate = $('input[name="from_date"]').val();
        const toDate = $('input[name="to_date"]').val();
        
        let url = '<?php echo site_url("payment_report/export_excel"); ?>' + 
                 '?check_type=' + checkType + 
                 '&material_type=' + materialType + 
                 '&customer_id=' + customerId + 
                 '&payment_method=' + paymentMethod + 
                 '&from_date=' + fromDate + 
                 '&to_date=' + toDate;
        
        window.location.href = url;
    });
    
    // Set default dates if empty
    if (!$('input[name="from_date"]').val()) {
        $('input[name="from_date"]').val('<?php echo date("Y-m-01"); ?>');
    }
    if (!$('input[name="to_date"]').val()) {
        $('input[name="to_date"]').val('<?php echo date("Y-m-d"); ?>');
    }
});
</script>

<style>
.card {
    margin-bottom: 1.5rem;
}

.card-header {
    font-weight: 600;
}

.table th {
    background-color: #f8f9fa;
    font-weight: 600;
    white-space: nowrap;
}

.table tfoot {
    background-color: #f8f9fa;
    font-weight: bold;
}

.badge {
    font-size: 0.75rem;
    padding: 0.3em 0.6em;
}

.alert {
    border-radius: 0.5rem;
}

.border-bottom {
    border-bottom: 2px solid #dee2e6 !important;
}

.border-top {
    border-top: 2px solid #dee2e6 !important;
}

.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

.form-control-sm {
    height: calc(1.8125rem + 2px);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.85rem;
    }
    
    .btn {
        margin-bottom: 0.5rem;
        width: 100%;
    }
    
    .col-md-3, .col-md-6 {
        margin-bottom: 0.5rem;
    }
}

/* Print styles */
@media print {
    .page-header, .card-header, .btn {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    .card-body {
        padding: 0 !important;
    }
    
    table {
        width: 100% !important;
        font-size: 12px !important;
    }
    
    .table th, .table td {
        padding: 4px !important;
    }
}
</style>

<?php include "include/footer.php"; ?>
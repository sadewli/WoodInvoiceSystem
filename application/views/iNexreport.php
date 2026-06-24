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
                                    <div class="page-header-icon"><i class="fas fa-chart-line"></i></div>
                                    <span>📊 Income & Expense Report</span>
                                </h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <!-- Date Range Filter Card -->
                <div class="card shadow-sm mb-3">
                    <div class="card-header bg-primary text-white py-2">
                        <h6 class="mb-0"><i class="fas fa-calendar-alt"></i> Select Date Range</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <label class="small font-weight-bold">Start Date</label>
                                <input type="date" class="form-control form-control-sm" id="start_date" value="<?php echo date('Y-m-01'); ?>">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="small font-weight-bold">End Date</label>
                                <input type="date" class="form-control form-control-sm" id="end_date" value="<?php echo date('Y-m-d'); ?>">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="small font-weight-bold">Report Type</label>
                                <select class="form-control form-control-sm" id="report_type">
                                    <option value="summary">Summary Report</option>
                                    <option value="detailed">Detailed Report</option>
                                    <option value="combined">Combined Transactions</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-2 d-flex align-items-end">
                                <button class="btn btn-primary btn-sm mr-2" id="generateReportBtn">
                                    <i class="fas fa-search"></i> Generate Report
                                </button>
                                <button class="btn btn-success btn-sm" id="viewChartBtn">
                                    <i class="fas fa-chart-line"></i> View Chart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Loading Spinner -->
                <div id="loadingSpinner" class="text-center d-none">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-2">Generating report...</p>
                </div>
                
                <!-- Report Summary Section -->
                <div id="reportSummary" class="d-none">
                    <!-- Income vs Expense Comparison -->
                    <div class="row mb-3">
                        <div class="col-lg-6 mb-3">
                            <div class="card shadow-sm h-100">
                                <div class="card-header bg-success text-white py-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0"><i class="fas fa-money-bill-wave"></i> Income</h6>
                                        <span class="badge badge-light" id="incomeCount">0 transactions</span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="text-center mb-3">
                                        <h2 class="text-success" id="totalIncome">Rs. 0.00</h2>
                                        <small class="text-muted">Total Income</small>
                                    </div>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td><small class="text-muted">Amount:</small></td>
                                                <td class="text-right"><strong id="incomeAmount">Rs. 0.00</strong></td>
                                            </tr>
                                            <tr>
                                                <td><small class="text-muted">Tax:</small></td>
                                                <td class="text-right"><strong id="incomeTax">Rs. 0.00</strong></td>
                                            </tr>
                                            <tr class="table-active">
                                                <td><small class="text-muted">Total:</small></td>
                                                <td class="text-right"><strong class="text-success" id="incomeTotal">Rs. 0.00</strong></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-6 mb-3">
                            <div class="card shadow-sm h-100">
                                <div class="card-header bg-danger text-white py-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0"><i class="fas fa-shopping-cart"></i> Expense</h6>
                                        <span class="badge badge-light" id="expenseCount">0 transactions</span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="text-center mb-3">
                                        <h2 class="text-danger" id="totalExpense">Rs. 0.00</h2>
                                        <small class="text-muted">Total Expense</small>
                                    </div>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td><small class="text-muted">Amount:</small></td>
                                                <td class="text-right"><strong id="expenseAmount">Rs. 0.00</strong></td>
                                            </tr>
                                            <tr>
                                                <td><small class="text-muted">Tax:</small></td>
                                                <td class="text-right"><strong id="expenseTax">Rs. 0.00</strong></td>
                                            </tr>
                                            <tr class="table-active">
                                                <td><small class="text-muted">Total:</small></td>
                                                <td class="text-right"><strong class="text-danger" id="expenseTotal">Rs. 0.00</strong></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Transaction Display Area -->
                    <div id="transactionDisplayArea" class="d-none">
                        <!-- Income Transactions with Pagination -->
                        <div class="card shadow-sm mb-3">
                            <div class="card-header bg-success text-white py-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0"><i class="fas fa-money-bill-wave"></i> Income Transactions</h6>
                                    <div class="d-flex align-items-center">
                                        <span class="badge badge-light mr-2" id="incomeTransactionCount">0</span>
                                        <select class="form-control form-control-sm" id="incomeItemsPerPage" style="width: auto;">
                                            <option value="5">5</option>
                                            <option value="10" selected>10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="incomeTransactionsContainer">
                                    <!-- Income transactions will be loaded here -->
                                </div>
                                <!-- Income Pagination -->
                                <div class="income-pagination-section d-none mt-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="small text-muted">
                                            Page <span id="incomeCurrentPage">1</span> of <span id="incomeTotalPages">1</span>
                                            | Showing <span id="incomeShowingCount">0</span> of <span id="incomeTotalRecords">0</span> records
                                        </div>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-success" id="incomeFirstPageBtn" disabled>
                                                <i class="fas fa-angle-double-left"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-success" id="incomePrevPageBtn" disabled>
                                                <i class="fas fa-angle-left"></i>
                                            </button>
                                            
                                            <div class="btn-group" id="incomePageNumbers">
                                                <!-- Page numbers will be generated here -->
                                            </div>
                                            
                                            <button type="button" class="btn btn-outline-success" id="incomeNextPageBtn" disabled>
                                                <i class="fas fa-angle-right"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-success" id="incomeLastPageBtn" disabled>
                                                <i class="fas fa-angle-double-right"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Expense Transactions with Pagination -->
                        <div class="card shadow-sm mb-3">
                            <div class="card-header bg-danger text-white py-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0"><i class="fas fa-shopping-cart"></i> Expense Transactions</h6>
                                    <div class="d-flex align-items-center">
                                        <span class="badge badge-light mr-2" id="expenseTransactionCount">0</span>
                                        <select class="form-control form-control-sm" id="expenseItemsPerPage" style="width: auto;">
                                            <option value="5">5</option>
                                            <option value="10" selected>10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="expenseTransactionsContainer">
                                    <!-- Expense transactions will be loaded here -->
                                </div>
                                <!-- Expense Pagination -->
                                <div class="expense-pagination-section d-none mt-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="small text-muted">
                                            Page <span id="expenseCurrentPage">1</span> of <span id="expenseTotalPages">1</span>
                                            | Showing <span id="expenseShowingCount">0</span> of <span id="expenseTotalRecords">0</span> records
                                        </div>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-danger" id="expenseFirstPageBtn" disabled>
                                                <i class="fas fa-angle-double-left"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-danger" id="expensePrevPageBtn" disabled>
                                                <i class="fas fa-angle-left"></i>
                                            </button>
                                            
                                            <div class="btn-group" id="expensePageNumbers">
                                                <!-- Page numbers will be generated here -->
                                            </div>
                                            
                                            <button type="button" class="btn btn-outline-danger" id="expenseNextPageBtn" disabled>
                                                <i class="fas fa-angle-right"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-danger" id="expenseLastPageBtn" disabled>
                                                <i class="fas fa-angle-double-right"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Combined Transactions Display with Pagination -->
                    <div id="combinedTransactionsArea" class="d-none">
                        <div class="card shadow-sm mb-3">
                            <div class="card-header bg-info text-white py-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0"><i class="fas fa-exchange-alt"></i> Combined Transactions (Income & Expense)</h6>
                                    <div class="d-flex align-items-center">
                                        <span class="badge badge-light mr-2" id="combinedTransactionCount">0</span>
                                        <select class="form-control form-control-sm" id="combinedItemsPerPage" style="width: auto;">
                                            <option value="5">5</option>
                                            <option value="10" selected>10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="combinedTransactionsContainer">
                                    <!-- Combined transactions will be loaded here -->
                                </div>
                                <!-- Combined Pagination -->
                                <div class="combined-pagination-section d-none mt-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="small text-muted">
                                            Page <span id="combinedCurrentPage">1</span> of <span id="combinedTotalPages">1</span>
                                            | Showing <span id="combinedShowingCount">0</span> of <span id="combinedTotalRecords">0</span> records
                                        </div>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-info" id="combinedFirstPageBtn" disabled>
                                                <i class="fas fa-angle-double-left"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-info" id="combinedPrevPageBtn" disabled>
                                                <i class="fas fa-angle-left"></i>
                                            </button>
                                            
                                            <div class="btn-group" id="combinedPageNumbers">
                                                <!-- Page numbers will be generated here -->
                                            </div>
                                            
                                            <button type="button" class="btn btn-outline-info" id="combinedNextPageBtn" disabled>
                                                <i class="fas fa-angle-right"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-info" id="combinedLastPageBtn" disabled>
                                                <i class="fas fa-angle-double-right"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Final Calculations -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="card shadow-sm">
                                <div class="card-header bg-info text-white py-2">
                                    <h6 class="mb-0"><i class="fas fa-calculator"></i> Final Calculations</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-md-4 mb-2">
                                            <h4 class="text-success" id="finalIncome">Rs. 0.00</h4>
                                            <small class="text-muted">Total Income</small>
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <h4 class="text-danger" id="finalExpense">Rs. 0.00</h4>
                                            <small class="text-muted">Total Expense</small>
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <h4 class="font-weight-bold" id="netBalance">Rs. 0.00</h4>
                                            <small class="text-muted" id="profitLossText">Net Balance</small>
                                            <div id="profitLossBadge"></div>
                                        </div>
                                    </div>
                                    
                                    <hr>
                                    
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="d-flex justify-content-center">
                                                <div class="text-center mx-4">
                                                    <h5 id="calculationFormula">
                                                        <span class="text-success">Income (Rs. 0.00)</span> 
                                                        - 
                                                        <span class="text-danger">Expense (Rs. 0.00)</span> 
                                                        = 
                                                        <span id="netResult">Rs. 0.00</span>
                                                    </h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- No Data Message -->
                <div id="noDataMessage" class="d-none">
                    <div class="card shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                            <h4 class="text-muted">No Data Available</h4>
                            <p class="text-muted">No income or expense transactions found for the selected period.</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <?php include "include/footerbar.php"; ?>
    </div>
</div>

<!-- Chart Modal -->
<div class="modal fade" id="chartModal" tabindex="-1" role="dialog" aria-labelledby="chartModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="chartModalLabel">
                    <i class="fas fa-chart-line"></i> Income vs Expense Trend
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-white">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="card shadow-sm mb-3">
                            <div class="card-body">
                                <canvas id="incomeExpenseChart" height="300"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card shadow-sm mb-3">
                            <div class="card-header bg-light py-2">
                                <h6 class="mb-0"><i class="fas fa-info-circle"></i> Summary</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <h6 class="text-success">Total Income</h6>
                                    <h4 id="chartIncomeTotal">Rs. 0.00</h4>
                                </div>
                                <div class="mb-3">
                                    <h6 class="text-danger">Total Expense</h6>
                                    <h4 id="chartExpenseTotal">Rs. 0.00</h4>
                                </div>
                                <div class="mb-3">
                                    <h6 class="text-info">Net Balance</h6>
                                    <h4 id="chartNetBalance">Rs. 0.00</h4>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card shadow-sm">
                            <div class="card-header bg-light py-2">
                                <h6 class="mb-0"><i class="fas fa-chart-pie"></i> Income Categories</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="incomeCategoryChart" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                    <i class="fas fa-times"></i> Close
                </button>
                <button type="button" class="btn btn-primary btn-sm" id="exportChartBtn">
                    <i class="fas fa-download"></i> Export Chart
                </button>
            </div>
        </div>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        // Variables
        var summaryData = null;
        var incomeExpenseChart = null;
        var incomeCategoryChart = null;
        
        // Pagination variables for each type
        var incomePagination = {
            currentPage: 1,
            itemsPerPage: 10,
            totalPages: 1,
            totalRecords: 0
        };
        
        var expensePagination = {
            currentPage: 1,
            itemsPerPage: 10,
            totalPages: 1,
            totalRecords: 0
        };
        
        var combinedPagination = {
            currentPage: 1,
            itemsPerPage: 10,
            totalPages: 1,
            totalRecords: 0
        };
        
        // Format currency
        function formatCurrency(amount) {
            if (!amount && amount !== 0) return 'Rs. 0.00';
            return 'Rs. ' + parseFloat(amount).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }
        
        // Format number
        function formatNumber(num) {
            if (!num && num !== 0) return '0';
            return parseFloat(num).toLocaleString('en-US');
        }
        
        // Initialize
        generateReport();
        
        // Generate Report
        $('#generateReportBtn').on('click', function() {
            generateReport();
        });
        
        // View Chart Button
        $('#viewChartBtn').on('click', function() {
            if (!summaryData) {
                Swal.fire({
                    title: 'No Data!',
                    text: 'Please generate a report first',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            $('#chartModal').modal('show');
            updateCharts();
        });
        
        // Income items per page change
        $('#incomeItemsPerPage').on('change', function() {
            incomePagination.itemsPerPage = parseInt($(this).val());
            incomePagination.currentPage = 1;
            loadIncomeTransactions(incomePagination.currentPage);
        });
        
        // Expense items per page change
        $('#expenseItemsPerPage').on('change', function() {
            expensePagination.itemsPerPage = parseInt($(this).val());
            expensePagination.currentPage = 1;
            loadExpenseTransactions(expensePagination.currentPage);
        });
        
        // Combined items per page change
        $('#combinedItemsPerPage').on('change', function() {
            combinedPagination.itemsPerPage = parseInt($(this).val());
            combinedPagination.currentPage = 1;
            loadCombinedTransactions(combinedPagination.currentPage);
        });
        
        // Export Chart
        $('#exportChartBtn').on('click', function() {
            if (incomeExpenseChart) {
                var link = document.createElement('a');
                link.download = 'Income_Expense_Chart_' + new Date().toISOString().slice(0,10) + '.png';
                link.href = incomeExpenseChart.toBase64Image();
                link.click();
            }
        });
        
        // Generate report function
        function generateReport() {
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();
            var report_type = $('#report_type').val();
            
            // Validation
            if(!start_date || !end_date) {
                Swal.fire({
                    title: 'Validation Error!',
                    text: 'Please select start date and end date',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            if(start_date > end_date) {
                Swal.fire({
                    title: 'Validation Error!',
                    text: 'Start date cannot be greater than end date',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            // Show loading spinner
            $('#loadingSpinner').removeClass('d-none');
            $('#reportSummary').addClass('d-none');
            $('#noDataMessage').addClass('d-none');
            $('#transactionDisplayArea').addClass('d-none');
            $('#combinedTransactionsArea').addClass('d-none');
            
            // Get summary data
            $.ajax({
                url: '<?php echo base_url(); ?>INexreport/GetIncomeExpenseSummary',
                type: 'POST',
                data: {
                    start_date: start_date,
                    end_date: end_date,
                    report_type: report_type
                },
                dataType: 'json',
                success: function(response) {
                    $('#loadingSpinner').addClass('d-none');
                    
                    if(response.status === 'success') {
                        summaryData = response.data;
                        displaySummary(summaryData);
                        
                        if(report_type === 'combined') {
                            loadCombinedTransactions(1);
                        } else if(report_type === 'detailed') {
                            loadIncomeTransactions(1);
                            loadExpenseTransactions(1);
                        } else {
                            $('#transactionDisplayArea').addClass('d-none');
                            $('#combinedTransactionsArea').addClass('d-none');
                        }
                        
                        $('#reportSummary').removeClass('d-none');
                    } else {
                        $('#noDataMessage').removeClass('d-none');
                        Swal.fire({
                            title: 'No Data!',
                            text: response.message || 'No data found for the selected period',
                            icon: 'info',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    $('#loadingSpinner').addClass('d-none');
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to generate report: ' + error,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        }
        
        // Display summary data
        function displaySummary(data) {
            var summary = data.summary;
            
            // Update income section
            $('#totalIncome').text(formatCurrency(summary.total_income));
            $('#incomeCount').text(summary.income_count + ' transactions');
            $('#incomeAmount').text(formatCurrency(summary.income_amount));
            $('#incomeTax').text(formatCurrency(summary.income_tax));
            $('#incomeTotal').text(formatCurrency(summary.total_income));
            
            // Update expense section
            $('#totalExpense').text(formatCurrency(summary.total_expense));
            $('#expenseCount').text(summary.expense_count + ' transactions');
            $('#expenseAmount').text(formatCurrency(summary.expense_amount));
            $('#expenseTax').text(formatCurrency(summary.expense_tax));
            $('#expenseTotal').text(formatCurrency(summary.total_expense));
            
            // Update final calculations
            $('#finalIncome').text(formatCurrency(summary.total_income));
            $('#finalExpense').text(formatCurrency(summary.total_expense));
            $('#netBalance').text(formatCurrency(summary.net_balance));
            
            // Update formula
            $('#calculationFormula').html(
                '<span class="text-success">Income (' + formatCurrency(summary.total_income) + ')</span> ' +
                '- ' +
                '<span class="text-danger">Expense (' + formatCurrency(summary.total_expense) + ')</span> ' +
                '= ' +
                '<span id="netResult">' + formatCurrency(summary.net_balance) + '</span>'
            );
            
            // Update profit/loss
            if(summary.net_balance >= 0) {
                $('#netBalance').removeClass('text-danger').addClass('text-success');
                $('#profitLossText').text('Net Profit');
                $('#profitLossBadge').html('<span class="badge badge-success">Profit: ' + formatCurrency(summary.profit_loss_amount) + '</span>');
            } else {
                $('#netBalance').removeClass('text-success').addClass('text-danger');
                $('#profitLossText').text('Net Loss');
                $('#profitLossBadge').html('<span class="badge badge-danger">Loss: ' + formatCurrency(summary.profit_loss_amount) + '</span>');
            }
            
            // Update chart modal data
            $('#chartIncomeTotal').text(formatCurrency(summary.total_income));
            $('#chartExpenseTotal').text(formatCurrency(summary.total_expense));
            $('#chartNetBalance').text(formatCurrency(summary.net_balance));
        }
        
        // Load income transactions with pagination
        function loadIncomeTransactions(page) {
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();
            
            $.ajax({
                url: '<?php echo base_url(); ?>INexreport/GetDetailedIncome',
                type: 'POST',
                data: { 
                    start_date: start_date, 
                    end_date: end_date,
                    page: page,
                    limit: incomePagination.itemsPerPage
                },
                dataType: 'json',
                beforeSend: function() {
                    $('#incomeTransactionsContainer').html('<div class="text-center py-3"><i class="fas fa-spinner fa-spin"></i> Loading...</div>');
                },
                success: function(response) {
                    if(response.status === 'success') {
                        incomePagination.totalRecords = response.pagination.total_records;
                        incomePagination.totalPages = response.pagination.total_pages;
                        incomePagination.currentPage = response.pagination.current_page;
                        
                        $('#incomeTransactionCount').text(incomePagination.totalRecords);
                        displayIncomeTransactions(response.data);
                        updateIncomePagination();
                        
                        if(incomePagination.totalRecords > 0) {
                            $('#transactionDisplayArea').removeClass('d-none');
                            $('.income-pagination-section').removeClass('d-none');
                        }
                    } else {
                        $('#incomeTransactionsContainer').html('<div class="text-center py-3 text-muted">' + (response.message || 'No income transactions found') + '</div>');
                        $('.income-pagination-section').addClass('d-none');
                    }
                },
                error: function() {
                    $('#incomeTransactionsContainer').html('<div class="text-center py-3 text-danger">Error loading income transactions</div>');
                }
            });
        }
        
        // Load expense transactions with pagination
        function loadExpenseTransactions(page) {
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();
            
            $.ajax({
                url: '<?php echo base_url(); ?>INexreport/GetDetailedExpense',
                type: 'POST',
                data: { 
                    start_date: start_date, 
                    end_date: end_date,
                    page: page,
                    limit: expensePagination.itemsPerPage
                },
                dataType: 'json',
                beforeSend: function() {
                    $('#expenseTransactionsContainer').html('<div class="text-center py-3"><i class="fas fa-spinner fa-spin"></i> Loading...</div>');
                },
                success: function(response) {
                    if(response.status === 'success') {
                        expensePagination.totalRecords = response.pagination.total_records;
                        expensePagination.totalPages = response.pagination.total_pages;
                        expensePagination.currentPage = response.pagination.current_page;
                        
                        $('#expenseTransactionCount').text(expensePagination.totalRecords);
                        displayExpenseTransactions(response.data);
                        updateExpensePagination();
                        
                        if(expensePagination.totalRecords > 0) {
                            $('#transactionDisplayArea').removeClass('d-none');
                            $('.expense-pagination-section').removeClass('d-none');
                        }
                    } else {
                        $('#expenseTransactionsContainer').html('<div class="text-center py-3 text-muted">' + (response.message || 'No expense transactions found') + '</div>');
                        $('.expense-pagination-section').addClass('d-none');
                    }
                },
                error: function() {
                    $('#expenseTransactionsContainer').html('<div class="text-center py-3 text-danger">Error loading expense transactions</div>');
                }
            });
        }
        
        // Load combined transactions with pagination
        function loadCombinedTransactions(page) {
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();
            
            $.ajax({
                url: '<?php echo base_url(); ?>INexreport/GetCombinedTransactions',
                type: 'POST',
                data: { 
                    start_date: start_date, 
                    end_date: end_date,
                    page: page,
                    limit: combinedPagination.itemsPerPage
                },
                dataType: 'json',
                beforeSend: function() {
                    $('#combinedTransactionsContainer').html('<div class="text-center py-3"><i class="fas fa-spinner fa-spin"></i> Loading...</div>');
                },
                success: function(response) {
                    if(response.status === 'success') {
                        combinedPagination.totalRecords = response.pagination.total_records;
                        combinedPagination.totalPages = response.pagination.total_pages;
                        combinedPagination.currentPage = response.pagination.current_page;
                        
                        $('#combinedTransactionCount').text(combinedPagination.totalRecords);
                        displayCombinedTransactions(response.data);
                        updateCombinedPagination();
                        
                        if(combinedPagination.totalRecords > 0) {
                            $('#combinedTransactionsArea').removeClass('d-none');
                            $('.combined-pagination-section').removeClass('d-none');
                        }
                    } else {
                        $('#combinedTransactionsContainer').html('<div class="text-center py-3 text-muted">' + (response.message || 'No transactions found') + '</div>');
                        $('.combined-pagination-section').addClass('d-none');
                    }
                },
                error: function() {
                    $('#combinedTransactionsContainer').html('<div class="text-center py-3 text-danger">Error loading transactions</div>');
                }
            });
        }
        
        // Display income transactions
        function displayIncomeTransactions(transactions) {
            var html = '';
            
            if(transactions.length === 0) {
                html = '<div class="text-center py-3 text-muted">No income transactions found</div>';
            } else {
                html += '<div class="table-responsive">';
                html += '<table class="table table-sm table-hover">';
                html += '<thead>';
                html += '<tr>';
                html += '<th>Date</th>';
                html += '<th>Category</th>';
                html += '<th>Supplier</th>';
                html += '<th class="text-right">Amount</th>';
                html += '<th class="text-right">Total</th>';
                html += '</tr>';
                html += '</thead>';
                html += '<tbody>';
                
                $.each(transactions, function(index, transaction) {
                    html += '<tr>';
                    html += '<td>' + transaction.transaction_date + '</td>';
                    html += '<td>';
                    html += transaction.main_category;
                    if(transaction.sub_category && transaction.sub_category !== '-') {
                        html += '<br><small class="text-muted">' + transaction.sub_category + '</small>';
                    }
                    html += '</td>';
                    html += '<td>' + (transaction.supplier || '-') + '</td>';
                    html += '<td class="text-right">' + formatCurrency(transaction.amount) + '<br>';
                    html += '<small class="text-muted">Tax: ' + formatCurrency(transaction.tax_amount) + '</small>';
                    html += '</td>';
                    html += '<td class="text-right font-weight-bold text-success">' + formatCurrency(transaction.total_amount) + '</td>';
                    html += '</tr>';
                });
                
                html += '</tbody>';
                html += '</table>';
                html += '</div>';
            }
            
            $('#incomeTransactionsContainer').html(html);
        }
        
        // Display expense transactions
        function displayExpenseTransactions(transactions) {
            var html = '';
            
            if(transactions.length === 0) {
                html = '<div class="text-center py-3 text-muted">No expense transactions found</div>';
            } else {
                html += '<div class="table-responsive">';
                html += '<table class="table table-sm table-hover">';
                html += '<thead>';
                html += '<tr>';
                html += '<th>Date</th>';
                html += '<th>Category</th>';
                html += '<th>Supplier</th>';
                html += '<th>Payment</th>';
                html += '<th class="text-right">Amount</th>';
                html += '<th class="text-right">Total</th>';
                html += '</tr>';
                html += '</thead>';
                html += '<tbody>';
                
                $.each(transactions, function(index, transaction) {
                    html += '<tr>';
                    html += '<td>' + transaction.transaction_date + '</td>';
                    html += '<td>';
                    html += transaction.main_category;
                    if(transaction.sub_category && transaction.sub_category !== '-') {
                        html += '<br><small class="text-muted">' + transaction.sub_category + '</small>';
                    }
                    html += '</td>';
                    html += '<td>' + (transaction.supplier || '-') + '</td>';
                    html += '<td>' + (transaction.payment_method || '-') + '</td>';
                    html += '<td class="text-right">' + formatCurrency(transaction.amount) + '<br>';
                    html += '<small class="text-muted">Tax: ' + formatCurrency(transaction.tax_amount) + '</small>';
                    html += '</td>';
                    html += '<td class="text-right font-weight-bold text-danger">' + formatCurrency(transaction.total_amount) + '</td>';
                    html += '</tr>';
                });
                
                html += '</tbody>';
                html += '</table>';
                html += '</div>';
            }
            
            $('#expenseTransactionsContainer').html(html);
        }
        
        // Display combined transactions
        function displayCombinedTransactions(transactions) {
            var html = '';
            
            if(transactions.length === 0) {
                html = '<div class="text-center py-3 text-muted">No transactions found</div>';
            } else {
                html += '<div class="table-responsive">';
                html += '<table class="table table-sm table-hover">';
                html += '<thead>';
                html += '<tr>';
                html += '<th>Type</th>';
                html += '<th>Date</th>';
                html += '<th>Category</th>';
                html += '<th>Supplier</th>';
                html += '<th>Payment Method</th>';
                html += '<th class="text-right">Amount</th>';
                html += '<th class="text-right">Total</th>';
                html += '</tr>';
                html += '</thead>';
                html += '<tbody>';
                
                $.each(transactions, function(index, transaction) {
                    var typeBadge = transaction.type === 'Income' ? 
                        '<span class="badge badge-success">Income</span>' : 
                        '<span class="badge badge-danger">Expense</span>';
                    
                    var amountClass = transaction.type === 'Income' ? 'text-success' : 'text-danger';
                    
                    html += '<tr>';
                    html += '<td>' + typeBadge + '</td>';
                    html += '<td>' + transaction.transaction_date + '</td>';
                    html += '<td>';
                    html += transaction.main_category;
                    if(transaction.sub_category && transaction.sub_category !== '-') {
                        html += '<br><small class="text-muted">' + transaction.sub_category + '</small>';
                    }
                    html += '</td>';
                    html += '<td>' + (transaction.supplier || '-') + '</td>';
                    html += '<td>' + (transaction.payment_method || '-') + '</td>';
                    html += '<td class="text-right">' + formatCurrency(transaction.amount) + '<br>';
                    html += '<small class="text-muted">Tax: ' + formatCurrency(transaction.tax_amount) + '</small>';
                    html += '</td>';
                    html += '<td class="text-right font-weight-bold ' + amountClass + '">' + formatCurrency(transaction.total_amount) + '</td>';
                    html += '</tr>';
                });
                
                html += '</tbody>';
                html += '</table>';
                html += '</div>';
            }
            
            $('#combinedTransactionsContainer').html(html);
        }
        
        // Update income pagination
        function updateIncomePagination() {
            if(incomePagination.totalPages > 1) {
                // Update page numbers
                var pageNumbersHtml = '';
                var startPage = Math.max(1, incomePagination.currentPage - 2);
                var endPage = Math.min(incomePagination.totalPages, startPage + 4);
                
                if(endPage - startPage < 4) {
                    startPage = Math.max(1, endPage - 4);
                }
                
                for(var i = startPage; i <= endPage; i++) {
                    if(i === incomePagination.currentPage) {
                        pageNumbersHtml += '<button type="button" class="btn btn-success btn-sm" data-page="' + i + '">' + i + '</button>';
                    } else {
                        pageNumbersHtml += '<button type="button" class="btn btn-outline-success btn-sm" data-page="' + i + '">' + i + '</button>';
                    }
                }
                
                $('#incomePageNumbers').html(pageNumbersHtml);
                
                // Add click events to page number buttons
                $('#incomePageNumbers button').on('click', function() {
                    var page = parseInt($(this).data('page'));
                    loadIncomeTransactions(page);
                });
                
                // Update button states
                $('#incomeFirstPageBtn').prop('disabled', incomePagination.currentPage === 1);
                $('#incomePrevPageBtn').prop('disabled', incomePagination.currentPage === 1);
                $('#incomeNextPageBtn').prop('disabled', incomePagination.currentPage === incomePagination.totalPages);
                $('#incomeLastPageBtn').prop('disabled', incomePagination.currentPage === incomePagination.totalPages);
                
                // Add click events to navigation buttons
                $('#incomeFirstPageBtn').off('click').on('click', function() {
                    if(!$(this).prop('disabled')) loadIncomeTransactions(1);
                });
                
                $('#incomePrevPageBtn').off('click').on('click', function() {
                    if(!$(this).prop('disabled')) loadIncomeTransactions(incomePagination.currentPage - 1);
                });
                
                $('#incomeNextPageBtn').off('click').on('click', function() {
                    if(!$(this).prop('disabled')) loadIncomeTransactions(incomePagination.currentPage + 1);
                });
                
                $('#incomeLastPageBtn').off('click').on('click', function() {
                    if(!$(this).prop('disabled')) loadIncomeTransactions(incomePagination.totalPages);
                });
                
                updateIncomePaginationDisplay();
            } else {
                $('.income-pagination-section').addClass('d-none');
            }
        }
        
        // Update income pagination display
        function updateIncomePaginationDisplay() {
            $('#incomeCurrentPage').text(incomePagination.currentPage);
            $('#incomeTotalPages').text(incomePagination.totalPages);
            $('#incomeTotalRecords').text(incomePagination.totalRecords);
            
            var startRecord = ((incomePagination.currentPage - 1) * incomePagination.itemsPerPage) + 1;
            var endRecord = Math.min(incomePagination.currentPage * incomePagination.itemsPerPage, incomePagination.totalRecords);
            var showingCount = endRecord - startRecord + 1;
            
            $('#incomeShowingCount').text(showingCount);
        }
        
        // Update expense pagination
        function updateExpensePagination() {
            if(expensePagination.totalPages > 1) {
                // Update page numbers
                var pageNumbersHtml = '';
                var startPage = Math.max(1, expensePagination.currentPage - 2);
                var endPage = Math.min(expensePagination.totalPages, startPage + 4);
                
                if(endPage - startPage < 4) {
                    startPage = Math.max(1, endPage - 4);
                }
                
                for(var i = startPage; i <= endPage; i++) {
                    if(i === expensePagination.currentPage) {
                        pageNumbersHtml += '<button type="button" class="btn btn-danger btn-sm" data-page="' + i + '">' + i + '</button>';
                    } else {
                        pageNumbersHtml += '<button type="button" class="btn btn-outline-danger btn-sm" data-page="' + i + '">' + i + '</button>';
                    }
                }
                
                $('#expensePageNumbers').html(pageNumbersHtml);
                
                // Add click events to page number buttons
                $('#expensePageNumbers button').on('click', function() {
                    var page = parseInt($(this).data('page'));
                    loadExpenseTransactions(page);
                });
                
                // Update button states
                $('#expenseFirstPageBtn').prop('disabled', expensePagination.currentPage === 1);
                $('#expensePrevPageBtn').prop('disabled', expensePagination.currentPage === 1);
                $('#expenseNextPageBtn').prop('disabled', expensePagination.currentPage === expensePagination.totalPages);
                $('#expenseLastPageBtn').prop('disabled', expensePagination.currentPage === expensePagination.totalPages);
                
                // Add click events to navigation buttons
                $('#expenseFirstPageBtn').off('click').on('click', function() {
                    if(!$(this).prop('disabled')) loadExpenseTransactions(1);
                });
                
                $('#expensePrevPageBtn').off('click').on('click', function() {
                    if(!$(this).prop('disabled')) loadExpenseTransactions(expensePagination.currentPage - 1);
                });
                
                $('#expenseNextPageBtn').off('click').on('click', function() {
                    if(!$(this).prop('disabled')) loadExpenseTransactions(expensePagination.currentPage + 1);
                });
                
                $('#expenseLastPageBtn').off('click').on('click', function() {
                    if(!$(this).prop('disabled')) loadExpenseTransactions(expensePagination.totalPages);
                });
                
                updateExpensePaginationDisplay();
            } else {
                $('.expense-pagination-section').addClass('d-none');
            }
        }
        
        // Update expense pagination display
        function updateExpensePaginationDisplay() {
            $('#expenseCurrentPage').text(expensePagination.currentPage);
            $('#expenseTotalPages').text(expensePagination.totalPages);
            $('#expenseTotalRecords').text(expensePagination.totalRecords);
            
            var startRecord = ((expensePagination.currentPage - 1) * expensePagination.itemsPerPage) + 1;
            var endRecord = Math.min(expensePagination.currentPage * expensePagination.itemsPerPage, expensePagination.totalRecords);
            var showingCount = endRecord - startRecord + 1;
            
            $('#expenseShowingCount').text(showingCount);
        }
        
        // Update combined pagination
        function updateCombinedPagination() {
            if(combinedPagination.totalPages > 1) {
                // Update page numbers
                var pageNumbersHtml = '';
                var startPage = Math.max(1, combinedPagination.currentPage - 2);
                var endPage = Math.min(combinedPagination.totalPages, startPage + 4);
                
                if(endPage - startPage < 4) {
                    startPage = Math.max(1, endPage - 4);
                }
                
                for(var i = startPage; i <= endPage; i++) {
                    if(i === combinedPagination.currentPage) {
                        pageNumbersHtml += '<button type="button" class="btn btn-info btn-sm" data-page="' + i + '">' + i + '</button>';
                    } else {
                        pageNumbersHtml += '<button type="button" class="btn btn-outline-info btn-sm" data-page="' + i + '">' + i + '</button>';
                    }
                }
                
                $('#combinedPageNumbers').html(pageNumbersHtml);
                
                // Add click events to page number buttons
                $('#combinedPageNumbers button').on('click', function() {
                    var page = parseInt($(this).data('page'));
                    loadCombinedTransactions(page);
                });
                
                // Update button states
                $('#combinedFirstPageBtn').prop('disabled', combinedPagination.currentPage === 1);
                $('#combinedPrevPageBtn').prop('disabled', combinedPagination.currentPage === 1);
                $('#combinedNextPageBtn').prop('disabled', combinedPagination.currentPage === combinedPagination.totalPages);
                $('#combinedLastPageBtn').prop('disabled', combinedPagination.currentPage === combinedPagination.totalPages);
                
                // Add click events to navigation buttons
                $('#combinedFirstPageBtn').off('click').on('click', function() {
                    if(!$(this).prop('disabled')) loadCombinedTransactions(1);
                });
                
                $('#combinedPrevPageBtn').off('click').on('click', function() {
                    if(!$(this).prop('disabled')) loadCombinedTransactions(combinedPagination.currentPage - 1);
                });
                
                $('#combinedNextPageBtn').off('click').on('click', function() {
                    if(!$(this).prop('disabled')) loadCombinedTransactions(combinedPagination.currentPage + 1);
                });
                
                $('#combinedLastPageBtn').off('click').on('click', function() {
                    if(!$(this).prop('disabled')) loadCombinedTransactions(combinedPagination.totalPages);
                });
                
                updateCombinedPaginationDisplay();
            } else {
                $('.combined-pagination-section').addClass('d-none');
            }
        }
        
        // Update combined pagination display
        function updateCombinedPaginationDisplay() {
            $('#combinedCurrentPage').text(combinedPagination.currentPage);
            $('#combinedTotalPages').text(combinedPagination.totalPages);
            $('#combinedTotalRecords').text(combinedPagination.totalRecords);
            
            var startRecord = ((combinedPagination.currentPage - 1) * combinedPagination.itemsPerPage) + 1;
            var endRecord = Math.min(combinedPagination.currentPage * combinedPagination.itemsPerPage, combinedPagination.totalRecords);
            var showingCount = endRecord - startRecord + 1;
            
            $('#combinedShowingCount').text(showingCount);
        }
        
        // Update charts
        function updateCharts() {
            if(!summaryData) return;
            
            var daily_totals = summaryData.daily_totals;
            var top_income_cats = summaryData.top_income_categories;
            
            // Update Income vs Expense Chart
            var ctx1 = document.getElementById('incomeExpenseChart').getContext('2d');
            
            if(incomeExpenseChart !== null) {
                incomeExpenseChart.destroy();
            }
            
            var dates = daily_totals.map(function(item) {
                return item.date;
            });
            
            var incomeData = daily_totals.map(function(item) {
                return item.income;
            });
            
            var expenseData = daily_totals.map(function(item) {
                return item.expense;
            });
            
            incomeExpenseChart = new Chart(ctx1, {
                type: 'line',
                data: {
                    labels: dates,
                    datasets: [
                        {
                            label: 'Income',
                            data: incomeData,
                            borderColor: '#28a745',
                            backgroundColor: 'rgba(40, 167, 69, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4
                        },
                        {
                            label: 'Expense',
                            data: expenseData,
                            borderColor: '#dc3545',
                            backgroundColor: 'rgba(220, 53, 69, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': Rs. ' + context.parsed.y.toLocaleString('en-US', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    });
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            display: true,
                            title: {
                                display: true,
                                text: 'Date'
                            }
                        },
                        y: {
                            display: true,
                            title: {
                                display: true,
                                text: 'Amount (Rs.)'
                            },
                            ticks: {
                                callback: function(value) {
                                    return 'Rs. ' + value.toLocaleString('en-US');
                                }
                            }
                        }
                    }
                }
            });
            
            // Update Income Category Chart
            var ctx2 = document.getElementById('incomeCategoryChart').getContext('2d');
            
            if(incomeCategoryChart !== null) {
                incomeCategoryChart.destroy();
            }
            
            var labels = top_income_cats.map(function(item) {
                return item.category;
            });
            
            var data = top_income_cats.map(function(item) {
                return item.total;
            });
            
            var backgroundColors = [
                '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF',
                '#FF9F40', '#C9CBCF', '#7BC043', '#F37736', '#FF6F69'
            ];
            
            incomeCategoryChart = new Chart(ctx2, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: data,
                        backgroundColor: backgroundColors,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    var label = context.label || '';
                                    var value = context.raw || 0;
                                    var total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    var percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                                    return label + ': Rs. ' + value.toLocaleString('en-US') + ' (' + percentage + '%)';
                                }
                            }
                        }
                    }
                }
            });
        }
    });
</script>

<style>
.icon-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}

.card.bg-success .icon-circle,
.card.bg-danger .icon-circle,
.card.bg-info .icon-circle,
.card.bg-warning .icon-circle {
    background: rgba(255, 255, 255, 0.3);
}

.table-sm th, .table-sm td {
    padding: 0.5rem;
}

#combinedTransactionsContainer table,
#incomeTransactionsContainer table,
#expenseTransactionsContainer table {
    font-size: 0.875rem;
}

.income-pagination-section .btn-group .btn,
.expense-pagination-section .btn-group .btn,
.combined-pagination-section .btn-group .btn {
    border-radius: 0;
    min-width: 40px;
}

#chartModal .modal-xl {
    max-width: 1200px;
}

.badge-success {
    background-color: #28a745;
}

.badge-danger {
    background-color: #dc3545;
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 0, 0, 0.03);
}

.pagination-section {
    background-color: #f8f9fa;
    padding: 10px;
    border-radius: 5px;
    margin-top: 10px;
}
</style>

<?php include "include/footer.php"; ?>
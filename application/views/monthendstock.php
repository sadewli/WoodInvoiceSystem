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
                            <div class="page-header-icon"><i class="fas fa-chart-bar"></i></div>
                            <span>📊 Month End Stock Report</span>
                        </h1>
                    </div>
                </div>
            </div>
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-body p-2">
                        <!-- Month Selection Form -->
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold">Month</label>
                                    <select class="form-control form-control-sm" id="report_month" name="report_month" required>
                                        <option value="">Select Month</option>
                                        <option value="January">January</option>
                                        <option value="February">February</option>
                                        <option value="March">March</option>
                                        <option value="April">April</option>
                                        <option value="May">May</option>
                                        <option value="June">June</option>
                                        <option value="July">July</option>
                                        <option value="August">August</option>
                                        <option value="September">September</option>
                                        <option value="October">October</option>
                                        <option value="November">November</option>
                                        <option value="December">December</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold">Year</label>
                                    <select class="form-control form-control-sm" id="report_year" name="report_year" required>
                                        <option value="">Select Year</option>
                                        <?php for($i = date('Y') - 1; $i <= date('Y') + 1; $i++): ?>
                                            <option value="<?php echo $i; ?>" <?php echo $i == date('Y') ? 'selected' : ''; ?>><?php echo $i; ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold">Waste Percentage (%)</label>
                                    <input type="number" class="form-control form-control-sm" id="waste_percentage" name="waste_percentage" min="0" max="100" step="0.01" value="15.00" required>
                                    <small class="form-text text-muted">Enter waste percentage for production</small>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="row mb-3">
                            <div class="col-12 text-center">
                                <button type="button" id="btnGenerate" class="btn btn-primary btn-sm px-4" <?php if($addcheck==0){echo 'disabled';} ?>>
                                    <i class="fas fa-calculator"></i>&nbsp;Generate Report
                                </button>
                                <button type="button" id="btnSave" class="btn btn-success btn-sm px-4 d-none" <?php if($addcheck==0){echo 'disabled';} ?>>
                                    <i class="fas fa-save"></i>&nbsp;Save Report
                                </button>
                                <button type="button" id="btnDelete" class="btn btn-danger btn-sm px-4 d-none" <?php if($deletecheck==0){echo 'disabled';} ?>>
                                    <i class="fas fa-trash"></i>&nbsp;Delete Report
                                </button>
                                <button type="button" id="btnRefresh" class="btn btn-secondary btn-sm px-4">
                                    <i class="fas fa-redo"></i>&nbsp;Refresh
                                </button>
                                <input type="hidden" id="report_id" value="">
                            </div>
                        </div>
                        
                        <hr class="my-3">
                        
                        <!-- Report Display Section -->
                        <div id="reportSection" class="d-none">
                            <!-- Report Header -->
                            <div class="card mb-3 border-primary">
                                <div class="card-header bg-primary text-white py-2">
                                    <h6 class="mb-0 text-center">
                                        <i class="fas fa-file-invoice"></i> IN & OUT STOCK REPORT - 
                                        <span id="reportTitle"></span>
                                    </h6>
                                </div>
                            </div>
                            
                            <!-- Comparison Cards -->
                            <div class="row mb-4">
                                <!-- IN STOCK Card -->
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <div class="card border-success h-100">
                                        <div class="card-header bg-success text-white py-2">
                                            <h6 class="mb-0"><i class="fas fa-arrow-down"></i> IN STOCK (Raw Material)</h6>
                                        </div>
                                        <div class="card-body p-3">
                                            <div class="row mb-2">
                                                <div class="col-6">
                                                    <small class="text-muted">Opening Balance</small>
                                                    <h5 class="mb-0" id="openingBalance">0.000 CFT</h5>
                                                </div>
                                                <div class="col-6 text-right">
                                                    <small class="text-muted">Current Balance</small>
                                                    <h5 class="mb-0 text-success" id="currentBalance">0.000 CFT</h5>
                                                </div>
                                            </div>
                                            
                                            <div class="table-responsive">
                                                <table class="table table-sm table-bordered mb-0" id="inStockTable">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Date</th>
                                                            <th>Description</th>
                                                            <th class="text-center">Qty</th>
                                                            <th class="text-right">CFT</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="inStockBody">
                                                        <!-- In stock data will be loaded here -->
                                                    </tbody>
                                                    <tfoot class="bg-light">
                                                        <tr>
                                                            <th colspan="3" class="text-right">Total IN (<span id="monthName"></span>)</th>
                                                            <th class="text-right" id="totalInCft">0.000</th>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- OUT STOCK Card -->
                                <div class="col-md-6">
                                    <div class="card border-warning h-100">
                                        <div class="card-header bg-warning text-white py-2">
                                            <h6 class="mb-0"><i class="fas fa-arrow-up"></i> OUT STOCK (Pallet Production)</h6>
                                        </div>
                                        <div class="card-body p-3">
                                            <div class="row mb-2">
                                                <div class="col-6">
                                                    <small class="text-muted">Waste Percentage</small>
                                                    <h5 class="mb-0" id="wastePercent">15.00%</h5>
                                                </div>
                                                <div class="col-6 text-right">
                                                    <small class="text-muted">OUT + Waste</small>
                                                    <h5 class="mb-0 text-warning" id="outWithWaste">0.000 CFT</h5>
                                                </div>
                                            </div>
                                            
                                            <div class="table-responsive">
                                                <table class="table table-sm table-bordered mb-0" id="outStockTable">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Date</th>
                                                            <th>Pallet Type</th>
                                                            <th class="text-center">Qty</th>
                                                            <th class="text-right">CFT</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="outStockBody">
                                                        <!-- Out stock data will be loaded here -->
                                                    </tbody>
                                                    <tfoot class="bg-light">
                                                        <tr>
                                                            <th colspan="3" class="text-right">Total OUT (<span id="monthName2"></span>)</th>
                                                            <th class="text-right" id="totalOutCft">0.000</th>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Summary Section -->
                            <div class="card border-info">
                                <div class="card-header bg-info text-white py-2">
                                    <h6 class="mb-0"><i class="fas fa-chart-pie"></i> FINAL SUMMARY</h6>
                                </div>
                                <div class="card-body p-3">
                                    <div class="row">
                                        <!-- IN Stock Summary -->
                                        <div class="col-md-6">
                                            <div class="card border-0 bg-light mb-3">
                                                <div class="card-body p-3">
                                                    <h6 class="text-success mb-3"><i class="fas fa-boxes"></i> IN STOCK SUMMARY</h6>
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <span class="text-muted">Opening IN Stock</span>
                                                        <span class="font-weight-bold" id="summaryOpening">0.000 CFT</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <span class="text-muted">Total IN (<span id="summaryMonth"></span>)</span>
                                                        <span class="font-weight-bold" id="summaryTotalIn">0.000 CFT</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between align-items-center mb-2 border-top pt-2">
                                                        <span class="text-success font-weight-bold">Final Total IN</span>
                                                        <span class="font-weight-bold text-success" id="summaryFinalIn">0.000 CFT</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- OUT Stock Summary -->
                                        <div class="col-md-6">
                                            <div class="card border-0 bg-light mb-3">
                                                <div class="card-body p-3">
                                                    <h6 class="text-warning mb-3"><i class="fas fa-pallet"></i> OUT STOCK SUMMARY</h6>
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <span class="text-muted">Total OUT (<span id="summaryMonth2"></span>)</span>
                                                        <span class="font-weight-bold" id="summaryTotalOut">0.000 CFT</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <span class="text-muted">Waste (Auto)</span>
                                                        <span class="font-weight-bold text-danger" id="summaryWaste">0.000 CFT</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between align-items-center mb-2 border-top pt-2">
                                                        <span class="text-warning font-weight-bold">Final Total OUT (+ Waste)</span>
                                                        <span class="font-weight-bold text-warning" id="summaryFinalOut">0.000 CFT</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Net Balance -->
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="card border-primary">
                                                <div class="card-body text-center p-3">
                                                    <h5 class="mb-2">NET BALANCE</h5>
                                                    <h2 class="mb-0" id="netBalance">0.000 CFT</h2>
                                                    <small class="text-muted">(Final Total IN - Final Total OUT)</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Report History -->
                            <div class="mt-4">
                                <h6 class="font-weight-bold mb-3">
                                    <i class="fas fa-history"></i> Report History
                                </h6>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm table-hover w-100" id="reportTable">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Month-Year</th>
                                                <th class="text-right">Opening Stock</th>
                                                <th class="text-right">Total IN</th>
                                                <th class="text-right">Final IN</th>
                                                <th class="text-right">Total OUT</th>
                                                <th class="text-right">Waste %</th>
                                                <th class="text-right">Waste</th>
                                                <th class="text-right">OUT + Waste</th>
                                                <th class="text-right">Net Balance</th>
                                                <th>Created Date</th>
                                                <th class="text-center">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="reportTableBody">
                                            <!-- Data will be loaded via AJAX -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Loading Spinner -->
                        <div id="loadingSpinner" class="text-center d-none">
                            <div class="spinner-border text-primary" role="status">
                                <span class="sr-only">Loading...</span>
                            </div>
                            <p class="text-muted mt-2">Generating report...</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <?php include "include/footerbar.php"; ?>
    </div>
</div>
<?php include "include/footerscripts.php"; ?>

<!-- SweetAlert2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- DataTables -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">

<script>
$(document).ready(function() {
    var addcheck = <?php echo isset($addcheck) ? $addcheck : 0; ?>;
    var editcheck = <?php echo isset($editcheck) ? $editcheck : 0; ?>;
    var deletecheck = <?php echo isset($deletecheck) ? $deletecheck : 0; ?>;
    
    // Set current month as default
    var currentMonth = new Date().toLocaleString('default', { month: 'long' });
    var currentYear = new Date().getFullYear();
    $('#report_month').val(currentMonth);
    $('#report_year').val(currentYear);
    
    // Generate Report
    $('#btnGenerate').on('click', function() {
        var month = $('#report_month').val();
        var year = $('#report_year').val();
        var wastePercentage = $('#waste_percentage').val();
        
        if(!month || !year || !wastePercentage) {
            Swal.fire({
                title: 'Missing Information!',
                text: 'Please select month, year and enter waste percentage',
                icon: 'warning',
                confirmButtonText: 'OK',
                confirmButtonColor: '#f59e0b',
                background: '#fff',
                iconColor: '#f59e0b'
            });
            return;
        }
        
        // Show loading
        $('#loadingSpinner').removeClass('d-none');
        $('#reportSection').addClass('d-none');
        
        // First check if report exists
        $.ajax({
            type: "POST",
            url: '<?php echo base_url() ?>MonthEndStock/GetMonthEndReport',
            data: { month: month, year: year },
            dataType: 'json',
            success: function(response) {
                if(response.status == 'success' && response.data.length > 0) {
                    // Report exists, load it
                    var report = response.data[0];
                    $('#report_id').val(report.id);
                    displayReport(report, month, year);
                    $('#btnSave').text('Update Report').removeClass('d-none');
                    $('#btnDelete').removeClass('d-none');
                    $('#reportSection').removeClass('d-none');
                    $('#loadingSpinner').addClass('d-none');
                    
                    Swal.fire({
                        title: 'Report Found!',
                        text: 'Existing report loaded. You can update it.',
                        icon: 'info',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#3b82f6',
                        background: '#fff',
                        iconColor: '#3b82f6'
                    });
                } else {
                    // Generate new report with details
                    generateNewReport(month, year, wastePercentage);
                }
            },
            error: function() {
                $('#loadingSpinner').addClass('d-none');
                Swal.fire({
                    title: 'Error!',
                    text: 'Failed to check existing reports',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#d33',
                    background: '#fff',
                    iconColor: '#ef4444'
                });
            }
        });
    });
    
    function generateNewReport(month, year, wastePercentage) {
        // Get IN stock details
        $.ajax({
            type: "POST",
            url: '<?php echo base_url() ?>MonthEndStock/GetInStockDetails',
            data: { month: month, year: year },
            dataType: 'json',
            success: function(inStockData) {
                // Get OUT stock details
                $.ajax({
                    type: "POST",
                    url: '<?php echo base_url() ?>MonthEndStock/GetOutStockDetails',
                    data: { month: month, year: year },
                    dataType: 'json',
                    success: function(outStockData) {
                        // Calculate totals
                        var totalInCft = calculateTotal(inStockData.data, 'cft');
                        var totalOutCft = calculateTotal(outStockData.data, 'cft');
                        
                        // Get opening balance (default)
                        var openingBalance = 1250.500;
                        
                        // Calculate other values
                        var finalInStock = openingBalance + totalInCft;
                        var wasteCft = (totalOutCft * wastePercentage) / 100;
                        var outWithWaste = totalOutCft + wasteCft;
                        var netBalance = finalInStock - outWithWaste;
                        
                        var reportData = {
                            report_month: month,
                            report_year: year,
                            opening_in_stock_cft: openingBalance,
                            total_in_cft: totalInCft,
                            final_in_stock_cft: finalInStock,
                            total_out_cft: totalOutCft,
                            waste_percentage: wastePercentage,
                            waste_cft: wasteCft,
                            out_with_waste_cft: outWithWaste,
                            net_balance_cft: netBalance,
                            in_stock_details: inStockData.data,
                            out_stock_details: outStockData.data
                        };
                        
                        // Display the report
                        displayReport(reportData, month, year);
                        $('#report_id').val('');
                        $('#btnSave').text('Save Report').removeClass('d-none');
                        $('#btnDelete').addClass('d-none');
                        $('#reportSection').removeClass('d-none');
                        $('#loadingSpinner').addClass('d-none');
                    },
                    error: function() {
                        $('#loadingSpinner').addClass('d-none');
                        Swal.fire({
                            title: 'Error!',
                            text: 'Failed to load OUT stock details',
                            icon: 'error',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#d33',
                            background: '#fff',
                            iconColor: '#ef4444'
                        });
                    }
                });
            },
            error: function() {
                $('#loadingSpinner').addClass('d-none');
                Swal.fire({
                    title: 'Error!',
                    text: 'Failed to load IN stock details',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#d33',
                    background: '#fff',
                    iconColor: '#ef4444'
                });
            }
        });
    }
    
    function displayReport(data, month, year) {
        // Set report title
        $('#reportTitle').text(month + ' ' + year);
        $('#monthName').text(month);
        $('#monthName2').text(month);
        $('#summaryMonth').text(month);
        $('#summaryMonth2').text(month);
        
        // Update summary values
        $('#openingBalance').text(data.opening_in_stock_cft + ' CFT');
        $('#currentBalance').text(data.total_in_cft + ' CFT');
        $('#wastePercent').text(data.waste_percentage + '%');
        $('#outWithWaste').text(data.out_with_waste_cft + ' CFT');
        
        $('#summaryOpening').text(data.opening_in_stock_cft + ' CFT');
        $('#summaryTotalIn').text(data.total_in_cft + ' CFT');
        $('#summaryFinalIn').text(data.final_in_stock_cft + ' CFT');
        $('#summaryTotalOut').text(data.total_out_cft + ' CFT');
        $('#summaryWaste').text(data.waste_cft + ' CFT');
        $('#summaryFinalOut').text(data.out_with_waste_cft + ' CFT');
        
        // Net balance with color coding
        var netBalance = parseFloat(data.net_balance_cft);
        var netBalanceElement = $('#netBalance');
        netBalanceElement.text(netBalance.toFixed(3) + ' CFT');
        if(netBalance > 0) {
            netBalanceElement.removeClass('text-danger').addClass('text-success');
        } else if(netBalance < 0) {
            netBalanceElement.removeClass('text-success').addClass('text-danger');
        } else {
            netBalanceElement.removeClass('text-success text-danger').addClass('text-muted');
        }
        
        // Update totals
        $('#totalInCft').text(data.total_in_cft);
        $('#totalOutCft').text(data.total_out_cft);
        
        // Populate IN stock table
        var inStockBody = $('#inStockBody');
        inStockBody.empty();
        if(data.in_stock_details && data.in_stock_details.length > 0) {
            data.in_stock_details.forEach(function(item) {
                var row = '<tr>' +
                    '<td>' + item.date + '</td>' +
                    '<td>' + item.description + '</td>' +
                    '<td class="text-center">' + item.qty + '</td>' +
                    '<td class="text-right">' + item.cft + '</td>' +
                    '</tr>';
                inStockBody.append(row);
            });
        } else {
            inStockBody.append('<tr><td colspan="4" class="text-center text-muted">No IN stock data available</td></tr>');
        }
        
        // Populate OUT stock table
        var outStockBody = $('#outStockBody');
        outStockBody.empty();
        if(data.out_stock_details && data.out_stock_details.length > 0) {
            data.out_stock_details.forEach(function(item) {
                var row = '<tr>' +
                    '<td>' + item.date + '</td>' +
                    '<td>' + item.pallet_type + '</td>' +
                    '<td class="text-center">' + item.qty + '</td>' +
                    '<td class="text-right">' + item.cft + '</td>' +
                    '</tr>';
                outStockBody.append(row);
            });
        } else {
            outStockBody.append('<tr><td colspan="4" class="text-center text-muted">No OUT stock data available</td></tr>');
        }
        
        // Load report history
        loadReportHistory();
    }
    
    // Save/Update Report
    $('#btnSave').on('click', function() {
        var month = $('#report_month').val();
        var year = $('#report_year').val();
        var wastePercentage = $('#waste_percentage').val();
        
        if(!month || !year || !wastePercentage) {
            Swal.fire({
                title: 'Missing Information!',
                text: 'Please select month, year and enter waste percentage',
                icon: 'warning',
                confirmButtonText: 'OK',
                confirmButtonColor: '#f59e0b',
                background: '#fff',
                iconColor: '#f59e0b'
            });
            return;
        }
        
        var action = $('#report_id').val() ? 'update' : 'save';
        
        Swal.fire({
            title: action === 'update' ? 'Update Report?' : 'Save Report?',
            text: action === 'update' ? 'Are you sure you want to update this report?' : 'Are you sure you want to save this report?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: action === 'update' ? 'Yes, update it!' : 'Yes, save it!',
            cancelButtonText: 'Cancel',
            background: '#fff',
            iconColor: '#3b82f6'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "POST",
                    url: '<?php echo base_url() ?>MonthEndStock/SaveMonthEndReport',
                    data: {
                        report_month: month,
                        report_year: year,
                        waste_percentage: wastePercentage
                    },
                    dataType: 'json',
                    success: function(response) {
                        if(response.status == 'success') {
                            Swal.fire({
                                title: response.title,
                                text: response.message,
                                icon: response.type,
                                confirmButtonText: 'OK',
                                background: '#fff',
                                iconColor: response.type === 'success' ? '#10b981' : '#ef4444'
                            }).then(() => {
                                // Refresh the current report
                                $('#btnGenerate').click();
                            });
                        } else {
                            Swal.fire({
                                title: response.title,
                                text: response.message,
                                icon: response.type,
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#d33',
                                background: '#fff',
                                iconColor: '#ef4444'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Failed to save report',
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
    
    // Delete Report
    $('#btnDelete').on('click', function() {
        var reportId = $('#report_id').val();
        
        if(!reportId) {
            return;
        }
        
        Swal.fire({
            title: 'Delete Report?',
            text: 'Are you sure you want to delete this report? This action cannot be undone!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            background: '#fff',
            iconColor: '#f59e0b'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "POST",
                    url: '<?php echo base_url() ?>MonthEndStock/DeleteMonthEndReport',
                    data: { id: reportId },
                    dataType: 'json',
                    success: function(response) {
                        if(response.status == 'success') {
                            Swal.fire({
                                title: response.title,
                                text: response.message,
                                icon: response.type,
                                confirmButtonText: 'OK',
                                background: '#fff',
                                iconColor: response.type === 'success' ? '#10b981' : '#ef4444'
                            }).then(() => {
                                resetForm();
                                loadReportHistory();
                            });
                        } else {
                            Swal.fire({
                                title: response.title,
                                text: response.message,
                                icon: response.type,
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#d33',
                                background: '#fff',
                                iconColor: '#ef4444'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Failed to delete report',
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
    
    // Refresh Button
    $('#btnRefresh').on('click', function() {
        loadReportHistory();
        Swal.fire({
            title: 'Refreshed!',
            text: 'Report list refreshed',
            icon: 'success',
            confirmButtonText: 'OK',
            background: '#fff',
            iconColor: '#10b981'
        });
    });
    
    // Load report from history table
    $(document).on('click', '.btnLoadReport', function() {
        var month = $(this).data('month');
        var year = $(this).data('year');
        
        $('#report_month').val(month);
        $('#report_year').val(year);
        $('#btnGenerate').click();
    });
    
    // Helper functions
    function calculateTotal(data, key) {
        if(!data || data.length === 0) return 0;
        var total = 0;
        data.forEach(function(item) {
            if(item[key]) {
                var value = item[key];
                if(typeof value === 'string') {
                    value = value.replace(/,/g, '');
                }
                total += parseFloat(value);
            }
        });
        return total;
    }
    
    function formatNumber(num) {
        return parseFloat(num).toFixed(3);
    }
    
    function loadReportHistory() {
        $.ajax({
            type: "POST",
            url: '<?php echo base_url() ?>MonthEndStock/GetAllReports',
            dataType: 'json',
            success: function(response) {
                if(response.status == 'success') {
                    var tbody = $('#reportTableBody');
                    tbody.empty();
                    
                    response.data.forEach(function(report) {
                        var netBalance = parseFloat(report.net_balance_cft);
                        var balanceClass = netBalance > 0 ? 'text-success' : (netBalance < 0 ? 'text-danger' : 'text-muted');
                        
                        var row = '<tr>' +
                            '<td><strong>' + report.report_month + '-' + report.report_year + '</strong></td>' +
                            '<td class="text-right">' + report.opening_in_stock_cft + '</td>' +
                            '<td class="text-right">' + report.total_in_cft + '</td>' +
                            '<td class="text-right">' + report.final_in_stock_cft + '</td>' +
                            '<td class="text-right">' + report.total_out_cft + '</td>' +
                            '<td class="text-right">' + report.waste_percentage + '</td>' +
                            '<td class="text-right">' + report.waste_cft + '</td>' +
                            '<td class="text-right">' + report.out_with_waste_cft + '</td>' +
                            '<td class="text-right ' + balanceClass + '">' + report.net_balance_cft + '</td>' +
                            '<td>' + new Date(report.created_at).toLocaleDateString() + '</td>' +
                            '<td class="text-center">' +
                                '<button class="btn btn-sm btn-info btnLoadReport" ' +
                                'data-month="' + report.report_month + '" ' +
                                'data-year="' + report.report_year + '" ' +
                                'title="Load Report"><i class="fas fa-eye"></i></button>' +
                            '</td>' +
                            '</tr>';
                        tbody.append(row);
                    });
                }
            }
        });
    }
    
    function resetForm() {
        $('#report_id').val('');
        $('#btnSave').addClass('d-none');
        $('#btnDelete').addClass('d-none');
        $('#reportSection').addClass('d-none');
    }
    
    // Initial load of report history
    loadReportHistory();
});
</script>
<?php include "include/footer.php"; ?>
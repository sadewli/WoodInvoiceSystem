<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Stock Inflow Report</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="month">Select Month:</label>
                                <input type="month" class="form-control" id="month" name="month" 
                                       value="<?php echo date('Y-m'); ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="wood_type">Wood Type (Optional):</label>
                                <select class="form-control select2" id="wood_type" name="wood_type">
                                    <option value="">All Wood Types</option>
                                    <?php 
                                    $wood_types = $this->glreport_model->get_wood_types();
                                    foreach($wood_types as $type): 
                                    ?>
                                    <option value="<?php echo $type['wood_type_name']; ?>">
                                        <?php echo $type['wood_type_name']; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group" style="margin-top: 30px;">
                                <button type="button" class="btn btn-primary" onclick="loadReport()">
                                    <i class="fas fa-search"></i> Generate Report
                                </button>
                                <div class="btn-group ml-2">
                                    <button type="button" class="btn btn-success dropdown-toggle" 
                                            data-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-download"></i> Export
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="#" onclick="exportExcel()">
                                            <i class="fas fa-file-excel"></i> Excel
                                        </a>
                                        <a class="dropdown-item" href="#" onclick="exportPDF()">
                                            <i class="fas fa-file-pdf"></i> PDF
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Loading Spinner -->
                    <div id="loading" style="display: none; text-align: center;">
                        <i class="fas fa-spinner fa-spin fa-3x"></i>
                        <p>Loading report...</p>
                    </div>

                    <!-- Report Display -->
                    <div id="reportContainer">
                        <!-- Report will be loaded here via AJAX -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap4'
    });
    
    // Load initial report
    loadReport();
});

function loadReport() {
    var month = $('#month').val();
    var wood_type = $('#wood_type').val();
    
    // Show loading
    $('#loading').show();
    $('#reportContainer').hide();
    
    $.ajax({
        url: '<?php echo site_url("GLreport/get_report_data"); ?>',
        type: 'GET',
        data: {
            month: month,
            wood_type: wood_type
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                displayReport(response.data);
            } else {
                alert('Error loading report');
            }
        },
        error: function() {
            alert('Error loading report');
        },
        complete: function() {
            $('#loading').hide();
            $('#reportContainer').show();
        }
    });
}

function displayReport(data) {
    var html = `
        <div class="row">
            <div class="col-md-12 text-center mb-4">
                <h3>STOCK INFLOW REPORT - ${formatMonth(data.month)}</h3>
            </div>
        </div>
        
        <div class="row">
            <!-- Logs Stock -->
            <div class="col-md-6">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">LOGS STOCK</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <td><strong>Total Logs:</strong></td>
                                <td>${numberFormat(data.logs_summary.total_logs)}</td>
                            </tr>
                            <tr>
                                <td><strong>Total CFT:</strong></td>
                                <td>${numberFormat(data.logs_summary.total_cft, 2)}</td>
                            </tr>
                            <tr>
                                <td><strong>Average Rate:</strong></td>
                                <td>Rs. ${numberFormat(data.logs_summary.avg_rate, 2)}</td>
                            </tr>
                            <tr>
                                <td><strong>Total Value:</strong></td>
                                <td>Rs. ${numberFormat(data.logs_summary.total_value, 2)}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- GRN Stock -->
            <div class="col-md-6">
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">GRN STOCK</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <td><strong>Total GRNs:</strong></td>
                                <td>${numberFormat(data.grn_summary.total_grns)}</td>
                            </tr>
                            <tr>
                                <td><strong>Total CFT:</strong></td>
                                <td>${numberFormat(data.grn_summary.total_cft, 2)}</td>
                            </tr>
                            <tr>
                                <td><strong>Average Rate:</strong></td>
                                <td>Rs. ${numberFormat(data.grn_summary.avg_rate, 2)}</td>
                            </tr>
                            <tr>
                                <td><strong>Total Value:</strong></td>
                                <td>Rs. ${numberFormat(data.grn_summary.total_value, 2)}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Stock Difference -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title">STOCK DIFFERENCE</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-box bg-info">
                                    <span class="info-box-icon"><i class="fas fa-calculator"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">CFT Difference (GRN - LOGS)</span>
                                        <span class="info-box-number">
                                            ${numberFormat(data.stock_difference.cft_difference, 2)}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-box ${data.stock_difference.value_difference >= 0 ? 'bg-success' : 'bg-danger'}">
                                    <span class="info-box-icon"><i class="fas fa-money-bill-wave"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Value Difference</span>
                                        <span class="info-box-number">
                                            Rs. ${numberFormat(data.stock_difference.value_difference, 2)}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Details by Wood Type -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">DETAILS BY WOOD TYPE</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Wood Type</th>
                                        <th>Source</th>
                                        <th>Quantity</th>
                                        <th>CFT</th>
                                        <th>Value</th>
                                        <th>Avg Rate</th>
                                    </tr>
                                </thead>
                                <tbody>`;
    
    // Add details rows
    data.details.forEach(function(item) {
        html += `
            <tr>
                <td>${item.wood_type}</td>
                <td><span class="badge ${item.source === 'LOGS' ? 'badge-primary' : 'badge-success'}">
                    ${item.source}
                </span></td>
                <td>${numberFormat(item.quantity)}</td>
                <td>${numberFormat(item.cft, 2)}</td>
                <td>Rs. ${numberFormat(item.value, 2)}</td>
                <td>Rs. ${numberFormat(item.avg_rate, 2)}</td>
            </tr>`;
    });
    
    html += `
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    $('#reportContainer').html(html);
}

function formatMonth(monthStr) {
    var date = new Date(monthStr + '-01');
    return date.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
}

function numberFormat(number, decimals = 0) {
    return number.toLocaleString('en-US', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals
    });
}

function exportExcel() {
    var month = $('#month').val();
    var wood_type = $('#wood_type').val();
    
    window.location.href = '<?php echo site_url("GLreport/export_excel"); ?>?month=' + month + 
                          '&wood_type=' + wood_type;
}

function exportPDF() {
    var month = $('#month').val();
    var wood_type = $('#wood_type').val();
    
    window.location.href = '<?php echo site_url("GLreport/export_pdf"); ?>?month=' + month + 
                          '&wood_type=' + wood_type;
}
</script>

<style>
.info-box {
    min-height: 90px;
    margin-bottom: 0;
}
.info-box-icon {
    height: 90px;
    line-height: 90px;
}
.info-box-content {
    padding: 10px;
}
.table th {
    background-color: #f8f9fa;
}
.badge {
    font-size: 0.9em;
    padding: 5px 10px;
}
</style>
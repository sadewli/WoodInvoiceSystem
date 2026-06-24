<?php 
include "include/header.php";  
include "include/topnavbar.php"; 
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        .card { margin-bottom: 20px; box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15); }
        .summary-card { background: linear-gradient(45deg, #4e73df, #224abe); color: white; }
        .summary-card h5 { color: white; }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Month End Report Generator</h4>
                    </div>
                    <div class="card-body">
                        <form id="reportForm" class="row g-3">
                            <div class="col-md-4">
                                <label for="month" class="form-label">Month</label>
                                <select class="form-select" id="month" name="month">
                                    <?php for($i=1; $i<=12; $i++): ?>
                                        <option value="<?php echo sprintf('%02d', $i); ?>" <?php echo $i == date('m') ? 'selected' : ''; ?>>
                                            <?php echo date('F', mktime(0, 0, 0, $i, 10)); ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="year" class="form-label">Year</label>
                                <select class="form-select" id="year" name="year">
                                    <?php for($i=2020; $i<=date('Y'); $i++): ?>
                                        <option value="<?php echo $i; ?>" <?php echo $i == date('Y') ? 'selected' : ''; ?>>
                                            <?php echo $i; ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="button" id="generateReport" class="btn btn-primary me-2">Generate Report</button>
                                <button type="button" id="exportPdf" class="btn btn-danger">Export PDF</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="row" id="summarySection" style="display: none;">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card summary-card">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1">Total GRNs</div>
                                <div class="h5 mb-0 font-weight-bold" id="totalGrns">0</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card summary-card">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1">Total GRN CFT</div>
                                <div class="h5 mb-0 font-weight-bold" id="totalGrnCft">0</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-cube fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card summary-card">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1">Total Pallets</div>
                                <div class="h5 mb-0 font-weight-bold" id="totalPallets">0</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-pallet fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card summary-card">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1">Total Amount</div>
                                <div class="h5 mb-0 font-weight-bold" id="totalAmount">LKR 0.00</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Report Tables -->
        <div class="row" id="reportSection" style="display: none;">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">GRN Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" id="grnTable" width="100%" cellspacing="0">
                                <thead class="table-light">
                                    <tr>
                                        <th>GRN Number</th>
                                        <th>GRN Date</th>
                                        <th>Total CFT</th>
                                        <th>Total Amount</th>
                                        <th>Pallets Created</th>
                                        <th>Pallet CFT</th>
                                    </tr>
                                </thead>
                                <tbody id="grnTableBody">
                                    <!-- Data will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4" id="palletSection" style="display: none;">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Pallet Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" id="palletTable" width="100%" cellspacing="0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Pallet ID</th>
                                        <th>Pallet Type</th>
                                        <th>Total CFT</th>
                                        <th>Item Count</th>
                                        <th>Total Pieces</th>
                                        <th>Created Date</th>
                                    </tr>
                                </thead>
                                <tbody id="palletTableBody">
                                    <!-- Data will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <?php include "include/footerbar.php"; ?>
    
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js"></script>


<?php include "include/footerscripts.php"; ?>

    <script>
    $(document).ready(function() {
        // Generate Report
        $('#generateReport').click(function() {
            const month = $('#month').val();
            const year = $('#year').val();
            
            $.get('<?php echo site_url("reports/get_report_data"); ?>', {month: month, year: year}, function(data) {
                // Update Summary Cards
                $('#totalGrns').text(data.summary.total_grns);
                $('#totalGrnCft').text(parseFloat(data.summary.total_grn_cft || 0).toFixed(4));
                $('#totalPallets').text(data.summary.total_pallets);
                $('#totalAmount').text('LKR ' + parseFloat(data.summary.total_grn_amount || 0).toFixed(2));
                
                // Populate GRN Table
                let grnHtml = '';
                data.grn_report.forEach(function(grn) {
                    grnHtml += '<tr>';
                    grnHtml += '<td>' + grn.grn_number + '</td>';
                    grnHtml += '<td>' + grn.grn_date + '</td>';
                    grnHtml += '<td>' + parseFloat(grn.grn_total_cft).toFixed(4) + '</td>';
                    grnHtml += '<td>LKR ' + parseFloat(grn.grn_total_amount).toFixed(2) + '</td>';
                    grnHtml += '<td>' + grn.total_pallets + '</td>';
                    grnHtml += '<td>' + parseFloat(grn.total_pallet_cft).toFixed(4) + '</td>';
                    grnHtml += '</tr>';
                });
                $('#grnTableBody').html(grnHtml);
                
                // Populate Pallet Table
                let palletHtml = '';
                data.pallet_summary.forEach(function(pallet) {
                    palletHtml += '<tr>';
                    palletHtml += '<td>' + pallet.pallet_id + '</td>';
                    palletHtml += '<td>' + (pallet.pallet_name || 'N/A') + '</td>';
                    palletHtml += '<td>' + parseFloat(pallet.total_cft).toFixed(4) + '</td>';
                    palletHtml += '<td>' + pallet.item_count + '</td>';
                    palletHtml += '<td>' + pallet.total_pieces + '</td>';
                    palletHtml += '<td>' + pallet.insertdatetime + '</td>';
                    palletHtml += '</tr>';
                });
                $('#palletTableBody').html(palletHtml);
                
                // Show sections
                $('#summarySection').show();
                $('#reportSection').show();
                $('#palletSection').show();
                
                // Initialize DataTables
                $('#grnTable').DataTable();
                $('#palletTable').DataTable();
            });
        });

        // Export PDF
        $('#exportPdf').click(function() {
            const month = $('#month').val();
            const year = $('#year').val();
            window.open('<?php echo site_url("reports/export_pdf"); ?>?month=' + month + '&year=' + year, '_blank');
        });

        // Generate report on page load for current month
        $('#generateReport').click();
    });
    </script>

</body>
</html>


    <?php include "include/footerscripts.php"; ?>
<?php include "include/footer.php"; ?>

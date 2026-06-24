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
            <div class="container-fluid my-3">

                <h4 class="mb-3 text-center">📝 DETAILED STOCK MOVEMENT REPORT</h4>

                <!-- Month Selector -->
                <div class="d-flex justify-content-between align-items-center mb-3 no-print">
                    <div>
                        <span class="badge bg-primary">Page <?php echo $page; ?> of <?php echo $total_pages; ?></span>
                        <span class="badge bg-secondary ms-2">Total Records: <?php echo $total_records; ?></span>
                    </div>
                    <select class="form-select form-select-sm w-auto" id="monthSelector" onchange="changeMonth()">
                        <?php
                        for ($i = -12; $i <= 0; $i++) {
                            $monthOption = date('Y-m', strtotime($i . ' months'));
                            $selected = ($monthOption == $month) ? 'selected' : '';
                            echo "<option value='$monthOption' $selected>" . date('F Y', strtotime($monthOption)) . "</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- DETAILED TABLE -->
                <div class="table-container">
                    <table class="table table-bordered table-sm text-center align-middle">
                        <thead class="table-primary">
                            <!-- Opening Balance Row -->
                            <tr>
                                <th colspan="4" class="bg-light">📝 INVOICE LOGS</th>
                                <th colspan="8" class="bg-success text-white">
                                    🏁 OPENING BALANCE - <?php echo date('F Y', strtotime($month)); ?>
                                </th>
                                <th colspan="4" class="bg-light">🚚 PALLET DISPATCH</th>
                                
                            </tr>
                            <tr>
                                <th colspan="4" class="bg-light"></th>
                                <th colspan="4" class="bg-success text-white">
                                    CFT: <?php echo number_format($opening_balance ? $opening_balance->total_cft : 0, 3); ?>
                                </th>
                                <th colspan="4" class="bg-success text-white">
                                    Amount: Rs. <?php echo number_format($opening_balance ? $opening_balance->total_amount : 0, 2); ?>
                                </th>
                                <th colspan="2" class="bg-success text-white">
                                    CFT: <?php echo number_format($opening_balance ? $opening_balance->total_cft : 0, 3); ?>
                                </th>
                                <th colspan="2" class="bg-success text-white">
                                    Amount: Rs. <?php echo number_format($opening_balance ? $opening_balance->total_amount : 0, 2); ?>
                                </th>
                            </tr>

                            <!-- Main Header Row -->
                            <tr>
                                <th colspan="4">📝 INVOICE LOGS</th>
                                <th colspan="4">🏭 INTERNAL SUPPLIERS</th>
                                <th colspan="4">📦 EXTERNAL SUPPLIERS</th>
                                <th colspan="4">🚚 PALLET DISPATCH</th>
                            </tr>
                            
                            <!-- Column Headers -->
                            <tr>
                                <!-- Invoice Columns -->
                                <th>Date</th>
                                <th>Wood Type</th>
                                <th>CFT</th>
                                <th>Amount</th>
                                <!-- Internal Columns -->
                                <th>Date</th>
                                <th>Wood Type</th>
                                <th>CFT</th>
                                <th>Amount</th>
                                <!-- External Columns -->
                                <th>Date</th>
                                <th>Wood Type</th>
                                <th>CFT</th>
                                <th>Amount</th>
                                <!-- Dispatch Columns -->
                                <th>Date</th>
                                <th>Wood Type</th>
                                <th>CFT</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        // Calculate start and end indices for current page
                        $start_index = ($page - 1) * $per_page;
                        
                        // Get data for current page
                        $invoice_page = array_slice($invoice_logs, $start_index, $per_page);
                        $internal_page = array_slice($internal_suppliers, $start_index, $per_page);
                        $external_page = array_slice($external_suppliers, $start_index, $per_page);
                        $dispatch_page = array_slice($pallet_dispatch, $start_index, $per_page);
                        
                        $maxRows = max(count($invoice_page), count($internal_page), count($external_page), count($dispatch_page));

                        for ($i = 0; $i < $maxRows; $i++):
                            $inv = isset($invoice_page[$i]) ? $invoice_page[$i] : null;
                            $internal = isset($internal_page[$i]) ? $internal_page[$i] : null;
                            $external = isset($external_page[$i]) ? $external_page[$i] : null;
                            $out = isset($dispatch_page[$i]) ? $dispatch_page[$i] : null;
                        ?>
                        <tr>
                            <!-- Invoice -->
                            <td class="small"><?php echo $inv ? date('d/m', strtotime($inv->invoice_date)) : ''; ?></td>
                            <td class="small text-start"><?php echo $inv ? htmlspecialchars($inv->wood_type) : ''; ?></td>
                            <td class="small"><?php echo $inv ? number_format($inv->total_cft, 3) : ''; ?></td>
                            <td class="small"><?php echo $inv ? 'Rs. '.number_format($inv->total_amount, 2) : ''; ?></td>

                            <!-- Internal -->
                            <td class="small"><?php echo $internal ? date('d/m', strtotime($internal->grn_date)) : ''; ?></td>
                            <td class="small text-start"><?php echo $internal ? htmlspecialchars($internal->wood_type) : ''; ?></td>
                            <td class="small"><?php echo $internal ? number_format($internal->total_cft, 3) : ''; ?></td>
                            <td class="small"><?php echo $internal ? 'Rs. '.number_format($internal->total_amount, 2) : ''; ?></td>

                            <!-- External -->
                            <td class="small"><?php echo $external ? date('d/m', strtotime($external->grn_date)) : ''; ?></td>
                            <td class="small text-start"><?php echo $external ? htmlspecialchars($external->wood_type) : ''; ?></td>
                            <td class="small"><?php echo $external ? number_format($external->total_cft, 3) : ''; ?></td>
                            <td class="small"><?php echo $external ? 'Rs. '.number_format($external->total_amount, 2) : ''; ?></td>

                            <!-- Dispatch -->
                            <td class="small"><?php echo $out ? date('d/m', strtotime($out->pallet_date)) : ''; ?></td>
                            <td class="small text-start"><?php echo $out ? htmlspecialchars($out->wood_type) : ''; ?></td>
                            <td class="small"><?php echo $out ? number_format($out->total_cft, 3) : ''; ?></td>
                            <td class="small"><?php echo $out ? 'Rs. '.number_format($out->total_amount, 2) : ''; ?></td>
                        </tr>
                        <?php endfor; ?>
                        
                        <!-- Empty rows for consistent height -->
                        <?php for ($j = $maxRows; $j < $per_page; $j++): ?>
                        <tr>
                            <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
                            <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
                            <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
                            <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
                        </tr>
                        <?php endfor; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <div class="row mt-3 no-print">
                    <div class="col-12">
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-sm justify-content-center">
                                <!-- First Page -->
                                <li class="page-item <?php echo $page == 1 ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="<?php echo site_url('stock_report?month='.$month.'&page=1'); ?>">First</a>
                                </li>
                                
                                <!-- Previous Page -->
                                <li class="page-item <?php echo $page == 1 ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="<?php echo site_url('stock_report?month='.$month.'&page='.($page-1)); ?>">Previous</a>
                                </li>
                                
                                <!-- Page Numbers -->
                                <?php 
                                $start_page = max(1, $page - 2);
                                $end_page = min($total_pages, $page + 2);
                                
                                for ($p = $start_page; $p <= $end_page; $p++): 
                                ?>
                                <li class="page-item <?php echo $p == $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="<?php echo site_url('stock_report?month='.$month.'&page='.$p); ?>"><?php echo $p; ?></a>
                                </li>
                                <?php endfor; ?>
                                
                                <!-- Next Page -->
                                <li class="page-item <?php echo $page == $total_pages ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="<?php echo site_url('stock_report?month='.$month.'&page='.($page+1)); ?>">Next</a>
                                </li>
                                
                                <!-- Last Page -->
                                <li class="page-item <?php echo $page == $total_pages ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="<?php echo site_url('stock_report?month='.$month.'&page='.$total_pages); ?>">Last</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Summary Section -->
                <div class="row mt-4">
                    <div class="col-md-3">
                        <div class="card border-primary">
                            <div class="card-header bg-primary text-white text-center py-2">
                                <strong>📊 INCOMING SUMMARY</strong>
                            </div>
                            <div class="card-body p-2">
                                <table class="table table-sm table-borderless mb-0">
                                    <tr>
                                        <td class="small">Internal:</td>
                                        <td class="small text-end"><?php echo number_format($totals['internal']->total_cft ?: 0, 3); ?> CFT</td>
                                    </tr>
                                    <tr>
                                        <td class="small">External:</td>
                                        <td class="small text-end"><?php echo number_format($totals['external']->total_cft ?: 0, 3); ?> CFT</td>
                                    </tr>
                                    <tr class="table-primary">
                                        <td class="small"><strong>Total:</strong></td>
                                        <td class="small text-end"><strong><?php echo number_format(($totals['internal']->total_cft ?: 0) + ($totals['external']->total_cft ?: 0), 3); ?> CFT</strong></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="card border-warning">
                            <div class="card-header bg-warning text-dark text-center py-2">
                                <strong>📦 OUTGOING SUMMARY</strong>
                            </div>
                            <div class="card-body p-2">
                                <table class="table table-sm table-borderless mb-0">
                                    <tr>
                                        <td class="small">Dispatch:</td>
                                        <td class="small text-end"><?php echo number_format($totals['dispatch']->total_cft ?: 0, 3); ?> CFT</td>
                                    </tr>
                                    <tr>
                                        <td class="small">Waste:</td>
                                        <td class="small text-end"><?php echo number_format($adjustments['waste'], 3); ?> CFT</td>
                                    </tr>
                                    <tr>
                                        <td class="small">Damage:</td>
                                        <td class="small text-end"><?php echo number_format($adjustments['damage'], 3); ?> CFT</td>
                                    </tr>
                                    <tr>
                                        <td class="small">Samples:</td>
                                        <td class="small text-end"><?php echo number_format($adjustments['samples'], 3); ?> CFT</td>
                                    </tr>
                                    <tr class="table-warning">
                                        <td class="small"><strong>Total:</strong></td>
                                        <td class="small text-end"><strong><?php echo number_format(($totals['dispatch']->total_cft ?: 0) + $adjustments['waste'] + $adjustments['damage'] + $adjustments['samples'], 3); ?> CFT</strong></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card border-success">
                            <div class="card-header bg-success text-white text-center py-2">
                                <strong>💰 FINAL CALCULATIONS</strong>
                            </div>
                            <div class="card-body p-2">
                                <div class="row text-center">
                                    <div class="col-4">
                                        <h6 class="text-muted mb-1">Opening + Incoming</h6>
                                        <h5 class="text-primary"><?php echo number_format($final_calculations['opening_plus_incoming_cft'], 3); ?> CFT</h5>
                                        <small>Rs. <?php echo number_format($final_calculations['opening_plus_incoming_amount'], 2); ?></small>
                                    </div>
                                    <div class="col-4">
                                        <h6 class="text-muted mb-1">Less: Outgoing</h6>
                                        <h5 class="text-danger"><?php echo number_format(($totals['dispatch']->total_cft ?: 0) + $adjustments['waste'] + $adjustments['damage'] + $adjustments['samples'], 3); ?> CFT</h5>
                                        <small>Rs. <?php echo number_format($totals['dispatch']->total_amount ?: 0, 2); ?></small>
                                    </div>
                                    <div class="col-4">
                                        <h6 class="text-muted mb-1">Final Balance</h6>
                                        <h4 class="text-success"><?php echo number_format($final_calculations['final_balance_cft'], 3); ?> CFT</h4>
                                        <small>Rs. <?php echo number_format($final_calculations['final_balance_amount'], 2); ?></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="row mt-4 no-print">
                    <div class="col-12 text-center">
                        <div class="btn-group">
                            <a href="<?php echo site_url('stock_report/export_pdf?month=' . $month); ?>" class="btn btn-primary btn-sm">
                                <i class="fas fa-file-pdf"></i> Export PDF
                            </a>
                            <button class="btn btn-info btn-sm" onclick="window.print()">
                                <i class="fas fa-print"></i> Print
                            </button>
                            <button class="btn btn-success btn-sm" onclick="downloadExcel()">
                                <i class="fas fa-file-excel"></i> Excel
                            </button>
                            <button class="btn btn-secondary btn-sm" onclick="showSummary()">
                                <i class="fas fa-chart-bar"></i> Summary
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </main>
        <?php include "include/footerbar.php"; ?>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>
<script>
function changeMonth() {
    const month = document.getElementById('monthSelector').value;
    window.location.href = '<?php echo site_url("stock_report"); ?>?month=' + month + '&page=1';
}

function downloadExcel() {
    alert('Excel download functionality would be implemented here');
    // Implement Excel download functionality
}

function showSummary() {
    alert('Summary view would be implemented here');
    // Implement summary view functionality
}

// Auto-refresh every 10 minutes
setTimeout(function() {
    location.reload();
}, 600000);
</script>

<style>
.table-container {
    width: 100%;
    overflow-x: auto;
}
.table th, .table td { 
    padding: 0.3rem; 
    font-size: 0.8rem; 
    vertical-align: middle;
    white-space: nowrap;
}
.table thead th { 
    vertical-align: middle; 
    font-weight: 600;
}
.table-primary { 
    background-color: #cce5ff; 
}
.text-start {
    text-align: left !important;
}
.card {
    border-radius: 0.375rem;
}
.card-header {
    border-bottom: 1px solid #dee2e6;
    font-weight: 600;
    font-size: 0.9rem;
}
.pagination {
    margin-bottom: 0;
}
@media print {
    .no-print { 
        display: none !important; 
    }
    .table { 
        border: 1px solid #000 !important; 
        font-size: 0.7rem;
    }
    .card {
        border: 1px solid #000 !important;
    }
    .table-container {
        overflow: visible !important;
    }
}
</style>

<?php include "include/footer.php"; ?>
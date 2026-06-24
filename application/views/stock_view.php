<?php 
include "include/header.php";  
include "include/topnavbar.php"; 
?>

<div id="layoutSidenav" class="d-flex flex-column flex-lg-row">
    <!-- Sidebar Navigation -->
    <div id="layoutSidenav_nav" class="flex-shrink-0">
        <?php include "include/menubar.php"; ?>
    </div>
    
    <!-- Main Content -->
    <div id="layoutSidenav_content" class="flex-grow-1">
        <main>
            <div class="container-fluid mt-3">

                <!-- Header Section -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="mb-1">Monthly Stock Summary</h2>
                        <p class="text-muted mb-0"><?php echo date('F Y', strtotime($month)); ?></p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-light text-dark border">
                            Total Records: <?php 
                                echo count($grn_stock_internal) + count($grn_stock_external) + 
                                       count($invoice_stock) + count($pallet_stock); 
                            ?>
                        </span>
                        
                        <!-- Month and Year Selectors -->
                        <div class="d-flex gap-2">
                            <!-- Month Selector -->
                            <select class="form-select form-select-sm" id="monthSelector" style="width: 120px;">
                                <option value="01" <?php echo date('m', strtotime($month)) == '01' ? 'selected' : ''; ?>>January</option>
                                <option value="02" <?php echo date('m', strtotime($month)) == '02' ? 'selected' : ''; ?>>February</option>
                                <option value="03" <?php echo date('m', strtotime($month)) == '03' ? 'selected' : ''; ?>>March</option>
                                <option value="04" <?php echo date('m', strtotime($month)) == '04' ? 'selected' : ''; ?>>April</option>
                                <option value="05" <?php echo date('m', strtotime($month)) == '05' ? 'selected' : ''; ?>>May</option>
                                <option value="06" <?php echo date('m', strtotime($month)) == '06' ? 'selected' : ''; ?>>June</option>
                                <option value="07" <?php echo date('m', strtotime($month)) == '07' ? 'selected' : ''; ?>>July</option>
                                <option value="08" <?php echo date('m', strtotime($month)) == '08' ? 'selected' : ''; ?>>August</option>
                                <option value="09" <?php echo date('m', strtotime($month)) == '09' ? 'selected' : ''; ?>>September</option>
                                <option value="10" <?php echo date('m', strtotime($month)) == '10' ? 'selected' : ''; ?>>October</option>
                                <option value="11" <?php echo date('m', strtotime($month)) == '11' ? 'selected' : ''; ?>>November</option>
                                <option value="12" <?php echo date('m', strtotime($month)) == '12' ? 'selected' : ''; ?>>December</option>
                            </select>
                            
                            <!-- Year Selector -->
                            <select class="form-select form-select-sm" id="yearSelector" style="width: 100px;">
                                <?php foreach ($available_years as $year): ?>
                                <option value="<?php echo $year; ?>" <?php echo date('Y', strtotime($month)) == $year ? 'selected' : ''; ?>>
                                    <?php echo $year; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            
                            <button class="btn btn-primary btn-sm" onclick="changeMonthYear()">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="d-flex gap-2 justify-content-center">
                            <button class="btn btn-success btn-sm" onclick="saveMonthlyStock()" <?php if($addcheck==0){echo 'disabled';} ?>>
                                <i class="fas fa-save me-1"></i>Save Monthly Stock
                            </button>
                            
                        </div>
                    </div>
                </div>

                <!-- Stock Summary Cards -->
                <div class="row g-3 mb-4">
                    <!-- GRN Card (Inside & Outside in one card) -->
                    <div class="col-md-4">
                        <div class="card h-100 border-primary">
                            <div class="card-header bg-primary text-white">
                                <h6 class="card-title mb-0">📥 GRN Stock (IN)</h6>
                            </div>
                            <div class="card-body p-0">
                                <!-- Inside GRN Section -->
                                <div class="border-bottom">
                                    <div class="d-flex justify-content-between align-items-center px-3 py-2 bg-light">
                                        <div>
                                            <h6 class="mb-0 text-primary">
                                                <i class="fas fa-building me-1"></i>Inside
                                            </h6>
                                        </div>
                                        <div class="text-end">
                                            <h5 class="mb-0 text-primary"><?php echo number_format($totals['grn_total_internal'], 3); ?> CFT</h5>
                                            <small class="text-muted"><?php echo count($grn_stock_internal); ?> Items</small>
                                        </div>
                                    </div>
                                    <div class="px-3 py-2">
                                        <div class="row">
                                            <div class="col-6">
                                                <small class="text-muted d-block">Avg/Item</small>
                                                <div class="fw-bold">
                                                    <?php 
                                                    $avg = count($grn_stock_internal) > 0 ? $totals['grn_total_internal'] / count($grn_stock_internal) : 0;
                                                    echo number_format($avg, 3); 
                                                    ?> CFT
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted d-block">Items</small>
                                                <div class="fw-bold"><?php echo count($grn_stock_internal); ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Outside GRN Section -->
                                <div>
                                    <div class="d-flex justify-content-between align-items-center px-3 py-2">
                                        <div>
                                            <h6 class="mb-0 text-info">
                                                <i class="fas fa-truck me-1"></i>Outside
                                            </h6>
                                        </div>
                                        <div class="text-end">
                                            <h5 class="mb-0 text-info"><?php echo number_format($totals['grn_total_external'], 3); ?> CFT</h5>
                                            <small class="text-muted"><?php echo count($grn_stock_external); ?> Items</small>
                                        </div>
                                    </div>
                                    <div class="px-3 py-2 border-top">
                                        <div class="row">
                                            <div class="col-6">
                                                <small class="text-muted d-block">Avg/Item</small>
                                                <div class="fw-bold">
                                                    <?php 
                                                    $avg = count($grn_stock_external) > 0 ? $totals['grn_total_external'] / count($grn_stock_external) : 0;
                                                    echo number_format($avg, 3); 
                                                    ?> CFT
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted d-block">Items</small>
                                                <div class="fw-bold"><?php echo count($grn_stock_external); ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- GRN Total -->
                                <div class="bg-light px-3 py-2 border-top">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0 fw-bold">GRN Total</h6>
                                        <h5 class="mb-0 fw-bold text-success"><?php echo number_format($totals['grn_total'], 3); ?> CFT</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Invoice Stock -->
                    <div class="col-md-4">
                        <div class="card border-success h-100">
                            <div class="card-header bg-success text-white">
                                <h6 class="card-title mb-0">📥 Logs Stock (IN)</h6>
                            </div>
                            <div class="card-body text-center">
                                <h3 class="text-success mb-2"><?php echo number_format($totals['invoice_total'], 3); ?> CFT</h3>
                                <div class="row">
                                    <div class="col-6">
                                        <small class="text-muted">Items</small>
                                        <div class="fw-bold"><?php echo count($invoice_stock); ?></div>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">Avg/Item</small>
                                        <div class="fw-bold">
                                            <?php 
                                            $avg = count($invoice_stock) > 0 ? $totals['invoice_total'] / count($invoice_stock) : 0;
                                            echo number_format($avg, 3); 
                                            ?> CFT
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Pallet Stock -->
                    <div class="col-md-4">
                        <div class="card border-danger h-100">
                            <div class="card-header bg-danger text-white">
                                <h6 class="card-title mb-0">📤 Pallet Stock (OUT)</h6>
                            </div>
                            <div class="card-body text-center">
                                <h3 class="text-danger mb-2"><?php echo number_format($totals['pallet_total'], 3); ?> CFT</h3>
                                <div class="row">
                                    <div class="col-6">
                                        <small class="text-muted">Items</small>
                                        <div class="fw-bold"><?php echo count($pallet_stock); ?></div>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">Avg/Item</small>
                                        <div class="fw-bold">
                                            <?php 
                                            $avg = count($pallet_stock) > 0 ? $totals['pallet_total'] / count($pallet_stock) : 0;
                                            echo number_format($avg, 3); 
                                            ?> CFT
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Saved Stock Info -->
                <?php if ($saved_stock): ?>
                <div class="alert alert-success mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="alert-heading mb-2">💾 Saved Monthly Stock Data</h6>
                            <div class="row">
                                <div class="col-md-2">
                                    <strong>GRN Inside:</strong> <?php echo isset($saved_stock->grn_internal_cft) ? number_format($saved_stock->grn_internal_cft, 3) : '0.000'; ?> CFT
                                </div>
                                <div class="col-md-2">
                                    <strong>GRN Outside:</strong> <?php echo isset($saved_stock->grn_external_cft) ? number_format($saved_stock->grn_external_cft, 3) : '0.000'; ?> CFT
                                </div>
                                <div class="col-md-2">
                                    <strong>GRN Total:</strong> <?php echo number_format($saved_stock->total_grn_cft, 3); ?> CFT
                                </div>
                                <div class="col-md-2">
                                    <strong>Logs (IN):</strong> <?php echo number_format($saved_stock->total_invoice_cft, 3); ?> CFT
                                </div>
                                <div class="col-md-2">
                                    <strong>Pallet (OUT):</strong> <?php echo number_format($saved_stock->total_pallet_cft, 3); ?> CFT
                                </div>
                                <div class="col-md-2">
                                    <strong>Net Stock:</strong> <?php echo number_format($saved_stock->total_stock_cft, 3); ?> CFT
                                </div>
                            </div>
                        </div>
                        <small class="text-muted">
                            Last updated: <?php echo date('d/m/Y H:i', strtotime($saved_stock->updatedatetime)); ?>
                        </small>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Stock Details Tables -->
                <div class="row">
                    <!-- GRN Stock Details (Inside & Outside in tabs) -->
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header bg-primary text-white">
                                <ul class="nav nav-tabs card-header-tabs" id="grnTabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="inside-tab" data-bs-toggle="tab" data-bs-target="#inside" type="button" role="tab">
                                            <i class="fas fa-building me-1"></i>Inside (<?php echo count($grn_stock_internal); ?>)
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="outside-tab" data-bs-toggle="tab" data-bs-target="#outside" type="button" role="tab">
                                            <i class="fas fa-truck me-1"></i>Outside (<?php echo count($grn_stock_external); ?>)
                                        </button>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body p-0">
                                <div class="tab-content" id="grnTabContent">
                                    <!-- Inside GRN Tab -->
                                    <div class="tab-pane fade show active" id="inside" role="tabpanel">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover mb-0">
                                                <thead class="table-primary">
                                                    <tr>
                                                        <th width="10%">#</th>
                                                        <th width="30%">GRN No</th>
                                                        <th width="30%">Supplier</th>
                                                        <th width="15%" class="text-center">Qty</th>
                                                        <th width="15%" class="text-end">CFT</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if (!empty($grn_stock_internal)): ?>
                                                        <?php foreach ($grn_stock_internal as $index => $grn): ?>
                                                        <tr>
                                                            <td class="small fw-bold"><?php echo $index + 1; ?></td>
                                                            <td class="small fw-bold"><?php echo $grn->grn_number; ?></td>
                                                            <td class="small"><?php echo htmlspecialchars($grn->supplier_name ?? 'N/A'); ?></td>
                                                            <td class="small text-center"><?php echo $grn->quantity ?? '0'; ?></td>
                                                            <td class="small text-end fw-bold"><?php echo number_format($grn->total_cft ?? 0, 3); ?></td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        <tr>
                                                            <td colspan="5" class="text-center text-muted py-3">
                                                                <i class="fas fa-inbox fa-lg mb-2 d-block"></i>
                                                                No Inside GRN Data
                                                            </td>
                                                        </tr>
                                                    <?php endif; ?>
                                                </tbody>
                                                <tfoot class="table-light">
                                                    <tr>
                                                        <td colspan="3" class="text-end fw-bold">Total:</td>
                                                        <td class="text-center fw-bold"><?php 
                                                            $total_qty = 0;
                                                            if (!empty($grn_stock_internal)) {
                                                                foreach ($grn_stock_internal as $grn) {
                                                                    $total_qty += ($grn->quantity ?? 0);
                                                                }
                                                            }
                                                            echo $total_qty;
                                                        ?></td>
                                                        <td class="text-end fw-bold text-primary"><?php echo number_format($totals['grn_total_internal'], 3); ?> CFT</td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                    
                                    <!-- Outside GRN Tab -->
                                    <div class="tab-pane fade" id="outside" role="tabpanel">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover mb-0">
                                                <thead class="table-info">
                                                    <tr>
                                                        <th width="10%">#</th>
                                                        <th width="30%">GRN No</th>
                                                        <th width="30%">Supplier</th>
                                                        <th width="15%" class="text-center">Qty</th>
                                                        <th width="15%" class="text-end">CFT</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if (!empty($grn_stock_external)): ?>
                                                        <?php foreach ($grn_stock_external as $index => $grn): ?>
                                                        <tr>
                                                            <td class="small fw-bold"><?php echo $index + 1; ?></td>
                                                            <td class="small fw-bold"><?php echo $grn->grn_number; ?></td>
                                                            <td class="small"><?php echo htmlspecialchars($grn->supplier_name ?? 'N/A'); ?></td>
                                                            <td class="small text-center"><?php echo $grn->quantity ?? '0'; ?></td>
                                                            <td class="small text-end fw-bold"><?php echo number_format($grn->total_cft ?? 0, 3); ?></td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        <tr>
                                                            <td colspan="5" class="text-center text-muted py-3">
                                                                <i class="fas fa-truck fa-lg mb-2 d-block"></i>
                                                                No Outside GRN Data
                                                            </td>
                                                        </tr>
                                                    <?php endif; ?>
                                                </tbody>
                                                <tfoot class="table-light">
                                                    <tr>
                                                        <td colspan="3" class="text-end fw-bold">Total:</td>
                                                        <td class="text-center fw-bold"><?php 
                                                            $total_qty = 0;
                                                            if (!empty($grn_stock_external)) {
                                                                foreach ($grn_stock_external as $grn) {
                                                                    $total_qty += ($grn->quantity ?? 0);
                                                                }
                                                            }
                                                            echo $total_qty;
                                                        ?></td>
                                                        <td class="text-end fw-bold text-info"><?php echo number_format($totals['grn_total_external'], 3); ?> CFT</td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Logs & Pallet Tables Side by Side -->
                    <div class="col-md-6">
                        <!-- Logs Stock Table -->
                        <div class="card mb-3">
                            <div class="card-header bg-success text-white">
                                <h6 class="card-title mb-0">📥 Logs Stock - <?php echo count($invoice_stock); ?> Items</h6>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover mb-0">
                                        <thead class="table-success">
                                            <tr>
                                                <th width="10%">#</th>
                                                <th width="25%">Invoice No</th>
                                                <th width="25%">Customer</th>
                                                <th width="20%" class="text-end">Rate</th>
                                                <th width="20%" class="text-end">CFT</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($invoice_stock)): ?>
                                                <?php foreach ($invoice_stock as $index => $invoice): ?>
                                                <tr>
                                                    <td class="small fw-bold"><?php echo $index + 1; ?></td>
                                                    <td class="small fw-bold"><?php echo $invoice->invoice_no; ?></td>
                                                    <td class="small"><?php echo htmlspecialchars($invoice->customer_name ?? 'N/A'); ?></td>
                                                    <td class="small text-end"><?php echo number_format($invoice->rate ?? 0, 2); ?></td>
                                                    <td class="small text-end fw-bold"><?php echo number_format($invoice->total_cft ?? 0, 3); ?></td>
                                                </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="5" class="text-center text-muted py-3">
                                                        <i class="fas fa-file-invoice fa-lg mb-2 d-block"></i>
                                                        No Logs Data
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                        <tfoot class="table-light">
                                            <tr>
                                                <td colspan="4" class="text-end fw-bold">Total:</td>
                                                <td class="text-end fw-bold text-success"><?php echo number_format($totals['invoice_total'], 3); ?> CFT</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Pallet Stock Table -->
                        <div class="card">
                            <div class="card-header bg-danger text-white">
                                <h6 class="card-title mb-0">📤 Pallet Stock - <?php echo count($pallet_stock); ?> Items</h6>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover mb-0">
                                        <thead class="table-danger">
                                            <tr>
                                                <th width="10%">#</th>
                                                <th width="30%">Pallet ID</th>
                                                <th width="25%">Wood Type</th>
                                                <th width="15%" class="text-center">Qty</th>
                                                <th width="20%" class="text-end">CFT</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($pallet_stock)): ?>
                                                <?php foreach ($pallet_stock as $index => $pallet): ?>
                                                <tr>
                                                    <td class="small fw-bold"><?php echo $index + 1; ?></td>
                                                    <td class="small fw-bold"><?php echo $pallet->pallet_id; ?></td>
                                                    <td class="small"><?php echo htmlspecialchars($pallet->wood_type_name ?? 'N/A'); ?></td>
                                                    <td class="small text-center"><?php echo $pallet->quantity ?? '0'; ?></td>
                                                    <td class="small text-end fw-bold"><?php echo number_format($pallet->total_cft ?? 0, 3); ?></td>
                                                </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="5" class="text-center text-muted py-3">
                                                        <i class="fas fa-pallet fa-lg mb-2 d-block"></i>
                                                        No Pallet Data
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                        <tfoot class="table-light">
                                            <tr>
                                                <td colspan="3" class="text-end fw-bold">Total:</td>
                                                <td class="text-center fw-bold"><?php 
                                                    $total_qty = 0;
                                                    if (!empty($pallet_stock)) {
                                                        foreach ($pallet_stock as $pallet) {
                                                            $total_qty += ($pallet->quantity ?? 0);
                                                        }
                                                    }
                                                    echo $total_qty;
                                                ?></td>
                                                <td class="text-end fw-bold text-danger"><?php echo number_format($totals['pallet_total'], 3); ?> CFT</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Summary Section -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card border-secondary">
                            <div class="card-header bg-secondary text-white">
                                <h6 class="card-title mb-0">📈 Monthly Stock Summary</h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-md-2">
                                        <div class="border-end">
                                            <h5 class="text-primary mb-1"><?php echo number_format($totals['grn_total_internal'], 3); ?></h5>
                                            <small class="text-muted">GRN Inside</small>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="border-end">
                                            <h5 class="text-info mb-1"><?php echo number_format($totals['grn_total_external'], 3); ?></h5>
                                            <small class="text-muted">GRN Outside</small>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="border-end">
                                            <h5 class="text-success mb-1"><?php echo number_format($totals['invoice_total'], 3); ?></h5>
                                            <small class="text-muted">Logs (IN)</small>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="border-end">
                                            <h5 class="text-success mb-1"><?php echo number_format($totals['total_in'], 3); ?></h5>
                                            <small class="text-muted">Total IN</small>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="border-end">
                                            <h5 class="text-danger mb-1"><?php echo number_format($totals['pallet_total'], 3); ?></h5>
                                            <small class="text-muted">Pallet (OUT)</small>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div>
                                            <h5 class="<?php echo $totals['net_balance'] >= 0 ? 'text-success' : 'text-danger'; ?> mb-1">
                                                <?php echo number_format($totals['net_balance'], 3); ?>
                                            </h5>
                                            <small class="text-muted">Net Balance</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12 text-center">
                                        <small class="text-muted">
                                            <strong>Stock Flow Formula:</strong> IN (GRN Inside + GRN Outside + Logs) - OUT (Pallet) = Net Balance
                                        </small>
                                    </div>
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

<!-- Bootstrap Tabs JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<!-- Include SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap tabs
    var triggerTabList = [].slice.call(document.querySelectorAll('#grnTabs button'));
    triggerTabList.forEach(function (triggerEl) {
        var tabTrigger = new bootstrap.Tab(triggerEl);
        triggerEl.addEventListener('click', function (event) {
            event.preventDefault();
            tabTrigger.show();
        });
    });
    
    // Check for flash messages and show SweetAlert
    <?php if (isset($flash_success) && $flash_success): ?>
        showSweetAlert('success', 'Success!', '<?php echo $flash_success; ?>');
    <?php endif; ?>

    <?php if (isset($flash_error) && $flash_error): ?>
        showSweetAlert('error', 'Error!', '<?php echo $flash_error; ?>');
    <?php endif; ?>

    <?php if (isset($flash_warning) && $flash_warning): ?>
        showSweetAlert('warning', 'Warning!', '<?php echo $flash_warning; ?>');
    <?php endif; ?>

    <?php if (isset($flash_message) && $flash_message): ?>
        showSweetAlert('info', 'Information', '<?php echo $flash_message; ?>');
    <?php endif; ?>
});

// SweetAlert function
function showSweetAlert(icon, title, text, confirmButtonText = 'OK') {
    Swal.fire({
        icon: icon,
        title: title,
        text: text,
        confirmButtonText: confirmButtonText,
        confirmButtonColor: '#3085d6',
        timer: icon === 'success' ? 3000 : undefined,
        timerProgressBar: icon === 'success',
        showClass: {
            popup: 'animate__animated animate__fadeInDown'
        },
        hideClass: {
            popup: 'animate__animated animate__fadeOutUp'
        }
    });
}

function changeMonthYear() {
    const month = document.getElementById('monthSelector').value;
    const year = document.getElementById('yearSelector').value;
    const selectedMonth = year + '-' + month;
    window.location.href = '<?php echo site_url("Stock"); ?>?month=' + selectedMonth;
}

function saveMonthlyStock() {
    const monthYear = '<?php echo $month; ?>';

    // Show confirmation dialog
    Swal.fire({
        title: 'Save Monthly Stock?',
        text: 'Are you sure you want to save the monthly stock data for <?php echo date('F Y', strtotime($month)); ?>?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, save it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            const saveBtn = document.querySelector('button[onclick="saveMonthlyStock()"]');
            const originalText = saveBtn.innerHTML;
            saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Saving...';
            saveBtn.disabled = true;

            const formData = new FormData();
            formData.append('month_year', monthYear);

            fetch('<?php echo site_url("Stock/save_monthly_stock"); ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    showSweetAlert('success', 'Success!', data.message);
                    // Reload page after 2 seconds to show updated data
                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
                } else {
                    showSweetAlert('error', 'Error!', data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showSweetAlert('error', 'Error!', 'Error saving monthly stock. Please try again.');
            })
            .finally(() => {
                saveBtn.innerHTML = originalText;
                saveBtn.disabled = false;
            });
        }
    });
}

// Add keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl + S to save
    if (e.ctrlKey && e.key === 's') {
        e.preventDefault();
        saveMonthlyStock();
    }
    // Ctrl + 1 for Inside tab
    if (e.ctrlKey && e.key === '1') {
        e.preventDefault();
        document.getElementById('inside-tab').click();
    }
    // Ctrl + 2 for Outside tab
    if (e.ctrlKey && e.key === '2') {
        e.preventDefault();
        document.getElementById('outside-tab').click();
    }
});
</script>

<style>
.card {
    border: 1px solid #dee2e6;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    transition: box-shadow 0.15s ease-in-out;
}
.card:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}
.card-header {
    border-bottom: 1px solid #dee2e6;
}
.table th {
    font-weight: 600;
    font-size: 0.8rem;
}
.table td {
    font-size: 0.8rem;
    vertical-align: middle;
}

/* Tab styling */
.nav-tabs .nav-link {
    color: rgba(255, 255, 255, 0.8);
    background-color: transparent;
    border: none;
    border-bottom: 3px solid transparent;
}
.nav-tabs .nav-link:hover {
    color: white;
    border-bottom-color: rgba(255, 255, 255, 0.5);
}
.nav-tabs .nav-link.active {
    color: white;
    background-color: rgba(255, 255, 255, 0.1);
    border-bottom-color: white;
    font-weight: bold;
}

/* Inside/Outside sections */
.border-bottom {
    border-bottom: 2px solid #dee2e6 !important;
}
.bg-light {
    background-color: #f8f9fa !important;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .d-flex.gap-2 {
        flex-direction: column;
        gap: 0.5rem !important;
    }
    .table-responsive {
        font-size: 0.75rem;
    }
    .row > .col-md-4, .row > .col-md-6 {
        margin-bottom: 1rem;
    }
    .nav-tabs .nav-link {
        font-size: 0.8rem;
        padding: 0.5rem;
    }
}
</style>

<?php include "include/footer.php"; ?>
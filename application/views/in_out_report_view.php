<?php 
include "include/header.php";  
include "include/topnavbar.php"; 
?>

<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <?php include "include/menubar.php"; ?>
    </div>
    
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-3 mt-3">
                
                <!-- Header with Right-aligned Actions -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="mb-1">📊 IN & OUT STOCK REPORT</h4>
                        <p class="text-muted mb-0"><?php echo date('F Y', strtotime($month)); ?></p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <!-- Month Selector -->
                        <div class="d-flex align-items-center gap-2">
                            <div class="input-group input-group-sm" style="width: 250px;">
                                <select class="form-control form-control-sm" id="monthSelect">
                                    <?php for($m=1; $m<=12; $m++): ?>
                                    <option value="<?php echo sprintf('%02d', $m); ?>" <?php echo date('m', strtotime($month)) == $m ? 'selected' : ''; ?>>
                                        <?php echo date('F', mktime(0,0,0,$m,1)); ?>
                                    </option>
                                    <?php endfor; ?>
                                </select>
                                <select class="form-control form-control-sm" id="yearSelect" style="width: 100px;">
                                    <?php foreach($available_years as $year_option): ?>
                                    <option value="<?php echo $year_option; ?>" <?php echo date('Y', strtotime($month)) == $year_option ? 'selected' : ''; ?>>
                                        <?php echo $year_option; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="input-group-append">
                                    <button class="btn btn-outline-primary btn-sm" onclick="goToMonth()" title="Load Month">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Navigation Buttons -->
                            <button class="btn btn-outline-primary btn-sm" onclick="changeMonth('prev')" title="Previous Month">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <button class="btn btn-outline-primary btn-sm" onclick="changeMonth('next')" title="Next Month">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                            
                            <!-- Refresh Button -->
                            <button class="btn btn-light btn-sm" onclick="refreshData()" title="Refresh Data">
                                <i class="fas fa-redo"></i>
                            </button>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="d-flex align-items-center gap-2 ml-3">
                            <!-- Save Button -->
                            <button class="btn btn-primary btn-sm" onclick="saveMonthData('save')" 
                                <?php if($addcheck==0 || ($saved_data && $saved_data->status == 4)) echo 'disabled'; ?>>
                                <i class="fas fa-save mr-1"></i>
                                <?php echo $saved_data ? 'Update' : 'Save'; ?>
                            </button>
                            
                            <!-- Confirm Button -->
                            <?php if($saved_data && $saved_data->status == 2): ?>
                            <button class="btn btn-success btn-sm" onclick="saveMonthData('confirm')" <?php if($addcheck==0) echo 'disabled'; ?>>
                                <i class="fas fa-check-circle mr-1"></i>Confirm
                            </button>
                            <?php endif; ?>
                            
                            <!-- Close Button -->
                            <?php if($saved_data && $saved_data->status == 3): ?>
                            <button class="btn btn-danger btn-sm" onclick="saveMonthData('close')" <?php if($addcheck==0) echo 'disabled'; ?>>
                                <i class="fas fa-lock mr-1"></i>Close
                            </button>
                            <?php endif; ?>
                            
                            <!-- Delete Button -->
                            <?php if($saved_data && $saved_data->status != 4): ?>
                            <button class="btn btn-outline-danger btn-sm" onclick="deleteMonthData()" <?php if($addcheck==0) echo 'disabled'; ?>>
                                <i class="fas fa-trash mr-1"></i>
                            </button>
                            <?php endif; ?>
                            
                            <!-- PDF Button -->
                            <button class="btn btn-outline-danger btn-sm" onclick="exportToPDF()" title="Export to PDF">
                                <i class="fas fa-file-pdf mr-1"></i>PDF
                            </button>
                            
                            <!-- Export Button -->
                            <button class="btn btn-outline-secondary btn-sm" onclick="exportToExcel()" title="Export to Excel">
                                <i class="fas fa-file-excel mr-1"></i>Export
                            </button>
                            
                            <!-- Print Button -->
                            <button class="btn btn-outline-secondary btn-sm" onclick="window.print()" title="Print">
                                <i class="fas fa-print"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Status Info -->
                <?php if($saved_data): ?>
                <?php 
                $status_text = $this->In_out_report_model->get_status_text($saved_data->status);
                $status_badge = $this->In_out_report_model->get_status_badge($saved_data->status);
                ?>
                <div class="alert alert-light mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge <?php echo $status_badge; ?> mr-2"><?php echo $status_text; ?></span>
                            <strong>Month Status:</strong> <?php echo $status_text; ?>
                            <?php if($saved_data->confirmed_at || $saved_data->closed_at): ?>
                            | 
                            <?php 
                            if($saved_data->closed_at) {
                                echo 'Closed: ' . date('d/m/Y', strtotime($saved_data->closed_at));
                            } elseif($saved_data->confirmed_at) {
                                echo 'Confirmed: ' . date('d/m/Y', strtotime($saved_data->confirmed_at));
                            }
                            ?>
                            <?php endif; ?>
                        </div>
                        <small class="text-muted">
                            Updated: <?php echo date('d/m/Y H:i', strtotime($saved_data->updatedatetime)); ?>
                        </small>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Main Data Section -->
                <div class="row">
                    <!-- IN STOCK -->
                    <div class="col-lg-6 mb-4">
                        <div class="card">
                            <div class="card-header bg-white border-bottom">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">IN STOCK (Raw Materials)</h6>
                                    <span class="badge bg-light text-dark border">
                                        <?php echo $calculations['grn_count']; ?> GRN(s)
                                    </span>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <!-- Opening Balance -->
                                <div class="p-3 border-bottom">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <small class="text-muted">IN Opening Balance (Previous Month Final IN)</small>
                                            <div class="mt-1">
                                                <?php if($opening_balance['source'] == 'previous_month'): ?>
                                                <small class="text-muted">
                                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                                    From previous month saved data
                                                </small>
                                                <?php elseif($opening_balance['source'] == 'first_month'): ?>
                                                <small class="text-muted">
                                                    <i class="fas fa-info-circle text-info mr-1"></i>
                                                    First month in system
                                                </small>
                                                <?php else: ?>
                                                <small class="text-muted">
                                                    <i class="fas fa-exclamation-triangle text-warning mr-1"></i>
                                                    No previous month data found
                                                </small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <h4 class="text-primary mb-0"><?php echo number_format($opening_balance['in'], 4); ?></h4>
                                            <small class="text-muted">CFT</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- GRN Table with 5 Rows -->
                                <div class="p-0">
                                    <table class="table table-sm mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="border-0" style="width: 15%">Date</th>
                                                <th class="border-0" style="width: 30%">GRN No</th>
                                                <th class="border-0" style="width: 30%">Wood Type</th>
                                                <th class="border-0 text-right" style="width: 25%">CFT</th>
                                            </tr>
                                        </thead>
                                        <tbody style="height: 300px;">
                                            <?php if(!empty($grn_data)): ?>
                                                <?php foreach($grn_data as $item): ?>
                                                <tr>
                                                    <td class="small">
                                                        <?php echo !empty($item->grn_date) ? date('d/m', strtotime($item->grn_date)) : ''; ?>
                                                    </td>
                                                    <td>
                                                        <?php if(!empty($item->grn_number)): ?>
                                                        <div class="font-weight-bold"><?php echo htmlspecialchars($item->grn_number); ?></div>
                                                        <?php if(!empty($item->supplier_name)): ?>
                                                        <small class="text-muted"><?php echo htmlspecialchars($item->supplier_name); ?></small>
                                                        <?php endif; ?>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?php echo !empty($item->wood_type_name) ? htmlspecialchars($item->wood_type_name) : ''; ?></td>
                                                    <td class="text-right font-weight-bold">
                                                        <?php echo !empty($item->total_cft) ? number_format($item->total_cft, 4) : ''; ?>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                        <tfoot class="bg-light">
                                            <!-- Pagination Row -->
                                            <?php if($grn_pagination['total_pages'] > 1): ?>
                                            <tr>
                                                <td colspan="4" class="p-2">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div class="btn-group btn-group-sm">
                                                            <!-- First Page -->
                                                            <?php if($grn_pagination['page'] > 1): ?>
                                                            <a href="<?php echo site_url('in_out_report?month='.$month.'&grn_page=1&pallet_page='.$pallet_pagination['page']); ?>" class="btn btn-light">
                                                                <i class="fas fa-angle-double-left"></i>
                                                            </a>
                                                            <?php endif; ?>
                                                            
                                                            <!-- Previous Page -->
                                                            <?php if($grn_pagination['page'] > 1): ?>
                                                            <a href="<?php echo site_url('in_out_report?month='.$month.'&grn_page='.($grn_pagination['page']-1).'&pallet_page='.$pallet_pagination['page']); ?>" class="btn btn-light">
                                                                <i class="fas fa-chevron-left"></i>
                                                            </a>
                                                            <?php endif; ?>
                                                            
                                                            <!-- Page Numbers -->
                                                            <?php 
                                                            $start_page = max(1, $grn_pagination['page'] - 2);
                                                            $end_page = min($grn_pagination['total_pages'], $grn_pagination['page'] + 2);
                                                            
                                                            for($p = $start_page; $p <= $end_page; $p++): 
                                                            ?>
                                                            <a href="<?php echo site_url('in_out_report?month='.$month.'&grn_page='.$p.'&pallet_page='.$pallet_pagination['page']); ?>" 
                                                               class="btn <?php echo $p == $grn_pagination['page'] ? 'btn-primary' : 'btn-light'; ?>">
                                                                <?php echo $p; ?>
                                                            </a>
                                                            <?php endfor; ?>
                                                            
                                                            <!-- Next Page -->
                                                            <?php if($grn_pagination['page'] < $grn_pagination['total_pages']): ?>
                                                            <a href="<?php echo site_url('in_out_report?month='.$month.'&grn_page='.($grn_pagination['page']+1).'&pallet_page='.$pallet_pagination['page']); ?>" class="btn btn-light">
                                                                <i class="fas fa-chevron-right"></i>
                                                            </a>
                                                            <?php endif; ?>
                                                            
                                                            <!-- Last Page -->
                                                            <?php if($grn_pagination['page'] < $grn_pagination['total_pages']): ?>
                                                            <a href="<?php echo site_url('in_out_report?month='.$month.'&grn_page='.$grn_pagination['total_pages'].'&pallet_page='.$pallet_pagination['page']); ?>" class="btn btn-light">
                                                                <i class="fas fa-angle-double-right"></i>
                                                            </a>
                                                            <?php endif; ?>
                                                        </div>
                                                        <small class="text-muted">
                                                            Page <?php echo $grn_pagination['page']; ?> of <?php echo $grn_pagination['total_pages']; ?>
                                                        </small>
                                                    </div>
                                                    <small class="text-muted d-block text-center mt-1">
                                                        Showing <?php echo $grn_pagination['start_record']; ?>-<?php echo $grn_pagination['end_record']; ?> 
                                                        of <?php echo $grn_pagination['total_records']; ?> records
                                                    </small>
                                                </td>
                                            </tr>
                                            <?php else: ?>
                                            <tr>
                                                <td colspan="4" class="p-2 text-center">
                                                    <small class="text-muted">
                                                        <?php echo $grn_pagination['total_records']; ?> record(s)
                                                    </small>
                                                </td>
                                            </tr>
                                            <?php endif; ?>
                                            <!-- Current Total Row -->
                                            <tr class="bg-white">
                                                <td colspan="3" class="text-right border-top">
                                                    <strong>Current Month IN Total:</strong>
                                                </td>
                                                <td class="text-right font-weight-bold border-top">
                                                    <?php echo number_format($current_totals['in'], 4); ?> CFT
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                
                                <!-- Final IN Calculation -->
                                <div class="p-3 bg-light border-top">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <small class="text-muted">Final IN Calculation</small>
                                        <small class="text-muted">
                                            = (IN Opening + Current IN) - Gross Production
                                        </small>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <small class="text-muted">Final IN Stock (Next Month IN Opening)</small>
                                            <div class="font-weight-bold text-primary"><?php echo number_format($calculations['final_in'], 4); ?> CFT</div>
                                        </div>
                                        <div class="text-right">
                                            <small class="text-muted">
                                                = (<?php echo number_format($opening_balance['in'], 4); ?> + <?php echo number_format($current_totals['in'], 4); ?>) - <?php echo number_format($current_totals['gross_production'], 4); ?>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- OUT STOCK -->
                    <div class="col-lg-6 mb-4">
                        <div class="card">
                            <div class="card-header bg-white border-bottom">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">OUT STOCK (Finished Pallets)</h6>
                                    <span class="badge bg-light text-dark border">
                                        <?php echo $calculations['pallet_count']; ?> Production(s)
                                    </span>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <!-- Opening Balance -->
                                <div class="p-3 border-bottom">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <small class="text-muted">OUT Opening Balance (Previous Month Final OUT)</small>
                                            <div class="mt-1">
                                                <?php if($opening_balance['source'] == 'previous_month'): ?>
                                                <small class="text-muted">
                                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                                    From previous month saved data
                                                </small>
                                                <?php elseif($opening_balance['source'] == 'first_month'): ?>
                                                <small class="text-muted">
                                                    <i class="fas fa-info-circle text-info mr-1"></i>
                                                    First month in system
                                                </small>
                                                <?php else: ?>
                                                <small class="text-muted">
                                                    <i class="fas fa-exclamation-triangle text-warning mr-1"></i>
                                                    No previous month data found
                                                </small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <h4 class="text-warning mb-0"><?php echo number_format($opening_balance['out'], 4); ?></h4>
                                            <small class="text-muted">CFT</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Pallet Table with 5 Rows -->
                                <div class="p-0">
                                    <table class="table table-sm mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="border-0" style="width: 12%">Date</th>
                                                <th class="border-0" style="width: 23%">Production ID</th>
                                                <th class="border-0" style="width: 20%">Pallet Type</th>
                                                <th class="border-0 text-right" style="width: 10%">Pallets</th>
                                                <th class="border-0 text-right" style="width: 15%">CFT/Pallet</th>
                                                <th class="border-0 text-right" style="width: 20%">Production Qty</th>
                                            </tr>
                                        </thead>
                                        <tbody style="height: 300px;">
                                            <?php if(!empty($pallet_data)): ?>
                                                <?php foreach($pallet_data as $pallet): ?>
                                                <tr>
                                                    <td class="small">
                                                        <?php echo !empty($pallet->production_date) ? date('d/m', strtotime($pallet->production_date)) : ''; ?>
                                                    </td>
                                                    <td>
                                                        <?php if(!empty($pallet->production_id)): ?>
                                                        <div class="font-weight-bold"><?php echo htmlspecialchars($pallet->production_id); ?></div>
                                                        <?php if($pallet->employee_name): ?>
                                                        <small class="text-muted"><?php echo htmlspecialchars($pallet->employee_name); ?></small>
                                                        <?php endif; ?>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if(!empty($pallet->pallet_name)): ?>
                                                        <?php echo htmlspecialchars($pallet->pallet_name); ?>
                                                        <small class="d-block text-muted">
                                                            <?php echo $pallet->length; ?>" × <?php echo $pallet->width; ?>"
                                                        </small>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="text-right"><?php echo !empty($pallet->pallet_qty_formula) ? $pallet->pallet_qty_formula : ''; ?></td>
                                                    <td class="text-right"><?php echo !empty($pallet->cft_per_pallet) ? number_format($pallet->cft_per_pallet, 4) : ''; ?></td>
                                                    <td class="text-right font-weight-bold text-primary">
                                                        <?php echo !empty($pallet->production_quantity) ? number_format($pallet->production_quantity, 4) : ''; ?>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                        <tfoot class="bg-light">
                                            <!-- Waste Calculation Row -->
                                            <tr>
                                                <td colspan="6" class="p-2 border-bottom">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-6">
                                                            <div class="form-group mb-0">
                                                                <label class="small mb-1">Waste Percentage (%)</label>
                                                                <div class="input-group input-group-sm">
                                                                    <input type="number" class="form-control" id="waste_percentage" 
                                                                           value="<?php echo number_format($current_totals['waste_percentage'], 2); ?>" 
                                                                           step="0.01" min="0" max="100" 
                                                                           <?php if($addcheck==0 || ($saved_data && $saved_data->status == 4)) echo 'readonly'; ?>>
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text">%</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group mb-0">
                                                                <label class="small mb-1">Waste Amount (CFT)</label>
                                                                <div class="input-group input-group-sm">
                                                                    <input type="text" class="form-control bg-light" id="waste_amount_display" 
                                                                           value="<?php echo number_format($current_totals['waste_amount_cft'], 4); ?>" readonly>
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text">CFT</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php if($current_totals['waste_percentage'] > 0): ?>
                                                    <small class="text-muted d-block mt-1">
                                                        <i class="fas fa-calculator mr-1"></i>
                                                        Waste = <?php echo number_format($current_totals['gross_production'], 4); ?> CFT × 
                                                        <?php echo number_format($current_totals['waste_percentage'], 2); ?>% = 
                                                        <?php echo number_format($current_totals['waste_amount_cft'], 4); ?> CFT
                                                    </small>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            
                                            <!-- Pagination Row -->
                                            <?php if($pallet_pagination['total_pages'] > 1): ?>
                                            <tr>
                                                <td colspan="6" class="p-2">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div class="btn-group btn-group-sm">
                                                            <!-- First Page -->
                                                            <?php if($pallet_pagination['page'] > 1): ?>
                                                            <a href="<?php echo site_url('in_out_report?month='.$month.'&grn_page='.$grn_pagination['page'].'&pallet_page=1'); ?>" class="btn btn-light">
                                                                <i class="fas fa-angle-double-left"></i>
                                                            </a>
                                                            <?php endif; ?>
                                                            
                                                            <!-- Previous Page -->
                                                            <?php if($pallet_pagination['page'] > 1): ?>
                                                            <a href="<?php echo site_url('in_out_report?month='.$month.'&grn_page='.$grn_pagination['page'].'&pallet_page='.($pallet_pagination['page']-1)); ?>" class="btn btn-light">
                                                                <i class="fas fa-chevron-left"></i>
                                                            </a>
                                                            <?php endif; ?>
                                                            
                                                            <!-- Page Numbers -->
                                                            <?php 
                                                            $start_page = max(1, $pallet_pagination['page'] - 2);
                                                            $end_page = min($pallet_pagination['total_pages'], $pallet_pagination['page'] + 2);
                                                            
                                                            for($p = $start_page; $p <= $end_page; $p++): 
                                                            ?>
                                                            <a href="<?php echo site_url('in_out_report?month='.$month.'&grn_page='.$grn_pagination['page'].'&pallet_page='.$p); ?>" 
                                                               class="btn <?php echo $p == $pallet_pagination['page'] ? 'btn-primary' : 'btn-light'; ?>">
                                                                <?php echo $p; ?>
                                                            </a>
                                                            <?php endfor; ?>
                                                            
                                                            <!-- Next Page -->
                                                            <?php if($pallet_pagination['page'] < $pallet_pagination['total_pages']): ?>
                                                            <a href="<?php echo site_url('in_out_report?month='.$month.'&grn_page='.$grn_pagination['page'].'&pallet_page='.($pallet_pagination['page']+1)); ?>" class="btn btn-light">
                                                                <i class="fas fa-chevron-right"></i>
                                                            </a>
                                                            <?php endif; ?>
                                                            
                                                            <!-- Last Page -->
                                                            <?php if($pallet_pagination['page'] < $pallet_pagination['total_pages']): ?>
                                                            <a href="<?php echo site_url('in_out_report?month='.$month.'&grn_page='.$grn_pagination['page'].'&pallet_page='.$pallet_pagination['total_pages']); ?>" class="btn btn-light">
                                                                <i class="fas fa-angle-double-right"></i>
                                                            </a>
                                                            <?php endif; ?>
                                                        </div>
                                                        <small class="text-muted">
                                                            Page <?php echo $pallet_pagination['page']; ?> of <?php echo $pallet_pagination['total_pages']; ?>
                                                        </small>
                                                    </div>
                                                    <small class="text-muted d-block text-center mt-1">
                                                        Showing <?php echo $pallet_pagination['start_record']; ?>-<?php echo $pallet_pagination['end_record']; ?> 
                                                        of <?php echo $pallet_pagination['total_records']; ?> records
                                                    </small>
                                                </td>
                                            </tr>
                                            <?php else: ?>
                                            <tr>
                                                <td colspan="6" class="p-2 text-center">
                                                    <small class="text-muted">
                                                        <?php echo $pallet_pagination['total_records']; ?> record(s)
                                                    </small>
                                                </td>
                                            </tr>
                                            <?php endif; ?>
                                            
                                            <!-- Summary Rows -->
                                            <tr class="bg-white">
                                                <td colspan="4" class="text-right border-top">
                                                    <strong>Gross Production:</strong>
                                                </td>
                                                <td colspan="2" class="text-right border-top">
                                                    <?php echo number_format($current_totals['gross_production'], 4); ?> CFT
                                                </td>
                                            </tr>
                                            
                                            <!-- Net Production Calculation -->
                                            <tr class="bg-white">
                                                <td colspan="4" class="text-right">
                                                    <strong class="text-success">Net Production Calculation:</strong>
                                                    <br>
                                                    <small class="text-muted">
                                                        = Opening Balance + Waste Amount + Gross Production
                                                    </small>
                                                </td>
                                                <td colspan="2" class="text-right text-success">
                                                    <?php echo number_format($opening_balance['out'], 4); ?> + 
                                                    <?php echo number_format($current_totals['waste_amount_cft'], 4); ?> + 
                                                    <?php echo number_format($current_totals['gross_production'], 4); ?><br>
                                                    = <?php echo number_format($current_totals['net_production_cft'], 4); ?> CFT
                                                </td>
                                            </tr>
                                            
                                            <!-- Production Dispatch Calculation -->
                                            <tr class="bg-white">
                                                <td colspan="4" class="text-right">
                                                    <strong>Total Dispatched Production:</strong>
                                                    <br>
                                                    <small class="text-muted">
                                                        <i class="fas fa-info-circle text-info mr-1"></i>
                                                        From dispatch records (status: Active, In Process, Invoiced, Dispatched, Delivered)
                                                    </small>
                                                </td>
                                                <td colspan="2" class="text-right text-danger">
                                                    - <?php echo number_format($production_calculations['total_dispatched_cft'], 4); ?> CFT
                                                    <small class="d-block text-muted">
                                                        <i class="fas fa-calculator mr-1"></i>
                                                        <?php echo $calculations['dispatch_count']; ?> dispatch record(s) included
                                                    </small>
                                                </td>
                                            </tr>
                                            
                                            <!-- Final OUT Calculation -->
                                            <tr class="bg-white">
                                                <td colspan="4" class="text-right border-bottom">
                                                    <strong class="text-warning">Final OUT Calculation:</strong>
                                                    <br>
                                                    <small class="text-muted">
                                                        = Net Production - Total Dispatched
                                                    </small>
                                                </td>
                                                <td colspan="2" class="text-right border-bottom text-warning">
                                                    <?php echo number_format($current_totals['net_production_cft'], 4); ?> - 
                                                    <?php echo number_format($production_calculations['total_dispatched_cft'], 4); ?><br>
                                                    = <?php echo number_format($calculations['final_out'], 4); ?> CFT
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                
                                <!-- Final OUT Calculation -->
                                <div class="p-3 bg-light border-top">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <small class="text-muted">Final OUT Stock (Next Month OUT Opening)</small>
                                            <div class="font-weight-bold text-warning"><?php echo number_format($calculations['final_out'], 4); ?> CFT</div>
                                        </div>
                                        <small class="text-muted">
                                            = Net Production - Total Dispatched<br>
                                            = <?php echo number_format($current_totals['net_production_cft'], 4); ?> - 
                                            <?php echo number_format($production_calculations['total_dispatched_cft'], 4); ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- NET BALANCE -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-4 text-center">
                                <div>
                                    <small class="text-muted d-block">Final IN Stock<br>(Next Month IN Opening)</small>
                                    <h3 class="text-primary mb-0"><?php echo number_format($calculations['final_in'], 4); ?> CFT</h3>
                                    <small class="text-muted">
                                        = (<?php echo number_format($opening_balance['in'], 4); ?> + <?php echo number_format($current_totals['in'], 4); ?>) - <?php echo number_format($current_totals['gross_production'], 4); ?>
                                    </small>
                                </div>
                            </div>
                            
                            <div class="col-md-4 text-center">
                                <div>
                                    <small class="text-muted d-block">NET BALANCE</small>
                                    <h2 class="<?php echo $calculations['net_balance'] >= 0 ? 'text-success' : 'text-danger'; ?> mb-0">
                                        <?php echo number_format($calculations['net_balance'], 4); ?> CFT
                                    </h2>
                                    <small class="text-muted">
                                        = Final IN - Final OUT
                                    </small>
                                </div>
                            </div>
                            
                            <div class="col-md-4 text-center">
                                <div>
                                    <small class="text-muted d-block">Final OUT Stock<br>(Next Month OUT Opening)</small>
                                    <h3 class="text-warning mb-0"><?php echo number_format($calculations['final_out'], 4); ?> CFT</h3>
                                    <small class="text-muted">
                                        = <?php echo number_format($current_totals['net_production_cft'], 4); ?> - <?php echo number_format($production_calculations['total_dispatched_cft'], 4); ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                        
                        <?php if($saved_data): ?>
                        <div class="mt-3 pt-3 border-top">
                            <div class="row text-center">
                                <div class="col-md-2">
                                    <small class="text-muted d-block">IN Opening</small>
                                    <div class="font-weight-bold"><?php echo number_format($saved_data->opening_in_cft, 4); ?></div>
                                </div>
                                <div class="col-md-2">
                                    <small class="text-muted d-block">Current IN</small>
                                    <div class="font-weight-bold"><?php echo number_format($saved_data->current_in_cft, 4); ?></div>
                                </div>
                                <div class="col-md-2">
                                    <small class="text-muted d-block">Final IN<br>(Next Opening)</small>
                                    <div class="font-weight-bold text-primary"><?php echo number_format($saved_data->final_in_cft, 4); ?></div>
                                </div>
                                <div class="col-md-2">
                                    <small class="text-muted d-block">OUT Opening</small>
                                    <div class="font-weight-bold"><?php echo number_format($saved_data->opening_out_cft, 4); ?></div>
                                </div>
                                <div class="col-md-2">
                                    <small class="text-muted d-block">Net Production</small>
                                    <div class="font-weight-bold text-success"><?php echo number_format($saved_data->net_production_cft, 4); ?></div>
                                </div>
                                <div class="col-md-2">
                                    <small class="text-muted d-block">Final OUT<br>(Next Opening)</small>
                                    <div class="font-weight-bold text-warning"><?php echo number_format($saved_data->final_out_cft, 4); ?></div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Dispatch Status Alert -->
                <?php if($calculations['dispatch_count'] == 0): ?>
                <div class="alert alert-info mb-4">
                    <i class="fas fa-info-circle mr-2"></i>
                    <strong>Note: No dispatch records found for <?php echo date('F Y', strtotime($month)); ?></strong><br>
                    <small>Total Dispatched Production is calculated as 0 CFT. Dispatch records with status 1-5 (Active, In Process, Invoiced, Dispatched, Delivered) will be included when available.</small>
                </div>
                <?php endif; ?>

                <!-- Hidden form for saving data -->
                <div id="saveDataForm" style="display: none;">
                    <input type="hidden" id="save_month" value="<?php echo $month; ?>">
                    <input type="hidden" id="save_opening_in" value="<?php echo $opening_balance['in']; ?>">
                    <input type="hidden" id="save_current_in" value="<?php echo $current_totals['in']; ?>">
                    <input type="hidden" id="save_final_in" value="<?php echo $calculations['final_in']; ?>">
                    <input type="hidden" id="save_opening_out" value="<?php echo $opening_balance['out']; ?>">
                    <input type="hidden" id="save_gross_production" value="<?php echo $current_totals['gross_production']; ?>">
                    <input type="hidden" id="save_total_dispatched" value="<?php echo $production_calculations['total_dispatched_cft']; ?>">
                    <input type="hidden" id="save_final_out" value="<?php echo $calculations['final_out']; ?>">
                    <input type="hidden" id="save_net_balance" value="<?php echo $calculations['net_balance']; ?>">
                </div>

            </div>
        </main>
        
        <?php include "include/footerbar.php"; ?>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>

<script>
// Store current month and pagination
const currentMonth = '<?php echo $month; ?>';
const currentGrnPage = <?php echo $grn_pagination['page']; ?>;
const currentPalletPage = <?php echo $pallet_pagination['page']; ?>;
const currentGrossProduction = <?php echo $current_totals['gross_production']; ?>;
let currentWastePercentage = <?php echo $current_totals['waste_percentage']; ?>;

// Function to change month
function changeMonth(action) {
    let month = document.getElementById('monthSelect').value;
    let year = document.getElementById('yearSelect').value;
    
    if (action === 'prev') {
        const currentDate = new Date(year + '-' + month + '-01');
        currentDate.setMonth(currentDate.getMonth() - 1);
        month = String(currentDate.getMonth() + 1).padStart(2, '0');
        year = currentDate.getFullYear();
    } else if (action === 'next') {
        const currentDate = new Date(year + '-' + month + '-01');
        currentDate.setMonth(currentDate.getMonth() + 1);
        month = String(currentDate.getMonth() + 1).padStart(2, '0');
        year = currentDate.getFullYear();
    }
    
    document.getElementById('monthSelect').value = month;
    document.getElementById('yearSelect').value = year;
    
    window.location.href = `<?php echo site_url("in_out_report"); ?>?month=${year}-${month}&grn_page=1&pallet_page=1`;
}

// Function for Go button
function goToMonth() {
    const month = document.getElementById('monthSelect').value;
    const year = document.getElementById('yearSelect').value;
    window.location.href = `<?php echo site_url("in_out_report"); ?>?month=${year}-${month}&grn_page=1&pallet_page=1`;
}

// Refresh Data
function refreshData() {
    window.location.href = `<?php echo site_url("in_out_report"); ?>?month=<?php echo $month; ?>&grn_page=${currentGrnPage}&pallet_page=${currentPalletPage}`;
}

// Calculate waste amount when percentage changes
function calculateWaste() {
    const wastePercentage = parseFloat(document.getElementById('waste_percentage').value) || 0;
    const wasteAmount = (currentGrossProduction * wastePercentage) / 100;
    document.getElementById('waste_amount_display').value = wasteAmount.toFixed(4);
    currentWastePercentage = wastePercentage;
}

// Save Month Data with action
function saveMonthData(action = 'save') {
    const month = document.getElementById('save_month').value;
    const opening_in = document.getElementById('save_opening_in').value;
    const current_in = document.getElementById('save_current_in').value;
    const final_in = document.getElementById('save_final_in').value;
    const opening_out = document.getElementById('save_opening_out').value;
    const gross_production = document.getElementById('save_gross_production').value;
    const total_dispatched = document.getElementById('save_total_dispatched').value;
    const final_out = document.getElementById('save_final_out').value;
    const net_balance = document.getElementById('save_net_balance').value;
    const waste_percentage = parseFloat(document.getElementById('waste_percentage').value) || 0;
    
    const actionTexts = {
        'save': 'Save',
        'confirm': 'Confirm',
        'close': 'Close'
    };
    
    const confirmMessages = {
        'save': 'Save month data for ' + month + '?\n\n' +
                'IN Opening: ' + opening_in + ' CFT\n' +
                'Current IN: ' + current_in + ' CFT\n' +
                'Final IN: ' + final_in + ' CFT\n\n' +
                'OUT Opening: ' + opening_out + ' CFT\n' +
                'Gross Production: ' + gross_production + ' CFT\n' +
                'Waste: ' + waste_percentage + '%\n' +
                'Total Dispatched: ' + total_dispatched + ' CFT\n' +
                'Final OUT: ' + final_out + ' CFT\n\n' +
                '⚠️ This will save all calculations.',
                
        'confirm': 'Confirm month ' + month + '?\n\n' +
                   '⚠️ IMPORTANT: After confirmation:\n' +
                   '• This month cannot be modified\n' +
                   '• Next month will use Final IN/OUT as Opening Balances\n' +
                   '• Make sure all data is correct\n' +
                   '• Final IN: ' + final_in + ' CFT\n' +
                   '• Final OUT: ' + final_out + ' CFT',
                   
        'close': 'Close month ' + month + '?\n\n' +
                 '⚠️ FINAL ACTION: After closing:\n' +
                 '• Month is finalized\n' +
                 '• No further changes allowed\n' +
                 '• Final IN (' + final_in + ' CFT) becomes next month IN opening\n' +
                 '• Final OUT (' + final_out + ' CFT) becomes next month OUT opening'
    };
    
    if (!confirm(confirmMessages[action])) {
        return;
    }
    
    // Show loading
    const btn = document.querySelector(`button[onclick*="${action}"]`) || document.querySelector('button.btn-primary');
    if (btn) {
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i>' + actionTexts[action];
        btn.disabled = true;
        
        // Send request
        fetch('<?php echo site_url("in_out_report/save_month_data"); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'month=' + encodeURIComponent(month) + 
                  '&opening_in_cft=' + opening_in +
                  '&current_in_cft=' + current_in +
                  '&final_in_cft=' + final_in +
                  '&opening_out_cft=' + opening_out +
                  '&current_production_cft=' + gross_production +
                  '&total_dispatched_cft=' + total_dispatched +
                  '&final_out_cft=' + final_out +
                  '&net_balance_cft=' + net_balance +
                  '&waste_percentage=' + waste_percentage +
                  '&action=' + action
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                showNotification(data.message, 'success');
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                showNotification(data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error saving data. Please try again.', 'error');
        })
        .finally(() => {
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    }
}

// Delete Month Data
function deleteMonthData() {
    const month = currentMonth;
    
    if (!confirm('Delete all saved data for ' + month + '?\n\n⚠️ WARNING: This action cannot be undone!\nAll saved data for this month will be permanently deleted.')) {
        return;
    }
    
    const btn = document.querySelector('button[onclick="deleteMonthData()"]');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i>Deleting';
    btn.disabled = true;
    
    fetch('<?php echo site_url("in_out_report/delete_month_data"); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'month=' + encodeURIComponent(month)
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            showNotification(data.message, 'success');
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            showNotification(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error deleting data. Please try again.', 'error');
    })
    .finally(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
}

// Export to PDF
function exportToPDF() {
    const month = currentMonth;
    const grnPage = currentGrnPage;
    const palletPage = currentPalletPage;
    
    // Create a new form for PDF generation
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '<?php echo site_url("in_out_report/generate_pdf"); ?>';
    form.target = '_blank';
    
    // Add month parameter
    const monthInput = document.createElement('input');
    monthInput.type = 'hidden';
    monthInput.name = 'month';
    monthInput.value = month;
    form.appendChild(monthInput);
    
    // Add waste percentage parameter
    const wasteInput = document.createElement('input');
    wasteInput.type = 'hidden';
    wasteInput.name = 'waste_percentage';
    wasteInput.value = document.getElementById('waste_percentage').value || '0';
    form.appendChild(wasteInput);
    
    // Add opening balances
    const openingIn = document.createElement('input');
    openingIn.type = 'hidden';
    openingIn.name = 'opening_in';
    openingIn.value = <?php echo $opening_balance['in']; ?>;
    form.appendChild(openingIn);
    
    const openingOut = document.createElement('input');
    openingOut.type = 'hidden';
    openingOut.name = 'opening_out';
    openingOut.value = <?php echo $opening_balance['out']; ?>;
    form.appendChild(openingOut);
    
    // Add current totals
    const currentIn = document.createElement('input');
    currentIn.type = 'hidden';
    currentIn.name = 'current_in';
    currentIn.value = <?php echo $current_totals['in']; ?>;
    form.appendChild(currentIn);
    
    const grossProduction = document.createElement('input');
    grossProduction.type = 'hidden';
    grossProduction.name = 'gross_production';
    grossProduction.value = <?php echo $current_totals['gross_production']; ?>;
    form.appendChild(grossProduction);
    
    const totalDispatched = document.createElement('input');
    totalDispatched.type = 'hidden';
    totalDispatched.name = 'total_dispatched';
    totalDispatched.value = <?php echo $production_calculations['total_dispatched_cft']; ?>;
    form.appendChild(totalDispatched);
    
    // Add final calculations
    const finalIn = document.createElement('input');
    finalIn.type = 'hidden';
    finalIn.name = 'final_in';
    finalIn.value = <?php echo $calculations['final_in']; ?>;
    form.appendChild(finalIn);
    
    const finalOut = document.createElement('input');
    finalOut.type = 'hidden';
    finalOut.name = 'final_out';
    finalOut.value = <?php echo $calculations['final_out']; ?>;
    form.appendChild(finalOut);
    
    const netBalance = document.createElement('input');
    netBalance.type = 'hidden';
    netBalance.name = 'net_balance';
    netBalance.value = <?php echo $calculations['net_balance']; ?>;
    form.appendChild(netBalance);
    
    // Add status
    <?php if($saved_data): ?>
    const statusInput = document.createElement('input');
    statusInput.type = 'hidden';
    statusInput.name = 'status';
    statusInput.value = <?php echo $saved_data->status; ?>;
    form.appendChild(statusInput);
    
    const updatedAt = document.createElement('input');
    updatedAt.type = 'hidden';
    updatedAt.name = 'updated_at';
    updatedAt.value = '<?php echo $saved_data->updatedatetime; ?>';
    form.appendChild(updatedAt);
    <?php endif; ?>
    
    // Append form to body and submit
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
    
    // Show notification
    showNotification('PDF report is being generated...', 'info');
}

// Export to Excel
function exportToExcel() {
    const month = currentMonth;
    window.location.href = '<?php echo site_url("in_out_report/export_csv/"); ?>' + month;
}

// Show Notification
function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 1050; min-width: 300px; max-width: 400px;';
    notification.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} me-2"></i>
            <div class="flex-grow-1">
                <strong>${type === 'success' ? 'Success' : 'Error'}:</strong> ${message}
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 5000);
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Format all CFT numbers with commas
    document.querySelectorAll('h2, h3, h4, .font-weight-bold').forEach(element => {
        const text = element.textContent;
        const match = text.match(/(\d+\.\d{4})/);
        if (match) {
            const num = parseFloat(match[1]);
            element.textContent = text.replace(match[1], num.toLocaleString('en-US', {
                minimumFractionDigits: 4,
                maximumFractionDigits: 4
            }));
        }
    });
    
    // Add event listener to waste percentage input
    const wasteInput = document.getElementById('waste_percentage');
    if (wasteInput) {
        wasteInput.addEventListener('input', calculateWaste);
        wasteInput.addEventListener('change', calculateWaste);
        
        // Initial calculation
        calculateWaste();
    }
    
    // Add tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>

<style>
.gap-2 {
    gap: 0.5rem;
}

.table-sm th,
.table-sm td {
    padding: 0.5rem;
}

.table tbody tr:hover {
    background-color: #f8f9fa;
}

.card {
    border: 1px solid #e3e6f0;
}

.card-header {
    background-color: #ffffff;
    border-bottom: 1px solid #e3e6f0;
}

.badge.bg-light {
    background-color: #ffffff !important;
    color: #212529 !important;
    border: 1px solid #dee2e6 !important;
}

.badge {
    font-size: 0.75em;
    padding: 0.25em 0.6em;
    font-weight: 500;
}

.btn {
    padding: 0.375rem 0.75rem;
}

.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

.btn-outline-danger {
    color: #dc3545;
    border-color: #dc3545;
}

.btn-outline-danger:hover {
    background-color: #dc3545;
    color: white;
}

/* Fixed table height */
table tbody {
    display: block;
    height: 300px;
    overflow-y: auto;
}

table thead, table tbody tr {
    display: table;
    width: 100%;
    table-layout: fixed;
}

/* Empty rows styling */
tbody tr td:empty::after {
    content: "";
}

/* Waste input styling */
#waste_percentage:read-only {
    background-color: #e9ecef;
    cursor: not-allowed;
}

#waste_amount_display {
    background-color: #f8f9fa !important;
}

/* Pagination in table footer */
tfoot td {
    background-color: #f8f9fa !important;
}

.btn-group-sm .btn {
    padding: 0.15rem 0.4rem;
    font-size: 0.75rem;
}

/* Opening balance status icons */
.text-success {
    color: #28a745 !important;
}

.text-info {
    color: #17a2b8 !important;
}

.text-warning {
    color: #ffc107 !important;
}

/* Print specific styles */
@media print {
    .btn, .card-header .badge, #waste_percentage, .input-group, tfoot .btn-group, 
    .alert {
        display: none !important;
    }
    
    .card {
        border: 1px solid #000 !important;
    }
    
    tfoot td {
        background-color: #fff !important;
    }
    
    table tbody {
        height: auto !important;
        overflow: visible !important;
    }
}

/* Mobile responsive */
@media (max-width: 1200px) {
    .d-flex.align-items-center.gap-2 {
        flex-wrap: wrap;
        justify-content: flex-end;
    }
    
    .input-group.input-group-sm {
        width: 200px;
    }
}

@media (max-width: 992px) {
    .d-flex.align-items-center.gap-2 {
        flex-direction: column;
        align-items: flex-end;
        gap: 0.5rem;
    }
    
    .input-group.input-group-sm {
        width: 100%;
        max-width: 250px;
    }
    
    table {
        font-size: 0.75rem;
    }
    
    /* Adjust pagination buttons for small screens */
    .btn-group-sm .btn {
        padding: 0.1rem 0.3rem;
        font-size: 0.65rem;
    }
}

@media (max-width: 768px) {
    .d-flex.justify-content-between.align-items-center {
        flex-direction: column;
        align-items: stretch;
        gap: 1rem;
    }
    
    .table-sm th,
    .table-sm td {
        padding: 0.25rem;
        font-size: 0.7rem;
    }
    
    /* Pagination adjustments for mobile */
    tfoot .btn-group-sm {
        flex-wrap: wrap;
        justify-content: center;
    }
    
    tfoot .btn-group-sm .btn {
        margin: 0.1rem;
    }
    
    tfoot small.text-muted {
        text-align: center;
        display: block;
        margin-top: 0.5rem;
    }
}
</style>

<?php include "include/footer.php"; ?>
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
            <h1 class="page-header-title font-weight-light mb-0 d-flex align-items-center">
              <div class="page-header-icon"><i data-feather="file-text"></i></div>
              <span>PAYMENT CHECK SUMMARY REPORT</span>
            </h1>
          </div>
        </div>
      </div>

      <div class="container-fluid mt-2 p-0 p-md-2">
        <!-- Report Filters Card - Redesigned -->
        <div class="card shadow-sm mb-3">
          <div class="card-header bg-light py-2">
            <h6 class="mb-0"><i class="fas fa-filter mr-2"></i>Report Filters</h6>
          </div>
          <div class="card-body p-3">
            <form method="get" action="<?php echo site_url('payment_check'); ?>" id="reportForm" class="form-horizontal">
              <!-- Row 1: Check Type and Customer -->
              <div class="form-group row mb-2">
                <label class="col-md-2 col-form-label col-form-label-sm text-right font-weight-bold">Check Type *</label>
                <div class="col-md-4">
                  <select class="form-control form-control-sm" name="check_type" id="checkType" required>
                    <option value="issue" <?php echo ($filters['check_type'] == 'issue') ? 'selected' : ''; ?>>Issue Check</option>
                    <option value="receive" <?php echo ($filters['check_type'] == 'receive') ? 'selected' : ''; ?>>Receive Check</option>
                    <option value="both" <?php echo ($filters['check_type'] == 'both') ? 'selected' : ''; ?>>Issue + Receive (All Summary)</option>
                  </select>
                </div>
                
                <!-- Material Type (Only for Issue Check) -->
                <div class="col-md-2 text-right font-weight-bold" id="materialTypeLabel" style="display: <?php echo ($filters['check_type'] == 'issue') ? 'block' : 'none'; ?>">
                  <label class="col-form-label col-form-label-sm">Material Type</label>
                </div>
                <div class="col-md-4" id="materialTypeSection" style="display: <?php echo ($filters['check_type'] == 'issue') ? 'flex' : 'none'; ?>">
                  <select class="form-control form-control-sm" name="material_type" id="materialType">
                    <option value="all" <?php echo ($filters['material_type'] == 'all') ? 'selected' : ''; ?>>All Materials</option>
                    <option value="strips" <?php echo ($filters['material_type'] == 'strips') ? 'selected' : ''; ?>>Strips</option>
                    <option value="logs" <?php echo ($filters['material_type'] == 'logs') ? 'selected' : ''; ?>>Logs</option>
                  </select>
                </div>
                
                <!-- Customer (Only for Receive Check) -->
                <div class="col-md-2 text-right font-weight-bold" id="customerLabel" style="display: <?php echo ($filters['check_type'] == 'receive') ? 'block' : 'none'; ?>">
                  <label class="col-form-label col-form-label-sm">Customer</label>
                </div>
                <div class="col-md-4" id="customerSection" style="display: <?php echo ($filters['check_type'] == 'receive') ? 'flex' : 'none'; ?>">
                  <select class="form-control form-control-sm" name="customer_id" id="customerId">
                    <option value="">All Customers</option>
                    <?php foreach ($customers as $customer): ?>
                      <option value="<?php echo $customer->id; ?>" 
                        <?php echo ($filters['customer_id'] == $customer->id) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($customer->customer_code . ' - ' . $customer->customer_name); ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
              
              <!-- Row 2: Payment Method and Dates -->
              <div class="form-group row mb-2">
                <label class="col-md-2 col-form-label col-form-label-sm text-right font-weight-bold">Payment Method</label>
                <div class="col-md-4">
                  <select class="form-control form-control-sm" name="payment_method">
                    <option value="all">All Methods</option>
                    <?php foreach ($payment_methods as $method): ?>
                      <option value="<?php echo $method; ?>" 
                        <?php echo ($filters['payment_method'] == $method) ? 'selected' : ''; ?>>
                        <?php echo $method; ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                
                <label class="col-md-2 col-form-label col-form-label-sm text-right font-weight-bold">From Date</label>
                <div class="col-md-4">
                  <input type="date" class="form-control form-control-sm" name="start_date" 
                         value="<?php echo $filters['start_date']; ?>" required>
                </div>
              </div>
              
              <!-- Row 3: To Date and Action Buttons -->
              <div class="form-group row mb-0">
                <label class="col-md-2 col-form-label col-form-label-sm text-right font-weight-bold">To Date</label>
                <div class="col-md-4">
                  <input type="date" class="form-control form-control-sm" name="end_date" 
                         value="<?php echo $filters['end_date']; ?>" required>
                </div>
                
                <div class="col-md-6 text-right">
                  <button type="submit" class="btn btn-primary btn-sm mr-2">
                    <i class="fas fa-search mr-1"></i> Apply Filter
                  </button>
                  <button type="button" class="btn btn-outline-secondary btn-sm" onclick="resetFilters()">
                    <i class="fas fa-redo mr-1"></i> Clear Filter
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>

        <!-- Report Content -->
        <div class="card shadow-sm">
          <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center">
            <h6 class="mb-0">
              <i class="fas fa-file-alt mr-2"></i>
              <?php
                $report_title = '';
                switch($filters['check_type']) {
                  case 'issue':
                    $material_text = '';
                    if ($filters['material_type'] == 'strips') $material_text = ' - STRIPS';
                    if ($filters['material_type'] == 'logs') $material_text = ' - LOGS';
                    $report_title = 'ISSUE CHECK DETAILS' . $material_text;
                    break;
                  case 'receive':
                    $report_title = 'RECEIVE CHECK DETAILS';
                    if (isset($selected_customer)) {
                      $report_title .= ' - ' . $selected_customer->customer_code . ' ' . $selected_customer->customer_name;
                    }
                    break;
                  case 'both':
                    $report_title = 'ISSUE & RECEIVE CHECK SUMMARY';
                    break;
                }
                echo $report_title;
              ?>
            </h6>
            <div>
              <button class="btn btn-success btn-sm mr-2" onclick="printReport()">
                <i class="fas fa-print mr-1"></i> Print Report
              </button>
              <button class="btn btn-info btn-sm" onclick="exportExcel()">
                <i class="fas fa-file-excel mr-1"></i> Export Excel
              </button>
            </div>
          </div>
          
          <div class="card-body p-2">
            <!-- Period Display -->
            <div class="alert alert-info py-2 mb-3">
              <div class="d-flex justify-content-between align-items-center">
                <span><strong>Period:</strong> <?php echo date('m/d/Y', strtotime($filters['start_date'])); ?> to <?php echo date('m/d/Y', strtotime($filters['end_date'])); ?></span>
                <span><strong>Generated:</strong> <?php echo date('m/d/Y H:i:s'); ?></span>
              </div>
            </div>

            <?php if ($filters['check_type'] == 'issue'): ?>
              <!-- ISSUE CHECK REPORT with Pagination -->
              <?php 
                // Pagination for issue data - CHANGED TO 15 ROWS PER PAGE
                $issue_items_per_page = 15; // Changed from 10 to 15
                $issue_total_items = count($issue_data);
                $issue_total_pages = ceil($issue_total_items / $issue_items_per_page);
                $issue_current_page = isset($_GET['issue_page']) ? max(1, intval($_GET['issue_page'])) : 1;
                $issue_start_index = ($issue_current_page - 1) * $issue_items_per_page;
                $issue_paginated_data = array_slice($issue_data, $issue_start_index, $issue_items_per_page);
              ?>
              
              <div class="table-responsive">
                <table class="table table-bordered table-sm table-hover">
                  <thead class="thead-light">
                    <tr>
                      <th>Issue No</th>
                      <th>Issue Date</th>
                      <th>Ref No</th>
                      <th>Material Type</th>
                      <th>Payment Mode</th>
                      <th class="text-right">Amount (LKR)</th>
                      <th>Checked By</th>
                      <th>Remarks</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (!empty($issue_paginated_data)): ?>
                      <?php foreach ($issue_paginated_data as $item): ?>
                        <tr>
                          <td><span class="badge badge-light"><?php echo $item->issue_no; ?></span></td>
                          <td><?php echo date('m/d/Y', strtotime($item->issue_date)); ?></td>
                          <td><?php echo $item->ref_no; ?></td>
                          <td><span class="badge badge-info"><?php echo $item->material_type; ?></span></td>
                          <td><span class="badge badge-secondary"><?php echo $item->payment_method; ?></span></td>
                          <td class="text-right font-weight-bold"><?php echo number_format($item->payment_amount, 2); ?></td>
                          <td><?php echo $item->checked_by ?: '-'; ?></td>
                          <td class="small"><?php echo $item->remarks ?: '-'; ?></td>
                        </tr>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <tr>
                        <td colspan="8" class="text-center text-muted py-3">No issue payments found for the selected period</td>
                      </tr>
                    <?php endif; ?>
                  </tbody>
                  <tfoot class="bg-light">
                    <tr>
                      <td colspan="5" class="text-right font-weight-bold">TOTAL ISSUE CHECK AMOUNT:</td>
                      <td class="text-right font-weight-bold text-success">
                        Rs. <?php echo isset($issue_total) ? number_format($issue_total, 2) : '0.00'; ?>
                      </td>
                      <td colspan="2"></td>
                    </tr>
                  </tfoot>
                </table>
              </div>
              
              <!-- Issue Pagination -->
              <?php if ($issue_total_pages > 1): ?>
                <nav aria-label="Issue pagination">
                  <ul class="pagination pagination-sm justify-content-center">
                    <?php if ($issue_current_page > 1): ?>
                      <li class="page-item">
                        <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['issue_page' => 1])); ?>" aria-label="First">
                          <span aria-hidden="true">&laquo;&laquo;</span>
                        </a>
                      </li>
                      <li class="page-item">
                        <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['issue_page' => $issue_current_page - 1])); ?>" aria-label="Previous">
                          <span aria-hidden="true">&laquo;</span>
                        </a>
                      </li>
                    <?php endif; ?>
                    
                    <?php
                    // Show page numbers with ellipsis
                    $start_page = max(1, $issue_current_page - 2);
                    $end_page = min($issue_total_pages, $issue_current_page + 2);
                    
                    if ($start_page > 1) {
                      echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    }
                    
                    for ($i = $start_page; $i <= $end_page; $i++):
                    ?>
                      <li class="page-item <?php echo ($i == $issue_current_page) ? 'active' : ''; ?>">
                        <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['issue_page' => $i])); ?>">
                          <?php echo $i; ?>
                        </a>
                      </li>
                    <?php endfor; ?>
                    
                    if ($end_page < $issue_total_pages) {
                      echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    }
                    ?>
                    
                    <?php if ($issue_current_page < $issue_total_pages): ?>
                      <li class="page-item">
                        <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['issue_page' => $issue_current_page + 1])); ?>" aria-label="Next">
                          <span aria-hidden="true">&raquo;</span>
                        </a>
                      </li>
                      <li class="page-item">
                        <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['issue_page' => $issue_total_pages])); ?>" aria-label="Last">
                          <span aria-hidden="true">&raquo;&raquo;</span>
                        </a>
                      </li>
                    <?php endif; ?>
                  </ul>
                </nav>
                <div class="text-center text-muted small">
                  Page <?php echo $issue_current_page; ?> of <?php echo $issue_total_pages; ?> | 
                  Showing <?php echo $issue_start_index + 1; ?> to <?php echo min($issue_start_index + $issue_items_per_page, $issue_total_items); ?> of <?php echo $issue_total_items; ?> entries (15 per page)
                </div>
              <?php endif; ?>
              
            <?php elseif ($filters['check_type'] == 'receive'): ?>
              <!-- RECEIVE CHECK REPORT with Pagination -->
              <?php 
                // Pagination for receive data - CHANGED TO 15 ROWS PER PAGE
                $receive_items_per_page = 15; // Changed from 10 to 15
                $receive_total_items = count($receive_data);
                $receive_total_pages = ceil($receive_total_items / $receive_items_per_page);
                $receive_current_page = isset($_GET['receive_page']) ? max(1, intval($_GET['receive_page'])) : 1;
                $receive_start_index = ($receive_current_page - 1) * $receive_items_per_page;
                $receive_paginated_data = array_slice($receive_data, $receive_start_index, $receive_items_per_page);
              ?>
              
              <div class="table-responsive">
                <table class="table table-bordered table-sm table-hover">
                  <thead class="thead-light">
                    <tr>
                      <th>Receive No</th>
                      <th>Receive Date</th>
                      <th>Ref No</th>
                      <th>Customer</th>
                      <th>Payment Mode</th>
                      <th class="text-right">Amount (LKR)</th>
                      <th>Checked By</th>
                      <th>Remarks</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (!empty($receive_paginated_data)): ?>
                      <?php foreach ($receive_paginated_data as $item): ?>
                        <tr>
                          <td><span class="badge badge-light"><?php echo $item->receive_no; ?></span></td>
                          <td><?php echo date('m/d/Y', strtotime($item->receive_date)); ?></td>
                          <td><?php echo $item->ref_no; ?></td>
                          <td><?php echo $item->customer_name; ?></td>
                          <td><span class="badge badge-secondary"><?php echo $item->payment_method; ?></span></td>
                          <td class="text-right font-weight-bold"><?php echo number_format($item->payment_amount, 2); ?></td>
                          <td><?php echo $item->checked_by ?: '-'; ?></td>
                          <td class="small"><?php echo $item->remarks ?: '-'; ?></td>
                        </tr>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <tr>
                        <td colspan="8" class="text-center text-muted py-3">No receive payments found for the selected period</td>
                      </tr>
                    <?php endif; ?>
                  </tbody>
                  <tfoot class="bg-light">
                    <tr>
                      <td colspan="5" class="text-right font-weight-bold">TOTAL RECEIVE CHECK AMOUNT:</td>
                      <td class="text-right font-weight-bold text-success">
                        Rs. <?php echo isset($receive_total) ? number_format($receive_total, 2) : '0.00'; ?>
                      </td>
                      <td colspan="2"></td>
                    </tr>
                  </tfoot>
                </table>
              </div>
              
              <!-- Receive Pagination -->
              <?php if ($receive_total_pages > 1): ?>
                <nav aria-label="Receive pagination">
                  <ul class="pagination pagination-sm justify-content-center">
                    <?php if ($receive_current_page > 1): ?>
                      <li class="page-item">
                        <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['receive_page' => 1])); ?>" aria-label="First">
                          <span aria-hidden="true">&laquo;&laquo;</span>
                        </a>
                      </li>
                      <li class="page-item">
                        <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['receive_page' => $receive_current_page - 1])); ?>" aria-label="Previous">
                          <span aria-hidden="true">&laquo;</span>
                        </a>
                      </li>
                    <?php endif; ?>
                    
                    <?php
                    // Show page numbers with ellipsis
                    $start_page = max(1, $receive_current_page - 2);
                    $end_page = min($receive_total_pages, $receive_current_page + 2);
                    
                    if ($start_page > 1) {
                      echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    }
                    
                    for ($i = $start_page; $i <= $end_page; $i++):
                    ?>
                      <li class="page-item <?php echo ($i == $receive_current_page) ? 'active' : ''; ?>">
                        <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['receive_page' => $i])); ?>">
                          <?php echo $i; ?>
                        </a>
                      </li>
                    <?php endfor; ?>
                    
                    if ($end_page < $receive_total_pages) {
                      echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    }
                    ?>
                    
                    <?php if ($receive_current_page < $receive_total_pages): ?>
                      <li class="page-item">
                        <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['receive_page' => $receive_current_page + 1])); ?>" aria-label="Next">
                          <span aria-hidden="true">&raquo;</span>
                        </a>
                      </li>
                      <li class="page-item">
                        <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['receive_page' => $receive_total_pages])); ?>" aria-label="Last">
                          <span aria-hidden="true">&raquo;&raquo;</span>
                        </a>
                      </li>
                    <?php endif; ?>
                  </ul>
                </nav>
                <div class="text-center text-muted small">
                  Page <?php echo $receive_current_page; ?> of <?php echo $receive_total_pages; ?> | 
                  Showing <?php echo $receive_start_index + 1; ?> to <?php echo min($receive_start_index + $receive_items_per_page, $receive_total_items); ?> of <?php echo $receive_total_items; ?> entries (15 per page)
                </div>
              <?php endif; ?>
              
            <?php elseif ($filters['check_type'] == 'both'): ?>
              <!-- ISSUE & RECEIVE SUMMARY REPORT -->
              <div class="row">
                <!-- ISSUE SUMMARY with Pagination -->
                <?php 
                  // Pagination for issue data in combined view - CHANGED TO 15 ROWS PER PAGE
                  $combined_issue_items_per_page = 15; // Changed from 5 to 15
                  $combined_issue_total_items = count($issue_data);
                  $combined_issue_total_pages = ceil($combined_issue_total_items / $combined_issue_items_per_page);
                  $combined_issue_current_page = isset($_GET['combined_issue_page']) ? max(1, intval($_GET['combined_issue_page'])) : 1;
                  $combined_issue_start_index = ($combined_issue_current_page - 1) * $combined_issue_items_per_page;
                  $combined_issue_paginated_data = array_slice($issue_data, $combined_issue_start_index, $combined_issue_items_per_page);
                ?>
                
                <div class="col-md-6 mb-4">
                  <div class="card h-100">
                    <div class="card-header bg-warning text-white py-2">
                      <h6 class="mb-0"><i class="fas fa-arrow-up mr-2"></i>ISSUE CHECK SUMMARY</h6>
                    </div>
                    <div class="card-body p-2 d-flex flex-column">
                      <div class="table-responsive flex-grow-1" style="max-height: 450px; overflow-y: auto;">
                        <table class="table table-sm table-hover mb-0">
                          <thead>
                            <tr class="bg-light">
                              <th>Issue No</th>
                              <th>Date</th>
                              <th class="text-right">Amount (LKR)</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php if (!empty($combined_issue_paginated_data)): ?>
                              <?php foreach ($combined_issue_paginated_data as $item): ?>
                                <tr>
                                  <td class="small"><?php echo $item->issue_no; ?></td>
                                  <td class="small"><?php echo date('m/d/Y', strtotime($item->issue_date)); ?></td>
                                  <td class="text-right small"><?php echo number_format($item->payment_amount, 2); ?></td>
                                </tr>
                              <?php endforeach; ?>
                            <?php else: ?>
                              <tr>
                                <td colspan="3" class="text-center text-muted py-2">No issue payments</td>
                              </tr>
                            <?php endif; ?>
                          </tbody>
                        </table>
                      </div>
                      
                      <!-- Issue Pagination for Combined View -->
                      <?php if ($combined_issue_total_pages > 1): ?>
                        <nav aria-label="Combined issue pagination" class="mt-2">
                          <ul class="pagination pagination-xs justify-content-center mb-1">
                            <?php if ($combined_issue_current_page > 1): ?>
                              <li class="page-item">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['combined_issue_page' => 1])); ?>" aria-label="First">
                                  <span aria-hidden="true">&laquo;</span>
                                </a>
                              </li>
                            <?php endif; ?>
                            
                            <?php for ($i = max(1, $combined_issue_current_page - 2); $i <= min($combined_issue_total_pages, $combined_issue_current_page + 2); $i++): ?>
                              <li class="page-item <?php echo ($i == $combined_issue_current_page) ? 'active' : ''; ?>">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['combined_issue_page' => $i])); ?>">
                                  <?php echo $i; ?>
                                </a>
                              </li>
                            <?php endfor; ?>
                            
                            <?php if ($combined_issue_current_page < $combined_issue_total_pages): ?>
                              <li class="page-item">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['combined_issue_page' => $combined_issue_total_pages])); ?>" aria-label="Last">
                                  <span aria-hidden="true">&raquo;</span>
                                </a>
                              </li>
                            <?php endif; ?>
                          </ul>
                        </nav>
                      <?php endif; ?>
                      
                      <!-- Issue Total -->
                      <div class="mt-2 pt-2 border-top">
                        <div class="d-flex justify-content-between align-items-center">
                          <span class="font-weight-bold">TOTAL ISSUE:</span>
                          <span class="font-weight-bold text-danger">
                            Rs. <?php echo isset($issue_total) ? number_format($issue_total, 2) : '0.00'; ?>
                          </span>
                        </div>
                        <?php if ($combined_issue_total_items > 0): ?>
                          <div class="text-muted small text-center">
                            Page <?php echo $combined_issue_current_page; ?> of <?php echo $combined_issue_total_pages; ?> | 
                            Showing <?php echo $combined_issue_start_index + 1; ?>-<?php echo min($combined_issue_start_index + $combined_issue_items_per_page, $combined_issue_total_items); ?> of <?php echo $combined_issue_total_items; ?> entries (15 per page)
                          </div>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                </div>
                
                <!-- RECEIVE SUMMARY with Pagination -->
                <?php 
                  // Pagination for receive data in combined view - CHANGED TO 15 ROWS PER PAGE
                  $combined_receive_items_per_page = 15; // Changed from 5 to 15
                  $combined_receive_total_items = count($receive_data);
                  $combined_receive_total_pages = ceil($combined_receive_total_items / $combined_receive_items_per_page);
                  $combined_receive_current_page = isset($_GET['combined_receive_page']) ? max(1, intval($_GET['combined_receive_page'])) : 1;
                  $combined_receive_start_index = ($combined_receive_current_page - 1) * $combined_receive_items_per_page;
                  $combined_receive_paginated_data = array_slice($receive_data, $combined_receive_start_index, $combined_receive_items_per_page);
                ?>
                
                <div class="col-md-6 mb-4">
                  <div class="card h-100">
                    <div class="card-header bg-success text-white py-2">
                      <h6 class="mb-0"><i class="fas fa-arrow-down mr-2"></i>RECEIVE CHECK SUMMARY</h6>
                    </div>
                    <div class="card-body p-2 d-flex flex-column">
                      <div class="table-responsive flex-grow-1" style="max-height: 450px; overflow-y: auto;">
                        <table class="table table-sm table-hover mb-0">
                          <thead>
                            <tr class="bg-light">
                              <th>Receive No</th>
                              <th>Date</th>
                              <th class="text-right">Amount (LKR)</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php if (!empty($combined_receive_paginated_data)): ?>
                              <?php foreach ($combined_receive_paginated_data as $item): ?>
                                <tr>
                                  <td class="small"><?php echo $item->receive_no; ?></td>
                                  <td class="small"><?php echo date('m/d/Y', strtotime($item->receive_date)); ?></td>
                                  <td class="text-right small"><?php echo number_format($item->payment_amount, 2); ?></td>
                                </tr>
                              <?php endforeach; ?>
                            <?php else: ?>
                              <tr>
                                <td colspan="3" class="text-center text-muted py-2">No receive payments</td>
                              </tr>
                            <?php endif; ?>
                          </tbody>
                        </table>
                      </div>
                      
                      <!-- Receive Pagination for Combined View -->
                      <?php if ($combined_receive_total_pages > 1): ?>
                        <nav aria-label="Combined receive pagination" class="mt-2">
                          <ul class="pagination pagination-xs justify-content-center mb-1">
                            <?php if ($combined_receive_current_page > 1): ?>
                              <li class="page-item">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['combined_receive_page' => 1])); ?>" aria-label="First">
                                  <span aria-hidden="true">&laquo;</span>
                                </a>
                              </li>
                            <?php endif; ?>
                            
                            <?php for ($i = max(1, $combined_receive_current_page - 2); $i <= min($combined_receive_total_pages, $combined_receive_current_page + 2); $i++): ?>
                              <li class="page-item <?php echo ($i == $combined_receive_current_page) ? 'active' : ''; ?>">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['combined_receive_page' => $i])); ?>">
                                  <?php echo $i; ?>
                                </a>
                              </li>
                            <?php endfor; ?>
                            
                            <?php if ($combined_receive_current_page < $combined_receive_total_pages): ?>
                              <li class="page-item">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['combined_receive_page' => $combined_receive_total_pages])); ?>" aria-label="Last">
                                  <span aria-hidden="true">&raquo;</span>
                                </a>
                              </li>
                            <?php endif; ?>
                          </ul>
                        </nav>
                      <?php endif; ?>
                      
                      <!-- Receive Total -->
                      <div class="mt-2 pt-2 border-top">
                        <div class="d-flex justify-content-between align-items-center">
                          <span class="font-weight-bold">TOTAL RECEIVE:</span>
                          <span class="font-weight-bold text-success">
                            Rs. <?php echo isset($receive_total) ? number_format($receive_total, 2) : '0.00'; ?>
                          </span>
                        </div>
                        <?php if ($combined_receive_total_items > 0): ?>
                          <div class="text-muted small text-center">
                            Page <?php echo $combined_receive_current_page; ?> of <?php echo $combined_receive_total_pages; ?> | 
                            Showing <?php echo $combined_receive_start_index + 1; ?>-<?php echo min($combined_receive_start_index + $combined_receive_items_per_page, $combined_receive_total_items); ?> of <?php echo $combined_receive_total_items; ?> entries (15 per page)
                          </div>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              
              <!-- SUMMARY STATISTICS -->
              <div class="card mt-3">
                <div class="card-header bg-primary text-white py-2">
                  <h6 class="mb-0"><i class="fas fa-chart-bar mr-2"></i>CASH FLOW SUMMARY</h6>
                </div>
                <div class="card-body p-2">
                  <div class="row text-center">
                    <div class="col-md-3">
                      <div class="border rounded p-2 bg-light">
                        <small class="text-muted d-block">Total Issue</small>
                        <h4 class="font-weight-bold text-danger mb-0">
                          Rs. <?php echo isset($issue_total) ? number_format($issue_total, 2) : '0.00'; ?>
                        </h4>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="border rounded p-2 bg-light">
                        <small class="text-muted d-block">Total Receive</small>
                        <h4 class="font-weight-bold text-success mb-0">
                          Rs. <?php echo isset($receive_total) ? number_format($receive_total, 2) : '0.00'; ?>
                        </h4>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="border rounded p-2 bg-light">
                        <small class="text-muted d-block">Net Cash Flow</small>
                        <h4 class="font-weight-bold <?php echo ((isset($receive_total) - isset($issue_total)) >= 0) ? 'text-success' : 'text-danger'; ?> mb-0">
                          Rs. <?php echo number_format((isset($receive_total) ? $receive_total : 0) - (isset($issue_total) ? $issue_total : 0), 2); ?>
                        </h4>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="border rounded p-2 bg-light">
                        <small class="text-muted d-block">Period</small>
                        <h6 class="font-weight-bold mb-0">
                          <?php echo date('m/d/Y', strtotime($filters['start_date'])); ?> to <?php echo date('m/d/Y', strtotime($filters['end_date'])); ?>
                        </h6>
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
    $('#checkType').on('change', function() {
        const checkType = $(this).val();
        
        // Show/hide Material Type section
        if (checkType === 'issue') {
            $('#materialTypeLabel').show();
            $('#materialTypeSection').show();
            $('#materialType').prop('disabled', false);
            
            $('#customerLabel').hide();
            $('#customerSection').hide();
            $('#customerId').prop('disabled', true);
        } else if (checkType === 'receive') {
            $('#materialTypeLabel').hide();
            $('#materialTypeSection').hide();
            $('#materialType').prop('disabled', true);
            
            $('#customerLabel').show();
            $('#customerSection').show();
            $('#customerId').prop('disabled', false);
        } else {
            $('#materialTypeLabel').hide();
            $('#materialTypeSection').hide();
            $('#materialType').prop('disabled', true);
            
            $('#customerLabel').hide();
            $('#customerSection').hide();
            $('#customerId').prop('disabled', true);
        }
    });
});

function resetFilters() {
    // Set default dates
    const today = new Date().toISOString().split('T')[0];
    const thirtyDaysAgo = new Date();
    thirtyDaysAgo.setDate(thirtyDaysAgo.getDate() - 30);
    const defaultStart = thirtyDaysAgo.toISOString().split('T')[0];
    
    // Reset form values
    $('#checkType').val('issue');
    $('#materialType').val('all');
    $('#customerId').val('');
    $('select[name="payment_method"]').val('all');
    $('input[name="start_date"]').val(defaultStart);
    $('input[name="end_date"]').val(today);
    
    // Trigger change to update UI
    $('#checkType').trigger('change');
}

function printReport() {
    const form = $('#reportForm');
    const url = '<?php echo site_url("payment_check/print_report"); ?>?' + form.serialize();
    window.open(url, '_blank');
}

function exportExcel() {
    const form = $('#reportForm');
    const url = '<?php echo site_url("payment_check/export_excel"); ?>?' + form.serialize();
    window.location.href = url;
}

// Set default dates if not set
$(function() {
    if (!$('input[name="start_date"]').val()) {
        const thirtyDaysAgo = new Date();
        thirtyDaysAgo.setDate(thirtyDaysAgo.getDate() - 30);
        $('input[name="start_date"]').val(thirtyDaysAgo.toISOString().split('T')[0]);
    }
    
    if (!$('input[name="end_date"]').val()) {
        const today = new Date().toISOString().split('T')[0];
        $('input[name="end_date"]').val(today);
    }
});
</script>

<style>
/* Custom styles for the report */
.card-header h6 {
    font-size: 0.9rem;
    font-weight: 600;
}

.table th {
    font-size: 0.8rem;
    font-weight: 600;
    background-color: #f8f9fa;
    white-space: nowrap;
}

.table td {
    font-size: 0.8rem;
    vertical-align: middle;
}

.table tfoot {
    background-color: #f8f9fa;
    font-weight: bold;
}

.badge-light {
    background-color: #f0f0f0;
    color: #333;
    font-weight: normal;
}

.badge-info {
    background-color: #17a2b8;
}

.badge-secondary {
    background-color: #6c757d;
}

.text-danger {
    color: #dc3545 !important;
}

.text-success {
    color: #28a745 !important;
}

/* Summary cards */
.border.rounded {
    transition: all 0.3s ease;
}

.border.rounded:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

/* Form styling */
.form-horizontal .form-group {
    margin-bottom: 0.5rem;
}

.form-horizontal .col-form-label-sm {
    padding-top: calc(0.25rem + 1px);
    padding-bottom: calc(0.25rem + 1px);
}

/* Pagination styling */
.pagination-xs .page-link {
    padding: 0.15rem 0.3rem;
    font-size: 0.7rem;
}

.pagination-sm .page-link {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
}

.page-item.active .page-link {
    background-color: #007bff;
    border-color: #007bff;
}

/* Table hover */
.table-hover tbody tr:hover {
    background-color: rgba(0, 0, 0, 0.04);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .form-horizontal .col-form-label {
        text-align: left !important;
        padding-bottom: 0.25rem;
    }
    
    .table-responsive {
        font-size: 0.75rem;
    }
    
    .table th, .table td {
        padding: 0.3rem;
    }
    
    .card-body {
        padding: 0.5rem;
    }
    
    .col-md-6 {
        margin-bottom: 1rem !important;
    }
}

/* Alert styling */
.alert-info {
    background-color: #d1ecf1;
    border-color: #bee5eb;
    color: #0c5460;
}

/* Button spacing */
.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
}

.btn-sm i {
    font-size: 0.7rem;
}

/* Scrollable table for combined view */
.table-responsive {
    scrollbar-width: thin;
    scrollbar-color: #c1c1c1 #f1f1f1;
}

.table-responsive::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}

.table-responsive::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.table-responsive::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.table-responsive::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}
</style>

<?php include "include/footer.php"; ?>
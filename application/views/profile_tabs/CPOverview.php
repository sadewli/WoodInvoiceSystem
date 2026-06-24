<div class="row">
    <!-- Left Column - Customer Details -->
    <div class="col-md-4">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-info-circle mr-2"></i>Customer Details</h6>
            </div>
            <div class="card-body">
                <div class="customer-details">
                    <div class="detail-item mb-3">
                        <small class="text-muted d-block">Customer Code</small>
                        <strong><?php echo htmlspecialchars($customer->customer_code); ?></strong>
                    </div>
                    <div class="detail-item mb-3">
                        <small class="text-muted d-block">Contact Person</small>
                        <strong><?php echo htmlspecialchars($customer->contact_person ?: 'Not specified'); ?></strong>
                    </div>
                    <div class="detail-item mb-3">
                        <small class="text-muted d-block">Phone Number</small>
                        <strong><?php echo htmlspecialchars($customer->phone ?: 'Not specified'); ?></strong>
                    </div>
                    <div class="detail-item mb-3">
                        <small class="text-muted d-block">Status</small>
                        <span class="badge <?php echo $customer->status == 1 ? 'badge-success' : 'badge-danger'; ?>">
                            <?php echo $customer->status == 1 ? 'Active' : 'Inactive'; ?>
                        </span>
                    </div>
                    <div class="detail-item mb-3">
                        <small class="text-muted d-block">Registered Date</small>
                        <strong><?php echo date('d M Y', strtotime($customer->insertdatetime)); ?></strong>
                    </div>
                    <div class="detail-item">
                        <small class="text-muted d-block">Last Updated</small>
                        <strong><?php echo $customer->updatedatetime ? date('d M Y H:i', strtotime($customer->updatedatetime)) : 'Never'; ?></strong>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Address Card -->
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-map-marker-alt mr-2"></i>Address</h6>
            </div>
            <div class="card-body">
                <p class="mb-0"><?php echo nl2br(htmlspecialchars($customer->address ?: 'No address specified')); ?></p>
            </div>
        </div>
        
        <!-- Notes Card -->
        <?php if(!empty($customer->note)): ?>
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-sticky-note mr-2"></i>Notes</h6>
            </div>
            <div class="card-body">
                <p class="mb-0"><?php echo nl2br(htmlspecialchars($customer->note)); ?></p>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Right Column - Summary Stats -->
    <div class="col-md-8">
        <!-- Summary Cards -->
        <div class="row mb-3">
            <div class="col-md-2 col-6 mb-3">
                <div class="card border-left-primary shadow-sm h-100">
                    <div class="card-body py-3">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Inquiries
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalInquiries">0</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-question-circle fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
                <div class="card border-left-info shadow-sm h-100">
                    <div class="card-body py-3">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Quotations
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalQuotations">0</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-file-invoice-dollar fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
                <div class="card border-left-warning shadow-sm h-100">
                    <div class="card-body py-3">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Orders
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalOrders">0</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
                <div class="card border-left-success shadow-sm h-100">
                    <div class="card-body py-3">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Dispatches
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalDispatches">0</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-truck fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
                <div class="card border-left-purple shadow-sm h-100">
                    <div class="card-body py-3">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-purple text-uppercase mb-1">
                                    Invoices
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalInvoices">0</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-file-invoice fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
                <div class="card border-left-danger shadow-sm h-100">
                    <div class="card-body py-3">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                    Outstanding
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="outstandingAmount">LKR 0.00</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Activity Chart -->
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="fas fa-chart-bar mr-2"></i>Monthly Activity</h6>
                <select class="form-control form-control-sm" style="width: auto;" id="activityYear" onchange="loadMonthlyActivity(<?php echo $customer_id; ?>)">
                    <?php
                    $currentYear = date('Y');
                    for ($year = $currentYear; $year >= 2020; $year--) {
                        $selected = $year == $currentYear ? 'selected' : '';
                        echo "<option value='$year' $selected>$year</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="activityChart" height="200"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Recent Activity -->
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-history mr-2"></i>Recent Activity</h6>
            </div>
            <div class="card-body">
                <div class="activity-timeline" id="recentActivity">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        <p class="text-muted mt-2">Loading recent activity...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
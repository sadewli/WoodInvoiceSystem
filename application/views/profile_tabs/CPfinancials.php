<div class="row">
    <div class="col-md-8">
        <!-- Invoices -->
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-file-invoice mr-2"></i>Invoices</h6>
            </div>
            <div class="card-body">
                <!-- Search Bar -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <div class="input-group">
                            <input type="text" class="form-control" id="invoicesSearch" placeholder="Search invoices...">
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button" onclick="loadInvoicesTable()">
                                    <i class="fas fa-search"></i>
                                </button>
                                <button class="btn btn-outline-secondary" type="button" onclick="clearInvoicesSearch()">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8 text-right">
                        <div class="btn-group">
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="loadInvoicesTable()">
                                <i class="fas fa-sync-alt mr-1"></i> Refresh
                            </button>
                            <a href="<?php echo base_url(); ?>invoice/create/<?php echo $customer_id; ?>" 
                               class="btn btn-primary btn-sm">
                                <i class="fas fa-plus mr-1"></i> New Invoice
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- DataTable -->
                <div class="table-responsive">
                    <table class="table table-hover table-bordered" id="invoicesTable" style="width:100%">
                        <thead class="thead-light">
                            <tr>
                                <th>Invoice No</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Paid</th>
                                <th>Balance</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Data will be loaded via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Transactions -->
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-exchange-alt mr-2"></i>Payment Transactions</h6>
            </div>
            <div class="card-body">
                <!-- Search Bar -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <div class="input-group">
                            <input type="text" class="form-control" id="transactionsSearch" placeholder="Search transactions...">
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button" onclick="loadTransactionsTable()">
                                    <i class="fas fa-search"></i>
                                </button>
                                <button class="btn btn-outline-secondary" type="button" onclick="clearTransactionsSearch()">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8 text-right">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="loadTransactionsTable()">
                            <i class="fas fa-sync-alt mr-1"></i> Refresh
                        </button>
                    </div>
                </div>
                
                <!-- DataTable -->
                <div class="table-responsive">
                    <table class="table table-hover table-bordered" id="transactionsTable" style="width:100%">
                        <thead class="thead-light">
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Invoice No</th>
                                <th>Remarks</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Data will be loaded via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Financial Summary -->
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-chart-pie mr-2"></i>Financial Summary</h6>
            </div>
            <div class="card-body">
                <div class="financial-summary">
                    <div class="summary-item mb-3 pb-3 border-bottom">
                        <small class="text-muted d-block">Total Invoices</small>
                        <h4 class="mb-0 text-primary" id="financialTotalInvoices">0</h4>
                    </div>
                    <div class="summary-item mb-3 pb-3 border-bottom">
                        <small class="text-muted d-block">Total Invoice Amount</small>
                        <h4 class="mb-0 text-info" id="financialTotalAmount">LKR 0.00</h4>
                    </div>
                    <div class="summary-item mb-3 pb-3 border-bottom">
                        <small class="text-muted d-block">Total Paid</small>
                        <h4 class="mb-0 text-success" id="financialTotalPaid">LKR 0.00</h4>
                    </div>
                    <div class="summary-item mb-3 pb-3 border-bottom">
                        <small class="text-muted d-block">Outstanding Amount</small>
                        <h4 class="mb-0 text-danger" id="financialOutstanding">LKR 0.00</h4>
                    </div>
                    <div class="summary-item mb-3">
                        <small class="text-muted d-block">Payment Rate</small>
                        <div class="d-flex align-items-center">
                            <div class="progress flex-grow-1 mr-2" style="height: 10px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: 0%" id="paymentProgress"></div>
                            </div>
                            <span id="paymentRateText">0%</span>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Payments -->
                <div class="mt-4">
                    <h6 class="mb-3">Recent Payments</h6>
                    <div id="recentPaymentsList">
                        <div class="text-center text-muted py-3">
                            <i class="fas fa-spinner fa-spin"></i> Loading...
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
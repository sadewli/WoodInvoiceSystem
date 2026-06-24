<div class="card shadow-sm">
    <div class="card-header bg-light">
        <h6 class="mb-0"><i class="fas fa-file-invoice-dollar mr-2"></i>Quotations</h6>
    </div>
    <div class="card-body">
        <!-- Search Bar -->
        <div class="row mb-3">
            <div class="col-md-4">
                <div class="input-group">
                    <input type="text" class="form-control" id="quotationsSearch" placeholder="Search quotations...">
                    <div class="input-group-append">
                        <button class="btn btn-outline-secondary" type="button" onclick="loadQuotationsTable()">
                            <i class="fas fa-search"></i>
                        </button>
                        <button class="btn btn-outline-secondary" type="button" onclick="clearQuotationsSearch()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-md-8 text-right">
                <div class="btn-group">
                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="loadQuotationsTable()">
                        <i class="fas fa-sync-alt mr-1"></i> Refresh
                    </button>
                    <a href="<?php echo base_url(); ?>quotation/create/<?php echo $customer_id; ?>" 
                       class="btn btn-primary btn-sm">
                        <i class="fas fa-plus mr-1"></i> New Quotation
                    </a>
                </div>
            </div>
        </div>
        
        <!-- DataTable -->
        <div class="table-responsive">
            <table class="table table-hover table-bordered" id="quotationsTable" style="width:100%">
                <thead class="thead-light">
                    <tr>
                        <th>Quotation No</th>
                        <th>Date</th>
                        <th>Valid Until</th>
                        <th>Items</th>
                        <th>Amount</th>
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
<div class="card shadow-sm">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="fas fa-map-marker-alt mr-2"></i>Delivery Locations</h6>
        <button class="btn btn-primary btn-sm" onclick="addNewLocation()">
            <i class="fas fa-plus mr-1"></i> Add Location
        </button>
    </div>
    <div class="card-body">
        <!-- Search Bar -->
        <div class="row mb-3">
            <div class="col-md-4">
                <div class="input-group">
                    <input type="text" class="form-control" id="locationsSearch" placeholder="Search locations...">
                    <div class="input-group-append">
                        <button class="btn btn-outline-secondary" type="button" onclick="loadDeliveryLocationsTable()">
                            <i class="fas fa-search"></i>
                        </button>
                        <button class="btn btn-outline-secondary" type="button" onclick="clearLocationsSearch()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- DataTable -->
        <div class="table-responsive">
            <table class="table table-hover table-bordered" id="locationsTable" style="width:100%">
                <thead class="thead-light">
                    <tr>
                        <th>#</th>
                        <th>Location Name</th>
                        <th>Address</th>
                        <th>Contact Person</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Default</th>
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
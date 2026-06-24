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
                    <div class="page-header-content py-3 text-center text-lg-left">
                        <h1 class="page-header-title font-weight-light mb-0">
                            <div class="page-header-icon"><i data-feather="package"></i></div>
                            <span>Finished Pallet Inventory</span>
                        </h1>
                        <div class="small text-muted mt-1">
                            <i class="fas fa-warehouse"></i> View available finished pallet stock
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <!-- Summary Cards -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Total Pallet Types
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalPalletTypes">0</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-pallet fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Total Locations
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalLocations">0</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-map-marker-alt fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Available Pallets
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalAvailable">0</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-boxes fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Total Value
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalValue">-</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Main Card -->
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white py-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">
                                <i class="fas fa-table mr-2"></i>FINISHED PALLET STOCK
                            </h6>
                            <div>
                                <button type="button" class="btn btn-success btn-sm" id="refreshStock" title="Refresh">
                                    <i class="fas fa-sync-alt mr-1"></i> Refresh
                                </button>
                                <button type="button" class="btn btn-info btn-sm ml-2" onclick="generateStockReport()">
                                    <i class="fas fa-file-export mr-1"></i> Export
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-2">
                        <!-- Filters -->
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold">Pallet Type</label>
                                    <select class="form-control form-control-sm" id="filterPalletType">
                                        <option value="">All Types</option>
                                        <?php foreach($pallettypes->result() as $pallettype): ?>
                                            <option value="<?php echo $pallettype->idtbl_pallet_types; ?>">
                                                <?php echo $pallettype->pallet_name; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold">Location</label>
                                    <select class="form-control form-control-sm" id="filterLocation">
                                        <option value="">All Locations</option>
                                        <?php foreach($locations->result() as $location): ?>
                                            <option value="<?php echo $location->idtbl_location; ?>">
                                                <?php echo $location->location_name; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold">Stock Level</label>
                                    <select class="form-control form-control-sm" id="filterStockLevel">
                                        <option value="">All</option>
                                        <option value="low">Low Stock (< 10)</option>
                                        <option value="medium">Medium Stock (10-50)</option>
                                        <option value="high">High Stock (> 50)</option>
                                        <option value="out">Out of Stock</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold">&nbsp;</label>
                                    <button type="button" class="btn btn-primary btn-sm btn-block" onclick="applyFilters()">
                                        <i class="fas fa-filter mr-1"></i> Apply Filters
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Stock Table -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-sm" id="stockTable" width="100%">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Pallet Type</th>
                                        <th>Size</th>
                                        <th>Location</th>
                                        <th class="text-center">Available Qty</th>
                                        <th class="text-center">Stock Level</th>
                                        <th class="text-center">Last Updated</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="stockTableBody">
                                    <!-- Data will be loaded via AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Dispatch Section -->
                <div class="card shadow-sm mt-3">
                    <div class="card-header bg-warning text-white py-2">
                        <h6 class="mb-0">
                            <i class="fas fa-truck-loading mr-2"></i>QUICK DISPATCH
                        </h6>
                    </div>
                    <div class="card-body p-3">
                        <form id="dispatchForm">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="small font-weight-bold">Pallet Type <span class="text-danger">*</span></label>
                                        <select class="form-control form-control-sm" id="dispatchPalletType" required>
                                            <option value="">Select Type</option>
                                            <?php foreach($pallettypes->result() as $pallettype): ?>
                                                <option value="<?php echo $pallettype->idtbl_pallet_types; ?>">
                                                    <?php echo $pallettype->pallet_name; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="small font-weight-bold">Location <span class="text-danger">*</span></label>
                                        <select class="form-control form-control-sm" id="dispatchLocation" required>
                                            <option value="">Select Location</option>
                                            <?php foreach($locations->result() as $location): ?>
                                                <option value="<?php echo $location->idtbl_location; ?>">
                                                    <?php echo $location->location_name; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="small font-weight-bold">Quantity <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control form-control-sm" id="dispatchQuantity" min="1" value="1" required>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="small font-weight-bold">Available</label>
                                        <div id="dispatchAvailable" class="form-control-plaintext small text-info">-</div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="small font-weight-bold">&nbsp;</label>
                                        <button type="button" class="btn btn-warning btn-sm btn-block" onclick="dispatchStock()">
                                            <i class="fas fa-truck mr-1"></i> Dispatch
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="small font-weight-bold">Notes (Optional)</label>
                                        <textarea class="form-control form-control-sm" id="dispatchNotes" rows="2" placeholder="Enter dispatch notes..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
        <?php include "include/footerbar.php"; ?>
    </div>
</div>

<!-- Dispatch Modal -->
<div class="modal fade" id="dispatchModal" tabindex="-1" role="dialog" aria-labelledby="dispatchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title" id="dispatchModalLabel">
                    <i class="fas fa-truck mr-2"></i>Confirm Dispatch
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="dispatchConfirmContent">
                    <!-- Content will be loaded -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Cancel
                </button>
                <button type="button" class="btn btn-warning" onclick="confirmDispatch()">
                    <i class="fas fa-check mr-1"></i> Confirm Dispatch
                </button>
            </div>
        </div>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // Load stock data
    loadStockData();
    
    // Refresh button
    $('#refreshStock').on('click', function() {
        loadStockData();
        showSuccessToast('Stock data refreshed!');
    });
    
    // Dispatch form changes
    $('#dispatchPalletType, #dispatchLocation').on('change', function() {
        checkDispatchAvailability();
    });
    
    $('#dispatchQuantity').on('input', function() {
        checkDispatchAvailability();
    });
});

var stockData = [];

function loadStockData() {
    $.ajax({
        url: '<?php echo base_url(); ?>Production/GetFinishStock',
        type: 'GET',
        dataType: 'json',
        beforeSend: function() {
            $('#stockTableBody').html(`
                <tr>
                    <td colspan="7" class="text-center">
                        <div class="spinner-border spinner-border-sm text-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        Loading stock data...
                    </td>
                </tr>
            `);
        },
        success: function(response) {
            stockData = response;
            renderStockTable(response);
            updateSummary(response);
        },
        error: function() {
            $('#stockTableBody').html(`
                <tr>
                    <td colspan="7" class="text-center text-danger">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Error loading stock data
                    </td>
                </tr>
            `);
        }
    });
}

function renderStockTable(data) {
    var html = '';
    
    if (data && data.length > 0) {
        data.forEach(function(stock) {
            // Get stock level
            var stockLevel = getStockLevel(stock.available_qty);
            var stockLevelClass = '';
            var stockLevelText = '';
            
            switch(stockLevel) {
                case 'high':
                    stockLevelClass = 'success';
                    stockLevelText = 'High';
                    break;
                case 'medium':
                    stockLevelClass = 'info';
                    stockLevelText = 'Medium';
                    break;
                case 'low':
                    stockLevelClass = 'warning';
                    stockLevelText = 'Low';
                    break;
                case 'out':
                    stockLevelClass = 'danger';
                    stockLevelText = 'Out';
                    break;
            }
            
            html += '<tr>';
            html += '<td>' + stock.pallet_name + '</td>';
            html += '<td>' + stock.length + '×' + stock.width + '</td>';
            html += '<td>' + stock.location_name + '</td>';
            html += '<td class="text-center"><span class="badge badge-primary">' + stock.available_qty + '</span></td>';
            html += '<td class="text-center"><span class="badge badge-' + stockLevelClass + '">' + stockLevelText + '</span></td>';
            html += '<td class="text-center"><small class="text-muted">' + formatDateTime(stock.updatedatetime) + '</small></td>';
            html += '<td class="text-center">';
            html += '<button type="button" class="btn btn-sm btn-outline-warning" onclick="quickDispatch(' + stock.pallet_type_id + ', ' + stock.location_id + ', \'' + stock.pallet_name + '\', \'' + stock.location_name + '\', ' + stock.available_qty + ')">';
            html += '<i class="fas fa-truck mr-1"></i> Dispatch';
            html += '</button>';
            html += '</td>';
            html += '</tr>';
        });
    } else {
        html = '<tr><td colspan="7" class="text-center text-muted">No stock available</td></tr>';
    }
    
    $('#stockTableBody').html(html);
}

function getStockLevel(qty) {
    if (qty <= 0) return 'out';
    if (qty < 10) return 'low';
    if (qty <= 50) return 'medium';
    return 'high';
}

function formatDateTime(datetime) {
    if (!datetime) return '-';
    var date = new Date(datetime);
    return date.toLocaleDateString() + ' ' + date.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
}

function updateSummary(data) {
    if (!data || data.length === 0) {
        $('#totalPalletTypes').text('0');
        $('#totalLocations').text('0');
        $('#totalAvailable').text('0');
        $('#totalValue').text('-');
        return;
    }
    
    // Calculate summary
    var palletTypes = [...new Set(data.map(item => item.pallet_type_id))];
    var locations = [...new Set(data.map(item => item.location_id))];
    var totalAvailable = data.reduce((sum, item) => sum + parseInt(item.available_qty), 0);
    
    $('#totalPalletTypes').text(palletTypes.length);
    $('#totalLocations').text(locations.length);
    $('#totalAvailable').text(totalAvailable);
    
    // Note: Value calculation would require price data
    $('#totalValue').text('-');
}

function applyFilters() {
    var filteredData = stockData;
    var palletTypeFilter = $('#filterPalletType').val();
    var locationFilter = $('#filterLocation').val();
    var stockLevelFilter = $('#filterStockLevel').val();
    
    // Apply pallet type filter
    if (palletTypeFilter) {
        filteredData = filteredData.filter(item => item.pallet_type_id == palletTypeFilter);
    }
    
    // Apply location filter
    if (locationFilter) {
        filteredData = filteredData.filter(item => item.location_id == locationFilter);
    }
    
    // Apply stock level filter
    if (stockLevelFilter) {
        filteredData = filteredData.filter(item => {
            var level = getStockLevel(item.available_qty);
            return level === stockLevelFilter;
        });
    }
    
    renderStockTable(filteredData);
}

function checkDispatchAvailability() {
    var palletTypeId = $('#dispatchPalletType').val();
    var locationId = $('#dispatchLocation').val();
    
    if (!palletTypeId || !locationId) {
        $('#dispatchAvailable').text('-');
        return;
    }
    
    // Find matching stock
    var stock = stockData.find(item => 
        item.pallet_type_id == palletTypeId && 
        item.location_id == locationId
    );
    
    if (stock) {
        $('#dispatchAvailable').html('<span class="text-success">' + stock.available_qty + ' available</span>');
    } else {
        $('#dispatchAvailable').html('<span class="text-danger">0 available</span>');
    }
}

function quickDispatch(palletTypeId, locationId, palletName, locationName, availableQty) {
    $('#dispatchPalletType').val(palletTypeId).trigger('change');
    $('#dispatchLocation').val(locationId).trigger('change');
    
    // Scroll to dispatch section
    $('html, body').animate({
        scrollTop: $("#dispatchForm").offset().top - 100
    }, 500);
}

function dispatchStock() {
    var palletTypeId = $('#dispatchPalletType').val();
    var locationId = $('#dispatchLocation').val();
    var quantity = $('#dispatchQuantity').val();
    var notes = $('#dispatchNotes').val();
    
    // Validation
    if (!palletTypeId) {
        showErrorToast('Please select pallet type!');
        $('#dispatchPalletType').focus();
        return;
    }
    
    if (!locationId) {
        showErrorToast('Please select location!');
        $('#dispatchLocation').focus();
        return;
    }
    
    if (!quantity || quantity < 1) {
        showErrorToast('Please enter valid quantity!');
        $('#dispatchQuantity').focus();
        return;
    }
    
    // Check availability
    var stock = stockData.find(item => 
        item.pallet_type_id == palletTypeId && 
        item.location_id == locationId
    );
    
    if (!stock) {
        showErrorToast('No stock available for selected pallet type and location!');
        return;
    }
    
    if (parseInt(quantity) > parseInt(stock.available_qty)) {
        showErrorToast('Insufficient stock! Available: ' + stock.available_qty);
        return;
    }
    
    // Show confirmation modal
    var palletName = $('#dispatchPalletType option:selected').text();
    var locationName = $('#dispatchLocation option:selected').text();
    
    var content = `
        <div class="text-center">
            <i class="fas fa-truck fa-3x text-warning mb-3"></i>
            <h5 class="font-weight-bold">Confirm Dispatch</h5>
            
            <div class="alert alert-warning p-2 mt-3 text-left">
                <p><strong>Pallet Type:</strong> ${palletName}</p>
                <p><strong>Location:</strong> ${locationName}</p>
                <p><strong>Quantity:</strong> <span class="badge badge-primary">${quantity}</span></p>
                <p><strong>Available Stock:</strong> ${stock.available_qty}</p>
                ${notes ? `<p><strong>Notes:</strong> ${notes}</p>` : ''}
            </div>
            
            <div class="alert alert-info p-2 text-left">
                <i class="fas fa-info-circle"></i> 
                This will reduce the available stock by ${quantity} pallets.
            </div>
        </div>
    `;
    
    $('#dispatchConfirmContent').html(content);
    $('#dispatchModal').modal('show');
}

function confirmDispatch() {
    var palletTypeId = $('#dispatchPalletType').val();
    var locationId = $('#dispatchLocation').val();
    var quantity = $('#dispatchQuantity').val();
    var notes = $('#dispatchNotes').val();
    
    // For now, we'll just simulate dispatch
    // In real implementation, you would call the DispatchPallets API
    $.ajax({
        url: '<?php echo base_url(); ?>Production/DispatchPallets',
        type: 'POST',
        data: {
            pallet_type_id: palletTypeId,
            location_id: locationId,
            quantity: quantity,
            notes: notes
        },
        dataType: 'json',
        beforeSend: function() {
            Swal.fire({
                title: 'Dispatching...',
                text: 'Please wait',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading()
                }
            });
        },
        success: function(response) {
            Swal.close();
            $('#dispatchModal').modal('hide');
            
            if (response.success) {
                Swal.fire({
                    title: 'Success!',
                    html: `
                        <div class="text-left">
                            <p><i class="fas fa-check-circle text-success fa-2x mb-3"></i></p>
                            <p><strong>Dispatch Successful!</strong></p>
                            <div class="alert alert-success p-2">
                                <p><strong>Dispatch ID:</strong> ${response.dispatch_id}</p>
                                <p><strong>Quantity:</strong> ${quantity} pallets</p>
                                <p>Stock has been updated.</p>
                            </div>
                        </div>
                    `,
                    icon: 'success',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#3085d6'
                });
                
                // Reset form
                $('#dispatchForm')[0].reset();
                $('#dispatchAvailable').text('-');
                
                // Reload stock data
                loadStockData();
            } else {
                showErrorToast(response.message || 'Dispatch failed!');
            }
        },
        error: function() {
            Swal.close();
            showErrorToast('Error processing dispatch!');
        }
    });
}

function generateStockReport() {
    $.ajax({
        url: '<?php echo base_url(); ?>Production/GenerateStockReport',
        type: 'GET',
        dataType: 'json',
        beforeSend: function() {
            Swal.fire({
                title: 'Generating Report...',
                text: 'Please wait',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading()
                }
            });
        },
        success: function(response) {
            Swal.close();
            
            if (response.success) {
                // Create report content
                var reportContent = `
                    <div class="text-left">
                        <h5><i class="fas fa-file-alt text-info mr-2"></i>Stock Report</h5>
                        <p><small class="text-muted">Generated: ${response.generated_date}</small></p>
                        
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body p-2">
                                        <small class="text-muted">Total Pallet Types</small>
                                        <h5 class="mb-0">${response.summary.total_pallet_types}</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body p-2">
                                        <small class="text-muted">Total Locations</small>
                                        <h5 class="mb-0">${response.summary.total_locations}</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body p-2">
                                        <small class="text-muted">Available Pallets</small>
                                        <h5 class="mb-0">${response.summary.total_available_qty}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Pallet Type</th>
                                        <th>Location</th>
                                        <th class="text-center">Available</th>
                                        <th class="text-center">Added</th>
                                        <th class="text-center">Removed</th>
                                        <th class="text-center">Stock Level</th>
                                    </tr>
                                </thead>
                                <tbody>
                `;
                
                response.data.forEach(function(item) {
                    var stockLevel = getStockLevel(item.available_qty);
                    var stockLevelClass = '';
                    var stockLevelText = '';
                    
                    switch(stockLevel) {
                        case 'high': stockLevelClass = 'success'; stockLevelText = 'High'; break;
                        case 'medium': stockLevelClass = 'info'; stockLevelText = 'Medium'; break;
                        case 'low': stockLevelClass = 'warning'; stockLevelText = 'Low'; break;
                        case 'out': stockLevelClass = 'danger'; stockLevelText = 'Out'; break;
                    }
                    
                    reportContent += `
                        <tr>
                            <td>${item.pallet_name}</td>
                            <td>${item.location_name}</td>
                            <td class="text-center"><span class="badge badge-primary">${item.available_qty}</span></td>
                            <td class="text-center"><span class="badge badge-success">${item.total_added || 0}</span></td>
                            <td class="text-center"><span class="badge badge-danger">${Math.abs(item.total_removed) || 0}</span></td>
                            <td class="text-center"><span class="badge badge-${stockLevelClass}">${stockLevelText}</span></td>
                        </tr>
                    `;
                });
                
                reportContent += `
                                </tbody>
                            </table>
                        </div>
                    </div>
                `;
                
                Swal.fire({
                    title: 'Stock Report',
                    html: reportContent,
                    width: '90%',
                    showCloseButton: true,
                    showConfirmButton: false,
                    customClass: {
                        popup: 'swal-wide'
                    }
                });
            } else {
                showErrorToast(response.message || 'Failed to generate report!');
            }
        },
        error: function() {
            Swal.close();
            showErrorToast('Error generating report!');
        }
    });
}

// Utility functions
function showSuccessToast(message) {
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: message,
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });
}

function showErrorToast(message) {
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'error',
        title: message,
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });
}
</script>

<style>
.card {
    border-radius: 0.5rem;
}

.card-header {
    border-radius: 0.5rem 0.5rem 0 0 !important;
}

.border-left-primary {
    border-left: 4px solid #007bff !important;
}

.border-left-success {
    border-left: 4px solid #28a745 !important;
}

.border-left-info {
    border-left: 4px solid #17a2b8 !important;
}

.border-left-warning {
    border-left: 4px solid #ffc107 !important;
}

.badge {
    font-size: 0.85em;
    padding: 0.4em 0.8em;
}

.table th {
    font-size: 0.85rem;
    font-weight: 600;
}

.table td {
    font-size: 0.85rem;
    vertical-align: middle;
}

.form-control-sm {
    height: calc(1.5em + .5rem + 2px);
    padding: .25rem .5rem;
    font-size: .875rem;
}

.swal-wide {
    max-width: 800px !important;
}

@media (max-width: 768px) {
    .card-body {
        padding: 15px;
    }
    
    .table-responsive {
        font-size: 0.8rem;
    }
    
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }
}
</style>

<?php include "include/footer.php"; ?>
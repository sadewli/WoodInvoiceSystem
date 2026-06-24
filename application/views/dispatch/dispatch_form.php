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
                            <div class="page-header-icon"><i class="fas fa-truck-loading"></i></div>
                            <span>🚛 MS - TS DISPATCH SYSTEM (New Dispatch Order)</span>
                        </h1>
                    </div>
                </div>
            </div>
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-body p-2">
                        <!-- Dispatch Information Card -->
                        <div class="card mb-3 border-primary">
                            <div class="card-header bg-primary text-white py-2">
                                <i class="fas fa-clipboard-list mr-1"></i> 📋 DISPATCH INFORMATION
                            </div>
                            <div class="card-body">
                                <form id="dispatchForm" autocomplete="off">
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <div class="form-group mb-1">
                                                <label class="small font-weight-bold">Dispatch No <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control form-control-sm" 
                                                       value="<?php echo $dispatch_no; ?>" readonly>
                                                <small class="form-text text-muted">Auto-generated dispatch number</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <div class="form-group mb-1">
                                                <label class="small font-weight-bold">Dispatch Date <span class="text-danger">*</span></label>
                                                <input type="date" class="form-control form-control-sm" 
                                                       name="dispatch_date" id="dispatch_date" 
                                                       value="<?php echo $today_date; ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-12 mb-2">
                                            <div class="form-group mb-1">
                                                <label class="small font-weight-bold">Customer <span class="text-danger">*</span></label>
                                                <select class="form-control form-control-sm select2" 
                                                        name="customer_id" id="customer_id" required>
                                                    <option value="">Select Customer</option>
                                                    <?php
                                                    // Load customers from database
                                                    $this->db->select('idtbl_customer_master, customer_name');
                                                    $this->db->where('status', 1);
                                                    $this->db->order_by('customer_name', 'ASC');
                                                    $customers = $this->db->get('tbl_customer_master')->result();
                                                    
                                                    foreach($customers as $customer){
                                                        echo '<option value="'.$customer->idtbl_customer_master.'">'.$customer->customer_name.'</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <div class="form-group mb-1">
                                                <label class="small font-weight-bold">Inquiry Based</label>
                                                <select class="form-control form-control-sm select2-multiple" 
                                                        name="inquiry_ids[]" id="inquiry_ids" multiple>
                                                    <option value="">Select Inquiries</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <div class="form-group mb-1">
                                                <label class="small font-weight-bold">Delivery Order Based</label>
                                                <select class="form-control form-control-sm select2-multiple" 
                                                        name="delivery_order_ids[]" id="delivery_order_ids" multiple>
                                                    <option value="">Select Delivery Orders</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" 
                                                       id="dateBasedFilter" name="dateBasedFilter">
                                                <label class="form-check-label small font-weight-bold" 
                                                       for="dateBasedFilter">
                                                    ✔ Date Based
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <div id="dateFilterContainer" class="d-none">
                                                <div class="form-group mb-1">
                                                    <label class="small font-weight-bold">Date</label>
                                                    <input type="date" class="form-control form-control-sm" 
                                                           id="filter_date" name="filter_date"
                                                           value="<?php echo $today_date; ?>">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row mt-2">
                                        <div class="col-md-6 mb-2">
                                            <button type="button" id="loadInquiryItems" 
                                                    class="btn btn-info btn-sm w-100">
                                                <i class="fas fa-search"></i> Load Items Inquiry Based
                                            </button>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <button type="button" id="loadDeliveryOrderItems" 
                                                    class="btn btn-success btn-sm w-100">
                                                <i class="fas fa-search"></i> Load Items Delivery Order Based
                                            </button>
                                            <button type="button" id="loadDeliveryOrderItemsDate" 
                                                    class="btn btn-warning btn-sm w-100 mt-1 d-none">
                                                <i class="fas fa-calendar-alt"></i> Load Items Delivery Order Based (Date)
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <div class="row mt-2">
                                        <div class="col-md-6 mb-2">
                                            <div class="form-group mb-1">
                                                <label class="small font-weight-bold">Vehicle No</label>
                                                <input type="text" class="form-control form-control-sm" 
                                                       name="vehicle_no" id="vehicle_no" 
                                                       placeholder="WP ABC-1234">
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <div class="form-group mb-1">
                                                <label class="small font-weight-bold">Driver Name</label>
                                                <input type="text" class="form-control form-control-sm" 
                                                       name="driver_name" id="driver_name" 
                                                       placeholder="Kamal Perera">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-12 mb-2">
                                            <div class="form-group mb-1">
                                                <label class="small font-weight-bold">Remarks</label>
                                                <textarea class="form-control form-control-sm" 
                                                          name="remarks" id="remarks" 
                                                          rows="2" placeholder="Urgent delivery for warehouse A"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <input type="hidden" name="dispatch_no" value="<?php echo $dispatch_no; ?>">
                                </form>
                            </div>
                        </div>
                        
                        <!-- Dispatch Items Card -->
                        <div class="card mb-3 border-success">
                            <div class="card-header bg-success text-white py-2">
                                <i class="fas fa-pallet mr-1"></i> 📦 DISPATCH ITEMS (Multi-Source Loading)
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover table-sm mb-0" id="dispatchItemsTable">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th width="30">
                                                    <input type="checkbox" id="selectAllItems" checked>
                                                </th>
                                                <th>Pallet/Size</th>
                                                <th width="80">Scheduled Qty</th>
                                                <th>Source</th>
                                                <th>Stock Location</th>
                                                <th>Delivery Location</th>
                                                <th width="100">Dispatch Qty</th>
                                                <th width="50">Stock</th>
                                            </tr>
                                        </thead>
                                        <tbody id="itemsTableBody">
                                            <!-- Items will be loaded here -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Summary and Actions -->
                        <div class="row">
                            <div class="col-md-8">
                                <div class="alert alert-info mb-2">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <strong>Total Items:</strong> 
                                            <span id="totalItems">0</span>
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Total Qty:</strong> 
                                            <span id="totalQty">0</span>
                                        </div>
                                        <div class="col-md-3">
                                            <strong>PO Orders:</strong> 
                                            <span id="poCount">0</span>
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Vehicle:</strong> 
                                            <span id="vehicleInfo">Not Set</span>
                                        </div>
                                    </div>
                                    <div class="row mt-1">
                                        <div class="col-md-12">
                                            <strong>Customer:</strong> 
                                            <span id="customerInfo">Not Selected</span> | 
                                            <strong>Date:</strong> 
                                            <span id="dateInfo"><?php echo $today_date; ?></span> | 
                                            <strong>Stock Verified:</strong> 
                                            <span id="stockVerified">❌ No</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex flex-column">
                                    <div class="btn-group mb-1">
                                        <button type="button" id="selectAllBtn" class="btn btn-secondary btn-sm">
                                            <i class="fas fa-check-square"></i> Select All
                                        </button>
                                        <button type="button" id="restartBtn" class="btn btn-warning btn-sm">
                                            <i class="fas fa-redo"></i> Restart
                                        </button>
                                    </div>
                                    <div class="btn-group">
                                        <button type="button" id="saveDispatch" class="btn btn-primary btn-sm">
                                            <i class="fas fa-save"></i> Save Dispatch
                                        </button>
                                        <button type="button" id="cancelDispatch" class="btn btn-danger btn-sm">
                                            <i class="fas fa-times"></i> Cancel
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Hidden fields for processing -->
                        <input type="hidden" id="selectedItems" value="">
                        <input type="hidden" id="poOrderIds" value="">
                        <input type="hidden" id="deliveryOrderIds" value="">
                    </div>
                </div>
            </div>
        </main>
        <?php include "include/footerbar.php"; ?>
    </div>
</div>
<?php include "include/footerscripts.php"; ?>

<!-- Select2 CSS & JS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- SweetAlert2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        // Initialize Select2
        $('.select2').select2({
            theme: 'bootstrap4',
            width: '100%'
        });
        
        $('.select2-multiple').select2({
            theme: 'bootstrap4',
            width: '100%',
            placeholder: "Select multiple options",
            allowClear: true
        });
        
        // Variables
        let dispatchItems = [];
        let selectedCustomer = null;
        let poOrders = [];
        let deliveryOrders = [];
        
        // Date Based Filter Toggle
        $('#dateBasedFilter').change(function() {
            if($(this).is(':checked')) {
                $('#dateFilterContainer').removeClass('d-none');
                $('#loadDeliveryOrderItemsDate').removeClass('d-none');
                $('#loadDeliveryOrderItems').addClass('d-none');
            } else {
                $('#dateFilterContainer').addClass('d-none');
                $('#loadDeliveryOrderItemsDate').addClass('d-none');
                $('#loadDeliveryOrderItems').removeClass('d-none');
                loadDeliveryOrders();
            }
        });
        
        // Customer Change Event
        $('#customer_id').change(function() {
            const customerId = $(this).val();
            const customerName = $(this).find('option:selected').text();
            
            if(customerId) {
                selectedCustomer = {
                    id: customerId,
                    name: customerName
                };
                
                $('#customerInfo').text(customerName);
                
                // Load inquiries for this customer
                loadCustomerInquiries(customerId);
                
                // Load delivery orders
                loadDeliveryOrders();
            } else {
                selectedCustomer = null;
                $('#customerInfo').text('Not Selected');
                $('#inquiry_ids').empty().trigger('change');
                $('#delivery_order_ids').empty().trigger('change');
            }
        });
        
        // Load Customer Inquiries
        function loadCustomerInquiries(customerId) {
            $.ajax({
                url: '<?php echo base_url(); ?>Dispatch/GetCustomerInquiries',
                type: 'POST',
                data: { customer_id: customerId },
                dataType: 'json',
                success: function(response) {
                    if(response.status === 'success') {
                        $('#inquiry_ids').empty();
                        $('#inquiry_ids').append('<option value="">Select Inquiries</option>');
                        
                        response.data.forEach(function(inquiry) {
                            $('#inquiry_ids').append(
                                $('<option></option>').val(inquiry.id).text(inquiry.text)
                            );
                        });
                        
                        $('#inquiry_ids').trigger('change');
                    } else {
                        Swal.fire({
                            icon: 'info',
                            title: 'No Inquiries',
                            text: response.message
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to load inquiries: ' + error
                    });
                }
            });
        }
        
        // Load Delivery Orders
        function loadDeliveryOrders() {
            const customerId = $('#customer_id').val();
            const dateFilter = $('#dateBasedFilter').is(':checked');
            const filterDate = dateFilter ? $('#filter_date').val() : null;
            
            if(!customerId) return;
            
            $.ajax({
                url: '<?php echo base_url(); ?>Dispatch/GetCustomerDeliveryOrders',
                type: 'POST',
                data: { 
                    customer_id: customerId,
                    date_filter: dateFilter,
                    filter_date: filterDate
                },
                dataType: 'json',
                success: function(response) {
                    if(response.status === 'success') {
                        $('#delivery_order_ids').empty();
                        $('#delivery_order_ids').append('<option value="">Select Delivery Orders</option>');
                        
                        response.data.forEach(function(order) {
                            $('#delivery_order_ids').append(
                                $('<option></option>').val(order.id).text(order.text)
                            );
                        });
                        
                        $('#delivery_order_ids').trigger('change');
                    } else {
                        Swal.fire({
                            icon: 'info',
                            title: 'No Delivery Orders',
                            text: response.message
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to load delivery orders: ' + error
                    });
                }
            });
        }
        
        // Date filter change
        $('#filter_date').change(function() {
            loadDeliveryOrders();
        });
        
        // Load Inquiry Items
        $('#loadInquiryItems').click(function() {
            const inquiryIds = $('#inquiry_ids').val();
            
            if(!inquiryIds || inquiryIds.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Inquiries Selected',
                    text: 'Please select at least one inquiry'
                });
                return;
            }
            
            loadItemsFromInquiries(inquiryIds.join(','));
        });
        
        // Load Delivery Order Items (without date filter)
        $('#loadDeliveryOrderItems').click(function() {
            const deliveryOrderIds = $('#delivery_order_ids').val();
            
            if(!deliveryOrderIds || deliveryOrderIds.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Delivery Orders Selected',
                    text: 'Please select at least one delivery order'
                });
                return;
            }
            
            loadItemsFromDeliveryOrders(deliveryOrderIds.join(','));
        });
        
        // Load Delivery Order Items (with date filter)
        $('#loadDeliveryOrderItemsDate').click(function() {
            const deliveryOrderIds = $('#delivery_order_ids').val();
            const filterDate = $('#filter_date').val();
            
            if(!deliveryOrderIds || deliveryOrderIds.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Delivery Orders Selected',
                    text: 'Please select at least one delivery order'
                });
                return;
            }
            
            if(!filterDate) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Date Selected',
                    text: 'Please select a date for filtering'
                });
                return;
            }
            
            loadItemsFromDeliveryOrders(deliveryOrderIds.join(','));
        });
        
        // Load Items from Inquiries
        function loadItemsFromInquiries(inquiryIds) {
            $.ajax({
                url: '<?php echo base_url(); ?>Dispatch/GetInquiryItems',
                type: 'POST',
                data: { inquiry_ids: inquiryIds },
                dataType: 'json',
                beforeSend: function() {
                    // Show loading
                    $('#itemsTableBody').html(
                        '<tr><td colspan="8" class="text-center">' +
                        '<div class="spinner-border spinner-border-sm text-primary" role="status">' +
                        '<span class="sr-only">Loading...</span></div> Loading items...</td></tr>'
                    );
                },
                success: function(response) {
                    if(response.status === 'success') {
                        displayItems(response.data, 'INQUIRY');
                        updatePOOrders(inquiryIds);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message
                        });
                        $('#itemsTableBody').html('');
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to load items: ' + error
                    });
                    $('#itemsTableBody').html('');
                }
            });
        }
        
        // Load Items from Delivery Orders
        function loadItemsFromDeliveryOrders(deliveryOrderIds) {
            $.ajax({
                url: '<?php echo base_url(); ?>Dispatch/GetDeliveryOrderItems',
                type: 'POST',
                data: { delivery_order_ids: deliveryOrderIds },
                dataType: 'json',
                beforeSend: function() {
                    // Show loading
                    $('#itemsTableBody').html(
                        '<tr><td colspan="8" class="text-center">' +
                        '<div class="spinner-border spinner-border-sm text-primary" role="status">' +
                        '<span class="sr-only">Loading...</span></div> Loading items...</td></tr>'
                    );
                },
                success: function(response) {
                    if(response.status === 'success') {
                        displayItems(response.data, 'DELIVERY_ORDER');
                        updateDeliveryOrders(deliveryOrderIds);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message
                        });
                        $('#itemsTableBody').html('');
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to load items: ' + error
                    });
                    $('#itemsTableBody').html('');
                }
            });
        }
        
        // Display items in table
        function displayItems(items, sourceType) {
            let html = '';
            dispatchItems = [];
            
            items.forEach(function(item, index) {
                const itemId = 'item_' + index;
                const palletName = item.pallet_name;
                const dimensions = (item.length && item.width) ? 
                    item.length + '×' + item.width : 'N/A';
                
                dispatchItems.push({
                    id: itemId,
                    pallet_type_id: item.id,
                    pallet_name: palletName,
                    dimensions: dimensions,
                    scheduled_qty: item.scheduled_qty,
                    source: sourceType,
                    delivery_location_id: item.delivery_location_id,
                    delivery_location: item.delivery_location || item.delivery_location_name,
                    item_date: item.item_date,
                    date_status: item.date_status,
                    delivery_order_detail_id: sourceType === 'DELIVERY_ORDER' ? item.id : null,
                    selected: true,
                    location_id: null, // Will be selected by user
                    dispatch_qty: item.scheduled_qty, // Default to scheduled qty
                    available_stock: 0
                });
                
                html += `
                    <tr id="${itemId}_row">
                        <td class="align-middle text-center">
                            <input type="checkbox" class="item-checkbox" 
                                   data-item="${itemId}" checked>
                        </td>
                        <td class="align-middle">
                            <strong>${palletName}</strong><br>
                            <small class="text-muted">${dimensions}</small>
                        </td>
                        <td class="align-middle text-center">
                            <span class="badge badge-info">${item.scheduled_qty}</span>
                        </td>
                        <td class="align-middle">
                            <span class="badge badge-${sourceType === 'INQUIRY' ? 'primary' : 'success'}">
                                ${sourceType === 'INQUIRY' ? 'PO' : 'DPO'}
                            </span>
                        </td>
                        <td class="align-middle">
                            <select class="form-control form-control-sm location-select" 
                                    data-item="${itemId}" onchange="updateStockInfo('${itemId}')">
                                <option value="">Select Location</option>
                                <?php
                                // Load stock locations
                                $this->db->select('idtbl_location, location_name');
                                $this->db->where('status', 1);
                                $this->db->order_by('location_name', 'ASC');
                                $locations = $this->db->get('tbl_location_master')->result();
                                
                                foreach($locations as $location){
                                    echo '<option value="'.$location->idtbl_location.'">'.$location->location_name.'</option>';
                                }
                                ?>
                            </select>
                        </td>
                        <td class="align-middle">
                            ${item.delivery_location || 'Not specified'}
                        </td>
                        <td class="align-middle">
                            <input type="number" class="form-control form-control-sm dispatch-qty" 
                                   data-item="${itemId}" value="${item.scheduled_qty}" 
                                   min="1" max="${item.scheduled_qty}" 
                                   onchange="updateItemQty('${itemId}', this.value)">
                        </td>
                        <td class="align-middle text-center">
                            <span id="${itemId}_stock" class="badge badge-secondary">0</span>
                        </td>
                    </tr>
                `;
            });
            
            $('#itemsTableBody').html(html);
            updateSummary();
            
            // Initialize stock check for all items
            dispatchItems.forEach(function(item) {
                if(item.selected) {
                    updateStockInfo(item.id);
                }
            });
        }
        
        // Update stock information
        window.updateStockInfo = function(itemId) {
            const item = dispatchItems.find(i => i.id === itemId);
            const locationId = $(`.location-select[data-item="${itemId}"]`).val();
            
            if(!locationId) {
                $(`#${itemId}_stock`).removeClass('badge-success badge-danger')
                    .addClass('badge-secondary').text('0');
                item.available_stock = 0;
                item.location_id = null;
                checkStockVerification();
                return;
            }
            
            item.location_id = locationId;
            
            $.ajax({
                url: '<?php echo base_url(); ?>Dispatch/GetStockAvailability',
                type: 'POST',
                data: {
                    pallet_type_id: item.pallet_type_id,
                    location_id: locationId
                },
                dataType: 'json',
                success: function(response) {
                    item.available_stock = response.available_qty;
                    
                    const stockElement = $(`#${itemId}_stock`);
                    stockElement.text(response.available_qty);
                    
                    if(response.available_qty >= item.dispatch_qty) {
                        stockElement.removeClass('badge-secondary badge-danger')
                            .addClass('badge-success');
                    } else {
                        stockElement.removeClass('badge-secondary badge-success')
                            .addClass('badge-danger');
                        
                        // Auto-adjust dispatch quantity if insufficient stock
                        if(item.dispatch_qty > response.available_qty) {
                            $(`.dispatch-qty[data-item="${itemId}"]`).val(response.available_qty);
                            item.dispatch_qty = response.available_qty;
                        }
                    }
                    
                    checkStockVerification();
                    updateSummary();
                }
            });
        };
        
        // Update item quantity
        window.updateItemQty = function(itemId, qty) {
            const item = dispatchItems.find(i => i.id === itemId);
            item.dispatch_qty = parseInt(qty);
            
            // Check stock again
            if(item.location_id) {
                updateStockInfo(itemId);
            }
            
            updateSummary();
        };
        
        // Update PO Orders
        function updatePOOrders(inquiryIds) {
            poOrders = inquiryIds.split(',');
            $('#poOrderIds').val(inquiryIds);
            $('#poCount').text(poOrders.length);
        }
        
        // Update Delivery Orders
        function updateDeliveryOrders(deliveryOrderIds) {
            deliveryOrders = deliveryOrderIds.split(',');
            $('#deliveryOrderIds').val(deliveryOrderIds);
        }
        
        // Update Summary
        function updateSummary() {
            const selectedItems = dispatchItems.filter(item => item.selected);
            const totalQty = selectedItems.reduce((sum, item) => sum + item.dispatch_qty, 0);
            
            $('#totalItems').text(selectedItems.length);
            $('#totalQty').text(totalQty);
            
            // Update vehicle info
            const vehicleNo = $('#vehicle_no').val();
            $('#vehicleInfo').text(vehicleNo || 'Not Set');
            
            // Update date info
            const dispatchDate = $('#dispatch_date').val();
            $('#dateInfo').text(dispatchDate);
        }
        
        // Check stock verification
        function checkStockVerification() {
            const allVerified = dispatchItems.filter(item => item.selected)
                .every(item => item.available_stock >= item.dispatch_qty);
            
            $('#stockVerified').html(allVerified ? '✅ Yes' : '❌ No');
        }
        
        // Select All Items
        $('#selectAllItems').change(function() {
            const isChecked = $(this).is(':checked');
            $('.item-checkbox').prop('checked', isChecked);
            
            dispatchItems.forEach(item => {
                item.selected = isChecked;
                $(`#${item.id}_row`).toggleClass('table-active', isChecked);
            });
            
            updateSummary();
            checkStockVerification();
        });
        
        // Individual item checkbox
        $(document).on('change', '.item-checkbox', function() {
            const itemId = $(this).data('item');
            const isChecked = $(this).is(':checked');
            
            const item = dispatchItems.find(i => i.id === itemId);
            if(item) {
                item.selected = isChecked;
                $(`#${itemId}_row`).toggleClass('table-active', isChecked);
            }
            
            updateSummary();
            checkStockVerification();
        });
        
        // Select All Button
        $('#selectAllBtn').click(function() {
            $('#selectAllItems').prop('checked', true).trigger('change');
        });
        
        // Restart Button
        $('#restartBtn').click(function() {
            Swal.fire({
                title: 'Restart Dispatch?',
                text: 'All entered data will be cleared. This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, restart!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    location.reload();
                }
            });
        });
        
        // Save Dispatch
        $('#saveDispatch').click(function() {
            // Validate form
            if(!selectedCustomer) {
                Swal.fire({
                    icon: 'error',
                    title: 'Customer Required',
                    text: 'Please select a customer'
                });
                return;
            }
            
            const selectedItems = dispatchItems.filter(item => item.selected);
            if(selectedItems.length === 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'No Items Selected',
                    text: 'Please select at least one item to dispatch'
                });
                return;
            }
            
            // Check if all items have location selected
            const itemsWithoutLocation = selectedItems.filter(item => !item.location_id);
            if(itemsWithoutLocation.length > 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Location Required',
                    text: 'Please select stock location for all items'
                });
                return;
            }
            
            // Check stock availability
            const insufficientStock = selectedItems.filter(item => 
                item.available_stock < item.dispatch_qty
            );
            
            if(insufficientStock.length > 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Insufficient Stock',
                    html: insufficientStock.map(item => 
                        `${item.pallet_name}: Need ${item.dispatch_qty}, Available ${item.available_stock}`
                    ).join('<br>')
                });
                return;
            }
            
            // Prepare data
            const formData = $('#dispatchForm').serializeArray();
            formData.push({ name: 'dispatch_items', value: JSON.stringify(selectedItems) });
            formData.push({ name: 'po_order_ids', value: poOrders.join(',') });
            formData.push({ name: 'delivery_order_ids', value: deliveryOrders.join(',') });
            formData.push({ name: 'total_pallets', value: selectedItems.length });
            formData.push({ name: 'total_qty', value: selectedItems.reduce((sum, item) => sum + item.dispatch_qty, 0) });
            
            Swal.fire({
                title: 'Save Dispatch Order?',
                html: `
                    <div class="text-left">
                        <p><strong>Customer:</strong> ${selectedCustomer.name}</p>
                        <p><strong>Items:</strong> ${selectedItems.length} items (${selectedItems.reduce((sum, item) => sum + item.dispatch_qty, 0)} units)</p>
                        <p><strong>Vehicle:</strong> ${$('#vehicle_no').val() || 'Not specified'}</p>
                        <p><strong>Date:</strong> ${$('#dispatch_date').val()}</p>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, save it!',
                cancelButtonText: 'Cancel',
                width: '500px'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?php echo base_url(); ?>Dispatch/SaveDispatch',
                        type: 'POST',
                        data: formData,
                        dataType: 'json',
                        beforeSend: function() {
                            $('#saveDispatch').prop('disabled', true).html(
                                '<span class="spinner-border spinner-border-sm" role="status"></span> Saving...'
                            );
                        },
                        success: function(response) {
                            $('#saveDispatch').prop('disabled', false).html(
                                '<i class="fas fa-save"></i> Save Dispatch'
                            );
                            
                            if(response.status === 'success') {
                                Swal.fire({
                                    title: 'Success!',
                                    text: response.message,
                                    icon: 'success',
                                    confirmButtonColor: '#3085d6',
                                    confirmButtonText: 'View Dispatch'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        window.location.href = '<?php echo base_url(); ?>Dispatch/ViewDispatch/' + response.dispatch_id;
                                    } else {
                                        // Optionally reload or redirect to list
                                        window.location.href = '<?php echo base_url(); ?>Dispatch/DispatchManagement';
                                    }
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: response.message
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            $('#saveDispatch').prop('disabled', false).html(
                                '<i class="fas fa-save"></i> Save Dispatch'
                            );
                            
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Failed to save dispatch: ' + error
                            });
                        }
                    });
                }
            });
        });
        
        // Cancel Dispatch
        $('#cancelDispatch').click(function() {
            Swal.fire({
                title: 'Cancel Dispatch?',
                text: 'Are you sure you want to cancel this dispatch? All entered data will be lost.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, cancel!',
                cancelButtonText: 'Continue editing'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?php echo base_url(); ?>Dispatch/DispatchManagement';
                }
            });
        });
        
        // Update summary on form changes
        $('#vehicle_no, #dispatch_date').on('change', updateSummary);
        
        // Initialize summary
        updateSummary();
    });
</script>

<?php include "include/footer.php"; ?>
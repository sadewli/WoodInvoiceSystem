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
            <div class="page-header page-header-light bg-white shadow">
                <div class="container-fluid">
                    <div class="page-header-content py-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="file-text"></i></div>
                            <span>Quotation Management</span>
                        </h1>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-2">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card mb-3">
                            <div class="card-header bg-primary text-white py-2">
                                <h6 class="m-0 font-weight-bold">
                                    <i class="fas fa-plus-circle mr-2"></i>
                                    <span id="formTitle">Create New Quotation</span>
                                </h6>
                            </div>
                            <div class="card-body">
                                <form id="quotationForm" autocomplete="off">
                                    <!-- Hidden fields for edit mode -->
                                    <input type="hidden" id="quotation_id" value="">
                                    <input type="hidden" id="edit_mode" value="0">
                                    
                                    <!-- Inquiry Selection (only for new quotations) -->
                                    <div class="form-group" id="inquiry_select_group">
                                        <label class="small font-weight-bold text-dark">Select Inquiry*</label>
                                        <select class="form-control form-control-sm" id="inquiry_select" required>
                                            <option value="">Select Approved Inquiry</option>
                                            <?php foreach ($approved_inquiries as $inquiry) { ?>
                                                <option value="<?php echo $inquiry->idtbl_customer_inquiry; ?>">
                                                    <?php echo $inquiry->inquiry_no . ' - ' . $inquiry->customer_name . ' (' . date('Y-m-d', strtotime($inquiry->inquiry_date)) . ')'; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    
                                    <!-- Quotation Details -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="small font-weight-bold text-dark">Quotation Date*</label>
                                                <input type="date" class="form-control form-control-sm" id="quotation_date" 
                                                       value="<?php echo date('Y-m-d'); ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="small font-weight-bold text-dark">Valid Until*</label>
                                                <input type="date" class="form-control form-control-sm" id="valid_until" 
                                                       value="<?php echo date('Y-m-d', strtotime('+30 days')); ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Customer Details (Auto-filled) -->
                                    <div class="form-group">
                                        <label class="small font-weight-bold text-dark">Customer</label>
                                        <div class="form-control form-control-sm bg-light" id="customer_display">
                                            Select an inquiry to load customer details
                                        </div>
                                    </div>
                                    
                                    <!-- Customer Delivery Locations -->
                                    <div class="form-group" id="delivery_locations_group" style="display:none;">
                                        <label class="small font-weight-bold text-dark">Delivery Locations</label>
                                        <div id="delivery_locations_list">
                                            <!-- Delivery locations will be loaded here -->
                                        </div>
                                    </div>
                                    
                                    <!-- Items Table -->
                                    <div class="form-group">
                                        <label class="small font-weight-bold text-dark">Items</label>
                                        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                                            <table class="table table-bordered table-sm" id="items_table">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th width="25%">Pallet Type</th>
                                                        <th width="15%">Qty</th>
                                                        <th width="30%">Unit Price (Rs.)</th>
                                                        <th width="30%">Delivery Location</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="items_body">
                                                    <!-- Items will be loaded here -->
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    
                                    <!-- Summary Section -->
                                    <div class="card border-primary">
                                        <div class="card-header bg-light py-1">
                                            <h6 class="m-0 font-weight-bold">Summary</h6>
                                        </div>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group mb-1">
                                                        <label class="small font-weight-bold text-dark">Subtotal</label>
                                                        <input type="number" class="form-control form-control-sm" id="subtotal" 
                                                               value="0.00" readonly step="0.01" min="0">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group mb-1">
                                                        <label class="small font-weight-bold text-dark">Discount (Rs.)</label>
                                                        <input type="number" class="form-control form-control-sm" id="discount" 
                                                               value="0.00" step="0.01" min="0">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group mb-1">
                                                        <label class="small font-weight-bold text-dark">Tax (Rs.)</label>
                                                        <input type="number" class="form-control form-control-sm" id="tax" 
                                                               value="0.00" step="0.01" min="0">
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group mb-0">
                                                        <label class="small font-weight-bold text-dark">Total Amount</label>
                                                        <input type="number" class="form-control form-control-sm font-weight-bold" 
                                                               id="total_amount" value="0.00" readonly step="0.01" min="0">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Notes -->
                                    <div class="form-group mt-2">
                                        <label class="small font-weight-bold text-dark">Notes</label>
                                        <textarea class="form-control form-control-sm" id="notes" rows="2" 
                                                  placeholder="Additional notes or terms..."></textarea>
                                    </div>
                                    
                                    <!-- Hidden Fields -->
                                    <input type="hidden" id="customer_id">
                                    <input type="hidden" id="inquiry_id">
                                    
                                    <!-- Action Buttons -->
                                    <div class="form-group mt-3">
                                        <button type="button" id="btnCreateQuotation" class="btn btn-primary btn-block">
                                            <i class="fas fa-save mr-1"></i> <span id="btnSaveText">Create Quotation</span>
                                        </button>
                                        <button type="button" id="btnCancelEdit" class="btn btn-secondary btn-block mt-1" style="display:none;">
                                            <i class="fas fa-times mr-1"></i> Cancel Edit
                                        </button>
                                        <button type="button" id="btnClearForm" class="btn btn-danger btn-block mt-1">
                                            <i class="fas fa-times mr-1"></i> Clear Form
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-8">
                        <!-- Quotations List -->
                        <div class="card">
                            <div class="card-header bg-primary text-white py-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="m-0 font-weight-bold"><i class="fas fa-list mr-2"></i>Quotations List</h6>
                                    <div>
                                        <button type="button" id="btnRefresh" class="btn btn-sm btn-light">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-sm mb-0" id="tblquotations" width="100%">
                                        <thead class="thead-light">
                                            <tr>
                                                <th width="5%">#</th>
                                                <th width="15%">Date</th>
                                                <th width="20%">Quotation No</th>
                                                <th width="25%">Customer</th>
                                                <th width="15%">Total</th>
                                                <th width="10%">Status</th>
                                                <th width="20%" class="text-center">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Data will be loaded via DataTable -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        
        <!-- View Quotation Modal -->
        <div class="modal fade" id="viewModal" data-backdrop="static" data-keyboard="false" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header p-2 bg-primary text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-file-invoice mr-2"></i>Quotation Details
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div id="quotationDetails">
                            <!-- Details will be loaded here -->
                        </div>
                    </div>
                    <div class="modal-footer p-2">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="btnPrintFromModal">
                            <i class="fas fa-print mr-1"></i> Print
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <?php include "include/footerbar.php"; ?>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // Initialize DataTable
    initializeDataTable();
    
    // Load inquiry details when selected
    $('#inquiry_select').change(function() {
        var inquiryId = $(this).val();
        if (inquiryId) {
            loadInquiryDetails(inquiryId);
        } else {
            clearForm();
        }
    });
    
    // Calculate totals when prices change
    $(document).on('input', '.unit-price', function() {
        calculateTotals();
    });
    
    // Discount and tax change
    $('#discount, #tax').on('input', function() {
        calculateFinalTotal();
    });
    
    // Clear form button
    $('#btnClearForm').click(function() {
        clearForm();
    });
    
    // Create/Update quotation button
    $('#btnCreateQuotation').click(function() {
        if ($('#edit_mode').val() == '1') {
            updateQuotation();
        } else {
            createQuotation();
        }
    });
    
    // Cancel edit button
    $('#btnCancelEdit').click(function() {
        cancelEdit();
    });
    
    // Refresh button
    $('#btnRefresh').click(function() {
        $('#tblquotations').DataTable().ajax.reload(null, false);
    });
    
    // Print button in modal
    $('#btnPrintFromModal').click(function() {
        var quotationId = $(this).data('id');
        if (quotationId) {
            window.open('<?php echo base_url(); ?>Quotation/print_quotation/' + quotationId, '_blank');
        }
    });
    
    // Initialize DataTable
    function initializeDataTable() {
        $('#tblquotations').DataTable({
            "destroy": true,
            "processing": true,
            "serverSide": true,
            "ajax": {
                "url": "<?php echo base_url() ?>scripts/quotationlist.php",
                "type": "POST"
            },
            "columns": [
                { "data": 0, "className": "text-center" },
                { "data": 1, "className": "text-center" },
                { "data": 2, "className": "text-center" },
                { "data": 3 },
                { "data": 4, "className": "text-right" },
                { "data": 5, "className": "text-center" },
                { 
                    "data": 6, 
                    "className": "text-center",
                    "orderable": false,
                    "searchable": false
                }
            ],
            "order": [[0, "desc"]],
            "responsive": true,
            "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
            "pageLength": 10,
            "language": {
                "emptyTable": "No quotations found",
                "processing": '<i class="fas fa-spinner fa-spin"></i> Loading...',
                "search": "Search:",
                "lengthMenu": "Show _MENU_ entries",
                "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                "infoEmpty": "Showing 0 to 0 of 0 entries",
                "infoFiltered": "(filtered from _MAX_ total entries)",
                "zeroRecords": "No matching records found",
                "paginate": {
                    "first": '<i class="fas fa-angle-double-left"></i>',
                    "last": '<i class="fas fa-angle-double-right"></i>',
                    "next": '<i class="fas fa-angle-right"></i>',
                    "previous": '<i class="fas fa-angle-left"></i>'
                }
            }
        });
    }
    
    // Load inquiry details
    function loadInquiryDetails(inquiryId) {
        $.ajax({
            url: '<?php echo base_url(); ?>Quotation/get_inquiry_details/' + inquiryId,
            type: 'GET',
            dataType: 'json',
            beforeSend: function() {
                $('#customer_display').html('<i class="fas fa-spinner fa-spin"></i> Loading...');
                $('#items_body').html('<tr><td colspan="4" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr>');
            },
            success: function(response) {
                if (response.success) {
                    // Set hidden fields
                    $('#customer_id').val(response.inquiry.customer_id);
                    $('#inquiry_id').val(response.inquiry.id);
                    
                    // Display customer details
                    var customerHtml = '<strong>' + response.inquiry.customer_name + '</strong>';
                    $('#customer_display').html(customerHtml);
                    
                    // Show delivery locations section if locations exist
                    if (response.locations && response.locations.length > 0) {
                        var locationsHtml = '<div class="small text-muted mb-2">Available Delivery Locations:</div>';
                        response.locations.forEach(function(location) {
                            locationsHtml += '<div class="mb-1">';
                            locationsHtml += '<span class="badge badge-light mr-1">' + location.location_name + '</span>';
                            locationsHtml += '<small>' + location.address_line_01;
                            if (location.address_line_02) locationsHtml += ', ' + location.address_line_02;
                            if (location.address_line_03) locationsHtml += ', ' + location.address_line_03;
                            locationsHtml += '</small>';
                            locationsHtml += '</div>';
                        });
                        $('#delivery_locations_list').html(locationsHtml);
                        $('#delivery_locations_group').show();
                    } else {
                        $('#delivery_locations_group').hide();
                    }
                    
                    // Load items
                    var itemsHtml = '';
                    if (response.items && response.items.length > 0) {
                        response.items.forEach(function(item, index) {
                            // Build location display
                            var locationDisplay = '';
                            if (item.delivery_location_id) {
                                locationDisplay = '<span class="badge badge-info">' + 
                                                 (item.location_name || 'Location #' + item.delivery_location_id) + 
                                                 '</span>';
                            }
                            
                            itemsHtml += '<tr>';
                            itemsHtml += '<td>' + item.pallet_name + ' (' + item.length + '×' + item.width + ')</td>';
                            itemsHtml += '<td class="text-center">' + item.quantity + '</td>';
                            itemsHtml += '<td>';
                            itemsHtml += '<input type="number" class="form-control form-control-sm unit-price" ';
                            itemsHtml += 'data-pallet-id="' + item.pallet_type_id + '" ';
                            itemsHtml += 'data-pallet-name="' + item.pallet_name + '" ';
                            itemsHtml += 'data-length="' + item.length + '" ';
                            itemsHtml += 'data-width="' + item.width + '" ';
                            itemsHtml += 'data-quantity="' + item.quantity + '" ';
                            itemsHtml += 'data-location-id="' + (item.delivery_location_id || '') + '" ';
                            itemsHtml += 'data-location-name="' + (item.location_name || '') + '" ';
                            itemsHtml += 'step="0.01" min="0" placeholder="Enter price"';
                            itemsHtml += '></td>';
                            itemsHtml += '<td class="text-center">' + locationDisplay + '</td>';
                            itemsHtml += '</tr>';
                        });
                    } else {
                        itemsHtml = '<tr><td colspan="4" class="text-center">No items found</td></tr>';
                    }
                    $('#items_body').html(itemsHtml);
                    
                    // Reset totals
                    $('#subtotal').val('0.00');
                    $('#total_amount').val('0.00');
                    
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message || 'Error loading inquiry details'
                    });
                    clearForm();
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error loading inquiry details'
                });
                clearForm();
            }
        });
    }
    
    // Calculate item totals
    function calculateTotals() {
        var subtotal = 0;
        
        $('.unit-price').each(function() {
            var price = parseFloat($(this).val()) || 0;
            var quantity = parseInt($(this).data('quantity')) || 0;
            var itemTotal = price * quantity;
            subtotal += itemTotal;
        });
        
        $('#subtotal').val(subtotal.toFixed(2));
        calculateFinalTotal();
    }
    
    // Calculate final total with discount and tax
    function calculateFinalTotal() {
        var subtotal = parseFloat($('#subtotal').val()) || 0;
        var discount = parseFloat($('#discount').val()) || 0;
        var tax = parseFloat($('#tax').val()) || 0;
        
        var total = subtotal - discount + tax;
        $('#total_amount').val(total.toFixed(2));
    }
    
    // Create quotation
    function createQuotation() {
        // Validate form
        if (!$('#inquiry_select').val()) {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                text: 'Please select an inquiry'
            });
            return;
        }
        
        if (!$('#quotation_date').val()) {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                text: 'Please select quotation date'
            });
            return;
        }
        
        if (!$('#valid_until').val()) {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                text: 'Please select valid until date'
            });
            return;
        }
        
        // Validate prices - modified to check if price is entered
        var hasPrice = false;
        var hasZeroPrice = false;
        var items = [];
        
        $('.unit-price').each(function() {
            var price = parseFloat($(this).val()) || 0;
            if (price > 0) {
                hasPrice = true;
            } else if ($(this).val() === "") {
                hasZeroPrice = true; // Field is empty
            }
            
            var quantity = parseInt($(this).data('quantity')) || 0;
            var total = price * quantity;
            
            items.push({
                pallet_type_id: $(this).data('pallet-id'),
                pallet_name: $(this).data('pallet-name'),
                length: $(this).data('length'),
                width: $(this).data('width'),
                quantity: quantity,
                unit_price: price,
                total_price: total,
                delivery_location_id: $(this).data('location-id') || null
            });
        });
        
        // Check if any price fields are empty
        if (hasZeroPrice) {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                text: 'Please enter unit prices for all items'
            });
            return;
        }
        
        if (!hasPrice) {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                text: 'Please enter unit prices greater than zero for items'
            });
            return;
        }
        
        // Prepare data
        var formData = {
            quotation_date: $('#quotation_date').val(),
            valid_until: $('#valid_until').val(),
            inquiry_id: $('#inquiry_id').val(),
            customer_id: $('#customer_id').val(),
            subtotal: $('#subtotal').val(),
            discount: $('#discount').val(),
            tax: $('#tax').val(),
            total_amount: $('#total_amount').val(),
            notes: $('#notes').val(),
            items: JSON.stringify(items)
        };
        
        // Submit via AJAX
        $.ajax({
            url: '<?php echo base_url(); ?>Quotation/save_quotation',
            type: 'POST',
            data: formData,
            beforeSend: function() {
                $('#btnCreateQuotation').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Creating...');
            },
            success: function(response) {
                try {
                    var result = JSON.parse(response);
                    if (result.success) {
                        // AUTO-REFRESH: Reload entire page
                        location.reload();
                        // No messages, alerts, or notifications shown
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: result.message || 'Error creating quotation'
                        });
                        $('#btnCreateQuotation').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> <span id="btnSaveText">Create Quotation</span>');
                    }
                } catch(e) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error creating quotation'
                    });
                    $('#btnCreateQuotation').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> <span id="btnSaveText">Create Quotation</span>');
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error creating quotation'
                });
                $('#btnCreateQuotation').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> <span id="btnSaveText">Create Quotation</span>');
            }
        });
    }
    
    // Update quotation
    function updateQuotation() {
        // Validate form
        if (!$('#quotation_date').val()) {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                text: 'Please select quotation date'
            });
            return;
        }
        
        if (!$('#valid_until').val()) {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                text: 'Please select valid until date'
            });
            return;
        }
        
        // Validate prices - modified to check if price is entered
        var hasPrice = false;
        var hasZeroPrice = false;
        var items = [];
        
        $('.unit-price').each(function() {
            var price = parseFloat($(this).val()) || 0;
            if (price > 0) {
                hasPrice = true;
            } else if ($(this).val() === "") {
                hasZeroPrice = true; // Field is empty
            }
            
            var quantity = parseInt($(this).data('quantity')) || 0;
            var total = price * quantity;
            
            items.push({
                pallet_type_id: $(this).data('pallet-id'),
                pallet_name: $(this).data('pallet-name'),
                length: $(this).data('length'),
                width: $(this).data('width'),
                quantity: quantity,
                unit_price: price,
                total_price: total,
                delivery_location_id: $(this).data('location-id') || null
            });
        });
        
        // Check if any price fields are empty
        if (hasZeroPrice) {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                text: 'Please enter unit prices for all items'
            });
            return;
        }
        
        if (!hasPrice) {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                text: 'Please enter unit prices greater than zero for items'
            });
            return;
        }
        
        // Prepare data
        var formData = {
            quotation_id: $('#quotation_id').val(),
            quotation_date: $('#quotation_date').val(),
            valid_until: $('#valid_until').val(),
            subtotal: $('#subtotal').val(),
            discount: $('#discount').val(),
            tax: $('#tax').val(),
            total_amount: $('#total_amount').val(),
            notes: $('#notes').val(),
            items: JSON.stringify(items)
        };
        
        // Submit via AJAX
        $.ajax({
            url: '<?php echo base_url(); ?>Quotation/update_quotation',
            type: 'POST',
            data: formData,
            beforeSend: function() {
                $('#btnCreateQuotation').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');
            },
            success: function(response) {
                try {
                    var result = JSON.parse(response);
                    if (result.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: result.message,
                            timer: 2000,
                            showConfirmButton: false
                        });
                        $('#tblquotations').DataTable().ajax.reload(null, false);
                        cancelEdit();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: result.message || 'Error updating quotation'
                        });
                    }
                } catch(e) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error updating quotation'
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error updating quotation'
                });
            },
            complete: function() {
                $('#btnCreateQuotation').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Update Quotation');
            }
        });
    }
    
    // Clear form
    function clearForm() {
        $('#edit_mode').val('0');
        $('#quotation_id').val('');
        $('#inquiry_select').val('');
        $('#customer_display').html('Select an inquiry to load customer details');
        $('#delivery_locations_group').hide();
        $('#delivery_locations_list').html('');
        $('#items_body').html('');
        $('#subtotal').val('0.00');
        $('#discount').val('0.00');
        $('#tax').val('0.00');
        $('#total_amount').val('0.00');
        $('#notes').val('');
        $('#customer_id').val('');
        $('#inquiry_id').val('');
        $('#formTitle').html('Create New Quotation');
        $('#btnSaveText').html('Create Quotation');
        $('#btnCancelEdit').hide();
        $('#btnClearForm').show();
        $('#inquiry_select_group').show();
        $('#btnCreateQuotation').html('<i class="fas fa-save mr-1"></i> Create Quotation');
    }
    
    // Cancel edit mode
    function cancelEdit() {
        clearForm();
    }
    
    // View quotation button in DataTable
    $(document).on('click', '.btnView', function() {
        var quotationId = $(this).data('id');
        viewQuotation(quotationId);
    });
    
    // Print quotation button in DataTable
    $(document).on('click', '.btnPrint', function() {
        var quotationId = $(this).data('id');
        window.open('<?php echo base_url(); ?>Quotation/print_quotation/' + quotationId, '_blank');
    });
    
    // Edit quotation button
    $(document).on('click', '.btnEdit', function() {
        var quotationId = $(this).data('id');
        editQuotation(quotationId);
    });
    
    // Confirm quotation button
    $(document).on('click', '.btnConfirm', function() {
        var quotationId = $(this).data('id');
        confirmQuotation(quotationId);
    });
    
    // Delete quotation button
    $(document).on('click', '.btnDelete', function() {
        var quotationId = $(this).data('id');
        deleteQuotation(quotationId);
    });
    
    // View quotation details
    function viewQuotation(quotationId) {
        $.ajax({
            url: '<?php echo base_url(); ?>Quotation/get_quotation_details/' + quotationId,
            type: 'GET',
            beforeSend: function() {
                $('#quotationDetails').html('<div class="text-center"><i class="fas fa-spinner fa-spin fa-2x"></i><br>Loading...</div>');
            },
            success: function(response) {
                try {
                    var result = JSON.parse(response);
                    if (result.success) {
                        displayQuotationDetails(result);
                        $('#btnPrintFromModal').data('id', quotationId);
                        $('#viewModal').modal('show');
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: result.message || 'Error loading quotation details'
                        });
                    }
                } catch(e) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error loading quotation details'
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error loading quotation details'
                });
            }
        });
    }
    
    // Edit quotation
    function editQuotation(quotationId) {
        $.ajax({
            url: '<?php echo base_url(); ?>Quotation/edit_quotation/' + quotationId,
            type: 'GET',
            beforeSend: function() {
                $('#customer_display').html('<i class="fas fa-spinner fa-spin"></i> Loading...');
                $('#delivery_locations_group').hide();
                $('#items_body').html('<tr><td colspan="4" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr>');
            },
            success: function(response) {
                try {
                    var result = JSON.parse(response);
                    if (result.success) {
                        loadQuotationForEdit(result);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: result.message || 'Error loading quotation for edit'
                        });
                    }
                } catch(e) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error loading quotation for edit'
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error loading quotation for edit'
                });
            }
        });
    }
    
    // Load quotation for edit
    function loadQuotationForEdit(data) {
        var quotation = data.quotation;
        var items = data.items;
        var locations = data.locations || [];
        
        // Set form to edit mode
        $('#edit_mode').val('1');
        $('#quotation_id').val(quotation.idtbl_quotation);
        $('#formTitle').html('Edit Quotation');
        $('#btnSaveText').html('Update Quotation');
        $('#btnCancelEdit').show();
        $('#btnClearForm').hide();
        
        // Hide inquiry selection for edit
        $('#inquiry_select_group').hide();
        
        // Set basic details
        $('#quotation_date').val(quotation.quotation_date);
        $('#valid_until').val(quotation.valid_until);
        $('#discount').val(quotation.discount);
        $('#tax').val(quotation.tax);
        $('#notes').val(quotation.notes);
        
        // Set customer details
        var customerHtml = '<strong>' + quotation.customer_name + '</strong>';
        $('#customer_display').html(customerHtml);
        
        // Show delivery locations if available
        if (locations.length > 0) {
            var locationsHtml = '<div class="small text-muted mb-2">Available Delivery Locations:</div>';
            locations.forEach(function(location) {
                locationsHtml += '<div class="mb-1">';
                locationsHtml += '<span class="badge badge-light mr-1">' + location.location_name + '</span>';
                locationsHtml += '<small>' + location.address_line_01;
                if (location.address_line_02) locationsHtml += ', ' + location.address_line_02;
                if (location.address_line_03) locationsHtml += ', ' + location.address_line_03;
                locationsHtml += '</small>';
                locationsHtml += '</div>';
            });
            $('#delivery_locations_list').html(locationsHtml);
            $('#delivery_locations_group').show();
        } else {
            $('#delivery_locations_group').hide();
        }
        
        // Load items
        var itemsHtml = '';
        if (items && items.length > 0) {
            items.forEach(function(item) {
                // Build location display
                var locationDisplay = '';
                if (item.delivery_location_id) {
                    locationDisplay = '<span class="badge badge-info">' + 
                                     (item.delivery_location || item.location_name || 'Location #' + item.delivery_location_id) + 
                                     '</span>';
                }
                
                itemsHtml += '<tr>';
                itemsHtml += '<td>' + item.pallet_name + ' (' + item.length + '×' + item.width + ')</td>';
                itemsHtml += '<td class="text-center">' + item.quantity + '</td>';
                itemsHtml += '<td>';
                itemsHtml += '<input type="number" class="form-control form-control-sm unit-price" ';
                itemsHtml += 'data-pallet-id="' + item.pallet_type_id + '" ';
                itemsHtml += 'data-pallet-name="' + item.pallet_name + '" ';
                itemsHtml += 'data-length="' + item.length + '" ';
                itemsHtml += 'data-width="' + item.width + '" ';
                itemsHtml += 'data-quantity="' + item.quantity + '" ';
                itemsHtml += 'data-location-id="' + (item.delivery_location_id || '') + '" ';
                itemsHtml += 'data-location-name="' + (item.delivery_location || item.location_name || '') + '" ';
                itemsHtml += 'step="0.01" min="0" value="' + item.unit_price + '">';
                itemsHtml += '</td>';
                itemsHtml += '<td class="text-center">' + locationDisplay + '</td>';
                itemsHtml += '</tr>';
            });
        } else {
            itemsHtml = '<tr><td colspan="4" class="text-center">No items found</td></tr>';
        }
        $('#items_body').html(itemsHtml);
        
        // Calculate and set totals
        calculateTotals();
        
        // Focus on first price field
        $('.unit-price:first').focus();
    }
    
    // Display quotation details in modal
    function displayQuotationDetails(data) {
        var quotation = data.quotation;
        var items = data.items;
        
        var html = '<div class="container-fluid">';
        
        // Header
        html += '<div class="row mb-3">';
        html += '<div class="col-md-6">';
        html += '<h5 class="font-weight-bold">Quotation: ' + quotation.quotation_no + '</h5>';
        html += '<small class="text-muted">Date: ' + quotation.quotation_date + '</small><br>';
        html += '<small class="text-muted">Valid Until: ' + quotation.valid_until + '</small>';
        html += '</div>';
        html += '<div class="col-md-6 text-right">';
        html += '<span class="badge badge-' + getStatusClass(quotation.status) + '">' + getStatusText(quotation.status) + '</span>';
        html += '</div>';
        html += '</div>';
        
        // If quotation is confirmed, show PO info
        if (quotation.status == 2) {
            html += '<div class="row mb-3">';
            html += '<div class="col-md-12">';
            html += '<div class="alert alert-success">';
            html += '<i class="fas fa-check-circle mr-2"></i>';
            html += '<strong>Quotation Confirmed!</strong> This quotation has been converted to a Purchase Order.';
            html += '</div></div></div>';
        }
        
        // Customer Details
        html += '<div class="row mb-3">';
        html += '<div class="col-md-6">';
        html += '<div class="card border-light">';
        html += '<div class="card-header bg-light py-1"><strong>Customer</strong></div>';
        html += '<div class="card-body p-2">';
        html += '<strong>' + quotation.customer_name + '</strong>';
        html += '</div></div></div>';
        
        // Summary
        html += '<div class="col-md-6">';
        html += '<div class="card border-light">';
        html += '<div class="card-header bg-light py-1"><strong>Summary</strong></div>';
        html += '<div class="card-body p-2">';
        html += '<div class="row">';
        html += '<div class="col-6">Subtotal:</div>';
        html += '<div class="col-6 text-right">Rs. ' + parseFloat(quotation.subtotal).toFixed(2) + '</div>';
        html += '<div class="col-6">Discount:</div>';
        html += '<div class="col-6 text-right">Rs. ' + parseFloat(quotation.discount).toFixed(2) + '</div>';
        html += '<div class="col-6">Tax:</div>';
        html += '<div class="col-6 text-right">Rs. ' + parseFloat(quotation.tax).toFixed(2) + '</div>';
        html += '<div class="col-6"><strong>Total:</strong></div>';
        html += '<div class="col-6 text-right"><strong>Rs. ' + parseFloat(quotation.total_amount).toFixed(2) + '</strong></div>';
        html += '</div></div></div></div></div>';
        
        // Items Table
        html += '<div class="row">';
        html += '<div class="col-12">';
        html += '<div class="table-responsive">';
        html += '<table class="table table-bordered table-sm">';
        html += '<thead class="thead-light">';
        html += '<tr>';
        html += '<th>#</th>';
        html += '<th>Pallet Type</th>';
        html += '<th class="text-center">Dimensions</th>';
        html += '<th class="text-center">Quantity</th>';
        html += '<th class="text-right">Unit Price</th>';
        html += '<th class="text-right">Total</th>';
        html += '<th class="text-center">Delivery Location</th>';
        html += '</tr></thead><tbody>';
        
        var total = 0;
        items.forEach(function(item, index) {
            // Build delivery location display
            var locationDisplay = '-';
            if (item.delivery_location_id) {
                locationDisplay = '<div class="small">';
                locationDisplay += '<strong>' + (item.delivery_location || item.location_name || 'Location') + '</strong>';
                if (item.address_line_01) {
                    locationDisplay += '<br>' + item.address_line_01;
                    if (item.address_line_02) locationDisplay += ', ' + item.address_line_02;
                    if (item.address_line_03) locationDisplay += ', ' + item.address_line_03;
                }
                locationDisplay += '</div>';
            }
            
            html += '<tr>';
            html += '<td>' + (index + 1) + '</td>';
            html += '<td>' + item.pallet_name + '</td>';
            html += '<td class="text-center">' + item.length + ' × ' + item.width + '</td>';
            html += '<td class="text-center">' + item.quantity + '</td>';
            html += '<td class="text-right">Rs. ' + parseFloat(item.unit_price).toFixed(2) + '</td>';
            html += '<td class="text-right">Rs. ' + parseFloat(item.total_price).toFixed(2) + '</td>';
            html += '<td class="text-center">' + locationDisplay + '</td>';
            html += '</tr>';
            total += parseFloat(item.total_price);
        });
        
        html += '</tbody></table></div></div></div>';
        
        // Notes
        if (quotation.notes) {
            html += '<div class="row mt-3">';
            html += '<div class="col-12">';
            html += '<div class="card border-light">';
            html += '<div class="card-header bg-light py-1"><strong>Notes</strong></div>';
            html += '<div class="card-body p-2">' + quotation.notes + '</div>';
            html += '</div></div></div>';
        }
        
        html += '</div>'; // container-fluid
        
        $('#quotationDetails').html(html);
    }
    
    // Confirm quotation
    function confirmQuotation(quotationId) {
        Swal.fire({
            title: 'Confirm Quotation',
            html: '<strong>This will:</strong><br>' +
                  '1. Convert quotation to a Purchase Order<br>' +
                  '2. Create a new PO number<br>' +
                  '3. Update inquiry status to "Processing"<br>' +
                  '4. Preserve delivery locations in PO<br><br>' +
                  '<small class="text-muted">The original quotation data will be preserved.</small>',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, confirm it!',
            cancelButtonText: 'Cancel',
            width: 500
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?php echo base_url(); ?>Quotation/update_status/' + quotationId + '/2',
                    type: 'GET',
                    success: function(response) {
                        try {
                            var result = JSON.parse(response);
                            if (result.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Confirmed!',
                                    html: '<strong>Quotation Confirmed Successfully!</strong><br>' +
                                          'Purchase Order: <strong>' + result.po_no + '</strong> created.<br><br>' +
                                          '<small>The purchase order is now available in the system.</small>',
                                    timer: 3000,
                                    showConfirmButton: true
                                });
                                $('#tblquotations').DataTable().ajax.reload(null, false);
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: result.message || 'Error confirming quotation'
                                });
                            }
                        } catch(e) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Error confirming quotation'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error confirming quotation'
                        });
                    }
                });
            }
        });
    }
    
    // Delete quotation
    function deleteQuotation(quotationId) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This will delete the quotation. You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?php echo base_url(); ?>Quotation/delete_quotation/' + quotationId,
                    type: 'GET',
                    success: function(response) {
                        try {
                            var result = JSON.parse(response);
                            if (result.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted!',
                                    text: result.message,
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                                $('#tblquotations').DataTable().ajax.reload(null, false);
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: result.message || 'Error deleting quotation'
                                });
                            }
                        } catch(e) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Error deleting quotation'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error deleting quotation'
                        });
                    }
                });
            }
        });
    }
    
    // Helper functions for status
    function getStatusText(status) {
        var statusMap = {
            1: 'Draft',
            2: 'Confirmed',
            3: 'Deleted',
            4: 'Cancelled'
        };
        return statusMap[status] || 'Unknown';
    }
    
    function getStatusClass(status) {
        var classMap = {
            1: 'warning',
            2: 'success',
            3: 'secondary',
            4: 'danger'
        };
        return classMap[status] || 'secondary';
    }
});
</script>
<?php include "include/footer.php"; ?>
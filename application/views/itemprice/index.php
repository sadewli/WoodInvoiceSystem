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
                            <div class="page-header-icon"><i data-feather="dollar-sign"></i></div>
                            <span>Item Price Management</span>
                        </h1>
                        <div class="page-header-subtitle">Manage prices for pallets from customer inquiries</div>
                    </div>
                </div>
            </div>
            <div class="container-fluid mt-2 p-0 p-2">
                <div class="card">
                    <div class="card-body p-0 p-2">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header bg-light py-2">
                                        <h6 class="m-0 font-weight-bold">Add/Edit Price</h6>
                                    </div>
                                    <div class="card-body">
                                        <form method="post" autocomplete="off" id="priceForm">
                                            <div class="form-group mb-3">
                                                <label class="small font-weight-bold text-dark">Date *</label>
                                                <input type="date" class="form-control form-control-sm"
                                                    value="<?php echo date("Y-m-d"); ?>" name="date" id="date" required>
                                            </div>
                                            <div class="form-group mb-3">
                                                <label class="small font-weight-bold">Customer *</label>
                                                <select class="form-control form-control-sm select2" name="customer"
                                                    id="customer" required style="width: 100%;">
                                                    <option value="">Select customer</option>
                                                    <?php foreach ($customers->result() as $customer): ?>
                                                        <option value="<?php echo $customer->idtbl_customer_master; ?>">
                                                            <?php echo $customer->customer_name; ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="form-group mb-3">
                                                <label class="small font-weight-bold">Pallet Type *</label>
                                                <select class="form-control form-control-sm select2" name="item"
                                                    id="item" required style="width: 100%;" disabled>
                                                    <option value="">First select a customer</option>
                                                </select>
                                                <small class="text-muted">Shows only pallet types from approved inquiries</small>
                                            </div>
                                            <div class="form-group mb-3">
                                                <label class="small font-weight-bold">Price (Rs.) *</label>
                                                <div class="input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">Rs.</span>
                                                    </div>
                                                    <input type="number" step="0.01" min="0" 
                                                        class="form-control" name="price" id="price" 
                                                        required placeholder="0.00">
                                                </div>
                                            </div>
                                            <div class="form-group mb-3">
                                                <label class="small font-weight-bold">Comments</label>
                                                <textarea name="comments" class="form-control form-control-sm" 
                                                    id="comments" rows="3" 
                                                    placeholder="Enter any notes or comments..."></textarea>
                                            </div>

                                            <div class="form-group mt-4">
                                                <input type="hidden" name="recordOption" id="recordOption" value="1">
                                                <input type="hidden" name="recordID" id="recordID" value="">
                                                
                                                <button type="button" id="btnCancel" 
                                                    class="btn btn-secondary btn-sm mr-2" style="display:none;">
                                                    <i class="fas fa-times"></i> Cancel
                                                </button>
                                                
                                                <button type="submit" id="submitBtn" 
                                                    class="btn btn-primary btn-sm">
                                                    <i class="far fa-save"></i> Save Price
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-header bg-light py-2">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h6 class="m-0 font-weight-bold">Price List</h6>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-outline-primary btn-sm" 
                                                    onclick="$('#tblitemprices').DataTable().ajax.reload();">
                                                    <i class="fas fa-sync-alt"></i> Refresh
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-sm mb-0" 
                                                id="tblitemprices" style="width:100%">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th width="5%">#</th>
                                                        <th width="25%">Pallet Type</th>
                                                        <th width="15%">Price (Rs.)</th>
                                                        <th width="20%">Customer</th>
                                                        <th width="10%">Status</th>
                                                        <th width="15%">Date</th>
                                                        <th width="10%" class="text-center">Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <!-- Data loaded via DataTable -->
                                                </tbody>
                                            </table>
                                        </div>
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

<!-- Include Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2-bootstrap-theme/0.1.0-beta.10/select2-bootstrap.min.css">

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function () {
        var addcheck = '<?php echo isset($menuaccess->addcheck) ? $menuaccess->addcheck : 1; ?>';
        var editcheck = '<?php echo isset($menuaccess->editcheck) ? $menuaccess->editcheck : 1; ?>';
        var statuscheck = '<?php echo isset($menuaccess->statuscheck) ? $menuaccess->statuscheck : 1; ?>';
        var deletecheck = '<?php echo isset($menuaccess->deletecheck) ? $menuaccess->deletecheck : 1; ?>';

        // Initialize Select2
        $('.select2').select2({
            theme: 'bootstrap',
            width: '100%',
            placeholder: 'Select an option',
            allowClear: true
        });

        // Initialize DataTable
        var dataTable = $('#tblitemprices').DataTable({
            "destroy": true,
            "processing": true,
            "serverSide": true,
            "ajax": {
                "url": "<?php echo base_url('Itemprice/GetItemPriceList'); ?>",
                "type": "POST",
                "dataSrc": function (json) {
                    return json.data;
                },
                "error": function(xhr, error, thrown) {
                    console.error("DataTable error:", error, thrown);
                    showNotification('danger', 'Error loading data. Please refresh the page.');
                }
            },
            "columns": [
                { 
                    "data": "0",
                    "className": "text-center",
                    "orderable": false
                },
                { 
                    "data": "1",
                    "render": function(data) {
                        return data || '<span class="text-muted">N/A</span>';
                    }
                },
                { 
                    "data": "2",
                    "className": "text-right font-weight-bold",
                    "render": function(data) {
                        return data ? 'Rs. ' + data : 'Rs. 0.00';
                    }
                },
                { 
                    "data": "5",
                    "render": function(data) {
                        return data || '<span class="text-muted">N/A</span>';
                    }
                },
                { 
                    "data": "4",
                    "className": "text-center",
                    "render": function(data) {
                        if (data == 1) {
                            return '<span class="badge badge-success">Active</span>';
                        } else if (data == 2) {
                            return '<span class="badge badge-warning">Inactive</span>';
                        } else {
                            return '<span class="badge badge-danger">Deleted</span>';
                        }
                    }
                },
                { 
                    "data": "6",
                    "className": "text-center"
                },
                {
                    "data": null,
                    "orderable": false,
                    "searchable": false,
                    "className": "text-center",
                    "render": function(data, type, row) {
                        var buttons = '<div class="btn-group btn-group-sm" role="group">';
                        
                        // Edit button
                        if (editcheck == 1) {
                            buttons += '<button class="btn btn-outline-primary btn-sm btnEdit mr-1" ' +
                                      'data-id="' + row[0] + '" title="Edit Price">' +
                                      '<i class="fas fa-edit"></i></button>';
                        }
                        
                        // Status toggle button
                        if (statuscheck == 1) {
                            if (row[4] == 1) {
                                buttons += '<button class="btn btn-outline-warning btn-sm mr-1 btnStatus" ' +
                                          'data-id="' + row[0] + '" data-status="2" title="Deactivate">' +
                                          '<i class="fas fa-ban"></i></button>';
                            } else if (row[4] == 2) {
                                buttons += '<button class="btn btn-outline-success btn-sm mr-1 btnStatus" ' +
                                          'data-id="' + row[0] + '" data-status="1" title="Activate">' +
                                          '<i class="fas fa-check"></i></button>';
                            }
                        }
                        
                        // Delete button
                        if (deletecheck == 1) {
                            buttons += '<button class="btn btn-outline-danger btn-sm btnDelete" ' +
                                      'data-id="' + row[0] + '" title="Delete">' +
                                      '<i class="fas fa-trash"></i></button>';
                        }
                        
                        buttons += '</div>';
                        return buttons;
                    }
                }
            ],
            "order": [[0, "desc"]],
            "responsive": true,
            "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
            "pageLength": 10,
            "language": {
                "emptyTable": "No price records found",
                "processing": '<div class="spinner-border spinner-border-sm text-primary" role="status">' +
                             '<span class="sr-only">Loading...</span></div>',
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
            },
            "initComplete": function(settings, json) {
                // Add custom search box
                $('#tblitemprices_filter').addClass('float-right');
                $('.dataTables_filter input').addClass('form-control form-control-sm').attr('placeholder', 'Search...');
            }
        });

        // Customer change handler
        $('#customer').change(function () {
            var customer_id = $(this).val();
            var $itemSelect = $('#item');
            
            if (customer_id) {
                // Enable item select
                $itemSelect.prop('disabled', false).html('<option value="">Loading...</option>');
                
                $.ajax({
                    url: '<?php echo base_url("Itemprice/get_approved_inquiry_items"); ?>/' + customer_id,
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $itemSelect.empty().append('<option value="">Select Pallet Type</option>');
                        
                        if (data.length > 0) {
                            $.each(data, function (key, value) {
                                $itemSelect.append('<option value="' + value.pallet_id + '">' + 
                                                   value.item_name + '</option>');
                            });
                            showNotification('success', 'Loaded ' + data.length + ' pallet types from approved inquiries');
                        } else {
                            $itemSelect.append('<option value="">No approved inquiries found</option>');
                            $itemSelect.prop('disabled', true);
                            showNotification('warning', 'No approved inquiries found for this customer');
                        }
                        $itemSelect.trigger('change');
                    },
                    error: function (xhr, status, error) {
                        console.error('Error:', error);
                        $itemSelect.empty().append('<option value="">Error loading pallet types</option>');
                        showNotification('danger', 'Error loading pallet types. Please try again.');
                    }
                });
            } else {
                $itemSelect.empty().append('<option value="">First select a customer</option>');
                $itemSelect.prop('disabled', true);
            }
        });

        // Edit button handler
        $(document).on('click', '.btnEdit', function () {
            var id = $(this).data('id');
            
            $.ajax({
                type: "POST",
                data: { recordID: id },
                url: '<?php echo base_url('Itemprice/Itempriceedit'); ?>',
                beforeSend: function() {
                    showLoading();
                },
                success: function (result) {
                    try {
                        var obj = JSON.parse(result);
                        
                        if (obj.error) {
                            showNotification('danger', obj.error);
                            return;
                        }
                        
                        // Fill form with existing data
                        $('#recordID').val(obj.id);
                        $('#date').val(obj.date);
                        $('#customer').val(obj.customer).trigger('change');
                        $('#price').val(obj.price);
                        $('#comments').val(obj.comments);
                        $('#recordOption').val('2');
                        $('#submitBtn').html('<i class="far fa-save"></i> Update Price');
                        $('#btnCancel').show();
                        
                        // Set the item after customer is loaded
                        setTimeout(function() {
                            $('#item').val(obj.item).trigger('change');
                        }, 1000);
                        
                        showNotification('info', 'Editing price for ' + obj.item_name);
                        
                    } catch (e) {
                        console.error('Error parsing response:', e, result);
                        showNotification('danger', 'Error loading price data');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error:', error);
                    showNotification('danger', 'Error loading price data');
                }
            });
        });

        // Status change handler
        $(document).on('click', '.btnStatus', function () {
            var id = $(this).data('id');
            var status = $(this).data('status');
            var confirmMsg = status == 2 ? 
                "Are you sure you want to deactivate this price record?" : 
                "Are you sure you want to activate this price record?";

            if (confirm(confirmMsg)) {
                $.ajax({
                    url: '<?php echo base_url('Itemprice/Itempricestatus/'); ?>' + id + '/' + status,
                    type: 'POST',
                    beforeSend: function() {
                        showLoading();
                    },
                    success: function (response) {
                        try {
                            var result = JSON.parse(response);
                            if (result.success) {
                                showNotification('success', result.message);
                                dataTable.ajax.reload();
                            } else {
                                showNotification('danger', result.message);
                            }
                        } catch (e) {
                            dataTable.ajax.reload();
                            showNotification('success', 'Status updated successfully');
                        }
                    },
                    error: function() {
                        showNotification('danger', 'Error updating status');
                    }
                });
            }
        });

        // Delete handler
        $(document).on('click', '.btnDelete', function () {
            var id = $(this).data('id');
            if (confirm("Are you sure you want to delete this price record? This action cannot be undone.")) {
                $.ajax({
                    url: '<?php echo base_url('Itemprice/Itempricestatus/'); ?>' + id + '/3',
                    type: 'POST',
                    beforeSend: function() {
                        showLoading();
                    },
                    success: function (response) {
                        try {
                            var result = JSON.parse(response);
                            if (result.success) {
                                showNotification('success', result.message);
                                dataTable.ajax.reload();
                            } else {
                                showNotification('danger', result.message);
                            }
                        } catch (e) {
                            dataTable.ajax.reload();
                            showNotification('success', 'Record deleted successfully');
                        }
                    },
                    error: function() {
                        showNotification('danger', 'Error deleting record');
                    }
                });
            }
        });

        // Cancel edit button
        $('#btnCancel').click(function() {
            if (confirm('Cancel editing? All changes will be lost.')) {
                resetForm();
            }
        });

        // Form submit handler
        $('#priceForm').submit(function(e) {
            e.preventDefault();
            
            // Validate form
            if (!$('#customer').val()) {
                showNotification('warning', 'Please select a customer');
                $('#customer').focus();
                return false;
            }
            
            if (!$('#item').val() || $('#item').prop('disabled')) {
                showNotification('warning', 'Please select a valid pallet type');
                $('#item').focus();
                return false;
            }
            
            var price = $('#price').val();
            if (!price || parseFloat(price) <= 0) {
                showNotification('warning', 'Please enter a valid price (greater than 0)');
                $('#price').focus();
                return false;
            }
            
            // Submit form via AJAX
            var formData = $(this).serialize();
            var submitBtn = $('#submitBtn');
            var originalText = submitBtn.html();
            
            submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
            
            $.ajax({
                url: '<?php echo base_url('Itemprice/Itempriceinsertupdate'); ?>',
                type: 'POST',
                data: formData,
                success: function(response) {
                    submitBtn.prop('disabled', false).html(originalText);
                    
                    try {
                        var result = JSON.parse(response);
                        
                        if (result.status == 1) {
                            showNotification('success', result.message);
                            resetForm();
                            dataTable.ajax.reload();
                        } else {
                            showNotification(result.type || 'warning', result.message);
                        }
                    } catch (e) {
                        console.error('Parse error:', e, response);
                        showNotification('danger', 'Error processing response');
                    }
                },
                error: function(xhr, status, error) {
                    submitBtn.prop('disabled', false).html(originalText);
                    showNotification('danger', 'Error saving record: ' + error);
                }
            });
            
            return false;
        });

        // Reset form function
        function resetForm() {
            $('#priceForm')[0].reset();
            $('#recordID').val('');
            $('#recordOption').val('1');
            $('#submitBtn').html('<i class="far fa-save"></i> Save Price');
            $('#btnCancel').hide();
            $('#item').empty().append('<option value="">First select a customer</option>')
                      .prop('disabled', true).trigger('change');
            $('#customer').val('').trigger('change');
            $('#date').val('<?php echo date("Y-m-d"); ?>');
            
            // Reinitialize select2
            $('.select2').trigger('change');
        }

        // Show notification function
        function showNotification(type, message) {
            // Remove existing notifications
            $('.alert-dismissible').alert('close');
            
            // Create notification
            var alertClass = 'alert-' + type;
            var icon = '';
            
            switch(type) {
                case 'success': icon = 'check-circle'; break;
                case 'warning': icon = 'exclamation-triangle'; break;
                case 'danger': icon = 'times-circle'; break;
                default: icon = 'info-circle';
            }
            
            var notification = $('<div class="alert ' + alertClass + ' alert-dismissible fade show mb-3" role="alert">' +
                '<i class="fas fa-' + icon + ' mr-2"></i>' + message +
                '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                '<span aria-hidden="true">&times;</span></button></div>');
            
            // Add to top of card body
            $('.card-body').first().prepend(notification);
            
            // Auto remove after 5 seconds
            setTimeout(function() {
                notification.alert('close');
            }, 5000);
        }

        // Show loading function
        function showLoading() {
            // You can add a loading overlay here if needed
            console.log('Loading...');
        }
        
        // Initial setup
        resetForm();
    });
</script>
<?php include "include/footer.php"; ?>
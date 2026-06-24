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
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h1 class="page-header-title font-weight-light mb-0">
                                    <div class="page-header-icon"><i class="fas fa-map-marker-alt"></i></div>
                                    <span>📍 Customer Delivery Locations</span>
                                </h1>
                            </div>
                            <div>
                                <?php if($addcheck == 1): ?>
                                <button type="button" class="btn btn-primary btn-sm" id="addNewBtn">
                                    <i class="fas fa-plus-circle"></i> Add New Delivery Location
                                </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-body p-2">
                        <!-- DELIVERY LOCATIONS LIST TABLE -->
                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive pb-3">
                                    <table class="table table-bordered table-striped table-sm nowrap w-100" id="dataTable">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>ID</th>
                                                <th>Customer</th>
                                                <th>Customer Code</th>
                                                <th>Location Name</th>
                                                <th>Address</th>
                                                <th>City</th>
                                                <th>Default</th>
                                                <th>Status</th>
                                                <th class="text-right">Actions</th>
                                            </tr>
                                        </thead>
                                    </table>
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

<!-- Add/Edit Delivery Location Modal -->
<div class="modal fade" id="deliveryLocationModal" tabindex="-1" role="dialog" aria-labelledby="deliveryLocationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="deliveryLocationModalLabel">
                    <i class="fas fa-map-marker-alt"></i> Add New Delivery Location
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-white">&times;</span>
                </button>
            </div>
            <form id="deliveryLocationForm" autocomplete="off">
                <div class="modal-body">
                    <div class="container-fluid">
                        <div class="row">
                            <!-- Customer Selection -->
                            <div class="col-md-6 mb-3">
                                <label class="small font-weight-bold">Customer <span class="text-danger">*</span></label>
                                <select class="form-control form-control-sm" name="customer_id" id="customer_id" required>
                                    <option value="">Select Customer</option>
                                    <?php 
                                    if(isset($customers) && $customers['status'] == 'success') {
                                        foreach($customers['data'] as $customer) {
                                            echo '<option value="'.$customer['id'].'">'.$customer['customer_code'].' - '.$customer['customer_name'].'</option>';
                                        }
                                    }
                                    ?>
                                </select>
                                <small class="form-text text-muted">Select customer</small>
                            </div>
                            
                            <!-- Location Name -->
                            <div class="col-md-6 mb-3">
                                <label class="small font-weight-bold">Location Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="location_name" id="location_name" required placeholder="e.g., Main Office, Warehouse, Branch">
                                <small class="form-text text-muted">Enter location name</small>
                            </div>
                        </div>
                        
                        <!-- Address Section -->
                        <div class="card border-info mb-3">
                            <div class="card-header bg-info text-white py-2">
                                <h6 class="mb-0"><i class="fas fa-home"></i> Delivery Address Details</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <!-- Address Line 01 -->
                                    <div class="col-md-6 mb-2">
                                        <label class="small font-weight-bold">Address Line 01 <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-sm" name="address_line_01" id="address_line_01" required placeholder="Street address, building number">
                                        <small class="form-text text-muted">Primary address line</small>
                                    </div>
                                    
                                    <!-- Address Line 02 -->
                                    <div class="col-md-6 mb-2">
                                        <label class="small font-weight-bold">Address Line 02</label>
                                        <input type="text" class="form-control form-control-sm" name="address_line_02" id="address_line_02" placeholder="Apartment, suite, unit, building">
                                        <small class="form-text text-muted">Secondary address line</small>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <!-- Address Line 03 -->
                                    <div class="col-md-6 mb-2">
                                        <label class="small font-weight-bold">Address Line 03</label>
                                        <input type="text" class="form-control form-control-sm" name="address_line_03" id="address_line_03" placeholder="Additional address information">
                                        <small class="form-text text-muted">Tertiary address line</small>
                                    </div>
                                    
                                    <!-- City -->
                                    <div class="col-md-6 mb-2">
                                        <label class="small font-weight-bold">City</label>
                                        <input type="text" class="form-control form-control-sm" name="city" id="city" placeholder="City">
                                        <small class="form-text text-muted">Enter city name</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <!-- Note -->
                            <div class="col-md-8 mb-3">
                                <label class="small font-weight-bold">Note</label>
                                <textarea class="form-control form-control-sm" name="note" id="note" rows="2" placeholder="Additional notes about this location"></textarea>
                                <small class="form-text text-muted">Optional: Add notes</small>
                            </div>
                            
                            <!-- Default Location Checkbox -->
                            <div class="col-md-4 mb-3">
                                <div class="custom-control custom-checkbox mt-4">
                                    <input type="checkbox" class="custom-control-input" name="is_default" id="is_default" value="1">
                                    <label class="custom-control-label" for="is_default">
                                        <span class="font-weight-bold text-primary">Set as Default Location</span>
                                    </label>
                                    <small class="form-text text-muted">Mark this as primary delivery location</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                        <i class="fas fa-times"></i> Close
                    </button>
                    <button type="submit" class="btn btn-primary btn-sm" id="submitBtn">
                        <i class="far fa-save"></i> Save Location
                    </button>
                    <input type="hidden" name="recordOption" id="recordOption" value="1">
                    <input type="hidden" name="recordID" id="recordID" value="">
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Details Modal -->
<div class="modal fade" id="viewDetailsModal" tabindex="-1" role="dialog" aria-labelledby="viewDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="viewDetailsModalLabel">
                    <i class="fas fa-eye"></i> Delivery Location Details
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-white">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="locationDetails"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                    <i class="fas fa-times"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>

<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        var addcheck = <?php echo isset($addcheck) ? $addcheck : 0; ?>;
        var editcheck = <?php echo isset($editcheck) ? $editcheck : 0; ?>;
        var statuscheck = <?php echo isset($statuscheck) ? $statuscheck : 0; ?>;
        var deletecheck = <?php echo isset($deletecheck) ? $deletecheck : 0; ?>;

        // Initialize DataTable
        var dataTable = $('#dataTable').DataTable({
            "destroy": true,
            "processing": true,
            "serverSide": true,
            "responsive": true,
            "ajax": {
                "url": "<?php echo base_url() ?>scripts/customerLocationList.php",
                "type": "POST",
                "data": function(d) {
                    d.userID = '<?php echo $_SESSION['userid']; ?>';
                },
                "error": function(xhr, error, thrown) {
                    console.log('DataTables error:', error);
                }
            },
            "order": [[ 0, "desc" ]],
            "columns": [
                { "data": "id" },
                { 
                    "data": "customer_name",
                    "render": function(data) {
                        return data ? data : '-';
                    }
                },
                { 
                    "data": "customer_code",
                    "render": function(data) {
                        return data ? data : '-';
                    }
                },
                { 
                    "data": "location_name",
                    "render": function(data) {
                        return data ? data : '-';
                    }
                },
                { 
                    "data": "address_line_01",
                    "render": function(data, type, full) {
                        var address = data || '';
                        if(full['address_line_02'] && full['address_line_02'] != '-') {
                            address += ', ' + full['address_line_02'];
                        }
                        if(full['city'] && full['city'] != '-') {
                            address += ', ' + full['city'];
                        }
                        return address || '-';
                    }
                },
                { 
                    "data": "city",
                    "render": function(data) {
                        return data && data != '-' ? data : '-';
                    }
                },
                {
                    "data": "is_default",
                    "render": function(data) {
                        if(data == 1) {
                            return '<span class="badge badge-success">Yes</span>';
                        } else {
                            return '<span class="badge badge-secondary">No</span>';
                        }
                    }
                },
                {
                    "data": "status",
                    "render": function(data) {
                        if(data == 1) {
                            return '<span class="badge badge-success">Active</span>';
                        } else if(data == 2) {
                            return '<span class="badge badge-warning">Inactive</span>';
                        } else {
                            return '<span class="badge badge-danger">Deleted</span>';
                        }
                    }
                },
                {
                    "targets": -1,
                    "className": 'text-right',
                    "data": null,
                    "render": function(data, type, full) {
                        var button = '';
                        
                        // View Button
                        button += '<button class="btn btn-info btn-sm btnView mr-1" data-id="' + full['id'] + '" title="View Details"><i class="fas fa-eye"></i></button>';
                        
                        // Set Default Button (only if not already default)
                        if(full['is_default'] == 0 && full['status'] == 1) {
                            button += '<button class="btn btn-success btn-sm btnSetDefault mr-1" data-id="' + full['id'] + '" data-customer="' + full['customer_id'] + '" title="Set as Default"><i class="fas fa-star"></i></button>';
                        }
                        
                        // Edit Button
                        if(editcheck == 1 && full['status'] == 1) {
                            button += '<button class="btn btn-primary btn-sm btnEdit mr-1" data-id="' + full['id'] + '" title="Edit"><i class="fas fa-pen"></i></button>';
                        }
                        
                        // Deactivate/Activate Button
                        if(statuscheck == 1) {
                            if(full['status'] == 1) {
                                button += '<button class="btn btn-warning btn-sm btnStatus mr-1" data-id="' + full['id'] + '" data-type="2" title="Deactivate"><i class="fas fa-ban"></i></button>';
                            } else if(full['status'] == 2) {
                                button += '<button class="btn btn-success btn-sm btnStatus mr-1" data-id="' + full['id'] + '" data-type="1" title="Activate"><i class="fas fa-check"></i></button>';
                            }
                        }
                        
                        // Delete Button
                        if(deletecheck == 1 && full['status'] != 3) {
                            button += '<button class="btn btn-danger btn-sm btnDelete" data-id="' + full['id'] + '" title="Delete"><i class="fas fa-trash-alt"></i></button>';
                        }
                        
                        return '<div class="btn-group btn-group-sm">' + button + '</div>';
                    }
                }
            ],
            "columnDefs": [
                {
                    "targets": [1, 2, 3, 4, 5],
                    "className": "text-truncate"
                }
            ],
            "language": {
                "emptyTable": "No delivery locations found",
                "processing": "Loading...",
                "search": "Search:",
                "lengthMenu": "Show _MENU_ entries",
                "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                "infoEmpty": "Showing 0 to 0 of 0 entries",
                "infoFiltered": "(filtered from _MAX_ total entries)",
                "zeroRecords": "No matching records found"
            }
        });

        // Show Add New Location Modal
        $('#addNewBtn').on('click', function() {
            if(addcheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to add new delivery locations.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            resetForm();
            $('#deliveryLocationModalLabel').html('<i class="fas fa-plus-circle"></i> Add New Delivery Location');
            $('#submitBtn').html('<i class="far fa-save"></i> Save Location');
            $('#recordOption').val('1');
            $('#deliveryLocationModal').modal('show');
        });

        // Form submission handler
        $('#deliveryLocationForm').on('submit', function(e) {
            e.preventDefault();
            
            var isEdit = $('#recordOption').val() == '2';
            
            // Form validation
            var errors = [];
            
            if(!$('#customer_id').val()) {
                errors.push('Customer selection is required');
            }
            
            if(!$('#location_name').val()) {
                errors.push('Location name is required');
            }
            
            if(!$('#address_line_01').val() && !$('#address_line_02').val() && !$('#address_line_03').val()) {
                errors.push('At least one address line is required');
            }
            
            if(errors.length > 0) {
                Swal.fire({
                    title: 'Validation Error!',
                    html: '<ul class="text-left"><li>' + errors.join('</li><li>') + '</li></ul>',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            var formData = $(this).serialize();
            
            Swal.fire({
                title: isEdit ? 'Update Delivery Location?' : 'Add New Delivery Location?',
                text: isEdit ? 'Are you sure you want to update this delivery location?' : 'Are you sure you want to add this new delivery location?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: isEdit ? 'Yes, update it!' : 'Yes, add it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Processing...',
                        text: 'Please wait',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    $.ajax({
                        type: "POST",
                        url: '<?php echo base_url() ?>Cuslocation/CustomerLocationInsertUpdate',
                        data: formData,
                        dataType: 'json',
                        success: function(response) {
                            Swal.close();
                            
                            if(response.status == 'success') {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    $('#deliveryLocationModal').modal('hide');
                                    resetForm();
                                    dataTable.ajax.reload(null, false);
                                });
                            } else {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK'
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.close();
                            Swal.fire({
                                title: 'Error!',
                                text: 'An error occurred: ' + error,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                }
            });
        });

        // View button click
        $('#dataTable tbody').on('click', '.btnView', function() {
            var id = $(this).data('id');
            
            $.ajax({
                type: "POST",
                data: { recordID: id },
                url: '<?php echo base_url() ?>Cuslocation/CustomerLocationEdit',
                dataType: 'json',
                success: function(response) {
                    if(response.status == 'success') {
                        var detailsHtml = `
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Location ID:</strong> ${response.data.id}</p>
                                    <p><strong>Customer:</strong> ${response.data.customer_name || '-'} (${response.data.customer_code || '-'})</p>
                                    <p><strong>Location Name:</strong> ${response.data.location_name || '-'}</p>
                                    <p><strong>City:</strong> ${response.data.city != '-' ? response.data.city : '-'}</p>
                                    <p><strong>Default Location:</strong> 
                                        ${response.data.is_default == 1 ? '<span class="badge badge-success">Yes</span>' : '<span class="badge badge-secondary">No</span>'}
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border-info">
                                        <div class="card-header bg-info text-white py-1">
                                            <strong>Address Details</strong>
                                        </div>
                                        <div class="card-body p-2">
                                            <p><strong>Address Line 01:</strong> ${response.data.address_line_01 != '-' ? response.data.address_line_01 : '-'}</p>
                                            <p><strong>Address Line 02:</strong> ${response.data.address_line_02 != '-' ? response.data.address_line_02 : '-'}</p>
                                            <p><strong>Address Line 03:</strong> ${response.data.address_line_03 != '-' ? response.data.address_line_03 : '-'}</p>
                                        </div>
                                    </div>
                                    <p class="mt-2"><strong>Note:</strong> ${response.data.note || '-'}</p>
                                    <p><strong>Status:</strong> 
                                        ${response.data.status == 1 ? '<span class="badge badge-success">Active</span>' : 
                                          response.data.status == 2 ? '<span class="badge badge-warning">Inactive</span>' : 
                                          '<span class="badge badge-danger">Deleted</span>'}
                                    </p>
                                </div>
                            </div>
                        `;
                        
                        $('#locationDetails').html(detailsHtml);
                        $('#viewDetailsModal').modal('show');
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: response.message,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to load location details',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        });

        // Set Default button click
        $('#dataTable tbody').on('click', '.btnSetDefault', function() {
            var id = $(this).data('id');
            var customer_id = $(this).data('customer');
            
            Swal.fire({
                title: 'Set as Default Location?',
                text: 'Are you sure you want to set this location as the default delivery location for this customer?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, set as default!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        data: { recordID: id, customer_id: customer_id },
                        url: '<?php echo base_url() ?>Cuslocation/SetDefaultLocation',
                        dataType: 'json',
                        success: function(response) {
                            if(response.status == 'success') {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    dataTable.ajax.reload(null, false);
                                });
                            } else {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK'
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                title: 'Error!',
                                text: 'Failed to set default location',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                }
            });
        });

        // Edit button click
        $('#dataTable tbody').on('click', '.btnEdit', function() {
            var id = $(this).data('id');
            
            if(editcheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to edit delivery locations.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            $.ajax({
                type: "POST",
                data: { recordID: id },
                url: '<?php echo base_url() ?>Cuslocation/CustomerLocationEdit',
                dataType: 'json',
                success: function(response) {
                    if(response.status == 'success') {
                        // Reset form first
                        resetForm();
                        
                        // Set form values
                        $('#recordID').val(response.data.id);
                        $('#customer_id').val(response.data.customer_id);
                        $('#location_name').val(response.data.location_name);
                        $('#address_line_01').val(response.data.address_line_01 != '-' ? response.data.address_line_01 : '');
                        $('#address_line_02').val(response.data.address_line_02 != '-' ? response.data.address_line_02 : '');
                        $('#address_line_03').val(response.data.address_line_03 != '-' ? response.data.address_line_03 : '');
                        $('#city').val(response.data.city != '-' ? response.data.city : '');
                        $('#note').val(response.data.note);
                        $('#is_default').prop('checked', response.data.is_default == 1);
                        $('#recordOption').val('2');
                        
                        // Update modal title and button
                        $('#deliveryLocationModalLabel').html('<i class="fas fa-edit"></i> Edit Delivery Location');
                        $('#submitBtn').html('<i class="far fa-save"></i> Update Location');
                        
                        $('#deliveryLocationModal').modal('show');
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: response.message,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to load location for editing',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        });

        // Activate/Deactivate button click
        $('#dataTable tbody').on('click', '.btnStatus', function() {
            var id = $(this).data('id');
            var type = $(this).data('type'); // 1=Activate, 2=Deactivate
            
            if(statuscheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to change location status.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            var actionText = type == 1 ? 'activate' : 'deactivate';
            var actionTitle = type == 1 ? 'Activate Delivery Location?' : 'Deactivate Delivery Location?';
            var confirmText = type == 1 ? 'Yes, activate it!' : 'Yes, deactivate it!';
            
            Swal.fire({
                title: actionTitle,
                text: 'Are you sure you want to ' + actionText + ' this delivery location?',
                icon: type == 1 ? 'question' : 'warning',
                showCancelButton: true,
                confirmButtonColor: type == 1 ? '#28a745' : '#f59e0b',
                cancelButtonColor: '#6b7280',
                confirmButtonText: confirmText,
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        data: { recordID: id, type: type },
                        url: '<?php echo base_url() ?>Cuslocation/CustomerLocationStatus',
                        dataType: 'json',
                        success: function(response) {
                            if(response.status == 'success') {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    dataTable.ajax.reload(null, false);
                                });
                            } else {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK'
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                title: 'Error!',
                                text: 'Failed to change location status',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                }
            });
        });

        // Delete button click
        $('#dataTable tbody').on('click', '.btnDelete', function() {
            var id = $(this).data('id');
            
            if(deletecheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to delete delivery locations.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            Swal.fire({
                title: 'Delete Delivery Location?',
                text: 'Are you sure you want to permanently delete this delivery location? This action cannot be undone!',
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        data: { recordID: id, type: 3 },
                        url: '<?php echo base_url() ?>Cuslocation/CustomerLocationStatus',
                        dataType: 'json',
                        success: function(response) {
                            if(response.status == 'success') {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    dataTable.ajax.reload(null, false);
                                });
                            } else {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK'
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                title: 'Error!',
                                text: 'Failed to delete location',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                }
            });
        });

        // Reset form function
        function resetForm() {
            $('#deliveryLocationForm')[0].reset();
            $('#recordID').val('');
            $('#recordOption').val('1');
            
            // Reset checkbox
            $('#is_default').prop('checked', false);
            
            // Reset modal title and button
            $('#deliveryLocationModalLabel').html('<i class="fas fa-plus-circle"></i> Add New Delivery Location');
            $('#submitBtn').html('<i class="far fa-save"></i> Save Location');
        }

        // Modal hidden event - reset form when modal closes
        $('#deliveryLocationModal').on('hidden.bs.modal', function () {
            resetForm();
        });

        // Initialize permissions
        if(addcheck != 1) {
            $('#addNewBtn').prop('disabled', true);
        }
        
        // Add tooltips
        $('[title]').tooltip({
            trigger: 'hover'
        });
    });
</script>
<?php include "include/footer.php"; ?>
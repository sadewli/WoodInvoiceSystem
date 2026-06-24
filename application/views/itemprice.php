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
                            <div class="page-header-icon"><i data-feather="shopping-cart"></i></div>
                            <span>Inquiry Items Price Management</span>
                        </h1>
                    </div>
                </div>
            </div>
            <div class="container-fluid mt-2 p-0 p-2">
                <div class="card">
                    <div class="card-body p-0 p-2">
                        <div class="row">
                            <div class="col-4">
                                <form method="post" autocomplete="off" id="priceForm">
                                    <div class="form-group mb-3">
                                        <label class="small font-weight-bold text-dark">Date*</label>
                                        <input type="date" class="form-control form-control-sm"
                                            value="<?php echo date("Y-m-d"); ?>" name="date" id="date" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label class="small font-weight-bold text-dark">Customer*</label>
                                        <select class="form-control form-control-sm" name="customer" id="customer" required>
                                            <option value="">Select Customer</option>
                                            <?php foreach ($customers->result() as $rowcustomer) { ?>
                                                <option value="<?php echo $rowcustomer->idtbl_customer_master ?>">
                                                    <?php echo $rowcustomer->customer_name ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label class="small font-weight-bold text-dark">Pallet Type*</label>
                                        <select class="form-control form-control-sm" name="pallet_type_id" id="pallet_type_id" required>
                                            <option value="">Select Pallet Type</option>
                                            <!-- Options will be loaded via AJAX -->
                                        </select>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label class="small font-weight-bold text-dark">Price (Rs.)*</label>
                                        <input type="number" step="0.01" class="form-control form-control-sm"
                                            name="price" id="price" required placeholder="0.00">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label class="small font-weight-bold text-dark">Comments</label>
                                        <textarea name="comments" class="form-control form-control-sm" id="comments"
                                            rows="2" placeholder="Enter comments..."></textarea>
                                    </div>

                                    <div class="form-group mt-4">
                                        <input type="hidden" name="recordOption" id="recordOption" value="1">
                                        <input type="hidden" name="recordID" id="recordID" value="">
                                        
                                        <button type="button" name="btnSavePrice" id="btnSavePrice"
                                            class="btn btn-primary btn-m">
                                            <i class="far fa-save"></i>&nbsp;Add Price
                                        </button>
                                        <button type="button" name="btnCancelEdit" id="btnCancelEdit"
                                            class="btn btn-secondary btn-m ml-2" style="display:none;">
                                            <i class="fas fa-times"></i>&nbsp;Cancel Edit
                                        </button>
                                        <button type="button" name="btnClearForm" id="btnClearForm"
                                            class="btn btn-warning btn-m ml-2">
                                            <i class="fas fa-redo"></i>&nbsp;Clear
                                        </button>
                                    </div>
                                </form>
                            </div>
                            <div class="col-8">
                                <div class="card">
                                    <div class="card-header bg-light py-2">
                                        <h6 class="m-0 font-weight-bold">Price List</h6>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-sm mb-0" id="tblitemprices" width="100%">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th width="5%">#</th>
                                                        <th width="25%">Pallet Type & Size</th>
                                                        <th width="15%">Price</th>
                                                        <th width="20%">Comments</th>
                                                        <th width="10%">Status</th>
                                                        <th width="15%">Customer</th>
                                                        <th width="10%">Date</th>
                                                        <th width="10%" class="text-right">Actions</th>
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
                </div>
            </div>
        </main>
        <?php include "include/footerbar.php"; ?>
    </div>
</div>
<?php include "include/footerscripts.php"; ?>

<script>
    $(document).ready(function () {
        // Initialize DataTable
        initializeDataTable();

        // Customer change - load pallet types from approved inquiries
        $('#customer').change(function() {
            var customerId = $(this).val();
            if (customerId) {
                $.ajax({
                    url: '<?php echo base_url() ?>Itemprice/get_inquiry_pallets/' + customerId,
                    type: 'GET',
                    beforeSend: function() {
                        $('#pallet_type_id').html('<option value="">Loading...</option>');
                    },
                    success: function(response) {
                        $('#pallet_type_id').html(response);
                        $('#pallet_type_id').prop('disabled', false);
                    },
                    error: function() {
                        $('#pallet_type_id').html('<option value="">Error loading pallet types</option>');
                    }
                });
            } else {
                $('#pallet_type_id').html('<option value="">Select Pallet Type</option>');
                $('#pallet_type_id').prop('disabled', true);
            }
        });

        // Save price button
        $('#btnSavePrice').click(function() {
            savePrice();
        });

        // Clear form button
        $('#btnClearForm').click(function() {
            clearForm();
        });

        // Cancel edit button
        $('#btnCancelEdit').click(function() {
            cancelEdit();
        });

        // Edit button in DataTable
        $(document).on('click', '.btnEditPrice', function() {
            var id = $(this).data('id');
            editPrice(id);
        });

        // Status button in DataTable
        $(document).on('click', '.btnStatusPrice', function() {
            var id = $(this).data('id');
            var status = $(this).data('status');
            var action = $(this).data('action');
            updateStatus(id, status, action);
        });

        // Delete button in DataTable
        $(document).on('click', '.btnDeletePrice', function() {
            var id = $(this).data('id');
            deletePrice(id);
        });

        // Initialize DataTable
        function initializeDataTable() {
            $('#tblitemprices').DataTable({
                "destroy": true,
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": "<?php echo base_url('Itemprice/GetItemPriceList'); ?>",
                    "type": "POST"
                },
                "columns": [
                    { "data": "0", "className": "text-center" },
                    { "data": "1" },
                    { "data": "2", "className": "text-right" },
                    { "data": "3" },
                    { "data": "4", "className": "text-center" },
                    { "data": "5" },
                    { "data": "6", "className": "text-center" },
                    { 
                        "data": "8",
                        "render": function(data, type, row) {
                            return '<div class="btn-group">' +
                                '<button class="btn btn-warning btn-sm btnEditPrice mr-1" data-id="' + data + '" title="Edit"><i class="fas fa-edit"></i></button>' +
                                '<button class="btn btn-info btn-sm btnStatusPrice mr-1" data-id="' + data + '" data-status="' + row[7] + '" data-action="toggle" title="Toggle Status"><i class="fas fa-exchange-alt"></i></button>' +
                                '<button class="btn btn-danger btn-sm btnDeletePrice" data-id="' + data + '" title="Delete"><i class="fas fa-trash"></i></button>' +
                                '</div>';
                        },
                        "className": "text-right",
                        "orderable": false,
                        "searchable": false
                    }
                ],
                "order": [[0, "desc"]],
                "responsive": true,
                "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
                "pageLength": 10,
                "language": {
                    "emptyTable": "No price records found",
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

        // Save price function
        function savePrice() {
            // Validate form
            if (!$('#date').val()) {
                alert('Please select a date!');
                $('#date').focus();
                return;
            }
            
            if (!$('#customer').val()) {
                alert('Please select a customer!');
                $('#customer').focus();
                return;
            }
            
            if (!$('#pallet_type_id').val()) {
                alert('Please select a pallet type!');
                $('#pallet_type_id').focus();
                return;
            }
            
            if (!$('#price').val() || parseFloat($('#price').val()) <= 0) {
                alert('Please enter a valid price!');
                $('#price').focus();
                return;
            }

            var formData = {
                date: $('#date').val(),
                customer: $('#customer').val(),
                pallet_type_id: $('#pallet_type_id').val(),
                price: $('#price').val(),
                comments: $('#comments').val(),
                recordOption: $('#recordOption').val(),
                recordID: $('#recordID').val()
            };
            
            $.ajax({
                type: "POST",
                data: formData,
                url: '<?php echo base_url() ?>Itemprice/Itempriceinsertupdate',
                beforeSend: function() {
                    $('#btnSavePrice').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
                },
                success: function(result) {
                    try {
                        var response = JSON.parse(result);
                        if (response.status == 1) {
                            showNotification('success', response.message);
                            clearForm();
                            $('#tblitemprices').DataTable().ajax.reload();
                        } else {
                            showNotification('danger', response.message);
                        }
                    } catch (e) {
                        showNotification('danger', 'Error processing response');
                        console.error('Parse error:', e, result);
                    }
                    $('#btnSavePrice').prop('disabled', false).html('<i class="far fa-save"></i>&nbsp;' + ($('#recordOption').val() == 1 ? 'Add Price' : 'Update Price'));
                },
                error: function(xhr, status, error) {
                    showNotification('danger', 'Error saving price: ' + error);
                    $('#btnSavePrice').prop('disabled', false).html('<i class="far fa-save"></i>&nbsp;' + ($('#recordOption').val() == 1 ? 'Add Price' : 'Update Price'));
                }
            });
        }

        // Edit price function
        function editPrice(id) {
            $.ajax({
                type: "POST",
                data: { recordID: id },
                url: '<?php echo base_url() ?>Itemprice/Itempriceedit',
                success: function(result) {
                    try {
                        var obj = JSON.parse(result);
                        
                        // Set form values
                        $('#date').val(obj.date);
                        $('#customer').val(obj.customer).trigger('change');
                        $('#recordID').val(obj.id);
                        $('#recordOption').val('2');
                        $('#price').val(obj.price);
                        $('#comments').val(obj.comments);
                        
                        // Set button text
                        $('#btnSavePrice').html('<i class="far fa-save"></i>&nbsp;Update Price');
                        $('#btnCancelEdit').show();
                        
                        // Load pallet types and select the correct one
                        $.ajax({
                            url: '<?php echo base_url() ?>Itemprice/get_inquiry_pallets/' + obj.customer,
                            type: 'GET',
                            success: function(response) {
                                $('#pallet_type_id').html(response);
                                // Set the selected pallet type after dropdown is populated
                                setTimeout(function() {
                                    $('#pallet_type_id').val(obj.pallet_type_id);
                                }, 100);
                            }
                        });
                        
                    } catch (e) {
                        console.error('Error:', e);
                        showNotification('danger', 'Error loading price data');
                    }
                }
            });
        }

        // Update status function
        function updateStatus(id, currentStatus, action) {
            var newStatus = (currentStatus == 1) ? 2 : 1;
            var confirmMsg = (newStatus == 2) ? "Deactivate this price?" : "Activate this price?";
            
            if (confirm(confirmMsg)) {
                window.location.href = '<?php echo base_url() ?>Itemprice/Itempricestatus/' + id + '/' + newStatus;
            }
        }

        // Delete price function
        function deletePrice(id) {
            if (confirm("Delete this price permanently?")) {
                window.location.href = '<?php echo base_url() ?>Itemprice/Itempricestatus/' + id + '/3';
            }
        }

        // Clear form function
        function clearForm() {
            $('#date').val('<?php echo date("Y-m-d"); ?>');
            $('#customer').val('');
            $('#pallet_type_id').html('<option value="">Select Pallet Type</option>');
            $('#price').val('');
            $('#comments').val('');
            $('#recordID').val('');
            $('#recordOption').val('1');
            $('#btnSavePrice').html('<i class="far fa-save"></i>&nbsp;Add Price');
            $('#btnCancelEdit').hide();
            $('#pallet_type_id').prop('disabled', true);
        }

        // Cancel edit function
        function cancelEdit() {
            if (confirm('Cancel editing? All changes will be lost.')) {
                clearForm();
            }
        }

        // Show notification function
        function showNotification(type, message) {
            var alertClass = (type == 'success') ? 'alert-success' : 'alert-danger';
            var notification = '<div class="alert ' + alertClass + ' alert-dismissible fade show" role="alert">' +
                '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                '<span aria-hidden="true">&times;</span></button>' +
                message + '</div>';
            
            $('.card-body:first').prepend(notification);
            
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
        }
    });
</script>
<?php include "include/footer.php"; ?>
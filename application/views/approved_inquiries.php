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
                            <div class="page-header-icon"><i data-feather="check-circle"></i></div>
                            <span>Approved Inquiries</span>
                        </h1>
                    </div>
                </div>
            </div>
            <div class="container-fluid mt-2 p-0 p-2">
                <div class="card">
                    <div class="card-body p-0 p-2">
                        <div class="row">
                            <div class="col-12">
                                <!-- Add refresh button -->
                                <div class="mb-3 text-right">
                                    <button type="button" id="btnRefresh" class="btn btn-sm btn-primary">
                                        <i class="fas fa-sync-alt mr-2"></i>Refresh
                                    </button>
                                </div>
                                
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-sm" id="tblapprovedinquiries">
                                        <thead class="thead-light">
                                            <tr>
                                                <th width="5%">#</th>
                                                <th width="15%">Inquiry Date</th>
                                                <th width="30%">Customer</th>
                                                <th width="15%">Status</th>
                                                <th width="10%" class="text-center">Items</th>
                                                <th width="25%" class="text-center">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Data will be loaded via DataTable through scripts file -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- View Details Modal -->
        <div class="modal fade" id="detailsmodal" data-backdrop="static" data-keyboard="false" tabindex="-1"
            aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header p-2 bg-primary text-white">
                        <h5 class="modal-title" id="detailsModalLabel">
                            <i class="fas fa-info-circle mr-2"></i>Inquiry Details
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="font-weight-bold">Inquiry ID:</label>
                                <span id="modalInquiryId" class="ml-2 badge badge-info">-</span>
                            </div>
                            <div class="col-md-6">
                                <label class="font-weight-bold">Customer:</label>
                                <span id="modalCustomer" class="ml-2">-</span>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="font-weight-bold">Inquiry Date:</label>
                                <span id="modalInquiryDate" class="ml-2">-</span>
                            </div>
                            <div class="col-md-6">
                                <label class="font-weight-bold">Status:</label>
                                <span id="modalStatus" class="ml-2">-</span>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-12">
                                <h6 class="font-weight-bold mb-3">Items List:</h6>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-sm">
                                        <thead class="thead-light">
                                            <tr>
                                                <th width="40%">Pallet Type</th>
                                                <th width="20%" class="text-center">Quantity</th>
                                                <th width="40%">Comments</th>
                                            </tr>
                                        </thead>
                                        <tbody id="modaldetailsbody">
                                            <tr>
                                                <td colspan="3" class="text-center text-muted">
                                                    <i class="fas fa-spinner fa-spin mr-2"></i>Loading...
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer p-2">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                            <i class="fas fa-times mr-1"></i>Close
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <?php include "include/footerbar.php"; ?>
    </div>
</div>
<?php include "include/footerscripts.php"; ?>

<script>
$(document).ready(function () {
    // Initialize DataTable - Load from scripts file
    var table = $('#tblapprovedinquiries').DataTable({
        "destroy": true,
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "<?php echo base_url(); ?>scripts/approvedinquirieslist.php",
            "type": "POST",
            "data": function(d) {
                // Add any additional parameters here if needed
                d.custom_search = $('#customSearch').val();
            },
            "error": function(xhr, error, thrown) {
                console.log("AJAX Error:", error);
                showNotification('danger', 'Error loading data from server');
                return [];
            }
        },
        "columns": [
            { 
                "data": 0,
                "className": "text-center",
                "searchable": false,
                "orderable": false
            },
            { 
                "data": 1,
                "className": "text-center"
            },
            { 
                "data": 2,
                "render": function(data, type, row) {
                    return data || '<span class="text-muted">N/A</span>';
                }
            },
            { 
                "data": 3,
                "className": "text-center",
                "orderable": false,
                "render": function(data, type, row) {
                    return data;
                }
            },
            { 
                "data": 4,
                "className": "text-center",
                "searchable": false,
                "orderable": false,
                "render": function(data, type, row) {
                    return data;
                }
            },
            { 
                "data": 5,
                "className": "text-center",
                "orderable": false,
                "searchable": false,
                "render": function(data, type, row) {
                    return data;
                }
            }
        ],
        "order": [[1, "desc"]],
        "responsive": true,
        "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
        "pageLength": 10,
        "language": {
            "emptyTable": "No approved inquiries found",
            "processing": '<i class="fas fa-spinner fa-spin mr-2"></i>Loading...',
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
            // Customize search box
            $('#tblapprovedinquiries_filter').addClass('float-right');
            $('input[type="search"]').addClass('form-control form-control-sm').css('width', '250px');
            
            // Add extra filter for date range
            addDateRangeFilter();
        }
    });
    
    // Function to add date range filter
    function addDateRangeFilter() {
        var dateFilterHtml = `
            <div class="row mb-3">
                <div class="col-md-3">
                    <div class="form-group mb-0">
                        <label class="small font-weight-bold">From Date:</label>
                        <input type="date" class="form-control form-control-sm" id="fromDate">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group mb-0">
                        <label class="small font-weight-bold">To Date:</label>
                        <input type="date" class="form-control form-control-sm" id="toDate">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group mb-0">
                        <label class="small font-weight-bold">&nbsp;</label>
                        <button type="button" class="btn btn-sm btn-primary btn-block" id="btnDateFilter">
                            <i class="fas fa-filter mr-1"></i>Filter
                        </button>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group mb-0">
                        <label class="small font-weight-bold">&nbsp;</label>
                        <button type="button" class="btn btn-sm btn-secondary btn-block" id="btnClearDateFilter">
                            <i class="fas fa-times mr-1"></i>Clear
                        </button>
                    </div>
                </div>
            </div>
        `;
        
        $('#tblapprovedinquiries_wrapper').prepend(dateFilterHtml);
        
        // Set default dates (last 30 days)
        var today = new Date();
        var lastMonth = new Date();
        lastMonth.setDate(today.getDate() - 30);
        
        $('#fromDate').val(lastMonth.toISOString().split('T')[0]);
        $('#toDate').val(today.toISOString().split('T')[0]);
        
        // Apply date filter
        $('#btnDateFilter').click(function() {
            var fromDate = $('#fromDate').val();
            var toDate = $('#toDate').val();
            
            if (fromDate && toDate) {
                // Send custom parameters to scripts file
                table.ajax.url("<?php echo base_url(); ?>scripts/approvedinquirieslist.php?from_date=" + fromDate + "&to_date=" + toDate).load();
                showNotification('info', 'Date filter applied');
            }
        });
        
        // Clear date filter
        $('#btnClearDateFilter').click(function() {
            $('#fromDate').val(lastMonth.toISOString().split('T')[0]);
            $('#toDate').val(today.toISOString().split('T')[0]);
            table.ajax.url("<?php echo base_url(); ?>scripts/approvedinquirieslist.php").load();
            showNotification('info', 'Date filter cleared');
        });
    }
    
    // Refresh button click handler
    $('#btnRefresh').click(function() {
        table.ajax.reload(null, false);
        showNotification('info', 'Table refreshed');
    });
    
    // View button click handler
    $(document).on('click', '.btnView', function() {
        var id = $(this).data('id');
        var customer = $(this).data('customer') || 'N/A';
        var inquiryId = $(this).data('inquiry-id') || id;
        var date = $(this).data('date') || 'N/A';
        
        // Set basic info immediately
        $('#modalInquiryId').text(inquiryId);
        $('#modalCustomer').text(customer);
        $('#modalInquiryDate').text(date);
        $('#modalStatus').html('<span class="badge badge-success">Approved</span>');
        
        // Clear and show loading for items
        $('#modaldetailsbody').html('<tr><td colspan="3" class="text-center"><i class="fas fa-spinner fa-spin mr-2"></i>Loading items...</td></tr>');
        
        // Get inquiry details via AJAX
        $.ajax({
            type: "GET",
            url: "<?php echo base_url(); ?>Approve_inquiries/get_inquiry_details",
            data: { id: id },
            dataType: "json",
            success: function(response) {
                if (response.success) {
                    $('#modalInquiryDate').text(response.data.inquiry_date || date);
                    
                    // Now load the items
                    loadInquiryItems(id);
                } else {
                    $('#modaldetailsbody').html('<tr><td colspan="3" class="text-center text-danger">' + (response.message || 'Error loading details') + '</td></tr>');
                    showNotification('danger', response.message || 'Error loading inquiry details');
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error:", error);
                $('#modaldetailsbody').html('<tr><td colspan="3" class="text-center text-danger">Error loading details. Please try again.</td></tr>');
                showNotification('danger', 'Error loading inquiry details');
            }
        });
        
        // Show modal
        $('#detailsmodal').modal('show');
    });
    
    // Function to load inquiry items
    function loadInquiryItems(inquiryId) {
        $.ajax({
            type: "POST",
            data: { recordID: inquiryId },
            url: "<?php echo base_url(); ?>Approve_inquiries/Customerinquiryviewjoblist",
            beforeSend: function() {
                $('#modaldetailsbody').html('<tr><td colspan="3" class="text-center"><i class="fas fa-spinner fa-spin mr-2"></i>Loading items...</td></tr>');
            },
            success: function(itemsResult) {
                $('#modaldetailsbody').html(itemsResult);
            },
            error: function(xhr, status, error) {
                console.error("Items AJAX Error:", error);
                $('#modaldetailsbody').html('<tr><td colspan="3" class="text-center text-danger">Error loading items</td></tr>');
            }
        });
    }
    
    // Show notification function
    function showNotification(type, message) {
        // Remove existing notifications
        $('.custom-notification').remove();
        
        // Create notification element
        var icon = '';
        switch(type) {
            case 'success': icon = 'fa-check-circle'; break;
            case 'danger': icon = 'fa-times-circle'; break;
            case 'warning': icon = 'fa-exclamation-triangle'; break;
            case 'info': icon = 'fa-info-circle'; break;
            default: icon = 'fa-info-circle';
        }
        
        var notification = $('<div class="custom-notification alert alert-' + type + ' alert-dismissible fade show mt-2 mx-3" role="alert">' +
            '<i class="fas ' + icon + ' mr-2"></i>' + message +
            '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
            '<span aria-hidden="true">&times;</span></button></div>');
        
        // Prepend to container
        $('.container-fluid.mt-2').prepend(notification);
        
        // Auto remove after 5 seconds
        setTimeout(function() {
            notification.alert('close');
        }, 5000);
    }
    
    // Auto refresh every 60 seconds (optional)
    setInterval(function() {
        // Check if modal is not open
        if (!$('#detailsmodal').hasClass('show')) {
            table.ajax.reload(null, false);
        }
    }, 60000);
    
    // Search on enter key
    $('input[type="search"]').on('keyup', function(e) {
        if (e.keyCode === 13) {
            table.search(this.value).draw();
        }
    });
});
</script>
<?php include "include/footer.php"; ?>
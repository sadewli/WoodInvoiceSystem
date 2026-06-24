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
							<span>Customer Pallet Inquiry</span>
						</h1>
					</div>
				</div>
			</div>
			<div class="container-fluid mt-2 p-0 p-2">
				<div class="card">
					<div class="card-body p-0 p-2">
						<div class="row">
							<div class="col-4">
								<form method="post" autocomplete="off" id="itemAddForm">
									<div class="col-12 mb-3">
										<label class="small font-weight-bold text-dark">Date*</label>
										<input type="date" class="form-control form-control-sm"
											value="<?php echo date("Y-m-d"); ?>" name="date" id="date" required>
									</div>
									<div class="col-12 mb-3">
										<label class="small font-weight-bold text-dark">Customer*</label>
										<select class="form-control form-control-sm" name="customer"
											id="customer" required>
											<option value="">Select Customer</option>
											<?php foreach ($customerlist->result() as $rowcustomerlist) { ?>
												<option value="<?php echo $rowcustomerlist->idtbl_customer_master ?>">
													<?php echo $rowcustomerlist->customer_name ?>
												</option>
											<?php } ?>
										</select>
									</div>
									
									<!-- NEW: Delivery Location Section -->
									<div class="col-12 mb-3">
										<div class="form-group">
											<label class="small font-weight-bold text-dark">Delivery Location</label>
											<select class="form-control form-control-sm" name="delivery_location" id="delivery_location">
												<option value="">Select Customer First</option>
											</select>
										</div>
									</div>

									<div class="col-12 mb-3">
										<div class="form-group">
											<label class="small font-weight-bold text-dark">Pallet Type*</label>
											<select class="form-control form-control-sm" name="pallet_type" id="pallet_type" required>
												<option value="">Select Pallet Type</option>
												<?php foreach ($pallettypes->result() as $rowpallet) { ?>
													<option value="<?php echo $rowpallet->idtbl_pallet_types ?>">
														<?php echo $rowpallet->pallet_name ?> (<?php echo $rowpallet->length ?>×<?php echo $rowpallet->width ?>)
													</option>
												<?php } ?>
											</select>
										</div>
									</div>

									<div class="col-12 mb-3">
										<div class="form-row">
											<div class="col-md-12">
												<label class="small font-weight-bold text-dark">Quantity*</label>
												<input type="number" step="1" name="qty"
													class="form-control form-control-sm" id="qty" required min="1" value="1">
											</div>
										</div>
									</div>

									<div class="col-12 mb-3">
										<div class="form-group">
											<label class="small font-weight-bold text-dark">Comments</label>
											<textarea name="comment" class="form-control form-control-sm" id="comment"
												rows="2" placeholder="Enter comments..."></textarea>
										</div>
									</div>

									<div class="form-group mt-3">
										<button type="button" name="btnAddToList" id="btnAddToList"
											class="btn btn-primary btn-m">
											<i class="fas fa-plus"></i>&nbsp;Add to List
										</button>
										<button type="button" name="btnClearForm" id="btnClearForm"
											class="btn btn-secondary btn-m ml-2">
											<i class="fas fa-times"></i>&nbsp;Clear
										</button>
									</div>
									<div class="form-group mt-3">
										<input type="hidden" name="inquirydetailsid" id="inquirydetailsid" value="0">
									</div>
								</form>
							</div>
							<div class="col-8">
								<div class="card">
									<div class="card-header bg-light py-2">
										<h6 class="m-0 font-weight-bold">Pallet Items List</h6>
									</div>
									<div class="card-body p-0">
										<div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
											<table class="table table-bordered table-striped table-sm mb-0"
												id="tblinquiryitems">
												<thead class="thead-light">
													<tr>
														<th width="25%">Pallet Type</th>
														<th width="15%">Quantity</th>
														<th width="20%">Comments</th>
														<th width="20%">Delivery Location</th>
														<th width="20%" class="text-center">Actions</th>
													</tr>
												</thead>
												<tbody id="tbljobinquarybody">
													<!-- Items will be added here -->
												</tbody>
											</table>
										</div>
										<div class="p-2 bg-light border-top">
											<small class="text-muted" id="itemCount">No items added</small>
										</div>
									</div>
								</div>
								<br>
								<div class="row">
									<div class="col-12">
										<div class="form-group mt-2">
											<input type="hidden" name="recordOption" id="recordOption" value="1">
											<input type="hidden" name="recordID" id="recordID" value="">
											<button type="button" name="btnCreateInquiry" id="btnCreateInquiry"
												class="btn btn-primary btn-m ">
												<i class="far fa-save"></i>&nbsp;Save Inquiry
											</button>
											<button type="button" name="btnCancelEdit" id="btnCancelEdit"
												class="btn btn-secondary btn-m ml-2" style="display:none;">
												<i class="fas fa-times"></i>&nbsp;Cancel Edit
											</button>
										</div>
									</div>
								</div>
							</div>
						</div>
						<hr>
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header bg-light py-2">
										<h6 class="m-0 font-weight-bold">Customer Inquiries</h6>
									</div>
									<div class="card-body p-0">
										<div class="table-responsive">
											<table class="table table-bordered table-striped table-sm mb-0" id="tblinquiries">
												<thead class="thead-light">
													<tr>
														<th width="5%">#</th>
														<th width="15%">Date</th>
														<th width="25%">Customer</th>
														<th width="15%">Status</th>
														<th width="10%">Items</th>
														<th width="30%" class="text-right">Actions</th>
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
								<span id="modalInquiryId" class="ml-2">-</span>
							</div>
							<div class="col-md-6">
								<label class="font-weight-bold">Customer:</label>
								<span id="modalCustomer" class="ml-2">-</span>
							</div>
							<div class="col-md-6 mt-2">
								<label class="font-weight-bold">Status:</label>
								<span id="modalStatus" class="ml-2">-</span>
							</div>
							<div class="col-md-6 mt-2">
								<label class="font-weight-bold">Date:</label>
								<span id="modalDate" class="ml-2">-</span>
							</div>
						</div>
						<div class="table-responsive">
							<table class="table table-bordered table-striped table-sm">
								<thead class="thead-light">
									<tr>
										<th>Pallet Type</th>
										<th>Quantity</th>
										<th>Comments</th>
										<th>Delivery Location</th>
									</tr>
								</thead>
								<tbody id="modaldetailsbody">
									<tr><td colspan="4" class="text-center">Loading...</td></tr>
								</tbody>
							</table>
						</div>
					</div>
					<div class="modal-footer p-2">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">
							<i class="fas fa-times mr-1"></i>Close
						</button>
					</div>
				</div>
			</div>
		</div>

		<!-- Status Change Modal -->
		<div class="modal fade" id="statusModal" tabindex="-1" role="dialog" aria-labelledby="statusModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered" role="document">
				<div class="modal-content">
					<div class="modal-header bg-primary text-white p-2">
						<h5 class="modal-title" id="statusModalLabel">
							<i class="fas fa-exchange-alt mr-2"></i>Change Status
						</h5>
						<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">
						<input type="hidden" id="statusInquiryId">
						<div class="form-group">
							<label class="font-weight-bold">Select Status:</label>
							<select class="form-control" id="statusSelect">
								<option value="1">Pending</option>
								<option value="2">Approved</option>
								<option value="3">Processing</option>
								<option value="4">Dispatched</option>
								<option value="5">Completed</option>
								<option value="6">Cancelled</option>
							</select>
						</div>
						<div class="form-group">
							<label class="font-weight-bold">Comments:</label>
							<textarea class="form-control" id="statusComments" rows="3" placeholder="Optional comments..."></textarea>
						</div>
					</div>
					<div class="modal-footer p-2">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
						<button type="button" class="btn btn-primary" id="btnUpdateStatus">Update Status</button>
					</div>
				</div>
			</div>
		</div>
		<?php include "include/footerbar.php"; ?>
	</div>
</div>
<?php include "include/footerscripts.php"; ?>

<script>
	// Status mapping for display
	const statusMap = {
		1: { text: 'Pending', class: 'warning' },
		2: { text: 'Approved', class: 'success' },
		3: { text: 'Processing', class: 'info' },
		4: { text: 'Dispatched', class: 'primary' },
		5: { text: 'Completed', class: 'success' },
		6: { text: 'Cancelled', class: 'danger' },
		7: { text: 'Deleted', class: 'secondary' },
		8: { text: 'Quoted', class: 'info' }
	};

	$(document).ready(function () {
		
		// Check user permissions
		var addcheck = '<?php echo isset($addcheck) ? $addcheck : 1; ?>';
		var editcheck = '<?php echo isset($editcheck) ? $editcheck : 1; ?>';
		var statuscheck = '<?php echo isset($statuscheck) ? $statuscheck : 1; ?>';
		var deletecheck = '<?php echo isset($deletecheck) ? $deletecheck : 1; ?>';

		// Initialize DataTable
		initializeDataTable();

		// Clear form button
		$('#btnClearForm').click(function() {
			resetForm();
		});

		// Load delivery locations when customer changes
		$('#customer').change(function() {
			var customerId = $(this).val();
			if (customerId) {
				loadDeliveryLocations(customerId);
			} else {
				$('#delivery_location').html('<option value="">Select Customer First</option>');
			}
		});

		// Function to load delivery locations
		function loadDeliveryLocations(customerId) {
			$.ajax({
				url: '<?php echo base_url() ?>Customerinquiry/get_delivery_locations/' + customerId,
				type: 'GET',
				dataType: 'json',
				beforeSend: function() {
					$('#delivery_location').html('<option value="">Loading...</option>');
				},
				success: function(locations) {
					var options = '<option value="">Select Delivery Location</option>';
					if (locations && locations.length > 0) {
						$.each(locations, function(index, location) {
							var defaultText = location.is_default == 1 ? ' (Default)' : '';
							options += '<option value="' + location.id + '">' + 
									location.location_name + defaultText + '</option>';
						});
					} else {
						options += '<option value="">No delivery locations found</option>';
					}
					$('#delivery_location').html(options);
				},
				error: function() {
					$('#delivery_location').html('<option value="">Error loading locations</option>');
				}
			});
		}

		// Add to list button
		$('#btnAddToList').click(function () {
			if (!validateForm()) {
				return;
			}
			
			var palletType = $('#pallet_type').val();
			var palletText = $("#pallet_type option:selected").text();
			var qty = $('#qty').val();
			var comment = $('#comment').val();
			var deliveryLocation = $('#delivery_location').val();
			var deliveryLocationText = $("#delivery_location option:selected").text();
			var inquirydetailsid = $('#inquirydetailsid').val();
			var insertmethod = inquirydetailsid != 0 ? 1 : 0;

			if (inquirydetailsid != 0) {
				// Update existing row
				$("#tblinquiryitems > tbody").find('td.hiddendetailid').each(function () {
					var idhidden = $(this).text().trim();
					if (idhidden == inquirydetailsid) {
						var row = $(this).closest('tr');
						row.find('td:eq(0)').text(palletText);
						row.find('td:eq(1)').text(qty);
						row.find('td:eq(2)').text(comment);
						row.find('td:eq(3)').text(deliveryLocationText);
						row.find('td.delivery-location-id').text(deliveryLocation);
					}
				});
			} else {
				// Add new row
				var rowHtml = '<tr>' +
					'<td>' + palletText + '</td>' +
					'<td class="text-center">' + qty + '</td>' +
					'<td>' + (comment || '-') + '</td>' +
					'<td>' + (deliveryLocationText || '-') + '</td>' +
					'<td class="d-none">' + insertmethod + '</td>' +
					'<td class="d-none">' + palletType + '</td>' +
					'<td class="d-none hiddendetailid">' + inquirydetailsid + '</td>' +
					'<td class="d-none delivery-location-id">' + deliveryLocation + '</td>' +
					'<td class="text-center">' +
					'<button type="button" class="btn btn-warning btn-sm btnEditItem mr-1" title="Edit"><i class="fas fa-edit"></i></button>' +
					'<button type="button" class="btn btn-danger btn-sm btnRemoveItem" title="Remove"><i class="fas fa-trash"></i></button>' +
					'</td>' +
					'</tr>';
				
				$('#tbljobinquarybody').append(rowHtml);
			}

			$('#inquirydetailsid').val(0);
			resetForm();
			updateItemCount();
		});

		// Remove item from list
		$(document).on('click', '.btnRemoveItem', function () {
			if (confirm("Are you sure you want to remove this item from the list?")) {
				$(this).closest('tr').remove();
				updateItemCount();
			}
		});

		// Edit item in list
		$(document).on('click', '.btnEditItem', function () {
			var row = $(this).closest('tr');
			var palletText = row.find('td:eq(0)').text();
			var qty = row.find('td:eq(1)').text();
			var comment = row.find('td:eq(2)').text();
			var deliveryLocationText = row.find('td:eq(3)').text();
			var palletId = row.find('td:eq(5)').text();
			var deliveryLocationId = row.find('td.delivery-location-id').text();
			var itemId = row.find('td.hiddendetailid').text();
			
			// Set form values
			$('#pallet_type').val(palletId);
			$('#qty').val(qty);
			$('#comment').val(comment);
			$('#delivery_location').val(deliveryLocationId);
			$('#inquirydetailsid').val(itemId);
			
			// Focus on quantity field
			$('#qty').focus();
		});

		// Save inquiry button
		$('#btnCreateInquiry').click(function () {
			saveInquiry();
		});

		// Cancel edit button
		$('#btnCancelEdit').click(function() {
			cancelEdit();
		});

		// View button click in DataTable
		$(document).on('click', '.btnView', function() {
			var id = $(this).data('id');
			var customer = $(this).data('customer');
			var inquiryId = $(this).data('inquiry-id');
			var status = $(this).data('status') || 1;
			var date = $(this).data('date');
			
			$('#modalInquiryId').text(inquiryId || id);
			$('#modalCustomer').text(customer || 'N/A');
			$('#modalDate').text(date || 'N/A');
			
			// Get status text
			var statusInfo = statusMap[status] || statusMap[1];
			$('#modalStatus').html('<span class="badge badge-' + statusInfo.class + '">' + statusInfo.text + '</span>');
			
			$.ajax({
				type: "POST",
				data: { recordID: id },
				url: '<?php echo base_url() ?>Customerinquiry/Customerinquiryviewjoblist',
				beforeSend: function() {
					$('#modaldetailsbody').html('<tr><td colspan="4" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr>');
				},
				success: function (result) {
					$('#modaldetailsbody').html(result);
					$('#detailsmodal').modal('show');
				},
				error: function() {
					$('#modaldetailsbody').html('<tr><td colspan="4" class="text-center text-danger">Error loading details</td></tr>');
				}
			});
		});

		// Edit button click in DataTable
		$(document).on('click', '.btnEdit', function() {
			var id = $(this).data('id');
			editInquiry(id);
		});

		// Status change button click
		$(document).on('click', '.btnStatusChange', function() {
			var id = $(this).data('id');
			var currentStatus = $(this).data('status') || 1;
			
			$('#statusInquiryId').val(id);
			$('#statusSelect').val(currentStatus);
			$('#statusComments').val('');
			$('#statusModal').modal('show');
		});

		// Update status button
		$('#btnUpdateStatus').click(function() {
			var id = $('#statusInquiryId').val();
			var status = $('#statusSelect').val();
			var comments = $('#statusComments').val();
			
			if (!id) {
				showNotification('danger', 'Invalid inquiry ID');
				return;
			}
			
			$.ajax({
				url: '<?php echo base_url() ?>Customerinquiry/update_status',
				type: 'POST',
				data: {
					id: id,
					status: status,
					comments: comments
				},
				beforeSend: function() {
					$('#btnUpdateStatus').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');
				},
				success: function(response) {
					try {
						var result = JSON.parse(response);
						if (result.success) {
							showNotification('success', result.message);
							$('#statusModal').modal('hide');
							// Refresh DataTable
							$('#tblinquiries').DataTable().ajax.reload(null, false);
						} else {
							showNotification('danger', result.message);
						}
					} catch(e) {
						showNotification('danger', 'Error updating status');
					}
				},
				error: function() {
					showNotification('danger', 'Error updating status');
				},
				complete: function() {
					$('#btnUpdateStatus').prop('disabled', false).html('Update Status');
				}
			});
		});

		// Approve/Unapprove button
		$(document).on('click', '.btnApprove', function() {
			var id = $(this).data('id');
			var isApproved = $(this).hasClass('btn-warning');
			
			if (confirm(isApproved ? 'Unapprove this inquiry?' : 'Approve this inquiry?')) {
				window.location.href = '<?php echo base_url() ?>Customerinquiry/Customerinquiryapprove/' + id;
			}
		});

		// Delete button
		$(document).on('click', '.btnDelete', function() {
			var id = $(this).data('id');
			
			if (confirm('Are you sure you want to delete this inquiry?')) {
				window.location.href = '<?php echo base_url() ?>Customerinquiry/delete_inquiry/' + id;
			}
		});

		// Initialize DataTable
		function initializeDataTable() {
			$('#tblinquiries').DataTable({
				"destroy": true,
				"processing": true,
				"serverSide": true,
				"ajax": {
					"url": "<?php echo base_url() ?>Customerinquiry/get_inquiries",
					"type": "POST",
					"data": function(d) {
						// Add additional parameters if needed
						d.custom_search = $('#customSearch').val();
					}
				},
				"columns": [
					{ 
						"data": 0, 
						"title": "#",
						"className": "text-center"
					},
					{ 
						"data": 1, 
						"title": "Date",
						"className": "text-center"
					},
					{ 
						"data": 2, 
						"title": "Customer"
					},
					{ 
						"data": 3, 
						"title": "Status",
						"className": "text-center",
						"render": function(data, type, row) {
							return data;
						}
					},
					{ 
						"data": 4, 
						"title": "Items",
						"className": "text-center",
						"orderable": false
					},
					{ 
						"data": 5, 
						"title": "Actions",
						"className": "text-right",
						"orderable": false,
						"searchable": false,
						"render": function(data, type, row) {
							return data;
						}
					}
				],
				"order": [[0, "desc"]],
				"responsive": true,
				"lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
				"pageLength": 10,
				"language": {
					"emptyTable": "No inquiries found",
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
				},
				"initComplete": function(settings, json) {
					// Add custom search box
					$('#tblinquiries_filter').addClass('float-right');
					
					// Add status filter dropdown
					var statusFilter = `
						<div class="btn-group ml-2">
							<button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" 
									data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								Filter by Status
							</button>
							<div class="dropdown-menu">
								<a class="dropdown-item filter-status" href="#" data-status="">All Statuses</a>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item filter-status" href="#" data-status="1">Pending</a>
								<a class="dropdown-item filter-status" href="#" data-status="2">Approved</a>
								<a class="dropdown-item filter-status" href="#" data-status="3">Processing</a>
								<a class="dropdown-item filter-status" href="#" data-status="4">Dispatched</a>
								<a class="dropdown-item filter-status" href="#" data-status="5">Completed</a>
								<a class="dropdown-item filter-status" href="#" data-status="6">Cancelled</a>
								<a class="dropdown-item filter-status" href="#" data-status="8">Quoted</a>
							</div>
						</div>`;
					$('#tblinquiries_filter').prepend(statusFilter);
				}
			});
		}

		// Status filter click
		$(document).on('click', '.filter-status', function(e) {
			e.preventDefault();
			var status = $(this).data('status');
			var table = $('#tblinquiries').DataTable();
			
			if (status === '') {
				table.column(3).search('').draw();
			} else {
				// Search by status badge text
				var statusText = statusMap[status] ? statusMap[status].text : '';
				table.column(3).search(statusText).draw();
			}
		});

		// Validate form
		function validateForm() {
			if (!$('#date').val()) {
				alert('Please select a date!');
				$('#date').focus();
				return false;
			}
			
			if (!$('#customer').val()) {
				alert('Please select a customer!');
				$('#customer').focus();
				return false;
			}
			
			if (!$('#pallet_type').val()) {
				alert('Please select a pallet type!');
				$('#pallet_type').focus();
				return false;
			}
			
			if (!$('#qty').val() || $('#qty').val() < 1) {
				alert('Please enter a valid quantity (minimum 1)!');
				$('#qty').focus();
				return false;
			}
			
			return true;
		}

		// Save inquiry
		function saveInquiry() {
			var tbody = $('#tbljobinquarybody');
			if (tbody.children().length == 0) {
				alert('Please add at least one pallet to the inquiry!');
				return;
			}
			
			if (!$('#customer').val()) {
				alert('Please select a customer!');
				$('#customer').focus();
				return;
			}
			
			if (!$('#date').val()) {
				alert('Please select a date!');
				$('#date').focus();
				return;
			}

			var jsonObj = [];
			$("#tbljobinquarybody tr").each(function () {
				var item = {};
				var $row = $(this);
				
				// Get visible columns
				$row.find('td:visible').each(function (col_idx) {
					item["col_" + (col_idx + 1)] = $(this).text().trim();
				});
				
				// Get hidden fields
				item["col_4"] = $row.find('td:nth-child(5)').text().trim(); // insertmethod
				item["col_5"] = $row.find('td:nth-child(6)').text().trim(); // pallet_type_id
				item["col_6"] = $row.find('td.hiddendetailid').text().trim(); // detail id
				item["col_7"] = $row.find('td.delivery-location-id').text().trim(); // delivery location id
				
				jsonObj.push(item);
			});

			var formData = {
				tableData: jsonObj,
				date: $('#date').val(),
				customer: $('#customer').val(),
				recordOption: $('#recordOption').val(),
				recordID: $('#recordID').val()
			};
			
			$.ajax({
				type: "POST",
				data: formData,
				beforeSend: function () {
					$('#btnCreateInquiry').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
				},
				url: '<?php echo base_url() ?>Customerinquiry/Customerinquiryinsertupdate',
				success: function (result) {
					try {
						var response = JSON.parse(result);
						if (response.status == 1) {
							showNotification('success', response.message);
							setTimeout(function () {
								location.reload();
							}, 1500);
						} else {
							showNotification('danger', response.message || 'Error saving inquiry');
						}
					} catch (e) {
						showNotification('danger', 'Error processing response');
						console.error('Parse error:', e, result);
					}
					$('#btnCreateInquiry').prop('disabled', false).html('<i class="far fa-save"></i>&nbsp;Save Inquiry');
				},
				error: function(xhr, status, error) {
					showNotification('danger', 'Error saving inquiry: ' + error);
					$('#btnCreateInquiry').prop('disabled', false).html('<i class="far fa-save"></i>&nbsp;Save Inquiry');
				}
			});
		}

		// Edit inquiry
		function editInquiry(id) {
			if (confirm("Edit this inquiry? Current items will be loaded.")) {
				$.ajax({
					type: "POST",
					data: { recordID: id },
					url: '<?php echo base_url() ?>Customerinquiry/Customerinquiryedit',
					success: function (result) {
						try {
							var obj = JSON.parse(result);
							$('#customer').val(obj.customer);
							$('#recordID').val(obj.id);
							$('#date').val(obj.date);
							$('#recordOption').val('2');
							$('#btnCreateInquiry').html('<i class="far fa-save"></i>&nbsp;Update Inquiry');
							$('#btnCancelEdit').show();
							$("#customer").prop("disabled", true);
							$('#tbljobinquarybody').empty();
							
							// Load delivery locations for this customer
							loadDeliveryLocations(obj.customer);
							
							// Load items
							$.ajax({
								type: "POST",
								data: { recordID: id },
								url: '<?php echo base_url() ?>Customerinquiry/Customerinquiryjobedit',
								success: function (itemsResult) {
									$('#tbljobinquarybody').html(itemsResult);
									updateItemCount();
								}
							});
						} catch (e) {
							console.error('Error:', e);
							showNotification('danger', 'Error loading inquiry data');
						}
					}
				});
			}
		}

		// Cancel edit
		function cancelEdit() {
			if (confirm('Cancel editing? All changes will be lost.')) {
				resetForm();
				$('#recordID').val('');
				$('#recordOption').val('1');
				$('#btnCreateInquiry').html('<i class="far fa-save"></i>&nbsp;Save Inquiry');
				$('#btnCancelEdit').hide();
				$("#customer").prop("disabled", false);
				$('#tbljobinquarybody').empty();
				updateItemCount();
				$('#delivery_location').html('<option value="">Select Customer First</option>');
			}
		}

		// Reset form
		function resetForm() {
			$('#pallet_type').val('');
			$('#qty').val('1');
			$('#comment').val('');
			$('#inquirydetailsid').val('0');
			$('#pallet_type').focus();
		}

		// Update item count
		function updateItemCount() {
			var count = $('#tbljobinquarybody tr').length;
			if (count > 0) {
				$('#itemCount').html('<strong>' + count + '</strong> item(s) added to list');
			} else {
				$('#itemCount').text('No items added');
			}
		}

		// Show notification
		function showNotification(type, message) {
			// Create notification element
			var notification = $('<div class="alert alert-' + type + ' alert-dismissible fade show" role="alert">' +
				'<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
				'<span aria-hidden="true">&times;</span></button>' +
				message + '</div>');
			
			// Prepend to card body
			$('.card-body:first').prepend(notification);
			
			// Auto remove after 5 seconds
			setTimeout(function() {
				notification.alert('close');
			}, 5000);
		}

		// Initial update of item count
		updateItemCount();
	});
</script>
<?php include "include/footer.php"; ?>
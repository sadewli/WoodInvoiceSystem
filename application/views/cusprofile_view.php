<?php 
// Set customer_id for menubar before including
$customer_id = isset($customer) && $customer ? $customer->idtbl_customer_master : 0;

include "include/header.php";  
include "include/topnavbar.php"; 
?>
<div id="layoutSidenav" class="d-flex flex-column flex-lg-row">
    <div id="layoutSidenav_nav" class="flex-shrink-0">
        <?php 
        // Pass customer_id to menubar
        $menubar_data = array(
            'menuaccess' => $menuaccess,
            'customer_id' => $customer_id
        );
        $this->load->view('include/menubar', $menubar_data); 
        ?>
    </div>
    <div id="layoutSidenav_content" class="flex-grow-1">
        <main>
            <?php if(!$customer): ?>
                <div class="container-fluid mt-4">
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Customer not found!
                    </div>
                    <a href="<?php echo base_url(); ?>cusprofile" class="btn btn-primary">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Customer List
                    </a>
                </div>
            <?php else: ?>
            
            <!-- Customer Profile Header -->
            <div class="profile-header bg-white shadow-sm">
                <div class="cover-photo" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 250px; position: relative;">
                    <div class="container-fluid h-100">
                        <div class="row h-100 align-items-end">
                            <div class="col-md-12 pb-4">
                                <div class="d-flex align-items-center">
                                    <!-- Profile Photo with Upload -->
                                    <div class="profile-photo-container position-relative">
                                        <div class="profile-photo" style="width: 150px; height: 150px; border: 5px solid white; border-radius: 50%; background: #f8f9fa; overflow: hidden; margin-right: 20px; position: relative;">
                                            <div id="profilePictureContainer">
                                                <?php
                                                if ($profile_picture && $profile_picture->profile_picture_thumbnail): 
                                                ?>
                                                    <img src="<?php echo base_url($profile_picture->profile_picture_thumbnail); ?>" 
                                                         alt="Profile Picture" 
                                                         style="width: 100%; height: 100%; object-fit: cover;"
                                                         id="currentProfilePicture">
                                                <?php else: 
                                                    $customer_name = $customer->customer_name;
                                                    $words = explode(' ', $customer_name);
                                                    $initials = '';
                                                    foreach ($words as $word) {
                                                        $initials .= strtoupper(substr($word, 0, 1));
                                                    }
                                                ?>
                                                    <div class="profile-initials h-100 w-100 d-flex align-items-center justify-content-center" 
                                                         style="font-size: 48px; font-weight: bold; color: #764ba2;"
                                                         id="profileInitials">
                                                        <?php echo substr($initials, 0, 2); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <!-- Upload Overlay -->
                                            <div class="profile-upload-overlay" 
                                                 style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); border-radius: 50%; display: none; align-items: center; justify-content: center; cursor: pointer;"
                                                 id="uploadOverlay"
                                                 onclick="showUploadModal()">
                                                <div class="text-white text-center">
                                                    <i class="fas fa-camera fa-2x"></i>
                                                    <div class="small">Change Photo</div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Upload Badge -->
                                        <div class="position-absolute" style="bottom: 10px; right: 10px;">
                                            <button class="btn btn-light btn-sm shadow-sm" onclick="showUploadModal()">
                                                <i class="fas fa-camera mr-1"></i> Upload
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <!-- Customer Info -->
                                    <div class="profile-info text-white">
                                        <h1 class="mb-1 font-weight-bold"><?php echo htmlspecialchars($customer->customer_name); ?></h1>
                                        <p class="mb-1">
                                            <i class="fas fa-hashtag mr-1"></i> <?php echo htmlspecialchars($customer->customer_code); ?>
                                            <span class="mx-2">|</span>
                                            <i class="fas fa-user mr-1"></i> <?php echo htmlspecialchars($customer->contact_person ?: 'Not specified'); ?>
                                            <span class="mx-2">|</span>
                                            <i class="fas fa-phone mr-1"></i> <?php echo htmlspecialchars($customer->phone ?: 'Not specified'); ?>
                                        </p>
                                        <p class="mb-0">
                                            <i class="fas fa-map-marker-alt mr-1"></i> 
                                            <?php 
                                            $address = $customer->address ?: '';
                                            echo strlen($address) > 100 ? htmlspecialchars(substr($address, 0, 100)) . '...' : htmlspecialchars($address); 
                                            ?>
                                        </p>
                                        <div class="mt-2">
                                            <span class="badge badge-light text-dark">
                                                <i class="fas fa-circle mr-1 <?php echo $customer->status == 1 ? 'text-success' : 'text-danger'; ?>"></i>
                                                <?php echo $customer->status == 1 ? 'Active Customer' : 'Inactive'; ?>
                                            </span>
                                            <span class="badge badge-light text-dark ml-2">
                                                <i class="fas fa-calendar-alt mr-1"></i>
                                                Member since: <?php echo date('M Y', strtotime($customer->insertdatetime)); ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <!-- Action Buttons -->
                                    <div class="ml-auto d-flex flex-column">
                                        <button class="btn btn-light btn-sm mb-2" onclick="printProfile()">
                                            <i class="fas fa-print mr-1"></i> Print Profile
                                        </button>
                                        <button class="btn btn-primary btn-sm" onclick="exportProfile()">
                                            <i class="fas fa-download mr-1"></i> Export Data
                                        </button>
                                        <a href="<?php echo base_url(); ?>cusprofile" class="btn btn-secondary btn-sm mt-2">
                                            <i class="fas fa-arrow-left mr-1"></i> Back to List
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Navigation Tabs -->
                <div class="profile-nav bg-white border-bottom">
                    <div class="container-fluid">
                        <nav class="nav nav-tabs border-0" id="profileTabs" role="tablist">
                            <a class="nav-item nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab">
                                <i class="fas fa-home mr-1"></i> Overview
                            </a>
                            <a class="nav-item nav-link" id="locations-tab" data-toggle="tab" href="#locations" role="tab">
                                <i class="fas fa-map-marker-alt mr-1"></i> Delivery Locations
                            </a>
                            <a class="nav-item nav-link" id="inquiries-tab" data-toggle="tab" href="#inquiries" role="tab">
                                <i class="fas fa-question-circle mr-1"></i> Inquiries
                            </a>
                            <a class="nav-item nav-link" id="quotations-tab" data-toggle="tab" href="#quotations" role="tab">
                                <i class="fas fa-file-invoice-dollar mr-1"></i> Quotations
                            </a>
                            <a class="nav-item nav-link" id="orders-tab" data-toggle="tab" href="#orders" role="tab">
                                <i class="fas fa-shopping-cart mr-1"></i> Purchase Orders
                            </a>
                            <a class="nav-item nav-link" id="dispatches-tab" data-toggle="tab" href="#dispatches" role="tab">
                                <i class="fas fa-truck mr-1"></i> Dispatches
                            </a>
                            <a class="nav-item nav-link" id="pictures-tab" data-toggle="tab" href="#pictures" role="tab">
                                <i class="fas fa-images mr-1"></i> Profile Pictures
                            </a>
                            <a class="nav-item nav-link" id="financials-tab" data-toggle="tab" href="#financials" role="tab">
                                <i class="fas fa-chart-line mr-1"></i> Financials
                            </a>
                        </nav>
                    </div>
                </div>
            </div>
            
            <!-- Tab Content -->
            <div class="container-fluid mt-3">
                <div class="tab-content" id="profileTabContent">
                    
                    <!-- Overview Tab -->
                    <div class="tab-pane fade show active" id="overview" role="tabpanel">
                        <?php $this->load->view('profile_tabs/CPOverview', array('customer' => $customer, 'customer_id' => $customer_id)); ?>
                    </div>
                    
                    <!-- Delivery Locations Tab -->
                    <div class="tab-pane fade" id="locations" role="tabpanel">
                        <?php $this->load->view('profile_tabs/CPDelivery_locations', array('customer_id' => $customer_id)); ?>
                    </div>
                    
                    <!-- Inquiries Tab -->
                    <div class="tab-pane fade" id="inquiries" role="tabpanel">
                        <?php $this->load->view('profile_tabs/CPinquiries', array('customer_id' => $customer_id)); ?>
                    </div>
                    
                    <!-- Quotations Tab -->
                    <div class="tab-pane fade" id="quotations" role="tabpanel">
                        <?php $this->load->view('profile_tabs/CPquotations', array('customer_id' => $customer_id)); ?>
                    </div>
                    
                    <!-- Orders Tab -->
                    <div class="tab-pane fade" id="orders" role="tabpanel">
                        <?php $this->load->view('profile_tabs/CPpurchase_orders', array('customer_id' => $customer_id)); ?>
                    </div>
                    
                    <!-- Dispatches Tab -->
                    <div class="tab-pane fade" id="dispatches" role="tabpanel">
                        <?php $this->load->view('profile_tabs/CPdispatches', array('customer_id' => $customer_id)); ?>
                    </div>
                    
                    <!-- Profile Pictures Tab -->
                    <div class="tab-pane fade" id="pictures" role="tabpanel">
                        <div class="card shadow-sm">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h6 class="mb-0"><i class="fas fa-images mr-2"></i>Profile Pictures</h6>
                                <button class="btn btn-primary btn-sm" onclick="showUploadModal()">
                                    <i class="fas fa-plus mr-1"></i> Upload New Picture
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="row" id="profilePicturesGrid">
                                    <!-- Pictures will be loaded here -->
                                    <div class="col-12 text-center py-4">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="sr-only">Loading...</span>
                                        </div>
                                        <p class="mt-2 text-muted">Loading profile pictures...</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Financials Tab -->
                    <div class="tab-pane fade" id="financials" role="tabpanel">
                        <?php $this->load->view('profile_tabs/CPfinancials', array('customer_id' => $customer_id)); ?>
                    </div>
                    
                </div>
            </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>

<!-- Upload Profile Picture Modal -->
<div class="modal fade" id="uploadProfilePictureModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-camera mr-2"></i>Upload Profile Picture
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="uploadProfilePictureForm" enctype="multipart/form-data">
                    <input type="hidden" name="customer_id" value="<?php echo $customer->idtbl_customer_master; ?>">
                    
                    <div class="text-center mb-4">
                        <div class="preview-container" style="width: 200px; height: 200px; margin: 0 auto; border: 2px dashed #dee2e6; border-radius: 10px; overflow: hidden; position: relative; cursor: pointer;" onclick="document.getElementById('profilePictureInput').click()">
                            <img id="imagePreview" src="#" alt="Preview" style="width: 100%; height: 100%; object-fit: cover; display: none;">
                            <div id="previewPlaceholder" class="h-100 d-flex flex-column align-items-center justify-content-center">
                                <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                <p class="text-muted mb-0">Click to select image</p>
                                <small class="text-muted">Max size: 5MB</small>
                            </div>
                            <input type="file" name="profile_picture" id="profilePictureInput" 
                                   accept="image/*" class="d-none" onchange="previewImage(this)">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Select Image</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="fileName" placeholder="No file selected" readonly>
                            <div class="input-group-append">
                                <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('profilePictureInput').click()">
                                    <i class="fas fa-folder-open mr-1"></i> Browse
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>File Requirements:</label>
                        <ul class="small text-muted mb-0">
                            <li>Maximum file size: 5MB</li>
                            <li>Allowed formats: JPG, JPEG, PNG, GIF</li>
                            <li>Recommended size: 400x400 pixels or larger</li>
                            <li>Square images work best</li>
                        </ul>
                    </div>
                    
                    <div class="progress mb-3 d-none" id="uploadProgress">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" 
                             role="progressbar" style="width: 0%"></div>
                    </div>
                    
                    <div id="uploadMessage" class="alert d-none"></div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="uploadProfilePicture()" id="uploadButton">
                    <i class="fas fa-upload mr-1"></i> Upload Picture
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Picture Actions Modal -->
<div class="modal fade" id="pictureActionsModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-image mr-2"></i>Picture Options
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <img id="modalPicturePreview" src="" alt="" class="img-fluid rounded mb-3" style="max-height: 200px;">
                <div id="modalPictureInfo" class="mb-3"></div>
                
                <div class="list-group">
                    <button type="button" class="list-group-item list-group-item-action text-primary" onclick="setAsProfilePicture()">
                        <i class="fas fa-star mr-2"></i> Set as Profile Picture
                    </button>
                    <button type="button" class="list-group-item list-group-item-action text-info" onclick="downloadPicture()">
                        <i class="fas fa-download mr-2"></i> Download Picture
                    </button>
                    <button type="button" class="list-group-item list-group-item-action text-danger" onclick="deletePicture()">
                        <i class="fas fa-trash mr-2"></i> Delete Picture
                    </button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- View Details Modal -->
<div class="modal fade" id="viewDetailsModal" tabindex="-1" role="dialog" aria-labelledby="viewDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="viewDetailsModalLabel">
                    <i class="fas fa-eye mr-2"></i>View Details
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="detailsTable">
                                <tbody id="detailsContent">
                                    <!-- Details will be loaded here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="printDetails()">
                    <i class="fas fa-print mr-1"></i> Print
                </button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    <?php if($customer): ?>
    const customerId = <?php echo $customer->idtbl_customer_master; ?>;
    
    // Load initial data for overview
    loadCustomerSummary(customerId);
    loadMonthlyActivity(customerId);
    loadRecentActivity(customerId);
    loadProfilePictures();
    
    // Load initial data for tabs
    loadDeliveryLocationsTable();
    loadInquiriesTable();
    loadQuotationsTable();
    loadOrdersTable();
    loadDispatchesTable();
    loadInvoicesTable();
    loadTransactionsTable();
    loadFinancialSummary();
    loadRecentPayments();
    
    // Initialize DataTables when tabs are shown
    $('#profileTabs a').on('shown.bs.tab', function (e) {
        const target = $(e.target).attr("href");
        
        switch(target) {
            case '#locations':
                loadDeliveryLocationsTable();
                break;
            case '#inquiries':
                loadInquiriesTable();
                break;
            case '#quotations':
                loadQuotationsTable();
                break;
            case '#orders':
                loadOrdersTable();
                break;
            case '#dispatches':
                loadDispatchesTable();
                break;
            case '#financials':
                loadInvoicesTable();
                loadTransactionsTable();
                loadFinancialSummary();
                loadRecentPayments();
                break;
        }
    });
    <?php endif; ?>
});

let activityChart = null;
let selectedPictureId = null;
let currentRecordType = null;
let currentRecordId = null;

// ==================================================
// VIEW DETAILS FUNCTIONS
// ==================================================

function showViewDetails(type, id) {
    currentRecordType = type;
    currentRecordId = id;
    
    $('#detailsContent').html(`
        <tr>
            <td colspan="2" class="text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="sr-only">Loading...</span>
                </div>
                <p class="mt-2">Loading details...</p>
            </td>
        </tr>
    `);
    
    $.ajax({
        url: '<?php echo base_url(); ?>Cusprofile/GetRecordDetails',
        type: 'POST',
        data: {
            type: type,
            id: id
        },
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                const data = response.data;
                let html = '';
                
                switch(type) {
                    case 'location':
                        $('#viewDetailsModalLabel').html('<i class="fas fa-map-marker-alt mr-2"></i>Delivery Location Details');
                        html = `
                            <tr><th colspan="2" class="bg-light text-center">LOCATION INFORMATION</th></tr>
                            <tr><th width="30%">Location Name</th><td>${data.location_name || '-'}</td></tr>
                            <tr><th>Address</th><td>${data.address ? data.address.replace(/\n/g, '<br>') : '-'}</td></tr>
                            <tr><th>City</th><td>${data.city || '-'}</td></tr>
                            <tr><th>Contact Person</th><td>${data.contact_person || '-'}</td></tr>
                            <tr><th>Contact Phone</th><td>${data.contact_phone || '-'}</td></tr>
                            <tr><th>Default Location</th><td>${data.is_default == 1 ? 'Yes' : 'No'}</td></tr>
                            <tr><th>Status</th><td>${data.status == 1 ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-secondary">Inactive</span>'}</td></tr>
                            <tr><th>Created Date</th><td>${formatDate(data.insertdatetime)}</td></tr>
                            <tr><th>Last Updated</th><td>${data.updatedatetime ? formatDate(data.updatedatetime) : 'Never'}</td></tr>
                        `;
                        break;
                        
                    case 'inquiry':
                        $('#viewDetailsModalLabel').html('<i class="fas fa-question-circle mr-2"></i>Inquiry Details');
                        html = `
                            <tr><th colspan="2" class="bg-light text-center">INQUIRY INFORMATION</th></tr>
                            <tr><th width="30%">Inquiry No</th><td>${data.inquiry_no || '-'}</td></tr>
                            <tr><th>Inquiry Date</th><td>${formatDate(data.inquiry_date)}</td></tr>
                            <tr><th>Customer</th><td>${data.customer_name || '-'} (${data.customer_code || '-'})</td></tr>
                            <tr><th>Comments</th><td>${data.comments ? data.comments.replace(/\n/g, '<br>') : '-'}</td></tr>
                            <tr><th>Status</th><td>${getInquiryStatusBadge(data.status)}</td></tr>
                            <tr><th>Created Date</th><td>${formatDate(data.insertdatetime)}</td></tr>
                            <tr><th>Last Updated</th><td>${data.updatedatetime ? formatDate(data.updatedatetime) : 'Never'}</td></tr>
                        `;
                        break;
                        
                    case 'quotation':
                        $('#viewDetailsModalLabel').html('<i class="fas fa-file-invoice-dollar mr-2"></i>Quotation Details');
                        html = `
                            <tr><th colspan="2" class="bg-light text-center">QUOTATION INFORMATION</th></tr>
                            <tr><th width="30%">Quotation No</th><td>${data.quotation_no || '-'}</td></tr>
                            <tr><th>Quotation Date</th><td>${formatDate(data.quotation_date)}</td></tr>
                            <tr><th>Valid Until</th><td>${formatDate(data.valid_until)}</td></tr>
                            <tr><th>Customer</th><td>${data.customer_name || '-'} (${data.customer_code || '-'})</td></tr>
                            <tr><th>Subtotal</th><td>LKR ${formatNumber(data.subtotal || 0)}</td></tr>
                            <tr><th>Discount</th><td>LKR ${formatNumber(data.discount || 0)}</td></tr>
                            <tr><th>Tax</th><td>LKR ${formatNumber(data.tax || 0)}</td></tr>
                            <tr><th>Total Amount</th><td><strong>LKR ${formatNumber(data.total_amount || 0)}</strong></td></tr>
                            <tr><th>Notes</th><td>${data.notes ? data.notes.replace(/\n/g, '<br>') : '-'}</td></tr>
                            <tr><th>Status</th><td>${getQuotationStatusBadge(data.status)}</td></tr>
                            <tr><th>Created Date</th><td>${formatDate(data.insertdatetime)}</td></tr>
                            <tr><th>Last Updated</th><td>${data.updatedatetime ? formatDate(data.updatedatetime) : 'Never'}</td></tr>
                        `;
                        break;
                        
                    case 'order':
                        $('#viewDetailsModalLabel').html('<i class="fas fa-shopping-cart mr-2"></i>Purchase Order Details');
                        html = `
                            <tr><th colspan="2" class="bg-light text-center">PURCHASE ORDER INFORMATION</th></tr>
                            <tr><th width="30%">Order Date</th><td>${formatDate(data.podate)}</td></tr>
                            <tr><th>Customer</th><td>${data.customer_name || '-'} (${data.customer_code || '-'})</td></tr>
                            <tr><th>Remarks</th><td>${data.remarks ? data.remarks.replace(/\n/g, '<br>') : '-'}</td></tr>
                            <tr><th>Status</th><td>${getOrderStatusBadge(data.status)}</td></tr>
                            <tr><th>Confirmed Status</th><td>${data.confirmedstatus == 1 ? '<span class="badge badge-success">Confirmed</span>' : '<span class="badge badge-warning">Pending</span>'}</td></tr>
                            <tr><th>Created Date</th><td>${formatDate(data.insertdatetime)}</td></tr>
                            <tr><th>Last Updated</th><td>${data.updatedatetime ? formatDate(data.updatedatetime) : 'Never'}</td></tr>
                        `;
                        break;
                        
                    case 'dispatch':
                        $('#viewDetailsModalLabel').html('<i class="fas fa-truck mr-2"></i>Dispatch Details');
                        html = `
                            <tr><th colspan="2" class="bg-light text-center">DISPATCH INFORMATION</th></tr>
                            <tr><th width="30%">Dispatch No</th><td>${data.dispatch_no || '-'}</td></tr>
                            <tr><th>Dispatch Date</th><td>${formatDate(data.dispatch_date)}</td></tr>
                            <tr><th>Customer</th><td>${data.customer_name || '-'} (${data.customer_code || '-'})</td></tr>
                            <tr><th>Vehicle No</th><td>${data.vehicle_no || 'Not specified'}</td></tr>
                            <tr><th>Driver Name</th><td>${data.driver_name || 'Not specified'}</td></tr>
                            <tr><th>Total Pallets</th><td>${data.total_pallets || 0}</td></tr>
                            <tr><th>Total Quantity</th><td>${data.total_qty || 0}</td></tr>
                            <tr><th>Remarks</th><td>${data.remarks ? data.remarks.replace(/\n/g, '<br>') : '-'}</td></tr>
                            <tr><th>Status</th><td>${getDispatchStatusBadge(data.status)}</td></tr>
                            <tr><th>Created Date</th><td>${formatDate(data.insertdatetime)}</td></tr>
                            <tr><th>Last Updated</th><td>${data.updatedatetime ? formatDate(data.updatedatetime) : 'Never'}</td></tr>
                        `;
                        break;
                        
                    case 'invoice':
                        $('#viewDetailsModalLabel').html('<i class="fas fa-file-invoice mr-2"></i>Invoice Details');
                        html = `
                            <tr><th colspan="2" class="bg-light text-center">INVOICE INFORMATION</th></tr>
                            <tr><th width="30%">Invoice No</th><td>${data.invoice_no || '-'}</td></tr>
                            <tr><th>Invoice Date</th><td>${formatDate(data.invoice_date)}</td></tr>
                            <tr><th>Customer</th><td>${data.customer_name || '-'} (${data.customer_code || '-'})</td></tr>
                            <tr><th>Total Amount</th><td>LKR ${formatNumber(data.total_amount || 0)}</td></tr>
                            <tr><th>Tax Amount</th><td>LKR ${formatNumber(data.tax_amount || 0)}</td></tr>
                            <tr><th>SS Amount</th><td>LKR ${formatNumber(data.ss_amount || 0)}</td></tr>
                            <tr><th>Discount Amount</th><td>LKR ${formatNumber(data.discount_amount || 0)}</td></tr>
                            <tr><th>Net Amount</th><td><strong>LKR ${formatNumber(data.net_amount || 0)}</strong></td></tr>
                            <tr><th>Payment Status</th><td>${getPaymentStatusBadge(data.payment_status)}</td></tr>
                            <tr><th>Invoice Status</th><td>${getInvoiceStatusBadge(data.invoice_status)}</td></tr>
                            <tr><th>Remarks</th><td>${data.remarks ? data.remarks.replace(/\n/g, '<br>') : '-'}</td></tr>
                            <tr><th>Created Date</th><td>${formatDate(data.insertdatetime)}</td></tr>
                            <tr><th>Last Updated</th><td>${data.updatedatetime ? formatDate(data.updatedatetime) : 'Never'}</td></tr>
                        `;
                        break;
                }
                
                $('#detailsContent').html(html);
                $('#viewDetailsModal').modal('show');
            } else {
                $('#detailsContent').html(`
                    <tr>
                        <td colspan="2" class="text-center text-danger">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            ${response.message || 'Error loading details'}
                        </td>
                    </tr>
                `);
            }
        },
        error: function(xhr, status, error) {
            $('#detailsContent').html(`
                <tr>
                    <td colspan="2" class="text-center text-danger">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Error loading details: ${error}
                    </td>
                </tr>
            `);
        }
    });
}

function printDetails() {
    const printContent = document.getElementById('detailsContent').innerHTML;
    const printWindow = window.open('', '_blank');
    
    printWindow.document.write(`
        <html>
        <head>
            <title>Print Details</title>
            <style>
                body { font-family: Arial, sans-serif; padding: 20px; }
                table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; font-weight: bold; }
                .badge { padding: 3px 8px; border-radius: 3px; font-size: 12px; }
                .badge-success { background: #28a745; color: white; }
                .badge-warning { background: #ffc107; color: black; }
                .badge-danger { background: #dc3545; color: white; }
                .badge-secondary { background: #6c757d; color: white; }
            </style>
        </head>
        <body>
            <h3>${document.getElementById('viewDetailsModalLabel').innerText}</h3>
            <table>${printContent}</table>
            <p>Printed on: ${new Date().toLocaleString()}</p>
        </body>
        </html>
    `);
    
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
}

function formatDate(dateString) {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

function getInquiryStatusBadge(status) {
    const badges = {
        1: '<span class="badge badge-secondary">Pending</span>',
        2: '<span class="badge badge-success">Approved</span>',
        3: '<span class="badge badge-warning">Processing</span>',
        4: '<span class="badge badge-primary">Dispatched</span>',
        5: '<span class="badge badge-success">Completed</span>',
        6: '<span class="badge badge-danger">Cancelled</span>',
        8: '<span class="badge badge-info">Quoted</span>',
        9: '<span class="badge badge-success">Delivered</span>'
    };
    return badges[status] || '<span class="badge badge-secondary">Unknown</span>';
}

function getQuotationStatusBadge(status) {
    const badges = {
        1: '<span class="badge badge-secondary">Draft</span>',
        2: '<span class="badge badge-success">Confirmed</span>',
        3: '<span class="badge badge-danger">Cancelled</span>'
    };
    return badges[status] || '<span class="badge badge-secondary">Unknown</span>';
}

function getOrderStatusBadge(status) {
    const badges = {
        1: '<span class="badge badge-primary">Active</span>',
        2: '<span class="badge badge-secondary">Inactive</span>',
        3: '<span class="badge badge-warning">Processing</span>',
        4: '<span class="badge badge-info">Dispatched</span>',
        5: '<span class="badge badge-success">Completed</span>',
        6: '<span class="badge badge-danger">Cancelled</span>'
    };
    return badges[status] || '<span class="badge badge-secondary">Unknown</span>';
}

function getDispatchStatusBadge(status) {
    const badges = {
        1: '<span class="badge badge-primary">Active</span>',
        2: '<span class="badge badge-warning">In Process</span>',
        3: '<span class="badge badge-info">Invoiced</span>',
        4: '<span class="badge badge-success">Dispatched</span>',
        5: '<span class="badge badge-success">Delivered</span>',
        6: '<span class="badge badge-danger">Cancelled</span>'
    };
    return badges[status] || '<span class="badge badge-secondary">Unknown</span>';
}

function getPaymentStatusBadge(status) {
    const badges = {
        1: '<span class="badge badge-danger">Unpaid</span>',
        2: '<span class="badge badge-warning">Partial</span>',
        3: '<span class="badge badge-success">Paid</span>',
        4: '<span class="badge badge-secondary">Cancelled</span>'
    };
    return badges[status] || '<span class="badge badge-secondary">Unknown</span>';
}

function getInvoiceStatusBadge(status) {
    const badges = {
        1: '<span class="badge badge-secondary">Draft</span>',
        2: '<span class="badge badge-success">Finalized</span>',
        3: '<span class="badge badge-danger">Cancelled</span>'
    };
    return badges[status] || '<span class="badge badge-secondary">Unknown</span>';
}

// ==================================================
// PROFILE PICTURE FUNCTIONS
// ==================================================

$(document).ready(function() {
    $('#profilePictureContainer').hover(
        function() {
            $('#uploadOverlay').fadeIn(200);
        },
        function() {
            $('#uploadOverlay').fadeOut(200);
        }
    );
});

function showUploadModal() {
    $('#uploadProfilePictureModal').modal('show');
}

function previewImage(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const reader = new FileReader();
        
        reader.onload = function(e) {
            $('#imagePreview').attr('src', e.target.result).show();
            $('#previewPlaceholder').hide();
            $('#fileName').val(file.name);
        }
        
        reader.readAsDataURL(file);
    }
}

function uploadProfilePicture() {
    const formData = new FormData(document.getElementById('uploadProfilePictureForm'));
    const uploadButton = $('#uploadButton');
    
    $('#uploadProgress').removeClass('d-none');
    uploadButton.prop('disabled', true);
    $('#uploadMessage').addClass('d-none').removeClass('alert-success alert-danger');
    
    let progress = 0;
    const progressInterval = setInterval(() => {
        progress += 5;
        $('#uploadProgress .progress-bar').css('width', progress + '%');
        if (progress >= 95) clearInterval(progressInterval);
    }, 100);
    
    $.ajax({
        url: '<?php echo base_url(); ?>Cusprofile/UploadProfilePicture',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
            clearInterval(progressInterval);
            $('#uploadProgress .progress-bar').css('width', '100%');
            
            setTimeout(() => {
                if (response.success) {
                    $('#uploadMessage')
                        .removeClass('d-none alert-danger')
                        .addClass('alert-success')
                        .html('<i class="fas fa-check-circle mr-2"></i>' + response.message);
                    
                    if (response.picture && response.picture.profile_picture_thumbnail) {
                        updateProfilePicture(response.picture.profile_picture_thumbnail);
                    }
                    
                    loadProfilePictures();
                    
                    setTimeout(() => {
                        $('#uploadProfilePictureModal').modal('hide');
                        resetUploadForm();
                    }, 2000);
                } else {
                    $('#uploadMessage')
                        .removeClass('d-none alert-success')
                        .addClass('alert-danger')
                        .html('<i class="fas fa-exclamation-triangle mr-2"></i>' + response.message);
                    uploadButton.prop('disabled', false);
                }
            }, 500);
        },
        error: function(xhr, status, error) {
            clearInterval(progressInterval);
            $('#uploadProgress').addClass('d-none');
            $('#uploadMessage')
                .removeClass('d-none alert-success')
                .addClass('alert-danger')
                .html('<i class="fas fa-exclamation-triangle mr-2"></i>Upload failed: ' + error);
            uploadButton.prop('disabled', false);
        }
    });
}

function resetUploadForm() {
    $('#imagePreview').hide().attr('src', '#');
    $('#previewPlaceholder').show();
    $('#fileName').val('');
    $('#uploadProgress').addClass('d-none');
    $('#uploadProgress .progress-bar').css('width', '0%');
    $('#uploadMessage').addClass('d-none');
    $('#uploadButton').prop('disabled', false);
    $('#profilePictureInput').val('');
}

function updateProfilePicture(thumbnailUrl) {
    const imageUrl = '<?php echo base_url(); ?>' + thumbnailUrl;
    
    $('#currentProfilePicture').remove();
    $('#profileInitials').remove();
    
    $('#profilePictureContainer').html(`
        <img src="${imageUrl}" 
             alt="Profile Picture" 
             style="width: 100%; height: 100%; object-fit: cover;"
             id="currentProfilePicture">
    `);
}

function loadProfilePictures() {
    $.ajax({
        url: '<?php echo base_url(); ?>Cusprofile/GetProfilePictures',
        type: 'POST',
        data: {
            customer_id: <?php echo $customer->idtbl_customer_master; ?>,
            limit: 20
        },
        dataType: 'json',
        success: function(response) {
            if (response.success && response.pictures.length > 0) {
                let html = '';
                
                response.pictures.forEach(function(picture, index) {
                    const activeBadge = picture.is_active == 1 ? 
                        '<span class="badge badge-success position-absolute" style="top: 10px; right: 10px;">Active</span>' : '';
                    
                    html += `
                    <div class="col-md-3 col-sm-4 col-6 mb-4">
                        <div class="card picture-card shadow-sm" style="cursor: pointer;" 
                             onclick="showPictureActions(${picture.id})" 
                             data-picture-id="${picture.id}">
                            <div class="card-body p-2 position-relative">
                                ${activeBadge}
                                <img src="${picture.profile_picture_thumbnail}" 
                                     alt="Profile Picture" 
                                     class="img-fluid rounded" 
                                     style="width: 100%; height: 150px; object-fit: cover;">
                                <div class="mt-2 small text-center">
                                    <div class="text-truncate">${picture.original_filename || 'Picture'}</div>
                                    <div class="text-muted">
                                        <small>${picture.file_size} • ${picture.dimensions}</small>
                                    </div>
                                    <div class="text-muted">
                                        <small>${picture.uploaded_at}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    `;
                });
                
                $('#profilePicturesGrid').html(html);
            } else {
                $('#profilePicturesGrid').html(`
                    <div class="col-12 text-center py-5">
                        <i class="fas fa-images fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No profile pictures yet</h5>
                        <p class="text-muted mb-0">Upload your first profile picture!</p>
                        <button class="btn btn-primary mt-3" onclick="showUploadModal()">
                            <i class="fas fa-plus mr-1"></i> Upload Picture
                        </button>
                    </div>
                `);
            }
        },
        error: function(xhr, status, error) {
            $('#profilePicturesGrid').html(`
                <div class="col-12 text-center py-5">
                    <i class="fas fa-exclamation-triangle fa-2x text-danger mb-3"></i>
                    <h5 class="text-danger">Error loading pictures</h5>
                    <p class="text-muted">Please try again</p>
                </div>
            `);
        }
    });
}

function showPictureActions(pictureId) {
    selectedPictureId = pictureId;
    
    $.ajax({
        url: '<?php echo base_url(); ?>Cusprofile/GetProfilePictures',
        type: 'POST',
        data: {
            customer_id: <?php echo $customer->idtbl_customer_master; ?>,
            limit: 20
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                const picture = response.pictures.find(p => p.id == pictureId);
                if (picture) {
                    $('#modalPicturePreview').attr('src', picture.profile_picture);
                    $('#modalPictureInfo').html(`
                        <h6>${picture.original_filename || 'Profile Picture'}</h6>
                        <p class="small text-muted mb-0">
                            <i class="fas fa-info-circle mr-1"></i>
                            ${picture.file_size} • ${picture.dimensions}<br>
                            <i class="fas fa-calendar mr-1"></i>
                            Uploaded: ${picture.uploaded_at}
                        </p>
                    `);
                    
                    const setAsProfileBtn = $('#pictureActionsModal .list-group-item:first-child');
                    if (picture.is_active == 1) {
                        setAsProfileBtn.hide();
                    } else {
                        setAsProfileBtn.show();
                    }
                    
                    $('#pictureActionsModal').modal('show');
                }
            }
        }
    });
}

function setAsProfilePicture() {
    if (!selectedPictureId) return;
    
    $.ajax({
        url: '<?php echo base_url(); ?>Cusprofile/SetProfilePictureActive',
        type: 'POST',
        data: {
            picture_id: selectedPictureId,
            customer_id: <?php echo $customer->idtbl_customer_master; ?>
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showToast(response.message, 'success');
                loadProfilePictures();
                
                const pictureCard = $(`[data-picture-id="${selectedPictureId}"]`);
                const imgSrc = pictureCard.find('img').attr('src');
                if (imgSrc) {
                    updateProfilePicture(imgSrc.replace('<?php echo base_url(); ?>', ''));
                }
                
                $('#pictureActionsModal').modal('hide');
            } else {
                showToast(response.message, 'error');
            }
        },
        error: function(xhr, status, error) {
            showToast('Error: ' + error, 'error');
        }
    });
}

function deletePicture() {
    if (!selectedPictureId) return;
    
    if (!confirm('Are you sure you want to delete this picture?')) {
        return;
    }
    
    $.ajax({
        url: '<?php echo base_url(); ?>Cusprofile/DeleteProfilePicture',
        type: 'POST',
        data: {
            picture_id: selectedPictureId,
            customer_id: <?php echo $customer->idtbl_customer_master; ?>
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showToast(response.message, 'success');
                loadProfilePictures();
                
                const deletedCard = $(`[data-picture-id="${selectedPictureId}"]`);
                const wasActive = deletedCard.find('.badge-success').length > 0;
                
                if (wasActive) {
                    <?php
                    $customer_name = $customer->customer_name;
                    $words = explode(' ', $customer_name);
                    $initials = '';
                    foreach ($words as $word) {
                        $initials .= strtoupper(substr($word, 0, 1));
                    }
                    ?>
                    $('#profilePictureContainer').html(`
                        <div class="profile-initials h-100 w-100 d-flex align-items-center justify-content-center" 
                             style="font-size: 48px; font-weight: bold; color: #764ba2;"
                             id="profileInitials">
                            <?php echo substr($initials, 0, 2); ?>
                        </div>
                    `);
                }
                
                $('#pictureActionsModal').modal('hide');
            } else {
                showToast(response.message, 'error');
            }
        },
        error: function(xhr, status, error) {
            showToast('Error: ' + error, 'error');
        }
    });
}

function downloadPicture() {
    if (!selectedPictureId) return;
    
    const imgSrc = $('#modalPicturePreview').attr('src');
    if (imgSrc) {
        const link = document.createElement('a');
        link.href = imgSrc;
        link.download = 'profile_picture_' + selectedPictureId + '.jpg';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
}

// ==================================================
// OVERVIEW FUNCTIONS
// ==================================================

function loadCustomerSummary(customerId) {
    $.ajax({
        url: '<?php echo base_url(); ?>Cusprofile/GetCustomerProfileData',
        type: 'POST',
        data: { customer_id: customerId },
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                const summary = response.data.summary;
                
                $('#totalInquiries').text(summary.total_inquiries);
                $('#totalQuotations').text(summary.total_quotations);
                $('#totalOrders').text(summary.total_orders);
                $('#totalDispatches').text(summary.total_dispatches);
                $('#totalInvoices').text(summary.total_invoices);
                $('#outstandingAmount').text('LKR ' + formatNumber(summary.outstanding_amount));
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading customer summary:', error);
        }
    });
}

function loadMonthlyActivity(customerId) {
    const year = $('#activityYear').val();
    
    $.ajax({
        url: '<?php echo base_url(); ?>Cusprofile/GetCustomerMonthlyActivity',
        type: 'POST',
        data: { 
            customer_id: customerId,
            year: year
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                updateActivityChart(response.months, response.inquiries, response.orders);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading monthly activity:', error);
        }
    });
}

function loadRecentActivity(customerId) {
    $.ajax({
        url: '<?php echo base_url(); ?>Cusprofile/GetCustomerRecentActivity',
        type: 'POST',
        data: { 
            customer_id: customerId,
            limit: 10
        },
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                displayRecentActivity(response.data);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading recent activity:', error);
        }
    });
}

function updateActivityChart(months, inquiries, orders) {
    const ctx = document.getElementById('activityChart').getContext('2d');
    
    if (activityChart) {
        activityChart.destroy();
    }
    
    activityChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: months,
            datasets: [
                {
                    label: 'Inquiries',
                    data: inquiries,
                    borderColor: '#007bff',
                    backgroundColor: 'rgba(0, 123, 255, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'Orders',
                    data: orders,
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    mode: 'index',
                    intersect: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
}

function displayRecentActivity(activities) {
    let html = '';
    
    if (activities.length > 0) {
        activities.forEach(function(activity, index) {
            html += `
            <div class="activity-item ${index < activities.length - 1 ? 'mb-3 pb-3 border-bottom' : ''}">
                <div class="d-flex">
                    <div class="activity-icon mr-3">
                        <i class="fas ${activity.icon} fa-lg ${activity.color}"></i>
                    </div>
                    <div class="flex-grow-1">
                        <p class="mb-1">${activity.description}</p>
                        <small class="text-muted">
                            <i class="far fa-clock mr-1"></i> ${activity.time_ago}
                        </small>
                    </div>
                </div>
            </div>
            `;
        });
    } else {
        html = '<div class="text-center py-3 text-muted">No recent activity</div>';
    }
    
    $('#recentActivity').html(html);
}

// ==================================================
// DATATABLE LOADING FUNCTIONS
// ==================================================

function loadDeliveryLocationsTable() {
    <?php if($customer): ?>
    $.ajax({
        url: '<?php echo base_url(); ?>Cusprofile/GetCustomerDeliveryLocations',
        type: 'POST',
        data: {
            draw: 1,
            start: 0,
            length: 10,
            customer_id: <?php echo $customer->idtbl_customer_master; ?>,
            search: {
                value: $('#locationsSearch').val() || ''
            }
        },
        dataType: 'json',
        success: function(response) {
            populateLocationsTable(response.data);
        },
        error: function(xhr, status, error) {
            console.error('Error loading locations:', error);
            $('#locationsTable tbody').html('<tr><td colspan="9" class="text-center text-danger">Error loading data</td></tr>');
        }
    });
    <?php endif; ?>
}

function loadInquiriesTable() {
    <?php if($customer): ?>
    $.ajax({
        url: '<?php echo base_url(); ?>Cusprofile/GetCustomerInquiries',
        type: 'POST',
        data: {
            draw: 1,
            start: 0,
            length: 10,
            customer_id: <?php echo $customer->idtbl_customer_master; ?>,
            search: {
                value: $('#inquiriesSearch').val() || ''
            }
        },
        dataType: 'json',
        success: function(response) {
            populateInquiriesTable(response.data);
        },
        error: function(xhr, status, error) {
            console.error('Error loading inquiries:', error);
            $('#inquiriesTable tbody').html('<tr><td colspan="7" class="text-center text-danger">Error loading data</td></tr>');
        }
    });
    <?php endif; ?>
}

function loadQuotationsTable() {
    <?php if($customer): ?>
    $.ajax({
        url: '<?php echo base_url(); ?>Cusprofile/GetCustomerQuotations',
        type: 'POST',
        data: {
            draw: 1,
            start: 0,
            length: 10,
            customer_id: <?php echo $customer->idtbl_customer_master; ?>,
            search: {
                value: $('#quotationsSearch').val() || ''
            }
        },
        dataType: 'json',
        success: function(response) {
            populateQuotationsTable(response.data);
        },
        error: function(xhr, status, error) {
            console.error('Error loading quotations:', error);
            $('#quotationsTable tbody').html('<tr><td colspan="8" class="text-center text-danger">Error loading data</td></tr>');
        }
    });
    <?php endif; ?>
}

function loadOrdersTable() {
    <?php if($customer): ?>
    $.ajax({
        url: '<?php echo base_url(); ?>Cusprofile/GetCustomerOrders',
        type: 'POST',
        data: {
            draw: 1,
            start: 0,
            length: 10,
            customer_id: <?php echo $customer->idtbl_customer_master; ?>,
            search: {
                value: $('#ordersSearch').val() || ''
            }
        },
        dataType: 'json',
        success: function(response) {
            populateOrdersTable(response.data);
        },
        error: function(xhr, status, error) {
            console.error('Error loading orders:', error);
            $('#ordersTable tbody').html('<tr><td colspan="8" class="text-center text-danger">Error loading data</td></tr>');
        }
    });
    <?php endif; ?>
}

function loadDispatchesTable() {
    <?php if($customer): ?>
    $.ajax({
        url: '<?php echo base_url(); ?>Cusprofile/GetCustomerDispatches',
        type: 'POST',
        data: {
            draw: 1,
            start: 0,
            length: 10,
            customer_id: <?php echo $customer->idtbl_customer_master; ?>,
            search: {
                value: $('#dispatchesSearch').val() || ''
            }
        },
        dataType: 'json',
        success: function(response) {
            populateDispatchesTable(response.data);
        },
        error: function(xhr, status, error) {
            console.error('Error loading dispatches:', error);
            $('#dispatchesTable tbody').html('<tr><td colspan="9" class="text-center text-danger">Error loading data</td></tr>');
        }
    });
    <?php endif; ?>
}

function loadInvoicesTable() {
    <?php if($customer): ?>
    $.ajax({
        url: '<?php echo base_url(); ?>Cusprofile/GetCustomerInvoices',
        type: 'POST',
        data: {
            draw: 1,
            start: 0,
            length: 10,
            customer_id: <?php echo $customer->idtbl_customer_master; ?>,
            search: {
                value: $('#invoicesSearch').val() || ''
            }
        },
        dataType: 'json',
        success: function(response) {
            populateInvoicesTable(response.data);
        },
        error: function(xhr, status, error) {
            console.error('Error loading invoices:', error);
            $('#invoicesTable tbody').html('<tr><td colspan="8" class="text-center text-danger">Error loading data</td></tr>');
        }
    });
    <?php endif; ?>
}

function loadTransactionsTable() {
    <?php if($customer): ?>
    $.ajax({
        url: '<?php echo base_url(); ?>Cusprofile/GetCustomerTransactions',
        type: 'POST',
        data: {
            draw: 1,
            start: 0,
            length: 10,
            customer_id: <?php echo $customer->idtbl_customer_master; ?>,
            search: {
                value: $('#transactionsSearch').val() || ''
            }
        },
        dataType: 'json',
        success: function(response) {
            populateTransactionsTable(response.data);
        },
        error: function(xhr, status, error) {
            console.error('Error loading transactions:', error);
            $('#transactionsTable tbody').html('<tr><td colspan="7" class="text-center text-danger">Error loading data</td></tr>');
        }
    });
    <?php endif; ?>
}

// ==================================================
// TABLE POPULATION FUNCTIONS (UPDATED WITH SINGLE VIEW BUTTON)
// ==================================================

function populateLocationsTable(data) {
    let html = '';
    if (data && data.length > 0) {
        data.forEach(function(row, index) {
            html += `
            <tr>
                <td>${index + 1}</td>
                <td>${row.location_name || '-'}</td>
                <td>${row.address || '-'}</td>
                <td>${row.contact_person || '-'}</td>
                <td>${row.contact_phone || '-'}</td>
                <td>${row.status_badge || '-'}</td>
                <td>${row.default_badge || '-'}</td>
                <td>${row.created_date || '-'}</td>
                <td class="text-center">
                    <button class="btn btn-sm btn-info" onclick="showViewDetails('location', ${row.id || 0})">
                        <i class="fas fa-eye"></i> View
                    </button>
                </td>
            </tr>
            `;
        });
    } else {
        html = '<tr><td colspan="9" class="text-center">No delivery locations found</td></tr>';
    }
    $('#locationsTable tbody').html(html);
}

function populateInquiriesTable(data) {
    let html = '';
    if (data && data.length > 0) {
        data.forEach(function(row) {
            html += `
            <tr>
                <td>${row.inquiry_no || '-'}</td>
                <td>${row.inquiry_date || '-'}</td>
                <td>${row.items_badge || '-'}</td>
                <td>${row.status_badge || '-'}</td>
                <td>${row.comments_short || '-'}</td>
                <td>${row.created_date || '-'}</td>
                <td class="text-center">
                    <button class="btn btn-sm btn-info" onclick="showViewDetails('inquiry', ${row.idtbl_customer_inquiry || 0})">
                        <i class="fas fa-eye"></i> View
                    </button>
                </td>
            </tr>
            `;
        });
    } else {
        html = '<tr><td colspan="7" class="text-center">No inquiries found</td></tr>';
    }
    $('#inquiriesTable tbody').html(html);
}

function populateQuotationsTable(data) {
    let html = '';
    if (data && data.length > 0) {
        data.forEach(function(row) {
            html += `
            <tr>
                <td>${row.quotation_no || '-'}</td>
                <td>${row.quotation_date || '-'}</td>
                <td>${row.valid_until_fmt || '-'}</td>
                <td>${row.items_badge || '-'}</td>
                <td>${row.total_amount_fmt || '-'}</td>
                <td>${row.status_badge || '-'}</td>
                <td>${row.created_date || '-'}</td>
                <td class="text-center">
                    <button class="btn btn-sm btn-info" onclick="showViewDetails('quotation', ${row.idtbl_quotation || 0})">
                        <i class="fas fa-eye"></i> View
                    </button>
                </td>
            </tr>
            `;
        });
    } else {
        html = '<tr><td colspan="8" class="text-center">No quotations found</td></tr>';
    }
    $('#quotationsTable tbody').html(html);
}

function populateOrdersTable(data) {
    let html = '';
    if (data && data.length > 0) {
        data.forEach(function(row) {
            html += `
            <tr>
                <td>${row.po_no || '-'}</td>
                <td>${row.po_date || '-'}</td>
                <td>${row.items_badge || '-'}</td>
                <td>${row.quantity_badge || '-'}</td>
                <td>${row.status_badge || '-'}</td>
                <td>${row.remarks_short || '-'}</td>
                <td>${row.created_date || '-'}</td>
                <td class="text-center">
                    <button class="btn btn-sm btn-info" onclick="showViewDetails('order', ${row.idtbl_delivery_porder || 0})">
                        <i class="fas fa-eye"></i> View
                    </button>
                </td>
            </tr>
            `;
        });
    } else {
        html = '<tr><td colspan="8" class="text-center">No orders found</td></tr>';
    }
    $('#ordersTable tbody').html(html);
}

function populateDispatchesTable(data) {
    let html = '';
    if (data && data.length > 0) {
        data.forEach(function(row) {
            html += `
            <tr>
                <td>${row.dispatch_no || '-'}</td>
                <td>${row.dispatch_date || '-'}</td>
                <td>${row.vehicle_info || '-'}</td>
                <td>${row.driver_info || '-'}</td>
                <td>${row.quantity_badge || '-'}</td>
                <td>${row.status_badge || '-'}</td>
                <td>${row.remarks_short || '-'}</td>
                <td>${row.created_date || '-'}</td>
                <td class="text-center">
                    <button class="btn btn-sm btn-info" onclick="showViewDetails('dispatch', ${row.idtbl_dispatch_master || 0})">
                        <i class="fas fa-eye"></i> View
                    </button>
                </td>
            </tr>
            `;
        });
    } else {
        html = '<tr><td colspan="9" class="text-center">No dispatches found</td></tr>';
    }
    $('#dispatchesTable tbody').html(html);
}

function populateInvoicesTable(data) {
    let html = '';
    if (data && data.length > 0) {
        data.forEach(function(row) {
            html += `
            <tr>
                <td>${row.invoice_no || '-'}</td>
                <td>${row.invoice_date || '-'}</td>
                <td>${row.total_amount_fmt || '-'}</td>
                <td>${row.paid_amount_fmt || '-'}</td>
                <td>${row.outstanding_fmt || '-'}</td>
                <td>${row.payment_status_badge || '-'}</td>
                <td>${row.created_date || '-'}</td>
                <td class="text-center">
                    <button class="btn btn-sm btn-info" onclick="showViewDetails('invoice', ${row.idtbl_invoice_master || 0})">
                        <i class="fas fa-eye"></i> View
                    </button>
                </td>
            </tr>
            `;
        });
    } else {
        html = '<tr><td colspan="8" class="text-center">No invoices found</td></tr>';
    }
    $('#invoicesTable tbody').html(html);
}

function populateTransactionsTable(data) {
    let html = '';
    if (data && data.length > 0) {
        data.forEach(function(row) {
            html += `
            <tr>
                <td>${row.payment_date_fmt || '-'}</td>
                <td>${row.type_badge || '-'}</td>
                <td>${row.payment_amount_fmt || '-'}</td>
                <td>${row.payment_method || '-'}</td>
                <td>${row.invoice_no || '-'}</td>
                <td>${row.remarks_short || '-'}</td>
                <td>${row.created_date || '-'}</td>
            </tr>
            `;
        });
    } else {
        html = '<tr><td colspan="7" class="text-center">No transactions found</td></tr>';
    }
    $('#transactionsTable tbody').html(html);
}

// ==================================================
// FINANCIAL FUNCTIONS
// ==================================================

function loadFinancialSummary() {
    $.ajax({
        url: '<?php echo base_url(); ?>Cusprofile/GetCustomerFinancialSummary',
        type: 'POST',
        data: { customer_id: <?php echo $customer->idtbl_customer_master; ?> },
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                const data = response.data;
                
                $('#financialTotalInvoices').text(data.total_invoices);
                $('#financialTotalAmount').text('LKR ' + formatNumber(data.total_invoice_amount));
                $('#financialTotalPaid').text('LKR ' + formatNumber(data.total_paid));
                $('#financialOutstanding').text('LKR ' + formatNumber(data.outstanding_amount));
                
                $('#paymentProgress').css('width', data.payment_rate + '%');
                $('#paymentRateText').text(data.payment_rate + '%');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading financial summary:', error);
        }
    });
}

function loadRecentPayments() {
    $.ajax({
        url: '<?php echo base_url(); ?>Cusprofile/GetCustomerFinancialSummary',
        type: 'POST',
        data: { customer_id: <?php echo $customer->idtbl_customer_master; ?> },
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data && response.data.recent_payments) {
                let html = '';
                const payments = response.data.recent_payments;
                
                if (payments.length > 0) {
                    payments.forEach(function(payment, index) {
                        html += `
                        <div class="payment-item ${index < payments.length - 1 ? 'mb-2 pb-2 border-bottom' : ''}">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <small class="text-muted d-block">${payment.invoice_no || '-'}</small>
                                    <small>${payment.payment_method || '-'}</small>
                                </div>
                                <div class="text-right">
                                    <strong class="text-success">LKR ${formatNumber(payment.payment_amount)}</strong><br>
                                    <small class="text-muted">${payment.payment_date || '-'}</small>
                                </div>
                            </div>
                        </div>
                        `;
                    });
                } else {
                    html = '<div class="text-center text-muted py-2">No recent payments</div>';
                }
                
                $('#recentPaymentsList').html(html);
            }
        },
        error: function(xhr, status, error) {
            $('#recentPaymentsList').html('<div class="text-center text-danger py-2">Error loading payments</div>');
        }
    });
}

// ==================================================
// SEARCH CLEAR FUNCTIONS
// ==================================================

function clearLocationsSearch() {
    $('#locationsSearch').val('');
    loadDeliveryLocationsTable();
}

function clearInquiriesSearch() {
    $('#inquiriesSearch').val('');
    loadInquiriesTable();
}

function clearQuotationsSearch() {
    $('#quotationsSearch').val('');
    loadQuotationsTable();
}

function clearOrdersSearch() {
    $('#ordersSearch').val('');
    loadOrdersTable();
}

function clearDispatchesSearch() {
    $('#dispatchesSearch').val('');
    loadDispatchesTable();
}

function clearInvoicesSearch() {
    $('#invoicesSearch').val('');
    loadInvoicesTable();
}

function clearTransactionsSearch() {
    $('#transactionsSearch').val('');
    loadTransactionsTable();
}

// ==================================================
// OTHER FUNCTIONS
// ==================================================

function addNewLocation() {
    showToast('Add new location functionality would be implemented here', 'info');
}

function printProfile() {
    window.print();
}

function exportProfile() {
    const csvData = [];
    
    csvData.push(['Customer Profile', '']);
    csvData.push(['Customer Code', '<?php echo $customer->customer_code; ?>']);
    csvData.push(['Customer Name', '<?php echo $customer->customer_name; ?>']);
    csvData.push(['Contact Person', '<?php echo $customer->contact_person; ?>']);
    csvData.push(['Phone', '<?php echo $customer->phone; ?>']);
    csvData.push(['Address', '<?php echo str_replace("\n", " ", $customer->address); ?>']);
    csvData.push(['Status', '<?php echo $customer->status == 1 ? "Active" : "Inactive"; ?>']);
    csvData.push(['Registered Date', '<?php echo $customer->insertdatetime; ?>']);
    csvData.push([]);
    csvData.push(['Summary', 'Count']);
    csvData.push(['Inquiries', $('#totalInquiries').text()]);
    csvData.push(['Quotations', $('#totalQuotations').text()]);
    csvData.push(['Orders', $('#totalOrders').text()]);
    csvData.push(['Dispatches', $('#totalDispatches').text()]);
    csvData.push(['Invoices', $('#totalInvoices').text()]);
    csvData.push(['Outstanding Amount', $('#outstandingAmount').text()]);
    
    const csvContent = csvData.map(row => 
        row.map(cell => `"${cell}"`).join(',')
    ).join('\n');
    
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    
    link.setAttribute('href', url);
    link.setAttribute('download', `customer_profile_<?php echo $customer->customer_code; ?>_${new Date().toISOString().split('T')[0]}.csv`);
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    
    showToast('Profile data exported successfully', 'success');
}

function formatNumber(num) {
    if (!num) return '0.00';
    return parseFloat(num).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
}

function showToast(message, type = 'success') {
    const toast = $(`
        <div class="toast" role="alert" aria-live="assertive" aria-atomic="true" data-delay="3000">
            <div class="toast-header bg-${type} text-white">
                <strong class="mr-auto">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} mr-1"></i>
                    ${type === 'success' ? 'Success' : 'Error'}
                </strong>
                <button type="button" class="ml-2 mb-1 close text-white" data-dismiss="toast" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="toast-body">
                ${message}
            </div>
        </div>
    `);
    
    $('.toast-container').append(toast);
    toast.toast('show');
    
    setTimeout(function() {
        toast.remove();
    }, 3000);
}
</script>

<style>
.profile-photo-container {
    position: relative;
    display: inline-block;
}

.profile-photo {
    width: 150px;
    height: 150px;
    border: 5px solid white;
    border-radius: 50%;
    background: #f8f9fa;
    overflow: hidden;
    position: relative;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

#profilePictureContainer {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}

#profilePictureContainer img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
}

.profile-initials {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 48px;
    font-weight: bold;
    color: white;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
}

.profile-upload-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    border-radius: 50%;
    display: none;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
}

.profile-photo:hover .profile-upload-overlay {
    display: flex;
}

.profile-upload-overlay:hover {
    background: rgba(0,0,0,0.7);
}

.profile-upload-overlay i {
    font-size: 2rem;
    margin-bottom: 5px;
}

.picture-card {
    border: none;
    border-radius: 10px;
    overflow: hidden;
    transition: all 0.3s ease;
    height: 100%;
}

.picture-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important;
}

.picture-card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.picture-card:hover img {
    transform: scale(1.05);
}

.picture-card .badge {
    position: absolute;
    top: 10px;
    right: 10px;
    font-size: 10px;
    padding: 4px 8px;
    border-radius: 12px;
    z-index: 2;
}

#modalPicturePreview {
    max-width: 100%;
    max-height: 300px;
    object-fit: contain;
    background: #f8f9fa;
    border-radius: 8px;
    padding: 10px;
}

#imagePreview {
    max-width: 100%;
    max-height: 200px;
    object-fit: contain;
    background: #f8f9fa;
    border-radius: 8px;
}

@media (max-width: 768px) {
    .profile-photo {
        width: 120px !important;
        height: 120px !important;
    }
    
    .profile-initials {
        font-size: 36px !important;
    }
    
    .picture-card img {
        height: 150px;
    }
}

@media (max-width: 576px) {
    .profile-photo {
        width: 100px;
        height: 100px;
    }
    
    .profile-initials {
        font-size: 28px;
    }
    
    .picture-card {
        margin-bottom: 15px;
    }
}

#uploadProfilePictureModal .preview-container {
    border: 2px dashed #dee2e6;
    border-radius: 10px;
    background: #f8f9fa;
    transition: all 0.3s ease;
    min-height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

#uploadProfilePictureModal .preview-container:hover {
    border-color: #007bff;
    background: #e9f7fe;
}

#previewPlaceholder i {
    font-size: 3rem;
    opacity: 0.5;
    transition: all 0.3s ease;
}

#uploadProfilePictureModal .preview-container:hover #previewPlaceholder i {
    opacity: 0.8;
    color: #007bff;
}

#fileName {
    cursor: default;
    background: white;
}

.progress {
    height: 20px;
    border-radius: 10px;
    background: #e9ecef;
    overflow: hidden;
}

.progress-bar {
    border-radius: 10px;
    transition: width 0.6s ease;
    background: linear-gradient(90deg, #28a745, #20c997);
}

.toast-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
}

.toast {
    min-width: 300px;
    max-width: 400px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    border: none;
    border-radius: 8px;
    overflow: hidden;
}

.toast-header {
    font-weight: 600;
}

.list-group-item {
    border: none;
    border-bottom: 1px solid #dee2e6;
    transition: all 0.2s ease;
}

.list-group-item:last-child {
    border-bottom: none;
}

.list-group-item:hover {
    background: #f8f9fa;
    padding-left: 25px;
}

.list-group-item i {
    width: 20px;
    text-align: center;
}

.spinner-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 40px;
}

.spinner-container p {
    margin-top: 15px;
    color: #6c757d;
}

.card.border-left-primary { border-left: 4px solid #007bff !important; }
.card.border-left-info { border-left: 4px solid #17a2b8 !important; }
.card.border-left-warning { border-left: 4px solid #ffc107 !important; }
.card.border-left-success { border-left: 4px solid #28a745 !important; }
.card.border-left-purple { border-left: 4px solid #6f42c1 !important; }
.card.border-left-danger { border-left: 4px solid #dc3545 !important; }

.card:hover {
    transform: translateY(-2px);
    transition: transform 0.2s;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
}

.chart-container {
    position: relative;
    height: 200px;
    width: 100%;
}

.activity-timeline .activity-item {
    position: relative;
    padding-left: 20px;
}

.activity-timeline .activity-item:before {
    content: '';
    position: absolute;
    left: 0;
    top: 12px;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background-color: #dee2e6;
}

.activity-timeline .activity-item:nth-child(1):before { background-color: #007bff; }
.activity-timeline .activity-item:nth-child(2):before { background-color: #17a2b8; }
.activity-timeline .activity-item:nth-child(3):before { background-color: #ffc107; }
.activity-timeline .activity-item:nth-child(4):before { background-color: #28a745; }
.activity-timeline .activity-item:nth-child(5):before { background-color: #6f42c1; }

.activity-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #f8f9fa;
    border-radius: 50%;
}

.table th {
    font-weight: 600;
    font-size: 0.85rem;
    text-transform: uppercase;
    color: #495057;
    border-top: none;
    background-color: #f8f9fa;
}

.table td {
    vertical-align: middle;
}

.table-hover tbody tr:hover {
    background-color: #f8f9fa;
}

.badge {
    font-size: 0.75rem;
    font-weight: 500;
    padding: 0.35em 0.65em;
}

.input-group {
    max-width: 400px;
}

@media (max-width: 768px) {
    .profile-info h1 {
        font-size: 1.5rem;
    }
    
    .profile-info p {
        font-size: 0.9rem;
    }
    
    .nav-tabs .nav-link {
        padding: 10px 5px;
        font-size: 0.85rem;
    }
    
    .chart-container {
        height: 150px;
    }
    
    .summary-card .h5 {
        font-size: 1.25rem;
    }
    
    .col-md-2.col-6 {
        flex: 0 0 33.333333%;
        max-width: 33.333333%;
    }
}

@media (max-width: 576px) {
    .col-md-2.col-6 {
        flex: 0 0 50%;
        max-width: 50%;
    }
}

@media print {
    .profile-nav,
    .btn,
    .nav-tabs,
    .toast-container,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_paginate {
        display: none !important;
    }
    
    .tab-content > .tab-pane {
        display: block !important;
        opacity: 1 !important;
    }
    
    .card {
        border: 1px solid #dee2e6 !important;
        box-shadow: none !important;
    }
    
    table {
        page-break-inside: auto;
    }
    
    tr {
        page-break-inside: avoid;
        page-break-after: auto;
    }
}

.profile-photo:hover .profile-upload-overlay {
    display: flex !important;
}

#uploadProfilePictureModal .preview-container:hover {
    border-color: #007bff;
    cursor: pointer;
}

#uploadProfilePictureModal .preview-container:hover #previewPlaceholder {
    color: #007bff;
}
</style>

<!-- Add toast container -->
<div class="toast-container"></div>

<?php include "include/footer.php"; ?>
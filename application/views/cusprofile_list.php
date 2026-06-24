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
                        <div class="row align-items-center justify-content-between">
                            <div class="col-auto">
                                <h1 class="page-header-title font-weight-light">
                                    <div class="page-header-icon"><i data-feather="users"></i></div>
                                    <span>CUSTOMER PROFILES</span>
                                </h1>
                            </div>
                            <div class="col-auto">
                                <a href="<?php echo base_url(); ?>Cusprofile" class="btn btn-primary">
                                    <i class="fas fa-sync-alt mr-1"></i> Refresh
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0">
                            <i class="fas fa-users mr-2 text-primary"></i>CUSTOMER LIST
                        </h6>
                    </div>
                    <div class="card-body">
                        <!-- Search and Filter -->
                        <div class="row mb-3">
                            <div class="col-md-8">
                                <div class="form-group mb-2 mb-md-0">
                                    <label class="small font-weight-bold">Search Customers:</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="searchCustomers" placeholder="Search by name, code, contact person, phone...">
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-primary" type="button" onclick="loadCustomerList()">
                                                <i class="fas fa-search"></i> Search
                                            </button>
                                            <button class="btn btn-outline-secondary" type="button" onclick="clearSearch()">
                                                <i class="fas fa-times"></i> Clear
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-2 mb-md-0">
                                    <label class="small font-weight-bold">Status:</label>
                                    <select class="form-control" id="filterStatus" onchange="loadCustomerList()">
                                        <option value="">All Status</option>
                                        <option value="1">Active</option>
                                        <option value="2">Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Customers Table -->
                        <div class="table-responsive">
                            <table class="table table-sm table-hover" id="customersTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Customer Code</th>
                                        <th>Customer Name</th>
                                        <th>Contact Person</th>
                                        <th>Phone</th>
                                        <th class="text-center">Inquiries</th>
                                        <th class="text-center">Orders</th>
                                        <th class="text-center">Dispatches</th>
                                        <th class="text-center">Invoices</th>
                                        <th>Status</th>
                                        <th>Registered</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="customersTableBody">
                                    <!-- Will be loaded by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="dataTables_info" id="customerInfo" role="status" aria-live="polite">
                                    Loading customer information...
                                </div>
                            </div>
                            <div class="col-md-6">
                                <nav aria-label="Page navigation">
                                    <ul class="pagination justify-content-end mb-0" id="customerPagination">
                                        <!-- Pagination will be loaded by JavaScript -->
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>

<script>
$(document).ready(function() {
    loadCustomerList();
});

let currentPage = 1;
let pageSize = 10;
let totalRecords = 0;

function loadCustomerList(page = 1) {
    currentPage = page;
    const searchValue = $('#searchCustomers').val();
    const statusFilter = $('#filterStatus').val();
    
    // Show loading
    $('#customersTableBody').html(`
        <tr>
            <td colspan="12" class="text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="sr-only">Loading...</span>
                </div>
                <p class="mt-2">Loading customers...</p>
            </td>
        </tr>
    `);
    
    $.ajax({
        url: '<?php echo base_url(); ?>Cusprofile/GetCustomerListDataTable',
        type: 'POST',
        data: {
            draw: page,
            start: (page - 1) * pageSize,
            length: pageSize,
            search: {
                value: searchValue
            }
        },
        dataType: 'json',
        success: function(response) {
            let html = '';
            
            if (response.data && response.data.length > 0) {
                const startIndex = (page - 1) * pageSize + 1;
                
                response.data.forEach(function(customer, index) {
                    // Apply status filter
                    if (statusFilter && customer.status != statusFilter) {
                        return;
                    }
                    
                    const rowNumber = startIndex + index;
                    const customerId = customer.idtbl_customer_master;
                    
                    html += `
                    <tr>
                        <td>${rowNumber}</td>
                        <td><strong class="text-primary">${customer.customer_code}</strong></td>
                        <td>
                            <div class="font-weight-bold">${customer.customer_name}</div>
                            <small class="text-muted">${customer.address ? truncateText(customer.address, 50) : ''}</small>
                        </td>
                        <td>${customer.contact_person || '-'}</td>
                        <td>${customer.phone || '-'}</td>
                        <td class="text-center">
                            <span class="badge badge-info" title="Total Inquiries">${customer.total_inquiries || 0}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge badge-warning" title="Total Orders">${customer.total_delivery_orders || 0}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge badge-success" title="Total Dispatches">${customer.total_dispatches || 0}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge badge-primary" title="Total Invoices">${customer.total_invoices || 0}</span>
                        </td>
                        <td>${customer.status_label}</td>
                        <td><small>${customer.insertdatetime}</small></td>
                        <td class="text-center">
                            <a href="<?php echo base_url(); ?>Cusprofile/view/${customerId}" 
                               class="btn btn-sm btn-primary" title="View Profile">
                                <i class="fas fa-user-circle"></i> Profile
                            </a>
                        </td>
                    </tr>
                    `;
                });
                
                if (!html) {
                    html = '<tr><td colspan="12" class="text-center text-muted py-4">No customers found with the selected criteria</td></tr>';
                }
            } else {
                html = '<tr><td colspan="12" class="text-center text-muted py-4">No customers found</td></tr>';
            }
            
            $('#customersTableBody').html(html);
            
            // Update pagination info
            totalRecords = response.recordsFiltered || response.total_filtered || 0;
            updatePaginationInfo();
            updatePaginationControls();
        },
        error: function(xhr, status, error) {
            console.error('Error loading customers:', error);
            $('#customersTableBody').html(`
                <tr>
                    <td colspan="12" class="text-center text-danger py-4">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Error loading customers. Please try again.
                    </td>
                </tr>
            `);
        }
    });
}

function updatePaginationInfo() {
    const startRecord = ((currentPage - 1) * pageSize) + 1;
    const endRecord = Math.min(currentPage * pageSize, totalRecords);
    
    let infoText = `Showing ${startRecord} to ${endRecord} of ${totalRecords} customers`;
    if (totalRecords === 0) {
        infoText = 'No customers found';
    }
    
    $('#customerInfo').text(infoText);
}

function updatePaginationControls() {
    const totalPages = Math.ceil(totalRecords / pageSize);
    let paginationHtml = '';
    
    if (totalPages <= 1) {
        $('#customerPagination').html('');
        return;
    }
    
    // Previous button
    paginationHtml += `
        <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="loadCustomerList(${currentPage - 1})" ${currentPage === 1 ? 'tabindex="-1"' : ''}>
                <i class="fas fa-chevron-left"></i>
            </a>
        </li>
    `;
    
    // Page numbers
    const maxVisiblePages = 5;
    let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
    let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);
    
    if (endPage - startPage + 1 < maxVisiblePages) {
        startPage = Math.max(1, endPage - maxVisiblePages + 1);
    }
    
    for (let i = startPage; i <= endPage; i++) {
        paginationHtml += `
            <li class="page-item ${i === currentPage ? 'active' : ''}">
                <a class="page-link" href="#" onclick="loadCustomerList(${i})">${i}</a>
            </li>
        `;
    }
    
    // Next button
    paginationHtml += `
        <li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="loadCustomerList(${currentPage + 1})" ${currentPage === totalPages ? 'tabindex="-1"' : ''}>
                <i class="fas fa-chevron-right"></i>
            </a>
        </li>
    `;
    
    $('#customerPagination').html(paginationHtml);
}

function clearSearch() {
    $('#searchCustomers').val('');
    $('#filterStatus').val('');
    loadCustomerList(1);
}

function truncateText(text, maxLength) {
    if (!text) return '';
    if (text.length <= maxLength) return text;
    return text.substring(0, maxLength) + '...';
}

// Enter key support for search
$('#searchCustomers').keypress(function(e) {
    if (e.which === 13) {
        loadCustomerList(1);
    }
});
</script>

<style>
#customersTable th {
    font-size: 0.85rem;
    font-weight: 600;
}

#customersTable td {
    font-size: 0.9rem;
    vertical-align: middle;
}

.badge {
    min-width: 30px;
    font-size: 0.75rem;
    padding: 0.4em 0.6em;
}

.page-item.active .page-link {
    background-color: #007bff;
    border-color: #007bff;
}

.page-link {
    color: #007bff;
    border: 1px solid #dee2e6;
}

.page-link:hover {
    color: #0056b3;
    background-color: #e9ecef;
    border-color: #dee2e6;
}
</style>

<?php include "include/footer.php"; ?>
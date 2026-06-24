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
                            <div class="page-header-icon"><i data-feather="file-text"></i></div>
                            <span>DISPATCH REPORTS</span>
                        </h1>
                        <div class="small text-muted mt-1">
                            <i class="fas fa-chart-bar"></i> View Dispatch Reports and Analytics
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white py-2">
                        <h6 class="mb-0">
                            <i class="fas fa-filter mr-2"></i>REPORT FILTERS
                        </h6>
                    </div>
                    <div class="card-body">
                        <form id="reportFilterForm">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Start Date:</label>
                                        <input type="date" class="form-control" id="start_date" value="<?php echo date('Y-m-01'); ?>">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>End Date:</label>
                                        <input type="date" class="form-control" id="end_date" value="<?php echo date('Y-m-d'); ?>">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Customer:</label>
                                        <select class="form-control select2" id="customer_id">
                                            <option value="all">All Customers</option>
                                            <?php foreach($customers->result() as $customer): ?>
                                                <option value="<?php echo $customer->idtbl_customer_master; ?>">
                                                    <?php echo $customer->customer_name; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Status:</label>
                                        <select class="form-control" id="status">
                                            <option value="all">All Status</option>
                                            <option value="1">Draft</option>
                                            <option value="2">Confirmed</option>
                                            <option value="3">Loading</option>
                                            <option value="4">Dispatched</option>
                                            <option value="5">Delivered</option>
                                            <option value="6">Cancelled</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mt-2">
                                <div class="col-md-12 text-right">
                                    <button type="button" class="btn btn-info mr-2" onclick="loadReportData()">
                                        <i class="fas fa-search mr-1"></i> Generate Report
                                    </button>
                                    <button type="button" class="btn btn-secondary" onclick="resetFilters()">
                                        <i class="fas fa-redo mr-1"></i> Reset
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Summary Cards -->
                <div class="row mt-3" id="summaryCards" style="display: none;">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body text-center">
                                <h6 class="card-title">Total Dispatches</h6>
                                <h2 id="totalDispatches" class="mb-0">0</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <h6 class="card-title">Total Pallets</h6>
                                <h2 id="totalPallets" class="mb-0">0</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body text-center">
                                <h6 class="card-title">Total Quantity</h6>
                                <h2 id="totalQuantity" class="mb-0">0</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center">
                                <h6 class="card-title">Total Customers</h6>
                                <h2 id="totalCustomers" class="mb-0">0</h2>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Report Data -->
                <div class="card shadow-sm mt-3">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <i class="fas fa-table mr-2"></i>DISPATCH REPORT DATA
                        </h6>
                        <div>
                            <button class="btn btn-sm btn-success mr-2" onclick="exportToExcel()">
                                <i class="fas fa-file-excel mr-1"></i> Export to Excel
                            </button>
                            <button class="btn btn-sm btn-primary" onclick="printReport()">
                                <i class="fas fa-print mr-1"></i> Print
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover" id="reportTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Dispatch No</th>
                                        <th>Date</th>
                                        <th>Customer</th>
                                        <th>Vehicle No</th>
                                        <th>Pallets</th>
                                        <th>Quantity</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="reportDataBody">
                                    <!-- Will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center mt-3" id="noReportData">
                            <p class="text-muted">
                                <i class="fas fa-chart-line fa-2x mb-2"></i><br>
                                Use the filters above to generate a report
                            </p>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="small text-muted" id="reportInfo">
                                    Showing 0 entries
                                </div>
                            </div>
                            <div class="col-md-6 text-right">
                                <nav aria-label="Report pagination">
                                    <ul class="pagination pagination-sm justify-content-end mb-0" id="reportPagination">
                                        <!-- Pagination will be populated by JavaScript -->
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Charts Section -->
                <div class="row mt-3">
                    <div class="col-md-6">
                        <div class="card shadow-sm">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-chart-pie mr-2"></i>DISPATCHES BY STATUS</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="statusChart" height="250"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card shadow-sm">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-chart-bar mr-2"></i>TOP 5 CUSTOMERS</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="customersChart" height="250"></canvas>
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

<!-- Select2 CSS & JS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- SheetJS for Excel Export -->
<script src="https://cdn.sheetjs.com/xlsx-0.20.0/package/dist/xlsx.full.min.js"></script>

<!-- SweetAlert2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Global variables
let reportData = [];
let currentReportPage = 1;
let reportPageSize = 10;
let statusChart = null;
let customersChart = null;

$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        width: '100%'
    });
    
    // Initialize date fields
    const today = new Date();
    const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
    
    $('#start_date').val(formatDate(firstDay));
    $('#end_date').val(formatDate(today));
    
    // Load initial report data
    loadReportData();
});

// Format date to YYYY-MM-DD
function formatDate(date) {
    const d = new Date(date);
    let month = '' + (d.getMonth() + 1);
    let day = '' + d.getDate();
    const year = d.getFullYear();

    if (month.length < 2) month = '0' + month;
    if (day.length < 2) day = '0' + day;

    return [year, month, day].join('-');
}

// Load Report Data
function loadReportData() {
    const startDate = $('#start_date').val();
    const endDate = $('#end_date').val();
    const customerId = $('#customer_id').val();
    const status = $('#status').val();
    
    if (!startDate || !endDate) {
        Swal.fire('Error!', 'Please select both start and end dates.', 'error');
        return;
    }
    
    if (new Date(startDate) > new Date(endDate)) {
        Swal.fire('Error!', 'Start date cannot be later than end date.', 'error');
        return;
    }
    
    $.ajax({
        url: '<?php echo base_url(); ?>Dispatch/GetDispatchReportData',
        type: 'POST',
        data: {
            start_date: startDate,
            end_date: endDate,
            customer_id: customerId,
            status: status
        },
        dataType: 'json',
        beforeSend: function() {
            $('#reportDataBody').html(`
                <tr>
                    <td colspan="8" class="text-center">
                        <div class="spinner-border spinner-border-sm" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        Loading report data...
                    </td>
                </tr>
            `);
        },
        success: function(response) {
            if (response.success && response.data.length > 0) {
                reportData = response.data;
                currentReportPage = 1;
                updateReportTable();
                updateSummaryCards();
                updateCharts();
                $('#summaryCards').show();
                $('#noReportData').hide();
            } else {
                reportData = [];
                $('#reportDataBody').html(`
                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            <i class="fas fa-database fa-2x mb-2"></i><br>
                            No dispatch data found for the selected filters
                        </td>
                    </tr>
                `);
                $('#summaryCards').hide();
                $('#noReportData').show();
                $('#reportInfo').text('Showing 0 entries');
                $('#reportPagination').empty();
                
                // Clear charts
                if (statusChart) statusChart.destroy();
                if (customersChart) customersChart.destroy();
            }
        },
        error: function(xhr) {
            Swal.fire('Error!', 'Failed to load report data.', 'error');
            $('#reportDataBody').html(`
                <tr>
                    <td colspan="8" class="text-center text-danger">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Error loading data
                    </td>
                </tr>
            `);
        }
    });
}

// Update Report Table
function updateReportTable() {
    const $body = $('#reportDataBody');
    $body.empty();
    
    const startIndex = (currentReportPage - 1) * reportPageSize;
    const endIndex = Math.min(startIndex + reportPageSize, reportData.length);
    const paginatedData = reportData.slice(startIndex, endIndex);
    
    if (paginatedData.length > 0) {
        paginatedData.forEach(function(item) {
            const row = `
                <tr>
                    <td><strong>${item.dispatch_no}</strong></td>
                    <td>${item.dispatch_date}</td>
                    <td>${item.customer_name}</td>
                    <td>${item.vehicle_no || '-'}</td>
                    <td><span class="badge badge-primary">${item.total_pallets}</span></td>
                    <td><span class="badge badge-success">${item.total_qty}</span></td>
                    <td>${getStatusBadge(item.status)}</td>
                    <td>
                        <a href="<?php echo base_url(); ?>Dispatch/ViewDispatch/${item.idtbl_dispatch_master}" class="btn btn-sm btn-info" title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="<?php echo base_url(); ?>Dispatch/EditDispatch/${item.idtbl_dispatch_master}" class="btn btn-sm btn-warning" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                    </td>
                </tr>
            `;
            $body.append(row);
        });
    }
    
    // Update pagination info
    const totalItems = reportData.length;
    const startItem = totalItems > 0 ? startIndex + 1 : 0;
    const endItem = totalItems > 0 ? endIndex : 0;
    
    $('#reportInfo').text(`Showing ${startItem} to ${endItem} of ${totalItems} entries`);
    
    // Generate pagination
    generateReportPagination(totalItems);
}

// Generate Report Pagination
function generateReportPagination(totalItems) {
    const totalPages = Math.ceil(totalItems / reportPageSize);
    const $pagination = $('#reportPagination');
    $pagination.empty();
    
    if (totalPages <= 1) {
        return;
    }
    
    // Previous button
    const prevDisabled = currentReportPage === 1 ? 'disabled' : '';
    $pagination.append(`
        <li class="page-item ${prevDisabled}">
            <a class="page-link" href="#" onclick="changeReportPage(${currentReportPage - 1})" ${prevDisabled}>
                &laquo;
            </a>
        </li>
    `);
    
    // Page numbers
    const maxVisiblePages = 5;
    let startPage = Math.max(1, currentReportPage - Math.floor(maxVisiblePages / 2));
    let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);
    
    if (endPage - startPage + 1 < maxVisiblePages) {
        startPage = Math.max(1, endPage - maxVisiblePages + 1);
    }
    
    // First page
    if (startPage > 1) {
        $pagination.append(`
            <li class="page-item">
                <a class="page-link" href="#" onclick="changeReportPage(1)">1</a>
            </li>
        `);
        if (startPage > 2) {
            $pagination.append('<li class="page-item disabled"><span class="page-link">...</span></li>');
        }
    }
    
    // Page numbers
    for (let i = startPage; i <= endPage; i++) {
        const active = i === currentReportPage ? 'active' : '';
        $pagination.append(`
            <li class="page-item ${active}">
                <a class="page-link" href="#" onclick="changeReportPage(${i})">${i}</a>
            </li>
        `);
    }
    
    // Last page
    if (endPage < totalPages) {
        if (endPage < totalPages - 1) {
            $pagination.append('<li class="page-item disabled"><span class="page-link">...</span></li>');
        }
        $pagination.append(`
            <li class="page-item">
                <a class="page-link" href="#" onclick="changeReportPage(${totalPages})">${totalPages}</a>
            </li>
        `);
    }
    
    // Next button
    const nextDisabled = currentReportPage === totalPages ? 'disabled' : '';
    $pagination.append(`
        <li class="page-item ${nextDisabled}">
            <a class="page-link" href="#" onclick="changeReportPage(${currentReportPage + 1})" ${nextDisabled}>
                &raquo;
            </a>
        </li>
    `);
}

// Change Report Page
function changeReportPage(page) {
    if (page < 1 || page > Math.ceil(reportData.length / reportPageSize)) {
        return;
    }
    currentReportPage = page;
    updateReportTable();
}

// Update Summary Cards
function updateSummaryCards() {
    if (reportData.length === 0) return;
    
    const totalDispatches = reportData.length;
    const totalPallets = reportData.reduce((sum, item) => sum + (parseInt(item.total_pallets) || 0), 0);
    const totalQuantity = reportData.reduce((sum, item) => sum + (parseInt(item.total_qty) || 0), 0);
    const uniqueCustomers = new Set(reportData.map(item => item.customer_id)).size;
    
    $('#totalDispatches').text(totalDispatches.toLocaleString());
    $('#totalPallets').text(totalPallets.toLocaleString());
    $('#totalQuantity').text(totalQuantity.toLocaleString());
    $('#totalCustomers').text(uniqueCustomers.toLocaleString());
}

// Update Charts
function updateCharts() {
    if (reportData.length === 0) return;
    
    // Destroy existing charts
    if (statusChart) statusChart.destroy();
    if (customersChart) customersChart.destroy();
    
    // Prepare data for status chart
    const statusCounts = {
        'Draft': 0, 'Confirmed': 0, 'Loading': 0, 
        'Dispatched': 0, 'Delivered': 0, 'Cancelled': 0
    };
    
    reportData.forEach(item => {
        switch(parseInt(item.status)) {
            case 1: statusCounts.Draft++; break;
            case 2: statusCounts.Confirmed++; break;
            case 3: statusCounts.Loading++; break;
            case 4: statusCounts.Dispatched++; break;
            case 5: statusCounts.Delivered++; break;
            case 6: statusCounts.Cancelled++; break;
        }
    });
    
    // Status Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    statusChart = new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: Object.keys(statusCounts).filter(key => statusCounts[key] > 0),
            datasets: [{
                data: Object.values(statusCounts).filter(val => val > 0),
                backgroundColor: [
                    '#6c757d', // Draft
                    '#17a2b8', // Confirmed
                    '#ffc107', // Loading
                    '#007bff', // Dispatched
                    '#28a745', // Delivered
                    '#dc3545'  // Cancelled
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right'
                }
            }
        }
    });
    
    // Prepare data for customers chart
    const customerData = {};
    reportData.forEach(item => {
        const customerName = item.customer_name || 'Unknown';
        if (!customerData[customerName]) {
            customerData[customerName] = 0;
        }
        customerData[customerName] += parseInt(item.total_qty) || 0;
    });
    
    // Sort customers by quantity and get top 5
    const sortedCustomers = Object.entries(customerData)
        .sort((a, b) => b[1] - a[1])
        .slice(0, 5);
    
    // Customers Chart
    const customersCtx = document.getElementById('customersChart').getContext('2d');
    customersChart = new Chart(customersCtx, {
        type: 'bar',
        data: {
            labels: sortedCustomers.map(item => item[0]),
            datasets: [{
                label: 'Quantity Dispatched',
                data: sortedCustomers.map(item => item[1]),
                backgroundColor: '#007bff',
                borderColor: '#0056b3',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Quantity'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Customer'
                    }
                }
            }
        }
    });
}

// Get Status Badge
function getStatusBadge(status) {
    const statusNum = parseInt(status);
    switch(statusNum) {
        case 1: return '<span class="badge badge-secondary">Draft</span>';
        case 2: return '<span class="badge badge-info">Confirmed</span>';
        case 3: return '<span class="badge badge-warning">Loading</span>';
        case 4: return '<span class="badge badge-primary">Dispatched</span>';
        case 5: return '<span class="badge badge-success">Delivered</span>';
        case 6: return '<span class="badge badge-danger">Cancelled</span>';
        default: return '<span class="badge badge-secondary">Unknown</span>';
    }
}

// Reset Filters
function resetFilters() {
    const today = new Date();
    const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
    
    $('#start_date').val(formatDate(firstDay));
    $('#end_date').val(formatDate(today));
    $('#customer_id').val('all').trigger('change');
    $('#status').val('all');
    
    loadReportData();
}

// Export to Excel
function exportToExcel() {
    if (reportData.length === 0) {
        Swal.fire('Info', 'No data to export.', 'info');
        return;
    }
    
    // Prepare data for export
    const exportData = reportData.map(item => ({
        'Dispatch No': item.dispatch_no,
        'Date': item.dispatch_date,
        'Customer': item.customer_name,
        'Vehicle No': item.vehicle_no || '',
        'Driver Name': item.driver_name || '',
        'Total Pallets': item.total_pallets,
        'Total Quantity': item.total_qty,
        'Status': getStatusText(item.status),
        'Remarks': item.remarks || '',
        'Created Date': item.insertdatetime
    }));
    
    // Create worksheet
    const ws = XLSX.utils.json_to_sheet(exportData);
    
    // Create workbook
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Dispatch Report');
    
    // Generate filename
    const startDate = $('#start_date').val();
    const endDate = $('#end_date').val();
    const filename = `Dispatch_Report_${startDate}_to_${endDate}.xlsx`;
    
    // Save file
    XLSX.writeFile(wb, filename);
}

// Get Status Text
function getStatusText(status) {
    const statusNum = parseInt(status);
    switch(statusNum) {
        case 1: return 'Draft';
        case 2: return 'Confirmed';
        case 3: return 'Loading';
        case 4: return 'Dispatched';
        case 5: return 'Delivered';
        case 6: return 'Cancelled';
        default: return 'Unknown';
    }
}

// Print Report
function printReport() {
    if (reportData.length === 0) {
        Swal.fire('Info', 'No data to print.', 'info');
        return;
    }
    
    // Create print content
    const startDate = $('#start_date').val();
    const endDate = $('#end_date').val();
    const customerId = $('#customer_id').val();
    const customerName = customerId === 'all' ? 'All Customers' : $('#customer_id option:selected').text();
    const status = $('#status').val();
    const statusText = status === 'all' ? 'All Status' : $('#status option:selected').text();
    
    let printContent = `
        <html>
        <head>
            <title>Dispatch Report</title>
            <style>
                body { font-family: Arial, sans-serif; }
                .header { text-align: center; margin-bottom: 20px; }
                .filters { margin-bottom: 20px; }
                table { width: 100%; border-collapse: collapse; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
                .summary { margin-bottom: 20px; }
                .summary-card { display: inline-block; padding: 10px 20px; margin-right: 10px; background-color: #f8f9fa; border: 1px solid #dee2e6; }
                .badge { padding: 3px 8px; border-radius: 3px; font-size: 12px; }
                .badge-secondary { background-color: #6c757d; color: white; }
                .badge-info { background-color: #17a2b8; color: white; }
                .badge-warning { background-color: #ffc107; color: black; }
                .badge-primary { background-color: #007bff; color: white; }
                .badge-success { background-color: #28a745; color: white; }
                .badge-danger { background-color: #dc3545; color: white; }
                @media print {
                    .no-print { display: none; }
                }
            </style>
        </head>
        <body>
            <div class="header">
                <h2>Dispatch Report</h2>
                <p>Period: ${startDate} to ${endDate}</p>
            </div>
            
            <div class="filters">
                <p><strong>Filters:</strong></p>
                <p>Customer: ${customerName}</p>
                <p>Status: ${statusText}</p>
            </div>
            
            <div class="summary">
                <p><strong>Summary:</strong></p>
                <div class="summary-card">Total Dispatches: ${reportData.length}</div>
                <div class="summary-card">Total Pallets: ${reportData.reduce((sum, item) => sum + (parseInt(item.total_pallets) || 0), 0)}</div>
                <div class="summary-card">Total Quantity: ${reportData.reduce((sum, item) => sum + (parseInt(item.total_qty) || 0), 0)}</div>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Dispatch No</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Vehicle No</th>
                        <th>Pallets</th>
                        <th>Quantity</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
    `;
    
    reportData.forEach(item => {
        printContent += `
            <tr>
                <td>${item.dispatch_no}</td>
                <td>${item.dispatch_date}</td>
                <td>${item.customer_name}</td>
                <td>${item.vehicle_no || '-'}</td>
                <td>${item.total_pallets}</td>
                <td>${item.total_qty}</td>
                <td>${getStatusText(item.status)}</td>
            </tr>
        `;
    });
    
    printContent += `
                </tbody>
            </table>
            
            <div class="no-print" style="margin-top: 20px; text-align: center;">
                <button onclick="window.print()">Print</button>
                <button onclick="window.close()">Close</button>
            </div>
        </body>
        </html>
    `;
    
    // Open print window
    const printWindow = window.open('', '_blank');
    printWindow.document.write(printContent);
    printWindow.document.close();
    printWindow.focus();
}
</script>

<style>
.card {
    margin-bottom: 1rem;
}

.table th {
    font-weight: 600;
    background-color: #f8f9fa;
}

.badge {
    font-size: 0.9em;
    padding: 0.4em 0.8em;
}

.summary-cards .card {
    margin-bottom: 0;
}

#reportTable {
    font-size: 0.9rem;
}

#reportTable th, #reportTable td {
    padding: 0.5rem;
}

#statusChart, #customersChart {
    max-height: 250px;
}
</style>

<?php include "include/footer.php"; ?>
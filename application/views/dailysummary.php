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
                            <div class="page-header-icon"><i data-feather="calendar"></i></div>
                            <span>Daily Dispatch Summary</span>
                        </h1>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <!-- REPORT HEADER -->
                        <div class="text-center mb-4">
                            <h4 class="mb-1 text-primary">📅 DAILY DISPATCH SUMMARY</h4>
                            <p class="text-muted mb-0">Summary of pallets dispatched to employees</p>
                        </div>

                        <!-- FILTER SECTION -->
                        <div class="border rounded p-3 mb-4 bg-light">
                            <h6 class="mb-3 text-primary"><i class="fas fa-filter mr-2"></i>Filter Options</h6>
                            <div class="row align-items-end">
                                <div class="col-md-4">
                                    <div class="form-group mb-0">
                                        <label class="small font-weight-bold mb-1">Select Date:</label>
                                        <input type="date" class="form-control form-control-sm" id="summaryDate" value="<?php echo date('Y-m-d'); ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <button type="button" class="btn btn-primary btn-sm" id="showSummaryBtn">
                                        <i class="fas fa-search mr-1"></i> Show Summary
                                    </button>
                                    <button type="button" class="btn btn-info btn-sm ml-2" onclick="printSummary()">
                                        <i class="fas fa-print mr-1"></i> Print Report
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- SUMMARY DISPLAY -->
                        <div id="summaryContent">
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-calendar-alt fa-3x mb-3"></i>
                                <h5>No Data Selected</h5>
                                <p>Select a date and click "Show Summary" to view daily dispatch report</p>
                            </div>
                        </div>

                        <!-- LOADING SPINNER (Hidden by default) -->
                        <div id="loadingSpinner" class="text-center py-5" style="display: none;">
                            <div class="spinner-border text-primary mb-3" role="status">
                                <span class="sr-only">Loading...</span>
                            </div>
                            <p class="text-muted">Loading summary data...</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <?php include "include/footerbar.php"; ?>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>

<!-- SweetAlert2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // Load today's summary by default
    loadDailySummary();

    // Show summary when button is clicked
    $('#showSummaryBtn').on('click', function() {
        loadDailySummary();
    });

    // Load summary on Enter key in date field
    $('#summaryDate').keypress(function(e) {
        if (e.which == 13) {
            loadDailySummary();
        }
    });

    // Auto-load when date changes
    $('#summaryDate').on('change', function() {
        loadDailySummary();
    });
});

function loadDailySummary() {
    const date = $('#summaryDate').val();
    
    if (!date) {
        Swal.fire({
            title: 'Warning!',
            text: 'Please select a date',
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        return;
    }

    // Show loading spinner
    $('#summaryContent').hide();
    $('#loadingSpinner').show();

    $.ajax({
        url: '<?php echo base_url(); ?>Dispatch/GetDailySummary',
        type: 'POST',
        data: { date: date },
        dataType: 'json',
        success: function(response) {
            // Hide loading spinner
            $('#loadingSpinner').hide();
            
            console.log('Response received:', response);
            
            // Check if response is valid JSON
            if (!response || typeof response !== 'object') {
                console.error('Invalid response format:', response);
                showError('Invalid response format from server');
                return;
            }
            
            if (response.success === true || response.success === 'true') {
                displaySummary(response);
            } else {
                console.error('Response error:', response);
                showError(response.message || response.error || 'Error loading summary data');
            }
        },
        error: function(xhr, status, error) {
            // Hide loading spinner
            $('#loadingSpinner').hide();
            
            console.error('AJAX Error Details:');
            console.error('Status:', status);
            console.error('Error:', error);
            console.error('Response Text:', xhr.responseText);
            
            let errorMessage = 'Failed to load summary data. Please try again.';
            
            // Try to parse error response
            try {
                const errorResponse = JSON.parse(xhr.responseText);
                if (errorResponse.message) {
                    errorMessage = errorResponse.message;
                }
            } catch (e) {
                // If not JSON, use the response text
                if (xhr.responseText) {
                    errorMessage = 'Server Error: ' + xhr.responseText.substring(0, 100);
                }
            }
            
            showError(errorMessage);
        }
    });
}

function displaySummary(data) {
    console.log('Displaying summary data:', data);
    
    let html = '';

    // Check if data has_data property
    if (!data.has_data && data.has_data !== true) {
        const dateStr = data.summary_date ? formatDate(data.summary_date) : 'selected date';
        html = `
            <div class="text-center py-5 text-muted">
                <i class="fas fa-clipboard-check fa-3x mb-3"></i>
                <h5>No Dispatch Data Found</h5>
                <p>No dispatches were recorded on <strong>${dateStr}</strong></p>
                <p class="small">Total Employees: ${data.total_employees || 0}, Total Pallets: ${data.total_pallets || 0}</p>
            </div>
        `;
        $('#summaryContent').html(html).show();
        return;
    }

    // Validate required data
    if (!data.employees || !Array.isArray(data.employees)) {
        showError('Invalid data format received from server');
        return;
    }

    // SUMMARY HEADER
    html += `
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-info">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1"><i class="fas fa-calendar-day mr-2"></i>Date: ${formatDate(data.summary_date)}</h6>
                            <p class="mb-0 small">Showing dispatch summary for selected date</p>
                        </div>
                        <div class="text-right">
                            <span class="badge badge-primary mr-2">Employees: ${data.total_employees || 0}</span>
                            <span class="badge badge-success">Pallets: ${data.total_pallets || 0}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;

    // SUMMARY STATS CARDS
    html += `
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card border-left-primary h-100">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Total Employees
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">${data.total_employees || 0}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-users fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card border-left-success h-100">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Total Pallets
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">${data.total_pallets || 0}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-pallet fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card border-left-info h-100">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Date
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">${formatShortDate(data.summary_date)}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;

    // Check if we have employee data
    if (data.employees && data.employees.length > 0) {
        // EMPLOYEES SUMMARY TABLE
        html += `
            <div class="mb-4">
                <h6 class="mb-3 text-primary"><i class="fas fa-user-tie mr-2"></i>Dispatch Details by Employee</h6>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-sm">
                        <thead class="thead-light">
                            <tr>
                                <th width="30" class="text-center">#</th>
                                <th>Employee Name</th>
                                <th class="text-center">Pallet Size</th>
                                <th class="text-center">Wood Type</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-center">Total CFT</th>
                            </tr>
                        </thead>
                        <tbody>
        `;

        // Add employee data
        let rowCounter = 1;
        let grandTotalCft = 0;
        let grandTotalPallets = 0;
        
        data.employees.forEach((employee, employeeIndex) => {
            // Validate employee data
            if (!employee || !employee.employee_name) {
                console.warn('Invalid employee data at index:', employeeIndex, employee);
                return;
            }
            
            // Add employee rows
            if (employee.sizes && Array.isArray(employee.sizes) && employee.sizes.length > 0) {
                employee.sizes.forEach((size, sizeIndex) => {
                    // Validate size data
                    const sizeName = size && size.size ? size.size : 'N/A';
                    const woodType = size && size.wood_type ? size.wood_type : 'N/A';
                    const quantity = size && size.quantity ? parseInt(size.quantity) : 0;
                    const cft = size && size.cft ? parseFloat(size.cft) : 0;
                    
                    html += `
                        <tr>
                            ${sizeIndex === 0 ? 
                                `<td rowspan="${employee.sizes.length}" class="text-center align-middle">
                                    ${rowCounter++}
                                </td>
                                <td rowspan="${employee.sizes.length}" class="align-middle font-weight-bold">
                                    ${employee.employee_name}
                                </td>` : 
                                ''
                            }
                            <td class="text-center">${sizeName}</td>
                            <td class="text-center">${woodType}</td>
                            <td class="text-center font-weight-bold">
                                <span class="badge badge-primary">${quantity}</span>
                            </td>
                            <td class="text-center font-weight-bold text-success">${cft.toFixed(4)}</td>
                        </tr>
                    `;
                    
                    grandTotalCft += cft;
                    grandTotalPallets += quantity;
                });

                // Add employee total row
                const employeeTotalCft = employee.total_cft ? parseFloat(employee.total_cft) : 0;
                const employeeTotalPallets = employee.total_pallets ? parseInt(employee.total_pallets) : 0;
                
                html += `
                    <tr class="table-info">
                        <td colspan="5" class="text-right font-weight-bold">${employee.employee_name} - TOTAL:</td>
                        <td class="text-center font-weight-bold text-primary">
                            ${employeeTotalCft.toFixed(4)} CFT
                        </td>
                    </tr>
                    <tr><td colspan="6" class="bg-light" style="height: 10px;"></td></tr>
                `;
            } else {
                // No sizes for this employee
                html += `
                    <tr>
                        <td class="text-center">${rowCounter++}</td>
                        <td class="font-weight-bold">${employee.employee_name}</td>
                        <td colspan="4" class="text-center text-muted">No dispatch items</td>
                    </tr>
                    <tr><td colspan="6" class="bg-light" style="height: 10px;"></td></tr>
                `;
            }
        });

        html += `
                        </tbody>
                        <tfoot class="thead-light">
                            <tr class="font-weight-bold">
                                <th colspan="4" class="text-right">GRAND TOTAL:</th>
                                <th class="text-center">${grandTotalPallets} Pallets</th>
                                <th class="text-center">${grandTotalCft.toFixed(4)} CFT</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        `;
    } else {
        html += `
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                No employee data available for the selected date
            </div>
        `;
    }

    // ACTION BUTTONS
    html += `
        <div class="text-center mt-4">
            <button type="button" class="btn btn-info btn-sm" onclick="printSummary()">
                <i class="fas fa-print mr-1"></i> Print Report
            </button>
            <button type="button" class="btn btn-secondary btn-sm ml-2" onclick="exportToExcel()">
                <i class="fas fa-file-excel mr-1"></i> Export Excel
            </button>
            <button type="button" class="btn btn-primary btn-sm ml-2" onclick="refreshSummary()">
                <i class="fas fa-redo mr-1"></i> Refresh
            </button>
        </div>
    `;

    $('#summaryContent').html(html).show();
}

function formatDate(dateString) {
    if (!dateString) return 'N/A';
    try {
        const date = new Date(dateString);
        if (isNaN(date.getTime())) return 'Invalid Date';
        return date.toLocaleDateString('en-GB', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    } catch (e) {
        return dateString;
    }
}

function formatShortDate(dateString) {
    if (!dateString) return 'N/A';
    try {
        const date = new Date(dateString);
        if (isNaN(date.getTime())) return 'Invalid Date';
        const day = String(date.getDate()).padStart(2, '0');
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const year = date.getFullYear();
        return `${day}/${month}/${year}`;
    } catch (e) {
        return dateString;
    }
}

function showError(message) {
    console.error('Displaying error:', message);
    const html = `
        <div class="text-center py-5">
            <div class="alert alert-danger">
                <h5><i class="fas fa-exclamation-circle mr-2"></i>Error</h5>
                <p>${message}</p>
                <div class="mt-3">
                    <button class="btn btn-sm btn-outline-primary mr-2" onclick="loadDailySummary()">
                        <i class="fas fa-redo mr-1"></i> Try Again
                    </button>
                    <button class="btn btn-sm btn-outline-secondary" onclick="checkServerStatus()">
                        <i class="fas fa-server mr-1"></i> Check Server
                    </button>
                </div>
                <div class="mt-2 small text-muted">
                    <p class="mb-1">If the problem persists:</p>
                    <ol class="text-left pl-3 mb-0">
                        <li>Check your internet connection</li>
                        <li>Verify the server is running</li>
                        <li>Contact system administrator</li>
                    </ol>
                </div>
            </div>
        </div>
    `;
    $('#summaryContent').html(html).show();
}

function checkServerStatus() {
    $.ajax({
        url: '<?php echo base_url(); ?>',
        type: 'HEAD',
        timeout: 5000,
        success: function() {
            Swal.fire({
                title: 'Server Status',
                text: 'Server is reachable and responding',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        },
        error: function() {
            Swal.fire({
                title: 'Server Status',
                text: 'Server is not reachable. Please check network connection.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    });
}

function printSummary() {
    const date = $('#summaryDate').val();
    if (date) {
        window.open('<?php echo base_url(); ?>Dispatch/PrintDailySummary/' + date, '_blank');
    } else {
        Swal.fire({
            title: 'Warning!',
            text: 'Please select a date first',
            icon: 'warning',
            confirmButtonText: 'OK'
        });
    }
}

function refreshSummary() {
    loadDailySummary();
}

function exportToExcel() {
    const date = $('#summaryDate').val();
    if (!date) {
        Swal.fire({
            title: 'Warning!',
            text: 'Please select a date first',
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    // Create a simple table export
    const table = document.createElement('table');
    
    // Add header
    const thead = document.createElement('thead');
    thead.innerHTML = `
        <tr>
            <th colspan="6">Daily Dispatch Summary - ${formatDate(date)}</th>
        </tr>
        <tr>
            <th>#</th>
            <th>Employee Name</th>
            <th>Pallet Size</th>
            <th>Wood Type</th>
            <th>Quantity</th>
            <th>Total CFT</th>
        </tr>
    `;
    table.appendChild(thead);
    
    // Create and trigger download
    const html = table.outerHTML;
    const blob = new Blob([html], {type: 'application/vnd.ms-excel'});
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `dispatch_summary_${date}.xls`;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
    
    Swal.fire({
        title: 'Export Started',
        text: 'Excel file download has started',
        icon: 'info',
        timer: 2000,
        showConfirmButton: false
    });
}

// Debug function to test AJAX directly
function testAjax() {
    const date = $('#summaryDate').val();
    console.log('Testing AJAX request to:', '<?php echo base_url(); ?>Dispatch/GetDailySummary');
    console.log('With data:', { date: date });
    
    $.ajax({
        url: '<?php echo base_url(); ?>Dispatch/GetDailySummary',
        type: 'POST',
        data: { date: date },
        dataType: 'json',
        success: function(response) {
            console.log('Success response:', response);
            if (response.success) {
                alert('Success! Data received properly.');
                console.log('Data structure:', JSON.stringify(response, null, 2));
            } else {
                alert('Error: ' + (response.message || 'Unknown error'));
            }
        },
        error: function(xhr, status, error) {
            console.error('Test AJAX Error:', error);
            alert('AJAX Error: ' + error + '\nStatus: ' + status + '\nResponse: ' + xhr.responseText);
        }
    });
}

// Add debug button for testing (remove in production)
$(document).ready(function() {
    // Add debug button (visible only when holding Ctrl+Shift+D)
    $(document).keydown(function(e) {
        if (e.ctrlKey && e.shiftKey && e.keyCode === 68) { // Ctrl+Shift+D
            if (!$('#debugBtn').length) {
                $('<button id="debugBtn" class="btn btn-warning btn-sm" style="position: fixed; bottom: 10px; right: 10px; z-index: 9999;">Debug</button>')
                    .appendTo('body')
                    .click(testAjax);
            }
        }
    });
});
</script>

<style>
.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
    transition: all 0.3s ease;
}

.card:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

.table th {
    background-color: #f8f9fa;
    color: #495057;
    font-weight: 600;
    font-size: 0.85rem;
}

.table td {
    vertical-align: middle;
    font-size: 0.85rem;
}

.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
    border-radius: 0.2rem;
    transition: all 0.2s;
}

.btn-sm:hover {
    transform: translateY(-1px);
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.1);
}

.form-control-sm {
    height: calc(1.8125rem + 2px);
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
    border-radius: 0.2rem;
}

.text-right {
    text-align: right;
}

.text-center {
    text-align: center;
}

.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}

.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}

.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}

.badge {
    font-size: 0.75em;
    padding: 0.4em 0.8em;
    font-weight: 500;
    border-radius: 10rem;
}

.alert {
    border: 1px solid transparent;
    border-radius: 0.375rem;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.table-info {
    background-color: #d1ecf1 !important;
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.05);
    transition: background-color 0.2s;
}

/* Hover effects for cards */
.card.border-left-primary:hover {
    border-left-color: #2e59d9 !important;
}

.card.border-left-success:hover {
    border-left-color: #17a673 !important;
}

.card.border-left-info:hover {
    border-left-color: #2c9faf !important;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.75rem;
    }
    
    .card-body {
        padding: 1rem;
    }
    
    .btn-group {
        display: flex;
        flex-direction: column;
    }
    
    .btn-group .btn {
        margin-bottom: 5px;
        width: 100%;
    }
}

/* Print specific styles */
@media print {
    .no-print, 
    .btn,
    #summaryDate,
    #showSummaryBtn,
    .alert-info .text-right {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    .table {
        border: 1px solid #000 !important;
    }
    
    .table th {
        background-color: #f0f0f0 !important;
        -webkit-print-color-adjust: exact;
    }
}

/* Loading spinner animation */
.spinner-border {
    width: 3rem;
    height: 3rem;
}

/* Animation for table rows */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

#summaryContent .table tbody tr {
    animation: fadeIn 0.5s ease forwards;
    opacity: 0;
}

#summaryContent .table tbody tr:nth-child(1) { animation-delay: 0.1s; }
#summaryContent .table tbody tr:nth-child(2) { animation-delay: 0.2s; }
#summaryContent .table tbody tr:nth-child(3) { animation-delay: 0.3s; }
#summaryContent .table tbody tr:nth-child(4) { animation-delay: 0.4s; }
#summaryContent .table tbody tr:nth-child(5) { animation-delay: 0.5s; }
/* Add more if needed */

/* Error styling */
.alert-danger {
    background-color: #f8d7da;
    border-color: #f5c6cb;
    color: #721c24;
}

.alert-danger h5 {
    color: #721c24;
}

/* Debug button styling (remove in production) */
#debugBtn {
    font-size: 10px;
    padding: 2px 5px;
    opacity: 0.7;
}

#debugBtn:hover {
    opacity: 1;
}
</style>

<?php include "include/footer.php"; ?>
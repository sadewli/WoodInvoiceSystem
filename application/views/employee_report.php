<?php include "include/header.php"; ?>
<?php include "include/topnavbar.php"; ?>

<div id="layoutSidenav" class="d-flex flex-column flex-lg-row">
    <div id="layoutSidenav_nav" class="flex-shrink-0">
        <?php include "include/menubar.php"; ?>
    </div>
    <div id="layoutSidenav_content" class="flex-grow-1">
        <main>
            <div class="container-fluid px-0 px-md-3 py-3">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="mb-1">
                            <i class="fas fa-chart-bar text-primary mr-2"></i>
                            Employee Production Report
                        </h4>
                        <p class="text-muted mb-0">Track employee production performance</p>
                    </div>
                    <div>
                        <button class="btn btn-outline-primary btn-sm" onclick="window.history.back()">
                            <i class="fas fa-arrow-left mr-1"></i> Back
                        </button>
                    </div>
                </div>

                <!-- Filters Card -->
                <div class="card mb-3">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">
                            <i class="fas fa-filter mr-2"></i> Filters
                        </h6>
                    </div>
                    <div class="card-body">
                        <form id="reportFiltersForm">
                            <div class="row">
                                <div class="col-md-3 mb-2">
                                    <label class="form-label small">Employee</label>
                                    <select class="form-control form-control-sm" id="filter_employee">
                                        <option value="all">All Employees</option>
                                        <?php foreach($employees->result() as $employee): ?>
                                            <option value="<?php echo $employee->idtbl_employee_master; ?>">
                                                <?php echo $employee->employee_name; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label class="form-label small">From Date</label>
                                    <input type="date" class="form-control form-control-sm" id="filter_start_date" 
                                           value="<?php echo date('Y-m-01'); ?>">
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label class="form-label small">To Date</label>
                                    <input type="date" class="form-control form-control-sm" id="filter_end_date" 
                                           value="<?php echo date('Y-m-d'); ?>">
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label class="form-label small">Pallet Type</label>
                                    <select class="form-control form-control-sm" id="filter_pallet_type">
                                        <option value="all">All Types</option>
                                        <?php foreach($pallettypes->result() as $pallettype): ?>
                                            <option value="<?php echo $pallettype->idtbl_pallet_types; ?>">
                                                <?php echo $pallettype->pallet_name; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label class="form-label small">Location</label>
                                    <select class="form-control form-control-sm" id="filter_location">
                                        <option value="all">All Locations</option>
                                        <?php foreach($locations->result() as $location): ?>
                                            <option value="<?php echo $location->idtbl_location; ?>">
                                                <?php echo $location->location_name; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-1 mb-2 d-flex align-items-end">
                                    <button type="button" class="btn btn-primary btn-sm w-100" onclick="loadReportData()">
                                        <i class="fas fa-search mr-1"></i> Search
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Report Table -->
                <div class="card">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <i class="fas fa-table mr-2"></i> Employee Production Report
                        </h6>
                        <div>
                            <button type="button" class="btn btn-success btn-sm mr-1" onclick="exportExcel()">
                                <i class="fas fa-file-excel mr-1"></i> Excel
                            </button>
                            <button type="button" class="btn btn-danger btn-sm mr-1" onclick="exportPDF()">
                                <i class="fas fa-file-pdf mr-1"></i> PDF
                            </button>
                            <button type="button" class="btn btn-info btn-sm" onclick="printReport()">
                                <i class="fas fa-print mr-1"></i> Print Report
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped mb-0" id="reportTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th>Employee Name</th>
                                        <th class="text-center">Total Pallets</th>
                                        <th class="text-center">Productions</th>
                                        <th class="text-center" width="20%">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="reportTableBody">
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <i class="fas fa-info-circle mr-2"></i>
                                            Select filters and click Search to load data
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Employee Details Modal -->
        <div class="modal fade" id="employeeModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">Employee Production Details</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" id="employeeModalBody">
                        <!-- Content loaded via AJAX -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times mr-1"></i> Close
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
$(document).ready(function() {
    // Initialize DataTable
    $('#reportTable').DataTable({
        "paging": true,
        "searching": false,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "<?php echo base_url('Production/GetEmployeeReportData'); ?>",
            "type": "POST",
            "data": function(d) {
                d.employee_id = $('#filter_employee').val();
                d.start_date = $('#filter_start_date').val();
                d.end_date = $('#filter_end_date').val();
                d.pallet_type_id = $('#filter_pallet_type').val();
                d.location_id = $('#filter_location').val();
            }
        },
        "columns": [
            { 
                "data": null, 
                "render": function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                },
                "orderable": false,
                "className": "text-center"
            },
            { 
                "data": "employee_name",
                "render": function(data, type, row) {
                    return `<strong>${data}</strong><br>
                            <small class="text-muted">ID: ${row.employee_id}</small>`;
                }
            },
            { 
                "data": "total_qty", 
                "className": "text-center",
                "render": function(data) {
                    return `<span class="badge badge-primary" style="font-size: 14px; padding: 6px 10px;">${data}</span>`;
                }
            },
            { 
                "data": "production_count", 
                "className": "text-center",
                "render": function(data) {
                    return `<span class="badge badge-info" style="font-size: 12px; padding: 4px 8px;">${data}</span>`;
                }
            },
            { 
                "data": null, 
                "render": function(data, type, row) {
                    return `
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="btn btn-primary" onclick="viewEmployeeDetails(${row.employee_id})" title="View Employee Details">
                                <i class="fas fa-eye mr-1"></i> View
                            </button>
                            <button class="btn btn-warning" onclick="viewEmployeeDetailsPDF(${row.employee_id})" title="Download PDF">
                                <i class="fas fa-file-pdf mr-1"></i> PDF
                            </button>
                            <button class="btn btn-success" onclick="openEmployeeDetailsPage(${row.employee_id})" title="Open in New Page">
                                <i class="fas fa-external-link-alt mr-1"></i> Page
                            </button>
                        </div>
                    `;
                }, 
                "className": "text-center",
                "orderable": false
            }
        ],
        "order": [[2, 'desc']],
        "pageLength": 10,
        "language": {
            "emptyTable": "No data available",
            "info": "Showing _START_ to _END_ of _TOTAL_ entries",
            "infoEmpty": "Showing 0 to 0 of 0 entries",
            "infoFiltered": "(filtered from _MAX_ total entries)",
            "lengthMenu": "Show _MENU_ entries",
            "loadingRecords": "Loading...",
            "processing": "Processing...",
            "search": "Search:",
            "zeroRecords": "No matching records found"
        }
    });
});

function loadReportData() {
    $('#reportTable').DataTable().ajax.reload();
}

// View employee details in modal
function viewEmployeeDetails(employeeId) {
    if (!employeeId) return;
    
    // Show modal
    $('#employeeModal').modal('show');
    
    // Load data
    $.ajax({
        url: '<?php echo base_url(); ?>Production/GetEmployeeDetails',
        type: 'POST',
        data: {
            employee_id: employeeId,
            start_date: $('#filter_start_date').val(),
            end_date: $('#filter_end_date').val(),
            pallet_type_id: $('#filter_pallet_type').val(),
            location_id: $('#filter_location').val()
        },
        dataType: 'json',
        beforeSend: function() {
            $('#employeeModalBody').html(`
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-3">Loading employee details...</p>
                </div>
            `);
        },
        success: function(response) {
            if (response.success) {
                renderEmployeeModal(response);
            } else {
                $('#employeeModalBody').html(`
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        ${response.message || 'Failed to load details'}
                    </div>
                `);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading details:', error);
            $('#employeeModalBody').html(`
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    Error loading employee details. Please try again.
                </div>
            `);
        }
    });
}

function renderEmployeeModal(response) {
    const employee = response.data;
    const records = response.records || [];
    const palletBreakdown = response.pallet_breakdown || [];
    
    let html = `
        <style>
            .modal-body { max-height: 70vh; overflow-y: auto; }
            .employee-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
            .stat-card { border: none; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 15px; }
            .stat-card .card-body { padding: 15px; }
            .stat-value { font-size: 24px; font-weight: bold; margin-bottom: 5px; }
            .stat-label { font-size: 14px; color: #6c757d; }
        </style>
        
        <div class="employee-details">
            <!-- Header -->
            <div class="employee-header">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="mb-1">${employee.employee_name}</h4>
                        <p class="mb-0">Employee ID: ${employee.employee_id}</p>
                        <p class="mb-0">Period: ${$('#filter_start_date').val()} to ${$('#filter_end_date').val()}</p>
                    </div>
                    <div class="col-md-4 text-right">
                        <h1 class="display-4 mb-0">${employee.total_pallets}</h1>
                        <p class="mb-0">Total Pallets</p>
                    </div>
                </div>
            </div>
            
            <!-- Summary Stats -->
            <div class="row mb-4">
                <div class="col-md-3 col-6">
                    <div class="card stat-card border-primary">
                        <div class="card-body text-center">
                            <div class="stat-value text-primary">${employee.total_productions}</div>
                            <div class="stat-label">Total Productions</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card stat-card border-success">
                        <div class="card-body text-center">
                            <div class="stat-value text-success">${employee.first_production}</div>
                            <div class="stat-label">First Production</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card stat-card border-info">
                        <div class="card-body text-center">
                            <div class="stat-value text-info">${employee.last_production}</div>
                            <div class="stat-label">Last Production</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card stat-card border-warning">
                        <div class="card-body text-center">
                            <div class="stat-value text-warning">${palletBreakdown.length}</div>
                            <div class="stat-label">Pallet Types</div>
                        </div>
                    </div>
                </div>
            </div>
    `;
    
    // Pallet Type Breakdown
    if (palletBreakdown.length > 0) {
        html += `
            <h5 class="mb-3"><i class="fas fa-boxes mr-2"></i> Pallet Type Breakdown</h5>
            <div class="table-responsive mb-4">
                <table class="table table-bordered table-sm">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Pallet Type</th>
                            <th class="text-center">Size</th>
                            <th class="text-center">Productions</th>
                            <th class="text-center">Quantity</th>
                            <th class="text-center">Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
        `;
        
        let totalPallets = employee.total_pallets || 1;
        
        palletBreakdown.forEach((pallet, index) => {
            const percentage = totalPallets > 0 ? 
                ((pallet.total_pallets / totalPallets) * 100).toFixed(1) : 0;
            
            html += `
                <tr>
                    <td class="text-center">${index + 1}</td>
                    <td><strong>${pallet.pallet_name}</strong></td>
                    <td class="text-center">${pallet.length || 'N/A'} × ${pallet.width || 'N/A'}</td>
                    <td class="text-center">${pallet.production_count}</td>
                    <td class="text-center">
                        <span class="badge badge-primary">${pallet.total_pallets}</span>
                    </td>
                    <td class="text-center">
                        <span class="badge badge-success">${percentage}%</span>
                    </td>
                </tr>
            `;
        });
        
        html += `
                    </tbody>
                </table>
            </div>
        `;
    }
    
    // Production Records
    if (records.length > 0) {
        html += `
            <h5 class="mb-3"><i class="fas fa-list mr-2"></i> Production Records (${records.length} records)</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-sm">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Production ID</th>
                            <th>Date</th>
                            <th>Pallet Type</th>
                            <th>Location</th>
                            <th class="text-center">Quantity</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
        `;
        
        let grandTotal = 0;
        records.forEach((record, index) => {
            const qty = parseInt(record.pallet_qty) || 0;
            grandTotal += qty;
            
            const statusBadge = record.status == 1 ? 
                '<span class="badge badge-success">Active</span>' : 
                '<span class="badge badge-info">Completed</span>';
            
            html += `
                <tr>
                    <td class="text-center">${index + 1}</td>
                    <td><code>${record.production_id}</code></td>
                    <td>${record.production_date_formatted || record.production_date}</td>
                    <td>${record.pallet_name}</td>
                    <td>${record.location_name || 'N/A'}</td>
                    <td class="text-center">
                        <span class="badge badge-primary">${qty}</span>
                    </td>
                    <td class="text-center">${statusBadge}</td>
                </tr>
            `;
        });
        
        html += `
                    </tbody>
                    <tfoot class="bg-light">
                        <tr>
                            <td colspan="5" class="text-right"><strong>Total:</strong></td>
                            <td class="text-center">
                                <span class="badge badge-success" style="font-size: 14px;">${grandTotal}</span>
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        `;
    } else {
        html += `
            <div class="alert alert-info">
                <i class="fas fa-info-circle mr-2"></i>
                No production records found for the selected period.
            </div>
        `;
    }
    
    html += '</div>';
    
    $('#employeeModalBody').html(html);
    $('#employeeModal .modal-title').html(`${employee.employee_name} - Production Details`);
}

// Open employee details in new page
function openEmployeeDetailsPage(employeeId) {
    const params = new URLSearchParams({
        employee_id: employeeId,
        start_date: $('#filter_start_date').val(),
        end_date: $('#filter_end_date').val(),
        pallet_type_id: $('#filter_pallet_type').val(),
        location_id: $('#filter_location').val()
    });
    
    window.open('<?php echo base_url(); ?>Production/ViewEmployeeDetails?' + params.toString(), '_blank');
}

// Print modal content
function printModalContent() {
    const modalContent = $('#employeeModalBody').html();
    const employeeName = $('#employeeModal .modal-title').text().replace(' - Production Details', '');
    
    const printWindow = window.open('', '_blank');
    
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>${employeeName} - Production Details</title>
            <style>
                body { 
                    font-family: Arial, sans-serif; 
                    margin: 20px; 
                    color: #000;
                }
                .header { 
                    text-align: center; 
                    margin-bottom: 30px; 
                    border-bottom: 2px solid #000; 
                    padding-bottom: 20px; 
                }
                .header h2 { 
                    margin-bottom: 5px; 
                    color: #333;
                }
                .header p { 
                    margin: 0; 
                    color: #666; 
                }
                table { 
                    width: 100%; 
                    border-collapse: collapse; 
                    margin: 10px 0; 
                }
                th { 
                    background-color: #f2f2f2; 
                    border: 1px solid #ddd; 
                    padding: 8px; 
                    text-align: left; 
                    font-weight: bold; 
                }
                td { 
                    border: 1px solid #ddd; 
                    padding: 8px; 
                }
                .text-center { 
                    text-align: center; 
                }
                .badge { 
                    background-color: #007bff; 
                    color: white; 
                    padding: 4px 8px; 
                    border-radius: 4px; 
                    display: inline-block; 
                    font-weight: bold;
                }
                .badge-success { 
                    background-color: #28a745; 
                }
                .badge-info { 
                    background-color: #17a2b8; 
                }
                .badge-primary { 
                    background-color: #007bff; 
                }
                .total-row {
                    background-color: #f8f9fa;
                    font-weight: bold;
                }
                @media print {
                    @page { margin: 0.5in; }
                    body { margin: 0; }
                    .no-print { display: none; }
                }
                .employee-header { 
                    background: #667eea; 
                    color: white; 
                    padding: 20px; 
                    border-radius: 10px; 
                    margin-bottom: 20px; 
                }
                .stat-card { 
                    border: 1px solid #ddd; 
                    border-radius: 10px; 
                    padding: 15px; 
                    margin-bottom: 15px; 
                    text-align: center;
                }
            </style>
        </head>
        <body>
            <div class="header">
                <h2>${employeeName} - Production Details</h2>
                <p>Generated on: ${new Date().toLocaleDateString()} ${new Date().toLocaleTimeString()}</p>
                <p>Period: ${$('#filter_start_date').val()} to ${$('#filter_end_date').val()}</p>
            </div>
            ${modalContent}
            <div class="footer no-print" style="text-align: center; margin-top: 30px; color: #666; font-size: 12px;">
                <p>© ${new Date().getFullYear()} MS-TS Production System</p>
                <p>Page 1 of 1</p>
            </div>
        </body>
        </html>
    `);
    
    printWindow.document.close();
    
    // Wait for content to load then print
    setTimeout(() => {
        printWindow.print();
        printWindow.close();
    }, 500);
}

// Export modal content as PDF
function exportModalPDF() {
    const employeeId = $('#employeeModal').data('current-employee-id');
    if (!employeeId) return;
    
    const params = new URLSearchParams({
        employee_id: employeeId,
        start_date: $('#filter_start_date').val(),
        end_date: $('#filter_end_date').val(),
        pallet_type_id: $('#filter_pallet_type').val(),
        location_id: $('#filter_location').val()
    });
    
    window.open('<?php echo base_url(); ?>Production/EmployeeDetailsPDF?' + params.toString(), '_blank');
}

// Export Functions
function exportExcel() {
    const params = new URLSearchParams({
        employee_id: $('#filter_employee').val(),
        start_date: $('#filter_start_date').val(),
        end_date: $('#filter_end_date').val(),
        pallet_type_id: $('#filter_pallet_type').val(),
        location_id: $('#filter_location').val()
    });
    
    window.open('<?php echo base_url(); ?>Production/ExportExcel?' + params.toString(), '_blank');
}

function exportPDF() {
    const params = new URLSearchParams({
        employee_id: $('#filter_employee').val(),
        start_date: $('#filter_start_date').val(),
        end_date: $('#filter_end_date').val(),
        pallet_type_id: $('#filter_pallet_type').val(),
        location_id: $('#filter_location').val()
    });
    
    window.open('<?php echo base_url(); ?>Production/ExportPDF?' + params.toString(), '_blank');
}

function viewEmployeeDetailsPDF(employeeId) {
    const params = new URLSearchParams({
        employee_id: employeeId,
        start_date: $('#filter_start_date').val(),
        end_date: $('#filter_end_date').val(),
        pallet_type_id: $('#filter_pallet_type').val(),
        location_id: $('#filter_location').val()
    });
    
    window.open('<?php echo base_url(); ?>Production/EmployeeDetailsPDF?' + params.toString(), '_blank');
}

function printReport() {
    window.print();
}
</script>

<style>
.card {
    border-radius: 0.5rem;
    border: 1px solid #e3e6f0;
}

.card-header {
    border-radius: 0.5rem 0.5rem 0 0 !important;
    background-color: #f8f9fc;
    border-bottom: 1px solid #e3e6f0;
}

.table th {
    background-color: #f8f9fc;
    border-top: 1px solid #e3e6f0;
    font-weight: 600;
    color: #5a5c69;
}

.table td {
    vertical-align: middle;
    border-color: #e3e6f0;
}

.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

.btn-group .btn {
    border-radius: 0.25rem;
    margin: 0 2px;
}

.btn-primary {
    background-color: #4e73df;
    border-color: #4e73df;
}

.btn-primary:hover {
    background-color: #2e59d9;
    border-color: #2e59d9;
}

@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.85rem;
    }
    
    .btn-sm {
        padding: 0.2rem 0.4rem;
        font-size: 0.8rem;
    }
    
    .btn-group {
        display: flex;
        flex-direction: column;
    }
    
    .btn-group .btn {
        margin: 2px 0;
        width: 100%;
    }
    
    .btn-group .btn i {
        margin-right: 5px;
    }
}

@media (max-width: 576px) {
    .btn-group .btn span {
        display: none;
    }
    
    .btn-group .btn i {
        margin-right: 0;
    }
}

/* Modal styles */
.modal-lg {
    max-width: 900px;
}

.modal-body {
    max-height: 70vh;
    overflow-y: auto;
}

/* Print styles */
@media print {
    .no-print {
        display: none !important;
    }
    
    .card {
        border: 1px solid #000 !important;
        box-shadow: none !important;
    }
    
    .table {
        border: 1px solid #000;
    }
    
    .table th, .table td {
        border: 1px solid #000;
    }
    
    .badge {
        border: 1px solid #000 !important;
        background-color: #fff !important;
        color: #000 !important;
    }
}
</style>

<?php include "include/footer.php"; ?>
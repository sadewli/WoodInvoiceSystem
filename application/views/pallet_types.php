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
                            <div class="page-header-icon"><i data-feather="package"></i></div>
                            <span>Pallet Types Management</span>
                        </h1>
                        <div class="page-header-actions">
                            <span class="small text-muted">
                                <i class="fas fa-info-circle"></i> 
                                Manage all pallet types in the system
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-header bg-white py-2">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h6 class="mb-0 font-weight-bold text-primary">
                                    <i class="fas fa-box mr-2"></i>Pallet Types List
                                </h6>
                            </div>
                            <div class="col-md-6 text-right">
                                <div class="btn-group btn-group-sm">
                                    <a href="<?php echo base_url(); ?>Pallet/Createpallettype" class="btn btn-success btn-sm">
                                        <i class="fas fa-plus"></i> New Pallet Type
                                    </a>
                                   
                                    <button onclick="location.reload()" class="btn btn-warning btn-sm">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-2">
                        <!-- Status Messages -->
                        <div id="alertContainer"></div>
                        
                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-sm table-hover w-100" id="palletTypesTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="5%">ID</th>
                                        <th width="15%">Pallet Type Name</th>
                                        <th width="8%" class="text-center">Length (in)</th>
                                        <th width="8%" class="text-center">Width (in)</th>
                                        <th width="15%">Description</th>
                                        <th width="10%" class="text-center">Pallet Count</th>
                                        <th width="10%" class="text-center">Status</th>
                                        <th width="12%" class="text-center">Created Date</th>
                                        <th width="17%" class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Data will be loaded via DataTables AJAX -->
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="9" class="text-center">
                                            <small class="text-muted">
                                                Showing all pallet types in the system
                                            </small>
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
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

<!-- DataTables CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap4.min.css">

<!-- DataTables JS -->
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap4.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

<script>
let dataTable;

$(document).ready(function() {
    initializeDataTable();
});

function initializeDataTable() {
    dataTable = $('#palletTypesTable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "<?php echo base_url(); ?>Pallet/Getpallettypelist",
            "type": "POST",
            "dataType": "json",
            "dataSrc": function (json) {
                return json.data;
            }
        },
        "columns": [
            { 
                "data": "idtbl_pallet_types",
                "render": function(data, type, row) {
                    return '<span class="badge badge-secondary">#' + data.toString().padStart(4, '0') + '</span>';
                },
                "className": "text-center",
                "width": "5%"
            },
            { 
                "data": "pallet_name",
                "render": function(data, type, row) {
                    return `<span class="font-weight-bold text-primary">${data}</span>`;
                },
                "width": "15%"
            },
            { 
                "data": "length",
                "render": function(data, type, row) {
                    return `<span class="text-center">${parseFloat(data).toFixed(2)}"</span>`;
                },
                "className": "text-center",
                "width": "8%"
            },
            { 
                "data": "width",
                "render": function(data, type, row) {
                    return `<span class="text-center">${parseFloat(data).toFixed(2)}"</span>`;
                },
                "className": "text-center",
                "width": "8%"
            },
            { 
                "data": "description",
                "render": function(data, type, row) {
                    if (!data || data === '-' || data.trim() === '') {
                        return '<em class="text-muted small">No description</em>';
                    }
                    return data.length > 30 ? data.substring(0, 30) + '...' : data;
                },
                "width": "15%"
            },
            { 
                "data": "pallet_count",
                "render": function(data, type, row) {
                    const count = parseInt(data) || 0;
                    if (count > 0) {
                        return `<span class="badge badge-info">${count} pallet(s)</span>`;
                    } else {
                        return '<span class="text-muted">0</span>';
                    }
                },
                "className": "text-center",
                "width": "10%"
            },
            { 
                "data": "status",
                "render": function(data, type, row) {
                    switch(parseInt(data)) {
                        case 1:
                            return '<span class="badge badge-success">Active</span>';
                        case 2:
                            return '<span class="badge badge-warning">Inactive</span>';
                        case 3:
                            return '<span class="badge badge-danger">Deleted</span>';
                        case 4:
                            return '<span class="badge badge-secondary" title="Locked - Cannot be modified"><i class="fas fa-lock mr-1"></i> Locked</span>';
                        default:
                            return '<span class="badge badge-secondary">Unknown</span>';
                    }
                },
                "className": "text-center",
                "width": "10%"
            },
            { 
                "data": "insertdatetime",
                "render": function(data, type, row) {
                    if (!data) return '-';
                    const date = new Date(data);
                    return date.toLocaleDateString('en-GB');
                },
                "className": "text-center",
                "width": "12%"
            },
            {
                "data": null,
                "render": function(data, type, row) {
                    const isLocked = parseInt(row.status) === 4;
                    const palletCount = parseInt(row.pallet_count) || 0;
                    
                    let editBtn = '';
                    let statusBtn = '';
                    let deleteBtn = '';
                    
                    if (isLocked) {
                        // Locked - disable edit and delete
                        editBtn = `
                            <button type="button" class="btn btn-primary btn-sm" 
                                title="Locked - Cannot edit (Used in ${palletCount} pallet(s))" data-toggle="tooltip" disabled>
                                <i class="fas fa-edit"></i>
                            </button>
                        `;
                        
                        deleteBtn = `
                            <button type="button" class="btn btn-danger btn-sm" 
                                title="Locked - Cannot delete (Used in ${palletCount} pallet(s))" data-toggle="tooltip" disabled>
                                <i class="fas fa-trash"></i>
                            </button>
                        `;
                        
                        statusBtn = `
                            <button type="button" class="btn btn-secondary btn-sm" 
                                title="Locked - Cannot change status" data-toggle="tooltip" disabled>
                                <i class="fas fa-lock"></i>
                            </button>
                        `;
                    } else {
                        // Not locked - normal buttons
                        editBtn = `
                            <a href="<?php echo base_url(); ?>Pallet/Editpallettype/${row.idtbl_pallet_types}" 
                                class="btn btn-primary btn-sm" title="Edit" data-toggle="tooltip">
                                <i class="fas fa-edit"></i>
                            </a>
                        `;
                        
                        if (palletCount > 0) {
                            deleteBtn = `
                                <button type="button" class="btn btn-danger btn-sm" 
                                    onclick="deletePalletType(${row.idtbl_pallet_types}, '${row.pallet_name}', ${palletCount})" 
                                    title="Delete (Used in ${palletCount} pallet(s))" data-toggle="tooltip">
                                    <i class="fas fa-trash"></i>
                                </button>
                            `;
                        } else {
                            deleteBtn = `
                                <button type="button" class="btn btn-danger btn-sm" 
                                    onclick="deletePalletType(${row.idtbl_pallet_types}, '${row.pallet_name}', 0)" 
                                    title="Delete" data-toggle="tooltip">
                                    <i class="fas fa-trash"></i>
                                </button>
                            `;
                        }
                        
                        if (row.status == 1) {
                            statusBtn = `
                                <button type="button" class="btn btn-warning btn-sm" 
                                    onclick="updateStatus(${row.idtbl_pallet_types}, 2, '${row.pallet_name}')" 
                                    title="Deactivate" data-toggle="tooltip">
                                    <i class="fas fa-toggle-off"></i>
                                </button>
                            `;
                        } else if (row.status == 2) {
                            statusBtn = `
                                <button type="button" class="btn btn-success btn-sm" 
                                    onclick="updateStatus(${row.idtbl_pallet_types}, 1, '${row.pallet_name}')" 
                                    title="Activate" data-toggle="tooltip">
                                    <i class="fas fa-toggle-on"></i>
                                </button>
                            `;
                        }
                    }
                    
                    return `
                        <div class="btn-group btn-group-sm" role="group">
                            <a href="<?php echo base_url(); ?>Pallet/Viewpallettype/${row.idtbl_pallet_types}" 
                                class="btn btn-info btn-sm" title="View Details" data-toggle="tooltip">
                                <i class="fas fa-eye"></i>
                            </a>
                            ${editBtn}
                            <button type="button" class="btn btn-success btn-sm" 
                                onclick="buildFromType(${row.idtbl_pallet_types}, '${row.pallet_name}')" 
                                title="Build Pallet" data-toggle="tooltip">
                                <i class="fas fa-hammer"></i>
                            </button>
                            ${statusBtn}
                            ${deleteBtn}
                        </div>
                    `;
                },
                "className": "text-center",
                "orderable": false,
                "searchable": false,
                "width": "17%"
            }
        ],
        "order": [[0, "asc"]],
        "language": {
            "emptyTable": `
                <div class="text-center py-5">
                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No pallet types found</h5>
                    <p class="text-muted">Create your first pallet type to get started</p>
                    <a href="<?php echo base_url(); ?>Pallet/Createpallettype" class="btn btn-success btn-sm mt-2">
                        <i class="fas fa-plus mr-1"></i> Create Pallet Type
                    </a>
                </div>
            `,
            "processing": '<div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>',
            "search": "Search pallet types:",
            "lengthMenu": "Show _MENU_ entries",
            "info": "Showing _START_ to _END_ of _TOTAL_ pallet types",
            "infoEmpty": "Showing 0 to 0 of 0 entries",
            "infoFiltered": "(filtered from _MAX_ total pallet types)",
            "paginate": {
                "first": '<i class="fas fa-angle-double-left"></i>',
                "last": '<i class="fas fa-angle-double-right"></i>',
                "next": '<i class="fas fa-angle-right"></i>',
                "previous": '<i class="fas fa-angle-left"></i>'
            }
        },
        "responsive": true,
        "dom": '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
        "drawCallback": function(settings) {
            // Initialize tooltips
            $('[data-toggle="tooltip"]').tooltip();
            
            // Add row striping
            $('tbody tr:even').addClass('even');
            $('tbody tr:odd').addClass('odd');
        },
        "initComplete": function(settings, json) {
            // Add custom search filters if needed
        }
    });
}

function buildFromType(palletTypeId, palletName) {
    Swal.fire({
        title: 'Build Pallet?',
        html: `
            <div class="text-left">
                <p><strong>Pallet Type:</strong> ${palletName}</p>
                <p>This will redirect you to the pallet building page with this pallet type pre-selected.</p>
                <div class="alert alert-info p-2 mt-2">
                    <small>
                        <i class="fas fa-info-circle"></i>
                        Pallet dimensions will be automatically filled.
                    </small>
                </div>
            </div>
        `,
        icon: 'info',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Build Pallet',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '<?php echo base_url(); ?>Pallet/Buildpallet?pallet_type_id=' + palletTypeId;
        }
    });
}

function updateStatus(palletTypeId, newStatus, palletName) {
    const action = newStatus == 1 ? 'activate' : 'deactivate';
    
    Swal.fire({
        title: `${action == 'activate' ? 'Activate' : 'Deactivate'} Pallet Type?`,
        html: `
            <div class="text-left">
                <p><strong>Pallet Type:</strong> ${palletName}</p>
                <p><strong>Action:</strong> ${action == 'activate' ? 'Activate this pallet type' : 'Deactivate this pallet type'}</p>
                ${action == 'deactivate' ? 
                    '<div class="alert alert-warning p-2"><small><i class="fas fa-exclamation-triangle"></i> Deactivated pallet types will not be available for new pallets.</small></div>' : 
                    '<div class="alert alert-success p-2"><small><i class="fas fa-check-circle"></i> Activated pallet types will be available for new pallets.</small></div>'
                }
            </div>
        `,
        icon: action == 'activate' ? 'success' : 'warning',
        showCancelButton: true,
        confirmButtonColor: action == 'activate' ? '#28a745' : '#ffc107',
        cancelButtonColor: '#6c757d',
        confirmButtonText: `Yes, ${action} it`,
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?php echo base_url(); ?>Pallet/Updatepalletstatus/' + palletTypeId + '/' + newStatus,
                type: 'GET',
                dataType: 'json',
                beforeSend: function() {
                    showLoading('Updating status...');
                },
                success: function(response) {
                    if (response.success) {
                        if (response.action === 'locked') {
                            showSuccess('Pallet type is in use. It has been locked instead.');
                        } else {
                            showSuccess(response.message);
                        }
                        setTimeout(() => {
                            dataTable.ajax.reload(null, false);
                        }, 1000);
                    } else {
                        showError(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    showError('Error updating status! Please try again.');
                }
            });
        }
    });
}

function deletePalletType(palletTypeId, palletName, palletCount = 0) {
    const warningMessage = palletCount > 0 
        ? `This pallet type is used in <strong>${palletCount}</strong> pallet(s). Deleting will lock it instead.` 
        : 'This action cannot be undone!';
    
    Swal.fire({
        title: palletCount > 0 ? 'Lock Pallet Type?' : 'Delete Pallet Type?',
        html: `
            <div class="text-left">
                <p><strong>Pallet Type:</strong> ${palletName}</p>
                ${palletCount > 0 ? 
                    `<p><span class="text-warning"><i class="fas fa-exclamation-triangle"></i> Used in ${palletCount} pallet(s)</span></p>` : 
                    ''
                }
                <p class="${palletCount > 0 ? 'text-info' : 'text-danger'}"><strong>${warningMessage}</strong></p>
                <div class="alert ${palletCount > 0 ? 'alert-warning' : 'alert-danger'} p-2">
                    <small>
                        <i class="fas fa-exclamation-triangle"></i>
                        ${palletCount > 0 ? 
                            'This pallet type will be <strong>LOCKED</strong> instead of deleted because it is in use.' : 
                            'This will permanently delete the pallet type from the system.'
                        }
                    </small>
                </div>
                ${palletCount > 0 ? 
                    `<div class="alert alert-info p-2">
                        <small>
                            <i class="fas fa-info-circle"></i>
                            Locked pallet types cannot be edited or deleted until all associated pallets are removed.
                        </small>
                    </div>` : 
                    `<div class="alert alert-info p-2">
                        <small>
                            <i class="fas fa-info-circle"></i>
                            Note: Pallet type can only be deleted if it's not being used in any pallets.
                        </small>
                    </div>`
                }
            </div>
        `,
        icon: palletCount > 0 ? 'warning' : 'warning',
        showCancelButton: true,
        confirmButtonColor: palletCount > 0 ? '#ffc107' : '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: palletCount > 0 ? 'Yes, lock it' : 'Yes, delete permanently',
        cancelButtonText: 'Cancel',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?php echo base_url(); ?>Pallet/Deletepallettype/' + palletTypeId,
                type: 'GET',
                dataType: 'json',
                beforeSend: function() {
                    showLoading(palletCount > 0 ? 'Locking pallet type...' : 'Deleting pallet type...');
                },
                success: function(response) {
                    if (response.success) {
                        if (response.action === 'locked') {
                            showSuccess('Pallet type has been locked successfully!');
                        } else {
                            showSuccess(response.message);
                        }
                        setTimeout(() => {
                            dataTable.ajax.reload(null, false);
                        }, 1000);
                    } else {
                        showError(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    showError('Error processing request! Please try again.');
                }
            });
        }
    });
}

// Alert helper functions
function showAlert(message, type, timer = 3000) {
    const alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    `;
    
    $('#alertContainer').html(alertHtml);
    
    setTimeout(() => {
        $('.alert').alert('close');
    }, timer);
}

function showSuccess(message) {
    showAlert(message, 'success');
}

function showError(message) {
    showAlert(message, 'danger');
}

function showLoading(message = 'Processing...') {
    Swal.fire({
        title: message,
        allowOutsideClick: false,
        showConfirmButton: false,
        willOpen: () => {
            Swal.showLoading();
        }
    });
}

// Keyboard shortcuts
$(document).keydown(function(e) {
    // F5 to refresh
    if (e.keyCode === 116) {
        e.preventDefault();
        dataTable.ajax.reload(null, false);
        return false;
    }
    // Ctrl+F to focus search
    else if (e.ctrlKey && e.keyCode === 70) {
        e.preventDefault();
        $('.dataTables_filter input').focus().select();
        return false;
    }
    // Ctrl+N to create new
    else if (e.ctrlKey && e.keyCode === 78) {
        e.preventDefault();
        window.location.href = '<?php echo base_url(); ?>Pallet/Createpallettype';
        return false;
    }
});

// Auto-refresh every 2 minutes
setInterval(function() {
    dataTable.ajax.reload(null, false);
}, 120000);
</script>

<style>
/* ========== BUTTON ALIGNMENT & SPACING STYLES ========== */
/* All action buttons aligned to the right */
.text-right {
    text-align: right !important;
}

/* Card header buttons alignment */
.card-header .row .col-md-6.text-right {
    display: flex;
    justify-content: flex-end !important;
    align-items: center;
}

/* Button group spacing */
.btn-group.btn-group-sm {
    gap: 4px !important;
    margin-left: 4px !important;
}

.btn-group.btn-group-sm > .btn {
    margin: 0 !important;
}

/* Table action buttons alignment */
#palletTypesTable tbody td:last-child .btn-group {
    display: flex !important;
    justify-content: flex-end !important;
    gap: 4px !important;
    margin-left: auto !important;
}

#palletTypesTable tbody td:last-child {
    text-align: right !important;
}

/* Pagination alignment */
.dataTables_paginate {
    text-align: right !important;
}

.dataTables_paginate .pagination {
    justify-content: flex-end !important;
}

/* Search filter alignment */
.dataTables_filter {
    text-align: right !important;
}

/* Alert container alignment */
#alertContainer {
    right: 20px !important;
    left: auto !important;
    text-align: right !important;
}

/* ========== BUTTON COLOR SCHEMES ========== */
/* Blue - Create New/Add/Save */
.btn-success,
.btn-primary {
    background-color: #007bff !important;
    border-color: #007bff !important;
    color: white !important;
}

.btn-success:hover,
.btn-success:focus,
.btn-primary:hover,
.btn-primary:focus {
    background-color: #0056b3 !important;
    border-color: #0056b3 !important;
    color: white !important;
}

/* Green - Refresh Data/Make Payment */
/* Note: No green buttons in this page as per color scheme */

/* Yellow - Edit/Update */
.btn-warning {
    background-color: #ffc107 !important;
    border-color: #ffc107 !important;
    color: #212529 !important;
}

.btn-warning:hover,
.btn-warning:focus {
    background-color: #e0a800 !important;
    border-color: #d39e00 !important;
    color: #212529 !important;
}

/* Orange-Blue - View Details */
.btn-info {
    background-color: #17a2b8 !important;
    border-color: #17a2b8 !important;
    color: white !important;
}

.btn-info:hover,
.btn-info:focus {
    background-color: #138496 !important;
    border-color: #117a8b !important;
    color: white !important;
}

/* White-Blue - Apply Filters */
/* Note: No filter buttons in this page */

/* Red - Delete/Cancel/Download PDF */
.btn-danger {
    background-color: #dc3545 !important;
    border-color: #dc3545 !important;
    color: white !important;
}

.btn-danger:hover,
.btn-danger:focus {
    background-color: #c82333 !important;
    border-color: #bd2130 !important;
    color: white !important;
}

/* Grey - Reset Settings */
.btn-secondary {
    background-color: #6c757d !important;
    border-color: #6c757d !important;
    color: white !important;
}

.btn-secondary:hover,
.btn-secondary:focus {
    background-color: #5a6268 !important;
    border-color: #545b62 !important;
    color: white !important;
}

/* ========== SPECIFIC BUTTON STYLES ========== */
/* "New Pallet Type" button - Blue (Create New) */
a[href*="Createpallettype"] {
    background-color: #007bff !important;
    border-color: #007bff !important;
    color: white !important;
}

a[href*="Createpallettype"]:hover {
    background-color: #0056b3 !important;
    border-color: #0056b3 !important;
}

/* Refresh button - Green (Refresh Data) */
button[onclick="location.reload()"] {
    background-color: #28a745 !important;
    border-color: #28a745 !important;
    color: white !important;
}

button[onclick="location.reload()"]:hover {
    background-color: #218838 !important;
    border-color: #1e7e34 !important;
}

/* Edit button - Yellow */
a[href*="Editpallettype"] {
    background-color: #ffc107 !important;
    border-color: #ffc107 !important;
    color: #212529 !important;
}

a[href*="Editpallettype"]:hover {
    background-color: #e0a800 !important;
    border-color: #d39e00 !important;
}

/* View Details button - Orange-Blue */
a[href*="Viewpallettype"] {
    background-color: #17a2b8 !important;
    border-color: #17a2b8 !important;
    color: white !important;
}

a[href*="Viewpallettype"]:hover {
    background-color: #138496 !important;
    border-color: #117a8b !important;
}

/* Build Pallet button - Blue (Create New category) */
button[onclick^="buildFromType"] {
    background-color: #007bff !important;
    border-color: #007bff !important;
    color: white !important;
}

button[onclick^="buildFromType"]:hover {
    background-color: #0056b3 !important;
    border-color: #0056b3 !important;
}

/* Status toggle buttons */
/* Activate button - Yellow (Edit/Update category) */
button[onclick^="updateStatus"] {
    background-color: #ffc107 !important;
    border-color: #ffc107 !important;
    color: #212529 !important;
}

button[onclick^="updateStatus"]:hover {
    background-color: #e0a800 !important;
    border-color: #d39e00 !important;
}

/* Deactivate button - Grey (Reset Settings) - since it's a toggle */
button[onclick^="updateStatus"]:contains("Deactivate") {
    background-color: #6c757d !important;
    border-color: #6c757d !important;
    color: white !important;
}

button[onclick^="updateStatus"]:contains("Deactivate"):hover {
    background-color: #5a6268 !important;
    border-color: #545b62 !important;
}

/* Delete button - Red */
button[onclick^="deletePalletType"] {
    background-color: #dc3545 !important;
    border-color: #dc3545 !important;
    color: white !important;
}

button[onclick^="deletePalletType"]:hover {
    background-color: #c82333 !important;
    border-color: #bd2130 !important;
}

/* Locked/Disabled buttons - Grey */
.btn[disabled] {
    background-color: #6c757d !important;
    border-color: #6c757d !important;
    color: white !important;
    opacity: 0.65 !important;
}

/* ========== RESPONSIVE ALIGNMENT ========== */
@media (max-width: 768px) {
    .card-header .row .col-md-6.text-right {
        justify-content: center !important;
        margin-top: 8px;
    }
    
    #palletTypesTable tbody td:last-child .btn-group {
        justify-content: center !important;
        flex-wrap: wrap;
    }
    
    .btn-group.btn-group-sm {
        justify-content: center !important;
        width: 100%;
    }
    
    .dataTables_filter,
    .dataTables_paginate {
        text-align: center !important;
    }
    
    .dataTables_paginate .pagination {
        justify-content: center !important;
    }
}

/* ========== EXISTING STYLES (RETAINED) ========== */
/* All existing styles below remain exactly as they were */
#palletTypesTable_wrapper {
    padding: 0;
}

#palletTypesTable {
    font-size: 0.85rem;
    margin-bottom: 0;
}

#palletTypesTable thead th {
    border-bottom: 2px solid #dee2e6;
    font-weight: 600;
    font-size: 0.8rem;
    vertical-align: middle;
}

#palletTypesTable tbody td {
    vertical-align: middle;
    padding: 0.5rem 0.75rem;
}

#palletTypesTable tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.05);
}

#palletTypesTable tfoot th {
    background-color: #f8f9fa;
    font-weight: 600;
}

.btn-group-sm > .btn {
    padding: 0.25rem 0.5rem;
    border-radius: 0.2rem;
    margin: 0 1px;
}

/* Locked button styles */
.btn[disabled] {
    opacity: 0.6;
    cursor: not-allowed;
}

/* Status badge styles */
.badge-success { background-color: #28a745; }
.badge-warning { background-color: #ffc107; }
.badge-danger { background-color: #dc3545; }
.badge-info { background-color: #17a2b8; }
.badge-secondary { background-color: #6c757d; }

.badge-locked {
    background-color: #6c757d;
    color: white;
}

@media (max-width: 768px) {
    #palletTypesTable {
        font-size: 0.75rem;
    }
    
    .btn-group-sm > .btn {
        padding: 0.2rem 0.4rem;
        font-size: 0.7rem;
        margin: 0;
    }
    
    .card-header .btn-group {
        margin-top: 0.5rem;
        width: 100%;
        justify-content: center;
    }
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.table-responsive {
    animation: fadeIn 0.3s ease-in;
}

.badge {
    font-size: 0.75rem;
    padding: 0.35em 0.65em;
}

.text-success { color: #28a745 !important; }
.text-primary { color: #007bff !important; }
.text-warning { color: #ffc107 !important; }
.text-danger { color: #dc3545 !important; }
.text-muted { color: #6c757d !important; }

.bg-success { background-color: #28a745 !important; }
.bg-primary { background-color: #007bff !important; }
.bg-warning { background-color: #ffc107 !important; }
.bg-danger { background-color: #dc3545 !important; }

.table-striped tbody tr:nth-of-type(odd) {
    background-color: rgba(0, 0, 0, 0.02);
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.1);
}

@media print {
    .btn, .dataTables_filter, .dataTables_length, .dataTables_paginate,
    .page-header-actions, .card-header .btn-group {
        display: none !important;
    }
    
    .card {
        border: 1px solid #dee2e6 !important;
        box-shadow: none !important;
    }
    
    .card-header {
        background-color: #f8f9fa !important;
        color: #000 !important;
    }
    
    #palletTypesTable {
        font-size: 10px !important;
    }
}

/* Custom scrollbar */
.table-responsive::-webkit-scrollbar {
    height: 8px;
}

.table-responsive::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.table-responsive::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 4px;
}

.table-responsive::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Locked row styling */
tr.locked-row {
    background-color: rgba(108, 117, 125, 0.05) !important;
}

tr.locked-row:hover {
    background-color: rgba(108, 117, 125, 0.1) !important;
}

/* Tooltip customization */
.tooltip {
    font-size: 0.8rem;
}

/* Alert styling */
#alertContainer {
    position: fixed;
    top: 80px;
    z-index: 9999;
    max-width: 400px;
}

#alertContainer .alert {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    animation: slideInRight 0.3s ease-out;
}

@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

/* Mobile responsive fixes */
@media (max-width: 576px) {
    #alertContainer {
        top: 60px;
        right: 10px;
        left: 10px;
        max-width: none;
    }
    
    .btn-group-sm > .btn {
        padding: 0.15rem 0.3rem;
        font-size: 0.65rem;
    }
    
    #palletTypesTable th,
    #palletTypesTable td {
        padding: 0.3rem 0.5rem;
    }
}

/* Hover effects for buttons */
.btn-sm:hover {
    transform: translateY(-1px);
    transition: all 0.2s ease;
}

/* Print optimization */
@media print {
    .badge {
        border: 1px solid #000;
        color: #000 !important;
        background-color: transparent !important;
    }
    
    .badge-success { border-color: #28a745; }
    .badge-warning { border-color: #ffc107; }
    .badge-danger { border-color: #dc3545; }
    .badge-info { border-color: #17a2b8; }
    .badge-secondary { border-color: #6c757d; }
}

/* Loading overlay */
.dataTables_processing {
    background: rgba(255, 255, 255, 0.9) !important;
    border-radius: 4px;
    padding: 20px !important;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

/* Row selection */
.table-hover tbody tr {
    cursor: pointer;
}

.table-hover tbody tr:hover {
    transform: scale(1.002);
    transition: transform 0.1s ease;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

/* Status column specific */
td:nth-child(7) .badge {
    min-width: 70px;
    display: inline-block;
    text-align: center;
}

/* Actions column specific */
td:last-child .btn-group {
    flex-wrap: nowrap;
}

@media (max-width: 768px) {
    td:last-child .btn-group {
        flex-wrap: wrap;
        justify-content: center;
    }
    
    td:last-child .btn-group .btn {
        margin-bottom: 2px;
    }
}

/* SweetAlert2 customizations */
.swal2-popup {
    font-size: 0.9rem !important;
}

.swal2-title {
    font-size: 1.2rem !important;
}

.swal2-html-container {
    font-size: 0.9rem !important;
}

/* DataTables search box */
.dataTables_filter input {
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    padding: 0.375rem 0.75rem;
    font-size: 0.875rem;
}

.dataTables_filter input:focus {
    border-color: #80bdff;
    outline: 0;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

/* Pagination styling */
.dataTables_paginate .paginate_button {
    border-radius: 0.25rem !important;
    margin: 0 2px !important;
}

.dataTables_paginate .paginate_button.current {
    background: #007bff !important;
    color: white !important;
    border: 1px solid #007bff !important;
}

.dataTables_paginate .paginate_button:hover {
    background: #e9ecef !important;
    border: 1px solid #dee2e6 !important;
}
</style>
<?php include "include/footer.php"; ?>
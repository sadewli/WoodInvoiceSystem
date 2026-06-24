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
                            <span>Built Pallets</span>
                        </h1>
                        <div class="page-header-actions">
                            <span class="small text-muted" id="dataStatus">
                                <i class="fas fa-info-circle"></i> 
                                <span id="recordCount">Loading...</span>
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
                                    <i class="fas fa-list mr-2"></i>All Built Pallets
                                </h6>
                            </div>
                            <div class="col-md-6 text-right">
                                <div class="btn-group btn-group-sm">
                                    <a href="<?php echo base_url(); ?>Pallet/Buildpallet" class="btn btn-success btn-sm">
                                        <i class="fas fa-plus-circle"></i> New Pallet
                                    </a>
                                    <a href="<?php echo base_url(); ?>Pallet/Pallettypes" class="btn btn-info btn-sm">
                                        <i class="fas fa-cog"></i> Types
                                    </a>
                                    <button onclick="refreshTable()" class="btn btn-outline-secondary btn-sm">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-2">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-sm table-hover w-100" id="dataTable">
                                <thead class="thead-dark">
                                    <tr>
                                        <th width="5%">#</th>
                                        <th width="15%">Pallet ID</th>
                                        <th width="15%">Pallet Type</th>
                                        <th width="10%">Dimensions</th>
                                        <th width="10%">Total CFT</th>
                                        <th width="10%">Total Length (ft)</th>
                                        <th width="10%">Pallet Date</th>
                                        <th width="15%">Built Date</th>
                                        <th width="15%" class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Data will be loaded via DataTables AJAX -->
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="4" class="text-right">Totals:</th>
                                        <th id="totalCftFooter" class="text-right">0.0000 CFT</th>
                                        <th id="totalLengthFooter" class="text-right">0.0000 ft</th>
                                        <th colspan="3"></th>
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

<!-- View Pallet Modal -->
<div class="modal fade" id="viewPalletModal" tabindex="-1" role="dialog" aria-labelledby="viewPalletModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="viewPalletModalLabel">
                    <i class="fas fa-eye mr-2"></i>PALLET DETAILS
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0">
                <div id="viewPalletContent">
                    <!-- Content will be loaded via AJAX -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Close
                </button>
                <button type="button" class="btn btn-info btn-sm" onclick="printPalletDetails()">
                    <i class="fas fa-print mr-1"></i> Print
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="fas fa-trash mr-2"></i>Confirm Delete
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <div class="py-3">
                    <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                    <h6>Are you sure you want to delete this pallet?</h6>
                    <p class="small text-muted mb-0" id="deletePalletInfo"></p>
                </div>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Cancel
                </button>
                <button type="button" class="btn btn-danger btn-sm" id="confirmDeleteBtn">
                    <i class="fas fa-trash mr-1"></i> Delete
                </button>
            </div>
        </div>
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
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/select/1.7.0/css/select.bootstrap4.min.css">

<!-- DataTables JS -->
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap4.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/select/1.7.0/js/dataTables.select.min.js"></script>

<script>
// Global variables
let currentPalletId = null;
let dataTable;

$(document).ready(function() {
    // Initialize DataTable
    initializeDataTable();
});

function initializeDataTable() {
    dataTable = $('#dataTable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "<?php echo base_url(); ?>Pallet/Getpalletlist",
            "type": "POST",
            "dataType": "json",
            "dataSrc": function (json) {
                // Update record count
                $('#recordCount').text(`${json.recordsTotal} pallets found`);
                return json.data;
            }
        },
        "columns": [
            { 
                "data": null,
                "render": function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                },
                "className": "text-center",
                "orderable": false,
                "width": "5%"
            },
            { 
                "data": "pallet_id",
                "render": function(data, type, row) {
                    return `<span class="font-weight-bold text-primary">${data}</span>`;
                },
                "width": "15%"
            },
            { 
                "data": "pallet_name",
                "render": function(data, type, row) {
                    return data ? `<span class="badge badge-info">${data}</span>` : '-';
                },
                "width": "15%"
            },
            { 
                "data": null,
                "render": function(data, type, row) {
                    const length = row.pallet_length || 0;
                    const width = row.pallet_width || 0;
                    return `${length}" × ${width}"`;
                },
                "className": "text-center",
                "width": "10%"
            },
            { 
                "data": "total_cft",
                "render": function(data, type, row) {
                    const cft = parseFloat(data).toFixed(4);
                    return `<span class="font-weight-bold text-success">${cft} CFT</span>`;
                },
                "className": "text-right",
                "width": "10%"
            },
            { 
                "data": "total_length_feet",
                "render": function(data, type, row) {
                    const feet = parseFloat(data).toFixed(4);
                    return `<span class="font-weight-bold text-primary">${feet} ft</span>`;
                },
                "className": "text-right",
                "width": "10%"
            },
            { 
                "data": "pallet_date",
                "render": function(data, type, row) {
                    return data ? formatDate(data) : '-';
                },
                "className": "text-center",
                "width": "10%"
            },
            { 
                "data": "insertdatetime",
                "render": function(data, type, row) {
                    return data ? formatDateTime(data) : '-';
                },
                "className": "text-center",
                "width": "15%"
            },
            {
                "data": null,
                "render": function(data, type, row) {
                    return `
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-info btn-view" onclick="viewPalletDetails(${row.idtbl_pallet_master})" 
                                title="View Details" data-toggle="tooltip">
                                <i class="fas fa-eye"></i>
                            </button>
                            <a href="<?php echo base_url(); ?>Pallet/Editpallet/${row.idtbl_pallet_master}" 
                                class="btn btn-warning btn-edit" title="Edit Pallet" data-toggle="tooltip">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" class="btn btn-danger btn-delete" 
                                onclick="showDeleteModal(${row.idtbl_pallet_master}, '${row.pallet_id}', ${parseFloat(row.total_cft).toFixed(4)})" 
                                title="Delete Pallet" data-toggle="tooltip">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    `;
                },
                "className": "text-center",
                "orderable": false,
                "searchable": false,
                "width": "15%"
            }
        ],
        "order": [[6, "desc"]],
        "language": {
            "emptyTable": `
                <div class="text-center py-5">
                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No pallets built yet</h5>
                    <p class="text-muted">Start by building your first pallet</p>
                    <a href="<?php echo base_url(); ?>Pallet/Buildpallet" class="btn btn-success btn-sm mt-2">
                        <i class="fas fa-plus-circle mr-1"></i> Build New Pallet
                    </a>
                </div>
            `,
            "processing": '<div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>',
            "search": "Search:",
            "lengthMenu": "Show _MENU_ entries",
            "info": "Showing _START_ to _END_ of _TOTAL_ entries",
            "infoEmpty": "Showing 0 to 0 of 0 entries",
            "infoFiltered": "(filtered from _MAX_ total entries)",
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
            // Update totals in footer
            updateTotals();
            
            // Initialize tooltips
            $('[data-toggle="tooltip"]').tooltip();
            
            // Add row striping
            $('tbody tr:even').addClass('even');
            $('tbody tr:odd').addClass('odd');
        },
        "initComplete": function(settings, json) {
            // Add custom filter for date range
            addCustomFilters();
        }
    });

    // Add custom search for pallet ID
    $('#dataTable_filter').prepend(`
        <div class="btn-group btn-group-sm mr-2">
            <button type="button" class="btn btn-outline-primary" onclick="searchByPalletId()" title="Search by Pallet ID">
                <i class="fas fa-search"></i> Pallet ID
            </button>
        </div>
    `);
}

function addCustomFilters() {
    // You can add date range filters or other custom filters here
    $('.dataTables_filter').css('float', 'right');
}

function updateTotals() {
    let totalCFT = 0;
    let totalLengthFeet = 0;
    
    dataTable.rows({ search: 'applied' }).data().each(function(row) {
        totalCFT += parseFloat(row.total_cft);
        totalLengthFeet += parseFloat(row.total_length_feet);
    });
    
    $('#totalCftFooter').text(totalCFT.toFixed(4) + ' CFT');
    $('#totalLengthFooter').text(totalLengthFeet.toFixed(4) + ' ft');
}

function formatDate(dateString) {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-GB');
}

function formatDateTime(dateTimeString) {
    if (!dateTimeString) return '-';
    const date = new Date(dateTimeString);
    return date.toLocaleString('en-GB', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function refreshTable() {
    dataTable.ajax.reload(null, false);
    showAlert('Table refreshed successfully!', 'success', 1000);
}

function showAlert(message, type, timer = 3000) {
    Swal.fire({
        title: type === 'success' ? 'Success!' : 'Error!',
        text: message,
        icon: type,
        timer: timer,
        showConfirmButton: false,
        toast: true,
        position: 'top-end'
    });
}

function viewPalletDetails(palletId) {
    $('#viewPalletModal').modal('show');
    $('#viewPalletContent').html(`
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="sr-only">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Loading pallet details...</p>
        </div>
    `);

    $.ajax({
        url: '<?php echo base_url(); ?>Pallet/GetPalletDetails/' + palletId,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                displayPalletDetails(response.pallet, response.items);
            } else {
                $('#viewPalletContent').html(`
                    <div class="alert alert-danger text-center m-4">
                        <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                        <h5>Error Loading Details</h5>
                        <p class="mb-0">${response.message}</p>
                    </div>
                `);
            }
        },
        error: function(xhr, status, error) {
            $('#viewPalletContent').html(`
                <div class="alert alert-danger text-center m-4">
                    <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                    <h5>Server Error</h5>
                    <p class="mb-0">Failed to load pallet details. Please try again.</p>
                </div>
            `);
        }
    });
}

function displayPalletDetails(pallet, items) {
    // Calculate totals from items
    let totalPieces = 0;
    let totalCFT = 0;
    let totalLengthFeet = 0;
    
    items.forEach(item => {
        totalPieces += parseInt(item.quantity);
        totalCFT += parseFloat(item.total_cft);
        totalLengthFeet += parseFloat(item.total_length_feet);
    });
    
    // Create items table HTML
    let itemsTableHTML = '';
    items.forEach((item, index) => {
        itemsTableHTML += `
            <tr>
                <td class="text-center">${index + 1}</td>
                <td>${item.piece_type_name || 'N/A'}</td>
                <td class="text-center">${item.piece_size}</td>
                <td class="text-right">${parseFloat(item.cft_per_unit).toFixed(4)}</td>
                <td class="text-center">${item.quantity}</td>
                <td class="text-right">${parseFloat(item.total_cft).toFixed(4)}</td>
                <td class="text-right">${parseFloat(item.total_length_feet).toFixed(4)} ft</td>
            </tr>
        `;
    });
    
    const palletDetailsHTML = `
        <div class="container-fluid p-3">
            <!-- Header Section -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="card border-primary">
                        <div class="card-header bg-primary text-white py-2">
                            <h5 class="mb-0"><i class="fas fa-pallet mr-2"></i>PALLET INFORMATION</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="info-item">
                                        <strong><i class="fas fa-hashtag mr-2"></i>Pallet ID:</strong>
                                        <div class="text-primary font-weight-bold">${pallet.pallet_id}</div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="info-item">
                                        <strong><i class="fas fa-calendar-alt mr-2"></i>Pallet Date:</strong>
                                        <div>${formatDate(pallet.pallet_date)}</div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="info-item">
                                        <strong><i class="fas fa-box mr-2"></i>Pallet Type:</strong>
                                        <div><span class="badge badge-info">${pallet.pallet_name}</span></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="info-item">
                                        <strong><i class="fas fa-ruler-combined mr-2"></i>Dimensions:</strong>
                                        <div>${pallet.pallet_length}" × ${pallet.pallet_width}"</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Summary Section -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="card border-success">
                        <div class="card-header bg-success text-white py-2">
                            <h5 class="mb-0"><i class="fas fa-chart-bar mr-2"></i>PALLET SUMMARY</h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-md-3 mb-3">
                                    <div class="card bg-light">
                                        <div class="card-body py-3">
                                            <div class="display-4 text-primary font-weight-bold">${totalPieces}</div>
                                            <div class="text-muted">Total Pieces</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="card bg-light">
                                        <div class="card-body py-3">
                                            <div class="display-4 text-success font-weight-bold">${parseFloat(pallet.total_cft).toFixed(4)}</div>
                                            <div class="text-muted">Total CFT</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="card bg-light">
                                        <div class="card-body py-3">
                                            <div class="display-4 text-info font-weight-bold">${parseFloat(pallet.total_length_feet).toFixed(4)}</div>
                                            <div class="text-muted">Total Length (ft)</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="card bg-light">
                                        <div class="card-body py-3">
                                            <div class="display-4 text-warning font-weight-bold">${parseFloat(pallet.total_length_inches).toFixed(4)}</div>
                                            <div class="text-muted">Total Length (in)</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Items Table -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card border-info">
                        <div class="card-header bg-info text-white py-2">
                            <h5 class="mb-0"><i class="fas fa-list mr-2"></i>PIECE ITEMS (${totalPieces} pieces)</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-sm mb-0">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th width="5%" class="text-center">#</th>
                                            <th width="20%">Piece Type</th>
                                            <th width="15%" class="text-center">Dimensions</th>
                                            <th width="12%" class="text-right">CFT/Unit</th>
                                            <th width="10%" class="text-center">Qty</th>
                                            <th width="12%" class="text-right">Total CFT</th>
                                            <th width="15%" class="text-right">Total Length (ft)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${itemsTableHTML}
                                    </tbody>
                                    <tfoot class="font-weight-bold">
                                        <tr>
                                            <td colspan="4" class="text-right">TOTALS:</td>
                                            <td class="text-center">${totalPieces}</td>
                                            <td class="text-right">${totalCFT.toFixed(4)}</td>
                                            <td class="text-right">${totalLengthFeet.toFixed(4)} ft</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Footer Section -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="alert alert-light border">
                        <div class="row">
                            <div class="col-md-6">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle mr-1"></i> 
                                    Created on: ${formatDateTime(pallet.insertdatetime)}
                                </small>
                            </div>
                            <div class="col-md-6 text-right">
                                <small class="text-muted">
                                    <i class="fas fa-database mr-1"></i> 
                                    Pallet ID: ${pallet.idtbl_pallet_master}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    $('#viewPalletContent').html(palletDetailsHTML);
    $('#viewPalletModalLabel').html(`<i class="fas fa-eye mr-2"></i>PALLET - ${pallet.pallet_id}`);
}

function showDeleteModal(palletId, palletIdText, totalCFT) {
    currentPalletId = palletId;
    $('#deletePalletInfo').html(`
        <strong>Pallet ID:</strong> ${palletIdText}<br>
        <strong>Total CFT:</strong> ${totalCFT}
    `);
    $('#deleteModal').modal('show');
}

// Confirm delete function
$('#confirmDeleteBtn').on('click', function() {
    if (!currentPalletId) return;
    
    const deleteBtn = $(this);
    const originalText = deleteBtn.html();
    deleteBtn.html('<i class="fas fa-spinner fa-spin mr-1"></i> Deleting...').prop('disabled', true);
    
    $.ajax({
        url: '<?php echo base_url(); ?>Pallet/Deletepallet/' + currentPalletId,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            deleteBtn.html(originalText).prop('disabled', false);
            $('#deleteModal').modal('hide');
            
            if (response.success) {
                showAlert(response.message, 'success');
                refreshTable();
            } else {
                showAlert(response.message, 'error');
            }
        },
        error: function(xhr, status, error) {
            deleteBtn.html(originalText).prop('disabled', false);
            $('#deleteModal').modal('hide');
            showAlert('Error deleting pallet! Please try again.', 'error');
        }
    });
});

function printPalletDetails() {
    const printContent = document.getElementById('viewPalletContent').innerHTML;
    const originalContent = document.body.innerHTML;
    
    document.body.innerHTML = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>Pallet Details - ${$('#viewPalletModalLabel').text()}</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
            <style>
                body { 
                    font-family: Arial, sans-serif; 
                    font-size: 12px;
                    padding: 10px;
                }
                .table { 
                    font-size: 11px; 
                }
                .badge { 
                    font-size: 10px; 
                }
                .card-header {
                    padding: 5px 10px;
                }
                .display-4 {
                    font-size: 1.5rem;
                }
                @media print {
                    .no-print { 
                        display: none !important; 
                    }
                    body { 
                        padding: 5px !important;
                    }
                    .card {
                        border: 1px solid #dee2e6 !important;
                        margin-bottom: 10px !important;
                    }
                }
                @page {
                    margin: 10mm;
                }
            </style>
        </head>
        <body>
            <div class="container-fluid">
                <div class="text-center mb-3">
                    <h4 class="mb-1">PALLET DETAILS REPORT</h4>
                    <p class="text-muted mb-2">Generated on: ${new Date().toLocaleString()}</p>
                </div>
                ${printContent}
            </div>
        </body>
        </html>
    `;
    
    window.print();
    document.body.innerHTML = originalContent;
    location.reload();
}

function searchByPalletId() {
    Swal.fire({
        title: 'Search by Pallet ID',
        input: 'text',
        inputPlaceholder: 'Enter Pallet ID (e.g., PAL-202401001)',
        showCancelButton: true,
        confirmButtonText: 'Search',
        cancelButtonText: 'Cancel',
        inputValidator: (value) => {
            if (!value) {
                return 'Please enter a Pallet ID';
            }
        }
    }).then((result) => {
        if (result.isConfirmed) {
            dataTable.search(result.value).draw();
        }
    });
}

// Export functions
function exportToExcel() {
    // You can implement Excel export using DataTables Buttons
    showAlert('Excel export feature will be implemented soon!', 'info');
}

function exportToPDF() {
    // You can implement PDF export using DataTables Buttons
    showAlert('PDF export feature will be implemented soon!', 'info');
}

// Keyboard shortcuts
$(document).keydown(function(e) {
    // F5 to refresh
    if (e.keyCode === 116) {
        e.preventDefault();
        refreshTable();
        return false;
    }
    // Ctrl+F to search
    else if (e.ctrlKey && e.keyCode === 70) {
        e.preventDefault();
        $('.dataTables_filter input').focus();
        return false;
    }
});

// Auto-refresh every 2 minutes
setInterval(function() {
    if (!$('#viewPalletModal').is(':visible') && !$('#deleteModal').is(':visible')) {
        dataTable.ajax.reload(null, false);
    }
}, 120000);

// Handle modal hidden events
$('#viewPalletModal, #deleteModal').on('hidden.bs.modal', function() {
    currentPalletId = null;
    $('#viewPalletContent').empty();
});
</script>

<style>
/* Custom DataTables Styles */
#dataTable_wrapper {
    padding: 0;
}

#dataTable {
    font-size: 0.85rem;
    margin-bottom: 0;
}

#dataTable thead th {
    border-bottom: 2px solid #dee2e6;
    font-weight: 600;
    font-size: 0.8rem;
    vertical-align: middle;
}

#dataTable tbody td {
    vertical-align: middle;
    padding: 0.5rem 0.75rem;
}

#dataTable tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.05);
}

#dataTable tfoot th {
    background-color: #f8f9fa;
    font-weight: 600;
}

/* Button Styles */
.btn-group-sm > .btn {
    padding: 0.25rem 0.5rem;
    border-radius: 0.2rem;
}

.btn-view {
    background-color: #17a2b8;
    border-color: #17a2b8;
    color: white;
}

.btn-view:hover {
    background-color: #138496;
    border-color: #117a8b;
}

.btn-edit {
    background-color: #ffc107;
    border-color: #ffc107;
    color: #212529;
}

.btn-edit:hover {
    background-color: #e0a800;
    border-color: #d39e00;
}

.btn-delete {
    background-color: #dc3545;
    border-color: #dc3545;
    color: white;
}

.btn-delete:hover {
    background-color: #c82333;
    border-color: #bd2130;
}

/* Badge Styles */
.badge {
    font-size: 0.75rem;
    padding: 0.35em 0.65em;
}

/* Modal Styles */
.modal-header {
    padding: 0.75rem 1rem;
}

.modal-title {
    font-size: 1.1rem;
}

/* Info Items in Modal */
.info-item {
    margin-bottom: 0.5rem;
}

.info-item strong {
    display: block;
    font-size: 0.8rem;
    color: #6c757d;
    margin-bottom: 0.25rem;
}

.info-item div {
    font-size: 0.9rem;
    padding-left: 1.5rem;
}

/* Display numbers */
.display-4 {
    font-size: 2rem;
    font-weight: 300;
    line-height: 1.2;
}

/* Responsive Design */
@media (max-width: 768px) {
    #dataTable {
        font-size: 0.75rem;
    }
    
    .btn-group-sm > .btn {
        padding: 0.2rem 0.4rem;
        font-size: 0.7rem;
    }
    
    .card-header .btn-group {
        margin-top: 0.5rem;
        width: 100%;
        justify-content: center;
    }
    
    .display-4 {
        font-size: 1.5rem;
    }
}

/* Loading Animation */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.fade-in {
    animation: fadeIn 0.3s ease-in;
}

/* Custom Scrollbar */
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

/* Print Styles */
@media print {
    .btn, .dataTables_filter, .dataTables_length, .dataTables_paginate,
    .modal-footer, .close {
        display: none !important;
    }
    
    .modal {
        position: relative !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: auto !important;
        max-width: none !important;
        margin: 0 !important;
        padding: 0 !important;
        overflow: visible !important;
        display: block !important;
    }
    
    .modal-dialog {
        max-width: none !important;
        width: 100% !important;
        margin: 0 !important;
    }
    
    .modal-content {
        border: none !important;
        box-shadow: none !important;
    }
    
    .table-responsive {
        overflow: visible !important;
    }
}

/* Card Styling */
.card {
    border: 1px solid rgba(0, 0, 0, 0.125);
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    margin-bottom: 1rem;
}

.card-header {
    padding: 0.5rem 1rem;
}

/* Color Coding */
.text-primary { color: #007bff !important; }
.text-success { color: #28a745 !important; }
.text-info { color: #17a2b8 !important; }
.text-warning { color: #ffc107 !important; }
.text-danger { color: #dc3545 !important; }

.bg-primary { background-color: #007bff !important; }
.bg-success { background-color: #28a745 !important; }
.bg-info { background-color: #17a2b8 !important; }
.bg-warning { background-color: #ffc107 !important; }
.bg-danger { background-color: #dc3545 !important; }

.border-primary { border-color: #007bff !important; }
.border-success { border-color: #28a745 !important; }
.border-info { border-color: #17a2b8 !important; }
.border-warning { border-color: #ffc107 !important; }
.border-danger { border-color: #dc3545 !important; }
</style>

<?php include "include/footer.php"; ?>
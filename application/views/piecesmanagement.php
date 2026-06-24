<?php 
include "include/header.php";  
include "include/topnavbar.php"; 
?>
<style>
    /* View Modal Enhancements */
    .modal-content {
        border-radius: 15px !important;
        overflow: hidden;
    }
    
    .modal-header {
        border-radius: 15px 15px 0 0 !important;
    }
    
    /* Card hover effects */
    .info-card {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    
    .info-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
    }
    
    /* Badge styling */
    .badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: 500;
    }
    
    /* Action buttons */
    .btn-action {
        border-radius: 20px !important;
        padding: 3px 14px;
        font-size: 12px;
        transition: all 0.3s ease;
    }
    
    .btn-action:hover {
        transform: scale(1.05);
    }
    
    .btn-action i {
        margin-right: 4px;
    }
    
    /* Info labels in view modal */
    .info-label {
        font-size: 11px;
        text-transform: uppercase;
        color: #6c757d;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    
    .info-value {
        font-size: 15px;
        font-weight: 600;
        color: #2d3748;
    }
    
    /* Loading spinner */
    .spinner-border-lg {
        width: 3rem;
        height: 3rem;
    }
    
    /* Gradient backgrounds */
    .bg-gradient-purple {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .bg-gradient-cft {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
    }
    
    /* Table enhancements */
    .table th {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    
    .table td {
        vertical-align: middle;
        font-size: 13px;
    }
    
    /* Page header */
    .page-header-icon {
        font-size: 24px;
        margin-right: 10px;
    }
</style>

<div id="layoutSidenav" class="d-flex flex-column flex-lg-row">
    <div id="layoutSidenav_nav" class="flex-shrink-0">
        <?php include "include/menubar.php"; ?>
    </div>
    <div id="layoutSidenav_content" class="flex-grow-1">
        <main>
            <div class="page-header page-header-light bg-white shadow">
                <div class="container-fluid">
                    <div class="page-header-content py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h1 class="page-header-title font-weight-light mb-0">
                                    <div class="page-header-icon"><i class="fas fa-cubes text-primary"></i></div>
                                    <span>📦 Pieces Type Management</span>
                                </h1>
                                <small class="text-muted">Manage all piece types and their dimensions</small>
                            </div>
                            <div>
                                <?php if($addcheck == 1): ?>
                                <button type="button" class="btn btn-primary btn-sm shadow-sm" id="addNewBtn">
                                    <i class="fas fa-plus-circle"></i> Add New Piece Type
                                </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-2">
                        <!-- PIECES TYPE LIST TABLE -->
                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive pb-3">
                                    <table class="table table-bordered table-striped table-sm nowrap w-100" id="dataTable">
                                        <thead class="thead-light">
                                            <tr>
                                                <th class="text-center" style="width: 60px;">ID</th>
                                                <th>Piece Type Name</th>
                                                <th>Dimensions (L×W×H)</th>
                                                <th class="text-center">CFT per Unit</th>
                                                <th>Description</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center" style="width: 280px;">Actions</th>
                                            </tr>
                                        </thead>
                                    </table>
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

<!-- Add/Edit Piece Type Modal -->
<div class="modal fade" id="pieceTypeModal" tabindex="-1" role="dialog" aria-labelledby="pieceTypeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-purple text-white">
                <h5 class="modal-title" id="pieceTypeModalLabel">
                    <i class="fas fa-cube"></i> Add New Piece Type
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="pieceTypeForm" autocomplete="off">
                <div class="modal-body p-4">
                    <div class="container-fluid">
                        <div class="row">
                            <!-- Piece Type Name -->
                            <div class="col-md-12 mb-3">
                                <label class="font-weight-bold small">Piece Type Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="piece_type_name" id="piece_type_name" required placeholder="e.g., 2x4, 1x6, 4x4">
                                <small class="form-text text-muted">Enter a unique name for this piece type</small>
                            </div>
                        </div>
                        
                        <!-- Dimensions Section -->
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-header bg-primary text-white py-2">
                                <h6 class="mb-0"><i class="fas fa-ruler-combined"></i> Dimensions (in inches)</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <!-- Length -->
                                    <div class="col-md-4 mb-2">
                                        <label class="small font-weight-bold">Length (inches) <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control form-control-sm" name="length" id="length" step="0.01" min="0.01" required placeholder="0.00">
                                    </div>
                                    
                                    <!-- Width -->
                                    <div class="col-md-4 mb-2">
                                        <label class="small font-weight-bold">Width (inches) <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control form-control-sm" name="width" id="width" step="0.01" min="0.01" required placeholder="0.00">
                                    </div>
                                    
                                    <!-- Height -->
                                    <div class="col-md-4 mb-2">
                                        <label class="small font-weight-bold">Height (inches) <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control form-control-sm" name="height" id="height" step="0.01" min="0.01" required placeholder="0.00">
                                    </div>
                                </div>
                                
                                <!-- CFT Calculation -->
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <label class="small font-weight-bold">CFT per Unit <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control form-control-sm" name="cft_per_unit" id="cft_per_unit" step="0.0001" min="0.0001" required placeholder="0.0000">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="small font-weight-bold text-muted">&nbsp;</label>
                                        <button type="button" class="btn btn-sm btn-outline-info btn-block" id="calculateCFTBtn">
                                            <i class="fas fa-calculator"></i> Calculate CFT
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- CFT Result Display -->
                                <div id="cftResult" class="alert alert-info d-none mt-2 p-2 mb-0">
                                    <i class="fas fa-info-circle"></i> 
                                    <span id="cftCalculationText"></span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <!-- Description -->
                            <div class="col-md-12 mb-2">
                                <label class="small font-weight-bold">Description</label>
                                <textarea class="form-control form-control-sm" name="description" id="description" rows="2" placeholder="Description about this piece type (optional)"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                        <i class="fas fa-times"></i> Close
                    </button>
                    <button type="submit" class="btn btn-primary btn-sm" id="submitBtn">
                        <i class="far fa-save"></i> Save Piece Type
                    </button>
                    <input type="hidden" name="recordOption" id="recordOption" value="1">
                    <input type="hidden" name="recordID" id="recordID" value="">
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Details Modal - Modern Design -->
<div class="modal fade" id="viewDetailsModal" tabindex="-1" role="dialog" aria-labelledby="viewDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-purple text-white">
                <h5 class="modal-title" id="viewDetailsModalLabel">
                    <i class="fas fa-info-circle mr-2"></i> Piece Type Details
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4">
                <div id="pieceTypeDetails">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">Loading piece type details...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>

<!-- SweetAlert2 CSS & JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        var addcheck = <?php echo isset($addcheck) ? $addcheck : 0; ?>;
        var editcheck = <?php echo isset($editcheck) ? $editcheck : 0; ?>;
        var statuscheck = <?php echo isset($statuscheck) ? $statuscheck : 0; ?>;
        var deletecheck = <?php echo isset($deletecheck) ? $deletecheck : 0; ?>;

        // Initialize DataTable
        var dataTable = $('#dataTable').DataTable({
            "destroy": true,
            "processing": true,
            "serverSide": true,
            "responsive": true,
            "ajax": {
                "url": "<?php echo base_url() ?>scripts/picgrnlists.php",
                "type": "POST",
                "data": function(d) {
                    d.userID = '<?php echo $_SESSION['userid']; ?>';
                },
                "error": function(xhr, error, thrown) {
                    console.log('DataTables error:', error);
                }
            },
            "order": [[ 0, "desc" ]],
            "columns": [
                { 
                    "data": "id",
                    "className": "text-center"
                },
                { 
                    "data": "piece_type_name",
                    "render": function(data) {
                        return data ? '<span class="font-weight-bold">' + data + '</span>' : '-';
                    }
                },
                { 
                    "data": "dimensions",
                    "render": function(data, type, full) {
                        return '<span class="badge badge-light border">' + full.length + '" × ' + full.width + '" × ' + full.height + '"</span>';
                    }
                },
                { 
                    "data": "cft_per_unit",
                    "className": "text-center",
                    "render": function(data) {
                        return data ? '<span class="font-weight-bold text-primary">' + parseFloat(data).toFixed(4) + '</span>' : '0.0000';
                    }
                },
                { 
                    "data": "description",
                    "render": function(data) {
                        if(!data || data == '-') return '<span class="text-muted">-</span>';
                        if(data.length > 50) {
                            return '<span title="' + data + '">' + data.substring(0, 47) + '...</span>';
                        }
                        return data;
                    }
                },
                {
                    "data": "status",
                    "className": "text-center",
                    "render": function(data) {
                        if(data == 1) {
                            return '<span class="badge badge-success"><i class="fas fa-check-circle"></i> Active</span>';
                        } else if(data == 2) {
                            return '<span class="badge badge-warning"><i class="fas fa-pause-circle"></i> Inactive</span>';
                        } else {
                            return '<span class="badge badge-danger"><i class="fas fa-times-circle"></i> Deleted</span>';
                        }
                    }
                },
                {
                    "targets": -1,
                    "className": 'text-center',
                    "data": null,
                    "render": function(data, type, full) {
                        var button = '';
                        
                        // View Button - Modern Design
                        button += '<button class="btn btn-outline-info btn-sm btn-action btnView mr-1" data-id="' + full['id'] + '" title="View Details">';
                        button += '<i class="fas fa-eye"></i> View';
                        button += '</button>';
                        
                        // Edit Button
                        if(editcheck == 1 && full['status'] == 1) {
                            button += '<button class="btn btn-outline-primary btn-sm btn-action btnEdit mr-1" data-id="' + full['id'] + '" title="Edit">';
                            button += '<i class="fas fa-edit"></i> Edit';
                            button += '</button>';
                        }
                        
                        // Deactivate/Activate Button
                        if(statuscheck == 1) {
                            if(full['status'] == 1) {
                                button += '<button class="btn btn-outline-warning btn-sm btn-action btnStatus mr-1" data-id="' + full['id'] + '" data-type="2" title="Deactivate">';
                                button += '<i class="fas fa-pause"></i> Deactivate';
                                button += '</button>';
                            } else if(full['status'] == 2) {
                                button += '<button class="btn btn-outline-success btn-sm btn-action btnStatus mr-1" data-id="' + full['id'] + '" data-type="1" title="Activate">';
                                button += '<i class="fas fa-play"></i> Activate';
                                button += '</button>';
                            }
                        }
                        
                        // Delete Button
                        if(deletecheck == 1 && full['status'] != 3) {
                            button += '<button class="btn btn-outline-danger btn-sm btn-action btnDelete" data-id="' + full['id'] + '" title="Delete">';
                            button += '<i class="fas fa-trash"></i> Delete';
                            button += '</button>';
                        }
                        
                        return button;
                    }
                }
            ],
            "columnDefs": [
                {
                    "targets": [1, 4],
                    "className": "text-truncate"
                }
            ],
            "language": {
                "emptyTable": "No piece types found",
                "processing": "Loading...",
                "search": "Search:",
                "lengthMenu": "Show _MENU_ entries",
                "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                "infoEmpty": "Showing 0 to 0 of 0 entries",
                "infoFiltered": "(filtered from _MAX_ total entries)",
                "zeroRecords": "No matching records found"
            }
        });

        // Show Add New Piece Type Modal
        $('#addNewBtn').on('click', function() {
            if(addcheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to add new piece types.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            resetForm();
            $('#pieceTypeModalLabel').html('<i class="fas fa-plus-circle"></i> Add New Piece Type');
            $('#submitBtn').html('<i class="far fa-save"></i> Save Piece Type');
            $('#recordOption').val('1');
            $('#pieceTypeModal').modal('show');
        });

        // Calculate CFT Button Click
        $('#calculateCFTBtn').on('click', function() {
            var length = $('#length').val();
            var width = $('#width').val();
            var height = $('#height').val();
            
            if(!length || !width || !height) {
                Swal.fire({
                    title: 'Missing Dimensions!',
                    text: 'Please enter length, width, and height to calculate CFT',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            $.ajax({
                type: "POST",
                data: { length: length, width: width, height: height },
                url: '<?php echo base_url() ?>Pieces/CalculateCFT',
                dataType: 'json',
                success: function(response) {
                    if(response.status == 'success') {
                        $('#cft_per_unit').val(response.cft);
                        $('#cftCalculationText').html(response.calculation + ' CFT');
                        $('#cftResult').removeClass('d-none');
                    } else {
                        Swal.fire({
                            title: 'Calculation Error!',
                            text: response.message,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to calculate CFT',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        });

        // Form submission handler
        $('#pieceTypeForm').on('submit', function(e) {
            e.preventDefault();
            
            var isEdit = $('#recordOption').val() == '2';
            
            // Form validation
            var errors = [];
            
            if(!$('#piece_type_name').val()) {
                errors.push('Piece type name is required');
            }
            
            if(!$('#length').val() || $('#length').val() <= 0) {
                errors.push('Valid length is required');
            }
            
            if(!$('#width').val() || $('#width').val() <= 0) {
                errors.push('Valid width is required');
            }
            
            if(!$('#height').val() || $('#height').val() <= 0) {
                errors.push('Valid height is required');
            }
            
            if(!$('#cft_per_unit').val() || $('#cft_per_unit').val() <= 0) {
                errors.push('Valid CFT per unit is required');
            }
            
            if(errors.length > 0) {
                Swal.fire({
                    title: 'Validation Error!',
                    html: '<ul class="text-left"><li>' + errors.join('</li><li>') + '</li></ul>',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            var formData = $(this).serialize();
            
            Swal.fire({
                title: isEdit ? 'Update Piece Type?' : 'Add New Piece Type?',
                text: isEdit ? 'Are you sure you want to update this piece type?' : 'Are you sure you want to add this new piece type?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: isEdit ? 'Yes, update it!' : 'Yes, add it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Processing...',
                        text: 'Please wait',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    $.ajax({
                        type: "POST",
                        url: '<?php echo base_url() ?>Pieces/Piecesinsertupdate',
                        data: formData,
                        dataType: 'json',
                        success: function(response) {
                            Swal.close();
                            
                            if(response.status == 'success') {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    $('#pieceTypeModal').modal('hide');
                                    resetForm();
                                    dataTable.ajax.reload(null, false);
                                });
                            } else {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK'
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.close();
                            Swal.fire({
                                title: 'Error!',
                                text: 'An error occurred: ' + error,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                }
            });
        });

        // View button click - Enhanced Design
        $('#dataTable tbody').on('click', '.btnView', function() {
            var id = $(this).data('id');
            
            // Show loading state
            $('#pieceTypeDetails').html(`
                <div class="text-center py-5">
                    <div class="spinner-border spinner-border-lg text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-2 text-muted">Loading piece type details...</p>
                </div>
            `);
            $('#viewDetailsModal').modal('show');
            
            $.ajax({
                type: "POST",
                data: { recordID: id },
                url: '<?php echo base_url() ?>Pieces/Piecesedit',
                dataType: 'json',
                success: function(response) {
                    if(response.status == 'success') {
                        var statusBadge = '';
                        if(response.data.status == 1) {
                            statusBadge = '<span class="badge badge-success"><i class="fas fa-check-circle"></i> Active</span>';
                        } else if(response.data.status == 2) {
                            statusBadge = '<span class="badge badge-warning"><i class="fas fa-pause-circle"></i> Inactive</span>';
                        } else {
                            statusBadge = '<span class="badge badge-danger"><i class="fas fa-times-circle"></i> Deleted</span>';
                        }
                        
                        var detailsHtml = `
                            <div class="row">
                                <!-- Left Column -->
                                <div class="col-md-6">
                                    <div class="card info-card border-0 shadow-sm mb-3">
                                        <div class="card-body">
                                            <h6 class="text-muted text-uppercase small font-weight-bold mb-3">
                                                <i class="fas fa-tag mr-1"></i> Basic Information
                                            </h6>
                                            <div class="border-bottom pb-2 mb-2">
                                                <div class="info-label">Piece Type ID</div>
                                                <div class="info-value">#${response.data.id}</div>
                                            </div>
                                            <div class="border-bottom pb-2 mb-2">
                                                <div class="info-label">Piece Type Name</div>
                                                <div class="info-value">${response.data.piece_type_name || '-'}</div>
                                            </div>
                                            <div class="border-bottom pb-2 mb-2">
                                                <div class="info-label">Status</div>
                                                <div class="info-value">${statusBadge}</div>
                                            </div>
                                            <div>
                                                <div class="info-label">Description</div>
                                                <div class="bg-light rounded p-2 mt-1">
                                                    ${response.data.description || '<span class="text-muted">No description provided</span>'}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Right Column -->
                                <div class="col-md-6">
                                    <div class="card info-card border-0 shadow-sm mb-3">
                                        <div class="card-body">
                                            <h6 class="text-muted text-uppercase small font-weight-bold mb-3">
                                                <i class="fas fa-ruler-combined mr-1"></i> Dimensions & CFT
                                            </h6>
                                            <div class="border-bottom pb-2 mb-2">
                                                <div class="info-label">Length</div>
                                                <div class="info-value">${response.data.length}"</div>
                                            </div>
                                            <div class="border-bottom pb-2 mb-2">
                                                <div class="info-label">Width</div>
                                                <div class="info-value">${response.data.width}"</div>
                                            </div>
                                            <div class="border-bottom pb-2 mb-2">
                                                <div class="info-label">Height</div>
                                                <div class="info-value">${response.data.height}"</div>
                                            </div>
                                            <div>
                                                <div class="info-label">CFT per Unit</div>
                                                <div class="info-value text-primary">${parseFloat(response.data.cft_per_unit).toFixed(4)} ft³</div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- CFT Calculation Card -->
                                    <div class="card bg-gradient-cft border-0 shadow-sm">
                                        <div class="card-body">
                                            <h6 class="text-white text-uppercase small font-weight-bold mb-2">
                                                <i class="fas fa-calculator mr-1"></i> CFT Calculation
                                            </h6>
                                            <p class="small mb-1 text-white-50">
                                                <strong>Formula:</strong> (L × W × H) ÷ 1728
                                            </p>
                                            <p class="small mb-1 text-white-50">
                                                <strong>Calculation:</strong> (${response.data.length} × ${response.data.width} × ${response.data.height}) ÷ 1728
                                            </p>
                                            <p class="font-weight-bold text-white mb-0" style="font-size: 18px;">
                                                = ${parseFloat(response.data.cft_per_unit).toFixed(4)} CFT
                                            </p>
                                            <small class="text-white-50">1 cubic foot = 1728 cubic inches</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                        
                        $('#pieceTypeDetails').html(detailsHtml);
                    } else {
                        $('#pieceTypeDetails').html(`
                            <div class="alert alert-danger text-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                ${response.message}
                            </div>
                        `);
                    }
                },
                error: function() {
                    $('#pieceTypeDetails').html(`
                        <div class="alert alert-danger text-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            Failed to load piece type details. Please try again.
                        </div>
                    `);
                }
            });
        });

        // Edit button click
        $('#dataTable tbody').on('click', '.btnEdit', function() {
            var id = $(this).data('id');
            
            if(editcheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to edit piece types.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            $.ajax({
                type: "POST",
                data: { recordID: id },
                url: '<?php echo base_url() ?>Pieces/Piecesedit',
                dataType: 'json',
                success: function(response) {
                    if(response.status == 'success') {
                        // Reset form first
                        resetForm();
                        
                        // Set form values
                        $('#recordID').val(response.data.id);
                        $('#piece_type_name').val(response.data.piece_type_name);
                        $('#length').val(response.data.length);
                        $('#width').val(response.data.width);
                        $('#height').val(response.data.height);
                        $('#cft_per_unit').val(response.data.cft_per_unit);
                        $('#description').val(response.data.description);
                        $('#recordOption').val('2');
                        
                        // Hide CFT result
                        $('#cftResult').addClass('d-none');
                        
                        // Update modal title and button
                        $('#pieceTypeModalLabel').html('<i class="fas fa-edit"></i> Edit Piece Type');
                        $('#submitBtn').html('<i class="far fa-save"></i> Update Piece Type');
                        
                        $('#pieceTypeModal').modal('show');
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: response.message,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to load piece type for editing',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        });

        // Activate/Deactivate button click
        $('#dataTable tbody').on('click', '.btnStatus', function() {
            var id = $(this).data('id');
            var type = $(this).data('type');
            
            if(statuscheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to change piece type status.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            var actionText = type == 1 ? 'activate' : 'deactivate';
            var actionTitle = type == 1 ? 'Activate Piece Type?' : 'Deactivate Piece Type?';
            var confirmText = type == 1 ? 'Yes, activate it!' : 'Yes, deactivate it!';
            
            Swal.fire({
                title: actionTitle,
                text: 'Are you sure you want to ' + actionText + ' this piece type?',
                icon: type == 1 ? 'question' : 'warning',
                showCancelButton: true,
                confirmButtonColor: type == 1 ? '#28a745' : '#f59e0b',
                cancelButtonColor: '#6b7280',
                confirmButtonText: confirmText,
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        data: { recordID: id, type: type },
                        url: '<?php echo base_url() ?>Pieces/Piecesstatus',
                        dataType: 'json',
                        success: function(response) {
                            if(response.status == 'success') {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    dataTable.ajax.reload(null, false);
                                });
                            } else {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK'
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                title: 'Error!',
                                text: 'Failed to change piece type status',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                }
            });
        });

        // Delete button click
        $('#dataTable tbody').on('click', '.btnDelete', function() {
            var id = $(this).data('id');
            
            if(deletecheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to delete piece types.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            Swal.fire({
                title: 'Delete Piece Type?',
                text: 'Are you sure you want to permanently delete this piece type? This action cannot be undone!',
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        data: { recordID: id, type: 3 },
                        url: '<?php echo base_url() ?>Pieces/Piecesstatus',
                        dataType: 'json',
                        success: function(response) {
                            if(response.status == 'success') {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    dataTable.ajax.reload(null, false);
                                });
                            } else {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    confirmButtonText: 'OK'
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                title: 'Error!',
                                text: 'Failed to delete piece type',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                }
            });
        });

        // Reset form function
        function resetForm() {
            $('#pieceTypeForm')[0].reset();
            $('#recordID').val('');
            $('#recordOption').val('1');
            $('#cftResult').addClass('d-none');
            
            // Reset modal title and button
            $('#pieceTypeModalLabel').html('<i class="fas fa-plus-circle"></i> Add New Piece Type');
            $('#submitBtn').html('<i class="far fa-save"></i> Save Piece Type');
        }

        // Modal hidden event - reset form when modal closes
        $('#pieceTypeModal').on('hidden.bs.modal', function () {
            resetForm();
        });

        // Initialize permissions
        if(addcheck != 1) {
            $('#addNewBtn').prop('disabled', true);
        }
        
        // Add tooltips
        $('[title]').tooltip({
            trigger: 'hover'
        });
    });
</script>
<?php include "include/footer.php"; ?>
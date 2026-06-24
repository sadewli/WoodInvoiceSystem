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
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h1 class="page-header-title font-weight-light mb-0">
                                    <div class="page-header-icon"><i class="fas fa-cubes"></i></div>
                                    <span>📦 Pieces Type Management</span>
                                </h1>
                            </div>
                            <div>
                                <?php if($addcheck == 1): ?>
                                <button type="button" class="btn btn-primary btn-sm" id="addNewBtn">
                                    <i class="fas fa-plus-circle"></i> Add New Piece Type
                                </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-body p-2">
                        <!-- PIECES TYPE LIST TABLE -->
                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive pb-3">
                                    <table class="table table-bordered table-striped table-sm nowrap w-100" id="dataTable">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>ID</th>
                                                <th>Piece Type Name</th>
                                                <th>Dimensions (L×W×H)</th>
                                                <th>CFT per Unit</th>
                                                <th>Description</th>
                                                <th>Status</th>
                                                <th class="text-right">Actions</th>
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
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="pieceTypeModalLabel">
                    <i class="fas fa-cube"></i> Add New Piece Type
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-white">&times;</span>
                </button>
            </div>
            <form id="pieceTypeForm" autocomplete="off">
                <div class="modal-body">
                    <div class="container-fluid">
                        <div class="row">
                            <!-- Piece Type Name -->
                            <div class="col-md-6 mb-3">
                                <label class="small font-weight-bold">Piece Type Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="piece_type_name" id="piece_type_name" required placeholder="e.g., 2x4, 1x6, 4x4">
                                <small class="form-text text-muted">Enter unique piece type name</small>
                            </div>
                        </div>
                        
                        <!-- Dimensions Section -->
                        <div class="card border-info mb-3">
                            <div class="card-header bg-info text-white py-2">
                                <h6 class="mb-0"><i class="fas fa-ruler-combined"></i> Dimensions (in inches)</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <!-- Length -->
                                    <div class="col-md-4 mb-2">
                                        <label class="small font-weight-bold">Length (inches) <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control form-control-sm" name="length" id="length" step="0.01" min="0.01" required placeholder="0.00">
                                        <small class="form-text text-muted">Enter length in inches</small>
                                    </div>
                                    
                                    <!-- Width -->
                                    <div class="col-md-4 mb-2">
                                        <label class="small font-weight-bold">Width (inches) <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control form-control-sm" name="width" id="width" step="0.01" min="0.01" required placeholder="0.00">
                                        <small class="form-text text-muted">Enter width in inches</small>
                                    </div>
                                    
                                    <!-- Height -->
                                    <div class="col-md-4 mb-2">
                                        <label class="small font-weight-bold">Height (inches) <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control form-control-sm" name="height" id="height" step="0.01" min="0.01" required placeholder="0.00">
                                        <small class="form-text text-muted">Enter height in inches</small>
                                    </div>
                                </div>
                                
                                <!-- CFT Calculation -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="small font-weight-bold">CFT per Unit <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control form-control-sm" name="cft_per_unit" id="cft_per_unit" step="0.0001" min="0.0001" required placeholder="0.0000">
                                        <small class="form-text text-muted">Cubic feet per unit</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="small font-weight-bold text-muted">Calculate CFT</label>
                                        <button type="button" class="btn btn-sm btn-outline-info btn-block" id="calculateCFTBtn">
                                            <i class="fas fa-calculator"></i> Calculate CFT
                                        </button>
                                        <small class="form-text text-muted">Calculate from dimensions</small>
                                    </div>
                                </div>
                                
                                <!-- CFT Result Display -->
                                <div id="cftResult" class="alert alert-info d-none mt-2 p-2">
                                    <i class="fas fa-info-circle"></i> 
                                    <span id="cftCalculationText"></span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <!-- Description -->
                            <div class="col-md-12 mb-3">
                                <label class="small font-weight-bold">Description</label>
                                <textarea class="form-control form-control-sm" name="description" id="description" rows="3" placeholder="Description about this piece type (optional)"></textarea>
                                <small class="form-text text-muted">Optional: Add description</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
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

<!-- View Details Modal -->
<div class="modal fade" id="viewDetailsModal" tabindex="-1" role="dialog" aria-labelledby="viewDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="viewDetailsModalLabel">
                    <i class="fas fa-eye"></i> Piece Type Details
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-white">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="pieceTypeDetails"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                    <i class="fas fa-times"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>

<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<!-- SweetAlert2 JS -->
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
                { "data": "id" },
                { 
                    "data": "piece_type_name",
                    "render": function(data) {
                        return data ? data : '-';
                    }
                },
                { 
                    "data": "dimensions",
                    "render": function(data, type, full) {
                        return full.length + '" × ' + full.width + '" × ' + full.height + '"';
                    }
                },
                { 
                    "data": "cft_per_unit",
                    "render": function(data) {
                        return data ? parseFloat(data).toFixed(4) : '0.0000';
                    }
                },
                { 
                    "data": "description",
                    "render": function(data) {
                        if(!data || data == '-') return '-';
                        if(data.length > 50) {
                            return '<span title="' + data + '">' + data.substring(0, 47) + '...</span>';
                        }
                        return data;
                    }
                },
                {
                    "data": "status",
                    "render": function(data) {
                        if(data == 1) {
                            return '<span class="badge badge-success">Active</span>';
                        } else if(data == 2) {
                            return '<span class="badge badge-warning">Inactive</span>';
                        } else {
                            return '<span class="badge badge-danger">Deleted</span>';
                        }
                    }
                },
                {
                    "targets": -1,
                    "className": 'text-right',
                    "data": null,
                    "render": function(data, type, full) {
                        var button = '';
                        
                        // View Button
                        button += '<button class="btn btn-info btn-sm btnView mr-1" data-id="' + full['id'] + '" title="View Details"><i class="fas fa-eye"></i></button>';
                        
                        // Edit Button
                        if(editcheck == 1 && full['status'] == 1) {
                            button += '<button class="btn btn-primary btn-sm btnEdit mr-1" data-id="' + full['id'] + '" title="Edit"><i class="fas fa-pen"></i></button>';
                        }
                        
                        // Deactivate/Activate Button
                        if(statuscheck == 1) {
                            if(full['status'] == 1) {
                                button += '<button class="btn btn-warning btn-sm btnStatus mr-1" data-id="' + full['id'] + '" data-type="2" title="Deactivate"><i class="fas fa-ban"></i></button>';
                            } else if(full['status'] == 2) {
                                button += '<button class="btn btn-success btn-sm btnStatus mr-1" data-id="' + full['id'] + '" data-type="1" title="Activate"><i class="fas fa-check"></i></button>';
                            }
                        }
                        
                        // Delete Button
                        if(deletecheck == 1 && full['status'] != 3) {
                            button += '<button class="btn btn-danger btn-sm btnDelete" data-id="' + full['id'] + '" title="Delete"><i class="fas fa-trash-alt"></i></button>';
                        }
                        
                        return '<div class="btn-group btn-group-sm">' + button + '</div>';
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
                url: '<?php echo base_url() ?>Picgrn/CalculateCFT',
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
                        url: '<?php echo base_url() ?>Picgrn/PiecesTypeInsertUpdate',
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

        // View button click
        $('#dataTable tbody').on('click', '.btnView', function() {
            var id = $(this).data('id');
            
            $.ajax({
                type: "POST",
                data: { recordID: id },
                url: '<?php echo base_url() ?>Picgrn/PiecesTypeEdit',
                dataType: 'json',
                success: function(response) {
                    if(response.status == 'success') {
                        var detailsHtml = `
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Piece Type ID:</strong> ${response.data.id}</p>
                                    <p><strong>Piece Type Name:</strong> ${response.data.piece_type_name || '-'}</p>
                                    <p><strong>Dimensions:</strong> ${response.data.length}" × ${response.data.width}" × ${response.data.height}"</p>
                                    <p><strong>CFT per Unit:</strong> ${parseFloat(response.data.cft_per_unit).toFixed(4)}</p>
                                    <p><strong>Status:</strong> 
                                        ${response.data.status == 1 ? '<span class="badge badge-success">Active</span>' : 
                                          response.data.status == 2 ? '<span class="badge badge-warning">Inactive</span>' : 
                                          '<span class="badge badge-danger">Deleted</span>'}
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border-info">
                                        <div class="card-header bg-info text-white py-1">
                                            <strong>CFT Calculation</strong>
                                        </div>
                                        <div class="card-body p-2">
                                            <p><strong>Formula:</strong> (L × W × H) ÷ 1728</p>
                                            <p><strong>Calculation:</strong> (${response.data.length} × ${response.data.width} × ${response.data.height}) ÷ 1728 = ${parseFloat(response.data.cft_per_unit).toFixed(4)} CFT</p>
                                            <p class="text-muted small">1 cubic foot = 1728 cubic inches</p>
                                        </div>
                                    </div>
                                    <p class="mt-2"><strong>Description:</strong></p>
                                    <div class="border rounded p-2 bg-light">
                                        ${response.data.description || 'No description provided'}
                                    </div>
                                </div>
                            </div>
                        `;
                        
                        $('#pieceTypeDetails').html(detailsHtml);
                        $('#viewDetailsModal').modal('show');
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
                        text: 'Failed to load piece type details',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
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
                url: '<?php echo base_url() ?>Picgrn/PiecesTypeEdit',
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
            var type = $(this).data('type'); // 1=Activate, 2=Deactivate
            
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
                        url: '<?php echo base_url() ?>Picgrn/PiecesTypeStatus',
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
                        url: '<?php echo base_url() ?>Picgrn/PiecesTypeStatus',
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
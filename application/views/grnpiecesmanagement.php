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
                            <div class="page-header-icon"><i class="fas fa-cube"></i></div>
                            <span>📦 GRN Pieces Type Management</span>
                        </h1>
                        <div class="page-header-actions">
                            <span class="small text-muted">
                                <i class="fas fa-user-shield"></i> 
                                Permissions: 
                                <span class="badge <?php echo $addcheck ? 'badge-success' : 'badge-secondary'; ?>">Add: <?php echo $addcheck ? 'Yes' : 'No'; ?></span>
                                <span class="badge <?php echo $editcheck ? 'badge-success' : 'badge-secondary'; ?>">Edit: <?php echo $editcheck ? 'Yes' : 'No'; ?></span>
                                <span class="badge <?php echo $deletecheck ? 'badge-success' : 'badge-secondary'; ?>">Delete: <?php echo $deletecheck ? 'Yes' : 'No'; ?></span>
                                <span class="badge <?php echo $statuscheck ? 'badge-success' : 'badge-secondary'; ?>">Status: <?php echo $statuscheck ? 'Yes' : 'No'; ?></span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-body p-2">
                        <div class="row">
                            <!-- Form Section -->
                            <div class="col-12 col-md-4 mb-3">
                                <form id="piecesForm" autocomplete="off">
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">GRN Piece Type Name <span class="text-danger"></span></label>
                                        <input type="text" class="form-control form-control-sm" name="piecetypename" id="piecetypename" 
                                            placeholder="e.g., GRN Type A - 4x4x0.5" <?php if($addcheck==0){echo 'readonly';} ?>>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">
                                            <div class="form-group mb-1">
                                                <label class="small font-weight-bold">Length (in) <span class="text-danger"></span></label>
                                                <input type="number" step="0.01" class="form-control form-control-sm dimension" 
                                                    name="length" id="length" required placeholder="Inches" <?php if($addcheck==0){echo 'readonly';} ?>>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="form-group mb-1">
                                                <label class="small font-weight-bold">Width (in) <span class="text-danger"></span></label>
                                                <input type="number" step="0.01" class="form-control form-control-sm dimension" 
                                                    name="width" id="width" required placeholder="Inches" <?php if($addcheck==0){echo 'readonly';} ?>>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="form-group mb-1">
                                                <label class="small font-weight-bold">Height (in) <span class="text-danger"></span></label>
                                                <input type="number" step="0.01" class="form-control form-control-sm dimension" 
                                                    name="height" id="height" required placeholder="Inches" <?php if($addcheck==0){echo 'readonly';} ?>>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">CFT per Unit <span class="text-danger"></span></label>
                                        <input type="number" step="0.0001" class="form-control form-control-sm bg-light" 
                                            id="cft_per_unit" name="cft_per_unit" readonly required>
                                        <small class="form-text text-muted">Automatically calculated from dimensions</small>
                                    </div>
                                    <div class="form-group">
                                        <label class="small font-weight-bold">Description</label>
                                        <textarea class="form-control form-control-sm" name="description" id="description" 
                                            rows="2" placeholder="Optional description" <?php if($addcheck==0){echo 'readonly';} ?>></textarea>
                                    </div>
                                    <div class="form-group mt-2 text-right">
                                        <button type="submit" id="submitBtn" class="btn btn-primary btn-sm px-4 w-100 w-md-auto" 
                                            <?php if($addcheck==0){echo 'disabled';} ?>>
                                            <i class="far fa-save"></i>&nbsp;Add GRN Piece Type
                                        </button>
                                        <button type="button" id="cancelBtn" class="btn btn-secondary btn-sm px-4 w-100 w-md-auto mt-2 mt-md-0 d-none" 
                                            <?php if($editcheck==0){echo 'disabled';} ?>>
                                            <i class="fas fa-times"></i>&nbsp;Cancel
                                        </button>
                                    </div>
                                    <input type="hidden" name="recordOption" id="recordOption" value="1">
                                    <input type="hidden" name="recordID" id="recordID" value="">
                                </form>
                            </div>

                            <!-- Table Section -->
                            <div class="col-12 col-md-8">
                                <div class="table-responsive pb-3">
                                    <table class="table table-bordered table-striped table-sm nowrap w-100" id="dataTable">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>No</th>
                                                <th>GRN Piece Type Name</th>
                                                <th>Dimensions (L×W×H)</th>
                                                <th>CFT/Unit</th>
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
        
        console.log('Privileges loaded - Add:', addcheck, 'Edit:', editcheck, 'Status:', statuscheck, 'Delete:', deletecheck);

        // Calculate CFT automatically from inches
        function calculateCFT() {
            var length = parseFloat($('#length').val()) || 0;
            var width = parseFloat($('#width').val()) || 0;
            var height = parseFloat($('#height').val()) || 0;
            
            if(length > 0 && width > 0 && height > 0) {
                // Convert inches to feet and calculate CFT
                var length_feet = length / 12;
                var width_feet = width / 12;
                var height_feet = height / 12;
                
                var cft = length_feet * width_feet * height_feet;
                $('#cft_per_unit').val(cft.toFixed(4));
            } else {
                $('#cft_per_unit').val('0.0000');
            }
        }

        $('.dimension').on('input', calculateCFT);

        // Initialize DataTable - IMPORTANT CHANGE HERE
        var dataTable = $('#dataTable').DataTable({
            "destroy": true,
            "processing": true,
            "serverSide": true,
            "responsive": true,
            "ajax": {
                "url": "<?php echo base_url('GrnPieces/getPiecesList'); ?>",
                "type": "POST",
                "data": function(d) {
                    // Add CSRF token if you're using it
                    d.<?php echo $this->security->get_csrf_token_name(); ?> = '<?php echo $this->security->get_csrf_hash(); ?>';
                },
                "error": function(xhr, error, thrown) {
                    console.error('DataTables AJAX error:', error, thrown);
                    Swal.fire({
                        title: 'Data Load Error',
                        text: 'Failed to load GRN pieces data. Please try again.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            },
            "order": [[ 0, "desc" ]],
            "columns": [
                { 
                    "data": "idtbl_pieces_type",
                    "render": function(data, type, full) {
                        return '<span class="badge badge-secondary">' + data + '</span>';
                    },
                    "className": "text-center",
                    "width": "5%"
                },
                { 
                    "data": "piece_type_name",
                    "render": function(data, type, full) {
                        if (!data || data === '-' || data.trim() === '') {
                            return '<span class="text-muted font-italic">- No Name -</span>';
                        } else {
                            return '<strong>' + data + '</strong>';
                        }
                    },
                    "width": "20%"
                },
                { 
                    "data": null,
                    "render": function(data, type, full) {
                        return '<span class="badge badge-info">' + 
                               full.length + '×' + full.width + '×' + full.height + ' in</span>';
                    },
                    "className": "text-center",
                    "width": "15%"
                },
                { 
                    "data": "cft_per_unit",
                    "render": function(data, type, full) {
                        return '<span class="badge badge-success">' + parseFloat(data).toFixed(4) + '</span>';
                    },
                    "className": "text-center",
                    "width": "10%"
                },
                { 
                    "data": "description",
                    "render": function(data, type, full) {
                        if (!data || data === '-' || data.trim() === '') {
                            return '<span class="text-muted font-italic">- No Description -</span>';
                        } else {
                            return data.length > 30 ? data.substr(0, 30) + '...' : data;
                        }
                    },
                    "width": "25%"
                },
                { 
                    "data": "status",
                    "render": function(data, type, full) {
                        if(data == 1) {
                            return '<span class="badge badge-success">Active</span>';
                        } else if(data == 2) {
                            return '<span class="badge badge-warning">Inactive</span>';
                        } else {
                            return '<span class="badge badge-danger">Deleted</span>';
                        }
                    },
                    "className": "text-center",
                    "width": "10%"
                },
                {
                    "targets": -1,
                    "className": 'text-right',
                    "data": null,
                    "render": function(data, type, full) {
                        var button = '';
                        
                        // View Button - Always visible
                        button += '<button class="btn btn-info btn-sm btnView mr-1" data-id="' + full['idtbl_pieces_type'] + '" ' +
                                  'data-toggle="tooltip" title="View GRN Piece Type"><i class="fas fa-eye"></i></button>';
                        
                        // Edit Button - Only if user has edit permission
                        if(editcheck == 1) {
                            button += '<button class="btn btn-primary btn-sm btnEdit mr-1" data-id="' + full['idtbl_pieces_type'] + '" ' +
                                      'data-toggle="tooltip" title="Edit GRN Piece Type"><i class="fas fa-pen"></i></button>';
                        } else {
                            button += '<button class="btn btn-primary btn-sm mr-1" disabled title="No Edit Permission"><i class="fas fa-pen"></i></button>';
                        }
                        
                        // Status Buttons - Only if user has status permission
                        if(statuscheck == 1) {
                            if(full['status'] == 1){
                                button += '<button class="btn btn-warning btn-sm btnStatus mr-1" data-id="' + full['idtbl_pieces_type'] + '" ' +
                                          'data-type="2" data-toggle="tooltip" title="Deactivate GRN Piece Type"><i class="fas fa-pause"></i></button>';
                            } else if(full['status'] == 2) {
                                button += '<button class="btn btn-success btn-sm btnStatus mr-1" data-id="' + full['idtbl_pieces_type'] + '" ' +
                                          'data-type="1" data-toggle="tooltip" title="Activate GRN Piece Type"><i class="fas fa-play"></i></button>';
                            }
                        } else {
                            if(full['status'] == 1){
                                button += '<button class="btn btn-warning btn-sm mr-1" disabled title="No Status Change Permission"><i class="fas fa-pause"></i></button>';
                            } else if(full['status'] == 2) {
                                button += '<button class="btn btn-success btn-sm mr-1" disabled title="No Status Change Permission"><i class="fas fa-play"></i></button>';
                            }
                        }
                        
                        // Delete Button - Only if user has delete permission
                        if(deletecheck == 1) {
                            button += '<button class="btn btn-danger btn-sm btnDelete" data-id="' + full['idtbl_pieces_type'] + '" ' +
                                      'data-toggle="tooltip" title="Delete GRN Piece Type"><i class="fas fa-trash-alt"></i></button>';
                        } else {
                            button += '<button class="btn btn-danger btn-sm" disabled title="No Delete Permission"><i class="fas fa-trash-alt"></i></button>';
                        }
                        
                        return '<div class="btn-group btn-group-sm">' + button + '</div>';
                    },
                    "width": "15%"
                }
            ],
            "drawCallback": function(settings) {
                $('[data-toggle="tooltip"]').tooltip();
            },
            "language": {
                "processing": "Loading GRN pieces types...",
                "emptyTable": "No GRN pieces types found",
                "zeroRecords": "No matching records found"
            }
        });

        // Form submission
        $('#piecesForm').on('submit', function(e) {
            e.preventDefault();
            
            // Validate dimensions
            var length = parseFloat($('#length').val()) || 0;
            var width = parseFloat($('#width').val()) || 0;
            var height = parseFloat($('#height').val()) || 0;
            
            if(length <= 0 || width <= 0 || height <= 0) {
                Swal.fire({
                    title: 'Invalid Dimensions!',
                    text: 'Please enter valid positive values for Length, Width, and Height.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            var formData = $(this).serialize();
            var isEdit = $('#recordOption').val() == '2';
            
            // Check permissions
            if(isEdit && editcheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to edit GRN piece types.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            } else if(!isEdit && addcheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to add new GRN piece types.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            Swal.fire({
                title: isEdit ? 'Update GRN Piece Type?' : 'Add New GRN Piece Type?',
                html: isEdit ? 
                    '<p>Are you sure you want to update this GRN piece type?</p>' + 
                    '<p><strong>' + $('#piecetypename').val() + '</strong></p>' :
                    '<p>Are you sure you want to add this new GRN piece type?</p>' + 
                    '<p><strong>' + $('#piecetypename').val() + '</strong></p>',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: isEdit ? 'Yes, update!' : 'Yes, add!',
                cancelButtonText: 'Cancel',
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        url: '<?php echo base_url("GrnPieces/Piecesinsertupdate"); ?>',
                        data: formData,
                        dataType: 'json',
                        beforeSend: function() {
                            Swal.fire({
                                title: 'Processing...',
                                text: 'Please wait',
                                allowOutsideClick: false,
                                showConfirmButton: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                }
                            });
                        },
                        success: function(response) {
                            Swal.close();
                            if(response.status == 'success') {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    timer: 2000,
                                    showConfirmButton: false,
                                    willClose: () => {
                                        resetForm();
                                        dataTable.ajax.reload(null, false);
                                    }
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
                                title: 'Server Error!',
                                text: 'An error occurred while processing your request: ' + error,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                }
            });
        });

        // View GRN piece type details
        $('#dataTable tbody').on('click', '.btnView', function() {
            var id = $(this).data('id');
            
            $.ajax({
                type: "POST",
                data: { recordID: id },
                url: '<?php echo base_url("GrnPieces/Piecesedit"); ?>',
                dataType: 'json',
                beforeSend: function() {
                    Swal.fire({
                        title: 'Loading...',
                        text: 'Please wait',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                },
                success: function(response) {
                    Swal.close();
                    if(response.status == 'success') {
                        var dimensionsInFeet = {
                            length: (response.data.length / 12).toFixed(2),
                            width: (response.data.width / 12).toFixed(2),
                            height: (response.data.height / 12).toFixed(2)
                        };
                        
                        Swal.fire({
                            title: 'GRN Piece Type Details',
                            html: `
                                <div class="text-left">
                                    <p><strong>GRN Piece Type Name:</strong> ${response.data.piecetypename && response.data.piecetypename !== '-' ? response.data.piecetypename : '<span class="text-muted font-italic">- No Name -</span>'}</p>
                                    <p><strong>Dimensions (inches):</strong> ${response.data.length}×${response.data.width}×${response.data.height} in</p>
                                    <p><strong>Dimensions (feet):</strong> ${dimensionsInFeet.length}×${dimensionsInFeet.width}×${dimensionsInFeet.height} ft</p>
                                    <p><strong>CFT per Unit:</strong> ${parseFloat(response.data.cft_per_unit).toFixed(4)}</p>
                                    <p><strong>Description:</strong> ${response.data.description && response.data.description !== '-' ? response.data.description : '<span class="text-muted font-italic">- No Description -</span>'}</p>
                                    <p><strong>ID:</strong> ${response.data.id}</p>
                                    <p><strong>Status:</strong> ${response.data.status == 1 ? '<span class="badge badge-success">Active</span>' : response.data.status == 2 ? '<span class="badge badge-warning">Inactive</span>' : '<span class="badge badge-danger">Deleted</span>'}</p>
                                </div>
                            `,
                            icon: 'info',
                            confirmButtonText: 'Close',
                            width: '600px'
                        });
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: response.message,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.close();
                    Swal.fire({
                        title: 'Error!',
                        text: 'An error occurred while loading details: ' + error,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        });

        // Edit GRN piece type
        $('#dataTable tbody').on('click', '.btnEdit', function() {
            var id = $(this).data('id');
            
            // Check edit permission
            if(editcheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to edit GRN piece types.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            $.ajax({
                type: "POST",
                data: { recordID: id },
                url: '<?php echo base_url("GrnPieces/Piecesedit"); ?>',
                dataType: 'json',
                beforeSend: function() {
                    Swal.fire({
                        title: 'Loading...',
                        text: 'Please wait',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                },
                success: function(response) {
                    Swal.close();
                    if(response.status == 'success') {
                        $('#recordID').val(response.data.id);
                        $('#piecetypename').val(response.data.piecetypename && response.data.piecetypename !== '-' ? response.data.piecetypename : ''); 
                        $('#length').val(response.data.length);
                        $('#width').val(response.data.width);
                        $('#height').val(response.data.height);
                        $('#description').val(response.data.description && response.data.description !== '-' ? response.data.description : '');
                        calculateCFT();
                        $('#recordOption').val('2');
                        $('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Update GRN Piece Type');
                        $('#cancelBtn').removeClass('d-none');
                        
                        // Enable fields for editing
                        $('#piecetypename, #length, #width, #height, #description').prop('readonly', false);
                        
                        Swal.fire({
                            title: 'Ready to Edit!',
                            text: 'GRN piece type loaded for editing. Make changes and click Update.',
                            icon: 'info',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: response.message,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.close();
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to load GRN piece type: ' + error,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        });

        // Status change (Activate/Deactivate)
        $('#dataTable tbody').on('click', '.btnStatus', function() {
            var id = $(this).data('id');
            var type = $(this).data('type');
            var actionText = type == 1 ? 'activate' : 'deactivate';
            var actionTitle = type == 1 ? 'Activate' : 'Deactivate';
            var actionIcon = type == 1 ? 'success' : 'warning';
            
            // Check status permission
            if(statuscheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to ' + actionText + ' GRN piece types.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            Swal.fire({
                title: `${actionTitle} GRN Piece Type?`,
                text: `Are you sure you want to ${actionText} this GRN piece type?`,
                icon: actionIcon,
                showCancelButton: true,
                confirmButtonColor: type == 1 ? '#28a745' : '#f59e0b',
                cancelButtonColor: '#d33',
                confirmButtonText: `Yes, ${actionText}!`,
                cancelButtonText: 'Cancel',
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        data: { recordID: id, type: type },
                        url: '<?php echo base_url("GrnPieces/Piecesstatus"); ?>',
                        dataType: 'json',
                        beforeSend: function() {
                            Swal.fire({
                                title: 'Processing...',
                                text: 'Please wait',
                                allowOutsideClick: false,
                                showConfirmButton: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                }
                            });
                        },
                        success: function(response) {
                            Swal.close();
                            if(response.status == 'success') {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    timer: 1500,
                                    showConfirmButton: false,
                                    willClose: () => {
                                        dataTable.ajax.reload(null, false);
                                    }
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
                                text: 'Failed to change status: ' + error,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                }
            });
        });

        // Delete GRN piece type
        $('#dataTable tbody').on('click', '.btnDelete', function() {
            var id = $(this).data('id');
            
            // Check delete permission
            if(deletecheck != 1) {
                Swal.fire({
                    title: 'Permission Denied!',
                    text: 'You do not have permission to delete GRN piece types.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            Swal.fire({
                title: 'Delete GRN Piece Type?',
                html: '<p>Are you sure you want to permanently delete this GRN piece type?</p>' +
                      '<p class="text-danger"><strong>This action cannot be undone!</strong></p>',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, delete!',
                cancelButtonText: 'Cancel',
                allowOutsideClick: false,
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        data: { recordID: id, type: 3 },
                        url: '<?php echo base_url("GrnPieces/Piecesstatus"); ?>',
                        dataType: 'json',
                        beforeSend: function() {
                            Swal.fire({
                                title: 'Deleting...',
                                text: 'Please wait',
                                allowOutsideClick: false,
                                showConfirmButton: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                }
                            });
                        },
                        success: function(response) {
                            Swal.close();
                            if(response.status == 'success') {
                                Swal.fire({
                                    title: response.title,
                                    text: response.message,
                                    icon: response.type,
                                    timer: 1500,
                                    showConfirmButton: false,
                                    willClose: () => {
                                        dataTable.ajax.reload(null, false);
                                    }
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
                                text: 'Failed to delete: ' + error,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                }
            });
        });

        // Cancel button
        $('#cancelBtn').on('click', function() {
            Swal.fire({
                title: 'Cancel Editing?',
                text: 'Are you sure you want to cancel editing? All unsaved changes will be lost.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, cancel!',
                cancelButtonText: 'Continue editing'
            }).then((result) => {
                if (result.isConfirmed) {
                    resetForm();
                    Swal.fire({
                        title: 'Cancelled!',
                        text: 'Editing has been cancelled.',
                        icon: 'info',
                        timer: 1500,
                        showConfirmButton: false
                    });
                }
            });
        });

        function resetForm() {
            $('#piecesForm')[0].reset();
            $('#recordID').val('');
            $('#recordOption').val('1');
            $('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Add GRN Piece Type');
            $('#cancelBtn').addClass('d-none');
            $('#cft_per_unit').val('');
            
            // Set form fields based on add permission
            if(addcheck == 1) {
                $('#piecetypename, #length, #width, #height, #description').prop('readonly', false);
                $('#submitBtn').prop('disabled', false);
            } else {
                $('#piecetypename, #length, #width, #height, #description').prop('readonly', true);
                $('#submitBtn').prop('disabled', true);
            }
        }
        
        // Initial form setup based on permissions
        if(addcheck != 1) {
            $('#piecetypename, #length, #width, #height, #description').prop('readonly', true);
            $('#submitBtn').prop('disabled', true);
        }
        
        // Auto-refresh data every 2 minutes
        setInterval(function() {
            dataTable.ajax.reload(null, false);
        }, 120000);
        
        // Keyboard shortcuts
        $(document).keydown(function(e) {
            // Ctrl + R to refresh table
            if (e.ctrlKey && e.keyCode === 82) {
                e.preventDefault();
                dataTable.ajax.reload(null, false);
                Swal.fire({
                    title: 'Refreshed!',
                    text: 'Table data refreshed.',
                    icon: 'success',
                    timer: 1000,
                    showConfirmButton: false
                });
                return false;
            }
        });
    });
</script>

<style>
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

.btn-group-sm > .btn {
    padding: 0.25rem 0.5rem;
    border-radius: 0.2rem;
    margin: 0 1px;
}

@media (max-width: 768px) {
    #dataTable {
        font-size: 0.75rem;
    }
    
    .btn-group-sm > .btn {
        padding: 0.2rem 0.4rem;
        font-size: 0.7rem;
        margin: 0;
    }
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

/* Form styling */
.form-control[readonly] {
    background-color: #e9ecef;
    opacity: 1;
}

.form-control[disabled] {
    background-color: #e9ecef;
    opacity: 0.7;
}

/* Animation for table rows */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

#dataTable tbody tr {
    animation: fadeIn 0.3s ease-in;
}

/* Loading spinner */
.swal2-popup .swal2-loading {
    border-color: #007bff transparent #007bff transparent;
}
</style>

<?php include "include/footer.php"; ?>
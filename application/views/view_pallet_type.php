<?php 
include "include/header.php";  
include "include/topnavbar.php"; 

// Check if pallettype exists
if (!isset($pallettype) || $pallettype === null) {
    echo '<div class="alert alert-danger">Pallet type not found!</div>';
    include "include/footer.php";
    exit();
}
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
                            <span>View Pallet Type - <?php echo htmlspecialchars($pallettype->pallet_name ?? 'N/A'); ?></span>
                        </h1>
                        <div class="page-header-actions">
                            <span class="small text-muted">
                                <i class="fas fa-id-card"></i> 
                                ID: <?php echo $pallettype->idtbl_pallet_types ?? 'N/A'; ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-body p-2">
                        <!-- Quick Info Cards -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card border-left-primary h-100">
                                    <div class="card-body">
                                        <h6 class="card-title text-muted">Pallet Name</h6>
                                        <h3 class="card-text text-primary font-weight-bold">
                                            <?php echo htmlspecialchars($pallettype->pallet_name ?? 'N/A'); ?>
                                        </h3>
                                        <small class="text-muted">Unique Identifier</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-left-success h-100">
                                    <div class="card-body">
                                        <h6 class="card-title text-muted">Dimensions</h6>
                                        <h3 class="card-text text-success font-weight-bold">
                                            <?php 
                                            $length = $pallettype->length ?? 0;
                                            $width = $pallettype->width ?? 0;
                                            echo htmlspecialchars($length) . '″ × ' . htmlspecialchars($width) . '″';
                                            ?>
                                        </h3>
                                        <small class="text-muted">Length × Width</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-left-info h-100">
                                    <div class="card-body">
                                        <h6 class="card-title text-muted">Created Date</h6>
                                        <h3 class="card-text text-info font-weight-bold">
                                            <?php 
                                            if(isset($pallettype->insertdatetime)) {
                                                echo date('Y-m-d', strtotime($pallettype->insertdatetime));
                                            } else {
                                                echo 'N/A';
                                            }
                                            ?>
                                        </h3>
                                        <small class="text-muted">Date Created</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-left-warning h-100">
                                    <div class="card-body">
                                        <h6 class="card-title text-muted">Status</h6>
                                        <h3 class="card-text">
                                            <?php
                                            $status = $pallettype->status ?? 1;
                                            switch($status) {
                                                case 1: echo '<span class="badge badge-success p-2">✅ Active</span>'; break;
                                                case 2: echo '<span class="badge badge-warning p-2">⚠️ Inactive</span>'; break;
                                                case 3: echo '<span class="badge badge-danger p-2">🗑️ Deleted</span>'; break;
                                                default: echo '<span class="badge badge-secondary p-2">❓ Unknown</span>';
                                            }
                                            ?>
                                        </h3>
                                        <small class="text-muted">Current Status</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Detailed Information -->
                        <div class="row">
                            <div class="col-md-8">
                                <div class="card card-body bg-light">
                                    <h6 class="text-primary mb-3">
                                        <i class="fas fa-info-circle mr-2"></i>PALLET TYPE DETAILS
                                    </h6>
                                    
                                    <table class="table table-sm table-borderless">
                                        <tr>
                                            <td class="small font-weight-bold" style="width: 150px;">Pallet Type ID:</td>
                                            <td class="small font-weight-bold text-primary">
                                                <?php echo $pallettype->idtbl_pallet_types ?? 'N/A'; ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="small font-weight-bold">Pallet Name:</td>
                                            <td class="small">
                                                <?php echo htmlspecialchars($pallettype->pallet_name ?? 'N/A'); ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="small font-weight-bold">Dimensions:</td>
                                            <td class="small">
                                                <div class="d-flex align-items-center">
                                                    <span class="mr-2">
                                                        <?php 
                                                        echo htmlspecialchars($length) . '″ × ' . htmlspecialchars($width) . '″';
                                                        ?>
                                                    </span>
                                                    <span class="badge badge-light">
                                                        <i class="fas fa-ruler-combined mr-1"></i>
                                                        <?php 
                                                        // Calculate area in square inches
                                                        $area_sq_in = $length * $width;
                                                        echo number_format($area_sq_in, 2) . ' sq in';
                                                        ?>
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="small font-weight-bold">Created Date:</td>
                                            <td class="small">
                                                <?php 
                                                if(isset($pallettype->insertdatetime)) {
                                                    echo date('Y-m-d H:i:s', strtotime($pallettype->insertdatetime));
                                                } else {
                                                    echo 'N/A';
                                                }
                                                ?>
                                            </td>
                                        </tr>
                                        <?php if(isset($pallettype->updatedatetime) && $pallettype->updatedatetime != $pallettype->insertdatetime): ?>
                                        <tr>
                                            <td class="small font-weight-bold">Last Updated:</td>
                                            <td class="small">
                                                <?php echo date('Y-m-d H:i:s', strtotime($pallettype->updatedatetime)); ?>
                                            </td>
                                        </tr>
                                        <?php endif; ?>
                                        <tr>
                                            <td class="small font-weight-bold">Status:</td>
                                            <td class="small">
                                                <?php
                                                switch($status) {
                                                    case 1: 
                                                        echo '<span class="badge badge-success">✅ Active - Can be used for new pallets</span>';
                                                        break;
                                                    case 2: 
                                                        echo '<span class="badge badge-warning">⚠️ Inactive - Not available for new pallets</span>';
                                                        break;
                                                    case 3: 
                                                        echo '<span class="badge badge-danger">🗑️ Deleted - Removed from system</span>';
                                                        break;
                                                    default: 
                                                        echo '<span class="badge badge-secondary">❓ Unknown Status</span>';
                                                }
                                                ?>
                                            </td>
                                        </tr>
                                    </table>
                                    
                                    <?php if(!empty($pallettype->description)): ?>
                                    <div class="mt-3">
                                        <h6 class="text-primary mb-2">
                                            <i class="fas fa-align-left mr-2"></i>Description
                                        </h6>
                                        <div class="alert alert-light small">
                                            <?php echo nl2br(htmlspecialchars($pallettype->description)); ?>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <!-- Usage Statistics (if available) -->
                                    <div class="mt-3">
                                        <h6 class="text-primary mb-2">
                                            <i class="fas fa-chart-bar mr-2"></i>Usage Information
                                        </h6>
                                        <div class="alert alert-info small">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <i class="fas fa-boxes mr-2"></i>
                                                    <strong>Used in Pallets:</strong> 
                                                    <?php 
                                                    // Get count of pallets using this type
                                                    $this->db->where('pallet_type_id', $pallettype->idtbl_pallet_types);
                                                    $this->db->where('status !=', 3); // Not deleted
                                                    $pallets_count = $this->db->count_all_results('tbl_pallet_master');
                                                    echo $pallets_count;
                                                    ?>
                                                </div>
                                                <div class="col-md-6">
                                                    <i class="fas fa-cube mr-2"></i>
                                                    <strong>Last Used:</strong> 
                                                    <?php 
                                                    $this->db->select('MAX(insertdatetime) as last_used');
                                                    $this->db->where('pallet_type_id', $pallettype->idtbl_pallet_types);
                                                    $this->db->where('status !=', 3);
                                                    $last_used_query = $this->db->get('tbl_pallet_master');
                                                    $last_used = $last_used_query->row()->last_used;
                                                    
                                                    if($last_used) {
                                                        echo date('Y-m-d', strtotime($last_used));
                                                    } else {
                                                        echo 'Never used';
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="card card-body bg-light h-100">
                                    <h6 class="text-primary mb-3">
                                        <i class="fas fa-tools mr-2"></i>ACTIONS
                                    </h6>
                                    
                                    <div class="text-center">
                                        <!-- Edit Button -->
                                        <a href="<?php echo base_url(); ?>Pallet/Editpallettype/<?php echo $pallettype->idtbl_pallet_types; ?>" 
                                           class="btn btn-warning btn-block mb-3">
                                            <i class="fas fa-edit mr-2"></i> Edit Pallet Type
                                        </a>
                                        
                                        <!-- Status Toggle Button -->
                                        <?php if($status == 1): ?>
                                        <button type="button" class="btn btn-secondary btn-block mb-3" 
                                                onclick="toggleStatus(<?php echo $pallettype->idtbl_pallet_types; ?>, 2)">
                                            <i class="fas fa-ban mr-2"></i> Deactivate
                                        </button>
                                        <?php elseif($status == 2): ?>
                                        <button type="button" class="btn btn-success btn-block mb-3" 
                                                onclick="toggleStatus(<?php echo $pallettype->idtbl_pallet_types; ?>, 1)">
                                            <i class="fas fa-check mr-2"></i> Activate
                                        </button>
                                        <?php endif; ?>
                                        
                                        <!-- Delete Button (only if not in use) -->
                                        <?php if($pallets_count == 0 && $status != 3): ?>
                                        <button type="button" class="btn btn-danger btn-block mb-3" 
                                                onclick="confirmDelete(<?php echo $pallettype->idtbl_pallet_types; ?>)">
                                            <i class="fas fa-trash mr-2"></i> Delete Permanently
                                        </button>
                                        <?php endif; ?>
                                        
                                        <!-- Back Button -->
                                        <a href="<?php echo base_url(); ?>Pallet/Pallettypes" 
                                           class="btn btn-outline-secondary btn-block mb-3">
                                            <i class="fas fa-arrow-left mr-2"></i> Back to List
                                        </a>
                                        
                                        <!-- Print Button -->
                                        <button type="button" class="btn btn-info btn-block" onclick="printDetails()">
                                            <i class="fas fa-print mr-2"></i> Print Details
                                        </button>
                                    </div>
                                    
                                    <!-- Quick Info -->
                                    <div class="mt-4">
                                        <h6 class="text-primary mb-2">
                                            <i class="fas fa-lightbulb mr-2"></i>Quick Tips
                                        </h6>
                                        <ul class="list-unstyled small">
                                            <li class="mb-2">
                                                <i class="fas fa-info-circle text-info mr-2"></i>
                                                Pallet types define the standard dimensions for pallets.
                                            </li>
                                            <li class="mb-2">
                                                <i class="fas fa-exclamation-triangle text-warning mr-2"></i>
                                                Cannot delete types that are in use by existing pallets.
                                            </li>
                                            <li class="mb-2">
                                                <i class="fas fa-sync-alt text-primary mr-2"></i>
                                                Inactive types won't appear in dropdowns when building new pallets.
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Specifications Table -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0 text-primary">
                                            <i class="fas fa-ruler mr-2"></i>SPECIFICATIONS
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-bordered table-sm">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th class="small font-weight-bold">Dimension</th>
                                                    <th class="small font-weight-bold">Value (Inches)</th>
                                                    <th class="small font-weight-bold">Value (Feet)</th>
                                                    <th class="small font-weight-bold">Value (CM)</th>
                                                    <th class="small font-weight-bold">Description</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="small font-weight-bold">Length</td>
                                                    <td class="small"><?php echo number_format($length, 2); ?>″</td>
                                                    <td class="small"><?php echo number_format($length / 12, 2); ?> ft</td>
                                                    <td class="small"><?php echo number_format($length * 2.54, 2); ?> cm</td>
                                                    <td class="small">Length of the pallet</td>
                                                </tr>
                                                <tr>
                                                    <td class="small font-weight-bold">Width</td>
                                                    <td class="small"><?php echo number_format($width, 2); ?>″</td>
                                                    <td class="small"><?php echo number_format($width / 12, 2); ?> ft</td>
                                                    <td class="small"><?php echo number_format($width * 2.54, 2); ?> cm</td>
                                                    <td class="small">Width of the pallet</td>
                                                </tr>
                                                <tr>
                                                    <td class="small font-weight-bold">Area</td>
                                                    <td class="small"><?php echo number_format($length * $width, 2); ?> sq in</td>
                                                    <td class="small"><?php echo number_format(($length * $width) / 144, 4); ?> sq ft</td>
                                                    <td class="small"><?php echo number_format(($length * $width) * 6.4516, 2); ?> sq cm</td>
                                                    <td class="small">Surface area of the pallet</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Creation Timeline -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0 text-primary">
                                            <i class="fas fa-history mr-2"></i>TIMELINE
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="timeline">
                                            <div class="timeline-item">
                                                <div class="timeline-marker bg-primary"></div>
                                                <div class="timeline-content">
                                                    <h6 class="small font-weight-bold">Created</h6>
                                                    <p class="small text-muted mb-0">
                                                        <i class="fas fa-calendar-alt mr-1"></i>
                                                        <?php echo date('F j, Y, g:i a', strtotime($pallettype->insertdatetime)); ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <?php if(isset($pallettype->updatedatetime) && $pallettype->updatedatetime != $pallettype->insertdatetime): ?>
                                            <div class="timeline-item">
                                                <div class="timeline-marker bg-success"></div>
                                                <div class="timeline-content">
                                                    <h6 class="small font-weight-bold">Last Updated</h6>
                                                    <p class="small text-muted mb-0">
                                                        <i class="fas fa-sync-alt mr-1"></i>
                                                        <?php echo date('F j, Y, g:i a', strtotime($pallettype->updatedatetime)); ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                            <?php if($pallets_count > 0): ?>
                                            <div class="timeline-item">
                                                <div class="timeline-marker bg-info"></div>
                                                <div class="timeline-content">
                                                    <h6 class="small font-weight-bold">First Used</h6>
                                                    <p class="small text-muted mb-0">
                                                        <i class="fas fa-box-open mr-1"></i>
                                                        In <?php echo $pallets_count; ?> pallet(s)
                                                    </p>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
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

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Print function
function printDetails() {
    const printContent = `
        <html>
        <head>
            <title>Pallet Type Details - <?php echo htmlspecialchars($pallettype->pallet_name); ?></title>
            <style>
                body { 
                    font-family: Arial, sans-serif; 
                    margin: 20px; 
                    font-size: 12px;
                }
                .header { 
                    text-align: center; 
                    margin-bottom: 20px; 
                    border-bottom: 2px solid #000; 
                    padding-bottom: 10px; 
                }
                table { 
                    width: 100%; 
                    border-collapse: collapse; 
                    margin-bottom: 15px; 
                }
                th, td { 
                    border: 1px solid #000; 
                    padding: 8px; 
                    text-align: left; 
                }
                th { 
                    background-color: #f0f0f0; 
                }
                .text-right { 
                    text-align: right; 
                }
                .text-center { 
                    text-align: center; 
                }
                .text-primary { 
                    color: #007bff; 
                    font-weight: bold;
                }
                .summary { 
                    margin-top: 20px; 
                    padding-top: 10px; 
                    border-top: 2px solid #000; 
                }
                .specs-table { 
                    margin-top: 15px; 
                }
                @page {
                    margin: 10mm;
                }
            </style>
        </head>
        <body>
            <div class="header">
                <h2>PALLET TYPE DETAILS</h2>
                <h3>Pallet Type: <?php echo htmlspecialchars($pallettype->pallet_name); ?></h3>
                <p>Generated on: <?php echo date('Y-m-d H:i:s'); ?></p>
            </div>
            
            <div>
                <h4>Basic Information</h4>
                <table>
                    <tr>
                        <td style="width: 30%; font-weight: bold;">Pallet Type ID:</td>
                        <td><?php echo $pallettype->idtbl_pallet_types; ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Pallet Name:</td>
                        <td><?php echo htmlspecialchars($pallettype->pallet_name); ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Status:</td>
                        <td>
                            <?php
                            switch($pallettype->status) {
                                case 1: echo '✅ Active'; break;
                                case 2: echo '⚠️ Inactive'; break;
                                case 3: echo '🗑️ Deleted'; break;
                                default: echo 'Unknown';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Created Date:</td>
                        <td><?php echo date('Y-m-d H:i:s', strtotime($pallettype->insertdatetime)); ?></td>
                    </tr>
                </table>
            </div>
            
            <div class="specs-table">
                <h4>Dimensions & Specifications</h4>
                <table>
                    <thead>
                        <tr>
                            <th>Dimension</th>
                            <th>Inches</th>
                            <th>Feet</th>
                            <th>Centimeters</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Length</td>
                            <td class="text-right"><?php echo number_format($pallettype->length, 2); ?>″</td>
                            <td class="text-right"><?php echo number_format($pallettype->length / 12, 2); ?> ft</td>
                            <td class="text-right"><?php echo number_format($pallettype->length * 2.54, 2); ?> cm</td>
                        </tr>
                        <tr>
                            <td>Width</td>
                            <td class="text-right"><?php echo number_format($pallettype->width, 2); ?>″</td>
                            <td class="text-right"><?php echo number_format($pallettype->width / 12, 2); ?> ft</td>
                            <td class="text-right"><?php echo number_format($pallettype->width * 2.54, 2); ?> cm</td>
                        </tr>
                        <tr>
                            <td>Area</td>
                            <td class="text-right"><?php echo number_format($pallettype->length * $pallettype->width, 2); ?> sq in</td>
                            <td class="text-right"><?php echo number_format(($pallettype->length * $pallettype->width) / 144, 4); ?> sq ft</td>
                            <td class="text-right"><?php echo number_format(($pallettype->length * $pallettype->width) * 6.4516, 2); ?> sq cm</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <?php if(!empty($pallettype->description)): ?>
            <div>
                <h4>Description</h4>
                <div style="border: 1px solid #ccc; padding: 10px; background-color: #f9f9f9;">
                    <?php echo nl2br(htmlspecialchars($pallettype->description)); ?>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="summary">
                <h4>Usage Information</h4>
                <p><strong>Used in Pallets:</strong> <?php echo $pallets_count; ?></p>
                <p><strong>Last Used:</strong> 
                    <?php 
                    if($last_used) {
                        echo date('Y-m-d', strtotime($last_used));
                    } else {
                        echo 'Never used';
                    }
                    ?>
                </p>
            </div>
            
            <div style="margin-top: 20px; font-size: 10px; color: #666; text-align: center;">
                <p>Generated by Wood Invoice System | <?php echo date('Y-m-d H:i:s'); ?></p>
                <p>Pallet Type ID: <?php echo $pallettype->idtbl_pallet_types; ?></p>
            </div>
        </body>
        </html>
    `;
    
    const printWindow = window.open('', '_blank', 'width=900,height=600');
    printWindow.document.write(printContent);
    printWindow.document.close();
    
    setTimeout(() => {
        printWindow.print();
        setTimeout(() => {
            printWindow.close();
        }, 500);
    }, 500);
}

// Toggle status function
function toggleStatus(palletTypeId, newStatus) {
    const statusText = newStatus == 1 ? 'activate' : 'deactivate';
    
    Swal.fire({
        title: `${statusText.toUpperCase()} Pallet Type?`,
        html: `
            <div class="text-left">
                <p>Are you sure you want to <strong>${statusText}</strong> this pallet type?</p>
                <p><strong>Pallet Type:</strong> <?php echo htmlspecialchars($pallettype->pallet_name); ?></p>
                <p><strong>Current Status:</strong> 
                    <?php
                    switch($pallettype->status) {
                        case 1: echo '✅ Active'; break;
                        case 2: echo '⚠️ Inactive'; break;
                        default: echo 'Unknown';
                    }
                    ?>
                </p>
                <p><strong>New Status:</strong> ${newStatus == 1 ? '✅ Active' : '⚠️ Inactive'}</p>
                <div class="alert alert-info mt-2">
                    <i class="fas fa-info-circle"></i> 
                    ${newStatus == 2 ? 'Inactive pallet types won\'t appear in dropdowns when building new pallets.' : 'Active pallet types will be available for new pallets.'}
                </div>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: newStatus == 1 ? '#28a745' : '#ffc107',
        cancelButtonColor: '#6c757d',
        confirmButtonText: `Yes, ${statusText} it!`,
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading state
            Swal.fire({
                title: 'Updating...',
                text: 'Please wait while we update the status',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            $.ajax({
                url: '<?php echo base_url(); ?>Pallet/Updatepalletstatus/' + palletTypeId + '/' + newStatus,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            title: 'Success! ✅',
                            html: `
                                <div class="text-left">
                                    <p><strong>Status updated successfully!</strong></p>
                                    <p><strong>Pallet Type:</strong> <?php echo htmlspecialchars($pallettype->pallet_name); ?></p>
                                    <p><strong>New Status:</strong> ${newStatus == 1 ? '✅ Active' : '⚠️ Inactive'}</p>
                                    <div class="alert alert-success mt-2">
                                        <i class="fas fa-check-circle"></i> 
                                        Pallet type has been ${statusText}d.
                                    </div>
                                </div>
                            `,
                            icon: 'success',
                            confirmButtonText: 'Refresh Page',
                            confirmButtonColor: '#3085d6'
                        }).then((result) => {
                            location.reload();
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
                    Swal.fire({
                        title: 'Server Error!',
                        text: 'Unable to update status. Please try again.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        }
    });
}

// Delete confirmation
function confirmDelete(palletTypeId) {
    Swal.fire({
        title: 'Delete Pallet Type?',
        html: `
            <div class="text-left">
                <p><strong>Pallet Type:</strong> <?php echo htmlspecialchars($pallettype->pallet_name); ?></p>
                <p><strong>Dimensions:</strong> <?php echo htmlspecialchars($pallettype->length); ?>″ × <?php echo htmlspecialchars($pallettype->width); ?>″</p>
                <p><strong>Created:</strong> <?php echo date('Y-m-d', strtotime($pallettype->insertdatetime)); ?></p>
                <div class="alert alert-danger mt-3">
                    <i class="fas fa-exclamation-triangle"></i> 
                    <strong>Warning:</strong> This action cannot be undone! The pallet type will be permanently deleted.
                </div>
                <div class="alert alert-warning mt-2">
                    <i class="fas fa-info-circle"></i> 
                    <strong>Note:</strong> This pallet type is not used in any pallets, so it can be safely deleted.
                </div>
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, Delete Permanently',
        cancelButtonText: 'Cancel',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading state
            Swal.fire({
                title: 'Deleting...',
                text: 'Please wait while we delete the pallet type',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            $.ajax({
                url: '<?php echo base_url(); ?>Pallet/Deletepallettype/' + palletTypeId,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            title: 'Deleted Successfully! ✅',
                            html: `
                                <div class="text-left">
                                    <p><strong>Pallet type deleted successfully!</strong></p>
                                    <p><strong>Deleted Pallet Type:</strong> <?php echo htmlspecialchars($pallettype->pallet_name); ?></p>
                                    <div class="alert alert-success mt-2">
                                        <i class="fas fa-check-circle"></i> 
                                        Pallet type has been removed from the system.
                                    </div>
                                </div>
                            `,
                            icon: 'success',
                            confirmButtonText: 'Back to Pallet Types',
                            confirmButtonColor: '#3085d6'
                        }).then((result) => {
                            window.location.href = '<?php echo base_url(); ?>Pallet/Pallettypes';
                        });
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            html: `
                                <div class="text-left">
                                    <p><strong>Failed to delete pallet type!</strong></p>
                                    <p>${response.message}</p>
                                    <div class="alert alert-danger mt-2">
                                        <i class="fas fa-exclamation-circle"></i> 
                                        ${response.message.includes('used in existing pallets') ? 
                                            'Cannot delete pallet types that are being used in existing pallets.' : 
                                            'Please try again or contact support.'}
                                    </div>
                                </div>
                            `,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        title: 'Server Error!',
                        text: 'Unable to delete pallet type. Please try again.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        }
    });
}

// Auto print if print parameter exists
$(document).ready(function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('print') === 'true') {
        setTimeout(() => {
            printDetails();
        }, 1000);
    }
});
</script>

<style>
.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.border-left-primary {
    border-left: 4px solid #007bff !important;
}

.border-left-success {
    border-left: 4px solid #28a745 !important;
}

.border-left-info {
    border-left: 4px solid #17a2b8 !important;
}

.border-left-warning {
    border-left: 4px solid #ffc107 !important;
}

.card-title {
    font-size: 0.9rem;
    color: #6c757d;
}

.card-text {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
}

.table-borderless td {
    border: none !important;
    padding: 0.3rem 0;
}

.table-sm th, .table-sm td {
    padding: 0.4rem;
}

.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -30px;
    top: 0;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background-color: #007bff;
}

.timeline-content {
    padding: 5px 0;
}

.badge {
    font-size: 0.85em;
    padding: 0.4em 0.8em;
}

.btn-block {
    margin-bottom: 8px;
}

.alert-light {
    background-color: #f8f9fa;
    border-color: #e9ecef;
}

.list-unstyled li {
    padding: 3px 0;
}

@media (max-width: 768px) {
    .card-text {
        font-size: 1.2rem;
    }
    
    .btn {
        margin-bottom: 5px;
    }
    
    .timeline {
        padding-left: 20px;
    }
    
    .timeline-marker {
        left: -20px;
        width: 15px;
        height: 15px;
    }
}

@media print {
    .page-header, .btn, #layoutSidenav_nav, #footerbar, .card-header.bg-light { 
        display: none !important; 
    }
    
    .card { 
        border: none !important; 
        box-shadow: none !important; 
        margin-bottom: 10px !important;
    }
    
    #layoutSidenav_content {
        margin-left: 0 !important;
        padding: 0 !important;
    }
    
    body {
        background: white !important;
        color: black !important;
        font-size: 11px !important;
    }
    
    .card-body {
        padding: 5px !important;
    }
}

/* Animation for loading */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.card {
    animation: fadeIn 0.3s ease-out;
}

/* Highlight important values */
.highlight {
    background-color: #fff3cd;
    border-left: 4px solid #ffc107;
    padding: 0.5rem;
    margin-bottom: 1rem;
}

/* Better table spacing */
.table-sm td, .table-sm th {
    padding: 0.4rem 0.5rem;
}

/* Status badges */
.badge-success {
    background-color: #28a745;
}

.badge-warning {
    background-color: #ffc107;
    color: #212529;
}

.badge-danger {
    background-color: #dc3545;
}

.badge-info {
    background-color: #17a2b8;
}

/* Responsive adjustments */
@media (max-width: 576px) {
    .col-md-3, .col-md-4, .col-md-8 {
        margin-bottom: 1rem;
    }
    
    .d-flex {
        flex-direction: column;
    }
    
    .badge {
        margin-top: 5px;
    }
}
</style>

<?php include "include/footer.php"; ?>
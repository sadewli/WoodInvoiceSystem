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
                            <span>View Pallet Details</span>
                        </h1>
                        <div class="page-header-actions">
                            <span class="small text-muted">
                                <i class="fas fa-hashtag"></i> 
                                <?php echo htmlspecialchars($pallettdata->pallet_id ?? 'N/A'); ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-body p-2">
                        <?php if(!isset($pallettdata) || empty($pallettdata)): ?>
                        <!-- ERROR STATE -->
                        <div class="text-center py-5">
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                                <h4>Error Loading Pallet Details</h4>
                                <p class="mb-0">Unable to load pallet information. The pallet may not exist or has been deleted.</p>
                            </div>
                            <a href="<?php echo base_url(); ?>Pallet/Builtpallets" class="btn btn-primary mt-3">
                                <i class="fas fa-arrow-left"></i> Back to Pallets List
                            </a>
                        </div>
                        <?php else: ?>
                        <!-- SUCCESS STATE -->
                        
                        <!-- Pallet Header -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="text-primary mb-0">
                                        <i class="fas fa-pallet mr-2"></i>
                                        Pallet: <span class="font-weight-bold"><?php echo htmlspecialchars($pallettdata->pallet_id ?? 'N/A'); ?></span>
                                    </h5>
                                    <div>
                                        <span class="badge badge-info mr-2">
                                            <i class="fas fa-calendar-alt mr-1"></i>
                                            <?php echo isset($pallettdata->pallet_date) ? date('Y-m-d', strtotime($pallettdata->pallet_date)) : 'N/A'; ?>
                                        </span>
                                        <span class="badge badge-success">
                                            <i class="fas fa-box mr-1"></i>
                                            <?php echo htmlspecialchars($pallettdata->pallet_name ?? 'N/A'); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Quick Summary -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card border-left-primary h-100">
                                    <div class="card-body">
                                        <h6 class="card-title text-muted">Total CFT</h6>
                                        <h3 class="card-text text-primary font-weight-bold">
                                            <?php echo number_format($pallettdata->total_cft ?? 0, 4); ?>
                                        </h3>
                                        <small class="text-muted">Cubic Feet</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-left-success h-100">
                                    <div class="card-body">
                                        <h6 class="card-title text-muted">Total Length</h6>
                                        <h3 class="card-text text-success font-weight-bold">
                                            <?php echo number_format($pallettdata->total_length_feet ?? 0, 4); ?>
                                        </h3>
                                        <small class="text-muted">Feet</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-left-info h-100">
                                    <div class="card-body">
                                        <h6 class="card-title text-muted">Dimensions</h6>
                                        <h3 class="card-text text-info font-weight-bold">
                                            <?php 
                                            $pallet_length = $pallettdata->pallet_length ?? 0;
                                            $pallet_width = $pallettdata->pallet_width ?? 0;
                                            echo htmlspecialchars($pallet_length) . '″ × ' . htmlspecialchars($pallet_width) . '″';
                                            ?>
                                        </h3>
                                        <small class="text-muted">Length × Width</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-left-warning h-100">
                                    <div class="card-body">
                                        <h6 class="card-title text-muted">Status</h6>
                                        <h3 class="card-text">
                                            <?php
                                            $status = $pallettdata->status ?? 1;
                                            switch($status) {
                                                case 1: echo '<span class="badge badge-success">Active</span>'; break;
                                                case 2: echo '<span class="badge badge-warning">Inactive</span>'; break;
                                                case 3: echo '<span class="badge badge-danger">Deleted</span>'; break;
                                                case 4: echo '<span class="badge badge-info">Dispatched</span>'; break;
                                                default: echo '<span class="badge badge-secondary">Unknown</span>';
                                            }
                                            ?>
                                        </h3>
                                        <small class="text-muted">Current Status</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Detailed Information -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card card-body bg-light">
                                    <h6 class="text-primary mb-3">
                                        <i class="fas fa-info-circle mr-2"></i>PALLET INFORMATION
                                    </h6>
                                    <table class="table table-sm table-borderless">
                                        <tr>
                                            <td class="small font-weight-bold" style="width: 120px;">Pallet ID:</td>
                                            <td class="small font-weight-bold text-primary"><?php echo htmlspecialchars($pallettdata->pallet_id ?? 'N/A'); ?></td>
                                        </tr>
                                        <tr>
                                            <td class="small font-weight-bold">Pallet Type:</td>
                                            <td class="small"><?php echo htmlspecialchars($pallettdata->pallet_name ?? 'N/A'); ?></td>
                                        </tr>
                                        <tr>
                                            <td class="small font-weight-bold">Pallet Date:</td>
                                            <td class="small"><?php echo isset($pallettdata->pallet_date) ? date('Y-m-d', strtotime($pallettdata->pallet_date)) : 'N/A'; ?></td>
                                        </tr>
                                        <tr>
                                            <td class="small font-weight-bold">Pallet Dimensions:</td>
                                            <td class="small">
                                                <?php 
                                                $pallet_length = $pallettdata->pallet_length ?? 0;
                                                $pallet_width = $pallettdata->pallet_width ?? 0;
                                                echo htmlspecialchars($pallet_length) . '″ × ' . htmlspecialchars($pallet_width) . '″';
                                                ?>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card card-body bg-light">
                                    <h6 class="text-primary mb-3">
                                        <i class="fas fa-calculator mr-2"></i>CALCULATION SUMMARY
                                    </h6>
                                    <table class="table table-sm table-borderless">
                                        <tr>
                                            <td class="small font-weight-bold" style="width: 120px;">Total CFT:</td>
                                            <td class="small font-weight-bold text-success">
                                                <?php 
                                                $total_cft = $pallettdata->total_cft ?? 0;
                                                echo number_format($total_cft, 4) . ' CFT';
                                                ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="small font-weight-bold">Total Length:</td>
                                            <td class="small font-weight-bold">
                                                <?php 
                                                $total_length_inches = $pallettdata->total_length_inches ?? 0;
                                                $total_length_feet = $pallettdata->total_length_feet ?? 0;
                                                echo number_format($total_length_inches, 4) . ' inches<br>';
                                                echo '<small class="text-muted">' . number_format($total_length_feet, 4) . ' feet</small>';
                                                ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="small font-weight-bold">Created Date:</td>
                                            <td class="small">
                                                <?php 
                                                if(isset($pallettdata->insertdatetime)) {
                                                    echo date('Y-m-d H:i:s', strtotime($pallettdata->insertdatetime));
                                                } else {
                                                    echo 'N/A';
                                                }
                                                ?>
                                            </td>
                                        </tr>
                                        <?php if(isset($pallettdata->updatedatetime) && !empty($pallettdata->updatedatetime)): ?>
                                        <tr>
                                            <td class="small font-weight-bold">Last Updated:</td>
                                            <td class="small"><?php echo date('Y-m-d H:i:s', strtotime($pallettdata->updatedatetime)); ?></td>
                                        </tr>
                                        <?php endif; ?>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Pallet Items -->
                        <div class="mt-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="text-primary mb-0">
                                    <i class="fas fa-cubes mr-2"></i>PALLET COMPONENTS
                                </h6>
                                <span class="badge badge-info">
                                    <?php 
                                    $itemCount = isset($palletitems) && $palletitems->num_rows() > 0 ? $palletitems->num_rows() : 0;
                                    $totalQty = 0;
                                    if(isset($palletitems)) {
                                        foreach($palletitems->result() as $item) {
                                            $totalQty += $item->quantity ?? 0;
                                        }
                                    }
                                    echo $itemCount . ' item(s) | ' . $totalQty . ' pieces total';
                                    ?>
                                </span>
                            </div>
                            
                            <?php if(isset($palletitems) && $palletitems->num_rows() > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-sm">
                                    <thead class="thead-light">
                                        <tr>
                                            <th class="text-center small font-weight-bold">#</th>
                                            <th class="small font-weight-bold">Piece Type</th>
                                            <th class="small font-weight-bold">Piece Dimensions (Size)</th>
                                            <th class="text-right small font-weight-bold">Width (in)</th>
                                            <th class="text-right small font-weight-bold">Height (in)</th>
                                            <th class="text-right small font-weight-bold">Length (in)</th>
                                            <th class="text-center small font-weight-bold">Qty</th>
                                            <th class="text-right small font-weight-bold">CFT/Unit</th>
                                            <th class="text-right small font-weight-bold">Total CFT</th>
                                            <th class="text-right small font-weight-bold">Total Length</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $counter = 1;
                                        $totalCFT = 0;
                                        $totalLengthInches = 0;
                                        $totalQty = 0;
                                        
                                        foreach($palletitems->result() as $item): 
                                            $item_cft = $item->total_cft ?? 0;
                                            $item_length = $item->total_length_inches ?? 0;
                                            $item_qty = $item->quantity ?? 0;
                                            
                                            $totalCFT += $item_cft;
                                            $totalLengthInches += $item_length;
                                            $totalQty += $item_qty;
                                            
                                            // Get piece size - IMPORTANT FIX: Correctly display piece_size
                                            $piece_size = $item->piece_size;
                                            if (empty($piece_size) || $piece_size == '') {
                                                // If piece_size is empty, generate from dimensions
                                                $piece_size = $item->width . '″×' . $item->height . '″×' . $item->length . '″';
                                            }
                                        ?>
                                        <tr>
                                            <td class="text-center small align-middle"><?php echo $counter++; ?></td>
                                            <td class="small align-middle">
                                                <?php 
                                                $piece_name = isset($item->piece_type_name) && !empty($item->piece_type_name) 
                                                    ? $item->piece_type_name 
                                                    : 'Standard Piece';
                                                echo htmlspecialchars($piece_name);
                                                ?>
                                            </td>
                                            <td class="small align-middle font-weight-bold text-primary">
                                                <?php echo htmlspecialchars($piece_size); ?>
                                            </td>
                                            <td class="text-right small align-middle"><?php echo number_format($item->width ?? 0, 2); ?>″</td>
                                            <td class="text-right small align-middle"><?php echo number_format($item->height ?? 0, 2); ?>″</td>
                                            <td class="text-right small align-middle"><?php echo number_format($item->length ?? 0, 2); ?>″</td>
                                            <td class="text-center small align-middle"><?php echo $item_qty; ?></td>
                                            <td class="text-right small align-middle"><?php echo number_format($item->cft_per_unit ?? 0, 4); ?></td>
                                            <td class="text-right small align-middle font-weight-bold text-success">
                                                <?php echo number_format($item_cft, 4); ?>
                                            </td>
                                            <td class="text-right small align-middle">
                                                <?php echo number_format($item_length, 4); ?> in
                                                <br>
                                                <small class="text-muted">(<?php echo number_format($item_length / 12, 4); ?> ft)</small>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot class="thead-light">
                                        <tr>
                                            <th colspan="6" class="text-right font-weight-bold small">TOTALS:</th>
                                            <th class="text-center font-weight-bold small"><?php echo $totalQty; ?></th>
                                            <th class="text-right font-weight-bold small">-</th>
                                            <th class="text-right font-weight-bold small text-success">
                                                <?php echo number_format($totalCFT, 4); ?> CFT
                                            </th>
                                            <th class="text-right font-weight-bold small">
                                                <?php echo number_format($totalLengthInches, 4); ?> in
                                                <br>
                                                <small class="text-muted">(<?php echo number_format($totalLengthInches / 12, 4); ?> ft)</small>
                                            </th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            
                            <!-- Verification Summary -->
                            <div class="row mt-4">
                                <div class="col-md-8 offset-md-2">
                                    <div class="card card-body bg-light">
                                        <h6 class="text-primary mb-3">
                                            <i class="fas fa-check-circle mr-2"></i>VERIFICATION SUMMARY
                                        </h6>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td class="small font-weight-bold">Pallet Master Total CFT:</td>
                                                <td class="small text-right font-weight-bold text-primary">
                                                    <?php echo number_format($total_cft, 4); ?> CFT
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="small font-weight-bold">Items Calculated Total CFT:</td>
                                                <td class="small text-right font-weight-bold">
                                                    <?php echo number_format($totalCFT, 4); ?> CFT
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="small font-weight-bold">Items Total Length:</td>
                                                <td class="small text-right">
                                                    <?php echo number_format($totalLengthInches, 4); ?> inches
                                                </td>
                                            </tr>
                                            <tr class="border-top">
                                                <td class="small font-weight-bold">Verification Status:</td>
                                                <td class="small text-right">
                                                    <?php
                                                    $cftDifference = abs($total_cft - $totalCFT);
                                                    if($cftDifference < 0.0001) {
                                                        echo '<span class="text-success"><i class="fas fa-check-circle"></i> Data Verified ✓ Perfect Match</span>';
                                                    } elseif($cftDifference < 0.001) {
                                                        echo '<span class="text-success"><i class="fas fa-check-circle"></i> Data Verified ✓ Minor Rounding</span>';
                                                    } else {
                                                        echo '<span class="text-warning"><i class="fas fa-exclamation-triangle"></i> Small Difference: ' . number_format($cftDifference, 4) . ' CFT</span>';
                                                    }
                                                    ?>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            
                            <?php else: ?>
                            <div class="alert alert-info text-center py-4">
                                <i class="fas fa-info-circle fa-2x mb-3"></i>
                                <h5>No Components Found</h5>
                                <p class="mb-0">This pallet doesn't have any components added yet.</p>
                            </div>
                            <?php endif; ?>
                        </div>

                        <!-- Action Buttons -->
                        <div class="text-center mt-4 pt-3 border-top">
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="<?php echo base_url(); ?>Pallet/Editpallet/<?php echo $pallettdata->idtbl_pallet_master ?? ''; ?>" 
                                   class="btn btn-warning btn-sm mr-2">
                                    <i class="fas fa-edit"></i> Edit Pallet
                                </a>
                                <a href="<?php echo base_url(); ?>Pallet/Builtpallets" 
                                   class="btn btn-secondary btn-sm mr-2">
                                    <i class="fas fa-arrow-left"></i> Back to List
                                </a>
                                <button onclick="printPallet()" 
                                        class="btn btn-primary btn-sm mr-2">
                                    <i class="fas fa-print"></i> Print Details
                                </button>
                                <button onclick="confirmDelete()" 
                                        class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i> Delete Pallet
                                </button>
                            </div>
                        </div>
                        <?php endif; ?>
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
// Print function with improved formatting
function printPallet() {
    const printContent = `
        <html>
        <head>
            <title>Pallet Details - <?php echo htmlspecialchars($pallettdata->pallet_id ?? ''); ?></title>
            <style>
                body { 
                    font-family: Arial, sans-serif; 
                    margin: 15px;
                    font-size: 12px;
                }
                .header { 
                    text-align: center; 
                    margin-bottom: 20px; 
                    border-bottom: 2px solid #000; 
                    padding-bottom: 10px; 
                }
                .header h2 { 
                    margin: 5px 0; 
                    color: #333; 
                }
                .header h3 { 
                    margin: 5px 0; 
                    color: #007bff; 
                }
                table { 
                    width: 100%; 
                    border-collapse: collapse; 
                    margin-bottom: 15px;
                    font-size: 11px;
                }
                th, td { 
                    border: 1px solid #000; 
                    padding: 6px; 
                    text-align: left; 
                }
                th { 
                    background-color: #f0f0f0; 
                    font-weight: bold;
                }
                .text-right { 
                    text-align: right; 
                }
                .text-center { 
                    text-align: center; 
                }
                .text-success { 
                    color: #28a745; 
                    font-weight: bold;
                }
                .text-primary { 
                    color: #007bff; 
                    font-weight: bold;
                }
                .summary { 
                    margin-top: 15px; 
                    padding-top: 10px; 
                    border-top: 2px solid #000; 
                }
                .dimensions { 
                    font-weight: bold; 
                    color: #007bff; 
                }
                .no-print { 
                    display: none !important; 
                }
                @page {
                    margin: 10mm;
                }
            </style>
        </head>
        <body>
            <div class="header">
                <h2>PALLET DETAILS REPORT</h2>
                <h3>Pallet ID: <?php echo htmlspecialchars($pallettdata->pallet_id ?? ''); ?></h3>
                <p>Pallet Date: <?php echo isset($pallettdata->pallet_date) ? date('Y-m-d', strtotime($pallettdata->pallet_date)) : ''; ?></p>
                <p>Printed on: <?php echo date('Y-m-d H:i:s'); ?></p>
            </div>
            
            <div style="margin-bottom: 15px;">
                <h4>Pallet Information</h4>
                <table style="width: 100%; border: 1px solid #ccc; margin-bottom: 10px;">
                    <tr>
                        <td style="width: 30%; font-weight: bold;">Pallet Type:</td>
                        <td><?php echo htmlspecialchars($pallettdata->pallet_name ?? ''); ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Dimensions:</td>
                        <td><?php echo htmlspecialchars($pallettdata->pallet_length ?? 0) . '″ × ' . htmlspecialchars($pallettdata->pallet_width ?? 0) . '″'; ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Total CFT:</td>
                        <td class="text-success"><?php echo number_format($pallettdata->total_cft ?? 0, 4); ?> CFT</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Total Length:</td>
                        <td><?php echo number_format($pallettdata->total_length_feet ?? 0, 4); ?> feet</td>
                    </tr>
                </table>
            </div>
            
            <?php if(isset($palletitems) && $palletitems->num_rows() > 0): ?>
            <h4>Pallet Components (<?php echo $palletitems->num_rows(); ?> items)</h4>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Piece Type</th>
                        <th>Dimensions</th>
                        <th>Width</th>
                        <th>Height</th>
                        <th>Length</th>
                        <th>Qty</th>
                        <th>CFT/Unit</th>
                        <th>Total CFT</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $counter = 1;
                    $totalCFT = 0;
                    $totalQty = 0;
                    foreach($palletitems->result() as $item): 
                        $totalCFT += $item->total_cft ?? 0;
                        $totalQty += $item->quantity ?? 0;
                        
                        // Get piece size
                        $piece_size = $item->piece_size;
                        if (empty($piece_size) || $piece_size == '') {
                            $piece_size = $item->width . '″×' . $item->height . '″×' . $item->length . '″';
                        }
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $counter++; ?></td>
                        <td><?php echo isset($item->piece_type_name) ? htmlspecialchars($item->piece_type_name) : 'Standard'; ?></td>
                        <td class="dimensions"><?php echo htmlspecialchars($piece_size); ?></td>
                        <td class="text-right"><?php echo number_format($item->width ?? 0, 2); ?>″</td>
                        <td class="text-right"><?php echo number_format($item->height ?? 0, 2); ?>″</td>
                        <td class="text-right"><?php echo number_format($item->length ?? 0, 2); ?>″</td>
                        <td class="text-center"><?php echo $item->quantity ?? 0; ?></td>
                        <td class="text-right"><?php echo number_format($item->cft_per_unit ?? 0, 4); ?></td>
                        <td class="text-right text-success"><?php echo number_format($item->total_cft ?? 0, 4); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="font-weight: bold; background-color: #f8f9fa;">
                        <td colspan="6" class="text-right">TOTALS:</td>
                        <td class="text-center"><?php echo $totalQty; ?></td>
                        <td class="text-right">-</td>
                        <td class="text-right text-success"><?php echo number_format($totalCFT, 4); ?> CFT</td>
                    </tr>
                </tfoot>
            </table>
            
            <div class="summary">
                <h4>Verification</h4>
                <table style="width: 100%; border: 1px solid #ccc;">
                    <tr>
                        <td style="width: 50%;">Pallet Master CFT:</td>
                        <td class="text-right"><?php echo number_format($pallettdata->total_cft ?? 0, 4); ?> CFT</td>
                    </tr>
                    <tr>
                        <td>Items Total CFT:</td>
                        <td class="text-right"><?php echo number_format($totalCFT, 4); ?> CFT</td>
                    </tr>
                    <tr>
                        <td>Difference:</td>
                        <td class="text-right"><?php echo number_format(abs(($pallettdata->total_cft ?? 0) - $totalCFT), 4); ?> CFT</td>
                    </tr>
                </table>
            </div>
            <?php endif; ?>
            
            <div style="margin-top: 20px; font-size: 10px; color: #666; text-align: center;">
                <p>Generated by Wood Invoice System | <?php echo date('Y-m-d H:i:s'); ?></p>
                <p>Pallet ID: <?php echo htmlspecialchars($pallettdata->pallet_id ?? ''); ?> | Total Items: <?php echo $palletitems->num_rows(); ?></p>
            </div>
        </body>
        </html>
    `;
    
    const printWindow = window.open('', '_blank', 'width=900,height=600');
    printWindow.document.write(printContent);
    printWindow.document.close();
    
    // Give time for content to load
    setTimeout(() => {
        printWindow.print();
        // Close window after printing
        setTimeout(() => {
            printWindow.close();
        }, 500);
    }, 500);
}

// Delete confirmation
function confirmDelete() {
    Swal.fire({
        title: 'Delete Pallet?',
        html: `
            <div class="text-left">
                <p><strong>Pallet ID:</strong> <?php echo htmlspecialchars($pallettdata->pallet_id ?? ''); ?></p>
                <p><strong>Pallet Type:</strong> <?php echo htmlspecialchars($pallettdata->pallet_name ?? ''); ?></p>
                <p><strong>Total CFT:</strong> <?php echo number_format($pallettdata->total_cft ?? 0, 4); ?> CFT</p>
                <p><strong>Created:</strong> <?php echo isset($pallettdata->insertdatetime) ? date('Y-m-d H:i:s', strtotime($pallettdata->insertdatetime)) : ''; ?></p>
                <div class="alert alert-danger mt-3">
                    <i class="fas fa-exclamation-triangle"></i> 
                    <strong>Warning:</strong> This action cannot be undone! All pallet data will be permanently deleted.
                </div>
                <div class="alert alert-warning mt-2">
                    <i class="fas fa-info-circle"></i> 
                    <strong>Note:</strong> Consider printing the details before deleting.
                </div>
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, Delete Permanently',
        cancelButtonText: 'Cancel',
        reverseButtons: true,
        allowOutsideClick: false,
        allowEscapeKey: false
    }).then((result) => {
        if (result.isConfirmed) {
            deletePallet();
        }
    });
}

// Delete pallet function
function deletePallet() {
    const palletId = '<?php echo $pallettdata->idtbl_pallet_master ?? 0; ?>';
    
    // Show loading state
    Swal.fire({
        title: 'Deleting...',
        text: 'Please wait while we delete the pallet',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    $.ajax({
        url: '<?php echo base_url(); ?>Pallet/Deletepallet/' + palletId,
        type: 'GET',
        dataType: 'json',
        timeout: 30000,
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    title: 'Deleted Successfully! ✅',
                    html: `
                        <div class="text-left">
                            <p><strong>Pallet has been deleted successfully!</strong></p>
                            <p><strong>Deleted Pallet ID:</strong> <?php echo htmlspecialchars($pallettdata->pallet_id ?? ''); ?></p>
                            <p><strong>Total CFT:</strong> <?php echo number_format($pallettdata->total_cft ?? 0, 4); ?> CFT</p>
                            <div class="alert alert-info mt-2">
                                <i class="fas fa-check-circle"></i> 
                                Pallet has been removed from the system.
                            </div>
                        </div>
                    `,
                    icon: 'success',
                    confirmButtonText: 'Back to Pallets List',
                    confirmButtonColor: '#3085d6'
                }).then((result) => {
                    window.location.href = '<?php echo base_url(); ?>Pallet/Builtpallets';
                });
            } else {
                Swal.fire({
                    title: 'Error!',
                    html: `
                        <div class="text-left">
                            <p><strong>Failed to delete pallet!</strong></p>
                            <p>${response.message}</p>
                            <div class="alert alert-danger mt-2">
                                <i class="fas fa-exclamation-circle"></i> 
                                Please try again or contact support.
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
                html: `
                    <div class="text-left">
                        <p><strong>Unable to delete pallet!</strong></p>
                        <p>Server error occurred. Please try again.</p>
                        <div class="alert alert-danger mt-2">
                            <i class="fas fa-server"></i> 
                            Error: ${error}
                        </div>
                    </div>
                `,
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    });
}

// Auto print if print parameter exists
$(document).ready(function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('print') === 'true') {
        setTimeout(() => {
            printPallet();
        }, 1000);
    }
    
    // Check for error messages
    <?php if(isset($error) && !empty($error)): ?>
    Swal.fire({
        title: 'Error!',
        text: '<?php echo addslashes($error); ?>',
        icon: 'error',
        confirmButtonText: 'OK'
    });
    <?php endif; ?>
});
</script>

<style>
.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.table th {
    background-color: #e9ecef;
    color: #495057;
    font-weight: 600;
}

.table tfoot {
    background-color: #f8f9fa;
    font-weight: bold;
}

.text-success {
    color: #28a745 !important;
}

.text-primary {
    color: #007bff !important;
}

.badge {
    font-size: 0.75em;
}

.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
    margin: 2px;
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

.align-middle {
    vertical-align: middle !important;
}

@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.8rem;
    }
    
    .btn-sm {
        margin-bottom: 0.5rem;
    }
    
    .btn-group {
        flex-direction: column;
        width: 100%;
    }
    
    .btn-group .btn {
        width: 100%;
        margin-bottom: 5px;
    }
    
    .card-text {
        font-size: 1.2rem;
    }
}

@media print {
    .page-header, .btn, #layoutSidenav_nav, #footerbar { 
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

/* Tooltip styling */
[title] {
    cursor: help;
    position: relative;
}

/* Better table spacing */
.table-sm td, .table-sm th {
    padding: 0.4rem 0.5rem;
}

/* Highlight important values */
.highlight {
    background-color: #fff3cd;
    border-left: 4px solid #ffc107;
    padding: 0.5rem;
    margin-bottom: 1rem;
}
</style>

<?php include "include/footer.php"; ?>
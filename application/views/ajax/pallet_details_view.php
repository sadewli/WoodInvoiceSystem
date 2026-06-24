<?php
if (!isset($palletdata) || $palletdata === null) {
    echo '<div class="alert alert-danger">Pallet not found!</div>';
    return;
}
?>

<!-- Pallet Information -->
<div class="form-section">
    <h6 class="section-title text-primary mb-3">📦 PALLET INFORMATION</h6>
    <div class="row">
        <div class="col-md-6">
            <table class="table table-sm table-borderless">
                <tr>
                    <td class="small font-weight-bold" style="width: 140px;">Pallet ID:</td>
                    <td class="small font-weight-bold text-primary"><?php echo htmlspecialchars($palletdata->pallet_id); ?></td>
                </tr>
                <tr>
                    <td class="small font-weight-bold">Pallet Type:</td>
                    <td class="small"><?php echo htmlspecialchars($palletdata->pallet_name); ?></td>
                </tr>
            </table>
        </div>
        <div class="col-md-6">
            <table class="table table-sm table-borderless">
                <tr>
                    <td class="small font-weight-bold" style="width: 140px;">Total CFT:</td>
                    <td class="small font-weight-bold text-success"><?php echo number_format($palletdata->total_cft, 2); ?> CFT</td>
                </tr>
                <tr>
                    <td class="small font-weight-bold">Built Date:</td>
                    <td class="small"><?php echo date('Y-m-d H:i:s', strtotime($palletdata->insertdatetime)); ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>

<!-- BOM Items -->
<div class="form-section">
    <h6 class="section-title text-primary mb-3">🔸 BILL OF MATERIALS (BOM)</h6>
    
    <div class="table-responsive">
        <table class="table table-bordered table-sm">
            <thead class="thead-light">
                <tr>
                    <th>#</th>
                    <th>Wood Type</th>
                    <th>Piece Size</th>
                    <th>Dimensions</th>
                    <th>Quantity</th>
                    <th>CFT/Unit</th>
                    <th>Total CFT</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (isset($palletitems) && $palletitems->num_rows() > 0):
                    $counter = 1;
                    $totalPieces = 0;
                    foreach($palletitems->result() as $item): 
                        $totalPieces += $item->quantity;
                ?>
                <tr>
                    <td class="small text-center"><?php echo $counter++; ?></td>
                    <td class="small"><?php echo htmlspecialchars($item->wood_type_name); ?></td>
                    <td class="small"><?php echo htmlspecialchars($item->piece_size); ?></td>
                    <td class="small"><?php echo $item->width . '×' . $item->height . '×' . $item->length; ?></td>
                    <td class="small text-center"><?php echo $item->quantity; ?></td>
                    <td class="small text-right"><?php echo number_format($item->cft_per_unit, 4); ?></td>
                    <td class="small text-right"><?php echo number_format($item->total_cft, 4); ?></td>
                </tr>
                <?php endforeach; ?>
                <tr class="bg-light font-weight-bold">
                    <td colspan="4" class="text-right">TOTALS:</td>
                    <td class="text-center"><?php echo $totalPieces; ?></td>
                    <td class="text-right">-</td>
                    <td class="text-right"><?php echo number_format($palletdata->total_cft, 4); ?> CFT</td>
                </tr>
                <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center text-muted py-3">No items found in this pallet</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Summary -->
<div class="form-section bg-light">
    <div class="row">
        <div class="col-md-4 text-center">
            <h6 class="text-muted mb-1">Total Items</h6>
            <h4 class="text-primary"><?php echo isset($totalPieces) ? $totalPieces : 0; ?></h4>
        </div>
        <div class="col-md-4 text-center">
            <h6 class="text-muted mb-1">Pallet Type</h6>
            <h5 class="text-info"><?php echo htmlspecialchars($palletdata->pallet_name); ?></h5>
        </div>
        <div class="col-md-4 text-center">
            <h6 class="text-muted mb-1">Total Volume</h6>
            <h4 class="text-success"><?php echo number_format($palletdata->total_cft, 2); ?> CFT</h4>
        </div>
    </div>
</div>
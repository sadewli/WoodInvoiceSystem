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
                            <div class="page-header-icon"><i data-feather="boxes"></i></div>
                            <span>Pallet Stock</span>
                        </h1>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-body p-2">
                        <div class="row mb-3">
                            <div class="col-12">
                                <a href="<?php echo base_url(); ?>Pallet/Buildpallet" class="btn btn-primary btn-sm mr-2">
                                    <i class="fas fa-hammer"></i> BUILD NEW PALLET
                                </a>
                                <a href="<?php echo base_url(); ?>Pallet/Pallettypes" class="btn btn-info btn-sm mr-2">
                                    <i class="fas fa-cog"></i> MANAGE PALLET TYPES
                                </a>
                                <button onclick="location.reload()" class="btn btn-success btn-sm">
                                    <i class="fas fa-sync-alt"></i> REFRESH
                                </button>
                            </div>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-sm nowrap w-100" id="dataTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Pallet ID</th>
                                        <th>Pallet Type</th>
                                        <th>Wood Type</th>
                                        <th>Total CFT</th>
                                        <th>Status</th>
                                        <th>Created Date</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    if (isset($palletstock) && $palletstock->num_rows() > 0):
                                        foreach($palletstock->result() as $pallet): 
                                            $statusBadge = $pallet->status == 'AVAILABLE' ? 
                                                '<span class="badge badge-success">Available</span>' : 
                                                '<span class="badge badge-warning">' . $pallet->status . '</span>';
                                    ?>
                                    <tr>
                                        <td class="small font-weight-bold"><?php echo htmlspecialchars($pallet->pallet_id); ?></td>
                                        <td class="small"><?php echo htmlspecialchars($pallet->pallet_name); ?></td>
                                        <td class="small"><?php echo htmlspecialchars($pallet->wood_type_name); ?></td>
                                        <td class="small text-right"><?php echo number_format($pallet->total_cft, 2); ?> CFT</td>
                                        <td class="small"><?php echo $statusBadge; ?></td>
                                        <td class="small"><?php echo date('Y-m-d', strtotime($pallet->insertdatetime)); ?></td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm">
                                                <a href="<?php echo base_url(); ?>Pallet/Viewpalletbom/<?php echo $pallet->idtbl_pallet_stock; ?>" class="btn btn-info btn-sm" title="View BOM">
                                                    <i class="fas fa-list"></i>
                                                </a>
                                                <a href="<?php echo base_url(); ?>Pallet/Viewpalletstock/<?php echo $pallet->idtbl_pallet_stock; ?>" class="btn btn-primary btn-sm" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <button onclick="editPalletStock(<?php echo $pallet->idtbl_pallet_stock; ?>)" class="btn btn-warning btn-sm" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button onclick="updatePalletStatus(<?php echo $pallet->idtbl_pallet_stock; ?>, 'USED')" class="btn btn-success btn-sm" title="Mark as Used">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <button onclick="deletePalletStock(<?php echo $pallet->idtbl_pallet_stock; ?>)" class="btn btn-danger btn-sm" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; 
                                    else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-3">
                                            <i class="fas fa-box-open fa-2x mb-2 d-block"></i>
                                            No pallets found in stock
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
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

<script>
$(document).ready(function() {
    $('#dataTable').DataTable({
        "responsive": true,
        "order": [[5, "desc"]],
        "pageLength": 25,
        "language": {
            "emptyTable": "No pallets available in stock"
        }
    });
});

function editPalletStock(palletStockId) {
    window.location.href = '<?php echo base_url(); ?>Pallet/Editpalletstock/' + palletStockId;
}

function updatePalletStatus(palletStockId, status) {
    const statusText = status === 'USED' ? 'mark as used' : 'update status';
    
    if (confirm(`Are you sure you want to ${statusText} this pallet?`)) {
        $.ajax({
            url: '<?php echo base_url(); ?>Pallet/Updatepalletstockstatus/' + palletStockId + '/' + status,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    location.reload();
                } else {
                    alert(response.message);
                }
            },
            error: function() {
                alert('Error updating pallet status!');
            }
        });
    }
}

function deletePalletStock(palletStockId) {
    if (confirm('Are you sure you want to delete this pallet from stock? This action cannot be undone.')) {
        $.ajax({
            url: '<?php echo base_url(); ?>Pallet/Deletepalletstock/' + palletStockId,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    location.reload();
                } else {
                    alert(response.message);
                }
            },
            error: function() {
                alert('Error deleting pallet from stock!');
            }
        });
    }
}
</script>

<style>
.btn-group-sm > .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
}
.table th {
    border-top: none;
    font-weight: 600;
    font-size: 0.8rem;
}
.table td {
    font-size: 0.8rem;
    vertical-align: middle;
}
</style>

<?php include "include/footer.php"; ?>
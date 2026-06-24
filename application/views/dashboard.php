<?php 
include "include/header.php";  
include "include/topnavbar.php"; 
?>

<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <?php include "include/menubar.php"; ?>
    </div>

    <div id="layoutSidenav_content">
        <main>

            <!-- PAGE HEADER -->
            <div class="page-header page-header-light bg-white shadow">
                <div class="container-fluid">
                    <div class="page-header-content py-3">
                        <h1 class="page-header-title font-weight-light">
                            <div class="page-header-icon"><i class="fas fa-desktop"></i></div>
                            <span>Dashboard</span>
                        </h1>
                    </div>
                </div>
            </div>

            <div class="container-fluid mt-3">

                <!-- ================= SUMMARY CARDS ================= -->
                <div class="row">
                    <?php
                    $cards = [
                        ['Total Orders', $total_orders, 'dark'],
                        ['Active', $active, 'success'],
                        ['Processing', $processing, 'warning'],
                        ['Dispatched', $dispatched, 'info'],
                        ['Completed', $completed, 'primary'],
                        ['Cancelled', $cancelled, 'danger']
                    ];
                    foreach ($cards as $c) { ?>
                        <div class="col-md-2 mb-2">
                            <div class="card text-white bg-<?= $c[2] ?> shadow-sm">
                                <div class="card-body text-center p-2">
                                    <h6 class="mb-1"><?= $c[0] ?></h6>
                                    <h3 class="mb-0"><?= $c[1] ?></h3>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>

                <!-- ================= TODAY / UPCOMING ================= -->
                <div class="row mt-3">
                    <div class="col-md-4">
                        <div class="card shadow-sm">
                            <div class="card-body text-center">
                                <h6>📅 Today’s Deliveries</h6>
                                <h2><?= $today ?></h2>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card shadow-sm">
                            <div class="card-body text-center">
                                <h6>📆 Next 7 Days</h6>
                                <h2><?= $upcoming ?></h2>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card shadow-sm bg-danger text-white">
                            <div class="card-body text-center">
                                <h6>⚠️ Overdue Deliveries</h6>
                                <h2><?= $overdue ?></h2>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ================= CHANGED DATES ================= -->
                <div class="card shadow-sm mt-4">
                    <div class="card-header d-flex justify-content-between">
                        <strong>🔁 Changed Delivery Dates</strong>
                        <span class="badge badge-warning">Total : <?= $changed_total ?></span>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Original Date</th>
                                    <th>Changed Date</th>
                                    <th>Reason</th>
                                    <th>Changed By</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($changed_recent)) {
                                    foreach ($changed_recent as $row) { ?>
                                        <tr>
                                            <td><?= $row->original_date ?></td>
                                            <td><?= $row->changed_date ?></td>
                                            <td><?= $row->reason ?></td>
                                            <td><?= $row->changed_by ?></td>
                                        </tr>
                                    <?php }
                                } else { ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No changed records</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ================= CUSTOMER / PALLET / LOCATION ================= -->
                <div class="row mt-4">

                    <!-- Customers -->
                    <div class="col-md-4">
                        <div class="card shadow-sm">
                            <div class="card-header"><strong>👥 Top Customers</strong></div>
                            <div class="card-body p-2">
                                <ul class="list-group list-group-flush">
                                    <?php foreach ($customers as $c) { ?>
                                        <li class="list-group-item d-flex justify-content-between">
                                            <?= $c->customer_name ?>
                                            <span class="badge badge-primary"><?= $c->qty ?></span>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Pallets -->
                    <div class="col-md-4">
                        <div class="card shadow-sm">
                            <div class="card-header"><strong>🪵 Pallet Types</strong></div>
                            <div class="card-body p-2">
                                <ul class="list-group list-group-flush">
                                    <?php foreach ($pallets as $p) { ?>
                                        <li class="list-group-item d-flex justify-content-between">
                                            <?= $p->pallet_type ?>
                                            <span class="badge badge-success"><?= $p->qty ?></span>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Locations -->
                    <div class="col-md-4">
                        <div class="card shadow-sm">
                            <div class="card-header"><strong>📍 Delivery Locations</strong></div>
                            <div class="card-body p-2">
                                <ul class="list-group list-group-flush">
                                    <?php foreach ($locations as $l) { ?>
                                        <li class="list-group-item d-flex justify-content-between">
                                            <?= $l->delivery_location_name ?>
                                            <span class="badge badge-info"><?= $l->qty ?></span>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- ================= RECENT ORDERS ================= -->
                <div class="card shadow-sm mt-4">
                    <div class="card-header"><strong>📄 Recent Delivery Orders</strong></div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Date</th>
                                    <th>Total Qty</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_orders as $r) { ?>
                                    <tr>
                                        <td><?= $r->idtbl_delivery_porder ?></td>
                                        <td><?= $r->podate ?></td>
                                        <td><?= $r->total_qty ?></td>
                                        <td><?= $r->status ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ================= QUICK ACTIONS ================= -->
                <div class="mt-4 mb-4 text-right">
                    <a href="<?= base_url('DeliveryOrder/create') ?>" class="btn btn-success">➕ New Delivery Order</a>
                    <a href="<?= base_url('DeliveryOrder') ?>" class="btn btn-primary">📄 View Orders</a>
                    <a href="<?= base_url('ChangedDates') ?>" class="btn btn-warning">🔁 Changed Dates</a>
                </div>

            </div>
        </main>

        <?php include "include/footerbar.php"; ?>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>
<?php include "include/footer.php"; ?>

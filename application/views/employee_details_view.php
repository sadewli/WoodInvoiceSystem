<?php include "include/header.php"; ?>
<?php include "include/topnavbar.php"; ?>

<div id="layoutSidenav" class="d-flex flex-column flex-lg-row">
    <div id="layoutSidenav_nav" class="flex-shrink-0">
        <?php include "include/menubar.php"; ?>
    </div>
    <div id="layoutSidenav_content" class="flex-grow-1">
        <main>
            <div class="container-fluid px-0 px-md-3 py-3">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="mb-1">
                            <i class="fas fa-user-tie text-primary mr-2"></i>
                            <?php echo $employee_data['data']['employee_name']; ?> - Production Details
                        </h4>
                        <p class="text-muted mb-0">
                            Employee ID: <?php echo $employee_data['data']['employee_id']; ?> | 
                            Period: <?php echo $filters['start_date']; ?> to <?php echo $filters['end_date']; ?>
                        </p>
                    </div>
                    <div>
                        <a href="<?php echo base_url('Production/EmployeeReport'); ?>" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-arrow-left mr-1"></i> Back to Report
                        </a>
                    </div>
                </div>

                <!-- Summary Cards -->
                <div class="row mb-4">
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="card border-primary">
                            <div class="card-body text-center">
                                <h1 class="display-4 text-primary mb-1"><?php echo $employee_data['data']['total_pallets']; ?></h1>
                                <p class="text-muted mb-0">Total Pallets</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="card border-success">
                            <div class="card-body text-center">
                                <h1 class="display-4 text-success mb-1"><?php echo $employee_data['data']['total_productions']; ?></h1>
                                <p class="text-muted mb-0">Total Productions</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="card border-info">
                            <div class="card-body text-center">
                                <h3 class="text-info mb-1"><?php echo $employee_data['data']['first_production']; ?></h3>
                                <p class="text-muted mb-0">First Production</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="card border-warning">
                            <div class="card-body text-center">
                                <h3 class="text-warning mb-1"><?php echo $employee_data['data']['last_production']; ?></h3>
                                <p class="text-muted mb-0">Last Production</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body text-center">
                                <button class="btn btn-success mr-2" onclick="exportPDF()">
                                    <i class="fas fa-file-pdf mr-1"></i> Export PDF
                                </button>
                                <button class="btn btn-info mr-2" onclick="window.print()">
                                    <i class="fas fa-print mr-1"></i> Print
                                </button>
                                <button class="btn btn-secondary" onclick="downloadDetails()">
                                    <i class="fas fa-download mr-1"></i> Download Details
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pallet Type Breakdown -->
                <?php if(!empty($employee_data['pallet_breakdown'])): ?>
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">
                            <i class="fas fa-boxes mr-2"></i> Pallet Type Breakdown
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Pallet Type</th>
                                        <th class="text-center">Size</th>
                                        <th class="text-center">Productions</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-center">Percentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $counter = 1;
                                    $totalPallets = $employee_data['data']['total_pallets'];
                                    foreach($employee_data['pallet_breakdown'] as $pallet): 
                                        $percentage = $totalPallets > 0 ? 
                                            round(($pallet['total_pallets'] / $totalPallets) * 100, 1) : 0;
                                    ?>
                                    <tr>
                                        <td><?php echo $counter++; ?></td>
                                        <td><strong><?php echo $pallet['pallet_name']; ?></strong></td>
                                        <td class="text-center"><?php echo $pallet['length'] ?? 'N/A'; ?> × <?php echo $pallet['width'] ?? 'N/A'; ?></td>
                                        <td class="text-center"><?php echo $pallet['production_count']; ?></td>
                                        <td class="text-center">
                                            <span class="badge badge-primary"><?php echo $pallet['total_pallets']; ?></span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-success"><?php echo $percentage; ?>%</span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Production Records -->
                <?php if(!empty($employee_data['records'])): ?>
                <div class="card">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <i class="fas fa-list mr-2"></i> Production Records 
                            <span class="badge badge-primary"><?php echo count($employee_data['records']); ?> records</span>
                        </h6>
                        <button class="btn btn-sm btn-outline-primary" onclick="toggleAllRecords()">
                            <i class="fas fa-expand mr-1"></i> Toggle All
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Production ID</th>
                                        <th>Date</th>
                                        <th>Pallet Type</th>
                                        <th>Location</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $counter = 1;
                                    $grandTotal = 0;
                                    foreach($employee_data['records'] as $record): 
                                        $grandTotal += $record['pallet_qty'];
                                        $statusBadge = $record['status'] == 1 ? 
                                            '<span class="badge badge-success">Active</span>' : 
                                            '<span class="badge badge-info">Completed</span>';
                                    ?>
                                    <tr>
                                        <td><?php echo $counter++; ?></td>
                                        <td><code><?php echo $record['production_id']; ?></code></td>
                                        <td><?php echo $record['production_date_formatted'] ?? $record['production_date']; ?></td>
                                        <td><?php echo $record['pallet_name']; ?></td>
                                        <td><?php echo $record['location_name'] ?? 'N/A'; ?></td>
                                        <td class="text-center">
                                            <span class="badge badge-primary"><?php echo $record['pallet_qty']; ?></span>
                                        </td>
                                        <td class="text-center"><?php echo $statusBadge; ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot class="bg-light">
                                    <tr>
                                        <td colspan="5" class="text-right"><strong>GRAND TOTAL:</strong></td>
                                        <td class="text-center">
                                            <span class="badge badge-success" style="font-size: 16px; padding: 8px 12px;"><?php echo $grandTotal; ?></span>
                                        </td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle mr-2"></i>
                    No production records found for the selected period.
                </div>
                <?php endif; ?>
            </div>
        </main>
        <?php include "include/footerbar.php"; ?>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>

<script>
function exportPDF() {
    const params = new URLSearchParams({
        employee_id: <?php echo $employee_data['data']['employee_id']; ?>,
        start_date: '<?php echo $filters['start_date']; ?>',
        end_date: '<?php echo $filters['end_date']; ?>',
        pallet_type_id: '<?php echo $filters['pallet_type_id']; ?>',
        location_id: '<?php echo $filters['location_id']; ?>'
    });
    
    window.open('<?php echo base_url(); ?>Production/EmployeeDetailsPDF?' + params.toString(), '_blank');
}

function downloadDetails() {
    // Create a downloadable text file with all details
    let content = `Employee Production Details\n`;
    content += `============================\n\n`;
    content += `Employee Name: <?php echo $employee_data['data']['employee_name']; ?>\n`;
    content += `Employee ID: <?php echo $employee_data['data']['employee_id']; ?>\n`;
    content += `Period: <?php echo $filters['start_date']; ?> to <?php echo $filters['end_date']; ?>\n\n`;
    content += `Summary:\n`;
    content += `---------\n`;
    content += `Total Pallets: <?php echo $employee_data['data']['total_pallets']; ?>\n`;
    content += `Total Productions: <?php echo $employee_data['data']['total_productions']; ?>\n`;
    content += `First Production: <?php echo $employee_data['data']['first_production']; ?>\n`;
    content += `Last Production: <?php echo $employee_data['data']['last_production']; ?>\n\n`;
    
    <?php if(!empty($employee_data['pallet_breakdown'])): ?>
    content += `Pallet Type Breakdown:\n`;
    content += `---------------------\n`;
    <?php 
    $counter = 1;
    foreach($employee_data['pallet_breakdown'] as $pallet):
        $percentage = $employee_data['data']['total_pallets'] > 0 ? 
            round(($pallet['total_pallets'] / $employee_data['data']['total_pallets']) * 100, 1) : 0;
    ?>
    content += `<?php echo $counter++; ?>. <?php echo $pallet['pallet_name']; ?> - Size: <?php echo $pallet['length'] ?? 'N/A'; ?>x<?php echo $pallet['width'] ?? 'N/A'; ?>\n`;
    content += `   Productions: <?php echo $pallet['production_count']; ?> | Quantity: <?php echo $pallet['total_pallets']; ?> | Percentage: <?php echo $percentage; ?>%\n\n`;
    <?php endforeach; ?>
    <?php endif; ?>
    
    <?php if(!empty($employee_data['records'])): ?>
    content += `Production Records:\n`;
    content += `-------------------\n`;
    <?php 
    $counter = 1;
    $grandTotal = 0;
    foreach($employee_data['records'] as $record):
        $grandTotal += $record['pallet_qty'];
    ?>
    content += `<?php echo $counter++; ?>. <?php echo $record['production_id']; ?> - Date: <?php echo $record['production_date_formatted'] ?? $record['production_date']; ?>\n`;
    content += `   Pallet: <?php echo $record['pallet_name']; ?> | Location: <?php echo $record['location_name'] ?? 'N/A'; ?>\n`;
    content += `   Quantity: <?php echo $record['pallet_qty']; ?> | Status: <?php echo $record['status'] == 1 ? 'Active' : 'Completed'; ?>\n\n`;
    <?php endforeach; ?>
    content += `GRAND TOTAL: <?php echo $grandTotal; ?> pallets\n`;
    <?php endif; ?>
    
    content += `\nGenerated on: <?php echo date('Y-m-d H:i:s'); ?>\n`;
    content += `Generated by: MS-TS Production System\n`;
    
    // Create and download file
    const blob = new Blob([content], { type: 'text/plain' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'Employee_<?php echo $employee_data['data']['employee_name']; ?>_Details_<?php echo date('Ymd_His'); ?>.txt';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);
}

function toggleAllRecords() {
    const table = document.querySelector('.table');
    table.classList.toggle('table-sm');
}

// Print specific styles
const originalStyles = document.createElement('style');
originalStyles.innerHTML = `
    @media print {
        .card { border: 1px solid #ddd !important; }
        .badge { border: 1px solid #000 !important; background-color: #fff !important; color: #000 !important; }
        .btn { display: none !important; }
        .table th { background-color: #f2f2f2 !important; }
        h4, h6 { color: #000 !important; }
    }
`;
document.head.appendChild(originalStyles);
</script>

<style>
.card {
    border-radius: 0.5rem;
    border: 1px solid #e3e6f0;
}

.card-header {
    border-radius: 0.5rem 0.5rem 0 0 !important;
    background-color: #f8f9fc;
    border-bottom: 1px solid #e3e6f0;
}

.table th {
    background-color: #f8f9fc;
    border-top: 1px solid #e3e6f0;
    font-weight: 600;
    color: #5a5c69;
}

.table td {
    vertical-align: middle;
    border-color: #e3e6f0;
}

.badge {
    font-weight: 500;
    padding: 0.5em 0.8em;
}

.display-4 {
    font-size: 2.5rem;
    font-weight: 300;
    line-height: 1.2;
}

@media (max-width: 768px) {
    .display-4 {
        font-size: 2rem;
    }
    
    .table-responsive {
        font-size: 0.85rem;
    }
}
</style>

<?php include "include/footer.php"; ?>
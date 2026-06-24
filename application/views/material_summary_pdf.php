<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daily Material Summary - <?php echo $date; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            color: #333;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 16px;
            color: #666;
        }
        .summary-info {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        .summary-info table {
            width: 100%;
            border-collapse: collapse;
        }
        .summary-info td {
            padding: 5px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table th {
            background-color: #343a40;
            color: white;
            text-align: left;
            padding: 8px;
            font-weight: bold;
        }
        .table td {
            padding: 8px;
            border: 1px solid #dee2e6;
        }
        .table-striped tbody tr:nth-child(odd) {
            background-color: #f8f9fa;
        }
        .total-row {
            background-color: #e9ecef !important;
            font-weight: bold;
        }
        .po-section {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }
        .po-header {
            background-color: #17a2b8;
            color: white;
            padding: 8px;
            border-radius: 5px 5px 0 0;
            margin-bottom: 0;
        }
        .page-break {
            page-break-before: always;
        }
        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #ccc;
            font-size: 10px;
            color: #666;
            text-align: center;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .font-weight-bold {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Daily Material Requirement Summary</h1>
        <h2>Date: <?php echo $date; ?></h2>
        <p>Generated on: <?php echo $generated_date; ?></p>
    </div>

    <div class="summary-info">
        <table>
            <tr>
                <td width="50%"><strong>Total POs Selected:</strong> <?php echo $selected_po_count; ?></td>
                <td width="50%"><strong>Report Date:</strong> <?php echo $date; ?></td>
            </tr>
        </table>
    </div>

    <!-- Aggregated Material Summary -->
    <h3 style="color: #333; border-bottom: 1px solid #ccc; padding-bottom: 5px;">Aggregated Material Requirements</h3>
    <table class="table table-striped">
        <thead>
            <tr>
                <th width="5%">#</th>
                <th width="40%">Pallet Type</th>
                <th width="30%">Size</th>
                <th width="15%" class="text-center">Required Qty</th>
                <th width="10%" class="text-center">Unit</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($total_materials)): ?>
                <?php 
                $counter = 1;
                $grand_total = 0;
                ?>
                <?php foreach ($total_materials as $material): ?>
                    <?php $grand_total += $material['quantity']; ?>
                    <tr>
                        <td><?php echo $counter++; ?></td>
                        <td><?php echo htmlspecialchars($material['pallet_name']); ?></td>
                        <td><?php echo htmlspecialchars($material['size']); ?></td>
                        <td class="text-center font-weight-bold"><?php echo $material['quantity']; ?></td>
                        <td class="text-center">Pcs</td>
                    </tr>
                <?php endforeach; ?>
                <tr class="total-row">
                    <td colspan="3" class="text-right">Total:</td>
                    <td class="text-center font-weight-bold"><?php echo $grand_total; ?></td>
                    <td class="text-center">Pcs</td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">No materials found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- PO-wise Details -->
    <?php if (!empty($material_data)): ?>
        <h3 style="color: #333; border-bottom: 1px solid #ccc; padding-bottom: 5px; margin-top: 30px;">
            PO-wise Details
        </h3>
        
        <?php foreach ($material_data as $index => $data): ?>
            <?php if ($index > 0 && $index % 2 == 0): ?>
                <div class="page-break"></div>
            <?php endif; ?>
            
            <div class="po-section">
                <div class="po-header">
                    <strong><?php echo $data['po']['po_number']; ?></strong> - 
                    <?php echo htmlspecialchars($data['po']['customer_name']); ?> - 
                    Date: <?php echo $data['po']['podate']; ?>
                    <span style="float: right;">Total: <?php echo $data['po']['total_qty']; ?> Pallets</span>
                </div>
                
                <?php if (!empty($data['items'])): ?>
                    <table class="table" style="margin-top: 0;">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th width="45%">Pallet Type</th>
                                <th width="30%">Size</th>
                                <th width="15%" class="text-center">Qty</th>
                                <th width="5%" class="text-center">Unit</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $item_counter = 1; ?>
                            <?php foreach ($data['items'] as $item): ?>
                                <tr>
                                    <td><?php echo $item_counter++; ?></td>
                                    <td><?php echo htmlspecialchars($item['pallet_name']); ?></td>
                                    <td><?php echo htmlspecialchars($item['size']); ?></td>
                                    <td class="text-center"><?php echo $item['quantity']; ?></td>
                                    <td class="text-center">Pcs</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="padding: 10px; background-color: #f8f9fa;">No items found for this PO</p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <div class="footer">
        <p>Report generated by Wood Invoice System | Page 1 of 1</p>
        <p><?php echo date('Y-m-d H:i:s'); ?></p>
    </div>
</body>
</html>
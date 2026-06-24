<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?php echo $data['employee_name']; ?> - Production Details</title>
    <style>
        body { 
            font-family: DejaVu Sans, Arial, sans-serif; 
            font-size: 12px; 
            margin: 20px; 
            color: #000;
        }
        .header { 
            text-align: center; 
            margin-bottom: 30px; 
            border-bottom: 2px solid #000; 
            padding-bottom: 20px; 
        }
        .header h2 { 
            margin-bottom: 5px; 
            color: #333;
        }
        .header p { 
            margin: 0; 
            color: #666; 
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin: 10px 0; 
        }
        th { 
            background-color: #f2f2f2; 
            border: 1px solid #ddd; 
            padding: 8px; 
            text-align: left; 
            font-weight: bold; 
        }
        td { 
            border: 1px solid #ddd; 
            padding: 8px; 
        }
        .text-center { 
            text-align: center; 
        }
        .summary-box { 
            border: 1px solid #ddd; 
            padding: 15px; 
            margin: 20px 0; 
            background-color: #f8f9fa; 
            border-radius: 5px;
        }
        .footer { 
            text-align: center; 
            margin-top: 40px; 
            padding-top: 20px; 
            border-top: 1px solid #ddd; 
            color: #666; 
            font-size: 10px; 
        }
        .badge { 
            background-color: #007bff; 
            color: white; 
            padding: 4px 8px; 
            border-radius: 4px; 
            display: inline-block; 
            font-weight: bold;
        }
        .badge-success { 
            background-color: #28a745; 
        }
        .badge-info { 
            background-color: #17a2b8; 
        }
        .badge-warning { 
            background-color: #ffc107; 
            color: #000;
        }
        .total-row {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2><?php echo htmlspecialchars($data['employee_name']); ?> - Production Details</h2>
        <p>Employee ID: <?php echo $data['employee_id']; ?></p>
        <p>Period: <?php echo $data['filters']['start_date']; ?> to <?php echo $data['filters']['end_date']; ?></p>
        <p>Generated on: <?php echo date('Y-m-d H:i:s'); ?></p>
    </div>
    
    <div class="summary-box">
        <h3>Production Summary</h3>
        <table style="border: none; background: none;">
            <tr>
                <td style="border: none; padding: 5px 20px 5px 0;"><strong>Total Pallets:</strong></td>
                <td style="border: none; padding: 5px 0;"><span class="badge"><?php echo $data['total_pallets']; ?></span></td>
            </tr>
            <tr>
                <td style="border: none; padding: 5px 20px 5px 0;"><strong>Total Productions:</strong></td>
                <td style="border: none; padding: 5px 0;"><span class="badge badge-success"><?php echo $data['total_productions']; ?></span></td>
            </tr>
            <tr>
                <td style="border: none; padding: 5px 20px 5px 0;"><strong>First Production:</strong></td>
                <td style="border: none; padding: 5px 0;"><?php echo $data['first_production']; ?></td>
            </tr>
            <tr>
                <td style="border: none; padding: 5px 20px 5px 0;"><strong>Last Production:</strong></td>
                <td style="border: none; padding: 5px 0;"><?php echo $data['last_production']; ?></td>
            </tr>
        </table>
    </div>
    
    <?php if(!empty($pallet_breakdown)): ?>
    <h3>Pallet Type Breakdown</h3>
    <table>
        <thead>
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
            $totalPallets = $data['total_pallets'];
            foreach($pallet_breakdown as $pallet): 
                $percentage = $totalPallets > 0 ? 
                    round(($pallet['total_pallets'] / $totalPallets) * 100, 1) : 0;
            ?>
            <tr>
                <td class="text-center"><?php echo $counter++; ?></td>
                <td><?php echo htmlspecialchars($pallet['pallet_name']); ?></td>
                <td class="text-center"><?php echo $pallet['length'] ?? 'N/A'; ?> × <?php echo $pallet['width'] ?? 'N/A'; ?></td>
                <td class="text-center"><?php echo $pallet['production_count']; ?></td>
                <td class="text-center"><span class="badge"><?php echo $pallet['total_pallets']; ?></span></td>
                <td class="text-center"><span class="badge badge-success"><?php echo $percentage; ?>%</span></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
    
    <?php if(!empty($records)): ?>
    <div style="margin-top: 30px;">
        <h3>Production Records (<?php echo count($records); ?> records)</h3>
        <table>
            <thead>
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
                foreach($records as $record): 
                    $grandTotal += $record['pallet_qty'];
                    $statusBadge = $record['status'] == 1 ? 
                        '<span class="badge badge-success">Active</span>' : 
                        '<span class="badge badge-info">Completed</span>';
                ?>
                <tr>
                    <td class="text-center"><?php echo $counter++; ?></td>
                    <td><code><?php echo htmlspecialchars($record['production_id']); ?></code></td>
                    <td><?php echo $record['production_date_formatted'] ?? $record['production_date']; ?></td>
                    <td><?php echo htmlspecialchars($record['pallet_name']); ?></td>
                    <td><?php echo htmlspecialchars($record['location_name'] ?? 'N/A'); ?></td>
                    <td class="text-center"><span class="badge"><?php echo $record['pallet_qty']; ?></span></td>
                    <td class="text-center"><?php echo $statusBadge; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="total-row">
                <tr>
                    <td colspan="5" style="text-align: right; font-weight: bold;">GRAND TOTAL:</td>
                    <td class="text-center"><span class="badge badge-warning" style="font-size: 14px;"><?php echo $grandTotal; ?></span></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
    <?php endif; ?>
    
    <div class="footer">
        <p>© <?php echo date('Y'); ?> MS-TS Production System</p>
        <p>Employee Production Report - <?php echo htmlspecialchars($data['employee_name']); ?></p>
        <p>Page 1 of 1</p>
    </div>
</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Employee Production Report</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 20px; }
        .header h2 { margin-bottom: 5px; }
        .header p { margin: 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th { background-color: #f2f2f2; border: 1px solid #ddd; padding: 8px; text-align: left; font-weight: bold; }
        td { border: 1px solid #ddd; padding: 8px; }
        .text-center { text-align: center; }
        .footer { text-align: center; margin-top: 40px; padding-top: 20px; border-top: 1px solid #ddd; color: #666; font-size: 10px; }
        .summary { margin: 20px 0; padding: 15px; background-color: #f8f9fa; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Employee Production Report</h2>
        <p>MS-TS Production System</p>
        <p>Date Range: <?php echo $filters['start_date']; ?> to <?php echo $filters['end_date']; ?></p>
        <p>Generated on: <?php echo $filters['generated_date']; ?></p>
    </div>
    
    <div class="summary">
        <h4>Report Summary</h4>
        <p>Total Employees: <?php echo count($data); ?></p>
        <?php 
            $totalPallets = 0;
            foreach($data as $item) {
                $totalPallets += $item['total_qty'];
            }
        ?>
        <p>Total Pallets: <?php echo $totalPallets; ?></p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Employee Name</th>
                <th>Total Pallets</th>
                <th>Productions</th>
            </tr>
        </thead>
        <tbody>
            <?php $counter = 1; foreach($data as $item): ?>
            <tr>
                <td class="text-center"><?php echo $counter++; ?></td>
                <td><?php echo htmlspecialchars($item['employee_name']); ?></td>
                <td class="text-center"><?php echo $item['total_qty']; ?></td>
                <td class="text-center"><?php echo $item['production_count']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" style="text-align: right; font-weight: bold;">GRAND TOTAL:</td>
                <td class="text-center" style="font-weight: bold;"><?php echo $totalPallets; ?></td>
                <td></td>
            </tr>
        </tfoot>
    </table>
    
    <div class="footer">
        <p>© <?php echo date('Y'); ?> MS-TS Production System</p>
        <p>Page 1 of 1</p>
    </div>
</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Month End Report - <?php echo isset($month) ? $month : ''; ?>/<?php echo isset($year) ? $year : ''; ?></title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size:12px; color:#222; }
        .header { text-align:center; margin-bottom:10px; }
        .summary { margin-bottom:12px; }
        table { border-collapse: collapse; width:100%; }
        table th, table td { border:1px solid #ddd; padding:6px 8px; font-size:11px; }
        table thead th { background:#f2f2f2; }
        .small { font-size:11px; color:#555; }
    </style>
</head>
<body>
    <div class="header">
        <h3>Month End Report</h3>
        <div class="small">Month: <?php echo isset($month) ? $month : ''; ?> &nbsp; Year: <?php echo isset($year) ? $year : ''; ?></div>
    </div>

    <div class="summary">
        <table>
            <tr>
                <th>Total GRNs</th>
                <th>Total GRN CFT</th>
                <th>Total Pallets</th>
                <th>Total Amount</th>
            </tr>
            <tr>
                <td style="text-align:center;"><?php echo isset($summary->total_grns) ? $summary->total_grns : 0; ?></td>
                <td style="text-align:right;"><?php echo isset($summary->total_grn_cft) ? number_format($summary->total_grn_cft,4) : '0.0000'; ?></td>
                <td style="text-align:center;"><?php echo isset($summary->total_pallets) ? $summary->total_pallets : 0; ?></td>
                <td style="text-align:right;">LKR <?php echo isset($summary->total_grn_amount) ? number_format($summary->total_grn_amount,2) : '0.00'; ?></td>
            </tr>
        </table>
    </div>

    <h4 style="margin-bottom:6px;">GRN Summary</h4>
    <table>
        <thead>
            <tr>
                <th>GRN Number</th>
                <th>GRN Date</th>
                <th>Total CFT</th>
                <th>Total Amount</th>
                <th>Pallets</th>
                <th>Pallet CFT</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($grn_report)): ?>
                <?php foreach($grn_report as $g): ?>
                    <tr>
                        <td><?php echo $g->grn_number; ?></td>
                        <td><?php echo $g->grn_date; ?></td>
                        <td style="text-align:right;"><?php echo number_format($g->grn_total_cft,4); ?></td>
                        <td style="text-align:right;">LKR <?php echo number_format($g->grn_total_amount,2); ?></td>
                        <td style="text-align:center;"><?php echo $g->total_pallets; ?></td>
                        <td style="text-align:right;"><?php echo number_format($g->total_pallet_cft,4); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" style="text-align:center;">No records</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>

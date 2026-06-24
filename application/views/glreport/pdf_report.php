<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Stock Inflow Report - <?php echo $month_display; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .report-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .summary-box {
            border: 1px solid #ddd;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        .summary-title {
            font-weight: bold;
            background-color: #f5f5f5;
            padding: 5px;
            margin-bottom: 10px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .total-row {
            font-weight: bold;
            background-color: #f9f9f9;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .mb-3 {
            margin-bottom: 15px;
        }
        .mt-3 {
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="report-title">
        STOCK INFLOW REPORT<br>
        <?php echo $month_display; ?>
    </div>
    
    <div class="row mb-3">
        <div class="summary-box" style="width: 48%; float: left; margin-right: 2%;">
            <div class="summary-title">LOGS STOCK</div>
            <table style="width: 100%;">
                <tr>
                    <td>Total Logs:</td>
                    <td class="text-right"><?php echo number_format($logs_summary['total_logs']); ?></td>
                </tr>
                <tr>
                    <td>Total CFT:</td>
                    <td class="text-right"><?php echo number_format($logs_summary['total_cft'], 2); ?></td>
                </tr>
                <tr>
                    <td>Average Rate:</td>
                    <td class="text-right">Rs. <?php echo number_format($logs_summary['avg_rate'], 2); ?></td>
                </tr>
                <tr>
                    <td>Total Value:</td>
                    <td class="text-right">Rs. <?php echo number_format($logs_summary['total_value'], 2); ?></td>
                </tr>
            </table>
        </div>
        
        <div class="summary-box" style="width: 48%; float: left;">
            <div class="summary-title">GRN STOCK</div>
            <table style="width: 100%;">
                <tr>
                    <td>Total GRNs:</td>
                    <td class="text-right"><?php echo number_format($grn_summary['total_grns']); ?></td>
                </tr>
                <tr>
                    <td>Total CFT:</td>
                    <td class="text-right"><?php echo number_format($grn_summary['total_cft'], 2); ?></td>
                </tr>
                <tr>
                    <td>Average Rate:</td>
                    <td class="text-right">Rs. <?php echo number_format($grn_summary['avg_rate'], 2); ?></td>
                </tr>
                <tr>
                    <td>Total Value:</td>
                    <td class="text-right">Rs. <?php echo number_format($grn_summary['total_value'], 2); ?></td>
                </tr>
            </table>
        </div>
        <div style="clear: both;"></div>
    </div>
    
    <div class="summary-box mb-3">
        <div class="summary-title">STOCK DIFFERENCE</div>
        <table style="width: 100%;">
            <tr>
                <td>CFT Difference (GRN - LOGS):</td>
                <td class="text-right"><?php echo number_format($stock_difference['cft_difference'], 2); ?></td>
            </tr>
            <tr>
                <td>Value Difference:</td>
                <td class="text-right">Rs. <?php echo number_format($stock_difference['value_difference'], 2); ?></td>
            </tr>
        </table>
    </div>
    
    <div class="summary-title mt-3">DETAILS BY WOOD TYPE</div>
    <table class="table">
        <thead>
            <tr>
                <th>Wood Type</th>
                <th>Source</th>
                <th class="text-right">Quantity</th>
                <th class="text-right">CFT</th>
                <th class="text-right">Value</th>
                <th class="text-right">Avg Rate</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($details as $item): ?>
            <tr>
                <td><?php echo $item['wood_type']; ?></td>
                <td><?php echo $item['source']; ?></td>
                <td class="text-right"><?php echo number_format($item['quantity']); ?></td>
                <td class="text-right"><?php echo number_format($item['cft'], 2); ?></td>
                <td class="text-right">Rs. <?php echo number_format($item['value'], 2); ?></td>
                <td class="text-right">Rs. <?php echo number_format($item['avg_rate'], 2); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <div style="margin-top: 30px; font-size: 10px; color: #666;">
        Generated on: <?php echo date('Y-m-d H:i:s'); ?><br>
        Wood Management System
    </div>
</body>
</html>
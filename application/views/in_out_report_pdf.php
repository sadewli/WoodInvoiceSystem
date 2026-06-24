<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>IN / OUT Stock Report - <?php echo date('F Y', strtotime($month)); ?></title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 9px;
            margin: 0;
            padding: 10px;
        }
        h2 { 
            text-align: center; 
            margin-bottom: 5px; 
            color: #2c3e50;
            font-size: 16px;
        }
        p { 
            text-align: center; 
            margin-top: 0; 
            font-size: 11px; 
            color: #555; 
            margin-bottom: 15px;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 8px; 
        }
        th, td { 
            border: 1px solid #333; 
            padding: 4px; 
            font-size: 8px; 
            vertical-align: top; 
        }
        th { 
            background-color: #f2f2f2; 
            font-weight: bold; 
            text-align: left; 
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .section-title { 
            font-weight: bold; 
            background-color: #e0e0e0; 
            padding: 4px; 
            margin-bottom: 3px; 
            font-size: 10px;
            border-left: 3px solid #3498db;
        }
        .calculation-box { 
            border: 1px solid #ddd; 
            padding: 4px; 
            margin-bottom: 4px; 
            font-size: 8px; 
            background-color: #f9f9f9;
        }
        .totals-row { 
            font-weight: bold; 
            background-color: #e8f4fd; 
        }
        .summary-section { 
            margin-top: 12px; 
        }
        .summary-table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 8px; 
        }
        .summary-table td { 
            border: 1px solid #333; 
            padding: 4px; 
        }
        .opening-balance { 
            background-color: #e8f4fd; 
            font-weight: bold; 
        }
        .final-calculations { 
            background-color: #f0f8f0; 
        }
        .subtotal-row { 
            font-weight: bold; 
            background-color: #f5f5f5; 
        }
        .highlight { 
            background-color: #fffacd; 
        }
        .info-box { 
            background-color: #e8f4fd; 
            border-left: 3px solid #3498db; 
            padding: 5px; 
            margin-bottom: 8px; 
            font-size: 8px;
        }
        .formula { 
            font-family: monospace; 
            font-size: 7.5px; 
            color: #666; 
        }
        .status-badge { 
            display: inline-block; 
            padding: 1px 4px; 
            border-radius: 3px; 
            font-size: 7px; 
            font-weight: bold; 
        }
        .footer { 
            margin-top: 15px; 
            font-size: 7px; 
            color: #777; 
            text-align: center; 
            border-top: 1px solid #ddd; 
            padding-top: 5px; 
        }
        .page-break {
            page-break-before: always;
        }
        .no-break {
            page-break-inside: avoid;
        }
    </style>
</head>
<body>

<h2>📊 IN & OUT STOCK REPORT</h2>
<p><?php echo date('F Y', strtotime($month)); ?> | Generated: <?php echo date('d/m/Y H:i:s'); ?></p>

<?php if(isset($saved_data) && $saved_data): ?>
<div class="info-box">
    <strong>Month Status:</strong> 
    <span class="status-badge" style="background-color: 
        <?php 
        $status_colors = [
            1 => '#6c757d',
            2 => '#17a2b8', 
            3 => '#28a745',
            4 => '#dc3545'
        ];
        echo isset($saved_data->status) ? ($status_colors[$saved_data->status] ?? '#6c757d') : '#6c757d';
        ?>; color: white;">
        <?php 
        if(isset($saved_data->status)) {
            $status_text = [
                1 => 'Draft',
                2 => 'Saved',
                3 => 'Confirmed',
                4 => 'Closed'
            ];
            echo $status_text[$saved_data->status] ?? 'Unknown';
        } else {
            echo 'Not Saved';
        }
        ?>
    </span>
    <?php if(isset($saved_data->updatedatetime)): ?>
    | Last Updated: <?php echo date('d/m/Y H:i', strtotime($saved_data->updatedatetime)); ?>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- OPENING BALANCE SECTION -->
<div class="section-title">Opening Balance (Previous Month)</div>
<table class="summary-table">
    <tr>
        <td width="50%" class="opening-balance">IN Opening Balance</td>
        <td width="50%" class="opening-balance">OUT Opening Balance</td>
    </tr>
    <tr>
        <td>
            <?php echo number_format($opening_balance['in'], 4); ?> CFT<br>
            <small class="formula">
                Source: <?php echo $opening_balance['source']; ?>
            </small>
        </td>
        <td>
            <?php echo number_format($opening_balance['out'], 4); ?> CFT<br>
            <small class="formula">
                Source: <?php echo $opening_balance['source']; ?>
            </small>
        </td>
    </tr>
</table>

<!-- IN | OUT TABLE SIDE-BY-SIDE -->
<div class="section-title no-break">Current Month Transactions</div>
<table>
    <tr>
        <th colspan="5" style="background-color:#b0d4f1; text-align:center;">IN STOCK - Raw Materials (GRN Data)</th>
        <th colspan="6" style="background-color:#f1c0b0; text-align:center;">OUT STOCK - Finished Pallets (Production Data)</th>
    </tr>
    <tr>
        <!-- IN Stock Headers -->
        <th width="5%">#</th>
        <th width="15%">Date</th>
        <th width="25%">GRN No</th>
        <th width="20%">Wood Type</th>
        <th width="15%" class="text-right">CFT</th>

        <!-- OUT Stock Headers -->
        <th width="5%">#</th>
        <th width="15%">Date</th>
        <th width="20%">Prod ID</th>
        <th width="20%">Pallet Type</th>
        <th width="15%" class="text-right">Pallets</th>
        <th width="20%" class="text-right">Total CFT</th>
    </tr>
    <tbody>
        <?php
        $max_rows = max(count($grn_data), count($pallet_data));
        for ($i = 0; $i < $max_rows; $i++):
            $in = isset($grn_data[$i]) ? $grn_data[$i] : null;
            $out = isset($pallet_data[$i]) ? $pallet_data[$i] : null;
        ?>
        <tr>
            <!-- IN Stock columns -->
            <td class="text-center"><?php echo ($i+1) ?></td>
            <td><?php echo $in && !empty($in->grn_date) ? date('d/m', strtotime($in->grn_date)) : '' ?></td>
            <td><?php echo $in && !empty($in->grn_number) ? htmlspecialchars($in->grn_number) : '' ?></td>
            <td><?php echo $in && !empty($in->wood_type_name) ? htmlspecialchars($in->wood_type_name) : '' ?></td>
            <td class="text-right"><?php echo $in && !empty($in->total_cft) ? number_format($in->total_cft, 4) : '' ?></td>

            <!-- OUT Stock columns -->
            <td class="text-center"><?php echo ($i+1) ?></td>
            <td><?php echo $out && !empty($out->production_date) ? date('d/m', strtotime($out->production_date)) : '' ?></td>
            <td><?php echo $out && !empty($out->production_id) ? htmlspecialchars($out->production_id) : '' ?></td>
            <td>
                <?php if($out && !empty($out->pallet_name)): ?>
                    <?php echo htmlspecialchars($out->pallet_name); ?>
                    <?php if(isset($out->length) && isset($out->width) && $out->length && $out->width): ?>
                    <small class="formula">(<?php echo $out->length; ?>"×<?php echo $out->width; ?>")</small>
                    <?php endif; ?>
                <?php else: ?>
                    
                <?php endif; ?>
            </td>
            <td class="text-right"><?php echo $out && !empty($out->pallet_qty) ? number_format($out->pallet_qty, 0) : '' ?></td>
            <td class="text-right"><?php echo $out && !empty($out->production_quantity) ? number_format($out->production_quantity, 4) : '' ?></td>
        </tr>
        <?php endfor; ?>

        <!-- Totals Row -->
        <tr class="totals-row">
            <td colspan="4" class="text-right"><strong>Total IN for Month:</strong></td>
            <td class="text-right"><strong><?php echo number_format($current_totals['in'], 4); ?> CFT</strong></td>
            <td colspan="5" class="text-right"><strong>Gross Production for Month:</strong></td>
            <td class="text-right"><strong><?php echo number_format($current_totals['gross_production'], 4); ?> CFT</strong></td>
        </tr>
    </tbody>
</table>

<!-- CALCULATION BREAKDOWN SECTION -->
<div class="summary-section no-break">
    <div class="section-title">Calculation Breakdown</div>
    <table class="summary-table">
        <tr>
            <td width="50%" valign="top">
                <!-- LEFT SIDE - IN STOCK CALCULATION -->
                <div class="calculation-box">
                    <strong>IN STOCK Calculation:</strong><br>
                    <span class="formula">
                        Final IN = (IN Opening + Current IN) - Gross Production
                    </span>
                    <table width="100%" style="border:none; margin-top:3px;">
                        <tr>
                            <td>IN Opening:</td>
                            <td class="text-right"><?php echo number_format($opening_balance['in'], 4); ?> CFT</td>
                        </tr>
                        <tr>
                            <td>Current IN:</td>
                            <td class="text-right">+ <?php echo number_format($current_totals['in'], 4); ?> CFT</td>
                        </tr>
                        <tr>
                            <td>Gross Production:</td>
                            <td class="text-right">- <?php echo number_format($current_totals['gross_production'], 4); ?> CFT</td>
                        </tr>
                        <tr class="subtotal-row">
                            <td><strong>Final IN (Next Opening):</strong></td>
                            <td class="text-right"><strong><?php echo number_format($calculations['final_in'], 4); ?> CFT</strong></td>
                        </tr>
                    </table>
                </div>
            </td>
            
            <td width="50%" valign="top">
                <!-- RIGHT SIDE - OUT STOCK CALCULATION -->
                <div class="calculation-box">
                    <strong>OUT STOCK Calculation:</strong><br>
                    <span class="formula">
                        Final OUT = Net Production - Total Dispatched
                    </span>
                    <table width="100%" style="border:none; margin-top:3px;">
                        <tr>
                            <td>OUT Opening:</td>
                            <td class="text-right"><?php echo number_format($opening_balance['out'], 4); ?> CFT</td>
                        </tr>
                        <tr>
                            <td>Gross Production:</td>
                            <td class="text-right">+ <?php echo number_format($current_totals['gross_production'], 4); ?> CFT</td>
                        </tr>
                        <tr>
                            <td>Waste (<?php echo number_format($current_totals['waste_percentage'], 2); ?>%):</td>
                            <td class="text-right">+ <?php echo number_format($current_totals['waste_amount_cft'], 4); ?> CFT</td>
                        </tr>
                        <tr class="subtotal-row">
                            <td><strong>Net Production:</strong></td>
                            <td class="text-right"><strong><?php echo number_format($current_totals['net_production_cft'], 4); ?> CFT</strong></td>
                        </tr>
                        <tr>
                            <td>Total Dispatched:</td>
                            <td class="text-right">- <?php echo number_format($production_calculations['total_dispatched_cft'], 4); ?> CFT</td>
                        </tr>
                        <tr class="subtotal-row">
                            <td><strong>Final OUT (Next Opening):</strong></td>
                            <td class="text-right"><strong><?php echo number_format($calculations['final_out'], 4); ?> CFT</strong></td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>
</div>

<!-- FINAL SUMMARY SECTION -->
<div class="summary-section no-break">
    <div class="section-title">Final Stock Summary</div>
    <table class="summary-table">
        <tr>
            <td width="25%" class="opening-balance">Final IN Stock<br><small>(Next Month IN Opening)</small></td>
            <td width="25%" class="opening-balance">Final OUT Stock<br><small>(Next Month OUT Opening)</small></td>
            <td width="25%" class="highlight">Net Balance</td>
            <td width="25%">Dispatch Records</td>
        </tr>
        <tr>
            <td class="text-center" style="font-size:11px; font-weight:bold; color:#2c3e50;">
                <?php echo number_format($calculations['final_in'], 4); ?> CFT
            </td>
            <td class="text-center" style="font-size:11px; font-weight:bold; color:#2c3e50;">
                <?php echo number_format($calculations['final_out'], 4); ?> CFT
            </td>
            <td class="text-center" style="font-size:12px; font-weight:bold; color:<?php echo $calculations['net_balance'] >= 0 ? '#27ae60' : '#e74c3c'; ?>;">
                <?php echo number_format($calculations['net_balance'], 4); ?> CFT<br>
                <small style="font-size:7px; color:#7f8c8d;">
                    = Final IN - Final OUT
                </small>
            </td>
            <td class="text-center">
                <?php echo $calculations['dispatch_count']; ?> records<br>
                <small class="formula">
                    <?php echo number_format($production_calculations['total_dispatched_cft'], 4); ?> CFT dispatched
                </small>
            </td>
        </tr>
    </table>
</div>

<!-- TRANSACTION COUNTS -->
<div class="calculation-box" style="text-align:center; background-color:#f8f9fa; margin-top:10px;">
    <strong>Transaction Summary:</strong> 
    <?php echo $calculations['grn_count']; ?> GRN(s) | 
    <?php echo $calculations['pallet_count']; ?> Production(s) | 
    <?php echo $calculations['dispatch_count']; ?> Dispatch Record(s) |
    <?php echo $calculations['total_pallets']; ?> Total Pallets
</div>

<div class="footer">
    Report generated by: IN/OUT Stock Report System | <?php echo date('d/m/Y H:i:s'); ?>
</div>

</body>
</html>
<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Order #<?php echo $po['po_no']; ?> - Dissanayake Enterprises</title>
    <style>
        /* ===== RESET & BASE ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', 'Helvetica', Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #000000;
            margin: 0;
            padding: 15mm;
            background-color: #ffffff;
        }
        
        /* ===== PAGE CONTAINER ===== */
        .page-container {
            max-width: 210mm;
            margin: 0 auto;
            position: relative;
            min-height: 297mm;
        }
        
        /* ===== HEADER SECTION ===== */
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
        }
        
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #000;
            margin-bottom: 5px;
        }
        
        .company-contact {
            font-size: 11px;
            color: #666;
            line-height: 1.6;
        }
        
        /* ===== PO TITLE ===== */
        .po-title {
            text-align: center;
            margin: 20px 0;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }
        
        .po-title h1 {
            font-size: 28px;
            font-weight: bold;
            color: #000;
            margin-bottom: 8px;
        }
        
        .po-number {
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        /* ===== DETAILS SECTIONS ===== */
        .details-container {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            gap: 15px;
        }
        
        .details-left, .details-right {
            width: 48%;
        }
        
        .details-box {
            border: 1px solid #ddd;
            padding: 12px;
            margin-bottom: 12px;
            border-radius: 5px;
            background-color: #fff;
        }
        
        .details-label {
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 8px;
            border-bottom: 1px solid #eee;
            padding-bottom: 4px;
            font-size: 12px;
        }
        
        .details-box div {
            margin-bottom: 5px;
        }
        
        .details-box strong {
            color: #34495e;
            min-width: 110px;
            display: inline-block;
        }
        
        /* ===== STATUS BADGE ===== */
        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status-active { background-color: #007bff; color: white; }
        .status-completed { background-color: #28a745; color: white; }
        .status-cancelled { background-color: #dc3545; color: white; }
        .status-havedo { background-color: #ffc107; color: #000; }
        
        /* ===== ITEMS TABLE ===== */
        .table-container {
            margin: 20px 0;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            overflow: hidden;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }
        
        .items-table th {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 8px;
            text-align: center;
            font-weight: bold;
            color: #2c3e50;
            font-size: 11px;
        }
        
        .items-table td {
            border: 1px solid #dee2e6;
            padding: 8px;
        }
        
        .text-left { text-align: left; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        
        /* ===== TOTALS SECTION ===== */
        .totals-container {
            margin-top: 20px;
            display: flex;
            justify-content: flex-end;
        }
        
        .totals-box {
            width: 300px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            overflow: hidden;
        }
        
        .totals-table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
        }
        
        .totals-table tr {
            border-bottom: 1px solid #eee;
        }
        
        .totals-table td {
            padding: 8px 12px;
            font-size: 12px;
        }
        
        .totals-table tr:last-child {
            background-color: #f8f9fa;
            border-top: 2px solid #2c3e50;
        }
        
        .totals-table tr:last-child td {
            font-weight: bold;
            font-size: 13px;
            color: #000;
        }
        
        /* ===== SIGNATURE SECTION ===== */
        .signature-section {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #000;
        }
        
        .signature-container {
            display: flex;
            justify-content: space-between;
        }
        
        .signature-box {
            width: 45%;
            text-align: center;
        }
        
        .signature-line {
            border-top: 1px solid #000;
            width: 200px;
            margin: 15px auto 5px;
            padding-top: 10px;
        }
        
        .signature-label {
            font-weight: bold;
            font-size: 12px;
        }
        
        .signature-company {
            font-size: 10px;
            color: #666;
        }
        
        /* ===== FOOTER ===== */
        .footer {
            position: absolute;
            bottom: 15mm;
            left: 15mm;
            right: 15mm;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 5px;
        }
        
        /* ===== PRINT STYLES ===== */
        @media print {
            body {
                padding: 10mm;
                margin: 0;
            }
            
            .page-container {
                padding: 0;
            }
            
            .footer {
                position: fixed;
                bottom: 10mm;
                left: 10mm;
                right: 10mm;
            }
        }
    </style>
</head>
<body>
    <div class="page-container">
        <!-- ===== COMPANY HEADER ===== -->
        <div class="header">
            <div class="company-name">DISSANAYAKE ENTERPRISES</div>
            <div class="company-contact">
                Kuliyapitiya Road, Nattandiya | 
                Tel: 032 2250977 / 072 7428649 |
                VAT No: 123456789V
            </div>
        </div>
        
        <!-- ===== PURCHASE ORDER TITLE ===== -->
        <div class="po-title">
            <h1>PURCHASE ORDER</h1>
            <div class="po-number">No: <?php echo $po['po_no']; ?></div>
        </div>
        
        <!-- ===== DETAILS SECTIONS ===== -->
        <div class="details-container">
            <!-- Left Column -->
            <div class="details-left">
                <!-- PO Details -->
                <div class="details-box">
                    <div class="details-label">ORDER INFORMATION</div>
                    <div><strong>PO Date:</strong> <?php echo date('d/m/Y', strtotime($po['po_date'])); ?></div>
                    <div><strong>Status:</strong> 
                        <span class="status-badge status-<?php echo strtolower($po['status_text']); ?>">
                            <?php echo $po['status_text']; ?>
                        </span>
                    </div>
                    <?php if(!empty($po['created_by_name'])): ?>
                    <div><strong>Created By:</strong> <?php echo $po['created_by_name']; ?></div>
                    <?php endif; ?>
                    <div><strong>Created On:</strong> <?php echo date('d/m/Y h:i A', strtotime($po['insertdatetime'])); ?></div>
                </div>
                
                <!-- Quotation Reference -->
                <div class="details-box">
                    <div class="details-label">QUOTATION REFERENCE</div>
                    <?php if(!empty($po['quotation_no'])): ?>
                    <div><strong>Quotation No:</strong> <?php echo $po['quotation_no']; ?></div>
                    <div><strong>Quotation Date:</strong> <?php echo !empty($po['quotation_date']) ? date('d/m/Y', strtotime($po['quotation_date'])) : 'N/A'; ?></div>
                    <div><strong>Valid Until:</strong> <?php echo !empty($po['valid_until']) ? date('d/m/Y', strtotime($po['valid_until'])) : 'N/A'; ?></div>
                    <?php else: ?>
                    <div><em>No quotation reference</em></div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Right Column -->
            <div class="details-right">
                <!-- Customer Details -->
                <div class="details-box">
                    <div class="details-label">CUSTOMER DETAILS</div>
                    <div><strong>Customer:</strong> <?php echo htmlspecialchars($po['customer_name']); ?></div>
                    
                    <?php if(!empty($po['contact_person']) && $po['contact_person'] != '-'): ?>
                    <div><strong>Contact Person:</strong> <?php echo htmlspecialchars($po['contact_person']); ?></div>
                    <?php endif; ?>
                    
                    <?php if(!empty($po['phone']) && $po['phone'] != '-'): ?>
                    <div><strong>Phone:</strong> <?php echo htmlspecialchars($po['phone']); ?></div>
                    <?php endif; ?>
                    
                    <?php if(!empty($po['address']) && $po['address'] != '-'): ?>
                    <div style="margin-top: 5px;">
                        <strong>Address:</strong><br>
                        <?php echo nl2br(htmlspecialchars($po['address'])); ?>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Dispatch Information -->
                <?php if(!empty($dispatch_records)): ?>
                <div class="details-box">
                    <div class="details-label">DISPATCH INFORMATION</div>
                    <?php foreach($dispatch_records as $dispatch): ?>
                    <div><strong>Dispatch No:</strong> <?php echo $dispatch['dispatch_no']; ?></div>
                    <div><strong>Date:</strong> <?php echo date('d/m/Y', strtotime($dispatch['dispatch_date'])); ?></div>
                    <div><strong>Vehicle:</strong> <?php echo $dispatch['vehicle_no']; ?></div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- ===== ITEMS TABLE ===== -->
        <div class="table-container">
            <table class="items-table">
                <thead>
                    <tr>
                        <th width="5%">#</th>
                        <th width="25%">Pallet Type / Description</th>
                        <th width="15%">Dimensions (L×W)</th>
                        <th width="10%">Quantity</th>
                        <th width="20%">Delivery Location</th>
                        <th width="12%">Unit Price (Rs.)</th>
                        <th width="13%">Total Amount (Rs.)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i = 1;
                    $totalQuantity = 0;
                    $subtotal = 0;
                    
                    if (!empty($items)): 
                        foreach ($items as $item): 
                            $itemTotal = floatval($item['unit_price']) * intval($item['quantity']);
                            $subtotal += $itemTotal;
                            $totalQuantity += intval($item['quantity']);
                            
                            // Build dimensions display
                            $dimensions = 'N/A';
                            if (!empty($item['length']) && !empty($item['width'])) {
                                $length = floatval($item['length']);
                                $width = floatval($item['width']);
                                $dimensions = number_format($length, 2) . ' × ' . number_format($width, 2);
                            }
                            
                            // Build location display
                            $locationDisplay = 'Main Address';
                            if (!empty($item['location_name'])) {
                                $locationDisplay = htmlspecialchars($item['location_name']);
                                if (!empty($item['address_line_01']) && $item['address_line_01'] != '-') {
                                    $locationDisplay .= '<br><small>' . htmlspecialchars($item['address_line_01']);
                                    if (!empty($item['address_line_02']) && $item['address_line_02'] != '-') {
                                        $locationDisplay .= ', ' . htmlspecialchars($item['address_line_02']);
                                    }
                                    if (!empty($item['address_line_03']) && $item['address_line_03'] != '-') {
                                        $locationDisplay .= ', ' . htmlspecialchars($item['address_line_03']);
                                    }
                                    if (!empty($item['city']) && $item['city'] != '-') {
                                        $locationDisplay .= ', ' . htmlspecialchars($item['city']);
                                    }
                                    $locationDisplay .= '</small>';
                                }
                            }
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $i++; ?></td>
                        <td class="text-left"><?php echo htmlspecialchars($item['pallet_name']); ?></td>
                        <td class="text-center"><?php echo $dimensions; ?></td>
                        <td class="text-center"><?php echo number_format($item['quantity']); ?></td>
                        <td class="text-left"><?php echo $locationDisplay; ?></td>
                        <td class="text-right"><?php echo number_format($item['unit_price'], 2); ?></td>
                        <td class="text-right"><?php echo number_format($itemTotal, 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center" style="padding: 20px;">
                            No items found in this purchase order
                        </td>
                    </tr>
                    <?php endif; ?>
                    
                    <!-- Summary Row -->
                    <?php if(!empty($items)): ?>
                    <tr style="background-color: #f8f9fa; font-weight: bold;">
                        <td colspan="3" class="text-right">Total Items:</td>
                        <td class="text-center"><?php echo number_format($totalQuantity); ?></td>
                        <td colspan="2" class="text-right">Subtotal:</td>
                        <td class="text-right">Rs. <?php echo number_format($subtotal, 2); ?></td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- ===== TOTALS SECTION ===== -->
        <?php if(!empty($items)): ?>
        <div class="totals-container">
            <div class="totals-box">
                <table class="totals-table">
                    <tr>
                        <td>Total Amount:</td>
                        <td class="text-right">Rs. <?php echo number_format($po['total_amount'], 2); ?></td>
                    </tr>
                    <tr>
                        <td><strong>GRAND TOTAL:</strong></td>
                        <td class="text-right">
                            <strong>Rs. <?php echo number_format($po['total_amount'], 2); ?></strong>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- ===== NOTES SECTION ===== -->
        <?php if(!empty($po['quotation_notes']) && $po['quotation_notes'] != '-'): ?>
        <div class="details-box" style="margin-top: 25px;">
            <div class="details-label">SPECIAL NOTES / INSTRUCTIONS</div>
            <div><?php echo nl2br(htmlspecialchars($po['quotation_notes'])); ?></div>
        </div>
        <?php endif; ?>
        
        <!-- ===== TERMS SECTION ===== -->
        <div class="details-box" style="margin-top: 20px;">
            <div class="details-label">TERMS & CONDITIONS</div>
            <div>
                1. This purchase order is valid for 30 days from the date of issue.<br>
                2. All prices are in Sri Lankan Rupees (LKR).<br>
                3. Delivery as per agreed schedule.<br>
                4. Payment terms: 50% advance, 50% on delivery.<br>
                5. Goods remain property of supplier until full payment is received.
            </div>
        </div>
        
        <!-- ===== SIGNATURE SECTION ===== -->
        <div class="signature-section">
            <div class="signature-container">
                <!-- Supplier Signature -->
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <div class="signature-label">FOR DISSANAYAKE ENTERPRISES</div>
                    <div class="signature-company">
                        Authorized Signature<br>
                        Manager / Proprietor
                    </div>
                </div>
                
                <!-- Customer Signature -->
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <div class="signature-label">FOR CUSTOMER</div>
                    <div class="signature-company">
                        Authorized Signature<br>
                        Name, Stamp & Date
                    </div>
                </div>
            </div>
        </div>
        
        <!-- ===== FOOTER ===== -->
        <div class="footer">
            <div>Generated on: <?php echo date('d/m/Y H:i:s'); ?> | Purchase Order No: <?php echo $po['po_no']; ?></div>
            <div>Page 1 of 1 | © <?php echo date('Y'); ?> Dissanayake Enterprises. All Rights Reserved.</div>
        </div>
    </div>
</body>
</html>
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Get status text
function getStatusText($status) {
    $statusMap = array(
        1 => 'Active',
        2 => 'Inactive',
        3 => 'Processing',
        4 => 'Dispatched',
        5 => 'Completed',
        6 => 'Cancelled',
        7 => 'Deleted'
    );
    return isset($statusMap[$status]) ? $statusMap[$status] : 'Unknown';
}

// Get status CSS class
function getStatusClass($status) {
    $classMap = array(
        1 => 'badge-primary',
        2 => 'badge-secondary',
        3 => 'badge-info',
        4 => 'badge-warning',
        5 => 'badge-success',
        6 => 'badge-danger',
        7 => 'badge-dark'
    );
    return isset($classMap[$status]) ? $classMap[$status] : 'badge-secondary';
}

// Format date
function formatDate($date) {
    if (!$date || $date == '0000-00-00' || $date == '0000-00-00 00:00:00') {
        return 'N/A';
    }
    return date('d/m/Y', strtotime($date));
}

// Format date time
function formatDateTime($datetime) {
    if (!$datetime || $datetime == '0000-00-00 00:00:00') {
        return 'N/A';
    }
    return date('d/m/Y h:i A', strtotime($datetime));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Order #<?php echo 'DO-' . str_pad($order->idtbl_delivery_porder, 5, '0', STR_PAD_LEFT); ?> - Dissanayake Enterprises</title>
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
            border-bottom: 3px solid #000;
            padding-bottom: 15px;
        }
        
        .company-name {
            font-size: 28px;
            font-weight: bold;
            color: #000;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .company-tagline {
            font-size: 14px;
            color: #333;
            margin-bottom: 8px;
            font-style: italic;
        }
        
        .company-contact {
            font-size: 11px;
            color: #666;
            line-height: 1.6;
        }
        
        .company-contact span {
            margin: 0 5px;
        }
        
        /* ===== DELIVERY ORDER TITLE ===== */
        .document-title {
            text-align: center;
            margin: 25px 0;
            padding: 15px;
            background: linear-gradient(to right, #f8f9fa, #e9ecef);
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }
        
        .document-title h1 {
            font-size: 32px;
            font-weight: bold;
            color: #000;
            margin-bottom: 8px;
            text-transform: uppercase;
        }
        
        .document-number {
            font-size: 20px;
            font-weight: bold;
            color: #2c3e50;
            background-color: #fff;
            padding: 8px 20px;
            border-radius: 20px;
            display: inline-block;
            border: 2px solid #2c3e50;
        }
        
        /* ===== DETAILS SECTION ===== */
        .details-container {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
            gap: 20px;
        }
        
        .details-left, .details-right {
            width: 48%;
        }
        
        .details-box {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        
        .details-label {
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
            border-bottom: 2px solid #eee;
            padding-bottom: 5px;
            font-size: 13px;
            text-transform: uppercase;
        }
        
        .details-box div {
            margin-bottom: 6px;
            padding: 2px 0;
        }
        
        .details-box strong {
            color: #34495e;
            min-width: 140px;
            display: inline-block;
        }
        
        /* ===== STATUS BADGE ===== */
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-active { background-color: #007bff; color: #fff; }
        .status-inactive { background-color: #6c757d; color: #fff; }
        .status-processing { background-color: #17a2b8; color: #fff; }
        .status-dispatched { background-color: #ffc107; color: #000; }
        .status-completed { background-color: #28a745; color: #fff; }
        .status-cancelled { background-color: #dc3545; color: #fff; }
        .status-deleted { background-color: #343a40; color: #fff; }
        
        /* ===== CONFIRMATION BADGE ===== */
        .confirm-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }
        
        .confirm-yes { background-color: #28a745; color: #fff; }
        .confirm-no { background-color: #ffc107; color: #000; }
        
        /* ===== ITEMS TABLE ===== */
        .table-container {
            margin: 25px 0;
            overflow: hidden;
            border-radius: 8px;
            border: 1px solid #dee2e6;
            box-shadow: 0 3px 6px rgba(0,0,0,0.05);
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }
        
        .items-table th {
            background: linear-gradient(to bottom, #f8f9fa, #e9ecef);
            border: 1px solid #dee2e6;
            padding: 10px 8px;
            text-align: center;
            font-weight: bold;
            color: #2c3e50;
            font-size: 12px;
            text-transform: uppercase;
        }
        
        .items-table td {
            border: 1px solid #dee2e6;
            padding: 8px;
            vertical-align: middle;
        }
        
        .text-left { text-align: left; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        
        .item-row:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        .item-row:hover {
            background-color: #e9ecef;
        }
        
        /* ===== TOTALS SECTION ===== */
        .totals-section {
            margin-top: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            padding-bottom: 5px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .total-row:last-child {
            border-bottom: none;
            font-weight: bold;
            font-size: 14px;
            color: #000;
        }
        
        /* ===== NOTES SECTION ===== */
        .notes-section {
            margin-top: 30px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }
        
        .notes-title {
            font-weight: bold;
            margin-bottom: 15px;
            color: #2c3e50;
            font-size: 14px;
            text-transform: uppercase;
            border-bottom: 2px solid #dee2e6;
            padding-bottom: 8px;
        }
        
        /* ===== SIGNATURE SECTION ===== */
        .signature-section {
            margin-top: 40px;
            padding-top: 25px;
            border-top: 2px solid #2c3e50;
        }
        
        .signature-container {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        
        .signature-box {
            width: 45%;
            text-align: center;
        }
        
        .signature-line {
            border-top: 1px solid #000;
            width: 250px;
            margin: 25px auto 10px;
            padding-top: 15px;
        }
        
        .signature-label {
            font-weight: bold;
            font-size: 13px;
            color: #2c3e50;
            text-transform: uppercase;
        }
        
        .signature-company {
            font-size: 11px;
            color: #666;
            margin-top: 3px;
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
            padding-top: 8px;
            line-height: 1.4;
        }
        
        .footer-info {
            display: flex;
            justify-content: space-between;
            margin-top: 3px;
        }
        
        /* ===== PRINT STYLES ===== */
        @media print {
            body {
                padding: 10mm;
                margin: 0;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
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
            
            .no-print {
                display: none !important;
            }
            
            .items-table th {
                -webkit-print-color-adjust: exact;
                background: #f8f9fa !important;
            }
        }
        
        /* ===== UTILITY CLASSES ===== */
        .no-data {
            color: #999;
            font-style: italic;
        }
        
        .highlight {
            background-color: #fff3cd;
            padding: 2px 5px;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <div class="page-container">
        <!-- ===== COMPANY HEADER ===== -->
        <div class="header">
            <div class="company-name">DISSANAYAKE ENTERPRISES</div>
            <div class="company-tagline">Quality Wood Products & Pallets Manufacturer</div>
            <div class="company-contact">
                <span>📍 Kuliyapitiya Road, Nattandiya</span> | 
                <span>📞 032 2250977 / 072 7428649</span> | 
                <span>🏢 VAT No: 123456789V</span>
            </div>
        </div>
        
        <!-- ===== DELIVERY ORDER TITLE ===== -->
        <div class="document-title">
            <h1>DELIVERY ORDER</h1>
            <div class="document-number">
                DO-<?php echo str_pad($order->idtbl_delivery_porder, 5, '0', STR_PAD_LEFT); ?>
            </div>
        </div>
        
        <!-- ===== DETAILS SECTION ===== -->
        <div class="details-container">
            <!-- Left Column -->
            <div class="details-left">
                <!-- Delivery Order Details -->
                <div class="details-box">
                    <div class="details-label">Delivery Order Information</div>
                    <div><strong>Order Date:</strong> <?php echo formatDate($order->podate); ?></div>
                    <div><strong>Order ID:</strong> DO-<?php echo str_pad($order->idtbl_delivery_porder, 5, '0', STR_PAD_LEFT); ?></div>
                    <div><strong>Status:</strong> 
                        <span class="status-badge status-<?php echo getStatusText($order->status); ?>">
                            <?php echo getStatusText($order->status); ?>
                        </span>
                    </div>
                    <div><strong>Confirmed:</strong> 
                        <span class="confirm-badge confirm-<?php echo $order->confirmedstatus == 1 ? 'yes' : 'no'; ?>">
                            <?php echo $order->confirmedstatus == 1 ? 'YES' : 'PENDING'; ?>
                        </span>
                    </div>
                </div>
                
                <!-- Customer Details -->
                <div class="details-box">
                    <div class="details-label">Customer Details</div>
                    <div><strong>Customer Name:</strong> <?php echo htmlspecialchars($order->customer_name ?? 'N/A'); ?></div>
                    <?php if(!empty($order->contact_person) && $order->contact_person != '-'): ?>
                    <div><strong>Contact Person:</strong> <?php echo htmlspecialchars($order->contact_person); ?></div>
                    <?php endif; ?>
                    <?php if(!empty($order->phone) && $order->phone != '-'): ?>
                    <div><strong>Phone Number:</strong> <?php echo htmlspecialchars($order->phone); ?></div>
                    <?php endif; ?>
                    <?php if(!empty($order->address) && $order->address != '-'): ?>
                    <div><strong>Address:</strong> <?php echo nl2br(htmlspecialchars($order->address)); ?></div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Right Column -->
            <div class="details-right">
                <!-- Reference Information -->
                <div class="details-box">
                    <div class="details-label">Reference Information</div>
                    <?php if(!empty($order->inquiry_no)): ?>
                    <div><strong>Inquiry No:</strong> <?php echo htmlspecialchars($order->inquiry_no); ?></div>
                    <?php endif; ?>
                    <?php if(!empty($order->po_no)): ?>
                    <div><strong>PO Number:</strong> <?php echo htmlspecialchars($order->po_no); ?></div>
                    <?php endif; ?>
                    <?php if(!empty($order->po_date)): ?>
                    <div><strong>PO Date:</strong> <?php echo formatDate($order->po_date); ?></div>
                    <?php endif; ?>
                    <div><strong>Total Pallets:</strong> <span class="highlight"><?php echo $order->total_qty ?? 0; ?></span></div>
                </div>
                
                <!-- System Information -->
                <div class="details-box">
                    <div class="details-label">System Information</div>
                    <div><strong>Created Date:</strong> <?php echo formatDateTime($order->insertdatetime); ?></div>
                    <div><strong>Last Updated:</strong> <?php echo formatDateTime($order->updatedatetime); ?></div>
                    <div><strong>Created By:</strong> <?php echo $order->tbl_user_idtbl_user ?? 'System'; ?></div>
                </div>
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
                        <th width="10%">Delivery Location</th>
                        <th width="12%">Item Date</th>
                        <th width="8%">Quantity</th>
                        <th width="25%">Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i = 1;
                    $totalQuantity = 0;
                    
                    if (!empty($items)): 
                        foreach ($items as $item): 
                            $totalQuantity += intval($item->quantity);
                            $size = !empty($item->length) && !empty($item->width) ? 
                                   $item->length . ' × ' . $item->width : 
                                   (!empty($item->size) ? $item->size : 'N/A');
                            $itemDate = !empty($item->item_date) && $item->item_date != '0000-00-00' ? 
                                       formatDate($item->item_date) : formatDate($order->podate);
                    ?>
                    <tr class="item-row">
                        <td class="text-center"><?php echo $i++; ?></td>
                        <td class="text-left"><?php echo htmlspecialchars($item->pallet_name ?? 'N/A'); ?></td>
                        <td class="text-center"><?php echo $size; ?></td>
                        <td class="text-center"><?php echo !empty($item->delivery_location_name) ? 
                               htmlspecialchars($item->delivery_location_name) : '-'; ?></td>
                        <td class="text-center"><?php echo $itemDate; ?></td>
                        <td class="text-center"><?php echo $item->quantity; ?></td>
                        <td class="text-left"><?php echo !empty($item->notes) && $item->notes != '-' ? 
                               htmlspecialchars($item->notes) : '-'; ?></td>
                    </tr>
                    <?php 
                        endforeach; 
                    else: 
                    ?>
                    <tr>
                        <td colspan="7" class="text-center no-data" style="padding: 20px;">
                            No items found in this delivery order
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- ===== TOTALS SECTION ===== -->
        <div class="totals-section">
            <div class="total-row">
                <span><strong>Total Number of Items:</strong></span>
                <span><?php echo count($items); ?></span>
            </div>
            <div class="total-row">
                <span><strong>Total Pallets Quantity:</strong></span>
                <span><?php echo $totalQuantity; ?></span>
            </div>
            <div class="total-row">
                <span><strong>Order Total Pallets:</strong></span>
                <span><?php echo $order->total_qty ?? 0; ?></span>
            </div>
        </div>
        
        <!-- ===== NOTES SECTION ===== -->
        <?php if(!empty($order->remarks) && $order->remarks != '-'): ?>
        <div class="notes-section">
            <div class="notes-title">Remarks / Special Instructions</div>
            <div style="padding: 10px; background-color: #fff; border-radius: 5px;">
                <?php echo nl2br(htmlspecialchars($order->remarks)); ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- ===== SIGNATURE SECTION ===== -->
        <div class="signature-section">
            <div class="signature-container">
                <!-- Customer Signature -->
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <div class="signature-label">Customer Signature</div>
                    <div class="signature-company">
                        Name, Stamp & Date<br>
                        _________________________
                    </div>
                </div>
                
                <!-- Company Signature -->
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <div class="signature-label">Authorized Signature</div>
                    <div class="signature-company">
                        Dissanayake Enterprises<br>
                        Manager / Proprietor
                    </div>
                </div>
            </div>
        </div>
        
        <!-- ===== FOOTER ===== -->
        <div class="footer">
            <div>Generated on: <?php echo date('d/m/Y H:i:s'); ?></div>
            <div class="footer-info">
                <span>Delivery Order No: DO-<?php echo str_pad($order->idtbl_delivery_porder, 5, '0', STR_PAD_LEFT); ?></span>
                <span>Page 1 of 1</span>
                <span>© <?php echo date('Y'); ?> Dissanayake Enterprises. All Rights Reserved.</span>
            </div>
        </div>
    </div>
</body>
</html>
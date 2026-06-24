<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotation #<?php echo $quotation['quotation_no']; ?> - Dissanayake Enterprises</title>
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
            margin-bottom: 25px;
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
        
        /* ===== QUOTATION TITLE ===== */
        .quotation-title {
            text-align: center;
            margin: 25px 0;
            padding: 15px;
            background: linear-gradient(to right, #f8f9fa, #e9ecef);
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }
        
        .quotation-title h1 {
            font-size: 32px;
            font-weight: bold;
            color: #000;
            margin-bottom: 8px;
            text-transform: uppercase;
        }
        
        .quotation-number {
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
            background-color: #fff;
            padding: 5px 15px;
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
            min-width: 120px;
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
        
        .status-draft {
            background-color: #ffc107;
            color: #000;
            border: 1px solid #e0a800;
        }
        
        .status-confirmed {
            background-color: #28a745;
            color: #fff;
            border: 1px solid #1e7e34;
        }
        
        .status-deleted {
            background-color: #dc3545;
            color: #fff;
            border: 1px solid #bd2130;
        }
        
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
        .totals-container {
            margin-top: 25px;
            display: flex;
            justify-content: flex-end;
        }
        
        .totals-box {
            width: 350px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 6px rgba(0,0,0,0.05);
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
            padding: 10px 15px;
            font-size: 13px;
        }
        
        .totals-table tr:last-child {
            background: linear-gradient(to right, #f8f9fa, #e9ecef);
            border-top: 2px solid #2c3e50;
        }
        
        .totals-table tr:last-child td {
            font-weight: bold;
            font-size: 14px;
            color: #000;
        }
        
        .amount-cell {
            font-weight: bold;
            color: #2c3e50;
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
        
        .terms-list {
            margin-bottom: 15px;
            padding-left: 20px;
        }
        
        .terms-list li {
            margin-bottom: 8px;
            line-height: 1.5;
        }
        
        .additional-notes {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px dashed #adb5bd;
        }
        
        .additional-notes strong {
            color: #2c3e50;
            display: block;
            margin-bottom: 8px;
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
            
            .page-break {
                page-break-before: always;
                margin-top: 20mm;
            }
        }
        
        /* ===== BORDER BOXES ===== */
        .border-box {
            border: 1px solid #000;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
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
        
        <!-- ===== QUOTATION TITLE ===== -->
        <div class="quotation-title">
            <h1>QUOTATION</h1>
            <div class="quotation-number"><?php echo $quotation['quotation_no']; ?></div>
        </div>
        
        <!-- ===== DETAILS SECTION ===== -->
        <div class="details-container">
            <!-- Left Column -->
            <div class="details-left">
                <!-- Quotation Details -->
                <div class="details-box">
                    <div class="details-label">Quotation Information</div>
                    <div><strong>Quotation Date:</strong> <?php echo date('d/m/Y', strtotime($quotation['quotation_date'])); ?></div>
                    <div><strong>Valid Until:</strong> <?php echo date('d/m/Y', strtotime($quotation['valid_until'])); ?></div>
                    <div><strong>Status:</strong> 
                        <span class="status-badge status-<?php 
                            $status = $quotation['status'];
                            echo ($status == 1) ? 'draft' : (($status == 2) ? 'confirmed' : 'deleted');
                        ?>">
                            <?php echo ($status == 1) ? 'DRAFT' : (($status == 2) ? 'CONFIRMED' : 'DELETED'); ?>
                        </span>
                    </div>
                    
                    <?php if(!empty($quotation['po_no'])): ?>
                    <div style="margin-top: 10px; padding-top: 10px; border-top: 1px dashed #ddd;">
                        <div><strong>PO Number:</strong> <span class="highlight"><?php echo $quotation['po_no']; ?></span></div>
                        <?php if(!empty($quotation['po_date'])): ?>
                        <div><strong>PO Date:</strong> <?php echo date('d/m/Y', strtotime($quotation['po_date'])); ?></div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Inquiry Reference -->
                <div class="details-box">
                    <div class="details-label">Inquiry Reference</div>
                    <?php if(!empty($quotation['inquiry_no'])): ?>
                    <div><strong>Inquiry No:</strong> <?php echo $quotation['inquiry_no']; ?></div>
                    <div><strong>Inquiry Date:</strong> <?php echo !empty($quotation['inquiry_date']) ? date('d/m/Y', strtotime($quotation['inquiry_date'])) : 'N/A'; ?></div>
                    <?php else: ?>
                    <div class="no-data">No inquiry reference</div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Right Column -->
            <div class="details-right">
                <!-- Customer Details -->
                <div class="details-box">
                    <div class="details-label">Customer Details</div>
                    <div><strong>Customer Name:</strong> <?php echo htmlspecialchars($quotation['customer_name']); ?></div>
                    
                    <?php if(!empty($quotation['contact_person']) && $quotation['contact_person'] != '-'): ?>
                    <div><strong>Contact Person:</strong> <?php echo htmlspecialchars($quotation['contact_person']); ?></div>
                    <?php endif; ?>
                    
                    <?php if(!empty($quotation['phone']) && $quotation['phone'] != '-'): ?>
                    <div><strong>Phone Number:</strong> <?php echo htmlspecialchars($quotation['phone']); ?></div>
                    <?php endif; ?>
                    
                    <?php if(!empty($quotation['address']) && $quotation['address'] != '-'): ?>
                    <div style="margin-top: 5px;">
                        <strong>Address:</strong><br>
                        <?php echo nl2br(htmlspecialchars($quotation['address'])); ?>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- System Information -->
                <div class="details-box">
                    <div class="details-label">System Information</div>
                    <div><strong>Created Date:</strong> <?php echo date('d/m/Y h:i A', strtotime($quotation['insertdatetime'])); ?></div>
                    <div><strong>Created By:</strong> <?php echo !empty($quotation['created_by_name']) ? $quotation['created_by_name'] : 'System'; ?></div>
                    
                    <?php if(!empty($quotation['updatedatetime']) && $quotation['updatedatetime'] != $quotation['insertdatetime']): ?>
                    <div><strong>Last Updated:</strong> <?php echo date('d/m/Y h:i A', strtotime($quotation['updatedatetime'])); ?></div>
                    <?php endif; ?>
                    
                    <?php if(!empty($quotation['customer_code'])): ?>
                    <div><strong>Customer Code:</strong> <?php echo $quotation['customer_code']; ?></div>
                    <?php endif; ?>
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
                                if (!empty($item['height'])) {
                                    $height = floatval($item['height']);
                                    $dimensions .= ' × ' . number_format($height, 2);
                                }
                            }
                            
                            // Build location display
                            $locationDisplay = 'Main Address';
                            if (!empty($item['delivery_location'])) {
                                $locationDisplay = htmlspecialchars($item['delivery_location']);
                            } elseif (!empty($item['location_name'])) {
                                $locationDisplay = htmlspecialchars($item['location_name']);
                            }
                    ?>
                    <tr class="item-row">
                        <td class="text-center"><?php echo $i++; ?></td>
                        <td class="text-left"><?php echo htmlspecialchars($item['pallet_name']); ?></td>
                        <td class="text-center"><?php echo $dimensions; ?></td>
                        <td class="text-center"><?php echo number_format($item['quantity']); ?></td>
                        <td class="text-left"><?php echo $locationDisplay; ?></td>
                        <td class="text-right"><?php echo number_format($item['unit_price'], 2); ?></td>
                        <td class="text-right"><?php echo number_format($itemTotal, 2); ?></td>
                    </tr>
                    <?php 
                        endforeach; 
                    else: 
                    ?>
                    <tr>
                        <td colspan="7" class="text-center no-data" style="padding: 20px;">
                            No items found in this quotation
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
                        <td>Subtotal Amount:</td>
                        <td class="text-right amount-cell">Rs. <?php echo number_format($subtotal, 2); ?></td>
                    </tr>
                    
                    <?php if(!empty($quotation['discount']) && floatval($quotation['discount']) > 0): ?>
                    <tr>
                        <td>Discount:</td>
                        <td class="text-right amount-cell" style="color: #dc3545;">
                            - Rs. <?php echo number_format($quotation['discount'], 2); ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                    
                    <?php if(!empty($quotation['tax']) && floatval($quotation['tax']) > 0): ?>
                    <tr>
                        <td>Tax:</td>
                        <td class="text-right amount-cell" style="color: #28a745;">
                            + Rs. <?php echo number_format($quotation['tax'], 2); ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                    
                    <tr>
                        <td><strong>GRAND TOTAL:</strong></td>
                        <td class="text-right">
                            <strong style="font-size: 15px; color: #000;">
                                Rs. <?php echo number_format($quotation['total_amount'], 2); ?>
                            </strong>
                        </td>
                    </tr>
                    
                    <?php 
                    $amountInWords = '';
                    if (!empty($quotation['total_amount'])) {
                        $amount = floatval($quotation['total_amount']);
                        // Simple amount in words function
                        function numberToWords($num) {
                            $ones = array("", "One", "Two", "Three", "Four", "Five", "Six", "Seven", "Eight", "Nine");
                            $tens = array("", "", "Twenty", "Thirty", "Forty", "Fifty", "Sixty", "Seventy", "Eighty", "Ninety");
                            $teens = array("Ten", "Eleven", "Twelve", "Thirteen", "Fourteen", "Fifteen", "Sixteen", "Seventeen", "Eighteen", "Nineteen");
                            
                            if ($num == 0) return "Zero";
                            
                            $words = "";
                            
                            // Handle lakhs
                            if ($num >= 100000) {
                                $lakhs = floor($num / 100000);
                                $words .= numberToWords($lakhs) . " Lakh ";
                                $num %= 100000;
                            }
                            
                            // Handle thousands
                            if ($num >= 1000) {
                                $thousands = floor($num / 1000);
                                $words .= numberToWords($thousands) . " Thousand ";
                                $num %= 1000;
                            }
                            
                            // Handle hundreds
                            if ($num >= 100) {
                                $hundreds = floor($num / 100);
                                $words .= $ones[$hundreds] . " Hundred ";
                                $num %= 100;
                            }
                            
                            // Handle tens and ones
                            if ($num >= 20) {
                                $tensDigit = floor($num / 10);
                                $words .= $tens[$tensDigit] . " ";
                                $num %= 10;
                            } elseif ($num >= 10) {
                                $words .= $teens[$num - 10] . " ";
                                $num = 0;
                            }
                            
                            // Handle ones
                            if ($num > 0) {
                                $words .= $ones[$num] . " ";
                            }
                            
                            return trim($words);
                        }
                        
                        $amountInWords = numberToWords($amount) . " Rupees Only";
                    }
                    ?>
                    <tr>
                        <td colspan="2" style="padding: 15px; font-style: italic; border-top: 1px dashed #ddd;">
                            <strong>Amount in Words:</strong><br>
                            <?php echo $amountInWords; ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- ===== NOTES & TERMS SECTION ===== -->
        <div class="notes-section">
            <div class="notes-title">Terms & Conditions</div>
            
            <ul class="terms-list">
                <li>This quotation is valid until <strong><?php echo date('F j, Y', strtotime($quotation['valid_until'])); ?></strong></li>
                <li>Payment Terms: <strong>50% advance payment</strong>, balance on delivery</li>
                <li>Delivery Time: <strong>2-3 weeks</strong> from order confirmation</li>
                <li>Prices are subject to change without prior notice</li>
                <li>Goods once sold will not be taken back</li>
                <li>All disputes are subject to Nattandiya jurisdiction</li>
                <li>Taxes as applicable will be extra</li>
            </ul>
            
            <?php if(!empty($quotation['notes']) && $quotation['notes'] != '-'): ?>
            <div class="additional-notes">
                <strong>Additional Notes / Special Instructions:</strong>
                <div style="margin-top: 8px; padding: 10px; background-color: #fff; border-radius: 5px; border: 1px solid #dee2e6;">
                    <?php echo nl2br(htmlspecialchars($quotation['notes'])); ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- ===== SIGNATURE SECTION ===== -->
        <div class="signature-section">
            <div class="signature-container">
                <!-- Customer Signature -->
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <div class="signature-label">For Customer</div>
                    <div class="signature-company">
                        Authorized Signature<br>
                        Name, Stamp & Date
                    </div>
                </div>
                
                <!-- Company Signature -->
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <div class="signature-label">For Dissanayake Enterprises</div>
                    <div class="signature-company">
                        Authorized Signature<br>
                        Manager / Proprietor
                    </div>
                </div>
            </div>
        </div>
        
        <!-- ===== FOOTER ===== -->
        <div class="footer">
            <div>Generated on: <?php echo date('d/m/Y H:i:s'); ?></div>
            <div class="footer-info">
                <span>Quotation No: <?php echo $quotation['quotation_no']; ?></span>
                <span>Page 1 of 1</span>
                <span>© <?php echo date('Y'); ?> Dissanayake Enterprises. All Rights Reserved.</span>
            </div>
        </div>
    </div>
</body>
</html>
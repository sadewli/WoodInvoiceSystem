<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Order - <?php echo isset($purchase_order['master']['po_no']) ? $purchase_order['master']['po_no'] : 'N/A'; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            background-color: white;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .company-address {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }
        
        .company-phone {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
        }
        
        .po-title {
            font-size: 20px;
            color: #2c3e50;
            margin-top: 10px;
        }
        
        .section {
            margin-bottom: 20px;
        }
        
        .section-title {
            font-size: 16px;
            font-weight: bold;
            background-color: #f8f9fa;
            padding: 8px 10px;
            border-left: 4px solid #007bff;
            margin-bottom: 10px;
        }
        
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        
        .info-table td {
            padding: 5px 10px;
            border: 1px solid #ddd;
        }
        
        .info-table .label {
            width: 30%;
            font-weight: bold;
            background-color: #f8f9fa;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .items-table th {
            background-color: #2c3e50;
            color: white;
            padding: 8px 10px;
            text-align: left;
            border: 1px solid #2c3e50;
        }
        
        .items-table td {
            padding: 8px 10px;
            border: 1px solid #ddd;
        }
        
        .items-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .total-row {
            font-weight: bold;
            background-color: #e9ecef !important;
        }
        
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 12px;
            color: #666;
        }
        
        .signature-section {
            margin-top: 30px;
        }
        
        .signature-box {
            width: 200px;
            border-top: 1px solid #333;
            padding-top: 5px;
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
        }
        
        .company-stamp {
            float: right;
            width: 150px;
            height: 100px;
            border: 1px solid #333;
            text-align: center;
            padding: 10px;
            margin-top: 20px;
        }
        
        .print-button {
            text-align: center;
            margin-top: 20px;
            margin-bottom: 20px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .status-active { background-color: #007bff; color: white; }
        .status-completed { background-color: #28a745; color: white; }
        .status-cancelled { background-color: #dc3545; color: white; }
        .status-havedo { background-color: #ffc107; color: #212529; }
        
        @media print {
            .print-button {
                display: none;
            }
            
            .container {
                border: none;
                padding: 0;
            }
            
            body {
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="print-button">
        <button onclick="window.print()" style="padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">
            <i class="fas fa-print"></i> Print Purchase Order
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; background-color: #6c757d; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px;">
            <i class="fas fa-times"></i> Close
        </button>
    </div>
    
    <div class="container">
        <!-- Header Section -->
        <div class="header">
            <div class="company-name">DISSANAYAKE ENTERPRISES</div>
            <div class="company-address">Kuliyapitiya Road, Nattandiya</div>
            <div class="company-phone">Telephone: 032 2250977 / 072 7428649</div>
            <div class="po-title">PURCHASE ORDER</div>
        </div>
        
        <?php if (!empty($purchase_order['master'])): ?>
        <!-- PO Information -->
        <div class="section">
            <div class="section-title">Purchase Order Information</div>
            <table class="info-table">
                <tr>
                    <td class="label">PO Number:</td>
                    <td><?php echo htmlspecialchars($purchase_order['master']['po_no']); ?></td>
                    <td class="label">Status:</td>
                    <td>
                        <?php 
                        $status = isset($purchase_order['master']['status']) ? $purchase_order['master']['status'] : 1;
                        $statusClass = '';
                        $statusText = '';
                        
                        switch($status) {
                            case 1: 
                                $statusClass = 'status-active';
                                $statusText = 'Active';
                                break;
                            case 2: 
                                $statusClass = 'status-completed';
                                $statusText = 'Completed';
                                break;
                            case 3: 
                                $statusClass = 'status-cancelled';
                                $statusText = 'Cancelled';
                                break;
                            case 5: 
                                $statusClass = 'status-havedo';
                                $statusText = 'Havedo';
                                break;
                            default:
                                $statusClass = 'status-active';
                                $statusText = 'Active';
                        }
                        ?>
                        <span class="status-badge <?php echo $statusClass; ?>">
                            <?php echo $statusText; ?>
                        </span>
                    </td>
                </tr>
                <tr>
                    <td class="label">PO Date:</td>
                    <td><?php echo isset($purchase_order['master']['po_date']) ? date('Y-m-d', strtotime($purchase_order['master']['po_date'])) : date('Y-m-d'); ?></td>
                    <td class="label">Quotation No:</td>
                    <td><?php echo !empty($purchase_order['master']['quotation_no']) ? htmlspecialchars($purchase_order['master']['quotation_no']) : 'N/A'; ?></td>
                </tr>
                <?php if(!empty($purchase_order['master']['quotation_date'])): ?>
                <tr>
                    <td class="label">Quotation Date:</td>
                    <td><?php echo date('Y-m-d', strtotime($purchase_order['master']['quotation_date'])); ?></td>
                    <td class="label">Valid Until:</td>
                    <td><?php echo !empty($purchase_order['master']['valid_until']) ? date('Y-m-d', strtotime($purchase_order['master']['valid_until'])) : 'N/A'; ?></td>
                </tr>
                <?php endif; ?>
            </table>
        </div>
        
        <!-- Customer Information -->
        <div class="section">
            <div class="section-title">Customer Information</div>
            <table class="info-table">
                <tr>
                    <td class="label">Customer Name:</td>
                    <td colspan="3"><?php echo htmlspecialchars($purchase_order['master']['customer_name']); ?></td>
                </tr>
                <?php if(!empty($purchase_order['master']['contact_person']) && $purchase_order['master']['contact_person'] != '-'): ?>
                <tr>
                    <td class="label">Contact Person:</td>
                    <td colspan="3"><?php echo htmlspecialchars($purchase_order['master']['contact_person']); ?></td>
                </tr>
                <?php endif; ?>
                <?php if(!empty($purchase_order['master']['phone']) && $purchase_order['master']['phone'] != '-'): ?>
                <tr>
                    <td class="label">Phone:</td>
                    <td colspan="3"><?php echo htmlspecialchars($purchase_order['master']['phone']); ?></td>
                </tr>
                <?php endif; ?>
                <?php if(!empty($purchase_order['master']['address']) && $purchase_order['master']['address'] != '-'): ?>
                <tr>
                    <td class="label">Address:</td>
                    <td colspan="3"><?php echo htmlspecialchars($purchase_order['master']['address']); ?></td>
                </tr>
                <?php endif; ?>
            </table>
        </div>
        
        <!-- Order Items -->
        <div class="section">
            <div class="section-title">Order Items</div>
            <?php if (!empty($purchase_order['items'])): ?>
            <table class="items-table">
                <thead>
                    <tr>
                        <th width="5%">#</th>
                        <th width="25%">Pallet Type</th>
                        <th width="15%" class="text-center">Dimensions</th>
                        <th width="10%" class="text-center">Qty</th>
                        <th width="15%" class="text-right">Unit Price</th>
                        <th width="15%" class="text-right">Total</th>
                        <th width="15%">Delivery Location</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $totalAmount = 0;
                    $counter = 1;
                    foreach($purchase_order['items'] as $item): 
                        $totalAmount += floatval($item['total_price']);
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $counter++; ?></td>
                        <td><?php echo htmlspecialchars($item['pallet_name']); ?></td>
                        <td class="text-center"><?php echo htmlspecialchars($item['length']); ?> × <?php echo htmlspecialchars($item['width']); ?></td>
                        <td class="text-center"><?php echo htmlspecialchars($item['quantity']); ?></td>
                        <td class="text-right">Rs. <?php echo number_format($item['unit_price'], 2); ?></td>
                        <td class="text-right">Rs. <?php echo number_format($item['total_price'], 2); ?></td>
                        <td>
                            <?php 
                            $locationText = 'Default Location';
                            if(!empty($item['location_name'])) {
                                $locationText = $item['location_name'];
                                if(!empty($item['address_line_01']) && $item['address_line_01'] != '-') {
                                    $locationText .= ' - ' . $item['address_line_01'];
                                }
                            }
                            echo htmlspecialchars($locationText);
                            ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <!-- Total Row -->
                    <tr class="total-row">
                        <td colspan="5" class="text-right"><strong>Grand Total:</strong></td>
                        <td class="text-right"><strong>Rs. <?php echo number_format($totalAmount, 2); ?></strong></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
            <?php else: ?>
            <div style="padding: 20px; text-align: center; color: #666;">
                No items found for this purchase order.
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Notes Section -->
        <?php if(!empty($purchase_order['master']['quotation_notes'])): ?>
        <div class="section">
            <div class="section-title">Notes</div>
            <div style="padding: 10px; background-color: #f8f9fa; border: 1px solid #ddd; border-radius: 5px;">
                <?php echo nl2br(htmlspecialchars($purchase_order['master']['quotation_notes'])); ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Dispatch Records (if any) -->
        <?php if(!empty($purchase_order['dispatch_records'])): ?>
        <div class="section">
            <div class="section-title">Related Dispatch Records</div>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Dispatch No</th>
                        <th>Date</th>
                        <th>Vehicle No</th>
                        <th>Driver</th>
                        <th>Total Pallets</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($purchase_order['dispatch_records'] as $dispatch): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($dispatch['dispatch_no']); ?></td>
                        <td><?php echo date('Y-m-d', strtotime($dispatch['dispatch_date'])); ?></td>
                        <td><?php echo htmlspecialchars($dispatch['vehicle_no']); ?></td>
                        <td><?php echo htmlspecialchars($dispatch['driver_name']); ?></td>
                        <td class="text-center"><?php echo htmlspecialchars($dispatch['total_pallets']); ?></td>
                        <td>
                            <?php 
                            $dispatchStatus = isset($dispatch['status']) ? $dispatch['status'] : 1;
                            $dispatchStatusText = '';
                            switch($dispatchStatus) {
                                case 1: $dispatchStatusText = 'Draft'; break;
                                case 2: $dispatchStatusText = 'Confirmed'; break;
                                case 3: $dispatchStatusText = 'Loading'; break;
                                case 4: $dispatchStatusText = 'Dispatched'; break;
                                case 5: $dispatchStatusText = 'Delivered'; break;
                                case 6: $dispatchStatusText = 'Cancelled'; break;
                                default: $dispatchStatusText = 'Unknown';
                            }
                            ?>
                            <?php echo $dispatchStatusText; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
        
        <?php else: ?>
        <div style="padding: 40px; text-align: center; color: #dc3545;">
            <h3>Purchase Order Not Found</h3>
            <p>The requested purchase order does not exist or has been deleted.</p>
        </div>
        <?php endif; ?>
        
        <!-- Footer -->
       
            
            <div style="margin-top: 40px; text-align: center; font-size: 10px; color: #999;">
                This is a computer generated purchase order. No signature required.
                <br>Printed on: <?php echo date('Y-m-d H:i:s'); ?>
                <br>System Generated by DISSANAYAKE ENTERPRISES
                <br>Page 1 of 1
            </div>
        </div>
    </div>
    
    <script>
        // Auto print option
        <?php if(isset($auto_print) && $auto_print): ?>
        window.onload = function() {
            window.print();
        };
        <?php endif; ?>
        
        // Close window after print (optional)
        window.onafterprint = function() {
            // Uncomment the line below to automatically close window after print
            // setTimeout(function() { window.close(); }, 500);
        };
    </script>
</body>
</html>
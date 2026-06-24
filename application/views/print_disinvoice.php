<?php 
include "include/header.php";  
include "include/topnavbar.php"; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Invoice - <?php echo $invoice->invoice_no; ?></title>
    <style>
        /* Print-specific styles */
        @media print {
            body {
                font-family: 'Arial', sans-serif;
                font-size: 12px;
                line-height: 1.4;
                color: #000;
                background: #fff;
                margin: 0;
                padding: 20px;
            }
            
            .no-print {
                display: none !important;
            }
            
            .print-header {
                margin-bottom: 20px;
                border-bottom: 2px solid #333;
                padding-bottom: 15px;
            }
            
            .company-info {
                text-align: center;
                margin-bottom: 30px;
            }
            
            .invoice-table {
                width: 100%;
                border-collapse: collapse;
                margin: 20px 0;
            }
            
            .invoice-table th {
                background-color: #f8f9fa;
                border: 1px solid #dee2e6;
                padding: 8px;
                text-align: left;
                font-weight: bold;
            }
            
            .invoice-table td {
                border: 1px solid #dee2e6;
                padding: 8px;
            }
            
            .totals-table {
                width: 50%;
                margin-left: auto;
                margin-top: 20px;
            }
            
            .signature-section {
                margin-top: 50px;
                padding-top: 30px;
                border-top: 1px dashed #333;
            }
            
            .watermark {
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%) rotate(-45deg);
                font-size: 80px;
                color: rgba(0,0,0,0.1);
                z-index: -1;
                pointer-events: none;
            }
            
            .page-break {
                page-break-before: always;
            }
        }
        
        /* Screen styles */
        @media screen {
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background-color: #f8f9fa;
                padding: 20px;
            }
            
            .print-container {
                max-width: 210mm; /* A4 width */
                min-height: 297mm; /* A4 height */
                margin: 0 auto;
                background: white;
                padding: 25mm;
                box-shadow: 0 0 20px rgba(0,0,0,0.1);
                position: relative;
            }
            
            .print-actions {
                text-align: center;
                margin-bottom: 20px;
                padding: 15px;
                background: white;
                border-radius: 5px;
                box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            }
            
            .company-logo {
                max-width: 150px;
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Print Actions (Only shown on screen) -->
    <div class="print-actions no-print">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="fas fa-print"></i> Print Invoice
        </button>
        <button onclick="window.close()" class="btn btn-secondary ml-2">
            <i class="fas fa-times"></i> Close
        </button>
        <button onclick="downloadPDF()" class="btn btn-success ml-2">
            <i class="fas fa-download"></i> Download as PDF
        </button>
    </div>
    
    <!-- Main Print Container -->
    <div class="print-container">
        <!-- Watermark (for paid invoices) -->
        <?php if($invoice->payment_status == 3): ?>
        <div class="watermark">PAID</div>
        <?php endif; ?>
        
        <!-- Company Header -->
        <div class="print-header">
            <div class="company-info">
                <h2 style="margin: 0; color: #2c3e50; border-bottom: 3px solid #3498db; padding-bottom: 10px; display: inline-block;">
                    <?php echo $this->config->item('company_name') ?: 'WOOD MART'; ?>
                </h2>
                <p style="margin: 5px 0; color: #7f8c8d;">
                    <?php echo $this->config->item('company_address') ?: '123 Main Street, Colombo, Sri Lanka'; ?>
                </p>
                <p style="margin: 5px 0; color: #7f8c8d;">
                    Tel: <?php echo $this->config->item('company_phone') ?: '+94 11 234 5678'; ?> | 
                    Email: <?php echo $this->config->item('company_email') ?: 'info@woodmart.lk'; ?>
                </p>
                <p style="margin: 5px 0; color: #7f8c8d;">
                    VAT No: <?php echo $this->config->item('company_vat') ?: 'VAT123456789'; ?>
                </p>
            </div>
            
            <div style="text-align: center; margin: 20px 0;">
                <h1 style="margin: 0; color: #e74c3c; font-size: 28px;">INVOICE</h1>
                <div style="display: inline-block; padding: 5px 15px; background: #f8f9fa; border-radius: 4px; margin-top: 5px;">
                    <strong>No:</strong> <?php echo $invoice->invoice_no; ?>
                </div>
            </div>
        </div>
        
        <!-- Invoice Details Section -->
        <table style="width: 100%; margin-bottom: 30px; border-collapse: collapse;">
            <tr>
                <td style="width: 50%; vertical-align: top;">
                    <h3 style="margin: 0 0 10px 0; color: #2c3e50; font-size: 16px;">BILL TO:</h3>
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 5px;">
                        <p style="margin: 0 0 8px 0; font-weight: bold; font-size: 14px;">
                            <?php echo $invoice->customer_name; ?>
                        </p>
                        <?php if($invoice->contact_person): ?>
                        <p style="margin: 0 0 8px 0; color: #7f8c8d;">
                            Contact: <?php echo $invoice->contact_person; ?>
                        </p>
                        <?php endif; ?>
                        <?php if($invoice->address): ?>
                        <p style="margin: 0 0 8px 0; color: #7f8c8d;">
                            <?php echo nl2br($invoice->address); ?>
                        </p>
                        <?php endif; ?>
                        <?php if($invoice->phone): ?>
                        <p style="margin: 0; color: #7f8c8d;">
                            Tel: <?php echo $invoice->phone; ?>
                        </p>
                        <?php endif; ?>
                    </div>
                </td>
                <td style="width: 50%; vertical-align: top;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <td style="padding: 8px 0; border-bottom: 1px solid #eee;">
                                <strong>Invoice Date:</strong>
                            </td>
                            <td style="padding: 8px 0; border-bottom: 1px solid #eee; text-align: right;">
                                <?php echo date('F d, Y', strtotime($invoice->invoice_date)); ?>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 8px 0; border-bottom: 1px solid #eee;">
                                <strong>Payment Status:</strong>
                            </td>
                            <td style="padding: 8px 0; border-bottom: 1px solid #eee; text-align: right;">
                                <?php 
                                $status_labels = array(
                                    1 => '<span style="color: #e74c3c;">UNPAID</span>',
                                    2 => '<span style="color: #f39c12;">PARTIAL</span>',
                                    3 => '<span style="color: #27ae60;">PAID</span>',
                                    4 => '<span style="color: #95a5a6;">CANCELLED</span>'
                                );
                                echo isset($status_labels[$invoice->payment_status]) ? 
                                    $status_labels[$invoice->payment_status] : 'UNKNOWN';
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 8px 0;">
                                <strong>Invoice Status:</strong>
                            </td>
                            <td style="padding: 8px 0; text-align: right;">
                                <?php 
                                $invoice_status_labels = array(
                                    1 => 'DRAFT',
                                    2 => 'FINALIZED',
                                    3 => 'CANCELLED'
                                );
                                echo isset($invoice_status_labels[$invoice->invoice_status]) ? 
                                    $invoice_status_labels[$invoice->invoice_status] : 'UNKNOWN';
                                ?>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        
        <!-- Invoice Items Table -->
        <h3 style="margin: 20px 0 10px 0; color: #2c3e50; font-size: 16px; border-bottom: 2px solid #3498db; padding-bottom: 5px;">
            INVOICE ITEMS
        </h3>
        
        <table class="invoice-table">
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 35%;">Description</th>
                    <th style="width: 10%; text-align: center;">Qty</th>
                    <th style="width: 15%; text-align: right;">Unit Price (LKR)</th>
                    <th style="width: 15%; text-align: right;">Total (LKR)</th>
                    <th style="width: 20%;">Dispatch</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $item_count = 1;
                $total_qty = 0;
                $total_amount = 0;
                
                if(isset($invoice->items) && !empty($invoice->items)) {
                    foreach($invoice->items as $item): 
                        $total_qty += $item->quantity;
                        $total_amount += $item->total_price;
                ?>
                <tr>
                    <td><?php echo $item_count++; ?></td>
                    <td>
                        <strong><?php echo $item->pallet_name; ?></strong>
                        <?php if($item->length > 0 || $item->width > 0): ?>
                        <br>
                        <small style="color: #7f8c8d;">
                            Size: <?php 
                                echo ($item->length > 0 ? $item->length . '"' : '');
                                echo ($item->width > 0 ? ' × ' . $item->width . '"' : '');
                            ?>
                        </small>
                        <?php endif; ?>
                    </td>
                    <td style="text-align: center;"><?php echo $item->quantity; ?></td>
                    <td style="text-align: right;"><?php echo number_format($item->unit_price, 2); ?></td>
                    <td style="text-align: right; font-weight: bold;"><?php echo number_format($item->total_price, 2); ?></td>
                    <td>
                        <small style="color: #7f8c8d;">
                            Dispatch ID: <?php echo $item->dispatch_id; ?>
                            <?php if($item->dispatch_item_id): ?>
                            <br>Item ID: <?php echo $item->dispatch_item_id; ?>
                            <?php endif; ?>
                        </small>
                    </td>
                </tr>
                <?php 
                    endforeach;
                } else {
                    // Fallback if items are not loaded
                    if(isset($invoice->total_amount)) {
                        $total_amount = $invoice->total_amount;
                ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 20px;">
                        <em>Item details not available</em>
                    </td>
                </tr>
                <?php
                    }
                }
                ?>
            </tbody>
        </table>
        
        <!-- Totals Section -->
        <table class="totals-table">
            <tr>
                <td style="padding: 8px; border: 1px solid #dee2e6; text-align: right;"><strong>Sub Total:</strong></td>
                <td style="padding: 8px; border: 1px solid #dee2e6; text-align: right; width: 40%;">
                    LKR <?php echo number_format($total_amount, 2); ?>
                </td>
            </tr>
            
            <?php if($invoice->discount_amount > 0): ?>
            <tr>
                <td style="padding: 8px; border: 1px solid #dee2e6; text-align: right;"><strong>Discount:</strong></td>
                <td style="padding: 8px; border: 1px solid #dee2e6; text-align: right; color: #e74c3c;">
                    - LKR <?php echo number_format($invoice->discount_amount, 2); ?>
                </td>
            </tr>
            <?php endif; ?>
            
            <?php if($invoice->tax_amount > 0): ?>
            <tr>
                <td style="padding: 8px; border: 1px solid #dee2e6; text-align: right;">
                    <strong>Tax (<?php echo $invoice->tax_name ?? 'VAT'; ?>):</strong>
                </td>
                <td style="padding: 8px; border: 1px solid #dee2e6; text-align: right;">
                    LKR <?php echo number_format($invoice->tax_amount, 2); ?>
                </td>
            </tr>
            <?php endif; ?>
            
            <?php if($invoice->ss_amount > 0): ?>
            <tr>
                <td style="padding: 8px; border: 1px solid #dee2e6; text-align: right;">
                    <strong>SS Charge (<?php echo $invoice->ss_name ?? 'SS'; ?>):</strong>
                </td>
                <td style="padding: 8px; border: 1px solid #dee2e6; text-align: right;">
                    LKR <?php echo number_format($invoice->ss_amount, 2); ?>
                </td>
            </tr>
            <?php endif; ?>
            
            <tr style="background-color: #f8f9fa;">
                <td style="padding: 10px; border: 1px solid #dee2e6; text-align: right; font-size: 14px;">
                    <strong>NET AMOUNT:</strong>
                </td>
                <td style="padding: 10px; border: 1px solid #dee2e6; text-align: right; font-size: 16px; font-weight: bold; color: #27ae60;">
                    LKR <?php echo number_format($invoice->net_amount, 2); ?>
                </td>
            </tr>
            
            <?php 
            // Calculate payment summary if not already available
            $paid_amount = 0;
            $remaining_balance = $invoice->net_amount;
            
            // Try to get payment summary
            if(isset($invoice->payment_summary)) {
                $paid_amount = $invoice->payment_summary['total_paid'] ?? 0;
                $remaining_balance = $invoice->payment_summary['remaining_balance'] ?? $invoice->net_amount;
            }
            
            if($paid_amount > 0): 
            ?>
            <tr>
                <td style="padding: 8px; border: 1px solid #dee2e6; text-align: right;"><strong>Paid Amount:</strong></td>
                <td style="padding: 8px; border: 1px solid #dee2e6; text-align: right; color: #27ae60;">
                    LKR <?php echo number_format($paid_amount, 2); ?>
                </td>
            </tr>
            <tr style="background-color: #fff8e1;">
                <td style="padding: 8px; border: 1px solid #dee2e6; text-align: right; font-weight: bold;">Balance Due:</td>
                <td style="padding: 8px; border: 1px solid #dee2e6; text-align: right; font-weight: bold; color: #f39c12;">
                    LKR <?php echo number_format($remaining_balance, 2); ?>
                </td>
            </tr>
            <?php endif; ?>
        </table>
        
        <!-- Payment Terms and Notes -->
        <div style="margin-top: 30px;">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="width: 60%; vertical-align: top; padding-right: 20px;">
                        <h4 style="margin: 0 0 10px 0; color: #2c3e50; font-size: 14px;">PAYMENT TERMS</h4>
                        <div style="background: #f8f9fa; padding: 10px; border-radius: 4px; font-size: 11px;">
                            <p style="margin: 0 0 5px 0;">
                                • Payment due within 30 days from invoice date
                            </p>
                            <p style="margin: 0 0 5px 0;">
                                • Late payment interest: 1.5% per month
                            </p>
                            <p style="margin: 0;">
                                • Bank details available on request
                            </p>
                        </div>
                    </td>
                    <td style="width: 40%; vertical-align: top;">
                        <h4 style="margin: 0 0 10px 0; color: #2c3e50; font-size: 14px;">REMARKS</h4>
                        <div style="background: #f8f9fa; padding: 10px; border-radius: 4px; min-height: 60px; font-size: 11px;">
                            <?php echo nl2br($invoice->remarks ?: 'No remarks'); ?>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
        
        <!-- Signature Section -->
        <div class="signature-section">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="width: 50%; text-align: center;">
                        <div style="border-top: 1px solid #333; width: 200px; margin: 0 auto; padding-top: 10px;">
                            <p style="margin: 0; font-weight: bold;">Authorized Signature</p>
                            <p style="margin: 5px 0 0 0; color: #7f8c8d; font-size: 11px;">For <?php echo $this->config->item('company_name') ?: 'WOOD MART'; ?></p>
                        </div>
                    </td>
                    <td style="width: 50%; text-align: center;">
                        <div style="border-top: 1px solid #333; width: 200px; margin: 0 auto; padding-top: 10px;">
                            <p style="margin: 0; font-weight: bold;">Customer Signature</p>
                            <p style="margin: 5px 0 0 0; color: #7f8c8d; font-size: 11px;">Received with thanks</p>
                        </div>
                    </td>
                </tr>
            </table>
            
            <div style="text-align: center; margin-top: 20px; font-size: 10px; color: #95a5a6;">
                <p style="margin: 0;">
                    This is a computer generated invoice. No signature required for validity.
                </p>
                <p style="margin: 5px 0 0 0;">
                    Invoice generated on: <?php echo date('F d, Y h:i A'); ?>
                </p>
            </div>
        </div>
        
        <!-- Footer -->
        <div style="margin-top: 40px; padding-top: 15px; border-top: 1px solid #eee; text-align: center; font-size: 10px; color: #95a5a6;">
            <p style="margin: 0;">
                <?php echo $this->config->item('company_name') ?: 'WOOD MART'; ?> | 
                <?php echo $this->config->item('company_address') ?: '123 Main Street, Colombo, Sri Lanka'; ?> | 
                Tel: <?php echo $this->config->item('company_phone') ?: '+94 11 234 5678'; ?>
            </p>
            <p style="margin: 5px 0 0 0;">
                Thank you for your business!
            </p>
        </div>
    </div>
    
    <!-- JavaScript for additional functionality -->
    <script>
        // Function to download as PDF (requires html2pdf library)
        function downloadPDF() {
            // Check if html2pdf is available
            if (typeof html2pdf !== 'undefined') {
                const element = document.querySelector('.print-container');
                const opt = {
                    margin:       10,
                    filename:     'Invoice_<?php echo $invoice->invoice_no; ?>.pdf',
                    image:        { type: 'jpeg', quality: 0.98 },
                    html2canvas:  { scale: 2, useCORS: true },
                    jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
                };
                
                // Show loading
                Swal.fire({
                    title: 'Generating PDF...',
                    text: 'Please wait while we generate your PDF document',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Generate PDF
                html2pdf().set(opt).from(element).save().then(() => {
                    Swal.close();
                    Swal.fire({
                        title: 'Success!',
                        text: 'PDF downloaded successfully',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    });
                }).catch(error => {
                    Swal.close();
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to generate PDF: ' + error,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                });
            } else {
                // Fallback to print if html2pdf not available
                Swal.fire({
                    title: 'Info',
                    text: 'PDF export requires additional library. Printing instead.',
                    icon: 'info',
                    confirmButtonText: 'Print'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.print();
                    }
                });
            }
        }
        
        // Auto-print option (if parameter present)
        <?php if(isset($_GET['autoprint']) && $_GET['autoprint'] == 'true'): ?>
        window.onload = function() {
            window.print();
        }
        <?php endif; ?>
        
        // Add print event listener
        window.addEventListener('afterprint', function(event) {
            // Optional: Close window after printing
            // setTimeout(function() {
            //     window.close();
            // }, 500);
        });
    </script>
    
    <!-- Optional: Include html2pdf library for PDF download -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>
    
    <!-- Optional: Include SweetAlert for better alerts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</body>
</html>
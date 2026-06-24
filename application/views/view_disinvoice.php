<?php 
include "include/header.php";  
include "include/topnavbar.php"; 
?>
<div id="layoutSidenav" class="d-flex flex-column flex-lg-row">
    <div id="layoutSidenav_nav" class="flex-shrink-0">
        <?php include "include/menubar.php"; ?>
    </div>
    <div id="layoutSidenav_content" class="flex-grow-1">
        <main>
            <div class="page-header page-header-light bg-white shadow">
                <div class="container-fluid">
                    <div class="page-header-content py-3">
                        <div class="row align-items-center justify-content-between">
                            <div class="col-auto">
                                <h1 class="page-header-title font-weight-light">
                                    <div class="page-header-icon"><i data-feather="eye"></i></div>
                                    <span>INVOICE DETAILS</span>
                                </h1>
                            </div>
                            <div class="col-auto">
                                <div class="btn-group" role="group">
                                    <a href="<?php echo base_url(); ?>Disinvoice/PrintInvoice/<?php echo $invoice->idtbl_invoice_master; ?>" target="_blank" class="btn btn-warning">
                                        <i class="fas fa-print mr-1"></i> PRINT
                                    </a>
                                    <a href="<?php echo base_url(); ?>Disinvoice/InvoiceList" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left mr-1"></i> BACK TO LIST
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <?php if($invoice): ?>
                <div class="row">
                    <div class="col-lg-8">
                        <!-- Invoice Details Card -->
                        <div class="card shadow-sm mb-3">
                            <div class="card-header bg-primary text-white py-2">
                                <h6 class="mb-0">
                                    <i class="fas fa-file-invoice mr-2"></i>INVOICE INFORMATION
                                    <span class="float-right">
                                        <?php 
                                        $payment_status = $invoice->payment_status ?? 1;
                                        $status_badges = [
                                            1 => '<span class="badge badge-danger">UNPAID</span>',
                                            2 => '<span class="badge badge-warning">PARTIAL</span>',
                                            3 => '<span class="badge badge-success">PAID</span>',
                                            4 => '<span class="badge badge-secondary">CANCELLED</span>'
                                        ];
                                        echo isset($status_badges[$payment_status]) ? $status_badges[$payment_status] : $status_badges[1];
                                        ?>
                                    </span>
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group row mb-2">
                                            <label class="col-sm-4 col-form-label font-weight-bold">Invoice No:</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control bg-light" value="<?php echo $invoice->invoice_no ?? ''; ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-2">
                                            <label class="col-sm-4 col-form-label font-weight-bold">Invoice Date:</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control bg-light" value="<?php echo isset($invoice->invoice_date) ? date('Y-m-d', strtotime($invoice->invoice_date)) : ''; ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-2">
                                            <label class="col-sm-4 col-form-label font-weight-bold">Customer:</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control bg-light" value="<?php echo $invoice->customer_name ?? ''; ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-2">
                                            <label class="col-sm-4 col-form-label font-weight-bold">Contact Person:</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control bg-light" value="<?php echo $invoice->contact_person ?? '-'; ?>" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group row mb-2">
                                            <label class="col-sm-4 col-form-label font-weight-bold">Phone:</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control bg-light" value="<?php echo $invoice->phone ?? '-'; ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-2">
                                            <label class="col-sm-4 col-form-label font-weight-bold">Address:</label>
                                            <div class="col-sm-8">
                                                <textarea class="form-control bg-light" rows="2" readonly><?php echo $invoice->address ?? '-'; ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-2">
                                            <label class="col-sm-4 col-form-label font-weight-bold">Customer Code:</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control bg-light" value="<?php echo $invoice->customer_code ?? '-'; ?>" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Dispatch Information -->
                                <?php if(isset($invoice->dispatch_ids) && !empty($invoice->dispatch_ids)): ?>
                                <div class="row mt-3">
                                    <div class="col-md-12">
                                        <div class="alert alert-info p-2">
                                            <h6 class="mb-2"><i class="fas fa-shipping-fast mr-2"></i>Dispatch Information</h6>
                                            <div class="form-group row mb-1">
                                                <label class="col-sm-3 col-form-label small font-weight-bold">Dispatch IDs:</label>
                                                <div class="col-sm-9">
                                                    <input type="text" class="form-control form-control-sm bg-light" value="<?php echo $invoice->dispatch_ids ?? '-'; ?>" readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>
                                
                                <!-- Tax & SS Information -->
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="card border-info mb-2">
                                            <div class="card-header bg-info text-white py-1">
                                                <h6 class="mb-0"><i class="fas fa-percentage mr-2"></i>Tax Information</h6>
                                            </div>
                                            <div class="card-body p-2">
                                                <div class="form-group row mb-1">
                                                    <label class="col-sm-5 col-form-label small">Tax Name:</label>
                                                    <div class="col-sm-7">
                                                        <input type="text" class="form-control form-control-sm bg-light" value="<?php echo $invoice->tax_name ?? '-'; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="form-group row mb-1">
                                                    <label class="col-sm-5 col-form-label small">Tax Rate:</label>
                                                    <div class="col-sm-7">
                                                        <input type="text" class="form-control form-control-sm bg-light" value="<?php echo isset($invoice->tax_rate) ? $invoice->tax_rate . '%' : '-'; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="form-group row mb-0">
                                                    <label class="col-sm-5 col-form-label small">Tax Amount:</label>
                                                    <div class="col-sm-7">
                                                        <input type="text" class="form-control form-control-sm bg-light text-right font-weight-bold" value="LKR <?php echo isset($invoice->tax_amount) ? number_format($invoice->tax_amount, 2) : '0.00'; ?>" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card border-warning mb-2">
                                            <div class="card-header bg-warning text-white py-1">
                                                <h6 class="mb-0"><i class="fas fa-percentage mr-2"></i>SS Information</h6>
                                            </div>
                                            <div class="card-body p-2">
                                                <div class="form-group row mb-1">
                                                    <label class="col-sm-5 col-form-label small">SS Name:</label>
                                                    <div class="col-sm-7">
                                                        <input type="text" class="form-control form-control-sm bg-light" value="<?php echo $invoice->ss_name ?? '-'; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="form-group row mb-1">
                                                    <label class="col-sm-5 col-form-label small">SS Rate:</label>
                                                    <div class="col-sm-7">
                                                        <input type="text" class="form-control form-control-sm bg-light" value="<?php echo isset($invoice->ss_rate) ? $invoice->ss_rate . '%' : '-'; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="form-group row mb-0">
                                                    <label class="col-sm-5 col-form-label small">SS Amount:</label>
                                                    <div class="col-sm-7">
                                                        <input type="text" class="form-control form-control-sm bg-light text-right font-weight-bold" value="LKR <?php echo isset($invoice->ss_amount) ? number_format($invoice->ss_amount, 2) : '0.00'; ?>" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Remarks -->
                                <?php if(!empty($invoice->remarks)): ?>
                                <div class="row mt-3">
                                    <div class="col-md-12">
                                        <div class="form-group mb-0">
                                            <label class="font-weight-bold">Remarks:</label>
                                            <div class="alert alert-light">
                                                <?php echo nl2br(htmlspecialchars($invoice->remarks)); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Invoice Items Card -->
                        <div class="card shadow-sm">
                            <div class="card-header bg-success text-white py-2">
                                <h6 class="mb-0">
                                    <i class="fas fa-boxes mr-2"></i>INVOICE ITEMS
                                    <span class="float-right">
                                        <span class="badge badge-light"><?php echo isset($invoice->items) ? count($invoice->items) : 0; ?> Items</span>
                                    </span>
                                </h6>
                            </div>
                            <div class="card-body">
                                <?php if(isset($invoice->items) && !empty($invoice->items)): ?>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered">
                                        <thead class="thead-light">
                                            <tr>
                                                <th width="3%">#</th>
                                                <th width="5%">Dispatch</th>
                                                <th width="30%">Pallet</th>
                                                <th width="8%" class="text-center">Qty</th>
                                                <th width="15%" class="text-right">Unit Price</th>
                                                <th width="15%" class="text-right">Total</th>
                                                <th width="10%">Source</th>
                                                <th width="14%">Location</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $totalQty = 0;
                                            $totalAmount = 0;
                                            $currentDispatch = '';
                                            $itemCount = 0;
                                            
                                            // Group items by dispatch
                                            $groupedItems = [];
                                            foreach($invoice->items as $item) {
                                                $dispatchId = $item->dispatch_id ?? '0';
                                                if(!isset($groupedItems[$dispatchId])) {
                                                    $groupedItems[$dispatchId] = [];
                                                }
                                                $groupedItems[$dispatchId][] = $item;
                                            }
                                            
                                            // Display grouped items
                                            foreach($groupedItems as $dispatchId => $items):
                                                // Get dispatch info if available
                                                $dispatchInfo = null;
                                                if($dispatchId != '0') {
                                                    // You can load dispatch info here if needed
                                                }
                                            ?>
                                            <!-- Dispatch Header -->
                                            <tr class="table-info">
                                                <td colspan="8" class="font-weight-bold">
                                                    <i class="fas fa-shipping-fast mr-2"></i>
                                                    <?php 
                                                    if($dispatchId != '0') {
                                                        echo "Dispatch ID: " . $dispatchId;
                                                    } else {
                                                        echo "Dispatch Information Not Available";
                                                    }
                                                    ?>
                                                    <span class="badge badge-light ml-2"><?php echo count($items); ?> items</span>
                                                </td>
                                            </tr>
                                            
                                            <!-- Items for this dispatch -->
                                            <?php foreach($items as $index => $item): 
                                                $itemCount++;
                                                $totalQty += $item->quantity;
                                                $totalAmount += $item->total_price;
                                            ?>
                                            <tr>
                                                <td><?php echo $itemCount; ?></td>
                                                <td><small class="text-muted"><?php echo $dispatchId != '0' ? $dispatchId : '-'; ?></small></td>
                                                <td><?php echo htmlspecialchars($item->pallet_name ?? 'Unknown'); ?></td>
                                                <td class="text-center"><?php echo $item->quantity; ?></td>
                                                <td class="text-right"><?php echo number_format($item->unit_price, 2); ?></td>
                                                <td class="text-right font-weight-bold"><?php echo number_format($item->total_price, 2); ?></td>
                                                <td><small><?php echo htmlspecialchars($item->quotation_no ?? 'Default'); ?></small></td>
                                                <td><small><?php echo htmlspecialchars($item->delivery_location_name ?? $item->location_name ?? '-'); ?></small></td>
                                            </tr>
                                            <?php endforeach; ?>
                                            <?php endforeach; ?>
                                        </tbody>
                                        <tfoot>
                                            <tr class="table-secondary">
                                                <td colspan="3" class="text-right font-weight-bold">TOTALS:</td>
                                                <td class="text-center font-weight-bold"><?php echo $totalQty; ?></td>
                                                <td class="text-right font-weight-bold">-</td>
                                                <td class="text-right font-weight-bold"><?php echo number_format($totalAmount, 2); ?></td>
                                                <td colspan="2"></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                <?php else: ?>
                                <div class="alert alert-warning text-center py-4">
                                    <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                                    <h5>No Items Found</h5>
                                    <p class="mb-0">This invoice doesn't contain any items.</p>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Column - Summary & Payment -->
                    <div class="col-lg-4">
                        <!-- Summary Card -->
                        <div class="card shadow-sm mb-3">
                            <div class="card-header bg-info text-white py-2">
                                <h6 class="mb-0">
                                    <i class="fas fa-calculator mr-2"></i>AMOUNT SUMMARY
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <tbody>
                                            <tr>
                                                <td class="text-right font-weight-bold">Sub Total:</td>
                                                <td width="50%">
                                                    <div class="input-group input-group-sm">
                                                        <input type="text" class="form-control bg-light text-right font-weight-bold" value="LKR <?php echo isset($invoice->total_amount) ? number_format($invoice->total_amount, 2) : '0.00'; ?>" readonly>
                                                        <div class="input-group-append">
                                                            <span class="input-group-text">LKR</span>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-right font-weight-bold">Discount:</td>
                                                <td>
                                                    <div class="input-group input-group-sm">
                                                        <input type="text" class="form-control bg-light text-right font-weight-bold" value="LKR <?php echo isset($invoice->discount_amount) ? number_format($invoice->discount_amount, 2) : '0.00'; ?>" readonly>
                                                        <div class="input-group-append">
                                                            <span class="input-group-text">LKR</span>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-right font-weight-bold">Tax (VAT):</td>
                                                <td>
                                                    <div class="input-group input-group-sm">
                                                        <input type="text" class="form-control bg-light text-right font-weight-bold" value="LKR <?php echo isset($invoice->tax_amount) ? number_format($invoice->tax_amount, 2) : '0.00'; ?>" readonly>
                                                        <div class="input-group-append">
                                                            <span class="input-group-text">LKR</span>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-right font-weight-bold">Tax (SS):</td>
                                                <td>
                                                    <div class="input-group input-group-sm">
                                                        <input type="text" class="form-control bg-light text-right font-weight-bold" value="LKR <?php echo isset($invoice->ss_amount) ? number_format($invoice->ss_amount, 2) : '0.00'; ?>" readonly>
                                                        <div class="input-group-append">
                                                            <span class="input-group-text">LKR</span>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr class="border-top">
                                                <td class="text-right font-weight-bold" style="font-size: 1.1em;">GRAND TOTAL:</td>
                                                <td>
                                                    <div class="input-group input-group-sm">
                                                        <input type="text" class="form-control bg-light text-right font-weight-bold text-success" style="font-size: 1.1em;" value="LKR <?php echo isset($invoice->net_amount) ? number_format($invoice->net_amount, 2) : '0.00'; ?>" readonly>
                                                        <div class="input-group-append">
                                                            <span class="input-group-text">LKR</span>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <!-- Payment Status -->
                                <div class="mt-3 p-3 border rounded">
                                    <h6 class="font-weight-bold mb-2"><i class="fas fa-money-bill-wave mr-2"></i>Payment Status</h6>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="font-weight-bold">Status:</span>
                                        <span>
                                            <?php 
                                            $payment_status = $invoice->payment_status ?? 1;
                                            $status_labels = [
                                                1 => '<span class="badge badge-danger">UNPAID</span>',
                                                2 => '<span class="badge badge-warning">PARTIAL</span>',
                                                3 => '<span class="badge badge-success">PAID</span>',
                                                4 => '<span class="badge badge-secondary">CANCELLED</span>'
                                            ];
                                            echo isset($status_labels[$payment_status]) ? $status_labels[$payment_status] : $status_labels[1];
                                            ?>
                                        </span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <span class="font-weight-bold">Invoice Status:</span>
                                        <span>
                                            <?php 
                                            $invoice_status = $invoice->invoice_status ?? 1;
                                            $invoice_status_labels = [
                                                1 => '<span class="badge badge-info">DRAFT</span>',
                                                2 => '<span class="badge badge-success">FINALIZED</span>',
                                                3 => '<span class="badge badge-secondary">CANCELLED</span>'
                                            ];
                                            echo isset($invoice_status_labels[$invoice_status]) ? $invoice_status_labels[$invoice_status] : $invoice_status_labels[1];
                                            ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Payment Actions Card -->
                        <div class="card shadow-sm mb-3">
                            <div class="card-header bg-success text-white py-2">
                                <h6 class="mb-0">
                                    <i class="fas fa-credit-card mr-2"></i>PAYMENT ACTIONS
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="text-center">
                                    <?php if(($invoice->payment_status ?? 1) != 3): // Not Paid ?>
                                    <button class="btn btn-success btn-block mb-2" onclick="showPaymentModal(<?php echo $invoice->idtbl_invoice_master; ?>, '<?php echo $invoice->invoice_no; ?>')">
                                        <i class="fas fa-money-bill-wave mr-2"></i> MAKE PAYMENT
                                    </button>
                                    <?php else: ?>
                                    <button class="btn btn-secondary btn-block mb-2" onclick="showPaymentModal(<?php echo $invoice->idtbl_invoice_master; ?>, '<?php echo $invoice->invoice_no; ?>')">
                                        <i class="fas fa-history mr-2"></i> VIEW PAYMENTS
                                    </button>
                                    <?php endif; ?>
                                    
                                    <div class="btn-group btn-block" role="group">
                                        <a href="<?php echo base_url(); ?>Disinvoice/PrintInvoice/<?php echo $invoice->idtbl_invoice_master; ?>" target="_blank" class="btn btn-warning">
                                            <i class="fas fa-print mr-1"></i> PRINT
                                        </a>
                                        <?php if(($invoice->invoice_status ?? 1) == 1): // Draft status ?>
                                        <button class="btn btn-danger" onclick="deleteInvoice(<?php echo $invoice->idtbl_invoice_master; ?>)">
                                            <i class="fas fa-trash mr-1"></i> DELETE
                                        </button>
                                        <?php else: ?>
                                        <button class="btn btn-danger" disabled title="Cannot delete finalized invoice">
                                            <i class="fas fa-trash mr-1"></i> DELETE
                                        </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- System Information Card -->
                        <div class="card shadow-sm">
                            <div class="card-header bg-secondary text-white py-2">
                                <h6 class="mb-0">
                                    <i class="fas fa-info-circle mr-2"></i>SYSTEM INFORMATION
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="small">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-muted">Created Date:</span>
                                        <span class="font-weight-bold"><?php echo isset($invoice->insertdatetime) ? date('Y-m-d H:i', strtotime($invoice->insertdatetime)) : '-'; ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-muted">Last Updated:</span>
                                        <span class="font-weight-bold"><?php echo isset($invoice->updatedatetime) ? date('Y-m-d H:i', strtotime($invoice->updatedatetime)) : '-'; ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-muted">Created By:</span>
                                        <span class="font-weight-bold"><?php echo $invoice->created_by ?? 'System'; ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Invoice ID:</span>
                                        <span class="font-weight-bold"><?php echo $invoice->idtbl_invoice_master ?? '-'; ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div class="card shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                        <h4>Invoice Not Found</h4>
                        <p class="text-muted">The requested invoice could not be found.</p>
                        <a href="<?php echo base_url(); ?>Disinvoice/InvoiceList" class="btn btn-primary">
                            <i class="fas fa-arrow-left mr-2"></i> Back to Invoice List
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</div>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="paymentModalLabel">
                    <i class="fas fa-credit-card mr-2"></i>Invoice Payment
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Payment Summary -->
                <div class="card mb-3">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0"><i class="fas fa-chart-bar mr-2"></i>Payment Summary</h6>
                    </div>
                    <div class="card-body p-2">
                        <div class="row" id="paymentSummary">
                            <div class="col-md-3 text-center">
                                <div class="border rounded p-2 bg-light">
                                    <small class="text-muted d-block">Invoice Total</small>
                                    <h4 class="font-weight-bold text-dark mb-0" id="summaryInvoiceTotal">Rs. 0.00</h4>
                                </div>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="border rounded p-2 bg-light">
                                    <small class="text-muted d-block">Paid Amount</small>
                                    <h4 class="font-weight-bold text-success mb-0" id="summaryPaidAmount">Rs. 0.00</h4>
                                </div>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="border rounded p-2 bg-light">
                                    <small class="text-muted d-block">Remaining Balance</small>
                                    <h4 class="font-weight-bold text-danger mb-0" id="summaryRemainingBalance">Rs. 0.00</h4>
                                </div>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="border rounded p-2 bg-light">
                                    <small class="text-muted d-block">Payment Count</small>
                                    <h4 class="font-weight-bold text-info mb-0" id="summaryPaymentCount">0</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Payment History -->
                <div class="card mb-3" id="paymentHistorySection" style="display: none;">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0"><i class="fas fa-history mr-2"></i>Payment History</h6>
                    </div>
                    <div class="card-body p-2">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered" id="paymentHistoryTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Amount</th>
                                        <th>Method</th>
                                        <th>Reference</th>
                                        <th>Paid By</th>
                                        <th>Remarks</th>
                                        <th class="text-center" style="width: 120px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="paymentHistoryBody">
                                    <!-- Payment history will be loaded here -->
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="d-flex justify-content-between align-items-center mt-2" id="paymentPagination" style="display: none;">
                            <div class="small text-muted" id="paymentPaginationInfo">
                                Showing 0 to 0 of 0 entries
                            </div>
                            <nav>
                                <ul class="pagination pagination-sm mb-0" id="paymentPaginationLinks">
                                    <!-- Pagination links will be generated here -->
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
                
                <!-- Payment Form -->
                <div class="card">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0"><i class="fas fa-money-check-alt mr-2"></i>New Payment</h6>
                    </div>
                    <div class="card-body p-2">
                        <form id="paymentForm">
                            <input type="hidden" id="paymentInvoiceId" name="disinvoice_id" value="">
                            <input type="hidden" id="paymentInvoiceNo" name="invoice_no" value="">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-2">
                                        <label class="small font-weight-bold">Payment Date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control form-control-sm" id="payment_date" name="payment_date" value="<?php echo date('Y-m-d'); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-2">
                                        <label class="small font-weight-bold">Payment Method <span class="text-danger">*</span></label>
                                        <select class="form-control form-control-sm" id="payment_method" name="payment_method" required>
                                            <option value="">Select Payment Method</option>
                                            <option value="Cash" selected>Cash</option>
                                            <option value="Bank Transfer">Bank Transfer</option>
                                            <option value="Cheque">Cheque</option>
                                            <option value="Credit Card">Credit Card</option>
                                            <option value="Debit Card">Debit Card</option>
                                            <option value="Digital Wallet">Digital Wallet</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-2">
                                        <label class="small font-weight-bold">Payment Amount (LKR) <span class="text-danger">*</span></label>
                                        <div class="input-group input-group-sm">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Rs.</span>
                                            </div>
                                            <input type="number" class="form-control form-control-sm" id="payment_amount" name="payment_amount" 
                                                   step="0.01" min="0.01" placeholder="Enter amount" required value="">
                                        </div>
                                        <small class="form-text text-muted" id="maxPaymentHint">Maximum: Rs. 0.00</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-2">
                                        <label class="small font-weight-bold">Paid By</label>
                                        <input type="text" class="form-control form-control-sm" id="paid_by" name="paid_by" placeholder="Enter payer name" value="">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Dynamic Fields based on Payment Method -->
                            <div id="paymentMethodFields">
                                <!-- Fields will be dynamically shown here based on selected payment method -->
                            </div>
                            
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Remarks</label>
                                <textarea class="form-control form-control-sm" id="remarks" name="remarks" rows="2" placeholder="Any additional remarks"></textarea>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                    <i class="fas fa-times"></i> Close
                </button>
                <button type="button" class="btn btn-primary btn-sm" id="savePaymentBtn" onclick="savePayment()">
                    <i class="fas fa-save"></i> Save Payment
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Confirm Delete
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this invoice?</p>
                <p class="small text-muted">This action cannot be undone.</p>
                <input type="hidden" id="deleteInvoiceId">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Cancel
                </button>
                <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                    <i class="fas fa-trash mr-1"></i> Delete
                </button>
            </div>
        </div>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>

<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // Initialize any necessary components
});

function showPaymentModal(invoiceId, invoiceNo) {
    // Reset form with empty values
    $('#paymentForm')[0].reset();
    $('#paymentInvoiceId').val(invoiceId || '');
    $('#paymentInvoiceNo').val(invoiceNo || '');
    $('#payment_date').val('<?php echo date('Y-m-d'); ?>');
    $('#payment_method').val('Cash');
    $('#payment_amount').val('');
    $('#paid_by').val('');
    $('#remarks').val('');
    
    // Show loading
    $('#paymentModalLabel').html('<i class="fas fa-spinner fa-spin mr-2"></i>Loading Payment Details...');
    $('#paymentModal').modal('show');
    
    // Load payment summary
    $.ajax({
        url: '<?php echo base_url(); ?>Disinvoice/GetInvoicePaymentDetails',
        type: 'GET',
        data: { invoice_id: invoiceId },
        dataType: 'json',
        success: function(response) {
            if(response.success) {
                updatePaymentSummary(response);
                // Load paginated payment history
                loadPaymentHistory(invoiceId);
                $('#paymentModalLabel').html('<i class="fas fa-credit-card mr-2"></i>Invoice Payment - ' + (invoiceNo || ''));
                
                // Set maximum payment amount
                const maxAmount = response.payment_summary.remaining_balance || 0;
                $('#payment_amount').attr('max', maxAmount);
                $('#maxPaymentHint').text('Maximum: Rs. ' + parseFloat(maxAmount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                
                // Show payment method fields
                updatePaymentMethodFields();
            } else {
                Swal.fire({
                    title: 'Error!',
                    text: response.message || 'Failed to load payment details',
                    icon: 'error',
                    confirmButtonText: 'OK'
                }).then(() => {
                    $('#paymentModal').modal('hide');
                });
            }
        },
        error: function() {
            Swal.fire({
                title: 'Error!',
                text: 'Failed to load payment details',
                icon: 'error',
                confirmButtonText: 'OK'
            }).then(() => {
                $('#paymentModal').modal('hide');
            });
        }
    });
}

function updatePaymentSummary(response) {
    const summary = response.payment_summary;
    
    $('#summaryInvoiceTotal').text('Rs. ' + parseFloat(summary.total_amount || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    $('#summaryPaidAmount').text('Rs. ' + parseFloat(summary.total_paid || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    $('#summaryRemainingBalance').text('Rs. ' + parseFloat(summary.remaining_balance || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    $('#summaryPaymentCount').text(summary.payment_count || 0);
}

function loadPaymentHistory(invoiceId, page = 1) {
    $.ajax({
        url: '<?php echo base_url(); ?>Disinvoice/GetPaginatedPaymentHistory',
        type: 'GET',
        data: {
            invoice_id: invoiceId,
            page: page,
            per_page: 5
        },
        dataType: 'json',
        success: function(response) {
            if(response.success) {
                renderPaymentHistory(response.data, response.pagination, page);
            }
        },
        error: function() {
            console.error('Failed to load payment history');
        }
    });
}

function renderPaymentHistory(data, pagination, currentPage) {
    const tbody = $('#paymentHistoryBody');
    tbody.empty();
    
    if (data.length > 0) {
        data.forEach(function(payment) {
            let reference = '';
            let referenceTooltip = '';
            
            switch(payment.payment_method) {
                case 'Bank Transfer':
                    reference = payment.reference_no || '';
                    referenceTooltip = `Bank: ${payment.bank_name || ''} | Account: ${payment.account_no || ''}`;
                    break;
                case 'Cheque':
                    reference = payment.cheque_no || '';
                    referenceTooltip = `Bank: ${payment.bank_name || ''} | Date: ${payment.cheque_date || ''}`;
                    break;
                case 'Credit Card':
                case 'Debit Card':
                    reference = payment.reference_no || '';
                    referenceTooltip = `Card Holder: ${payment.card_holder || ''}`;
                    break;
                case 'Digital Wallet':
                    reference = payment.reference_no || '';
                    referenceTooltip = `Wallet: ${payment.wallet_name || ''}`;
                    break;
                default:
                    reference = '-';
                    referenceTooltip = '';
            }
            
            const row = `
                <tr data-payment-id="${payment.inpayment_id}">
                    <td>${payment.payment_date || ''}</td>
                    <td class="text-right font-weight-bold">
                        <span class="badge badge-light">Rs. ${parseFloat(payment.payment_amount || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</span>
                    </td>
                    <td>
                        <span class="badge badge-info" title="${payment.payment_method || ''}">
                            ${payment.payment_method || ''}
                        </span>
                    </td>
                    <td title="${referenceTooltip}">
                        ${reference || '-'}
                        ${referenceTooltip ? '<br><small class="text-muted">' + referenceTooltip + '</small>' : ''}
                    </td>
                    <td>${payment.paid_by || '-'}</td>
                    <td>${payment.remarks || '-'}</td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-info btn-sm btn-view-payment" data-payment-id="${payment.inpayment_id}" title="View Full Details" onclick="viewPaymentDetails(${payment.inpayment_id})">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-warning btn-sm btn-edit-payment" data-payment-id="${payment.inpayment_id}" title="Edit Payment" onclick="editPayment(${payment.inpayment_id})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-danger btn-sm btn-delete-payment" data-payment-id="${payment.inpayment_id}" title="Delete Payment" onclick="deletePayment(${payment.inpayment_id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
            tbody.append(row);
        });
        
        renderPaymentPagination(pagination, currentPage);
        $('#paymentPagination').show();
        $('#paymentHistorySection').show();
    } else {
        const row = `
            <tr>
                <td colspan="7" class="text-center text-muted py-3">
                    <i class="fas fa-info-circle mr-2"></i>No payment history found
                </td>
            </tr>
        `;
        tbody.append(row);
        $('#paymentPagination').hide();
        $('#paymentHistorySection').show();
    }
}

function renderPaymentPagination(pagination, currentPage) {
    const infoDiv = $('#paymentPaginationInfo');
    const linksDiv = $('#paymentPaginationLinks');
    
    // Update info text
    const start = ((currentPage - 1) * pagination.per_page) + 1;
    const end = Math.min(start + pagination.per_page - 1, pagination.total_records);
    infoDiv.text(`Showing ${start} to ${end} of ${pagination.total_records} entries`);
    
    // Generate pagination links
    linksDiv.empty();
    
    // Previous button
    const prevDisabled = currentPage <= 1 ? 'disabled' : '';
    linksDiv.append(`
        <li class="page-item ${prevDisabled}">
            <a class="page-link" href="#" onclick="loadPaymentHistory(${$('#paymentInvoiceId').val()}, ${currentPage - 1}); return false;" title="Previous">
                <span>&laquo;</span>
            </a>
        </li>
    `);
    
    // Page numbers
    const maxVisiblePages = 5;
    let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
    let endPage = Math.min(pagination.total_pages, startPage + maxVisiblePages - 1);
    
    if (endPage - startPage + 1 < maxVisiblePages) {
        startPage = Math.max(1, endPage - maxVisiblePages + 1);
    }
    
    for (let i = startPage; i <= endPage; i++) {
        const active = i == currentPage ? 'active' : '';
        linksDiv.append(`
            <li class="page-item ${active}">
                <a class="page-link" href="#" onclick="loadPaymentHistory(${$('#paymentInvoiceId').val()}, ${i}); return false;">${i}</a>
            </li>
        `);
    }
    
    // Next button
    const nextDisabled = currentPage >= pagination.total_pages ? 'disabled' : '';
    linksDiv.append(`
        <li class="page-item ${nextDisabled}">
            <a class="page-link" href="#" onclick="loadPaymentHistory(${$('#paymentInvoiceId').val()}, ${currentPage + 1}); return false;" title="Next">
                <span>&raquo;</span>
            </a>
        </li>
    `);
}

function updatePaymentMethodFields() {
    const method = $('#payment_method').val() || 'Cash';
    const fieldsDiv = $('#paymentMethodFields');
    fieldsDiv.empty();
    
    let fields = '';
    
    switch(method) {
        case 'Bank Transfer':
            fields = `
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Bank Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="bank_name" placeholder="Enter bank name" value="">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Account No <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="account_no" placeholder="Enter account number" value="">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Reference No <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="reference_no" placeholder="Enter reference number" value="">
                        </div>
                    </div>
                </div>
            `;
            break;
            
        case 'Cheque':
            fields = `
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Cheque No <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="cheque_no" placeholder="Enter cheque number" value="">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Bank Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="cheque_bank_name" placeholder="Enter bank name" value="">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Cheque Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control form-control-sm" name="cheque_date" value="">
                        </div>
                    </div>
                </div>
            `;
            break;
            
        case 'Credit Card':
        case 'Debit Card':
            fields = `
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Card Holder Name</label>
                            <input type="text" class="form-control form-control-sm" name="card_holder_name" placeholder="Enter card holder name">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Reference No <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="card_reference_no" placeholder="Enter transaction reference">
                        </div>
                    </div>
                </div>
            `;
            break;
            
        case 'Digital Wallet':
            fields = `
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Wallet Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="wallet_name" placeholder="e.g., PayPal, Google Pay" value="">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Reference ID <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="wallet_reference_no" placeholder="Enter transaction ID" value="">
                        </div>
                    </div>
                </div>
            `;
            break;
            
        case 'Cash':
        case 'Other':
            fields = '<div class="alert alert-info p-2 small mb-0">No additional information required for this payment method.</div>';
            break;
    }
    
    fieldsDiv.html(fields);
}

function savePayment() {
    const formData = new FormData($('#paymentForm')[0]);
    const paymentAmount = parseFloat($('#payment_amount').val()) || 0;
    const maxAmount = parseFloat($('#payment_amount').attr('max')) || 0;
    
    // Validate payment amount
    if (paymentAmount <= 0) {
        Swal.fire({
            title: 'Invalid Amount!',
            text: 'Please enter a valid payment amount',
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        $('#payment_amount').focus();
        return;
    }
    
    if (paymentAmount > maxAmount) {
        Swal.fire({
            title: 'Overpayment!',
            text: 'Payment amount exceeds remaining balance. Maximum allowed: Rs. ' + maxAmount.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}),
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        $('#payment_amount').focus();
        return;
    }
    
    // Disable save button
    $('#savePaymentBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
    
    $.ajax({
        url: '<?php echo base_url(); ?>Disinvoice/SaveInvoicePayment',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
            $('#savePaymentBtn').prop('disabled', false).html('<i class="fas fa-save"></i> Save Payment');
            
            if(response.success) {
                Swal.fire({
                    title: 'Success!',
                    html: `
                        <div class="text-left">
                            <p><strong>Payment saved successfully!</strong></p>
                            <p><strong>Amount:</strong> Rs. ${parseFloat(response.payment_amount || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</p>
                            <p><strong>Total Paid:</strong> Rs. ${parseFloat(response.new_total_paid || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</p>
                            <p><strong>Remaining Balance:</strong> Rs. ${parseFloat(response.new_remaining_balance || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</p>
                        </div>
                    `,
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(() => {
                    $('#paymentModal').modal('hide');
                    location.reload(); // Reload page to update payment status
                });
            } else {
                Swal.fire({
                    title: 'Error!',
                    text: response.message,
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        },
        error: function() {
            $('#savePaymentBtn').prop('disabled', false).html('<i class="fas fa-save"></i> Save Payment');
            Swal.fire({
                title: 'Error!',
                text: 'Failed to save payment',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    });
}

function deleteInvoice(invoiceId) {
    $('#deleteInvoiceId').val(invoiceId);
    $('#deleteModal').modal('show');
}

function confirmDelete() {
    let invoiceId = $('#deleteInvoiceId').val();
    
    if (!invoiceId) {
        Swal.fire({
            title: 'Error!',
            text: 'Invalid invoice ID!',
            icon: 'error',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    $.ajax({
        url: '<?php echo base_url(); ?>Disinvoice/DeleteInvoice',
        type: 'POST',
        data: { invoice_id: invoiceId },
        dataType: 'json',
        beforeSend: function() {
            $('#deleteModal').modal('hide');
            Swal.fire({
                title: 'Deleting...',
                text: 'Please wait while we delete the invoice',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
        },
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    title: 'Deleted!',
                    text: response.message,
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = '<?php echo base_url(); ?>Disinvoice/InvoiceList';
                });
            } else {
                Swal.fire({
                    title: 'Error!',
                    text: response.message,
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        },
        error: function(xhr, status, error) {
            Swal.fire({
                title: 'Error!',
                text: 'Error deleting invoice: ' + error,
                icon: 'error',
                confirmButtonText: 'OK'
            });
            console.error('Delete error:', error, xhr.responseText);
        }
    });
}

// Payment related functions (view, edit, delete)
function viewPaymentDetails(paymentId) {
    // Implement view payment details functionality
    console.log('View payment:', paymentId);
}

function editPayment(paymentId) {
    // Implement edit payment functionality
    console.log('Edit payment:', paymentId);
}

function deletePayment(paymentId) {
    Swal.fire({
        title: 'Delete Payment?',
        text: 'Are you sure you want to delete this payment? This action cannot be undone!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?php echo base_url(); ?>Disinvoice/DeleteInvoicePayment',
                type: 'POST',
                data: { payment_id: paymentId },
                dataType: 'json',
                success: function(response) {
                    if(response.success) {
                        Swal.fire({
                            title: 'Deleted!',
                            text: response.message,
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            // Reload payment history
                            const invoiceId = $('#paymentInvoiceId').val();
                            const currentPage = $('#paymentPaginationLinks .page-item.active .page-link').data('page') || 1;
                            loadPaymentHistory(invoiceId, currentPage);
                            
                            // Reload payment summary
                            $.ajax({
                                url: '<?php echo base_url(); ?>Disinvoice/GetInvoicePaymentDetails',
                                type: 'GET',
                                data: { invoice_id: invoiceId },
                                dataType: 'json',
                                success: function(summaryResponse) {
                                    if(summaryResponse.success) {
                                        updatePaymentSummary(summaryResponse);
                                    }
                                }
                            });
                        });
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: response.message,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to delete payment',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        }
    });
}

// Event listeners
$('#payment_method').on('change', updatePaymentMethodFields);
</script>

<style>
.card {
    border: 1px solid rgba(0,0,0,.125);
    margin-bottom: 1rem;
}

.card-header {
    border-bottom: 1px solid rgba(0,0,0,.125);
}

.table th {
    font-size: 0.85rem;
    font-weight: 600;
    border-top: none;
}

.table td {
    font-size: 0.85rem;
    vertical-align: middle;
}

.table-info {
    background-color: #e7f3ff !important;
}

.table-secondary {
    background-color: #f8f9fa !important;
}

.badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
}

.input-group-sm input[readonly] {
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    color: #495057;
    font-weight: bold;
}

#grand_total {
    background-color: #d4edda !important;
    color: #155724 !important;
    font-size: 1.1em;
}

/* Payment modal specific */
#paymentSummary h4 {
    font-size: 1.1rem;
    margin-bottom: 0;
}

#paymentHistoryTable {
    font-size: 0.8rem;
}

#paymentHistoryTable th {
    background-color: #f8f9fa;
    font-weight: 600;
    padding: 0.3rem;
}

#paymentHistoryTable td {
    padding: 0.3rem;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .btn-lg, .btn-block {
        width: 100%;
        margin-bottom: 10px;
    }
    
    .btn-group {
        width: 100%;
    }
    
    .btn-group .btn {
        width: 50%;
    }
    
    /* Stack cards on mobile */
    .col-lg-8, .col-lg-4 {
        width: 100%;
    }
}
</style>
<?php include "include/footer.php"; ?>
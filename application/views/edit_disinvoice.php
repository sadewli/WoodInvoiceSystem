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
                    <div class="page-header-content py-3 text-center text-lg-left">
                        <h1 class="page-header-title font-weight-light mb-0">
                            <div class="page-header-icon"><i data-feather="edit"></i></div>
                            <span>EDIT DISPATCH INVOICE</span>
                        </h1>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid mt-2 p-0 p-md-2">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-white py-2">
                        <h6 class="mb-0">
                            <i class="fas fa-edit mr-2"></i>EDIT INVOICE - <?php echo $invoice->invoice_no; ?>
                        </h6>
                    </div>
                    <div class="card-body">
                        <!-- Basic Info Display -->
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="font-weight-bold">Invoice No:</label>
                                    <input type="text" class="form-control bg-light" value="<?php echo $invoice->invoice_no; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="font-weight-bold">Invoice Date:</label>
                                    <input type="text" class="form-control bg-light" value="<?php echo $invoice->invoice_date; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="font-weight-bold">Customer:</label>
                                    <input type="text" class="form-control bg-light" value="<?php echo $invoice->customer_name; ?>" readonly>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Invoice Items (Read-only) -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-list mr-2"></i>INVOICE ITEMS</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>#</th>
                                                <th>Pallet Type</th>
                                                <th class="text-center">Qty</th>
                                                <th class="text-right">Unit Price</th>
                                                <th class="text-right">Total</th>
                                                <th>Dispatch No</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $total_qty = 0;
                                            $total_amount = 0;
                                            foreach($invoice->items as $index => $item): 
                                                $total_qty += $item->quantity;
                                                $total_amount += $item->total_price;
                                            ?>
                                            <tr>
                                                <td><?php echo $index + 1; ?></td>
                                                <td><?php echo $item->pallet_name; ?></td>
                                                <td class="text-center"><?php echo $item->quantity; ?></td>
                                                <td class="text-right"><?php echo number_format($item->unit_price, 2); ?></td>
                                                <td class="text-right font-weight-bold"><?php echo number_format($item->total_price, 2); ?></td>
                                                <td><small><?php echo 'DISP-' . $item->dispatch_id; ?></small></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                        <tfoot>
                                            <tr class="table-secondary">
                                                <td colspan="2" class="text-right font-weight-bold">TOTAL:</td>
                                                <td class="text-center font-weight-bold"><?php echo $total_qty; ?></td>
                                                <td class="text-right font-weight-bold">-</td>
                                                <td class="text-right font-weight-bold"><?php echo number_format($total_amount, 2); ?></td>
                                                <td></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Edit Form -->
                        <form id="editInvoiceForm">
                            <input type="hidden" id="invoice_id" value="<?php echo $invoice->idtbl_invoice_master; ?>">
                            
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Tax (VAT):</label>
                                        <select class="form-control select2" id="tax_id">
                                            <option value="">No Tax</option>
                                            <?php 
                                            $tax_options = $this->Disinvoiceinfo->GetTaxOptions();
                                            if($tax_options['success']): 
                                                foreach($tax_options['data'] as $tax):
                                            ?>
                                            <option value="<?php echo $tax['id']; ?>" 
                                                <?php echo ($invoice->tax_id == $tax['id']) ? 'selected' : ''; ?>>
                                                <?php echo $tax['name']; ?> (<?php echo $tax['rate']; ?>%)
                                            </option>
                                            <?php endforeach; endif; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="font-weight-bold">SS Charge:</label>
                                        <select class="form-control select2" id="ss_id">
                                            <option value="">No SS Charge</option>
                                            <?php 
                                            $ss_options = $this->Disinvoiceinfo->GetSSOptions();
                                            if($ss_options['success']): 
                                                foreach($ss_options['data'] as $ss):
                                            ?>
                                            <option value="<?php echo $ss['id']; ?>" 
                                                <?php echo ($invoice->ss_id == $ss['id']) ? 'selected' : ''; ?>>
                                                <?php echo $ss['name']; ?> (<?php echo $ss['rate']; ?>%)
                                            </option>
                                            <?php endforeach; endif; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Discount Amount:</label>
                                        <input type="number" class="form-control" id="discount_amount" 
                                               value="<?php echo number_format($invoice->discount_amount, 2); ?>" min="0" step="0.01">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Remarks:</label>
                                        <textarea class="form-control" id="remarks" rows="1"><?php echo $invoice->remarks; ?></textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Current Totals -->
                            <div class="card mt-3 border-info">
                                <div class="card-header bg-info text-white py-2">
                                    <h6 class="mb-0"><i class="fas fa-calculator mr-2"></i>CURRENT TOTALS</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="font-weight-bold">Sub Total:</label>
                                                <input type="text" class="form-control bg-light" 
                                                       value="<?php echo number_format($invoice->total_amount, 2); ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="font-weight-bold">Net Amount:</label>
                                                <input type="text" class="form-control bg-light text-success font-weight-bold" 
                                                       value="<?php echo number_format($invoice->net_amount, 2); ?>" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="text-right mt-4">
                                <a href="<?php echo base_url(); ?>Disinvoice/InvoiceList" class="btn btn-secondary">
                                    <i class="fas fa-times mr-2"></i> Cancel
                                </a>
                                <button type="button" class="btn btn-primary" onclick="updateInvoice()">
                                    <i class="fas fa-save mr-2"></i> Update Invoice
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>
<script>
$(document).ready(function() {
    $('.select2').select2({ width: '100%' });
});

function updateInvoice() {
    const invoice_id = $('#invoice_id').val();
    const tax_id = $('#tax_id').val();
    const ss_id = $('#ss_id').val();
    const discount_amount = parseFloat($('#discount_amount').val()) || 0;
    const remarks = $('#remarks').val();
    
    // Validate
    if (discount_amount < 0) {
        alert('Discount amount cannot be negative!');
        return;
    }
    
    const invoice_data = {
        tax_id: tax_id,
        ss_id: ss_id,
        discount_amount: discount_amount,
        remarks: remarks
    };
    
    if (confirm('Are you sure you want to update this invoice?')) {
        $.ajax({
            url: '<?php echo base_url(); ?>Disinvoice/UpdateInvoice',
            type: 'POST',
            data: {
                invoice_id: invoice_id,
                invoice_data: JSON.stringify(invoice_data)
            },
            dataType: 'json',
            beforeSend: function() {
                $('button').prop('disabled', true);
                $('.btn-primary').html('<i class="fas fa-spinner fa-spin mr-2"></i> Updating...');
            },
            success: function(response) {
                $('button').prop('disabled', false);
                $('.btn-primary').html('<i class="fas fa-save mr-2"></i> Update Invoice');
                
                if (response.success) {
                    alert('Invoice updated successfully!');
                    window.location.href = '<?php echo base_url(); ?>Disinvoice/ViewInvoice/' + invoice_id;
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                $('button').prop('disabled', false);
                $('.btn-primary').html('<i class="fas fa-save mr-2"></i> Update Invoice');
                alert('Error updating invoice: ' + error);
            }
        });
    }
}
</script>
<?php include "include/footer.php"; ?>
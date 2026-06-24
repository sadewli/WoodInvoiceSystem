<?php 
include "include/header.php";  
include "include/topnavbar.php"; 
?>
<?php
// ✅ Ensure variables always exist
$invoice = isset($invoice) ? $invoice : [];
$items   = isset($items) ? $items : [];

// Detect if saved date has a time part (non-midnight = Default)
$hasTime = false;
$invoiceDateValue = '';
if (!empty($invoice['invoice_date'])) {
    $invoiceDateValue = date('Y-m-d\TH:i', strtotime($invoice['invoice_date']));
    $timePart = date('H:i:s', strtotime($invoice['invoice_date']));
    $hasTime = ($timePart !== '00:00:00');
} else {
    $invoiceDateValue = date('Y-m-d\TH:i'); // fallback current datetime
    $hasTime = true; // default checked for new invoice
}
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
          <div class="page-header-icon"><i data-feather="clipboard"></i></div>
          <span>Wood Log Measurement</span>
        </h1>
      </div>      
    </div>
  </div>

  <div class="container-fluid mt-2 p-0 p-md-2">
    <div class="card shadow-sm">
      <div class="card-body p-3">

     <!-- 🔹 Invoice No + Date + Default - All in One Row 🔹 -->
<div class="row mb-3" style="align-items: flex-end; flex-wrap: wrap;">
  
  <!-- Invoice No -->
  <div class="col-md-3 col-sm-6 mb-2">
    <label>Invoice No</label>
    <input type="text" id="invoice_no"
      value="<?php echo isset($invoice['invoice_no']) ? htmlspecialchars($invoice['invoice_no']) : ''; ?>"
      placeholder="Auto / Manual No"
      class="form-control" <?php if($addcheck==0){echo 'disabled';} ?>>
  </div>
  
  <!-- Invoice Date & Default Checkbox (Default on RIGHT side with gap) -->
  <div class="col-md-6 col-sm-12 mb-2">
    <div class="row" style="align-items: flex-end;">
      <!-- Invoice Date (LEFT SIDE) -->
      <div class="col-md-8 col-sm-8 mb-2">
        <label>Invoice Date</label>
        <div style="display: flex; gap: 10px; align-items: center;">
          <!-- Default date-time input -->
          <input type="datetime-local" id="invoice_date_time"
            value="<?php echo $invoiceDateValue; ?>"
            class="form-control" style="flex: 1;"
            <?php if($addcheck==0){echo 'disabled';} ?>>

          <!-- Manual date-only input -->
          <input type="date" id="invoice_date_manual"
            value="<?php echo !empty($invoice['invoice_date']) ? date('Y-m-d', strtotime($invoice['invoice_date'])) : date('Y-m-d'); ?>"
            class="form-control" style="flex: 1; display: none;"
            <?php if($addcheck==0){echo 'disabled';} ?>>
        </div>
      </div>
      
      <!-- Default Checkbox (RIGHT SIDE with gap) -->
      <div class="col-md-4 col-sm-4 mb-2">
        <div class="form-check" style="margin-top: 32px; padding-left: 0; display: flex; align-items: center; justify-content: flex-end; gap: 8px;">
          <input class="form-check-input" type="checkbox" id="use_default_date" 
            <?php echo $hasTime ? 'checked' : ''; ?> 
            <?php if($addcheck==0){echo 'disabled';} ?>
            style="margin: 0; order: 2;">
          <label class="form-check-label" for="use_default_date" style="margin: 0; order: 1;">
            Default
          </label>
        </div>
      </div>
    </div>
  </div>
  
</div>

<!-- 🔹 Customer Details Row 🔹 -->
<div class="row mb-3">
  <div class="col-md-4 col-sm-6 mb-2">
    <label>Customer Name</label>
    <input type="text" id="customer_name"
      value="<?php echo isset($invoice['customer_name']) ? htmlspecialchars($invoice['customer_name']) : ''; ?>"
      placeholder="Customer Name" 
      class="form-control" <?php if($addcheck==0){echo 'disabled';} ?>>
  </div>
  
  <div class="col-md-4 col-sm-6 mb-2">
    <label>Contact Number</label>
    <input type="tel" id="contact_number"
      value="<?php echo isset($invoice['contact_number']) ? htmlspecialchars($invoice['contact_number']) : ''; ?>"
      placeholder="07XXXXXXXX" inputmode="numeric" pattern="[0-9]*"
      class="form-control" <?php if($addcheck==0){echo 'disabled';} ?>>
  </div>
  
  <div class="col-md-4 col-sm-12 mb-2">
    <label>Address</label>
    <input type="text" id="address"
      value="<?php echo isset($invoice['address']) ? htmlspecialchars($invoice['address']) : ''; ?>"
      placeholder="Enter address (optional)"
      class="form-control" <?php if($addcheck==0){echo 'disabled';} ?>>
  </div>
</div>

<hr>

<h3>Add Log Entry</h3>
<div class="row">
  <div class="col">
    <label>Wood Type</label>
    <input type="text" id="wood_type" placeholder="e.g. Teak / Jack / Mahogany" class="form-control" <?php if($addcheck==0){echo 'disabled';} ?>>
  </div>
  <div class="col">
    <label>Middle Circumference (in)</label>
    <input type="number" step="0.01" id="circumference" placeholder="e.g. 36.0" class="form-control" <?php if($addcheck==0){echo 'disabled';} ?>>
  </div>
  <div class="col">
    <label>Length (ft)</label>
    <input type="number" step="0.01" id="length_ft" placeholder="e.g. 8.0" class="form-control" <?php if($addcheck==0){echo 'disabled';} ?>>
  </div>
  <div class="col">
    <label>Rate (LKR)</label>
    <input type="number" step="0.01" id="rate" placeholder="e.g. 500" class="form-control" <?php if($addcheck==0){echo 'disabled';} ?>>
  </div>
  <div class="col" style="align-self:flex-end">
    <button class="btn1" id="addBtn" type="button" <?php if($addcheck==0){echo 'disabled';} ?>>➕ Add</button>
    <button class="btn1 btn-danger" id="clearBtn" type="button" <?php if($addcheck==0){echo 'disabled';} ?>>🧹 Clear</button>
  </div>
</div>

<div class="table-responsive">
  <table id="itemsTbl" class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th>Wood Type</th>
        <th>Middle Circ. (in)</th>
        <th>Length (ft)</th>
        <th>Volume (Cubic ft)</th>
        <th>Rate (Rs.)</th>
        <th>Amount (Rs.)</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>
</div>

<h3>Total Volume: <span id="tvol">0.00</span>Cubic ft &nbsp; | &nbsp; Total Amount: Rs. <span id="tamt">0.00</span></h3>

<div class="controls" style="margin-top:10px">
  <button class="btn1" id="saveBtn" type="button" <?php if($addcheck==0){echo 'disabled';} ?>>
    <?php echo isset($invoice['id']) ? '💾 Update ' : '💾 Save '; ?>
  </button>
</div>
    </div> <!-- end card-body -->
  </div>   <!-- end card -->
</div>     <!-- end container -->

 </main>
    <?php include "include/footerbar.php"; ?>
  </div>
</div>

<?php include "include/footerscripts.php"; ?>

<script>
let items = <?php echo isset($items) ? json_encode($items) : '[]'; ?>;
let totalVol = 0.0;
let totalAmt = 0.0;
let lastInvoiceId = <?php echo isset($invoice['id']) ? (int)$invoice['id'] : 'null'; ?>;
let editIndex = -1; // 🆕 Track index of the item being edited

// 🔹 Check if user has add permission
var addcheck = <?php echo isset($addcheck) ? $addcheck : 0; ?>;

// 🔹 Save all input field values temporarily
function saveInputs() {
  const inputs = {
    customer_name: $("#customer_name").val(),
    contact_number: $("#contact_number").val(),
    address: $("#address").val().trim(),
    wood_type: $("#wood_type").val(),
    circumference: $("#circumference").val(),
    length_ft: $("#length_ft").val(),
    rate: $("#rate").val()
  };
  localStorage.setItem("invoice_inputs", JSON.stringify(inputs));
}

// 🔹 Restore saved input field values
function restoreInputs() {
  const data = localStorage.getItem("invoice_inputs");
  if (data) {
    const d = JSON.parse(data);
    $("#customer_name").val(d.customer_name || '');
    $("#contact_number").val(d.contact_number || '');
    $("#address").val(d.address || '');
    $("#wood_type").val(d.wood_type || '');
    $("#circumference").val(d.circumference || '');
    $("#length_ft").val(d.length_ft || '');
    $("#rate").val(d.rate || '');
  }
}

$(document).ready(function(){
  // Restore invoice draft
  if(!lastInvoiceId){
    const saved = localStorage.getItem("invoice_draft");
    if(saved){
      const data = JSON.parse(saved);
      items = data.items || [];
      totalVol = data.totalVol || 0;
      totalAmt = data.totalAmt || 0;
      $("#customer_name").val(data.customer_name || '');
      $("#contact_number").val(data.contact_number || '');
      $("#address").val(data.address || '');
    }
  }

  // ✅ Only restore saved draft when creating a new invoice
  if (!lastInvoiceId) {
    restoreInputs();
  }

  // Recalculate totals for edit mode
  if(items.length > 0 && totalVol === 0){
    items.forEach(it=>{
      totalVol += parseFloat(it.cubic_feet || 0);
      totalAmt += parseFloat(it.amount || 0);
    });
  }

  render();

  // Auto-save inputs on typing
  $("input").on("input", saveInputs);
  
  // 🕒 Handle "Default" checkbox toggle on page load
  handleDefaultDateToggle();
});

// 🔹 Save full invoice draft (items + totals)
function saveDraft(){
  if(lastInvoiceId) return;
  const draft = {
    customer_name: $("#customer_name").val().trim(),
    contact_number: $("#contact_number").val().trim(),
    address: $("#address").val().trim(),
    items, totalVol, totalAmt
  };
  localStorage.setItem("invoice_draft", JSON.stringify(draft));
}

function render(){
  const tb=$("#itemsTbl tbody");
  tb.empty();
  totalVol=0;
  totalAmt=0;

  items.forEach((it,i)=>{
    const circ=parseFloat(it.circumference)||0;
    const len=parseFloat(it.length_ft)||0;
    const vol=parseFloat(it.cubic_feet)||0;
    const rate=parseFloat(it.rate)||0;
    const amt=parseFloat(it.amount)||0;
    totalVol+=vol;
    totalAmt+=amt;

    tb.append(`
      <tr ${editIndex===i?'style="background:#fff3cd;"':''}>
        <td>${items.length - i}</td>
        <td>${it.wood_type}</td>
        <td>${circ.toFixed(2)}</td>
        <td>${len.toFixed(2)}</td>
        <td>${vol.toFixed(2)}</td>
        <td>${rate.toFixed(2)}</td>
        <td>${amt.toFixed(2)}</td>
        <td class="actions">
          <button class="btn btn-warning btn-sm" onclick="editItem(${i})" <?php if($editcheck==0){echo 'disabled';} ?>>✏ Edit</button>
          <button class="btn btn-danger btn-sm" onclick="delItem(${i})" <?php if($deletecheck==0){echo 'disabled';} ?>>🗑 Delete</button>
        </td>
      </tr>
    `);
  });

  $("#tvol").text(totalVol.toFixed(2));
  $("#tamt").text(totalAmt.toFixed(2));
  saveDraft();
}

function delItem(i){
  items.splice(i,1);
  render();
}

// ✏ Load selected item into inputs for editing
function editItem(i){
  const it = items[i];
  editIndex = i;
  $("#wood_type").val(it.wood_type);
  $("#circumference").val(it.circumference);
  $("#length_ft").val(it.length_ft);
  $("#rate").val(it.rate);
  $("#addBtn").text("✅ Update");
  render();
}

// ➕ Add item
$("#addBtn").on('click', function(){
  // Check if user has add permission
  if(addcheck != 1) {
    alert("You do not have permission to add log entries.");
    return;
  }

  const wtype = $("#wood_type").val().trim();
  const circ = parseFloat($("#circumference").val()||0);
  const length_ft = parseFloat($("#length_ft").val()||0);
  const rate = parseFloat($("#rate").val()||0);
  if(!wtype){ alert("Enter wood type"); return; }
  if(!(circ>0 && length_ft>0 && rate>=0)){ alert("Enter valid numbers"); return; }

  $.post("<?php echo site_url('invoice/calc'); ?>", {
    circumference: circ,
    length_ft: length_ft,
    rate: rate
  }, function(res){
    const item = {
      wood_type: wtype,
      circumference: circ,
      length_ft: length_ft,
      rate: rate,
      cubic_feet: parseFloat(res.cubic_feet),
      amount: parseFloat(res.amount)
    };
    // If editing existing item
    if (editIndex >= 0) {
      items[editIndex] = item;
      editIndex = -1;
      $("#addBtn").text("➕ Add");
    } else {
      items.unshift(item); // 🆕 add new item at the start
    }

    render();
    $("#circumference,#length_ft").val('');
    saveInputs();
  }, 'json');

});

// 🧹 Clear only input fields (keep table)
$("#clearBtn").on('click', function(){
  $("#wood_type,#circumference,#length_ft,#rate").val('');
  editIndex = -1;
  $("#addBtn").text("➕ Add");
  saveInputs();
});

// 💾 Save / Update
$("#saveBtn").on('click', function(){
  // Check if user has add permission
  if(addcheck != 1) {
    alert("You do not have permission to save invoices.");
    return;
  }

  const header = {
    customer_name: $("#customer_name").val().trim(),
    contact_number: $("#contact_number").val().trim(),
    address: $("#address").val().trim()
  };
  if(!header.customer_name){ alert("Customer name required"); return; }
  if(items.length===0){ alert("Add at least one item"); return; }

  // 🕒 Handle invoice date according to checkbox
  let invoiceDate = "";
  if ($("#use_default_date").is(":checked")) {
    // Default = use current datetime
    invoiceDate = new Date().toISOString().slice(0, 19).replace("T", " ");
  } else {
    // Manual = use date from picker
    const picked = $("#invoice_date_manual").val();
    if (picked) {
      invoiceDate = picked + " 00:00:00"; // add midnight time part
    }
  }

  const payload = {
    invoice_no: $("#invoice_no").val().trim(), 
    customer_name: header.customer_name,
    contact_number: header.contact_number,
    address: header.address,
    invoice_date: invoiceDate, // ✅ include this
    items: JSON.stringify(items)
  };

  const saveUrl = "<?php echo isset($invoice['id']) ? site_url('invoice/update/'.$invoice['id']) : site_url('invoice/save'); ?>";

  $.post(saveUrl, payload, function(res){
    if(res.status === 'success'){
      lastInvoiceId = res.invoice_id || <?php echo isset($invoice['id']) ? (int)$invoice['id'] : 'null'; ?>;

      // 🧹 Clear everything after successful save
      items = [];
      totalVol = 0;
      totalAmt = 0;
      $("#customer_name,#contact_number,#address,#wood_type,#circumference,#length_ft,#rate").val('');
      $("#tvol").text('0.00');
      $("#tamt").text('0.00');
      $("#addBtn").text('➕ Add');
      localStorage.removeItem("invoice_draft");
      localStorage.removeItem("invoice_inputs");
      render();

      // 🧾 Fetch next invoice number automatically (with smooth fade-in)
      $.get("<?php echo site_url('invoice/next_number'); ?>", function(next) {
        if (next && next.next_no) {
          $("#invoice_no").fadeOut(150, function() {
            $(this).val(next.next_no).fadeIn(150);
          });
        }
      }, 'json');

      alert("✅ Invoice saved successfully!");
      const pdfLink = "<?php echo site_url('invoice/pdf/'); ?>" + lastInvoiceId;
      window.open(pdfLink, "_blank");
      setTimeout(() => {
        window.location.href = "<?php echo site_url('invoice/list'); ?>";
      }, 1000);
    } else {
      alert("Save failed: " + (res.msg || 'Unknown error'));
    }
  }, 'json').fail(()=>alert("Server error while saving"));
});

// 🕒 Handle "Default" checkbox toggle function
function handleDefaultDateToggle() {
  if ($("#use_default_date").is(":checked")) {
    // Default mode: show date+time, hide date-only
    $("#invoice_date_manual").hide();
    $("#invoice_date_time").show().prop("disabled", true);

    const now = new Date();
    const formatted = now.toISOString().slice(0,16); // yyyy-MM-ddTHH:mm
    $("#invoice_date_time").val(formatted);
  } else {
    // Manual mode: show date-only picker
    $("#invoice_date_time").hide();
    $("#invoice_date_manual").show().prop("disabled", false);
  }
}

// Event listener for checkbox change
$("#use_default_date").on("change", handleDefaultDateToggle);

// Initialize on page load
$(document).ready(function(){
  // Auto-generate invoice number
  const $invoiceNo = $("#invoice_no");
  
  // 🟢 Auto-generate invoice number only if user hasn't typed anything yet
  if ($invoiceNo.val().trim() === "") {
    $.get("<?php echo site_url('invoice/next_number'); ?>", function(res) {
      if (res && res.next_no) {
        // Only auto-fill if still empty (not overwritten by manual typing)
        if ($invoiceNo.val().trim() === "") {
          $invoiceNo.hide().val(res.next_no).fadeIn(200);
        }
      }
    }, 'json');
  }

  // 🟡 Allow user to mark as "manual" once they start typing
  $invoiceNo.on("input", function() {
    $(this).data("manual", true);
  });
  
  // Check duplicate invoice number on blur
  $invoiceNo.on("blur", function() {
    const val = $(this).val().trim();
    if (val !== "") {
      $.post("<?= site_url('invoice/check_duplicate_no'); ?>", 
        { invoice_no: val, exclude_id: <?= isset($invoice['id']) ? $invoice['id'] : 'null'; ?> }, 
        function(res) {
          if (res.exists) {
            alert("⚠️ Invoice number already exists. Please choose a different number.");
            $("#invoice_no").focus();
          }
        }, 'json');
    }
  });
});

</script>

<style>
/* ===== Base ===== */
body{font-family:Arial,Helvetica,sans-serif;margin:20px;line-height:1.4}
h2{margin:0 0 10px}
label{display:block;margin-top:8px;font-weight:bold}
input,select{padding:10px;margin:4px 0 10px 0;border:1px solid #ddd;border-radius:8px;width:100%;box-sizing:border-box}
.btn1{background:#0d6efd;color:#fff;border:none;padding:10px 14px;border-radius:10px;cursor:pointer}
.btn:disabled{opacity:.6;cursor:not-allowed}
.btn-danger{background:#dc3545}
.actions button{margin-right:6px}
.badge{display:inline-block;background:#eee;border-radius:999px;padding:4px 8px;margin-left:6px}
.topbar{display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap}

/* ===== Table ===== */
.table-responsive{width:100%;overflow-x:auto;border:1px solid #eee;border-radius:12px;margin-top:12px}
table{width:100%;border-collapse:collapse;min-width:720px}
th,td{border-bottom:1px solid #eee;padding:10px;text-align:center;white-space:nowrap}
thead th{position:sticky;top:0;background:#fafafa;z-index:1}

/* ===== Controls row ===== */
.controls{display:flex;gap:8px;flex-wrap:wrap}
.controls .btn{flex:0 0 auto}

/* ===== Invoice No + Date Row ===== */
#invoice_date_time, #invoice_date_manual {
  min-height: 44px;
}

/* Default checkbox on RIGHT side styling */
.form-check {
  margin-top: 32px;
  padding-left: 0;
  display: flex;
  align-items: center;
  justify-content: flex-end;
  gap: 8px;
}

.form-check-input {
  margin: 0;
  order: 2; /* Checkbox on the right */
}

.form-check-label {
  font-size: 0.9rem;
  color: #666;
  font-weight: 500;
  margin: 0;
  order: 1; /* Label on the left */
}

/* Gap between date field and checkbox */
.col-md-8 {
  padding-right: 15px;
}

.col-md-4 {
  padding-left: 15px;
}

/* ===== Breakpoints ===== */
@media(max-width:1024px){
  .col{grid-column:span 6}
}

@media(max-width:768px){
  body{margin:14px}
  .col{grid-column:span 12}
  .controls .btn{flex:1 1 48%}
  th,td{padding:8px}
  
  /* Adjust invoice date row for mobile */
  .form-check {
    margin-top: 15px;
    justify-content: flex-start;
  }
  
  /* Adjust padding for mobile */
  .col-md-8, .col-md-4 {
    padding-right: 12px;
    padding-left: 12px;
  }
}

@media(max-width:480px){
  h2{font-size:18px}
  .badge{display:block;margin:6px 0 0 0}
  .controls .btn{flex:1 1 100%}
  input,select{padding:9px}
  
  /* Stack on mobile - date above checkbox */
  .row .col-md-8 {
    order: 1;
  }
  .row .col-md-4 {
    order: 2;
    margin-top: 5px;
  }
  
  .form-check {
    justify-content: center;
    margin-top: 10px;
  }
}

/* ===== Print ===== */
@media print{
  .btn,.controls,.topbar a{display:none!important}
  body{margin:0;font-size:12px}
  table{border:1px solid #000}
}

/* Disabled button styles */
a[disabled], button[disabled] {
  opacity: 0.5;
  cursor: not-allowed;
  pointer-events: none;
  text-decoration: none;
}

input[disabled] {
  background-color: #f8f9fa;
  cursor: not-allowed;
}

/* Bootstrap form control overrides */
.form-control {
  border-radius: 6px;
  border: 1px solid #ced4da;
  transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.form-control:focus {
  border-color: #86b7fe;
  box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}
</style>
<?php include "include/footer.php"; ?>
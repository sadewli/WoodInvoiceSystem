<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Invoice #<?php echo $invoice['id']; ?></title>
<style>
/* ===== Base ===== */
body {
  font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
  font-size: 12px;
  margin: 20px;
  color: #000;
}
h2 { font-size: 18px; margin: 0 0 5px; }
.small { font-size: 11px; color: #333; }
.right { text-align: right; }

/* ===== Header ===== */
header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  border-bottom: 2px solid #000;
  padding-bottom: 6px;
  margin-bottom: 10px;
}
header div { line-height: 1.5; }

/* ===== Table ===== */
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 10px;
}
th {
  background: #f2f2f2;
  font-weight: bold;
  padding: 6px;
  text-align: center;
  border-bottom: 1px solid #999;
}
td {
  padding: 6px;
  text-align: center;
}

/* Soft dotted divider between logs */
tbody tr.log-row td {
  border-bottom: 1px dashed #bbb;
}

/* Dark solid line for wood type header */
tbody tr.type-row td {
  border-top: 2px solid #000;
  background: #e9ecef;
  font-weight: bold;
  text-align: left;
  padding-left: 6px;
}

/* Subtotal line (bold bottom border) */
tbody tr.subtotal-row td {
  border-top: 1px solid #000;
  font-weight: bold;
}

/* ===== Totals ===== */
.total-section {
  margin-top: 16px;
  text-align: right;
  font-size: 13px;
}
.total-section .line {
  margin-bottom: 4px;
}
.total-section b {
  display: inline-block;
  min-width: 140px;
}

/* ===== Footer ===== */
footer {
  position: fixed;
  bottom: 20px;
  left: 0;
  right: 0;
  text-align: center;
  font-size: 11px;
  color: #555;
  border-top: 1px solid #ccc;
  padding-top: 4px;
}
.customer-block {
  text-align: left;
  border-left: 2px solid #000;
  padding-left: 10px;
  line-height: 1.4;
}

.customer-block div {
  margin-bottom: 3px;
}
/* One-line header row (Dompdf-safe) */
.hdrline{width:100%; border-collapse:collapse; margin:0 0 8px 0}
.hdrline td{font-size:12px; vertical-align:top; padding:0}
.hdr-left{width:50%; text-align:left; white-space:nowrap}
.hdr-right{width:50%; text-align:right}
.hdr-right .info{display:inline-block; white-space:nowrap; margin-left:8px}
.hdr-right .addr{display:inline; white-space:normal; margin-left:8px}


/* ===== Page layout for Dompdf ===== */
@page { margin: 20px; }
</style>
</head>
<body>
  <!-- ===== COMPANY HEADER ===== -->
<div style="text-align:center; margin-bottom:10px;">
  <h2 style="margin:0; font-size:20px;">DISSANAYAKE ENTERPRISES</h2>
  <div style="font-size:12px;">Kuliyapitiya Road, Nattandiya</div>
  <div style="font-size:12px;">Telephone: 032 2250977 / 072 7428649</div>
  <hr style="border:1px solid #000; margin-top:6px;">
</div>

<header>
 <table class="hdrline">
  <tr>
    <td class="hdr-left">
     <div class="left small">
    <div class="small"><b>Date:</b> <?php echo date('Y-m-d h:i A', strtotime($invoice['date_time'])); ?></div>
    <div class="small"><b>Invoice No:</b> <?php echo $invoice['id']; ?></div>
  </div>
    </td>
    <td class="hdr-right">
      <div class="right small customer-block">
    <div><b>Customer:</b> <?php echo htmlspecialchars($invoice['customer_name']); ?></div>
    <div><b>Contact:</b> <?php echo htmlspecialchars($invoice['contact_number']); ?></div>
    <div><b>Address:</b> <?php echo htmlspecialchars($invoice['address']); ?></div>
  </div>
    </td>
  </tr>
</table>
<hr style="border:1px solid #000; margin:6px 0;">

</header>

<!-- ===================== TABLE ===================== -->
<table>
  <thead>
    <tr>
      <th>#</th>
      <th>Wood Type</th>
      <th>Avg Middle Circle (in)</th>
      <th>Length (ft)</th>
      <th>Volume (Cubic ft)</th>
      <th>Rate (Rs.)</th>
      <th>Amount (Rs.)</th>
    </tr>
  </thead>
  <tbody>
    <?php 
      $i = 1; 
      $grouped = [];
      foreach ($items as $it) {
        $type = !empty($it['wood_type']) ? $it['wood_type'] : 'N/A';
        $grouped[$type][] = $it;
      }

      foreach ($grouped as $type => $logs): 
        $subTotalVol = 0;
        $subTotalAmt = 0;
    ?>
      <tr class="type-row">
        <td colspan="7">🌳 <?php echo htmlspecialchars(ucfirst($type)); ?></td>
      </tr>
      <?php foreach ($logs as $it): 
        $subTotalVol += $it['cubic_feet'];
        $subTotalAmt += $it['amount'];
      ?>
        <tr class="log-row">
          <td><?php echo $i++; ?></td>
          <td><?php echo htmlspecialchars(ucfirst($type)); ?></td>
          <td><?php echo number_format($it['circumference'],2); ?></td>
          <td><?php echo number_format($it['length_ft'],2); ?></td>
          <td><?php echo number_format($it['cubic_feet'],3); ?></td>
          <td><?php echo number_format($it['rate'],2); ?></td>
          <td><?php echo number_format($it['amount'],2); ?></td>
        </tr>
      <?php endforeach; ?>
      <tr class="subtotal-row">
        <td colspan="4" class="right"><b>Subtotal (<?php echo htmlspecialchars(ucfirst($type)); ?>)</b></td>
        <td><b><?php echo number_format($subTotalVol,3); ?></b></td>
        <td></td>
        <td><b><?php echo number_format($subTotalAmt,2); ?></b></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>


<!-- ===== GRAND TOTAL BELOW SUBTOTAL ===== -->
<table style="width:100%; border-top:2px solid #000; margin-top:6px; font-size:13px; padding-top:4px;">
  <tr>
    <td style="text-align:left; font-weight:bold;">
      Total Volume: <?php echo number_format($invoice['total_cubic_feet'],3); ?> Cubic ft
    </td>
    <td style="text-align:right; font-weight:bold;">
      Total Amount: Rs. <?php echo number_format($invoice['total_amount'],2); ?>
    </td>
  </tr>
</table>




<footer>
  @erav technologies | © <?php echo date('Y'); ?> All Rights Reserved
</footer>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>GRN #<?php echo $grn->grn_number; ?></title>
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
.left { text-align: left; }
.center { text-align: center; }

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

/* Wood type grouping */
tbody tr.type-row td {
  border-top: 2px solid #000;
  background: #e9ecef;
  font-weight: bold;
  text-align: left;
  padding-left: 6px;
}

/* Subtotal line */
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

/* Company header */
.company-header {
  text-align: center;
  margin-bottom: 10px;
}
.company-header h2 {
  margin: 0;
  font-size: 20px;
}
.company-header div {
  font-size: 12px;
}

/* One-line header row */
.hdrline {
  width: 100%;
  border-collapse: collapse;
  margin: 0 0 8px 0;
}
.hdrline td {
  font-size: 12px;
  vertical-align: top;
  padding: 0;
}
.hdr-left {
  width: 50%;
  text-align: left;
  white-space: nowrap;
}
.hdr-right {
  width: 50%;
  text-align: right;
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

/* ===== Page layout for Dompdf ===== */
@page { margin: 20px; }

/* Table columns */
.col-1 { width: 5%; }
.col-2 { width: 20%; }
.col-3 { width: 10%; }
.col-4 { width: 15%; }
.col-5 { width: 15%; }
.col-6 { width: 10%; }
.col-7 { width: 10%; }
.col-8 { width: 10%; }

/* Numeric columns align right */
.numeric { text-align: right; }

/* Length units */
.inches::after {
  content: ' (in)';
  font-size: 10px;
  color: #666;
}
.feet::after {
  content: ' (ft)';
  font-size: 10px;
  color: #666;
}
</style>
</head>
<body>
  <!-- ===== COMPANY HEADER ===== -->
  <div class="company-header">
    <h2>DISSANAYAKE ENTERPRISES</h2>
    <div>Kuliyapitiya Road, Nattandiya</div>
    <div>Telephone: 032 2250977 / 072 7428649</div>
    <hr style="border:1px solid #000; margin-top:6px;">
  </div>

  <!-- ===== GRN HEADER ===== -->
  <table class="hdrline">
    <tr>
      <td class="hdr-left">
        <div class="left small">
          <div><b>GRN Date:</b> <?php echo date('Y-m-d', strtotime($grn->grn_date)); ?></div>
          <div><b>GRN Number:</b> <?php echo $grn->grn_number; ?></div>
          <div><b>Created:</b> <?php echo date('Y-m-d h:i A', strtotime($grn->insertdatetime)); ?></div>
        </div>
      </td>
      <td class="hdr-right">
        <div class="right small customer-block">
          <div><b>Supplier:</b> <?php echo htmlspecialchars($grn->supplier_name); ?></div>
          <div><b>Contact:</b> <?php echo htmlspecialchars($grn->contact_person); ?></div>
          <div><b>Phone:</b> <?php echo htmlspecialchars($grn->phone); ?></div>
          <div><b>Address:</b> <?php echo htmlspecialchars($grn->address); ?></div>
          <div><b>Type:</b> <?php echo ucfirst($grn->supplier_type); ?></div>
        </div>
      </td>
    </tr>
  </table>
  <hr style="border:1px solid #000; margin:6px 0;">

  <!-- ===== GRN ITEMS TABLE ===== -->
  <table>
    <thead>
      <tr>
        <th class="col-1">No</th>
        <th class="col-2">Wood Type</th>
        <th class="col-3">Qty</th>
        <th class="col-4">Length</th>
        <th class="col-5">Total Length</th>
        <th class="col-6">Total CFT</th>
        <th class="col-7">Rate per Foot (Rs.)</th>
        <th class="col-8">Amount (Rs.)</th>
      </tr>
    </thead>
    <tbody>
      <?php 
      $i = 1; 
      $grouped = [];
      $grandTotalCFT = 0;
      $grandTotalAmount = 0;
      $grandTotalLengthInches = 0;
      
      // Group items by wood type
      foreach ($items as $it) {
        $type = !empty($it['wood_type_name']) ? $it['wood_type_name'] : 'N/A';
        $grouped[$type][] = $it;
      }

      foreach ($grouped as $type => $items): 
        $subTotalCFT = 0;
        $subTotalAmount = 0;
        $subTotalLengthInches = 0;
        $subTotalQuantity = 0;
      ?>
        <tr class="type-row">
          <td colspan="8">🌳 <?php echo htmlspecialchars(ucfirst($type)); ?></td>
        </tr>
        <?php foreach ($items as $item): 
          $subTotalCFT += $item['total_cft'];
          $subTotalAmount += $item['amount'];
          $grandTotalCFT += $item['total_cft'];
          $grandTotalAmount += $item['amount'];
          $subTotalQuantity += $item['quantity'];
          
          // Calculate length values
          $totalLengthInches = $item['length'] * $item['quantity'];
          $grandTotalLengthInches += $totalLengthInches;
          
          $subTotalLengthInches += $totalLengthInches;
          
          // Format length display
          $lengthDisplay = number_format($item['length'], 2);
          $totalLengthDisplay = number_format($totalLengthInches, 2);
        ?>
          <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo htmlspecialchars(ucfirst($type)); ?></td>
            <td class="numeric"><?php echo $item['quantity']; ?></td>
            <td class="numeric inches"><?php echo $lengthDisplay; ?></td>
            <td class="numeric inches"><?php echo $totalLengthDisplay; ?></td>
            <td class="numeric"><?php echo number_format($item['total_cft'], 4); ?></td>
            <td class="numeric"><?php echo number_format($item['rate_per_cft'], 2); ?></td>
            <td class="numeric"><?php echo number_format($item['amount'], 2); ?></td>
          </tr>
        <?php endforeach; ?>
        <tr class="subtotal-row">
          <td colspan="2" class="right"><b>Subtotal (<?php echo htmlspecialchars(ucfirst($type)); ?>)</b></td>
          <td class="numeric"><b><?php echo $subTotalQuantity; ?></b></td>
          <td></td>
          <td class="numeric inches"><b><?php echo number_format($subTotalLengthInches, 2); ?></b></td>
          <td class="numeric"><b><?php echo number_format($subTotalCFT, 4); ?></b></td>
          <td></td>
          <td class="numeric"><b><?php echo number_format($subTotalAmount, 2); ?></b></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <!-- ===== GRAND TOTAL ===== -->
  <div style="width:100%; border-top:2px solid #000; margin-top:10px; padding-top:8px; font-size:13px;">
    <table style="width:100%;">
      <tr>
        <td style="width:50%; text-align:left; font-weight:bold; vertical-align:top;">
          <div>
            <b>Total Length:</b><br>
            <span style="margin-left: 20px;"><?php echo number_format($grandTotalLengthInches, 2); ?> (in)</span><br>
            <span style="margin-left: 20px;"><?php 
              $totalLengthFeet = $grandTotalLengthInches / 12;
              echo number_format($totalLengthFeet, 2); 
            ?> (ft)</span>
          </div>
        </td>
        <td style="width:50%; text-align:right; font-weight:bold; vertical-align:top;">
          <div><b>Total Volume:</b> <?php echo number_format($grandTotalCFT, 4); ?> Cubic ft</div>
          <div style="margin-top:8px;"><b>Total Amount:</b> Rs. <?php echo number_format($grandTotalAmount, 2); ?></div>
        </td>
      </tr>
    </table>
  </div>

  <!-- ===== SIGNATURE SECTION ===== -->
  <div style="margin-top: 30px; padding-top: 10px; border-top: 1px dashed #999;">
    <table style="width:100%;">
      <tr>
        <td style="width:50%; text-align:center;">
          <div style="border-top:1px solid #000; width:200px; margin:0 auto; padding-top:5px;">
            Prepared By
          </div>
        </td>
        <td style="width:50%; text-align:center;">
          <div style="border-top:1px solid #000; width:200px; margin:0 auto; padding-top:5px;">
            Authorized Signature
          </div>
        </td>
      </tr>
    </table>
  </div>

  <footer>
    Generated on: <?php echo date('Y-m-d H:i:s'); ?> | DISSANAYAKE ENTERPRISES | © <?php echo date('Y'); ?> All Rights Reserved
  </footer>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>ADVICE OF DISPATCH #<?php echo $dispatch->dispatch_no; ?></title>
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
.bold { font-weight: bold; }

/* ===== Company Header ===== */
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
.company-header hr {
  border: 1px solid #000;
  margin-top: 6px;
}

/* ===== Header Row ===== */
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

/* ===== Customer Block ===== */
.customer-block {
  text-align: left;
  border-left: 2px solid #000;
  padding-left: 10px;
  line-height: 1.4;
}
.customer-block div {
  margin-bottom: 3px;
}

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
  width: 100%;
  border-top: 2px solid #000;
  margin-top: 10px;
  padding-top: 8px;
  font-size: 13px;
  padding-top: 4px;
}
.total-left {
  text-align: left;
  font-weight: bold;
}
.total-right {
  text-align: right;
  font-weight: bold;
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

/* ===== Gate Pass ===== */
.gatepass {
  margin-top: 20px;
  border: 2px solid #000;
  padding: 10px;
}
.gatepass-content {
  display: flex;
  justify-content: space-between;
}
.gatepass-left, .gatepass-right {
  width: 45%;
}

/* ===== Signatures ===== */
.signatures {
  margin-top: 30px;
  padding-top: 10px;
  border-top: 1px solid #999;
}
.signature-row {
  display: flex;
  justify-content: space-between;
}
.signature-box {
  width: 250px;
  text-align: center;
}
.signature-line {
  border-top: 1px solid #000;
  padding-top: 5px;
  margin-top: 30px;
}
.signature-label {
  font-size: 11px;
  font-weight: bold;
}

/* ===== Page layout ===== */
@page { margin: 20px; }
</style>
</head>
<body>
  <!-- ===== COMPANY HEADER ===== -->
  <div class="company-header">
    <h2>DISSANAYAKE ENTERPRISES</h2>
    <div>Kuliyapitiya Road, Nattandiya</div>
    <div>Telephone: 032 2250977 / 072 7428649</div>
    <hr>
  </div>

  <!-- ===== HEADER ROW ===== -->
  <table class="hdrline">
    <tr>
      <td class="hdr-left">
        <div class="left small">
          <div><b>Dispatch Date:</b> <?php echo date('Y-m-d', strtotime($dispatch->dispatch_date)); ?></div>
          <div><b>Dispatch No:</b> <?php echo $dispatch->dispatch_no; ?></div>
          <div><b>Vehicle No:</b> <?php echo $dispatch->vehicle_no; ?></div>
        </div>
      </td>
      <td class="hdr-right">
        <div class="right small customer-block">
          <div><b>Customer:</b> <?php echo $dispatch->customer_name; ?></div>
          <div><b>Address:</b> <?php echo $dispatch->address; ?></div>
          <div><b>Phone:</strong> <?php echo $dispatch->phone; ?></div>
          <div><b>Driver:</b> <?php echo $dispatch->driver_name; ?></div>
        </div>
      </td>
    </tr>
  </table>
  <hr style="border:1px solid #000; margin:6px 0;">

  <!-- ===== DISPATCH ITEMS TABLE ===== -->
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>PALLET TYPE</th>
        <th>SIZE</th>
        <th>FROM LOCATION</th>
        <th>DELIVERY ADDRESS</th>
        <th>QUANTITY</th>
      </tr>
    </thead>
    <tbody>
      <?php 
      $i = 1; 
      $totalQty = 0;
      $grouped = [];
      
      // Group by pallet type
      foreach ($dispatch->items as $item) {
        $type = $item->pallet_name;
        $grouped[$type][] = $item;
      }

      foreach ($grouped as $type => $items): 
        $subTotalQty = 0;
      ?>
        <tr class="type-row">
          <td colspan="6">📦 <?php echo htmlspecialchars(ucfirst($type)); ?></td>
        </tr>
        <?php foreach ($items as $item): 
          $subTotalQty += $item->quantity;
          $totalQty += $item->quantity;
          
          // Build delivery address
          $deliveryAddress = 'Main Address';
          if (!empty($item->delivery_location_name)) {
            $addressParts = array();
            if (!empty($item->delivery_location_name)) $addressParts[] = $item->delivery_location_name;
            if (!empty($item->delivery_address_line_01)) $addressParts[] = $item->delivery_address_line_01;
            if (!empty($item->delivery_city)) $addressParts[] = $item->delivery_city;
            $deliveryAddress = implode(', ', $addressParts);
          }
        ?>
          <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo htmlspecialchars(ucfirst($type)); ?></td>
            <td><?php echo $item->length; ?> × <?php echo $item->width; ?></td>
            <td><?php echo $item->location_name; ?></td>
            <td class="left small"><?php echo $deliveryAddress; ?></td>
            <td class="bold"><?php echo number_format($item->quantity); ?></td>
          </tr>
        <?php endforeach; ?>
        <tr class="subtotal-row">
          <td colspan="5" class="right"><b>Subtotal (<?php echo htmlspecialchars(ucfirst($type)); ?>)</b></td>
          <td><b><?php echo number_format($subTotalQty); ?></b></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <!-- ===== GRAND TOTAL ===== -->
  <table class="total-section">
    <tr>
      <td class="total-left">
        Total Pallet Types: <?php echo count($grouped); ?>
      </td>
      <td class="total-right">
        Total Dispatch Quantity: <?php echo number_format($totalQty); ?>
      </td>
    </tr>
  </table>

  <!-- ===== GATE PASS SECTION ===== -->
  <div class="gatepass">
    <div class="gatepass-content">
      <div class="gatepass-left">
        <div><b>Gate Pass No:</b> ____________________</div>
        <div style="margin-top: 20px;"><b>Vehicle No:</b> <?php echo $dispatch->vehicle_no; ?></div>
      </div>
      <div class="gatepass-right">
        <div><b>Received By:</b> ____________________</div>
        <div style="margin-top: 20px;"><b>Checked By:</b> ____________________</div>
        <div><b>Date:</b> ____________________</div>
      </div>
    </div>
  </div>

  <!-- ===== SIGNATURE SECTION ===== -->
  <div class="signatures">
    <div class="signature-row">
      <div class="signature-box">
        <div class="signature-line"></div>
        <div class="signature-label">Prepared By</div>
      </div>
      <div class="signature-box">
        <div class="signature-line"></div>
        <div class="signature-label">Dispatched By</div>
      </div>
      <div class="signature-box">
        <div class="signature-line"></div>
        <div class="signature-label">Customer Signature</div>
      </div>
    </div>
  </div>

  <footer>
    Generated on: <?php echo date('Y-m-d H:i:s'); ?> | DISSANAYAKE ENTERPRISES | Advice Note Copy | Page 1 of 1
  </footer>
</body>
</html>
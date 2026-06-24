<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>DELIVERY NOTE #<?php echo $dispatch->dispatch_no; ?></title>
<style>
/* ===== Base ===== */
body {
  font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
  font-size: 12px;
  margin: 20px;
  color: #000;
  line-height: 1.4;
}
h2 { 
  font-size: 18px; 
  margin: 0 0 10px; 
  text-align: center;
  text-transform: uppercase;
  letter-spacing: 1px;
}
.small { font-size: 11px; color: #333; }
.right { text-align: right; }
.left { text-align: left; }
.center { text-align: center; }
.bold { font-weight: bold; }

/* ===== Company Header ===== */
.company-header {
  text-align: center;
  margin-bottom: 15px;
  border-bottom: 2px solid #000;
  padding-bottom: 10px;
}
.company-header h1 {
  margin: 0;
  font-size: 24px;
  color: #000;
}
.company-header .address {
  font-size: 12px;
  color: #555;
  margin-top: 3px;
}

/* ===== Header Row ===== */
.hdrline {
  width: 100%;
  border-collapse: collapse;
  margin: 0 0 15px 0;
}
.hdrline td {
  font-size: 12px;
  vertical-align: top;
  padding: 0;
}
.hdr-left {
  width: 50%;
  text-align: left;
}
.hdr-right {
  width: 50%;
  text-align: right;
}

/* ===== Customer Block ===== */
.customer-block {
  text-align: left;
  padding-left: 15px;
  line-height: 1.4;
}
.customer-block .title {
  font-weight: bold;
  font-size: 13px;
  color: #000;
  margin-bottom: 5px;
}

/* ===== Table ===== */
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 15px;
  margin-bottom: 20px;
}
th {
  background: #f8f9fa;
  font-weight: bold;
  padding: 8px 6px;
  text-align: center;
  border: 1px solid #dee2e6;
  color: #495057;
  font-size: 11px;
}
td {
  padding: 8px 6px;
  text-align: center;
  border: 1px solid #dee2e6;
}

/* Wood type grouping */
tbody tr.type-row td {
  border-top: 2px solid #000;
  background: #f8f9fa;
  font-weight: bold;
  text-align: left;
  padding-left: 10px;
  font-size: 12px;
}

/* Subtotal line */
tbody tr.subtotal-row td {
  border-top: 2px solid #000;
  font-weight: bold;
  background: #f8f9fa;
}

/* ===== Totals ===== */
.totals-box {
  width: 100%;
  border: 2px solid #000;
  padding: 15px;
  margin-top: 20px;
  margin-bottom: 30px;
}
.totals-content {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.totals-left {
  font-size: 13px;
  font-weight: bold;
}
.totals-right {
  font-size: 16px;
  font-weight: bold;
  color: #000;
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
  padding-top: 8px;
}

/* ===== Document Info ===== */
.doc-info {
  padding: 10px 0;
  margin: 15px 0;
  border-top: 1px solid #dee2e6;
  border-bottom: 1px solid #dee2e6;
}
.doc-info-content {
  display: flex;
  justify-content: space-between;
}
.doc-info-left, .doc-info-right {
  width: 45%;
}
.doc-info-item {
  margin-bottom: 5px;
}
.doc-info-label {
  font-weight: bold;
  color: #495057;
}

/* ===== Signatures ===== */
.signatures {
  margin-top: 40px;
  padding-top: 20px;
  border-top: 2px solid #000;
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
  height: 40px;
  margin-bottom: 10px;
}
.signature-label {
  font-size: 11px;
  font-weight: bold;
  color: #495057;
}
.signature-details {
  font-size: 10px;
  color: #6c757d;
  margin-top: 3px;
}

/* ===== Page layout ===== */
@page { margin: 20px; }

/* ===== Column widths ===== */
.col-no { width: 5%; }
.col-pallet { width: 25%; text-align: left; }
.col-size { width: 15%; }
.col-location { width: 15%; }
.col-address { width: 25%; text-align: left; }
.col-qty { width: 15%; }
</style>
</head>
<body>
  <!-- ===== COMPANY HEADER ===== -->
  <div class="company-header">
    <h1>DISSANAYAKE ENTERPRISES</h1>
    <div class="address">Kuliyapitiya Road, Nattandiya</div>
    <div class="small">Telephone: 032 2250977 / 072 7428649</div>
  </div>

  <!-- ===== DOCUMENT TITLE ===== -->
  <h2 class="center">DELIVERY NOTE</h2>

  <!-- ===== HEADER ROW ===== -->
  <table class="hdrline">
    <tr>
      <td class="hdr-left">
        <div class="left">
          <div class="doc-info-item"><span class="doc-info-label">Delivery Date:</span> <?php echo date('Y-m-d', strtotime($dispatch->dispatch_date)); ?></div>
          <div class="doc-info-item"><span class="doc-info-label">Delivery No:</span> <?php echo $dispatch->dispatch_no; ?></div>
          <div class="doc-info-item"><span class="doc-info-label">Vehicle No:</span> <?php echo $dispatch->vehicle_no; ?></div>
          <div class="doc-info-item"><span class="doc-info-label">Driver:</span> <?php echo $dispatch->driver_name; ?></div>
        </div>
      </td>
      <td class="hdr-right">
        <div class="customer-block">
          <div class="title">DELIVERY TO</div>
          <div><strong><?php echo $dispatch->customer_name; ?></strong></div>
          <div><?php echo $dispatch->address; ?></div>
          <div>Phone: <?php echo $dispatch->phone; ?></div>
        </div>
      </td>
    </tr>
  </table>

  <!-- ===== DELIVERY ITEMS TABLE ===== -->
  <table>
    <thead>
      <tr>
        <th class="col-no">#</th>
        <th class="col-pallet">PALLET DESCRIPTION</th>
        <th class="col-size">SIZE</th>
        <th class="col-location">LOCATION</th>
        <th class="col-address">DELIVERY ADDRESS</th>
        <th class="col-qty">QUANTITY</th>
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
        if (!isset($grouped[$type])) {
          $grouped[$type] = array(
            'items' => array(),
            'total_qty' => 0
          );
        }
        $grouped[$type]['items'][] = $item;
        $grouped[$type]['total_qty'] += $item->quantity;
      }

      foreach ($grouped as $type => $data): 
        $items = $data['items'];
        $subTotalQty = $data['total_qty'];
        $totalQty += $subTotalQty;
      ?>
        <tr class="type-row">
          <td colspan="6"><?php echo htmlspecialchars(ucfirst($type)); ?></td>
        </tr>
        <?php foreach ($items as $item): 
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
            <td class="left">
              <strong><?php echo htmlspecialchars(ucfirst($type)); ?></strong>
            </td>
            <td><?php echo $item->length; ?> × <?php echo $item->width; ?></td>
            <td><?php echo $item->location_name; ?></td>
            <td class="left small"><?php echo $deliveryAddress; ?></td>
            <td class="bold"><?php echo number_format($item->quantity); ?></td>
          </tr>
        <?php endforeach; ?>
        <tr class="subtotal-row">
          <td colspan="5" class="right"><strong>Subtotal (<?php echo htmlspecialchars(ucfirst($type)); ?>)</strong></td>
          <td><strong><?php echo number_format($subTotalQty); ?></strong></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <!-- ===== TOTALS BOX ===== -->
  <div class="totals-box">
    <div class="totals-content">
      <div class="totals-left">
        Total Pallet Types: <?php echo count($grouped); ?>
      </div>
      <div class="totals-right">
        GRAND TOTAL: <?php echo number_format($totalQty); ?> Units
      </div>
    </div>
  </div>

  <!-- ===== SIGNATURE SECTION ===== -->
  <div class="signatures">
    <div class="signature-row">
      <div class="signature-box">
        <div class="signature-label">PREPARED BY</div>
        <div class="signature-line"></div>
        <div class="signature-details">Dispatch Coordinator</div>
        <div class="small">Date: <?php echo date('Y-m-d'); ?></div>
      </div>
      
      <div class="signature-box">
        <div class="signature-label">DISPATCHED BY</div>
        <div class="signature-line"></div>
        <div class="signature-details">Logistics Department</div>
        <div class="small">Date: _______________</div>
      </div>
      
      <div class="signature-box">
        <div class="signature-label">RECEIVED BY CUSTOMER</div>
        <div class="signature-line"></div>
        <div class="signature-details">Name & Signature</div>
        <div class="small">Date: _______________</div>
      </div>
    </div>
  </div>

  <!-- ===== PROFESSIONAL FOOTER ===== -->
  <footer>
    Generated on: <?php echo date('Y-m-d H:i:s'); ?> | DISSANAYAKE ENTERPRISES | Delivery Note Copy | Page 1 of 1
  </footer>
</body>
</html>
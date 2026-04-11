<?php
require_once 'db.php';
require_once 'layout.php';

$shipmentOptions = [];
$shipmentResult = $conn->query('SELECT shipmentID, productID, destination FROM shipmenttracking ORDER BY shipmentID');
if ($shipmentResult) {
    while ($shipmentRow = $shipmentResult->fetch_assoc()) {
        $shipmentOptions[] = $shipmentRow;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shipmentID = (int) ($_POST['shipmentID'] ?? 0);
    $documentType = trim($_POST['documentType'] ?? '');
    $fileName = trim($_POST['fileName'] ?? '');
    $issueDate = $_POST['issueDate'] ?? '';
    $uploadedBy = trim($_POST['uploadedBy'] ?? '');
    $status = trim($_POST['status'] ?? '');

    $stmt = $conn->prepare('INSERT INTO shippingdocumentmanagement (shipmentID, documentType, fileName, issueDate, uploadedBy, status) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('isssss', $shipmentID, $documentType, $fileName, $issueDate, $uploadedBy, $status);
    $stmt->execute();

    header('Location: Document.php?msg=Document record added successfully');
    exit;
}

page_start('Add Document Record', 'Add Document Record');
?>
<form method="post">
  <div class="row">
    <label>Shipment</label>
    <select name="shipmentID" required>
      <option value="">Select Shipment</option>
      <?php foreach ($shipmentOptions as $shipment): ?>
      <option value="<?php echo e($shipment['shipmentID']); ?>">
        <?php echo e($shipment['shipmentID'] . ' - Product ' . $shipment['productID'] . ' - ' . $shipment['destination']); ?>
      </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="row"><label>Document Type</label><input type="text" name="documentType" required></div>
  <div class="row"><label>File Name</label><input type="text" name="fileName" required></div>
  <div class="row"><label>Issue Date</label><input type="date" name="issueDate" required></div>
  <div class="row"><label>Uploaded By</label><input type="text" name="uploadedBy" required></div>
  <div class="row"><label>Status</label><input type="text" name="status" required></div>
  <button class="button" type="submit">Save</button>
  <a class="button secondary" href="Document.php">Cancel</a>
</form>
<?php page_end(); ?>

<?php
require_once 'db.php';
require_once 'layout.php';

$documentID = (int) ($_GET['documentID'] ?? 0);
if ($documentID <= 0) {
    header('Location: Document.php?msg=Invalid document ID');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shipmentID = (int) ($_POST['shipmentID'] ?? 0);
    $documentType = trim($_POST['documentType'] ?? '');
    $fileName = trim($_POST['fileName'] ?? '');
    $issueDate = $_POST['issueDate'] ?? '';
    $uploadedBy = trim($_POST['uploadedBy'] ?? '');
    $status = trim($_POST['status'] ?? '');

    $stmt = $conn->prepare('UPDATE shippingdocumentmanagement SET shipmentID=?, documentType=?, fileName=?, issueDate=?, uploadedBy=?, status=? WHERE documentID=?');
    $stmt->bind_param('isssssi', $shipmentID, $documentType, $fileName, $issueDate, $uploadedBy, $status, $documentID);
    $stmt->execute();

    header('Location: Document.php?msg=Document record updated successfully');
    exit;
}

$stmt = $conn->prepare('SELECT documentID, shipmentID, documentType, fileName, issueDate, uploadedBy, status FROM shippingdocumentmanagement WHERE documentID=?');
$stmt->bind_param('i', $documentID);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    header('Location: Document.php?msg=Document record not found');
    exit;
}

$shipmentOptions = [];
$shipmentResult = $conn->query('SELECT shipmentID, productID, destination FROM shipmenttracking ORDER BY shipmentID');
if ($shipmentResult) {
    while ($shipmentRow = $shipmentResult->fetch_assoc()) {
        $shipmentOptions[] = $shipmentRow;
    }
}

page_start('Edit Document Record', 'Edit Document Record');
?>
<form method="post">
  <div class="row"><label>Document ID</label><input type="text" value="<?php echo e($row['documentID']); ?>" disabled></div>
  <div class="row">
    <label>Shipment</label>
    <select name="shipmentID" required>
      <option value="">Select Shipment</option>
      <?php foreach ($shipmentOptions as $shipment): ?>
      <option value="<?php echo e($shipment['shipmentID']); ?>" <?php echo ((int) $row['shipmentID'] === (int) $shipment['shipmentID']) ? 'selected' : ''; ?>>
        <?php echo e($shipment['shipmentID'] . ' - Product ' . $shipment['productID'] . ' - ' . $shipment['destination']); ?>
      </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="row"><label>Document Type</label><input type="text" name="documentType" value="<?php echo e($row['documentType']); ?>" required></div>
  <div class="row"><label>File Name</label><input type="text" name="fileName" value="<?php echo e($row['fileName']); ?>" required></div>
  <div class="row"><label>Issue Date</label><input type="date" name="issueDate" value="<?php echo e($row['issueDate']); ?>" required></div>
  <div class="row"><label>Uploaded By</label><input type="text" name="uploadedBy" value="<?php echo e($row['uploadedBy']); ?>" required></div>
  <div class="row"><label>Status</label><input type="text" name="status" value="<?php echo e($row['status']); ?>" required></div>
  <button class="button" type="submit">Update</button>
  <a class="button secondary" href="Document.php">Cancel</a>
</form>
<?php page_end(); ?>

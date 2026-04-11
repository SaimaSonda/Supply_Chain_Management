<?php
require_once 'db.php';
require_once 'layout.php';

$shipmentID = (int) ($_GET['shipmentID'] ?? 0);
if ($shipmentID <= 0) {
    header('Location: Shipment.php?msg=Invalid shipment ID');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productID = (int) ($_POST['productID'] ?? 0);
    $sourceLocation = trim($_POST['sourceLocation'] ?? '');
    $destination = trim($_POST['destination'] ?? '');
    $currentLocation = trim($_POST['currentLocation'] ?? '');
    $distanceCovered = (int) ($_POST['distanceCovered'] ?? 0);
    $remainingDistance = (int) ($_POST['remainingDistance'] ?? 0);
    $estimatedDelivery = $_POST['estimatedDelivery'] ?? '';
    $status = trim($_POST['status'] ?? '');

    $stmt = $conn->prepare('UPDATE shipmenttracking SET productID=?, sourceLocation=?, destination=?, `distanceCovercurrentLocationed`=?, distanceCovered=?, remainingDistance=?, estimatedDelivery=?, status=? WHERE shipmentID=?');
    $stmt->bind_param('isssiissi', $productID, $sourceLocation, $destination, $currentLocation, $distanceCovered, $remainingDistance, $estimatedDelivery, $status, $shipmentID);
    $stmt->execute();

    header('Location: Shipment.php?msg=Shipment record updated successfully');
    exit;
}

$stmt = $conn->prepare('SELECT shipmentID, productID, sourceLocation, destination, `distanceCovercurrentLocationed`, distanceCovered, remainingDistance, estimatedDelivery, status FROM shipmenttracking WHERE shipmentID=?');
$stmt->bind_param('i', $shipmentID);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    header('Location: Shipment.php?msg=Shipment record not found');
    exit;
}

$productOptions = [];
$productResult = $conn->query('SELECT productID, name FROM productmanagement ORDER BY productID');
if ($productResult) {
    while ($productRow = $productResult->fetch_assoc()) {
        $productOptions[] = $productRow;
    }
}

page_start('Edit Shipment Record', 'Edit Shipment Record');
?>
<form method="post">
  <div class="row"><label>Shipment ID</label><input type="text" value="<?php echo e($row['shipmentID']); ?>" disabled></div>
  <div class="row">
    <label>Product</label>
    <select name="productID" required>
      <option value="">Select Product</option>
      <?php foreach ($productOptions as $product): ?>
      <option value="<?php echo e($product['productID']); ?>" <?php echo ((int) $row['productID'] === (int) $product['productID']) ? 'selected' : ''; ?>>
        <?php echo e($product['productID'] . ' - ' . $product['name']); ?>
      </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="row"><label>Source Location</label><input type="text" name="sourceLocation" value="<?php echo e($row['sourceLocation']); ?>" required></div>
  <div class="row"><label>Destination</label><input type="text" name="destination" value="<?php echo e($row['destination']); ?>" required></div>
  <div class="row"><label>Current Location</label><input type="text" name="currentLocation" value="<?php echo e($row['distanceCovercurrentLocationed']); ?>" required></div>
  <div class="row"><label>Distance Covered</label><input type="number" name="distanceCovered" value="<?php echo e($row['distanceCovered']); ?>" required></div>
  <div class="row"><label>Remaining Distance</label><input type="number" name="remainingDistance" value="<?php echo e($row['remainingDistance']); ?>" required></div>
  <div class="row"><label>Estimated Delivery</label><input type="date" name="estimatedDelivery" value="<?php echo e($row['estimatedDelivery']); ?>" required></div>
  <div class="row"><label>Status</label><input type="text" name="status" value="<?php echo e($row['status']); ?>" required></div>
  <button class="button" type="submit">Update</button>
  <a class="button secondary" href="Shipment.php">Cancel</a>
</form>
<?php page_end(); ?>

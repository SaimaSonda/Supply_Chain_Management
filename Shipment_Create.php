<?php
require_once 'db.php';
require_once 'layout.php';

$productOptions = [];
$productResult = $conn->query('SELECT productID, name FROM productmanagement ORDER BY productID');
if ($productResult) {
    while ($productRow = $productResult->fetch_assoc()) {
        $productOptions[] = $productRow;
    }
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

    $stmt = $conn->prepare('INSERT INTO shipmenttracking (productID, sourceLocation, destination, `distanceCovercurrentLocationed`, distanceCovered, remainingDistance, estimatedDelivery, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('isssiiss', $productID, $sourceLocation, $destination, $currentLocation, $distanceCovered, $remainingDistance, $estimatedDelivery, $status);
    $stmt->execute();

    header('Location: Shipment.php?msg=Shipment record added successfully');
    exit;
}

page_start('Add Shipment Record', 'Add Shipment Record');
?>
<form method="post">
  <div class="row">
    <label>Product</label>
    <select name="productID" required>
      <option value="">Select Product</option>
      <?php foreach ($productOptions as $product): ?>
      <option value="<?php echo e($product['productID']); ?>">
        <?php echo e($product['productID'] . ' - ' . $product['name']); ?>
      </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="row"><label>Source Location</label><input type="text" name="sourceLocation" required></div>
  <div class="row"><label>Destination</label><input type="text" name="destination" required></div>
  <div class="row"><label>Current Location</label><input type="text" name="currentLocation" required></div>
  <div class="row"><label>Distance Covered</label><input type="number" name="distanceCovered" required></div>
  <div class="row"><label>Remaining Distance</label><input type="number" name="remainingDistance" required></div>
  <div class="row"><label>Estimated Delivery</label><input type="date" name="estimatedDelivery" required></div>
  <div class="row"><label>Status</label><input type="text" name="status" required></div>
  <button class="button" type="submit">Save</button>
  <a class="button secondary" href="Shipment.php">Cancel</a>
</form>
<?php page_end(); ?>

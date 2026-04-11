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
    $vehicleNo = trim($_POST['vehicleNo'] ?? '');
    $driverName = trim($_POST['driverName'] ?? '');
    $route = trim($_POST['route'] ?? '');
    $departureDate = $_POST['departureDate'] ?? '';
    $arrivalDate = $_POST['arrivalDate'] ?? '';
    $transportCost = (int) ($_POST['transportCost'] ?? 0);
    $status = trim($_POST['status'] ?? '');

    $stmt = $conn->prepare('INSERT INTO transportationplanningscheduling (productID, vehicleNo, driverName, route, departureDate, arrivalDate, transportCost, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('isssssis', $productID, $vehicleNo, $driverName, $route, $departureDate, $arrivalDate, $transportCost, $status);
    $stmt->execute();

    header('Location: Transport.php?msg=Transport record added successfully');
    exit;
}

page_start('Add Transport Record', 'Add Transport Record');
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
  <div class="row"><label>Vehicle No</label><input type="text" name="vehicleNo" required></div>
  <div class="row"><label>Driver Name</label><input type="text" name="driverName" required></div>
  <div class="row"><label>Route</label><input type="text" name="route" required></div>
  <div class="row"><label>Departure Date</label><input type="date" name="departureDate" required></div>
  <div class="row"><label>Arrival Date</label><input type="date" name="arrivalDate" required></div>
  <div class="row"><label>Transport Cost</label><input type="number" name="transportCost" required></div>
  <div class="row"><label>Status</label><input type="text" name="status" required></div>
  <button class="button" type="submit">Save</button>
  <a class="button secondary" href="Transport.php">Cancel</a>
</form>
<?php page_end(); ?>

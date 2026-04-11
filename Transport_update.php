<?php
require_once 'db.php';
require_once 'layout.php';

$transportID = (int) ($_GET['transportID'] ?? 0);
if ($transportID <= 0) {
    header('Location: Transport.php?msg=Invalid transport ID');
    exit;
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

    $stmt = $conn->prepare('UPDATE transportationplanningscheduling SET productID=?, vehicleNo=?, driverName=?, route=?, departureDate=?, arrivalDate=?, transportCost=?, status=? WHERE transportID=?');
    $stmt->bind_param('isssssisi', $productID, $vehicleNo, $driverName, $route, $departureDate, $arrivalDate, $transportCost, $status, $transportID);
    $stmt->execute();

    header('Location: Transport.php?msg=Transport record updated successfully');
    exit;
}

$stmt = $conn->prepare('SELECT transportID, productID, vehicleNo, driverName, route, departureDate, arrivalDate, transportCost, status FROM transportationplanningscheduling WHERE transportID=?');
$stmt->bind_param('i', $transportID);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    header('Location: Transport.php?msg=Transport record not found');
    exit;
}

$productOptions = [];
$productResult = $conn->query('SELECT productID, name FROM productmanagement ORDER BY productID');
if ($productResult) {
    while ($productRow = $productResult->fetch_assoc()) {
        $productOptions[] = $productRow;
    }
}

page_start('Edit Transport Record', 'Edit Transport Record');
?>
<form method="post">
  <div class="row"><label>Transport ID</label><input type="text" value="<?php echo e($row['transportID']); ?>" disabled></div>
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
  <div class="row"><label>Vehicle No</label><input type="text" name="vehicleNo" value="<?php echo e($row['vehicleNo']); ?>" required></div>
  <div class="row"><label>Driver Name</label><input type="text" name="driverName" value="<?php echo e($row['driverName']); ?>" required></div>
  <div class="row"><label>Route</label><input type="text" name="route" value="<?php echo e($row['route']); ?>" required></div>
  <div class="row"><label>Departure Date</label><input type="date" name="departureDate" value="<?php echo e($row['departureDate']); ?>" required></div>
  <div class="row"><label>Arrival Date</label><input type="date" name="arrivalDate" value="<?php echo e($row['arrivalDate']); ?>" required></div>
  <div class="row"><label>Transport Cost</label><input type="number" name="transportCost" value="<?php echo e($row['transportCost']); ?>" required></div>
  <div class="row"><label>Status</label><input type="text" name="status" value="<?php echo e($row['status']); ?>" required></div>
  <button class="button" type="submit">Update</button>
  <a class="button secondary" href="Transport.php">Cancel</a>
</form>
<?php page_end(); ?>

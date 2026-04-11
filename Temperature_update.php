<?php
require_once 'db.php';
require_once 'layout.php';

$tempID = (int) ($_GET['tempID'] ?? 0);
if ($tempID <= 0) {
    header('Location: Temperature.php?msg=Invalid temp ID');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productID = (int) ($_POST['productID'] ?? 0);
    $temperature = trim($_POST['temperature'] ?? '');
    $humidity = (int) ($_POST['humidity'] ?? 0);
    $storageType = trim($_POST['storageType'] ?? '');
    $status = trim($_POST['status'] ?? '');
    $lastUpdated = $_POST['lastUpdated'] ?? '';

    $stmt = $conn->prepare('UPDATE `temperature&conditionmonitoring` SET productID=?, temperature=?, humidity=?, storageType=?, status=?, lastUpdated=? WHERE tempID=?');
    $stmt->bind_param('isisssi', $productID, $temperature, $humidity, $storageType, $status, $lastUpdated, $tempID);
    $stmt->execute();

    header('Location: Temperature.php?msg=Temperature record updated successfully');
    exit;
}

$stmt = $conn->prepare('SELECT tempID, productID, temperature, humidity, storageType, status, lastUpdated FROM `temperature&conditionmonitoring` WHERE tempID=?');
$stmt->bind_param('i', $tempID);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    header('Location: Temperature.php?msg=Temperature record not found');
    exit;
}

$productOptions = [];
$productResult = $conn->query('SELECT productID, name FROM productmanagement ORDER BY productID');
if ($productResult) {
    while ($productRow = $productResult->fetch_assoc()) {
        $productOptions[] = $productRow;
    }
}

page_start('Edit Temperature Record', 'Edit Temperature Record');
?>
<form method="post">
  <div class="row"><label>Temp ID</label><input type="text" value="<?php echo e($row['tempID']); ?>" disabled></div>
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
  <div class="row"><label>Temperature</label><input type="text" name="temperature" value="<?php echo e($row['temperature']); ?>" required></div>
  <div class="row"><label>Humidity</label><input type="number" name="humidity" value="<?php echo e($row['humidity']); ?>" required></div>
  <div class="row"><label>Storage Type</label><input type="text" name="storageType" value="<?php echo e($row['storageType']); ?>" required></div>
  <div class="row"><label>Status</label><input type="text" name="status" value="<?php echo e($row['status']); ?>" required></div>
  <div class="row"><label>Last Updated</label><input type="date" name="lastUpdated" value="<?php echo e($row['lastUpdated']); ?>" required></div>
  <button class="button" type="submit">Update</button>
  <a class="button secondary" href="Temperature.php">Cancel</a>
</form>
<?php page_end(); ?>

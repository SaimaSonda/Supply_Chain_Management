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
    $temperature = trim($_POST['temperature'] ?? '');
    $humidity = (int) ($_POST['humidity'] ?? 0);
    $storageType = trim($_POST['storageType'] ?? '');
    $status = trim($_POST['status'] ?? '');
    $lastUpdated = $_POST['lastUpdated'] ?? '';

    $stmt = $conn->prepare('INSERT INTO `temperature&conditionmonitoring` (productID, temperature, humidity, storageType, status, lastUpdated) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('isisss', $productID, $temperature, $humidity, $storageType, $status, $lastUpdated);
    $stmt->execute();

    header('Location: Temperature.php?msg=Temperature record added successfully');
    exit;
}

page_start('Add Temperature Record', 'Add Temperature Record');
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
  <div class="row"><label>Temperature</label><input type="text" name="temperature" required></div>
  <div class="row"><label>Humidity</label><input type="number" name="humidity" required></div>
  <div class="row"><label>Storage Type</label><input type="text" name="storageType" required></div>
  <div class="row"><label>Status</label><input type="text" name="status" required></div>
  <div class="row"><label>Last Updated</label><input type="date" name="lastUpdated" required></div>
  <button class="button" type="submit">Save</button>
  <a class="button secondary" href="Temperature.php">Cancel</a>
</form>
<?php page_end(); ?>

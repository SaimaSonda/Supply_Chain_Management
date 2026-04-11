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
    $currentStock = (int) ($_POST['currentStock'] ?? 0);
    $minLevel = (int) ($_POST['minLevel'] ?? 0);
    $incomingStock = (int) ($_POST['incomingStock'] ?? 0);
    $stockChange = (int) ($_POST['stockChange'] ?? 0);
    $warehouse = trim($_POST['warehouse'] ?? '');
    $status = trim($_POST['status'] ?? '');

    $stmt = $conn->prepare('INSERT INTO stocklevelmonitoring (productID, currentStock, minLevel, incomingStock, stockChange, warehouse, status) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('iiiiiss', $productID, $currentStock, $minLevel, $incomingStock, $stockChange, $warehouse, $status);
    $stmt->execute();

    header('Location: Stock.php?msg=Stock record added successfully');
    exit;
}

page_start('Add Stock Record', 'Add Stock Record');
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
  <div class="row"><label>Current Stock</label><input type="number" name="currentStock" required></div>
  <div class="row"><label>Min Level</label><input type="number" name="minLevel" required></div>
  <div class="row"><label>Incoming Stock</label><input type="number" name="incomingStock" required></div>
  <div class="row"><label>Stock Change</label><input type="number" name="stockChange" required></div>
  <div class="row"><label>Warehouse</label><input type="text" name="warehouse" required></div>
  <div class="row"><label>Status</label><input type="text" name="status" required></div>
  <button class="button" type="submit">Save</button>
  <a class="button secondary" href="Stock.php">Cancel</a>
</form>
<?php page_end(); ?>

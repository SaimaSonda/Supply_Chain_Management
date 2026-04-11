<?php
require_once 'db.php';
require_once 'layout.php';

$stockID = (int) ($_GET['stockID'] ?? 0);
if ($stockID <= 0) {
    header('Location: Stock.php?msg=Invalid stock ID');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productID = (int) ($_POST['productID'] ?? 0);
    $currentStock = (int) ($_POST['currentStock'] ?? 0);
    $minLevel = (int) ($_POST['minLevel'] ?? 0);
    $incomingStock = (int) ($_POST['incomingStock'] ?? 0);
    $stockChange = (int) ($_POST['stockChange'] ?? 0);
    $warehouse = trim($_POST['warehouse'] ?? '');
    $status = trim($_POST['status'] ?? '');

    $stmt = $conn->prepare('UPDATE stocklevelmonitoring SET productID=?, currentStock=?, minLevel=?, incomingStock=?, stockChange=?, warehouse=?, status=? WHERE stockID=?');
    $stmt->bind_param('iiiiissi', $productID, $currentStock, $minLevel, $incomingStock, $stockChange, $warehouse, $status, $stockID);
    $stmt->execute();

    header('Location: Stock.php?msg=Stock record updated successfully');
    exit;
}

$stmt = $conn->prepare('SELECT stockID, productID, currentStock, minLevel, incomingStock, stockChange, warehouse, status FROM stocklevelmonitoring WHERE stockID=?');
$stmt->bind_param('i', $stockID);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    header('Location: Stock.php?msg=Stock record not found');
    exit;
}

$productOptions = [];
$productResult = $conn->query('SELECT productID, name FROM productmanagement ORDER BY productID');
if ($productResult) {
    while ($productRow = $productResult->fetch_assoc()) {
        $productOptions[] = $productRow;
    }
}

page_start('Edit Stock Record', 'Edit Stock Record');
?>
<form method="post">
  <div class="row"><label>Stock ID</label><input type="text" value="<?php echo e($row['stockID']); ?>" disabled></div>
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
  <div class="row"><label>Current Stock</label><input type="number" name="currentStock" value="<?php echo e($row['currentStock']); ?>" required></div>
  <div class="row"><label>Min Level</label><input type="number" name="minLevel" value="<?php echo e($row['minLevel']); ?>" required></div>
  <div class="row"><label>Incoming Stock</label><input type="number" name="incomingStock" value="<?php echo e($row['incomingStock']); ?>" required></div>
  <div class="row"><label>Stock Change</label><input type="number" name="stockChange" value="<?php echo e($row['stockChange']); ?>" required></div>
  <div class="row"><label>Warehouse</label><input type="text" name="warehouse" value="<?php echo e($row['warehouse']); ?>" required></div>
  <div class="row"><label>Status</label><input type="text" name="status" value="<?php echo e($row['status']); ?>" required></div>
  <button class="button" type="submit">Update</button>
  <a class="button secondary" href="Stock.php">Cancel</a>
</form>
<?php page_end(); ?>

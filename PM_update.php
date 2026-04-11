<?php
require_once 'db.php';
require_once 'layout.php';

$productID = (int) ($_GET['productID'] ?? 0);
if ($productID <= 0) {
    header('Location: PM.php?msg=Invalid product ID');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $cropType = trim($_POST['cropType'] ?? '');
    $plantingDate = $_POST['plantingDate'] ?? '';
    $harvestDate = $_POST['harvestDate'] ?? '';
    $quantity = (int) ($_POST['quantity'] ?? 0);
    $storageType = trim($_POST['storageType'] ?? '');
    $status = trim($_POST['status'] ?? '');

    $stmt = $conn->prepare('UPDATE productmanagement SET name=?, cropType=?, plantingDate=?, harvestDate=?, quantity=?, storageType=?, status=? WHERE productID=?');
    $stmt->bind_param('sssiissi', $name, $cropType, $plantingDate, $harvestDate, $quantity, $storageType, $status, $productID);
    $stmt->execute();

    header('Location: PM.php?msg=Product updated successfully');
    exit;
}

$stmt = $conn->prepare('SELECT productID, name, cropType, plantingDate, harvestDate, quantity, storageType, status FROM productmanagement WHERE productID=?');
$stmt->bind_param('i', $productID);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    header('Location: PM.php?msg=Product not found');
    exit;
}

page_start('Edit Product', 'Edit Product');
?>
<form method="post">
  <div class="row"><label>Product ID</label><input type="text" value="<?php echo e($row['productID']); ?>" disabled></div>
  <div class="row"><label>Name</label><input type="text" name="name" value="<?php echo e($row['name']); ?>" required></div>
  <div class="row"><label>Crop Type</label><input type="text" name="cropType" value="<?php echo e($row['cropType']); ?>" required></div>
  <div class="row"><label>Planting Date</label><input type="date" name="plantingDate" value="<?php echo e($row['plantingDate']); ?>" required></div>
  <div class="row"><label>Harvest Date</label><input type="date" name="harvestDate" value="<?php echo e($row['harvestDate']); ?>" required></div>
  <div class="row"><label>Quantity</label><input type="number" name="quantity" value="<?php echo e($row['quantity']); ?>" required></div>
  <div class="row"><label>Storage Type</label><input type="text" name="storageType" value="<?php echo e($row['storageType']); ?>" required></div>
  <div class="row"><label>Status</label><input type="text" name="status" value="<?php echo e($row['status']); ?>" required></div>
  <button class="button" type="submit">Update</button>
  <a class="button secondary" href="PM.php">Cancel</a>
</form>
<?php page_end(); ?>


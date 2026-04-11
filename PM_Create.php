<?php
require_once 'db.php';
require_once 'layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $cropType = trim($_POST['cropType'] ?? '');
    $plantingDate = $_POST['plantingDate'] ?? '';
    $harvestDate = $_POST['harvestDate'] ?? '';
    $quantity = (int) ($_POST['quantity'] ?? 0);
    $storageType = trim($_POST['storageType'] ?? '');
    $status = trim($_POST['status'] ?? '');

    $stmt = $conn->prepare('INSERT INTO productmanagement (name, cropType, plantingDate, harvestDate, quantity, storageType, status) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('sssiiss', $name, $cropType, $plantingDate, $harvestDate, $quantity, $storageType, $status);
    $stmt->execute();

    header('Location: PM.php?msg=Product added successfully');
    exit;
}

page_start('Add Product', 'Add Product');
?>
<form method="post">
  <div class="row"><label>Name</label><input type="text" name="name" required></div>
  <div class="row"><label>Crop Type</label><input type="text" name="cropType" required></div>
  <div class="row"><label>Planting Date</label><input type="date" name="plantingDate" required></div>
  <div class="row"><label>Harvest Date</label><input type="date" name="harvestDate" required></div>
  <div class="row"><label>Quantity</label><input type="number" name="quantity" required></div>
  <div class="row"><label>Storage Type</label><input type="text" name="storageType" required></div>
  <div class="row"><label>Status</label><input type="text" name="status" required></div>
  <button class="button" type="submit">Save</button>
  <a class="button secondary" href="PM.php">Cancel</a>
</form>
<?php page_end(); ?>


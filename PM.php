<?php
require_once 'db.php';
require_once 'layout.php';

$rows = [];
$result = $conn->query('SELECT productID, name, cropType, plantingDate, harvestDate, quantity, storageType, status FROM productmanagement ORDER BY productID DESC');
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
}

page_start('Product Record Management', 'Product Record Management');
if (!empty($_GET['msg'])) {
    echo '<div class="notice">' . e($_GET['msg']) . '</div>';
}
?>
<a href="PM_Create.php" class="button">Add Product</a>
<input type="text" id="searchInput" onkeyup="filterTable('productTable', 0, this.value)" placeholder="Search Product ID">

<table id="productTable">
  <tr>
    <th>Product ID</th>
    <th>Name</th>
    <th>Crop Type</th>
    <th>Planting Date</th>
    <th>Harvest Date</th>
    <th>Quantity</th>
    <th>Storage Type</th>
    <th>Status</th>
    <th>Action</th>
  </tr>
  <?php foreach ($rows as $row): ?>
  <tr>
    <td><?php echo e($row['productID']); ?></td>
    <td><?php echo e($row['name']); ?></td>
    <td><?php echo e($row['cropType']); ?></td>
    <td><?php echo e($row['plantingDate']); ?></td>
    <td><?php echo e($row['harvestDate']); ?></td>
    <td><?php echo e($row['quantity']); ?></td>
    <td><?php echo e($row['storageType']); ?></td>
    <td><?php echo e($row['status']); ?></td>
    <td>
      <a class="button secondary" href="PM_update.php?productID=<?php echo e($row['productID']); ?>">Edit</a>
      <a class="button delete" href="PM_delete.php?productID=<?php echo e($row['productID']); ?>" onclick="return confirm('Delete this product?')">Delete</a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

<script>
function filterTable(tableId, columnIndex, query) {
  const filter = query.toUpperCase();
  const rows = document.getElementById(tableId).getElementsByTagName("tr");
  for (let i = 1; i < rows.length; i++) {
    const cell = rows[i].getElementsByTagName("td")[columnIndex];
    rows[i].style.display = (cell && cell.innerText.toUpperCase().indexOf(filter) > -1) ? "" : "none";
  }
}
</script>
<?php page_end(); ?>

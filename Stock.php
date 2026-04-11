<?php
require_once 'db.php';
require_once 'layout.php';

$rows = [];
$result = $conn->query('SELECT stockID, productID, currentStock, minLevel, incomingStock, stockChange, warehouse, status FROM stocklevelmonitoring ORDER BY stockID DESC');
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
}

page_start('Stock Level Monitoring', 'Stock Level Monitoring');
if (!empty($_GET['msg'])) {
    echo '<div class="notice">' . e($_GET['msg']) . '</div>';
}
?>
<a href="Stock_Create.php" class="button">Add Stock Record</a>
<input type="text" id="searchInput" onkeyup="filterTable('stockTable', 0, this.value)" placeholder="Search Stock ID">

<table id="stockTable">
  <tr>
    <th>Stock ID</th>
    <th>Product ID</th>
    <th>Current Stock</th>
    <th>Min Level</th>
    <th>Incoming Stock</th>
    <th>Stock Change</th>
    <th>Warehouse</th>
    <th>Status</th>
    <th>Action</th>
  </tr>
  <?php foreach ($rows as $row): ?>
  <tr>
    <td><?php echo e($row['stockID']); ?></td>
    <td><?php echo e($row['productID']); ?></td>
    <td><?php echo e($row['currentStock']); ?></td>
    <td><?php echo e($row['minLevel']); ?></td>
    <td><?php echo e($row['incomingStock']); ?></td>
    <td><?php echo e($row['stockChange']); ?></td>
    <td><?php echo e($row['warehouse']); ?></td>
    <td><?php echo e($row['status']); ?></td>
    <td>
      <a class="button secondary" href="Stock_update.php?stockID=<?php echo e($row['stockID']); ?>">Edit</a>
      <a class="button delete" href="Stock_delete.php?stockID=<?php echo e($row['stockID']); ?>" onclick="return confirm('Delete this stock record?')">Delete</a>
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


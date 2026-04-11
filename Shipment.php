<?php
require_once 'db.php';
require_once 'layout.php';

$rows = [];
$result = $conn->query('SELECT shipmentID, productID, sourceLocation, destination, `distanceCovercurrentLocationed`, distanceCovered, remainingDistance, estimatedDelivery, status FROM shipmenttracking ORDER BY shipmentID DESC');
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
}

page_start('Shipment Tracking', 'Shipment Tracking');
if (!empty($_GET['msg'])) {
    echo '<div class="notice">' . e($_GET['msg']) . '</div>';
}
?>
<a href="Shipment_Create.php" class="button">Add Shipment Record</a>
<input type="text" id="searchInput" onkeyup="filterTable('shipmentTable', 0, this.value)" placeholder="Search Shipment ID">

<table id="shipmentTable">
  <tr>
    <th>Shipment ID</th>
    <th>Product ID</th>
    <th>Source</th>
    <th>Destination</th>
    <th>Current Location</th>
    <th>Distance Covered</th>
    <th>Remaining Distance</th>
    <th>Estimated Delivery</th>
    <th>Status</th>
    <th>Action</th>
  </tr>
  <?php foreach ($rows as $row): ?>
  <tr>
    <td><?php echo e($row['shipmentID']); ?></td>
    <td><?php echo e($row['productID']); ?></td>
    <td><?php echo e($row['sourceLocation']); ?></td>
    <td><?php echo e($row['destination']); ?></td>
    <td><?php echo e($row['distanceCovercurrentLocationed']); ?></td>
    <td><?php echo e($row['distanceCovered']); ?></td>
    <td><?php echo e($row['remainingDistance']); ?></td>
    <td><?php echo e($row['estimatedDelivery']); ?></td>
    <td><?php echo e($row['status']); ?></td>
    <td>
      <a class="button secondary" href="Shipment_update.php?shipmentID=<?php echo e($row['shipmentID']); ?>">Edit</a>
      <a class="button delete" href="Shipment_delete.php?shipmentID=<?php echo e($row['shipmentID']); ?>" onclick="return confirm('Delete this shipment record?')">Delete</a>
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


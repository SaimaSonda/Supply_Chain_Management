<?php
require_once 'db.php';
require_once 'layout.php';

$rows = [];
$result = $conn->query('SELECT transportID, productID, vehicleNo, driverName, route, departureDate, arrivalDate, transportCost, status FROM transportationplanningscheduling ORDER BY transportID DESC');
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
}

page_start('Transportation Activities', 'Transportation Planning & Scheduling');
if (!empty($_GET['msg'])) {
    echo '<div class="notice">' . e($_GET['msg']) . '</div>';
}
?>
<a href="Transport_Create.php" class="button">Add Transport Record</a>
<input type="text" id="searchInput" onkeyup="filterTable('transportTable', 0, this.value)" placeholder="Search Transport ID">

<table id="transportTable">
  <tr>
    <th>Transport ID</th>
    <th>Product ID</th>
    <th>Vehicle No</th>
    <th>Driver Name</th>
    <th>Route</th>
    <th>Departure Date</th>
    <th>Arrival Date</th>
    <th>Transport Cost</th>
    <th>Status</th>
    <th>Action</th>
  </tr>
  <?php foreach ($rows as $row): ?>
  <tr>
    <td><?php echo e($row['transportID']); ?></td>
    <td><?php echo e($row['productID']); ?></td>
    <td><?php echo e($row['vehicleNo']); ?></td>
    <td><?php echo e($row['driverName']); ?></td>
    <td><?php echo e($row['route']); ?></td>
    <td><?php echo e($row['departureDate']); ?></td>
    <td><?php echo e($row['arrivalDate']); ?></td>
    <td><?php echo e($row['transportCost']); ?></td>
    <td><?php echo e($row['status']); ?></td>
    <td>
      <a class="button secondary" href="Transport_update.php?transportID=<?php echo e($row['transportID']); ?>">Edit</a>
      <a class="button delete" href="Transport_delete.php?transportID=<?php echo e($row['transportID']); ?>" onclick="return confirm('Delete this transport record?')">Delete</a>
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


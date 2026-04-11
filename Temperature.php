<?php
require_once 'db.php';
require_once 'layout.php';

$rows = [];
$result = $conn->query('SELECT tempID, productID, temperature, humidity, storageType, status, lastUpdated FROM `temperature&conditionmonitoring` ORDER BY tempID DESC');
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
}

page_start('Temperature & Condition Monitoring', 'Temperature & Condition Monitoring');
if (!empty($_GET['msg'])) {
    echo '<div class="notice">' . e($_GET['msg']) . '</div>';
}
?>
<a href="Temperature_Create.php" class="button">Add Temperature Record</a>
<input type="text" id="searchInput" onkeyup="filterTable('temperatureTable', 0, this.value)" placeholder="Search Temp ID">

<table id="temperatureTable">
  <tr>
    <th>Temp ID</th>
    <th>Product ID</th>
    <th>Temperature</th>
    <th>Humidity</th>
    <th>Storage Type</th>
    <th>Status</th>
    <th>Last Updated</th>
    <th>Action</th>
  </tr>
  <?php foreach ($rows as $row): ?>
  <tr>
    <td><?php echo e($row['tempID']); ?></td>
    <td><?php echo e($row['productID']); ?></td>
    <td><?php echo e($row['temperature']); ?></td>
    <td><?php echo e($row['humidity']); ?></td>
    <td><?php echo e($row['storageType']); ?></td>
    <td><?php echo e($row['status']); ?></td>
    <td><?php echo e($row['lastUpdated']); ?></td>
    <td>
      <a class="button secondary" href="Temperature_update.php?tempID=<?php echo e($row['tempID']); ?>">Edit</a>
      <a class="button delete" href="Temperature_delete.php?tempID=<?php echo e($row['tempID']); ?>" onclick="return confirm('Delete this temperature record?')">Delete</a>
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


<?php
require_once 'db.php';
require_once 'layout.php';

$rows = [];
$result = $conn->query('SELECT documentID, shipmentID, documentType, fileName, issueDate, uploadedBy, status FROM shippingdocumentmanagement ORDER BY documentID DESC');
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
}

page_start('Shipping Document Management', 'Shipping Document Management');
if (!empty($_GET['msg'])) {
    echo '<div class="notice">' . e($_GET['msg']) . '</div>';
}
?>
<a href="Document_Create.php" class="button">Add Document Record</a>
<input type="text" id="searchInput" onkeyup="filterTable('documentTable', 0, this.value)" placeholder="Search Document ID">

<table id="documentTable">
  <tr>
    <th>Document ID</th>
    <th>Shipment ID</th>
    <th>Document Type</th>
    <th>File Name</th>
    <th>Issue Date</th>
    <th>Uploaded By</th>
    <th>Status</th>
    <th>Action</th>
  </tr>
  <?php foreach ($rows as $row): ?>
  <tr>
    <td><?php echo e($row['documentID']); ?></td>
    <td><?php echo e($row['shipmentID']); ?></td>
    <td><?php echo e($row['documentType']); ?></td>
    <td><?php echo e($row['fileName']); ?></td>
    <td><?php echo e($row['issueDate']); ?></td>
    <td><?php echo e($row['uploadedBy']); ?></td>
    <td><?php echo e($row['status']); ?></td>
    <td>
      <a class="button secondary" href="Document_update.php?documentID=<?php echo e($row['documentID']); ?>">Edit</a>
      <a class="button delete" href="Document_delete.php?documentID=<?php echo e($row['documentID']); ?>" onclick="return confirm('Delete this document record?')">Delete</a>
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


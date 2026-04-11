<?php
require_once 'db.php';

$shipmentID = (int) ($_GET['shipmentID'] ?? 0);
if ($shipmentID > 0) {
    $stmt = $conn->prepare('DELETE FROM shipmenttracking WHERE shipmentID=?');
    $stmt->bind_param('i', $shipmentID);
    $stmt->execute();
}

header('Location: Shipment.php?msg=Shipment record deleted successfully');
exit;


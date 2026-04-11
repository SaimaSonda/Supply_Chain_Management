<?php
require_once 'db.php';

$stockID = (int) ($_GET['stockID'] ?? 0);
if ($stockID > 0) {
    $stmt = $conn->prepare('DELETE FROM stocklevelmonitoring WHERE stockID=?');
    $stmt->bind_param('i', $stockID);
    $stmt->execute();
}

header('Location: Stock.php?msg=Stock record deleted successfully');
exit;


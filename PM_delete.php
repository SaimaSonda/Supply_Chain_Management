<?php
require_once 'db.php';

$productID = (int) ($_GET['productID'] ?? 0);
if ($productID > 0) {
    $stmt = $conn->prepare('DELETE FROM productmanagement WHERE productID=?');
    $stmt->bind_param('i', $productID);
    $stmt->execute();
}

header('Location: PM.php?msg=Product deleted successfully');
exit;


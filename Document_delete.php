<?php
require_once 'db.php';

$documentID = (int) ($_GET['documentID'] ?? 0);
if ($documentID > 0) {
    $stmt = $conn->prepare('DELETE FROM shippingdocumentmanagement WHERE documentID=?');
    $stmt->bind_param('i', $documentID);
    $stmt->execute();
}

header('Location: Document.php?msg=Document record deleted successfully');
exit;


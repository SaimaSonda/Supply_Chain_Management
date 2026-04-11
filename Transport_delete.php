<?php
require_once 'db.php';

$transportID = (int) ($_GET['transportID'] ?? 0);
if ($transportID > 0) {
    $stmt = $conn->prepare('DELETE FROM transportationplanningscheduling WHERE transportID=?');
    $stmt->bind_param('i', $transportID);
    $stmt->execute();
}

header('Location: Transport.php?msg=Transport record deleted successfully');
exit;


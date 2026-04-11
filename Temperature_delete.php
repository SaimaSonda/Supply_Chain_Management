<?php
require_once 'db.php';

$tempID = (int) ($_GET['tempID'] ?? 0);
if ($tempID > 0) {
    $stmt = $conn->prepare('DELETE FROM `temperature&conditionmonitoring` WHERE tempID=?');
    $stmt->bind_param('i', $tempID);
    $stmt->execute();
}

header('Location: Temperature.php?msg=Temperature record deleted successfully');
exit;


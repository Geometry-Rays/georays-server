<?php
require "./lib/connection.php";

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $conn->prepare("SELECT id FROM levels WHERE rated > 1 ORDER BY id DESC");
    $stmt->execute();
    $stmt->bind_result($id);

    $ids = [];
    while ($stmt->fetch()) {
        $ids[] = $id;
    }

    $stmt->close();

    echo implode(";", $ids);
} else {
    echo "invalid_request";
}
?>
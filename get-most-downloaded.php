<?php
require "./lib/connection.php";

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $conn->prepare("SELECT id FROM levels ORDER BY downloads DESC LIMIT 10");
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
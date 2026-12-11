<?php
require "./lib/connection.php";

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $author = $_GET['creator'] ?? '';

    $stmt = $conn->prepare("SELECT id FROM levels WHERE creator = ? ORDER BY rated DESC, id DESC");
    $stmt->bind_param("s", $author);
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
<?php
require "./lib/connection.php";

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $name = $_GET['name'] ?? '';

    $stmt = $conn->prepare("SELECT id FROM levels WHERE name LIKE ? ORDER BY rated DESC, id DESC");
    $search = $name . "%";
    $stmt->bind_param("s", $search);
    $stmt->execute();
    $result = $stmt->get_result();

    $ids = [];
    while ($row = $result->fetch_assoc()) {
        $ids[] = $row['id'];
    }

    $stmt->close();
    echo implode(";", $ids);
} else {
    echo "invalid_request";
}
?>
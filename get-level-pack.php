<?php
require "./lib/connection.php";

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = $_GET['id'] ?? '';

    $getstmt = $conn->prepare("SELECT COUNT(*) FROM levelpacks WHERE id = ?");
    $getstmt->bind_param("s", $id);
    $getstmt->execute();
    $getstmt->bind_result($count);
    $getstmt->fetch();

    $getstmt->close();

    if ($count > 0) {
        $stmt = $conn->prepare("SELECT levels FROM levelpacks WHERE id = ?");
        $stmt->bind_param("s", $id);

        $stmt->execute();
        $stmt->bind_result($levels);
        $stmt->fetch();

        echo $levels;
    } else {
        echo "Level pack doesn't exist!";
    }
} else {
    echo "invalid_request";
}
?>

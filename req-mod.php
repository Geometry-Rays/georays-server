<?php
require "./lib/connection.php";

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $user = $_GET['user'] ?? '';

    $getstmt = $conn->prepare("SELECT COUNT(*) FROM accounts WHERE user = ?");
    $getstmt->bind_param("s", $user);
    $getstmt->execute();
    $getstmt->bind_result($count);
    $getstmt->fetch();

    $getstmt->close();

    if ($count > 0) {
        $stmt = $conn->prepare("SELECT ismod FROM accounts WHERE user = ?");
        $stmt->bind_param("s", $user);

        $stmt->execute();
        $stmt->bind_result($ismod);
        $stmt->fetch();

        if ($ismod === 1) {
            echo "Mod access granted!";
        } else {
            echo "Mod access denied!";
        }
    } else {
        echo "User doesn't exist!";
    }
} else {
    echo "invalid_request";
}
?>

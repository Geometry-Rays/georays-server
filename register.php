<?php
require "./lib/connection.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['user'];
    $pass = $_POST['pass'];
    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

    $getstmt = $conn->prepare("SELECT COUNT(*) FROM accounts WHERE user = ?");
    $getstmt->bind_param("s", $user);
    $getstmt->execute();
    $getstmt->bind_result($count);
    $getstmt->fetch();

    $getstmt->close();

    if ($count > 0) {
        echo "User already exists!";
    } else {
        $stmt = $conn->prepare("INSERT INTO accounts (user, pass) VALUES (?, ?)");
        $stmt->bind_param("ss", $user, $hashed_pass);

        if ($stmt->execute()) {
            echo "Account created!";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }

    $conn->close();
} else {
    echo "invalid_request";
}
?>
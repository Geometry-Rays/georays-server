<?php
require "./lib/connection.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['user'];
    $pass = $_POST['pass'];

    $getstmt = $conn->prepare("SELECT COUNT(*) FROM accounts WHERE user = ?");
    $getstmt->bind_param("s", $user);
    $getstmt->execute();
    $getstmt->bind_result($count);
    $getstmt->fetch();

    $getstmt->close();

    if ($count > 0) {
        $stmt = $conn->prepare("SELECT pass FROM accounts WHERE user = ?");
        $stmt->bind_param("s", $user);

        $stmt->execute();
        $stmt->bind_result($hashed_pass);
        $stmt->fetch();

        if (password_verify($pass, $hashed_pass)) {
            echo "Logged in!";
        } else {
            echo "Incorrect password!";
        }
    } else {
        echo "User doesnt exist!";
    }
} else {
    echo "invalid_request";
}
?>
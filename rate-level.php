<?php
require "./lib/connection.php";
require "./lib/auth-lib.php";

ini_set('display_errors', 1);
error_reporting(E_ALL);

$user = $_POST['user'] ?? '';
$pass = $_POST['pass'] ?? '';
$rating = $_POST['diff'] ?? '';
$id = $_POST['id'] ?? '';
$ratelevel = $_POST['ratelevel'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("SELECT ismod FROM accounts WHERE user = ?");
    $stmt->bind_param("s", $user);

    $stmt->execute();
    $stmt->bind_result($ismod);
    $stmt->fetch();
    $stmt->close();

    if ($ismod == 1) {
        if (password_auth($user, $pass, $conn) === "valid") {
            $stmt = $conn->prepare("UPDATE levels SET difficulty = ?, rated = ? WHERE id = ?");
            $stmt->bind_param("sii", $rating, $ratelevel, $id);

            if ($stmt->execute()) {
                echo "Rating applied!";
            } else {
                echo "Error updating record: " . $conn->error;
            }
        } else {
            echo "Invalid password";
        }
    } else {
        echo "You're not a mod, rating not applied.";
    }
} else {
    echo "invalid_request";
}
?>
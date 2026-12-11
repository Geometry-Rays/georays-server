<?php
require "./lib/connection.php";
require "./lib/auth-lib.php";

ini_set('display_errors', 1);
error_reporting(E_ALL);

$user = $_POST['user'];
$pass = $_POST['pass'];
$rating = $_POST['diff'];
$id = $_POST['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($user == "Puppet") {
        if (password_auth($user, $pass, $conn)) {
            $stmt = $conn->prepare("UPDATE levels SET difficulty = ?, rated = 1 WHERE id = ?");
            $stmt->bind_param("si", $rating, $id);

            if ($stmt->execute()) {
                echo "Rating applied!";
            } else {
                echo "Error updating record: " . $conn->error;
            }
        } else {
            echo "Invalid password";
        }
    } else {
        echo "Your not a mod, rating not applied.";
    }
} else {
    echo "invalid_request";
}
?>
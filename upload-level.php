<?php
require "./lib/connection.php";
require "./lib/auth-lib.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $desc = $_POST['desc'];
    $data = $_POST['data'];
    $creator = $_POST['creator'];
    $pass = $_POST['pass'];
    $diff = $_POST['diff'];
    $now = time();

    $name = str_replace([';', "\r", "\n", ""], '', (string)($_POST['name'] ?? ''));
    $desc = str_replace([';', "\r", "\n", ""], '', (string)($_POST['desc'] ?? ''));

    if ($diff > 5) {
        exit("Difficulty limit exceeded!");
    }

    if (strlen($data) > 1000000) {
        exit("Level too big!");
    }

    $auth = password_auth($creator, $pass, $conn);

    if ($auth == "valid") {
        // Check for an existing level with the same name AND creator
        $check = $conn->prepare("SELECT id FROM levels WHERE name = ? AND creator = ? LIMIT 1");
        $check->bind_param("ss", $name, $creator);
        $check->execute();
        $check->store_result();
        $exists = $check->num_rows > 0;
        $check->close();

        if ($exists) {
            // Only replace description and data
            $stmt = $conn->prepare("UPDATE levels SET description = ?, data = ?, updated = ? WHERE name = ? AND creator = ?");
            $stmt->bind_param("ssiss", $desc, $data, $now, $name, $creator);
            $successMsg = "Level Updated!";
        } else {
            $stmt = $conn->prepare("INSERT INTO levels (name, description, data, creator, difficulty, uploaded, updated) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssii", $name, $desc, $data, $creator, $diff, $now, $now);
            $successMsg = "Level Uploaded!";
        }

        if ($stmt->execute()) {
            echo $successMsg;
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } elseif ($auth == "invalid") {
        echo "Password Invalid";
    } else {
        echo "User doesn't exist";
    }
} else {
    echo "invalid_request";
}

$conn->close();
?>
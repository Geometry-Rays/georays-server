<?php
require "./lib/connection.php";
require "./lib/auth-lib.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user     = (string)($_POST['user'] ?? '');
    $pass     = (string)($_POST['pass'] ?? '');
    $id       = $_POST['id'] ?? '';
    $ratemode = $_POST['ratemode'] ?? '';

    // Validate input
    if (!ctype_digit((string)$id) || (int)$id <= 0) {
        exit("Invalid level ID");
    }
    $id = (int)$id;

    if ((string)$ratemode === "1") {
        $column = "likes";
    } elseif ((string)$ratemode === "-1") {
        $column = "dislikes";
    } else {
        exit("Invalid ratemode");
    }

    $auth = password_auth($user, $pass, $conn);

    if ($auth == "valid") {
        // Transaction so two rapid requests can't both slip past the "already rated" check
        $conn->begin_transaction();

        // Lock the account row and grab both lists
        $stmt = $conn->prepare("SELECT likedlevels, dislikedlevels FROM accounts WHERE user = ? LIMIT 1 FOR UPDATE");
        $stmt->bind_param("s", $user);
        $stmt->execute();
        $stmt->bind_result($liked, $disliked);
        $found = $stmt->fetch();
        $stmt->close();

        if (!$found) {
            $conn->rollback();
            exit("User doesn't exist");
        }

        // Lists look like "5;1;8;2", or "0" if empty
        $likedList    = array_filter(explode(';', (string)$liked), 'strlen');
        $dislikedList = array_filter(explode(';', (string)$disliked), 'strlen');

        // Exact match, so level 1 doesn't falsely match 15, 21, etc.
        if (in_array((string)$id, $likedList, true) || in_array((string)$id, $dislikedList, true)) {
            $conn->rollback();
            exit("Level already rated");
        }

        // Bump the counter on the level ($column comes from the whitelist above, not user input)
        $stmt = $conn->prepare("UPDATE levels SET $column = $column + 1 WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $updated = $stmt->affected_rows;
        $stmt->close();

        if ($updated < 1) {
            $conn->rollback();
            exit("Level doesn't exist");
        }

        // Record the rating on the account so they can't rate this level again
        if ($column === "likes") {
            $newList = ($liked === "0" || $liked === "" || $liked === null) ? (string)$id : $liked . ";" . $id;
            $stmt = $conn->prepare("UPDATE accounts SET likedlevels = ? WHERE user = ?");
        } else {
            $newList = ($disliked === "0" || $disliked === "" || $disliked === null) ? (string)$id : $disliked . ";" . $id;
            $stmt = $conn->prepare("UPDATE accounts SET dislikedlevels = ? WHERE user = ?");
        }
        $stmt->bind_param("ss", $newList, $user);
        $ok = $stmt->execute();
        $stmt->close();

        if ($ok) {
            $conn->commit();
            echo ($column === "likes") ? "Level Liked!" : "Level Disliked!";
        } else {
            $conn->rollback();
            echo "Error: could not save rating";
        }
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
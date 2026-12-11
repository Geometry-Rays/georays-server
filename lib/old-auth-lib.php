<?php
function password_auth($user, $pass, $conn) {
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
            return "valid";
        } else {
            return "invalid";
        }
    } else {
        return "user_doesnt_exist";
    }
}
?>
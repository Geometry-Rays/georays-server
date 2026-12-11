<?php
$privateKey = "";

// function decode_pem_from_base64(string $base64Pem): ?string {
//     $pem = base64_decode(trim($base64Pem), true);
//     if ($pem === false || strpos($pem, 'BEGIN ') === false || strpos($pem, 'END ') === false) {
//         return null;
//     }
//     return $pem;
// }

function decrypt_password_envelope(string $payload, string $aad): ?string {
    global $privateKey;

    $privateKeyPem = base64_decode(trim($privateKey), true);
    if ($privateKeyPem === false || strpos($privateKeyPem, 'BEGIN ') === false || strpos($privateKeyPem, 'END ') === false) {
        return null;
    }

    $data = json_decode($payload, true);
    if (!is_array($data)) {
        return null;
    }

    foreach (['wrapped_key', 'iv', 'ciphertext', 'tag'] as $field) {
        if (empty($data[$field]) || !is_string($data[$field])) {
            return null;
        }
    }

    $wrappedKey = base64_decode($data['wrapped_key'], true);
    $iv = base64_decode($data['iv'], true);
    $ciphertext = base64_decode($data['ciphertext'], true);
    $tag = base64_decode($data['tag'], true);

    if ($wrappedKey === false || $iv === false || $ciphertext === false || $tag === false) {
        return null;
    }

    if (strlen($iv) !== 12 || strlen($tag) !== 16) {
        return null;
    }

    $privKey = openssl_pkey_get_private($privateKeyPem);
    if ($privKey === false) {
        return null;
    }

    $aesKey = '';
    $ok = openssl_private_decrypt(
        $wrappedKey,
        $aesKey,
        $privKey,
        OPENSSL_PKCS1_OAEP_PADDING,
        'sha512'
    );
    if (!$ok || strlen($aesKey) !== 32) {
        return null;
    }

    $plaintext = openssl_decrypt(
        $ciphertext,
        'aes-256-gcm',
        $aesKey,
        OPENSSL_RAW_DATA,
        $iv,
        $tag,
        $aad
    );

    sodium_memzero($aesKey);

    if ($plaintext === false) {
        return null;
    }

    return $plaintext;
}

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

        if (isset($_SERVER['HTTP_REQUESTER']) && $_SERVER['HTTP_REQUESTER'] === 'LncvrtGamesAPI') {
            $pass = decrypt_password_envelope($pass, $user);
            if (!$pass) {
                return "invalid";
            }
        }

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

<?php
require "./lib/connection.php";

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $result = $conn->query("SELECT id, name, diff FROM levelpacks ORDER BY id ASC");

    if ($result && $result->num_rows > 0) {
        $packs = [];

        while ($row = $result->fetch_assoc()) {
            $packs[] = $row['id'] . ":" . $row['name'] . ":" . $row['diff'];
        }

        echo implode(";", $packs);
    } else {
        echo "No packs found!";
    }
} else {
    echo "invalid_request";
}
?>
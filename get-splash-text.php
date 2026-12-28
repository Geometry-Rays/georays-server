<?php
require "./lib/connection.php";

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $result = $conn->query("SELECT content, color, size, extra FROM splashtexts");

    if ($result && $result->num_rows > 0) {
        $splashtexts = [];

        while ($row = $result->fetch_assoc()) {
            $content = $row['content'];
            $color   = $row['color'] ?? '#ffe500';
            $size    = $row['size']  ?? 20;
            $extra   = $row['extra'] ?? 'none';

            $splashtexts[] = $content . ":" . $color . ":" . $size . ":" . $extra;
        }

        echo implode(";", $splashtexts);
    } else {
        echo "No splashtexts found!";
    }
} else {
    echo "invalid_request";
}
?>
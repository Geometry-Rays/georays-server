<?php
require "./lib/connection.php";

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = $_GET['id']  ?? '';

    $getstmt = $conn->prepare("SELECT COUNT(*) FROM levels WHERE id = ?");
    $getstmt->bind_param("s", $id);
    $getstmt->execute();
    $getstmt->bind_result($count);
    $getstmt->fetch();

    $getstmt->close();

    if ($count > 0) {
        $stmt = $conn->prepare("SELECT data, name, description, difficulty, rated, creator, downloads, likes, dislikes FROM levels WHERE id = ?");
        $stmt->bind_param("s", $id);

        $stmt->execute();
        $stmt->bind_result($level_data, $level_name, $level_desc, $level_diff, $level_rated, $level_creator, $downloads, $likes, $dislikes);
        $stmt->fetch();
        $stmt->close();

        $stmt = $conn->prepare("UPDATE levels SET downloads = downloads + 1 WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        echo "$level_name;$level_desc;$level_diff;$level_rated;$level_creator;$downloads;$likes;$dislikes;;;;;$level_data";
    } else {
        echo "Level doesn't exist!";
    }
} else {
    echo "invalid_request";
}
?>

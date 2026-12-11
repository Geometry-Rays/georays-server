<?php
require "./lib/connection.php";

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!isset($_GET['ids']) || $_GET['ids'] === '') {
        echo "invalid_request";
        exit;
    }

    // Split the ids on ";" and drop any empty entries (e.g. trailing semicolon)
    $ids = array_values(array_filter(explode(';', $_GET['ids']), 'strlen'));

    if (count($ids) === 0) {
        echo "invalid_request";
        exit;
    }

    // Build "?,?,?" with one placeholder per id, and "sss" for the bind types
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $types = str_repeat('s', count($ids));

    $stmt = $conn->prepare("SELECT id, name, creator, difficulty, rated, downloads, likes, dislikes FROM levels WHERE id IN ($placeholders)");
    $stmt->bind_param($types, ...$ids);
    $stmt->execute();
    $stmt->bind_result($level_id, $level_name, $level_creator, $level_diff, $level_rated, $level_downloads, $level_likes, $level_dislikes);

    // Collect results keyed by id so we can output in the same order as requested
    $levels = [];
    while ($stmt->fetch()) {
        $levels[$level_id] = "$level_id:$level_name:$level_creator:$level_diff:$level_rated";

        if (isset($_GET['send-new-values'])) {
            $levels[$level_id] .= ":$level_downloads:$level_likes:$level_dislikes";
        }
    }
    $stmt->close();

    $output = [];
    foreach ($ids as $id) {
        if (isset($levels[$id])) {
            $output[] = $levels[$id];
        }
    }

    echo implode(';', $output);
} else {
    echo "invalid_request";
}
?>
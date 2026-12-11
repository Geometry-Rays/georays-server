<?php
$version = file_get_contents("data/ver.txt");
$fyre_version = file_get_contents("data/fyre-ver.txt");

if (isset($_GET['fyre'])) {
    echo $fyre_version;
} else {
    echo $version;
}
?>

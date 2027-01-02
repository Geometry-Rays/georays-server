<?php
$version = file_get_contents("data/ver.txt");
$fyre_version = file_get_contents("data/fyre-ver.txt");
$iyce_version = file_get_contents("data/iyce-ver.txt");

if (isset($_GET['fyre'])) {
    echo $fyre_version;
} else if (isset($_GET['iyce'])) {
    echo $iyce_version;
} else {
    echo $version;
}
?>

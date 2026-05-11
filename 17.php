<?php
$hoy = time();
$fin = strtotime("31 December " . date("Y"));

$dias = ($fin - $hoy) / (60 * 60 * 24);

echo "Faltan " . floor($dias) . " días para fin de año.";
?>
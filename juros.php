<?php
$capital = $_GET["capital"];
$taxa = $_GET["taxa"];
$tempo = $_GET["tempo"];

$juros = $capital * ($taxa / 100) * $tempo;

echo "Juros: R$ " . $juros;
?>
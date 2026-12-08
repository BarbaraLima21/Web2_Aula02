<?php
$idade = $_GET["idade"];
$membro = $_GET["membro"];
$convidado = $_GET["convidado"];

if ($idade >= 18 && ($membro == "sim" || $convidado == "sim")) {
    echo "Entrada permitida";
} else {
    echo "Entrada negada";
}
?>
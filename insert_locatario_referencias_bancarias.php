<?php

$banco_1_fiador = $_POST["banco_1_fiador"];
$agencia_1_fiador = $_POST["agencia_1_fiador"];
$cliente_desde_1_fiador = $_POST["cliente_desde_1_fiador"];

$banco_2_fiador = $_POST["banco_2_fiador"];
$agencia_2_fiador = $_POST["agencia_2_fiador"];
$cliente_desde_2_fiador = $_POST["cliente_desde_2_fiador"];

$tipo_cadastro = "Locatário"; 

$insert_query = "INSERT INTO informacoes_bancarias (
    banco_nome, agencia, cliente_desde, tipo_cadastro, banco_nome2, agencia2, cliente_desde2, numero_cadastro 
) VALUES (
    '$banco_1_fiador', '$agencia_1_fiador', '$cliente_desde_1_fiador', '$tipo_cadastro', '$banco_2_fiador', '$agencia_2_fiador', '$cliente_desde_2_fiador', '$rand'
)";

mysqli_query($conn, $insert_query);
?>
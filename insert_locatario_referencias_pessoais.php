<?php

$nome_referencia1 = $_POST["nome_referencia1"];
$endereco_referencia1 = $_POST["endereco_referencia1"];
$cidade_referencia1 = $_POST["cidade_referencia1"];
$estado_referencia1 = $_POST["estado_referencia1"];
$telefone_comercial_referencia1 = $_POST["telefone_comercial_referencia1"];
$telefone_residencial_referencia1 = $_POST["residencial_referencia1"];

$nome_referencia2 = $_POST["nome_referencia2"];
$endereco_referencia2 = $_POST["endereco_referencia2"];
$cidade_referencia2 = $_POST["cidade_referencia2"];
$estado_referencia2 = $_POST["estado_referencia2"];
$telefone_comercial_referencia2 = $_POST["telefone_comercial_referencia2"];
$telefone_residencial_referencia2 = $_POST["telefone_residencial_referencia2"];

$tipo_cadastro = "Locatário"; 

$insert_query = "INSERT INTO referencias_pessoais (
    nome_completo, endereco, cidade, estado, telefone_comercial, telefone_residencial,
    nome_completo2, endereco2, cidade2, estado2, telefone_comercial2, telefone_residencial2, tipo_cadastro, numero_cadastro
) VALUES (
    '$nome_referencia1', '$endereco_referencia1', '$cidade_referencia1', '$estado_referencia1', '$telefone_comercial_referencia1', '$telefone_residencial_referencia1',
    '$nome_referencia2', '$endereco_referencia2', '$cidade_referencia2', '$estado_referencia2', '$telefone_comercial_referencia2', '$telefone_residencial_referencia2', '$tipo_cadastro', '$rand'
)";

mysqli_query($conn, $insert_query);

?>
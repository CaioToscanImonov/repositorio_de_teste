<?php

$codigo_imovel = $_POST["codigo_imovel"];
$codigo_proprietario = $_POST["codigo_proprietario"];
$tipo_imovel = $_POST["tipo_imovel"];
$endereco_fiador = $_POST["endereco_fiador"];
$endereco_numero_fiador = $_POST["endereco_numero_fiador"];
$bairro_fiador = $_POST["bairro_fiador"];
$apartamento_fiador = $_POST["apartamento_fiador"];
$edificio_fiador = $_POST["edificio_fiador"];
$tipo_cadastro = $_POST["tipo_cadastro"];

$insert_query = "INSERT INTO imovel (codigo_imovel, codigo_proprietario, tipo_imovel, endereco, numero, bairro, apto, edificio, tipo_cadastro, numero_cadastro)
        VALUES ('$codigo_imovel', '$codigo_proprietario', '$tipo_imovel', '$endereco_fiador', '$endereco_numero_fiador', '$bairro_fiador', '$apartamento_fiador', '$edificio_fiador', '$tipo_cadastro', '$rand')";



mysqli_query($conn, $insert_query);

?>

<?php

$endereco_1_imovel = $_POST["endereco_1_imovel"];
$cidade_1_imovel = $_POST["cidade_1_imovel"];
$estado_1_imovel = $_POST["estado_1_imovel"];
$matricula_1_imovel = $_POST["matricula_1_imovel"];
$endereco_2_imovel = $_POST["endereco_2_imovel"];
$cidade_2_imovel = $_POST["cidade_2_imovel"];
$estado_2_imovel = $_POST["estado_2_imovel"];
$matricula_2_imovel = $_POST["matricula_2_imovel"];
$veiculo_1_modelo = $_POST["veiculo_1_modelo"];
$veiculo_1_placa = $_POST["veiculo_1_placa"];
$veiculo_1_ano = $_POST["veiculo_1_ano"];
$veiculo_1_cidade = $_POST["veiculo_1_cidade"];
$veiculo_1_fipe = $_POST["veiculo_1_fipe"];
$veiculo_2_modelo = $_POST["veiculo_2_modelo"];
$veiculo_2_placa = $_POST["veiculo_2_placa"];
$veiculo_2_ano = $_POST["veiculo_2_ano"];
$veiculo_2_cidade = $_POST["veiculo_2_cidade"];
$veiculo_2_fipe = $_POST["veiculo_2_fipe"];
$tipo_cadastro = "Locatário";

$insert_query = "INSERT INTO bens_imoveis_veiculos (
    endereco_imovel_1, cidade_imovel_1, estado_imovel_1, matricula_imovel_1,
    endereco_imovel_2, cidade_imovel_2, estado_imovel_2, matricula_imovel_2,
    modelo_veiculo_1, placa_veiculo_1, ano_fabricacao_veiculo_1, cidade_uf_veiculo_1, valor_fipe_veiculo_1,
    modelo_veiculo_2, placa_veiculo_2, ano_fabricacao_veiculo_2, cidade_uf_veiculo_2, valor_fipe_veiculo_2,
    tipo_cadastro, numero_cadastro
) 
VALUES (
    '$endereco_1_imovel', '$cidade_1_imovel', '$estado_1_imovel', '$matricula_imovel_1', '$endereco_imovel_2', '$cidade_imovel_2', '$estado_2_imovel', '$matricula_2_imovel', '$veiculo_1_modelo', '$veiculo_1_placa',  '$veiculo_1_ano', '$veiculo_1_cidade', '$veiculo_1_fipe', '$veiculo_1_modelo', '$veiculo_1_placa',  '$veiculo_1_ano', '$veiculo_1_cidade', '$veiculo_1_fipe', '$tipo_cadastro', '$rand'     
); ";


mysqli_query($conn, $insert_query);
?>

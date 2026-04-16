<?php

$possui_bens_locatario = $_POST["possui_bens_locatario"];
$endereco_imovel_1_locatario = $_POST["endereco_imovel_1_locatario"];
$cidade_imovel_1_locatario = $_POST["cidade_imovel_1_locatario"];
$estado_imovel_1_locatario = $_POST["estado_imovel_1_locatario"];
$matricula_imovel_1_locatario = $_POST["matricula_imovel_1_locatario"];
$endereco_imovel_2_locatario = $_POST["endereco_imovel_2_locatario"];
$cidade_imovel_2_locatario = $_POST["cidade_imovel_2_locatario"];
$estado_imovel_2_locatario = $_POST["estado_imovel_2_locatario"];
$matricula_imovel_2_locatario = $_POST["matricula_imovel_2_locatario"];
$modelo_veiculo_1_locatario = $_POST["modelo_veiculo_1_locatario"];
$placa_veiculo_1_locatario = $_POST["placa_veiculo_1_locatario"];
$ano_fabricacao_1_locatario = $_POST["ano_fabricacao_1_locatario"];
$cidade_uf_veiculo_1_locatario = $_POST["cidade_uf_veiculo_1_locatario"];
$valor_fipe_veiculo_1_locatario = $_POST["valor_fipe_veiculo_1_locatario"];
$modelo_veiculo_2_locatario = $_POST["modelo_veiculo_2_locatario"];
$placa_veiculo_2_locatario = $_POST["placa_veiculo_2_locatario"];
$ano_fabricacao_2_locatario = $_POST["ano_fabricacao_2_locatario"];
$cidade_uf_veiculo_2_locatario = $_POST["cidade_uf_veiculo_2_locatario"];
$valor_fipe_veiculo_2_locatario = $_POST["valor_fipe_veiculo_2_locatario"];
$tipo_cadastro = "Fiador";
// numero cadastro, conjugue_email. 

$insert_query = "
    INSERT INTO bens_imoveis_veiculos (
        valor_fipe_veiculo_2, cidade_uf_veiculo_2, ano_fabricacao_veiculo_2, placa_veiculo_2, modelo_veiculo_2, valor_fipe_veiculo_1, cidade_uf_veiculo_1, ano_fabricacao_veiculo_1, placa_veiculo_1, modelo_veiculo_1, matricula_imovel_2, estado_imovel_2, cidade_imovel_2, endereco_imovel_2, matricula_imovel_1, estado_imovel_1, cidade_imovel_1, endereco_imovel_1, possui_bens, tipo_cadastro, numero_cadastro
    )           
    VALUES (
       '$valor_fipe_veiculo_2_locatario', '$cidade_uf_veiculo_2_locatario', '$ano_fabricacao_2_locatario', '$placa_veiculo_2_locatario', '$modelo_veiculo_2_locatario', '$valor_fipe_veiculo_1_locatario', '$cidade_uf_veiculo_1_locatario', '$ano_fabricacao_1_locatario', '$placa_veiculo_1_locatario', '$modelo_veiculo_1_locatario', '$matricula_imovel_2_locatario', '$estado_imovel_2_locatario', '$cidade_imovel_2_locatario', '$endereco_imovel_2_locatario', '$matricula_imovel_1_locatario', '$estado_imovel_1_locatario', '$cidade_imovel_1_locatario', '$endereco_imovel_1_locatario', '$possui_bens_locatario', '$tipo_cadastro', '$rand'
    )
";

mysqli_query($conn, $insert_query);
?>
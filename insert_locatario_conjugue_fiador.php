<?php

$cpf_conjugue_fiador = $_POST["cpf_conjugue_fiador"];
$rg_conjugue_fiador = $_POST["rg_conjugue_fiador"];
$data_conjugue_fiador = $_POST["data_conjugue_fiador"];
$nacionalidade_conjugue_fiador_1 = $_POST["nacionalidade_conjugue_fiador_1"];
$naturalidade_conjugue_fiador_1 = $_POST["naturalidade_conjugue_fiador_1"];
$nome_pai_conjugue_fiador = $_POST["nome_pai_conjugue_fiador"];
$nome_mae_conjugue_fiador = $_POST["nome_mae_conjugue_fiador"];
$telefone_comercial_conjugue_fiador = $_POST["telefone_comercial_conjugue_fiador"];
$telefone_residencial_conjugue_fiador = $_POST["telefone_residencial_conjugue_fiador"];
$telefone_celular_conjugue_fiador = $_POST["telefone_celular_conjugue_fiador"];
$telefone_celular_outro_fiador = $_POST["telefone_celular_outro_fiador"];
$email_conjugue_fiador_1 = $_POST["email_conjugue_fiador_1"];
$profissao_conjugue_fiador = $_POST["profissao_conjugue_fiador"];
$cargo_conjugue_fiador_2 = $_POST["cargo_conjugue_fiador_2"];
$atividade_economica_conjugue_fiador = $_POST["atividade_economica_conjugue_fiador"];
$salario_mensal_conjugue_fiador = $_POST["salario_mensal_conjugue_fiador"];
$renda_presumida_conjugue_fiador = $_POST["renda_presumida_conjugue_fiador"];
$empresa_conjugue_fiador = $_POST["empresa_conjugue_fiador"];
$endereco_conjugue_fiador = $_POST["endereco_conjugue_fiador"];
$telefone_empresa_conjugue = $_POST["telefone_empresa_conjugue"];
$ramal_conjugue_fiador_2 = $_POST["ramal_conjugue_fiador_2"];
$celular_conjugue_fiador_2 = $_POST["celular_conjugue_fiador_2"];
$responsavel_conjugue_fiador_2 = $_POST["responsavel_conjugue_fiador_2"];
$endereco_residencial_conjugue_fiador = $_POST["endereco_residencial_conjugue_fiador"];
$numero_endereco_conjugue_fiador = $_POST["numero_endereco_conjugue_fiador"];
$bairro_conjugue_fiador_2 = $_POST["bairro_conjugue_fiador_2"];
$cidade_conjugue_fiador_2 = $_POST["cidade_conjugue_fiador_2"];
$estado_conjugue_fiador_2 = $_POST["estado_conjugue_fiador_2"];
$tipo_cadastro = "Locatário";
$conjuge_fiador_locatario = $_POST["conjuge_fiador_locatario"];


// numero cadastro, conjugue_email. 

$insert_query = "
    INSERT INTO conjuge (
        cpf, rg, data_nascimento, nacionalidade, naturalidade, nome_pai, nome_mae, telefone_comercial, telefone_residencial, telefone_celular1, telefone_celular2, email, tipo_cadastro, nome, profissao, cargo, atividade_economica, salario_fixo, renda_presumida, empresa, endereco_empresa, telefone_empresa, ramal, celular, responsavel, endereco_residencial, numero_endereco, bairro, cidade, estado, numero_cadastro
    )           
    VALUES (
        '$cpf_conjugue_fiador', '$rg_conjugue_fiador', '$data_conjugue_fiador', '$nacionalidade_conjugue_fiador_1', '$naturalidade_conjugue_fiador_1', '$nome_pai_conjugue_fiador', '$nome_mae_conjugue_fiador', '$telefone_comercial_conjugue_fiador', '$telefone_residencial_conjugue_fiador', '$telefone_celular_conjugue_fiador', '$telefone_celular_outro_fiador', '$email_conjugue_fiador_1', '$tipo_cadastro', '$conjuge_fiador_locatario', '$profissao_conjugue_fiador', '$cargo_conjugue_fiador_2', '$atividade_economica_conjugue_fiador', '$salario_mensal_conjugue_fiador', '$renda_presumida_conjugue_fiador', '$empresa_conjugue_fiador', '$endereco_conjugue_fiador', '$telefone_empresa_conjugue', '$ramal_conjugue_fiador_2', '$celular_conjugue_fiador_2', '$responsavel_conjugue_fiador_2', '$endereco_residencial_conjugue_fiador', '$numero_endereco_conjugue_fiador', '$bairro_conjugue_fiador_2', '$cidade_conjugue_fiador_2', '$estado_conjugue_fiador_2', '$rand'
    )
";

mysqli_query($conn, $insert_query);
?>
<?php

$cpf_conjugue_fiador = $_POST["cpf_conjugue_fiador"];
$rg_conjugue_fiador = $_POST["rg_conjugue_fiador"];
$data_conjugue_fiador = $_POST["data_conjugue_fiador"];
$nacionalidade_conjugue_fiador = $_POST["nacionalidade_conjugue_fiador"];
$naturalidade_conjugue_fiador = $_POST["naturalidade_conjugue_fiador"];
$nome_pai_conjugue_fiador = $_POST["nome_pai_conjugue_fiador"];
$nome_mae_conjugue_fiador = $_POST["nome_mae_conjugue_fiador"];
$telefone_comercial_conjugue_fiador = $_POST["telefone_comercial_conjugue_fiador"];
$telefone_residencial_conjugue_fiador = $_POST["telefone_residencial_conjugue_fiador"];
$telefone_celular_conjugue_fiador = $_POST["telefone_celular_conjugue_fiador"];
$telefone_celular_outro_fiador = $_POST["telefone_celular_outro_fiador"];
$email_conjugue_fiador = $_POST["email_conjugue_fiador"];
$profissao_conjugue_fiador = $_POST["profissao_conjugue_fiador"];
$cargo_fiador = $_POST["cargo_conjugue_fiador"];
$atividade_economica = $_POST["atividade_economica_conjugue_fiador"];
$salario_mensal_conjugue_fiador = $_POST["salario_mensal_conjugue_fiador"];
$renda_presumida_conjugue_fiador = $_POST["renda_presumida_conjugue_fiador"];
$empresa_conjugue_fiador = $_POST["empresa_conjugue_fiador"];
$endereco_conjugue_fiador = $_POST["endereco_conjugue_fiador"];
$telefone_empresa_conjugue = $_POST["telefone_empresa_conjugue"];
$ramal_conjugue_fiador = $_POST["ramal_conjugue_fiador"];
$celular_conjugue_fiador = $_POST["celular_conjugue_fiador"];
$responsavel_conjugue_fiador = $_POST["responsavel_conjugue_fiador"];
$endereco_residencial_conjugue_fiador = $_POST["endereco_residencial_conjugue_fiador"];
$numero_endereco_conjugue_fiador = $_POST["numero_endereco_conjugue_fiador"];
$bairro_conjugue_fiador = $_POST["bairro_conjugue_fiador"];
$cidade_conjugue_fiador = $_POST["cidade_conjugue_fiador"];
$estado_conjugue_fiador = $_POST["estado_conjugue_fiador"];
$tipo_cadastro = "Fiador";
$nome = $_POST["conjuge_fiador"];


// numero cadastro, conjugue_email. 

$insert_query = "
    INSERT INTO conjuge (
        cpf, rg, data_nascimento, nacionalidade, naturalidade, nome_pai, nome_mae, telefone_comercial, telefone_residencial, telefone_celular1, telefone_celular2, email, tipo_cadastro, nome, profissao, cargo, atividade_economica, salario_fixo, renda_presumida, empresa, endereco_empresa, telefone_empresa, ramal, celular, responsavel, endereco_residencial, numero_endereco, bairro, cidade, estado, numero_cadastro
    )           
    VALUES (
        '$cpf_conjugue_fiador', '$rg_conjugue_fiador', '$data_conjugue_fiador', '$nacionalidade_conjugue_fiador', '$naturalidade_conjugue_fiador', '$nome_pai_conjugue_fiador', '$nome_mae_conjugue_fiador', '$telefone_comercial_conjugue_fiador', '$telefone_residencial_conjugue_fiador', '$telefone_celular_conjugue_fiador', '$telefone_celular_outro_fiador', '$email_conjugue_fiador', '$tipo_cadastro', '$nome', '$profissao_conjugue_fiador', '$cargo_fiador', '$atividade_economica', '$salario_mensal_conjugue_fiador', '$renda_presumida_conjugue_fiador', '$empresa_conjugue_fiador', '$endereco_conjugue_fiador', '$telefone_empresa_conjugue', '$ramal_conjugue_fiador', '$celular_conjugue_fiador', '$responsavel_conjugue_fiador', '$endereco_residencial_conjugue_fiador', '$numero_endereco_conjugue_fiador', '$bairro_conjugue_fiador', '$cidade_conjugue_fiador', '$estado_conjugue_fiador', '$rand'
    )
";


mysqli_query($conn, $insert_query);

?>
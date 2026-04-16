<?php

$data_nascimento_fiador = $_POST["data_nascimento_fiador"];
$data_rg_fiador = $_POST["data_rg_fiador"];
$cpf_fiador = $_POST["cpf_fiador"];
$rg_fiador = $_POST["rg_fiador"];
$inicio_servico_fiador = $_POST["inicio_servico_fiador"];
$nacionalidade_fiador = $_POST["nacionalidade_fiador"];
$naturalidade_fiador = $_POST["naturalidade_fiador"];
$nome_pai_fiador = $_POST["nome_pai_fiador"];
$nome_mae_fiador = $_POST["nome_mae_fiador"];
$telefone_comercial_fiador = $_POST["telefone_comercial_fiador"];
$telefone_residencial_fiador = $_POST["telefone_residencial_fiador"];
$telefone_celular_fiador1 = $_POST["telefone_celular_fiador1"];
$telefone_celular_fiador2 = $_POST["telefone_celular_fiador2"];
$email_fiador = $_POST["email_fiador"];
$profissao_fiador = $_POST["profissao_fiador"];
$cargo_fiador = $_POST["cargo_fiador"];
$atividade_economica_fiador = $_POST["atividade_economica_fiador"];
$salario_fixo_fiador = $_POST["salario_fixo_fiador"];
$renda_presumida_fiador = $_POST["renda_presumida_fiador"];
$empresa_fiador = $_POST["empresa_fiador"];
$endereco_empresa_fiador = $_POST["endereco_empresa_fiador"];
$telefone_empresa_fiador = $_POST["telefone_empresa_fiador"];
$ramal_empresa_fiador = $_POST["ramal_empresa_fiador"];
$celular_fiador = $_POST["celular_fiador"];
$responsavel_fiador = $_POST["responsavel_fiador"];
$tempo_servico_fiador = $_POST["tempo_servico_fiador"];
$nome_completo_fiador = $_POST["nome_completo_fiador"];
$estado_civil = $_POST["estado_civil_fiador"];
$endereco_fiador = $_POST["endereco_resindecial_fiador"];
$n_endereco_fiador = $_POST["numero_endereco_fiador"];
$bairro_fiador = $_POST["bairro_endereco_fiador"];
$cidade_fiador = $_POST["cidade_endereco_fiador"];
$estado_fiador = $_POST["estado_endereco_fiador"];

$tipo_cadastro = "Fiador";

$insert_query = "INSERT INTO informacoes_pessoais_basicas (nome_completo, data_nascimento, estado_civil, cpf, rg, data_rg, nacionalidade, naturalidade, nome_pai, nome_mae, telefone_comercial, telefone_residencial, telefone_celular1, telefone_celular2, email, profissao, cargo, atividade_economica, salario_fixo, renda_presumida, empresa, endereco_empresa, telefone_empresa, ramal_empresa, celular_empresa, responsavel_empresa, data_inicio_trabalho, tempo_servico, tipo_cadastro, numero_cadastro, endereco_resindencial, n_endereco, bairro, cidade, estado) 
VALUES ('$nome_completo_fiador', '$data_nascimento_fiador', '$estado_civil', '$cpf_fiador', '$rg_fiador', '$data_rg_fiador', '$nacionalidade_fiador', '$naturalidade_fiador', '$nome_pai_fiador', '$nome_mae_fiador', '$telefone_comercial_fiador', '$telefone_residencial_fiador', '$telefone_celular_fiador1', '$telefone_celular_fiador2', '$email_fiador', '$profissao_fiador', '$cargo_fiador', '$atividade_economica_fiador', '$salario_fixo_fiador', '$renda_presumida_fiador', '$empresa_fiador', '$endereco_empresa_fiador', '$telefone_empresa_fiador', '$ramal_empresa_fiador', '$celular_fiador', '$responsavel_fiador', '$inicio_servico_fiador', '$tempo_servico_fiador', '$tipo_cadastro', '$rand', '$endereco_fiador', '$n_endereco_fiador', '$bairro_fiador', '$cidade_fiador', '$estado_fiador')";


mysqli_query($conn, $insert_query);
?>
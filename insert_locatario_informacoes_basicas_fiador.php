<?php

$nome_completo_locatario = $_POST["nome_completo_locatario"];
$data_nascimento_locatario = $_POST["data_nascimento_locatario"];
$estado_civil_locatario = $_POST["estado_civil_locatario"];
$cpf_locatario = $_POST["cpf_locatario"];
$rg_locatario = $_POST["rg_locatario"];
$rg_data_locatario = $_POST["rg_data_locatario"];
$nacionalidade_locatario_1 = $_POST["nacionalidade_locatario_1"];
$naturalidade_locatario = $_POST["naturalidade_locatario"];
$nome_mae_locatario = $_POST["nome_mae_locatario"];
$nome_pai_locatario = $_POST["nome_pai_locatario"];
$telefone_comercial_locatario = $_POST["telefone_comercial_locatario"];
$telefone_residencial_locatario = $_POST["telefone_residencial_locatario"];
$telefone_celular_locatario1 = $_POST["telefone_celular_locatario1"];
$telefone_celular_locatario2 = $_POST["telefone_celular_locatario2"];
$email_locatario = $_POST["email_locatario"];
$profissao_locatario = $_POST["profissao_locatario"];
$cargo_locatario = $_POST["cargo_locatario"];
$atividade_economica_locatario = $_POST["atividade_economica_locatario"];
$endereco_empresa_locatario = $_POST["endereco_empresa_locatario"];
$salario_fixo_locatario = $_POST["salario_fixo_locatario"];
$renda_presumida_locatario = $_POST["renda_presumida_locatario"];
$empresa_locatario = $_POST["empresa_locatario"];
$endereco_empresa_locatario = $_POST["endereco_empresa_locatario"];
$telefone_empresa_locatario = $_POST["telefone_empresa_locatario"];
$ramal_empresa_locatario = $_POST["ramal_empresa_locatario"];
$celular_empresa_locatario = $_POST["celular_empresa_locatario"];
$responsavel_empresa_locatario = $_POST["responsavel_empresa_locatario"];
$inicio_servico_locatario = $_POST["inicio_servico_locatario"];
$tempo_servico_locatario = $_POST["tempo_servico_locatario"];
$tipo_cadastro = $_POST["tipo_cadastro"];

$insert_query = "INSERT INTO informacoes_pessoais_basicas (nome_completo, data_nascimento, estado_civil, cpf, rg, data_rg, nacionalidade, naturalidade, nome_pai, nome_mae, telefone_comercial, telefone_residencial, telefone_celular1, telefone_celular2, email, profissao, cargo, atividade_economica, salario_fixo, renda_presumida, empresa, endereco_empresa, telefone_empresa, ramal_empresa, celular_empresa, responsavel_empresa, data_inicio_trabalho, tempo_servico, tipo_cadastro, numero_cadastro) 
VALUES ('$nome_completo_locatario', '$data_nascimento_locatario', '$estado_civil_locatario', '$cpf_locatario', '$rg_locatario', '$rg_data_locatario', '$nacionalidade_locatario_1', '$naturalidade_locatario', '$nome_pai_locatario', '$nome_mae_locatario', '$telefone_comercial_locatario', '$telefone_residencial_locatario', '$telefone_celular_locatario1', '$telefone_celular_locatario2', '$email_locatario', '$profissao_locatario', '$cargo_locatario', '$atividade_economica_locatario', '$salario_fixo_locatario', '$renda_presumida_locatario', '$empresa_locatario', '$endereco_empresa_locatario', '$telefone_empresa_locatario', '$ramal_empresa_locatario', '$celular_empresa_locatario', '$responsavel_empresa_locatario ', '$inicio_servico_locatario', '$tempo_servico_locatario', '$tipo_cadastro', '$rand')";

mysqli_query($conn, $insert_query);
?>
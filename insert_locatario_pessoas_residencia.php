<?php

$nome_pessoas_residencia = $_POST["nome_pessoas_residencia"];
$cpf_pessoas_residencia = $_POST["cpf_pessoas_residencia"];
$rg_pessoas_residencia = $_POST["rg_pessoas_residencia"];
$parentesco_pessoas_residencia2 = $_POST["parentesco_pessoas_residencia2"];
$parentesco_pessoas_residencia = $_POST["parentesco_pessoas_residencia"];

$nome_pessoas_residencia2 = $_POST["nome_pessoas_residencia2"];
$cpf_pessoas_residencia2 = $_POST["cpf_pessoas_residencia2"];
$rg_pessoas_residencia2 = $_POST["rg_pessoas_residencia2"];
$parentesco_pessoas_residencia3 = $_POST["parentesco_pessoas_residencia3"];
$parentesco_pessoas_residencia4 = $_POST["parentesco_pessoas_residencia4"];

$nome_pessoas_residencia3 = $_POST["nome_pessoas_residencia3"];
$cpf_pessoas_residencia3 = $_POST["cpf_pessoas_residencia3"];
$rg_pessoas_residencia3 = $_POST["rg_pessoas_residencia3"];
$parentesco_pessoas_residencia5 = $_POST["parentesco_pessoas_residencia5"];
$parentesco_pessoas_residencia6 = $_POST["parentesco_pessoas_residencia6"];

$nome_pessoas_residencia4 = $_POST["nome_pessoas_residencia4"];
$cpf_pessoas_residencia4 = $_POST["cpf_pessoas_residencia4"];
$rg_pessoas_residencia4 = $_POST["rg_pessoas_residencia4"];
$parentesco_pessoas_residencia7 = $_POST["parentesco_pessoas_residencia7"];
$parentesco_pessoas_residencia8 = $_POST["parentesco_pessoas_residencia8"];

$tipo_cadastro = "Locatário";
 // Gerando número aleatório para o campo numero_cadastro

$insert_query = "INSERT INTO pessoas_residencia (
    nome, cpf, rg, parentesco, parentesco2, nome2, cpf2, rg2, parentesco3, parentesco4, nome3, cpf3, rg3, parentesco5, parentesco6, nome4, cpf4, rg4, parentesco7, parentesco8, numero_cadastro, tipo_cadastro
) VALUES (
    '$nome_pessoas_residencia', '$cpf_pessoas_residencia', '$rg_pessoas_residencia', '$parentesco_pessoas_residencia', '$parentesco_pessoas_residencia2', '$nome_pessoas_residencia2', '$cpf_pessoas_residencia2', '$rg_pessoas_residencia2', '$parentesco_pessoas_residencia3', '$parentesco_pessoas_residencia4', '$nome_pessoas_residencia3', '$cpf_pessoas_residencia3', '$rg_pessoas_residencia3', '$parentesco_pessoas_residencia5', '$parentesco_pessoas_residencia6', '$nome_pessoas_residencia4', '$cpf_pessoas_residencia4', '$rg_pessoas_residencia4', '$parentesco_pessoas_residencia7', '$parentesco_pessoas_residencia8', '$rand', '$tipo_cadastro'
)";

mysqli_query($conn, $insert_query);

?>
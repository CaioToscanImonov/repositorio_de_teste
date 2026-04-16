<?php
$aluguel = $_POST["valor_aluguel_locatario"];
$desconto = $_POST["valor_desconto_locatario"];
$tempo_contrato = $_POST["contrato_tempo_locatario"];
$tempo_desconto = $_POST["desconto_tempo_locatario"];
$inicio_contrato = $_POST["inicio_contrato_locatario"];
$termino_contrato = $_POST["termino_contrato_locatario"];
$inicio_desconto = $_POST["inicio_desconto_locatario"];
$fim_desconto = $_POST["termino_desconto_locatario"];

$garagem_locatario = isset($_POST["garagem_locatario"]) ? 1 : 0;
$vagas_estacinamento = isset($_POST["vagas_estacinamento"]) ? 1 : 0;

$numero_vagas = $_POST["numero_vagas"];
$tipo_cadastro = "Locatario";

$insert_query = "INSERT INTO contrato (
    valor_aluguel, desconto, tempo_contrato, inicio_contrato, termino_contrato, tempo_desconto, inicio_desconto, termino_desconto,	imovel_com_garagem, imovel_com_estacionamento, tipo_cadastro, numero_cadastro, n_vagas
) VALUES (
    '$aluguel', '$desconto', '$tempo_contrato', '$inicio_contrato', '$termino_contrato', '$tempo_desconto', '$inicio_desconto', '$fim_desconto', '$garagem_locatario','$vagas_estacinamento', '$tipo_cadastro', '$rand', '$numero_vagas'
)";

mysqli_query($conn, $insert_query);

?>
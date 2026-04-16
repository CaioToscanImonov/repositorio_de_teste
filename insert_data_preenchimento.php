<?php
$ano_preenchimento_fiador = $_POST["ano_preenchimento_fiador"];
$mes_preenchimento_fiador = $_POST["mes_preenchimento_fiador"];

$dia_preenchimento_fiador = $_POST["dia_preenchimento_fiador"];
$tipo_cadastro = "Fiador";

$insert_query = "INSERT INTO data_preenchimento (
    numero_cadastro, tipo_cadastro, dia_preenchimento, mes_preenchimento, ano_preenchimento_fiador
) VALUES (
    '$rand', '$tipo_cadastro', '$dia_preenchimento_fiador', '$mes_preenchimento_fiador', '$ano_preenchimento_fiador'
)";


mysqli_query($conn, $insert_query);
?>
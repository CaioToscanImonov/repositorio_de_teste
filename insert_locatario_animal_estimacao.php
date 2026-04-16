<?php
$possui_animal = $_POST["possui_animal"];
$porte_animal = $_POST["porte_animal"];
$especie_animal = $_POST["especie_animal"];
$raca_animal = $_POST["raca_animal"];
$tipo_cadastro = "Locatário";

$insert_query = "INSERT INTO animais_estimacao (
    numero_cadastro, tipo_cadastro, possui, porte, especie, raca
) VALUES (
    '$rand', '$tipo_cadastro', '$possui_animal', '$porte_animal', '$especie_animal','$raca_animal'
)";
mysqli_query($conn, $insert_query);
?>
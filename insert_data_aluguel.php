<?php

$dia_pagamento = $_POST["data_pagamento"];

$tipo_cadastro = "Fiador";

$insert_query = "INSERT INTO pagamento (
    dia_pagamento, numero_cadastro, tipo_cadastro
) 

VALUES (
    '$dia_pagamento', '$rand', 'Locatário'     
); ";

mysqli_query($conn, $insert_query);

?>

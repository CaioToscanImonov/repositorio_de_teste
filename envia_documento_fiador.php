<?php
session_start();

if (!isset($_SESSION['upload_id'])) {
    $_SESSION['upload_id'] = uniqid('upload_', true);
}
$upload_id = $_SESSION['upload_id'];

$mapa_arquivos = array(
    'arquivo1' => 'Fiador - CPF',
    'arquivo2' => 'Fiador - RG',
    'arquivo3' => 'Fiador - Comprovante de Estado Civil',
    'arquivo4' => 'Fiador - Comprovante de Endereço',
    'arquivo5' => 'Fiador - Comprovante de Renda (Holerite 1)',
    'arquivo6' => 'Fiador - Comprovante de Renda (Holerite 2)',
    'arquivo7' => 'Fiador - Comprovante de Renda (Holerite 3)',
    'arquivo8' => 'Cônjuge - CPF',
    'arquivo9' => 'Cônjuge - RG',
    'arquivo10' => 'Cônjuge - Comprovanete de Estado Civil',
    'arquivo11' => 'Cônjuge - Comprovante de Endereço',
    'arquivo12' => 'Cônjuge - Comprovante de Renda (Holerite 1)',
    'arquivo13' => 'Cônjuge - Comprovante de Renda (Holerite 2)',
    'arquivo14' => 'Cônjuge - Comprovante de Renda (Holerite 3)',
    'arquivo15' => 'Imóvel - Matrícula Atualizada (Cópia 1)',
    'arquivo16' => 'Imóvel - Matrícula Atualizada (Cópia 2)',
);

$ftp_host = 'ftp.dubaiimoveismari4.hospedagemdesites.ws';
$ftp_usuario = 'dubaiimoveismari4';
$ftp_senha = 'Willians123###';
$ftp_pasta = "public_html/up_fiador/" . $upload_id;

$conn_ftp = ftp_connect($ftp_host);
if (!$conn_ftp || !ftp_login($conn_ftp, $ftp_usuario, $ftp_senha)) {
    http_response_code(500);
    exit("Erro ao conectar ou logar no FTP.");
}

@ftp_mkdir($conn_ftp, $ftp_pasta);

$arquivos_enviados = array();

foreach ($mapa_arquivos as $campo => $descricao) {
    if (isset($_FILES[$campo]) && $_FILES[$campo]['error'] === UPLOAD_ERR_OK) {
        $tmp = $_FILES[$campo]['tmp_name'];
        $nome_original = $_FILES[$campo]['name'];
        $ext = pathinfo($nome_original, PATHINFO_EXTENSION);

        $nome_final = $campo . '.' . $ext;
        $ftp_caminho_destino = "$ftp_pasta/$nome_final";

        if (ftp_put($conn_ftp, $ftp_caminho_destino, $tmp, FTP_BINARY)) {
            $arquivos_enviados[$campo] = array(
                'descricao' => $descricao,
                'original' => $nome_original,
                'ftp' => $nome_final
            );
        }
    }
}

ftp_close($conn_ftp);
if (!isset($_SESSION['arquivosEnviados'])) {
    $_SESSION['arquivosEnviados'] = array();
}
$_SESSION['arquivosEnviados'] = array_merge($_SESSION['arquivosEnviados'] ?? array(), $arquivos_enviados);


header('Content-Type: application/json');
echo json_encode(array(
    'status' => 'ok',
    'arquivos' => $arquivos_enviados
)) ?>
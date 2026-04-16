<?php
include "config.php";	

if (isset($_POST["tel"])) { 
	$telefone1 = $_POST["tel"];
}

if (isset($_POST["nome"])) { 
	$nome1 = $_POST["nome"];
}
if (isset($_POST["email"])) { 
	$email1 = $_POST["email"];
}
if (isset($_POST["assunto"])) { 
	$assunto1 = $_POST["assunto"];
}
if (isset($_POST["mensagem"])) { 
	$mensagem1 = $_POST["mensagem"];
}


header('Location: '.$link_num_celular.'&text=Ol%C3%A1%20tudo%20bem%3F%20Quero saber mais sobre o Cidade Aruna Nome: '.$nome1.' Telefone: '.$telefone1.' Email: '.$email1.' Assunto: '.$assunto1 .' Mensagem: '.$mensagem1);
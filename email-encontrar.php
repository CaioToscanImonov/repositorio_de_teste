<?php
include "config.php";	
if (isset($_POST["nome"])) { 
	$nome1 = $_POST["nome"];
}
if (isset($_POST["telefone"])) { 
	$telefone1 = $_POST["telefone"];
}
if (isset($_POST["email"])) { 
	$email = $_POST["email"];
}
if (isset($_POST["obs"])) { 
	$obs = $_POST["obs"];
}	


header('Location: '.$link_num_celular.'&text=Ol%C3%A1%20tudo%20bem%3F%20Quero encontrar um im%C3%B3vel%21%0A%0ANome: '.$nome1.'%0ATelefone: '.$telefone1.'%0AEmail: '.$email.'%0AMensagem: '.$obs);
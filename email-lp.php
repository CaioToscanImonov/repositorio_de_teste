<?php
include "config.php";	

if (isset($_POST["telefone1"])) { 
	$telefone1 = $_POST["telefone1"];
}



header('Location: '.$link_num_celular.'&text=Ol%C3%A1%20tudo%20bem%3F%20Quero+partir+do+sorteio+de+uma+viagem+para+Porto%C2%A0Rico%21+segue+meu+telefone: '.$telefone1);
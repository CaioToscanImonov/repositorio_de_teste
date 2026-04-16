<?php
include "config.php";	

if (isset($_POST["telefone1"])) { 
	$telefone1 = $_POST["telefone1"];
}



header('Location: '.$link_num_celular.'&text=Ol%C3%A1%20tudo%20bem%3F%20Quero saber mais sobre o condom%C3%ADnio EcoGarden%21%0A%0ATelefone: '.$telefone1);
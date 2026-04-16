





<?php

	$usuario = "galoremari";



function retiraAcentostel($string){

	$acentos  =  '()-';

	$sem_acentos  =  '   ';

	$string = strtr($string, $acentos, $sem_acentos);

	$string = strtolower(str_replace(" ","",$string));;

	return $string;

}





//sql injection

$idArray = $_SERVER["QUERY_STRING"];





if ((strripos($idArray, "'")!='') or (strripos($idArray, "or ")!='') or (strripos($idArray, "delete ")!='') or (strripos($idArray, "select")!='') or (strripos($idArray, "cast ")!='') or (strripos($idArray, "SELECT")!='') or (strripos($idArray, "update ")!='') or (strripos($idArray, "CAST ")!='') or (strripos($idArray, "CONT ")!='') or (strripos($idArray, "CONCAT ")!='') or (strripos($idArray, "from ")!='') or (strripos($idArray, "FROM ")!='') or (strripos($idArray, "concat ")!='') or (strripos($idArray, "FROM ")!='') or (strripos($idArray, "UNION ")!='') or (strripos($idArray, "union ")!='') or (strripos($idArray, "order ")!='') or (strripos($idArray, "ORDER ")!='') or (strripos($idArray, ")")!='') or (strripos($idArray, "(")!='')) {









echo('<meta http-equiv=refresh content=1;url=erro.php>');



} else {



$conecta = mysqli_connect("tenovon14.vpshost12480.mysql.dbaas.com.br", "tenovon14", "Nov372188###", "tenovon14");

mysqli_set_charset($conecta, "utf8mb4");




$tot = 0;

$sql = "SELECT * FROM tcadastro where (CadUsuario = '$usuario')"; 

$mysql = mysqli_query($conecta, $sql);

$rstemp = mysqli_fetch_assoc($mysql);

$tot = mysqli_num_rows($mysql);



if ($tot > 0) {

	

	

					$libera_captcha = 1;

				  	$usuario_codigo = $rstemp["CadCodigo"];

				  	$nome = $rstemp["CadNome"];

				  	$usuario = $rstemp["CadUsuario"];

				  	$email = $rstemp["CadEmail"];

				  	$telefone = $rstemp["CadTelefone"];

					$celular = $rstemp["CadCelular"];

						$CadBody = $rstemp["CadBody"];

						$CadHead = $rstemp["CadHead"];

						$CadFooter = $rstemp["CadFooter"];

					$CadUrl = "https://imonov51.hospedagemdesites.ws";

					$email = $rstemp["CadEmail"];

				  	$cidadeuf = $rstemp["CadCidade"]."/".$rstemp["CadEstado"];

					$cidadeuf_ = $rstemp["CadCidade"].", ".$rstemp["CadEstado"];

				  	$endereco_ = $rstemp["CadEndereco"];

					$previsao = $rstemp["CadPrevisao"];

					$titulo = $rstemp["CadTituloSite"];

					$tituloCurto = $rstemp["CadTituloCurto"];

					$titulosite = $rstemp["CadTituloSite"];

					$enderecosite = $rstemp["CadSite"];

					$skype = $rstemp["CadSkype"];

					$skin = $rstemp["CadSkin"];

					$imagemfundo = $rstemp["CadImagemFundo"];

					$corfundo = $rstemp["CadCorFundo"];

					$creci = $rstemp["CadCreci"];

					$news = $rstemp["CadNews"];

					$texto = $rstemp["CadTexto"];

					$topo = $rstemp["CadTopo"];

					$palavrasgoogle = $rstemp["CadPalavrasGoogle"];

					$descricao = $rstemp["CadDescricaoSite"];

					$localizacao = $rstemp["CadLocalizacao"];

					$chat = $rstemp["CadChat"];

					$convenio = $rstemp["CadConvenio"];

					$link_convenio = $rstemp["CadConvenioLink"];

					$corprincipal = "#ab936f;";

					$corsecundaria = "#ab936f";

					$corsocial = "#fff";

					$corsombracolorida = "#a2252c7d;";

					$corwhatsapp = "#4ddb82;";

					$CadLinkEndereco = $rstemp["CadEnderecoLink"];







					$detalhescadastro = $rstemp["CadDetalhesCadastro"];

					$codigogoogle = $rstemp["CadGoogleAnalytics"];

					

					$email_venda = $rstemp["CadEmailVenda"];

					$email_locacao = $rstemp["CadEmailLocacao"];

					

					$link_face = $rstemp["CadFace"];

					$link_instagram = $rstemp["CadInsta"];



					$num_fixo1 = $rstemp["CadTelefone"];

					$num_fixo2 = "";



					$link_num_fixo1 = "tel:".retiraAcentostel($num_fixo1);

					$link_num_fixo2 = "tel:".retiraAcentostel($num_fixo2);



					$num_celular = $rstemp["CadCelular"];

					$num_whatsapp_principal = $rstemp["CadWhatsapp"];

					$num_whatsapp_venda = $rstemp["CadWhatsappVenda"];

					$num_whatsapp_locacao = $rstemp["CadWhatsappLocacao"];

					$num_whatsapp_extra1 = "";

					$num_whatsapp_extra2 = "";



					$link_num_celular = "https://api.whatsapp.com/send?l=pt_br&phone=55".retiraAcentostel($num_celular);

					$link_num_whatsapp_principal = "https://api.whatsapp.com/send?l=pt_br&phone=55".retiraAcentostel($num_whatsapp_principal);

					$link_num_whatsapp_venda = "https://api.whatsapp.com/send?l=pt_br&phone=55".retiraAcentostel($num_whatsapp_venda);

					$link_num_whatsapp_locacao = "https://api.whatsapp.com/send?l=pt_br&phone=55".retiraAcentostel($num_whatsapp_locacao);

					$link_num_whatsapp_extra1 = "https://api.whatsapp.com/send?l=pt_br&phone=55".retiraAcentostel($num_whatsapp_extra1);

					$link_num_whatsapp_extra2 = "https://api.whatsapp.com/send?l=pt_br&phone=55".retiraAcentostel($num_whatsapp_extra2);























	mysqli_free_result($mysql); 

}





//Verifica imóveis de venda

$mysqli_tot_ven = mysqli_query($conecta,"SELECT ImoCodigo FROM timoveis, tcidades, tcategoria1, tcategoria3 where (ImoCadCodigo = '$usuario_codigo' or ImoCadCodigo = '97806') AND (CidCodigo = ImoCidCodigo) AND (Cat1Codigo = ImoCat1) AND (ImoCat1=1) AND (Cat3Codigo = ImoCat3) and (ImoLiberado = 1)");

$tot_imoveis_ven = mysqli_num_rows($mysqli_tot_ven);





//Verifica imóveis de locacao

$mysqli_tot_loc = mysqli_query($conecta,"SELECT ImoCodigo FROM timoveis, tcidades, tcategoria1, tcategoria3 where (ImoCadCodigo = '$usuario_codigo' or ImoCadCodigo = '97806') AND (CidCodigo = ImoCidCodigo) AND (Cat1Codigo = ImoCat1) AND (ImoCat1=2) AND (Cat3Codigo = ImoCat3) and (ImoLiberado = 1)");

$tot_imoveis_loc = mysqli_num_rows($mysqli_tot_loc);





function totalcatlot($loteamentotit, $usuario_codigo) {



			global $conecta;

	

$tot = 0;

$sql = "SELECT ImoCodigo FROM timoveis where (ImoCadCodigo = '$usuario_codigo') and (ImoStatus != '4') and (ImoLiberado = 1) and (ImoLoteamentoTitulo = '$loteamentotit')";



$mysqli_tot = mysqli_query($conecta,$sql);

$tot = mysqli_num_rows($mysqli_tot);

	

	return $tot;

	

mysqli_free_result($mysqli_tot); 	

	

}





function totalcat($cat1, $cat3, $usuario_codigo) {



			global $conecta;

	

$tot = 0;



if($cat1==1){

	$sql = "SELECT ImoCodigo FROM timoveis where (ImoCadCodigo = $usuario_codigo) AND (ImoCat1 = $cat1 or ImoCat1 = 3) AND (ImoCat3 = $cat3) AND (ImoLiberado = 1) and (ImoLoteamentoTitulo = '') and (ImoStatus <> 5) and (ImoLoteamento != 12722) and (ImoLoteamento != 12624)";

}else{

	

	$sql = "SELECT ImoCodigo FROM timoveis where (ImoCadCodigo = $usuario_codigo) AND (ImoCat1 = $cat1 or ImoCat1 = 3) AND (ImoCat3 = $cat3) AND (ImoLiberado = 1) and (ImoStatus <> 5) and (ImoLoteamento != 12722) and (ImoLoteamento != 12624)";

} 



$mysqli_tot = mysqli_query($conecta,$sql);

$tot = mysqli_num_rows($mysqli_tot);

	

	return $tot;

	

mysqli_free_result($mysqli_tot); 	

	

}





function totalcatlocacao($cat1, $cat3, $usuario_codigo) {



			global $conecta;

	

$tot_loc = 0;



if($cat1==1){

	$sql_loc = "SELECT ImoCodigo FROM timoveis where (ImoCadCodigo = $usuario_codigo) AND (ImoCat1 = $cat1) and (ImoCidCodigo='14255') AND (ImoCat3 = $cat3) AND (ImoLiberado = 1) and (ImoLoteamentoTitulo = '') and (ImoStatus <> 5) and (ImoLoteamento != 12722) and (ImoLoteamento != 12624)";

}else{

	

	$sql_loc = "SELECT ImoCodigo FROM timoveis where (ImoCadCodigo = $usuario_codigo) AND (ImoCat1 = $cat1 or ImoCat1 = 3) and (ImoCidCodigo!='14255') AND (ImoCat3 = $cat3) AND (ImoLiberado = 1)";

} 



$mysqli_tot_loc = mysqli_query($conecta,$sql_loc);

$tot_loc = mysqli_num_rows($mysqli_tot_loc);

	

	return $tot_loc;

	

mysqli_free_result($mysqli_tot_loc); 	

	

}





function totalcatorlando($cat1, $cat3, $usuario_codigo) {



			global $conecta;

	

$tot = 0;



if($cat1==1){

	$sql = "SELECT ImoCodigo FROM timoveis where (ImoCadCodigo = $usuario_codigo) AND (ImoCat1 = $cat1) and (ImoCidCodigo='14255') AND (ImoCat3 = $cat3) AND (ImoLiberado = 1) and (ImoLoteamentoTitulo = '') and (ImoStatus <> 5) and (ImoLoteamento != 12722) and (ImoLoteamento != 12624)";

}else{

	

	$sql = "SELECT ImoCodigo FROM timoveis where (ImoCadCodigo = $usuario_codigo) AND (ImoCat1 = $cat1) and (ImoCidCodigo='14255') AND (ImoCat3 = $cat3) AND (ImoLiberado = 1) and (ImoStatus <> 5) and (ImoLoteamento != 12722) and (ImoLoteamento != 12624)";

} 



$mysqli_tot = mysqli_query($conecta,$sql);

$tot = mysqli_num_rows($mysqli_tot);

	

	return $tot;

	

mysqli_free_result($mysqli_tot); 	

	

}



function totalcatPermuta($usuario_codigo) {

	

			global $conecta;



$tot = 0;

$sql = "SELECT ImoCodigo FROM timoveis where (ImoCadCodigo = $usuario_codigo) AND (ImoPermuta = 1) AND (ImoLiberado = 1)"; 



$mysqli_tot = mysqli_query($conecta,$sql);

$tot = mysqli_num_rows($mysqli_tot);

	if ($tot == 1) {

		return 0;

	} else {

	return $tot;

	}

mysqli_free_result($mysqli_tot); 	

	

}



function totalCasaAlto($usuario_codigo) {



			global $conecta;

	

$tot = 0;

$sql = "SELECT ImoCodigo FROM timoveis where (ImoCadCodigo = $usuario_codigo) AND (ImoPlanta = 1) AND (ImoLiberado = 1)"; 



$mysqli_tot = mysqli_query($conecta,$sql);

$tot = mysqli_num_rows($mysqli_tot);

	

	return $tot;

	

mysqli_free_result($mysqli_tot); 	

	

}



function totalcatAltopadrao($usuario_codigo) {



			global $conecta;

	

$tot = 0;

$sql = "SELECT ImoCodigo FROM timoveis where (ImoCadCodigo = $usuario_codigo) AND (ImoAltoPadrao = 1) AND (ImoLiberado = 1)"; 



$mysqli_tot = mysqli_query($conecta,$sql);

$tot = mysqli_num_rows($mysqli_tot);

	

	return $tot;

	

mysqli_free_result($mysqli_tot); 	

	

}



function totalcatPlanta($usuario_codigo) {



			global $conecta;

	

$tot = 0;

$sql = "SELECT ImoCodigo FROM timoveis where (ImoCadCodigo = '$usuario_codigo') and (ImoLoteamentoTitulo = 12722 or ImoLoteamentoTitulo = 12624 or ImoLoteamentoTitulo = 12782) and (ImoLiberado = 1)"; 



$mysqli_tot = mysqli_query($conecta,$sql);

$tot = mysqli_num_rows($mysqli_tot);

	if ($tot == 1) {

		return 0;

	} else {

	return $tot;

	}

mysqli_free_result($mysqli_tot); 	

	

}



$upload_imoveis = "https://includeimonov1.websiteseguro.com/upload/imoveis";

$upload_imoveis_ = "http://imonovsistemas.com.br";







function primeirafoto($imovelfoto) {



			global $conecta;



$tot = 0;

$sql_fot = "SELECT FotImoCodigo, FotCodigo, FotUrl FROM tfotosimoveis where (FotImoCodigo = '$imovelfoto') ORDER BY FotPosicao ASC, FotCodigo ASC"; 



$mysqli_fot = mysqli_query($conecta,$sql_fot) or print(mysqli_error());

$tot = mysqli_num_rows($mysqli_fot);

$rstemp = mysqli_fetch_assoc($mysqli_fot);

$fotourl = $rstemp["FotUrl"];



if ($tot > 0) {

	

	if ($fotourl<>'') { 

	

		return $fotourl;

		

	} else {

	

		return "https://includeimonov1.websiteseguro.com/upload/imoveis/"."g_".$rstemp["FotCodigo"].".jpg";

	

	}

	

} else {



	return $CadUrl."/images/foto-nao-encontrada.jpg";

	

}



mysqli_free_result($mysqli_fot); 



	

}









function segundafoto($imovelfoto) {



			global $conecta;



$tot = 0;

$sql_fot = "SELECT FotImoCodigo, FotCodigo, FotUrl FROM tfotosimoveis where (FotImoCodigo = '$imovelfoto') ORDER BY FotPosicao ASC, FotCodigo ASC"; 



$mysqli_fot = mysqli_query($conecta,$sql_fot) or print(mysqli_error());

$tot = mysqli_num_rows($mysqli_fot);

$rstemp = mysqli_fetch_assoc($mysqli_fot);

$rstemp = mysqli_fetch_assoc($mysqli_fot);

$fotourl = $rstemp["FotUrl"];



if ($tot > 0) {

	

	if ($fotourl<>'') { 

	

		return $fotourl;

		

	} else {

	

		return "https://includeimonov1.websiteseguro.com/upload/imoveis/"."g_".$rstemp["FotCodigo"].".jpg";

	

	}

	

} else {



	return $CadUrl."/images/foto-nao-encontrada.jpg";

	

}



mysqli_free_result($mysqli_fot); 



	

}





function fotocod($codfoto) {



			global $conecta;



$sql_fot = "SELECT FotImoCodigo, FotCodigo, FotUrl FROM tfotosimoveis where (FotCodigo = '$codfoto')"; 



$mysqli_fot = mysqli_query($conecta,$sql_fot) or print(mysqli_error());

$tot = mysqli_num_rows($mysqli_fot);

$rstemp = mysqli_fetch_assoc($mysqli_fot);

$fotourl = $rstemp["FotUrl"];





	

	if ($fotourl<>'') { 

	

		return $fotourl;

		

	} else {

	

		return "https://includeimonov1.websiteseguro.com/upload/imoveis/"."g_".$rstemp["FotCodigo"].".jpg";

	

	}

	mysqli_free_result($mysqli_fot); 



}



}





?>



  

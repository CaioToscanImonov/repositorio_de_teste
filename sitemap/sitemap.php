<?php 

header("Content-Type: application/xml; charset=UTF-8");

echo '<?xml version="1.0" encoding="UTF-8"?>';





function retira($string) {



$caracteres_sem_acento = array(

'Š'=>'S', 'š'=>'s', 'Ð'=>'Dj',''=>'Z', ''=>'z', 'À'=>'A', 'Á'=>'A', 'Â'=>'A', 'Ã'=>'A', 'Ä'=>'A', 'Å'=>'A', 'Æ'=>'A', 'Ç'=>'C', 'È'=>'E', 'É'=>'E', 'Ê'=>'E', 'Ë'=>'E', 'Ì'=>'I', 'Í'=>'I', 'Î'=>'I', 'Ï'=>'I', 'Ñ'=>'N', 'Ń'=>'N', 'Ò'=>'O', 'Ó'=>'O', 'Ô'=>'O', 'Õ'=>'O', 'Ö'=>'O', 'Ø'=>'O', 'Ù'=>'U', 'Ú'=>'U', 'Û'=>'U', 'Ü'=>'U', 'Ý'=>'Y', 'Þ'=>'B', 'ß'=>'Ss','à'=>'a', 'á'=>'a', 'â'=>'a', 'ã'=>'a', 'ä'=>'a', 'å'=>'a', 'æ'=>'a', 'ç'=>'c', 'è'=>'e', 'é'=>'e', 'ê'=>'e', 'ë'=>'e', 'ì'=>'i', 'í'=>'i', 'î'=>'i', 'ï'=>'i', 'ð'=>'o', 'ñ'=>'n', 'ń'=>'n', 'ò'=>'o', 'ó'=>'o', 'ô'=>'o', 'õ'=>'o', 'ö'=>'o', 'ø'=>'o', 'ù'=>'u', 'ú'=>'u', 'û'=>'u', 'ü'=>'u', 'ý'=>'y', 'ý'=>'y', 'þ'=>'b', 'ÿ'=>'y', 'ƒ'=>'f', 'ă'=>'a', 'î'=>'i', 'â'=>'a', 'ș'=>'s', 'ț'=>'t', 'Ă'=>'A', 'Î'=>'I', 'Â'=>'A', 'Ș'=>'S', ','=>'-', '.'=>'-', 'Ț'=>'T',

);

$final =  strtr($string, $caracteres_sem_acento);

$final = strtolower(str_replace(" ","-",$final));





return $final;

}











$conecta = mysqli_connect("mysql18.novon.com.br", "novon16", "nov372188", "novon14");





$usuario_codigo = "97811";

$sql = "SELECT * FROM tcadastro where (CadCodigo = '$usuario_codigo')"; 

$mysql = mysqli_query($conecta, $sql);

$rstemp = mysqli_fetch_assoc($mysql);

$tot = mysqli_num_rows($mysql);









if ($tot > 0) {

$CadUrl = $rstemp["CadUrl"];

}



     $sql_imoveis = "SELECT * FROM timoveis, tcidades, tcategoria1, tcategoria3 where (ImoCadCodigo = '$usuario_codigo') AND (CidCodigo = ImoCidCodigo) AND (Cat1Codigo = ImoCat1) AND (Cat3Codigo = ImoCat3) and (ImoLiberado = 1)";

            $mysqli_imoveis = mysqli_query($conecta,$sql_imoveis);  







?>



<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">



<url>

  <loc><?php echo $CadUrl;?></loc>

  <lastmod><?php echo date("Y-m-d")?>T<?php echo date("H:i")?>+00:00</lastmod>

  <priority>1.0</priority>

  <changefreq>monthly</changefreq>

</url>







<url>

  <loc><?php echo $CadUrl;?>/home</loc>

  <lastmod><?php echo date("Y-m-d")?>T<?php echo date("H:i")?>+00:00</lastmod>

  <changefreq>monthly</changefreq>

  <priority>0.90</priority>

</url>





<?php



                   



                  



        while($rstemp_imovel = mysqli_fetch_array($mysqli_imoveis)) {







                        $ImoCodigo = $rstemp_imovel["ImoCodigo"];

                        $url_Cat1 = utf8_encode($rstemp_imovel["Cat1Nome"]);

                        $ImoCat3 = utf8_encode($rstemp_imovel["ImoCat3"]);

                        $url_Cidade = utf8_encode($rstemp_imovel["CidCidade"]."-".utf8_encode($rstemp_imovel["CidEstado"]));

                        $ImoTitulo = utf8_encode($rstemp_imovel["ImoTitulo"]);

                        $ImoFotoDestaque = $rstemp_imovel["ImoFotoDestaque"];

                        $ImoSituacao = $rstemp_imovel["ImoSituacao"];

                        $Cat3DescricaoSingular =  utf8_encode($rstemp_imovel["Cat3DescricaoSingular"]);

                        $EnderecoImovel = $rstemp_imovel["ImoBairro"]." ".$rstemp_imovel["CidCidade"]." - ".$rstemp_imovel["CidEstado"];

                        $EnderecoImovelloc = $rstemp_imovel["ImoEndereco"]." ".$rstemp_imovel["CidCidade"]." - ".$rstemp_imovel["CidEstado"];

                        $ImoQuartos = $rstemp_imovel["ImoQuartos"];

                        $somacomodos = $rstemp_imovel["ImoQuartos"] + $rstemp_imovel["ImoSuite"];

                        $ImoSuite = $rstemp_imovel["ImoSuite"];

                        $ImoSuiteHidro = $rstemp_imovel["ImoQtdeSuiteHidro"];

                        $ImoBanheiros = $rstemp_imovel["ImoBanheiros"];

                        $ImoGaragem = $rstemp_imovel["ImoGaragemCoberta"] + $rstemp_imovel["ImoGaragemDescoberta"];

                        $ImoRef = $rstemp_imovel["ImoRef"];

                        $url_Bairro = utf8_encode($rstemp_imovel["ImoBairro"]);

            if($url_Bairro!="" && $url_Bairro!="0"){

              $url_Bairro = $url_Bairro;

            }else{

              $url_Bairro = "bairro";

            }









          $url_Titulo = $ImoTitulo;



          if($url_Titulo!="" && $url_Titulo!="0"){

            $url_Titulo_Mont = retira($url_Titulo);

          }else{

            $url_Titulo_Mont = retira($Cat3DescricaoSingular." para ".$url_Cat1);

          }



          $valor = "";    

          $valor_venda = $rstemp_imovel["ImoValor"];

          $valor_locacao = $rstemp_imovel["ImoValorLoc"];

          $ImoValorFic = $rstemp_imovel["ImoValorFic"];



          if ($valor_venda <>"" && $valor_venda <>"0") {

             $valor = $valor ." R$ ".number_format($valor_venda,2,",",".");

          }



          if ($valor_locacao <>"" && $valor_locacao <>"0") {

             $valor = $valor ." R$ ".number_format($valor_locacao,2,",",".");

          }

       





          $url_imovel = $CadUrl."/imovel/".retira($url_Cat1)."/".retira($Cat3DescricaoSingular)."/".retira($url_Cidade)."/".retira($url_Bairro)."/".$url_Titulo_Mont."/".retira($ImoCodigo);







?>



<url>

  <loc><?php echo $url_imovel; ?></loc>

  <lastmod><?php echo date("Y-m-d")?>T<?php echo date("H:i")?>+00:00</lastmod>

  <changefreq>monthly</changefreq>

  <priority>1.0</priority>

</url>



<?php } ?>



<url>

  <loc><?php echo $CadUrl;?>/quem-somos</loc>

  <lastmod><?php echo date("Y-m-d")?>T<?php echo date("H:i")?>+00:00</lastmod>

  <changefreq>monthly</changefreq>

  <priority>0.70</priority>

</url>

<url>

  <loc><?php echo $CadUrl;?>/promocoes</loc>

  <lastmod><?php echo date("Y-m-d")?>T<?php echo date("H:i")?>+00:00</lastmod>

  <changefreq>monthly</changefreq>

  <priority>0.90</priority>

</url>

<url>

  <loc><?php echo $CadUrl;?>/destaques</loc>

  <lastmod><?php echo date("Y-m-d")?>T<?php echo date("H:i")?>+00:00</lastmod>

  <changefreq>monthly</changefreq>

  <priority>0.90</priority>

</url>

<url>

  <loc><?php echo $CadUrl;?>/contato</loc>

  <lastmod><?php echo date("Y-m-d")?>T<?php echo date("H:i")?>+00:00</lastmod>

  <changefreq>monthly</changefreq>

  <priority>0.80</priority>

</url>

<url>

  <loc><?php echo $CadUrl;?>/simuladores</loc>

  <lastmod><?php echo date("Y-m-d")?>T<?php echo date("H:i")?>+00:00</lastmod>

  <changefreq>monthly</changefreq>

  <priority>0.80</priority>

</url>

<url>

  <loc><?php echo $CadUrl;?>/anuncie</loc>

  <lastmod><?php echo date("Y-m-d")?>T<?php echo date("H:i")?>+00:00</lastmod>

  <changefreq>monthly</changefreq>

  <priority>0.80</priority>

</url>

<url>

  <loc><?php echo $CadUrl;?>/encontrar</loc>

  <lastmod><?php echo date("Y-m-d")?>T<?php echo date("H:i")?>+00:00</lastmod>

  <changefreq>monthly</changefreq>

  <priority>0.80</priority>

</url>

<url>

  <loc><?php echo $CadUrl;?>/blog</loc>

  <lastmod><?php echo date("Y-m-d")?>T<?php echo date("H:i")?>+00:00</lastmod>

  <changefreq>monthly</changefreq>

  <priority>0.80</priority>

</url>



</urlset>
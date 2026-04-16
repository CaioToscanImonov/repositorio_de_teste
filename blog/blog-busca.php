<!DOCTYPE html>
<?php include "config.php"; ?>
<?php $pagina_atual = "Blog";


  
  $_SESSION['busca_realizada'] = "";
  if($_POST['pesquisa']!="" && $_POST['pesquisa']!="0" && $_POST['pesquisa']!=" "){   
    $_SESSION['busca_realizada'] = $_POST['pesquisa'];
  }
  
  //ajusta name categoria
  $categoria__ = $_GET["categoria"];
  
  if($categoria__=="imprensa"){
    $categoria__= "";
    $categoria__ = "Imprensa";
  }
  if($categoria__=="noticias"){
    $categoria__= "";
    $categoria__ = "Notícias";
  }
  if($categoria__=="arquitetura"){
    $categoria__= "";
    $categoria__ = "Arquitetura";
  }
  if($categoria__=="decoracao"){
    $categoria__= "";
    $categoria__ = "Decoração";
  }
  if($categoria__=="dicas"){
    $categoria__= "";
    $categoria__ = "Dicas";
  }
    if($categoria__=="economia"){
    $categoria__= "";
    $categoria__ = "Economia";
  }
    if($categoria__=="faca-voce-mesmo"){
    $categoria__= "";
    $categoria__ = "Faça Você Mesmo";
  }
    if($categoria__=="geral"){
    $categoria__= "";
    $categoria__ = "Geral";
  }
    if($categoria__=="loteamentos"){
    $categoria__= "";
    $categoria__ = "Loteamentos";
  }
    if($categoria__=="sustentabilidade"){
    $categoria__= "";
    $categoria__ = "Sustentabilidade";
  }
  

 ?>
<html data-wf-page="5f7df49e44aa15ae2642cf09" data-wf-site="5f5c1e1e5792554b5935f8be">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
  <meta name="url" content="https://<?php echo $enderecosite; ?>" />
  <meta name="keywords" content="<?php echo utf8_encode($palavrasgoogle); ?>" />
  <meta name="author" content="<?php echo(utf8_encode('Imonov - Sistemas e Sites Imobiliários www.imonov.com.br'));?>" />
  <meta name="company" content="Novon" />
  <meta name="revisit-after" content="10" />
  <link rev="made" href="mailto:<?php echo utf8_encode($email); ?>" />
  <meta name="title" content="<?php echo utf8_encode($pagina_atual)." - ".utf8_encode($titulo); ?>" />
  <meta name="description" content="<?php echo utf8_encode($descricao); ?>" />
  <title><?php echo utf8_encode($pagina_atual)." - ".utf8_encode($tituloCurto); ?></title>

  <meta property="og:site_name" content="http://<?php echo $enderecosite; ?>" />
  <meta property="og:title" content="<?php echo utf8_encode($pagina_atual)." - ".utf8_encode($titulo); ?>" />
  <meta property="og:type" content="website" />
  <meta property="og:url" content="https://<?php echo $_SERVER[HTTP_HOST].$_SERVER[REQUEST_URI]; ?>"/>
  <meta property="og:image" content="https://imonov51.hospedagemdesites.ws/images/imobiliaria.jpg"/>
  <meta property="og:description" content="<?php echo utf8_encode($descricao); ?>"/>

  <meta content="<?php echo utf8_encode($pagina_atual)." - ".utf8_encode($titulo); ?>" property="og:title">
  <meta content="width=device-width, initial-scale=1" name="viewport">
  <meta content="Webflow" name="generator">
  <link href="https://imonov51.hospedagemdesites.ws/css/normalize.css" rel="stylesheet" type="text/css">
  <link href="https://imonov51.hospedagemdesites.ws/css/components.css" rel="stylesheet" type="text/css">
  <link href="https://imonov51.hospedagemdesites.ws/css/modelosite1.css" rel="stylesheet" type="text/css">
  <script src="https://ajax.googleapis.com/ajax/libs/webfont/1.6.26/webfont.js" type="text/javascript"></script>
  <script type="text/javascript">WebFont.load({  google: {    families: ["DM Sans:regular,500,700"]  }});</script>
  <!-- [if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.min.js" type="text/javascript"></script><![endif] -->
  <script type="text/javascript">!function(o,c){var n=c.documentElement,t=" w-mod-";n.className+=t+"js",("ontouchstart"in o||o.DocumentTouch&&c instanceof DocumentTouch)&&(n.className+=t+"touch")}(window,document);</script>
  <link href="https://imonov51.hospedagemdesites.ws/images/favicon.png" rel="shortcut icon" type="image/x-icon">
  <link href="https://imonov51.hospedagemdesites.ws/images/webclip.png" rel="apple-touch-icon">
  <meta name="theme-color" content="#080e3b">
  <meta name="apple-mobile-web-app-status-bar-style" content="#080e3b">
  <meta name="format-detection" content="telephone=no">
  <style>
::-webkit-scrollbar {
  width: 0.25vw;
}
::-webkit-scrollbar-track { 
  border-radius: 0px;
  background-color: #fff;
}
::-webkit-scrollbar-thumb {
  background: #f58a35; 
  border-radius: 10px;
}
</style>

<!-- Facebook Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '277393046796018');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=277393046796018&ev=PageView&noscript=1"
/></noscript>
<!-- End Facebook Pixel Code -->

</head>
<body>

  <?php include "topo.php"; ?>

  <div class="content-section-2">
    <div class="container-2">
      <div class="title-wrap">
        <div class="title-line"></div>
        <h2 class="heading-7">Resultado de busca</h2>
      </div>
      <div class="w-layout-grid blog-grid">
        <div class="content-left">


          <?php
    
    $regpagina = 2;
    
    if (isset($_GET["p"])) {
      
      $p = $_GET["p"]*1;
      $limit = $p * $regpagina;
      $limit2 = $limit - $regpagina;
      
    } else {
      
      $p = 1;
      $limit = $regpagina;
      $limit2 = 0;
      
    }
    
    
    if($_SESSION['busca_realizada']!="" && $_SESSION['busca_realizada']!="0" && $_SESSION['busca_realizada']!=" "){
      
      $sql_noticias = "SELECT * FROM tnoticias where (NotCadCodigo = '$usuario_codigo') AND (NotLiberado = 1) AND ((NotCategoria like '%".$_SESSION['busca_realizada']."%') || (NotConteudo like '%".$_SESSION['busca_realizada']."%') || (NotResumo like '%".$_SESSION['busca_realizada']."%') || (NotTitulo like '%".$_SESSION['busca_realizada']."%')) LIMIT ".$limit2.", ".$regpagina;
      $mysqli_noticias = mysqli_query($conecta,$sql_noticias);
      
      
      
      $mysqli_tot = mysqli_query($conecta,"SELECT * FROM tnoticias where (NotCadCodigo = '$usuario_codigo') AND (NotLiberado = 1) AND ((NotCategoria like '%".$_SESSION['busca_realizada']."%') || (NotConteudo like '%".$_SESSION['busca_realizada']."%') || (NotResumo like '%".$_SESSION['busca_realizada']."%') || (NotTitulo like '%".$_SESSION['busca_realizada']."%'))");
      $tot_noticias = mysqli_num_rows($mysqli_tot);
      mysqli_free_result($mysqli_tot);
      $paginas = ceil($tot_noticias / $regpagina);

    }else{
      
      $sql_noticias = "SELECT * FROM tnoticias where (NotCadCodigo = '$usuario_codigo') AND (NotLiberado = 1) AND (NotCategoria='".$categoria__."') LIMIT ".$limit2.", ".$regpagina;
      $mysqli_noticias = mysqli_query($conecta,$sql_noticias);
      
      
      
      
      $mysqli_tot = mysqli_query($conecta,"SELECT * FROM tnoticias where (NotCadCodigo = '$usuario_codigo') AND (NotLiberado = 1) AND (NotCategoria='".$categoria__."')");
      $tot_noticias = mysqli_num_rows($mysqli_tot);
      mysqli_free_result($mysqli_tot);
      $paginas = ceil($tot_noticias / $regpagina);
    }

    
    ?>
        
        <?php while($rstemp_noticias = mysqli_fetch_array($mysqli_noticias)) {
      
      $titulo_not = $rstemp_noticias["NotTitulo"];
      
      $link_not_blog = "https://imonov51.hospedagemdesites.ws/blog/".retiraAcentos(strtolower(str_replace(" ","-",$titulo_not)))."/".$rstemp_noticias["NotCodigo"];
      $link_not_blog = str_replace(" ","-", $link_not_blog);
    ?>


          <a href="<?php echo $link_not_blog;?>" class="blog-item w-inline-block">
            <div class="blog-image-wrap"><img src="<?php echo $upload_imoveis_?>/upload/noticias/g_<?php echo $rstemp_noticias["NotCodigo"]?>.jpg" width="380" sizes="(max-width: 479px) 98vw, (max-width: 991px) 84vw, 45vw" alt="<?php echo $titulo_not;?>" class="blog-image"></div>
            <div class="blog-content">
              <h3 class="heading-h2"><?php echo $titulo_not;?></h3>
              <p class="paragraph-detials-medium"><?php echo $rstemp_noticias["NotResumo"]; ?></p>
            </div>
          </a>
        <?php } ?>  


          <div class="div-block-66">
            <div class="text-block-10"><?php echo(utf8_encode("Páginas"))?></div>
            <div class="div-block-67">

                <?php
          for ($i =1; $i <= $paginas; $i++) { 
          
            if ($p == $i) { 
              echo "<a class='button-2 w-button' href='https://imonov51.hospedagemdesites.ws/blog?p=".$i."'><strong>".$i."</strong></a>
                "; 
            } else {
              echo "<a class='button-2 w-button' href='https://imonov51.hospedagemdesites.ws/blog?p=".$i."'>".$i."</a>
                ";  
            }
          
          }
        ?>



            </div>
          </div>
        </div>



  <?php include "menublog.php"; ?>

      </div>
    </div>
  </div>

   <?php include "rodape.php"; ?>

  <script src="https://d3e54v103j8qbb.cloudfront.net/js/jquery-3.5.1.min.dc5e7f18c8.js?site=5f5c1e1e5792554b5935f8be" type="text/javascript" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
  <script src="https://imonov51.hospedagemdesites.ws/js/modelosite1.js" type="text/javascript"></script>
  <!-- [if lte IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/placeholders/3.0.2/placeholders.min.js"></script><![endif] -->
</body>
</html>

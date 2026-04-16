<!DOCTYPE html>
<?php include "config.php"; ?>
<?php 
    

  $ID_not_blog = $_GET["idblog"];
  $sql_not_individual = "SELECT * FROM tnoticias where (NotCadCodigo = '$usuario_codigo') AND (NotLiberado = 1) AND (NotCodigo=".$ID_not_blog.")";
  $mysqli_noticia = mysqli_query($conecta,$sql_not_individual);
  $rstemp_noticia = mysqli_fetch_array($mysqli_noticia);
  
  
  
  $titulo_noticia = $rstemp_noticia["NotTitulo"];
  $pagina_atual = $titulo_noticia;
  $url_foto_noticia = "https://includeimonov1.websiteseguro.com/upload/noticias/g_".$rstemp_noticia["NotCodigo"].".jpg";
  $descricao_noticia = $rstemp_noticia["NotResumo"];
  $conteudo_noticia = $rstemp_noticia["NotConteudo"];
  $fonte_noticia = $rstemp_noticia["NotFonte"];
  $dataNoticia = $rstemp_noticia["NotData"];
  $legenda_noticia = $rstemp_noticia["NotLegenda"];
  $url_atual = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
  $url_atual = str_replace(" ", "-", $url_atual);


?>
<html data-wf-page="5f7df49e44aa15ae2642cf09" data-wf-site="5f5c1e1e5792554b5935f8be">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
  <meta name="url" content="https://<?php echo $enderecosite; ?>" />
  <meta name="keywords" content="<?php echo utf8_encode($palavrasgoogle); ?>" />
  <meta name="author" content="Imonov - Sistemas e Sites ImobiliÃ¡rios www.imonov.com.br" />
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



  <div class="header-blog">
    <div class="hero-container">
      <h1 class="heading-h1"><?php echo utf8_encode($titulo_noticia); ?></h1>
      <div class="profile-block-header">
        <div>
          <div class="title-small-2 white"><?php echo(utf8_encode("Aplicar acessoria imobiliária")); ?></div>
          <div class="paragraph-detials-small white-50"><?php echo $dataNoticia ?></div>
        </div>
      </div>
    </div>
  </div>
  <div class="content-section-2">
    <div class="container-2 internalog">
      <div data-animation="slide" data-duration="500" data-infinite="1" class="slider-5 w-slider">
        <div class="w-slider-mask">
          <div class="slide-4 w-slide"><a href="#" class="lightbox-link-2 w-inline-block w-lightbox"><img src="<?php echo $url_foto_noticia ?>" loading="lazy" alt="" class="image-47"><script type="application/json" class="w-json">{
  "items": [
    {
      "type": "image",
      "_id": "5f85b4e36d27ab464bf66eb6",
      "fileName": "5f85b4e36d27ab464bf66eb6_Image 1.jpg",
      "origFileName": "<?php echo $url_foto_noticia ?>",
      "width": 760,
      "height": 620,
      "fileSize": 41282,
      "url": "<?php echo $url_foto_noticia ?>"
    }
  ],
  "group": "fotosblog"
}</script></a></div>
        </div>
        <div class="w-slider-arrow-left">
          <div class="w-icon-slider-left"></div>
        </div>
        <div class="w-slider-arrow-right">
          <div class="w-icon-slider-right"></div>
        </div>
        <div class="slide-nav-5 w-slider-nav w-round"></div>
      </div>
      <div class="w-layout-grid blog-grid">
        <div class="content-left">
          <div class="content-left_blog">
            <div class="paragraph-detials-large"><?php echo utf8_encode($conteudo_noticia); ?></div>
          </div>
          <div class="addthis_inline_share_toolbox"></div>
        </div>


    <?php include "menublog.php"; ?>


      </div>
    </div>
  </div>


 <?php include "rodape.php"; ?>

  <script src="https://d3e54v103j8qbb.cloudfront.net/js/jquery-3.5.1.min.dc5e7f18c8.js?site=5f5c1e1e5792554b5935f8be" type="text/javascript" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
  <script src="https://imonov51.hospedagemdesites.ws/js/modelosite1.js" type="text/javascript"></script>
     <script type="text/javascript" src="//s7.addthis.com/js/300/addthis_widget.js#pubid=ra-5c51a2abdc3d1b17"></script>

  <!-- [if lte IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/placeholders/3.0.2/placeholders.min.js"></script><![endif] -->
</body>
</html>

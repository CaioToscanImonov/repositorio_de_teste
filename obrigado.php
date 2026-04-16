<!DOCTYPE html>
<?php include "config.php"; ?>
<?php $pagina_atual = "Obrigado!"; ?>
<html data-wf-page="5f7df49e44aa15ae2642cf09" data-wf-site="5f5c1e1e5792554b5935f8be">
<head>
<?php echo $CadHead;?>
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
  <meta property="og:url" content="https://<?php echo $URL_ATUAL; ?>"/>
  <meta property="og:image" content="<?php echo $CadUrl;?>/images/imobiliaria.jpg"/>
  <meta property="og:description" content="<?php echo utf8_encode($descricao); ?>"/>

  <meta content="<?php echo utf8_encode($pagina_atual)." - ".utf8_encode($titulo); ?>" property="og:title">
  <meta content="width=device-width, initial-scale=1" name="viewport">
  <meta content="Webflow" name="generator">
  <link href="css/normalize.css" rel="stylesheet" type="text/css">
  <link href="css/components.css" rel="stylesheet" type="text/css">
  <link href="css/modelosite1.css" rel="stylesheet" type="text/css">
  <script src="https://ajax.googleapis.com/ajax/libs/webfont/1.6.26/webfont.js" type="text/javascript"></script>
  <script type="text/javascript">WebFont.load({  google: {    families: ["DM Sans:regular,500,700"]  }});</script>
  <!-- [if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.min.js" type="text/javascript"></script><![endif] -->
  <script type="text/javascript">!function(o,c){var n=c.documentElement,t=" w-mod-";n.className+=t+"js",("ontouchstart"in o||o.DocumentTouch&&c instanceof DocumentTouch)&&(n.className+=t+"touch")}(window,document);</script>
  <link href="images/favicon.png" rel="shortcut icon" type="image/x-icon">
  <link href="images/webclip.png" rel="apple-touch-icon">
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
  background: #ab936f; 
  border-radius: 10px;
}
</style>

</head>
<body>
<!-- Google tag (gtag.js) event - delayed navigation helper -->

<script>

  // Helper function to delay opening a URL until a gtag event is sent.

  // Call it in response to an action that should navigate to a URL.

  function gtagSendEvent(url) {

    var callback = function () {

      if (typeof url === 'string') {

        window.location = url;

      }

    };

    gtag('event', 'conversion_event_submit_lead_form', {

      'event_callback': callback,

      'event_timeout': 2000,

      // <event_parameters>

    });

    return false;

  }

</script>

<?php echo $CadBody;?>

<?php include "topo.php"; ?>

  <div class="property-section">
    <div class="container">
      <div class="title-wrap">
        <div class="title-line" style="max-width: 100%"></div>
        <h2 class="heading-8" style="text-align: center;">Obrigado por entrar em contato conosco!</h2>
        <a href="<?php echo $CadUrl;?>/" class="button-submit w-button" style="width: 200px; margin: auto; margin-top: 50px;">Voltar para o site</a>
      </div>
    </div>
  </div>


  <?php include "rodape.php"; ?>

  <script src="https://d3e54v103j8qbb.cloudfront.net/js/jquery-3.5.1.min.dc5e7f18c8.js?site=5f5c1e1e5792554b5935f8be" type="text/javascript" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
  <script src="js/modelosite1.js" type="text/javascript"></script>
  <!-- [if lte IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/placeholders/3.0.2/placeholders.min.js"></script><![endif] -->
<?php echo $CadFooter;?>
</body>
</html>
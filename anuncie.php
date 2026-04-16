<!DOCTYPE html>
<?php include "config.php"; ?>
<?php $pagina_atual = "Anuncie"; ?>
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
        <div class="title-line"></div>
        <h2 class="heading-13"><?php echo(utf8_encode("Anuncie seu imóvel conosco")); ?></h2>
        <div class="div-block-58">
          <div class="div-block-2">
            <a  target="_blank" href="<?php echo $link_num_celular; ?>&text=Mensagem do site: Quero anunciar!" class="avatar-base w-inline-block">
              <div class="avatar-wrap"><img src="images/whatsapp.png" loading="lazy" sizes="(max-width: 479px) 11vw, 55px" srcset="images/whatsapp-p-500.png 500w, images/whatsapp.png 512w" alt=""></div>
              <div>
                <div class="agent-name">Chamar pelo WhatApp!</div>
                <div class="agent-link">Chamar agora!</div>
              </div>
            </a>
            <div class="text-block-4"><?php echo(utf8_encode("Preencha o formulário abaixo com os seus dados e os dados do imóvel que, em breve, o departamento responsável irá atendê-lo.")); ?><br></div>
            <div class="w-form">
                <form id="email-form" name="email-form" method="post" action="<?php echo $CadUrl;?>/email-anuncie.php" data-name="Email Form">

                <input  pattern="^[a-zA-ZÃ-ãÊ-êÁ-áÀ-àÉ-éÓ-óÔ-ôÕ-õ]+\s?[a-zA-ZÃ-ãÊ-êÁ-áÀ-àÉ-éÓ-óÔ-ôÕ-õ]+\s?[a-zA-ZÃ-ãÊ-êÁ-áÀ-àÉ-éÓ-óÔ-ôÕ-õ]+\s?[a-zA-ZÃ-ãÊ-êÁ-áÀ-àÉ-éÓ-óÔ-ôÕ-õ]+\s?[a-zA-ZÃ-ãÊ-êÁ-áÀ-àÉ-éÓ-óÔ-ôÕ-õ]+\s?[a-zA-ZÃ-ãÊ-êÁ-áÀ-àÉ-éÓ-óÔ-ôÕ-õ]+$"type="text" class="text-field w-input" data-name="Nome:" id="Nome" maxlength="256" placeholder="Nome" name="nome"  required>

                <input pattern="[0-9]+" type="tel" class="text-field w-input" name="telefone" placeholder="Telefone  / Whatsapp" id="Phone" required="">

                <input type="email" class="text-field w-input" maxlength="256" name="email"  data-name="Email" placeholder="Email" id="Email" required="">

                <textarea placeholder="<?php echo(utf8_encode('Descreva o seu imóvel')); ?>" maxlength="5000" id="Message" name="obs" data-name="Message" required="" class="text-field-large w-input"></textarea>

                <div class="text-block-4">Ex: Casa com 2 quartos, 2 salas, 1 cozinha, 3 banheiros, etc;<br></div>
                <input type="submit" value="Enviar" class="button-submit w-button">
              </form>
              <div class="w-form-done">
                <div>Thank you! Your submission has been received!</div>
              </div>
              <div class="w-form-fail">
                <div>Oops! Something went wrong while submitting the form.</div>
              </div>
            </div>
          </div>
        </div>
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
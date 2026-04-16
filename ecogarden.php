<!DOCTYPE html>
<?php include "config.php";  ?>

<!--  This site was created in Webflow. https://www.webflow.com  -->
<!--  Last Published: Thu Apr 11 2024 12:36:51 GMT+0000 (Coordinated Universal Time)  -->
<html data-wf-page="65b967e93ef49277ec3b244b" data-wf-site="65b967e93ef49277ec3b2437">
<head>
  <meta charset="utf-8">
  <title>Condomínio EcoGarden</title>
  <meta content="width=device-width, initial-scale=1" name="viewport">
  <meta content="Webflow" name="generator">
  <link href="https://imonov51.hospedagemdesites.ws/lp/css/normalize.css" rel="stylesheet" type="text/css">
  <link href="https://imonov51.hospedagemdesites.ws/lp/css/webflow.css" rel="stylesheet" type="text/css">
  <link href="https://imonov51.hospedagemdesites.ws/css/jquery.fancybox.min.css" rel="stylesheet" type="text/css">
  <link href="<?php echo $CadUrl;?>/lp/css/imoveis.css" rel="stylesheet" type="text/css">


  <link href="https://imonov51.hospedagemdesites.ws/lp/css/inomov---lp-1.webflow.css" rel="stylesheet" type="text/css">

  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin="anonymous">
  <script src="https://ajax.googleapis.com/ajax/libs/webfont/1.6.26/webfont.js" type="text/javascript"></script>
  <script type="text/javascript">WebFont.load({  google: {    families: ["Montserrat:100,100italic,200,200italic,300,300italic,400,400italic,500,500italic,600,600italic,700,700italic,800,800italic,900,900italic"]  }});</script>
  <script type="text/javascript">!function(o,c){var n=c.documentElement,t=" w-mod-";n.className+=t+"js",("ontouchstart"in o||o.DocumentTouch&&c instanceof DocumentTouch)&&(n.className+=t+"touch")}(window,document);</script>
<link href="<?php echo $CadUrl;?>/images/favicon.png" rel="shortcut icon" type="image/x-icon">
  <link href="<?php echo $CadUrl;?>/images/webclip.png" rel="apple-touch-icon">
  <link href="https://imonov51.hospedagemdesites.ws/lp/images/logolp2.png" rel="shortcut icon" type="image/x-icon">
  <link href="https://imonov51.hospedagemdesites.ws/lp/images/logolp2.png" rel="apple-touch-icon">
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

  <div style="display: none;"><?php include "topo.php";?></div>
  <header class="topo">
    <div class="limite">
      <div data-animation="default" data-collapse="medium" data-duration="400" data-easing="ease" data-easing2="ease" role="banner" class="navbar w-nav">
        <a href="#" class="logo w-nav-brand"><img src="https://imonov51.hospedagemdesites.ws/lp/images/logolp.png" loading="lazy" width="160" alt=""></a>
        <nav role="navigation" class="nav-menu w-nav-menu">
          <a href="#topo" class="lk w-nav-link">INÍCIO</a>
          <a href="#sobre" class="lk w-nav-link">SOBRE</a>
          <a href="#fotos-edificio" class="lk w-nav-link">GALERIA</a>
          <a href="#plantas" class="lk w-nav-link">PLANTAS</a>
          <a href="#agendar" class="lk w-nav-link">CONTATO</a>
          <a href="#agendar" class="bt bt-agenda w-button">AGENDE UMA VISITA</a>
        </nav>
        <div class="menu-button w-nav-button">
          <div class="w-icon-nav-menu"></div>
        </div>
      </div>
    </div>
  </header>

  <div id="topo" class="topo-destaque">
    <div class="limite">
      <div class="w-row">
        <div class="col-reset w-col w-col-7 w-col-stack">
          <h1 class="t-principal">Chegou a hora de Realizar seu sonho!</h1>
          <div class="form-captura w-form">
            <form id="email-form" name="email-form" method="post" action="<?php echo $CadUrl;?>/email-tel.php" data-name="Email Form"><label for="email" class="label">Interessado? Deixei seu número e entramos em contato com você</label>
              <div class="cont-campo">
                <input class="imput-email w-input" maxlength="256" name="telefone1" data-name="telefone1" placeholder="Seu melhor número" type="telefone1" id="telefone1">
                <input type="submit" data-wait="Please wait..." class="bt-enviar-email w-button" value="Enviar">
              </div>
            </form>
            <div class="w-form-done">
              <div>Thank you! Your submission has been received!</div>
            </div>
            <div class="w-form-fail">
              <div>Oops! Something went wrong while submitting the form.</div>
            </div>
          </div>
        </div>
        <div class="col-reset w-col w-col-5 w-col-stack"></div>
      </div>
    </div>

  </div>
  <main class="conteudo">
    <section id="ancora" class="secao secao_1">
      <div class="limite">
        <div class="w-row">
          <div class="col-destaques w-col w-col-4 w-col-stack">
            <h2 class="t-2 z-index">Qualidade e segurança</h2>
            <div class="tx-resumo-destaque">O edifício Residencial PANDORA oferece moradia com qualidade ou investimento com certeza de retorno e valorização.</div><img src="https://imonov51.hospedagemdesites.ws/lp/images/Grupo-16361.png" loading="lazy" alt="" class="ico-destaque">
          </div>
          <div class="col-destaques w-col w-col-4 w-col-stack">
            <h2 class="t-2 z-index">Localização privilegiada</h2>
            <div class="tx-resumo-destaque">Localiza-se próximo a Instituição CRESOL  Baser, Supermercado Industrial, Unipar, Lago Boa vista, Posto de Saúde, Justiça Federal, OAB, Escola Municipal.</div><img src="https://imonov51.hospedagemdesites.ws/lp/images/Grupo-16365.png" loading="lazy" alt="" class="ico-destaque">
          </div>
          <div class="col-destaques uti w-col w-col-4 w-col-stack">
            <h2 class="t-2 z-index">Pagamento facilitado</h2>
            <div class="tx-resumo-destaque">Oferecemos opção de pagamento diretamente com a Incorporadora, com condições que podem ser adaptadas às suas necessidades.</div><img src="https://imonov51.hospedagemdesites.ws/lp/images/Grupo-16367.png" loading="lazy" alt="" class="ico-destaque">
          </div>
        </div>
        <div class="box-chamada-bt">
          <div>Ficou interessado? Faça sua reserva e agende uma reunião com nossos corretores.</div>
          <div class="linha"></div>
          <a href="#agendar" class="bt2 bt-margin-top w-button">Entrar em contato</a>
        </div>
      </div>
    </section>
    <section class="secao s-2">
      <div class="limite img-fundo">
        <div class="columns-2 w-row">
          <div class="col-reset w-col w-col-6 w-col-stack">
            <h2 class="t-secoes">Arquitetura e Design</h2>
          </div>
          <div class="col-info-plantas w-col w-col-6 w-col-stack">
            <p class="resumo-plantas v0">Para quem busca conforto e privacidade, o Residencial Pandora é a melhor escolha!</p>
            <p class="dest-itens">
              <a href="#fotos-edificio" class="lk-dest">GALERIA</a> / <a href="#plantas" class="lk-dest-2">PLANTAS</a> / <a href="#agendar  " class="lk-dest-3">CONTATO</a>
            </p>
          </div>
        </div>
        <div class="col-ajuste w-row">
          <div class="col-reset w-col w-col-6 w-col-stack">
            <div class="box-img-arq"><img src="https://imonov51.hospedagemdesites.ws/lp/images/Pandora 01.jpg" loading="lazy" alt="" class="image-2">
              <div class="blur"></div>
            </div>
            <div class="box-img-arq"><img src="https://imonov51.hospedagemdesites.ws/lp/images/Pandora 02.jpg" loading="lazy" alt="" class="image-2">
              <div class="blur"></div>
            </div>
          </div>
          <div class="col-reset w-clearfix w-col w-col-6 w-col-stack">
            <div class="box-img-arq d">
              <h2 class="t-secoes t-destacado">Moderno<br>&amp; Elegante</h2>
              <div class="tx-resumo">PENSADO NOS MINIMOS DETALHES, QUALIDADE EM PRIMEIRO LUGAR</div>
              <div class="blur"></div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="secao secao_2">
      <div class="limite">
        <div class="coluna-etapas w-row">
          <div class="col-etapa w-col w-col-3 w-col-medium-6 w-col-small-6"><img src="https://imonov51.hospedagemdesites.ws/lp/images/etapa-verificado.svg" loading="lazy" alt="" class="img-etapa">
            <div class="info-etapa">
              <div class="t-tag">ESTAGIO 1</div>
              <h2 class="t-2 t-etapa">Lançamento</h2>
              <div class="t-status">Completo</div>
            </div>
          </div>
          <div class="col-etapa w-col w-col-3 w-col-medium-6 w-col-small-6"><img src="https://imonov51.hospedagemdesites.ws/lp/images/etapa-verificado.svg" loading="lazy" alt="" class="img-etapa">
            <div class="info-etapa">
              <div class="t-tag">ESTAGIO 2</div>
              <h2 class="t-2 t-etapa">Construção</h2>
              <div class="t-status">Início 2024</div>
            </div>
          </div>

          <div class="col-etapa etapa-final w-col w-col-3 w-col-medium-6 w-col-small-6"><img src="https://imonov51.hospedagemdesites.ws/lp/images/etapa-abeto.svg" loading="lazy" alt="" class="img-etapa">
            <div class="info-etapa">
              <div class="t-tag">ESTAGIO 3</div>
              <h2 class="t-2 t-etapa">Entrega</h2>
              <div class="t-status">Em breve</div>
            </div>
          </div>
        </div>
        <a href="https://imonov51.hospedagemdesites.ws/ecogarden#agendar" class="bt w-button">Previsão de entrega 2027</a>
      </div>
    </section>

    <section id="sobre" class="secao s-projeto">
      <div class="limite">
        <div class="col-relative w-row">
          <div class="col-reset w-clearfix w-col w-col-6 w-col-stack"><img src="https://imonov51.hospedagemdesites.ws/lp/images/Building-05-2.png" loading="lazy" sizes="(max-width: 991px) 90vw, 587px" srcset="images/Building-05-2-p-500.png 500w, images/Building-05-2.png 587w" alt="" class="image"></div>
          <div class="col-info-plantas v2 w-col w-col-6 w-col-stack">
            <h2 class="t-secoes">Sobre o projeto</h2>
            <p class="resumo-plantas">
Localização estratégica <br>
Dois apartamentos por andar  <br>
Apartamentos de 2 e 3 quartos com opção de 1 e 2 vagas de garagem. <br> <br>

Para morar com qualidade ou investir com certeza de retorno e valorização.</p>
           


   
            <a href="#agendar" class="bt2 w-button" style="margin-bottom: 20px;">Entrar em contato</a>
          </div>
        </div>
      </div>
      <div class="recorte-layout v2"></div>
      <div class="limite limite-img"></div>
    </section>
    <section id="fotos-edificio" class="secao s-fotos">
      <div class="limite">
        <h2 class="t-secoes">Fotos do Edifício</h2>
      </div>
      <div data-delay="4000" data-animation="slide" class="slider w-slider" data-autoplay="false" data-easing="ease" data-hide-arrows="false" data-disable-swipe="false" data-autoplay-limit="0" data-nav-spacing="3" data-duration="500" data-infinite="true">
        <div class="w-slider-mask">
        
        <div class="fotos-edificios w-slide"><img src="https://imonov51.hospedagemdesites.ws/lp/images/Pandora01.jpg" loading="lazy" alt="" class="img-slider">  
        </div>

        <div class="fotos-edificios w-slide"><img src="https://imonov51.hospedagemdesites.ws/lp/images/Pandora02.jpg" loading="lazy" alt="" class="img-slider">
        </div>

        <div class="fotos-edificios w-slide"><img src="https://imonov51.hospedagemdesites.ws/lp/images/Pandora03.jpg" loading="lazy" alt="" class="img-slider">
        </div>

        <div class="fotos-edificios w-slide"><img src="https://imonov51.hospedagemdesites.ws/lp/images/Pandora04.jpg" loading="lazy" alt="" class="img-slider">
        </div>

        <div class="fotos-edificios w-slide"><img src="https://imonov51.hospedagemdesites.ws/lp/images/Pandora05.jpg" loading="lazy" alt="" class="img-slider">
        </div>

        <div class="fotos-edificios w-slide"><img src="https://imonov51.hospedagemdesites.ws/lp/images/Pandora06.jpg" loading="lazy" alt="" class="img-slider">
        </div>
   <!--        <a href="https://imonov51.hospedagemdesites.ws/lp/images/Pandora01.jpg" data-fancybox="gallery1" class="lightbox-link w-inline-block-1">
          <div class="fotos-edificios w-slide"><script type="application/json" class="w-json">{
  "items": [
    {
      "type": "image",
      "_id": "5e8f631d777a40245f48aec7",
      "fileName": "https://imonov51.hospedagemdesites.ws/lp/images/Pandora01.jpg",
      "origFileName": "https://imonov51.hospedagemdesites.ws/lp/images/Pandora01.jpg",
      "width": "2512",
      "height": "1670",
      "fileSize":"637781",
      "url": "https://imonov51.hospedagemdesites.ws/lp/images/Pandora01.jpg"
    }
  ],
  "group": "fotos imovel"
}</script></div></a>
 <a href="https://imonov51.hospedagemdesites.ws/lp/images/Pandora02.jpg" data-fancybox="gallery1" class="lightbox-link w-inline-block-1">
          <div class="fotos-edificios w-slide"><script type="application/json" class="w-json">{
  "items": [
    {
      "type": "image",
      "_id": "5e8f631d777a40245f48aec7",
      "fileName": "https://imonov51.hospedagemdesites.ws/lp/images/Pandora02.jpg",
      "origFileName": "https://imonov51.hospedagemdesites.ws/lp/images/Pandora02.jpg",
      "width": "2512",
      "height": "1670",
      "fileSize":"637781",
      "url": "https://imonov51.hospedagemdesites.ws/lp/images/Pandora02.jpg"
    }
  ],
  "group": "fotos imovel"
}</script></div></a> <a href="https://imonov51.hospedagemdesites.ws/lp/images/Pandora03.jpg" data-fancybox="gallery1" class="lightbox-link w-inline-block-1">
          <div class="fotos-edificios w-slide"><script type="application/json" class="w-json">{
  "items": [
    {
      "type": "image",
      "_id": "5e8f631d777a40245f48aec7",
      "fileName": "https://imonov51.hospedagemdesites.ws/lp/images/Pandora03.jpg",
      "origFileName": "https://imonov51.hospedagemdesites.ws/lp/images/Pandora03.jpg",
      "width": "2512",
      "height": "1670",
      "fileSize":"637781",
      "url": "https://imonov51.hospedagemdesites.ws/lp/images/Pandora03.jpg"
    }
  ],
  "group": "fotos imovel"
}</script></div></a> <a href="https://imonov51.hospedagemdesites.ws/lp/images/Pandora04.jpg" data-fancybox="gallery1" class="lightbox-link w-inline-block-1">
          <div class="fotos-edificios w-slide"><script type="application/json" class="w-json">{
  "items": [
    {
      "type": "image",
      "_id": "5e8f631d777a40245f48aec7",
      "fileName": "https://imonov51.hospedagemdesites.ws/lp/images/Pandora04.jpg",
      "origFileName": "https://imonov51.hospedagemdesites.ws/lp/images/Pandora04.jpg",
      "width": "2512",
      "height": "1670",
      "fileSize":"637781",
      "url": "https://imonov51.hospedagemdesites.ws/lp/images/Pandora04.jpg"
    }
  ],
  "group": "fotos imovel"
}</script></div></a> <a href="https://imonov51.hospedagemdesites.ws/lp/images/Pandora05.jpg" data-fancybox="gallery1" class="lightbox-link w-inline-block-1">
          <div class="fotos-edificios w-slide"><script type="application/json" class="w-json">{
  "items": [
    {
      "type": "image",
      "_id": "5e8f631d777a40245f48aec7",
      "fileName": "https://imonov51.hospedagemdesites.ws/lp/images/Pandora05.jpg",
      "origFileName": "https://imonov51.hospedagemdesites.ws/lp/images/Pandora05.jpg",
      "width": "2512",
      "height": "1670",
      "fileSize":"637781",
      "url": "https://imonov51.hospedagemdesites.ws/lp/images/Pandora05.jpg"
    }
  ],
  "group": "fotos imovel"
}</script></div></a> <a href="https://imonov51.hospedagemdesites.ws/lp/images/Pandora06.jpg" data-fancybox="gallery1" class="lightbox-link w-inline-block-1">
          <div class="fotos-edificios w-slide"><script type="application/json" class="w-json">{
  "items": [
    {
      "type": "image",
      "_id": "5e8f631d777a40245f48aec7",
      "fileName": "https://imonov51.hospedagemdesites.ws/lp/images/Pandora06.jpg",
      "origFileName": "https://imonov51.hospedagemdesites.ws/lp/images/Pandora06.jpg",
      "width": "2512",
      "height": "1670",
      "fileSize":"637781",
      "url": "https://imonov51.hospedagemdesites.ws/lp/images/Pandora06.jpg"
    }
  ],
  "group": "fotos imovel"
}</script></div></a> -->

        </div>
        <div class="seta-slider w-slider-arrow-left">
          <div class="icon w-icon-slider-left"></div>
        </div>
        <div class="seta-slider right w-slider-arrow-right">
          <div class="icon-2 w-icon-slider-right"></div>
        </div>
        <div class="slide-nav w-slider-nav w-round w-num"></div>
      </div>
    </section>
    <section class="secao secao_6">
      <div class="limite">
        <div class="w-row">
          <div class="col-box-chamada w-col w-col-10 w-col-stack">
            <h2 class="t-secoes t-chamada">Edifício Pandora através de uma experiencia única</h2>
            <a href="#agendar" class="bt2 bt-margin-top w-button">Entrar em contato</a>
          </div>
          <div class="col-reset w-col w-col-2 w-col-stack"></div>
        </div>
      </div>
    </section>
    <section id="plantas" class="secao secao_7">
      <div class="limite z-index">
        <h2 class="t-secoes t-cor cor-branco">Opções de Planta</h2>
        <div class="col-plantas w-row">
          <div class="col-reset w-col w-col-6 w-col-stack">
            <div data-delay="4000" data-animation="slide" class="slider-plantas w-slider" data-autoplay="false" data-easing="ease" data-hide-arrows="false" data-disable-swipe="false" data-autoplay-limit="0" data-nav-spacing="3" data-duration="500" data-infinite="true">
              <div class="mask-2 w-slider-mask">
                <div class="img-plantas w-slide"><img src="https://imonov51.hospedagemdesites.ws/lp/images/modern-bright-interiors-3d-rendering-illustration.png" loading="lazy" alt="" class="img-slider">
                  <div class="tx-qtd-slider">01</div>
                </div>
                <div class="img-plantas w-slide"><img src="https://imonov51.hospedagemdesites.ws/lp/images/modern-bright-interiors-3d-rendering-illustration2.png" loading="lazy" alt="" class="img-slider">
                  <div class="tx-qtd-slider">02</div>
                </div>
   
        
              </div>
              <div class="seta-slider s-plantas w-slider-arrow-left">
                <div class="icon-3 w-icon-slider-left"></div>
              </div>
              <div class="seta-slider right s-plantas-s w-slider-arrow-right">
                <div class="icon-4 w-icon-slider-right"></div>
              </div>
              <div class="slide-nav-2 w-slider-nav w-round w-num"></div>
            </div>
          </div>
          <div class="col-info-plantas w-col w-col-6 w-col-stack" style="padding: 0 0 0 100px;">
            <h2 class="t-2 z-index">Detalhes da Planta</h2>
            <p class="resumo-plantas">Um edifício exclusivamente Residencial,
possui 06 pavimentos, apenas 02 apartamentos
por andar, garagem coberta e elevador, com opção de 01 ou 02 vagas de garagem.</p>
<p style="margin-bottom:0px;"><b>Dois modelos de apartamento:</b></p>
<p style="margin-bottom:0px;"><img src="https://imonov51.hospedagemdesites.ws/lp/images/next.png"style="height: 15px;margin-right: 5px;">01 suíte e 02 quartos - 128,00m2 (área privativa, com acabamento)</p>
<p style="margin-bottom:0px;"><img src="https://imonov51.hospedagemdesites.ws/lp/images/next.png"style="height: 15px;margin-right: 5px;">01 suíte e 01 quarto - 108,00m2 (área privativa, com acabamento)</p>
            <div class="box-itens-plantas">

             
            </div>
            <p class="resumo-plantas">Ficou interessado? Faça sua reserva e agende uma reunião com nossos corretores.</p>
            <a href="#agendar" class="bt2 w-button">Entrar em contato</a>
          </div>
        </div>
      </div>
      <div class="recorte-layout"></div>
    </section>
    <section class="property-section">
     <h2 class="t-secoes t-cor" style="text-align: center; margin-bottom: 10px; margin-top: 50px;">Alguns imóveis no EcoGarden</h2>
      <div class="div-block-57">


        

                  <?php


                  $sql_imoveis = "SELECT * FROM timoveis, tcategoria1, tcategoria3, tcidades where (ImoCadCodigo = '$usuario_codigo') and (ImoCat1 = 1) and (ImoCidCodigo = CidCodigo) and (Cat1Codigo = ImoCat1)  and (ImoCat3 = Cat3Codigo) and (ImoLoteamentoTitulo = 'Ecogarden Residence - Cond.') and (ImoLiberado = 1 AND ImoSituacao<>'I') order by rand() LIMIT 6";
                  $mysqli_imoveis = mysqli_query($conecta,$sql_imoveis);     
                  $ImoSuite = 0;


                  while($rstemp_imovel = mysqli_fetch_array($mysqli_imoveis)) {

                        $ImoCodigo = $rstemp_imovel["ImoCodigo"];
                        $url_Cat1 = $rstemp_imovel["Cat1Nome"];
                        $ImoCat3 = $rstemp_imovel["ImoCat3"];
                        $url_Cidade = $rstemp_imovel["CidCidade"]."-".$rstemp_imovel["CidEstado"];
                        $ImoTitulo = $rstemp_imovel["ImoTitulo"];
                        $ImoSituacao = $rstemp_imovel["ImoSituacao"];
                        $titulo1 = $rstemp_imovel["ImoTitulo"];
                        $titulo2 = $rstemp_imovel["ImoDescricao2"];
                        $ImoFotoDestaque = $rstemp_imovel["ImoFotoDestaque"];
                        $Cat3DescricaoSingular =  $rstemp_imovel["Cat3DescricaoSingular"];
                        $EnderecoImovel = $rstemp_imovel["ImoBairro"]." ".$rstemp_imovel["CidCidade"]." - ".$rstemp_imovel["CidEstado"];
                        $EnderecoImovelloc = $rstemp_imovel["ImoEndereco"]." ".$rstemp_imovel["CidCidade"]." - ".$rstemp_imovel["CidEstado"];
                        $ImoQuartos = $rstemp_imovel["ImoQuartos"];
                        $ImoSuite = $rstemp_imovel["ImoSuite"];
                        $ImoSuite = $rstemp_imovel["ImoSuite"];
                        $ImoSuiteHidro = $rstemp_imovel["ImoQtdeSuiteHidro"];
                        $ImoBanheiros = $rstemp_imovel["ImoBanheiros"];
                        $ImoGaragem = $rstemp_imovel["ImoGaragemCoberta"] + $rstemp_imovel["ImoGaragemDescoberta"];
                        $ImoRef = $rstemp_imovel["ImoRef"];
                        $url_Bairro = $rstemp_imovel["ImoBairro"];
                          if($url_Bairro!="" && $url_Bairro!="0"){
                            $url_Bairro = $url_Bairro;
                          }else{
                            $url_Bairro = "bairro";
                          }
                        $url_Titulo = $ImoTitulo;

                        if($url_Titulo!="" && $url_Titulo!="0"){
                          $url_Titulo_Mont = retiraAcentos($url_Titulo);
                        }else{
                          $url_Titulo_Mont = retiraAcentos($Cat3DescricaoSingular." para ".$url_Cat1);
                        }

                        $valor = "";
                        $valor_venda = "";
                        $valor_locacao = "";                        
                        $valor_venda = $rstemp_imovel["ImoValor"];
                        $valor_locacao = $rstemp_imovel["ImoValorLoc"];
                        $ImoValorFic = $rstemp_imovel["ImoValorFic"];
                        if (($valor_venda <> '') && ($valor_venda <> '0')) { 
                          $valor = " R$ ".number_format($valor_venda,2,",",".");
                        }else{
                          if (($valor_locacao <> '') && ($valor_locacao <> '0')) { 
                            $valor = " R$ ".number_format($valor_locacao,2,",",".");
                          }
                        }
                        
                        
                        if (($ImoFotoDestaque != '') && ($ImoFotoDestaque != '0')) {
                          $dest = fotocod($ImoFotoDestaque);                        
                        }else{                          
                          $dest = primeirafoto($ImoCodigo);
                        }

                        $url_imovel = $CadUrl."/imovel/".retiraAcentos($url_Cat1)."/".retiraAcentos($Cat3DescricaoSingular)."/".retiraAcentos($url_Cidade)."/".retiraAcentos($url_Bairro)."/".$url_Titulo_Mont."/".retiraAcentos($ImoCodigo);

                        $somacomodos = $ImoQuartos;



       if ($titulo2 != '') {

        $titulo = $titulo2;

      } else {

        $titulo = $titulo1;

      }

      
      if ($titulo == '') { 
        $titulo = $rstemp_imovel["Cat3DescricaoSingular"]." para ".$rstemp_imovel["Cat1Nome"] . " ". $cidadeuf;  
      }
                    
              ?>




        <a href="<?php echo $url_imovel; ?>" class="property-card w-inline-block" style="text-decoration: none;">
          <div class="property-image-wrap"><img src="<?php echo $dest; ?>" class="property-image"></div>
          <div class="property-content">
            <h5 class="heading-3"><?php echo mb_strimwidth(utf8_encode($titulo), 0, 65, "...");?></h5>
            <?php if($ImoValorFic <> "" && $ImoValorFic <> 0){?>
            <div class="text-block-3" style="margin-bottom: 5px; text-decoration: line-through; ">De: <?php echo " R$ ".number_format($ImoValorFic,2,",","."); ?></div>
             <?php }?>
            <div class="text-block-3"><?php if ($ImoValorFic <> "" && $ImoValorFic <> 0){echo "Por:";} echo $valor; ?></div>


            <?php if($url_Cat1 == "Venda"){?>
            <div><?php echo utf8_encode($EnderecoImovel); ?></div>
            <?php } else {?>
            <div><?php echo utf8_encode($EnderecoImovelloc); ?></div>
            <?php } ?>


            <div>Ref.: <?php echo $ImoRef; ?></div>
          </div>



          <div class="w-layout-grid room-feature-grid">

        <!--    <?php if($ImoSuite!="" && $ImoSuite!="0"){?>
            <div class="feature centre-lines">

              <img src="https://imonov51.hospedagemdesites.ws/images/suite.png">


              <div style=" margin-left: 5px; "><?php echo $ImoSuite; ?></div>
            </div>
            <?php }?> -->


            <?php if($somacomodos!="" && $somacomodos!="0"){?>
            <div class="feature">
            <svg class="feature-icon" width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M6.04568 1.93541H7.95435C8.83758 1.93621 9.60446 2.54396 9.80701 3.40366C9.82401 3.47533 9.88794 3.52599 9.9616 3.52616H12.8864C12.9286 3.52631 12.9691 3.50966 12.999 3.47989C13.0289 3.45012 13.0457 3.40967 13.0457 3.36749V1.77616C13.0457 1.43863 12.9116 1.11494 12.6728 0.876333C12.4341 0.637724 12.1104 0.503752 11.7728 0.503906H2.22718C1.88966 0.503752 1.5659 0.637724 1.32719 0.876333C1.08847 1.11494 0.954346 1.43863 0.954346 1.77616V3.36749C0.954345 3.40967 0.971142 3.45012 1.00102 3.47989C1.03091 3.50966 1.07141 3.52631 1.1136 3.52616H4.03843C4.11224 3.52642 4.1764 3.47557 4.19301 3.40366C4.39557 2.54396 5.16244 1.93621 6.04568 1.93541Z" fill="black"/>
            <path d="M0.636417 4.48096C0.467581 4.4808 0.305616 4.5478 0.186231 4.66719C0.0668464 4.78657 -0.000154698 4.94854 2.68218e-07 5.11737V8.45812C-2.50467e-07 8.76059 0.212885 9.02127 0.50925 9.08171C0.583199 9.09692 0.636306 9.16196 0.636417 9.23746V10.526C0.636417 10.8775 0.92135 11.1625 1.27283 11.1625C1.62432 11.1625 1.90925 10.8775 1.90925 10.526V9.25379C1.9091 9.21161 1.92574 9.1711 1.95552 9.14122C1.98529 9.11134 2.02573 9.09454 2.06792 9.09454H11.9321C11.9743 9.09454 12.0147 9.11134 12.0445 9.14122C12.0743 9.1711 12.0909 9.21161 12.0908 9.25379V10.526C12.0908 10.8775 12.3757 11.1625 12.7272 11.1625C13.0787 11.1625 13.3636 10.8775 13.3636 10.526V9.23746C13.3637 9.16196 13.4168 9.09692 13.4908 9.08171C13.7871 9.02127 14 8.76059 14 8.45812V5.11737C14.0002 4.94854 13.9332 4.78657 13.8138 4.66719C13.6944 4.5478 13.5324 4.4808 13.3636 4.48096H0.636417Z" fill="black"/>
            </svg>

              <div><?php echo $somacomodos; ?></div>
            </div>
            <?php }?>

             
              <?php if($ImoBanheiros!="" && $ImoBanheiros!="0"){?>
            <div class="feature centre-lines">

            <svg class="feature-icon" width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M15.3333 9.33335C15.5178 9.33468 15.6935 9.41183 15.8193 9.54668C15.9455 9.67886 16.011 9.85761 16 10.04C15.7997 13.3874 13.0267 15.9997 9.67333 16H6.32666C2.97324 15.9997 0.200326 13.3874 -4.91715e-06 10.04C-0.00878807 9.85806 0.0560946 9.68023 0.179995 9.54668C0.304916 9.41018 0.481628 9.33272 0.666662 9.33335H3.07866C3.22565 9.33473 3.3562 9.23967 3.4 9.09935C3.5741 8.54572 4.08631 8.1683 4.66666 8.16601H8.00333C8.58368 8.1683 9.09589 8.54572 9.26999 9.09935C9.31343 9.23849 9.44223 9.33327 9.588 9.33335H13.166C13.3501 9.33335 13.4993 9.18411 13.4993 9.00001V2.00001C13.5001 1.73655 13.3456 1.49736 13.1051 1.38968C12.8647 1.282 12.5834 1.32602 12.3873 1.50201L12.114 1.77535C12.0251 1.86493 11.9943 1.99706 12.0347 2.11668C12.2671 2.80327 12.0907 3.56229 11.5793 4.07601L11.446 4.21268C11.1857 4.47294 10.7637 4.47294 10.5033 4.21268L8.74 2.44868C8.47974 2.18835 8.47974 1.76635 8.74 1.50601L8.87666 1.36935C9.39648 0.872756 10.147 0.701707 10.8307 0.924014C10.9494 0.96174 11.0792 0.930112 11.1673 0.842014L11.476 0.533348C12.0593 -0.00563735 12.9062 -0.148438 13.634 0.169491C14.3617 0.487419 14.8324 1.20583 14.8333 2.00001V9.00001C14.8333 9.18411 14.9826 9.33335 15.1667 9.33335H15.3333ZM7.66666 13.5C7.85076 13.5 8 13.3508 8 13.1667V9.83335C8 9.64925 7.85076 9.50001 7.66666 9.50001H5C4.8159 9.50001 4.66666 9.64925 4.66666 9.83335V13.1667C4.66666 13.3508 4.8159 13.5 5 13.5H7.66666Z" fill="black"/>
            <path d="M6 4.05856C6.09626 4.0594 6.19155 4.03939 6.27934 3.99989L7.49 3.44123C7.70663 3.34179 7.85374 3.13434 7.87594 2.89702C7.89813 2.6597 7.79203 2.42856 7.5976 2.29068C7.40318 2.1528 7.14996 2.12912 6.93334 2.22856L5.72067 2.78656C5.43638 2.91774 5.28168 3.22908 5.34883 3.53489C5.41599 3.8407 5.68691 4.05857 6 4.05856Z" fill="black"/>
            <path d="M9.41467 7.67273C9.75322 7.81715 10.1448 7.65988 10.2893 7.3214L10.8133 6.09473C10.9485 5.75826 10.7899 5.37548 10.4564 5.23312C10.1229 5.09077 9.73684 5.24106 9.58734 5.5714L9.06667 6.80007C8.92318 7.13716 9.07859 7.52688 9.41467 7.67273Z" fill="black"/>
            <path d="M6.99064 6.05074C7.24968 6.31229 7.67168 6.31438 7.9333 6.05541L8.8813 5.11807C9.13584 4.85799 9.13478 4.44183 8.87891 4.18304C8.62304 3.92426 8.20692 3.91849 7.94397 4.17007L6.99597 5.10807C6.73424 5.36693 6.73185 5.78894 6.99064 6.05074Z" fill="black"/>
            </svg>

              <div><?php echo $ImoBanheiros; ?></div>
            </div>
            <?php }?>

           <?php if($ImoGaragem!="" && $ImoGaragem!="0"){?>
            <div class="feature">

<svg class="feature-icon" width="16" height="16" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
    viewBox="0 0 39.055 39.054" style="enable-background:new 0 0 39.055 39.054;"   xml:space="preserve">
<g>
    <path d="M38.831,14.26c-0.191-0.233-0.476-0.369-0.775-0.369h-3.801c-0.938-2.474-2.16-4.898-3.549-5.813
      c-4.805-3.161-17.55-3.161-22.355,0c-1.39,0.916-2.607,3.343-3.55,5.813H1c-0.302,0-0.586,0.136-0.775,0.369
      c-0.19,0.232-0.266,0.539-0.204,0.834l0.563,2.728c0.096,0.465,0.506,0.797,0.979,0.797h1.126
      c-1.087,1.254-1.614,2.833-1.621,4.413c-0.007,1.952,0.734,3.716,2.089,4.964c0.015,0.013,0.03,0.022,0.044,0.035v3.817
      c0,0.827,0.672,1.5,1.5,1.5h3.506c0.828,0,1.5-0.673,1.5-1.5v-1.534h19.641v1.534c0,0.827,0.672,1.5,1.5,1.5h3.506
      c0.826,0,1.5-0.673,1.5-1.5v-3.742c1.438-1.317,2.125-3.129,2.134-4.938c0.006-1.634-0.545-3.271-1.696-4.551h1.201
      c0.475,0,0.885-0.332,0.979-0.798l0.564-2.727C39.094,14.799,39.021,14.494,38.831,14.26z M9.998,10.583
      c3.83-2.521,15.229-2.521,19.057,0c0.744,0.488,1.701,2.461,2.578,4.877H7.422C8.297,13.045,9.254,11.073,9.998,10.583z
       M5.512,23.408c0-1.63,1.322-2.95,2.951-2.95c1.631,0,2.951,1.32,2.951,2.95s-1.32,2.951-2.951,2.951
      C6.834,26.359,5.512,25.038,5.512,23.408z M30.631,26.359c-1.629,0-2.951-1.321-2.951-2.951s1.322-2.95,2.951-2.95
      c1.631,0,2.951,1.32,2.951,2.95S32.26,26.359,30.631,26.359z"/>
  </g>
</svg>


              <div style=" margin-left: 5px; "><?php echo $ImoGaragem; ?></div>
            </div>
            <?php }?>





          </div>


        </a>

         <?php } ?>



      
    </div>

    <!-- <div class="div-block-68"><a href="<?php echo $CadUrl;?>/filtro/venda/todos/todas/todos/0-1500000/todos/todos/todos----todos/1" class="button-4 w-button"><?php echo(utf8_encode("Ver todos os imóveis"))?></a></div> -->
</section>
    <section class="secao secao_8">
      <div class="limite relativo">
        <div class="w-row">
          <div class="col-reset info-localizacao w-col w-col-6 w-col-stack">
            <h2 class="t-secoes t-cor">Localização Privilegiada</h2>
            <p class="sub">Localiza-se próximo a Instituição CRESOL  Baser, Supermercado Industrial, Unipar, Lago Boa vista, Posto de Saúde, Justiça Federal, OAB, Escola Municipal.</p>

          </div>
          <div class="col-reset w-col w-col-6 w-col-stack">
            <div class="mapa w-embed w-iframe"><iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3583.402356922839!2d-53.04857692368557!3d-26.08578135916325!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94f072d43c1bd3a7%3A0x595539ffb9ded849!2sR.%20S%C3%A3o%20Paulo%20-%20Industrial%2C%20Francisco%20Beltr%C3%A3o%20-%20PR%2C%2085601-010!5e0!3m2!1spt-BR!2sbr!4v1712855323562!5m2!1spt-BR!2sbr" width="100%" height="580" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
          </div>
        </div>
        <div class="box-chamada w-row">
          <div class="col-box-chamada zero-margin-b w-col w-col-7 w-col-stack">
            <h2 class="t-secoes t-chamada">Agende uma visita!</h2>
            <a href="#agendar" class="bt2 bt-margin-top w-button">Entrar em contato</a>
          </div>
          <div class="col-reset w-col w-col-5 w-col-stack"></div>
        </div>
      </div>
    </section>
    <section id="agendar" class="secao secao_9">
      <div class="limite">
        <div class="col-form w-row">
          <div class="col-reset ajuste w-col w-col-6 w-col-stack">
            <h2 class="t-secoes">Entrar em contato Conosco é fácil</h2>
          </div>
          <div class="col-reset w-col w-col-6 w-col-stack">
            <div class="form-site w-form">
              <form id="email-form-2" name="email-form-2" data-name="Email Form 2" data-wf-page-id="65b967e93ef49277ec3b244b" data-wf-element-id="1f2eb5c9-e97b-edeb-ab63-7ef4641a2a51"  method="post" class="form-form" action="https://imonov51.hospedagemdesites.ws/email-contato.php">
                <div class="w-row">
                  <div class="w-col w-col-6">
                    <div class="cont-intup-form"><input class="input w-input" maxlength="256" name="nome" data-name="nome" placeholder="Digite seu nome" type="text" id="nome"></div>
                  </div>
                  <div class="col-reset w-clearfix w-col w-col-6">
                    <div class="cont-intup-form right"><input class="input w-input" maxlength="256" name="email" data-name="email" placeholder="Digite seu e-mail" type="email" id="Email-3"></div>
                  </div>
                </div>
                <div class="w-row">
                  <div class="w-col w-col-6">
                    <div class="cont-intup-form"><input class="input w-input" maxlength="256" name="tel" data-name="tel" placeholder="Telefone/Whatsapp" type="tel" id="tel"></div>
                  </div>
                  <div class="col-reset w-clearfix w-col w-col-6">
                    <div class="cont-intup-form right"><input class="input w-input" maxlength="256" name="assunto" data-name="assunto" placeholder="Assunto" type="assunto" id="assunto"></div>
                  </div>
                </div><textarea placeholder="Mensagem" maxlength="5000" id="obs" name="obs" data-name="obs" class="input textarea w-input"></textarea>
                <div class="div-final-form"><input type="submit" data-wait="Please wait..." class="bt2 bt-enviar w-button" value="Enviar"></div>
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
    </section>

    <section class="secao secao_11">
      <div class="limite">
        <div class="div-recorte"></div>
        <div class="row-detalhe-final w-row">
          <div class="col-reset w-col w-col-6"><img src="https://imonov51.hospedagemdesites.ws/lp/images/d1.png" loading="lazy" alt="" class="img-detalhe-final"></div>
          <div class="col-reset ajuste-2 w-col w-col-6">
            <div class="linha-2"></div>
            <a href="#topo" class="bt-voltar">Voltar ao topo</a>
          </div>
        </div>
      </div>
    </section>
  </main>
  <footer class="rodape">
    <div class="limite">
      <div class="col-rodape w-row">
        <div class="col-reset left w-col w-col-5 w-col-stack">
          <a href="#" class="logo-rodape w-inline-block"><img src="https://imonov51.hospedagemdesites.ws/lp/images/logolp.png" loading="lazy" width="150" alt=""></a>
        </div>
        <div class="col-reset flex w-col w-col-7 w-col-stack">
          <a href="<?php echo $link_num_celular; ?>" target="_blank" class="box-contato w-inline-block"><img src="https://imonov51.hospedagemdesites.ws/lp/images/655d0a3f066b57aefdbc1973_ico-whatsapp.svg" loading="lazy" width="18" alt="" class="ico-contato">
            <div><?php echo $num_celular; ?></div>
          </a>
          <a href="<?php echo $CadLinkEndereco;?>" style="text-decoration: none;"><div class="tx-endereco" ><?php echo utf8_encode($endereco_); ?> - <?php echo utf8_encode($cidadeuf_); ?></div></a>
        </div>
      </div>
      <div class="tx-copy box-contato" style="justify-content: center;"><?php echo(utf8_encode($tituloCurto)); echo date(" Y")?> - <?php if ($creci!=""){?> CRECI: <?php echo $creci; } ?> - Todos os Direitos Reservados - 2024</div>
    </div>
  </footer>
  <script src="https://d3e54v103j8qbb.cloudfront.net/js/jquery-3.5.1.min.dc5e7f18c8.js?site=65b967e93ef49277ec3b2437" type="text/javascript" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
    <script src="https://d3e54v103j8qbb.cloudfront.net/js/jquery-3.4.1.min.220afd743d.js?site=5e4ad08ce705239a28424187" type="text/javascript" integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo=" crossorigin="anonymous"></script>
  <script src="https://imonov51.hospedagemdesites.ws/js/webflow.js" type="text/javascript"></script>
  <script src="https://imonov51.hospedagemdesites.ws/js/jquery.fancybox.min.js"></script>

</body>
</html>

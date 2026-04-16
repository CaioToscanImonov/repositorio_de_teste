<!DOCTYPE html>
<?php include "config.php";  ?>
<html data-wf-page="5f5c1e1fe4fb8d0bb7566632" data-wf-site="5f5c1e1e5792554b5935f8be">
<head>
<?php echo $CadHead;?>



  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
  <meta name="url" content="https://<?php echo $enderecosite; ?>" />
  <meta name="keywords" content="<?php echo utf8_encode($palavrasgoogle); ?>" />
  <meta name="author" content="<?php echo(utf8_encode('Imonov - Sistemas e Sites Imobiliários www.imonov.com.br'));?>" />
  <meta name="company" content="Novon" />
  <meta name="revisit-after" content="10" />
  <link rev="made" href="mailto:<?php echo utf8_encode($email); ?>" />
  <meta name="title" content="<?php echo(utf8_encode($titulo)); ?>" />
  <meta name="description" content="<?php echo utf8_encode($descricao); ?>" />
  <title><?php echo utf8_encode($titulo); ?></title>

  <meta property="og:site_name" content="http://<?php echo $enderecosite; ?>" />
  <meta property="og:title" content="<?php echo(utf8_encode($titulo)); ?>" />
  <meta property="og:type" content="website" />
  <meta property="og:url" content="https://<?php echo $URL_ATUAL; ?>"/>
  <meta property="og:image" content="<?php echo $CadUrl;?>/images/imobiliaria.jpg"/>
  <meta property="og:description" content="<?php echo utf8_encode($descricao);?>" />
  <meta content="<?php echo utf8_encode($titulo); ?>" property="og:title">
  <meta content="width=device-width, initial-scale=1" name="viewport">
  <meta content="Webflow" name="generator">
  <link href="<?php echo $CadUrl;?>/css/normalize.css" rel="stylesheet" type="text/css">
  <link href="<?php echo $CadUrl;?>/css/components.css" rel="stylesheet" type="text/css">
  <link href="<?php echo $CadUrl;?>/css/modelosite1.css" rel="stylesheet" type="text/css">
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/ion-rangeslider/2.1.2/css/ion.rangeSlider.min.css">
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/ion-rangeslider/2.1.2/css/ion.rangeSlider.skinFlat.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/webfont/1.6.26/webfont.js" type="text/javascript"></script>
  <script type="text/javascript">WebFont.load({  google: {    families: ["DM Sans:regular,500,700"]  }});</script>
  <!-- [if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.min.js" type="text/javascript"></script><![endif] -->
  <script type="text/javascript">!function(o,c){var n=c.documentElement,t=" w-mod-";n.className+=t+"js",("ontouchstart"in o||o.DocumentTouch&&c instanceof DocumentTouch)&&(n.className+=t+"touch")}(window,document);</script>
  <link href="<?php echo $CadUrl;?>/images/favicon.png" rel="shortcut icon" type="image/x-icon">
  <link href="<?php echo $CadUrl;?>/images/webclip.png" rel="apple-touch-icon">
  <meta name="theme-color" content="#ab936f">
  <meta name="apple-mobile-web-app-status-bar-style" content="#ab936f">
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


  
   


  <div class="slider-section">
    <div class="slider-content">
      <div class="slide-content-wrap">
        <div class="container1">
          
          <h1 class="display-heading"><span><strong class="bold-text">Construindo e</strong></span><strong> Realizando sonhos!</strong></h1>
          <p class="hero-paragraph"><?php echo(utf8_encode("Clique no botão abaixo e confira nossos imóveis")); ?></p><a href="<?php echo $CadUrl;?>/filtro/todos/todos/todas/todos/0-1500000/todos/todos/todos----todos/1" class="button-4 w-button">Quero conferir!</a></div>
      </div>
    </div>
<?php include "topo.php";?>

     
    <div class="slider-wrapper">
      <div data-delay="8000" data-animation="cross" data-autoplay="1" data-easing="ease-out" data-disable-swipe="1" data-duration="800" class="slider w-slider">
        <div class="w-slider-mask">
          
      <video src="https://imonov51.hospedagemdesites.ws/images/videofundo.mp4" style="width: 100%;" autoplay="" loop="" muted="" playsinline="" autobuffer="">
        <source src="https://imonov51.hospedagemdesites.ws/images/videofundo.mp4" data-wf-ignore="true" type="video/webm">
      </video> 
          <!-- <div class="slide w-slide">
            <div class="slide-image"></div>
          </div>
          <div class="slide w-slide">
            <div class="slide-image slide-image-two"></div>
          </div> -->
          <!-- <div class="slide w-slide">
            <div class="slide-image slide-image-tree"></div>
          </div>
           <div class="slide w-slide">
            <div class="slide-image slide-image-five"></div>
          </div> -->
        </div>
        <div class="left-arrow w-slider-arrow-left">
          <div class="w-icon-slider-left"></div>
        </div>
        <div class="right-arrow w-slider-arrow-right">
          <div class="w-icon-slider-right"></div>
        </div>
        <div class="slide-nav w-slider-nav w-round"></div>
      </div>
    </div>
  </div>


  <div class="property-section">


 <?php include "slide2.php"; ?>



    <div class="container">
      <div class="title-wrap">
        <div class="title-line"></div>
        <h2 class="heading-4"><?php echo(utf8_encode("O que você deseja ?")); ?></h2>

        <?php include "busca2.php"; ?>


      </div>


    </div>



   
    


 <?php if( $tot_imoveis_ven!=0) { ?>
   <h2 class="content-h2" style="text-align: center; margin-bottom: 50px; margin-top: 100px;"><?php echo(utf8_encode("Imóveis para venda"))?></h2>
      <div class="div-block-57">


        

                  <?php


                  $sql_imoveis = "SELECT * FROM timoveis, tcategoria1, tcategoria3, tcidades where (ImoCadCodigo = '$usuario_codigo') and (ImoCat1 = 1) and (ImoCidCodigo = CidCodigo) and (Cat1Codigo = ImoCat1)  and (ImoCat3 = Cat3Codigo) and (ImoLiberado = 1 AND ImoSituacao<>'I') order by rand() LIMIT 6";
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




        <a href="<?php echo $url_imovel; ?>" class="property-card w-inline-block">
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

<!--            <?php if($ImoSuite!="" && $ImoSuite!="0"){?>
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
	  viewBox="0 0 39.055 39.054" style="enable-background:new 0 0 39.055 39.054;" 	 xml:space="preserve">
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

    <div class="div-block-68"><a href="<?php echo $CadUrl;?>/filtro/venda/todos/todas/todos/0-1500000/todos/todos/todos----todos/1" class="button-4 w-button"><?php echo(utf8_encode("Ver todos os imóveis"))?></a></div>

  <?php } ?>




      <?php if($tot_imoveis_loc!=0) { ?>
      <h2 class="content-h2" style="text-align: center; margin-bottom: 50px; margin-top: 100px;"><?php echo(utf8_encode("Imóveis para locação"))?></h2>


      <div class="div-block-57">


        

                  <?php


                  $sql_imoveis = "SELECT * FROM timoveis, tcategoria1, tcategoria3, tcidades where (ImoCadCodigo = '$usuario_codigo') and (ImoCat1 = 2) and (ImoCidCodigo = CidCodigo) and (Cat1Codigo = ImoCat1)  and (ImoCat3 = Cat3Codigo) and (ImoLiberado = 1 AND ImoSituacao<>'I') order by rand() LIMIT 6";
                  $mysqli_imoveis = mysqli_query($conecta,$sql_imoveis);     
                  $ImoSuite = 0;

                  

                  while($rstemp_imovel = mysqli_fetch_array($mysqli_imoveis)) {

                        $ImoCodigo = $rstemp_imovel["ImoCodigo"];
                        $url_Cat1 = $rstemp_imovel["Cat1Nome"];
                        $ImoCat3 = $rstemp_imovel["ImoCat3"];
                        $url_Cidade = $rstemp_imovel["CidCidade"]."-".$rstemp_imovel["CidEstado"];
                        $ImoTitulo = $rstemp_imovel["ImoTitulo"];
                        $titulo1 = $rstemp_imovel["ImoTitulo"];
                        $titulo2 = $rstemp_imovel["ImoDescricao2"];
                        $ImoFotoDestaque = $rstemp_imovel["ImoFotoDestaque"];
                        $Cat3DescricaoSingular =  $rstemp_imovel["Cat3DescricaoSingular"];
                        $EnderecoImovel = $rstemp_imovel["ImoBairro"]." ".$rstemp_imovel["CidCidade"]." - ".$rstemp_imovel["CidEstado"];
                        $EnderecoImovelloc = $rstemp_imovel["ImoEndereco"]." ".$rstemp_imovel["CidCidade"]." - ".$rstemp_imovel["CidEstado"];
                        $ImoQuartos = $rstemp_imovel["ImoQuartos"];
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




        <a href="<?php echo $url_imovel; ?>" class="property-card w-inline-block">
          <?php if ($ImoSituacao == "R") { ?>
             <div class="property-image-wrap"  style="background-image: url('<?php echo $dest; ?>'); background-size: 410px 228px;"><img class="property-image" src="<?php echo $CadUrl;?>/images/reservado.png"></div>

          <?php }else{?>          
            <div class="property-image-wrap"><img src="<?php echo $dest; ?>" class="property-image"></div>

          <?php }?>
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

<!--            <?php if($ImoSuite!="" && $ImoSuite!="0"){?>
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
    
    <div class="div-block-68"><a href="<?php echo $CadUrl;?>/filtro/locacao/todos/todas/todos/0-1500000/todos/todos/todos----todos/1" class="button-4 w-button"><?php echo(utf8_encode("Ver todos os imóveis"))?></a></div>
<?php }  ?>


      <?php 
       $sql_imoveis = "SELECT * FROM timoveis, tcategoria1, tcategoria3, tcidades where (ImoCadCodigo = '$usuario_codigo') and (ImoCat1 = 1)  and (ImoValorFic <> 0) and (ImoValorFic <> '') and (ImoCidCodigo = CidCodigo) and (Cat1Codigo = ImoCat1)  and (ImoCat3 = Cat3Codigo) and (ImoLiberado = 1 AND ImoSituacao<>'I') order by rand() LIMIT 6";
      $mysqli_imoveis = mysqli_query($conecta,$sql_imoveis);     
      $ImoSuite = 0;
      $tot_imoveis_promocao_venda = mysqli_num_rows($mysqli_imoveis);
      ?>

      <?php if($tot_imoveis_promocao_venda!=0) { ?>
      <h2 class="content-h2" style="text-align: center; margin-bottom: 50px; margin-top: 100px;"><?php echo(utf8_encode("Promoções para venda"))?></h2>


      <div class="div-block-57">


        

                  <?php




                  

                  while($rstemp_imovel = mysqli_fetch_array($mysqli_imoveis)) {

                        $ImoCodigo = $rstemp_imovel["ImoCodigo"];
                        $url_Cat1 = $rstemp_imovel["Cat1Nome"];
                        $ImoCat3 = $rstemp_imovel["ImoCat3"];
                        $titulo1 = $rstemp_imovel["ImoTitulo"];
                        $titulo2 = $rstemp_imovel["ImoDescricao2"];
                        $url_Cidade = $rstemp_imovel["CidCidade"]."-".$rstemp_imovel["CidEstado"];
                        $ImoTitulo = $rstemp_imovel["ImoTitulo"];
                        $ImoFotoDestaque = $rstemp_imovel["ImoFotoDestaque"];
                        $Cat3DescricaoSingular =  $rstemp_imovel["Cat3DescricaoSingular"];
                        $EnderecoImovel = $rstemp_imovel["ImoBairro"]." ".$rstemp_imovel["CidCidade"]." - ".$rstemp_imovel["CidEstado"];
                        $EnderecoImovelloc = $rstemp_imovel["ImoEndereco"]." ".$rstemp_imovel["CidCidade"]." - ".$rstemp_imovel["CidEstado"];
                        $ImoQuartos = $rstemp_imovel["ImoQuartos"];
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




        <a href="<?php echo $url_imovel; ?>" class="property-card w-inline-block">
          <?php if ($ImoSituacao == "R") { ?>
             <div class="property-image-wrap"  style="background-image: url('<?php echo $dest; ?>'); background-size: 410px 228px;"><img class="property-image" src="<?php echo $CadUrl;?>/images/reservado.png"></div>

          <?php }else{?>          
            <div class="property-image-wrap"><img src="<?php echo $dest; ?>" class="property-image"></div>

          <?php }?>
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

<!--            <?php if($ImoSuite!="" && $ImoSuite!="0"){?>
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
    
    <div class="div-block-68"><a href="<?php echo $CadUrl;?>/promocoes-venda" class="button-4 w-button"><?php echo(utf8_encode("Ver todos os imóveis"))?></a></div>
<?php }  ?>
    


    <?php 
 $sql_imoveis = "SELECT * FROM timoveis, tcategoria1, tcategoria3, tcidades where (ImoCadCodigo = '$usuario_codigo') and (ImoCat1 = 2)  and (ImoValorFic <> 0) and (ImoValorFic <> '') and (ImoCidCodigo = CidCodigo) and (Cat1Codigo = ImoCat1)  and (ImoCat3 = Cat3Codigo) and (ImoLiberado = 1 AND ImoSituacao<>'I') order by rand() LIMIT 6";
$mysqli_imoveis = mysqli_query($conecta,$sql_imoveis);     
$ImoSuite = 0;
$tot_imoveis_promocao_locacao = mysqli_num_rows($mysqli_imoveis);
?>

      <?php if($tot_imoveis_promocao_locacao!=0) { ?>
      <h2 class="content-h2" style="text-align: center; margin-bottom: 50px; margin-top: 100px;"><?php echo(utf8_encode("Promoções para locação"))?></h2>


      <div class="div-block-57">


        

                  <?php




                  

                  while($rstemp_imovel = mysqli_fetch_array($mysqli_imoveis)) {

                        $ImoCodigo = $rstemp_imovel["ImoCodigo"];
                        $url_Cat1 = $rstemp_imovel["Cat1Nome"];
                        $ImoCat3 = $rstemp_imovel["ImoCat3"];
                        $url_Cidade = $rstemp_imovel["CidCidade"]."-".$rstemp_imovel["CidEstado"];
                        $ImoTitulo = $rstemp_imovel["ImoTitulo"];
                        $titulo1 = $rstemp_imovel["ImoTitulo"];
                        $titulo2 = $rstemp_imovel["ImoDescricao2"];
                        $ImoFotoDestaque = $rstemp_imovel["ImoFotoDestaque"];
                        $Cat3DescricaoSingular =  $rstemp_imovel["Cat3DescricaoSingular"];
                        $EnderecoImovel = $rstemp_imovel["ImoBairro"]." ".$rstemp_imovel["CidCidade"]." - ".$rstemp_imovel["CidEstado"];
                        $EnderecoImovelloc = $rstemp_imovel["ImoEndereco"]." ".$rstemp_imovel["CidCidade"]." - ".$rstemp_imovel["CidEstado"];
                        $ImoQuartos = $rstemp_imovel["ImoQuartos"];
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




        <a href="<?php echo $url_imovel; ?>" class="property-card w-inline-block">
          <?php if ($ImoSituacao == "R") { ?>
             <div class="property-image-wrap"  style="background-image: url('<?php echo $dest; ?>'); background-size: 410px 228px;"><img class="property-image" src="<?Php echo $CadUrl;?>/images/reservado.png"></div>

          <?php }else{?>          
            <div class="property-image-wrap"><img src="<?php echo $dest; ?>" class="property-image"></div>

          <?php }?>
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


<!--            <?php if($ImoSuite!="" && $ImoSuite!="0"){?>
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
    
    <div class="div-block-68"><a href="<?php echo $CadUrl;?>/promocoes-locacao" class="button-4 w-button"><?php echo(utf8_encode("Ver todos os imóveis"))?></a></div>
<?php }  ?>

  
  </div>
  </div>
 



  <div class="content-section">
    <div class="container-large">
      <div class="w-layout-grid content-grid-reverse">
        <div class="content-wrap">
          <div class="title-line"></div>
          <h2 class="content-h2"><?php echo(utf8_encode("Nós buscamos para você!"))?></h2>
          <p class="paragraph-large"><?php echo(utf8_encode("Ainda não encontrou o imóvel que procura? Não se preocupe! Nossa equipe buscará o imóvel ideal para você."))?></p>
          <a href="encontrar" class="button-dark w-inline-block">
            <div class="button-text"><?php echo(utf8_encode("Encontrar meu imóvel"))?></div>
          </a>
        </div>
        <div><img src="/images/naoencontrou.jpg" sizes="92vw" srcset="<?php echo $CadUrl;?>/images/naoencontrou.jpg 500w, <?php echo $CadUrl;?>/images/naoencontrou.jpg 800w, <?php echo $CadUrl;?>/images/naoencontrou.jpg 1080w, <?php echo $CadUrl;?>/images/naoencontrou.jpg 1600w, <?php echo $CadUrl;?>/images/naoencontrou.jpg 1920w" alt="" class="content-image"></div>
      </div>
    </div>
    <div class="bg-block-top-grey"></div>
  </div>


  <?php include "rodape.php"; ?>


  <script src="https://d3e54v103j8qbb.cloudfront.net/js/jquery-3.5.1.min.dc5e7f18c8.js?site=5f5c1e1e5792554b5935f8be" type="text/javascript" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
  <script src="<?php echo $CadUrl;?>/js/webflow.js" type="text/javascript"></script>
  <script src="<?php echo $CadUrl;?>/js/modelosite1.js" type="text/javascript"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/ion-rangeslider/2.1.2/js/ion.rangeSlider.min.js"></script>

    <script>

$("#valormedio").ionRangeSlider({
    type: "double",
    grid: false,
    min: 0,
    max: 1500000,
    from: 0,
    to: 1500000,
    prefix: "R$ ", //the range prefix. can only be a certain number of symbols//
    hide_min_max: true,
    decorate_both: true,
    max_postfix: " +", //the postfix, for the second range indicator//
    force_edges: true,
    step: 0,
    prettify_enabled: true,
    prettify_separator: "."
}
);


</script>


  <!-- [if lte IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/placeholders/3.0.2/placeholders.min.js"></script><![endif] -->
<?php echo $CadFooter;?>
</body>
</html>

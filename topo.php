<div id="cookie-banner" class="cookie-banner" >Ao utilizar este site, voc&ecirc; concorda com nossa pol&iacute;tica de cookies e privacidade. Clique <a target="_blanck" href="https://www.imonov.com.br/politica-de-privacidade/14/<?php echo $usuario_codigo; ?>" class="link-banner">AQUI</a> para saber mais. 
  <button id="cookie-accept" class="cookie-accept" onclick="BtnAceitar()">Concordar e fechar</button>
</div>

<script type="text/javascript">  

  if (localStorage.clickcount) {
    document.getElementById("cookie-banner").style.display="none";
  }else{
    document.getElementById("cookie-banner").style.display="block";
  }

  function BtnAceitar(){

    if (localStorage.clickcount) {

      localStorage.clickcount = Number(localStorage.clickcount) + 1;
    } else {
      localStorage.clickcount = 1;
    }
    document.getElementById("cookie-banner").style.display="none";
  }



function retiraAcentos(string) {

    const acentos = "ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûýýþÿRr$,./°º(²)*!\'¹³£¢¬@#%š&_*:;!?|";

    const semAcentos = "aaaaaaaceeeeiiiidnoooooouuuuybsaaaaaaaceeeeiiiidnoooooouuuyybyRr---------------------";

    // Substitui caracteres acentuados por equivalentes sem acento

    let novaString = string.split('').map((char) => {

        const index = acentos.indexOf(char);

        return index !== -1 ? semAcentos[index] : char;

    }).join('');

    // Converte para min?sculas e substitui espa?os por h?fens

    novaString = novaString.toLowerCase().replace(/ /g, "-");

    return novaString;

}

</script>


<style type="text/css">

  .cookie-banner {
    background: #ab936f;
    color: #fff;
    padding: 20px;
    font-size: 19px;
    text-align: center;
    bottom: 0%;
    top: auto;
    position: fixed;
    width: 100%;
    z-index: 100000 !important;
    display: none;
    font-family: "Proxima nova", sans-serif;

  }



  .link-banner{
    font-family: "Proxima nova", sans-serif;
    color: #fff;
    text-decoration: none;

  }


  .cookie-more,
  .cookie-accept{

    text-decoration: none;
    background: #fff;
    color: #ab936f;
    cursor: pointer;
    padding: 10px 15px;
    margin: 2px 0;
    font-size: 19px;
    transition: background 0.07s, color 0.07s, border-color 0.07s;
    border-radius: 5px;
    border-radius: 30px;
    font-family: "Proxima nova", sans-serif;


}

  }


  .cookie-more:hover,

  .cookie-more:focus,

  .cookie-accept:hover,

  .cookie-accept:focus {
    background: #646464;
    color: #fff;
  }

  .cookie-more {

    margin-left: 7px;
  }

</style>  

  <?php



function retiraAcentos($string) {
    $string = iconv('UTF-8', 'ASCII//TRANSLIT', $string);
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}







?>











  <div class="header-dark">



    <div data-collapse="medium" data-animation="default" data-duration="400" role="banner" class="navigation w-nav">



      <div class="navigation-container"><a href="<?php echo $CadUrl;?>/home" class="brand w-nav-brand"><img src="<?php echo $CadUrl;?>/images/logomarca.png" class="logo topo"></a>



        <nav role="navigation" class="nav-menu w-nav-menu">



          <a href="<?php echo $CadUrl;?>/home" class="nav-link-plain w-nav-link">Inicio</a>



          <a href="<?php echo $CadUrl;?>/quem-somos" class="nav-link-plain w-nav-link">Quem somos</a>



          <a href="<?php echo $CadUrl;?>/anuncie" class="nav-link-plain w-nav-link">Anuncie conosco</a>



          



           <?php if( $tot_imoveis_ven!=0) { ?>



          <a href="<?php echo $CadUrl;?>/filtro/venda/todos/todas/todos/0-1500000/todos/todos/todos----todos/1" class="nav-link-plain w-nav-link">Comprar</a>



          <?php } ?>



          <?php if( $tot_imoveis_loc!=0) { ?>



          <a href="<?php echo $CadUrl;?>/filtro/locacao/todos/todas/todos/0-1500000/todos/todos/todos----todos/1" class="nav-link-plain w-nav-link">Alugar</a>



          <?php } ?>



        <div class="dropdown_topo">

          <a  class="nav-link-plain w-nav-link">Fichas Cadastrais</a>

          

          <div class="dropdown-content">

            <a href="https://imonov51.hospedagemdesites.ws/ficha-cadastral-locatario-e-conjuge/000">Locat&aacute;rio</a>

             <a href="https://imonov51.hospedagemdesites.ws/ficha-cadastral-fiadores/000">Fiador</a>

          </div>

        </div>



          <div class="line-break"></div>



          <a href="<?php echo $CadUrl;?>/contato" class="button topo w-inline-block">

            <div class="button-text">Contato</div>

          </a>

        </nav>



        <div class="menu-button-green w-nav-button">

          <div class="w-icon-nav-menu"></div>

        </div>

      </div>

    </div>



    <div class="div-block-64">



      <!-- <div class="text-block-9"><?php echo(utf8_encode("Atendimento Seg ? Sex 08:00h ?s 18:00h S?bados 08:00h ?s 12:00h"));?></div>



      <div class="text-block-9"><strong>30 </strong>anos de muitos <span class="text-span-4">sonhos concretizados!</span></div> -->



    </div>



     </div>









<style>

  .dropdown_topo {

    position: relative;

    display: inline-block;

  }



  .dropdown-content {

    display: none;

    position: absolute;

    background-color: white;

    min-width: 160px;

    box-shadow: 0px 8px 16px rgba(0,0,0,0.2);

    z-index: 1;

    border-radius: 12px;

  }



  .dropdown-content a {

    color: #ab936f;

    padding: 10px 12px;

    text-decoration: none;

    display: block;

    border-radius: 12px;

    text-align: center;

  }



  @media (max-width: 768px) {

    .dropdown_topo {

      display: none;

    }

  }



  .dropdown_topo:hover .dropdown-content {

    display: block;

  }

</style>

 <a href="https://api.whatsapp.com/send?l=pt_br&phone=5544991190740" class="link-blockwhats w-inline-block"></a>

<style>  
.link-blockwhats
 {
    position: fixed;
    left: auto;
    top: auto;
    right: 0%;
    bottom: 0%;
    display: inline-block;
    width: 4vw;
    height: 4vw;
    margin-right: 15px;
    margin-bottom: 15px;
    margin-left: 0px;
    grid-auto-columns: 1fr;
    grid-column-gap: 16px;
    grid-row-gap: 16px;
    -ms-grid-columns: 1fr 1fr;
    grid-template-columns: 1fr 1fr;
    -ms-grid-rows: auto auto;
    grid-template-rows: auto auto;
    background-image: url(https://www.dfimoveisatibaia.com.br/images/whatsapp-icon-1.png);
    background-position: 50% 50%;
    background-size: contain;
    background-repeat: no-repeat;
    z-index: 9999;
}

.w-inline-block {
    max-width: 100%;
    display: inline-block;
} 

</style>


 



<?php



    $slide = "SELECT * FROM timoveis, tslides, tcadastro where (SliCadCodigo = '$usuario_codigo') AND (SliLiberado = 1) AND (ImoRef = SliReferencia) AND (ImoCadCodigo = '$usuario_codigo') AND (CadCodigo = ImoCadCodigo) ORDER BY SliPosicao ASC";
    $mysqli_slide = mysqli_query($conecta, $slide);
     
     $orderby = "SliPosicao ASC";
     

  while($rstemp_slide = mysqli_fetch_array($mysqli_slide)) {
     if ($rstemp_slide["SliPosicao"] == "99") {
    $orderby="rand()"; 
     }
  }
     
  
     $slide2 = "SELECT * FROM timoveis, tslides, tcadastro where (SliCadCodigo = '$usuario_codigo') AND (SliLiberado = 1) AND (ImoRef = SliReferencia) AND (ImoCadCodigo = '$usuario_codigo') AND (CadCodigo = ImoCadCodigo) ORDER BY SliPosicao ASC";
     
  $mysqli_slide2 = mysqli_query($conecta, $slide2);

  ?>



<div class="sliderhome">
      <div data-delay="4000" data-animation="cross" data-autoplay="1" data-easing="ease-out" data-duration="800"class="slider-4 w-slider">
        <div class="w-slider-mask">

          <?php  
       while($rstemp_slide2 = mysqli_fetch_array($mysqli_slide2)) {
  
  $SliLink = $rstemp_slide2["SliLink"];




    if ($SliLink<>"") {
      $link = $SliLink;
    }else{
      $link = $CadUrl."/imovel/".retiraAcentos($url_Cat1)."/".retiraAcentos($Cat3DescricaoSingular)."/".retiraAcentos($url_Cidade)."/".retiraAcentos($url_Bairro)."/".$url_Titulo_Mont."/".retiraAcentos($ImoCodigo);
    }
      

    $imagem = $upload_imoveis_."/upload/destaques/".$rstemp_slide2["SliCodigo"].".jpg";


?>      

          <div class="w-slide"><a href="<?php echo $link; ?>" target="<?php echo $rstemp_slide2["SliTarget"] ?>" class="link-block-4 w-inline-block"><img src="<?php echo $imagem; ?>" loading="lazy" sizes="(max-width: 767px) 100vw, 87vw" class="image-45"></a></div>
          
     


          
<?php } ?>
        

      </div>



        
        <div class="left-arrow-4 w-slider-arrow-left">
          <div class="w-icon-slider-left"></div>
        </div>
        <div class="right-arrow-4 w-slider-arrow-right">
          <div class="w-icon-slider-right"></div>
        </div>
      </div>
</div>
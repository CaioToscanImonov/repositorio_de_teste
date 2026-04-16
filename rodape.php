

  <div class="footer">

    <div class="container">

      <div class="footer-top">

   

        <div class="footer-wrapper">



          <?php if( $num_celular!=""){ ?>

          <a href="<?php echo $link_num_celular; ?>" target="_blank" class="button w-inline-block">

            <div class="button-text"><?php echo "Maringá/PR<br>".$num_celular; ?><br></div>

          </a>

         <?php } ?>


                 <a href="https://api.whatsapp.com/send?l=pt_br&phone=5545991454554" target="_blank" class="button w-inline-block">

            <div class="button-text"><?php echo "Cascavel / PR<br>(45) 99145-4554"; ?><br></div>

          </a>

        </div>

      </div>

      <div class="w-layout-grid footer-grid-01">

        <div id="w-node-04edff546694-ff546687" class="footer-column logo" style="gap: 20px;">
          <a href="<?php echo $CadUrl;?>/home" aria-current="page" class="brand w-nav-brand w--current">
            <img src="<?php echo $CadUrl;?>/images/logomarca-rodape.png" class="logo">
          </a>

        </div>

        <div id="w-node-04edff546697-ff546687" class="footer-column">

          <div class="footer-title"><?php echo("Para você")?></div>

          <a href="<?php echo $CadUrl;?>/home" aria-current="page" class="footer-link w--current">Inicio</a>

          <a href="<?php echo $CadUrl;?>/quem-somos" class="footer-link">Quem somos</a>

          <a href="<?php echo $CadUrl;?>/filtro/venda/todos/todas/todos/0-1500000/todos/todos/todos----todos/1" class="footer-link">Comprar </a>

          <a href="<?php echo $CadUrl;?>/filtro/locacao/todos/todas/todos/0-1500000/todos/todos/todos----todos/1" class="footer-link">Alugar</a>

          <a href="<?php echo $CadUrl;?>/anuncie" class="footer-link">Anuncie</a>

          <a href="<?php echo $CadUrl;?>/encontrar" class="footer-link">Encontrar</a>

          <a href="<?php echo $CadUrl;?>/simuladores" class="footer-link">Simuladores</a>

    

        </div>



        <div class="footer-column">



          <div class="footer-title"><?php echo("Imóveis")?></div>



        <?php



            $sql_categorias = "SELECT * FROM tcategoria3, timoveis, tcadastro where (ImoCadCodigo = '$usuario_codigo') AND (ImoCadCodigo = CadCodigo) AND (ImoCat3 = Cat3Codigo) AND (ImoCat1 = 1 or ImoCat1 = 3) AND (ImoLiberado = 1) and (Cat3Codigo <> 58) GROUP BY Cat3Codigo ORDER BY Cat3Descricao ASC";

            $mysqli_categorias = mysqli_query($conecta,$sql_categorias);     



            

            while($rstemp_categoria = mysqli_fetch_array($mysqli_categorias)) {

                  $Cat3Descricao = $rstemp_categoria["Cat3Descricao"]; 

                  $Cat3DescricaoSingular = $rstemp_categoria["Cat3DescricaoSingular"];

                  $Cat3Codigo = $rstemp_categoria["Cat3Codigo"];                        

                    

          ?>



          <a href="<?php echo $CadUrl;?>/filtro/todos/<?php echo retiraAcentos($Cat3DescricaoSingular); ?>---todos/todas/todos/0-1500000/todos/todos/todos----todos/1" class="footer-link"><?php echo $Cat3Descricao; ?></a>



        <?php }?>







        <?php



            $sql_categorias = "SELECT * FROM tcategoria3, timoveis, tcadastro where (ImoCadCodigo = '$usuario_codigo') AND (ImoCadCodigo = CadCodigo) AND (ImoCat3 = Cat3Codigo) AND (ImoCat1 = 1 or ImoCat1 = 3) AND (ImoCondominioFechado = '1') AND (ImoLiberado = 1) and (Cat3Codigo <> 58) GROUP BY Cat3Codigo ORDER BY Cat3Descricao ASC";

            $mysqli_categorias = mysqli_query($conecta,$sql_categorias);     



            

            while($rstemp_categoria = mysqli_fetch_array($mysqli_categorias)) {

                  $Cat3Descricao = $rstemp_categoria["Cat3Descricao"]; 

                  $Cat3DescricaoSingular = $rstemp_categoria["Cat3DescricaoSingular"];

                  $Cat3Codigo = $rstemp_categoria["Cat3Codigo"];                        

                    

          ?>



          <a href="<?php echo $CadUrl;?>/filtro/todos/<?php echo retiraAcentos($Cat3DescricaoSingular); ?>condominio/todas/todos/0-1500000/todos/todos/todos----todos/1" class="footer-link"><?php echo $Cat3Descricao." em condomínio"; ?> </a>



        <?php }?>









        </div>

                <div class="footer-column">

          <div class="footer-title">Contato Cascavel / PR</div>



          <a href="tel:4531971260" class="footer-link">(45) 3197-1260</a>


          <a href="https://api.whatsapp.com/send?l=pt_br&phone=5545991454554"  target="_blank" class="footer-link">(45) 99145-4554</a>
          

          <a href="https://maps.app.goo.gl/KRcgdKMNZmruFg2j9"  target="_blank" class="footer-link"><?php echo "R. Paraná, 4287 - Centro, Cascavel"; ?></a>

          <div class="footer-link">CRECI: 8327 - J</div>

<div style="display: flex;">
          <a href="https://www.facebook.com/galorencascavel" target="_blank" class="social-link w-inline-block">
            <svg style=" width: 20px; "  class="image6"viewBox="0 0 512 512" xmlns="https://www.w3.org/2000/svg"><path style="fill:#ab936f" d="m437 0h-362c-41.351562 0-75 33.648438-75 75v362c0 41.351562 33.648438 75 75 75h151v-181h-60v-90h60v-61c0-49.628906 40.371094-90 90-90h91v90h-91v61h91l-15 90h-76v181h121c41.351562 0 75-33.648438 75-75v-362c0-41.351562-33.648438-75-75-75zm0 0"/>
          </svg>
        </a>

          <a href="https://www.instagram.com/galorenimoveis.cascavel" target="_blank" class="social-link w-inline-block"> <svg  style=" width: 20px; " class="image6" viewBox="0 0 512.00096 512.00096" xmlns="https://www.w3.org/2000/svg"><path  style="fill:#ab936f" d="m373.40625 0h-234.8125c-76.421875 0-138.59375 62.171875-138.59375 138.59375v234.816406c0 76.417969 62.171875 138.589844 138.59375 138.589844h234.816406c76.417969 0 138.589844-62.171875 138.589844-138.589844v-234.816406c0-76.421875-62.171875-138.59375-138.59375-138.59375zm-117.40625 395.996094c-77.195312 0-139.996094-62.800782-139.996094-139.996094s62.800782-139.996094 139.996094-139.996094 139.996094 62.800782 139.996094 139.996094-62.800782 139.996094-139.996094 139.996094zm143.34375-246.976563c-22.8125 0-41.367188-18.554687-41.367188-41.367187s18.554688-41.371094 41.367188-41.371094 41.371094 18.558594 41.371094 41.371094-18.558594 41.367187-41.371094 41.367187zm0 0"/>
          <path style="fill:#ab936f" d="m256 146.019531c-60.640625 0-109.980469 49.335938-109.980469 109.980469 0 60.640625 49.339844 109.980469 109.980469 109.980469 60.644531 0 109.980469-49.339844 109.980469-109.980469 0-60.644531-49.335938-109.980469-109.980469-109.980469zm0 0"/>
          <path style="fill:#ab936f" d="m399.34375 96.300781c-6.257812 0-11.351562 5.09375-11.351562 11.351563 0 6.257812 5.09375 11.351562 11.351562 11.351562 6.261719 0 11.355469-5.089844 11.355469-11.351562 0-6.261719-5.09375-11.351563-11.355469-11.351563zm0 0"/></a>

            </div>

        </div>

         


        <div class="footer-column">

          <div class="footer-title"><?php echo "Contato Maringá / PR" ?></div>

          <?php if( $num_fixo1!=""){ ?>

          <a href="<?php echo $link_num_fixo1; ?>" class="footer-link"><?php echo $num_fixo1; ?></a>

          <?php } ?>



          <?php if( $num_celular!=""){ ?>

          <a href="<?php echo $link_num_celular; ?>"  target="_blank" class="footer-link"> <?php echo $num_celular; ?></a>

          <?php } ?>



          <?php if( $num_whatsapp_principal!=""){ ?>

          <a href="<?php echo $link_num_whatsapp_principal; ?>"  target="_blank" class="footer-link"> <?php echo $num_whatsapp_principal; ?></a>

          <?php } ?>



          <?php if( $num_whatsapp_venda!=""){ ?>

          <a href="<?php echo $link_num_whatsapp_venda; ?>"  target="_blank" class="footer-link"> <?php echo $num_whatsapp_venda; ?></a>

          <?php } ?>



          <?php if( $num_whatsapp_locacao!=""){ ?>

          <a href="<?php echo $link_num_whatsapp_locacao; ?>"  target="_blank" class="footer-link"> <?php echo $num_whatsapp_locacao; ?></a>

          <?php } ?>

          

          <a href="<?php echo $CadLinkEndereco;?>"  target="_blank" class="footer-link"><?php echo $endereco_; ?> - <?php echo $cidadeuf_; ?></a>

          <div class="footer-link">CRECI: <?php echo $creci; ?></div>
<div style="display: flex;">
 
          <?php if($link_face!="") { ?>

          <a href="<?php echo $link_face; ?>" target="_blank" class="social-link w-inline-block"><svg style=" width: 20px; "  class="image6"viewBox="0 0 512 512" xmlns="https://www.w3.org/2000/svg"><path style="fill:#ab936f" d="m437 0h-362c-41.351562 0-75 33.648438-75 75v362c0 41.351562 33.648438 75 75 75h151v-181h-60v-90h60v-61c0-49.628906 40.371094-90 90-90h91v90h-91v61h91l-15 90h-76v181h121c41.351562 0 75-33.648438 75-75v-362c0-41.351562-33.648438-75-75-75zm0 0"/></svg></a>

          <?php } ?>



          <?php if($link_instagram!="") { ?>

          <a href="<?php echo $link_instagram; ?>" target="_blank" class="social-link w-inline-block"> <svg  style=" width: 20px; " class="image6" viewBox="0 0 512.00096 512.00096" xmlns="https://www.w3.org/2000/svg"><path  style="fill:#ab936f" d="m373.40625 0h-234.8125c-76.421875 0-138.59375 62.171875-138.59375 138.59375v234.816406c0 76.417969 62.171875 138.589844 138.59375 138.589844h234.816406c76.417969 0 138.589844-62.171875 138.589844-138.589844v-234.816406c0-76.421875-62.171875-138.59375-138.59375-138.59375zm-117.40625 395.996094c-77.195312 0-139.996094-62.800782-139.996094-139.996094s62.800782-139.996094 139.996094-139.996094 139.996094 62.800782 139.996094 139.996094-62.800782 139.996094-139.996094 139.996094zm143.34375-246.976563c-22.8125 0-41.367188-18.554687-41.367188-41.367187s18.554688-41.371094 41.367188-41.371094 41.371094 18.558594 41.371094 41.371094-18.558594 41.367187-41.371094 41.367187zm0 0"/><path style="fill:#ab936f" d="m256 146.019531c-60.640625 0-109.980469 49.335938-109.980469 109.980469 0 60.640625 49.339844 109.980469 109.980469 109.980469 60.644531 0 109.980469-49.339844 109.980469-109.980469 0-60.644531-49.335938-109.980469-109.980469-109.980469zm0 0"/><path style="fill:#ab936f" d="m399.34375 96.300781c-6.257812 0-11.351562 5.09375-11.351562 11.351563 0 6.257812 5.09375 11.351562 11.351562 11.351562 6.261719 0 11.355469-5.089844 11.355469-11.351562 0-6.261719-5.09375-11.351563-11.355469-11.351563zm0 0"/></a>

           <?php } ?>

</div>
        </div>

      </div>

      <div class="footer-bottom">
          <div class="footer-wrapper">
            <a href="https://imonov.com.br" target="_blank" class="secondary-link"><?php echo($tituloCurto); echo date(" Y")?>  | Desenvolvido por Imonov & Si9 Sistemas</a>
          </div>

      </div>

    </div>

  </div>
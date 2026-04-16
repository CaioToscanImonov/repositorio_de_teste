        

        <div class="content-right">

          <div class="stick-wrapper">

            <form id="busca-blog" name="busca-blog" c action="https://imonov51.hospedagemdesites.ws/busca/blog/" method="post" class="search w-form">





            	<input type="text" class="seach-bar w-input"  name="pesquisa" id="pesquisa"placeholder="Buscar" required>



            	<input type="submit" value="" class="search-button w-button">



            	

            	</form>



            <div class="featured-articles">

              <div class="title-large">Relacionados</div>

              <div class="featured-block">







			   <?php

					

					$sql_noticias_maisacessadas = "SELECT * FROM tnoticias where (NotCadCodigo = '$usuario_codigo') AND (NotLiberado = 1) ORDER BY NotData DESC LIMIT 3";

					$mysqli_noticias_maisacessadas = mysqli_query($conecta,$sql_noticias_maisacessadas);

					

					?>

			        

			        <?php while($rstemp_noticias_maisacessadas = mysqli_fetch_array($mysqli_noticias_maisacessadas)) {

						

						$titulo_not = $rstemp_noticias_maisacessadas["NotTitulo"];

						

						$link_maisacessadas_blog = "https://imonov51.hospedagemdesites.ws/blog/".retiraAcentos(strtolower(str_replace(" ","-",$titulo_not)))."/".$rstemp_noticias_maisacessadas["NotCodigo"];

						$link_maisacessadas_blog = str_replace(" ", "-", $link_maisacessadas_blog)

					?>

              	<a href="<?php echo $link_maisacessadas_blog;?>" class="featured-item w-inline-block"><img src="<?php echo $upload_imoveis_?>/upload/noticias/g_<?php echo $rstemp_noticias_maisacessadas["NotCodigo"]?>.jpg" width="90" height="60" alt="<?php echo $titulo_not;?>" class="feature-image"><div class="title-small"><?php echo(utf8_encode($titulo_not));?></div></a>



				<?php } ?> 





              </div>

            </div>

          </div>

        </div>

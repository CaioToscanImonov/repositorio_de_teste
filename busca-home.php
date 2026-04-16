<script type="text/javascript">
  function removerAcentosETrocarEspacos(texto) {
    // Remove acentos
    const textoSemAcentos = texto.normalize('NFD').replace(/[\u0300-\u036f]/g, '');
    // Troca espaços por hifens
    return textoSemAcentos.replace(/\s+/g, '-');
  }

  function retira_acentos(str) {
    com_acento = "ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝRÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûüýþÿr/º° ";
    sem_acento = "AAAAAAACEEEEIIIIDNOOOOOOUUUUYRsBaaaaaaaceeeeiiiionoooooouuuuybyr----";
    novastr = "";
    for (i = 0; i < str.length; i++) {
      troca = false;
      for (a = 0; a < com_acento.length; a++) {
        if (str.substr(i, 1) == com_acento.substr(a, 1)) {
          novastr += sem_acento.substr(a, 1);
          troca = true;
          break;
        }
      }
      if (troca == false) {
        novastr += str.substr(i, 1);
      }
    }
    return novastr;
  }

  function moeda(a, e, r, t) {
    let n = "";
    h = j = 0;
    u = tamanho2 = 0;
    l = ajd2 = "";
    o = window.Event ? t.which : t.keyCode;
    if (13 == o || 8 == o)
      return !0;
    if (n = String.fromCharCode(o),
      -1 == "0123456789".indexOf(n))
      return !1;
    for (u = a.value.length,
      h = 0; h < u && ("0" == a.value.charAt(h) || a.value.charAt(h) == r); h++)
      ;
    for (l = ""; h < u; h++)
      -1 != "0123456789".indexOf(a.value.charAt(h)) && (l += a.value.charAt(h));
    if (l += n,
      0 == (u = l.length) && (a.value = ""),
      1 == u && (a.value = "0" + r + "0" + l),
      2 == u && (a.value = "0" + r + l),
      u > 2) {
      for (ajd2 = "",
        j = 0,
        h = u - 3; h >= 0; h--)
        3 == j && (ajd2 += e,
          j = 0),
      ajd2 += l.charAt(h),
      j++;
      for (a.value = "",
        tamanho2 = ajd2.length,
        h = tamanho2 - 1; h >= 0; h--)
        a.value += ajd2.charAt(h);
      a.value += r + l.substr(u - 2, u)
    }
    return !1
  }

  function busca() {
    separacat1 = "";
    varcat1 = document.form4.cat1.value;
    if (varcat1 != '') {
      separacat1_ = varcat1.split("--");
      separacat1 = "";
      tam_cat1 = separacat1_.length - 1;
      for (var x = 0; tam_cat1 > x; x++) {
        if (x != 0) {
          separacat1 = separacat1 + "--" + separacat1_[x];
        } else {
          separacat1 = "/" + separacat1_[x];
        }
      }
      separacat1 = separacat1;
    } else {
      separacat1 = "/todos";
    }
    separacat3 = "";
    varcat3 = document.form4.cat3.value;
    if (varcat3 != '') {
      separacat3_ = varcat3.split("--");
      separacat3 = "";
      tam_cat3 = separacat3_.length - 1;
      for (var x = 0; tam_cat3 > x; x++) {
        if (x != 0) {
          separacat3 = separacat3 + "--" + separacat3_[x];
        } else {
          separacat3 = "/" + separacat3_[x];
        }
      }
      separacat3 = separacat3;
    } else {
      separacat3 = "/todos";
    }
    separacidade = "";
    varcidade = document.form4.cidade.value;
    if (varcidade != '') {
      separacidade_ = varcidade.split("--");
      separacidade = "";
      tam_cidade = separacidade_.length - 1;
      for (var x = 0; tam_cidade > x; x++) {
        if (x != 0) {
          separacidade = separacidade + "--" + separacidade_[x];
        } else {
          separacidade = "/" + separacidade_[x];
        }
      }
      separacidade = separacidade;
    } else {
      separacidade = "/todas";
    }
    separabairro = "/todos";
    separavalor = "";
    varvalorminimo_ = document.getElementById("valormin").value;
    varvalormaximo_ = document.getElementById("valormax").value;
    varvalormaximo = varvalormaximo_.replace(".", "");
    varvalorminimo = varvalorminimo_.replace(".", "");
    if (varvalorminimo == '') {
      varvalorminimo = "0";
    }
    if (varvalormaximo == '') {
      varvalormaximo = "10000001";
    }
    formataminimo = varvalorminimo.split(",")
    formatamaximo = varvalormaximo.split(",")
    varvalorminimo = varvalorminimo.replace(",", "")
    varvalormaximo = varvalormaximo.replace(",", "")
    varvalormedio = formataminimo[0] + "-" + formatamaximo[0];
    if (varvalormedio == '-') {
      separavalor = "/todos";
    } else {
      separavalor = varvalormedio.split(",");
      separavalor = "/" + separavalor[0].replace(".", "");
      separavalor = separavalor.replace('.', '');
      separavalor = separavalor.replace('.', '');
      separavalor = separavalor.replace(';', '-');
    }
    separacodigo = "";
    varcodigo = document.form4.codigo.value;
    if (varcodigo != '') {
      separacodigo = "/" + varcodigo;
    } else {
      separacodigo = "/todos";
    }
    separaquartos = "";
    varquartos = document.form4.quartos.value;
    if (varquartos != '') {
      separaquartos_ = varquartos.split("--");
      separaquartos = "";
      tam_quartos = separaquartos_.length - 1;
      for (var x = 0; tam_quartos > x; x++) {
        if (x != 0) {
          separaquartos = separaquartos + "--" + separaquartos_[x];
        } else {
          separaquartos = "/" + separaquartos_[x];
        }
      }
      separaquartos = separaquartos;
    } else {
      separaquartos = "/todos";
    }
    separasuites = "";
    varsuites = document.form4.suites.value;
    if (varsuites != '') {
      separasuites_ = varsuites.split("--");
      separasuites = "";
      tam_suites = separasuites_.length - 1;
      for (var x = 0; tam_suites > x; x++) {
        if (x != 0) {
          separasuites = separasuites + "--" + separasuites_[x];
        } else {
          separasuites = "/" + separasuites_[x];
        }
      }
      separasuites = separasuites;
    } else {
      separasuites = "/todos";
    }
    separablivre = "";
    varblivre = document.form4.input.value;
    if (varblivre != '') {
      separablivre = removerAcentosETrocarEspacos(varblivre);
      separablivre = retira_acentos(separablivre);
      separablivre = "----" + separablivre.toLowerCase();
    } else {
      separablivre = "----todos";
    }
    SuiteseLivre = separasuites + separablivre;
    var urlsite = "<?php echo $CadUrl;?>";
    urrl = separacat1 + separacat3 + separacidade + separabairro + separavalor + separacodigo + separaquartos + SuiteseLivre;
    document.form4.action = urlsite + "/filtro" + urrl + "/1";
  }

  function addFinalidade(cat1) {
    var newcat1 = cat1;
    var atualcat1 = document.getElementById("cat1").value;
    if (atualcat1.match(newcat1)) {
      document.getElementById("cat1").value = atualcat1.replace(newcat1 + "--", '');
    } else {
      document.getElementById("cat1").value = newcat1 + "--" + document.getElementById("cat1").value;
    }
  }

  function montacat3(parametro) {
    var newcat3 = parametro + "-";
    var atualcat3 = document.getElementById("cat3").value;
    if (atualcat3.match(newcat3)) {
      document.getElementById("cat3").value = atualcat3.replace(newcat3 + "--", '');
    } else {
      document.getElementById("cat3").value = newcat3 + "--" + document.getElementById("cat3").value;
    }
  }

  function montaCidade(parametro) {
    var newcidade = parametro;
    var atualcidade = document.getElementById("cidade").value;
    if (atualcidade.match(newcidade)) {
      document.getElementById("cidade").value = atualcidade.replace(newcidade + "--", '');
    } else {
      document.getElementById("cidade").value = newcidade + "--" + document.getElementById("cidade").value;
    }
  }

  function montaQuarto(parametro) {
    var newquarto = parametro;
    var atualquartos = document.getElementById("quartos").value;
    if (atualquartos.match(newquarto)) {
      document.getElementById("quartos").value = atualquartos.replace(newquarto + "--", '');
    } else {
      document.getElementById("quartos").value = newquarto + "--" + document.getElementById("quartos").value;
    }
  }

  function montaSuite(parametro) {
    var newsuite = parametro;
    var atalsuite = document.getElementById("suites").value;
    if (atalsuite.match(newsuite)) {
      document.getElementById("suites").value = atalsuite.replace(newsuite + "--", '');
    } else {
      document.getElementById("suites").value = newsuite + "--" + document.getElementById("suites").value;
    }
  }
</script>

<div class="filter-block">
  <div class="filter-form-block w-form">
    <form id="form4" name="form4" method="POST" action="<?php echo $CadUrl;?>/resultado-busca.php" Onsubmit="busca();" class="filter-form">
      <div class="w-layout-grid grid">
        <div data-hover="" data-delay="0" id="w-node-b34d3684a8d3-b7566632" class="dropdown w-dropdown">
          <div class="dropdown-toggle w-dropdown-toggle">
            <div class="w-icon-dropdown-toggle"></div>
            <div>Finalidade</div>
          </div>
          <nav class="dropdown-list w-dropdown-list">
            <div class="dropdown-base">
              <div class="checkbox-wrap">
                <input type="hidden" name="cat1" id="cat1">
                <label class="w-checkbox checkbox-filter">
                  <div <?php if (strpos($_GET['cat1'], "venda") === false) {?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters"<?php }else{ ?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters w--redirected-checked"<?php }?>></div>
                  <input onclick="addFinalidade('venda');" type="checkbox" id="finalidade" name="finalidade" style="opacity:0;position:absolute;z-index:-1"><span class="w-form-label">Venda</span>
                </label>
                <label class="w-checkbox checkbox-filter">
                  <div <?php if (strpos($_GET['cat1'], "locacao") === false) {?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters"<?php }else{ ?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters w--redirected-checked"<?php }?>></div>
                  <input onclick="addFinalidade('locacao');" type="checkbox" id="finalidade" name="finalidade" style="opacity:0;position:absolute;z-index:-1"><span class="w-form-label"><?php echo "Locação";?> </span>
                </label>
              </div>
            </div>
          </nav>
        </div>
        <?php
      $sql_cat3 = "SELECT ImoCat3, Cat3Codigo, imoLiberado, ImoCadCodigo, Cat3DescricaoSingular FROM tcategoria3, timoveis, tcidades where (ImoCat3 = Cat3Codigo) and (ImoCidCodigo = CidCodigo) and (ImoLiberado = 1) AND (ImoCadCodigo = '$usuario_codigo' or ImoCadCodigo = '97806')  GROUP BY Cat3Codigo ASC ORDER BY Cat3DescricaoSingular ASC";
      $mysqli_cat3 = mysqli_query($conecta,$sql_cat3);
          $sql_comercio = "SELECT ImoComercial FROM timoveis where (ImoLiberado = 1) AND (ImoCadCodigo = '$usuario_codigo' or ImoCadCodigo = '97806') and (ImoComercial <> '' and ImoComercial <> '0') and ImoCat3 = 89  GROUP BY ImoComercial ASC ORDER BY ImoComercial ASC";
      $mysqli_comercio = mysqli_query($conecta,$sql_comercio);
        $sql_cat3two = "SELECT ImoCat3, Cat3Codigo, imoLiberado, ImoCadCodigo,  Cat3DescricaoSingular FROM tcategoria3, timoveis, tcidades where (ImoCat3 = Cat3Codigo) and (ImoCidCodigo = CidCodigo)  AND (ImoCondominioFechado = '1') and (ImoLiberado = 1)  AND (ImoCadCodigo = '$usuario_codigo' or ImoCadCodigo = '97806')  GROUP BY Cat3Codigo ASC ORDER BY Cat3DescricaoSingular ASC";
      $mysqli_cat3two = mysqli_query($conecta,$sql_cat3two);
          ?>
        <div data-hover="" data-delay="0" id="w-node-b34d3684a8e5-b7566632" class="dropdown w-dropdown">
          <div class="dropdown-toggle w-dropdown-toggle">
            <div class="w-icon-dropdown-toggle"></div>
            <div>Categoria</div>
          </div>
          <nav class="dropdown-list w-dropdown-list">
            <div class="dropdown-base">
              <div class="checkbox-wrap">
                <input type="hidden" name="cat3" id="cat3">
                <?php while ($rstemp_cat3 = mysqli_fetch_assoc($mysqli_cat3)) { 
               $Cat3Codigo = $rstemp_cat3["Cat3Codigo"];                     
                     ?>
                <label class="w-checkbox checkbox-filter">
                  <div <?php if (strpos($_GET['cat3'], retiraAcentos($rstemp_cat3["Cat3DescricaoSingular"])) === false) {?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters"<?php }elseif (strpos($_GET['cat3'], retiraAcentos($rstemp_cat3["Cat3DescricaoSingular"]."condominio")) === false) { ?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters w--redirected-checked"<?php }else{ ?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters"<?php }?>></div>
                  <input type="checkbox" id="checkboxcat3" name="checkboxcat3" onclick="montacat3('<?php echo retiraAcentos($rstemp_cat3["Cat3DescricaoSingular"]);?>');" style="opacity:0;position:absolute;z-index:-1"><span class="w-form-label"><?php echo str_replace("Condomínio Fechado", "Condomínio", str_replace( "Lote/Terrenoamento", "Loteamento",str_replace( "Lote", "Lote/Terreno", $rstemp_cat3["Cat3DescricaoSingular"])));?></span>
                </label>
                <?php } ?>
                <?php while ($rstemp_cat3two = mysqli_fetch_assoc($mysqli_cat3two)) { 
               $Cat3Codigotwo = $rstemp_cat3two["Cat3Codigotwo"];                 
                 ?>
                <label class="w-checkbox checkbox-filter">
                  <div <?php if (strpos($_GET['cat3'], retiraAcentos($rstemp_cat3two["Cat3DescricaoSingular"])."condominio") === false) {?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters"<?php }else{ ?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters w--redirected-checked"<?php }?>></div>
                  <input type="checkbox" id="checkboxcat3" name="checkboxcat3" onclick="montacat3('<?php echo retiraAcentos($rstemp_cat3two["Cat3DescricaoSingular"]);?>condominio');" style="opacity:0;position:absolute;z-index:-1"><span class="w-form-label"><?php echo str_replace( "Lote/Loteamento", "Loteamento",str_replace( "Lote", "Terreno", $rstemp_cat3two["Cat3DescricaoSingular"]));?> em condomínio</span>
                </label>
                <?php } ?>
                <?php 
             $tipocomercio = "";
            while ($rstemp_comercio = mysqli_fetch_assoc($mysqli_comercio)) { 
               $tipocomercio = $rstemp_comercio["ImoComercial"];              
              ?>
                <label class="w-checkbox checkbox-filter">
                  <div class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters"></div>
                  <input type="checkbox" name="checkboxcat3" onclick="window.location = '<?php echo $CadUrl;?>/filtrocomercio/todos/ponto-comercial/<?php echo $tipocomercio; ?>';" style="opacity:0;position:absolute;z-index:-1"><span class="w-form-label"><?php echo $tipocomercio;?></span>
                </label>
                <?php } ?>
              </div>
            </div>
          </nav>
        </div>
        <?php          
 $sql_cid = "SELECT ImoCidCodigo, CidCodigo, ImoLiberado, ImoCadCodigo, CidCidade, CidEstado FROM tcidades, timoveis where (ImoCidCodigo = CidCodigo) and (ImoLiberado = 1) AND (ImoCadCodigo = '$usuario_codigo' or ImoCadCodigo = '97806') GROUP BY CidCidade ASC ORDER BY CidCidade ASC";
    $mysqli_cid = mysqli_query($conecta,$sql_cid);
    ?>
        <div data-hover="" data-delay="0" id="w-node-b34d3684a8f7-b7566632" class="dropdown w-dropdown">
          <div class="dropdown-toggle w-dropdown-toggle">
            <div class="w-icon-dropdown-toggle"></div>
            <div>Cidade</div>
          </div>
          <nav class="dropdown-list w-dropdown-list">
            <div class="dropdown-base">
              <div class="checkbox-wrap">
                <input type="hidden" name="cidade" id="cidade">
                <?php while ($rstemp_cid = mysqli_fetch_assoc($mysqli_cid)) { 
             $CidCodigo = $rstemp_cid["CidCodigo"];
            ?>
                <label class="w-checkbox checkbox-filter">
                  <div <?php if (strpos($_GET['cidade'], retiraAcentos($rstemp_cid["CidCidade"])) === false) {?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters"<?php }else{ ?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters w--redirected-checked"<?php }?> ></div>
                  <input type="checkbox" id="checkbox-2" name="checkbox-2" data-name="Checkbox 2" onclick="montaCidade('<?php echo retiraAcentos($rstemp_cid["CidCidade"]);?>');" style="opacity:0;position:absolute;z-index:-1"><span class="w-form-label"><?php echo $rstemp_cid["CidCidade"];?> - <?php echo $rstemp_cid["CidEstado"];?></span>
                </label>
                <?php } ?>
              </div>
            </div>
          </nav>
        </div>
        <?php          
 $sql_cid = "SELECT ImoCidCodigo, CidCodigo, ImoLiberado, ImoCadCodigo, CidCidade, CidEstado, ImoBairro FROM tcidades, timoveis where (ImoCidCodigo = CidCodigo) and (ImoLiberado = 1) AND (ImoCadCodigo = '$usuario_codigo' or ImoCadCodigo = '97806') GROUP BY ImoBairro ASC ORDER BY ImoBairro ASC";
    $mysqli_cid = mysqli_query($conecta,$sql_cid);
    ?>
        <div data-hover="" data-delay="0" id="w-node-b34d3684a8f7-b7566632" class="dropdown w-dropdown" style="display: none;">
          <div class="dropdown-toggle w-dropdown-toggle">
            <div class="w-icon-dropdown-toggle"></div>
            <div>Bairro</div>
          </div>
          <nav class="dropdown-list w-dropdown-list">
            <div class="dropdown-base">
              <div class="checkbox-wrap">
                <input type="hidden" name="bairro" id="bairro">
                <?php while ($rstemp_cid = mysqli_fetch_assoc($mysqli_cid)) { 
             $CidCodigo = $rstemp_cid["CidCodigo"];
            if ($rstemp_cid["ImoBairro"] != "ALTO DAS GREVILEAS") { 
            ?>
                <label class="w-checkbox checkbox-filter">
                  <div <?php if (strpos($_GET['bairro'], retiraAcentos($rstemp_cid["ImoBairro"])) === false) {?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters"<?php }else{ ?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters w--redirected-checked"<?php }?>></div>
                  <input type="checkbox" id="checkbox-2" name="checkbox-2" data-name="Checkbox 2" onclick="montaBairro('<?php echo retiraAcentos($rstemp_cid["ImoBairro"]);?>');" style="opacity:0;position:absolute;z-index:-1"><span class="w-form-label"><?php echo $rstemp_cid["ImoBairro"];?></span>
                </label>
                <?php } } ?>
              </div>
            </div>
          </nav>
        </div>
        <?php
      $sql_condominio = "SELECT ImoLoteamentoTitulo FROM timoveis WHERE (ImoCadCodigo = '97519') AND (ImoLiberado='1') GROUP BY ImoLoteamentoTitulo ORDER BY ImoLoteamentoTitulo ASC";
$mysqli_condominio1 = mysqli_query($conecta,$sql_condominio);
$x = 0; $ImoCondominios = "";
while ($mysqli_condominio = mysqli_fetch_assoc($mysqli_condominio1)) { 
   $condominioNovo = $mysqli_condominio["ImoLoteamentoTitulo"];
  $condominioNovo = $condominioNovo;
  if ($x==0) { 
     $ImoCondominios = $ImoCondominios . "".$condominioNovo."-";     
     } else { 
     $ImoCondominios = $ImoCondominios . "-".$condominioNovo."-";     
     }    
    $x = $x + 1;
} $ImoCondominios = strtoupper($ImoCondominios);
?>
        <style>
          .autocomplete-input {
            width: 100%;
            height: 60%;
            background-color: #f6f6f6;
            border: none;
            border-radius: 50px;
            margin: 12px 0px;
            min-height: 52px;
            padding-top: 16px;
            padding-bottom: 16px;
            padding-left: 30px;
            outline: none !important;
            position: relative;
          }

          .autocomplete-suggestions {
            position: absolute;
            background-color: white;
            margin: 5px;
            font-family: 'DM Sans', sans-serif;
            max-height: 200px;
            display: none;
            overflow-y: auto;
            z-index: 9999999;
          }

          .autocomplete-suggestions div {
            padding: 10px;
            cursor: pointer;
          }

          .autocomplete-suggestions div:hover {
            background-color: #f0f0f0;
          }

          .autocomplete-suggestions .highlight {
            background-color: #d3d3d3;
            /* Destaque para a sugestão selecionada */
          }
        </style>
        <!-- //--------------------------------------------------------------// -->
        <div data-hover="" data-delay="0" id="w-node-b34d3684a8e5-b7566632" class="dropdown w-dropdown" style="display:none;">
          <div class="dropdown-toggle w-dropdown-toggle">
            <div class="w-icon-dropdown-toggle"></div>
            <div>Quartos</div>
          </div>
          <nav class="dropdown-list w-dropdown-list">
            <div class="dropdown-base">
              <div class="checkbox-wrap">
                <input type="hidden" name="quartos" id="quartos">
                <label class="w-checkbox checkbox-filter">
                  <div <?php if (strpos($_GET['quartos'], "1") === false) {?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters"<?php }else{ ?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters w--redirected-checked"<?php }?>></div>
                  <input type="checkbox" id="checkbox-2" name="checkbox-2" data-name="Checkbox 2" onclick="montaQuarto('1');" style="opacity:0;position:absolute;z-index:-1"><span class="w-form-label">1 Quarto</span>
                </label>
                <label class="w-checkbox checkbox-filter">
                  <div <?php if (strpos($_GET['quartos'], "2") === false) {?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters"<?php }else{ ?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters w--redirected-checked"<?php }?>></div>
                  <input type="checkbox" id="checkbox-2" name="checkbox-2" data-name="Checkbox 2" onclick="montaQuarto('2');" style="opacity:0;position:absolute;z-index:-1"><span class="w-form-label">2 Quartos</span>
                </label>
                <label class="w-checkbox checkbox-filter">
                  <div <?php if (strpos($_GET['quartos'], "3") === false) {?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters"<?php }else{ ?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters w--redirected-checked"<?php }?>></div>
                  <input type="checkbox" id="checkbox-2" name="checkbox-2" data-name="Checkbox 2" onclick="montaQuarto('3');" style="opacity:0;position:absolute;z-index:-1"><span class="w-form-label">3 Quartos</span>
                </label>
                <label class="w-checkbox checkbox-filter">
                  <div <?php if (strpos($_GET['quartos'], "4") === false) {?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters"<?php }else{ ?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters w--redirected-checked"<?php }?>></div>
                  <input type="checkbox" id="checkbox-2" name="checkbox-2" data-name="Checkbox 2" onclick="montaQuarto('4');" style="opacity:0;position:absolute;z-index:-1"><span class="w-form-label">4 Quartos</span>
                </label>
                <label class="w-checkbox checkbox-filter">
                  <div <?php if (strpos($_GET['quartos'], "5") === false) {?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters"<?php }else{ ?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters w--redirected-checked"<?php }?>></div>
                  <input type="checkbox" id="checkbox-2" name="checkbox-2" data-name="Checkbox 2" onclick="montaQuarto('5');" style="opacity:0;position:absolute;z-index:-1"><span class="w-form-label">5 Quartos</span>
                </label>
                <label class="w-checkbox checkbox-filter">
                  <div <?php if (strpos($_GET['quartos'], "6") === false) {?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters"<?php }else{ ?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters w--redirected-checked"<?php }?>></div>
                  <input type="checkbox" id="checkbox-2" name="checkbox-2" data-name="Checkbox 2" onclick="montaQuarto('6');" style="opacity:0;position:absolute;z-index:-1"><span class="w-form-label">6 Quartos</span>
                </label>
                <label class="w-checkbox checkbox-filter">
                  <div <?php if (strpos($_GET['quartos'], "7") === false) {?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters"<?php }else{ ?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters w--redirected-checked"<?php }?>></div>
                  <input type="checkbox" id="checkbox-2" name="checkbox-2" data-name="Checkbox 2" onclick="montaQuarto('7');" style="opacity:0;position:absolute;z-index:-1"><span class="w-form-label">7 Quartos</span>
                </label>
              </div>
            </div>
          </nav>
        </div>
        <div data-hover="" data-delay="0" id="w-node-b34d3684a8e5-b7566632" class="dropdown w-dropdown"style="display:none;">
          <div class="dropdown-toggle w-dropdown-toggle">
            <div class="w-icon-dropdown-toggle"></div>
            <div><?php echo "Suítes"; ?></div>
          </div>
          <nav class="dropdown-list w-dropdown-list">
            <div class="dropdown-base">
              <div class="checkbox-wrap">
                <input type="hidden" name="suites" id="suites">
                <label class="w-checkbox checkbox-filter">
                  <div <?php if (strpos($_GET['suites'], "1") === false) {?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters"<?php }else{ ?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters w--redirected-checked"<?php }?>></div>
                  <input type="checkbox" id="checkbox-2" name="checkbox-2" data-name="Checkbox 2" onclick="montaSuite('1');" style="opacity:0;position:absolute;z-index:-1"><span class="w-form-label">1 <?php echo("Suítes")?></span>
                </label>
                <label class="w-checkbox checkbox-filter">
                  <div <?php if (strpos($_GET['suites'], "2") === false) {?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters"<?php }else{ ?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters w--redirected-checked"<?php }?>></div>
                  <input type="checkbox" id="checkbox-2" name="checkbox-2" data-name="Checkbox 2" onclick="montaSuite('2');" style="opacity:0;position:absolute;z-index:-1"><span class="w-form-label">2 <?php echo("Suítes")?></span>
                </label>
                <label class="w-checkbox checkbox-filter">
                  <div <?php if (strpos($_GET['suites'], "3") === false) {?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters"<?php }else{ ?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters w--redirected-checked"<?php }?>></div>
                  <input type="checkbox" id="checkbox-2" name="checkbox-2" data-name="Checkbox 2" onclick="montaSuite('3');" style="opacity:0;position:absolute;z-index:-1"><span class="w-form-label">3 <?php echo("Suítes")?></span>
                </label>
                <label class="w-checkbox checkbox-filter">
                  <div <?php if (strpos($_GET['suites'], "4") === false) {?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters"<?php }else{ ?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters w--redirected-checked"<?php }?>></div>
                  <input type="checkbox" id="checkbox-2" name="checkbox-2" data-name="Checkbox 2" onclick="montaSuite('4');" style="opacity:0;position:absolute;z-index:-1"><span class="w-form-label">4 <?php echo("Suítes")?></span>
                </label>
                <label class="w-checkbox checkbox-filter">
                  <div <?php if (strpos($_GET['suites'], "5") === false) {?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters"<?php }else{ ?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters w--redirected-checked"<?php }?>></div>
                  <input type="checkbox" id="checkbox-2" name="checkbox-2" data-name="Checkbox 2" onclick="montaSuite('5');" style="opacity:0;position:absolute;z-index:-1"><span class="w-form-label">5 <?php echo("Suítes")?></span>
                </label>
                <label class="w-checkbox checkbox-filter">
                  <div <?php if (strpos($_GET['suites'], "6") === false) {?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters"<?php }else{ ?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters w--redirected-checked"<?php }?>></div>
                  <input type="checkbox" id="checkbox-2" name="checkbox-2" data-name="Checkbox 2" onclick="montaSuite('6');" style="opacity:0;position:absolute;z-index:-1"><span class="w-form-label">6 <?php echo("Suítes")?></span>
                </label>
                <label class="w-checkbox checkbox-filter">
                  <div <?php if (strpos($_GET['suites'], "7") === false) {?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters"<?php }else{ ?>class="w-checkbox-input w-checkbox-input--inputType-custom checkbox-filters w--redirected-checked"<?php }?>></div>
                  <input type="checkbox" id="checkbox-2" name="checkbox-2" data-name="Checkbox 2" onclick="montaSuite('7');" style="opacity:0;position:absolute;z-index:-1"><span class="w-form-label">7 <?php echo("Suítes")?></span>
                </label>
              </div>
            </div>
          </nav>
        </div>
        <style>
          /* Overrides for range slider skin */
          .irs {
            height: 40px;
          }

          .irs-with-grid {
            height: 85px
          }

          .irs-line {
            background-color: rgba(0, 0, 0, 0.0);
            border: 2px, solid, #FFF;
            height: 12px;
            top: 35px
          }

          .irs-line-left {
            background-color: rgba(0, 0, 0, 0.0);
            border: 2px, solid, #FFF;
            height: 12px;
            background-position: 0 -30px
          }

          .irs-line-mid {
            background-color: rgba(0, 0, 0, 0.0);
            border: 2px, solid, #FFF;
            height: 12px;
            background-position: 0 0
          }

          .irs-line-right {
            background-color: rgba(0, 0, 0, 0.0);
            border: 2px, solid, #FFF;
            height: 12px;
            background-position: 100% -30px
          }

          .irs-bar {
            height: 12px;
            top: 35px;
            background-position: 0 -60px;
            background-color: #ab936f;
            background-image: none;
            !important
          }

          .irs-bar-edge {
            top: 35px;
            height: 12px;
            width: 15px;
            background-color: #FFF;
            background-image: none;
            !important -webkit-border-top-left-radius: 4px;
            -webkit-border-bottom-left-radius: 4px;
            border-top-left-radius: 4px;
            border-bottom-left-radius: 4px
          }

          .irs-shadow {
            height: 3px;
            top: 35px;
            background: #000;
            opacity: .25
          }

          .lt-ie9 .irs-shadow {
            filter: alpha(opacity=25)
          }

          .irs-slider {
            width: 25px;
            height: 25px;
            top: 29px;
            background-position: 0 -120px;
            background-image: none;
            background-color: #ab936f;
            border-radius: 100%;
            transition: background-color 200ms ease-in
          }

          .irs-slider.state_hover,
          .irs-slider:hover {
            width: 25px;
            height: 25px;
            top: 29px;
            background-position: 0 -120px;
            background-image: none;
            background-color: #ab936f;
            border-radius: 100%
          }

          .irs-min,
          .irs-max {
            color: #000;
            font-size: 1em;
            line-height: 1em;
            text-shadow: none;
            top: 0;
            padding: 5px;
            margin-bottom: 25px;
            background: #ab936f;
            -moz-border-radius: 4px;
            border-radius: 4px
          }

          .irs-from,
          .irs-to,
          .irs-single {
            color: #fff;
            font-size: 1em;
            line-height: 1em;
            text-shadow: none;
            padding: 5px;
            margin-bottom: 25px;
            background: #ab936f;
            -moz-border-radius: 4px;
            border-radius: 4px
          }

          .irs-from:after,
          .irs-to:after,
          .irs-single:after {
            position: absolute;
            display: none;
            content: "";
            bottom: -5px;
            left: 50%;
            width: 0;
            height: 0;
            margin-left: -3px;
            overflow: hidden;
            border: 3px solid transparent;
            border-top-color: #ab936f;
          }

          .irs-grid-pol {
            background: #ccc
          }

          .irs-grid-text {
            color: #fff
          }

          /* Getting rid of that ugly textarea resize-corner */
          textarea {
            resize: none
          }

          /* textarea scrollbar fixings */
          textarea.area.field.w-input::-webkit-scrollbar {
            width: 14px;
            height: 18px;
          }

          textarea.area.field.w-input::-webkit-scrollbar-thumb {
            height: 6px;
            border: 4px solid rgba(0, 0, 0, 0);
            background-clip: padding-box;
            -webkit-border-radius: 7px;
            background-color: #ab936f;
            -webkit-box-shadow: inset -1px -1px 0px rgba(0, 0, 0, 0.05), inset 1px 1px 0px rgba(0, 0, 0, 0.05);
          }

          textarea.area.field.w-input::-webkit-scrollbar-button {
            width: 0;
            height: 0;
            display: none;
          }

          textarea.area.field.w-input::-webkit-scrollbar-corner {
            background-color: transparent;
          }

          * {
            box-sizing: border-box;
          }

          /* the container must be positioned relative */
          input[type=text] {
            width: 100%;
          }
        </style>
        <input class="text-field-2 w-node-f9c30279301b-096cc69e w-input" type="text" name="valormin" onkeypress="return(moeda(this,'.',',',event))" placeholder="Valor mínimo" id="valormin" style="display: none;">
        <input class="text-field-2 w-node-f9c30279301b-096cc69e w-input" type="text" name="valormax" onkeypress="return(moeda(this,'.',',',event))" placeholder="Valor máximo" id="valormax" style="display: none;">
        <!-- <div id="autocomplete-condominio" data-hover="" data-delay="0" id="w-node-b34d3684a909-b7566632" > -->
        <input class="text-field-2 w-input" type="text" name="blivre" placeholder="<?php echo("Busca por condomínio")?>" autocomplete="off" id="input" style="display: none;">
        <!-- <div id="suggestions-condominio" class="autocomplete-suggestions"></div> -->
        <!-- </div> -->
        <div data-hover="" data-delay="0" id="w-node-b34d3684a909-b7566632">
          <input type="text" class="text-field-2 w-input" name="codigo" placeholder="<?php echo("Código")?>" id="codigo">
        </div>
        <input type="submit" value="Buscar" id="w-node-b34d3684a924-b7566632" class="submit-button w-button">
      </div>
    </form>
  </div>
</div>

<script type="text/javascript">
  (function () {
    var form = document.getElementById('form4');
    if (!form) {
      return;
    }

    var dropdowns = form.querySelectorAll('.dropdown.w-dropdown');

    function closeDropdown(dropdown) {
      var list = dropdown.querySelector('.dropdown-list');
      var toggle = dropdown.querySelector('.dropdown-toggle');

      dropdown.classList.remove('w--open');
      if (list) {
        list.classList.remove('w--open');
      }
      if (toggle) {
        toggle.setAttribute('aria-expanded', 'false');
      }
    }

    function openDropdown(dropdown) {
      var list = dropdown.querySelector('.dropdown-list');
      var toggle = dropdown.querySelector('.dropdown-toggle');

      dropdown.classList.add('w--open');
      if (list) {
        list.classList.add('w--open');
      }
      if (toggle) {
        toggle.setAttribute('aria-expanded', 'true');
      }
    }

    function closeAll(exceptDropdown) {
      dropdowns.forEach(function (dropdown) {
        if (dropdown !== exceptDropdown) {
          closeDropdown(dropdown);
        }
      });
    }

    dropdowns.forEach(function (dropdown) {
      var toggle = dropdown.querySelector('.dropdown-toggle');
      var list = dropdown.querySelector('.dropdown-list');

      if (!toggle || !list || dropdown.style.display === 'none') {
        return;
      }

      toggle.setAttribute('role', 'button');
      toggle.setAttribute('tabindex', '0');
      toggle.setAttribute('aria-expanded', 'false');

      toggle.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();

        var isOpen = list.classList.contains('w--open');
        closeAll(dropdown);

        if (!isOpen) {
          openDropdown(dropdown);
        }
      });

      toggle.addEventListener('keydown', function (event) {
        if (event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          toggle.click();
        }

        if (event.key === 'Escape') {
          closeDropdown(dropdown);
        }
      });

      list.addEventListener('click', function (event) {
        event.stopPropagation();
      });
    });

    document.addEventListener('click', function () {
      closeAll();
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        closeAll();
      }
    });
  })();
</script>

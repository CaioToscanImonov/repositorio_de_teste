<?php
session_start();
session_unset();
session_destroy();
session_write_close();
session_start();
$_SESSION['upload_id'] = uniqid('upload_', true);
//comandos realacionados a sessão que será utilizada para o nome dos arquivos
?>

<!DOCTYPE html><!--  This site was created in Webflow. https://webflow.com  --><!--  Last Published: Mon Feb 24 2025 14:11:30 GMT+0000 (Coordinated Universal Time)  -->
<html data-wf-page="67b8b0f3d99809c0c015814f" data-wf-site="67b8b0f3d99809c0c0158149">
<head>
  <meta charset="utf-8">
  <title>Ficha Cadastral Fiadores | Dubai Imobiliária</title>
  <meta content="width=device-width, initial-scale=1" name="viewport">
  <meta content="Webflow" name="generator">
  <link href="https://imonov51.hospedagemdesites.ws/css-ficha-cadastral/normalize.css" rel="stylesheet" type="text/css">
  <link href="https://imonov51.hospedagemdesites.ws/css-ficha-cadastral/webflow.css" rel="stylesheet" type="text/css">
  <link href="https://imonov51.hospedagemdesites.ws/css-ficha-cadastral/dubai.webflow.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin="anonymous">
  <script src="https://ajax.googleapis.com/ajax/libs/webfont/1.6.26/webfont.js" type="text/javascript"></script>
  <script type="text/javascript">WebFont.load({  google: {    families: ["Montserrat:100,100italic,200,200italic,300,300italic,400,400italic,500,500italic,600,600italic,700,700italic,800,800italic,900,900italic"]  }});</script>
  <script type="text/javascript">!function(o,c){var n=c.documentElement,t=" w-mod-";n.className+=t+"js",("ontouchstart"in o||o.DocumentTouch&&c instanceof DocumentTouch)&&(n.className+=t+"touch")}(window,document);</script>
  <link href="https://imonov51.hospedagemdesites.ws/images/favicon.png" rel="shortcut icon" type="image/x-icon">
  <link href="https://imonov51.hospedagemdesites.ws/images/favicon.png" rel="apple-touch-icon">
  <meta property="og:image" content="https://imonov51.hospedagemdesites.ws/images/imobiliaria.jpg"/>
</head>

<style>
  @media print {

            .div-block-6{
                display: block !important;
            }

            .div-block-3 {
              display: block !important;

            }
            .div-block-8 {
              display: block !important;
            }
            .div-block-7 {
              display: block !important;
            }

            .text-field-2 {
              width: 100% !important;
            }
      
            #apagar1,  #apagar2 {
              display: none !important;
            }

            .text-field-3 {
              width: 20% !important;
          }
        }

</style>

<script>
  function mascara_numero(event) {
      event.target.value = event.target.value.replace(/\D/g, '');
   }

  function esconde_apartamento(param){
      document.getElementById('esconde_apartamento').style.display = param
  }

  function mascara_valor(event) {
      let valor = event.target.value;
      valor = valor.replace(/\D/g, '');

      if (valor.length > 2) {
       valor = valor.replace(/(\d{2})$/, ',$1');
      }

      valor = valor.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
      event.target.value = valor;
    }

   function mascara_cpf(event) {
      let valor = event.target.value;
      valor = valor.replace(/\D/g, '');
      if (valor.length <= 3) {
        valor = valor.replace(/(\d{3})/, '$1');
      } else if (valor.length <= 6) {
        valor = valor.replace(/(\d{3})(\d{1,})/, '$1.$2');
      } else if (valor.length <= 9) {
        valor = valor.replace(/(\d{3})(\d{3})(\d{1,})/, '$1.$2.$3');
      } else {
       valor = valor.replace(/(\d{3})(\d{3})(\d{3})(\d{1,})/, '$1.$2.$3-$4');
     }
    event.target.value = valor;
  }

  function mascara_rg(event) {
    let valor = event.target.value;
    valor = valor.replace(/\D/g, '');

    if (valor.length <= 2) {
      valor = valor.replace(/(\d{2})/, '$1');
    } else if (valor.length <= 5) {
      valor = valor.replace(/(\d{2})(\d{1,})/, '$1.$2');
    } else if (valor.length <= 8) {
      valor = valor.replace(/(\d{2})(\d{3})(\d{1,})/, '$1.$2.$3');
    } else {
      valor = valor.replace(/(\d{2})(\d{3})(\d{3})(\d{1,})/, '$1.$2.$3-$4');
    }
    event.target.value = valor;
   }

   function mascara_celular(event) {
      let valor = event.target.value;
      valor = valor.replace(/\D/g, '');
      if (valor.length <= 2) {
        valor = valor.replace(/(\d{2})/, '($1');
      } else if (valor.length <= 6) {
        valor = valor.replace(/(\d{2})(\d{5})/, '($1) $2');
      } else {
        valor = valor.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
      }
        event.target.value = valor;
    }

    function mascara_telefone(event) {
     let valor = event.target.value;
     valor = valor.replace(/\D/g, '');

     if(valor.length <= 2) {
        valor = valor.replace(/(\d{2})/, '($1');
     }else if(valor.length <= 5) {
        valor = valor.replace(/(\d{2})(\d{4})/, '($1) $2');
     }else{
        valor = valor.replace(/(\d{2})(\d{4})(\d{4}).*/, '($1) $2-$3');
     }
    event.target.value = valor;
  }
        
</script>




<body class="body">
  <div class="div-block">
    <a href="https://imonov51.hospedagemdesites.ws/">
    <div id="w-node-_6a288fa7-e965-39c0-4e61-66cde630ae8f-08b7132f">
      <img src="https://imonov51.hospedagemdesites.ws/images/logomarca.png" loading="lazy" width="262" sizes="(max-width: 479px) 98vw, (max-width: 767px) 34vw, 262px" alt="" srcset="https://imonov51.hospedagemdesites.ws/images/logomarca.png 500w, https://imonov51.hospedagemdesites.ws/images/logomarca.png 800w, https://imonov51.hospedagemdesites.ws/images/logomarca.png 838w" style="    width: 85%;">
    </div>
    </a>
    <div>
      <p class="paragraph">Av. Gastão Vidigal, 3342<br>Jardim Leblon, Maringá<br><strong class="bold-text-3">Maringá - PR</strong><br><strong class="bold-text-2">CRECI: 5081-J</strong><br><strong class="bold-text">(44) 3354 - 6400</strong><br>imonov51.hospedagemdesites.ws</p>
    </div>
  </div>

<!-- Imovel -->
<?php

$codigo = $_GET["codigo"];
$host = "fichas_dubai.vpshost5790.mysql.dbaas.com.br";
$username = "fichas_dubai";
$password = "dubaifichA123@";
$dbname = "fichas_dubai";
$conn = mysqli_connect($host, $username, $password, $dbname);

$sql = "SELECT * FROM imovel WHERE numero_cadastro = '$codigo'";
$result = mysqli_query($conn, $sql);

if ($row = mysqli_fetch_assoc($result)) {
  $codigo_imovel = $row['codigo_imovel'];
  $codigo_proprietario = $row['codigo_proprietario'];
  $tipo_imovel = $row['tipo_imovel'];
  $endereco = $row['endereco'];
  $numero = $row['numero'];
  $bairro = $row['bairro'];
  $apto = $row['apto'];
  $edificio = $row['edificio'];
  $numero_cadastro = $row['numero_cadastro'];
  $tipo_cadastro = $row['tipo_cadastro'];
} 


?>


  <div class="div-block-2"> 
    <p class="paragraph-2">FICHA CADASTRAL - FIADORES</p>
    <?php if($codigo <> '000'){ ?>
    <p class="paragraph-2 esquerda">USO EXCLUSIVO DA IMOBILIÁRIA</p>
    <?php } ?>
    <div class="w-form">
      <form id="email-form" name="email-form" data-name="Email Form" method="POST" data-wf-page-id="67b8b0f3d99809c0c015814f" data-wf-element-id="f42d6f12-24bb-51c6-bd99-c2dba5b8d327" action="https://imonov51.hospedagemdesites.ws/processa-fiador-teste.php">
        <?php if($codigo <> '000'){ ?>
        <div class="div-block-3">
          <div id="w-node-_34355a0d-34b9-7883-4d3d-6861d5bb6d46-c015814f" class="div-block-4">
            <p class="paragraph-3">CÓDIGO DO IMÓVEL:</p>
            <input class="text-field-2 w-input" maxlength="11" name="codigo_imovel" data-name="Field" placeholder="" type="text" id="field" value="<?php echo $codigo_imovel; ?>" oninput="mascara_numero(event);" required>
          </div>
          <div id="w-node-_668ed06b-0ec8-52b8-8e84-2863c2675ca9-c015814f" class="div-block-4">
            <p class="paragraph-3">CÓDIGO PROPRIETÁRIO:</p>
            <input class="text-field-2 w-input" maxlength="11" name="codigo_proprietario" data-name="Field 2" placeholder="" type="text" id="field-2" value="<?php echo $codigo_proprietario; ?>" oninput="mascara_numero(event);" required>
          </div>
        </div>
        <div class="text-block">TIPO DE IMÓVEL:</div>
        <label class="w-checkbox checkbox-field">
          <input type="radio" id="checkbox" name="tipo_imovel" data-name="Checkbox" class="w-checkbox-input" value="Casa Residencial" <?php if($tipo_imovel == "Casa Residencia"){ ?> checked <?php } ?> required onclick="esconde_apartamento('none');">
          <span class="w-form-label" for="checkbox">
            Casa Res. -
          </span>
        </label>
        <label class="w-checkbox checkbox-field">
          <input type="radio" id="checkbox-2" name="tipo_imovel" data-name="Checkbox 2" class="w-checkbox-input" value="Comercial" <?php if($tipo_imovel == "Comercial"){ ?> checked <?php } ?> required onclick="esconde_apartamento('none');">
          <span class="w-form-label" for="checkbox-2">
            Comercial -
          </span>
        </label>
        <label class="w-checkbox checkbox-field">
          <input type="radio" id="checkbox-3" name="tipo_imovel" data-name="Checkbox 3" class="w-checkbox-input" value="Apartamento" <?php if($tipo_imovel == "Apartamento"){ ?> checked <?php } ?> required onclick="esconde_apartamento('block');">
          <span class="w-form-label" for="checkbox-3">
            Aptº  -
          </span>
        </label>

         <?php 
          if($tipo_imovel == "Apartamento"){ ?>
              <script>
                document.addEventListener('DOMContentLoaded', function() {
                  esconde_apartamento('block');
                });
              </script>
          <?php } ?>
          

        <label class="w-checkbox checkbox-field">
          <input type="radio" id="checkbox-4" name="tipo_imovel" data-name="Checkbox 4" class="w-checkbox-input" value="Sobrado" <?php if($tipo_imovel == "Sobrado"){ ?> checked <?php } ?> required onclick="esconde_apartamento('none');">
          <span class="w-form-label" for="checkbox-4" >
            Sobrado -
          </span>
        </label>
        <label class="w-checkbox checkbox-field">
          <input type="radio" id="checkbox-5" name="tipo_imovel" data-name="Checkbox 5" class="w-checkbox-input"  value="Sala" <?php if($tipo_imovel == "Sala"){ ?> checked <?php } ?> required onclick="esconde_apartamento('none');">
          <span class="w-form-label" for="checkbox-5" >
            Sala -
          </span>
        </label>
        <label class="w-checkbox checkbox-field">
          <input type="radio" id="checkbox-6" name="tipo_imovel" data-name="Checkbox 6" class="w-checkbox-input" value="Galpão" <?php if($tipo_imovel == "Galpão"){ ?> checked <?php } ?> required onclick="esconde_apartamento('none');">
          <span class="w-form-label" for="checkbox-6" >
            Galpão -
          </span>
        </label>
        <label class="w-checkbox checkbox-field">
          <input type="radio" id="checkbox-7" name="tipo_imovel" data-name="Checkbox 7" class="w-checkbox-input" value="Terreno" <?php if($tipo_imovel == "Terreno"){ ?> checked <?php } ?> required onclick="esconde_apartamento('none');">
          <span class="w-form-label" for="checkbox-7" >
            Terreno
          </span>
        </label>

        <label class="w-checkbox checkbox-field">
          <input type="radio" id="checkbox-7" name="tipo_imovel" data-name="Checkbox 7" class="w-checkbox-input" value="Quitinete" <?php if($tipo_imovel == "Quitinete"){ ?> checked <?php } ?> required onclick="esconde_apartamento('none');">
          <span class="w-form-label" for="checkbox-7" >
            Quitinete
          </span>
        </label>

         

        <div class="div-block-5">
          <div class="div-block-4">
            <p class="paragraph-3">ENDEREÇO:</p><input class="text-field-2 w-input" maxlength="255" name="endereco_fiador" data-name="Field 3" placeholder="" type="text" id="endereco_fiador" value="<?php echo $endereco; ?>" required>
          </div>
          <div class="div-block-4">
            <p class="paragraph-3">N°</p><input class="text-field-2 w-input" maxlength="10" name="endereco_numero_fiador" data-name="Field 3" placeholder="" type="text" id="endereco_numero_fiador" value="<?php echo $numero; ?>" oninput="mascara_numero(event);" required>
          </div>
        </div>
        <div class="div-block-6" style="grid-template-columns: 1fr 1fr 1fr;">
          <div class="div-block-4">
            <p class="paragraph-3">BAIRRO:</p>
            <input class="text-field-2 w-input" maxlength="100" name="bairro_fiador" data-name="Bairro" placeholder="" type="text" id="bairro_fiador" value="<?php echo $bairro;?>" required>
          </div>
          <div id="esconde_apartamento" style="display: none;">
            <div class="div-block-4">
              <p class="paragraph-3">APARTAMENTO:</p>
              <input class="text-field-2 w-input" maxlength="10" name="apartamento_fiador" data-name="Apto" placeholder="" type="text" id="apartamento_fiador" value="<?php echo $apto;?>" oninput="mascara_numero(event);">
            </div>
            <div class="div-block-4">
              <p class="paragraph-3">EDIFÍCIO:</p>
              <input class="text-field-2 w-input" maxlength="20" name="edificio_fiador" data-name="Edificio" placeholder="" type="text" id="edificio_fiador" value="<?php echo $edificio;?>">
            </div>
          </div>
        </div> 

        <?php } ?>
        <!------ Fim do trecho de imóvel ----->

        <?php 
      
          $sql = "SELECT * FROM informacoes_pessoais_basicas WHERE numero_cadastro = '$codigo'";
          $result = mysqli_query($conn, $sql);
          
          if ($row = mysqli_fetch_assoc($result)) {
            $nome_completo = $row['nome_completo'];
            $data_nascimento = $row['data_nascimento'];
            $estado_civil = $row['estado_civil'];
            $cpf = $row['cpf'];
            $atividade_economica = $row['atividade_economica']; 
            $rg = $row['rg'];
            $data_rg = $row['data_rg'];
            $nacionalidade = $row['nacionalidade'];
            $naturalidade = $row['naturalidade'];
            $nome_pai = $row['nome_pai'];
            $nome_mae = $row['nome_mae'];
            $telefone_comercial = $row['telefone_comercial'];
            $telefone_residencial = $row['telefone_residencial'];
            $telefone_celular1_fiador = $row['telefone_celular1'];
            $telefone_celular2_fiador = $row['telefone_celular2'];
            $email = $row['email'];
            $profissao = $row['profissao'];
            $cargo = $row['cargo'];
            $atividade_economica = $row['atividade_economica'];
            $salario_fixo = $row['salario_fixo'];
            $renda_presumida = $row['renda_presumida'];
            $empresa = $row['empresa'];
            $endereco_empresa = $row['endereco_empresa'];
            $telefone_empresa = $row['telefone_empresa'];
            $ramal_empresa = $row['ramal_empresa'];
            $celular_empresa = $row['celular_empresa'];
            $responsavel_empresa = $row['responsavel_empresa'];
            $data_inicio_trabalho = $row['data_inicio_trabalho'];
            $tempo_servico = $row['tempo_servico'];
            $tipo_cadastro = $row['tipo_cadastro'];
            $numero_cadastro = $row['numero_cadastro'];
            $endereco_fiador = $row['endereco_resindencial'];
            $n_endereco_fiador = $row['n_endereco'];
            $bairro_fiador = $row['bairro'];
            $cidade_fiador = $row['cidade'];
            $estado_fiador = $row['estado'];
        } 
      ?>


        <!------ Ínicio das informaçõea pessoais ----->
        <p class="paragraph-4"><strong>AVISO IMPORTANTE</strong>
            <strong>– </strong>É <strong>imprescindí</strong>vel que a ficha esteja DEVIDAMENTE PREENCHIDA para ser encaminhada ao setor de análise de cadastro. <strong style="color: red;">TODOS OS CAMPOS DESSE FORMULÁRIO SÃO OBRIGATÓRIOS.</strong>
        </p>
        <div class="div-block-4">
          <p class="paragraph-3">NOME COMPLETO:</p>
          <input class="text-field-2 w-input" maxlength="250" name="nome_completo_fiador" data-name="Field 4" placeholder="" type="text" id="nome_completo_fiador" value="<?php echo $nome_completo; ?>" required>
        </div>
        <div>
          <div class="div-block-7">
            <div class="div-block-4">
              <p class="paragraph-3">DATA DE NASCIMENTO:</p><input class="text-field-2 w-input" maxlength="8" name="data_nascimento_fiador" data-name="Field 4" placeholder="" type="date" id="data_nascimento_fiador" value="<?php echo $data_nascimento; ?>" required>
            </div>
            <div>
            <label class="w-checkbox checkbox-field">
                <input type="radio" id="casado" name="estado_civil_fiador" value="Casado(a)" class="w-checkbox-input" <?php if($estado_civil == "Casado(a)"){ ?> checked <?php } ?> onclick="exibe_conjuge()" required>
                <span class="w-form-label" for="casado">CASADO(A)</span>
            </label>
            <label class="w-checkbox checkbox-field">
                <input type="radio" id="solteiro" name="estado_civil_fiador" value="Solteiro(a)" class="w-checkbox-input" selected <?php if($estado_civil == "Solteiro(a)"){ ?> checked <?php } ?> onclick="esconde_conjugue()" required>
                <span class="w-form-label" for="solteiro">SOLTEIRO(A)</span>
            </label>
            <label class="w-checkbox checkbox-field">
                <input type="radio" id="uniao_estavel" name="estado_civil_fiador" value="União Estável" class="w-checkbox-input" <?php if($estado_civil  == "União Estável"){ ?> checked <?php } ?> onclick="exibe_conjuge()" required>
                <span class="w-form-label" for="uniao_estavel">UNIÃO ESTÁVEL</span>
            </label>
            <label class="w-checkbox checkbox-field">
                <input type="radio" id="divorciado" name="estado_civil_fiador" value="Divorciado" class="w-checkbox-input" <?php if($estado_civil == "Divorciado"){ ?> checked <?php } ?> onclick="esconde_conjugue()" required>
                <span class="w-form-label" for="divorciado">DIVORCIADO(A)</span>
            </label>

            <label class="w-checkbox checkbox-field">
                <input type="radio" id="viuvo" name="estado_civil_fiador" value="Viuvo" class="w-checkbox-input" <?php if($estado_civil == "Viuvo"){ ?> checked <?php } ?> onclick="esconde_conjugue()" required>
                <span class="w-form-label" for="divorciado">VIÚVO(A)</span>
            </label>
            </div>
          </div>
        </div>

        <script>
          function exibe_conjuge(){
            document.getElementById("informacoes_conjuge").style.display = "block";
          }

          function esconde_conjugue(){  
            document.getElementById("informacoes_conjuge").style.display = "none";
          }
        </script>

        <script>
          function exibe_empresa(){
            document.getElementById("informacoes_empresa").style.display = "block";
          }

          function esconde_empresa(){  
            document.getElementById("informacoes_empresa").style.display = "none";
          }

          function exibe_empresa_conjuge(){
            document.getElementById("informacoes_empresa_conjuge").style.display = "block";
          }

          function esconde_empresa_conjuge(){  
            document.getElementById("informacoes_empresa_conjuge").style.display = "none";
          }

        </script>

        <div class="div-block-8">
          <div class="div-block-4">
            <p class="paragraph-3">CPF Nº</p>
            <input class="text-field-2 w-input" maxlength="14" name="cpf_fiador" data-name="Field 3" placeholder="" type="text" id="cpf_fiador" value="<?php echo $cpf; ?>" oninput="mascara_cpf(event);">
          </div>
          <div class="div-block-4">
            <p class="paragraph-3">RG Nº</p><input class="text-field-2 w-input" maxlength="11" name="rg_fiador" data-name="Field 3" placeholder="" type="text" id="rg_fiador" value="<?php echo $rg; ?>" oninput="mascara_rg(event);">
          </div>
          <div class="div-block-4">
            <p class="paragraph-3">DATA:</p><input class="text-field-2 w-input" maxlength="255" name="data_rg_fiador" data-name="Field 3" placeholder="" type="date" id="data_rg_fiador" value="<?php echo $data_rg; ?>">
          </div>
        </div>

        <div class="div-block-3">
          <div id="w-node-_913dda2a-f1ed-dc4f-8ed8-c8fa0e53dec0-c015814f" class="div-block-4">
            <p class="paragraph-3">NACIONALIDADE:</p>
            <input class="text-field-2 w-input" maxlength="70" name="nacionalidade_fiador" data-name="Field 5" placeholder="" type="text" id="nacionalidade_fiador" value="<?php echo $nacionalidade; ?>">
          </div>
          <div id="w-node-_913dda2a-f1ed-dc4f-8ed8-c8fa0e53dec4-c015814f" class="div-block-4">
            <p class="paragraph-3">NATURALIDADE:</p>
            <input class="text-field-2 w-input" maxlength="70" name="naturalidade_fiador" data-name="Field 2" placeholder="" type="text" id="naturalidade_fiador" value="<?php echo $naturalidade; ?>">
          </div>
        </div>
        <div class="div-block-4">
          <p class="paragraph-3">NOME DO PAI:</p><input class="text-field-2 w-input" maxlength="80" name="nome_pai_fiador" data-name="Field 4" placeholder="" type="text" id="nome_pai_fiador" value="<?php echo $nome_pai; ?>">
        </div>
        <div class="div-block-4">
          <p class="paragraph-3">NOME DA MÃE:</p><input class="text-field-2 w-input" maxlength="80" name="nome_mae_fiador" data-name="Field 4" placeholder="" type="text" id="nome_mae_fiador" value="<?php echo $nome_mae; ?>">
        </div>
        <div class="div-block-3">
          <div id="w-node-cb6a5168-4889-461d-49e4-ca2b360635ca-c015814f" class="div-block-4">
            <p class="paragraph-3">TELEFONE COMERCIAL:</p><input class="text-field-2 w-input" maxlength="14" name="telefone_comercial_fiador" data-name="Field 5" placeholder="" type="text" id="telefone_comercial_fiador" oninput="mascara_telefone(event);" value="<?php echo $telefone_comercial; ?>"> 
          </div>
          <div id="w-node-cb6a5168-4889-461d-49e4-ca2b360635ce-c015814f" class="div-block-4">
            <p class="paragraph-3">RESIDENCIAL:</p><input class="text-field-2 w-input" maxlength="14" name="telefone_residencial_fiador" data-name="Field 2" placeholder="" type="text" id="telefone_residencial_fiador" oninput="mascara_telefone(event)" value="<?php echo $telefone_residencial; ?>">
          </div> 
        </div>
        <div class="div-block-3" style="grid-template-columns: 1fr;">
          <div id="w-node-_281651d3-5e23-0dd1-5cd2-291de1c68ae8-c015814f" class="div-block-4">
            <p class="paragraph-3">TELEFONE CELULAR PRINCIPAL:</p>
            <input class="text-field-2 w-input" maxlength="15" name="telefone_celular_fiador1" data-name="Field 5" placeholder="" type="text" id="telefone_celular_fiador1" oninput="mascara_celular(event);" value="<?php echo $telefone_celular1_fiador; ?>" required> 
          </div>
          <div id="w-node-_281651d3-5e23-0dd1-5cd2-291de1c68aec-c015814f" class="div-block-4">
          <p class="paragraph-3">TELEFONE CELULAR:</p>
          <input class="text-field-2 w-input" maxlength="14" name="telefone_celular_fiador2" data-name="Field 2" placeholder="" type="text" id="telefone_celular_fiador2" value="<?php echo $telefone_celular2_fiador; ?>" oninput="mascara_celular(event);">
        </div>
        </div>
        <div class="div-block-4">
          <p class="paragraph-3">E-MAIL:</p><input class="text-field-2 w-input" maxlength="30" name="email_fiador" data-name="Field 4" placeholder="" type="text" id="email_fiador" value="<?php echo $email; ?>" required>
        </div>

        <div class="div-block-3">
          <div id="w-node-cb6a5168-4889-461d-49e4-ca2b360635ca-c015814f" class="div-block-4">
            <p class="paragraph-3">ENDEREÇO RESIDENCIAL</p><input class="text-field-2 w-input" 
            name="endereco_resindecial_fiador" data-name="Field 5" placeholder="" type="text" id="endereco_resindecial_fiador" value="<?php echo $endereco_fiador; ?>"> 
          </div>
          <div id="w-node-cb6a5168-4889-461d-49e4-ca2b360635ce-c015814f" class="div-block-4">
            <p class="paragraph-3">N°­:</p><input class="text-field-2 w-input" maxlength="14" name="numero_endereco_fiador" data-name="Field 2" placeholder="" type="text" id="numero_endereco_fiador" value="<?php echo $n_endereco_fiador; ?>">
          </div> 
        </div>
        <div class="div-block-3">
          <div id="w-node-cb6a5168-4889-461d-49e4-ca2b360635ca-c015814f" class="div-block-4">
            <p class="paragraph-3">BAIRRO</p><input class="text-field-2 w-input" maxlength="14" name="bairro_endereco_fiador" data-name="Field 5" placeholder="" type="text" id="bairro_endereco_fiador" value="<?php echo $bairro_fiador; ?>"> 
          </div>
          <div id="w-node-cb6a5168-4889-461d-49e4-ca2b360635ce-c015814f" class="div-block-4">
            <p class="paragraph-3">CIDADE:</p><input class="text-field-2 w-input" maxlength="14" name="cidade_endereco_fiador" data-name="Field 2" placeholder="" type="text" id="cidade_endereco_fiador" value="<?php echo $cidade_fiador; ?>">
          </div> 
          <div id="w-node-cb6a5168-4889-461d-49e4-ca2b360635ce-c015814f" class="div-block-4">
            <p class="paragraph-3">ESTADO:</p><input class="text-field-2 w-input" maxlength="14" name="estado_endereco_fiador" data-name="Field 2" placeholder="" type="text" id="estado_endereco_fiador" value="<?php echo $estado_fiador; ?>">
          </div> 
        </div>   

      <div class="div-block-6" style="margin-top: 7px; margin-bottom: 7px;">
        <p class="paragraph-3">ATIVIDADE ECONÔMICA:</p>

        <label class="w-checkbox checkbox-field-2" onclick="esconde_empresa();">
          <input type="radio" id="trabalho_informal" name="atividade_economica_fiador" value="Trabalho Informal" data-name="Trabalho Informal" class="w-checkbox-input" <?php if($atividade_economica == "Trabalho Informal"){ ?> checked <?php } ?> required>
          <span class="w-form-label" for="trabalho_informal">TRABALHO INFORMAL</span>
        </label>

        <label class="w-checkbox checkbox-field-2" onclick="exibe_empresa()">
          <input type="radio" id="empregado" name="atividade_economica_fiador" value="Empregado" data-name="Empregado" class="w-checkbox-input" <?php if($atividade_economica == "Empregado"){ ?> checked <?php } ?> required>
          <span class="w-form-label" for="empregado">EMPREGADO</span>
        </label>

        <label class="w-checkbox checkbox-field-2" onclick="esconde_empresa()">
          <input type="radio" id="aposentado" name="atividade_economica_fiador" value="Aposentado" data-name="Aposentado" class="w-checkbox-input" <?php if($atividade_economica == "Aposentado"){ ?> checked <?php } ?> required>
          <span class="w-form-label" for="aposentado">APOSENTADO</span>
        </label>
      </div>

       <div class="div-block-9">
        <div class="div-block-4">
          <p class="paragraph-3">SALÁRIO FIXO MENSAL R$</p>
          <input class="text-field-2 w-input" maxlength="255" name="salario_fixo_fiador" data-name="Salario Fixo" placeholder="" type="text" id="salario_fixo" value="<?php echo $salario_fixo; ?>" oninput="mascara_valor(event);" required> <!-- MARCA VALOR -->
        </div>
        <div class="div-block-4">
          <p class="paragraph-3">RENDA PRESUMIDA R$</p>
          <input class="text-field-2 w-input" maxlength="255" name="renda_presumida_fiador" data-name="Renda Presumida" placeholder="" type="text" id="renda_presumida" value="<?php echo $renda_presumida; ?>" oninput="mascara_valor(event);" required>
        </div>
      </div>
      
      <?php 
          if($atividade_economica == "Empregado"){ ?>
              <script>
                document.addEventListener('DOMContentLoaded', function() {
                  exibe_empresa('block');
                });
              </script>
       <?php } ?>
        

    <div style="display: none;" id="informacoes_empresa">
        
    <div class="div-block-3">
          <div id="w-node-c4614326-f250-fe6f-1f63-1f34d05188c0-c015814f" class="div-block-4">
            <p class="paragraph-3">PROFISSÃO:</p><input class="text-field-2 w-input" maxlength="100" name="profissao_fiador" data-name="Field 5" placeholder="" type="text" id="profissao_fiador" value="<?php echo $profissao; ?>">
          </div>
          <div id="w-node-c4614326-f250-fe6f-1f63-1f34d05188c4-c015814f" class="div-block-4">
            <p class="paragraph-3">CARGO:</p><input class="text-field-2 w-input" maxlength="100" name="cargo_fiador" data-name="Field 2" placeholder="" type="text" id="cargo_fiador" value="<?php echo $cargo; ?>">
          </div>
        </div>

      

      <div class="div-block-4">
        <p class="paragraph-3">EMPRESA:</p>
        <input class="text-field-2 w-input" maxlength="255" name="empresa_fiador" data-name="Empresa" placeholder="" type="text" id="empresa_fiador" value="<?php echo $empresa; ?>">
      </div>

      <div class="div-block-4">
        <p class="paragraph-3">ENDEREÇO EMPRESA:</p>
        <input class="text-field-2 w-input" maxlength="255" name="endereco_empresa_fiador" data-name="Endereco Empresa" placeholder="" type="text" id="endereco_empresa_fiador" value="<?php echo $endereco_empresa ; ?>">
      </div>

      <div class="div-block-3">
        <div class="div-block-4">
          <p class="paragraph-3">TELEFONE DA EMPRESA:</p>
          <input class="text-field-2 w-input" maxlength="14" name="telefone_empresa_fiador" data-name="Telefone Empresa" placeholder="" type="text" id="telefone_empresa" value="<?php echo $telefone_empresa; ?>" oninput="mascara_telefone(event);">
        </div>
        <div class="div-block-4">
          <p class="paragraph-3">RAMAL:</p>
          <input class="text-field-2 w-input" maxlength="5" name="ramal_empresa_fiador" data-name="Ramal Empresa" placeholder="" type="text" id="ramal_empresa_fiador" value="<?php echo $ramal_empresa; ?>">
        </div>
      </div>

      <div class="div-block-3">
        <div class="div-block-4">
          <p class="paragraph-3">CELULAR:</p>
          <input class="text-field-2 w-input" maxlength="15" name="celular_fiador" data-name="Celular" placeholder="" type="text" id="celular_fiador" value="<?php echo $ramal_empresa;?>" oninput="mascara_celular(event);">
        </div>
        <div class="div-block-4">
          <p class="paragraph-3">RESPONSÁVEL:</p>
          <input class="text-field-2 w-input" maxlength="255" name="responsavel_fiador" data-name="Responsavel" placeholder="" type="text" id="responsavel_fiador" value="<?php echo $responsavel_empresa;  ?>">
        </div>
      </div>
      <div class="div-block-3">
        <div class="div-block-4">
          <p class="paragraph-3">INICIOU EM:</p>
          <input class="text-field-2 w-input" maxlength="255" name="inicio_servico_fiador" data-name="Inicio Servico" placeholder="" type="date" id="inicio_servico" value="<?php echo $data_inicio_trabalho; ?>">
        </div>
        <div class="div-block-4">
          <p class="paragraph-3">TEMPO DE SERVIÇO:</p>
          <input class="text-field-2 w-input" maxlength="50" name="tempo_servico_fiador" data-name="Tempo Servico" placeholder="" type="text" id="tempo_servico" value="<?php echo $tempo_servico; ?>">
        </div>
      </div>
    </div>
      <!-- FIM DAS INFORMAÇÕES PESSOAIS -->
         
      <?php 
      
      $sql = "SELECT * FROM conjuge WHERE numero_cadastro = '$codigo'";

      
      $result = mysqli_query($conn, $sql);

      if ($row = mysqli_fetch_assoc($result)) {

        $cpf = $row['cpf'];
        $rg = $row['rg'];
        $data_rg = $row['data_nascimento'];
        $nacionalidade = $row['nacionalidade'];
        $naturaliade = $row['naturalidade'];
        $nome_pai = $row['nome_pai'];
        $nome_mae = $row['nome_mae'];
        $telefone_comercial = $row['telefone_comercial'];
        $telefone_residencial = $row['telefone_residencial'];
        $telefone_celular1 = $row['telefone_celular1'];
        $telefone_celular2 = $row['telefone_celular2'];
        $email = $row['email'];
        $numero_cadastro = $row['numero_cadastro'];
        $tipo_cadastro = $row['tipo_cadastro'];
        $nome = $row['nome'];
        $profissao_conjugue = $row['profissao'];
        $cargo_conjugue = $row['cargo'];
        $atividade_economica = $row['atividade_economica'];
        $salario_fixo = $row['salario_fixo'];
        $renda_presumida = $row['renda_presumida'];
        $empresa = $row['empresa'];
        $endereco_empresa = $row['endereco_empresa'];
        $telefone_empresa = $row['telefone_empresa'];
        $ramal = $row['ramal'];
        $celular = $row['celular'];
        $responsavel = $row['responsavel'];
        $endereco_residencial = $row['endereco_residencial'];
        $numero_endereco = $row['numero_endereco'];
        $bairro = $row['bairro'];
        $cidade = $row['cidade'];
        $estado = $row['estado'];
    }
    
    
  ?>

      <!-- CONJUGUE -->
      <div id = "informacoes_conjuge" style="display: none;"> 
        <div class="div-block-10">
          <p class="paragraph-3"><strong class="bold-text-8">CÔNJUGE</strong>:</p>
          <input class="text-field-2 w-input" maxlength="255" name="conjuge_fiador" data-name="Conjuge" placeholder="" type="text" id="conjuge_fiador" value="<?php echo $nome; ?>">
        </div>
        <div class="div-block-8">
          <div class="div-block-4">
            <p class="paragraph-3">CPF Nº</p>
            <input class="text-field-2 w-input" maxlength="14" name="cpf_conjugue_fiador" data-name="CPF" placeholder="" type="text" id="cpf_conjugue_fiador" value="<?php echo $cpf; ?>" oninput="mascara_cpf(event);">
          </div>
          <div class="div-block-4">
            <p class="paragraph-3">RG Nº</p>
            <input class="text-field-2 w-input" maxlength="13" name="rg_conjugue_fiador" data-name="RG" placeholder="" type="text" id="rg_conjugue_fiador" value="<?php echo $rg; ?>" oninput="mascara_rg(event);">
          </div>
          <div class="div-block-4">
            <p class="paragraph-3">DATA:</p>
            <input class="text-field-2 w-input" maxlength="20" name="data_conjugue_fiador" data-name="Data" placeholder="" type="date" id="data_conjugue_fiador" value="<?php echo $data_rg; ?>">
          </div>
        </div>
        <div class="div-block-3">
          <div id="w-node-d3d43421-3477-b30a-1a53-aeb5873e6eec-c015814f" class="div-block-4">
            <p class="paragraph-3">NACIONALIDADE:</p>
            <input class="text-field-2 w-input" maxlength="25" name="nacionalidade_conjugue_fiador" data-name="Nacionalidade" placeholder="" type="text" id="nacionalidade_conjugue_fiador" value="<?php echo $nacionalidade; ?>">
          </div>
          <div id="w-node-d3d43421-3477-b30a-1a53-aeb5873e6ef0-c015814f" class="div-block-4">
            <p class="paragraph-3">NATURALIDADE:</p>
            <input class="text-field-2 w-input" maxlength="25" name="naturalidade_conjugue_fiador" data-name="Naturalidade" placeholder="" type="text" id="naturalidade_conjugue_fiador" value="<?php echo $naturaliade; ?>">
          </div>
        </div>
        <div class="div-block-4">
          <p class="paragraph-3">NOME DO PAI:</p>
          <input class="text-field-2 w-input" maxlength="40" name="nome_pai_conjugue_fiador" data-name="NomePai" placeholder="" type="text" id="nome_pai_conjugue_fiador" value="<?php echo $nome_pai; ?>">
        </div>
        <div class="div-block-4">
          <p class="paragraph-3">NOME DA MÃE:</p>
          <input class="text-field-2 w-input" maxlength="40" name="nome_mae_conjugue_fiador" data-name="NomeMae" placeholder="" type="text" id="nome_mae_conjugue_fiador" value="<?php echo $nome_mae; ?>">
        </div>
        <div class="div-block-3">
          <div id="w-node-_36c858ca-0a3d-d8b6-fc63-8d2558cfe08f-c015814f" class="div-block-4">
            <p class="paragraph-3">TELEFONE COMERCIAL:</p>
            <input class="text-field-2 w-input" maxlength="14" name="telefone_comercial_conjugue_fiador" data-name="TelefoneComercial" placeholder="" type="text" id="telefone_comercial_conjugue_fiador" value="<?php echo $telefone_comercial; ?>" oninput="mascara_telefone(event);">
          </div>
          <div id="w-node-_36c858ca-0a3d-d8b6-fc63-8d2558cfe093-c015814f" class="div-block-4">
            <p class="paragraph-3">RESIDENCIAL:</p>
            <input class="text-field-2 w-input" maxlength="14" name="telefone_residencial_conjugue_fiador" data-name="TelefoneResidencial" placeholder="" type="text" id="telefone_residencial_conjugue_fiador" value="<?php echo $telefone_residencial; ?>" oninput="mascara_telefone(event);">
          </div>
        </div>
        <div class="div-block-3">
          <div id="w-node-_3980da67-ca41-3a9b-866c-e82c64cb1f58-c015814f" class="div-block-4">
            <p class="paragraph-3">TELEFONE CELULAR PRINCIPAL:</p>
            <input class="text-field-2 w-input" maxlength="15" name="telefone_celular_conjugue_fiador" data-name="TelefoneCelular" placeholder="" type="text" style="width: 50%;" id="telefone_celular_conjugue_fiador" value="<?php echo $telefone_celular1; ?>" oninput="mascara_celular(event);">
          </div>
          <div id="w-node-_3980da67-ca41-3a9b-866c-e82c64cb1f5c-c015814f" class="div-block-4">
          <p class="paragraph-3">TELEFONE CELULAR:</p>
            <input class="text-field-2 w-input" maxlength="15" name="telefone_celular_outro_fiador" data-name="TelefoneOutro" placeholder="" type="text" id="telefone_celular_outro_fiador" oninput="mascara_celular(event);" value="<?php echo $telefone_celular1; ?>">
          </div>
        </div>
        <div class="div-block-4">
          <p class="paragraph-3">E-MAIL:</p>
          <input class="text-field-2 w-input" maxlength="255" name="email_conjugue_fiador" data-name="Email" placeholder="" type="text" id="email_conjugue_fiador" value="<?php echo $email; ?>">
        </div>
       

        <p class="paragraph-5">É OBRIGATÓRIO, MANTER TODOS OS CONTATOS<strong class="bold-text-9"> (Fiadores e Locatários) </strong>ATUALIZADOS DURANTE O PERÍODO DE LOCAÇÃO</p>

        <div class="div-block-4">

      
        <p class="paragraph-3" style="margin-top: 10px; margin-bottom: 10px;">ATIVIDADE ECONÔMICA:</p> 
         
        <label class="w-checkbox checkbox-field-2" >
          <input type="radio" id="trabalho_informal" onclick="esconde_empresa_conjuge();" name="atividade_economica_conjugue_fiador" data-name="Trabalho Informal" class="w-checkbox-input" value="Trabalho Informal" <?php if($atividade_economica == "Trabalho Informal"){ ?> checked <?php } ?> >
          <span class="w-form-label" for="trabalho_informal" >TRABALHO INFORMAL</span>
        </label>


        <label class="w-checkbox checkbox-field-2" >
          <input type="radio" id="empregado" value="Empregado" name="atividade_economica_conjugue_fiador" data-name="Empregado" class="w-checkbox-input"  <?php if($atividade_economica == "Empregado"){ ?> checked <?php } ?> onclick="exibe_empresa_conjuge();">
          <span class="w-form-label" for="empregado">EMPREGADO</span>
        </label>

         

        <label class="w-checkbox checkbox-field-2" >
          <input type="radio" id="Aposentado" name="atividade_economica_conjugue_fiador" data-name="Aposentado" class="w-checkbox-input" <?php if($atividade_economica == "Aposentado"){ ?> checked <?php } ?> value="Aposentado" onclick="esconde_empresa_conjuge();">
          <span class="w-form-label" for="aposentado">APOSENTADO</span>
        </label>
      </div>

   


      <div class="div-block-9">
          <div id="w-node-_85f55ccb-1f8e-775e-acb4-3274df880bf9-c015814f" class="div-block-4">
            <p class="paragraph-3">SALARIO FIXO MENSAL R$</p>
            <input class="text-field-2 w-input" maxlength="10" name="salario_mensal_conjugue_fiador" data-name="Field 5" placeholder="" type="text" id="salario_mensal_conjugue_fiador" value="<?php echo $salario_fixo; ?>" oninput="mascara_valor(event)">
          </div>
          <div id="w-node-_85f55ccb-1f8e-775e-acb4-3274df880bfd-c015814f" class="div-block-4">
            <p class="paragraph-3">RENDA FAMILIAR R$</p>
            <input class="text-field-2 w-input" maxlength="10" name="renda_presumida_conjugue_fiador" data-name="Field 2" placeholder="" type="text" id="renda_presumida_conjugue_fiador" value="<?php echo $renda_presumida; ?>" oninput="mascara_valor(event)">
          </div>
        </div>

      <div id="informacoes_empresa_conjuge" style="display: none;"> <!-- MILESTONE -->
        <div class="div-block-3">
          <div id="w-node-_617a8e2e-f056-d3f4-e71b-5d11df94b620-c015814f" class="div-block-4">
            <p class="paragraph-3">PROFISSÃO:</p>
            <input class="text-field-2 w-input" maxlength="255" name="profissao_conjugue_fiador" data-name="Field 5" placeholder="" type="text" id="profissao_conjugue_fiador" value="<?php echo $profissao_conjugue; ?>">
          </div>
          <div id="w-node-_617a8e2e-f056-d3f4-e71b-5d11df94b624-c015814f" class="div-block-4">
            <p class="paragraph-3">CARGO:</p>
            <input class="text-field-2 w-input" maxlength="255" name="cargo_conjugue_fiador" data-name="Field 2" placeholder="" type="text" id="cargo_conjugue_fiador" value="<?php echo $cargo_conjugue; ?>">
          </div>
        </div>
        <div class="div-block-4">
          <p class="paragraph-3">EMPRESA:</p><input class="text-field-2 w-input" maxlength="255" name="empresa_conjugue_fiador" data-name="Field 4" placeholder="" type="text" id="empresa_conjugue_fiador" value="<?php echo $empresa; ?>">
        </div>
        <div class="div-block-4">
          <p class="paragraph-3">ENDEREÇO EMPRESA:</p><input class="text-field-2 w-input" maxlength="255" name="endereco_conjugue_fiador" data-name="Field 4" placeholder="" type="text" id="endereco_conjugue_fiador" value="<?php echo $endereco_empresa; ?>">
        </div>
        <div class="div-block-3">
          <div id="w-node-f1239d33-645a-7106-e368-e6e502c8c825-c015814f" class="div-block-4">
            <p class="paragraph-3">TELEFONE DA EMPRESA:</p>
            <input class="text-field-2 w-input" maxlength="14" name="telefone_empresa_conjugue" data-name="Field 5" placeholder="" type="text" id="telefone_empresa_conjugue" value="<?php echo $telefone_empresa; ?>" oninput="mascara_telefone(event)">
          </div>
          <div id="w-node-f1239d33-645a-7106-e368-e6e502c8c829-c015814f" class="div-block-4">
            <p class="paragraph-3">RAMAL:</p><input class="text-field-2 w-input" maxlength="255" name="ramal_conjugue_fiador" data-name="Field 2" placeholder="" type="text" id="ramal_conjugue_fiador" value="<?php echo $ramal; ?>">
          </div>
        </div>
        <div class="div-block-3">
          <div id="w-node-_2e134d1c-5a16-2f1c-0a71-f8063be3d403-c015814f" class="div-block-4">
            <p class="paragraph-3">CELULAR:</p><input class="text-field-2 w-input" maxlength="15" name="celular_conjugue_fiador" data-name="Field 5" placeholder="" type="text" id="celular_conjugue_fiador" value="<?php echo $celular; ?>" oninput="mascara_celular(event)">
          </div>
          <div id="w-node-_2e134d1c-5a16-2f1c-0a71-f8063be3d407-c015814f" class="div-block-4">
            <p class="paragraph-3">RESPONSÁVEL:</p><input class="text-field-2 w-input" maxlength="255" name="responsavel_conjugue_fiador" data-name="Field 2" placeholder="" type="text" id="responsavel_conjugue_fiador" value="<?php echo $responsavel; ?>">
          </div>
        </div>
        <div class="div-block-11">
          <div id="w-node-_55dd72ca-f297-1712-ff8e-478d49febd44-c015814f" class="div-block-4">
            <p class="paragraph-3">ENDEREÇO RESIDENCIAL ATUAL:</p><input class="text-field-2 w-input" maxlength="255" name="endereco_residencial_conjugue_fiador" data-name="Field 5" placeholder="" type="text" id="endereco_residencial_conjugue_fiador" value="<?php echo $endereco_residencial; ?>">
          </div>
          <div id="w-node-_55dd72ca-f297-1712-ff8e-478d49febd48-c015814f" class="div-block-4">
            <p class="paragraph-3">N°</p><input class="text-field-2 w-input" maxlength="255" name="numero_endereco_conjugue_fiador" data-name="Field 2" placeholder="" type="text" id="numero_endereco_conjugue_fiador" value="<?php echo $numero_endereco; ?>" oninput="mascara_numero(event)"> <!-- -->
          </div>
        </div>
        <div class="div-block-8">
          <div class="div-block-4">
            <p class="paragraph-3">BAIRRO:</p><input class="text-field-2 w-input" maxlength="255" name="bairro_conjugue_fiador" data-name="Field 3" placeholder="" type="text" id="bairro_conjugue_fiador" value="<?php echo $bairro; ?>">
          </div>
          <div class="div-block-4">
            <p class="paragraph-3">CIDADE:</p><input class="text-field-2 w-input" maxlength="255" name="cidade_conjugue_fiador" data-name="Field 3" placeholder="" type="text" id="cidade_conjugue_fiador" value="<?php echo $cidade; ?>">
          </div>
          <div class="div-block-4">
            <p class="paragraph-3">ESTADO:</p><input class="text-field-2 w-input" maxlength="255" name="estado_conjugue_fiador" data-name="Field 3" placeholder="" type="text" id="estado_conjugue_fiador" value="<?php echo $estado; ?>">
          </div>
        </div>
      </div>
    </div>
          <?php 
          
          if($atividade_economica == "Empregado"){ ?>
              <script>
                document.addEventListener('DOMContentLoaded', function() {
                  exibe_empresa_conjuge('block');
                });
              </script>
        <?php } ?>


      <!-- FIM DAS INFORMAÇÕES DE CONJUGUE -->

        <?php 

            $codigo = $_GET["codigo"];
            $sql = "SELECT * FROM referencias_pessoais WHERE numero_cadastro = '$codigo'";
            $result = mysqli_query($conn, $sql);

            if ($row = mysqli_fetch_assoc($result)) {
              $nome_completo = $row['nome_completo'];
              $endereco = $row['endereco'];
              $cidade = $row['cidade'];
              $estado = $row['estado'];
              $telefone_comercial = $row['telefone_comercial'];
              $telefone_residencial = $row['telefone_residencial'];

              $nome_completo2 = $row['nome_completo2'];
              $endereco2 = $row['endereco2'];
              $cidade2 = $row['cidade2'];
              $estado2 = $row['estado2'];
              $telefone_comercial2 = $row['telefone_comercial2'];
              $telefone_residencial2 = $row['telefone_residencial2'];

              $numero_cadastro = $row['numero_cadastro'];
              $tipo_cadastro = $row['tipo_cadastro'];
            } 
        ?>

        

        <!-- REFERENCIAS PESSOAIS -->
        
        <p class="paragraph-6"><strong class="bold-text-10">REFERÊNCIAS PESSOAIS</strong></p>
        <div class="div-block-4">
          <p class="paragraph-3">1 - NOME COMPLETO:</p><input class="text-field-2 w-input" maxlength="255" name="nome_referencia1" data-name="Field 4" placeholder="" type="text" id="nome_referencia1" value="<?php echo $nome_completo; ?>" required>
        </div>
        <div class="div-block-4">
          <p class="paragraph-3">ENDEREÇO:</p><input class="text-field-2 w-input" maxlength="255" name="endereco_referencia1" data-name="Field 4" placeholder="" type="text" id="endereco_referencia1" value="<?php echo $endereco; ?>" required>
        </div>
        <div class="div-block-9">
          <div id="w-node-e7954abd-570c-964f-1c06-20557964c55b-c015814f" class="div-block-4">
            <p class="paragraph-3">CIDADE:</p><input class="text-field-2 w-input" maxlength="255" name="cidade_referencia1" data-name="Field 5" placeholder="" type="text" id="cidade_referencia1" value="<?php echo $cidade; ?>" required>
          </div>
          <div id="w-node-e7954abd-570c-964f-1c06-20557964c55f-c015814f" class="div-block-4">
            <p class="paragraph-3">ESTADO:</p><input class="text-field-2 w-input" maxlength="255" name="estado_referencia1" data-name="Field 2" placeholder="" type="text" id="estado_referencia1" value="<?php echo $estado; ?>" required>
          </div>
        </div>
        <input type="hidden" value="<?php echo $codigo;?>" name="codigo" id="codigo">
        <div class="div-block-3">
          <div id="w-node-b914f229-a71a-56d6-327b-46381b8bfa5f-c015814f" class="div-block-4">
            <p class="paragraph-3">TELEFONE COMERCIAL:</p><input class="text-field-2 w-input" maxlength="14" name="telefone_comercial_referencia1" data-name="Field 5" placeholder="" type="text" id="telefone_comercial_referencia1" oninput="mascara_telefone(event)" value="<?php echo $telefone_comercial; ?>" required> <!-- MILESTONE -->
          </div>
          <div id="w-node-b914f229-a71a-56d6-327b-46381b8bfa63-c015814f" class="div-block-4">
            <p class="paragraph-3">RESIDENCIAL:</p>
            <input class="text-field-2 w-input" maxlength="13" name="residencial_referencia1" data-name="Field 2" placeholder="" type="text" id="residencial_referencia1" value="<?php echo $telefone_residencial; ?>" oninput="mascara_celular(event)">
          </div> 
        </div>
        <div class="div-block-4 _2">
          <p class="paragraph-3">2 - NOME COMPLETO:</p>
          <input class="text-field-2 w-input" maxlength="150" name="nome_referencia2" data-name="Field 4" placeholder="" type="text" id="nome_referencia2" value="<?php echo $nome_completo2; ?>">
        </div>
        <div class="div-block-4">
          <p class="paragraph-3">ENDEREÇO:</p><input class="text-field-2 w-input" maxlength="150" name="endereco_referencia2" data-name="Field 4" placeholder="" type="text" id="endereco_referencia2" value="<?php echo $endereco2; ?>">
        </div>
        <div class="div-block-9">
          <div id="w-node-ed2bc8a3-75bf-d845-83ed-8a9b0f28e0a4-c015814f" class="div-block-4">
            <p class="paragraph-3">CIDADE:</p><input class="text-field-2 w-input" maxlength="150" name="cidade_referencia2" data-name="Field 5" placeholder="" type="text" id="cidade_referencia2" value="<?php echo $cidade2; ?>">
          </div>
          <div id="w-node-ed2bc8a3-75bf-d845-83ed-8a9b0f28e0a8-c015814f" class="div-block-4">
            <p class="paragraph-3">ESTADO:</p><input class="text-field-2 w-input" maxlength="150" name="estado_referencia2" data-name="Field 2" placeholder="" type="text" id="estado_referencia2" value="<?php echo $estado2; ?>">
          </div>
        </div>
        <div class="div-block-3">
          <div id="w-node-f159bf3d-c086-b6be-a715-fbb85330f183-c015814f" class="div-block-4">
            <p class="paragraph-3">TELEFONE COMERCIAL:</p>
            <input class="text-field-2 w-input" maxlength="14" name="telefone_comercial_referencia2" data-name="Field 5" placeholder="" type="text" id="telefone_comercial_referencia2" value="<?php echo $telefone_comercial2; ?>" oninput="mascara_telefone(event);">
          </div>
          <div id="w-node-f159bf3d-c086-b6be-a715-fbb85330f187-c015814f" class="div-block-4">
            <p class="paragraph-3">RESIDENCIAL:</p>
            <input class="text-field-2 w-input" maxlength="14" name="telefone_residencial_referencia2" data-name="Field 2" placeholder="" type="text" id="telefone_residencial_referencia2" oninput="mascara_telefone(event);" value="<?php echo $telefone_residencial2; ?>">
          </div>
        </div>
        <!-- FIM DAS REFERENCIAS PESSOAIS -->

        <?php 

          $codigo = $_GET["codigo"];
          $sql = "SELECT * FROM informacoes_bancarias  WHERE numero_cadastro = '$codigo'";
          $result = mysqli_query($conn, $sql);

          if ($row = mysqli_fetch_assoc($result)) {
            $banco_nome = $row['banco_nome'];
            $agencia = $row['agencia'];
            $cliente_desde = $row['cliente_desde'];
            $numero_cadastro = $row['numero_cadastro'];
            $tipo_cadastro = $row['tipo_cadastro'];

            $banco_nome2 = $row['banco_nome2'];
            $agencia2 = $row['agencia2'];
            $cliente_desde2 = $row['cliente_desde2'];

          } 
      ?>


        <!-- REFERÊNCIAS BANCÁRIAS  -->
        <p class="paragraph-7">REFERÊNCIAS BANCÁRIAS</p>
        <div class="div-block-8">
          <div class="div-block-4">
            <p class="paragraph-3">1 – BANCO:</p><input class="text-field-2 w-input" maxlength="20" name="banco_1_fiador" id="banco_1_fiador" type="text" value="<?php echo $banco_nome; ?>" required>
          </div>
          <div class="div-block-4">
            <p class="paragraph-3">AGÊNCIA:</p><input class="text-field-2 w-input" maxlength="20" name="agencia_1_fiador" id="agencia_1_fiador" type="text" value="<?php echo $agencia; ?>" required>
          </div>
          <div class="div-block-4">
            <p class="paragraph-3">CLIENTE DESDE:</p><input class="text-field-2 w-input" maxlength="20" name="cliente_desde_1_fiador" id="cliente_desde_1_fiador" type="date" value="<?php echo $cliente_desde; ?>" required>
          </div>
        </div>
        <div class="div-block-8">
          <div class="div-block-4">
            <p class="paragraph-3">2 – BANCO:</p>
            <input class="text-field-2 w-input" maxlength="255" name="banco_2_fiador" id="banco_2_fiador" type="text" value="<?php echo $banco_nome2; ?>" oninput="mascara_numero();">
          </div>
          <div class="div-block-4">
            <p class="paragraph-3">AGÊNCIA:</p><input class="text-field-2 w-input" maxlength="20" name="agencia_2_fiador" id="agencia_2_fiador" type="text" value="<?php echo $agencia2; ?>" oninput="mascara_numero();">
          </div>
          <div class="div-block-4">
            <p class="paragraph-3">CLIENTE DESDE:</p><input class="text-field-2 w-input" maxlength="20" name="cliente_desde_2_fiador" id="cliente_desde_2_fiador" type="date" value="<?php echo $cliente_desde2; ?>">
          </div>
        </div>
        <!-- REFERÊNCIAS BANCÁRIAS  -->

        
        <?php 

          $codigo = $_GET["codigo"];
          $sql = "SELECT * FROM bens_imoveis_veiculos WHERE numero_cadastro = '$codigo'";
          $result = mysqli_query($conn, $sql);

          if ($row = mysqli_fetch_assoc($result)) {
            
            $endereco_imovel = $row['endereco_imovel_1'];
            $cidade_imovel = $row['cidade_imovel_1'];
            $estado_imovel = $row['estado_imovel_1'];
            $matricula_imovel = $row['matricula_imovel_1'];
            $modelo_veiculo = $row['modelo_veiculo_1'];
            $placa_veiculo = $row['placa_veiculo_1'];
            $ano_fabricao_veiculo = $row['ano_fabricacao_veiculo_1'];

            $endereco_imovel2 = $row['endereco_imovel_2'];
            $cidade_imovel_2 = $row['cidade_imovel_2'];
            $estado_imovel_2 = $row['estado_imovel_2'];
            $matricula_imovel_2 = $row['matricula_imovel_2'];
            $modelo_veiculo_2 = $row['modelo_veiculo_2'];
            $placa_veiculo_2 = $row['placa_veiculo_2'];
            $ano_fabricacao_veiculo_2 = $row['ano_fabricacao_veiculo_2'];

            $modelo_veiculo_1 = $row['modelo_veiculo_1'];
            $placa_veiculo_1 = $row['placa_veiculo_1'];
            $ano_fabricacao_veiculo_1 = $row['ano_fabricacao_veiculo_1'];
            $cidade_uf_veiculo_1 = $row['cidade_uf_veiculo_1'];
            $valor_fipe_veiculo_1 = $row['valor_fipe_veiculo_1'];
            $modelo_veiculo_2 = $row['modelo_veiculo_2'];
            $placa_veiculo_2 = $row['placa_veiculo_2'];
            $ano_fabricacao_veiculo_2 = $row['ano_fabricacao_veiculo_2'];
            $cidade_uf_veiculo_2 = $row['cidade_uf_veiculo_2'];
            $valor_fipe_veiculo_2 = $row['valor_fipe_veiculo_2'];
            
          } 

      ?>

        
        <!-- BENS E VEÍCULOS -->
        <p class="paragraph-7"><strong>DESCRIÇÃO DOS BENS IMÓVEIS:</strong></p>
        <div class="div-block-4">
          <p class="paragraph-3">1 - ENDEREÇO DO IMÓVEL:</p>
          <input class="text-field-2 w-input" maxlength="255" name="endereco_1_imovel" id="endereco_1_imovel" type="text" value="<?php echo   $endereco_imovel; ?>">
        </div>
        <div class="div-block-8">
          <div class="div-block-4">
            <p class="paragraph-3">CIDADE:</p>
            <input class="text-field-2 w-input" maxlength="255" name="cidade_1_imovel" id="cidade_1_imovel" type="text" value="<?php echo   $cidade_imovel; ?>" >
          </div>
          <div class="div-block-4">
            <p class="paragraph-3">ESTADO:</p><input class="text-field-2 w-input" maxlength="255" name="estado_1_imovel" id="estado_1_imovel" type="text" value="<?php echo $estado_imovel; ?>">
          </div>
          <div class="div-block-4">
            <p class="paragraph-3">MATRÍCULA Nº</p><input class="text-field-2 w-input" maxlength="255" name="matricula_1_imovel" id="matricula_1_imovel" type="text" value="<?php echo $matricula_imovel; ?>" oninput="mascara_numero(event);">
          </div>
        </div>
        <div class="div-block-4 _2">
          <p class="paragraph-3">2 - ENDEREÇO DO IMÓVEL:</p><input class="text-field-2 w-input" maxlength="255" name="endereco_2_imovel" id="endereco_2_imovel" type="text" value="<?php echo $endereco_imovel2; ?>">
        </div>
        <div class="div-block-8">
          <div class="div-block-4">
            <p class="paragraph-3">CIDADE:</p><input class="text-field-2 w-input" maxlength="255" name="cidade_2_imovel" id="cidade_2_imovel" type="text" value="<?php echo $cidade_imovel_2; ?>">
          </div>
          <div class="div-block-4">
            <p class="paragraph-3">ESTADO:</p><input class="text-field-2 w-input" maxlength="255" name="estado_2_imovel" id="estado_2_imovel" type="text" value="<?php echo $estado_imovel_2; ?>">
          </div>
          <div class="div-block-4">
            <p class="paragraph-3">MATRÍCULA Nº</p>
            <input class="text-field-2 w-input" maxlength="255" name="matricula_2_imovel" id="matricula_2_imovel" type="text" value="<?php echo $matricula_imovel_2; ?>" oninput="mascara_numero(event);"> 
          </div>
        </div>
          <p class="paragraph-7">
            <strong>DESCRIÇÃO DOS VEÍCULOS (SE TIVER):</strong>
          </p>
          <!-- Veiculo 1 -->
          <div class="div-block-3 _2">
            <div class="div-block-4">
              <p class="paragraph-3">1 – VEÍCULO MODELO:</p><input class="text-field-2 w-input" maxlength="255" name="veiculo_1_modelo" id="veiculo_1_modelo" type="text" value="<?php echo $modelo_veiculo_1; ?>">
            </div>
            <div class="div-block-4">
              <p class="paragraph-3">PLACA:</p><input class="text-field-2 w-input" maxlength="255" name="veiculo_1_placa" id="veiculo_1_placa" type="text" value="<?php echo $placa_veiculo_1; ?>">
            </div>
          </div>
          <div class="div-block-8">
            <div class="div-block-4">
              <p class="paragraph-3">ANO DE FABRICAÇÃO:</p><input class="text-field-2 w-input" maxlength="255" name="veiculo_1_ano" id="veiculo_1_ano" type="text" style="width: 50%" value="<?php echo $ano_fabricacao_veiculo_1; ?>" oninput="mascara_numero(event);">
            </div>
            <div class="div-block-4">
              <p class="paragraph-3">CIDADE/UF:</p><input class="text-field-2 w-input" maxlength="255" name="veiculo_1_cidade" id="veiculo_1_cidade" type="text" value="<?php echo $cidade_uf_veiculo_1; ?>">
            </div>
            <div class="div-block-4">
              <p class="paragraph-3">VALOR FIPE: R$</p><input class="text-field-2 w-input" maxlength="255" name="veiculo_1_fipe" id="veiculo_1_fipe" type="text" value="<?php echo $valor_fipe_veiculo_1; ?>" oninput="mascara_valor(event);">
            </div>
          </div>

          <!-- Veiculo 2 -->
          <div class="div-block-3 _2">
            <div class="div-block-4">
              <p class="paragraph-3">2 – VEÍCULO MODELO:</p><input class="text-field-2 w-input" maxlength="255" name="veiculo_2_modelo" id="veiculo_2_modelo" type="text" value="<?php echo $modelo_veiculo_2; ?>">
            </div>
            <div class="div-block-4">
              <p class="paragraph-3">PLACA:</p><input class="text-field-2 w-input" maxlength="255" name="veiculo_2_placa" id="veiculo_2_placa" type="text" value="<?php echo $placa_veiculo_2; ?>">
            </div>
          </div>
          <div class="div-block-8">
            <div class="div-block-4">
              <p class="paragraph-3">ANO DE FABRICAÇÃO:</p><input class="text-field-2 w-input" maxlength="255" name="veiculo_2_ano" id="veiculo_2_ano" type="text" style="width: 50%" value="<?php echo $ano_fabricacao_veiculo_2; ?>" oninput="mascara_numero(event);">
            </div>
            <div class="div-block-4">
              <p class="paragraph-3">CIDADE/UF:</p><input class="text-field-2 w-input" maxlength="255" name="veiculo_2_cidade" id="veiculo_2_cidade" type="text" value="<?php echo $cidade_uf_veiculo_2; ?>">
            </div>
            <div class="div-block-4">
              <p class="paragraph-3">VALOR FIPE: R$</p><input class="text-field-2 w-input" maxlength="255" name="veiculo_2_fipe" id="veiculo_2_fipe" type="text" value="<?php echo $valor_fipe_veiculo_2; ?>" oninput="mascara_valor(event);">
            </div>
          </div>
        <!-- BENS E VEÍCULOS -->  

        <?php 
            $sql = "SELECT * FROM data_preenchimento WHERE numero_cadastro = '$codigo'";
            $result = mysqli_query($conn, $sql);
            if ($row = mysqli_fetch_assoc($result)) {
              $dia_preenchimento = $row['dia_preenchimento'];
              $mes_preenchimento = $row['mes_preenchimento'];
              $ano_preenchimento_fiador = $row['ano_preenchimento_fiador'];
            } 
        ?>


        <p class="paragraph-8"><strong class="bold-text-11">O INTERESSADO DECLARA ESTAR CIENTE QUE</strong><strong>: </strong><br>1 – Todas as locações serão acrescidas de impostos, taxas, seguros e condomínios quando houver;<br>2 – Todas as informações serão mantidas sob sigilos;<br>3 – Perderá o direito de reserva o interessado que não devolver apresente ficha no prazo máximo de 02 (dois) dias úteis, a partir do recibo recebimento desta;<br>4 – A Imobiliária recusa-se a aceitar fichas cadastrais incompletas, bem como, se reserva ao direito de recusar o cadastro sem a necessidade de justificar motivos;<br>5 – Não serão aceitos interessados com registros nos órgãos de proteção ao crédito, SPC, SERASA ou cartórios de protestos;<br>6 – O valor informado sobre o condomínio é a média dos 03 (três) últimos meses, podendo varias para um valor maior ou menor;<br>7 – Não será entregue em hipótese alguma, chave em processo de LOCAÇÃO,antes das assinaturas reconhecidas de todos os envolvidos (LOCATÁRIO(A) eFIADOR(ES) no Contrato e Laudo de vistoria. <br><br><br>Declaram os fiadores que as informações acima prestadas são verdadeiras, e se responsabilizam civil e criminalmente pelas mesmas e, autorizam a MENEGHIN E GUERLLES LTDA, CRECI 5081-J, consultar seus cadastros e referências junto às fontes informadas e sistemas de proteção ao crédito (SPC, SERASA, CARTÓRIOS e outros...) sob pena de incorrer nas sanções prevista no art. 299 do Código Penal.</p>
        <div>
          <div class="div-block-4">
            <p class="paragraph-3">Maringá,  </p><input class="text-field-3 w-input" maxlength="2" name="dia_preenchimento_fiador" data-name="Field 3" placeholder="" type="text" id="dia_preenchimento_fiador" value="<?php echo $dia_preenchimento; ?>" required>
            <p class="paragraph-3">de</p>
            <input class="text-field-3 w-input" maxlength="255" name="mes_preenchimento_fiador" data-name="Field 3" placeholder="" type="text" id="mes_preenchimento_fiador" value="<?php echo $mes_preenchimento; ?>" required>
            <p class="paragraph-3">20</p>
            <input class="text-field-3 w-input" maxlength="2" name="ano_preenchimento_fiador" data-name="Field 3" placeholder="" type="text" id="ano_preenchimento_fiador" value="<?php echo $ano_preenchimento_fiador; ?>" required>
          </div>
        </div>
        <p class="paragraph-8"><strong>DOCUMENTOS NECESSÁRIOS PARA LOCAÇÃO<br></strong>FIADOR(A) e CÔNJUGE – Se for casado;<br>CÓPIA - CPF e RG; <br>COMPROVANTE DE ESTADO CIVIL – CÓPIA, (certidão de nascimento, casamento ou união estável); <br>COMPROVANTE DE RENDA - 3 últimos holerites acompanhado da CTPS ou I.R.P.F<br>COMPROVANTE DE ENDEREÇO – Luz, Água, Condomínio;</p>
        <p class="paragraph-5"><strong>OBS: VERIFIQUE SE TODOS OS CAMPOS FORAM PREENCHIDOS CORRETAMENTE</strong></p>
        <p class="paragraph-5" style="color: black;"><strong>Documentos do Fiador</strong></p>
        
        <div style="grid-template-columns: 1fr 1fr; display: grid;">  
        <div>  
          <label for="arquivo1">CPF:</label>
          <input type="file" name="arquivo1" id="arquivo1" <?php if($codigo == '000'){?> required <?php } ?>><br><br>
        </div>  
        <div>  
          <label for="arquivo2">RG: </label>
          <input type="file"  name="arquivo2" id="arquivo2" <?php if($codigo == '000'){?> required <?php } ?>><br><br>
        </div>  
        <div>  
          <label for="arquivo3">Comprovante de Estado Civil:</label>
          <input type="file" name="arquivo3" id="arquivo3" <?php if($codigo == '000'){?> required <?php } ?>><br><br>
        </div>
        <div>  
            <label for="arquivo4">Comprovante de Endereço:</label>
            <input type="file" name="arquivo4" id="arquivo4" <?php if($codigo == '000'){?> required <?php } ?>><br><br>
          </div>

         <div>  
            <label for="arquivo5">Comprovante de Renda (Holerite 1)</label>
            <input type="file" name="arquivo5" id="arquivo5"><br><br>
          </div>

          <div>  
            <label for="arquivo6">Comprovante de Renda (Holerite 2)</label>
            <input type="file" name="arquivo6" id="arquivo6"><br><br>
          </div>

          <div>  
            <label for="arquivo7">Comprovante de Renda (Holerite 3)</label>
            <input type="file" name="arquivo7" id="arquivo7"><br><br>
          </div>   


        </div>

        <p class="paragraph-5" style="color: black;"><strong>Documentos do Cônjugue (se necessário)</strong></p>
        <div style="grid-template-columns: 1fr 1fr; display: grid;">  
        
        <div>  
          <label for="arquivo8">CPF:</label>
          <input type="file" name="arquivo8" id="arquivo8"><br><br>
        </div>  
        <div>  
          <label for="arquivo9">RG: </label>
          <input type="file" name="arquivo9" id="arquivo9"><br><br>
        </div>  
        <div>  
          <label for="arquivo10">Comprovante de Estado Civil:</label>
          <input type="file" name="arquivo10" id="arquivo10"><br><br>
          </div>

          <div>  
            <label for="arquivo11">Comprovante de Endereço:</label>
            <input type="file" name="arquivo11" id="arquivo11"><br><br>
          </div>

          <div>  
            <label for="arquivo12">Comprovante de Renda (Holerite 1)</label>
            <input type="file" name="arquivo12" id="arquivo12"><br><br>
          </div>

          <div>  
            <label for="arquivo13">Comprovante de Renda (Holerite 2)</label>
            <input type="file" name="arquivo13" id="arquivo13"><br><br>
          </div>

          <div>  
            <label for="arquivo14">Comprovante de Renda (Holerite 3)</label>
            <input type="file" name="arquivo14" id="arquivo14"><br><br>
          </div>
          
        </div>

        <p class="paragraph-5" style="color: black;"><strong>Documento do Imóvel</strong></p>
        
        <p class="paragraph-8" style="margin-top: -10px;">Cópia de 2 (duas) MATRICULAS ATUALIZADAS dos imóveis quitados registrados e livre de ônus. <br>
        Link para acesso, para solicitar o documento de forma digital: <a href="https://registradores.onr.org.br/CertidaoDigital/Default.aspx">https://registradores.onr.org.br/CertidaoDigital/Default.aspx</a>
        </p>

        <div style="grid-template-columns: 1fr 1fr; display: grid;">  
          <div>  
            <label for="arquivo15">Cópia 1:</label>
            <input type="file" name="arquivo15" id="arquivo15" <?php if($codigo == '000'){?> required <?php } ?>><br><br>
          </div>  
          
          <div>  
            <label for="arquivo16">Cópia 2:</label>
            <input type="file" name="arquivo16" id="arquivo16" <?php if($codigo == '000'){?> required <?php } ?>><br><br>
          </div>  
        </div>
        
        <input type="submit" data-wait="Please wait..." class="submit-button w-button" value="Enviar" id="apagar1" style="background-color: #ab936f;">

<?php
  $sql = "SELECT * FROM informacoes_pessoais_basicas WHERE numero_cadastro = '$codigo'";
  $result = mysqli_query($conn, $sql);
  $num_registros = mysqli_num_rows($result);
  if($num_registros > 0){ ?>
        <input type="button" data-wait="Please wait..." class="submit-button w-button" value="Imprimir" onclick="imprimirPagina();" id="apagar2" style="background-color: #ab936f;">
 <?php } ?>

      </form>
    </div>
  </div>




<script src="https://d3e54v103j8qbb.cloudfront.net/js/jquery-3.5.1.min.dc5e7f18c8.js?site=67b8b0f3d99809c0c0158149" type="text/javascript" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
  <script src="js/webflow.js" type="text/javascript"></script>

  <script>
window.addEventListener('DOMContentLoaded', (event) => {
    const hoje = new Date();

    const dia = hoje.getDate().toString().padStart(2, '0');

    const meses = [
        'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
        'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'
    ];
    const mesExtenso = meses[hoje.getMonth()]; 

    const ano = hoje.getFullYear().toString().substring(2);

    document.getElementById('dia_preenchimento_fiador').value = dia;
    document.getElementById('mes_preenchimento_fiador').value = mesExtenso;
    document.getElementById('ano_preenchimento_fiador').value = ano;
});
</script>
</body>

<script>
   document.addEventListener("DOMContentLoaded", function () {
    const campos = [
        'arquivo1', 'arquivo2', 'arquivo3', 'arquivo4', 'arquivo5',
        'arquivo6', 'arquivo7', 'arquivo8', 'arquivo9', 'arquivo10', 'arquivo11',
        'arquivo12', 'arquivo13', 'arquivo14', 'arquivo15', 'arquivo16'
    ];

    const LIMITE_MB = 7;
    const LIMITE_BYTES = LIMITE_MB * 1024 * 1024;

    campos.forEach(function (id) {
        const input = document.getElementById(id);
        if (input) {
            input.addEventListener('change', function () {
                const arquivo = input.files[0];

                if (arquivo) {
                    if (arquivo.size > LIMITE_BYTES) {
                        alert(`O arquivo selecionado para "${id}" é muito grande. Tamanho máximo permitido: ${LIMITE_MB}MB.`);
                        input.value = ''; // Limpa o campo para evitar envio acidental
                        return;
                    }

                    const formData = new FormData();
                    formData.append(id, arquivo);

                    fetch('https://imonov51.hospedagemdesites.ws/envia_documento_fiador.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'parcial' || data.status === 'erro') {
                            if (Array.isArray(data.erros)) {
                                alert(data.erros.join("\n"));
                            } else {
                                alert("Erro desconhecido.");
                            }
                        } else if (data.status === 'ok') {
                            
                        } else {
                            alert("Erro inesperado na resposta do servidor.");
                        }
                    })
                    .catch(error => {
                        console.error("Erro na requisição:", error);
                        alert("Erro ao enviar arquivo. Verifique sua conexão ou tente novamente.");
                    });
                  }
              });
          }
      });
  });

  document.getElementById('email-form').addEventListener('keydown', function(event) {
    if (event.key === 'Enter') {
      event.preventDefault(); 
    }
  });
</script>



<style>
  .div-block-6 {
    grid-column-gap: 0px;
    grid-row-gap: 0px;
    grid-template-rows: auto;
    grid-template-columns: 1fr 1fr 1fr 1fr;
    grid-auto-columns: 1fr;
    display: grid;
}



</style>

<?php
$sql = "SELECT * FROM informacoes_pessoais_basicas WHERE numero_cadastro = '$codigo'";
$result = mysqli_query($conn, $sql);
$num_registros = mysqli_num_rows($result);

if($num_registros > 0){ ?>
<script>
  function imprimirPagina() {
    window.print();
  }
</script>
<?php } ?>

<?php 
  if($estado_civil == "União Estável" || $estado_civil == "Casado(a)"){ ?>
      <script>
        window.onload = function() {
          exibe_conjuge();
        };
      </script>
<?php } ?>


<script>

function toggleCamposObrigatorios() {
  const empregadoSelecionado = document.getElementById('empregado').checked;
  const empresaInput = document.getElementById('empresa_fiador');
  const enderecoInput = document.getElementById('endereco_empresa_fiador');

  if (empregadoSelecionado) {
    empresaInput.setAttribute('required', 'required');
    enderecoInput.setAttribute('required', 'required');
  } else {
    empresaInput.removeAttribute('required');
    enderecoInput.removeAttribute('required');
  }
}

document.addEventListener('DOMContentLoaded', function () {
  toggleCamposObrigatorios();
  const radios = document.getElementsByName('atividade_economica_fiador');
  radios.forEach(function (radio) {
    radio.addEventListener('change', toggleCamposObrigatorios);
  });
});

</script>
</html>

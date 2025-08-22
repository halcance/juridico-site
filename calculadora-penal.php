<!doctype html>
<html lang="pt-BR">
<?php 
$page_title = "Calculadora Penal";
include('includes/head.php');

?>

<body>
   <!--::header part start::-->
   <?php include('includes/header.php') ?>
   <!-- Header part end-->

   <!-- breadcrumb start-->
   <section class="breadcrumb breadcrumb_bg">
      <div class="container">
         <div class="row">
            <div class="col-lg-12">
               <div class="breadcrumb_iner text-center">
                  <div class="breadcrumb_iner_item">
                     <h2>Calculadora Penal</h2>
                     <p><span>A calculadora é uma maneira rápida e simples de realizar a somatória de todas as imputações penais.</span></p>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <!-- breadcrumb start-->

   <!--================Blog Area =================-->
<section class="blog_area single-post-area section_padding">
      <div class="container">
         <div class="row mb-5">
            <div style="margin: auto;width: 30%;flex: 0 0 auto;">
                <h3>Nome do Preso</h3>
                <input type="text" placeholder="NOME DO PRESO" id="preso_nome" name="preso_nome" class="inputnumber form-control" size="8" style="margin-right:10px">
            </div>
            
            <div style="margin: auto;width: 30%;flex: 0 0 auto;">
                <h3>ID do Preso</h3>
                <input type="number" placeholder="ID DO PRESO" id="preso_rg" name="preso_rg" class="inputnumber form-control" size="8" style="margin-right:10px">
            </div>
                        
            <div style="margin: auto;width: 30%;flex: 0 0 auto;">
                <h3>ID do Advogado</h3>
                <input type="number" placeholder="ID DO ADVOGADO" id="adv_rg" name="adv_rg" class="inputnumber form-control" size="8" style="margin-right:10px">
            </div>
      </div>
      <div class="row">
         <div id="1" class="col-md-4">
       
       <hr>
       
       <h3>II - CRIMES CONTRA A VIDA:</h3>
       <div class="col col-md-12">
       <input id="Art. 5 - Tentativa de Homicídio" type="checkbox" class="form-check-input" name="crime" value="25|500|NA" onclick="calcular()">
       <label class="form-check-label" for="Art. 5 - Tentativa de Homicídio">Art. 5 - Tentativa de Homicídio**</label>
           </div>
           <div class="col col-md-12">
       <input id="Art. 6 - Homicídio Culposo" type="checkbox" class="form-check-input" name="crime" value="25|500|500" onclick="calcular()">
       <label class="form-check-label" for="Art. 6 - Homicídio Culposo">Art. 6 - Homicídio Culposo</label>
           </div>
           <div class="col col-md-12">
       <input id="Art. 7 - Homicídio Doloso" type="checkbox" class="form-check-input" name="crime" value="30|1000|NA" onclick="calcular()">
       <label class="form-check-label" for="Art. 7 - Homicídio Doloso">Art. 7 - Homicídio Doloso**</label>
           </div>
           <div class="col col-md-12">
       <input id="Art. 8 - Latrocínio" type="checkbox" class="form-check-input" name="crime" value="30|700|NA" onclick="calcular()">
       <label class="form-check-label" for="Art. 8 - Latrocínio">Art. 8 - Latrocínio**</label>
           </div>
           <div class="col col-md-12">
       <input id="Art. 9 - Lesão Corporal" type="checkbox" class="form-check-input" name="crime" value="15|250|250" onclick="calcular()">
       <label class="form-check-label" for="Art. 9 - Lesão Corporal">Art. 9 - Lesão Corporal</label>
       </div>
           
       <hr>
       
       <h3>III - CRIMES CONTRA DIREITOS FUNDAMENTAIS:</h3>
       <div class="col col-md-12">
       <input id="Art. 10 - Sequestro" type="checkbox" class="form-check-input" name="crime" value="20|350|NA" onclick="calcular()">
       <label class="form-check-label" for="Art. 10 - Sequestro">Art. 10 - Sequestro**</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 11 - Cárcere Privado" type="checkbox" class="form-check-input" name="crime" value="20|350|NA" onclick="calcular()">
       <label class="form-check-label" for="Art. 11 - Cárcere Privado">Art. 11 - Cárcere Privado**</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 12 - Crueldade Animal" type="checkbox" class="form-check-input" name="crime" value="15|300|NA" onclick="calcular()">
       <label class="form-check-label" for="Art. 12 - Crueldade Animal">Art. 12 - Crueldade Animal**</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 13 - Omissão de Socorro" type="checkbox" class="form-check-input" name="crime" value="20|150|150" onclick="calcular()">
       <label class="form-check-label" for="Art. 13 - Omissão de Socorro">Art. 13 - Omissão de Socorro</label>
       </div>
       <hr>
       
       <h3>IV - CRIMES CONTRA A HONRA:</h3>
       <div class="col col-md-12">
       <input id="Art. 14 - Difamação" type="checkbox" class="form-check-input" name="crime" value="15|250|250" onclick="calcular()">
       <label class="form-check-label" for="Art. 14 - Difamação">Art. 14 - Difamação</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 15 - Calúnia" type="checkbox" class="form-check-input" name="crime" value="15|200|200" onclick="calcular()">
       <label class="form-check-label" for="Art. 15 - Calúnia">Art. 15 - Calúnia</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 16 - Injúria" type="checkbox" class="form-check-input" name="crime" value="20|300|300" onclick="calcular()">
       <label class="form-check-label" for="Art. 16 - Injúria">Art. 16 - Injúria</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 17 - Ato Obsceno" type="checkbox" class="form-check-input" name="crime" value="15|300|300" onclick="calcular()">
       <label class="form-check-label" for="Art. 17 - Ato Obsceno">Art. 17 - Ato Obsceno</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 18 - Atentado ao Pudor" type="checkbox" class="form-check-input" name="crime" value="25|100|NA" onclick="calcular()">
       <label class="form-check-label" for="Art. 18 - Atentado ao Pudor">Art. 18 - Atentado ao Pudor**</label>
       </div>
       <hr>
       
       <h3>V - CRIMES CONTRA O PATRIMÔNIO:</h3>
       <div class="col col-md-12">
       <input id="Art. 19 - Roubo" type="checkbox" class="form-check-input" name="crime" value="20|350|350" onclick="calcular()">
       <label class="form-check-label" for="Art. 19 - Roubo">Art. 19 - Roubo</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 20 - Furto" type="checkbox" class="form-check-input" name="crime" value="15|250|250" onclick="calcular()">
       <label class="form-check-label" for="Art. 20 - Furto">Art. 20 - Furto</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 21 - Extorsão Mediante Sequestro" type="checkbox" class="form-check-input" name="crime" value="30|400|NA" onclick="calcular()">
       <label class="form-check-label" for="Art. 21 - Extorsão Mediante Sequestro">Art. 21 - Extorsão Mediante Sequestro**</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 22 - Estelionato" type="checkbox" class="form-check-input" name="crime" value="15|700|700" onclick="calcular()">
       <label class="form-check-label" for="Art. 22 - Estelionato">Art. 22 - Estelionato</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 23 - Dano ao Patrimônio" type="checkbox" class="form-check-input" name="crime" value="15|250|250" onclick="calcular()">
       <label class="form-check-label" for="Art. 23 - Dano ao Patrimônio">Art. 23 - Dano ao Patrimônio</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 24 - Invasão à Propriedade" type="checkbox" class="form-check-input" name="crime" value="30|500|500" onclick="calcular()">
       <label class="form-check-label" for="Art. 24 - Invasão à Propriedade">Art. 24 - Invasão à Propriedade</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 25 - Lavagem ou Ocultação de Bens" type="checkbox" class="form-check-input" name="crime" value="20|500|500" onclick="calcular()">
       <label class="form-check-label" for="Art. 25 - Lavagem ou Ocultação de Bens">Art. 25 - Lavagem/Ocultação de Bens</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 26 - Receptação" type="checkbox" class="form-check-input" name="crime" value="20|50|50" onclick="calcular()">
       <label class="form-check-label" for="Art. 26 - Receptação">Art. 26 - Receptação</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 27 - Danos Morais" type="checkbox" class="form-check-input" name="crime" value="15|200|200" onclick="calcular()">
       <label class="form-check-label" for="Art. 27 - Danos Morais">Art. 27 - Danos Morais</label>
       </div>
       <hr>
       </div>
       
       <div id="2" class="col-md-4">
       
       <h3>VI - CRIMES CONTRA A ADMINISTRAÇÃO PÚBLICA:</h3>
       <div class="col col-md-12">
       <input id="Art. 28 - Desacato" type="checkbox" class="form-check-input" name="crime" value="15|250|250" onclick="calcular()">
       <label class="form-check-label" for="Art. 28 - Desacato">Art. 28 - Desacato</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 29 - Desobediência" type="checkbox" class="form-check-input" name="crime" value="20|300|300" onclick="calcular()">
       <label class="form-check-label" for="Art. 29 - Desobediência">Art. 29 - Desobediência</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 30 - Resistência à Prisão" type="checkbox" class="form-check-input" name="crime" value="20|200|200" onclick="calcular()">
       <label class="form-check-label" for="Art. 30 - Resistência à Prisão">Art. 30 - Resistência à Prisão</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 31 - Fuga de Pessoa Presa" type="checkbox" class="form-check-input" name="crime" value="15|400|400" onclick="calcular()">
       <label class="form-check-label" for="Art. 31 - Fuga de Pessoa Presa">Art. 31 - Fuga de Pessoa Presa</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 32 - Corrupção Passiva" type="checkbox" class="form-check-input" name="crime" value="20|400|400" onclick="calcular()">
       <label class="form-check-label" for="Art. 32 - Corrupção Passiva">Art. 32 - Corrupção Passiva</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 33 - Corrupção Ativa" type="checkbox" class="form-check-input" name="crime" value="20|500|500" onclick="calcular()">
       <label class="form-check-label" for="Art. 33 - Corrupção Ativa">Art. 33 - Corrupção Ativa</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 34 - Prevaricação" type="checkbox" class="form-check-input" name="crime" value="20|750|750" onclick="calcular()">
       <label class="form-check-label" for="Art. 34 - Prevaricação">Art. 34 - Prevaricação</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 35 - Falsa Identidade" type="checkbox" class="form-check-input" name="crime" value="50|250|250" onclick="calcular()">
       <label class="form-check-label" for="Art. 35 - Falsa Identidade">Art. 35 - Falsa Identidade</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 36 - Falsa Comunicação de Crime" type="checkbox" class="form-check-input" name="crime" value="10|200|200" onclick="calcular()">
       <label class="form-check-label" for="Art. 36 - Falsa Comunicação de Crime">Art. 36 - Falsa Comunicação de Crime</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 37 - Usurpação de Função Pública" type="checkbox" class="form-check-input" name="crime" value="999|0|NA" onclick="calcular()">
       <label class="form-check-label" for="Art. 37 - Usurpação de Função Pública">Art. 37 - Usurpação de Função Pública**</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 38 - Abolição Violenta do Estado" type="checkbox" class="form-check-input" name="crime" value="30|2000|2000" onclick="calcular()">
       <label class="form-check-label" for="Art. 38 - Abolição Violenta do Estado">Art. 38 - Abolição Violenta do Estado</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 39 - Golpe de Estado" type="checkbox" class="form-check-input" name="crime" value="999|0|NA" onclick="calcular()">
       <label class="form-check-label" for="Art. 39 - Golpe de Estado">Art. 39 - Golpe de Estado**</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 40 - Obstrução de Justiça" type="checkbox" class="form-check-input" name="crime" value="30|500|500" onclick="calcular()">
       <label class="form-check-label" for="Art. 40 - Obstrução de Justiça">Art. 40 - Obstrução de Justiça</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 41 - Falso Testemunho" type="checkbox" class="form-check-input" name="crime" value="20|1000|1000" onclick="calcular()">
       <label class="form-check-label" for="Art. 41 - Falso Testemunho">Art. 41 - Falso Testemunho</label>
       </div>
       
       <hr>
       
       <h3>VII - CRIMES CONTRA A ORDEM PÚBLICA:</h3>
       <div class="col col-md-12">
       <input id="Art. 42 - Posse Ilegal de Armas" type="checkbox" class="form-check-input" name="crime" value="15|200|200" onclick="calcular()">
       <label class="form-check-label" for="Art. 42 - Posse Ilegal de Armas">Art. 42 - Posse Ilegal de Armas</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 43 - Transitar com Armas em Processos" type="checkbox" class="form-check-input" name="crime" value="10|150|150" onclick="calcular()">
       <label class="form-check-label" for="Art. 43 - Transitar com Armas em Processos">Art. 43 - Transitar com Armas em Processos</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 44 - Posse Ilegal em Zonas Populares" type="checkbox" class="form-check-input" name="crime" value="15|150|150" onclick="calcular()">
       <label class="form-check-label" for="Art. 44 - Posse Ilegal em Zonas Populares">Art. 44 - Posse Ilegal em Zonas Populares</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 45 - Posse de Substâncias Ilegais" type="checkbox" class="form-check-input" name="crime" value="10|100|100" onclick="calcular()">
       <label class="form-check-label" for="Art. 45 - Posse de Substâncias Ilegais">Art. 45 - Posse de Substâncias Ilegais</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 46 - Associação Criminosa" type="checkbox" class="form-check-input" name="crime" value="20|300|300" onclick="calcular()">
       <label class="form-check-label" for="Art. 46 - Associação Criminosa">Art. 46 - Associação Criminosa</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 47 - Disparo de Arma de Fogo" type="checkbox" class="form-check-input" name="crime" value="15|200|200" onclick="calcular()">
       <label class="form-check-label" for="Art. 47 - Disparo de Arma de Fogo">Art. 47 - Disparo de Arma de Fogo</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 48 - Desordem Social" type="checkbox" class="form-check-input" name="crime" value="20|500|500" onclick="calcular()">
       <label class="form-check-label" for="Art. 48 - Desordem Social">Art. 48 - Desordem Social</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 49 - Excesso de Velocidade" type="checkbox" class="form-check-input" name="crime" value="5|50|50" onclick="calcular()">
       <label class="form-check-label" for="Art. 49 - Excesso de Velocidade">Art. 49 - Excesso de Velocidade</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 50 - Venda Ilegal de Produtos" type="checkbox" class="form-check-input" name="crime" value="30|1000|1000" onclick="calcular()">
       <label class="form-check-label" for="Art. 50 - Venda Ilegal de Produtos">Art. 50 - Venda Ilegal de Produtos</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 51 - Lei de Propriedade Industrial" type="checkbox" class="form-check-input" name="crime" value="0|5000|5000" onclick="calcular()">
       <label class="form-check-label" for="Art. 51 - Lei de Propriedade Industrial">Art. 51 - Lei de Propriedade Industrial</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 52 - Venda Ilegal de Produtos Restritos" type="checkbox" class="form-check-input" name="crime" value="30|1000|1000" onclick="calcular()">
       <label class="form-check-label" for="Art. 52 - Venda Ilegal de Produtos Restritos">Art. 52 - Venda Ilegal de Produtos Restritos</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 53 - Transitar com Animais Exóticos" type="checkbox" class="form-check-input" name="crime" value="5|300|300" onclick="calcular()">
       <label class="form-check-label" for="Art. 53 - Transitar com Animais Exóticos">Art. 53 - Transitar com Animais Exóticos</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 54 - Poluição Visual" type="checkbox" class="form-check-input" name="crime" value="5|200|200" onclick="calcular()">
       <label class="form-check-label" for="Art. 54 - Poluição Visual">Art. 54 - Poluição Visual</label>
       </div>
       <div class="col col-md-12">
       <input id="Art. 55 - Ocultação Facial" type="checkbox" class="form-check-input" name="crime" value="3|150|150" onclick="calcular()">
       <label class="form-check-label" for="Art. 55 - Ocultação Facial">Art. 55 - Ocultação Facial</label>
       </div>
       
       <hr>
       
       <h3>ITENS APREENDIDOS:</h3>
       <textarea rows="10" style="resize: none;" maxlength="500" id="itens" class="form-control"></textarea>
       </div>
       
       <div class="col-md-4">
          <h3><i class="bi bi-eye"></i> Pré-visualização:</h3>
          <textarea rows="10" cols="50" style="resize: none;" readonly="true" maxlength="500" id="areaText" class="TextoArtigos form-control"></textarea>
          
          <div class="alert alert-red" id="penamaxima" style="display: none;" role="alert">
              Excedeu 180 MESES
          </div>
          <h4><i class="bi bi-clock-history"></i> PENA:</h4>
          <input type="text" id="pena" name="pena" class="form-control" readonly="true" size="2" style="margin-right:5px">
          <h4><i class="bi bi-cash"></i> MULTA: </h4> <input type="text" id="multa" name="multa" class="form-control" readonly="true" size="5" style="margin-right:15px">
          <h4 id="h4_1" style="display:none;">💸 FIANÇA TOTAL </h4> <input type="text" id="fianca" name="fianca" class="form-control" readonly="true" size="8" style="margin-right:10px; display:none;">
          <h4 id="h4_2" style="display:none;">💸 FIANÇA POLICIAL </h4> <input type="text" id="fianca_pol" name="fianca_pol" class="form-control" readonly="true" size="8" style="margin-right:10px; display:none;">
          <h4 id="h4_3" style="display:none;">💸 FIANÇA PAINEL </h4> <input type="text" id="fianca_bau" name="fianca_bau" class="form-control" readonly="true" size="8" style="margin-right:10px; display:none;">
          <h4 id="h4_4" style="display:none;">💸 FIANÇA ADVOGADO </h4> <input type="text" id="fianca_adv" name="fianca_adv" class="form-control" readonly="true" size="8" style="margin-right:10px; display:none;">
          
          <h4><i class="bi bi-currency-dollar"></i> DINHEIRO SUJO:</h4>
          <input type="number" id="input_sujo" placeholder="R$ Dinheiro sujo" name="sujo" class="form-control" onchange="calcular()" size="9"> 
          <br>
          <button class="btn btn-success w-100" id="copy"><i class="bi bi-clipboard"></i> Copiar</button>
          <br>
          <br>
          <button class="btn btn-danger w-100" onclick="limpar()"><i class="bi bi-trash"></i> Limpar</button>
          <br> 
          <br> 
          <h3>ATENUANTES</h3>
          <div class="col col-md-12 advogado-1">
              <input type="checkbox" class="form-check-input" id="advogado-30" name="advogado-30" value="20">🔹 Advogado constituído: Redução de 20% na pena total.
          </div>
          <div class="col col-md-12 advogado-1">
              <input id="reu-primario" type="checkbox" class="form-check-input" value="20" name="reu-primario" onchange="calcular()">🔹 Réu primário: Redução de 20% na pena total.
          </div>
                    <div class="col col-md-12 advogado-1">
              <input id="bom-comportamento" type="checkbox" class="form-check-input" value="10" name="bom-comportamento" onchange="calcular()">🔹 Bom Comportamento: Redução de 10% na pena total.
          </div>
          <!-- <div class="col col-md-12 advogado-2">
              <input id="reu-confesso" type="checkbox" class="form-check-input" value="20" name="reu-confesso" onchange="calcular()">🔹 Réu confesso: Redução de 20% na pena total.
          </div> -->
          <h3>AGRAVANTES</h3>
          <div class="col col-md-12 advogado-2">
              <input id="reu-reincidente" type="checkbox" class="form-check-input" value="10" name="reu-reincidente" onchange="calcular()">🔹 Réu reincidente: Adição de 10% na pena total.
          </div>
                    <div class="col col-md-12 advogado-2">
              <input id="mau-comportamento" type="checkbox" class="form-check-input" value="20" name="mau-comportamento" onchange="calcular()">🔹 Mau Comportamento: Adição de 20% na pena total.
          </div>
          <!-- <div class="col col-md-12 advogado-3">
              🔹 Delação premiada: Critério do policial.
              <div class="col col-md-12" style="padding-left: 5%;">
                  <input id="delacao-premiada" class="form-control" min="0" max="100" type="number" name="delacao-premiada" onchange="calcular()">
              </div>
          </div> -->
          <br>
          <input type="checkbox" class="form-check-input" id="mandado" name="mandado" value="50" onchange="calcular()">🔹 Mandado de busca e apreensão: Ordem do juiz, mandando que se apreenda coisa em poder de outrem ou em certo lugar, para ser trazida a juízo e aí ficar sob custódia do próprio juiz, mesmo que em poder de um depositário por ele designado ou do depositário público. 
          <br><br>
          <input type="checkbox" id="porte" name="porte" class="form-check-input" value="0" title="Marque se o indivíduo possuir porte de arma." onchange="calcular()"><span> 📋 POSSUI PORTE DE ARMA</span>
          <br> <br>
          <input type="checkbox" disabled="" id="fiancaP" name="fiancaP" class="form-check-input" value="0" title="Marque se o indivíduo pagou a fiança." onchange="calcular()">
              🔻 FIANÇA
          <br> <br>
          <input type="checkbox" id="inputHP" name="inputHP" class="form-check-input" value="0" title="Marque se o indivíduo foi levantado depois de morto." onchange="calcular()">
          <span> 🏥 REANIMADO:</span>
          <p>🔹(Obrigatório sempre que o preso tiver sido reanimado)</p>
          <textarea rows="10" cols="50" style="resize: none; display: none;" readonly="true" maxlength="500" id="discord-text"></textarea>

          <input hidden="" id="pena-reduzida-70" value="70">
          <input hidden="" id="pena-reducao" type="number" value="0"> 

          <script type="text/javascript">(function(){window['__CF$cv$params']={r:'6d4ede693a774cf7',m:'c1hW1Rh0H4tuZl0wsr8lc_PxHochVPe94cU5za3H6pc-1643421646-0-AZgReWNppiCIufGN9b0SQAKCqRsLtHcwRgDjgAZ+Ebwly7w0zsT9G6XS1O/UzoI0KiHefNZG3S1S37LGPme9exr6Q+bETOtZoXvE80b2jTfbfvhbNPPCZOseNmfBmgNt6A/HEo8div1AtL5xdFuLfRozIq3iNLhezke9DJu8FQdEnFcZ+SAUTYcHVynGr69bHeJn9/0I1C6Z2kVFP5+t1xgmrXaI1cyd880XCyhvg3kG',s:[0xa3d3168605,0xba02de72f3],}})();</script><script type="text/javascript">(function(){window['__CF$cv$params']={r:'6d55320baf256030',m:'ZIEu.pp.iZbUyq5KJvDLfjpPqMeOMxiNGM_gE_5Duyk-1643487986-0-AcUKQeDM0xlzizuzSCE1OWs4UCC/gTki/Wf/ptjXki9iQ5VGlYhrXoxDtlJyTdabd/omn/0PoOs+p2TFELZ2mXXA6xQBQ2b+78uInsszFfSZ930uS3lQhVc0pV+mm90Hi0ieWJJmSuym9EtYDi4CGxRFI1YKe+wVHyalMeXttvlzsYErYN8azcWTRNNeh5t9RbTkmCwQHWLPNxXvCr0wo0DuT9CtjXmfznyCLMi9IUpe',s:[0x6efed7905d,0x60ab50310e],}})();</script>	
          
          <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
      </div>
   </div>
</section>
   <script>
      $(document).ready(async function () {
          $(this).tooltip();
          try {
              const {state} = await navigator.permissions.query({name: 'clipboard-write'})
              return state === "granted"
          } catch{
              return false;
          }
      });
  </script>
  <script>
   function limpar() {
       var crimes = document.getElementsByName('crime');
       for (var i = 0; i < crimes.length; i++) {
           crimes[i].checked = false;
       }
       $("#reu-primario")[0].checked = false
    //    $("#reu-confesso")[0].checked = false
       $("#reu-reincidente")[0].checked = false
       $("#bom-comportamento")[0].checked = false
        $("#mau-comportamento")[0].checked = false
       $("#advogado-30")[0].checked = false
       $("#fiancaP")[0].checked = false
       $("#inputHP")[0].checked = false
       $("#fianca")[0].checked = false
       $("#mandado")[0].checked = false
    //    $("#delacao-premiada").val("");
       $("#fianca")[0].value = "";
       $("#pena")[0].value = "";
       $("#multa")[0].value = "";
       $("#input_sujo")[0].value = "";
       $("#condicional")[0].value = "NÃO USAR";
       $("#areaText")[0].value = "";
       $("#itens")[0].value = "";
       $("#porte")[0].checked = false;
       $('#preso_nome').val("");
       $('#preso_rg').val("");
       $("#multa").val("");
       $("#adv_rg").val("");
       $("#pena-reducao").val(0);
       $("#fianca_bau").val("");
       $("#fianca_adv").val("");
       $("#fianca_pol").val("");
   }

   $("#advogado-30").change(function () {
       var checkbox = document.getElementById("advogado-30");
       const div_p1 = document.getElementById('fianca');
       const div_p2 = document.getElementById('fianca_pol');
       const div_p3 = document.getElementById('fianca_bau');
       const div_p4 = document.getElementById('fianca_adv');
       const h4_1 = document.getElementById('h4_1');
       const h4_2 = document.getElementById('h4_2');
       const h4_3 = document.getElementById('h4_3');
       const h4_4 = document.getElementById('h4_4');
       div_p1.style.display = "block";
       div_p2.style.display = "block";
       div_p3.style.display = "block";
       div_p4.style.display = "block";
       h4_1.style.display = "block";
       h4_2.style.display = "block";
       h4_3.style.display = "block";
       h4_4.style.display = "block";
       if (checkbox.checked) {
           if ($("#adv_rg").val() === "") {
               $("#advogado-30").prop({
                   checked: false
               });
               Swal.fire({
                 text: 'Informe o RG do Advogado',
                 icon: 'error',
                 showCancelButton: false,
                 confirmButtonColor: '#3085d6',
                 confirmButtonText: 'Fechar'
               });
               div_p1.style.display = "none";
               div_p2.style.display = "none";
               div_p3.style.display = "none";
               div_p4.style.display = "none";
               h4_1.style.display = "none";
               h4_2.style.display = "none";
               h4_3.style.display = "none";
               h4_4.style.display = "none";
           }
           calcular();
       } else {
           div_p1.style.display = "none";
           div_p2.style.display = "none";
           div_p3.style.display = "none";
           div_p4.style.display = "none";
           h4_1.style.display = "none";
           h4_2.style.display = "none";
           h4_3.style.display = "none";
           h4_4.style.display = "none";
           calcular();
       }
   });
   
   function calcular() {
       const checkboxes =  document.getElementsByName('crime');
       let ids = [];
       checkboxes.forEach(checkbox => {
           if (checkbox.checked) {
               ids.push(checkbox.id);				
           }
       });
       document.getElementById('areaText').value = ids.join('\n');
       var Pena = 0;
       var Multa = 0;
       var Fianca = 0;
       var penaReduzir = 0;
       var penaRe = 0;
       var Condicional = "NÃO USAR";
       var fiancaReduzir = 0;
       /* Crimes */
       var crimes = document.getElementsByName('crime');
       for (var i = 0; i < crimes.length; i++) {
           if (crimes[i].checked) {
               var valores_crime = crimes[i].value.split("|");
               //var button = crimes[i].relatedTarget;						
               var Vinput =  crimes[i].dataset.base // "3" crimes[i].attr("");
               //document.getElementById('input_teste').value = Vinput;	
               //var Vmult = mult.val();
               Pena += parseInt(valores_crime[0]);
               Multa += parseInt(valores_crime[1]);
               Fianca += parseInt(valores_crime[2]);
               /*Condicional += parseInt(valores_crime[0])*4; */
               Condicional = "NÃO USAR";						
           }
       }
       /* dinheiro sujo */
       var sujo = parseInt(document.getElementById("input_sujo").value);
       if (sujo >= 100) {
           Multa += sujo / 100 * 50;
           Fianca += sujo / 100 * 50;
       }
       var reu_pri = document.getElementById("reu-primario");
    //    var reu_conf = document.getElementById("reu-confesso");
         var reu_rei = document.getElementById("reu-reincidente");
         var bom_comportamento = document.getElementById("bom-comportamento");
            var mau_comportamento = document.getElementById("mau-comportamento");
    //    var delacao = parseInt(document.getElementById("delacao-premiada").value);
       var PfiancaP = parseInt(document.getElementById("fiancaP").value);
       var Vmandado = document.getElementById("mandado");
       var checkboxadv = document.getElementById("advogado-30");
       var inputHP = document.getElementById("inputHP");
       if (reu_pri.checked) {
           penaRe = penaRe + 20
       }
       if (checkboxadv.checked) {
           penaRe = penaRe + 20
       }
    //    if (reu_conf.checked) {
    //        penaRe = penaRe + 20
    //    }
         if (reu_rei.checked) {
              penaRe = penaRe - 10
         }
         if (bom_comportamento.checked) {
              penaRe = penaRe + 10
            }
            if (mau_comportamento.checked) {
                penaRe = penaRe - 20
            }
         if (Vmandado.checked) {
           penaRe = penaRe - 50;
         }

       if(inputHP.checked){
           penaRe = penaRe + 0
       }
    //    if (delacao > 0) {
    //        penaRe = penaRe + delacao;
    //        if (penaRe > 100){
    //            penaRe = 100;
    //        }
    //    }
       if (penaRe > 70 ){
           penaRe = 70;
       }
       if(PfiancaP.checked){
           penaRe = 0;
           pena_txt.value = 1;
       }
       penaReduzir = Pena * parseInt(penaRe) / 100;
       var limite = Pena - penaReduzir;
       var valorFF = '';
       if(Pena > 180){
           document.getElementById("pena").value = 180;
       }else{
           document.getElementById("pena").value = Pena - penaReduzir;
       }
       document.getElementById("multa").value = "R$" + Multa.toLocaleString('pt-BR', { minimumFractionDigits: 2 }); 
       if (isNaN(Fianca) || Vmandado.checked) {
           document.getElementById("fianca").value = "SEM FIANÇA";
           document.getElementById("fianca_adv").value = "SEM FIANÇA";
           document.getElementById("fianca_pol").value = "SEM FIANÇA";
           document.getElementById("fianca_bau").value = "SEM FIANÇA";
       } else {
           //TOTAL
           var FiancaFF = Fianca * 1.3;
           document.getElementById("fianca").value = "R$" + FiancaFF.toLocaleString('pt-BR', { minimumFractionDigits: 2 });
           // ADV
           var FiancaADV = FiancaFF * 0.30;
           document.getElementById("fianca_adv").value = "R$" + FiancaADV.toLocaleString('pt-BR', { minimumFractionDigits: 2 });
           // POLICIAL
           var FiancaPOL = FiancaFF * 0.35;
           document.getElementById("fianca_pol").value = "R$" + FiancaPOL.toLocaleString('pt-BR', { minimumFractionDigits: 2 });
           //BAU
           var FiancaBAU = FiancaFF * 0.35;
           document.getElementById("fianca_bau").value = "R$" + FiancaBAU.toLocaleString('pt-BR', { minimumFractionDigits: 2 });
       }
   }
</script>
<script>
   function addZero(i) {
       if (i < 10) {i = "0" + i}
       return i;
   }
   </script>
   <script>
      $("#copy").click(async function(){
          if($("#areaText").val() != "" && 
              $('#preso_nome').val() != "" &&
              $('#preso_rg').val()!= "" &&
              $('#pena').val()!= "" &&
              $("#multa").val()!= "") {
                  calcular();
                  var checkfujo = document.getElementById("Art. 25 - Lavagem ou Ocultação de Bens");
                  var checkarma0 = document.getElementById("Art. 42 - Posse Ilegal de Armas");
                  var checkarma1 = document.getElementById("Art. 43 - Transitar com Armas em Processos");
                  var checkarma2 = document.getElementById("Art. 44 - Posse Ilegal em Zonas Populares");
                  var checkarma3 = document.getElementById("Art. 45 - Posse de Substâncias Ilegais");
                  var checkarma4 = document.getElementById("Art. 50 - Venda Ilegal de Produtos");
                  var checkarma5 = document.getElementById("Art. 52 - Venda Ilegal de Produtos Restritos");
                  var checkarma6 = document.getElementById("Art. 26 - Receptação");
                  if(checkfujo.checked && $("#input_sujo").val() === "" ){
                      Swal.fire({
                          text: 'Por favor colocar o valor do Dinheiro Sujo',
                          icon: 'error',
                          showCancelButton: false,
                          confirmButtonColor: '#3085d6',
                          confirmButtonText: 'Fechar'
                      });
                  }else if(checkarma0.checked && $("#itens").val() === "" ){
                      Swal.fire({
                          text: 'Por favor colocar a Quantidade de Armas na caixa de ITENS APREENDIDOS:',
                          icon: 'error',
                          showCancelButton: false,
                          confirmButtonColor: '#3085d6',
                          confirmButtonText: 'Fechar'
                      });
                  }else if(checkarma1.checked && $("#itens").val() === "" ){
                      Swal.fire({
                          text: 'Por favor colocar a Quantidade de Armas na caixa de ITENS APREENDIDOS:',
                          icon: 'error',
                          showCancelButton: false,
                          confirmButtonColor: '#3085d6',
                          confirmButtonText: 'Fechar'
                      });
                  }else if(checkarma2.checked && $("#itens").val() === "" ){
                      Swal.fire({
                          text: 'Por favor colocar a Quantidade de Armas na caixa de ITENS APREENDIDOS:',
                          icon: 'error',
                          showCancelButton: false,
                          confirmButtonColor: '#3085d6',
                          confirmButtonText: 'Fechar'
                      });
                  }else if(checkarma3.checked && $("#itens").val() === "" ){
                      Swal.fire({
                          text: 'Por favor colocar a Quantidade de Itens na caixa de ITENS APREENDIDOS:',
                          icon: 'error',
                          showCancelButton: false,
                          confirmButtonColor: '#3085d6',
                          confirmButtonText: 'Fechar'
                      });
                  }else if(checkarma4.checked && $("#itens").val() === "" ){
                      Swal.fire({
                          text: 'Por favor colocar a Quantidade de Produtos na caixa de ITENS APREENDIDOS:',
                          icon: 'error',
                          showCancelButton: false,
                          confirmButtonColor: '#3085d6',
                          confirmButtonText: 'Fechar'
                      });
                  }else if(checkarma5.checked && $("#itens").val() === "" ){
                      Swal.fire({
                          text: 'Por favor colocar a Quantidade de Produtos na caixa de ITENS APREENDIDOS:',
                          icon: 'error',
                          showCancelButton: false,
                          confirmButtonColor: '#3085d6',
                          confirmButtonText: 'Fechar'
                      });
                  }else if(checkarma6.checked && $("#itens").val() === "" ){
                      Swal.fire({
                          text: 'Por favor colocar os itens na caixa de ITENS APREENDIDOS:',
                          icon: 'error',
                          showCancelButton: false,
                          confirmButtonColor: '#3085d6',
                          confirmButtonText: 'Fechar'
                      });
                  }else{
                      var today = new Date();
                      var mes = today.getMonth() + 1;
                      var porte = ''
                      var fianca = ''
                      let div = document.getElementById("discord-text");
                      let text = div.innerText;
                      let textArea = document.createElement("textarea");
                      textArea.width = '1px';
                      textArea.height = '1px';
                      textArea.background = 'transparents';
                      var redPer = 100;
                      var redPer22 = 0;
                      var checkboxadv = document.getElementById("advogado-30");
                      var checkprimario = document.getElementById("reu-primario");
                      var checkreinci = document.getElementById("reu-reincidente");
                      var checkbom = document.getElementById("bom-comportamento");
                      var checkmau = document.getElementById("mau-comportamento");
                    //   var checkconfesso = document.getElementById("reu-confesso");
                      var checkmandado = document.getElementById("mandado");
                      var checkhp = document.getElementById("inputHP");
                      var checkporte = document.getElementById("porte");
                      var checkfianca = document.getElementById("fiancaP");
                      if (checkboxadv.checked) {
                          redPer22 = redPer22 + 30;
                      } 
                      if (checkprimario.checked) {
                          redPer22 = redPer22 + 20;
                      } 
                    //   if (checkconfesso.checked) {
                    //       redPer22 = redPer22 + 20;
                    //   }
                      if (redPer22 > 70 ){
                          redPer22 = 70;
                      }
                      redPer = redPer - redPer22;
                      if (checkporte.checked) {
                          porte = "Sim"
                      }else{
                          porte = "Não"
                      }
                      let h = addZero(today.getHours());
                      let m = addZero(today.getMinutes());
                      text ="OFICIAIS:\n```md"
                      +"\n# INFORMAÇÕES DO PRESO:"
                      +"\n* NOME: " + $('#preso_nome').val()
                      +"\n* RG: " + $('#preso_rg').val();
                      if (checkboxadv.checked) {
                          text +="\n\n# INFORMAÇÕES DO ADVOGADO: \n* RG: " + $('#adv_rg').val();
                          redPer = redPer - 20;
                      }
                      text +="\n\n# PENA TOTAL: " + $('#pena').val() +' meses ('+redPer+'%)'
                      +"\n# MULTA: " + $("#multa").val()+' (100%)';
                      if(checkfujo.checked){
                          text +="\n\n# DINHEIRO SUJO\n" + "R$ " + $("#input_sujo").val().toLocaleString('pt-BR', { minimumFractionDigits: 2 })
                      }
                      text +="\n\n# CRIMES: \n" + $("#areaText").val()
                      +"\n\n# ITENS APREENDIDOS\n" +$("#itens").val()
                      +"\n\n# ATENUANTES: ";
                      if (checkboxadv.checked) {
                          text +="\n* 🔹 Advogado constituído: Redução de 30% na pena total.";
                      } 
                      if (checkprimario.checked) {
                          text +="\n* 🔹 Réu primário: Redução de 20% na pena total.";
                      } 
                    //   if (checkconfesso.checked) {
                    //       text +="\n* 🔹 Réu confesso: Redução de 20% na pena total.";
                    //   } 
                      if (checkmandado.checked) {
                          text +="\n* ⚖️ Mandado do Juiz";
                      } 
                        if (checkreinci.checked) {
                            text +="\n* 🔹 Réu reincidente: Aumento de 20% na pena total.";
                        }
                        if (checkbom.checked) {
                            text +="\n* 🔹 Bom Comportamento: Redução de 10% na pena total.";
                        }
                        if (checkmau.checked) {
                            text +="\n* 🔹 Mau Comportamento: Aumento de 20% na pena total.";
                        }
                      if (checkhp.checked) {
                          text +="\n* 🏥 REANIMADO";
                      } 
                      text +="\n\n# 📋 PORTE DE ARMA: " + porte 
                      if (checkfianca.checked) {
                          text +="\n\n* 🔹 Fiança paga";
                          text +="\n\n# 💸 FIANÇA TOTAL: " + $("#fianca").val()+' ';
      
                      }
                      text +="\n* DATA: "+ today.getDate() +"/" + mes + "/" + today.getFullYear() + " - "+ h +":"+ m
                      +"\n```"
                      textArea.value = text;
                      document.body.append(textArea);
                      textArea.select();
                      document.execCommand("copy");
                      document.body.removeChild(textArea)
                      Swal.fire({
                          text: 'Copiado com Sucesso',
                          icon: 'success',
                          showCancelButton: false,
                          confirmButtonColor: '#3085d6',
                          confirmButtonText: 'Fechar'
                      });
                      const timeOut = setTimeout(inafiancavel, 3000);
                  }
          } else{
              if($("#areaText")[0].value == ""){
                  Swal.fire({
                      text: 'Escolha os crimes',
                      icon: 'error',
                      showCancelButton: false,
                      confirmButtonColor: '#3085d6',
                      confirmButtonText: 'Fechar'
                  });
              } else {
                  if($("#preso_nome")[0].value == ""){
                      Swal.fire({
                          text: 'Nome do Preso',
                          icon: 'error',
                          showCancelButton: false,
                          confirmButtonColor: '#3085d6',
                          confirmButtonText: 'Fechar'
                      });
                  } else{
                      if($("#preso_rg")[0].value == ""){
                          Swal.fire({
                              text: 'Informe o RG do Preso',
                              icon: 'error',
                              showCancelButton: false,
                              confirmButtonColor: '#3085d6',
                              confirmButtonText: 'Fechar'
                          });
                      }
                  }
              }	
          }
          })
      
      </script>
      <script>
         function limparCheckboxes(checkbox) {
           const checkboxes = document.querySelectorAll('.escolha1');
           for (let i = 0; i < checkboxes.length; i++) {
             if (checkboxes[i] !== checkbox) {
               checkboxes[i].checked = false;
             }
           }
           calcular();
         }
       </script>
       <script>
         function limparCheckboxes22(checkbox) {
           const checkboxes = document.querySelectorAll('.escolha2');
           for (let i = 0; i < checkboxes.length; i++) {
             if (checkboxes[i] !== checkbox) {
               checkboxes[i].checked = false;
             }
           }
           calcular();
         }
       
         // Capturando os elementos dos checkboxes
       const checkbox1 = document.getElementById("advogado-30");
       const checkbox2 = document.getElementById("fiancaP");
       
       // Adicionando um event listener ao checkbox1
       checkbox1.addEventListener("change", function() {
         if (checkbox1.checked) {
           // Se checkbox1 estiver marcado, habilite checkbox2
           checkbox2.disabled = false;
         } else {
           // Se checkbox1 estiver desmarcado, desabilite e desmarque checkbox2
           checkbox2.disabled = true;
           checkbox2.checked = false;
         }
       });
       </script>
   <!--================Blog Area end =================-->

  <!-- footer part start-->
  <?php include('includes/footer.php') ?>
  <!-- footer part end-->

   <!-- jquery plugins here-->
   <!-- jquery -->
   <script src="js/jquery-1.12.1.min.js"></script>
   <!-- popper js -->
   <script src="js/popper.min.js"></script>
   <script src="js/sweetalert2.js"></script>
   <!-- bootstrap js -->
   <script src="js/bootstrap.min.js"></script>
   <!-- easing js -->
   <script src="js/jquery.magnific-popup.js"></script>
   <!-- swiper js -->
   <script src="js/swiper.min.js"></script>
   <!-- swiper js -->
   <script src="js/masonry.pkgd.js"></script>
   <!-- particles js -->
   <script src="js/owl.carousel.min.js"></script>
   <!-- swiper js -->
   <script src="js/slick.min.js"></script>
   <script src="js/gijgo.min.js"></script>
   <script src="js/jquery.nice-select.min.js"></script>
   <!-- custom js -->
   <script src="js/custom.js"></script>
</body>

</html>
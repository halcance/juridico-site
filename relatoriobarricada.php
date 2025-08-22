<!doctype html>
<html lang="pt-BR">
<?php 
$page_title = "Relatório Barricada";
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
    <h2>Relatório de Barricada</h2>

    <div class="form-group">
      <label>Unidade Responsável</label>
      <select id="unidade" class="form-control">
        <option value="">Selecione...</option>
        <option value="Cavalaria Convencional">Cavalaria Convencional</option>
        <option value="Texas Rangers">Texas Rangers</option>
        <option value="Dragoons">Dragoons</option>
        <option value="1° Regimento da Cavalaria">1° Regimento da Cavalaria</option>
      </select>
    </div>

    <div class="form-group">
      <label>Data da Operação</label>
      <input type="datetime-local" id="data" class="form-control">
    </div>

    <div class="form-group">
      <label>Localidade / Estrada Vigiada</label>
      <input type="text" id="local" class="form-control" placeholder="Ex: Trilha Sul de Valentine / Ponte de Flat Iron">
    </div>

    <div class="form-group">
      <label>Agentes Envolvidos</label>
      <textarea id="agentes" class="form-control" rows="3" placeholder="- Oficial Fulano (Patente)&#10;- Oficial Sicrana (Patente)"></textarea>
    </div>

    <div class="form-group">
      <label>Cidadãos Abordados</label>
      <textarea id="abordados" class="form-control" rows="8" placeholder="1. **Nome:**&#10;   **Identidade:**&#10;   **Motivo da abordagem:**&#10;   **Resultado:** (Regular / Porte vencido / Substância ilegal / Arma sem registro / Outro)&#10;   **Providências tomadas:** (Advertência / Apreensão / Prisão / Liberação)&#10;&#10;2. ..."></textarea>
    </div>

    <div class="form-group">
      <label>Materiais Apreendidos</label>
      <div class="mb-2">
        <label class="mr-2"><input type="checkbox" class="materiais-check" value="Armas sem porte"> Armas sem porte</label>
        <label class="mr-2"><input type="checkbox" class="materiais-check" value="Porte vencido"> Porte vencido</label>
        <label class="mr-2"><input type="checkbox" class="materiais-check" value="Substâncias ilegais"> Substâncias ilegais</label>
        <label class="mr-2"><input type="checkbox" class="materiais-check" value="Documentos adulterados"> Documentos adulterados</label>
        <label class="mr-2"><input type="checkbox" class="materiais-check" value="Contrabando"> Contrabando</label>
        <label class="mr-2"><input type="checkbox" class="materiais-check" value="Outros"> Outros</label>
      </div>
      <textarea id="materiais" class="form-control" rows="4" placeholder="Descrição e quantidade dos itens apreendidos:&#10;Ex: 1x Rifle Rolling Block sem registro | 3x Pacotes de ópio"></textarea>
    </div>

    <div class="form-group">
      <label>Considerações Finais</label>
      <textarea id="consideracoes" class="form-control" rows="4" placeholder="Observações gerais sobre a conduta dos abordados, incidentes, resistência, denúncias recebidas etc."></textarea>
    </div>

    <div class="form-group">
      <label>Oficial Responsável pela Redação</label>
      <input type="text" id="responsavel" class="form-control">
    </div>

    <div class="form-group">
      <label>Patente</label>
      <input type="text" id="patente" class="form-control">
    </div>

    <button class="btn btn-primary mt-3" onclick="copiarRelatorio()">📋 Copiar Relatório para Discord</button>

    <textarea id="resultado" class="form-control mt-3" rows="20" readonly></textarea>
  </div>
</section>

<script>
function copiarRelatorio() {
  const unidade = document.getElementById('unidade').value;
  const dataInput = document.getElementById('data').value;
  const local = document.getElementById('local').value;
  const agentes = document.getElementById('agentes').value;
  const abordados = document.getElementById('abordados').value;
  const materiaisDescricao = document.getElementById('materiais').value;
  const consideracoes = document.getElementById('consideracoes').value;
  const responsavel = document.getElementById('responsavel').value;
  const patente = document.getElementById('patente').value;

  // Materiais checkboxes
  const materiaisChecks = Array.from(document.querySelectorAll('.materiais-check'))
    .filter(cb => cb.checked)
    .map(cb => `- [x] ${cb.value}`)
    .concat(
      Array.from(document.querySelectorAll('.materiais-check'))
        .filter(cb => !cb.checked)
        .map(cb => `- [ ] ${cb.value}`)
    )
    .join('\n');

  // Data/hora formatada
  let dataOperacao = '';
  if (dataInput) {
    const dt = new Date(dataInput);
    const dia = String(dt.getDate()).padStart(2, '0');
    const mes = String(dt.getMonth() + 1).padStart(2, '0');
    const ano = dt.getFullYear();
    const hora = String(dt.getHours()).padStart(2, '0');
    const min = String(dt.getMinutes()).padStart(2, '0');
    dataOperacao = `${dia}/${mes}/${ano} – Início: ${hora}h${min}min | Término: 00h00min`;
  } else {
    dataOperacao = 'xx/xx/1899 – Início: 00h00min | Término: 00h00min';
  }

  // Data do relatório (timestamp)
  const now = new Date();
  const diaR = String(now.getDate()).padStart(2, '0');
  const mesR = String(now.getMonth() + 1).padStart(2, '0');
  const anoR = now.getFullYear();
  const dataRelatorio = `${diaR}/${mesR}/${anoR}`;

  const texto = `# RELATÓRIO DE BARRICADA – COMARCA DE BLACKWATER

🐴 **UNIDADE RESPONSÁVEL:**  
${unidade ? unidade : '(Ex: Destacamento da Cavalaria de Strawberry)'}

📆 **DATA DA OPERAÇÃO:**  
${dataOperacao}

🗺️ **LOCALIDADE / ESTRADA VIGIADA:**  
${local ? local : '(Ex: Trilha Sul de Valentine / Ponte de Flat Iron)'}

👮 **AGENTES ENVOLVIDOS:**  
${agentes ? agentes : '- Oficial Fulano (Patente)\n- Oficial Sicrana (Patente)\n- ...'}

## 🚨 CIDADÃOS ABORDADOS:
${abordados ? abordados : '1. **Nome:**  \n   **Identidade:**  \n   **Motivo da abordagem:**  \n   **Resultado:** (Regular / Porte vencido / Substância ilegal / Arma sem registro / Outro)  \n   **Providências tomadas:** (Advertência / Apreensão / Prisão / Liberação)\n\n2. *(repita conforme necessário)*'}

## 📦 MATERIAIS APREENDIDOS:
${materiaisChecks}

**Descrição e quantidade dos itens apreendidos:**  
${materiaisDescricao ? materiaisDescricao : '(Ex: 1x Rifle Rolling Block sem registro | 3x Pacotes de ópio)'}

## ✍️ CONSIDERAÇÕES FINAIS:
${consideracoes ? consideracoes : '(Observações gerais sobre a conduta dos abordados, incidentes, resistência, denúncias recebidas etc.)'}

✏️ **OFICIAL RESPONSÁVEL PELA REDAÇÃO:**  
Nome: ${responsavel ? responsavel : 'xx'}
Patente: ${patente ? patente : 'xx'}  
Data: ${dataRelatorio}`;

  document.getElementById('resultado').value = texto;
  navigator.clipboard.writeText(texto);
  alert("Relatório copiado com sucesso!");
}
</script>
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
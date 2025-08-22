<!doctype html>
<html lang="pt-BR">
<?php 
$page_title = "Relatório de Custódia";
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
                     <h2>Relatório de Custódia</h2>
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
  <label>Comarca</label>
  <input type="text" id="comarca" class="form-control" placeholder="Ex.: Blackwater">
</div>

<div class="form-group">
  <label>Data</label>
  <input type="text" id="data" class="form-control" placeholder="dd/mm/1899">
</div>

<div class="form-group">
  <label>Nome do Advogado</label>
  <input type="text" id="advogado" class="form-control">
</div>

<div class="form-group">
  <label>Registro Profissional</label>
  <input type="text" id="registro" class="form-control">
</div>

<div class="form-group">
  <label>Escritório</label>
  <input type="text" id="escritorio" class="form-control">
</div>

<div class="form-group">
  <label>Delegacia / Xerifado</label>
  <input type="text" id="local" class="form-control">
</div>

<div class="form-group">
  <label>Nome do Xerife ou Responsável</label>
  <input type="text" id="responsavel" class="form-control">
</div>

<div class="form-group">
  <label>Detidos Visitados</label>
  <textarea id="detidos" class="form-control" placeholder="Ex.: Nº 01 - Nome - Motivo - Data/Hora - Situação Atual"></textarea>
</div>

<div class="form-group">
  <label>Condições de Custódia</label>
  <textarea id="condicoes" class="form-control"></textarea>
</div>

<div class="form-group">
  <label>Observações Adicionais</label>
  <textarea id="observacoes" class="form-control"></textarea>
</div>
<button class="btn btn-primary mt-3" onclick="copiarRelatorio()">📋 Copiar Relatório para Discord</button>

    <textarea id="resultado" class="form-control mt-3" rows="20" readonly></textarea>
  </div>
</section>


<script>
function gerarRelatorio() {
    let comarca = document.getElementById("comarca").value;
    let data = document.getElementById("data").value;
    let advogado = document.getElementById("advogado").value;
    let registro = document.getElementById("registro").value;
    let escritorio = document.getElementById("escritorio").value;
    let local = document.getElementById("local").value;
    let responsavel = document.getElementById("responsavel").value;
    let detidos = document.getElementById("detidos").value;
    let condicoes = document.getElementById("condicoes").value;
    let observacoes = document.getElementById("observacoes").value;

    let relatorio = `📜 **RELATÓRIO DE CUSTÓDIA**
*Comarca de ${comarca}*
Data: ${data}

**1. IDENTIFICAÇÃO DO ADVOGADO**
- Nome: ${advogado}
- Registro Profissional: ${registro}
- Escritório: ${escritorio}

**2. LOCAL E AUTORIDADE VISITADA**
- Delegacia / Xerifado: ${local}
- Nome do Xerife ou Responsável: ${responsavel}

**3. DETIDOS VISITADOS**
${detidos}

**4. CONDIÇÕES DE CUSTÓDIA**
${condicoes}

**5. OBSERVAÇÕES ADICIONAIS**
${observacoes}

**6. ASSINATURA**
${advogado}`;

    document.getElementById("resultado").value = relatorio;
}
</script>


</body>

</html>
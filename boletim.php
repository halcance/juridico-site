<!DOCTYPE html>
<html lang="pt-BR">
<?php 
$page_title = "Formulário de Boletim de Ocorrência";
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
                            <h2>Boletim de Ocorrência</h2>
                            <p>Preencha abaixo os detalhes do ocorrido.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- breadcrumb end-->

    <!-- Form Section -->
    <section class="form_area section_padding">
        <div class="container">
            <form action="processar_boletim.php" method="POST">
                <!-- Data e Hora -->
                <div class="form-group">
                    <label for="data_hora">Data e Hora do Ocorrido:</label>
                    <input type="datetime-local" id="data_hora" name="data_hora" class="form-control" required>
                </div>
                
                <!-- Local do Ocorrido -->
                <div class="form-group">
                    <label for="local">Local do Ocorrido:</label>
                    <input type="text" id="local" name="local" class="form-control" placeholder="Informe o local" required>
                </div>
                
                <!-- Informações da Vítima -->
                <div class="form-group">
                    <label for="vitima">Nome da Vítima:</label>
                    <input type="text" id="vitima" name="vitima" class="form-control" placeholder="Nome completo da vítima" required>
                </div>
                
                <!-- Descrição dos Fatos -->
                <div class="form-group">
                    <label for="descricao_fatos">Descrição dos Fatos:</label>
                    <textarea id="descricao_fatos" name="descricao_fatos" class="form-control" rows="5" placeholder="Descreva os fatos ocorridos" required></textarea>
                </div>
                
                <!-- Informações do Suspeito -->
                <div class="form-group">
                    <label for="descricao_suspeito">Descrição e Informações do Suspeito:</label>
                    <textarea id="descricao_suspeito" name="descricao_suspeito" class="form-control" rows="5" placeholder="Informe as características do suspeito" required></textarea>
                </div>
                
                <!-- Botões de Ação -->
                <div class="form-group">
                    <button type="submit" class="btn btn-success w-100">Enviar Boletim</button>
                    <button type="reset" class="btn btn-danger w-100 mt-2">Limpar</button>
                </div>
            </form>
        </div>
    </section>

    <!-- footer part start-->
    <?php include('includes/footer.php') ?>
    <!-- footer part end-->

    <!-- Scripts -->
    <script src="js/jquery-1.12.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/sweetalert2.js"></script>
    <script src="js/custom.js"></script>
</body>
</html>
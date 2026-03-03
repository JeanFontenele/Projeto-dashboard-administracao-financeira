<!--
    Continuar trabalhando a exibição do relatorio, preenchendo as box com as informações, estilizando e colocando os gráficos. Depois trabalhar na página de investimentos colocando input para receber valor e calculando e exibindo na tela quanto renderia se investisse naquele ativo de renda fixa.
-->
<?php
    //include('C:/xampp/htdocs/Dashboard_financeira/Controller/relatorioControler.php');
    $pegaDataRegistro = new Controller\relatorioControler;
    $pegaData = $pegaDataRegistro->puxaDataRegistro();    
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão Financeira</title>
    <link rel="stylesheet" href="<?= INCLUDE_PATH ?>fontawesome-free-6.7.2-web/css/all.min.css"/>
    <link rel="stylesheet" href="<?php echo INCLUDE_PATH ?>estilo/style.css"/>
</head>
<body>
    
    <?php include('View/pages/include/sidebar.php'); ?>

    <header>
        <div class="menu-icon">
            <i class="fa-solid fa-bars"></i>
            <p style="display:inline-block;"><?= ($pegaData != '') ? 'Último registro: '.$pegaData : $dataRegistro; ?></p>
        </div>
        <span><i class="fa-solid fa-house"></i> <a href="<?= INCLUDE_PATH_URL ?>home">Home</a></span>
        <span><i class="fa-solid fa-power-off"></i> <a href="#">Deslogar</a></span>
        <div class="clear"></div>
    </header>
    <div class="main-content">
        <div class="body-content">
            <?php 
                $relatorio = new Controller\relatorioControler;
                
                if(isset($_POST['gerar_relatorio'])){
                    $valoresSomados = $relatorio->pegaDadosRelatorio($_POST['mes'],$_POST['ano']);
                    if($valoresSomados != false){
                        $detalhesFinanceiros = $relatorio->pegaDetalhesFinanceiros($_POST['mes'],$_POST['ano']);
                        $proventos = $detalhesFinanceiros['proventos'];
                        $debitos = $detalhesFinanceiros['debitos'];
                        if($debitos[0] != 0 && $debitos[1] != 0){
                            $detalhesDebitos = $debitos[0];
                            $somaDebitos = $debitos[1];
                        }else{
                            $somaDebitos[0] = 0;
                            $somaDebitos[1] = 0;
                            $somaDebitos[2] = 0;
                            $detalhesDebitos = 0;
                        }
                    }
                    $valoresNoCredito = $relatorio->pegaDadosNoCredito($_POST['mes'],$_POST['ano']);
                    if($valoresNoCredito != 0){
                        $detalhesNoCredito = $valoresNoCredito[0];
                        $totalNoCredito = $valoresNoCredito[1];
                    }
                }
            ?>

            <div class="secao1">
                <form class="gera-relatorio" method="post">
                    <div class="box-select">
                        <label for="mes">Mês</label>
                        <select name="mes" id="mes">
                            <?php  
                                $meses = ['Janeiro','Fevereiro','Março','Abril','Maio','Junho','Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'];
                                foreach ($meses as $key => $value) {
                            ?>
                                    <option value="<?= $value ?>"><?= $value ?></option>
                            <?php } ?>        
                        </select>
                    </div><!--box-select-->
                    
                    <div class="box-select">
                        <label for="ano">Ano</label>
                        <select name="ano" id="ano">
                            <?php 
                                $listaAno =  date('Y'); 
                                for($i = 1; $i <= 4; $i++){    
                            ?>
                                    
                                    <option value="<?= $listaAno ?>"><?= $listaAno ?></option>

                            <?php 
                                    $listaAno = $listaAno - 1;
                                } 
                            ?>
                        </select>
                    </div><!--box-select-->
                    <button name="gerar_relatorio">Gerar</button>
                </form><!--gera-relatorio-->
            </div><!--secao1-->
            
            <?php
                if(isset($_POST['gerar_relatorio']) && $valoresSomados != false){
            ?>
                
                <section class="valores-somados">    
                    <div class="secao2">
                            <div class="container-box">
                                <div class="center-box">
                                    <div class="box-soma">
                                        <?= 'R$ '.number_format($valoresSomados[0],2,',','.') ?>
                                        <p>Cumulativo</p>
                                    </div>
                                    <div class="box-soma">
                                        <?= 'R$ '.number_format($valoresSomados[1],2,',','.') ?>
                                        <p>Total proventos</p>
                                    </div>
                                    <div class="box-soma">
                                        <?= 'R$ '.number_format($valoresSomados[2],2,',','.') ?>
                                        <p>Total de Débitos</p>
                                    </div>
                                </div><!--center-box-->
                            </div><!--container-->
                    </div><!--secao1-->
                </section><!--valores-somados-->    
                
                <div class="container">    
                    <section class="detalhes-financeiros">
                        <div class="proventos box-detalhes">
                            <h3>Proventos</h3>
                            <?php
                                if($proventos == 0){
                                    echo '<p>R$ 0,00</p>';
                                }else{
                                    foreach ($proventos as $key => $value) {
                                        echo '<p>R$ '.number_format($proventos[$key][0],2,',','.').': '.$proventos[$key][1].'</p>';
                                    }
                                }
                            ?>
                        </div>

                        <div class="debitos box-detalhes">
                            <h3>Débitos</h3>
                            <?php
                                echo '<p>Contas fixas: R$ '.number_format($somaDebitos[0],2,',','.').'</p>';
                                echo '<p>Gastos por fora: R$ '.number_format($somaDebitos[1],2,',','.').'</p>';
                                echo '<p>Gastos necessários: R$ '.number_format($somaDebitos[2],2,',','.').'</p>';
                            ?>
                            <br>
                            <button id="detalhes-debitos">Exibir detalhes débitos</button>
                            <div id="detalhes-gastos">
                                <div id="lista-gastos">
                                    <h3>Contas fixas:</h3>
                                    <?php
                                        if($detalhesDebitos == 0){
                                            echo '<p>R$ '.number_format($detalhesDebitos,2,',','.').'</p>';
                                        }else{
                                            foreach ($detalhesDebitos as $key => $value) {
                                                if($detalhesDebitos[$key][2] == 'conta_fixa'){
                                                    echo '<p>R$ '.number_format($detalhesDebitos[$key][1],2,',','.').'  '.$detalhesDebitos[$key][3].'</p>';
                                                }
                                            }
                                        }
                                    ?>
                                    <h3>Gastos por fora:</h3>
                                    <?php
                                        if($detalhesDebitos == 0){
                                            echo '<p>R$ '.number_format($detalhesDebitos,2,',','.').'</p>';
                                        }else{
                                            foreach ($detalhesDebitos as $key => $value) {
                                                if($detalhesDebitos[$key][2] == 'gasto_por_fora'){
                                                    echo '<p>R$ '.number_format($detalhesDebitos[$key][1],2,',','.').'  '.$detalhesDebitos[$key][3].'</p>';
                                                }
                                            }
                                        }
                                    ?>
                                    <h3>Gastos necessários:</h3>
                                    <?php
                                        if($detalhesDebitos == 0){
                                                echo '<p>R$ '.number_format($detalhesDebitos,2,',','.').'</p>';
                                        }else{
                                            foreach ($detalhesDebitos as $key => $value) {
                                                if($detalhesDebitos[$key][2] == 'gasto_necessario'){
                                                    echo '<p>R$ '.number_format($detalhesDebitos[$key][1],2,',','.').'  '.$detalhesDebitos[$key][3].'</p>';
                                                }
                                            }
                                        }
                                    ?>
                                </div><!--lista-gastos-->
                            </div><!--detalhes-gastos-->
                        </div>

                        <div class="creditos box-detalhes">
                            <h3>Valores no crédito</h3>
                            <br>
                            <?php
                                if($valoresNoCredito != 0){
                                    echo '<h4>Total: R$ '.number_format($totalNoCredito,2,',','.').'</h4>';
                                    echo '<br>';
                                    echo '<h4>Detalhes</h4>';
                                    foreach ($detalhesNoCredito as $key => $value) {
                                        echo '<p>R$ '.number_format($detalhesNoCredito[$key][1],2,',','.').'  '.$detalhesNoCredito[$key][2].'</p>';
                                    }
                                }else{ 
                                    echo '<h4>Não há valores no crédito no registro!</h4>';
                                } 
                            ?>
                        </div>

                        <div class="box-detalhes">
                             <h3>Total final com os débitos:</h3>
                             <br>
                             <?php 
                                $totalFinal = ($valoresSomados[0] + $valoresSomados[1]) - $valoresSomados[2]; 
                                echo '<p style="font-size:18px;margin-left:10px;">R$ '.number_format($totalFinal,2,',','.').'</p>';  
                            ?>
                             
                        </div>   
                    </section><!--detalhes-financeiros-->

                    <section class="detalhes-graficos">
                        <div class="grafico">
                            <canvas id="grafico"></canvas>
                        </div>        

                        <div class="grafico2">
                            <div style="width:100%;">
                                <canvas id="grafico2"></canvas>
                            </div>
                        </div>

                        <div style="width: 100%;" class="grafico3">
                            <canvas id="grafico3"></canvas>
                        </div>
                    </section><!--detalhes-graficos-->

            <?php }else if(isset($_POST['gerar_relatorio']) && $valoresSomados == false){
                    echo '<div class="aviso">Não há registro na data especificada!</div>';
            } ?> 
                </div><!--container-->
        </div><!--body-content-->
    </div><!--main-content-->

<script src="<?= INCLUDE_PATH ?>javascript/function.js"></script>    
<script src="<?= INCLUDE_PATH ?>javascript/menu.js"></script>    
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    var somaFixo = "<?php echo $somaDebitos[0] ?>";
    var somaPorFora = "<?php echo $somaDebitos[1] ?>";
    var somaNecessario = "<?php echo $somaDebitos[2] ?>";
    var proventos = "<?php echo $valoresSomados[1] ?>";
    var somaDosDebitos = "<?php echo $valoresSomados[2] ?>";
    var totalFinalDoMes = "<?php echo $totalFinal ?>";
    
    const ctx = document.getElementById('grafico');
    const ctx2 = document.getElementById('grafico2');
    const ctx3 = document.getElementById('grafico3');

    new Chart(ctx, {
        type: 'doughnut',
        data: {
        labels: ['Total proventos','Contas Fixas', 'Gastos por fora', 'Gastos necessários'],
        datasets: [{
            label: 'Movimentação financeira',
            data: [proventos,somaFixo,somaPorFora,somaNecessario],
            borderWidth: 1,
            backgroundColor: ['rgba(239, 250, 30, 0.7)','rgba(252, 23, 15, 0.7)','rgba(18, 64, 230, 0.7)','rgba(14, 105, 39, 0.7)']
        }]
        },
        options: {
        scales: {
            y: {
            beginAtZero: true
            }
        }
        }
    });

    new Chart(ctx2, {
        type: 'line',
        data: {
            labels: ['Total proventos', 'Soma Débitos','Contas Fixas', 'Gastos por fora', 'Gastos necessários', 'Saldo fim do mês'],
            datasets: [{
                label: 'Movimentação financeira',
                data: [proventos,somaDosDebitos,somaFixo,somaPorFora,somaNecessario,totalFinalDoMes],
                borderWidth: 1,
                backgroundColor: [
                    'rgba(239, 250, 30, 0.7)',
                    'rgba(148, 38, 212, 0.7)',
                    'rgba(252, 23, 15, 0.7)',
                    'rgba(18, 64, 230, 0.7)',
                    'rgba(14, 105, 39, 0.7)',
                    'rgba(127, 130, 90, 0.7)'
                ]
            }]
        },
        options: {
            scales: {
                y: {
                beginAtZero: true
                }
            },
            plugins: {
                subtitle: {
                    text: 'Subtitulo do grafico',
                    font: {size: 10}
                }
            }
        }
    });

    new Chart(ctx3, {
        type: 'bar',
        data: {
        labels: ['Total proventos', 'Soma Débitos','Contas Fixas', 'Gastos por fora', 'Gastos necessários'],
        datasets: [{
            label: 'Movimentação financeira',
            data: [proventos,somaDosDebitos,somaFixo,somaPorFora,somaNecessario],
            borderWidth: 1,
            backgroundColor: ['rgba(239, 250, 30, 0.7)','rgba(148, 38, 212, 0.7)','rgba(252, 23, 15, 0.7)','rgba(18, 64, 230, 0.7)','rgba(14, 105, 39, 0.7)']
        }]
        },
        options: {
        scales: {
            y: {
            beginAtZero: true
            }
        }
        }
    });
</script>   
</body>
</html>
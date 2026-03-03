<?php
    //include('C:/xampp/htdocs/Dashboard_financeira/Controller/relatorioControler.php');
    //include('C:/xampp/htdocs/Dashboard_financeira/Controller/HomeControler.php');
    $dataRegistro = date('d/m/Y H:i:s');
    $pegaDataRegistro = new Controller\relatorioControler;
    @$pegaData = $pegaDataRegistro->puxaDataRegistro();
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
        <div style="max-width:900px;margin:0 auto;padding:20px 2%;" class="body-content">
            <h1 id="bem-vindo"></h1>
            <?php
                $registra = new Controller\HomeControler;
                if(isset($_POST['registrar_proventos'])){
                    $registra->registraProventos($_POST['valor_acumulado'],$_POST['proventos_do_mes'],$_POST['descricao_proventos'],$_POST['data_proventos']);
                    $registra->registraData($dataRegistro);
                }    
                if(isset($_POST['registrar_debito'])){
                    $registra->registraData($dataRegistro);
                    if($_POST['opcao_debito'] == 'gasto_no_credito'){
                        $registra->registraDebNoCredito($_POST['valor_debito'],$_POST['descricao_debito'],$_POST['opcao_debito'],$_POST['data_debito']);
                    }else{
                        $registra->registraDebitos($_POST['valor_debito'],$_POST['descricao_debito'],$_POST['opcao_debito'],$_POST['data_debito']);
                    }
                }
            ?>
            <section class="proventos">
                <div class="container">
                    <h2>Proventos</h2>
                    <form class="form-home" method="post">
                        <label>Cumulativo do mês anterior:</label>
                        <input type="number" placeholder="Digite aqui..." step="0.01" name="valor_acumulado" id="valor_acumulado"/>
                        <label>Proventos do mês</label>
                        <input type="number" placeholder="Digite aqui..." step="0.01" name="proventos_do_mes" id="proventos_do_mes"/>
                        <label>Descrição dos proventos</label>
                        <input type="text" placeholder="Descrição..." name="descricao_proventos"/>
                        <label>Data:</label>
                        <input type="date" name="data_proventos"/>
                        <input type="submit" value="Registrar" name="registrar_proventos"/>   
                    </form>
                </div><!--container-->
            </section>

            <section class="debitos">
                <div class="container">
                    <h2>Débitos</h2>
                    <form class="form-home" method="post">
                        <label>Valor débito</label>
                        <input type="number" placeholder="Digite aqui..." step="0.01" name="valor_debito" id="valor_debito"/>
                        <label>Descrição</label>
                        <input type="text" placeholder="Digite aqui..." name="descricao_debito"/>
                        <label>Tipo de débito</label>
                        <select name="opcao_debito" id="opcao_debito">
                            <option value="conta_fixa">Conta fixa</option>
                            <option value="gasto_por_fora">Gasto por fora</option>
                            <option value="gasto_necessario">Gasto necessário</option>
                            <option value="gasto_no_credito">Gasto no crédito</option>
                        </select>
                        <label>Data:</label>
                        <input type="date" name="data_debito">
                        <input type="submit" value="Registrar" name="registrar_debito"/>
                    </form>
                </div><!--container-->
            </section>
        </div><!--body-content-->
    </div><!--main-content-->

<script src="<?= INCLUDE_PATH ?>javascript/menu.js"></script>    
<script>
    var tamanhoTela = window.innerWidth;
    var titulo = document.getElementById('bem-vindo');
    if(tamanhoTela <= 500){
        titulo.innerText = 'Bem vindo(a) ao seu gestor financeiro';
        titulo.style.textAlign = 'center';
    }else{
        titulo.innerText = 'Bem vindo(a) a sua Dashboard';
    }
</script>
</body>
</html>
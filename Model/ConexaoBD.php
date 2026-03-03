<?php

    namespace Model;
    //include('C:/xampp/htdocs/Dashboard_financeira/Model/MySql.php');

    class ConexaoBD
    {
        public function RegistraDadosProv($valor_acumulado,$proventos_do_mes,$descricao_proventos,$data_proventos){
            $pdo = new MySql;
            $BD = $pdo->conectar();
            
            if($valor_acumulado != '' && $proventos_do_mes != '' && $descricao_proventos != '' && $data_proventos != ''){
                $puxaProvento = $BD->prepare("SELECT id FROM proventos WHERE mes_ano=?");
                $puxaProvento->execute(array($data_proventos));
                if($puxaProvento->rowCount() >= 1){
                    $puxaProventoId = $puxaProvento->fetch()['id'];
                    $puxaCumulativo = $BD->prepare("SELECT * FROM `cumulativo_mes_anterior` WHERE proventos_id=?");
                    $puxaCumulativo->execute(array($puxaProventoId));
                    if($puxaCumulativo->rowCount() >= 1){
                        echo '<h2 class="avisoErro">Já existe valor cumulativo no banco de dados!</h2>';
                    }else{
                        $gravarNoBanco = $BD->prepare("INSERT INTO proventos VALUES (null,?,?,?)");
                        $gravarNoBanco->execute(array($proventos_do_mes,$descricao_proventos,$data_proventos));

                        $id = $BD->prepare("SELECT id FROM proventos WHERE mes_ano=?");
                        $id->execute(array($data_proventos));
                        $id = $id->fetch();
                        
                        $valorAcumulado = $BD->prepare("INSERT INTO `cumulativo_mes_anterior` VALUES (null,?,?)");
                        $valorAcumulado->execute(array($valor_acumulado,$id['id']));
                        echo '<h2 class="avisoSucesso">Valores inseridos com sucesso!</h2>';
                    }
                }else{
                    $gravarNoBanco = $BD->prepare("INSERT INTO proventos VALUES (null,?,?,?)");
                    $gravarNoBanco->execute(array($proventos_do_mes,$descricao_proventos,$data_proventos));

                    $id = $BD->prepare("SELECT id FROM proventos WHERE mes_ano=?");
                    $id->execute(array($data_proventos));
                    $id = $id->fetch();
                    
                    $valorAcumulado = $BD->prepare("INSERT INTO `cumulativo_mes_anterior` VALUES (null,?,?)");
                    $valorAcumulado->execute(array($valor_acumulado,$id['id']));
                    echo '<h2 class="avisoSucesso">Valores inseridos com sucesso!</h2>';
                }
                
            }else{
                if($valor_acumulado != '' && $proventos_do_mes == '' && $descricao_proventos == '' && $data_proventos != ''){
                    //Verifica se o cumulativo foi preenchido primeiro.
                    $puxaProvento = $BD->prepare("SELECT * FROM proventos WHERE mes_ano=?");
                    $puxaProvento->execute(array($data_proventos));
                    if($puxaProvento->rowCount() >= 1){
                        $puxaProvento = $puxaProvento->fetchAll()[0];
                        $puxaProventoId = $puxaProvento['id'];
                        $puxaCumulativo = $BD->prepare("SELECT * FROM `cumulativo_mes_anterior` WHERE proventos_id=?");
                        $puxaCumulativo->execute(array($puxaProventoId));
                        if($puxaCumulativo->rowCount() >= 1){
                            $puxaCumulativo = $puxaCumulativo->fetchAll()[0];
                            if($puxaCumulativo['valor_acumulado_mes_passado'] == null){
                                $atualizaCumulativo = $BD->prepare("UPDATE `cumulativo_mes_anterior` SET valor_acumulado_mes_passado='$valor_acumulado' WHERE proventos_id=?");
                                $atualizaCumulativo->execute(array($puxaProventoId));
                                echo '<h2 class="avisoSucesso">Cumulativo atualizado com sucesso!</h2>';
                            }else{
                                echo '<h2 class="avisoErro">Já existe valor cumulativo no banco de dados!</h2>';
                            }
                        }else{
                            //Pega a id da linha da tabela para ligar na outra tabela.
                            $inserirValorAcumulado = $BD->prepare("INSERT INTO `cumulativo_mes_anterior` VALUES (null,?,?)");
                            $inserirValorAcumulado->execute(array($valor_acumulado,$puxaProventoId));
                            echo '<h2 class="avisoSucesso">Cumulativo inserido com sucesso!</h2>';
                        }
                    }else{
                        $inserirProventoVazio = $BD->prepare("INSERT INTO proventos VALUES (null,?,?,?)");
                        $inserirProventoVazio->execute(array($proventos_do_mes,$descricao_proventos,$data_proventos));
                        $id = $BD->prepare("SELECT id FROM proventos WHERE mes_ano=?");
                        $id->execute(array($data_proventos));
                        $id = $id->fetch()['id'];
                        $inserirValorAcumulado = $BD->prepare("INSERT INTO `cumulativo_mes_anterior` VALUES (null,?,?)");
                        $inserirValorAcumulado->execute(array($valor_acumulado,$id));
                        echo '<h2 class="avisoSucesso">Cumulativo inserido com sucesso!</h2>';
                    }

                }else if($valor_acumulado == '' && $proventos_do_mes != '' && $descricao_proventos != '' && $data_proventos != ''){
                    //Verifica se o provento foi preenchido primeiro.
                    $puxaProvento = $BD->prepare("SELECT * FROM proventos WHERE mes_ano=?");
                    $puxaProvento->execute(array($data_proventos));
                    if($puxaProvento->rowCount() >= 1){
                        //Verifica se está vazio.
                        $puxaProvento = $puxaProvento->fetchAll()[0];
                        if($puxaProvento['proventos_do_mes_atual'] == null && $puxaProvento['descricao_proventos'] == null){
                            $atualizaProvento = $BD->prepare("UPDATE `proventos` SET proventos_do_mes_atual = '$proventos_do_mes', descricao_proventos = '$descricao_proventos' WHERE mes_ano=?");
                            $atualizaProvento->execute(array($data_proventos));
                        }else{
                            $gravarNoBanco = $BD->prepare("INSERT INTO proventos VALUES (null,?,?,?)");
                            $gravarNoBanco->execute(array($proventos_do_mes,$descricao_proventos,$data_proventos));
                        }
                    }else{
                        //Verifica a tabela cumulativo pra inserir uma linha vazia pra ligar com proventos.
                        $inserirProvento = $BD->prepare("INSERT INTO proventos VALUES (null,?,?,?)");
                        $inserirProvento->execute(array($proventos_do_mes,$descricao_proventos,$data_proventos));
                        $puxaProvento = $BD->prepare("SELECT * FROM proventos WHERE mes_ano=?");
                        $puxaProvento->execute(array($data_proventos));
                        $puxaProvento = $puxaProvento->fetchAll()[0];
                        $puxaProventoId = $puxaProvento['id'];
                        $inserirValorAcumulado = $BD->prepare("INSERT INTO `cumulativo_mes_anterior` VALUES (null,?,?)");
                        $inserirValorAcumulado->execute(array($valor_acumulado,$puxaProventoId));
                    }
                    echo '<h2 class="avisoSucesso">Proventos inseridos com sucesso!</h2>';

                }
                
            }
        }

        public function registrarDadosDeb($valor_debito,$descricao_debito,$opcao_debito,$data_debito){
            $pdo = new MySql;
            $BD = $pdo->conectar();

            $inserirDebitos = $BD->prepare("INSERT INTO debitos VALUES (null,?,?,?)");
            $inserirDebitos->execute(array($valor_debito,$opcao_debito,$data_debito));
            $puxaDebito = $BD->prepare("SELECT * FROM debitos WHERE mes_ano=?");
            $puxaDebito->execute(array($data_debito));
            $puxaDebito = $puxaDebito->fetchAll();
            $total = count($puxaDebito);
            $debitoId = $puxaDebito[$total-1]['id'];
            $inserirDescricaoDeb = $BD->prepare("INSERT INTO `descricao_debitos` VALUES (null,?,?)");
            $inserirDescricaoDeb->execute(array($descricao_debito,$debitoId));
            echo '<h2 class="avisoSucesso">Debito inserido com sucesso!</h2>';
        }

        public function registraDadosNoCredito($valor_debito,$descricao_debito,$data_debito){
            $pdo = new MySql;
            $BD = $pdo->conectar();
            
            $inserirValorCredito = $BD->prepare("INSERT INTO `debitos_no_credito` VALUES (null,?,?,?)");
            $inserirValorCredito->execute(array($valor_debito,$descricao_debito,$data_debito));
            echo '<h2 class="avisoSucesso">Debito no crédito inserido com sucesso!</h2>';
        }

        public function registraDataNoBanco($data){
            $pdo = new MySql;
            $BD = $pdo->conectar();

            $registraData = $BD->prepare("INSERT INTO `ultimo_registro` VALUES (null,?)");
            $registraData->execute(array($data));
        }
    }

?>
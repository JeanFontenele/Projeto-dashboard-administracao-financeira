<?php

    namespace Model;
    include('C:/xampp/htdocs/Dashboard_financeira/Model/MySql.php');

    class relatorioBD{
        public function dadosRelatorio($mes,$ano){
            $pdo = new MySql;
            $BD = $pdo->conectar();

            $mes_e_ano = $mes.' de '.$ano;
            $valoresArray = [];
            $verificacao = self::verificaBancoDeDados($BD,$mes_e_ano);

            if($verificacao){
                $puxaProventos = $BD->prepare("SELECT * FROM proventos WHERE mes_ano=?");
                $puxaProventos->execute(array($mes_e_ano));
                $arraySomaProventos = [];
                $arraySomaDebitos = [];
                if($puxaProventos->rowCount() >= 1){
                    $valorProventos = $puxaProventos->fetchAll();  
                    $proventosId = $valorProventos[0]['id'];
                    if($valorProventos[0]['proventos_do_mes_atual'] == null){
                        $arraySomaProventos = 0.00;
                    }else{
                        foreach ($valorProventos as $key => $value) {
                            array_push($arraySomaProventos,$valorProventos[$key]['proventos_do_mes_atual']);
                        }
                    }    
                    $puxaCumulativo = $BD->prepare("SELECT `valor_acumulado_mes_passado` FROM `cumulativo_mes_anterior` WHERE proventos_id = ?");
                    $puxaCumulativo->execute(array($proventosId));
                    if($puxaCumulativo->rowCount() >= 1){
                        $valorCumulativo = $puxaCumulativo->fetch()['valor_acumulado_mes_passado'];
                        if($valorCumulativo == null){
                            $valorCumulativo = 0.00;
                        }
                    }else{
                        $valorCumulativo = 0.00;
                    }

                    $soma = 0;
                    foreach ($arraySomaProventos as $key => $value) {
                        $soma += $value;
                    }
                    $arraySomaProventos = $soma;
                }else{
                    $arraySomaProventos = 0.00;
                    $valorCumulativo = 0.00;
                }

                $puxaDebitos = $BD->prepare("SELECT * FROM debitos WHERE mes_ano = ?");
                $puxaDebitos->execute(array($mes_e_ano));
                if($puxaDebitos->rowCount() >= 1){
                    $puxaDebitos = $puxaDebitos->fetchAll();
                    foreach ($puxaDebitos as $key => $value) {
                        array_push($arraySomaDebitos,$puxaDebitos[$key]['debito']);
                    }
                    $soma = 0;
                    foreach ($arraySomaDebitos as $key => $value) {
                        $soma += $value;
                    }
                    $arraySomaDebitos = $soma;
                }else{
                    $arraySomaDebitos = 0.00;
                }
                
                
                $valoresArray = [$valorCumulativo,$arraySomaProventos,$arraySomaDebitos];
                return $valoresArray;
            }else{
                return $valoresArray = '';
            }
        }

        public function detalhesFinanceiros($mes,$ano){
            $pdo = new MySql;
            $BD = $pdo->conectar();
            $mes_e_ano = $mes.' de '.$ano;
            $arrayDetalhesDebitos = [];
            $arrayDetalhesProventos = [];

            $detalhesProventos = $BD->prepare("SELECT `proventos_do_mes_atual`,`descricao_proventos` FROM proventos WHERE mes_ano=?");
            $detalhesProventos->execute(array($mes_e_ano));
            if($detalhesProventos->rowCount() >= 1){
                $arrayDetalhesProventos = $detalhesProventos->fetchAll();
                if($arrayDetalhesProventos[0]['proventos_do_mes_atual'] == null){
                    $arrayDetalhesProventos = 0.00;
                }else{
                    $arrayDetalhesProventos = self::validacaoArray($arrayDetalhesProventos);
                }
            }else{
                $arrayDetalhesProventos = 0.00;
            }

            $detalhesDebitos = $BD->prepare("SELECT id,debito,tipo FROM debitos WHERE mes_ano=?");
            $detalhesDebitos->execute(array($mes_e_ano));
            if($detalhesDebitos->rowCount() >= 1){
                $arrayDetalhesDebitos = $detalhesDebitos->fetchAll();
                $arrayDetalhesDebitos = self::validacaoArray($arrayDetalhesDebitos);

                foreach ($arrayDetalhesDebitos as $key => $value) {
                    $pegaDescricao = $BD->prepare("SELECT descricao FROM `descricao_debitos` WHERE debitos_id=?");
                    $pegaDescricao->execute(array($arrayDetalhesDebitos[$key][0]));
                    $pegaDescricao = $pegaDescricao->fetch()['descricao'];
                    $arrayDetalhesDebitos[$key][3] = $pegaDescricao;
                }
                $somaTipoDebitos = self::somaDosDebitos($arrayDetalhesDebitos);
            }else{
                $arrayDetalhesDebitos = 0.00;
                $somaTipoDebitos = 0.00;
            }
            $detalhesDebitosFinal = [];
         
            array_push($detalhesDebitosFinal,$arrayDetalhesDebitos);
            array_push($detalhesDebitosFinal,$somaTipoDebitos);

            $detalhesFinanceirosFinal = [];
            array_push($detalhesFinanceirosFinal,$arrayDetalhesProventos);
            array_push($detalhesFinanceirosFinal,$detalhesDebitosFinal);
            //print_r($detalhesFinanceirosFinal);
            
            return $detalhesFinanceirosFinal;
        }

        public static function validacaoArray($arr){
            //Essa função diminui as redundâncias do array que é formado dos dados puxados do banco de dados e o arruma.
            $s = 1;
            $montaArray = [];
            $organizaArray = [];
            foreach ($arr as $key => $value) {
                foreach ($value as $value) {
                    if($s == 1){
                        $montaArray[] = $value;     
                        $s++;
                    }else{
                        $s--;
                    }
                }
                array_push($organizaArray,$montaArray);
                unset($montaArray);
            }
            
            return $organizaArray;
        }

        public static function somaDosDebitos($arr){
            $somaFixa = 0;
            $somaPorFora = 0;
            $somaNecessario = 0;
            foreach ($arr as $key => $value) {
                if($arr[$key][2] == 'conta_fixa'){
                    $somaFixa += $arr[$key][1];
                }else if($arr[$key][2] == 'gasto_por_fora'){
                    $somaPorFora += $arr[$key][1];
                }else if($arr[$key][2] == 'gasto_necessario'){
                    $somaNecessario += $arr[$key][1];
                }
            }
            $somas = [];
            array_push($somas,$somaFixa);
            array_push($somas,$somaPorFora);
            array_push($somas,$somaNecessario);
            return $somas;
        }

        public static function somaDosCreditos($arr){
            $soma = 0;
            foreach ($arr as $key => $value) {
                $soma += $arr[$key][1];
            }
            return $soma;
        }

        public static function verificaBancoDeDados($bd,$mes_ano){
            $verificacaoProv = false;
            $verificacaoDeb = false;
            $verificacaoCum = false;
            $proventosId = '';
            
            $verificaBanco = $bd->prepare("SELECT * FROM proventos WHERE mes_ano=?");
            $verificaBanco->execute(array($mes_ano));
            if($verificaBanco->rowCount() >= 1){
                $proventosId = $verificaBanco->fetchAll()[0];
                $verificacaoProv = true;
            }
            $verificaBanco = $bd->prepare("SELECT * FROM debitos WHERE mes_ano = ?");
            $verificaBanco->execute(array($mes_ano));
            if($verificaBanco->rowCount() >= 1){
                $verificacaoDeb = true;
            }   
            if($proventosId != ''){
                $verificaBanco = $bd->prepare("SELECT * FROM `cumulativo_mes_anterior` WHERE proventos_id = ?");
                $verificaBanco->execute(array($proventosId['id']));
                if($verificaBanco->rowCount() >= 1){ 
                    $verificacaoCum = true;
                }
            }

            if($verificacaoProv == true || $verificacaoDeb == true || $verificacaoCum == true)
                return true;
            else
                return false;
        }

        public function verificaValoresNoCredito($mes,$ano){
            $pdo = new MySql;
            $BD = $pdo->conectar();
            $mes_e_ano = $mes.' de '.$ano;
            $arrayFinalCredito = [];

            $puxaValoresNoCredito = $BD->prepare("SELECT * FROM `debitos_no_credito` WHERE mes_ano=?");
            $puxaValoresNoCredito->execute(array($mes_e_ano));
            if($puxaValoresNoCredito->rowCount() >= 1){
                $valoresNoCredito = $puxaValoresNoCredito->fetchAll();
                $valoresNoCredito = self::validacaoArray($valoresNoCredito);
                $somaDosValores = self::somaDosCreditos($valoresNoCredito);
                array_push($arrayFinalCredito,$valoresNoCredito);
                array_push($arrayFinalCredito,$somaDosValores);
            }else{
                $valoresNoCredito = 0.00;
                $arrayFinalCredito = $valoresNoCredito;
            }

            return $arrayFinalCredito;
        }

        public function pegaDataRegistro(){
            $pdo = new MySql;
            $BD = $pdo->conectar();

            $puxaData = $BD->prepare("SELECT * FROM `ultimo_registro` ORDER BY `data_reg` DESC LIMIT 1");    
            $puxaData->execute();
            $puxaData = $puxaData->fetch()['data_reg'];

            self::excluiLinhasTabela($BD);

            return $puxaData;
        }

        public static function excluiLinhasTabela($bd){
            $puxaLinhas = $bd->prepare("SELECT * FROM `ultimo_registro` ORDER BY id ASC");    
            $puxaLinhas->execute();
            $puxaLinhas = $puxaLinhas->fetchAll();
            $total = count($puxaLinhas);
            if($total > 20){
                $excluiLinhas = $bd->prepare("DELETE FROM `ultimo_registro` ORDER BY id ASC LIMIT 10");    
                $excluiLinhas->execute();
            }
        }
    }

?>
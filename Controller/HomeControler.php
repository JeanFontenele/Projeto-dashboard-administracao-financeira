<?php

    namespace Controller;
    include('C:/xampp/htdocs/Dashboard_financeira/View/ViewRender.php');
    include('C:/xampp/htdocs/Dashboard_financeira/Model/ConexaoBD.php');

    class HomeControler
    {
        private $view;
        private $conectaBanco;

        public function __construct(){
            $this->view = new \View\ViewRender('homePainel');
        }

        public function executar(){
            $this->view->render(); 
            //echo "HomeControler rodando aqui";
        }

        public function validaMes_e_ano($data){
            $data = explode('-',$data);
            $mes = $data[1];
            $ano = $data[0];
            switch ($mes) {
                case '01':
                    $mes_final = 'Janeiro';
                    break;
                
                case '02':
                    $mes_final = 'Fevereiro';
                    break;
                
                case '03':
                    $mes_final = 'Março';
                    break;

                case '04':
                    $mes_final = 'Abril';
                    break;

                case '05':
                    $mes_final = 'Maio';
                    break;

                case '06':
                    $mes_final = 'Junho';
                    break;

                case '07':
                    $mes_final = 'Julho';
                    break;    

                case '08':
                    $mes_final = 'Agosto';
                    break;    

                case '09':
                    $mes_final = 'Setembro';
                    break;

                case '10':
                    $mes_final = 'Outubro';
                    break;

                case '11':
                    $mes_final = 'Novembro';
                    break;    

                case '12':
                    $mes_final = 'Dezembro';
                    break;
            }
            $data_final = $mes_final.' de '.$ano;

            return $data_final;
        }

        public function registraProventos($valor_acumulado,$proventos_do_mes,$descricao_proventos,$data_proventos){
            $this->conectaBanco = new \Model\ConexaoBD;

            if($valor_acumulado != '' && $proventos_do_mes != '' && $descricao_proventos != '' && $data_proventos != ''){
                $data_proventos = $this->validaMes_e_ano($data_proventos);
                $this->conectaBanco->RegistraDadosProv($valor_acumulado,$proventos_do_mes,$descricao_proventos,$data_proventos);            
            }else if($valor_acumulado == '' && $proventos_do_mes != '' && $descricao_proventos != '' && $data_proventos != ''){
                $data_proventos = $this->validaMes_e_ano($data_proventos);
                $this->conectaBanco->RegistraDadosProv($valor_acumulado,$proventos_do_mes,$descricao_proventos,$data_proventos);
            }else if($valor_acumulado != '' && $proventos_do_mes == '' && $descricao_proventos == '' && $data_proventos != ''){
                $data_proventos = $this->validaMes_e_ano($data_proventos);
                $this->conectaBanco->RegistraDadosProv($valor_acumulado,$proventos_do_mes,$descricao_proventos,$data_proventos);
            }else{
                echo '<h2>Esses campos não podem estar vazios!</h2>';
            } 
        }

        public function registraDebitos($valor_debito,$descricao_debito,$opcao_debito,$data_debito){
            $this->conectaBanco = new \Model\ConexaoBD;
            //Registrar dados no banco se todos os campos estiverem preenchidos.
            if($valor_debito == '' || $descricao_debito == '' || $opcao_debito == '' || $data_debito == ''){
                echo '<p style="font-size:28px;color:black;font-weight:bold;">Campos vazios não são permitidos!</p>';
            }else{
                $data_debito = $this->validaMes_e_ano($data_debito);
                $this->conectaBanco->registrarDadosDeb($valor_debito,$descricao_debito,$opcao_debito,$data_debito);
            }
        }

        public function registraDebNoCredito($valor_debito,$descricao_debito,$opcao_debito,$data_debito){
            $this->conectaBanco = new \Model\ConexaoBD;
            if($valor_debito == '' || $descricao_debito == '' || $opcao_debito == '' || $data_debito == ''){
                echo '<p style="font-size:28px;color:black;font-weight:bold;">Campos vazios não são permitidos!</p>';
            }else{
                $data_debito = $this->validaMes_e_ano($data_debito);
                $this->conectaBanco->registraDadosNoCredito($valor_debito,$descricao_debito,$data_debito);
            }
        }

        public function registraData($data){
            $this->conectaBanco = new \Model\ConexaoBD;
            $this->conectaBanco->registraDataNoBanco($data);
        }
    }

?>
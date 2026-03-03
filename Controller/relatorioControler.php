<?php

    namespace Controller;
    include('C:/xampp/htdocs/Dashboard_financeira/Model/relatorioBD.php');

    class relatorioControler
    {
        private $view;
        private $conectaBanco;

        public function __construct(){
            $this->view = new \View\ViewRender('relatorio');
        }

        public function executar(){
            $this->view->render(); 
        }

        public function pegaDadosRelatorio($mes,$ano){
            $this->conectaBanco = new \Model\relatorioBD;
            $valoresSomados = $this->conectaBanco->dadosRelatorio($mes,$ano);
            return ($valoresSomados != '') ? $valoresSomados : false;
        }

        public function pegaDetalhesFinanceiros($mes,$ano){
            $this->conectaBanco = new \Model\relatorioBD;
            $detalhesFinanceiros = $this->conectaBanco->detalhesFinanceiros($mes,$ano);
            $proventos = $detalhesFinanceiros[0];
            $debitos = $detalhesFinanceiros[1];
            $arrayValores = [];
            $arrayValores['proventos'] = $proventos;
            $arrayValores['debitos'] = $debitos;

            return $arrayValores;
        }

        public function pegaDadosNoCredito($mes,$ano){
            $this->conectaBanco = new \Model\relatorioBD;
            $dadosNoCredito = $this->conectaBanco->verificaValoresNoCredito($mes,$ano);
            return $dadosNoCredito;
        }

        public function puxaDataRegistro(){
            $this->conectaBanco = new \Model\relatorioBD;
            $pegaData = $this->conectaBanco->pegaDataRegistro();

            return $pegaData;
        }
    }

?>
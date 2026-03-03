<?php

    namespace Model;

    class MySql
    {
        private $pdo;
        
        public function conectar(){
            if($this->pdo == null){
                try {
					$this->pdo = new \PDO('mysql:host=localhost;dbname=dashboard_gestao_financeira','root','',array(\PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
					$this->pdo->setAttribute(\PDO::ATTR_ERRMODE,\PDO::ERRMODE_EXCEPTION);
				} catch (\Exception $e) {
					echo "<h2>Erro ao conectar<h2>";
					error_log($e->getMessage());
				}
            }

            return $this->pdo;
        }
    }

    /* VERSÃO HOSPEDAGEM
        $this->pdo = new \PDO('mysql:host=localhost;dbname=jean4698_dashboard_financeira','jean4698_admin','tatiejean#30',array(\PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    */

?>
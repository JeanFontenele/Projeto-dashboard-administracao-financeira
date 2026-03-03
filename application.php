<?php
    include('Controller/HomeControler.php');
    include('Controller/relatorioControler.php');

    class application
    {
        public function executar(){
            $url = isset($_GET['url']) ? explode('/',$_GET['url'])[0] : 'Home';
            $url = ucfirst($url);
            $url.='Controler';
            if(file_exists('Controller/'.$url.'.php')){
                $className = 'Controller\\'.$url;
                $className = new $className;
                $className->executar();
            }else{
                include('View/pages/erro404.php');
            }
            //echo "rodando aqui"; 
        }
    }

?>
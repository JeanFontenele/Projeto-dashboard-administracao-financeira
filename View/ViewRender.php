<?php

    namespace View;

    class ViewRender
    {
        private $fileName;

        public function __construct($fileName){
            $this->fileName = $fileName;
        }

        public function render(){
            include('pages/'.$this->fileName.'.php');
            //echo "ViewRender rodando aqui";
        }
    }

?>
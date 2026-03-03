<?php
	//TODO: Uma forma de melhorar a arquitetura do sistema sem ter código desnessário, como o cabeçalho html da home é colocando o html no index e no body colocar o código php que vai instanciar a classe aplication que depois instanciará o controlador especifico até renderizar a pagina na classe View. Assim poderá renderizar dentro do body do html no index.

	date_default_timezone_set('America/Sao_Paulo');
	include('application.php');

    /*$autoload = function($class){
		include($class.'.php');
	};
	spl_autoload_register($autoload);*/

	define('INCLUDE_PATH','http://localhost/Dashboard_financeira/View/pages/'); 
	define('INCLUDE_PATH_URL','http://localhost/Dashboard_financeira/');
	/*
	define('INCLUDE_PATH','https://jfcdeveloper.com/View/pages/'); 
	define('INCLUDE_PATH_URL','https://jfcdeveloper.com/'); 
	*/

	$app = new Application();
	$app->executar();
?>

<?php

//padrão quando usamos o usuario root - trabalhando localmente
$usuario ='root';

//configuração dada pelo xamp
$senha ='';

//base de dados que usei no workbench
$base_de_dados = 'techbox1';

//host é onde está hospedado a base de dados
$host='localhost';

// PDO = PHP Data Object
// $pdo - é a instancia da classe PDO

$pdo = new PDO("mysql:host=$host; dbname=$base_de_dados",$usuario,$senha);

?>
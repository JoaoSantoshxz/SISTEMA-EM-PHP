<?php
// /public/index.php

// Define a constante BASE_PATH para evitar problemas com caminhos relativos
define('BASE_PATH', dirname(__DIR__));

// Inclui os arquivos necessários
require_once BASE_PATH . '/config/database.php';

// Conexão com o banco de dados
$database = new Database();
$db = $database->getConnection();

// Lógica de roteamento simples
$uri = $_SERVER['REQUEST_URI'];
$uri = trim($uri, '/');
$parts = explode('/', $uri);

$controller_name = !empty($parts[0]) ? ucfirst($parts[0]) . 'Controller' : 'HomeController';
$method_name = !empty($parts[1]) ? $parts[1] : 'index';

// Caminho para o arquivo do controller
$controller_file = BASE_PATH . '/app/controllers/' . $controller_name . '.php';

if (file_exists($controller_file)) {
    require_once $controller_file;
    
    // Verifica se a classe e o método existem
    if (class_exists($controller_name) && method_exists($controller_name, $method_name)) {
        $controller = new $controller_name($db);
        $controller->$method_name();
    } else {
        echo "404 - Página não encontrada.";
    }
} else {
    echo "404 - Página não encontrada.";
}
?>
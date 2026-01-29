<?php
require_once(dirname(__FILE__, 2) . '/app/config/config.php'); // carrega todos arquivos da pasta config

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) //Esse código pega a URL atual, remove os parâmetros (?id=...) e transforma caracteres codificados (%20) em texto normal.
);

if($uri === '/' || $uri === '' || $uri === '/index.php'){ // se a url estiver vazia ou com index.php, ele redireciona para o controller da tela inicial
    $uri = '/menu.php';
}

require_once(CONTROLLER_PATH . "{$uri}"); //direciona para o menu do controller
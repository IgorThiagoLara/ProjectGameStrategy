<?php
//função vai verificar se o usuário está logado para entrar na página
function requireValidSession(){
    $user = $_SESSION['user'];
    if(!isset($user)){
        header('Location: login.php');
        exit;
    }
}
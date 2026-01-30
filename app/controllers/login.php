<?php
loadModel('Login');
if(!isset($exception)) {
    $exception = null;
}

if(count($_POST) > 0){
    $login = new Login();
    try{
        $user = $login->checkLogin($_POST['email'], $_POST['password']);
        $_SESSION['user'] = $user;
        header("Location: menu.php");
    } catch(AppException $e){
        $exception = $e;
    }
}

loadTemplateView('login', $_POST + ['exception' => $exception]);
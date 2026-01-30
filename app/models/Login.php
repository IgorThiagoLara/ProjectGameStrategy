<?php

class Login extends Model {
    public function validate(){
        $errors = [];

        if(!$this->password){
            $errors['password'] = "Senha obrigatória";
        }

        if(!$this->email){
            $errors['email'] = "Email obrigatório";
        }

        if(count($errors) > 0){ 
            throw new AppException("Dados inválidos");

        }
    }

    public function checkLogin($email, $password){
        $user = User::getOne(['email' => $email]);

        if(!$user){
            throw new AppException("Usuário não encontrado");
        }

        if(!password_verify($password, $user->password)){
            throw new AppException("Senha inválida");
        }

        return $user;
    }

}
<?php

class Database {

    // Cria e retorna uma conexão MySQL baseada no arquivo env.ini
    public static function getConnection(){
        $envPath = realpath(dirname(__FILE__) . '/../env.ini');
        $env = parse_ini_file($envPath);

        $conn = new mysqli(
            $env['host'], 
            $env['username'], 
            $env['password'], 
            $env['database']
        );

        // Falha crítica: sem conexão o sistema não funciona
        if($conn->connect_error){
            die("Erro: " . $conn->connect_error);
        }

        return $conn;
    }

    // Executa uma query de leitura (SELECT)
    public static function getResultFromQuery($sql){
        $conn = self::getConnection();
        $result = $conn->query($sql);
        $conn->close();
        return $result;
    }

    // Executa uma query de escrita (INSERT, UPDATE, DELETE)
    // Retorna o ID gerado (se houver)
    public static function executeSQL($sql){
        $conn = self::getConnection();

        if(!$conn->query($sql)){
            throw new Exception($conn->error);
        }

        $id = $conn->insert_id;
        $conn->close();
        return $id;
    }
}

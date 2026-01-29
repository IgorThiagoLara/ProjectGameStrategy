<?php

class Model {

    // Nome da tabela associada ao model (definido nas classes filhas)
    protected static $tableName = '';

    // Lista de colunas permitidas para atribuição (proteção contra dados inválidos)
    protected static $columns = [];

    // Armazena dinamicamente os atributos do model
    protected $values = [];

    // Hidrata o objeto a partir de um array (ex: resultado do banco)
    function __construct($arr = []){
        $this->loadFromArray($arr);
    }

    // Carrega apenas campos permitidos para dentro do model
    public function loadFromArray($arr){
        if($arr){
            foreach($arr as $key => $value){
                if(in_array($key, static::$columns)) {
                    $this->$key = $value;
                }   
            }
        }
    }   

    // Permite acessar atributos como propriedades ($user->name)
    public function __get($key){
        return $this->values[$key] ?? null;
    }

    // Intercepta atribuições dinâmicas ($user->name = 'Igor')
    public function __set($key, $value){
        $this->values[$key] = $value;
    }
}

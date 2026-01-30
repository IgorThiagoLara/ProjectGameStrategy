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

    public static function getOne($filters = [], $columns = '*'){
        $result = static::getResultSetFromSelect($filters, $columns);
        $class = get_called_class();
        
        return $result ? new $class($result->fetch_assoc()) : null;
    }

    public static function getResultSetFromSelect($filters = [], $columns = '*'){
        $sql = "SELECT {$columns} FROM "
        . static::$tableName
        . static::getFilters($filters);
        $result = Database::getResultFromQuery($sql);
        if($result->num_rows === 0){
            return null;
        } else {
            return $result;
        }
    }

    public function insert(){
        $sql = "INSERT INTO " . static::$tableName . " ("
        . implode(",", static::$columns) . ") VALUES (";
        foreach(static::$columns as $col){
            $sql .= static::getFormatedValue($this->$col) . ",";
        }
        $sql[strlen($sql) - 1] = ')';
        $id = Database::executeSQL($sql);
        $this->id = $id;
    }

    public function update(){
        $sql = "UPDATE " . static::$tableName . " SET ";
        foreach(static::$columns as $col){
            $sql .= "{$col} = " . static::getFormatedValue($this->$col) . ',';
        }
        $sql[strlen($sql) -1] = ' ';
        $sql .= "WHERE id = {$this->id}";
        Database::executeSQL($sql);
    }

    private static function getFilters($filters){
        $sql = '';
        if(count($filters) > 0){
            $sql .= " WHERE 1 = 1";
            foreach($filters as $column => $value){
                $sql .= " AND {$column} = " . static::getFormatedValue($value);
            }
        }

        return $sql;
    }

    private static function getFormatedValue($value){
        if(is_null($value)){
            return "null";
        } elseif(gettype($value) === 'string'){
            return "'{$value}'";
        } else {
            return $value;
        }
    }

}

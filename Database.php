<?php

class Database 
{
    public $connection;

 
    public function __construct()
    {
        $configs = require 'config.php';
        
        $host = $configs['host'];
        $port = $configs['port'];
        $dbname = $configs['dbname'];
        $charset = $configs['charset'];
        $username =$configs['username'];
        $password = $configs['password'];

        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";
        
        $this->connection = new PDO($dsn, $username, $password);
    }

    public function query($query, $params = [])
    {
        $statement = $this->connection->prepare($query);
        $statement->exec($params);
        
        return $statement;
    }

}





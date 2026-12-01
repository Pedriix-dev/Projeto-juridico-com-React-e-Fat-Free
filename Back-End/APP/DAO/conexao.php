<?php

namespace APP\DAO;

use PDO;

abstract class conexao{

    protected $pdo;

    public function __construct(){
        $host = getenv("HOST");
        $dbname = getenv("DBNAME");
        $user = getenv("USER");
        $pass = getenv("PASSWORD");
        $port = getenv("PORT");

        $con = "mysql:host={$host};dbname={$dbname};port={$port};charset=utf8mb4";
        $this->pdo = new PDO($con, $user, $pass);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

}

?>

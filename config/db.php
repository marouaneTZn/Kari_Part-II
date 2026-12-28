<?php 


function db(){
    static $pdo = null;
    

    if($pdo === null){
        $host = "localhost";
        $dbname = "kraya";
        $user = "root";
        $pass = "123yyYY@@";

        $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

        try{
            $pdo = new PDO($dsn, $user, $pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        catch(PDOException $e){
            error_log($e->getMessage());
            die("Database connection failed. Please try again later.");
        }

        }
        return $pdo;
}

function redirect($url){
    header("Location: $url");
    exit;
}

function e($value){
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>


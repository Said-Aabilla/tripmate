<?php


function getDbConnection(){
    
    $host = getenv('DB_HOST')  ;
    $dbname = getenv('DB_NAME')  ;
    $dbport = getenv('DB_PORT')  ;
    $user = getenv('DB_USER') ;
    $password = getenv('DB_PASS') ;

    try {

        $pdo = new PDO(
            "pgsql:host=$host;port=$dbport;dbname=$dbname",
            $user,
            $password
        );

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        return $pdo;

    } catch (PDOException $e) {

        die("Erreur de connexion à la base de données : " . $e->getMessage());

    }
}
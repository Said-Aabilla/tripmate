<?php

require __DIR__ . '/connection.php';



function registerUser($data = [])
{
    $pdo = getDbConnection();

    if (empty($data)) {
        return false;
    }

    try {
        $sql = 'INSERT INTO users (display_name, email, password_hash) 
            VALUES (:display_name, :email, :password_hash);';


        $stmt = $pdo->prepare($sql);

        $isInserted = $stmt->execute([
            'display_name' => $data['display_name'],
            'email' => $data['email'],
            'password_hash' => $data['password_hash'],
        ]);

        return $isInserted;
    } catch (PDOException $th) {
        die($th->getMessage());
    }
}


function getUserByEmail($email = "") {
    
   try {
        $pdo = getDbConnection();

        if (empty($email)) {
            return null;
        }

        $sql = 'SELECT * FROM users WHERE email = :email;';

        $stmt = $pdo->prepare($sql);

        $stmt->execute(["email" => $email]);

        if($stmt->rowCount()>0){
            return $stmt->fetch();
        }

        return null; 
   } catch (PDOException $th) {
        die($th->getMessage());
   }

}

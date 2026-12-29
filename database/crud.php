<?php

require __DIR__ . '/connection.php';

function select($table, $columns)
{

    // [  'price' ,  'location',  'description']

    try {
        $pdo = getDbConnection();

        $columns = implode(',', $columns);

        $sql = "SELECT $columns FROM $table;";

        $stmt = $pdo->query($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    } catch (PDOException $th) {
        die($th->getMessage());
    }
}

function create($table, $data)
{

    try {
        $pdo = getDbConnection();

        $keys = implode(',', array_keys($data));
        $values =  implode(',', array_values($data));

        $sql = "INSERT INTO $table ($keys) VALUES ($values);";

        $stmt = $pdo->query($sql);
        $stmt->execute();

        return $pdo->lastInsertId();
    } catch (PDOException $th) {
        die($th->getMessage());
    }
}

function update($table, $data, $id)
{
    try {
        $pdo = getDbConnection();

        $update_columns = "";

        foreach ($data as $key => $value) {
            $update_columns .= " " . $key . "= :$key ,";
        }

        $update_columns = rtrim($update_columns, ",");

        $sql = "UPDATE  $table SET $update_columns WHERE id = :id ;";

        $stmt = $pdo->prepare($sql);

        $data['id'] = $id;
        $isUpdated = $stmt->execute($data);

        return $isUpdated;
    } catch (PDOException $th) {
        die($th->getMessage());
    }
}

function delete($table, $id)
{

    try {
        $pdo = getDbConnection();

        $sql = "DELETE FROM $table WHERE id = :id;";

        $stmt = $pdo->prepare($sql);

        $isDeleted = $stmt->execute(['id' => $id]);

        return $isDeleted;
    } catch (PDOException $th) {
        die($th->getMessage());
    }
}

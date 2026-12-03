<?php
/*
FitStyle
*/
    $dsn = 'mysql:host=localhost; dbname=FitStyle';
    $dbuser = 'FitStyle';
    $dbpassword = '123456';
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ];
            $database = null;
        try {
            $database = new PDO($dsn, $dbuser, $dbpassword, $options);
            $database->exec("SET CHARACTER SET utf8");
        } catch (PDOException $e) {
            die('Database connection failed: ' . $e->getMessage());
            }
//
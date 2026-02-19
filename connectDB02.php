<?php 
// MySQL PDO
     $host = "localhost";
    $username = "root";
    $password = "";
    $dbname = "test_dti_db";

    //  กำหนดฐานข้อมูลที่เราจะเชื่อมต่อ เช่น mysql, PostgreSQL, SQLite, SQL Server
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

    try {
        $con = new PDO($dsn, $username, $password);
        $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        echo "Connected successfully";

    }catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }


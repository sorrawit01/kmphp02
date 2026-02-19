<?php 
// MySQL PDO (กรณี web sever ./DB server อยู่ละเครื่อง)
    $host = "82.25.121.181";
    $username = "u231198616_dti268";
    $password = "Dti028074500";
    $dbname = "u231198616_dti268_db";

    // กำหนดฐานข้อมูลที่เราจะเชื่อมต่อ เช่น mysql, PostgreSQL, SQLite, SQL Server
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

     try {
        $con = new PDO($dsn, $username, $password);
        $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        echo "Connected successfully";

    }catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
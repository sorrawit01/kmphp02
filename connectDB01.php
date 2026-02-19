<?php 
// MySQLi (กรณี web sever ./DB server อยู่เครื่องเดียวกัน)
    $host = "localhost";
    $username = "root";
    $password = "";
    $dbname = "test_dti_db";

    // สร้างการเชื่อมต่อ
    $con = new mysqli($host, $username, $password, $dbname);

    // ตรวจสอบการเชื่อมต่อ
    if ($con->connect_error) {
        die("Connection failed: " . $con->connect_error);
    }

    echo "Connected successfully";
?>
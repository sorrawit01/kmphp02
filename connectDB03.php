<?php 
// MySQLi (กรณี web sever ./DB server อยู่ละเครื่อง)
    $host = "82.25.121.181";
    $username = "u231198616_dti268";
    $password = "Dti028074500";
    $dbname = "u231198616_dti268_db";

    // สร้างการเชื่อมต่อ
    $con = new mysqli($host, $username, $password, $dbname);

    // ตรวจสอบการเชื่อมต่อ
    if ($con->connect_error) {
        die("Connection failed: " . $con->connect_error);
    }

    echo "Connected successfully";
?>
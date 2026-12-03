<?php
$host = "localhost";
$dbname = "car_wash_db";
$username = "root";
$password = "BtnChkPass";


try {

     $pdo = new PDO(
        "mysql:host=$host;port=3307;dbname=$dbname;
        charset=utf8mb4",
              $username,
              $password,
     );

   $pdo->
   setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
   
   echo "Cash Wash Systems is connected to MySQL!";

}catch(PDOException $error){
    echo "Database connection failed"  . $error->getMessage();
}

?>
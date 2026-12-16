<?php
//Database connection details
$servername = "localhost";
$username = "root";
$password = "BtnChkPass";
$dbname = "car_wash_db";
$port =  3307;



//Create database connection 

$conn = mysqli_connect(
        $servername,
        $username,
        $password,
        $dbname,
        $port
        );


//Check database connection
if(!$conn){
    die("Database connection failed: " . mysqli_connect_error());
}

//Set character endcoding 
mysqli_set_charset($conn, "utf8mb4");


?>
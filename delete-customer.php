<?php

require_once "db.php";



$id = filter_input(INPUT_POST, "customer_id",FILTER_VALIDATE_INT);

if(!$id || $id < 1){
       
       exit("Invalid customer ID.");

}

$sql = "DELETE FROM customers WHERE customer_id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
      "id" => $id
]);

header("Location: customers.php");
exit;

?>
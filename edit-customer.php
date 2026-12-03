<?php
require_once "db.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if(!$id || $id < 1){
  
   exit("Invallid customer ID.");

}

$sql = "SELECT customer_id, full_name, phone, email
            FROM customers
            WHERE customer_id = :id";

 $stmt = $pdo->prepare($sql);
 $stmt->execute(["id"=>$id]);
 
 
 $customer = $stmt->fetch(PDO::FETCH_ASSOC);

 if(!$customer){
 
    exit("Customer not found.");

 }

 $message = "";

 if($_SERVER["REQUEST_METHOD"] === "POST"){

      $fullName = trim($_POST["full_name"] ?? "");
      $phone = trim($_POST["phone"] ?? "");
      $email = trim($_POST["email"] ?? "");


      if($fullName === "" || $phone === ""){

        $message = "Name and phone are required.";

      }else{
          
      $sql = "UPDATE customers
              SET  full_name = :full_name,
                    phone = :phone,
                    email = :email
             WHERE customer_id = :id";

          $stmt = $pdo->prepare($sql);   

          $stmt->execute([
                 "full_name" => $fullName,
                 "phone" => $phone,
                 "email" => $email  === "" ? null : $email,
                 "id" => $id

          ]);

             header("Location: customers.php");
             exit;
      }
 }

?>
<!DOCTYPE html>
<html lang="en">

<head>

   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Edit Customer | Cash Wash Systems</title>

   <link rel="stylesheet" href="CSS/style.css">

</head>

<body>
   
<h1>Edit Customer</h1>

<p><?= htmlspecialchars($message) ?></p>

<form method="POST" action="">
 
<label for="full_name">Full Name</label>

<input type="text"
      id="full_name"
      name="full_name"
      value="<?= htmlspecialchars($customer["full_name"]) ?>"
      reqired>


<label for="phone">Phone Number</label>

<input type="tel"
      id="phone"
      name="phone"
      value="<?= htmlspecialchars($customer["phone"]) ?>"
      reqired>  
      
<label for="email">Email Address</label>

<input type="email"
      id="email"
      name="email"
      value="<?= htmlspecialchars($customer["email"]) ?>"
      reqired>     
      
      <button type="submit">Save Changes</button>

</form>

<p><a href="customers.php">Back to Customer</a></p>

</body>
</html>
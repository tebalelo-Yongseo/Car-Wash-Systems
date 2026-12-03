<?php
require_once "db.php";


$message = " ";

if ($_SERVER["REQUEST_METHOD"]  === "POST"){

    $fullName = trim($_POST["full_name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $email =  trim($_POST["email"] ?? ""); 
    
    
    if ($fullName === ""  || $phone === ""){

     $message = "Name and phone number are required.";

    }

    elseif (!preg_match("/^[\p{L}\s'-]+$/u",$fullName)){
       
    $message = "Please enter a valid customer name.";

    }

    elseif (!preg_match('/^0[0-9]{9}$/', $phone)){

       $message = "Plaese enter a valid 10-digit phone number.";

    }
    
    elseif ($email !== "" && filter_var($email, FILTER_VALIDATE_EMAIL) === false){
          
    $message = "Please enter a vaild  email address.";

    }
    
    else {
        $sql = "INSERT INTO customers (full_name, phone, email)
                VALUES  (:full_name, :phone, :email)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            "full_name" => $fullName,
            "phone" => $phone,
            "email" => $email === "" ? null :$email
        ]);

        //$message = "Customer registered successful";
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
    <title>Register Customer | Cash Wash Systems</title>
</head>
<body>
     
    <h1>Register a Customer</h1>

    <nav class="customer-navigation">

       <a href="customers.php">View Customers</a>
       <a href="add-customer.php">Register New Customer</a>

    </nav>

    <p><?=  htmlspecialchars($message) ?></p>


    <?php if(!empty($message)): ?>

    <?php endif; ?>    
    

    <form method="POST" action="">
     
    <label for="full_name">Full Name</label>
    <input type="text" id="full_name" name="full_name" required>

    <label for="phone">Phone</label>
    <input type="tel" id="phone" name="phone" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email">

    <button type="submit">Register Customer</button>

    <p>
        <a href="customers.php">View Customer</a>
    </p>




    </form>


</body>
</html>
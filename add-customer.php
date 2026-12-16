<?php

require_once "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fullName = trim($_POST["full_name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $email = trim($_POST["email"] ?? "");


    // REQUIRED FIELD VALIDATION
    if ($fullName === "" || $phone === "") {

        $message = "Name and phone number are required.";

    }

    // NAME VALIDATION
    elseif (!preg_match("/^[\p{L}\s'-]+$/u", $fullName)) {

        $message = "Please enter a valid customer name.";

    }

    // PHONE VALIDATION
    elseif (!preg_match('/^0[0-9]{9}$/', $phone)) {

        $message = "Please enter a valid 10-digit phone number.";

    }

    // EMAIL VALIDATION
    elseif ($email !== "" && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {

        $message = "Please enter a valid email address.";

    }

    else {

        // CUSTOMER REGISTRATION
        $sql = "INSERT INTO customers (full_name, phone, email)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        $emailValue = $email === "" ? null : $email;

        mysqli_stmt_bind_param(
            $stmt,
            "sss",
            $fullName,
            $phone,
            $emailValue
        );

        if (mysqli_stmt_execute($stmt)) {

            mysqli_stmt_close($stmt);

            header("Location: customers.php");
            exit;

        } else {

            $message = "Customer registration failed: " . mysqli_stmt_error($stmt);

            mysqli_stmt_close($stmt);

        }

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


    <p><?= htmlspecialchars($message) ?></p>


    <form method="POST" action="">

        <label for="full_name">Full Name</label>

        <input type="text" id="full_name" name="full_name" required>


        <label for="phone">Phone</label>

        <input type="tel" id="phone" name="phone" required>


        <label for="email">Email</label>

        <input type="email" id="email" name="email">


        <button type="submit">Register Customer</button>


        <p>
            <a href="customers.php">View Customers</a>
        </p>

    </form>

</body>

</html>
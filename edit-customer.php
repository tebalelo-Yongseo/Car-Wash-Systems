<?php

require_once "db.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {

    exit("Invalid customer ID.");

}


// RETRIEVE CUSTOMER DETAILS

$sql = "SELECT customer_id, full_name, phone, email
        FROM customers
        WHERE customer_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$customer = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);


if (!$customer) {

    exit("Customer not found.");

}


$message = "";


// UPDATE CUSTOMER DETAILS

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fullName = trim($_POST["full_name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $email = trim($_POST["email"] ?? "");


    if ($fullName === "" || $phone === "") {

        $message = "Name and phone are required.";

    } else {

        $sql = "UPDATE customers
                SET full_name = ?,
                    phone = ?,
                    email = ?
                WHERE customer_id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        $emailValue = $email === "" ? null : $email;

        mysqli_stmt_bind_param(
            $stmt,
            "sssi",
            $fullName,
            $phone,
            $emailValue,
            $id
        );


        if (mysqli_stmt_execute($stmt)) {

            mysqli_stmt_close($stmt);

            header("Location: customers.php");
            exit;

        } else {

            $message = "Customer update failed: " . mysqli_stmt_error($stmt);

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

    <title>Edit Customer | Cash Wash Systems</title>

    <link rel="stylesheet" href="CSS/style.css">

</head>

<body>

    <h1>Edit Customer</h1>

    <p><?= htmlspecialchars($message) ?></p>


    <form method="POST" action="">

        <label for="full_name">Full Name</label>

        <input
            type="text"
            id="full_name"
            name="full_name"
            value="<?= htmlspecialchars($customer["full_name"]) ?>"
            required
        >


        <label for="phone">Phone Number</label>

        <input
            type="tel"
            id="phone"
            name="phone"
            value="<?= htmlspecialchars($customer["phone"]) ?>"
            required
        >


        <label for="email">Email Address</label>

        <input
            type="email"
            id="email"
            name="email"
            value="<?= htmlspecialchars($customer["email"] ?? "") ?>"
        >


        <button type="submit">Save Changes</button>

    </form>


    <p>
        <a href="customers.php">Back to Customers</a>
    </p>

</body>

</html>
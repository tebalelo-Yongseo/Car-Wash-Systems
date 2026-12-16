<?php

require_once "db.php";

$id = filter_input(INPUT_POST, "customer_id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit("Invalid customer ID.");
}

$sql = "DELETE FROM customers WHERE customer_id = ?";
`
$stmt = mysqli_prepare($conn, $sql);`

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {

    mysqli_stmt_close($stmt);

    header("Location: customers.php");
    exit;

} else {

    $error = mysqli_stmt_error($stmt);

    mysqli_stmt_close($stmt);

    exit("Customer deletion failed: " . $error);
}

?>
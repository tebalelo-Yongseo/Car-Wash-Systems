<?php

require_once "db.php";

// CUSTOMER SEARCH
$search = trim($_GET["search"] ?? "");

if ($search !== "") {

    $sql = "SELECT * FROM customers
            WHERE full_name LIKE ?
            OR phone LIKE ?
            OR email LIKE ?
            ORDER BY customer_id DESC";

    $stmt = mysqli_prepare($conn, $sql);

    $searchPattern = "%$search%";

    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $searchPattern,
        $searchPattern,
        $searchPattern
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

} else {

    $sql = "SELECT * FROM customers
            ORDER BY customer_id DESC";

    $result = mysqli_query($conn, $sql);

}

$customers = mysqli_fetch_all($result, MYSQLI_ASSOC);


// TOTAL CUSTOMERS
$countSql = "SELECT COUNT(*) AS total FROM customers";

$countResult = mysqli_query($conn, $countSql);

$countRow = mysqli_fetch_assoc($countResult);

$totalCustomers = $countRow["total"];


// CUSTOMERS WITH EMAIL
$emailSql = "SELECT COUNT(*) AS total
             FROM customers
             WHERE email IS NOT NULL AND email != ''";

$emailResult = mysqli_query($conn, $emailSql);

$emailRow = mysqli_fetch_assoc($emailResult);

$customersWithEmail = $emailRow["total"];


// CUSTOMERS WITHOUT EMAIL
$noEmailSql = "SELECT COUNT(*) AS total
               FROM customers
               WHERE email IS NULL OR email = ''";

$noEmailResult = mysqli_query($conn, $noEmailSql);

$noEmailRow = mysqli_fetch_assoc($noEmailResult);

$customersWithoutEmail = $noEmailRow["total"];


// EMAIL COVERAGE
$emailPercentage = 0;

if ($totalCustomers > 0) {

    $emailPercentage = ($customersWithEmail / $totalCustomers) * 100;

}


// DATA QUALITY STATUS
if ($emailPercentage == 100) {

    $emailStatus = "Complete";

} elseif ($emailPercentage >= 50) {

    $emailStatus = "Needs Improvement";

} else {

    $emailStatus = "Incomplete";

}


// CUSTOMERS REGISTERED TODAY
$todaySql = "SELECT COUNT(*) AS total
             FROM customers
             WHERE DATE(created_at) = CURDATE()";

$todayResult = mysqli_query($conn, $todaySql);

$todayRow = mysqli_fetch_assoc($todayResult);

$todayCustomers = $todayRow["total"];


// CUSTOMERS REGISTERED THIS MONTH
$monthSql = "SELECT COUNT(*) AS total
             FROM customers
             WHERE MONTH(created_at) = MONTH(CURDATE())
             AND YEAR(created_at) = YEAR(CURDATE())";

$monthResult = mysqli_query($conn, $monthSql);

$monthRow = mysqli_fetch_assoc($monthResult);

$monthCustomers = $monthRow["total"];


// MONTHLY REGISTRATION TRENDS
$trendSql = "SELECT
             DATE_FORMAT(created_at, '%Y-%m') AS registration_month,
             COUNT(*) AS total_registered
             FROM customers
             GROUP BY DATE_FORMAT(created_at, '%Y-%m')
             ORDER BY registration_month DESC
             LIMIT 6";

$trendResult = mysqli_query($conn, $trendSql);

$monthlyTrends = mysqli_fetch_all($trendResult, MYSQLI_ASSOC);


// CLOSE SEARCH STATEMENT IF IT WAS USED
if ($search !== "") {

    mysqli_stmt_close($stmt);

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cash Wash Customers</title>

    <link rel="stylesheet" href="CSS/style.css">

</head>

<body>

<h1>Cash Wash Systems</h1>

<h2>Customer List</h2>


<!-- CUSTOMER SUMMARY -->

<div class="customer-summary">

<div class="summary-card">

  <h3>Total Customers</h3>

  <p><?= $totalCustomers ?></p>

</div>


<div class="summary-card">

 <h3>With Email</h3>

 <p><?= $customersWithEmail ?></p>

</div>


<div class="summary-card">

  <h3>Without Email</h3>

  <p><?= $customersWithoutEmail ?></p>

</div>


<div class="summary-card">

 <h3>Email Coverage</h3>

  <p><?= number_format($emailPercentage) ?></p>

</div>


<div class="summary-card">

 <h3>Data Quality Status</h3>

 <p><?= htmlspecialchars($emailStatus) ?></p>

</div>


<div class="summary-card">

  <h3>Registered Today</h3>

  <p><?= $todayCustomers ?></p>

</div>


<div class="summary-card">

  <h3>Registered This Month</h3>

  <p><?= $monthCustomers ?></p>

  </div>

</div>


<!-- MONTHLY REGISTRATION REPORT -->

<h2>Monthly Customer Registration Report</h2>

<table class="customer-table">

  <thead>

  <tr>

    <th>Registration Month</th>

    <th>Total Customers</th>

    <th>Percentage</th>

    <th>Visual</th>

  </tr>

  </thead>

  <tbody>

  <?php foreach ($monthlyTrends as $trend): ?>

  <tr>

    <td>
     <?= htmlspecialchars($trend["registration_month"]) ?>
    </td>

    <td>
     <?= htmlspecialchars((string) $trend["total_registered"]) ?>
    </td>

    <td>
      <?= $totalCustomers > 0
      ? number_format(($trend["total_registered"] / $totalCustomers) * 100, 1) . "%"
        : "0%" ?>
    </td>

    <td>

   <progress
      value="<?= (int) $trend["total_registered"] ?>"
      max="<?= max((int) $totalCustomers, 1) ?>">
    </progress>

    </td>

 </tr>

<?php endforeach; ?>


<?php if (empty($monthlyTrends)): ?>

<tr>

 <td colspan="4">
  No registration data available.
 </td>

</tr>

<?php endif; ?>

</tbody>

</table>


<!-- NAVIGATION -->

<nav class="customer-navigation">

  <a href="add-customer.php">Register New Customer</a>

  <a href="customers.php">View Customers</a>

</nav>


<!-- CUSTOMER SEARCH -->

<form action="" method="GET">

<input
type="text"
name="search"
placeholder="Search by name, phone, or email"
value="<?= htmlspecialchars($search) ?>"
>

<button type="submit">Search</button>

<a href="customers.php">Clear Search</a>

</form>


<!-- CUSTOMER TABLE -->

<?php if ($customers): ?>

<table class="customer-table">

<thead>

  <tr>

    <th>ID</th>

    <th>FULL_Name</th>

    <th>Phone</th>

    <th>Email</th>

    <th>Actions</th>

    </tr>

  </thead>

<tbody>

<?php foreach ($customers as $customer): ?>

<tr>

  <td>
   <?= htmlspecialchars((string) $customer["customer_id"]) ?>
  </td>

  <td>
    <?= htmlspecialchars($customer["full_name"]) ?>
  </td>

  <td>
    <?= htmlspecialchars($customer["phone"]) ?>
  </td>

  <td>
    <?= htmlspecialchars($customer["email"] ?? "") ?>
  </td>

  <td>

<!-- EDIT BUTTON -->

<a href="edit-customer.php?id=<?= urlencode((string) $customer["customer_id"]) ?>">
 Edit
</a>


<!-- DELETE FORM -->

<form
action="delete-customer.php"
method="POST"
onsubmit="return confirm('Are you sure you want to delete this customer?');"
>

<input
type="hidden"
name="customer_id"
value="<?= htmlspecialchars((string) $customer["customer_id"]) ?>"
>

<button type="submit">Delete</button>

</form>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

<?php else: ?>

<p>No customers found in the database.</p>

<?php endif; ?>


</body>

</html>
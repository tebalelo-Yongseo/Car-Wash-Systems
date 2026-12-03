<?php
    require_once "db.php";


    $search = trim($_GET["search"]?? "");

    if($search !== ""){

    $sql = "SELECT * FROM customers
            WHERE full_name LIKE :name
            OR  phone LIKE :phone       
            OR email LIKE :email
            ORDER BY customer_id DESC";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        "name" => "%$search%",
        "phone" => "%$search%",
        "email" => "%$search%",
    ]);

    }else{
      
     $sql = "SELECT * FROM Customers ORDER BY customer_id DESC";

     $stmt = $pdo->query($sql);

    }
    
    $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);


    $countSql = "SELECT COUNT(*) FROM customers";

    $countStmt = $pdo->query($countSql);

    $totalCustomers = $countStmt->fetchColumn();


    $emailSql = "SELECT  COUNT(*) FROM customers WHERE email IS NOT NULL AND email != ''";
    
    $emailStmt = $pdo->query($emailSql);

    $customersWithEmail = $emailStmt->fetchColumn();

    $noEmailSql = "SELECT COUNT(*) FROM customers WHERE email IS NULL OR email = ''";

    $noEmailStmt = $pdo->query($noEmailSql);

    $customersWithoutEmail = $noEmailStmt->fetchColumn();

    $emailPercentage = 0;

    if ($totalCustomers > 0){
                 
        $emailPercentage = ($customersWithEmail / $totalCustomers) * 100;
    }

    if($emailPercentage == 100){

        $emailStatus = "Complete";

    } elseif ($emailPercentage >= 50){

        $emailStatus = "Needs Improvement";

    }else{
      
       $emailStatus = "Incomplete";

    }


    $todaySql = "SELECT COUNT(*) FROM customers
                 WHERE DATE(created_at) = CURDATE()";

    $todayStmt = $pdo->query($todaySql);

    $todayCustomers = $todayStmt->fetchColumn();   
    
    
    $monthSql = "SELECT COUNT(*) FROM customers
                   WHERE MONTH(created_at) = MONTH(CURDATE())
                   AND YEAR(created_at) = YEAR(CURDATE())";

    $monthStmt = $pdo->query($monthSql);   
    
    $monthCustomers = $monthStmt->fetchColumn();


    $trendSql = "SELECT 
                 DATE_FORMAT(created_at, '%Y-%m') AS registration_month,
                 COUNT(*) AS total_registered
                 FROM customers
                 GROUP BY DATE_FORMAT(created_at, '%Y-%m')
                 ORDER BY registration_month DESC
                 LIMIT 6";

    $trendStmt = $pdo->query($trendSql);

    $monthlyTrends = $trendStmt->fetchALL(PDO::FETCH_ASSOC);


    //echo "<pre>";
    //print_r($customers);
    //echo "</pre>";

?>

<!DOCTYPE html>
git <html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cash Wash Customers</title>
     
    <link rel="stylesheet" href="CSS/style.css">

</head>
<body>
    
      <h1>Cash Wash Systems</h1>

      <h2>Customer List</h2>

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

    <h2>Monthly Customer Registration Report</h2>

    <table class="customer-table">

      <thead>

        <tr>

          <th>Regisytration Month</th>

          <th>Total Customers</th>
          
          <th>Percentage</th>

        </tr>

      </thead>

        <tbody>

        <?php foreach ($monthlyTrends as $trend): ?>

          <tr>

            <td>
              <?= htmlspecialchars($trend['registration_month']) ?>
            </td>

            <td>
              <?= htmlspecialchars((String) $trend['total_registered'])?>
            </td>

            <td>
              <?= $totalCustomers > 0
                  ? number_format(($trend['total_registered']/ $totalCustomers) * 100, 1) . '%'
                  : '0%'?>
            </td>

          </tr>
          
          <?php endforeach; ?>

          <?php if (empty($monthlyTrends)): ?>

            <tr>

              <td colspan="3">
                    No registration data available.
              </td>

            </tr>

          <?php endif; ?>  


    </tbody>

    </table>


      <nav class="customer-navigation">
           
           <a href="add-customer.php">Register New Customer</a>
           <a href="customers.php">View Customers</a>

      </nav>


    <?php

      if($customers):

    ?>


   <form action="" method="GET">
     
   <input
      type="text"
       name="search"
       placeholder="Search by name, phone, or email"
       value="<?= htmlspecialchars($search) ?>"
   >
   
   <button type="">Search</button>

   <a href="customers.php">Clear Search</a>

   </form>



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
                   
                <td><?= htmlspecialchars((string)$customer["customer_id"]) ?></td>
                <td><?= htmlspecialchars($customer["full_name"]) ?></td>
                <td><?= htmlspecialchars($customer["phone"]) ?></td>
                <td><?= htmlspecialchars($customer["email"]) ?></td>
                <td>

            <!--Edit Button-->
                    <a
                     href="edit-customer.php?id=<?= urlencode((string) $customer['customer_id']) ?>">
                        Edit
                    </a>

                    <!--Delete Form-->

                    <form action="delete-customer.php" method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this customer?');">

                      <input type="hidden" name="customer_id"
                              value="<?= htmlspecialchars((string)$customer["customer_id"]) ?>">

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
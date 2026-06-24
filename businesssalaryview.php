<?php
require "userconfig.php";

$business_id = $_SESSION['id']; 
$sql = "SELECT s.id, s.month, s.salary_amount, s.payment_status, b.name as business_name 
        FROM salary_tb s 
        JOIN business_tb b ON s.business_id = b.id 
        WHERE s.business_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $business_id);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Business Salary Details</title>
    <link crossorigin="anonymous" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
     <style>
    body {
      background-color: #e6e6fa;
    }

    .navbar {
      background-color: #ffffff;
    }

    .navbar-brand {
      font-size: 1.5rem;
      color: #4a90e2;
    }

    .footer {
      margin: 0%;
      position: fixed;
      bottom: 0;
      width: 100%;
      background-color: #ffffff;
      display: flex;
      justify-content: space-around;
      padding: 10px 0;
      box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.1);
    }

    .footer a {
      color: #4a90e2;
      text-decoration: none;
      text-align: center;
    }

    .footer a i {
      display: block;
      font-size: 1.5rem;
    }

    .footer a span {
      font-size: 0.75rem;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-light">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">
        <img alt="Logo" class="d-inline-block align-text-top" height="30" src="images/logo.png" width="30" />
        Metro Mechanics
      </a>
    </div>
  </nav>

<div class="container">
    <h2 class="my-4">Salary Details</h2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Month</th>
                <th>Salary Amount</th>
                <th>Payment Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['business_name']; ?></td>
                <td><?php echo $row['month']; ?></td>
                <td><?php echo $row['salary_amount']; ?></td>
                <td><?php echo $row['payment_status']; ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<div class="footer">
    <a href="business_home.php">
      <i class="fas fa-home">
      </i>
      <span>
        Home
      </span>
    </a>
    <a href="signin.php">
      <i class="fas fa-power-off">
      </i>
      <span>
        Logout
      </span>
    </a>
  </div>
</body>
</html>


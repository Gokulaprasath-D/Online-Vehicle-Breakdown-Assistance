<?php
require 'userconfig.php';
$business_id = $_SESSION['id'];

// Fetch business information
$businessQuery = $conn->prepare("SELECT id, name, company, username FROM business_tb WHERE id = ?");
$businessQuery->bind_param("i", $business_id);
$businessQuery->execute();
$businessResult = $businessQuery->get_result();
$business = $businessResult->fetch_assoc();

// Fetch breakdown requests assigned to the business with correct payment table join
$sql = "SELECT breakdowns.id, user_tb.name AS user_name, breakdowns.location, breakdowns.description, breakdowns.status, breakdowns.created_at, 
               IFNULL(payments.payment_status, 'Pending') AS payment_status, 
               IFNULL(payments.payment_amount, 0) AS payment_amount
        FROM breakdowns 
        JOIN user_tb ON breakdowns.user_id = user_tb.id
        LEFT JOIN payments ON breakdowns.id = payments.breakdown_id
        WHERE breakdowns.business_id = ?";

$requestQuery = $conn->prepare($sql);
$requestQuery->bind_param("i", $business_id);
$requestQuery->execute();
$requestResult = $requestQuery->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $business['name']; ?> - Breakdown Requests</title>
    <link crossorigin="anonymous" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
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
            margin: 0;
            bottom: 0;
            position: fixed;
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
        .card {
            margin-bottom: 20px;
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

<div class="container mt-5">
    <h2> Breakdown Requests</h2>
    
    <?php while ($row = $requestResult->fetch_assoc()) { ?>
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Breakdown Request <b><?php echo $row['id']; ?></b></h4>
                <p><strong>User:</strong> <?php echo $row['user_name']; ?></p>
                <p><strong>Location:</strong> <?php echo $row['location']; ?></p>
                <p><strong>Description:</strong> <?php echo $row['description']; ?></p>
                <p><strong>Status:</strong> <?php echo $row['status']; ?></p>
                <p><strong>Date:</strong> <?php echo $row['created_at']; ?></p>
                <p><strong>Payment Status:</strong> 
                    <?php 
                    if ($row['payment_status'] == 'Paid') {
                        echo "<span class='text-success'>Paid</span>";
                    } else {
                        echo "<span class='text-danger'>Pending</span>";
                    }
                    ?>
                </p>
                <p><strong>Payment Amount:</strong> 
                    <?php 
                    if ($row['payment_status'] == 'Paid') {
                        echo "₹ " . number_format($row['payment_amount'], 2);
                    } else {
                        echo "N/A";
                    }
                    ?>
                </p>
            </div>
        </div>
    <?php } ?>
</div>

<div class="footer">
    <a href="business_home.php">
        <i class="fas fa-home"></i>
        <span>Home</span>
    </a>
    <a href="signin.php">
        <i class="fas fa-power-off"></i>
        <span>Logout</span>
    </a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
require 'userconfig.php';
$user_id = $_SESSION['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_breakdown'])) {
    $location = $_POST['location'];
    $description = $_POST['description'];
    $stmt = $conn->prepare("INSERT INTO breakdown (user_id, location, description) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $location, $description);
    $stmt->execute();
    if ($stmt->affected_rows > 0) {
        echo "<div class='alert alert-success'>Breakdown request submitted!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
    }
    $stmt->close();
}

$stmt = $conn->prepare("SELECT breakdown.id, breakdown.location, breakdown.description, breakdown.status, breakdown.created_at, payments.payment_status, payments.payment_amount 
                        FROM breakdown 
                        LEFT JOIN payments ON breakdown.id = payments.breakdown_id 
                        WHERE breakdown.user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['make_payment'])) {
    $breakdown_id = $_POST['breakdown_id'];
    $payment_amount = $_POST['payment_amount']; 
    $payment_status = 'Paid';

    $paymentCheckQuery = "SELECT * FROM payments WHERE breakdown_id = ?";
    $paymentStmt = $conn->prepare($paymentCheckQuery);
    $paymentStmt->bind_param("i", $breakdown_id);
    $paymentStmt->execute();
    $paymentResult = $paymentStmt->get_result();

    if ($paymentResult->num_rows > 0) {
        $updatePaymentQuery = "UPDATE payments SET payment_status = ?, payment_amount = ? WHERE breakdown_id = ?";
        $updatePaymentStmt = $conn->prepare($updatePaymentQuery);
        $updatePaymentStmt->bind_param("sdi", $payment_status, $payment_amount, $breakdown_id);
        $updatePaymentStmt->execute();
    } else {
        $insertPaymentQuery = "INSERT INTO payments (breakdown_id, payment_status, payment_amount) VALUES (?, ?, ?)";
        $insertPaymentStmt = $conn->prepare($insertPaymentQuery);
        $insertPaymentStmt->bind_param("isd", $breakdown_id, $payment_status, $payment_amount);
        $insertPaymentStmt->execute();
    }

    echo "<div class='alert alert-success'>Payment successful!</div>";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Request & Payment</title>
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

        .request-card {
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

    <div class="container">
        <div class="container mt-5">
            <h2 class="mb-4">Request & Payment</h2>

            <!-- Breakdown Request Form -->
            <div class="card mb-5">
                <div class="card-header">
                    <h3>Submit Breakdown Request</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="location" class="form-label">Location</label>
                            <input type="text" class="form-control" id="location" name="location" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                        </div>
                        <button type="submit" name="submit_breakdown" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>

            <marquee behavior="" direction="">Google Pay: 8248969617</marquee>
            <div class="card text-align-center">
                <center> Google Pay Number: 8248969617 </center>
                <center>Pay Initial Amount: Rs.50/-</center>
            </div>
            <div style="padding-top: 25px; padding-bottom: 20px;"></div>
            <hr>
            <h3>Your Breakdown Requests & Payments</h3>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <div class="card request-card">
                    <div class="card-body">
                        <h5 class="card-title">Request ID: <?php echo $row['id']; ?></h5>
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
                        <div>
                            <?php if ($row['payment_status'] != 'Paid') { ?>
                                <form method="POST" action="">
                                    <input type="hidden" name="breakdown_id" value="<?php echo $row['id']; ?>">
                                    <div class="input-group">
                                        <input type="number" name="payment_amount" class="form-control" placeholder="Amount" required>
                                        <button type="submit" name="make_payment" class="btn btn-primary">Pay Now</button>
                                    </div>
                                </form>
                            <?php } else { ?>
                                <span class="text-success">Payment Complete</span>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
    <div class="footer">
        <a href="user_home.php">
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

<?php
require 'userconfig.php';
$businesses = $conn->query("SELECT id, name FROM business_tb");

$sql = "SELECT breakdowns.id, user_tb.name, breakdowns.location, breakdowns.description, breakdowns.status, breakdowns.created_at, payments.payment_status, payments.payment_amount, breakdowns.business_id
        FROM breakdowns 
        JOIN user_tb ON breakdowns.user_id = user_tb.id
        LEFT JOIN payments ON breakdowns.id = payments.breakdown_id";

$result = $conn->query($sql);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $status = $_POST['status'];
    $id = $_POST['id'];
    $business_id = $_POST['business_id'] ?? null; 
    
    $stmt = $conn->prepare("UPDATE breakdowns SET status=?, business_id=? WHERE id=?");
    $stmt->bind_param("sii", $status, $business_id, $id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "<div class='alert alert-success'>Status updated and business assigned successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: Unable to update status or assign business.</div>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - breakdowns Requests</title>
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
    <h2>breakdowns Requests</h2>

    <?php while ($row = $result->fetch_assoc()) { ?>
        <div class="card request-card">
            <div class="card-body">
                <h5 class="card-title">Request ID: <?php echo $row['id']; ?></h5>
                <p><strong>User:</strong> <?php echo $row['name']; ?></p>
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
                    <?php if ($row['payment_status'] == 'Paid') { ?>
                        <form method="POST" action="">
                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                            <select name="status" class="form-select mb-2">
                                <option value="Pending" <?php if ($row['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                                <option value="In Progress" <?php if ($row['status'] == 'In Progress') echo 'selected'; ?>>In Progress</option>
                                <option value="Completed" <?php if ($row['status'] == 'Completed') echo 'selected'; ?>>Completed</option>
                            </select>

                            <select name="business_id" class="form-select mb-2" required>
                                <option value="">Select Business</option>
                                <?php while ($business = $businesses->fetch_assoc()) { ?>
                                    <option value="<?php echo $business['id']; ?>" <?php if ($row['business_id'] == $business['id']) echo 'selected'; ?>>
                                        <?php echo $business['name']; ?>
                                    </option>
                                <?php } ?>
                            </select>
                            
                            <button type="submit" class="btn btn-primary mt-2">Update</button>
                        </form>
                    <?php } else { ?>
                        <span class="text-danger">Payment Pending</span>
                    <?php } ?>
                </div>
            </div>
        </div>
    <?php } ?>
</div>

<div class="footer">
    <a href="admindashboard.php">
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

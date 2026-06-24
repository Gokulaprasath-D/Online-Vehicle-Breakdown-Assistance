<?php
require 'userconfig.php';
$user_id = $_SESSION['id'];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $location = $_POST['location'];
    $description = $_POST['description'];
    $stmt = $conn->prepare("SELECT id FROM user_tb WHERE id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $stmt = $conn->prepare("INSERT INTO breakdowns (user_id, location, description) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $location, $description);
        $stmt->execute();
        if ($stmt->affected_rows > 0) {
            echo "<div class='alert alert-success'>Breakdown request submitted!</div>";
        } else {
            echo "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
        }
        $stmt->close();
    } else {
        echo "<div class='alert alert-danger'>Error: User ID does not exist.</div>";
    }
}
$stmt = $conn->prepare("SELECT * FROM breakdowns WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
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
            font-weight: bold;
        }

        .search-bar {
            margin: 20px 0;
        }

        .card {
            margin-bottom: 20px;
        }

        .card-title {
            font-weight: bold;
        }

        .btn-group {
            margin-top: 10px;
            gap: 50px;
        }

        .btn-custom {
            background-color: #ff6f61;
            color: white;
        }

        .atag {
            border: node;
            text-decoration: node;
        }

        .footer {
            margin: 0 bottom: 0;
            width: 100%;
            background-color: #ffffff;
            padding: 10px 0;
            text-align: center;
            border-top: 1px solid #e6e6fa;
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
        <div class="search-bar"> </div>
        <div class="container mt-5">
            <h2 class="mb-4">Welcome to your Dashboard</h2>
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
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
            <h3>Your Breakdown Requests</h3>
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Location</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['location']; ?></td>
                            <td><?php echo $row['description']; ?></td>
                            <td><?php echo $row['status']; ?></td>
                            <td><?php echo $row['created_at']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="footer">
        <div class="container">
            <div class="row">
                <div class="col">
                    <a href="user_home.php">
                        <i class="fas fa-home">
                        </i>
                        <span>
                            Home
                        </span>
                    </a>
                </div>
                <div class="col">
                    <a href="signin.php">
                        <i class="fas fa-sign-out-alt">
                        </i>
                        <span>
                            Logout
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
require "userconfig.php";
$user_id = $_SESSION['id'];
$sql = "SELECT name, email, phone, address FROM user_tb WHERE id='$user_id'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "Error fetching user details";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link crossorigin="anonymous" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />    <style>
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

        .footer {
            position: fixed;
            bottom: 0;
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
        <div class="search-bar"></div>
        <div class="container mt-5">
            <h2 class="mb-4">Your Profile</h2>
            <div class="card">
                <div class="card-header">
                    Profile Information
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><strong>Name:</strong> <?php echo $user['name']; ?></li>
                    <li class="list-group-item"><strong>Email:</strong> <?php echo $user['email']; ?></li>
                    <li class="list-group-item"><strong>Phone:</strong> <?php echo $user['phone']; ?></li>
                    <li class="list-group-item"><strong>Address:</strong> <?php echo $user['address']; ?></li>
                </ul>
            </div>
            <div class="mt-3">
                <a href="userprofileupdate.php" class="btn btn-primary">Edit Profile</a>
            </div>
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
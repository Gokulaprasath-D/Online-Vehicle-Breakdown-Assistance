<?php
require "userconfig.php";
$user_id = $_SESSION['id'];
$sql = "SELECT name, company, idno, email, phone, address FROM business_tb WHERE id = '$user_id'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
  $user = $result->fetch_assoc();
  $name = $user['name'];
  $company = $user['company'];
  $idno = $user['idno'];
  $email = $user['email'];
  $phone = $user['phone'];
  $address = $user['address'];
} else {
  echo "Error fetching user details";
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Business Profile</title>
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

        .card-header{
            text-align: center;
            font-size: 3rem;
            color: blue;
        }

        .head{
            text-align: center;
            font-size: 4rem;
            color: blue;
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
            font-size: 1.5rem;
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
        <h2 class="mb-4">Your Profile</h2>
        <div class="card">
            <div class="card-header">
                Profile Information
            </div>
            <ul class="list-group list-group-flush">
            <li class="list-group-item"><strong>Name:</strong> <?php echo $user['name']; ?></li>
            <li class="list-group-item"><strong>Company Name:</strong> <?php echo $user['company']; ?></li>
            <li class="list-group-item"><strong>ID No:</strong> <?php echo $user['idno']; ?></li>
            <li class="list-group-item"><strong>Email:</strong> <?php echo $user['email']; ?></li>
            <li class="list-group-item"><strong>Phone:</strong> <?php echo $user['phone']; ?></li>
            <li class="list-group-item"><strong>Address:</strong> <?php echo $user['address']; ?></li>
            </ul>
        </div>
        <div class="mt-3">
            <a href="businessprofileupdate.php" class="btn btn-primary">Edit Profile</a>
        </div>
    </div>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
require "userconfig.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $company = $_POST['company'];
    $username = $_POST['username'];
    $idno = $_POST['idno'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $sql = "INSERT INTO business_tb (name, company, username, idno, email, password, phone, address)
            VALUES ('$name', '$company', '$username', '$idno', '$email', '$password', '$phone', '$address')";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success'>New business added successfully</div>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Business</title>
    <link crossorigin="anonymous" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f0ff;
        }
        .form-container {
            margin-top: 50px;
            padding: 30px;
            border-radius: 10px;
            background-color: #fefefe;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }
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

    .contain {
      display: flex;
      align-items: flex-start;
      gap: 50px;

    }

    .card {
      margin: 30px 0;
      height: 50%;
      width: 50%;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s;
    }

    .card:hover {
      transform: scale(1.05);
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }

    .card-link {
      text-decoration: none;
      color: inherit;
    }

    .card-link:hover {
      text-decoration: none;
      color: inherit;
    }

    .card-body {
      width: 50%;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: start;
    }

    .card-body i {
      font-size: 5.8rem;
      margin-right: 15px;
      color: #4a90e2;
    }

    .card-body span {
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
    <div class="container">
        <div class="form-container">
            <h2 class="text-center">Add New Business</h2>
            <form action="" method="POST">
                <div class="form-group">
                    <label for="name">Owner Name:</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="company">Company Name:</label>
                    <input type="text" class="form-control" id="company" name="company" required>
                </div>
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="idno">ID No:</label>
                    <input type="number" class="form-control" id="idno" name="idno" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number:</label>
                    <input type="text" class="form-control" id="phone" name="phone" required>
                </div>
                <div class="form-group">
                    <label for="address">Address:</label>
                    <input type="text" class="form-control" id="address" name="address" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Add Business</button>
            </form>
        </div>
    </div>
    <div class="footer">
      <a href="admindashboard.php">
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
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>


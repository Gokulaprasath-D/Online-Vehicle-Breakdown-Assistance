<?php
require "userconfig.php";
$sql = "SELECT * FROM businessrequest";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us Data</title>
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
        Admin Road Help
      </a>
    </div>
  </nav>
  <div class="container mt-4">
  <h2>Business Query</h2>
    <div class="container mt-5">
    
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Company Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Message</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . $row['name'] . "</td>";
                        echo "<td>" . $row['company'] . "</td>";
                        echo "<td>" . $row['email'] . "</td>";
                        echo "<td>" . $row['phone'] . "</td>";
                        echo "<td>" . $row['text'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' class='text-center'>No records found</td></tr>";
                }
                ?>
            </tbody>
        </table>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
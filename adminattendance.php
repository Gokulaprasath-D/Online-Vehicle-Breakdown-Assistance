<?php
require "userconfig.php";
$sql = "SELECT a.id, b.name as business_name, a.attendance_date, a.status
        FROM attendance_tb a
        JOIN business_tb b ON a.business_id = b.id
        ORDER BY a.attendance_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Overall Business Attendance</title>
    <link crossorigin="anonymous" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
  <center><h2>Overall Business Attendance</h2></center>

    <table class="table table-bordered sm-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Business Name</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0) { 
                while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['business_name']; ?></td>
                    <td><?php echo $row['attendance_date']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                </tr>
            <?php } } else { ?>
                <tr>
                    <td colspan="4" class="text-center">No attendance records found</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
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
</body>
</html>


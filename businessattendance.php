<?php
require "userconfig.php";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $business_id = $_SESSION['id']; 
    $attendance_date = $_POST['attendance_date'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO attendance_tb (business_id, attendance_date, status) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $business_id, $attendance_date, $status);
    
    if ($stmt->execute()) {
        $message = "Attendance marked successfully!";
    } else {
        $message = "Error marking attendance.";
    }

    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark Attendance</title>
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

        .head {
            text-align: center;
            font-size: 4rem;
            color: blue;
        }

        .footer {
            margin: 0%;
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
  <div class="container">

    <h2 class="my-4">Mark Attendance</h2>

    <?php if (isset($message)) { echo '<div class="alert alert-info">'.$message.'</div>'; } ?>

    <form method="post" action="">
        <div class="mb-3">
            <label for="attendance_date" class="form-label">Attendance Date</label>
            <input type="date" class="form-control" id="attendance_date" name="attendance_date" required>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status" required>
                <option value="Present">Present</option>
                <option value="Absent">Absent</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Mark Attendance</button>
        <a href="business_attendanceview.php" class="btn btn-primary">View Attendance</a>
    </form>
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

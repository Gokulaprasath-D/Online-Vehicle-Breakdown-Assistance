<?php
require 'userconfig.php';
$sql = "SELECT breakdowns.id, user_tb.name, breakdowns.location, breakdowns.description, breakdowns.status, breakdowns.created_at 
        FROM breakdowns 
        JOIN user_tb ON breakdowns.user_id = user_tb.id";
$result = $conn->query($sql);
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $status = $_POST['status'];
  $id = $_POST['id'];
  $stmt = $conn->prepare("UPDATE breakdowns SET status=? WHERE id=?");
  $stmt->bind_param("si", $status, $id);
  $stmt->execute();
  if ($stmt->affected_rows > 0) {
    echo "<div class='alert alert-success'>Status updated!</div>";
  } else {
    echo "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
  }
  $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel - Breakdown Requests</title>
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
        Admin Road Help
      </a>
    </div>
  </nav>
  <div class="container mt-4">
    <h2 class="mb-4">Breakdown Requests</h2>
    <div class="container mt-5">
      <div class="table-responsive">
        <table class="table table-striped table-bordered table-hover">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>User</th>
              <th>Location</th>
              <th>Description</th>
              <th>Status</th>
              <th>Date</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
              <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['location']; ?></td>
                <td><?php echo $row['description']; ?></td>
                <td><?php echo $row['status']; ?></td>
                <td><?php echo $row['created_at']; ?></td>
                <td>
                  <form method="POST" action="">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <select name="status" class="form-select">
                      <option value="Pending" <?php if ($row['status'] == 'Pending')
                        echo 'selected'; ?>>Pending</option>
                      <option value="In Progress" <?php if ($row['status'] == 'In Progress')
                        echo 'selected'; ?>>In Progress
                      </option>
                      <option value="Completed" <?php if ($row['status'] == 'Completed')
                        echo 'selected'; ?>>Completed
                      </option>
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm mt-2">Update</button>
                  </form>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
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
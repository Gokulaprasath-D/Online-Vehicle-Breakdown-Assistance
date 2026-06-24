<?php
require 'userconfig.php';

$stmt = $conn->prepare("SELECT id, company FROM business_tb");
$stmt->execute();
$businesses = $stmt->get_result();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_feedback'])) {
    $user_id = $_SESSION['id']; 
    $business_id = $_POST['business_id']; 
    $feedback = $_POST['feedback'];
    $rating = $_POST['rating'];

    $stmt = $conn->prepare("INSERT INTO feedback (user_id, business_id, feedback, rating) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iisi", $user_id, $business_id, $feedback, $rating);
    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Feedback submitted successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
    }
    $stmt->close();
}
if (isset($_POST['business_id'])) {
    $business_id = $_POST['business_id'];
    $stmt = $conn->prepare("SELECT feedback.feedback, feedback.rating, feedback.created_at, user_tb.name 
                            FROM feedback 
                            JOIN user_tb ON feedback.user_id = user_tb.id 
                            WHERE feedback.business_id = ? ORDER BY feedback.created_at DESC");
    $stmt->bind_param("i", $business_id);
    $stmt->execute();
    $feedback_result = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Feedback</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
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
    <div class="container mt-5">
        <h2>Submit Feedback</h2>
        <form method="POST" action="">
            <div class="mb-3">
                <label for="business_id" class="form-label">Select Business</label>
                <select class="form-control" id="business_id" name="business_id" required>
                    <option value="">Select a Business</option>
                    <?php while ($row = $businesses->fetch_assoc()) { ?>
                        <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['company']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="feedback" class="form-label">Your Feedback</label>
                <textarea class="form-control" id="feedback" name="feedback" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="rating" class="form-label">Rating (1 to 5)</label>
                <select class="form-control" id="rating" name="rating" required>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                </select>
            </div>
            <button type="submit" name="submit_feedback" class="btn btn-primary">Submit Feedback</button>
        </form>

        <?php if (isset($feedback_result)) { ?>
            <h3 class="mt-5">Feedback from Other Users for Selected Business</h3>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Feedback</th>
                        <th>Rating</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $feedback_result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['feedback']); ?></td>
                            <td><?php echo $row['rating']; ?></td>
                            <td><?php echo $row['created_at']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } ?>
    </div>
    <div class="footer">
      <a href="user_home.php">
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


<?php
require "userconfig.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $business_id = $_POST['business_id'];
    $month = $_POST['month'];
    $salary_amount = $_POST['salary_amount'];
    $payment_status = $_POST['payment_status'];

    $sql = "INSERT INTO salary_tb (business_id, month, salary_amount, payment_status) VALUES ('$business_id', '$month', '$salary_amount', '$payment_status')";
    
    if ($conn->query($sql) === TRUE) {
        echo "New salary added successfully";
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
    <title>Add Salary</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <h2 class="my-4">Add Salary</h2>   
    <form method="POST">
        <div class="mb-3">
            <label for="business_id" class="form-label">Business</label>
            <select name="business_id" class="form-select" required>
                <?php
                $businesses = $conn->query("SELECT id, name FROM business_tb");
                while ($row = $businesses->fetch_assoc()) {
                    echo "<option value='" . $row['id'] . "'>" . $row['name'] . "</option>";
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="month" class="form-label">Month</label>
            <input type="text" name="month" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="salary_amount" class="form-label">Salary Amount</label>
            <input type="number" step="0.01" name="salary_amount" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="payment_status" class="form-label">Payment Status</label>
            <input type="text" name="payment_status" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Submit</button>
    </form>
</div>
</body>
</html>


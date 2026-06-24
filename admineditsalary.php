<?php
require "userconfig.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM salary_tb WHERE id=$id";
    $result = $conn->query($sql);
    $salary = $result->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $business_id = $_POST['business_id'];
    $month = $_POST['month'];
    $salary_amount = $_POST['salary_amount'];
    $payment_status = $_POST['payment_status'];

    $sql = "UPDATE salary_tb SET business_id='$business_id', month='$month', salary_amount='$salary_amount', payment_status='$payment_status' WHERE id=$id";
    
    if ($conn->query($sql) === TRUE) {
        echo "Salary updated successfully";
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
    <title>Edit Salary</title>
    <link crossorigin="anonymous" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container">
    <h2 class="my-4">Edit Salary</h2>
    
    <form method="POST">
        <div class="mb-3">
            <label for="business_id" class="form-label">Business</label>
            <select name="business_id" class="form-select" required>
                <?php
                $businesses = $conn->query("SELECT id, name FROM business_tb");
                while ($row = $businesses->fetch_assoc()) {
                    $selected = ($row['id'] == $salary['business_id']) ? 'selected' : '';
                    echo "<option value='" . $row['id'] . "' $selected>" . $row['name'] . "</option>";
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="month" class="form-label">Month</label>
            <input type="text" name="month" class="form-control" value="<?php echo $salary['month']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="salary_amount" class="form-label">Salary Amount</label>
            <input type="number" step="0.01" name="salary_amount" class="form-control" value="<?php echo $salary['salary_amount']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="payment_status" class="form-label">Payment Status</label>
            <input type="text" name="payment_status" class="form-control" value="<?php echo $salary['payment_status']; ?>" required>
        </div>
        <button type="submit" class="btn btn-success">Submit</button>
    </form>
</div>

</body>
</html>

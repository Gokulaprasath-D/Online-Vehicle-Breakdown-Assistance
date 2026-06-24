<?php
require "userconfig.php";
$sql = "SELECT * FROM business_tb";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Metro Mechanics</title>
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
            margin: 0 bottom: 0;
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

        .card {
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            background-color: #fefefe;
        }
        .btn-custom {
            background-color: #ff6b6b;
            color: white;
            border-radius: 20px;
        }
        .btn-custom:hover {
            background-color: #ff4d4d;
        }
        .text-custom {
            color: #0066cc;
        }
        a{
            text-decoration: none;
            color: white;
        }
        a:hover{
            text-decoration: none;
            color:#e6e6fa;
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
        <h2 class="text-center mb-4">Our Partners</h2>
        <div class="row">
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="col-md-6">';
                    echo '<div class="card p-3">';
                    echo '<h5 style="color:blue;"><strong>Business Name: </strong>' . $row["company"] . '</h5>';
                    echo '<p><strong>Service Description:</strong> All type of services for both 2 and 4 wheelers</p>';
                    echo '<p><strong>Available:</strong> Any time</p>';
                    echo '<p><strong>Address:</strong> ' . $row["address"] . '</p>';
                    echo '<p><strong>Locality:</strong> Main Road</p>';
                    echo '<p><strong>City:</strong> Karur</p>';
                    echo '<p><strong>Mobile:</strong> ' . $row["phone"] . '</p>';
                    echo '<a href="tel:' . $row["phone"] . '" class="text-custom">Call Now</a>';
                    echo '<div class="mt-3">';
                    echo '<button class="btn btn-custom mr-2"><a href="userfeedback.php">Feedback</a></button>';
                    echo '<button class="btn btn-custom"><a href="https://www.google.com/maps/place/Kongu+Vellalar+Matriculation+Higher+secondary+School/@10.9645757,78.065975,15z/data=!4m2!3m1!1s0x0:0x5d999053456ac41c?sa=X&ved=1t:2428&ictx=111">Show Now</a></button>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo "<p>No businesses found</p>";
            }
            ?>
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
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>


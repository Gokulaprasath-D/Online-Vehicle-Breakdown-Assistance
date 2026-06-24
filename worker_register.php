<?php
require 'userconfig.php';
if(isset($_POST["submit"])){
  $name = $_POST["name"];
  $company = $_POST["company"];
  $username = $_POST["username"];
  $idno = $_POST["idno"];
  $email = $_POST["email"];
  $password = $_POST["password"];
  $password_confirm = $_POST["confirmpassword"];
  $phone = $_POST["phone"];
  $address = $_POST["address"];
  $duplicate = mysqli_query($conn, "SELECT * FROM business_tb WHERE username = '$username' OR email = '$email'");
  if(mysqli_num_rows($duplicate) > 0){
    echo
    "<script> alert('Username or Email already Taken') </script>";
  }
  else{
    if($password == $password_confirm){
      $query = "INSERT INTO business_tb VALUES('','$name','$company','$username','$idno','$email','$password','$phone','$address')";
      $result = mysqli_query($conn, $query);
     echo
    "<script> alert('Registered Succesfully') </script>";
  }
  else{
       echo
    "<script> alert('Password does not match') </script>";
  }
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, viewport-fit=cover, shrink-to-fit=no">
    <meta name="description">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Business Register-form</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="css/font.css" rel="stylesheet">
    <link rel="icon" href="img/icons/icon-72x72.png">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
      body {
        background-image: url("images/background.jpg");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
      }
      .logo{
        border-radius: 50%;
      }
    </style>
</head>
<body>
    <div class="login-wrapper d-flex align-items-center justify-content-center text-center">
      <div class="background-shape"></div>
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-12 col-sm-9 col-md-7 col-lg-6 col-xl-5">
            <img class="logo" src="images/business.jpg" width="250px" height="250px">
            <div class="register-form mt-5 px-4">
            <form class="form" action="" method="post">
                <div class="form-group text-start mb-4"><span>Name</span>
                  <label for="username"><i class="lni lni-user"></i></label>
                  <input class="form-control" name="name" id="name" type="text" placeholder="Enter the name">
                </div>
                <div class="form-group text-start mb-4"><span>Company Name</span>
                  <label for="username"><i class="lni lni-user"></i></label>
                  <input class="form-control" name="company" id="company" type="text" placeholder="Enter the Company Name">
                </div>
                <div class="form-group text-start mb-4"><span>Username</span>
                  <label for="username"><i class="lni lni-user"></i></label>
                  <input class="form-control" name="username" id="username" type="text" placeholder="Enter the username">
                </div>
                <div class="form-group text-start mb-4"><span>ID Number</span>
                  <label for="email"><i class="lni lni-envelope"></i></label>
                  <input class="form-control" name="idno" type="number" id="idno" placeholder="Enter ID Number">
                </div>
                <div class="form-group text-start mb-4"><span>Email</span>
                  <label for="email"><i class="lni lni-envelope"></i></label>
                  <input class="form-control" name="email" type="email" id="email" placeholder="Enter email id">
                </div>
                <div class="form-group text-start mb-4"><span>Password</span>
                  <label for="password"><i class="lni lni-lock"></i></label>
                  <input class="input-psswd form-control" name="password" id="password" type="password" placeholder="Password">
                </div>
                <div class="form-group text-start mb-4"><span>Confirm Password</span>
                  <label for="password"><i class="lni lni-lock"></i></label>
                  <input class="input-psswd form-control" name="confirmpassword" id="confirmpassword" type="password" placeholder="Confirm Password">
                </div>
                <div class="form-group text-start mb-4"><span>Phone Number</span>
                  <label for="password"><i class="lni lni-phone"></i></label>
                  <input class="form-control" name="phone" id="phone" type="text" placeholder="Phone Number">
                </div>
                <div class="form-group text-start mb-4"><span>Address</span>
                  <label for="password"><i class="lni lni-address"></i></label>
                  <input class="form-control" name="address" id="address" type="text" placeholder="Address">
                </div>
                <button class="btn btn-warning btn-lg w-100" name="submit" type="submit">Sign Up</button>
              </form>
            </div>
            <div class="login-meta-data">
              <p class="mt-3 mb-0">Already have an account?<a class="ms-1" href="businesslogin.php">Sign In</a></p>
            </div>
          </div>
        </div>
      </div>
    </div>		
</body>
</html>
<?php
require 'userconfig.php';
if(isset($_POST["submit"])){
  $usernameemail = $_POST["usernameemail"];
  $password = $_POST["password"];
  $result = mysqli_query($conn,"SELECT * FROM user_tb WHERE username = '$usernameemail' OR email = '$usernameemail'");
  $row = mysqli_fetch_array($result);
  if(mysqli_num_rows($result) > 0){
    if($password == $row["password"]){
      $_SESSION["login"] = true;
      $_SESSION["id"] = $row["id"];
      header("Location: user_home.php");
    }
    else{
      echo 
      "<script> alert('Password  is Invalid'); </script>";
    }
  }
  else{
    echo 
    "<script> alert('User Not Registered'); </script>";
  }
}
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, viewport-fit=cover, shrink-to-fit=no">
    <meta name="description">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>User Login</title>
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
    </style>
</head>
  <body>
    <div class="login-wrapper d-flex align-items-center justify-content-center text-center">
      <div class="background-shape"></div>
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-12 col-sm-9 col-md-7 col-lg-6 col-xl-5">
            <img class="logo" src="images/user.png" width="250px" height="250px">
            <div class="register-form mt-5 px-4">
              <form action="" method="post">
                <div class="form-group text-start mb-4"><span>Email</span>
                  <label for="username"><i class="lni lni-user"></i></label>
                  <input class="form-control" type="text" name ="usernameemail" id ="usernameemail" placeholder="info@example.com" id="email" required>
                </div>
                <div class="form-group text-start mb-4"><span>Password</span>
                  <label for="password"><i class="lni lni-lock"></i></label>
                  <input class="form-control" type="password" name="password" id="password" placeholder="Password" id="password" required>
                </div>
                <button class="btn btn-warning btn-lg w-100" type="submit" name="submit">Log In</button>
              </form>
            </div>           
            <div class="login-meta-data"><a class="forgot-password d-block mt-3 mb-1" href="login pages/"></a>
              <p class="mb-0">Didn't have an account?<a class="ms-1" href="user_register.php">Register Now</a></p>
            </div>           
            </div>
        </div>
      </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>    		
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>signin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <style>
        body{
            background-image: url("images/cars.jpg");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
            background-attachment: fixed;

        }
        *{
            font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;
            margin: 0%;
            padding: 0%;
            box-sizing: border-box;
        }
        .containers{
            padding-top: 0%; 
            padding-bottom: 4%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 30px;
        }

        .cards .cards-items{
            color: rgba(3, 22, 22, 0.219);
            width: 400px;
            padding: 35px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: rgba(51, 50, 50, 0.568);
            border: 1px solid rgb(5, 10, 248);
        }
        .cards .cards-items .user-image{
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin-bottom: 40px;
            border: 3px solid white;
            padding: 4px;
        }
        .cards .cards-items .user-name{
            color: white;
            font-weight: 800;
        }
        .cards .cards-items .user-para{
            font-size: 1.15rem;
            color: rgba(234, 237, 245, 1);
            font-weight: 500;
            margin:  14px 0 40px;
        }
        .cards .cards-items .btn{
            font-size: 1.2rem;
            padding: 10px 35px;
            color: blue;
            border-radius: 5px;
            font-weight: 500;
            cursor: pointer;
            background: white;
            border: 1px solid transparent;
        }
        .cards .cards-items .btn:hover{
            background-color: green;
            border: 1px solid white;
            color: white;
        }
    </style>
</head>
<body>
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title text-center text-dark text-uppercase">sign in</h6>
            <h1 class="mb-5 text-white text-uppercase">Access Our <span class="text-warning text-uppercase">Stuffs</span></h1>
        </div>
    </div>
</div> 
        
    <div class="containers">
         <div class="cards">
            <div class="cards-items">
                <img src="images/user.png" alt="user" class="user-image">
                <h2 class="user-name">USER</h2>
                <p class="user-para">User Login To Access the Stuffs</p>
                <a href="userlogin.php"><button class="btn">Login</button></a>
            </div>
         </div>
         <div class="cards">
            <div class="cards-items">
                <img src="images/admin.avif" alt="user" class="user-image">
                <h2 class="user-name">ADMIN</h2>
                <p class="user-para">Admin Login To Access </p>
                <a href="adminlogin.php"><button class="btn">Login</button></a>
            </div>
         </div>
         <div class="cards">
            <div class="cards-items">
                <img src="images/business.jpg" alt="user" class="user-image">
                <h2 class="user-name">BUSINESS</h2>
                <p class="user-para">Business Login for Collabrate</p>
                <a href="businesslogin.php"><button class="btn">Login</button></a>
            </div>
         </div>
    </div> 
</body>
</html>
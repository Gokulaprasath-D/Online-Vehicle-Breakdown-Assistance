<html>
<head>
  <title>
    Admin Home
  </title>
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
        Admin Road Help
      </a>
    </div>
  </nav>
  <div class="container mt-4">
    <h4>
      Admin Home
    </h4>
    <div class="contain">
      <div class="card">
        <a href="adminpayment.php" class="card-link">
          <div class="card-body">
            <i class="fas fa-car"></i>
            <span>User Requests</span>
          </div>
        </a>
      </div>
      <div class="card">
        <a href="adminbusiness.php" class="card-link">
          <div class="card-body">
            <i class="far fa-address-book	"></i>
            <span>Business Details</span>
          </div>
        </a>
      </div>
      <div class="card">
        <a href="adminvisitorquery.php" class="card-link">
          <div class="card-body">
            <i class="fas fa-user"></i>
            <span>Visitor Query</span>
          </div>
        </a>
      </div>
      <div class="card">
        <a href="adminbusinessquery.php" class="card-link">
          <div class="card-body">
            <i class="fas fa-business-time"></i>
            <span>Business Query</span>
          </div>
        </a>
      </div>
    </div>
    <div class="contain">
      <div class="card">
        <a href="admincreatebusiness.php" class="card-link">
          <div class="card-body">
            <i class="fas fa-plus"></i>
            <span>Add Business</span>
          </div>
        </a>
      </div>
      <div class="card">
        <a href="adminuser.php" class="card-link">
          <div class="card-body">
            <i class="fas fa-users"></i>
            <span>User Details</span>
          </div>
        </a>
      </div>
      <div class="card">
        <a href="adminsalary.php" class="card-link">
          <div class="card-body">
          <i class="fas fa-dollar-sign"></i>
          <span>Business Salary</span>
          </div>
        </a>
      </div>
      <div class="card">
        <a href="adminattendance.php" class="card-link">
          <div class="card-body">
            <i class="fas fa-hand-paper"></i>
            <span>Business Attendance</span>
          </div>
        </a>
      </div>
    </div>
    
    </div>

    </div>
    
    <div class="footer">
      <a href="#">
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
<?php
session_start();
include("connect.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Incident Management System</title>
  <style>
    * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  position: relative;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  height: 100vh;
  background-image: url('imsimgfol/bgimg.jpg');
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  display: flex;
  justify-content: center;
  align-items: center;
  color: white;
  overflow: hidden;
}

body::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  height: 100%;
  width: 100%;
  background: rgba(0, 0, 0, 0.6); /* Adjusts background dimness */
  z-index: -1;
}

/* 🔰 Logo styles */
.logo {
  position: absolute;
  top: 20px;
  left: 30px;
  z-index: 2;
}

.logo img {
  height: 150px; /* Adjust as needed */
  width: auto;
}


/* 🔰 Navbar styles */
nav {
  position: absolute;
  top: 20px;
  right: 30px;
  display: flex;
  gap: 15px;
  z-index: 2;
}

nav a {
  background-color: #FADFA1;
  text-decoration: none;
  color: #333;
  padding: 10px 20px;
  border-radius: 20px;
  font-weight: bold;
  transition: background-color 0.3s ease;
}

nav a:hover {
  background-color: #eacb85;
}

/* 🔰 Main content box */
.main-content {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 30px;
  max-width: 900px;
  width: 90%;
  text-align: center;
}

.content-box {
  background-color: #A45050;
  padding: 40px;
  border-radius: 45px;
  width: 100%;
}

.btn-group {
  display: flex;
  gap: 20px;
}

.btn {
  padding: 10px 20px;
  background-color: #db344d;
  border: none;
  color: #fff;
  font-size: 18px;
  border-radius: 8px;
  cursor: pointer;
}

.btn:hover {
  background-color: #b52c3f;
}

  </style>
</head>
<body>
  
  <div class="logo">
    <img src="imsimgfol/logo.png" alt="IMS Logo">
  </div>
  
  <div style="text-allign:center; padding:15%;">
   <p style="font-size:50px; font-weight:bold;">
    Hello <?php
    if(isset($_SESSION['email'])){
      $email=$_SESSION['email'];
      $query=mysqli_query($conn,"SELECT users.*FROM 'users' WHERE email='$email'");
      while($row=mysqli_fetch_array($query)){
        echo $row['name'];
      }
    }
    ?>
    :}
   </p>
   <a href="logout.php">Logout</a>
  </div>

  <nav>
    <a href="#">Home</a>
    <a href="#">About</a>
    <a href="#">Products</a>
    <a href="#">Disclaimer</a>
    <a href="#">Contact</a>
  </nav>

  <div class="main-content">
    <h1>Incident Management System</h1>
    <div class="content-box">
      <p>
        Welcome to the Incident Management Portal – where issues meet instant action! 
        This platform empowers users to report, track, and resolve incidents with just a few clicks.
        From minor glitches to major concerns, our system ensures clarity, structure, and speed every step of the way.
      </p>
    </div>

    <div class="btn-group">
      <a href="signup.html">
        <button class="btn">Register</button>
      </a>
      
    </div>
  </div>

</body>
</html>

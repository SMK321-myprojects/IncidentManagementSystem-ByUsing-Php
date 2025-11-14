<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>IMS - Sign Up / Login</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    body {
      background-color: #FFF4EA;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      perspective: 1000px;
    }
    .back-btn {
      position: absolute;
      top: 20px;
      left: 20px;
      background: none;
      border: none;
      font-size: 28px;
      cursor: pointer;
      z-index: 10;
      transition: transform 0.2s;
    }
    .back-btn i {
      color: #db3a34;
    }
    .back-btn:hover {
      transform: scale(1.2);
    }
    .container {
      background: white;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
      overflow: hidden;
      display: flex;
      flex-direction: row;
      max-width: 900px;
      width: 100%;
      transition: transform 0.6s ease-in-out;
      transform-style: preserve-3d;
      animation: float 3s ease-in-out infinite;
      position: relative;
    }
    @keyframes float {
      0%, 100% { transform: rotateY(0deg) translateY(0); }
      50% { transform: rotateY(1deg) translateY(-5px); }
    }
    .image-section, .form-section {
      flex: 1;
      padding: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      backface-visibility: hidden;
      transition: transform 0.6s ease;
    }
    .image-section {
      background-color: #d04d4d;
    }
    .image-section img {
      width: 100%;
      height: auto;
      border-radius: 20px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.2);
    }
    .form-wrapper {
      width: 100%;
    }
    .form-wrapper h2 {
      color: #C96868;
      margin-bottom: 20px;
      text-align: center;
    }
    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }
    input {
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
      box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
    }
    input:focus,
    button:focus {
      outline: none;
    }
    button[type="submit"] {
      padding: 12px;
      border-radius: 8px;
      background-color: #C96868;
      color: white;
      border: none;
      font-weight: bold;
      cursor: pointer;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      transition: transform 0.2s;
    }
    button[type="submit"]:hover {
      background-color: #a45050;
      transform: scale(1.05);
    }
    .toggle-btn {
      margin-top: 10px;
      color: #7EACB5;
      background: none;
      border: none;
      cursor: pointer;
      text-decoration: underline;
    }

    .image-section { order: 1; }
    .form-section { order: 2; }

    .container.login .image-section { order: 2; }
    .container.login .form-section { order: 1; }

    #signup-form, #login-form {
      transition: opacity 0.3s ease-in-out;
    }
  </style>
</head>
<body>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Incident Management System - Auth</title>
  <link rel="stylesheet" href="styles.css"> <!-- Your custom styles -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

  <!-- Back Button -->
  <button class="back-btn" type="button" onclick="goHome()" title="Back to Home">
    <i class="fa fa-hand-o-left"></i>
  </button>

  <div class="container" id="form-container">
    <div class="image-section">
      <img src="imsimgfol/signupimg.png" alt="Signup Image" id="auth-image">
    </div>
    <div class="form-section">
      <div class="form-wrapper" id="form-wrapper">

        <!-- Sign Up Form -->
        <div id="signup-form">
          <h2>Sign Up</h2>
          <form method="post" action="register.php">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="signup">Sign Up</button>
            <button type="button" class="toggle-btn" onclick="toggleForm()">Already have an account? Login</button>
          </form>
        </div>

        <!-- Login Form -->
        <div id="login-form" style="display: none;">
          <h2>Login</h2>
          <form method="post" action="register.php">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
            <button type="button" class="toggle-btn" onclick="toggleForm()">Don't have an account? Sign Up</button>
          </form>
        </div>

      </div>
    </div>
  </div>

  <script>
    const image = document.getElementById("auth-image");

    function toggleForm() {
      const signupForm = document.getElementById("signup-form");
      const loginForm = document.getElementById("login-form");

      const isSignupVisible = signupForm.style.display !== "none";

      signupForm.style.display = isSignupVisible ? "none" : "block";
      loginForm.style.display = isSignupVisible ? "block" : "none";

      image.src = isSignupVisible ? "imsimgfol/loginimg.png" : "imsimgfol/signupimg.png";
    }

    function goHome() {
      window.location.href = "ims.html";
    }

    window.onload = () => {
      const urlParams = new URLSearchParams(window.location.search);
      if (urlParams.get('login') === '1') {
        toggleForm(); // Switch to login form
        setTimeout(() => {
          alert("Signup successful! Please login.");
          history.replaceState(null, "", "signup.html");
        }, 200);
      }
    };
  </script>
</body>
</html>

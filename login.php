<?php
session_start();
if (isset($_SESSION['logged_in'])) {
    header("Location: index.php");
    exit();
}
$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    if ($username == "admin" && $password == "admin123") {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = "Admin";
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login - Student Management System</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background: linear-gradient(135deg, #1a1a2e, #16213e, #0f3460);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-container {
      background: rgba(255,255,255,0.05);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255,255,255,0.1);
      border-radius: 20px;
      padding: 50px 40px;
      width: 400px;
      text-align: center;
      box-shadow: 0 25px 45px rgba(0,0,0,0.3);
    }
    .logo {
      width: 80px;
      height: 80px;
      background: linear-gradient(135deg, #4CAF50, #45a049);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      font-size: 36px;
    }
    h2 {
      color: white;
      font-size: 26px;
      margin-bottom: 8px;
    }
    p.subtitle {
      color: rgba(255,255,255,0.5);
      font-size: 14px;
      margin-bottom: 30px;
    }
    .form-group {
      margin-bottom: 20px;
      text-align: left;
    }
    label {
      color: rgba(255,255,255,0.7);
      font-size: 13px;
      display: block;
      margin-bottom: 8px;
    }
    input {
      width: 100%;
      padding: 14px 16px;
      background: rgba(255,255,255,0.08);
      border: 1px solid rgba(255,255,255,0.15);
      border-radius: 10px;
      color: white;
      font-size: 15px;
      outline: none;
      transition: border 0.3s;
    }
    input:focus { border-color: #4CAF50; }
    input::placeholder { color: rgba(255,255,255,0.3); }
    .btn-login {
      width: 100%;
      padding: 14px;
      background: linear-gradient(135deg, #4CAF50, #45a049);
      border: none;
      border-radius: 10px;
      color: white;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      margin-top: 10px;
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(76,175,80,0.4);
    }
    .error {
      background: rgba(244,67,54,0.2);
      border: 1px solid rgba(244,67,54,0.4);
      color: #ff6b6b;
      padding: 12px;
      border-radius: 8px;
      margin-bottom: 20px;
      font-size: 14px;
    }
    .hint {
      color: rgba(255,255,255,0.3);
      font-size: 12px;
      margin-top: 20px;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="logo">🎓</div>
    <h2>Welcome Back!</h2>
    <p class="subtitle">Student Management System</p>

    <?php if ($error) { echo "<div class='error'>$error</div>"; } ?>

    <form method="POST">
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" placeholder="Enter username" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password" required>
      </div>
      <button type="submit" class="btn-login">Login →</button>
    </form>
    <p class="hint">Default: admin / admin123</p>
  </div>
</body>
</html>

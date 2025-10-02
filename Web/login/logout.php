<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PawConnect - Logout</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
:root {
  --primary-green:#4CAF50;
  --primary-dark:#388E3C;
  --bg:#ffffff;
  --card-bg:#fff;
  --text:#333;
}

/* Base styles */
body {
  font-family:'Poppins',sans-serif;
  background:var(--bg);
  margin:0;
  color:var(--text);
  display:flex;
  justify-content:center;
  align-items:center;
  min-height:100vh;
}

/* Container */
.logout-container {
  max-width:400px;
  width:90%;
  padding:2.5rem;
  background:var(--card-bg);
  border-radius:12px;
  box-shadow:0 10px 25px rgba(0,0,0,0.2);
  text-align:center;
  animation:fadeIn 0.8s ease-in-out;
}

@keyframes fadeIn {
  from {opacity:0; transform:translateY(-20px);}
  to {opacity:1; transform:translateY(0);}
}

h2 {
  font-size:2rem;
  margin-bottom:1.5rem;
  color:var(--primary-green);
}

p {
  font-size:1.1rem;
  margin-bottom:2rem;
}

/* Button */
.login-button {
  width:100%;
  padding:12px;
  border:none;
  border-radius:50px;
  background-color:var(--primary-green);
  color:#fff;
  font-size:1rem;
  font-weight:600;
  cursor:pointer;
  text-decoration:none;
  display:inline-block;
  transition:background-color 0.3s ease, transform 0.2s ease, box-shadow 0.2s ease;
}

.login-button:hover {
  background-color:var(--primary-dark);
  transform:translateY(-2px);
  box-shadow:0 4px 8px rgba(0,0,0,0.2);
}
</style>
</head>
<body>
<div class="logout-container">
    <h2>Logged Out Successfully</h2>
    <p>You have been logged out of the PawConnect Dashboard.</p>
    <a href="index.php" class="login-button">Return to Login</a>
</div>
</body>
</html>

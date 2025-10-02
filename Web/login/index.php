<?php
session_start();

$tab = $_GET['tab'] ?? 'Rescue a pet';

if ($tab === 'admin' && !($_SESSION['is_admin'] ?? false)) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "pawconnect_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->query("CREATE TABLE IF NOT EXISTS pets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    breed VARCHAR(100),
    age VARCHAR(50),
    location VARCHAR(100),
    description TEXT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$uploadDir = __DIR__ . "/uploads";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PawConnect</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
:root {
  --primary-green:#4CAF50;
  --primary-dark:#388E3C;
  --bg:#ffffff;          /* Plain white background */
  --card-bg:#fff;
  --text:#333;
}

/* Base styles */
body {
  font-family:'Poppins',sans-serif;
  background:var(--bg);   /* now white */
  margin:0;
  color:var(--text);
}

/* Header */
.header {
  display:flex;
  align-items:center;
  justify-content:center;
  gap:1rem;
  padding:1rem;
  background:var(--card-bg);
  box-shadow:0 2px 8px rgba(0,0,0,0.05);
}
.header h1 {
  color:var(--primary-green);
  font-size:2rem;
}

/* Navigation */
.nav {
  display:flex;
  justify-content:space-between;
  flex-wrap:wrap;
  margin:1rem auto;
  gap:0.5rem;
  max-width:1100px;
  padding:0 1rem;
}
.nav a {
  flex:1 1 150px;
  text-align:center;
  text-decoration:none;
  padding:12px;
  background:var(--card-bg);
  color:var(--primary-green);
  border:2px solid var(--primary-green);
  border-radius:50px;
  font-weight:600;
  transition:all .3s ease;
}
.nav a.active {
  background:var(--primary-green);
  color:#fff;
}
.nav a:hover {
  background:var(--primary-dark);
  color:#fff;
}

/* Content container */
.content {
  max-width:1100px;
  margin:0 auto;
  padding:2rem;
  box-sizing:border-box;
  background:#fff; /* make sure content section is white */
  border-radius:10px;
}

/* Form elements */
input, textarea, button {
  width:100%;
  padding:.8rem;
  margin-bottom:1rem;
  box-sizing:border-box;
  border:1px solid #ccc;
  border-radius:10px;
  font-family:'Poppins',sans-serif;
}

/* Buttons */
.btn {
  display:inline-block;
  background:var(--primary-green);
  color:#fff;
  padding:.8rem 1.8rem;
  border-radius:50px;
  text-decoration:none;
  font-weight:600;
  transition:all .3s ease;
  border:none;
  cursor:pointer;
}
.btn:hover {
  background:var(--primary-dark);
  transform:translateY(-2px);
}
</style>
</head>
<body>

<div class="header">
    <h1>🐾 PawConnect</h1>
</div>

<div class="nav">
    <a href="?tab=admin" class="<?= $tab === 'admin' ? 'active' : '' ?>">Admin</a>
    <a href="?tab=report" class="<?= $tab === 'report' ? 'active' : '' ?>">Rescue a pet</a>
    <a href="?tab=vet" class="<?= $tab === 'vet' ? 'active' : '' ?>">Vet Locator</a>
    <a href="?tab=learn" class="<?= $tab === 'learn' ? 'active' : '' ?>">Learning</a>
    <a href="?tab=dashboard" class="<?= $tab === 'dashboard' ? 'active' : '' ?>">Dashboard</a>

</div>

<div class="content">
<?php
switch ($tab) {
    case 'report':
        include 'report.php';
        break;
    case 'vet':
        include 'vet.php';
        break;
    case 'learn':
        include 'learn.php';
        break;
    case 'dashboard':
        include 'dashboard.php';
        break;
    case 'admin':
        include 'admin.php';
        break;
    default:
        include 'dashboard.php';
        break;
}
?>
</div>

</body>
</html>

<?php
require_once 'db.php';

$tab = $_GET['tab'] ?? 'adopt';

/* Handle Add Pet */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_pet'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $location = $_POST['location'];
    $image = $_FILES['image']['name'];

    move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image);

    $stmt = $conn->prepare("INSERT INTO pets (name, age, gender, location, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sisss", $name, $age, $gender, $location, $image);
    $stmt->execute();
}

/* Handle Delete Pet */
if (isset($_GET['delete_pet'])) {
    $id = intval($_GET['delete_pet']);
    $conn->query("DELETE FROM pets WHERE id = $id");
    header("Location: index.php?tab=adopt");
    exit;
}

/* Fetch Pets */
$pets = $conn->query("SELECT * FROM pets");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>PawConnect Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
:root {
  --primary-green:#4CAF50;
  --primary-dark:#388E3C;
  --bg:#ffffff;
  --card-bg:#fff;
  --text:#333;
}

/* Base */
body {
  font-family:'Poppins',sans-serif;
  background:var(--bg);
  margin:0;
  color:var(--text);
  padding:0;
}

/* Header */
.header {
  text-align:center;
  padding:1.5rem;
  background:var(--card-bg);
  box-shadow:0 4px 15px rgba(0,0,0,0.1);
  border-radius:0 0 20px 20px;
}
.header h1 {
  margin:0;
  color:var(--primary-green);
  font-size:2rem;
}

/* Navigation */
.nav {
  display:flex;
  justify-content:center;
  flex-wrap:wrap;
  gap:.5rem;
  margin:1rem auto;
  padding:0 1rem;
}
.nav a {
  flex:1 1 120px;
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

/* Content */
.content {
  max-width:1100px;
  margin:2rem auto;
  padding:2rem;
  box-sizing:border-box;
  background:var(--card-bg);
  border-radius:20px;
  box-shadow:0 8px 20px rgba(0,0,0,0.1);
}

/* Form */
form {
  background:rgba(245,245,245,0.9);
  padding:2rem;
  border-radius:15px;
  margin-bottom:2rem;
  box-shadow:0 4px 15px rgba(0,0,0,0.1);
}
input, select, button {
  width:100%;
  padding:1rem;
  margin-bottom:1rem;
  border:1px solid #ccc;
  border-radius:10px;
  font-family:'Poppins',sans-serif;
  font-size:1rem;
}

/* Button */
button {
  background:var(--primary-green);
  color:#fff;
  border:none;
  font-weight:600;
  cursor:pointer;
  transition:all .3s ease;
  border-radius:50px;
  padding:.8rem 1.5rem;
}
button:hover {
  background:var(--primary-dark);
  transform:translateY(-2px);
}

/* Cards */
.grid {
  display:grid;
  grid-template-columns:repeat(auto-fill,minmax(250px,1fr));
  gap:1.5rem;
}
.card {
  background:var(--card-bg);
  border-radius:15px;
  box-shadow:0 4px 15px rgba(0,0,0,0.1);
  overflow:hidden;
  text-align:center;
  padding:1.5rem;
  transition:transform .3s, box-shadow .3s;
}
.card:hover {
  transform:translateY(-5px);
  box-shadow:0 8px 20px rgba(0,0,0,0.15);
}
.card img {
  width:100%;
  border-radius:12px;
  margin-bottom:1rem;
  object-fit:cover;
}
.card h3 {
  margin:0 0 .5rem 0;
  color:var(--primary-green);
}
.card p {
  font-size:0.95rem;
  color:#555;
}
.card a {
  display:inline-block;
  margin-top:.5rem;
  color:#dc3545;
  text-decoration:none;
  font-weight:600;
}
.card a:hover {
  text-decoration:underline;
}
</style>
</head>
<body>

<div class="header">
  <h1>🐾 PawConnect Admin Dashboard</h1>
</div>

<div class="nav">
  <a href="?tab=adopt" class="<?= $tab === 'adopt' ? 'active' : '' ?>">Adopt</a>
  <a href="?tab=report" class="<?= $tab === 'report' ? 'active' : '' ?>">Report</a>
</div>

<div class="content">
<?php if ($tab === 'adopt'): ?>
  <h2>Add New Pet</h2>
  <form method="POST" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Pet Name" required>
    <input type="number" name="age" placeholder="Age (Years)" required>
    <select name="gender" required>
      <option value="">Gender</option>
      <option value="Male">Male</option>
      <option value="Female">Female</option>
    </select>
    <input type="text" name="location" placeholder="Location" required>
    <input type="file" name="image" accept="image/*" required>
    <button type="submit" name="add_pet">Add Pet</button>
  </form>

  <h2>Adoptable Pets</h2>
  <div class="grid">
    <?php while ($pet = $pets->fetch_assoc()): ?>
      <div class="card">
        <img src="uploads/<?= htmlspecialchars($pet['image']) ?>" alt="<?= htmlspecialchars($pet['name']) ?>">
        <h3><?= htmlspecialchars($pet['name']) ?> 🐾</h3>
        <p><?= htmlspecialchars($pet['gender']) ?>, <?= htmlspecialchars($pet['age']) ?> yrs<br><?= htmlspecialchars($pet['location']) ?></p>
        <a href="?delete_pet=<?= $pet['id'] ?>" onclick="return confirm('Delete this pet?')">🗑 Delete</a>
      </div>
    <?php endwhile; ?>
  </div>

<?php elseif ($tab === 'report'): ?>
  <h2>Report Viewer (Coming Soon)</h2>
<?php endif; ?>
</div>

</body>
</html>

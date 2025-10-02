<?php
// Check if a session is not already active before starting one
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect to login if trying to access admin without a session
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header("Location: login.php");
    exit();
}

// Connect to DB
$conn = new mysqli("localhost", "root", "", "pawconnect_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create reports table if it doesn't exist
$conn->query("CREATE TABLE IF NOT EXISTS reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reporter_name VARCHAR(100),
    description TEXT,
    image_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PawConnect Admin Panel</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
:root {
  --primary-green:#4CAF50;
  --primary-dark:#388E3C;
  --card-bg:#fff;
  --text:#333;
}

/* Base styles */
body {
  font-family:'Poppins',sans-serif;
  background:#ffffff; /* white background */
  margin:0;
  color:var(--text);
}

/* Container */
.admin-container {
  max-width:1200px;
  margin:2rem auto;
  padding:2rem;
  background:#fff;
  border-radius:10px;
  box-shadow:0 4px 8px rgba(0,0,0,0.05);
}

/* Header */
.admin-header {
  display:flex;
  justify-content:space-between;
  align-items:center;
  border-bottom:2px solid var(--primary-green);
  padding-bottom:0.5rem;
  margin-bottom:1.5rem;
}
.admin-header h2 {
  font-size:2rem;
  color:var(--primary-green);
  margin:0;
}
.logout-button {
  padding:10px 20px;
  border:none;
  border-radius:50px;
  background-color:var(--primary-green);
  color:white;
  font-size:1rem;
  font-weight:bold;
  cursor:pointer;
  text-decoration:none;
  transition:background-color 0.3s ease, transform 0.2s ease;
}
.logout-button:hover {
  background-color:var(--primary-dark);
  transform:translateY(-2px);
}

/* Form card */
.admin-form-card {
  background-color:var(--card-bg);
  padding:1.5rem;
  border-radius:10px;
  box-shadow:0 4px 8px rgba(0,0,0,0.05);
  margin-bottom:2rem;
  animation: fadeIn 0.5s ease forwards;
}
@keyframes fadeIn {
  from {opacity:0; transform: translateY(-10px);}
  to {opacity:1; transform: translateY(0);}
}
.admin-form-card h3 {
  color:var(--primary-green);
  margin-top:0;
  border-bottom:2px solid var(--primary-green);
  padding-bottom:0.5rem;
  margin-bottom:1rem;
}
.admin-form-card input[type="text"],
.admin-form-card textarea,
.admin-form-card input[type="file"] {
  width:100%;
  box-sizing:border-box;
  border:1px solid #ccc;
  border-radius:10px;
  padding:0.75rem;
  margin-bottom:1rem;
  font-family:'Poppins',sans-serif;
}
.admin-form-card button {
  background-color:var(--primary-green);
  color:white;
  border:none;
  padding:0.75rem 1.5rem;
  border-radius:50px;
  cursor:pointer;
  font-weight:bold;
  transition:background-color 0.3s, transform 0.2s;
}
.admin-form-card button.delete-button {
  background-color:#dc3545;
}
.admin-form-card button:hover {
  background-color:var(--primary-dark);
  transform:translateY(-2px);
}
.admin-form-card button.delete-button:hover {
  background-color:#c82333;
}

/* Pet cards grid */
.grid {
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
  gap:1rem;
}
.pet-card-admin {
  background-color:var(--card-bg);
  padding:1.5rem;
  border-radius:10px;
  box-shadow:0 4px 8px rgba(0,0,0,0.05);
  transition:transform 0.3s ease, box-shadow 0.3s ease;
  display:flex;
  flex-direction:column;
  align-items:center;
  text-align:center;
  animation: fadeIn 0.5s ease forwards;
}
.pet-card-admin:hover {
  transform:translateY(-5px);
  box-shadow:0 8px 16px rgba(0,0,0,0.15);
}
.pet-card-admin img {
  border-radius:8px;
  margin-bottom:1rem;
  width:100%;
  height:auto;
  object-fit:cover;
}

/* Edit/Delete buttons with animation */
.pet-card-admin button {
  width:auto;
  padding:0.5rem 1rem;
  margin:0.25rem;
  font-size:0.9rem;
  border-radius:50px;
  border:none;
  cursor:pointer;
  font-weight:bold;
  transition: transform 0.3s ease, background-color 0.3s ease, box-shadow 0.3s ease;
}
.pet-card-admin button:hover {
  transform: translateY(-3px) scale(1.05);
  box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}
.pet-card-admin button.delete-button {
  background-color:#dc3545;
  color:white;
}
.pet-card-admin button.delete-button:hover {
  background-color:#c82333;
}
.pet-card-admin button.edit-button {
  background-color:var(--primary-green);
  color:white;
}
.pet-card-admin button.edit-button:hover {
  background-color:var(--primary-dark);
}

/* Status message */
.status-message {
  position:fixed;
  top:20px;
  right:20px;
  padding:15px 25px;
  background-color:var(--primary-green);
  color:white;
  border-radius:5px;
  box-shadow:0 2px 5px rgba(0,0,0,0.2);
  z-index:999;
  display:none;
}
.status-message.error {
  background-color:#dc3545;
}
</style>
</head>
<body>
<div class="admin-container">
  <div class="admin-header">
    <h2>Admin Panel</h2>
    <a href="logout.php" class="logout-button">Logout</a>
  </div>

  <div id="status-message" class="status-message"></div>

  <h3>Manage Pets</h3>
  <?php
  if (isset($_GET['edit'])) {
      $editId = intval($_GET['edit']);
      $editPet = $conn->query("SELECT * FROM pets WHERE id = $editId")->fetch_assoc();
      if ($editPet):
  ?>
  <div class="admin-form-card">
    <h3>Edit Pet: <?= htmlspecialchars($editPet['name']) ?></h3>
    <form action="update_pet.php" method="post" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= $editPet['id'] ?>">
      <input type="hidden" name="current_image" value="<?= htmlspecialchars($editPet['image']) ?>">
      <input type="text" name="name" value="<?= htmlspecialchars($editPet['name']) ?>" required>
      <input type="text" name="breed" value="<?= htmlspecialchars($editPet['breed']) ?>" required>
      <input type="text" name="age" value="<?= htmlspecialchars($editPet['age']) ?>" required>
      <input type="text" name="location" value="<?= htmlspecialchars($editPet['location']) ?>" required>
      <textarea name="description" required><?= htmlspecialchars($editPet['description']) ?></textarea>
      <p>Current image: <img src="uploads/<?= htmlspecialchars($editPet['image']) ?>" alt="Current Pet Image" style="max-width:150px;"></p>
      <input type="file" name="image" accept="image/*">
      <button type="submit">Update Pet</button>
    </form>
  </div>
  <?php
      endif;
  } else {
  ?>
  <div class="admin-form-card">
    <h3>Add New Pet</h3>
    <form action="upload_pet.php" method="post" enctype="multipart/form-data">
      <input type="text" name="name" placeholder="Pet Name" required>
      <input type="text" name="breed" placeholder="Breed" required>
      <input type="text" name="age" placeholder="Age" required>
      <input type="text" name="location" placeholder="Location" required>
      <textarea name="description" placeholder="Description" required></textarea>
      <input type="file" name="image" accept="image/*">
      <button type="submit">Add Pet</button>
    </form>
  </div>
  <?php
  }
  ?>

  <h3>Existing Pets</h3>
  <div class="grid">
  <?php
  $pets = $conn->query("SELECT * FROM pets ORDER BY created_at DESC");
  while ($pet = $pets->fetch_assoc()):
  ?>
  <div class="pet-card-admin">
    <strong><?= htmlspecialchars($pet['name']) ?></strong>
    <p><?= htmlspecialchars($pet['breed']) ?> - <?= htmlspecialchars($pet['location']) ?></p>
    <?php if (!empty($pet['image'])): ?>
      <img src="uploads/<?= htmlspecialchars($pet['image']) ?>" alt="<?= $pet['name'] ?>">
    <?php endif; ?>

    <form action="delete_pet.php" method="post" style="display:inline-block;">
      <input type="hidden" name="id" value="<?= $pet['id'] ?>">
      <button type="submit" class="delete-button">Delete</button>
    </form>

    <form action="?tab=admin&edit=<?= $pet['id'] ?>" method="get" style="display:inline-block;">
      <input type="hidden" name="tab" value="admin">
      <input type="hidden" name="edit" value="<?= $pet['id'] ?>">
      <button type="submit" class="edit-button">Edit</button>
    </form>
  </div>
  <?php endwhile; ?>
  </div>
</div>
</body>
</html>

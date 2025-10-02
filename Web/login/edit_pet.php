<?php
$conn = new mysqli("localhost", "root", "", "pawconnect_db");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  // Handle update submission
  $id = $_POST['id'];
  $name = $_POST['name'];
  $breed = $_POST['breed'];
  $age = $_POST['age'];
  $location = $_POST['location'];
  $description = $_POST['description'];
  $imageName = '';

  if (!empty($_FILES['image']['name'])) {
    $imageName = basename($_FILES["image"]["name"]);
    $targetDir = "uploads/";
    $targetFile = $targetDir . $imageName;
    move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);

    $stmt = $conn->prepare("UPDATE pets SET name=?, breed=?, age=?, location=?, description=?, image=? WHERE id=?");
    $stmt->bind_param("ssssssi", $name, $breed, $age, $location, $description, $imageName, $id);
  } else {
    $stmt = $conn->prepare("UPDATE pets SET name=?, breed=?, age=?, location=?, description=? WHERE id=?");
    $stmt->bind_param("sssssi", $name, $breed, $age, $location, $description, $id);
  }

  $stmt->execute();
  header("Location: index.php?tab=admin");
  exit();
}

// GET request: show form
$id = $_GET['id'] ?? null;
if (!$id) {
  echo "Invalid pet ID.";
  exit();
}

$result = $conn->query("SELECT * FROM pets WHERE id = $id");
$pet = $result->fetch_assoc();

if (!$pet) {
  echo "Pet not found.";
  exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Pet</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 2rem;
      background-color: #f9f9f9;
    }
    form {
      max-width: 500px;
      margin: auto;
      background: #fff;
      padding: 1rem;
      border: 1px solid #ccc;
    }
    input, textarea, button {
      display: block;
      width: 100%;
      margin-bottom: 1rem;
      padding: 0.5rem;
    }
  </style>
</head>
<body>
  <h2 style="text-align:center;">Edit Pet</h2>
  <form action="edit_pet.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $pet['id'] ?>">
    <input type="text" name="name" value="<?= htmlspecialchars($pet['name']) ?>" required>
    <input type="text" name="breed" value="<?= htmlspecialchars($pet['breed']) ?>" required>
    <input type="text" name="age" value="<?= htmlspecialchars($pet['age']) ?>" required>
    <input type="text" name="location" value="<?= htmlspecialchars($pet['location']) ?>" required>
    <textarea name="description" required><?= htmlspecialchars($pet['description']) ?></textarea>
    <input type="file" name="image">
    <button type="submit">Update Pet</button>
  </form>
</body>
</html>

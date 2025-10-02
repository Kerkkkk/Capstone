<?php
$conn = new mysqli("localhost", "root", "", "pawconnect_db");

$id = $_POST['id'];
$name = $_POST['name'];
$breed = $_POST['breed'];
$age = $_POST['age'];
$location = $_POST['location'];
$description = $_POST['description'];

$imageName = '';
if ($_FILES['image']['error'] === 0) {
    $imageName = basename($_FILES['image']['name']);
    $target = "uploads/" . $imageName;
    move_uploaded_file($_FILES['image']['tmp_name'], $target);
    $stmt = $conn->prepare("UPDATE pets SET name=?, breed=?, age=?, location=?, description=?, image=? WHERE id=?");
    $stmt->bind_param("ssssssi", $name, $breed, $age, $location, $description, $imageName, $id);
} else {
    $stmt = $conn->prepare("UPDATE pets SET name=?, breed=?, age=?, location=?, description=? WHERE id=?");
    $stmt->bind_param("sssssi", $name, $breed, $age, $location, $description, $id);
}
$stmt->execute();

header("Location: index.php?tab=admin");
exit;
?>

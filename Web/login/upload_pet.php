<?php
// Connect to the database
$conn = new mysqli("localhost", "root", "", "pawconnect_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle file upload
$image = '';
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true); // Create folder if it doesn't exist
    }

    $filename = uniqid() . "_" . basename($_FILES['image']['name']);
    $targetFile = $uploadDir . $filename;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
        $image = $filename; // store only filename
    } else {
        die("Image upload failed");
    }
}

// Get form data
$name = $_POST['name'];
$breed = $_POST['breed'];
$age = $_POST['age'];
$location = $_POST['location'];
$description = $_POST['description'];

// Insert into database
$stmt = $conn->prepare("INSERT INTO pets (name, breed, age, location, description, image) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $name, $breed, $age, $location, $description, $image);

if ($stmt->execute()) {
    header("Location: index.php?tab=admin&status=success");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>

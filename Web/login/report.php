<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "pawconnect_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure the reports table exists
$conn->query("CREATE TABLE IF NOT EXISTS reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reporter_name VARCHAR(100),
    description TEXT,
    image_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $desc = htmlspecialchars($_POST['description']);

    $image_path = '';
    $status = 'error';

    // Handle file upload
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $image_path = $uploadDir . uniqid() . "_" . basename($_FILES['image']['name']);
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $image_path)) {
            $status = 'success';
        } else {
            $status = 'upload_error';
        }
    } else {
        $status = 'success'; // OK if no image uploaded
    }

    if ($status === 'success') {
        // Save to DB
        $stmt = $conn->prepare("INSERT INTO reports (reporter_name, description, image_path) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $desc, $image_path);
        $stmt->execute();
        $stmt->close();

        // Redirect to your newsfeed page
        header("Location: submit.php");
        exit;
    } else {
        $errorMessage = $status === 'upload_error' ? 'Image upload failed!' : 'An error occurred.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PawConnect - Report an Incident</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

:root {
    --primary-color: #4CAF50;   /* Green theme */
    --primary-dark: #388E3C;
    --text-dark: #333;
    --shadow: rgba(0, 0, 0, 0.1);
}

body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    color: var(--text-dark);

    /* background image + overlay */
    background: 
        linear-gradient(rgba(255,255,255,0.5), rgba(255,255,255,0.5)),
        url('https://images.pexels.com/photos/10140220/pexels-photo-10140220.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=2') 
        no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
}

/* container styled like adopt.php cards */
.report-container {
    max-width: 900px;
    margin: 4rem auto;
    padding: 2rem;
    background-color: rgba(255, 255, 255, 0.95);
    border-radius: 15px;
    box-shadow: 0 6px 20px var(--shadow);
}

.report-container h2 {
    text-align: center;
    margin-bottom: 2rem;
    color: var(--primary-color); /* Changed to green */
    font-size: 2rem;
    font-weight: 600;
}

/* form fields */
.report-form-card {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.report-form-card input[type="text"],
.report-form-card textarea,
.report-form-card input[type="file"] {
    width: 100%;
    padding: 0.8rem;
    border: 1px solid #ccc;
    border-radius: 10px;
    font-size: 1rem;
    box-sizing: border-box;
    transition: border-color 0.3s ease;
}

.report-form-card input:focus,
.report-form-card textarea:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 6px var(--primary-color);
}

.report-form-card textarea {
    resize: vertical;
    min-height: 120px;
}

/* button */
.report-form-card button {
    background-color: var(--primary-color); /* Green button */
    color: #fff;
    border: none;
    padding: 0.8rem 2rem;
    border-radius: 50px;
    cursor: pointer;
    font-weight: 600;
    letter-spacing: 1px;
    transition: background-color 0.3s ease, transform 0.2s ease;
    align-self: center;
}

.report-form-card button:hover {
    background-color: var(--primary-dark);
    transform: translateY(-2px);
}

/* status message */
.status-message {
    text-align:center;
    margin:1rem 0;
    padding:10px;
    border-radius:5px;
    color:white;
    display:none;
}
.status-message.error {
    background-color: #dc3545;
    display:block;
}

/* responsive */
@media (max-width: 600px) {
    .report-container {
        margin: 2rem 1rem;
        padding: 1.5rem;
    }
}
</style>
</head>
<body>
<div class="report-container">
    <h2>Report an Incident</h2>

    <?php if (!empty($errorMessage)): ?>
        <div class="status-message error"><?php echo $errorMessage; ?></div>
    <?php endif; ?>

    <div class="report-form-card">
        <form method="post" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Your Name" required>
            <textarea name="description" placeholder="Describe the incident..." required></textarea>
            <input type="file" name="image" accept="image/*">
            <button type="submit">Submit Report</button>
        </form>
    </div>
</div>
</body>
</html>

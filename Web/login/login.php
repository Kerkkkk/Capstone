<?php
session_start();

$correctPassword = "admin123"; // Change this to a secure password!

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $password = $_POST["password"] ?? '';
    if ($password === $correctPassword) {
        $_SESSION["is_admin"] = true;
        header("Location: index.php?tab=admin");
        exit();
    } else {
        $error = "Incorrect password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login - PawConnect</title>
<link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600&display=swap" rel="stylesheet">
<style>
    :root {
        --primary-color: #4CAF50; /* Green theme */
        --primary-dark: #388E3C;
        --background-light: #ffffff;
        --text-color: #333;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        background-color: #ffffff; /* white background */
        color: var(--text-color);
        animation: fadeIn 0.8s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .login-container {
        width: 100%;
        max-width: 400px;
        padding: 2.5rem;
        background-color: var(--background-light);
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        text-align: center;
    }

    h2 {
        font-size: 2rem;
        margin-bottom: 1.5rem;
        color: var(--primary-color);
    }

    .error-message {
        color: #d32f2f;
        margin-bottom: 1rem;
        font-weight: bold;
    }

    .input-group {
        position: relative;
        margin-bottom: 1.5rem;
    }

    .input-group input[type="password"],
    .input-group input[type="text"] {
        width: 100%;
        padding: 12px 45px 12px 15px;
        border-radius: 50px;
        border: 1px solid #ccc;
        font-size: 1rem;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
        box-sizing: border-box;
    }

    .input-group input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 5px rgba(76, 175, 80, 0.5);
    }

    .password-toggle {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #999;
        font-size: 1.2rem;
    }

    .login-button {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 50px;
        background-color: var(--primary-color);
        color: white;
        font-size: 1rem;
        font-weight: bold;
        cursor: pointer;
        transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.2s ease;
    }

    .login-button:hover {
        background-color: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
</style>
</head>
<body>

<div class="login-container">
    <h2>Admin Login</h2>
    <?php if (!empty($error)): ?>
        <p class="error-message"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post">
        <div class="input-group">
            <input type="password" name="password" id="adminPassword" placeholder="Enter Admin Password" required>
            <span class="password-toggle" id="togglePassword">👁️</span>
        </div>
        <button type="submit" class="login-button">Login</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('adminPassword');

    togglePassword.addEventListener('click', () => {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        togglePassword.textContent = type === 'password' ? '👁️' : '🔒';
    });
});
</script>

</body>
</html>

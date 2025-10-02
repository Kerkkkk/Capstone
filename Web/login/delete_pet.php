<?php
$conn = new mysqli("localhost", "root", "", "pawconnect_db");

$id = $_POST['id'];
$conn->query("DELETE FROM pets WHERE id = $id");

header("Location: index.php?tab=admin");
exit;
?>

<?php
// Mulai session
session_start();

// Hapus semua data session
session_unset();

// Hancurkan session
session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Logout</title>
</head>
<body>
    <script>
        alert("You have been logged out!");
        window.location.href = "index.php"; // redirect after alert
    </script>
</body>
</html>
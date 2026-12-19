<?php
require_once __DIR__ . "/../../php/config/auth.php";
requireLogin("../login.html");
requireRole(2);
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Manage Reservations</title>
        <link rel="stylesheet" href="../../css/style.css">
    </head>
    
    <body>
        <main class="page-section">
            <h1>Manage Reservations</h1>
            <a href="../../php/dashboard.php">Back to Dashboard</a>
        </main>
    </body>
</html>
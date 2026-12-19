<?php
require_once __DIR__ . "/config/auth.php";
requireLogin("../html/login.html");

$roleId = (int) $_SESSION["role_id"];
$username = htmlspecialchars($_SESSION["username"], ENT_QUOTES, "UTF-8");

if ($roleId !== 1 && $roleId !== 2) {
    http_response_code(403);
    require __DIR__ . "/forbidden.php";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Dashboard - Library</title>
        <link rel="stylesheet" href="../css/style.css">
    </head>

    <body class="dashboard-page">
        <header class="dashboard-header">
            <h1>Library</h1>
            <a href="logout.php" class="logout-button">Log out</a>
        </header>

        <main class="dashboard-layout">
            <aside class="dashboard-sidebar">
                <h2>Dashboard</h2>
                <nav class="dashboard-menu">
                    <?php if ($roleId === 1): ?>
                        <div class="member-menu">
                            <h3>Member Menu</h3>
                            <a href="../html/member/catalogue.php">Book Catalogue</a>
                            <a href="../html/member/reservations.php">My Reservations</a>
                            <a href="../html/member/loans.php">My Loans</a>
                        </div>
                    <?php else: ?>
                        <div class="librarian-menu">
                            <h3>Librarian Menu</h3>
                            <a href="../html/librarian/manage-books.php">Manage Books</a>
                            <a href="../html/librarian/manage-reservations.php">Manage Reservations</a>
                            <a href="../html/librarian/manage-loans.php">Manage Loans</a>
                        </div>
                    <?php endif; ?>
                </nav>
            </aside>

            <section class="dashboard-content">
                <h2>Welcome, <?= $username ?>!</h2>
                <?php if ($roleId === 1): ?> <!-- member -->
                    <p>Welcome to your Member Dashboard</p>
                <?php else: ?> <!-- librarian -->
                    <p>Welcome to your Librarian Dashboard</p>
                <?php endif; ?>
            </section>
        </main>
    </body>
</html>
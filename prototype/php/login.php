<?php
session_start();

require_once __DIR__ . "/config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../html/login.html");
    exit;
}

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

if ($email === "" || strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL) || $password === "") {
    $error = "Please enter a valid email and password";
} else {
    $error = null;
}

if ($error === null) {
    try {
        $database = new Database();
        $pdo = $database->connect();
        $query = $pdo->prepare("SELECT user_id, username, password_hash, role_id FROM users WHERE email = :email LIMIT 1");
        $query->execute([
            "email" => $email
        ]);
        $user = $query->fetch();

        if (!$user || !password_verify($password, $user["password_hash"])) {
            $error = "Invalid email or password";
        } else {
            // Create a fresh session id after successful authentication
            session_regenerate_id(true);
            $_SESSION["user_id"] = (int)$user["user_id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role_id"] = (int)$user["role_id"];
            header("Location: dashboard.php");
            exit;
        }
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = "Login failed. Please try again";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login Failed</title>
        <link rel="stylesheet" href="../css/style.css">
    </head>
    
    <body>
        <main class="page-section">
            <h1>Login Failed</h1>
            <p><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
            <a href="../html/login.html">Back to Login</a>
        </main>
    </body>
</html>
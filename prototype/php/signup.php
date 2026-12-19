<?php
require_once __DIR__ . "/config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../html/signup.html");
    exit;
}

$username = trim($_POST["username"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$role = $_POST["role"] ?? "";
$registrationCode = trim($_POST["registration_code"] ?? "");
$error = null;

if ($username === "" || $email === "" || trim($password) === "" || $role === "" || $registrationCode === "") {
    $error = "All fields are required.";
} elseif (strlen($username) > 50) {
    $error = "Username cannot exceed 50 characters.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
    $error = "Please enter a valid email address.";
} elseif (!in_array($role, ["member", "librarian"], true)) {
    $error = "Invalid account type.";
}

$registrationCodes = [
    "member" => "MEMB2026",
    "librarian" => "LIBR2026"
];

if ($error === null && !hash_equals($registrationCodes[$role], $registrationCode)) {
    $error = "Invalid registration code for the selected role.";
}

if ($error === null) {
    try {
        $database = new Database();
        $pdo = $database->connect();
        $checkUser = $pdo->prepare("SELECT user_id FROM users WHERE username = :username OR email = :email");
        $checkUser->execute([
            "username" => $username,
            "email" => $email
        ]);

        if ($checkUser->fetch()) {
            $error = "Username or email is already registered";
        } else {
            $roleName = $role === "member" ? "Member" : "Librarian";
            $roleQuery = $pdo->prepare("SELECT role_id FROM roles WHERE role_name = :role_name");
            $roleQuery->execute([
                "role_name" => $roleName
            ]);
            $roleData = $roleQuery->fetch();

            if (!$roleData) {
                $error = "Selected role was not found";
            } else {
                // Hash the password before storing it in the database
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $insertUser = $pdo->prepare("INSERT INTO users(username, email, password_hash, role_id) VALUES(:username, :email, :password_hash, :role_id)");
                $insertUser->execute([
                    "username" => $username,
                    "email" => $email,
                    "password_hash" => $passwordHash,
                    "role_id" => $roleData["role_id"]
                ]);
                header("Location: ../html/login.html");
                exit;
            }
        }
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = "Registration failed. Please try again";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Registration Error</title>
        <link rel="stylesheet" href="../css/style.css">
    </head>
    
    <body>
        <main class="page-section">
            <h1>Registration Failed</h1>
            <p><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
            <a href="../html/signup.html">Back to Sign Up</a>
        </main>
    </body>
</html>
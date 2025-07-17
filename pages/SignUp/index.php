<?php
require_once __DIR__ . '/../../bootstrap.php';
require_once BASE_PATH . '/utils/auth.util.php';
require_once UTILS_PATH . '/envSetter.util.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

$host = $typeConfig['pgHost'];
$port = $typeConfig['pgPort'];
$username = $typeConfig['pgUser'];
$password = $typeConfig['pgPass'];
$dbname = $typeConfig['pgDb'];
$dsn = "pgsql:host={$host};port={$port};dbname={$dbname}";
$pdo = new PDO($dsn, $username, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $first_name = $_POST['first_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';

    // Prevent users from signing up as admin (case-insensitive)
    if (strtolower(trim($role)) === 'admin') {
        $error = "You cannot sign up with the role 'admin'.";
    }
    // Check if username already exists
    elseif (findUserByUsername($pdo, $username)) {
        $error = "Username already taken.";
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO users (username, first_name, last_name, password, role)
            VALUES (:username, :first_name, :last_name, :password, :role)
        ");
        $stmt->execute([
            ':username' => $username,
            ':first_name' => $first_name,
            ':last_name' => $last_name,
            ':password' => password_hash($password, PASSWORD_DEFAULT),
            ':role' => $role,
        ]);
        $success = "Registration successful! You can now <a href='/pages/Login/index.php'>login</a>.";
    }
}
?>
<!DOCTYPE html>
<html>

    <head>
        <title>Register</title>
        <link rel="stylesheet" href="/assets/css/cyberpunk.css">
    </head>

    <body>
        <?php include BASE_PATH . '/components/navbar.component.php'; ?>
        <main>
            <section class="card" style="max-width:400px;margin:2rem auto;">
                <h2>Sign Up</h2>
                <form method="POST">
                    <input name="username" placeholder="Username" required>
                    <input name="first_name" placeholder="First Name" required>
                    <input name="last_name" placeholder="Last Name" required>
                    <input name="password" type="password" placeholder="Password" required>
                    <input name="role" placeholder="Role (optional, default: user)">
                    <button type="submit" class="button">Register</button>
                </form>
                <?php
                if (isset($error))
                    echo "<p style='color:#ff00ea;'>$error</p>";
                if (isset($success))
                    echo "<p style='color:#0fffc3;'>$success</p>";
                ?>

                <br><a href="/pages/Login/index.php">Back to Login</a>
            </section>
        </main>
        <?php include BASE_PATH . '/components/footer.component.php'; ?>
    </body>

</html>
<?php

require_once __DIR__ . '/../../bootstrap.php';
require_once BASE_PATH . '/handlers/auth.handler.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset($_SESSION['user'])) {
    header('Location: /');
    exit;
}

?>
<!DOCTYPE html>
<html>

    <head>
        <title>Login</title>
        <link rel="stylesheet" href="/assets/css/cyberpunk.css">
    </head>

    <body>
        <?php include BASE_PATH . '/components/navbar.component.php'; ?>
        <main>
            <section class="card" style="max-width:400px;margin:2rem auto;">
                <h2>Login</h2>
                <form method="POST">
                    <input name="username" placeholder="Username" required>
                    <input name="password" type="password" placeholder="Password" required>
                    <button type="submit" class="button">Login</button>
                    <?php if (isset($error))
                        echo "<p style='color:#ff00ea;'>$error</p>"; ?>
                </form>

                <br><a href="/pages/SignUp/index.php">Don't have an account? Sign up here.</a>
            </section>
        </main>
        <?php include BASE_PATH . '/components/footer.component.php';
<?php
require_once __DIR__ . '/../../bootstrap.php';
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: /');
    exit;
}
include BASE_PATH . '/components/navbar.component.php';
?>
<!DOCTYPE html>
<html>

    <head>
        <title>Admin Dashboard | SINthesize Corp.</title>
        <link rel="stylesheet" href="/assets/css/cyberpunk.css">
    </head>

    <body>
        <main>
            <section class="card">
                <h2>Admin Dashboard</h2>
                <p>Welcome, Admin! Here you can manage products, restock, and unlist items.</p>
                <!-- Add admin controls here -->
            </section>
        </main>
        <?php include BASE_PATH . '/components/footer.component.php'; ?>
    </body>

</html>
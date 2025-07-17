<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/bootstrap.php';
//require_once BASE_PATH . '/handlers/mongodbChecker.handler.php';
//require_once BASE_PATH . '/handlers/postgreChecker.handler.php';

session_start();

?>
<!DOCTYPE html>
<html>

    <head>
        <title>SINthesize Corp. | Home</title>
        <link rel="stylesheet" href="/assets/css/cyberpunk.css">
    </head>

    <body>
        <?php include BASE_PATH . '/components/navbar.component.php'; ?>
        <main>
            <section class="card" style="text-align:center;">
                <h2>Welcome to <span style="color:#0fffc3;">SIN</span>thesize <span style="color:#ff00ea;">Corp.</span>
                </h2>
                <p>Cyberpunk Energy & Augmentations for the next generation of humanity.</p>
                <?php if (isset($_SESSION['user'])): ?>
                    <p>Hello, <strong><?= htmlspecialchars($_SESSION['user']['first_name']) ?></strong>! Your role:
                        <?= htmlspecialchars($_SESSION['user']['role']) ?>
                    </p>
                    <a class="button" href="/handlers/logout.handler.php">Logout</a>
                <?php else: ?>
                    <a class="button" href="/pages/Login/index.php">Login</a>
                    <a class="button" href="/pages/SignUp/index.php">Sign Up</a>
                <?php endif; ?>
                <div style="margin-top:2rem;">
                    <a class="button" href="/pages/Shop/index.php">Shop Now</a>
                </div>
            </section>
        </main>
        <?php include BASE_PATH . '/components/footer.component.php'; ?>
    </body>

</html>
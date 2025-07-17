<?php
require_once __DIR__ . '/../../bootstrap.php';
session_start();
include BASE_PATH . '/components/navbar.component.php';
?>
<!DOCTYPE html>
<html>

    <head>
        <title>About | SINthesize Corp.</title>
        <link rel="stylesheet" href="/assets/css/cyberpunk.css">
        <link rel="stylesheet" href="/pages/About/assets/css/about.css">
    </head>

    <body>
        <main>
            <section class="card">
                <h2>About SINthesize Corp.</h2>
                <p>
                    SINthesize Corp. is the leading innovator in cybernetic body augmentation and energy solutions.
                    Our mission is to empower the next generation of humanity with cutting-edge technology,
                    blending the organic and the synthetic for a brighter, more electrifying future.
                </p>
                <p>
                    <strong>Vision:</strong> To be the pulse of the cyberpunk world, energizing and enhancing lives
                    everywhere.
                </p>
            </section>
        </main>
        <?php include BASE_PATH . '/components/footer.component.php'; ?>
    </body>

</html>
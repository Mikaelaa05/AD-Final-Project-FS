<?php
require_once __DIR__ . '/../../bootstrap.php';
session_start();
include BASE_PATH . '/components/navbar.component.php';
?>
<!DOCTYPE html>
<html>

    <head>
        <title>Contact | SINthesize Corp.</title>
        <link rel="stylesheet" href="/assets/css/cyberpunk.css">
    </head>

    <body>
        <main>
            <section class="card">
                <h2>Contact Us</h2>
                <form method="post" action="">
                    <input name="name" placeholder="Your Name" required>
                    <input name="email" type="email" placeholder="Your Email" required>
                    <textarea name="message" placeholder="Your Message" required></textarea>
                    <button type="submit" class="button">Send</button>
                </form>
                <p>Email: <a href="mailto:info@sinthesize.com" style="color:#0fffc3;">info@sinthesize.com</a></p>
            </section>
        </main>
        <?php include BASE_PATH . '/components/footer.component.php'; ?>
    </body>

</html>
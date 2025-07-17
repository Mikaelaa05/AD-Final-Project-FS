<?php
require_once __DIR__ . '/../../bootstrap.php';
require_once BASE_PATH . '/utils/envSetter.util.php';
require_once BASE_PATH . '/utils/product.util.php';

session_start();

try {
    $host = $typeConfig['pgHost'];
    $port = $typeConfig['pgPort'];
    $username = $typeConfig['pgUser'];
    $password = $typeConfig['pgPass'];
    $dbname = $typeConfig['pgDb'];
    $dsn = "pgsql:host={$host};port={$port};dbname={$dbname}";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    $products = getAllProducts($pdo, true);
} catch (Throwable $e) {
    echo "<pre style='color:#ff00ea;background:#181b2a;padding:1rem;'>Error: " . htmlspecialchars($e->getMessage()) . "</pre>";
    exit;
}

include BASE_PATH . '/components/navbar.component.php';
?>
<!DOCTYPE html>
<html>

    <head>
        <title>Products | SINthesize Corp.</title>
        <link rel="stylesheet" href="/assets/css/cyberpunk.css">
    </head>

    <body>
        <main>
            <section>
                <h2 style="text-align:center;">Our Products</h2>
                <div class="products-grid" style="display:flex; flex-wrap:wrap; gap:2rem;">
                    <?php foreach ($products as $product): ?>
                        <div class="card" style="width:300px;">
                            <img src="<?= htmlspecialchars($product['image']) ?>"
                                alt="<?= htmlspecialchars($product['name']) ?>" style="width:100%;border-radius:8px;">
                            <h3><?= htmlspecialchars($product['name']) ?></h3>
                            <p><?= htmlspecialchars($product['description']) ?></p>
                            <p><strong>₱<?= number_format($product['price'], 2) ?></strong></p>
                            <p>Stock: <?= $product['stock'] ?></p>
                            <?php if (isset($_SESSION['user'])): ?>
                                <a class="button" href="/pages/Shop/index.php?add=<?= $product['id'] ?>">Buy</a>
                            <?php else: ?>
                                <a class="button" href="/pages/Login/index.php"
                                    onclick="alert('Please login or create an account to buy products.'); return false;">Buy</a>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </main>
        <?php include BASE_PATH . '/components/footer.component.php'; ?>
    </body>

</html>
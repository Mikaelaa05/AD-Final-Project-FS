<?php
require_once __DIR__ . '/../../bootstrap.php';
require_once BASE_PATH . '/utils/envSetter.util.php';
require_once BASE_PATH . '/utils/product.util.php';

session_start();

// --- Restrict access if not logged in ---
if (!isset($_SESSION['user'])) {
    include BASE_PATH . '/components/navbar.component.php';
    ?>
    <!DOCTYPE html>
    <html>

        <head>
            <title>Shop | SINthesize Corp.</title>
            <link rel="stylesheet" href="/assets/css/cyberpunk.css">
        </head>

        <body>
            <main>
                <section class="card" style="max-width:500px;margin:2rem auto;text-align:center;">
                    <h2>Access Denied</h2>
                    <p>You must <a href="/pages/Login/index.php">login</a> or <a href="/pages/SignUp/index.php">create an
                            account</a> to access the Shop.</p>
                </section>
            </main>
            <?php include BASE_PATH . '/components/footer.component.php'; ?>
        </body>

    </html>
    <?php
    exit;
}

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
    // echo "<pre style='color:#ff00ea;background:#181b2a;padding:1rem;'>Error: " . htmlspecialchars($e->getMessage()) . "</pre>";
    echo "<pre style='color:#ff00ea;background:#181b2a;padding:1rem;'>An error occurred. Please try again later.</pre>";
    // Optionally log $e->getMessage() to a file for admins
    exit;
}

// --- Cart logic ---
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'], $_POST['quantity'])) {
    $productId = $_POST['product_id'];
    $quantity = max(1, intval($_POST['quantity']));

    // Find product by ID
    $product = null;
    foreach ($products as $p) {
        if ($p['id'] == $productId) {
            $product = $p;
            break;
        }
    }

    if ($product && $quantity <= $product['stock']) {
        // Check if already in cart
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $productId) {
                $item['quantity'] += $quantity;
                $found = true;
                break;
            }
        }
        unset($item);
        if (!$found) {
            $_SESSION['cart'][] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'quantity' => $quantity,
                'image' => $product['image'] // <-- Add image to cart item!
            ];
        }
        $message = "Added to cart!";
    } else {
        $message = "Invalid product or quantity.";
    }
}

include BASE_PATH . '/components/navbar.component.php';
?>
<!DOCTYPE html>
<html>

    <head>
        <title>Shop | SINthesize Corp.</title>
        <link rel="stylesheet" href="/assets/css/cyberpunk.css">
    </head>

    <body>
        <main>
            <section>
                <h2 style="text-align:center;">Shop</h2>
                <?php if (isset($message)): ?>
                    <p style="color:#0fffc3; text-align:center;"><?= htmlspecialchars($message) ?></p>
                <?php endif; ?>
                <div class="shop-grid" style="display:flex; flex-wrap:wrap; gap:2rem;">
                    <?php foreach ($products as $product): ?>
                        <div class="card" style="width:300px;">
                            <img src="<?= htmlspecialchars($product['image']) ?>"
                                alt="<?= htmlspecialchars($product['name']) ?>" style="width:100%;border-radius:8px;">
                            <h3><?= htmlspecialchars($product['name']) ?></h3>
                            <p><?= htmlspecialchars($product['description']) ?></p>
                            <p><strong>₱<?= number_format($product['price'], 2) ?></strong></p>
                            <form method="post" action="">
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                <input type="number" name="quantity" min="1" max="<?= $product['stock'] ?>" value="1"
                                    required>
                                <button type="submit" class="button">Add to Cart</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div style="margin-top:2rem;text-align:center;">
                    <a class="button" href="/pages/Checkout/index.php">Go to Checkout</a>
                </div>
            </section>
        </main>
        <?php include BASE_PATH . '/components/footer.component.php'; ?>
    </body>

</html>
<?php
require_once __DIR__ . '/../../bootstrap.php';
require_once BASE_PATH . '/utils/envSetter.util.php';
session_start();

// --- Restrict access if not logged in ---
if (!isset($_SESSION['user'])) {
    include BASE_PATH . '/components/navbar.component.php';
    ?>
    <!DOCTYPE html>
    <html>

        <head>
            <title>Checkout | SINthesize Corp.</title>
            <link rel="stylesheet" href="/assets/css/cyberpunk.css">
            <link rel="stylesheet" href="/pages/Checkout/assets/css/checkout.css">
        </head>

        <body>
            <main>
                <section class="card" style="max-width:500px;margin:2rem auto;text-align:center;">
                    <h2>Access Denied</h2>
                    <p>You must <a href="/pages/Login/index.php">login</a> or <a href="/pages/SignUp/index.php">create an
                            account</a> to access Checkout.</p>
                </section>
            </main>
            <?php include BASE_PATH . '/components/footer.component.php'; ?>
        </body>

    </html>
    <?php
    exit;
}

// Load cart items from session
$cart = $_SESSION['cart'] ?? [];
$errors = [];
$success = '';

// Remove single item from cart
if (isset($_GET['remove'])) {
    $removeId = $_GET['remove'];
    $_SESSION['cart'] = array_values(array_filter($cart, function ($item) use ($removeId) {
        return $item['id'] != $removeId;
    }));
    header("Location: /pages/Checkout/index.php");
    exit;
}

// Remove all items from cart
if (isset($_GET['remove_all'])) {
    $_SESSION['cart'] = [];
    header("Location: /pages/Checkout/index.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $zip = trim($_POST['zip'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if (!$name || !$address || !$city || !$zip || !$phone) {
        $errors[] = "All fields are required.";
    } elseif (empty($cart)) {
        $errors[] = "Your cart is empty.";
    } else {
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

            $userId = $_SESSION['user']['id'] ?? null;

            $pdo->beginTransaction();

            $stmtOrder = $pdo->prepare("
                INSERT INTO orders (
                    user_id, product_id, quantity, order_time,
                    name, address, city, zip, phone
                ) VALUES (
                    :user_id, :product_id, :quantity, CURRENT_TIMESTAMP,
                    :name, :address, :city, :zip, :phone
                )
            ");

            $stmtStock = $pdo->prepare("
                UPDATE products
                SET stock = stock - :quantity
                WHERE id = :product_id AND stock >= :quantity
            ");

            foreach ($cart as $item) {
                // Deduct stock first, only if enough stock
                $stmtStock->execute([
                    ':product_id' => $item['id'],
                    ':quantity' => $item['quantity']
                ]);
                if ($stmtStock->rowCount() === 0) {
                    throw new Exception("Not enough stock for {$item['name']}.");
                }

                // Record order
                $stmtOrder->execute([
                    ':user_id' => $userId,
                    ':product_id' => $item['id'],
                    ':quantity' => $item['quantity'],
                    ':name' => $name,
                    ':address' => $address,
                    ':city' => $city,
                    ':zip' => $zip,
                    ':phone' => $phone
                ]);
            }

            $pdo->commit();
            $_SESSION['cart'] = [];
            $success = "Order placed! Thank you for shopping with us.";
        } catch (Throwable $e) {
            if ($pdo && $pdo->inTransaction())
                $pdo->rollBack();
            // Hide error details from users
            $errors[] = "Order could not be saved. Please try again later.";
            // Optionally log $e->getMessage() to a file for admins
        }
    }
}
?>
<!DOCTYPE html>
<html>

    <head>
        <title>Checkout | SINthesize Corp.</title>
        <link rel="stylesheet" href="/assets/css/cyberpunk.css">
        <link rel="stylesheet" href="/pages/Checkout/assets/css/checkout.css">
    </head>

    <body>
        <?php include BASE_PATH . '/components/navbar.component.php'; ?>
        <main>
            <section class="card" style="max-width:500px;margin:2rem auto;">
                <h2>Checkout</h2>
                <?php if ($success): ?>
                    <p style="color:#0fffc3;">
                        <?= $success ?>
                    </p>
                <?php else: ?>
                    <?php if ($errors): ?>
                        <ul style="color:#ff00ea;">
                            <?php foreach ($errors as $e): ?>
                                <li><?= htmlspecialchars($e) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                    <form method="POST">
                        <input name="name" placeholder="Full Name" required>
                        <input name="address" placeholder="Address" required>
                        <input name="city" placeholder="City" required>
                        <input name="zip" placeholder="ZIP Code" required>
                        <input name="phone" placeholder="Phone Number" required>
                        <button type="submit" class="button">Place Order</button>
                    </form>
                <?php endif; ?>
            </section>
            <section class="card" style="max-width:500px;margin:2rem auto;">
                <h3>Your Cart</h3>
                <?php if (empty($cart)): ?>
                    <p>Your cart is empty.</p>
                <?php else: ?>
                    <ul class="cart-list">
                        <?php foreach ($cart as $item): ?>
                            <li class="cart-item">
                                <div class="cart-item-details">
                                    <?= htmlspecialchars($item['name']) ?> x
                                    <?= $item['quantity'] ?> —
                                    ₱<?= number_format($item['price'] * $item['quantity'], 2) ?>
                                    <?php if (!empty($item['image'])): ?>
                                        <img src="<?= htmlspecialchars($item['image']) ?>"
                                            alt="<?= htmlspecialchars($item['name']) ?>" class="cart-item-img">
                                    <?php endif; ?>
                                </div>
                                <a href="?remove=<?= urlencode($item['id']) ?>" title="Remove from cart">
                                    <button class="cart-remove-btn" aria-label="Remove">&times;</button>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div style="margin-top:1rem;">
                        <a href="?remove_all=1" class="button" style="background:#ff00ea;color:#fff;">Remove All</a>
                    </div>
                <?php endif; ?>
            </section>
        </main>
        <?php include BASE_PATH . '/components/footer.component.php'; ?>
    </body>

</html>
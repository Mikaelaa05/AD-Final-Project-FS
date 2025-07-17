<?php
require_once __DIR__ . '/../../bootstrap.php';
require_once BASE_PATH . '/utils/envSetter.util.php';
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: /');
    exit;
}

$host = $typeConfig['pgHost'];
$port = $typeConfig['pgPort'];
$username = $typeConfig['pgUser'];
$password = $typeConfig['pgPass'];
$dbname = $typeConfig['pgDb'];
$dsn = "pgsql:host={$host};port={$port};dbname={$dbname}";
try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
} catch (Throwable $e) {
    // Hide error details from users
    die('<pre style="color:#ff00ea;background:#181b2a;padding:1rem;">An error occurred. Please try again later.</pre>');
    // Optionally log $e->getMessage() to a file for admins
}

$message = '';
$error = '';

// Handle admin actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Add stock
        if (isset($_POST['add_stock'])) {
            $id = $_POST['product_id'];
            $amount = max(1, intval($_POST['amount']));
            $stmt = $pdo->prepare("UPDATE products SET stock = stock + :amount WHERE id = :id");
            $stmt->execute([':amount' => $amount, ':id' => $id]);
            $message = "Stock added!";
        }
        // Deduct stock
        if (isset($_POST['deduct_stock'])) {
            $id = $_POST['product_id'];
            $amount = max(1, intval($_POST['amount']));
            $stmt = $pdo->prepare("UPDATE products SET stock = GREATEST(stock - :amount, 0) WHERE id = :id");
            $stmt->execute([':amount' => $amount, ':id' => $id]);
            $message = "Stock deducted!";
        }
        // Decline order
        if (isset($_POST['decline_order'])) {
            $orderId = $_POST['order_id'];
            // Get order details
            $order = $pdo->query("SELECT * FROM orders WHERE id = '$orderId'")->fetch(PDO::FETCH_ASSOC);
            if ($order) {
                // Restore stock
                $stmt = $pdo->prepare("UPDATE products SET stock = stock + :qty WHERE id = :pid");
                $stmt->execute([':qty' => $order['quantity'], ':pid' => $order['product_id']]);
                // Delete order
                $pdo->prepare("DELETE FROM orders WHERE id = :id")->execute([':id' => $orderId]);
                $message = "Order declined and stock restored!";
            } else {
                $error = "Order not found.";
            }
        }
        // Remove product
        if (isset($_POST['remove_product'])) {
            $id = $_POST['product_id'];
            $pdo->prepare("DELETE FROM products WHERE id = :id")->execute([':id' => $id]);
            $message = "Product removed!";
        }
        // Add new product
        if (isset($_POST['add_product'])) {
            $name = $_POST['name'];
            $type = $_POST['type'];
            $desc = $_POST['description'];
            $price = floatval($_POST['price']);
            $stock = intval($_POST['stock']);

            // Handle image upload or URL
            $image = '';
            if (!empty($_FILES['image_file']['name'])) {
                $targetDir = BASE_PATH . '/assets/img/';
                $fileName = uniqid('product_', true) . '_' . basename($_FILES['image_file']['name']);
                $targetFile = $targetDir . $fileName;
                $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
                $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

                if (in_array($imageFileType, $allowedTypes) && $_FILES['image_file']['size'] <= 2 * 1024 * 1024) {
                    if (move_uploaded_file($_FILES['image_file']['tmp_name'], $targetFile)) {
                        $image = '/assets/img/' . $fileName;
                    } else {
                        $error = "Image upload failed (Max 2 mb).";
                    }
                } else {
                    $error = "Invalid image file (must be jpg, png, gif, webp).";
                }
            } elseif (!empty($_POST['image_url'])) {
                $image = $_POST['image_url'];
            } else {
                $image = '/assets/img/default.png'; // fallback image
            }

            if (empty($error)) {
                $stmt = $pdo->prepare("INSERT INTO products (name, type, description, price, stock, is_listed, image) VALUES (:name, :type, :desc, :price, :stock, true, :image)");
                $stmt->execute([
                    ':name' => $name,
                    ':type' => $type,
                    ':desc' => $desc,
                    ':price' => $price,
                    ':stock' => $stock,
                    ':image' => $image
                ]);
                $message = "Product added!";
            }
        }
        // Mark as sold out
        if (isset($_POST['sold_out'])) {
            $id = $_POST['product_id'];
            $pdo->prepare("UPDATE products SET stock = 0 WHERE id = :id")->execute([':id' => $id]);
            $message = "Product marked as Sold Out!";
        }
        // Unlist product
        if (isset($_POST['unlist_product'])) {
            $id = $_POST['product_id'];
            $pdo->prepare("UPDATE products SET is_listed = false WHERE id = :id")->execute([':id' => $id]);
            $message = "Product unlisted!";
        }
        // Relist product
        if (isset($_POST['relist_product'])) {
            $id = $_POST['product_id'];
            $pdo->prepare("UPDATE products SET is_listed = true WHERE id = :id")->execute([':id' => $id]);
            $message = "Product relisted!";
        }
        // Delete user
        if (isset($_POST['delete_user'])) {
            $uid = $_POST['user_id'];
            $pdo->prepare("DELETE FROM users WHERE id = :id")->execute([':id' => $uid]);
            $message = "User deleted!";
        }
    } catch (Throwable $e) {
        // Hide error details from users
        $error = "Action could not be completed. Please try again later.";
        // Optionally log $e->getMessage() to a file for admins
    }
}

// Fetch products, orders, users
try {
    $products = $pdo->query("SELECT * FROM products ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
    $orders = $pdo->query("SELECT o.*, p.name AS product_name FROM orders o LEFT JOIN products p ON o.product_id = p.id ORDER BY o.order_time DESC")->fetchAll(PDO::FETCH_ASSOC);
    $users = $pdo->query("SELECT * FROM users WHERE role != 'admin' ORDER BY username")->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    die('<pre style="color:#ff00ea;background:#181b2a;padding:1rem;">An error occurred. Please try again later.</pre>');
    // Optionally log $e->getMessage() to a file for admins
}

include BASE_PATH . '/components/navbar.component.php';
?>
<!DOCTYPE html>
<html>

    <head>
        <title>Admin Dashboard | SINthesize Corp.</title>
        <link rel="stylesheet" href="/assets/css/cyberpunk.css">
        <link rel="stylesheet" href="/pages/Admin/assets/css/admin.css">
    </head>

    <body>
        <main class="admin-dashboard">
            <section class="card">
                <h2>Admin Dashboard</h2>
                <?php if ($message): ?>
                    <p style="color:#0fffc3;"><?= htmlspecialchars($message) ?></p>
                <?php endif; ?>
                <?php if ($error): ?>
                    <p style="color:#ff00ea;"><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>

                <h3>Products</h3>
                <table class="admin-table" style="margin-bottom:2rem;">
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Listed</th>
                        <th>Actions</th>
                    </tr>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['name']) ?></td>
                            <td><?= htmlspecialchars($p['type']) ?></td>
                            <td>₱<?= number_format($p['price'], 2) ?></td>
                            <td><?= $p['stock'] ?></td>
                            <td><?= $p['is_listed'] ? 'Yes' : 'No' ?></td>
                            <td>
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                    <input type="number" name="amount" min="1" value="1" style="width:60px;">
                                    <button name="add_stock" class="button" type="submit">Add Stock</button>
                                    <button name="deduct_stock" class="button" type="submit">Deduct Stock</button>
                                    <button name="sold_out" class="button" type="submit">Sold Out</button>
                                    <?php if ($p['is_listed']): ?>
                                        <button name="unlist_product" class="button" type="submit">Unlist</button>
                                    <?php else: ?>
                                        <button name="relist_product" class="button" type="submit">Relist</button>
                                    <?php endif; ?>
                                    <button name="remove_product" class="button" type="submit"
                                        onclick="return confirm('Remove product?')">Remove</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>

                <h3>Add New Product</h3>
                <form method="post" enctype="multipart/form-data" style="margin-bottom:2rem;">
                    <input name="name" placeholder="Name" required>
                    <input name="type" placeholder="Type (energy/augmentation)" required>
                    <input name="description" placeholder="Description" required>
                    <input name="price" type="number" step="0.01" placeholder="Price" required>
                    <input name="stock" type="number" min="0" placeholder="Stock" required>
                    <input name="image_url" placeholder="Image URL (optional)">
                    <input name="image_file" type="file" accept="image/*">
                    <button name="add_product" class="button" type="submit">Add Product</button>
                </form>

                <h3>Orders</h3>
                <table class="admin-table" style="margin-bottom:2rem;">
                    <tr>
                        <th>Order ID</th>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Name</th>
                        <th>Address</th>
                        <th>Phone</th>
                        <th>Time</th>
                        <th>Actions</th>
                    </tr>
                    <?php foreach ($orders as $o): ?>
                        <tr>
                            <td><?= $o['id'] ?></td>
                            <td><?= htmlspecialchars($o['product_name']) ?></td>
                            <td><?= $o['quantity'] ?></td>
                            <td><?= htmlspecialchars($o['name']) ?></td>
                            <td><?= htmlspecialchars($o['address']) ?>, <?= htmlspecialchars($o['city']) ?>,
                                <?= htmlspecialchars($o['zip']) ?>
                            </td>
                            <td><?= htmlspecialchars($o['phone']) ?></td>
                            <td><?= $o['order_time'] ?></td>
                            <td>
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                    <button name="decline_order" class="button" type="submit"
                                        onclick="return confirm('Decline order and restore stock?')">Decline</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>

                <h3>Customer Accounts</h3>
                <table class="admin-table">
                    <tr>
                        <th>Username</th>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td><?= htmlspecialchars($u['username']) ?></td>
                            <td><?= htmlspecialchars($u['first_name'] . ' ' . $u['last_name']) ?></td>
                            <td><?= htmlspecialchars($u['role']) ?></td>
                            <td>
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                    <button name="delete_user" class="button" type="submit"
                                        onclick="return confirm('Delete user?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </section>
            </mai>
            <?php include BASE_PATH . '/components/footer.component.php'; ?>
    </body>

</html>
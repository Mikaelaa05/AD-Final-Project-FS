<header>
    <h1 style="font-family: 'Orbitron', sans-serif; letter-spacing: 2px;">
        <span style="color:#0fffc3;">SIN</span>thesize <span style="color:#ff00ea;">Corp.</span>
    </h1>
    <nav>
        <a href="/">Home</a>
        <a href="/pages/About/index.php">About</a>
        <a href="/pages/Products/index.php">Products</a>
        <a href="/pages/Shop/index.php">Shop</a>
        <a href="/pages/Checkout/index.php">Checkout</a>
        <a href="/pages/Contact/index.php">Contact</a>
        <?php if (isset($_SESSION['user'])): ?>
            <a href="/handlers/logout.handler.php">Logout</a>
            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                <a href="/pages/Admin/index.php">Admin</a>
            <?php endif; ?>
        <?php else: ?>
            <a href="/pages/Login/index.php">Login</a>
            <a href="/pages/SignUp/index.php">Sign Up</a>
        <?php endif; ?>
    </nav>
</header>
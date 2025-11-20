<?php
// Start session for user + cart count
// session_start();

$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
$username = isset($_SESSION['username']) ? $_SESSION['username'] : null;
?>

<nav class="navbar">
    <div class="nav-left">
        <a href="index.php" class="logo">
            <img src="./images/foodielogo.png" alt="Food Logo">
        </a>

        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="menu.php">Menu</a></li>
            <li><a href="offers.php">Offers</a></li>
            <li><a href="orders.php">Your Orders</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </div>

    <div class="nav-right">
        <a href="cart.php" class="cart-btn">
            <i class="fa fa-cart-plus"></i>
            <span class="cart-count"><?= $cart_count ?></span>
        </a>

        <div class="user-menu">
            <i class="fa fa-user-circle user-icon"></i>
            
            <div class="dropdown">
                <?php if ($username): ?>
                    <p>Hello, <strong><?= $username ?></strong></p>
                    <a href="account.php">My Account</a>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                <?php endif; ?>
            </div>
        </div>

        <i class="fa fa-bars menu-toggle" id="mobile-menu-toggle"></i>
    </div>
</nav>

<!-- MOBILE MENU -->
<div class="mobile-nav" id="mobile-nav">
    <a href="index.php">Home</a>
    <a href="menu.php">Menu</a>
    <a href="offers.php">Offers</a>
    <a href="orders.php">Your Orders</a>
    <a href="contact.php">Contact</a>
    
    <?php if ($username): ?>
        <a href="account.php">My Account</a>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    <?php endif; ?>

    <a href="cart.php">Cart (<?= $cart_count ?>)</a>
</div>

<style>
/* ------- NAVBAR CSS ------- */

.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 20px;
    background: #fff;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.logo img {
    width: 120px;
}

.nav-links {
    display: flex;
    gap: 22px;
    list-style: none;
}

.nav-links a {
    text-decoration: none;
    color: #222;
    font-size: 16px;
    font-weight: 500;
}

.cart-btn {
    position: relative;
    margin-right: 15px;
    font-size: 20px;
    color: #333;
}

.cart-count {
    background: red;
    color: #fff;
    padding: 2px 6px;
    border-radius: 50%;
    font-size: 12px;
    position: absolute;
    top: -8px;
    right: -10px;
}

.user-menu {
    position: relative;
    cursor: pointer;
}

.user-icon {
    font-size: 22px;
}

.dropdown {
    display: none;
    position: absolute;
    background: #fff;
    top: 30px;
    right: 0;
    width: 150px;
    border-radius: 6px;
    padding: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.user-menu:hover .dropdown {
    display: block;
}

.menu-toggle {
    font-size: 26px;
    display: none;
    cursor: pointer;
}

.mobile-nav {
    display: none;
    flex-direction: column;
    background: #fff;
    width: 100%;
    padding: 15px;
}

.mobile-nav a {
    text-decoration: none;
    padding: 10px 0;
    font-size: 18px;
    color: #333;
}

/* MOBILE */
@media(max-width: 768px) {
    .nav-links {
        display: none;
    }

    .menu-toggle {
        display: block;
    }
}
</style>

<script>
document.getElementById("mobile-menu-toggle").onclick = function () {
    var menu = document.getElementById("mobile-nav");
    menu.style.display = menu.style.display === "flex" ? "none" : "flex";
};
</script>

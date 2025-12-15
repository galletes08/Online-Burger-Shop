<?php
// ensure session available


// loa   config (keeps your original include style)
include(dirname(__DIR__, 2) . '/config/constants.php');

// cart count (you had this already)
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    $cart_count = count($_SESSION['cart']); // counts only unique products
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <!-- Important to make website responsive -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bite Right</title>

    <!-- Link CSS -->
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/responsive-user.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <style>
        /* Navbar Layout */
        .container {
            width: 80%;
            height: auto;
            margin: 0em auto;
            padding: 1em;
        }

        .navbar {
            font-family: sans-serif;
            background: #000000ff;
            padding: 0px 0px;
            width: 99%;
            margin: 0em auto;
        }

        .navbar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Left side: hamburger + logo */
        .left-side {
            display: flex;
            justify-content: start;
            align-items: center;
            gap: 15px;
        }

        .logo img {
            height: 50px;
        }

        /* Nav links */
        .nav-links {
            display: flex;
            gap: 40px;
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .nav-links li a {
            text-decoration: none;
            color: #ffffffff;
            font-size: 1.2em;
            font-weight: bold;
            transition: color 0.3s;
        }

        .nav-links li a:hover {
            color: #FFCC00;
        }

        /* Right side: links + icons */
        .nav-right {
            display: flex;
            align-items: center;
            gap: 50px;
        }

        .nav-icons {
            display: flex;
            gap: 15px;
            align-items: center;
            position: relative;
        }

        .nav-icons a {
            font-size: 1.3em;
            color: #c7b7a3;
            position: relative;
            transition: color 0.3s;
            text-decoration: none;
        }

        .nav-icons a:hover {
            color: #fff;
        }

        /* Dropdown user style */
        .user-menu {
            position: relative;
            display: inline-block;
        }

        .user-menu a#user-icon {
            color: #c7b7a3;
            text-decoration: none;
            font-size: 1.3em;
            padding: 6px;
            display: inline-block;
        }

        /* Dropdown box */
        .dropdown-user {
            display: none;
            position: absolute;
            top: 42px;
            right: 0;
            background: radial-gradient(circle, rgba(252, 246, 187, 1) 0%, rgba(255, 255, 255, 1) 100%);
            color: #333;
            min-width: 180px;
            box-shadow: 0px 6px 20px rgba(0, 0, 0, 0.2);
            border-radius: 12px;
            overflow: hidden;
            z-index: 1000;
            animation: fadeIn 0.3s ease;
        }

        .dropdown-user a {
            display: block;
            padding: 12px 18px;
            color: #3b2512;
            font-weight: 500;
            font-family: 'Poppins', sans-serif;
            text-decoration: none;
            transition: all 0.25s ease;
        }

        .dropdown-user a:hover {
            background: rgba(0, 0, 0, 1);
            padding-left: 22px;
        }

        /* Arrow on top of dropdown */
        .dropdown-user::before {
            content: "";
            position: absolute;
            top: -8px;
            right: 16px;
            width: 12px;
            height: 12px;
            background: linear-gradient(135deg, #fdfcfb 0%, #e2d1c3 100%);
            transform: rotate(45deg);
            box-shadow: -2px -2px 4px rgba(0, 0, 0, 0.05);
        }

        /* Show dropdown */
        .user-menu.open .dropdown-user {
            display: block;
        }

        /* show on hover (desktop) */
        .user-menu:hover .dropdown-user {
            display: block;
        }



        /* Cart badge */


        .cart-count {
            position: absolute;
            top: -8px;
            right: -10px;
            background: red;
            color: white;
            font-size: 12px;
            border-radius: 50%;
            padding: 2px 6px;
        }

        /* Hamburger (before logo) */
        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
        }

        .hamburger span {
            width: 25px;
            height: 3px;
            background: white;
        }

        /* Fullscreen Background */
        .logout-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        /* Popup Box */
        .logout-modal-content {
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            width: 320px;
            font-family: 'Poppins', sans-serif;
            animation: fadeIn 0.3s ease-in-out;
        }

        /* Title */
        .logout-modal-content h3 {
            color: #333333;
            margin: 0 0 5px 0;
            
        }

        /* Button */
        .logout-ok-btn {
            background: #000000;
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            margin-top: 10px;
            cursor: pointer;
            border: none;
            transition: 0.2s ease;
        }

        .logout-ok-btn:hover {
            background: #333333;
        }

        /* Fade-in animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }


        /* RESPONSIVE */
        @media (max-width: 900px) {
            .nav-links {
                display: none;
                position: absolute;
                top: 60px;
                left: 0;
                width: 220px;
                flex-direction: column;
                align-items: center;
                background: #000000ff;
                padding: 15px 0;
                border-radius: 0 0 8px 0;
                z-index: 100;
            }

            .nav-links.active {
                display: flex;
                animation: slideDown 0.3s ease-in-out;
            }

            .nav-links li {
                width: 100%;
            }

            .nav-links li a {
                display: block;
                padding: 12px 20px;
                text-align: center;
                /* centers the text */
                color: #ffffffff;
            }

            .hamburger {
                display: flex;
            }

            .nav-icons a {
                font-size: 1.7em;
            }

            /* keep dropdown user inside view on mobile */
            .dropdown-user {
                right: -10px;
                top: 48px;
                min-width: 140px;
            }
        }

        /* Slide-down animation */
        @keyframes slideDown {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <section class="navbar" id="home">
        <div class="container">

            <!-- Left side: Hamburger THEN Logo -->
            <div class="left-side">
                <!-- Hamburger -->
                <div class="hamburger" onclick="toggleMenu()">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>

                <!-- Logo -->
                <div class="logo">
                    <a href="<?php echo SITEURL ?>users/index.php" title="Logo">
                        <img src="../images/bite-right-logo.png" alt="Sip&Snip Logo">
                    </a>
                </div>
            </div>

            <!-- Right side: nav-links + icons -->
            <div class="nav-right">
                <!-- Menu Links -->
                <ul class="nav-links">
                    <li><a href="<?php echo SITEURL; ?>users/index.php">Home</a></li>
                    <li><a href="<?php echo SITEURL; ?>users/deals.php">Deals</a></li>
                    <li><a href="<?php echo SITEURL; ?>users/menu.php">Menu</a></li>
                    <?php
                    if (isset($_SESSION['user_id'])) {
                        ?>
                        <li>
                            <a href="<?php echo SITEURL; ?>users/order.php">Orders</a>
                        </li>
                        <?php
                    }
                    ?>
                    <li><a href="<?php echo SITEURL; ?>users/about-us.php">About Us</a></li>
                </ul>

                <!-- Icons -->
                <div class="nav-icons">
                    <a href="<?php echo SITEURL; ?>users/cart.php" class="cart" aria-label="Cart">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count" id="cart-count"><?php echo $cart_count; ?></span>
                    </a>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <!-- user menu wrapper -->
                        <div class="user-menu" id="user-menu">
                            <a href="#" id="user-icon" aria-haspopup="true" aria-expanded="false" title="Account">
                                <i class="fas fa-user"></i>
                            </a>

                            <div class="dropdown-user" role="menu" aria-labelledby="user-icon">
                                <a href="<?php echo SITEURL; ?>users/profile.php">My Account</a>
                                <a href="<?php echo SITEURL; ?>users/partials-front/log-out.php">Logout</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="<?php echo SITEURL; ?>users/user-login.php" aria-label="Login"><i
                                class="fas fa-user"></i></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
     <?php if (isset($_SESSION['logout_success'])): ?>
            <div id="logout-modal" class="logout-modal">
                <div class="logout-modal-content">
                    <h3>Logout Successful</h3>
                    <p>You have been logged out safely.</p>
                    <button onclick="closeLogoutModal()" class="logout-ok-btn">OK</button>
                </div>
            </div>

            <?php unset($_SESSION['logout_success']); ?>
        <?php endif; ?>


</body>
<!-- Script -->
<script>
    function toggleMenu() {
        const navLinks = document.querySelector(".nav-links");
        if (navLinks) navLinks.classList.toggle("active");
    }

    function updateCartCount() {
        fetch("<?php echo SITEURL; ?>users/get_cart_count.php")
            .then(response => response.text())
            .then(count => {
                const el = document.getElementById("cart-count");
                if (el) el.innerText = count.trim();
            })
            .catch(error => console.error("Error fetching cart count:", error));
    }

    updateCartCount();
    setInterval(updateCartCount, 5000);

    // User dropdown: safe & mobile-friendly
    document.addEventListener("DOMContentLoaded", function () {
        const userMenu = document.querySelector('.user-menu');
        if (!userMenu) return; // no logged-in user

        const userIcon = document.getElementById('user-icon');

        // toggle dropdown on click (for mobile / touch)
        userIcon.addEventListener('click', function (e) {
            e.preventDefault();
            userMenu.classList.toggle('open');
            const expanded = userMenu.classList.contains('open');
            userIcon.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        });

        // close when clicking outside
        document.addEventListener('click', function (e) {
            if (!userMenu.contains(e.target)) {
                userMenu.classList.remove('open');
                userIcon.setAttribute('aria-expanded', 'false');
            }
        });

        // optionally close on ESC
        document.addEventListener('keydown', function (e) {
            if (e.key === "Escape") {
                userMenu.classList.remove('open');
                userIcon.setAttribute('aria-expanded', 'false');
            }
        });
    });

    function closeLogoutModal() {
        document.getElementById('logout-modal').style.display = 'none';
    }
</script>

</html>
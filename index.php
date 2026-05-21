<?php
session_start();

// Simulated Database in Sessions for local showcase
if (!isset($_SESSION['eco_users_db'])) {
    $_SESSION['eco_users_db'] = [];
}

// Clothing pool for the Eco Bundle
$clothing_pool = [
    ['name' => 'Organic Cotton Tee', 'category' => 'Premium', 'desc' => '100% organic cotton, breathable and soft.'],
    ['name' => 'Hemp Cargo Pants', 'category' => 'Premium', 'desc' => 'Durable, eco-friendly hemp fabric.'],
    ['name' => 'Bamboo Fiber Socks', 'category' => 'Standard', 'desc' => 'Naturally antibacterial and ultra-soft.'],
    ['name' => 'Recycled Wool Sweater', 'category' => 'Premium', 'desc' => 'Warmth without the environmental footprint.'],
    ['name' => 'Linen Summer Shirt', 'category' => 'Premium', 'desc' => 'Lightweight natural linen for hot days.'],
    ['name' => 'Upcycled Denim Jacket', 'category' => 'Exclusive', 'desc' => 'Vintage denim, reworked for modern style.'],
    ['name' => 'Vegan Leather Belt', 'category' => 'Standard', 'desc' => 'Cruelty-free, durable daily accessory.'],
    ['name' => 'Eco-Fleece Hoodie', 'category' => 'Premium', 'desc' => 'Made from recycled plastic bottles.'],
    ['name' => 'Organic Canvas Tote', 'category' => 'Standard', 'desc' => 'Reusable daily shopping bag.'],
    ['name' => 'Cork Sole Sneakers', 'category' => 'Exclusive', 'desc' => 'Sustainable footwear with natural cork.']
];

$auth_message = '';
$unboxed_items = [];
$show_bundle_sequence = false;

// Handle Auth & Actions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Register
    if (isset($_POST['register'])) {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        if (array_key_exists($username, $_SESSION['eco_users_db'])) {
            $auth_message = "Account already exists. Please log in.";
        } else {
            $_SESSION['eco_users_db'][$username] = $password;
            $_SESSION['current_eco_user'] = $username;
            header("Location: index.php");
            exit;
        }
    }

    // Login
    if (isset($_POST['login'])) {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        if (isset($_SESSION['eco_users_db'][$username]) && $_SESSION['eco_users_db'][$username] === $password) {
            $_SESSION['current_eco_user'] = $username;
            header("Location: index.php");
            exit;
        } else {
            $auth_message = "Invalid credentials. Please try again.";
        }
    }

    // Purchase Bundle Action
    if (isset($_POST['buy_bundle']) && isset($_SESSION['current_eco_user'])) {
        shuffle($clothing_pool);
        $unboxed_items = array_slice($clothing_pool, 0, 6);
        $show_bundle_sequence = true;
    }
}

// Logout
if (isset($_GET['logout'])) {
    unset($_SESSION['current_eco_user']);
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoThreads | Sustainable Fashion</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <canvas id="natureCanvas"></canvas>

    <header class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">
                <span class="leaf-icon">🌿</span> EcoThreads
            </a>
            <div class="nav-actions">
                <?php if (isset($_SESSION['current_eco_user'])): ?>
                    <span class="user-greeting">Hello, <strong><?= htmlspecialchars($_SESSION['current_eco_user']) ?></strong></span>
                    <a href="index.php?logout=1" class="btn btn-outline">Log Out</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="content-container">
            <?php if (!isset($_SESSION['current_eco_user'])): ?>
                
                <div class="hero-section text-center">
                    <h1 class="fresh-title">Refresh Your Wardrobe.<br>Respect the Earth.</h1>
                    <p class="subtitle">Join our community and get access to exclusive sustainable clothing bundles.</p>
                    
                    <div class="auth-panel-wrapper clean-panel">
                        <?php if ($auth_message): ?>
                            <div class="auth-message">
                                <?= htmlspecialchars($auth_message) ?>
                            </div>
                        <?php endif; ?>

                        <div class="auth-forms-container">
                            <form method="POST" class="auth-form">
                                <h3>Sign In</h3>
                                <div class="form-group">
                                    <input type="text" name="username" placeholder="Username" required>
                                </div>
                                <div class="form-group">
                                    <input type="password" name="password" placeholder="Password" required>
                                </div>
                                <button type="submit" name="login" class="btn btn-primary">Login</button>
                            </form>
                            
                            <div class="divider"></div>

                            <form method="POST" class="auth-form">
                                <h3>Create Account</h3>
                                <div class="form-group">
                                    <input type="text" name="username" placeholder="Choose Username" required>
                                </div>
                                <div class="form-group">
                                    <input type="password" name="password" placeholder="Create Password" required>
                                </div>
                                <button type="submit" name="register" class="btn btn-secondary">Register</button>
                            </form>
                        </div>
                    </div>
                </div>

            <?php else: ?>
                
                <div class="hero-section text-center">
                    <h1 class="fresh-title">The Green Wardrobe Bundle</h1>
                    <p class="subtitle">Get a curated box of 6 random premium eco-friendly clothing items.</p>
                    
                    <div class="product-showcase clean-panel" id="bundleScene">
                        <div class="product-icon">
                            📦🌱
                        </div>
                        <h2>Surprise Eco Bundle</h2>
                        <p>100% Organic & Recycled Materials.</p>
                        
                        <div class="price-action">
                            <span class="price-tag">299 PLN</span>
                            <form method="POST" id="buyForm">
                                <button type="submit" name="buy_bundle" class="btn btn-primary btn-large pulse-green" id="buyBtn">Order Bundle Now</button>
                            </form>
                        </div>
                    </div>
                </div>

                <?php if ($show_bundle_sequence): ?>
                    <div class="results-overlay" id="resultsOverlay">
                        <div class="results-container">
                            <h2 class="results-title">Your Eco Wardrobe</h2>
                            <div class="items-grid" id="itemsGrid">
                                <?php foreach ($unboxed_items as $item): ?>
                                    <div class="item-card card-hidden <?= strtolower($item['category']) ?>">
                                        <div class="category-badge"><?= strtoupper($item['category']) ?></div>
                                        <h4><?= htmlspecialchars($item['name']) ?></h4>
                                        <p><?= htmlspecialchars($item['desc']) ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button class="btn btn-outline" id="closeResultsBtn">Continue Shopping</button>
                        </div>
                    </div>
                <?php endif; ?>
                
            <?php endif; ?>
        </div>
    </main>

    <script src="script.js"></script>
</body>
</html>
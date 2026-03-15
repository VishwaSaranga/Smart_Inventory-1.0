<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="/SmartInventory/assets/img/logo.ico" type="image/x-icon">
    <title>Horizon Retail PLC</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <!-- Custom Premium Styling -->
    <link rel="stylesheet" href="/SmartInventory/assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-glass mb-4">
        <div class="container">
            <a class="navbar-brand" href="/SmartInventory/home.php">
                <i class="ph-fill ph-boxes"></i>
                <span>Horizon</span> Retail
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#topNavBar">
                <i class="ph ph-list fs-2 text-dark"></i>
            </button>
            <div class="collapse navbar-collapse" id="topNavBar">
                <ul class="navbar-nav ms-auto gap-2 align-items-lg-center">
                    <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center gap-2" href="/SmartInventory/index.php">
                            <i class="ph-bold ph-squares-four fs-5"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center gap-2" href="/SmartInventory/products/add_product.php">
                            <i class="ph-bold ph-plus-circle fs-5"></i> Add Product
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center gap-2" href="/SmartInventory/orders/orders.php">
                            <i class="ph-bold ph-shopping-cart fs-5"></i> Manage Orders
                        </a>
                    </li>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'super_admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center gap-2" href="/SmartInventory/users/manage_users.php">
                            <i class="ph-bold ph-users fs-5"></i> Manage Users
                        </a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item dropdown ms-lg-3 mt-3 mt-lg-0">
                        <a class="nav-link p-0 d-flex align-items-center" href="#" id="userProfileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="d-flex justify-content-center align-items-center text-white fw-bold shadow-sm" style="width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, #4F46E5, #ec4899); cursor: pointer; transition: transform 0.2s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2 premium-card p-2" aria-labelledby="userProfileDropdown" style="min-width: 200px;">
                            <li class="px-3 py-2">
                                <span class="d-block text-dark fw-bold" style="font-size: 0.9rem;">Logged in as</span>
                                <span class="text-muted text-truncate d-block" style="font-size: 0.85rem; max-width: 170px;"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                            </li>
                            <li><hr class="dropdown-divider opacity-10"></li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 text-danger fw-bold rounded px-3 py-2" href="/SmartInventory/auth/logout.php" style="transition: background 0.2s;" onmouseover="this.classList.add('bg-light')" onmouseout="this.classList.remove('bg-light')">
                                    <i class="ph-bold ph-sign-out fs-5"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                    <?php else: ?>
                    <li class="nav-item ms-lg-2 mt-3 mt-lg-0">
                        <a class="btn-premium py-2 px-4 shadow-sm text-white" href="/SmartInventory/auth/login.php" style="font-size: 0.9rem;">Sign In</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container pb-5">

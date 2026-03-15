<?php
session_start();
require_once '../includes/db.php';

if (isset($_SESSION['user_id'])) {
    header("Location: /SmartInventory/index.php");
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $user['role'];
            header("Location: /SmartInventory/index.php");
            exit();
        } else {
            $error = 'Invalid password.';
        }
    } else {
        $error = 'Invalid username.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="/SmartInventory/assets/img/logo.ico" type="image/x-icon">
    <title>Login - Horizon Retail PLC</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <!-- Custom Premium Styling -->
    <link rel="stylesheet" href="/SmartInventory/assets/css/style.css">
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height: 100vh; background-color: var(--bg-color);">
    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5 col-xl-4">
                <div class="text-center mb-5">
                    <h1 class="navbar-brand justify-content-center fs-1 mb-2">
                        <a href="/SmartInventory/home.php" style="text-decoration: none; color: inherit;">
                        <i class="ph-fill ph-boxes text-primary"></i>
                        <span>Horizon</span> Retail
                        </a>
                    </h1>
                    <p class="text-muted fw-bold">SmartInventory System</p>
                </div>
                <div class="premium-card p-4 p-md-5">
                    <h4 class="fw-bold mb-4 text-center">Secure Login</h4>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger px-3 py-2 text-center" style="font-size: 0.9rem;">
                            <i class="ph-bold ph-warning-circle me-1"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-4">
                            <label for="username" class="form-label">Username</label>
                            <div class="position-relative">
                                <span class="position-absolute text-muted" style="left: 1rem; top: 0.8rem;">
                                    <i class="ph-bold ph-user"></i>
                                </span>
                                <input type="text" class="premium-form-control" style="padding-left: 2.5rem;" id="username" name="username" placeholder="Enter your username" required>
                            </div>
                        </div>
                        <div class="mb-5">
                            <label for="password" class="form-label">Password</label>
                            <div class="position-relative">
                                <span class="position-absolute text-muted" style="left: 1rem; top: 0.8rem;">
                                    <i class="ph-bold ph-lock-key"></i>
                                </span>
                                <input type="password" class="premium-form-control" style="padding-left: 2.5rem;" id="password" name="password" placeholder="••••••••" required>
                            </div>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn-premium d-flex align-items-center justify-content-center gap-2">
                                Login <i class="ph-bold ph-arrow-right"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

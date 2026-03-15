<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'super_admin') {
    header("Location: /SmartInventory/index.php");
    exit();
}

require_once '../includes/db.php';
$msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $role = $conn->real_escape_string($_POST['role']);

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $msg = "<div class='alert alert-danger px-3 py-2'><i class='ph-bold ph-warning-circle me-1'></i> User with this email already exists.</div>";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $email, $hashed_password, $role);
        
        if ($stmt->execute()) {
            $msg = "<div class='alert alert-success px-3 py-2 fw-bold text-success' style='background-color: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.2);'><i class='ph-bold ph-check-circle me-1'></i> User successfully created!</div>";
        } else {
            $msg = "<div class='alert alert-danger px-3 py-2'><i class='ph-bold ph-warning-circle me-1'></i> " . $conn->error . "</div>";
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="row justify-content-center mt-4">
    <div class="col-lg-6">
        <div class="mb-4">
            <a href="/SmartInventory/users/manage_users.php" class="text-muted text-decoration-none fw-bold d-inline-flex align-items-center gap-2"><i class="ph-bold ph-arrow-left"></i> Back to User Management</a>
        </div>
        <div class="premium-card">
            <div class="p-4 p-md-5">
                <h3 class="page-header-title mb-4">Add New User</h3>
                <p class="text-muted mb-4">Create a new authentication account. Users can manage products. Super Admins can add new users.</p>
                <?php echo $msg; ?>
                <form action="/SmartInventory/users/add_user.php" method="POST">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Email Address <span class="text-danger">*</span></label>
                        <div class="position-relative">
                            <span class="position-absolute text-muted" style="left: 1rem; top: 0.75rem;">
                                <i class="ph-bold ph-envelope-simple"></i>
                            </span>
                            <input type="email" name="email" class="premium-form-control" style="padding-left: 2.5rem;" required placeholder="employee@horizonretail.com">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                         <label class="form-label fw-bold">Password <span class="text-danger">*</span></label>
                         <div class="position-relative">
                            <span class="position-absolute text-muted" style="left: 1rem; top: 0.75rem;">
                                <i class="ph-bold ph-lock-key"></i>
                            </span>
                            <input type="password" name="password" class="premium-form-control" style="padding-left: 2.5rem;" required placeholder="••••••••">
                        </div>
                    </div>

                    <div class="mb-5">
                         <label class="form-label fw-bold">Role <span class="text-danger">*</span></label>
                         <div class="position-relative">
                            <span class="position-absolute text-muted" style="left: 1rem; top: 0.75rem;">
                                <i class="ph-bold ph-user-gear"></i>
                            </span>
                            <select name="role" class="premium-form-control form-select" style="padding-left: 2.5rem;" required>
                                <option value="user">Standard User</option>
                                <option value="super_admin">Super Admin</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="d-flex flex-column-reverse flex-md-row justify-content-between align-items-center gap-3">
                        <a href="/SmartInventory/users/manage_users.php" class="btn-premium-outline w-100 w-md-auto text-center">Cancel</a>
                        <button type="submit" class="btn-premium w-100 w-md-auto">Create Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

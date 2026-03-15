<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'super_admin') {
    header("Location: /SmartInventory/index.php");
    exit();
}

require_once '../includes/db.php';
$msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    if ($_POST['action'] == 'change_password') {
        $user_id_to_edit = intval($_POST['user_id']);
        $new_password = $_POST['new_password'];
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hashed_password, $user_id_to_edit);
        if ($stmt->execute()) {
            $msg = "<div class='alert alert-success px-3 py-2 fw-bold text-success' style='background-color: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.2);'><i class='ph-bold ph-check-circle me-1'></i> Password updated successfully!</div>";
        } else {
            $msg = "<div class='alert alert-danger px-3 py-2'><i class='ph-bold ph-warning-circle me-1'></i> Error updating password.</div>";
        }
    }
}

$result = $conn->query("SELECT id, username, role FROM users ORDER BY id DESC");
?>

<?php include '../includes/header.php'; ?>

<div class="row justify-content-center mt-3 mb-4 align-items-center">
    <div class="col-md-9">
        <h2 class="page-header-title">Manage Users</h2>
        <p class="page-header-subtitle mb-0">Control system access, update passwords, and manage accounts.</p>
    </div>
    <div class="col-md-3 text-md-end mt-4 mt-md-0">
        <a href="/SmartInventory/users/add_user.php" class="btn-premium d-inline-flex align-items-center gap-2">
            <i class="ph-bold ph-user-plus"></i> Add New User
        </a>
    </div>
</div>

<?php echo $msg; ?>

<div class="premium-table-wrapper mb-5">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-dark">
                <tr>
                    <th class="ps-4">ID</th>
                    <th>Email / Username</th>
                    <th>Role Level</th>
                    <th class="text-center pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($user = $result->fetch_assoc()): ?>
                <tr>
                    <td class="ps-4 text-muted fw-bold">#<?php echo $user['id']; ?></td>
                    <td>
                        <strong class="d-block text-dark fs-6"><?php echo htmlspecialchars($user['username']); ?></strong>
                    </td>
                    <td>
                        <?php if($user['role'] == 'super_admin'): ?>
                            <span class="premium-badge badge-success">Super Admin</span>
                        <?php else: ?>
                            <span class="premium-badge badge-danger" style="background-color: rgba(79, 70, 229, 0.1); color: #4F46E5; border: 1px solid rgba(79, 70, 229, 0.2);">Standard User</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center pe-4">
                        <button class="action-btn view" title="Change Password" style="background: transparent;" data-bs-toggle="modal" data-bs-target="#passwordModal<?php echo $user['id']; ?>">
                            <i class="ph-bold ph-key text-primary"></i>
                        </button>
                        
                        <?php if($user['id'] != $_SESSION['user_id']): ?>
                        <a href="/SmartInventory/users/delete_user.php?id=<?php echo $user['id']; ?>" class="action-btn delete ms-2" title="Remove User" onclick="return confirm('WARNING: Are you sure you want to completely remove this user\'s access to the system?');">
                            <i class="ph-bold ph-trash"></i>
                        </a>
                        <?php else: ?>
                        <span class="action-btn ms-2 d-inline-flex align-items-center justify-content-center border-0 bg-transparent text-muted" title="Cannot delete your own account" style="cursor: not-allowed; opacity: 0.3;">
                            <i class="ph-bold ph-trash"></i>
                        </span>
                        <?php endif; ?>
                    </td>
                </tr>

                <!-- Change Password Modal -->
                <div class="modal fade" id="passwordModal<?php echo $user['id']; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content premium-card border-0">
                            <div class="modal-header border-0 pb-0 d-flex justify-content-between align-items-center w-100">
                                <h5 class="modal-title fw-bold text-dark m-0">Change Password</h5>
                                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4 text-start">
                                <p class="text-muted mb-4">Set a new password for <strong class="text-dark"><?php echo htmlspecialchars($user['username']); ?></strong>.</p>
                                <form method="POST" action="/SmartInventory/users/manage_users.php">
                                    <input type="hidden" name="action" value="change_password">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <div class="mb-4">
                                         <label class="form-label fw-bold">New Password <span class="text-danger">*</span></label>
                                         <div class="position-relative">
                                            <span class="position-absolute text-muted" style="left: 1rem; top: 0.75rem;">
                                                <i class="ph-bold ph-lock-key"></i>
                                            </span>
                                            <input type="password" name="new_password" class="premium-form-control" style="padding-left: 2.5rem;" required minlength="5" placeholder="••••••••">
                                        </div>
                                    </div>
                                    <div class="text-end mt-4">
                                        <button type="submit" class="btn-premium d-inline-flex align-items-center justify-content-center gap-2">
                                            <i class="ph-bold ph-check"></i> Update Password
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

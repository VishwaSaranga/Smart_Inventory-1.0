<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /SmartInventory/home.php");
    exit();
}

require_once '../includes/db.php';
$msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = floatval($_POST['price']);
    $stock_level = intval($_POST['stock_level']);

    $imageName = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }
            $imageName = time() . '_' . basename($filename);
            $target = '../uploads/' . $imageName;
            move_uploaded_file($_FILES['image']['tmp_name'], $target);
        } else {
            $msg = "<div class='alert alert-danger'>Invalid image format. Allowed: JPG, JPEG, PNG, GIF, WEBP.</div>";
        }
    }

    if (empty($msg)) {
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, stock_level, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdis", $name, $description, $price, $stock_level, $imageName);
        
        if ($stmt->execute()) {
            $msg = "<div class='alert alert-success fw-bold'>✔ Product added successfully! <a href='/SmartInventory/index.php' class='alert-link'>Go to Dashboard</a></div>";
        } else {
            $msg = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="row justify-content-center mt-4">
    <div class="col-lg-8">
        <div class="mb-4">
            <a href="/SmartInventory/index.php" class="text-muted text-decoration-none fw-bold d-inline-flex align-items-center gap-2"><i class="ph-bold ph-arrow-left"></i> Back to Dashboard</a>
        </div>
        <div class="premium-card">
            <div class="p-4 p-md-5">
                <h3 class="page-header-title mb-4">Add New Product</h3>
                <?php echo $msg; ?>
                <form action="/SmartInventory/products/add_product.php" method="POST" enctype="multipart/form-data">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Product Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="premium-form-control" required placeholder="e.g. Ergonomic Chair">
                        </div>
                        <div class="col-md-6 mt-4 mt-md-0">
                            <label class="form-label">Product Image</label>
                            <input type="file" name="image" class="premium-form-control" accept="image/*">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="premium-form-control" rows="4" placeholder="Detailed product description..."></textarea>
                    </div>
                    <div class="row mb-5">
                        <div class="col-md-6">
                            <label class="form-label">Price <span class="text-danger">*</span></label>
                            <div class="position-relative">
                                <span class="position-absolute text-muted" style="left: 1rem; top: 0.75rem; font-weight: 500;">LKR</span>
                                <input type="number" step="0.01" name="price" class="premium-form-control" style="padding-left: 3.5rem;" required placeholder="0.00">
                            </div>
                        </div>
                        <div class="col-md-6 mt-4 mt-md-0">
                            <label class="form-label">Stock Level <span class="text-danger">*</span></label>
                            <input type="number" name="stock_level" class="premium-form-control" required placeholder="0">
                        </div>
                    </div>
                    <div class="d-flex flex-column-reverse flex-md-row justify-content-between align-items-center gap-3">
                        <a href="/SmartInventory/index.php" class="btn-premium-outline w-100 w-md-auto text-center">Cancel</a>
                        <button type="submit" class="btn-premium w-100 w-md-auto">Save Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

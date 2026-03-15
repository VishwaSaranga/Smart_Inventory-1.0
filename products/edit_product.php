<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /SmartInventory/home.php");
    exit();
}

require_once '../includes/db.php';
$msg = '';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: /SmartInventory/index.php");
    exit();
}
$product_id = intval($_GET['id']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = floatval($_POST['price']);
    $stock_level = intval($_POST['stock_level']);
    $existing_image = $_POST['existing_image'];
    
    $imageName = $existing_image;
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $imageName = time() . '_' . basename($filename);
            $target = '../uploads/' . $imageName;
            move_uploaded_file($_FILES['image']['tmp_name'], $target);
        } else {
            $msg = "<div class='alert alert-danger'>Invalid image format.</div>";
        }
    }

    if (empty($msg)) {
        $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, stock_level=?, image=? WHERE id=?");
        $stmt->bind_param("ssdisi", $name, $description, $price, $stock_level, $imageName, $product_id);
        
        if ($stmt->execute()) {
            $msg = "<div class='alert alert-success fw-bold'>✔ Product updated successfully! <a href='/SmartInventory/index.php' class='alert-link'>Go back to Dashboard</a></div>";
        } else {
            $msg = "<div class='alert alert-danger'>Error updating product.</div>";
        }
    }
}

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    header("Location: /SmartInventory/index.php");
    exit();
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
                <h3 class="page-header-title mb-4">Edit Product: <?php echo htmlspecialchars($product['name']); ?></h3>
                <?php echo $msg; ?>
                <form action="/SmartInventory/products/edit_product.php?id=<?php echo $product_id; ?>" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($product['image']); ?>">
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Product Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="premium-form-control" required value="<?php echo htmlspecialchars($product['name']); ?>">
                        </div>
                        <div class="col-md-6 mt-4 mt-md-0">
                            <label class="form-label">Update Image</label>
                            <input type="file" name="image" class="premium-form-control" accept="image/*">
                            <?php if($product['image'] && file_exists('../uploads/' . $product['image'])): ?>
                                <small class="text-muted d-flex align-items-center gap-2 mt-2">Current Image: <div class="product-img-wrapper" style="width: 32px; height: 32px; border-radius: 6px;"><img src="/SmartInventory/uploads/<?php echo htmlspecialchars($product['image']); ?>"></div></small>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="premium-form-control" rows="4"><?php echo htmlspecialchars($product['description']); ?></textarea>
                    </div>
                    <div class="row mb-5">
                        <div class="col-md-6">
                            <label class="form-label">Price <span class="text-danger">*</span></label>
                            <div class="position-relative">
                                <span class="position-absolute text-muted" style="left: 1rem; top: 0.75rem; font-weight: 500;">LKR</span>
                                <input type="number" step="0.01" name="price" class="premium-form-control" style="padding-left: 3.5rem;" required value="<?php echo $product['price']; ?>">
                            </div>
                        </div>
                        <div class="col-md-6 mt-4 mt-md-0">
                            <label class="form-label">Stock Level <span class="text-danger">*</span></label>
                            <input type="number" name="stock_level" class="premium-form-control" required value="<?php echo $product['stock_level']; ?>">
                        </div>
                    </div>
                    <div class="d-flex flex-column-reverse flex-md-row justify-content-between align-items-center gap-3">
                        <a href="/SmartInventory/index.php" class="btn-premium-outline w-100 w-md-auto text-center">Cancel</a>
                        <button type="submit" class="btn-premium w-100 w-md-auto">Update Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

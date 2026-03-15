<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /SmartInventory/home.php");
    exit();
}

require_once 'includes/db.php';

$sort = isset($_GET['sort']) ? $_GET['sort'] : 'id_desc';
$order_by = "id DESC";

switch ($sort) {
    case 'name_asc':
        $order_by = "name ASC";
        break;
    case 'name_desc':
        $order_by = "name DESC";
        break;
    case 'stock_asc':
        $order_by = "stock_level ASC";
        break;
    case 'stock_desc':
        $order_by = "stock_level DESC";
        break;
}

$result = $conn->query("SELECT * FROM products ORDER BY $order_by");
?>
<?php include 'includes/header.php'; ?>

<div class="row mb-5 align-items-center mt-3">
    <div class="col-md-7">
        <h2 class="page-header-title">Inventory Dashboard</h2>
        <p class="page-header-subtitle mb-0">Manage your product catalog and monitor stock levels in real-time.</p>
    </div>
    <div class="col-md-5 text-md-end mt-4 mt-md-0 d-flex flex-wrap justify-content-md-end align-items-center gap-2">
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'super_admin'): ?>
            <a href="/SmartInventory/view_report.php" class="btn btn-secondary shadow-sm d-inline-flex align-items-center gap-2 px-3 py-2" style="border-radius: 8px; font-weight: 500; background-color: #4b5563; border: none; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#374151'" onmouseout="this.style.backgroundColor='#4b5563'">
                <i class="ph-bold ph-chart-line-up"></i> View Reports
            </a>
        <?php endif; ?>
        <a href="/SmartInventory/products/add_product.php" class="btn-premium d-inline-flex align-items-center gap-2">
            <i class="ph-bold ph-plus"></i> Add New Product
        </a>
    </div>
</div>

<div class="premium-table-wrapper mb-5">
    <div class="table-responsive">
        <table class="table align-middle">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-2 ps-md-4">ID</th>
                        <th>Image</th>
                        <th>
                            <a href="?sort=<?php echo ($sort === 'name_asc') ? 'name_desc' : 'name_asc'; ?>" class="text-decoration-none d-flex align-items-center gap-1" style="color: inherit;">
                                Name
                                <?php if($sort === 'name_asc') echo '<i class="ph-bold ph-caret-up"></i>'; elseif($sort === 'name_desc') echo '<i class="ph-bold ph-caret-down"></i>'; else echo '<i class="ph-bold ph-caret-up text-muted" style="opacity: 0.3;"></i>'; ?>
                            </a>
                        </th>
                        <th class="d-none d-lg-table-cell">Description</th>
                        <th>Price <span class="d-none d-sm-inline">(LKR)</span></th>
                        <th class="d-none d-md-table-cell">
                            <a href="?sort=<?php echo ($sort === 'stock_desc') ? 'stock_asc' : 'stock_desc'; ?>" class="text-decoration-none d-flex align-items-center gap-1" style="color: inherit;">
                                Stock
                                <?php if($sort === 'stock_asc') echo '<i class="ph-bold ph-caret-up"></i>'; elseif($sort === 'stock_desc') echo '<i class="ph-bold ph-caret-down"></i>'; else echo '<i class="ph-bold ph-caret-down text-muted" style="opacity: 0.3;"></i>'; ?>
                            </a>
                        </th>
                        <th class="text-center pe-2 pe-md-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="ps-2 ps-md-4 text-muted fw-bold">#<?php echo $row['id']; ?></td>
                            <td>
                                <?php if ($row['image'] && file_exists('uploads/' . $row['image'])): ?>
                                    <div class="product-img-wrapper" style="width: 45px; height: 45px;">
                                        <img src="/SmartInventory/uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="Product">
                                    </div>
                                <?php else: ?>
                                    <div class="product-img-wrapper" style="width: 45px; height: 45px;">
                                        <span class="product-img-placeholder" style="font-size: 0.65rem;">N/A</span>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="#" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $row['id']; ?>">
                                    <strong class="d-block text-dark fs-6" style="cursor: pointer; transition: color 0.2s ease;" onmouseover="this.style.color='#4F46E5'" onmouseout="this.style.color='var(--text-main)'"><?php echo htmlspecialchars($row['name']); ?></strong>
                                </a>
                                <!-- Mobile Stock Badge -->
                                <div class="d-md-none mt-1">
                                    <?php if($row['stock_level'] <= 10): ?>
                                        <span class="badge bg-danger rounded-pill" style="font-size: 0.7rem;"><?php echo $row['stock_level']; ?> left</span>
                                    <?php else: ?>
                                        <span class="badge bg-success rounded-pill" style="font-size: 0.7rem;"><?php echo $row['stock_level']; ?> left</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="text-muted fs-6 d-none d-lg-table-cell"><?php echo htmlspecialchars(substr($row['description'], 0, 40)) . (strlen($row['description']) > 40 ? '...' : ''); ?></td>
                            <td class="fw-bold text-dark fs-6"><?php echo number_format($row['price'], 2); ?></td>
                            <td class="d-none d-md-table-cell">
                                <?php if($row['stock_level'] <= 10): ?>
                                    <span class="premium-badge badge-danger">Low: <?php echo $row['stock_level']; ?></span>
                                <?php else: ?>
                                    <span class="premium-badge badge-success">Stock: <?php echo $row['stock_level']; ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center pe-2 pe-md-4">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="/SmartInventory/products/edit_product.php?id=<?php echo $row['id']; ?>" class="action-btn edit" title="Edit Product">
                                        <i class="ph-bold ph-pencil-simple"></i>
                                    </a>
                                    <a href="/SmartInventory/products/delete_product.php?id=<?php echo $row['id']; ?>" class="action-btn delete" title="Delete Product" onclick="confirmDeletion(event)">
                                        <i class="ph-bold ph-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>

                        <!-- View Product Modal -->
                        <div class="modal fade" id="viewModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="viewModalLabel<?php echo $row['id']; ?>" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content premium-card border-0">
                                    <div class="modal-header border-0 pb-0 d-flex justify-content-between align-items-center w-100">
                                        <h5 class="modal-title fw-bold text-dark m-0" id="viewModalLabel<?php echo $row['id']; ?>">Product Details</h5>
                                        <div class="d-flex align-items-center gap-2">
                                            <a href="/SmartInventory/products/edit_product.php?id=<?php echo $row['id']; ?>" class="action-btn edit" title="Edit Product">
                                                <i class="ph-bold ph-pencil-simple"></i>
                                            </a>
                                            <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="text-center mb-4">
                                            <?php if ($row['image'] && file_exists('uploads/' . $row['image'])): ?>
                                                <img src="/SmartInventory/uploads/<?php echo htmlspecialchars($row['image']); ?>" class="img-fluid rounded shadow-sm" style="max-height: 220px; object-fit: contain;" alt="Product Image">
                                            <?php else: ?>
                                                <div class="bg-light rounded d-flex align-items-center justify-content-center mx-auto" style="width: 120px; height: 120px;">
                                                    <i class="ph-light ph-image text-muted" style="font-size: 3rem;"></i>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <h4 class="fw-bold text-dark mb-2"><?php echo htmlspecialchars($row['name']); ?></h4>
                                        <p class="text-muted mb-4" style="line-height: 1.6;"><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
                                        
                                        <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded">
                                            <div>
                                                <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">Unit Price</small>
                                                <span class="fs-5 fw-bold text-dark">LKR <?php echo number_format($row['price'], 2); ?></span>
                                            </div>
                                            <div class="text-end">
                                                <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">Stock Level</small>
                                                <?php if($row['stock_level'] <= 10): ?>
                                                    <span class="premium-badge badge-danger mt-1 fs-6"><?php echo $row['stock_level']; ?></span>
                                                <?php else: ?>
                                                    <span class="premium-badge badge-success mt-1 fs-6"><?php echo $row['stock_level']; ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="py-4">
                                    <i class="ph-light ph-package text-muted" style="font-size: 4rem;"></i>
                                    <h5 class="mt-3 text-dark fw-bold">No products found</h5>
                                    <p class="text-muted">Start building your catalog by adding your first product.</p>
                                    <a href="/SmartInventory/products/add_product.php" class="btn-premium mt-2 d-inline-flex align-items-center gap-2">
                                        <i class="ph-bold ph-plus"></i> Add Product
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

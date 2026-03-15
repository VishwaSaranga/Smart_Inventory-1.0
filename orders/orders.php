<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /SmartInventory/home.php");
    exit();
}

require_once '../includes/db.php';

// Fetch orders with item count
$query = "
    SELECT o.*, COUNT(oi.id) as total_items 
    FROM orders o 
    LEFT JOIN order_items oi ON o.id = oi.order_id 
    GROUP BY o.id 
    ORDER BY o.order_date DESC
";
$result = $conn->query($query);

include '../includes/header.php';
?>

<div class="row mt-3 mb-4 align-items-center">
    <div class="col-md-8">
        <h2 class="page-header-title">Order Management</h2>
        <p class="page-header-subtitle mb-0">View, update, and track all customer orders seamlessly.</p>
    </div>
    <div class="col-md-4 text-md-end mt-4 mt-md-0">
        <a href="/SmartInventory/orders/add_order.php" class="btn-premium d-inline-flex align-items-center gap-2">
            <i class="ph-bold ph-plus"></i> Create New Order
        </a>
    </div>
</div>

<div class="premium-table-wrapper mb-5">
    <div class="table-responsive">
        <table class="table align-middle table-hover">
            <thead class="table-dark">
                <tr>
                    <th class="ps-2 ps-md-4">Order ID</th>
                    <th>Date</th>
                    <th>Customer Name</th>
                    <th>Items</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th class="text-center pe-2 pe-md-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $modals_html = '';
                if ($result->num_rows > 0): 
                ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td class="ps-2 ps-md-4 text-muted fw-bold">#ORD-<?php echo sprintf('%04d', $row['id']); ?></td>
                        <td class="text-muted"><small><?php echo date('M d, Y h:i A', strtotime($row['order_date'])); ?></small></td>
                        <td>
                            <strong class="d-block text-dark"><?php echo htmlspecialchars($row['customer_name']); ?></strong>
                            <small class="text-muted"><i class="ph-fill ph-phone me-1"></i><?php echo htmlspecialchars($row['phone']); ?></small>
                        </td>
                        <td>
                            <span class="badge bg-secondary rounded-pill px-2"><?php echo $row['total_items']; ?> item(s)</span>
                        </td>
                        <td class="fw-bold text-dark fs-6">LKR <?php echo number_format($row['total_price'], 2); ?></td>
                        <td>
                            <form action="/SmartInventory/orders/update_order_status.php" method="POST" class="d-inline-block">
                                <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                <?php 
                                    $statusClass = 'bg-secondary';
                                    if ($row['status'] == 'Order Processing') $statusClass = 'bg-primary';
                                    elseif ($row['status'] == 'No Stock') $statusClass = 'bg-danger';
                                    elseif ($row['status'] == 'Out for Delivery') $statusClass = 'bg-success';
                                ?>
                                <select name="status" class="form-select form-select-sm fw-bold shadow-sm text-white <?php echo $statusClass; ?>" style="border: none; border-radius: 20px; padding-left: 1rem; padding-right: 2rem; width: auto; font-size: 0.8rem; cursor: pointer;" onchange="this.form.submit()">
                                    <option value="Order Processing" <?php echo ($row['status'] == 'Order Processing') ? 'selected' : ''; ?>>Order Processing</option>
                                    <option value="No Stock" <?php echo ($row['status'] == 'No Stock') ? 'selected' : ''; ?>>No Stock</option>
                                    <option value="Out for Delivery" <?php echo ($row['status'] == 'Out for Delivery') ? 'selected' : ''; ?>>Out for Delivery</option>
                                </select>
                            </form>
                        </td>
                        <td class="text-center pe-2 pe-md-4">
                            <div class="d-flex justify-content-center gap-1">
                                <!-- View Details Modal Trigger -->
                                <button type="button" class="action-btn" style="background-color: #3b82f6; color: white;" title="View Details" data-bs-toggle="modal" data-bs-target="#viewOrderModal<?php echo $row['id']; ?>">
                                    <i class="ph-bold ph-eye"></i>
                                </button>
                                <a href="/SmartInventory/orders/edit_order.php?id=<?php echo $row['id']; ?>" class="action-btn edit" title="Edit Order">
                                    <i class="ph-bold ph-pencil-simple"></i>
                                </a>
                                <a href="/SmartInventory/orders/delete_order.php?id=<?php echo $row['id']; ?>" class="action-btn delete" title="Delete Order" onclick="return confirm('Are you sure you want to permanently delete this order?');">
                                    <i class="ph-bold ph-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    
                    <?php 
                    // Generate modal HTML and store in $modals_html variable to output outside the table
                    ob_start();
                    ?>
                    <!-- View Order Details Modal -->
                    <div class="modal fade" id="viewOrderModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="viewOrderModalLabel<?php echo $row['id']; ?>" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content premium-card border-0">
                                <div class="modal-header border-0 pb-0">
                                    <h5 class="modal-title fw-bold text-dark m-0 d-flex align-items-center gap-2" id="viewOrderModalLabel<?php echo $row['id']; ?>">
                                        <i class="ph-fill ph-receipt text-primary ms-1"></i> Order #ORD-<?php echo sprintf('%04d', $row['id']); ?>
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <div class="row mb-4 bg-light p-3 rounded mx-1">
                                        <div class="col-md-6 mb-3 mb-md-0">
                                            <h6 class="text-uppercase text-muted fw-bold mb-2" style="font-size: 0.75rem; letter-spacing: 1px;">Customer Information</h6>
                                            <div class="fw-bold text-dark fs-5"><?php echo htmlspecialchars($row['customer_name']); ?></div>
                                            <div class="text-muted mt-1"><i class="ph-bold ph-phone me-2"></i><?php echo htmlspecialchars($row['phone']); ?></div>
                                            <div class="text-muted mt-1"><i class="ph-bold ph-map-pin me-2"></i><?php echo nl2br(htmlspecialchars($row['address'])); ?></div>
                                        </div>
                                        <div class="col-md-6 text-md-end">
                                            <h6 class="text-uppercase text-muted fw-bold mb-2" style="font-size: 0.75rem; letter-spacing: 1px;">Order Information</h6>
                                            <div class="text-dark"><i class="ph-bold ph-calendar me-2"></i><?php echo date('M d, Y h:i A', strtotime($row['order_date'])); ?></div>
                                            <div class="mt-2 d-inline-block px-3 py-1 rounded-pill text-white <?php echo $statusClass; ?> fw-bold" style="font-size: 0.8rem;">
                                                <?php echo $row['status']; ?>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <h6 class="text-uppercase text-muted fw-bold mb-3 ms-1" style="font-size: 0.75rem; letter-spacing: 1px;">Order Items</h6>
                                    <div class="table-responsive rounded border mb-4">
                                        <table class="table table-sm table-borderless table-striped m-0">
                                            <thead class="table-light border-bottom">
                                                <tr>
                                                    <th class="py-2 ps-3">Product</th>
                                                    <th class="py-2 text-center">Unit Price</th>
                                                    <th class="py-2 text-center">Qty</th>
                                                    <th class="py-2 text-end pe-3">Subtotal</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                // Fetch items for this order
                                                $items_query = "SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = " . intval($row['id']);
                                                $items_result = $conn->query($items_query);
                                                if ($items_result && $items_result->num_rows > 0) {
                                                    while($item = $items_result->fetch_assoc()) {
                                                        $subtotal = $item['quantity'] * $item['unit_price'];
                                                        echo "<tr>
                                                                <td class='py-2 ps-3'><strong>" . htmlspecialchars($item['name']) . "</strong></td>
                                                                <td class='py-2 text-center text-muted'>LKR " . number_format($item['unit_price'], 2) . "</td>
                                                                <td class='py-2 text-center'><strong>" . $item['quantity'] . "</strong></td>
                                                                <td class='py-2 text-end pe-3 text-dark fw-bold'>LKR " . number_format($subtotal, 2) . "</td>
                                                              </tr>";
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='4' class='text-center py-3 text-muted'>No items found.</td></tr>";
                                                }
                                                ?>
                                            </tbody>
                                            <tfoot class="border-top">
                                                <tr class="bg-light">
                                                    <td colspan="3" class="text-end py-3 fw-bold text-uppercase text-muted" style="letter-spacing: 1px; font-size: 0.8rem;">Total Amount</td>
                                                    <td class="text-end py-3 pe-3 text-primary fw-bold fs-5">LKR <?php echo number_format($row['total_price'], 2); ?></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php 
                    $modals_html .= ob_get_clean();
                    ?>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="py-4">
                                <i class="ph-light ph-shopping-bag ps-3 text-muted" style="font-size: 4rem;"></i>
                                <h5 class="mt-3 text-dark fw-bold">No orders found</h5>
                                <p class="text-muted">You haven't received any orders yet. Start creating them manually.</p>
                                <a href="/SmartInventory/orders/add_order.php" class="btn-premium mt-2 d-inline-flex align-items-center gap-2">
                                    <i class="ph-bold ph-plus"></i> Create Order
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Output all accumulated modals here, safely outside any overflow-hidden containers -->
<?php echo $modals_html; ?>

<?php include '../includes/footer.php'; ?>

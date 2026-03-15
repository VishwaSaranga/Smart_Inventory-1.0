<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /SmartInventory/home.php");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : (isset($_POST['id']) ? intval($_POST['id']) : 0);

$error = '';
$success = '';

// Fetch all available products for dropdowns
$prod_query = "SELECT id, name, price, stock_level FROM products ORDER BY name ASC";
$prod_result = $conn->query($prod_query);
$products = [];
while ($row = $prod_result->fetch_assoc()) {
    $products[] = $row;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_name = trim($_POST['customer_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $id = intval($_POST['id']);
    
    $product_ids = $_POST['product_id'] ?? [];
    $quantities = $_POST['quantity'] ?? [];
    
    if (empty($customer_name) || empty($product_ids)) {
        $error = "Customer Name is required and you must select at least one product.";
    } else {
        $conn->begin_transaction();
        
        try {
            // Restore previous stock
            $old_items_stmt = $conn->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
            $old_items_stmt->bind_param("i", $id);
            $old_items_stmt->execute();
            $old_res = $old_items_stmt->get_result();
            
            $restore_stmt = $conn->prepare("UPDATE products SET stock_level = stock_level + ? WHERE id = ?");
            while ($row = $old_res->fetch_assoc()) {
                $restore_stmt->bind_param("ii", $row['quantity'], $row['product_id']);
                $restore_stmt->execute();
            }
            $restore_stmt->close();
            $old_items_stmt->close();
            
            // Delete old items
            $del_stmt = $conn->prepare("DELETE FROM order_items WHERE order_id = ?");
            $del_stmt->bind_param("i", $id);
            $del_stmt->execute();
            $del_stmt->close();
            
            // Calculate new totals and validate stock recursively
            $total_price = 0;
            $new_items = [];
            
            for ($i = 0; $i < count($product_ids); $i++) {
                $pid = intval($product_ids[$i]);
                $qty = intval($quantities[$i]);
                
                if ($pid > 0 && $qty > 0) {
                    // Check stock inside scope of transaction
                    $chk_stmt = $conn->prepare("SELECT price, stock_level, name FROM products WHERE id = ?");
                    $chk_stmt->bind_param("i", $pid);
                    $chk_stmt->execute();
                    $chk_res = $chk_stmt->get_result();
                    if ($pRow = $chk_res->fetch_assoc()) {
                        // Using pRow['stock_level'] which is restored just now
                        if ($qty > $pRow['stock_level']) {
                            throw new Exception("Product '{$pRow['name']}' does not have enough stock remaining.");
                        }
                        
                        $unit_price = $pRow['price'];
                        $total_price += ($qty * $unit_price);
                        
                        $new_items[] = [
                            'product_id' => $pid,
                            'quantity' => $qty,
                            'unit_price' => $unit_price
                        ];
                    }
                    $chk_stmt->close();
                }
            }
            
            if (empty($new_items)) {
                throw new Exception("No valid items provided.");
            }
            
            // Update the order basic info
            $upd_order = $conn->prepare("UPDATE orders SET customer_name = ?, phone = ?, address = ?, total_price = ? WHERE id = ?");
            $upd_order->bind_param("sssdi", $customer_name, $phone, $address, $total_price, $id);
            $upd_order->execute();
            $upd_order->close();
            
            // Insert new items and deduct stock
            $ins_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)");
            $deduct_stock = $conn->prepare("UPDATE products SET stock_level = stock_level - ? WHERE id = ?");
            
            foreach ($new_items as $item) {
                $ins_item->bind_param("iiid", $id, $item['product_id'], $item['quantity'], $item['unit_price']);
                $ins_item->execute();
                
                $deduct_stock->bind_param("ii", $item['quantity'], $item['product_id']);
                $deduct_stock->execute();
            }
            
            $ins_item->close();
            $deduct_stock->close();
            
            $conn->commit();
            header("Location: /SmartInventory/orders/orders.php");
            exit();
            
        } catch (Exception $e) {
            $conn->rollback();
            $error = $e->getMessage();
        }
    }
}

// Fetch existing order data
$order_query = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$order_query->bind_param("i", $id);
$order_query->execute();
$order_result = $order_query->get_result();

if ($order_result->num_rows == 0) {
    header("Location: /SmartInventory/orders/orders.php");
    exit();
}
$order = $order_result->fetch_assoc();
$order_query->close();

// Fetch existing order items to prepopulate
$items_query = $conn->prepare("SELECT oi.product_id, oi.quantity FROM order_items oi WHERE oi.order_id = ?");
$items_query->bind_param("i", $id);
$items_query->execute();
$items_res = $items_query->get_result();
$existing_items = [];
while ($row = $items_res->fetch_assoc()) {
    $existing_items[] = $row;
}
$items_query->close();

// For editing, a product's available stock is its current stock PLUS whatever quantity is already in this order.
foreach ($products as &$product) {
    $product['editable_stock'] = $product['stock_level'];
    foreach ($existing_items as $ei) {
        if ($ei['product_id'] == $product['id']) {
            $product['editable_stock'] += $ei['quantity'];
            break;
        }
    }
}
unset($product);

include '../includes/header.php';
?>

<div class="row align-items-center mb-4 mt-3">
    <div class="col-md-8">
        <h2 class="page-header-title d-flex align-items-center gap-2">
            <i class="ph-bold ph-pencil-simple text-primary"></i> Edit Order #ORD-<?php echo sprintf('%04d', $order['id']); ?>
        </h2>
        <p class="page-header-subtitle mb-0">Modify customer details, add, update, or remove order items below.</p>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="/SmartInventory/orders/orders.php" class="btn btn-outline-secondary px-4 rounded-pill">Cancel & Go Back</a>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
        <i class="ph-bold ph-warning-circle"></i> <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-12 mx-auto">
        <form action="/SmartInventory/orders/edit_order.php?id=<?php echo $id; ?>" method="POST" id="orderForm" class="premium-card p-4 p-md-5 mb-5 border-0">
            <input type="hidden" name="id" value="<?php echo $order['id']; ?>">
            
            <h5 class="fw-bold text-dark border-bottom pb-3 mb-4">Customer Details</h5>
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <label for="customer_name" class="form-label fw-bold text-muted" style="font-size: 0.85rem;">Customer Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control bg-light border-0 px-3 py-2 fw-medium" id="customer_name" name="customer_name" required value="<?php echo htmlspecialchars($order['customer_name']); ?>">
                </div>
                <div class="col-md-6">
                    <label for="phone" class="form-label fw-bold text-muted" style="font-size: 0.85rem;">Phone Number</label>
                    <input type="text" class="form-control bg-light border-0 px-3 py-2 fw-medium" id="phone" name="phone" value="<?php echo htmlspecialchars($order['phone']); ?>">
                </div>
                <div class="col-12">
                    <label for="address" class="form-label fw-bold text-muted" style="font-size: 0.85rem;">Delivery Address</label>
                    <textarea class="form-control bg-light border-0 px-3 py-2 fw-medium" id="address" name="address" rows="2"><?php echo htmlspecialchars($order['address']); ?></textarea>
                </div>
            </div>

            <h5 class="fw-bold text-dark border-bottom pb-3 mt-5 mb-4">Order Items</h5>
            
            <div id="orderItemsContainer">
                <!-- Dynamic order items will be appended here -->
            </div>
            
            <div class="mt-3">
                <button type="button" id="addItemBtn" class="btn btn-light shadow-sm text-primary fw-bold px-4 py-2 border rounded-pill d-inline-flex align-items-center gap-2">
                    <i class="ph-bold ph-plus"></i> Add Another Product
                </button>
            </div>
            
            <div class="mt-5 border-top pt-4 text-end">
                <div class="mb-3">
                    <span class="text-muted fw-bold me-3 text-uppercase" style="letter-spacing: 1px; font-size: 0.85rem;">Total Amount:</span>
                    <span class="fs-2 fw-bold text-dark font-monospace" id="grandTotalDisplay">LKR 0.00</span>
                </div>
                <button type="submit" id="submitOrderBtn" class="btn-premium px-5 py-3 fs-5 mt-2 w-100 w-md-auto d-inline-flex align-items-center justify-content-center gap-2 disable-if-invalid">
                    <i class="ph-bold ph-check-circle"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const productsData = <?php echo json_encode($products); ?>;
    const existingItems = <?php echo json_encode($existing_items); ?>;
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('orderItemsContainer');
    const addItemBtn = document.getElementById('addItemBtn');
    const grandTotalDisplay = document.getElementById('grandTotalDisplay');
    const submitBtn = document.getElementById('submitOrderBtn');
    let itemCounter = 0;

    function formatCurrency(amount) {
        return 'LKR ' + amount.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
    }

    function calculateTotals() {
        let total = 0;
        let hasError = false;
        
        const rows = document.querySelectorAll('.order-item-row');
        rows.forEach(row => {
            const select = row.querySelector('.product-select');
            const qtyInput = row.querySelector('.qty-input');
            const subtotalSpan = row.querySelector('.subtotal-display');
            const errorBadge = row.querySelector('.stock-badge');
            
            if (select && select.value && qtyInput && qtyInput.value) {
                const pId = parseInt(select.value);
                const qty = parseInt(qtyInput.value) || 0;
                
                const product = productsData.find(p => parseInt(p.id) === pId);
                if (product) {
                    const price = parseFloat(product.price);
                    // Use the editable_stock instead of plain stock. (Editable = Real Stock + Currently Assigned Qtys)
                    const stock = parseInt(product.editable_stock); 
                    const subtotal = price * qty;
                    total += subtotal;
                    
                    subtotalSpan.textContent = formatCurrency(subtotal);
                    
                    if (qty > stock) {
                        errorBadge.innerHTML = '<span class="badge bg-danger rounded-pill px-3 py-2"><i class="ph-bold ph-warning-circle align-middle me-1"></i>Out of Stock (Max ' + stock + ' available)</span>';
                        hasError = true;
                    } else if (qty > 0) {
                        errorBadge.innerHTML = '<span class="badge bg-success rounded-pill px-3 py-2"><i class="ph-bold ph-check-circle align-middle me-1"></i>Valid (Max ' + stock + ')</span>';
                    } else {
                        errorBadge.innerHTML = '';
                    }
                }
            } else {
                if(subtotalSpan) subtotalSpan.textContent = 'LKR 0.00';
            }
        });
        
        grandTotalDisplay.textContent = formatCurrency(total);
        if (hasError || rows.length === 0) {
            submitBtn.disabled = true;
            submitBtn.style.opacity = "0.5";
        } else {
            submitBtn.disabled = false;
            submitBtn.style.opacity = "1";
        }
    }

    function addOrderItemRow(selectedProductId = '', qty = '') {
        itemCounter++;
        const rowId = `item-row-${itemCounter}`;
        
        const row = document.createElement('div');
        row.className = 'order-item-row p-3 mb-3 bg-light rounded shadow-sm position-relative';
        row.id = rowId;
        
        let optionsHtml = '<option value="" disabled ' + (selectedProductId === '' ? 'selected' : '') + '>Select a product...</option>';
        productsData.forEach(p => {
            let isSelected = (parseInt(p.id) === parseInt(selectedProductId)) ? 'selected' : '';
            optionsHtml += `<option value="${p.id}" data-price="${p.price}" ${isSelected}>${p.name} (LKR ${parseFloat(p.price).toFixed(2)})</option>`;
        });
        
        row.innerHTML = `
            <div class="row g-3 align-items-center">
                <div class="col-md-5">
                    <label class="form-label text-muted fw-bold" style="font-size: 0.75rem; text-transform: uppercase;">Product</label>
                    <select name="product_id[]" class="form-select border-0 px-3 py-2 fw-medium product-select" required>
                        ${optionsHtml}
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label text-muted fw-bold" style="font-size: 0.75rem; text-transform: uppercase;">Quantity</label>
                    <input type="number" name="quantity[]" value="${qty}" class="form-control border-0 px-3 py-2 fw-medium qty-input" min="1" required placeholder="Qty">
                </div>
                <div class="col-md-2 text-center text-md-start">
                    <label class="form-label text-muted fw-bold d-block" style="font-size: 0.75rem; text-transform: uppercase;">Stock Check</label>
                    <div class="stock-badge mt-2"></div>
                </div>
                <div class="col-md-2 text-end">
                    <label class="form-label text-muted fw-bold d-block" style="font-size: 0.75rem; text-transform: uppercase;">Item Total</label>
                    <span class="subtotal-display fw-bold text-dark fs-6 font-monospace d-block mt-2">LKR 0.00</span>
                </div>
                <div class="col-md-1 text-end mt-4 mt-md-0 position-absolute" style="top: 10px; right: 10px;">
                    <button type="button" class="btn text-danger bg-transparent border-0 p-1 remove-row-btn" title="Remove Item">
                        <i class="ph-bold ph-x-circle fs-4"></i>
                    </button>
                </div>
            </div>
        `;
        
        container.appendChild(row);
        
        // Setup event listeners for the new row
        const productSelect = row.querySelector('.product-select');
        const qtyInput = row.querySelector('.qty-input');
        const removeBtn = row.querySelector('.remove-row-btn');
        
        productSelect.addEventListener('change', calculateTotals);
        qtyInput.addEventListener('input', calculateTotals);
        
        removeBtn.addEventListener('click', function() {
            row.remove();
            calculateTotals();
        });
        
        if(selectedProductId === '') {
            productSelect.focus();
        }
    }

    // Prepopulate items or add a blank one
    if (existingItems && existingItems.length > 0) {
        existingItems.forEach(item => {
            addOrderItemRow(item.product_id, item.quantity);
        });
        calculateTotals();
    } else {
        addOrderItemRow();
    }

    // Setup Add Item button
    addItemBtn.addEventListener('click', () => { addOrderItemRow("", ""); });
    
    // Prevent form submit on Enter
    document.getElementById('orderForm').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
        }
    });

    calculateTotals();
});
</script>

<?php include '../includes/footer.php'; ?>

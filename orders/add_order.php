<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /SmartInventory/home.php");
    exit();
}

$error = '';
$success = '';

// Fetch all available products for the dropdown
$prod_query = "SELECT id, name, price, stock_level FROM products ORDER BY name ASC";
$prod_result = $conn->query($prod_query);
$products = [];
while ($row = $prod_result->fetch_assoc()) {
    $products[] = $row;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_name = $_POST['customer_name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $product_ids = $_POST['product_id'] ?? [];
    $quantities = $_POST['quantity'] ?? [];
    
    if (empty($customer_name) || empty($product_ids)) {
        $error = "Please fill in all required fields and add at least one product.";
    } else {
        // Validation passed, create the order
        $conn->begin_transaction();
        
        try {
            // First calculate total price
            $total_price = 0;
            $order_items_data = [];
            
            for ($i = 0; $i < count($product_ids); $i++) {
                $pid = intval($product_ids[$i]);
                $qty = intval($quantities[$i]);
                
                if ($pid > 0 && $qty > 0) {
                    // Check stock and get price
                    $stmt = $conn->prepare("SELECT price, stock_level FROM products WHERE id = ?");
                    $stmt->bind_param("i", $pid);
                    $stmt->execute();
                    $res = $stmt->get_result();
                    if ($pRow = $res->fetch_assoc()) {
                        if ($qty > $pRow['stock_level']) {
                            throw new Exception("Product ID $pid does not have enough stock.");
                        }
                        
                        $unit_price = $pRow['price'];
                        $total_price += ($qty * $unit_price);
                        
                        $order_items_data[] = [
                            'product_id' => $pid,
                            'quantity' => $qty,
                            'unit_price' => $unit_price
                        ];
                    }
                    $stmt->close();
                }
            }
            
            if (empty($order_items_data)) {
                throw new Exception("No valid items provided.");
            }
            
            // Insert Order
            $stmt = $conn->prepare("INSERT INTO orders (customer_name, phone, address, total_price, status) VALUES (?, ?, ?, ?, 'Order Processing')");
            $stmt->bind_param("sssd", $customer_name, $phone, $address, $total_price);
            $stmt->execute();
            $order_id = $conn->insert_id;
            $stmt->close();
            
            // Insert Order Items and Update Stock
            $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)");
            $upd_stmt = $conn->prepare("UPDATE products SET stock_level = stock_level - ? WHERE id = ?");
            
            foreach ($order_items_data as $item) {
                $stmt->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['unit_price']);
                $stmt->execute();
                
                $upd_stmt->bind_param("ii", $item['quantity'], $item['product_id']);
                $upd_stmt->execute();
            }
            
            $stmt->close();
            $upd_stmt->close();
            
            $conn->commit();
            $success = "Order created successfully!";
            // Redirect
            header("Location: /SmartInventory/orders/orders.php");
            exit();
            
        } catch (Exception $e) {
            $conn->rollback();
            $error = $e->getMessage();
        }
    }
}

include '../includes/header.php';
?>

<div class="row align-items-center mb-4 mt-3">
    <div class="col-md-8">
        <h2 class="page-header-title">Create New Order</h2>
        <p class="page-header-subtitle mb-0">Record a new sales order, assign products, and manage stock intelligently.</p>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="/SmartInventory/orders/orders.php" class="btn btn-outline-secondary px-4 rounded-pill">Cancel</a>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
        <i class="ph-bold ph-warning-circle"></i> <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-12 mx-auto">
        <form action="/SmartInventory/orders/add_order.php" method="POST" id="orderForm" class="premium-card p-4 p-md-5">
            <h5 class="fw-bold text-dark border-bottom pb-3 mb-4">Customer Details</h5>
            <div class="row g-4">
                <div class="col-md-6">
                    <label for="customer_name" class="form-label fw-bold text-muted" style="font-size: 0.85rem;">Customer Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control bg-light border-0 px-3 py-2 fw-medium" id="customer_name" name="customer_name" required placeholder="John Doe">
                </div>
                <div class="col-md-6">
                    <label for="phone" class="form-label fw-bold text-muted" style="font-size: 0.85rem;">Phone Number</label>
                    <input type="text" class="form-control bg-light border-0 px-3 py-2 fw-medium" id="phone" name="phone" placeholder="+94 77 123 4567">
                </div>
                <div class="col-12">
                    <label for="address" class="form-label fw-bold text-muted" style="font-size: 0.85rem;">Delivery Address</label>
                    <textarea class="form-control bg-light border-0 px-3 py-2 fw-medium" id="address" name="address" rows="2" placeholder="123 Main Street, City"></textarea>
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
                    <i class="ph-bold ph-check-circle"></i> Create Order
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Product Data JSON for JS -->
<script>
    const productsData = <?php echo json_encode($products); ?>;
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
                    const stock = parseInt(product.stock_level);
                    const subtotal = price * qty;
                    total += subtotal;
                    
                    subtotalSpan.textContent = formatCurrency(subtotal);
                    
                    if (qty > stock) {
                        errorBadge.innerHTML = '<span class="badge bg-danger rounded-pill px-3 py-2"><i class="ph-bold ph-warning-circle align-middle me-1"></i>Out of Stock (Only ' + stock + ' left)</span>';
                        hasError = true;
                    } else if (qty > 0) {
                        errorBadge.innerHTML = '<span class="badge bg-success rounded-pill px-3 py-2"><i class="ph-bold ph-check-circle align-middle me-1"></i>In Stock</span>';
                    } else {
                        errorBadge.innerHTML = '';
                    }
                }
            } else {
                if(subtotalSpan) subtotalSpan.textContent = 'LKR 0.00';
            }
        });
        
        grandTotalDisplay.textContent = formatCurrency(total);
        if (hasError) {
            submitBtn.disabled = true;
            submitBtn.style.opacity = "0.5";
        } else {
            submitBtn.disabled = false;
            submitBtn.style.opacity = "1";
        }
    }

    function addOrderItemRow() {
        itemCounter++;
        const rowId = `item-row-${itemCounter}`;
        
        const row = document.createElement('div');
        row.className = 'order-item-row p-3 mb-3 bg-light rounded shadow-sm position-relative';
        row.id = rowId;
        
        let optionsHtml = '<option value="" disabled selected>Select a product...</option>';
        productsData.forEach(p => {
            optionsHtml += `<option value="${p.id}" data-price="${p.price}" data-stock="${p.stock_level}">${p.name} (LKR ${parseFloat(p.price).toFixed(2)})</option>`;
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
                    <input type="number" name="quantity[]" class="form-control border-0 px-3 py-2 fw-medium qty-input" min="1" required placeholder="Qty">
                </div>
                <div class="col-md-2 text-center text-md-start">
                    <label class="form-label text-muted fw-bold d-block" style="font-size: 0.75rem; text-transform: uppercase;">Status</label>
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
        
        // Auto focus
        productSelect.focus();
    }

    // Add first row by default
    addOrderItemRow();

    // Setup Add Item button
    addItemBtn.addEventListener('click', addOrderItemRow);
    
    // Prevent form submit on Enter
    document.getElementById('orderForm').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
        }
    });
});
</script>

<?php include '../includes/footer.php'; ?>

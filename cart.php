<?php
// cart.php
// Shopping cart with session management, totals, and checkout
// Author: Dave Martinez
// Online Vintage Beer Store

session_start();
$pageTitle = "Shopping Cart";
require_once 'config.php';
require_once 'header.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle quantity update
if (isset($_POST['update_qty'])) {
    $productId = (int)$_POST['product_id'];
    $qty = max(0, (int)$_POST['qty']);
    if ($qty === 0) {
        unset($_SESSION['cart'][$productId]);
    } else {
        $_SESSION['cart'][$productId] = $qty;
    }
    header("Location: cart.php");
    exit;
}

// Handle remove
if (isset($_POST['remove'])) {
    $productId = (int)$_POST['product_id'];
    unset($_SESSION['cart'][$productId]);
    header("Location: cart.php");
    exit;
}

// Handle checkout
if (isset($_POST['checkout'])) {
    $_SESSION['cart'] = [];
    header("Location: catalog.php?checkedout=1");
    exit;
}

// Build cart items with product details
$cartItems = [];
$subtotal = 0;

if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id IN ($placeholders)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($products as $product) {
        $qty = $_SESSION['cart'][$product['product_id']];
        $total = $qty * $product['cost'];
        $subtotal += $total;
        $cartItems[] = [
            'product' => $product,
            'qty' => $qty,
            'total' => $total
        ];
    }
}

$tax = $subtotal * 0.05;
$shipping = $subtotal * 0.10;
$grandTotal = $subtotal + $tax + $shipping;
?>

<h2>Shopping Cart</h2>

<?php if (empty($cartItems)): ?>
    <p>Your cart is empty.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Product ID</th>
            <th>Name</th>
            <th>Qty</th>
            <th>Cost</th>
            <th>Total</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($cartItems as $item): ?>
            <tr>
                <td><?php echo htmlspecialchars($item['product']['product_id']); ?></td>
                <td><?php echo htmlspecialchars($item['product']['name']); ?></td>
                <td>
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="product_id" value="<?php echo $item['product']['product_id']; ?>">
                        <input type="number" name="qty" value="<?php echo $item['qty']; ?>" min="0" style="width:50px;">
                        <button type="submit" name="update_qty">Update</button>
                    </form>
                </td>
                <td>$<?php echo number_format($item['product']['cost'], 2); ?></td>
                <td>$<?php echo number_format($item['total'], 2); ?></td>
                <td>
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="product_id" value="<?php echo $item['product']['product_id']; ?>">
                        <button type="submit" name="remove">Remove</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="totals" style="margin-top:20px; padding:15px; background:#e7f3ff; border-radius:6px; max-width:400px;">
        <p><strong>Subtotal:</strong> $<?php echo number_format($subtotal, 2); ?></p>
        <p><strong>Tax (5%):</strong> $<?php echo number_format($tax, 2); ?></p>
        <p><strong>Shipping & Handling (10%):</strong> $<?php echo number_format($shipping, 2); ?></p>
        <p><strong>Order Total:</strong> $<?php echo number_format($grandTotal, 2); ?></p>
        <form method="post">
            <button type="submit" name="checkout">Check Out</button>
        </form>
    </div>
<?php endif; ?>

<p style="margin-top:20px;"><a href="catalog.php">Continue Shopping</a></p>

<?php require_once 'footer.php'; ?>

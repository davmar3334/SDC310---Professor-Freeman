<?php
// catalog.php
// Product catalog with live database data and cart quantity display
// Author: Dave Martinez
// Online Vintage Beer Store

session_start();
$pageTitle = "Product Catalog";
require_once 'config.php';
require_once 'header.php';

// Initialize cart session if needed
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle add to cart
if (isset($_POST['add_to_cart'])) {
    $productId = (int)$_POST['product_id'];
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId]++;
    } else {
        $_SESSION['cart'][$productId] = 1;
    }
    header("Location: catalog.php");
    exit;
}

// Handle quantity adjustment from catalog
if (isset($_POST['update_qty'])) {
    $productId = (int)$_POST['product_id'];
    $qty = max(0, (int)$_POST['qty']);
    if ($qty === 0) {
        unset($_SESSION['cart'][$productId]);
    } else {
        $_SESSION['cart'][$productId] = $qty;
    }
    header("Location: catalog.php");
    exit;
}

// Retrieve products
$stmt = $pdo->query("SELECT * FROM products ORDER BY product_id");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Product Catalog</h2>
<p>Select quantities and add items to your cart.</p>

<table>
    <tr>
        <th>Product ID</th>
        <th>Name</th>
        <th>Description</th>
        <th>Cost</th>
        <th>Qty in Cart</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($products as $product): 
        $qty = $_SESSION['cart'][$product['product_id']] ?? 0;
    ?>
        <tr>
            <td><?php echo htmlspecialchars($product['product_id']); ?></td>
            <td><?php echo htmlspecialchars($product['name']); ?></td>
            <td><?php echo htmlspecialchars($product['description']); ?></td>
            <td>$<?php echo number_format($product['cost'], 2); ?></td>
            <td><?php echo $qty; ?></td>
            <td>
                <form method="post" style="display:inline;">
                    <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                    <button type="submit" name="add_to_cart">Add</button>
                </form>
                <form method="post" style="display:inline;">
                    <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                    <input type="number" name="qty" value="<?php echo $qty; ?>" min="0" style="width:50px;">
                    <button type="submit" name="update_qty">Update</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<p style="margin-top:20px;"><a href="cart.php">View Shopping Cart</a></p>

<?php require_once 'footer.php'; ?>

<?php
session_start();
require_once 'includes/db_connection.php';
$pageTitle = "Shopping Cart";
include 'includes/header.php';
include 'includes/navbar.php';

$cartItems = [];
$unavailableItems = [];
$subtotal = 0;

// Read the real session cart and query the database!
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $pid = $item['product_id'];
        
        // Fetch the REAL product from the database
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$pid]);
        $product = $stmt->fetch();
        
        if ($product) {
            $product['cart_id'] = $item['cart_id']; 
            $product['quantity'] = $item['quantity'];
            $product['color'] = $item['color'];
            $product['size'] = $item['size'];
            // Map the database image column
            $product['img'] = $product['image_url']; 
            
            $cartItems[] = $product;
            $subtotal += ($product['price'] * $item['quantity']);
        } else {
            // Product was deleted from DB (A-T11)
            $unavailableItems[] = $item;
        }
    }
}

$shipping = ($subtotal > 10000 || $subtotal == 0) ? 0 : 500;
$total = $subtotal + $shipping;
?>

<div class="container py-5 my-3">
    <h2 class="display-6 fw-bold mb-4">Your Shopping Cart</h2>
    
    <div class="row g-5">
        <div class="col-lg-8">
            <div class="card bg-secondary-dark border-0 shadow-sm animate-on-scroll">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover mb-0 align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col" class="ps-4 py-3 text-muted fw-normal">Product</th>
                                    <th scope="col" class="py-3 text-muted fw-normal">Price</th>
                                    <th scope="col" class="py-3 text-muted fw-normal">Quantity</th>
                                    <th scope="col" class="py-3 text-muted fw-normal">Total</th>
                                    <th scope="col" class="pe-4 py-3 text-muted fw-normal text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($cartItems) && empty($unavailableItems)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted empty-cart-msg">Your cart is completely empty.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($unavailableItems as $uItem): ?>
                                    <tr class="table-warning" id="unavailable-cart-item">
                                        <td class="ps-4 py-3" colspan="4">
                                            <span class="badge bg-danger me-2">Notice</span>
                                            <strong class="text-dark">Item no longer available</strong>
                                            <span class="text-muted small ms-2">(Product #<?php echo $uItem['product_id']; ?> was removed from inventory)</span>
                                        </td>
                                        <td class="pe-4 py-3 text-end">
                                            <a href="cart_action.php?action=remove&cart_id=<?php echo $uItem['cart_id']; ?>" class="btn btn-sm btn-outline-danger">
                                                <i class="fa-solid fa-trash-can me-1"></i> Remove
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>

                                    <?php foreach($cartItems as $item): ?>
                                    <tr class="cart-item-row" id="cart-item-<?php echo $item['cart_id']; ?>">
                                        <td class="ps-4 py-4">
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo htmlspecialchars($item['img']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="rounded bg-dark" style="width: 70px; height: 90px; object-fit: cover;">
                                                <div class="ms-3">
                                                    <h6 class="mb-1"><a href="product.php?id=<?php echo $item['id']; ?>" class="text-light text-decoration-none hover-gold cart-item-name"><?php echo htmlspecialchars($item['name']); ?></a></h6>
                                                    <small class="text-muted d-block">Color: <?php echo htmlspecialchars($item['color']); ?></small>
                                                    <small class="text-muted d-block">Size: <?php echo htmlspecialchars($item['size']); ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 text-light cart-item-price">Rs. <?php echo number_format($item['price'], 2); ?></td>
                                        <td class="py-4">
                                            <div class="input-group input-group-sm" style="width: 110px;">
                                                <a href="cart_action.php?action=decrease&cart_id=<?php echo $item['cart_id']; ?>" class="btn btn-outline-secondary px-2 btn-cart-minus" title="Decrease Quantity">-</a>
                                                <input type="text" class="form-control text-center bg-dark text-light border-secondary item-qty-input" value="<?php echo $item['quantity']; ?>" readonly>
                                                <a href="cart_action.php?action=increase&cart_id=<?php echo $item['cart_id']; ?>" class="btn btn-outline-secondary px-2 btn-cart-plus" title="Increase Quantity">+</a>
                                            </div>
                                        </td>
                                        <td class="py-4 text-gold fw-bold cart-item-total">Rs. <?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                        <td class="pe-4 py-4 text-end">
                                            <a href="cart_action.php?action=remove&cart_id=<?php echo $item['cart_id']; ?>" class="btn btn-sm btn-outline-danger rounded-circle btn-cart-remove" title="Remove Item">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-between mt-4">
                <a href="shop.php" class="btn btn-outline-light rounded-pill px-4"><i class="fa-solid fa-arrow-left me-2"></i>Continue Shopping</a>
                <a href="cart.php" class="btn btn-outline-secondary rounded-pill px-4"><i class="fa-solid fa-rotate-right me-2"></i>Update Cart</a>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card bg-secondary-dark border-0 shadow-sm sticky-top animate-on-scroll" style="top: 100px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Order Summary</h5>
                    
                    <div class="d-flex justify-content-between mb-3 text-muted">
                        <span>Subtotal</span>
                        <span class="text-light">Rs. <?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-3 text-muted">
                        <span>Shipping</span>
                        <span class="text-light"><?php echo $shipping == 0 ? '<span class="text-success">Free</span>' : 'Rs. ' . number_format($shipping, 2); ?></span>
                    </div>
                    
                    <hr class="border-secondary my-4">
                    
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold fs-5 text-light">Total</span>
                        <span class="fw-bold fs-5 text-gold">Rs. <?php echo number_format($total, 2); ?></span>
                    </div>
                    
                    <a href="checkout.php" class="btn btn-gold w-100 rounded-pill py-3 fw-bold fs-6 <?php echo ($subtotal == 0) ? 'disabled' : ''; ?>">Proceed to Checkout</a>
                    
                    <div class="mt-4 pt-3 border-top border-secondary text-center">
                        <p class="text-muted small mb-2">We Accept</p>
                        <div class="d-flex justify-content-center gap-2 text-muted fs-4">
                            <i class="fa-brands fa-cc-visa"></i>
                            <i class="fa-brands fa-cc-mastercard"></i>
                            <i class="fa-brands fa-cc-paypal"></i>
                            <i class="fa-brands fa-cc-apple-pay"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
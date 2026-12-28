<?php
session_start();
require_once 'includes/db_connection.php';
$pageTitle = "Checkout";


$subtotal = 0;
$cartItems = [];
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $pid = $item['product_id'];
        
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$pid]);
        $product = $stmt->fetch();
        
        if ($product) {
            $product['quantity'] = $item['quantity'];
            $product['size'] = $item['size'];
            $product['img'] = $product['image_url'];
            
            $cartItems[] = $product;
            $subtotal += ($product['price'] * $item['quantity']);
        }
    }
}

$shipping = ($subtotal > 10000 || $subtotal == 0) ? 0 : 500;
$total = $subtotal + $shipping;


if ($subtotal == 0 && $_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: cart.php");
    exit();
}


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;
    $status = 'Pending';
    $order_number = 'ORD-' . strtoupper(uniqid());
    
   
    $address_1 = trim($_POST['address_1'] ?? '');
    $address_2 = trim($_POST['address_2'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $province = trim($_POST['province'] ?? '');
    $postal = trim($_POST['postal_code'] ?? '');
    
    $shipping_address = $address_1;
    if (!empty($address_2)) {
        $shipping_address .= ", " . $address_2;
    }
    $shipping_address .= ", " . $city . ", " . $province . " - " . $postal;
    
    $billing_address = $shipping_address;
    
    try {
        $stmt = $pdo->prepare("INSERT INTO orders (order_number, user_id, total_amount, status, shipping_address, billing_address) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$order_number, $user_id, $total, $status, $shipping_address, $billing_address]);
        
        unset($_SESSION['cart']);
        echo "<script>alert('Order Placed Successfully! Your Order ID is: " . $order_number . "'); window.location.href='index.php';</script>";
        exit();
    } catch (PDOException $e) {
        $error_msg = "DATABASE ERROR: " . $e->getMessage();
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container py-5 my-3">
    <div class="text-center mb-5">
        <h2 class="display-6 fw-bold">Checkout</h2>
        <div class="d-flex justify-content-center align-items-center mt-3 text-muted small">
            <span class="text-gold"><i class="fa-solid fa-cart-shopping me-1"></i> Cart</span>
            <div class="mx-3 border-bottom border-gold" style="width: 30px;"></div>
            <span class="text-light fw-bold"><i class="fa-solid fa-truck fast me-1"></i> Delivery</span>
            <div class="mx-3 border-bottom border-secondary" style="width: 30px;"></div>
            <span><i class="fa-solid fa-credit-card me-1"></i> Payment</span>
        </div>
    </div>

    <form action="checkout.php" method="POST">
        <div class="row g-5">
            
            <div class="col-lg-7">
                <?php if(isset($error_msg)): ?>
                    <div class="alert alert-danger"><?php echo $error_msg; ?></div>
                <?php endif; ?>

                <div class="card bg-secondary-dark border-0 shadow-sm mb-4 animate-on-scroll">
                    <div class="card-body p-4 p-md-5">
                        <h4 class="fw-bold mb-4">Delivery Information</h4>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-light small">First Name</label>
                                <input type="text" name="first_name" class="form-control rounded-pill px-4" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-light small">Last Name</label>
                                <input type="text" name="last_name" class="form-control rounded-pill px-4" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-light small">Email Address</label>
                                <input type="email" name="email" class="form-control rounded-pill px-4" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-light small">Phone Number</label>
                                <input type="text" name="phone" class="form-control rounded-pill px-4" required>
                            </div>
                            <div class="col-12 mt-4">
                                <h5 class="fw-bold mb-3 fs-6">Shipping Address</h5>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-light small">Address Line 1</label>
                                <input type="text" name="address_1" class="form-control rounded-pill px-4" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-light small">Address Line 2 (Optional)</label>
                                <input type="text" name="address_2" class="form-control rounded-pill px-4">
                            </div>
                            <div class="col-md-5">
                                <label class="form-label text-light small">City</label>
                                <input type="text" name="city" class="form-control rounded-pill px-4" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-light small">Province / District</label>
                                <select name="province" class="form-select rounded-pill px-4 text-light" required>
                                    <option value="">Select...</option>
                                    <option value="Western">Western</option>
                                    <option value="Central">Central</option>
                                    <option value="Southern">Southern</option>
                                    <option value="Northern">Northern</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-light small">Postal Code</label>
                                <input type="text" name="postal_code" class="form-control rounded-pill px-4" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card bg-secondary-dark border-0 shadow-sm animate-on-scroll">
                    <div class="card-body p-4 p-md-5">
                        <h4 class="fw-bold mb-4">Payment Method</h4>
                        
                        <div class="form-check mb-3 p-3 border border-secondary rounded">
                            <input class="form-check-input ms-1 mt-2" type="radio" name="payment_method" id="payOnline" value="Online" checked>
                            <label class="form-check-label ms-2 d-flex flex-column w-100" for="payOnline">
                                <span class="fw-bold text-light d-flex justify-content-between align-items-center">
                                    Credit / Debit Card
                                    <span class="text-gold fs-5"><i class="fa-brands fa-cc-visa me-1"></i><i class="fa-brands fa-cc-mastercard"></i></span>
                                </span>
                                <span class="small text-muted">Pay securely using your card</span>
                            </label>
                        </div>
                        
                        <div class="form-check p-3 border border-secondary rounded">
                            <input class="form-check-input ms-1 mt-2" type="radio" name="payment_method" id="payCOD" value="COD">
                            <label class="form-check-label ms-2 d-flex flex-column" for="payCOD">
                                <span class="fw-bold text-light">Cash on Delivery</span>
                                <span class="small text-muted">Pay with cash upon delivery.</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card bg-dark border border-secondary shadow-sm sticky-top animate-on-scroll" style="top: 100px;">
                    <div class="card-body p-4 p-md-5">
                        <h4 class="fw-bold mb-4">Your Order</h4>
                        
                        <?php foreach($cartItems as $item): ?>
                        <div class="d-flex align-items-center mb-3 pb-3 border-bottom border-secondary border-opacity-50">
                            <div class="position-relative">
                                <img src="<?php echo $item['img']; ?>" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-gold text-dark border border-dark"><?php echo $item['quantity']; ?></span>
                            </div>
                            <div class="ms-3 flex-grow-1">
                                <h6 class="mb-0 small text-light"><?php echo $item['name']; ?></h6>
                                <small class="text-muted">Size: <?php echo htmlspecialchars($item['size']); ?></small>
                            </div>
                            <div class="text-end">
                                <span class="text-light small">Rs. <?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        
                        <div class="d-flex justify-content-between mb-2 mt-4 text-muted small">
                            <span>Subtotal</span>
                            <span class="text-light">Rs. <?php echo number_format($subtotal, 2); ?></span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-4 text-muted small">
                            <span>Shipping</span>
                            <span class="text-light"><?php echo $shipping == 0 ? '<span class="text-success">Free</span>' : 'Rs. ' . number_format($shipping, 2); ?></span>
                        </div>
                        
                        <hr class="border-secondary mb-4">
                        
                        <div class="d-flex justify-content-between mb-5">
                            <span class="fw-bold fs-5 text-light">Total</span>
                            <span class="fw-bold fs-4 text-gold">Rs. <?php echo number_format($total, 2); ?></span>
                        </div>
                        
                        <button type="submit" name="place_order" class="btn btn-gold w-100 rounded-pill py-3 fw-bold fs-6 shadow-lg hover-gold">Place Order</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
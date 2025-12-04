<?php
session_start();
include 'includes/database.php';
include 'includes/header.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$product_id = $_GET['id'];

// Fetch product details
$stmt_product = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt_product->execute([$product_id]);
$product = $stmt_product->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header('Location: index.php?error=productnotfound');
    exit();
}

// Fetch reviews for this product
$stmt_reviews = $pdo->prepare("SELECT pr.*, c.name as customer_name FROM product_reviews pr JOIN customers c ON pr.customer_id = c.id WHERE pr.product_id = ? ORDER BY pr.created_at DESC");
$stmt_reviews->execute([$product_id]);
$reviews = $stmt_reviews->fetchAll(PDO::FETCH_ASSOC);

// Calculate average rating
$average_rating = 0;
if (count($reviews) > 0) {
    $total_rating = 0;
    foreach ($reviews as $review) {
        $total_rating += $review['rating'];
    }
    $average_rating = $total_rating / count($reviews);
}

// Check if current user has already reviewed this product
$user_has_reviewed = false;
if (isset($_SESSION['user_id'])) {
    $stmt_check_review = $pdo->prepare("SELECT id FROM product_reviews WHERE product_id = ? AND customer_id = ?");
    $stmt_check_review->execute([$product_id, $_SESSION['user_id']]);
    if ($stmt_check_review->fetch()) {
        $user_has_reviewed = true;
    }
}

// Flash messages for review submission
$success_message = '';
if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
$error_message = '';
if (isset($_SESSION['error_message'])) {
    $error_message = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}

?>

<div class="container my-5">
    <div class="row">
        <div class="col-md-3">
            <div class="img-container-square shadow-sm rounded">
                <img src="assets/img/<?php echo htmlspecialchars($product['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
            </div>
        </div>
        <div class="col-md-9">
            <h1 class="mb-3"><?php echo htmlspecialchars($product['name']); ?></h1>
            <p class="lead">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></p>
            
            <div class="mb-3">
                <?php if ($average_rating > 0): ?>
                    <span class="text-warning">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <?php if ($i <= round($average_rating)): ?>
                                <i class="fas fa-star"></i>
                            <?php else: ?>
                                <i class="far fa-star"></i>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </span>
                    <span class="text-muted">(<?php echo number_format($average_rating, 1); ?> dari 5 bintang - <?php echo count($reviews); ?> ulasan)</span>
                <?php else: ?>
                    <span class="text-muted">Belum ada ulasan.</span>
                <?php endif; ?>
            </div>

            <p><?php echo htmlspecialchars($product['description']); ?></p>

            <div class="mb-3">
                <strong>Stok:</strong> 
                <?php if ($product['stock'] > 0): ?>
                    <span class="badge bg-success">Tersedia (<?php echo $product['stock']; ?>)</span>
                <?php else: ?>
                    <span class="badge bg-danger">Stok Habis</span>
                <?php endif; ?>
            </div>

            <div class="d-flex align-items-center">
                <?php if ($product['stock'] > 0): ?>
                    <button class="btn btn-primary btn-lg me-2 add-to-cart-btn" data-product-id="<?php echo $product['id']; ?>">
                        <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                    </button>
                    <button class="btn btn-success btn-lg open-buy-now-modal-btn" data-bs-toggle="modal" data-bs-target="#buyNowModal" data-product-id="<?php echo $product['id']; ?>" data-product-name="<?php echo htmlspecialchars($product['name']); ?>" data-product-price="<?php echo $product['price']; ?>">
                        Beli Sekarang
                    </button>
                <?php else: ?>
                    <button class="btn btn-secondary btn-lg disabled w-100">Stok Habis</button>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <hr class="my-5">

    <div class="row">
        <div class="col-12">
            <h3 class="mb-4">Ulasan Pelanggan (<?php echo count($reviews); ?>)</h3>

            <?php if ($success_message): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo $success_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if ($error_message): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $error_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['user_id'])): // Only show form if logged in ?>
                <?php if (!$user_has_reviewed): // Only show form if user hasn't reviewed yet ?>
                    <div class="card mb-4">
                        <div class="card-header">Berikan Ulasan Anda</div>
                        <div class="card-body">
                            <form action="submit_review.php" method="POST">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <div class="mb-3">
                                    <label for="rating" class="form-label">Rating Bintang</label>
                                    <select class="form-select" id="rating" name="rating" required>
                                        <option value="">Pilih Rating</option>
                                        <option value="5">5 Bintang - Sangat Bagus</option>
                                        <option value="4">4 Bintang - Bagus</option>
                                        <option value="3">3 Bintang - Cukup</option>
                                        <option value="2">2 Bintang - Kurang</option>
                                        <option value="1">1 Bintang - Buruk</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="review_text" class="form-label">Ulasan Anda</label>
                                    <textarea class="form-control" id="review_text" name="review_text" rows="3" placeholder="Tulis ulasan Anda di sini..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Kirim Ulasan</button>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">Anda sudah memberikan ulasan untuk produk ini.</div>
                <?php endif; ?>
            <?php else: ?>
                <div class="alert alert-info">Silakan <a href="login.php">login</a> untuk memberikan ulasan.</div>
            <?php endif; ?>

            <?php if (count($reviews) > 0): ?>
                <?php foreach ($reviews as $review): ?>
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title mb-1">
                                <?php echo htmlspecialchars($review['customer_name']); ?>
                                <small class="text-muted float-end"><?php echo date('d M Y', strtotime($review['created_at'])); ?></small>
                            </h5>
                            <div class="text-warning mb-2">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <?php if ($i <= $review['rating']): ?>
                                        <i class="fas fa-star"></i>
                                    <?php else: ?>
                                        <i class="far fa-star"></i>
                                    <?php endif; ?>
                                <?php endfor; ?>
                            </div>
                            <p class="card-text"><?php echo nl2br(htmlspecialchars($review['review_text'])); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted">Belum ada ulasan untuk produk ini.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Buy Now Modal (same as index.php) -->
<div class="modal fade" id="buyNowModal" tabindex="-1" aria-labelledby="buyNowModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="buyNowModalLabel">Beli <span id="modalProductName"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Harga: Rp <span id="modalProductPrice"></span></p>
                <div class="mb-3">
                    <label for="productQuantity" class="form-label">Jumlah:</label>
                    <input type="number" class="form-control" id="productQuantity" value="1" min="1">
                </div>
                <p>Total Harga: Rp <span id="modalTotalPrice"></span></p>
                <input type="hidden" id="modalProductId">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="addToCartFromModalBtn">Lanjutkan Pemesanan</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
    const openBuyNowModalButtons = document.querySelectorAll('.open-buy-now-modal-btn');
    const cartCount = document.getElementById('cart-count');

    // For the '+' button (direct add to cart)
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function () {
            const productId = this.dataset.productId;
            const actionContainer = this.closest('.product-actions');

            const formData = new FormData();
            formData.append('product_id', productId);
            formData.append('quantity', 1); // Default quantity for '+' button

            fetch('ajax_add_to_cart.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.redirect_url) {
                    alert(data.message); // Show the message from the server
                    window.location.href = data.redirect_url; // Redirect to login page
                } else if (data.success) {
                    cartCount.textContent = data.cart_count;
                    // Optionally, update the button to show 'Added'
                    // actionContainer.innerHTML = '<span class="btn btn-success disabled"><i class="fas fa-check"></i> Ditambahkan</span>';
                } else {
                    alert('Gagal menambahkan produk ke keranjang: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menambahkan produk.');
            });
        });
    });

    // For the 'Beli Sekarang' button (opens modal)
    openBuyNowModalButtons.forEach(button => {
        button.addEventListener('click', function () {
            const productId = this.dataset.productId;
            const productName = this.dataset.productName;
            const productPrice = parseFloat(this.dataset.productPrice);

            document.getElementById('modalProductId').value = productId;
            document.getElementById('modalProductName').textContent = productName;
            document.getElementById('modalProductPrice').textContent = productPrice.toLocaleString('id-ID');
            document.getElementById('productQuantity').value = 1; // Reset quantity
            updateModalTotalPrice(productPrice);
        });
    });

    // Quantity change listener in modal
    document.getElementById('productQuantity').addEventListener('input', function () {
        const productPrice = parseFloat(document.getElementById('modalProductPrice').textContent.replace(/[^0-9,-]+/g,"").replace(",",".")); // Remove thousand separators and handle comma as decimal
        updateModalTotalPrice(productPrice);
    });

    function updateModalTotalPrice(productPrice) {
        const quantity = parseInt(document.getElementById('productQuantity').value);
        const total = productPrice * quantity;
        document.getElementById('modalTotalPrice').textContent = total.toLocaleString('id-ID');
    }

    // Add to Cart button in modal
    document.getElementById('addToCartFromModalBtn').addEventListener('click', function () {
        const productId = document.getElementById('modalProductId').value;
        const quantity = parseInt(document.getElementById('productQuantity').value);

        if (quantity < 1) {
            alert('Jumlah produk minimal 1.');
            return;
        }

        const buyNowModal = bootstrap.Modal.getInstance(document.getElementById('buyNowModal'));
        if (buyNowModal) {
            buyNowModal.hide();
        }
        // Redirect directly to checkout.php with product_id and quantity
        window.location.href = `checkout.php?buy_now_product_id=${productId}&buy_now_quantity=${quantity}`;
    });
});
</script>

<?php include 'includes/footer.php'; ?>

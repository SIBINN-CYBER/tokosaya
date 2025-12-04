<?php
session_start();
include 'includes/database.php';
include 'includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="sidebar-overlay" id="sidebar-overlay"></div>
        <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
            <div class="position-sticky pt-3">
                <div class="d-flex justify-content-between align-items-center px-3 d-md-none">
                    <h6 class="sidebar-heading">Kategori</h6>
                    <button type="button" class="btn-close" id="sidebar-close-btn" aria-label="Close"></button>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link <?php echo !isset($_GET['category']) ? 'active' : ''; ?>" href="index.php">
                            <i class="fas fa-utensils"></i> Semua Produk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo (isset($_GET['category']) && $_GET['category'] == 'makanan') ? 'active' : ''; ?>" href="index.php?category=makanan">
                            <i class="fas fa-drumstick-bite"></i> Makanan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo (isset($_GET['category']) && $_GET['category'] == 'camilan') ? 'active' : ''; ?>" href="index.php?category=camilan">
                            <i class="fas fa-cookie-bite"></i> Camilan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo (isset($_GET['category']) && $_GET['category'] == 'kue') ? 'active' : ''; ?>" href="index.php?category=kue">
                            <i class="fas fa-birthday-cake"></i> Kue
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">
                    <?php 
                    if (isset($_GET['q']) && !empty($_GET['q'])) {
                        echo 'Hasil Pencarian untuk: "' . htmlspecialchars($_GET['q']) . '"';
                    } else {
                        echo 'Produk Kami';
                    }
                    ?>
                </h1>
                <button class="btn btn-outline-primary d-md-none" id="sidebar-toggle-btn">
                    <i class="fas fa-filter"></i> Filter Kategori
                </button>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 row-cols-lg-5 g-4">
                <?php
                $sql = "SELECT * FROM products";
                $conditions = [];
                $params = [];
                $is_search = false;

                // Category filter
                if (isset($_GET['category']) && !empty($_GET['category'])) {
                    $category = $_GET['category'];
                    // Ensure the category exists in the database (e.g., 'makanan', 'camilan', 'kue')
                    if (in_array($category, ['makanan', 'camilan', 'kue'])) {
                        $conditions[] = "category = ?";
                        $params[] = $category;
                    }
                }

                // Search filter
                if (isset($_GET['q']) && !empty($_GET['q'])) {
                    $is_search = true;
                    $search_query = "%" . $_GET['q'] . "%"; // FIX: Use % for wildcard search
                    $conditions[] = "(name LIKE ? OR description LIKE ?)";
                    $params[] = $search_query;
                    $params[] = $search_query;
                }

                // Combine conditions
                if (!empty($conditions)) {
                    $sql .= " WHERE " . implode(' AND ', $conditions);
                }

                $sql .= " ORDER BY name";

                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);

                if ($stmt->rowCount() > 0) {
                    while ($row = $stmt->fetch()) {
                ?>
                    <div class="col">
                        <div class="card product-card-grid h-100">
                            <div class="img-container-square">
                                <img src="assets/img/<?php echo $row['image']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['name']); ?>">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?php echo htmlspecialchars($row['name']); ?></h5>
                                <p class="card-text flex-grow-1"><?php echo htmlspecialchars($row['description']); ?></p>
                                <p class="price mt-auto">Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></p>
                                <div class="product-actions d-flex align-items-center">
                                    <?php if (!isset($row['stock']) || $row['stock'] > 0): // Defensive check for stock ?>
                                        <button class="btn btn-primary btn-plus add-to-cart-btn" data-product-id="<?php echo $row['id']; ?>">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                        <button class="btn btn-buy-now ms-2 open-buy-now-modal-btn" data-bs-toggle="modal" data-bs-target="#buyNowModal" data-product-id="<?php echo $row['id']; ?>" data-product-name="<?php echo htmlspecialchars($row['name']); ?>" data-product-price="<?php echo $row['price']; ?>">Beli Sekarang</button>
                                    <?php else: ?>
                                        <button class="btn btn-secondary disabled w-100">Stok Habis</button>
                                    <?php endif; ?>
                                </div>
                                <div class="mt-2">
                                    <a href="product_detail.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-info btn-sm w-100">Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                    }
                } else {
                    if ($is_search) {
                        echo "<p class='text-center'>Produk yang cocok dengan pencarian Anda tidak ditemukan.</p>";
                    } else {
                        echo "<p class='text-center'>Belum ada produk yang tersedia.</p>";
                    }
                }
                ?>
            </div>
        </main>
    </div>
</div>

<!-- Buy Now Modal -->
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
                    actionContainer.innerHTML = '<span class="btn btn-success disabled"><i class="fas fa-check"></i> Ditambahkan</span>';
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

    // Mobile Sidebar Toggle Functionality
    const sidebarToggleBtn = document.getElementById('sidebar-toggle-btn');
    const sidebarCloseBtn = document.getElementById('sidebar-close-btn');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');

    if (sidebarToggleBtn) {
        sidebarToggleBtn.addEventListener('click', function() {
            sidebar.classList.add('show');
            overlay.classList.add('show');
        });
    }

    if (sidebarCloseBtn) {
        sidebarCloseBtn.addEventListener('click', function() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });
    }

    if (overlay) {
        overlay.addEventListener('click', function() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });
    }
});
</script>


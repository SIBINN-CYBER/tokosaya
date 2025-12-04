<?php
session_start();
include 'includes/database.php';
include 'includes/header.php';
?>

<div class="container">
    <h2 class="mb-4">Keranjang Belanja</h2>

    <?php if (!empty($_SESSION['cart'])): ?>
        <div class="card">
            <div class="card-body">
                <form action="cart_action.php?action=update" method="post" id="updateForm">
                    <input type="hidden" name="update_cart" value="1">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th style="width: 50px;" class="text-center"><input type="checkbox" id="selectAll"></th>
                                <th colspan="2">Produk</th>
                                <th>Harga</th>
                                <th style="width: 120px;">Jumlah</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $total = 0;
                            foreach ($_SESSION['cart'] as $id => $item):
                                $subtotal = $item['price'] * $item['quantity'];
                                $total += $subtotal;
                            ?>
                                <tr>
                                    <td class="text-center"><input type="checkbox" name="selected_products[]" value="<?php echo $id; ?>" class="product-checkbox"></td>
                                    <td style="width: 100px;">
                                        <div class="square-image-wrapper">
                                            <img src="assets/img/<?php echo $item['image']; ?>" class="img-fluid rounded" alt="<?php echo htmlspecialchars($item['name']); ?>" style="width: 100px; height: 100px; object-fit: cover;">
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                                    <td>Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                                    <td>
                                        <input type="number" name="quantities[<?php echo $id; ?>]" class="form-control text-center product-quantity" value="<?php echo $item['quantity']; ?>" min="1" data-product-id="<?php echo $id; ?>" data-product-price="<?php echo $item['price']; ?>">
                                    </td>
                                    <td class="text-end">
                                        <a href="cart_action.php?action=remove&id=<?php echo $id; ?>" class="btn btn-outline-danger btn-sm"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <button type="submit" class="btn btn-success">Perbarui</button>
                            <a href="cart_action.php?action=clear" class="btn btn-outline-secondary">Kosongkan</a>
                        </div>
                        <div class="text-end d-none" id="cartTotalDisplay">
                            <h5 class="mb-0">Total Dipilih: Rp <span id="selectedCartTotal">0</span></h5>
                        </div>
                    </div>
                </form>
                <form action="checkout.php" method="post" id="checkoutForm">
                    <div class="text-end mt-2">
                        <button type="submit" class="btn btn-primary">Lanjut ke Pembayaran</button>
                    </div>
                </form>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const selectAllCheckbox = document.getElementById('selectAll');
                const productCheckboxes = document.querySelectorAll('.product-checkbox');
                const productQuantities = document.querySelectorAll('.product-quantity');
                const cartTotalDisplay = document.getElementById('cartTotalDisplay');
                const selectedCartTotalSpan = document.getElementById('selectedCartTotal');

                function updateCartSummary() {
                    let selectedTotal = 0;
                    let anyCheckboxChecked = false;

                    productCheckboxes.forEach(checkbox => {
                        if (checkbox.checked) {
                            anyCheckboxChecked = true;
                            const productId = checkbox.value;
                            const quantityInput = document.querySelector(`.product-quantity[data-product-id="${productId}"]`);
                            const price = parseFloat(quantityInput.dataset.productPrice);
                            const quantity = parseInt(quantityInput.value);
                            selectedTotal += price * quantity;
                        }
                    });

                    selectedCartTotalSpan.textContent = selectedTotal.toLocaleString('id-ID');

                    if (anyCheckboxChecked) {
                        cartTotalDisplay.classList.remove('d-none');
                    } else {
                        cartTotalDisplay.classList.add('d-none');
                    }
                }

                // Event Listeners
                selectAllCheckbox.addEventListener('change', function(e) {
                    productCheckboxes.forEach(checkbox => {
                        checkbox.checked = e.target.checked;
                    });
                    updateCartSummary();
                });

                productCheckboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', updateCartSummary);
                });

                productQuantities.forEach(quantityInput => {
                    quantityInput.addEventListener('change', updateCartSummary);
                    quantityInput.addEventListener('input', updateCartSummary); // For real-time updates
                });

                // Initial update on page load
                updateCartSummary();

                document.getElementById('checkoutForm').addEventListener('submit', function(e) {
                    const checkboxes = document.querySelectorAll('.product-checkbox:checked');
                    if (checkboxes.length === 0) {
                        e.preventDefault(); // Prevent form submission
                        alert('Mohon pilih setidaknya satu produk untuk melanjutkan ke pembayaran.');
                        return;
                    }

                    // Clear previous hidden inputs if any
                    this.querySelectorAll('input[name="selected_products[]"]').forEach(input => input.remove());

                    // Append selected products as hidden inputs to the checkout form
                    checkboxes.forEach(checkbox => {
                        const hiddenInput = document.createElement('input');
                        hiddenInput.type = 'hidden';
                        hiddenInput.name = 'selected_products[]';
                        hiddenInput.value = checkbox.value;
                        this.appendChild(hiddenInput);
                    });
                });
            });
        </script>
    <?php else: ?>
        <div class="card text-center p-5">
            <div class="card-body">
                <h5 class="card-title">Keranjang Anda Kosong</h5>
                <p class="card-text">Sepertinya Anda belum menambahkan produk apa pun.</p>
                <a href="index.php" class="btn btn-primary">Mulai Belanja</a>
            </div>
        </div>
    <?php endif; ?>

</div>

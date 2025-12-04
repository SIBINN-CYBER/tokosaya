<?php
session_start();
include '../includes/database.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$page_title = "Form Produk";
$is_edit = !empty($product['id']);
$product = [
    'id' => '',
    'name' => '',
        'description' => '',
        'price' => '',
        'category' => '',
        'stock' => 0,
        'image' => ''
    ];
    
    if (isset($_GET['edit'])) {
        $is_edit = true;
        $id_to_edit = $_GET['edit'];
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id_to_edit]);
        if ($product = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // Product found
        } else {
            // Handle error, product not found
            header("Location: products.php?error=notfound");
            exit();
        }
    }
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $category = $_POST['category'];
        $stock = $_POST['stock'];
        $id = $_POST['id']; // Hidden input for ID
    
        $image_name = $_POST['current_image']; // Keep old image by default
    
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
            $file_info = pathinfo($_FILES['image']['name']);
            $ext = strtolower($file_info['extension']);
            if (in_array($ext, $allowed_ext)) {
                $image_name = uniqid('prod_', true) . '.' . $ext;
                $target_path = '../assets/img/' . $image_name;
                move_uploaded_file($_FILES['image']['tmp_name'], $target_path);
            } else {
                // Handle invalid file type error
            }
        }
    
        if (!empty($id)) { // If ID exists, it's an update
            $sql = "UPDATE products SET name=?, description=?, price=?, category=?, stock=?, image=? WHERE id=?";
            $params = [$name, $description, $price, $category, $stock, $image_name, $id];
        } else {
            $sql = "INSERT INTO products (name, description, price, category, stock, image) VALUES (?, ?, ?, ?, ?, ?)";
            $params = [$name, $description, $price, $category, $stock, $image_name];
        }
    
        $stmt = $pdo->prepare($sql);
    
        if ($stmt->execute($params)) {
            header("Location: products.php?success=1");
        } else {
            header("Location: product_form.php?error=dberror");
        }
        exit();
    }
    
    include '../includes/header_admin.php';
    ?>
    
    <div class="container-fluid px-4">
        <h1 class="mt-4"><?php echo $is_edit ? 'Edit' : 'Tambah'; ?> Produk</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="products.php">Produk</a></li>
            <li class="breadcrumb-item active"><?php echo $is_edit ? 'Edit' : 'Tambah'; ?></li>
        </ol>
    
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-edit me-1"></i>
                Formulir Produk
            </div>
            <div class="card-body">
                <form action="product_form.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                    <input type="hidden" name="current_image" value="<?php echo $product['image']; ?>">
    
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                    </div>
    
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                    </div>
    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="price" class="form-label">Harga</label>
                            <input type="number" class="form-control" id="price" name="price" value="<?php echo htmlspecialchars($product['price']); ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="category" class="form-label">Kategori</label>
                            <input type="text" class="form-control" id="category" name="category" value="<?php echo htmlspecialchars($product['category']); ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="stock" class="form-label">Stok</label>
                            <input type="number" class="form-control" id="stock" name="stock" value="<?php echo htmlspecialchars($product['stock']); ?>" required>
                        </div>
                    </div>
    
                    <div class="mb-3">
                        <label for="image" class="form-label">Gambar Produk</label>
                        <input class="form-control" type="file" id="image" name="image">
                        <?php if ($is_edit && !empty($product['image'])):
                        ?>
                            <div class="mt-2">
                                <small>Gambar saat ini:</small><br>
                                <img src="../assets/img/<?php echo $product['image']; ?>" width="150">
                            </div>
                        <?php endif; ?>
                    </div>

                <button type="submit" class="btn btn-dark">Simpan Produk</button>
                <a href="products.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php
include '../includes/footer_admin.php';
?>
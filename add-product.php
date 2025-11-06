<?php 
require_once 'config/db.php';
require_once 'config/session.php';

$sellerId = getCurrentSellerId();


$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $produk = trim($_POST['name'] ?? '');
    $deskripsi = trim($_POST['description'] ?? '');
    $harga = trim($_POST['price'] ?? '');
    $stok = trim($_POST['stock'] ?? '');

    if (empty($produk) || empty($deskripsi) || empty($harga) || empty($stok)) {
        echo $error = 'Harap lengkapi form';
    } else {
            $stmt = $conn->prepare("INSERT INTO products (seller_id, name, description, price, stock) VALUES (?, ?, ?, ? ,?)");
            $stmt->bind_param("issii", $sellerId, $produk, $deskripsi, $harga, $stok);

            if ($stmt->execute()) {
                // $count = $harga * $stok;
                // echo $count;
                $_SESSION['products_product'] = $produk;
                $_SESSION['products_stock'] = $stok;
                header('location: dashboard.php');
                $ido = $produk = $deskripsi = $harga = $stok = '';
                exit();
            }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Seller Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold">Seller Panel</h1>
            <a href="dashboard.php" class="hover:text-gray-200">Kembali ke Dashboard</a>
        </div>
    </nav>

    <div class="max-w-2xl mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Tambah Produk Baru</h2>

            <?php if ($error): ?>
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    <?php echo htmlspecialchars($success); ?>
                    <a href="dashboard.php" class="text-green-600 hover:underline ml-2">Kembali ke dashboard</a>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($name ?? ''); ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="description" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"><?php echo htmlspecialchars($description ?? ''); ?></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                        <input type="number" name="price" value="<?php echo htmlspecialchars($price ?? ''); ?>" step="0.01" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Stok</label>
                        <input type="number" name="stock" value="<?php echo htmlspecialchars($stock ?? ''); ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="submit" class="flex-1 bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 transition">Simpan Produk</button>
                    <a href="dashboard.php" class="flex-1 bg-gray-300 text-gray-700 py-2 rounded-lg font-medium hover:bg-gray-400 transition text-center">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
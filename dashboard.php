<?php 
require_once 'config/db.php';
require_once 'config/session.php';
getCurrentSellerId();


$error = '';
if (isLoggedIn()) {
    $seller_id = $_SESSION['sellers_id'];
    $stmt = $conn->prepare('SELECT name FROM sellers WHERE id = ?');
    $stmt->bind_param('i', $seller_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $seller = $result->fetch_assoc();
    } else {
        requireLogin();
    }
if (isLoggedIn()) {
    // $products_id = $_SESSION['products_id'];
    $seller_id = $_SESSION['sellers_id'];
    $statement = $conn->prepare('SELECT * FROM products WHERE seller_id = ? ORDER BY create_at DESC');
    $statement->bind_param('i', $seller_id);
    $statement->execute();
    $rslt = $statement->get_result();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Seller Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold">Seller Panel</h1>
            <div class="flex items-center gap-4">
                <span>Halo, <?php echo htmlspecialchars($seller['name']); ?></span>
                <a href="logout.php" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded">Logout</a>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-gray-600 text-sm font-medium">Total Produk</h3>
                <p class="text-3xl font-bold text-blue-600 mt-2">
                    <?php 
                    $seller_id = (int)$_SESSION['sellers_id'];
                    $total = $conn->prepare("SELECT COUNT(*) as total_products FROM products WHERE seller_id = ?");
                    $total->bind_param('i', $seller_id);
                    $total->execute();
                    $ttl = $total->get_result()->fetch_assoc();
                    echo $ttl['total_products'] ?? 0;
                    ?>
                </p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-gray-600 text-sm font-medium">Total Stok</h3>
                <p class="text-3xl font-bold text-green-600 mt-2">
                    <?php
                    $stmt = $conn->prepare("SELECT SUM(stock) as total_stock FROM products WHERE seller_id = ?");
                    $stmt->bind_param("i", $seller_id);
                    $stmt->execute();
                    $stock = $stmt->get_result()->fetch_assoc();
                    $stmt->close();
                    echo $stock['total_stock'] ?? 0;
                    ?>
                </p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-gray-600 text-sm font-medium">Total Nilai</h3>
                <p class="text-3xl font-bold text-purple-600 mt-2">
                    Rp <?php
                    $stmt = $conn->prepare("SELECT SUM(price * stock) as total_value FROM products WHERE seller_id = ?");
                    $stmt->bind_param("i", $seller_id);
                    $stmt->execute();
                    $value = $stmt->get_result()->fetch_assoc();
                    $stmt->close();
                    echo number_format($value['total_value'] ?? 0, 0, ',', '.');
                    ?>
                </p>
            </div>
        </div>

        <!-- Products Section -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-2xl font-bold text-gray-900">Produk Saya</h2>
                <a href="add-product.php" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">+ Tambah Produk</a>
            </div>

            <?php if ($rslt->num_rows > 0): ?>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-100 border-b">
                            <tr>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Nama Produk</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Harga</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Stok</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Tanggal</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($baris = $rslt->fetch_assoc()) {?>                                                                                                               
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm text-gray-900"><?php echo htmlspecialchars($baris['name']); ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-900">Rp <?php echo number_format($baris['price'], 0, ',', '.'); ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-900"><?php echo $baris['stock']; ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-600"><?php echo date('d/m/Y', strtotime($baris['create_at'])); ?></td>
                                    <td class="px-6 py-4 text-sm space-x-2">
                                        <a href="edit-product.php?id=<?php echo $baris['id']; ?>" class="text-blue-600 hover:underline">Edit</a>
                                        <a href="delete-product.php?id=<?php echo $baris['id']; ?>" class="text-red-600 hover:underline" onclick="return confirm('Yakin hapus produk ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="p-6 text-center text-gray-500">
                    <p>Belum ada produk. <a href="add-product.php" class="text-blue-600 hover:underline">Tambah produk sekarang</a></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

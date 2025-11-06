<?php
require_once 'config/db.php';
require_once 'config/session.php';
 
$id = $_GET['id'];
$sellerId = getCurrentSellerId();

// echo $id;
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ? AND seller_id = ?");
        $stmt->bind_param("ii", $id, $sellerId);
        if ($stmt->execute()) {
            header('location: dashboard.php');
}
?>
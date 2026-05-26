<?php
require_once '../../config/config.php';

if (!isLoggedIn()) {
    header("Location: " . SITE_URL . "/login.php");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    $res = $conn->query("SELECT receipt_no FROM maintenance_payments WHERE id = $id");
    $p = $res->fetch_assoc();
    
    if ($conn->query("DELETE FROM maintenance_payments WHERE id = $id")) {
        logActivity("Delete Payment", "Deleted receipt " . ($p['receipt_no'] ?? $id));
        redirect("/modules/payments/index.php", "Payment record deleted.");
    }
}
redirect("/modules/payments/index.php");

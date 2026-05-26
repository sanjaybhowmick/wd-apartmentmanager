<?php
require_once '../../config/config.php';

if (!isLoggedIn()) {
    header("Location: " . SITE_URL . "/login.php");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // Expense shares will be deleted automatically due to ON DELETE CASCADE
    if ($conn->query("DELETE FROM expenses WHERE id = $id")) {
        logActivity("Delete Expense", "Deleted expense record ID $id");
        redirect("/modules/expenses/index.php", "Expense record deleted successfully.");
    }
}
redirect("/modules/expenses/index.php");

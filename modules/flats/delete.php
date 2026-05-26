<?php
require_once '../../config/config.php';

if (!isLoggedIn()) {
    header("Location: " . SITE_URL . "/login.php");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // Check if flat has payments or expense shares
    $check_p = $conn->query("SELECT id FROM maintenance_payments WHERE flat_id = $id LIMIT 1");
    $check_s = $conn->query("SELECT id FROM expense_shares WHERE flat_id = $id LIMIT 1");
    
    if ($check_p->num_rows > 0 || $check_s->num_rows > 0) {
        redirect("/modules/flats/index.php", "Cannot delete flat with existing financial records. Deactivate it instead.", "danger");
    }
    
    $flat_res = $conn->query("SELECT flat_number FROM flats WHERE id = $id");
    $flat = $flat_res->fetch_assoc();
    
    if ($conn->query("DELETE FROM flats WHERE id = $id")) {
        logActivity("Delete Flat", "Deleted flat " . ($flat['flat_number'] ?? $id));
        redirect("/modules/flats/index.php", "Flat deleted successfully!");
    } else {
        redirect("/modules/flats/index.php", "Error deleting flat: " . $conn->error, "danger");
    }
} else {
    redirect("/modules/flats/index.php", "Invalid Flat ID.", "danger");
}

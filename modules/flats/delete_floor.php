<?php
require_once '../../config/config.php';

if (!isLoggedIn()) {
    header("Location: " . SITE_URL . "/login.php");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // Check if floor has flats
    $check = $conn->query("SELECT id FROM flats WHERE floor_id = $id LIMIT 1");
    if ($check->num_rows > 0) {
        redirect("/modules/flats/buildings.php", "Cannot delete floor with existing flats.", "danger");
    }
    
    if ($conn->query("DELETE FROM floors WHERE id = $id")) {
        logActivity("Delete Floor", "Deleted floor ID $id");
        redirect("/modules/flats/buildings.php", "Floor deleted successfully!");
    }
}
redirect("/modules/flats/buildings.php");

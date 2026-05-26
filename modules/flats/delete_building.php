<?php
require_once '../../config/config.php';

if (!isLoggedIn()) {
    header("Location: " . SITE_URL . "/login.php");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // Check if building has flats
    $check = $conn->query("SELECT id FROM flats WHERE building_id = $id LIMIT 1");
    if ($check->num_rows > 0) {
        redirect("/modules/flats/buildings.php", "Cannot delete building with existing flats.", "danger");
    }
    
    $conn->query("DELETE FROM floors WHERE building_id = $id"); // Cascades
    if ($conn->query("DELETE FROM buildings WHERE id = $id")) {
        logActivity("Delete Building", "Deleted building ID $id");
        redirect("/modules/flats/buildings.php", "Building deleted successfully!");
    }
}
redirect("/modules/flats/buildings.php");

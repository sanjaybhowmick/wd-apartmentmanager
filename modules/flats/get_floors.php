<?php
require_once '../../config/db.php';

$building_id = isset($_GET['building_id']) ? intval($_GET['building_id']) : 0;

$floors = [];
if ($building_id > 0) {
    $result = $conn->query("SELECT id, floor_name FROM floors WHERE building_id = $building_id ORDER BY id ASC");
    while ($row = $result->fetch_assoc()) {
        $floors[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($floors);

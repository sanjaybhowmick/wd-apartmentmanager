<?php
require_once '../../config/config.php';

if (!isLoggedIn()) {
    die("Unauthorized access.");
}

$type = isset($_GET['type']) ? sanitize($_GET['type']) : '';
$filename = $type . "_report_" . date('YmdHis') . ".csv";

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

$output = fopen('php://output', 'w');

if ($type == 'dues') {
    fputcsv($output, array('Owner Name', 'Flat Number', 'Monthly Rate', 'Total Months', 'Expected', 'Paid', 'Pending Due'));
    
    $result = $conn->query("SELECT * FROM flats WHERE status = 'active' ORDER BY owner_name ASC");
    while ($flat = $result->fetch_assoc()) {
        $flat_id = $flat['id'];
        $joining_date = new DateTime($flat['joining_date']);
        $current_date = new DateTime();
        $interval = $joining_date->diff($current_date);
        $months_count = ($interval->y * 12) + $interval->m + 1;
        $expected = $months_count * $flat['monthly_maintenance'];
        $paid = $conn->query("SELECT SUM(amount_paid) FROM maintenance_payments WHERE flat_id = $flat_id")->fetch_row()[0] ?? 0;
        $due = $expected - $paid;
        
        if ($due > 0) {
            fputcsv($output, array($flat['owner_name'], $flat['flat_number'], $flat['monthly_maintenance'], $months_count, $expected, $paid, $due));
        }
    }
} elseif ($type == 'collections') {
    fputcsv($output, array('Owner', 'Flat Number', 'Receipt No', 'Date', 'Period', 'Amount', 'Mode'));
    $result = $conn->query("SELECT p.*, f.flat_number, f.owner_name FROM maintenance_payments p JOIN flats f ON p.flat_id = f.id ORDER BY f.owner_name ASC, p.payment_date DESC");
    while($row = $result->fetch_assoc()) {
        $monthName = date("F", mktime(0, 0, 0, $row['month'], 10));
        fputcsv($output, array($row['owner_name'], $row['flat_number'], $row['receipt_no'], $row['payment_date'], $monthName.' '.$row['year'], $row['amount_paid'], $row['payment_mode']));
    }
}

fclose($output);
exit();

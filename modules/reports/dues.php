<?php
$page_title = "Due Report";
require_once '../../config/config.php';

if (!isLoggedIn()) {
    header("Location: " . SITE_URL . "/login.php");
    exit();
}

// Fetch all active flats
$result = $conn->query("SELECT * FROM flats WHERE status = 'active' ORDER BY flat_number ASC");

$dues_data = [];
$total_expected_all = 0;
$total_paid_all = 0;
$total_due_all = 0;

while ($flat = $result->fetch_assoc()) {
    $flat_id = $flat['id'];
    
    // Calculate months since joining
    $joining_date = new DateTime($flat['joining_date']);
    $current_date = new DateTime();
    $interval = $joining_date->diff($current_date);
    $months_count = ($interval->y * 12) + $interval->m + 1; // +1 to include current month
    
    $expected = $months_count * $flat['monthly_maintenance'];
    
    // Total Paid
    $p_res = $conn->query("SELECT SUM(amount_paid) FROM maintenance_payments WHERE flat_id = $flat_id");
    $paid = $p_res->fetch_row()[0] ?? 0;
    
    $due = $expected - $paid;
    
    if ($due > 0) {
        $dues_data[] = [
            'flat_number' => $flat['flat_number'],
            'owner_name' => $flat['owner_name'],
            'monthly' => $flat['monthly_maintenance'],
            'months' => $months_count,
            'expected' => $expected,
            'paid' => $paid,
            'due' => $due
        ];
        
        $total_expected_all += $expected;
        $total_paid_all += $paid;
        $total_due_all += $due;
    }
}

include '../../templates/header.php';
?>

<div class="d-flex justify-content-between align-items-center pt-4 mb-4">
    <h2 class="fw-bold">Maintenance Due Report</h2>
    <div>
        <a href="export.php?type=dues" class="btn btn-outline-brown me-2"><i class="fas fa-file-csv me-1"></i> Export CSV</a>
        <button class="btn btn-outline-success" onclick="window.print()"><i class="fas fa-print me-1"></i> Print Report</button>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white border-0 shadow-sm rounded-4">
            <div class="card-body p-4 text-center">
                <h6>Total Expected</h6>
                <h3 class="fw-bold mb-0"><?php echo formatCurrency($total_expected_all); ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white border-0 shadow-sm rounded-4">
            <div class="card-body p-4 text-center">
                <h6>Total Collected</h6>
                <h3 class="fw-bold mb-0"><?php echo formatCurrency($total_paid_all); ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-danger text-white border-0 shadow-sm rounded-4">
            <div class="card-body p-4 text-center">
                <h6>Total Pending Due</h6>
                <h3 class="fw-bold mb-0"><?php echo formatCurrency($total_due_all); ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover datatable w-100">
                <thead class="bg-light">
                    <tr>
                        <th>Owner Name</th>
                        <th>Flat No</th>
                        <th>Monthly Rate</th>
                        <th>Total Months</th>
                        <th>Expected</th>
                        <th>Paid</th>
                        <th>Pending Due</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dues_data as $row): ?>
                    <tr>
                        <td class="fw-bold"><?php echo $row['owner_name']; ?></td>
                        <td><?php echo $row['flat_number']; ?></td>
                        <td><?php echo formatCurrency($row['monthly']); ?></td>
                        <td><?php echo $row['months']; ?></td>
                        <td><?php echo formatCurrency($row['expected']); ?></td>
                        <td class="text-success"><?php echo formatCurrency($row['paid']); ?></td>
                        <td class="text-danger fw-bold"><?php echo formatCurrency($row['due']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../templates/footer.php'; ?>

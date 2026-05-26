<?php
$page_title = "Collections";
require_once '../../config/config.php';

if (!isLoggedIn()) {
    header("Location: " . SITE_URL . "/login.php");
    exit();
}

// Fetch all payments
$query = "SELECT p.*, f.flat_number, f.owner_name 
          FROM maintenance_payments p 
          JOIN flats f ON p.flat_id = f.id 
          ORDER BY p.payment_date DESC, p.id DESC";
$result = $conn->query($query);

include '../../templates/header.php';
?>

<div class="d-flex justify-content-between align-items-center pt-4 mb-4">
    <h2 class="fw-bold">Collections</h2>
    <a href="add.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i> Add Payment</a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover datatable w-100">
                <thead class="bg-light">
                    <tr>
                        <th>Owner</th>
                        <th>Flat No</th>
                        <th>Receipt No</th>
                        <th>Date</th>
                        <th>Period</th>
                        <th>Amount</th>
                        <th>Mode</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <span class="fw-bold"><?php echo $row['owner_name']; ?></span>
                        </td>
                        <td><?php echo $row['flat_number']; ?></td>
                        <td class="fw-bold"><?php echo $row['receipt_no']; ?></td>
                        <td><?php echo date('d-m-Y', strtotime($row['payment_date'])); ?></td>
                        <td>
                            <?php 
                            $monthName = date("F", mktime(0, 0, 0, $row['month'], 10));
                            echo $monthName . ' ' . $row['year']; 
                            ?>
                        </td>
                        <td class="fw-bold text-success"><?php echo formatCurrency($row['amount_paid']); ?></td>
                        <td>
                            <span class="badge bg-secondary"><?php echo $row['payment_mode']; ?></span>
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="receipt.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-info" title="View Receipt" target="_blank"><i class="fas fa-print"></i></a>
                                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../templates/footer.php'; ?>

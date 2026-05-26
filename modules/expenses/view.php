<?php
$page_title = "Expense Details";
require_once '../../config/config.php';

if (!isLoggedIn()) {
    header("Location: " . SITE_URL . "/login.php");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$query = "SELECT e.*, c.name as category_name 
          FROM expenses e 
          JOIN expense_categories c ON e.category_id = c.id 
          WHERE e.id = $id";
$result = $conn->query($query);
$expense = $result->fetch_assoc();

if (!$expense) {
    redirect("/modules/expenses/index.php", "Expense not found.", "danger");
}

// Fetch Shares
$shares = $conn->query("SELECT es.*, f.flat_number, f.owner_name 
                        FROM expense_shares es 
                        JOIN flats f ON es.flat_id = f.id 
                        WHERE es.expense_id = $id");

include '../../templates/header.php';
?>

<div class="pt-4 mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Expenses</a></li>
            <li class="breadcrumb-item active">Expense Details</li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center">
        <h2 class="fw-bold">Expense Details</h2>
        <a href="delete.php?id=<?php echo $id; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?')"><i class="fas fa-trash me-1"></i> Delete Expense</a>
    </div>
</div>

<div class="row">
    <div class="col-md-5">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Summary</h5>
                <div class="mb-3">
                    <label class="text-muted small d-block">Category</label>
                    <span class="fw-bold"><?php echo $expense['category_name']; ?></span>
                </div>
                <div class="mb-3">
                    <label class="text-muted small d-block">Date</label>
                    <span class="fw-bold"><?php echo date('d-M-Y', strtotime($expense['expense_date'])); ?></span>
                </div>
                <div class="mb-3">
                    <label class="text-muted small d-block">Amount</label>
                    <span class="fw-bold text-danger h4"><?php echo formatCurrency($expense['amount']); ?></span>
                </div>
                <div class="mb-3">
                    <label class="text-muted small d-block">Shared Type</label>
                    <span class="badge <?php echo $expense['shared_type'] == 'all' ? 'bg-info' : 'bg-warning text-dark'; ?>">
                        <?php echo $expense['shared_type'] == 'all' ? 'All Active Flats' : 'Selected Flats'; ?>
                    </span>
                </div>
                <div class="mb-0">
                    <label class="text-muted small d-block">Description</label>
                    <p class="mb-0"><?php echo $expense['description']; ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Flat-wise Share Breakdown</h5>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="bg-light">
                            <tr>
                                <th>Flat Number</th>
                                <th>Owner Name</th>
                                <th class="text-end">Share Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $total_share = 0;
                            while($s = $shares->fetch_assoc()): 
                                $total_share += $s['share_amount'];
                            ?>
                            <tr>
                                <td class="fw-bold"><?php echo $s['flat_number']; ?></td>
                                <td><?php echo $s['owner_name']; ?></td>
                                <td class="text-end fw-bold text-brown"><?php echo formatCurrency($s['share_amount']); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                        <tfoot class="bg-light fw-bold">
                            <tr>
                                <td colspan="2" class="text-end">Total Distributed:</td>
                                <td class="text-end text-danger"><?php echo formatCurrency($total_share); ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../templates/footer.php'; ?>

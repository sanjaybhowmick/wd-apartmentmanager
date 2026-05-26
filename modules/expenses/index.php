<?php
$page_title = "Expenses";
require_once '../../config/config.php';

if (!isLoggedIn()) {
    header("Location: " . SITE_URL . "/login.php");
    exit();
}

// Fetch all expenses
$query = "SELECT e.*, c.name as category_name 
          FROM expenses e 
          JOIN expense_categories c ON e.category_id = c.id 
          ORDER BY e.expense_date DESC, e.id DESC";
$result = $conn->query($query);

include '../../templates/header.php';
?>

<div class="d-flex justify-content-between align-items-center pt-4 mb-4">
    <h2 class="fw-bold">Expenses</h2>
    <div>
        <a href="categories.php" class="btn btn-outline-brown me-2"><i class="fas fa-tags me-1"></i> Categories</a>
        <a href="add.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i> Add Expense</a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover datatable w-100">
                <thead class="bg-light">
                    <tr>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Amount</th>
                        <th>Shared Type</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo date('d-m-Y', strtotime($row['expense_date'])); ?></td>
                        <td><span class="badge bg-light text-dark border"><?php echo $row['category_name']; ?></span></td>
                        <td><?php echo $row['description']; ?></td>
                        <td class="fw-bold text-danger"><?php echo formatCurrency($row['amount']); ?></td>
                        <td>
                            <?php if ($row['shared_type'] == 'all'): ?>
                                <span class="badge bg-info">All Flats</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Selected</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="view.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-info" title="View Details"><i class="fas fa-eye"></i></a>
                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>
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

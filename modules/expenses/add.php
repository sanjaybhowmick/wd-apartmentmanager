<?php
$page_title = "Add Expense";
require_once '../../config/config.php';

if (!isLoggedIn()) {
    header("Location: " . SITE_URL . "/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_id = intval($_POST['category_id']);
    $expense_date = sanitize($_POST['expense_date']);
    $description = sanitize($_POST['description']);
    $amount = floatval($_POST['amount']);
    $shared_type = sanitize($_POST['shared_type']);
    $selected_flats = $_POST['flats'] ?? []; // Array of flat IDs if shared_type is selected

    $conn->begin_transaction();
    try {
        // Insert Expense
        $stmt = $conn->prepare("INSERT INTO expenses (category_id, expense_date, description, amount, shared_type) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issds", $category_id, $expense_date, $description, $amount, $shared_type);
        $stmt->execute();
        $expense_id = $conn->insert_id;

        // Calculate and Insert Shares
        if ($shared_type == 'all') {
            $active_flats_res = $conn->query("SELECT id FROM flats WHERE status = 'active'");
            $count = $active_flats_res->num_rows;
            if ($count > 0) {
                $per_flat_share = $amount / $count;
                $share_stmt = $conn->prepare("INSERT INTO expense_shares (expense_id, flat_id, share_amount) VALUES (?, ?, ?)");
                while ($f = $active_flats_res->fetch_assoc()) {
                    $share_stmt->bind_param("iid", $expense_id, $f['id'], $per_flat_share);
                    $share_stmt->execute();
                }
            }
        } else {
            $count = count($selected_flats);
            if ($count > 0) {
                $per_flat_share = $amount / $count;
                $share_stmt = $conn->prepare("INSERT INTO expense_shares (expense_id, flat_id, share_amount) VALUES (?, ?, ?)");
                foreach ($selected_flats as $flat_id) {
                    $share_stmt->bind_param("iid", $expense_id, $flat_id, $per_flat_share);
                    $share_stmt->execute();
                }
            }
        }

        logActivity("Add Expense", "Recorded expense of $amount shared among $count flats");
        $conn->commit();
        redirect("/modules/expenses/index.php", "Expense recorded and shares calculated!");
    } catch (Exception $e) {
        $conn->rollback();
        $error = "Error: " . $e->getMessage();
    }
}

$categories = $conn->query("SELECT * FROM expense_categories ORDER BY name ASC");
$flats = $conn->query("SELECT id, flat_number, owner_name FROM flats WHERE status = 'active' ORDER BY flat_number ASC");

include '../../templates/header.php';
?>

<div class="pt-4 mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Expenses</a></li>
            <li class="breadcrumb-item active">Add Expense</li>
        </ol>
    </nav>
    <h2 class="fw-bold">Record Expense</h2>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="" method="POST" id="expenseForm">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Category <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Select Category</option>
                                <?php while($c = $categories->fetch_assoc()): ?>
                                    <option value="<?php echo $c['id']; ?>"><?php echo $c['name']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Expense Date <span class="text-danger">*</span></label>
                            <input type="date" name="expense_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Total Amount <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><?php echo CURRENCY; ?></span>
                                <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Shared Type <span class="text-danger">*</span></label>
                            <select name="shared_type" id="shared_type" class="form-select" required>
                                <option value="all">Share among ALL Active Flats</option>
                                <option value="selected">Share among SELECTED Flats</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="2" placeholder="e.g. Lift repair for building A" required></textarea>
                    </div>

                    <div id="flatSelection" class="mb-4 d-none">
                        <label class="form-label">Select Flats to Share With</label>
                        <div class="border rounded p-3 bg-light" style="max-height: 200px; overflow-y: auto;">
                            <?php while($f = $flats->fetch_assoc()): ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="flats[]" value="<?php echo $f['id']; ?>" id="f<?php echo $f['id']; ?>">
                                <label class="form-check-label" for="f<?php echo $f['id']; ?>">
                                    <?php echo $f['flat_number']; ?> - <?php echo $f['owner_name']; ?>
                                </label>
                            </div>
                            <?php endwhile; ?>
                        </div>
                        <small class="text-muted">The expense amount will be divided equally among these flats.</small>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="index.php" class="btn btn-outline-secondary px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Record Expense</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 bg-brown text-white mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold"><i class="fas fa-calculator me-2"></i> How it works</h5>
                <hr class="border-white-50">
                <p class="small">When you record an expense, the system automatically calculates the share for each flat and subtracts it from their balance.</p>
                <ul class="small ps-3">
                    <li><strong>All Flats:</strong> Amount / Total Active Flats</li>
                    <li><strong>Selected:</strong> Amount / Number of Checkboxes ticked</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sharedType = document.getElementById('shared_type');
    const flatSelection = document.getElementById('flatSelection');

    sharedType.addEventListener('change', function() {
        if (this.value === 'selected') {
            flatSelection.classList.remove('d-none');
        } else {
            flatSelection.classList.add('d-none');
        }
    });
});
</script>

<?php include '../../templates/footer.php'; ?>

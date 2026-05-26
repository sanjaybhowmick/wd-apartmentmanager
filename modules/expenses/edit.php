<?php
$page_title = "Edit Expense";
require_once '../../config/config.php';

if (!isLoggedIn()) {
    header("Location: " . SITE_URL . "/login.php");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$result = $conn->query("SELECT * FROM expenses WHERE id = $id");
$expense = $result->fetch_assoc();

if (!$expense) {
    redirect("/modules/expenses/index.php", "Expense not found.", "danger");
}

// Fetch currently shared flats
$current_shares = [];
$sh_res = $conn->query("SELECT flat_id FROM expense_shares WHERE expense_id = $id");
while($s = $sh_res->fetch_assoc()) $current_shares[] = $s['flat_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_id = intval($_POST['category_id']);
    $expense_date = sanitize($_POST['expense_date']);
    $description = sanitize($_POST['description']);
    $amount = floatval($_POST['amount']);
    $shared_type = sanitize($_POST['shared_type']);
    $selected_flats = $_POST['flats'] ?? []; 

    $conn->begin_transaction();
    try {
        // Update Expense
        $stmt = $conn->prepare("UPDATE expenses SET category_id=?, expense_date=?, description=?, amount=?, shared_type=? WHERE id=?");
        $stmt->bind_param("issdsi", $category_id, $expense_date, $description, $amount, $shared_type, $id);
        $stmt->execute();

        // Delete old shares
        $conn->query("DELETE FROM expense_shares WHERE expense_id = $id");

        // Calculate and Insert New Shares
        if ($shared_type == 'all') {
            $active_flats_res = $conn->query("SELECT id FROM flats WHERE status = 'active'");
            $count = $active_flats_res->num_rows;
            if ($count > 0) {
                $per_flat_share = $amount / $count;
                $share_stmt = $conn->prepare("INSERT INTO expense_shares (expense_id, flat_id, share_amount) VALUES (?, ?, ?)");
                while ($f = $active_flats_res->fetch_assoc()) {
                    $share_stmt->bind_param("iid", $id, $f['id'], $per_flat_share);
                    $share_stmt->execute();
                }
            }
        } else {
            $count = count($selected_flats);
            if ($count > 0) {
                $per_flat_share = $amount / $count;
                $share_stmt = $conn->prepare("INSERT INTO expense_shares (expense_id, flat_id, share_amount) VALUES (?, ?, ?)");
                foreach ($selected_flats as $flat_id) {
                    $share_stmt->bind_param("iid", $id, $flat_id, $per_flat_share);
                    $share_stmt->execute();
                }
            }
        }

        logActivity("Edit Expense", "Updated expense ID $id, amount $amount");
        $conn->commit();
        redirect("/modules/expenses/index.php", "Expense updated and shares recalculated!");
    } catch (Exception $e) {
        $conn->rollback();
        $error = "Error: " . $e->getMessage();
    }
}

$categories = $conn->query("SELECT * FROM expense_categories ORDER BY name ASC");
$flats = $conn->query("SELECT id, flat_number, owner_name FROM flats WHERE status = 'active' ORDER BY owner_name ASC");

include '../../templates/header.php';
?>

<div class="pt-4 mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Expenses</a></li>
            <li class="breadcrumb-item active">Edit Expense</li>
        </ol>
    </nav>
    <h2 class="fw-bold">Edit Expense</h2>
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
                                <?php while($c = $categories->fetch_assoc()): ?>
                                    <option value="<?php echo $c['id']; ?>" <?php echo $c['id'] == $expense['category_id'] ? 'selected' : ''; ?>><?php echo $c['name']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Expense Date <span class="text-danger">*</span></label>
                            <input type="date" name="expense_date" class="form-control" value="<?php echo $expense['expense_date']; ?>" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Total Amount <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><?php echo CURRENCY; ?></span>
                                <input type="number" step="0.01" name="amount" class="form-control" value="<?php echo $expense['amount']; ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Shared Type <span class="text-danger">*</span></label>
                            <select name="shared_type" id="shared_type" class="form-select" required>
                                <option value="all" <?php echo $expense['shared_type'] == 'all' ? 'selected' : ''; ?>>Share among ALL Active Flats</option>
                                <option value="selected" <?php echo $expense['shared_type'] == 'selected' ? 'selected' : ''; ?>>Share among SELECTED Flats</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="2" required><?php echo $expense['description']; ?></textarea>
                    </div>

                    <div id="flatSelection" class="mb-4 <?php echo $expense['shared_type'] == 'all' ? 'd-none' : ''; ?>">
                        <label class="form-label">Select Flats to Share With</label>
                        <div class="border rounded p-3 bg-light" style="max-height: 200px; overflow-y: auto;">
                            <?php while($f = $flats->fetch_assoc()): ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="flats[]" value="<?php echo $f['id']; ?>" id="f<?php echo $f['id']; ?>" <?php echo in_array($f['id'], $current_shares) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="f<?php echo $f['id']; ?>">
                                    <?php echo $f['owner_name']; ?> - <?php echo $f['flat_number']; ?>
                                </label>
                            </div>
                            <?php endwhile; ?>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="index.php" class="btn btn-outline-secondary px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Update Expense</button>
                    </div>
                </form>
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

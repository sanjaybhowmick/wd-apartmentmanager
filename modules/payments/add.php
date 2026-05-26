<?php
$page_title = "Add Payment";
require_once '../../config/config.php';

if (!isLoggedIn()) {
    header("Location: " . SITE_URL . "/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $flat_id = intval($_POST['flat_id']);
    $payment_date = sanitize($_POST['payment_date']);
    $payment_mode = sanitize($_POST['payment_mode']);
    $amount_paid = floatval($_POST['amount_paid']);
    $remarks = sanitize($_POST['remarks']);
    
    // Support multi-month payment if selected
    $months = $_POST['months']; // Array of months selected
    $year = intval($_POST['year']);

    $count = count($months);
    $per_month_amount = $amount_paid / $count;

    $conn->begin_transaction();
    try {
        foreach ($months as $month) {
            $receipt_no = generateReceiptNo();
            $stmt = $conn->prepare("INSERT INTO maintenance_payments (flat_id, receipt_no, payment_date, month, year, amount_paid, payment_mode, remarks) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isssisss", $flat_id, $receipt_no, $payment_date, $month, $year, $per_month_amount, $payment_mode, $remarks);
            $stmt->execute();
        }
        
        logActivity("Add Payment", "Collected $amount_paid for $count months from Flat ID $flat_id");
        $conn->commit();
        redirect("/modules/payments/index.php", "Payment recorded successfully!");
    } catch (Exception $e) {
        $conn->rollback();
        $error = "Error recording payment: " . $e->getMessage();
    }
}

$flats = $conn->query("SELECT id, flat_number, owner_name, monthly_maintenance FROM flats WHERE status = 'active' ORDER BY flat_number ASC");

include '../../templates/header.php';
?>

<div class="pt-4 mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Collections</a></li>
            <li class="breadcrumb-item active">Add Payment</li>
        </ol>
    </nav>
    <h2 class="fw-bold">Record Payment</h2>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="" method="POST" id="paymentForm">
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="form-label">Select Flat <span class="text-danger">*</span></label>
                            <select name="flat_id" id="flat_id" class="form-select select2" required>
                                <option value="">Search Flat...</option>
                                <?php while($f = $flats->fetch_assoc()): ?>
                                    <option value="<?php echo $f['id']; ?>" data-amount="<?php echo $f['monthly_maintenance']; ?>">
                                        <?php echo $f['flat_number']; ?> - <?php echo $f['owner_name']; ?> (<?php echo formatCurrency($f['monthly_maintenance']); ?>/mo)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Year <span class="text-danger">*</span></label>
                            <select name="year" class="form-select" required>
                                <?php 
                                $currentYear = date('Y');
                                for($y = 2024; $y <= $currentYear + 1; $y++) {
                                    echo "<option value='$y' ".($y == $currentYear ? 'selected' : '').">$y</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Payment Date <span class="text-danger">*</span></label>
                            <input type="date" name="payment_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Select Months <span class="text-danger">*</span></label>
                        <div class="row g-2">
                            <?php 
                            $months = [
                                1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                                5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                                9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
                            ];
                            foreach($months as $num => $name):
                            ?>
                            <div class="col-md-3">
                                <div class="form-check card p-2 text-center border">
                                    <input class="form-check-input d-none month-check" type="checkbox" name="months[]" value="<?php echo $num; ?>" id="m<?php echo $num; ?>">
                                    <label class="form-check-label w-100 cursor-pointer" for="m<?php echo $num; ?>">
                                        <?php echo $name; ?>
                                    </label>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Total Amount Paid <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><?php echo CURRENCY; ?></span>
                                <input type="number" step="0.01" name="amount_paid" id="amount_paid" class="form-control" required>
                                <button type="button" class="btn btn-outline-secondary" id="calcAmount">Auto Calculate</button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Payment Mode <span class="text-danger">*</span></label>
                            <select name="payment_mode" class="form-select" required>
                                <option value="Cash">Cash</option>
                                <option value="UPI">UPI</option>
                                <option value="Bank">Bank Transfer</option>
                                <option value="Cheque">Cheque</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Remarks</label>
                        <textarea name="remarks" class="form-control" rows="2"></textarea>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="index.php" class="btn btn-outline-secondary px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Record Payment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Summary</h5>
            </div>
            <div class="card-body p-4">
                <div id="paymentSummary">
                    <p class="text-muted">Select a flat and months to see the summary.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.month-check:checked + label {
    background-color: var(--primary-color);
    color: white;
}
.cursor-pointer { cursor: pointer; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const flatSelect = document.getElementById('flat_id');
    const monthChecks = document.querySelectorAll('.month-check');
    const amountInput = document.getElementById('amount_paid');
    const calcBtn = document.getElementById('calcAmount');
    const summaryDiv = document.getElementById('paymentSummary');

    function updateSummary() {
        const selectedFlat = flatSelect.options[flatSelect.selectedIndex];
        const monthlyAmount = selectedFlat ? parseFloat(selectedFlat.dataset.amount || 0) : 0;
        const checkedMonths = Array.from(monthChecks).filter(c => c.checked);
        
        if (checkedMonths.length > 0 && selectedFlat.value) {
            const total = monthlyAmount * checkedMonths.length;
            summaryDiv.innerHTML = `
                <div class="d-flex justify-content-between mb-2">
                    <span>Monthly Rate:</span>
                    <span class="fw-bold"><?php echo CURRENCY; ?> ${monthlyAmount}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Months Selected:</span>
                    <span class="fw-bold">${checkedMonths.length}</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <span class="h6">Expected Total:</span>
                    <span class="h6 fw-bold text-brown"><?php echo CURRENCY; ?> ${total}</span>
                </div>
            `;
        } else {
            summaryDiv.innerHTML = '<p class="text-muted">Select a flat and months to see the summary.</p>';
        }
    }

    flatSelect.addEventListener('change', updateSummary);
    monthChecks.forEach(c => c.addEventListener('change', updateSummary));

    calcBtn.addEventListener('click', function() {
        const selectedFlat = flatSelect.options[flatSelect.selectedIndex];
        const monthlyAmount = selectedFlat ? parseFloat(selectedFlat.dataset.amount || 0) : 0;
        const checkedMonths = Array.from(monthChecks).filter(c => c.checked);
        
        if (checkedMonths.length > 0 && monthlyAmount > 0) {
            amountInput.value = monthlyAmount * checkedMonths.length;
        }
    });
});
</script>

<?php include '../../templates/footer.php'; ?>

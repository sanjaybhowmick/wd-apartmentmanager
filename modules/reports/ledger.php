<?php
$page_title = "Flat Ledger";
require_once '../../config/config.php';

if (!isLoggedIn()) {
    header("Location: " . SITE_URL . "/login.php");
    exit();
}

$flat_id = isset($_GET['flat_id']) ? intval($_GET['flat_id']) : 0;
$flat = null;
$history = [];

if ($flat_id > 0) {
    $res = $conn->query("SELECT * FROM flats WHERE id = $flat_id");
    $flat = $res->fetch_assoc();

    if ($flat) {
        // Fetch Payments
        $p_res = $conn->query("SELECT 'payment' as type, payment_date as date, amount_paid as amount, CONCAT('Payment for ', month, '/', year) as note FROM maintenance_payments WHERE flat_id = $flat_id");
        while($r = $p_res->fetch_assoc()) $history[] = $r;

        // Fetch Expense Shares
        $s_res = $conn->query("SELECT 'expense' as type, es.created_at as date, es.share_amount as amount, e.description as note 
                               FROM expense_shares es 
                               JOIN expenses e ON es.expense_id = e.id 
                               WHERE es.flat_id = $flat_id");
        while($r = $s_res->fetch_assoc()) $history[] = $r;

        // Sort history by date
        usort($history, function($a, $b) {
            return strtotime($a['date']) - strtotime($b['date']);
        });
    }
}

$flats = $conn->query("SELECT id, flat_number, owner_name FROM flats ORDER BY flat_number ASC");

include '../../templates/header.php';
?>

<div class="pt-4 mb-4">
    <h2 class="fw-bold">Flat-wise Ledger</h2>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <form action="" method="GET" class="row g-3 align-items-end">
            <div class="col-md-6">
                <label class="form-label">Select Flat</label>
                <select name="flat_id" class="form-select" required>
                    <option value="">-- Choose Flat --</option>
                    <?php while($f = $flats->fetch_assoc()): ?>
                        <option value="<?php echo $f['id']; ?>" <?php echo $flat_id == $f['id'] ? 'selected' : ''; ?>>
                            <?php echo $f['owner_name']; ?> - <?php echo $f['flat_number']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-brown w-100">View Ledger</button>
            </div>
            <?php if ($flat): ?>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-success w-100" onclick="window.print()"><i class="fas fa-print me-1"></i> Print</button>
            </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php if ($flat): ?>
<div class="row">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between">
                <h5 class="fw-bold mb-0">Statement for: <?php echo $flat['owner_name']; ?></h5>
                <span class="text-muted">Flat: <?php echo $flat['flat_number']; ?></span>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="bg-light">
                            <tr>
                                <th>Date</th>
                                <th>Description</th>
                                <th class="text-end">Credit (Paid)</th>
                                <th class="text-end">Debit (Expense)</th>
                                <th class="text-end">Balance</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $balance = 0;
                            foreach($history as $item): 
                                if ($item['type'] == 'payment') {
                                    $balance += $item['amount'];
                                    $credit = formatCurrency($item['amount']);
                                    $debit = '-';
                                } else {
                                    $balance -= $item['amount'];
                                    $credit = '-';
                                    $debit = formatCurrency($item['amount']);
                                }
                            ?>
                            <tr>
                                <td><?php echo date('d-m-Y', strtotime($item['date'])); ?></td>
                                <td><?php echo $item['note']; ?></td>
                                <td class="text-end text-success"><?php echo $credit; ?></td>
                                <td class="text-end text-danger"><?php echo $debit; ?></td>
                                <td class="text-end fw-bold <?php echo $balance >= 0 ? 'text-success' : 'text-danger'; ?>">
                                    <?php echo formatCurrency($balance); ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="bg-light fw-bold">
                            <tr>
                                <td colspan="4" class="text-end">Net Balance:</td>
                                <td class="text-end <?php echo $balance >= 0 ? 'text-success' : 'text-danger'; ?>">
                                    <?php echo formatCurrency($balance); ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include '../../templates/footer.php'; ?>

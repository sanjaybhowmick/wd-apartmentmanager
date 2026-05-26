<?php
$page_title = "Search Results";
require_once '../../config/config.php';

if (!isLoggedIn()) {
    header("Location: " . SITE_URL . "/login.php");
    exit();
}

$month = isset($_GET['month']) ? sanitize($_GET['month']) : '';
$year = isset($_GET['year']) ? sanitize($_GET['year']) : '';
$flat_id = isset($_GET['flat_id']) ? sanitize($_GET['flat_id']) : '';

// Search Payments
$p_query = "SELECT p.*, f.flat_number, f.owner_name FROM maintenance_payments p JOIN flats f ON p.flat_id = f.id WHERE 1=1";
if ($month) $p_query .= " AND p.month = $month";
if ($year) $p_query .= " AND p.year = $year";
if ($flat_id) $p_query .= " AND p.flat_id = $flat_id";
$p_query .= " ORDER BY p.payment_date DESC";
$payments = $conn->query($p_query);

// Search Expenses
$e_query = "SELECT e.*, c.name as category_name FROM expenses e JOIN expense_categories c ON e.category_id = c.id WHERE 1=1";
if ($month) $e_query .= " AND MONTH(e.expense_date) = $month";
if ($year) $e_query .= " AND YEAR(e.expense_date) = $year";
// Expenses aren't directly linked to flat_id in the main table, but we can filter by shares
if ($flat_id) {
    $e_query = "SELECT e.*, c.name as category_name 
                FROM expenses e 
                JOIN expense_categories c ON e.category_id = c.id 
                JOIN expense_shares es ON e.id = es.expense_id
                WHERE es.flat_id = $flat_id";
    if ($month) $e_query .= " AND MONTH(e.expense_date) = $month";
    if ($year) $e_query .= " AND YEAR(e.expense_date) = $year";
}
$e_query .= " ORDER BY e.expense_date DESC";
$expenses = $conn->query($e_query);

include '../../templates/header.php';
?>

<div class="pt-4 mb-4">
    <h2 class="fw-bold">Search Results</h2>
    <p class="text-muted">Filters applied: 
        <?php echo $month ? "Month: ".date("F", mktime(0,0,0,$month,10)).", " : ""; ?>
        <?php echo $year ? "Year: $year, " : ""; ?>
        <?php if($flat_id) {
            $f = $conn->query("SELECT flat_number FROM flats WHERE id = $flat_id")->fetch_assoc();
            echo "Flat: " . ($f['flat_number'] ?? $flat_id);
        } ?>
    </p>
</div>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Matching Collections</h5>
            </div>
            <div class="card-body p-4">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>Owner</th>
                            <th>Flat</th>
                            <th>Receipt</th>
                            <th>Date</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($p = $payments->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-bold"><?php echo $p['owner_name']; ?></td>
                            <td><?php echo $p['flat_number']; ?></td>
                            <td><?php echo $p['receipt_no']; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($p['payment_date'])); ?></td>
                            <td class="text-success fw-bold"><?php echo formatCurrency($p['amount_paid']); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Matching Expenses</h5>
            </div>
            <div class="card-body p-4">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Total Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($e = $expenses->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo date('d-m-Y', strtotime($e['expense_date'])); ?></td>
                            <td><?php echo $e['category_name']; ?></td>
                            <td><?php echo $e['description']; ?></td>
                            <td class="text-danger fw-bold"><?php echo formatCurrency($e['amount']); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../../templates/footer.php'; ?>

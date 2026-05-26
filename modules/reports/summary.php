<?php
$page_title = "Financial Summary";
require_once '../../config/config.php';

if (!isLoggedIn()) {
    header("Location: " . SITE_URL . "/login.php");
    exit();
}

$year = isset($_GET['year']) ? intval($_GET['year']) : date('Y');

// Fetch Monthly Collections
$collections = [];
$c_res = $conn->query("SELECT month, SUM(amount_paid) as total FROM maintenance_payments WHERE year = $year GROUP BY month");
while($row = $c_res->fetch_assoc()) $collections[$row['month']] = $row['total'];

// Fetch Monthly Expenses
$expenses = [];
$e_res = $conn->query("SELECT MONTH(expense_date) as month, SUM(amount) as total FROM expenses WHERE YEAR(expense_date) = $year GROUP BY month");
while($row = $e_res->fetch_assoc()) $expenses[$row['month']] = $row['total'];

include '../../templates/header.php';
?>

<div class="d-flex justify-content-between align-items-center pt-4 mb-4">
    <h2 class="fw-bold">Income vs Expense Summary</h2>
    <form action="" method="GET" class="d-flex align-items-center">
        <label class="me-2 fw-bold">Year:</label>
        <select name="year" class="form-select me-2" onchange="this.form.submit()">
            <?php for($y = 2024; $y <= date('Y'); $y++) echo "<option value='$y' ".($y == $year ? 'selected' : '').">$y</option>"; ?>
        </select>
    </form>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="bg-light">
                    <tr>
                        <th>Month</th>
                        <th class="text-end">Collections (+)</th>
                        <th class="text-end">Expenses (-)</th>
                        <th class="text-end">Net Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total_c = 0; $total_e = 0;
                    for($m=1; $m<=12; $m++): 
                        $c = $collections[$m] ?? 0;
                        $e = $expenses[$m] ?? 0;
                        $net = $c - $e;
                        $total_c += $c; $total_e += $e;
                    ?>
                    <tr>
                        <td><?php echo date("F", mktime(0,0,0,$m,10)); ?></td>
                        <td class="text-end text-success"><?php echo formatCurrency($c); ?></td>
                        <td class="text-end text-danger"><?php echo formatCurrency($e); ?></td>
                        <td class="text-end fw-bold <?php echo $net >= 0 ? 'text-success' : 'text-danger'; ?>">
                            <?php echo formatCurrency($net); ?>
                        </td>
                    </tr>
                    <?php endfor; ?>
                </tbody>
                <tfoot class="bg-light fw-bold">
                    <tr>
                        <td>Total for <?php echo $year; ?></td>
                        <td class="text-end text-success"><?php echo formatCurrency($total_c); ?></td>
                        <td class="text-end text-danger"><?php echo formatCurrency($total_e); ?></td>
                        <td class="text-end <?php echo ($total_c - $total_e) >= 0 ? 'text-success' : 'text-danger'; ?>">
                            <?php echo formatCurrency($total_c - $total_e); ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <canvas id="summaryChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('summaryChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Collections',
                data: <?php echo json_encode(array_values(array_map(fn($m) => $collections[$m] ?? 0, range(1,12)))); ?>,
                backgroundColor: '#7c4a33',
            }, {
                label: 'Expenses',
                data: <?php echo json_encode(array_values(array_map(fn($m) => $expenses[$m] ?? 0, range(1,12)))); ?>,
                backgroundColor: '#d4af37',
            }]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true } }
        }
    });
});
</script>

<?php include '../../templates/footer.php'; ?>

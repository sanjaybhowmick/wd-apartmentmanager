<?php
$page_title = "Dashboard";
require_once 'config/config.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

// Fetch Stats
$total_flats = $conn->query("SELECT COUNT(*) FROM flats")->fetch_row()[0];
$active_flats = $conn->query("SELECT COUNT(*) FROM flats WHERE status = 'active'")->fetch_row()[0];

// Expected Monthly Collection (Sum of monthly_maintenance of all active flats)
$expected_monthly = $conn->query("SELECT SUM(monthly_maintenance) FROM flats WHERE status = 'active'")->fetch_row()[0] ?? 0;

// Total Collection
$total_collection = $conn->query("SELECT SUM(amount_paid) FROM maintenance_payments")->fetch_row()[0] ?? 0;

// Total Expenses
$total_expenses = $conn->query("SELECT SUM(amount) FROM expenses")->fetch_row()[0] ?? 0;

// Total Dues Calculation (Simplified for Dashboard)
// Total Expected = (Sum of Monthly Maintenance * Months since joining for each flat) - Total Paid
// This is complex for a simple query, we'll use a helper for deep reports, but here we can show a summary
$total_due = 0; // Placeholder for now

$current_balance = $total_collection - $total_expenses;

include 'templates/header.php';
?>

<div class="row pt-4">
    <div class="col-md-12 mb-4">
        <h2 class="fw-bold">Overview</h2>
        <p class="text-muted">Welcome back, <?php echo $_SESSION['admin_name']; ?>. Here's what's happening today.</p>
    </div>

    <!-- Stats Cards -->
    <div class="col-md-3 mb-4">
        <div class="card card-counter bg-white border-start border-brown border-5">
            <div class="card-body">
                <i class="fas fa-building text-brown"></i>
                <div>
                    <span class="count-numbers"><?php echo $total_flats; ?></span>
                    <span class="count-name text-muted">Total Flats</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card card-counter bg-white border-start border-success border-5">
            <div class="card-body">
                <i class="fas fa-check-circle text-success"></i>
                <div>
                    <span class="count-numbers"><?php echo $active_flats; ?></span>
                    <span class="count-name text-muted">Active Flats</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card card-counter bg-white border-start border-primary border-5">
            <div class="card-body">
                <i class="fas fa-calendar-alt text-primary"></i>
                <div>
                    <span class="count-numbers"><?php echo formatCurrency($expected_monthly); ?></span>
                    <span class="count-name text-muted">Expected/Month</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card card-counter bg-white border-start border-gold border-5">
            <div class="card-body">
                <i class="fas fa-wallet text-gold"></i>
                <div>
                    <span class="count-numbers"><?php echo formatCurrency($current_balance); ?></span>
                    <span class="count-name text-muted">Current Balance</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Charts -->
    <div class="col-md-8 mb-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Collections vs Expenses</h5>
            </div>
            <div class="card-body p-4">
                <canvas id="mainChart" height="150"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Recent Activities</h5>
            </div>
            <div class="card-body px-4">
                <div class="list-group list-group-flush">
                    <?php
                    $logs = $conn->query("SELECT action, details, created_at FROM activity_logs ORDER BY id DESC LIMIT 5");
                    while($log = $logs->fetch_assoc()):
                    ?>
                    <div class="list-group-item px-0 py-3 border-0 border-bottom">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1 fw-bold"><?php echo $log['action']; ?></h6>
                            <small class="text-muted"><?php echo date('H:i', strtotime($log['created_at'])); ?></small>
                        </div>
                        <p class="mb-1 text-muted small"><?php echo $log['details']; ?></p>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('mainChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Collections',
                data: [12000, 19000, 3000, 5000, 2000, 3000],
                borderColor: '#7c4a33',
                backgroundColor: 'rgba(124, 74, 51, 0.1)',
                fill: true,
                tension: 0.4
            }, {
                label: 'Expenses',
                data: [10000, 15000, 2000, 8000, 1500, 2500],
                borderColor: '#d4af37',
                backgroundColor: 'rgba(212, 175, 55, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
});
</script>

<?php include 'templates/footer.php'; ?>

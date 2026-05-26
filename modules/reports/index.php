<?php
$page_title = "Reports";
require_once '../../config/config.php';

if (!isLoggedIn()) {
    header("Location: " . SITE_URL . "/login.php");
    exit();
}

include '../../templates/header.php';
?>

<div class="pt-4 mb-4">
    <h2 class="fw-bold">Financial Reports</h2>
    <p class="text-muted">Generate and export detailed financial summaries.</p>
</div>

<div class="row">
    <!-- Quick Report Cards -->
    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 text-center">
                <i class="fas fa-file-invoice fa-3x text-brown mb-3"></i>
                <h5 class="fw-bold">Flat-wise Ledger</h5>
                <p class="small text-muted">View detailed payment and expense history for a specific flat.</p>
                <a href="ledger.php" class="btn btn-outline-brown w-100 mt-2">Generate Ledger</a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 text-center">
                <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                <h5 class="fw-bold">Due Report</h5>
                <p class="small text-muted">List of flats with pending maintenance dues.</p>
                <a href="dues.php" class="btn btn-outline-warning w-100 mt-2">View Dues</a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 text-center">
                <i class="fas fa-chart-line fa-3x text-primary mb-3"></i>
                <h5 class="fw-bold">Income vs Expense</h5>
                <p class="small text-muted">Yearly and monthly summary of collections vs spending.</p>
                <a href="summary.php" class="btn btn-outline-primary w-100 mt-2">View Summary</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Custom Search & Filter</h5>
            </div>
            <div class="card-body p-4">
                <form action="search_results.php" method="GET">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Month</label>
                            <select name="month" class="form-select">
                                <option value="">All Months</option>
                                <?php 
                                for($m=1; $m<=12; $m++) {
                                    $name = date("F", mktime(0,0,0,$m,10));
                                    echo "<option value='$m'>$name</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Year</label>
                            <select name="year" class="form-select">
                                <option value="">All Years</option>
                                <option value="2025">2025</option>
                                <option value="2026" selected>2026</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Flat</label>
                            <select name="flat_id" class="form-select">
                                <option value="">All Flats</option>
                                <?php 
                                $flats = $conn->query("SELECT id, flat_number FROM flats ORDER BY flat_number ASC");
                                while($f = $flats->fetch_assoc()) {
                                    echo "<option value='{$f['id']}'>{$f['flat_number']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-brown w-100">Search</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../../templates/footer.php'; ?>

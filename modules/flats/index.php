<?php
$page_title = "Manage Flats";
require_once '../../config/config.php';

if (!isLoggedIn()) {
    header("Location: " . SITE_URL . "/login.php");
    exit();
}

// Fetch all flats with building and floor names
$query = "SELECT f.*, b.name as building_name, fl.floor_name 
          FROM flats f 
          LEFT JOIN buildings b ON f.building_id = b.id 
          LEFT JOIN floors fl ON f.floor_id = fl.id 
          ORDER BY f.id DESC";
$result = $conn->query($query);

include '../../templates/header.php';
?>

<div class="d-flex justify-content-between align-items-center pt-4 mb-4">
    <h2 class="fw-bold">Flats</h2>
    <div>
        <a href="buildings.php" class="btn btn-outline-brown me-2"><i class="fas fa-city me-1"></i> Buildings & Floors</a>
        <a href="add.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i> Add New Flat</a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover datatable w-100">
                <thead class="bg-light">
                    <tr>
                        <th>Owner Name</th>
                        <th>Flat No</th>
                        <th>Building/Floor</th>
                        <th>Mobile</th>
                        <th>Monthly Fund</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td class="fw-bold"><?php echo $row['owner_name']; ?></td>
                        <td><?php echo $row['flat_number']; ?></td>
                        <td>
                            <small class="text-muted d-block"><?php echo $row['building_name']; ?></small>
                            <small><?php echo $row['floor_name']; ?></small>
                        </td>
                        <td><?php echo $row['mobile']; ?></td>
                        <td><?php echo formatCurrency($row['monthly_maintenance']); ?></td>
                        <td>
                            <?php if ($row['status'] == 'active'): ?>
                                <span class="badge bg-success">Active</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="<?php echo SITE_URL; ?>/modules/reports/ledger.php?flat_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-info" title="View Ledger"><i class="fas fa-file-invoice-dollar"></i></a>
                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>
                                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')" title="Delete"><i class="fas fa-trash"></i></a>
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

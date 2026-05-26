<?php
$page_title = "Edit Flat";
require_once '../../config/config.php';

if (!isLoggedIn()) {
    header("Location: " . SITE_URL . "/login.php");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$result = $conn->query("SELECT * FROM flats WHERE id = $id");
$flat = $result->fetch_assoc();

if (!$flat) {
    redirect("/modules/flats/index.php", "Flat not found.", "danger");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $building_id = sanitize($_POST['building_id']);
    $floor_id = sanitize($_POST['floor_id']);
    $flat_number = sanitize($_POST['flat_number']);
    $owner_name = sanitize($_POST['owner_name']);
    $mobile = sanitize($_POST['mobile']);
    $email = sanitize($_POST['email']);
    $address = sanitize($_POST['address']);
    $monthly_maintenance = sanitize($_POST['monthly_maintenance']);
    $status = sanitize($_POST['status']);
    $joining_date = sanitize($_POST['joining_date']);
    $notes = sanitize($_POST['notes']);

    $stmt = $conn->prepare("UPDATE flats SET building_id=?, floor_id=?, flat_number=?, owner_name=?, mobile=?, email=?, address=?, monthly_maintenance=?, status=?, joining_date=?, notes=? WHERE id=?");
    $stmt->bind_param("iisssssdsssi", $building_id, $floor_id, $flat_number, $owner_name, $mobile, $email, $address, $monthly_maintenance, $status, $joining_date, $notes, $id);

    if ($stmt->execute()) {
        logActivity("Edit Flat", "Updated flat $flat_number for $owner_name");
        redirect("/modules/flats/index.php", "Flat updated successfully!");
    } else {
        $error = "Error updating flat: " . $conn->error;
    }
}

$buildings = $conn->query("SELECT * FROM buildings ORDER BY name ASC");
$floors = $conn->query("SELECT * FROM floors WHERE building_id = " . $flat['building_id'] . " ORDER BY id ASC");

include '../../templates/header.php';
?>

<div class="pt-4 mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Flats</a></li>
            <li class="breadcrumb-item active">Edit Flat</li>
        </ol>
    </nav>
    <h2 class="fw-bold">Edit Flat: <?php echo $flat['flat_number']; ?></h2>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="" method="POST">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Building <span class="text-danger">*</span></label>
                            <select name="building_id" id="building_id" class="form-select" required>
                                <?php while($b = $buildings->fetch_assoc()): ?>
                                    <option value="<?php echo $b['id']; ?>" <?php echo $b['id'] == $flat['building_id'] ? 'selected' : ''; ?>>
                                        <?php echo $b['name']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Floor <span class="text-danger">*</span></label>
                            <select name="floor_id" id="floor_id" class="form-select" required>
                                <?php while($f = $floors->fetch_assoc()): ?>
                                    <option value="<?php echo $f['id']; ?>" <?php echo $f['id'] == $flat['floor_id'] ? 'selected' : ''; ?>>
                                        <?php echo $f['floor_name']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <h5 class="mb-3">Flat & Owner Details</h5>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Owner Name <span class="text-danger">*</span></label>
                            <input type="text" name="owner_name" class="form-control" value="<?php echo $flat['owner_name']; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Flat Number (Optional)</label>
                            <input type="text" name="flat_number" class="form-control" value="<?php echo $flat['flat_number']; ?>">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Monthly Maintenance Amount <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><?php echo CURRENCY; ?></span>
                                <input type="number" step="0.01" name="monthly_maintenance" class="form-control" value="<?php echo $flat['monthly_maintenance']; ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Mobile Number</label>
                            <input type="text" name="mobile" class="form-control" value="<?php echo $flat['mobile']; ?>">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" value="<?php echo $flat['email']; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Joining Date</label>
                            <input type="date" name="joining_date" class="form-control" value="<?php echo $flat['joining_date']; ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Current Address</label>
                        <textarea name="address" class="form-control" rows="2"><?php echo $flat['address']; ?></textarea>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="active" <?php echo $flat['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo $flat['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="2"><?php echo $flat['notes']; ?></textarea>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="index.php" class="btn btn-outline-secondary px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Update Flat</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const buildingSelect = document.getElementById('building_id');
    const floorSelect = document.getElementById('floor_id');

    buildingSelect.addEventListener('change', function() {
        const buildingId = this.value;
        floorSelect.innerHTML = '<option value="">Loading...</option>';
        
        if (buildingId) {
            fetch(`get_floors.php?building_id=${buildingId}`)
                .then(response => response.json())
                .then(data => {
                    floorSelect.innerHTML = '<option value="">Select Floor</option>';
                    data.forEach(floor => {
                        floorSelect.innerHTML += `<option value="${floor.id}">${floor.floor_name}</option>`;
                    });
                });
        }
    });
});
</script>

<?php include '../../templates/footer.php'; ?>

<?php
$page_title = "Buildings & Floors";
require_once '../../config/config.php';

if (!isLoggedIn()) {
    header("Location: " . SITE_URL . "/login.php");
    exit();
}

// Add Building
if (isset($_POST['add_building'])) {
    $name = sanitize($_POST['name']);
    $conn->query("INSERT INTO buildings (name) VALUES ('$name')");
    logActivity("Add Building", "Added building $name");
    redirect("/modules/flats/buildings.php", "Building added successfully!");
}

// Add Floor
if (isset($_POST['add_floor'])) {
    $building_id = intval($_POST['building_id']);
    $floor_name = sanitize($_POST['floor_name']);
    $conn->query("INSERT INTO floors (building_id, floor_name) VALUES ($building_id, '$floor_name')");
    logActivity("Add Floor", "Added floor $floor_name to building ID $building_id");
    redirect("/modules/flats/buildings.php", "Floor added successfully!");
}

$buildings = $conn->query("SELECT * FROM buildings ORDER BY name ASC");

include '../../templates/header.php';
?>

<div class="pt-4 mb-4">
    <h2 class="fw-bold">Buildings & Floors</h2>
</div>

<div class="row">
    <!-- Buildings Section -->
    <div class="col-md-5">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Buildings</h5>
            </div>
            <div class="card-body p-4">
                <form action="" method="POST" class="mb-4">
                    <div class="input-group">
                        <input type="text" name="name" class="form-control" placeholder="Building Name" required>
                        <button type="submit" name="add_building" class="btn btn-primary">Add</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $buildings->data_seek(0);
                            while($b = $buildings->fetch_assoc()): 
                            ?>
                            <tr>
                                <td><?php echo $b['name']; ?></td>
                                <td class="text-end">
                                    <a href="delete_building.php?id=<?php echo $b['id']; ?>" class="text-danger" onclick="return confirm('Deleting a building will delete all its floors. Continue?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Floors Section -->
    <div class="col-md-7">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Floors</h5>
            </div>
            <div class="card-body p-4">
                <form action="" method="POST" class="mb-4">
                    <div class="row g-2">
                        <div class="col-md-5">
                            <select name="building_id" class="form-select" required>
                                <option value="">Select Building</option>
                                <?php 
                                $buildings->data_seek(0);
                                while($b = $buildings->fetch_assoc()): 
                                ?>
                                    <option value="<?php echo $b['id']; ?>"><?php echo $b['name']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="floor_name" class="form-control" placeholder="Floor Name (e.g. Ground)" required>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" name="add_floor" class="btn btn-primary w-100">Add</button>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover datatable">
                        <thead>
                            <tr>
                                <th>Building</th>
                                <th>Floor</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $floors = $conn->query("SELECT f.*, b.name as building_name FROM floors f JOIN buildings b ON f.building_id = b.id ORDER BY b.name ASC, f.id ASC");
                            while($f = $floors->fetch_assoc()): 
                            ?>
                            <tr>
                                <td><?php echo $f['building_name']; ?></td>
                                <td><?php echo $f['floor_name']; ?></td>
                                <td class="text-end">
                                    <a href="delete_floor.php?id=<?php echo $f['id']; ?>" class="text-danger" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../templates/footer.php'; ?>

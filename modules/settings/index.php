<?php
$page_title = "Settings";
require_once '../../config/config.php';

if (!isLoggedIn()) {
    header("Location: " . SITE_URL . "/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_settings'])) {
        foreach ($_POST['settings'] as $key => $value) {
            $key = sanitize($key);
            $value = sanitize($value);
            $conn->query("UPDATE settings SET setting_value = '$value' WHERE setting_key = '$key'");
        }
        logActivity("Update Settings", "System settings updated");
        redirect("/modules/settings/index.php", "Settings updated successfully!");
    }

    if (isset($_POST['update_profile'])) {
        $full_name = sanitize($_POST['full_name']);
        $username = sanitize($_POST['username']);
        $password = $_POST['password'];
        
        $sql = "UPDATE admins SET full_name = ?, username = ? WHERE id = ?";
        if (!empty($password)) {
            $sql = "UPDATE admins SET full_name = ?, username = ?, password = ? WHERE id = ?";
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssi", $full_name, $username, $hashed, $_SESSION['admin_id']);
        } else {
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssi", $full_name, $username, $_SESSION['admin_id']);
        }

        if ($stmt->execute()) {
            $_SESSION['admin_name'] = $full_name;
            $_SESSION['admin_username'] = $username;
            logActivity("Update Profile", "Admin profile updated");
            redirect("/modules/settings/index.php", "Profile updated successfully!");
        }
    }
}

include '../../templates/header.php';
?>

<div class="pt-4 mb-4">
    <h2 class="fw-bold">Settings</h2>
</div>

<div class="row">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">System Configuration</h5>
            </div>
            <div class="card-body p-4">
                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Application Name</label>
                        <input type="text" name="settings[app_name]" class="form-control" value="<?php echo getSetting('app_name'); ?>">
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Currency Symbol</label>
                            <input type="text" name="settings[currency]" class="form-control" value="<?php echo getSetting('currency'); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Monthly Fund (Default)</label>
                            <input type="number" name="settings[monthly_fund]" class="form-control" value="<?php echo getSetting('monthly_fund'); ?>">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Receipt Prefix</label>
                            <input type="text" name="settings[receipt_prefix]" class="form-control" value="<?php echo getSetting('receipt_prefix'); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Theme Color</label>
                            <input type="color" name="settings[theme_color]" class="form-control form-control-color w-100" value="<?php echo getSetting('theme_color'); ?>">
                        </div>
                    </div>
                    <div class="d-grid">
                        <button type="submit" name="update_settings" class="btn btn-primary">Save System Settings</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Admin Profile</h5>
            </div>
            <div class="card-body p-4">
                <?php 
                $admin = $conn->query("SELECT * FROM admins WHERE id = ".$_SESSION['admin_id'])->fetch_assoc();
                ?>
                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" value="<?php echo $admin['full_name']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" value="<?php echo $admin['username']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current">
                    </div>
                    <div class="d-grid">
                        <button type="submit" name="update_profile" class="btn btn-outline-brown">Update Profile</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../../templates/footer.php'; ?>

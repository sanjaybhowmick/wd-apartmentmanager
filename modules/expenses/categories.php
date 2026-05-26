<?php
$page_title = "Expense Categories";
require_once '../../config/config.php';

if (!isLoggedIn()) {
    header("Location: " . SITE_URL . "/login.php");
    exit();
}

if (isset($_POST['add_category'])) {
    $name = sanitize($_POST['name']);
    $conn->query("INSERT INTO expense_categories (name) VALUES ('$name')");
    logActivity("Add Category", "Added expense category $name");
    redirect("/modules/expenses/categories.php", "Category added!");
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Check if category has expenses
    $check = $conn->query("SELECT id FROM expenses WHERE category_id = $id LIMIT 1");
    if ($check->num_rows > 0) {
        redirect("/modules/expenses/categories.php", "Cannot delete category with existing expenses.", "danger");
    }
    $conn->query("DELETE FROM expense_categories WHERE id = $id");
    redirect("/modules/expenses/categories.php", "Category deleted.");
}

$categories = $conn->query("SELECT * FROM expense_categories ORDER BY name ASC");

include '../../templates/header.php';
?>

<div class="pt-4 mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Expenses</a></li>
            <li class="breadcrumb-item active">Categories</li>
        </ol>
    </nav>
    <h2 class="fw-bold">Expense Categories</h2>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="" method="POST" class="mb-4">
                    <div class="input-group">
                        <input type="text" name="name" class="form-control" placeholder="New Category Name" required>
                        <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Category Name</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($c = $categories->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $c['name']; ?></td>
                                <td class="text-end">
                                    <a href="?delete=<?php echo $c['id']; ?>" class="text-danger" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></a>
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

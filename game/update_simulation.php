<?php
// Start session and check for admin login
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/../config.php"; // Include your database connection

// Fetch categories and users
$categoriesQuery = "SELECT id, category_name FROM categories";
$categoriesResult = mysqli_query($conn, $categoriesQuery);

$usersQuery = "SELECT id, username FROM users";
$usersResult = mysqli_query($conn, $usersQuery);

// Get the simulation ID from the URL
$simulation_id = $_GET['id'];

// Fetch simulation details from the database
$query = "SELECT * FROM cat_simulation WHERE id = '$simulation_id'";
$result = mysqli_query($conn, $query);
$simulation = mysqli_fetch_assoc($result);

// Check if form is submitted to update simulation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_user = $_POST['id_user'];
    $id_category = $_POST['id_category'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $status = $_POST['status'];

    // Update simulation in the database
    $query = "UPDATE cat_simulation SET 
              id_user = '$id_user', 
              id_category = '$id_category', 
              start_time = '$start_time', 
              end_time = '$end_time', 
              status = '$status' 
              WHERE id = '$simulation_id'";
    
    if (mysqli_query($conn, $query)) {
        header("Location: cat_simulation.php");
        exit();
    } else {
        $error_message = "Error updating simulation: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Simulation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <div class="container mt-5">
        <h2>Update Simulation</h2>

        <?php if (isset($error_message)) { ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php } ?>

        <form method="POST" action="update_simulation.php?id=<?php echo $simulation_id; ?>">
            <div class="mb-3">
                <label for="id_user" class="form-label">User</label>
                <select id="id_user" name="id_user" class="form-control" required>
                    <option value="">Select User</option>
                    <?php while ($user = mysqli_fetch_assoc($usersResult)) { ?>
                    <option value="<?php echo $user['id']; ?>" <?php echo $simulation['id_user'] == $user['id'] ? 'selected' : ''; ?>>
                        <?php echo $user['username']; ?>
                    </option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="id_category" class="form-label">Category</label>
                <select id="id_category" name="id_category" class="form-control" required>
                    <option value="">Select Category</option>
                    <?php while ($category = mysqli_fetch_assoc($categoriesResult)) { ?>
                    <option value="<?php echo $category['id']; ?>" <?php echo $simulation['id_category'] == $category['id'] ? 'selected' : ''; ?>>
                        <?php echo $category['category_name']; ?>
                    </option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="start_time" class="form-label">Start Time</label>
                <input type="datetime-local" id="start_time" name="start_time" class="form-control" value="<?php echo $simulation['start_time']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="end_time" class="form-label">End Time</label>
                <input type="datetime-local" id="end_time" name="end_time" class="form-control" value="<?php echo $simulation['end_time']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-control" required>
                    <option value="pending" <?php echo $simulation['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="in_progress" <?php echo $simulation['status'] == 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                    <option value="completed" <?php echo $simulation['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update Simulation</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

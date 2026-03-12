<?php
// Start session and check for admin login
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/../config.php"; // Include your database connection

// Fetch all categories and users for selection
$categoriesQuery = "SELECT id, category_name FROM categories";
$categoriesResult = mysqli_query($conn, $categoriesQuery);

$usersQuery = "SELECT id, username FROM users";
$usersResult = mysqli_query($conn, $usersQuery);

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_user = $_POST['id_user'];
    $id_category = $_POST['id_category'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $status = 'pending';

    // Insert the new simulation into the database
    $query = "INSERT INTO cat_simulation (id_user, id_category, start_time, end_time, status) 
              VALUES ('$id_user', '$id_category', '$start_time', '$end_time', '$status')";
    if (mysqli_query($conn, $query)) {
        header("Location: cat_simulation.php");
        exit();
    } else {
        $error_message = "Error creating simulation: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Simulation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <div class="container mt-5">
        <h2>Create New Simulation</h2>

        <?php if (isset($error_message)) { ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php } ?>

        <form method="POST" action="create_simulation.php">
            <div class="mb-3">
                <label for="id_user" class="form-label">User</label>
                <select id="id_user" name="id_user" class="form-control" required>
                    <option value="">Select User</option>
                    <?php while ($user = mysqli_fetch_assoc($usersResult)) { ?>
                    <option value="<?php echo $user['id']; ?>"><?php echo $user['username']; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="id_category" class="form-label">Category</label>
                <select id="id_category" name="id_category" class="form-control" required>
                    <option value="">Select Category</option>
                    <?php while ($category = mysqli_fetch_assoc($categoriesResult)) { ?>
                    <option value="<?php echo $category['id']; ?>"><?php echo $category['category_name']; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="start_time" class="form-label">Start Time</label>
                <input type="datetime-local" id="start_time" name="start_time" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="end_time" class="form-label">End Time</label>
                <input type="datetime-local" id="end_time" name="end_time" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Create Simulation</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

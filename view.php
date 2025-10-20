<?php
include 'db_connect.php';

$message = '';
$edit_id = isset($_GET['edit']) ? intval($_GET['edit']) : 0;
$edit_data = null;

if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    
    $stmt_delete = $conn->prepare("DELETE FROM tbl_participants WHERE id = ?");
    $stmt_delete->bind_param("i", $delete_id);
    
    if ($stmt_delete->execute()) {
        $stmt_delete->close();
        $message = '<p style="color: green;">Participant deleted successfully.</p>';
        header("Location: view.php");
        exit();
    } else {
        $stmt_delete->close();
        $message = '<p style="color: red;">Error deleting record: ' . $conn->error . '</p>';
    }
}

if ($edit_id > 0) {
    $stmt_edit = $conn->prepare("SELECT id, fullname, email FROM tbl_participants WHERE id = ?");
    $stmt_edit->bind_param("i", $edit_id);
    $stmt_edit->execute();
    $result_edit = $stmt_edit->get_result();
    
    if ($result_edit->num_rows == 1) {
        $edit_data = $result_edit->fetch_assoc();
    } else {
        $message = '<p style="color: red;">Participant not found.</p>';
        $edit_id = 0;
    }
    $stmt_edit->close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_participant'])) {
    $id = intval($_POST['id']);
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];

    $stmt_update = $conn->prepare("UPDATE tbl_participants SET fullname=?, email=? WHERE id=?");
    $stmt_update->bind_param("ssi", $fullname, $email, $id);
    
    if ($stmt_update->execute()) {
        $stmt_update->close();
        $message = '<p style="color: green;">Participant updated successfully.</p>';
        header("Location: view.php");
        exit();
    } else {
        $stmt_update->close();
        $message = '<p style="color: red;">Error updating record: ' . $conn->error . '</p>';
    }
}

$sql_select_all = "SELECT id, fullname, email, date_registered FROM tbl_participants ORDER BY id ASC";
$result_participants = $conn->query($sql_select_all);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel = "stylesheet" href ="style.css">
    <title>Registered Participants</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { width: 90%; margin: 50px auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .links a { margin-right: 15px; }
        .edit-form-container { background-color: #e6f7ff; padding: 20px; margin-bottom: 20px; border: 1px solid #b3e0ff; }
        input[type="text"], input[type="email"] { width: 300px; padding: 8px; margin-top: 5px; }
        .action-link { margin-right: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Registered Participants</h1>
        <p class="links"><a href="index.php">Back to Registration</a></p>
        <hr>
        
        <?php echo $message; ?>

        <?php if ($edit_data): ?>
        <div class="edit-form-container">
            <h2>Edit Participant (ID: <?php echo $edit_data['id']; ?>)</h2>
            <form action="view.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
                
                <label for="fullname">Full Name:</label>
                <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($edit_data['fullname']); ?>" required>
                
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($edit_data['email']); ?>" required>
                
                <br><br>
                <input type="submit" name="update_participant" value="Update Participant">
                <a href="view.php">Cancel Edit</a>
            </form>
        </div>
        <?php endif; ?>

        <h2>Participant List</h2>
        <?php if ($result_participants->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Date Registered</th>
                        <th>Actions (Admin)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result_participants->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo $row['date_registered']; ?></td>
                        <td>
                            <a class="action-link" href="view.php?edit=<?php echo $row['id']; ?>">Edit</a> | 
                            <a class="action-link" href="view.php?delete=<?php echo $row['id']; ?>" 
                                onclick="return confirm('Are you sure you want to delete this participant?');">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No participants registered yet.</p>
        <?php endif; ?>

    </div>
</body>
</html>
<?php close_db_connection($conn); ?>
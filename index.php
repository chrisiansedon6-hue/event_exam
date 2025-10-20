<?php
include 'db_connect.php';

$max_slots = 10;
$sql_count = "SELECT COUNT(*) AS total FROM tbl_participants";
$result_count = $conn->query($sql_count);
$row_count = $result_count->fetch_assoc();
$current_participants = $row_count['total'];

$is_full = ($current_participants >= $max_slots);

$message = '';
if (isset($_GET['status']) && $_GET['status'] == 'success') {
    $new_participant_number = $current_participants + 1;
    $message = '<p style="color: green; font-weight: bold;">Registration successful! You are participant number ' . $new_participant_number . '.</p>';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel = "stylesheet" href ="style.css">
    <title>Event Registration</title>
</head>
<body>
    <div class="container">
        <h1>Event Registration System</h1>
        <p class="links"><a href="view.php">View Participants</a></p>
        <hr>

        <h2>Registration Status</h2>
        <?php echo $message; ?>

        <?php if ($is_full): ?>
            <p class="full">Registration is Full! (<?php echo $current_participants; ?>/<?php echo $max_slots; ?>)</p>
        <?php else: ?>
            <p class="available">Slots Available: <?php echo $max_slots - $current_participants; ?> out of <?php echo $max_slots; ?></p>
            
            <h2>Register Here</h2>
            
            <form action="register.php" method="POST">
                <label for="fullname">Full Name:</label>
                <input type="text" id="fullname" name="fullname" required>
                
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
                
                <br><br>
                <input type="submit" value="Register">
            </form>
        <?php endif; ?>

    </div>
</body>
</html>
<?php close_db_connection($conn); ?>
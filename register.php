<?php
include 'db_connect.php';


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['fullname']) && isset($_POST['email'])) {
    
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];

    
    if (empty($fullname) || empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid input provided. Please go back and try again.");
    }

    
    $stmt_check = $conn->prepare("SELECT id FROM tbl_participants WHERE email = ?");
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $result = $stmt_check->get_result();
    
    if ($result->num_rows > 0) {
        $stmt_check->close();
        die("Error: This email is already registered.");
    }
    $stmt_check->close();

    
    $max_slots = 10;
    $sql_count = "SELECT COUNT(*) AS total FROM tbl_participants";
    $result_count = $conn->query($sql_count);
    $row_count = $result_count->fetch_assoc();
    $current_participants = $row_count['total'];

    if ($current_participants >= $max_slots) {
        header("Location: index.php?status=full");
        exit();
    }


    $stmt_insert = $conn->prepare("INSERT INTO tbl_participants (fullname, email) VALUES (?, ?)");
    $stmt_insert->bind_param("ss", $fullname, $email);

    if ($stmt_insert->execute()) {
        $stmt_insert->close();
        header("Location: index.php?status=success");
        exit();
    } else {
        echo "Error: " . $stmt_insert->error;
        $stmt_insert->close();
    }
} else {
    
    header("Location: index.php");
    exit();
}

close_db_connection($conn);
?>
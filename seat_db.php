<?php
// Connect to your database (update with your database credentials)
$db_host = 'localhost';
$db_user = 'your_db_user';
$db_pass = '';
$db_name = 'seat_booking';

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle seat selection
if (isset($_POST['seat_id']) && isset($_POST['status'])) {
    $seat_id = $_POST['seat_id'];
    $status = $_POST['status'];

    // Update the seat status in the database
    $query = "UPDATE seats SET status = '$status' WHERE id = $seat_id";

    if (mysqli_query($conn, $query)) {
        echo "Seat status updated successfully";
    } else {
        echo "Error updating seat status: " . mysqli_error($conn);
    }
}

// Close the database connection
mysqli_close($conn);
?>

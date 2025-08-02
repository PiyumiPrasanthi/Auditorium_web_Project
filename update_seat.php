<?php
include "db_connection.php";

// Check if the request method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the seat number and status from the AJAX request
    $seatNumber = $_POST["seat_number"];
    $status = $_POST["status"];

    // Perform the database update
    $sql = "UPDATE seats SET is_available = ? WHERE event_id = ? AND seat_number = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sis", $status, $event_id, $seatNumber);

    // set the $event_id variable to the appropriate event ID

    if ($stmt->execute()) {
        // Successfully updated the seat status in the database
        echo "Seat status updated successfully.";
    } else {
        // Error occurred while updating the database
        echo "Error updating seat status: " . $stmt->error;
    }
} else {
    // Handle invalid requests (e.g., GET requests)
    echo "Invalid request.";
}
?>


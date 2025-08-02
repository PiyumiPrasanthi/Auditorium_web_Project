<?php
// Include your database connection code
include "db_connection.php";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $firstname = $_POST["Firstname"];
    $lastname = $_POST["Lastname"];
    $email = $_POST["Email"];
    $phone = $_POST["phone"];
    $eventDate = $_POST["Edate"]; // Assuming the date input has the name "Edate"
    $startTime = $_POST["Stime"];
    $endTime = $_POST["Etime"];
    $notes = $_POST["discrip"];

    // Store the form data in the database (replace 'booking_request' with your table name)
    $insertQuery = "INSERT INTO booking_requests (firstname, lastname, email, phone, event_date, start_time, end_time, additional_notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $insertQuery);
    mysqli_stmt_bind_param($stmt, 'ssssssss', $firstname, $lastname, $email, $phone, $eventDate, $startTime, $endTime, $notes);
    if (mysqli_stmt_execute($stmt)) {
        // Form data successfully stored in the database
        header("Location: thank_you_page.php"); // Redirect to the thank you page
        exit; // Make sure to exit to stop further execution
    } else {
        // Handle the case where data couldn't be stored
        echo "Error submitting the booking request.";
    }
    
}
?>

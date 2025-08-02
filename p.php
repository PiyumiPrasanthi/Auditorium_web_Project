<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Booking</title>
    <style>
        /* Updated CSS styles for seats */
        body {
            font-family: Arial, sans-serif;
            text-align: center;
        }
        h2 {
            color: green;
        }
        h3 {
            color: #555;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        li {
            margin-bottom: 10px;
        }
        .seat {
            width: 40px;
            height: 40px;
            border: 2px solid #ccc;
            display: inline-block;
            margin: 5px;
            cursor: pointer;
            background-color: #EFEFEF;
        }
        .selected {
            background-color: #4CAF50; /* Green */
            border: 2px solid #45A049;
        }
    </style>
</head>
<body>
<?php
require 'vendor/autoload.php'; // Include PHPMailer
require 'vendor/autoload.php'; // Include QR code generator

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
use BaconQrCode\Common\Mode;
use BaconQrCode\Encoder\Encoder;
use BaconQrCode\Renderer\Image\Png;
use BaconQrCode\Writer;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve the selected seats, event ID, and sender's email
    $selectedSeats = explode(',', $_POST["selected_seats"]);
    $event_id = $_POST["event_id"];
    $sender_email = $_POST["sender_email"];

    // Connect to the database and retrieve event details
    include "db_connection.php";

    // Fetch event name and any pricing information you have
    $event_name = "";
    $seat_price = 0; // You may have different pricing logic

    // Replace with your database query to fetch event details
    $sql = "SELECT event_name, amount FROM events WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $event_id);

    if ($stmt->execute()) {
        $stmt->bind_result($event_name, $seat_price);
        $stmt->fetch();
    }

    // Calculate the total payment based on the selected seats
    $total_payment = count($selectedSeats) * $seat_price;

    // Display event name and total payment
    echo "<h2>Event Name: $event_name</h2>";
    echo "<h3>Total Payment: $total_payment</h3>";

    // List the selected seats
    echo "<h3>Selected Seats:</h3>";
    echo "<ul>";
    foreach ($selectedSeats as $seat) {
        echo "<li>Seat $seat</li>";
    }
    echo "</ul>";

    // Collect the sender's email address and handle payment
    echo "<form method='post' action='next.php'>";
    echo "<input type='hidden' name='selected_seats' value='" . implode(',', $selectedSeats) . "'>";
    echo "<input type='hidden' name='event_id' value='$event_id'>";
    echo "<input type='email' name='sender_email' placeholder='Your Email' required>";
    echo "<button type='submit' name='make_payment'>Make Payment</button>";
    echo "</form>";

    if (isset($_POST['make_payment'])) {
        // If the "Make Payment" button is clicked, send an email with a QR code

        // Generate a QR code with the payment details (event ID, selected seats)
        $qrCodeText = "Event ID: $event_id\n";
        $qrCodeText .= "Selected Seats: " . implode(',', $selectedSeats) . "\n";

        $writer = new Writer(new Png());
        $qrCode = $writer->writeString($qrCodeText);

        // Create a new PHPMailer instance
        $mail = new PHPMailer(true);

        // Configure your SMTP settings
        $mail->SMTPDebug = SMTP::DEBUG_OFF;
        $mail->isSMTP();
        $mail->Host = 'smtp.example.com'; // Your SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = 'your_username@example.com'; // Your SMTP username
        $mail->Password = 'your_password'; // Your SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587; // Your SMTP port

        // Sender and recipient settings
        $mail->setFrom('your_username@example.com', 'Your Name'); // Your email and name
        $mail->addAddress($sender_email, 'Recipient Name'); // Recipient's email and name

        // Email subject and body
        $mail->Subject = 'Payment Confirmation';
        $mail->Body = 'Thank you for making a payment of $total_payment.';

        // Attach the QR code to the email
        $mail->addStringAttachment($qrCode, 'qr_code.png', 'base64', 'image/png');

        try {
            $mail->send();
            echo 'Payment successful. Confirmation email sent.';
        } catch (Exception $e) {
            echo 'Email could not be sent. Mailer Error: ' . $mail->ErrorInfo;
        }
    }
}
?>

</body>
</html>

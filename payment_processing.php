<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Booking</title>
<style> 
body {
    font-family: Arial, sans-serif;
    text-align: center;
    background-color: #f0f0f0; /* Background color for the entire page */
    margin: 0;
    padding: 0;
}

h2 {
    color: #007f3e; /* Dark green color for headings */
    font-size: 24px;
}

h3 {
    color: #555;
    font-size: 18px;
}

ul {
    list-style: none;
    padding: 0;
}

li {
    margin-bottom: 10px;
    font-size: 16px;
}

/* Styling for seat elements */
.seat {
    width: 40px;
    height: 40px;
    border: 2px solid #ccc;
    display: inline-block;
    margin: 5px;
    cursor: pointer;
    background-color: #EFEFEF;
    transition: background-color 0.3s, border 0.3s;
    border-radius: 4px;
    text-align: center;
    line-height: 40px;
    font-weight: bold;
}

/* Styling for selected seats */
.selected {
    background-color: #007f3e; 
    border: 2px solid #004a24; 
    color: #fff; /* White text color */
}

/* Styling for the submit button */
button {
    background-color: #007f3e;
    color: #fff;
    border: none;
    padding: 10px 20px;
    font-size: 18px;
    cursor: pointer;
    border-radius: 4px;
}

button:hover {
    background-color: #004a24; /* Darker green on hover */
}
input[type="text"],
input[type="email"],
input[type="tel"] {
    width: 60; /* Make the inputs 100% wide */
    padding: 10px; /* Increase padding for better spacing and larger appearance */
    font-size: 18px; /* Increase font size for better readability */
    margin-bottom: 15px; /* Increase the margin between form fields */
}
.columnset{
    display: flex;
    flex-direction: column;
}
</style>
</head>
<body>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Retrieve the selected seats and event ID
        $selectedSeats = isset($_POST["selected_seats"]) ? explode(',', $_POST["selected_seats"]) : [];
        $event_id = isset($_POST["event_id"]) ? $_POST["event_id"] : 0;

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
        
    }
    
    ?>
    
    <form method="post" action="payment_processing.php">
     <div class="columnset">
       <div class="row-1">
        <input type="hidden" name="event_id" value="<?php echo $event_id; ?>">
        <input type="hidden" name="total_payment" value="<?php echo $total_payment; ?>">
        <input type="hidden" name="selected_seats" value="<?php echo implode(',', $selectedSeats); ?>">

        <!-- User Information Fields -->
        <input type="text" name="user_name" placeholder="Your Name" required autocomplete="off">
        <input type="email" name="user_email" placeholder="Your Email" required autocomplete="off">
        <input type="tel" name="user_phone" placeholder="Your Phone Number" required autocomplete="off">

            </div>
       <div class="row-2">
        <button type="submit">Get QR Code</button>
        </div>
        </div>
    </form>
</body>
</html>
<?php
use PHPMailer\PHPMailer\PHPMailer;

// include('qrcodegenarator/qrlib.php');
        
//     $param = $_GET['id']; // remember to sanitize that - it is user input!
    
//     // we need to be sure ours script does not output anything!!!
//     // otherwise it will break up PNG binary!
    
//     ob_start("callback");
    
//     // here DB request or some processing
//     $codeText = 'DEMO - '.$param;
    
//     // end of processing here
//     $debugLog = ob_get_contents();
//     ob_end_clean();
    
//     // outputs image directly into browser, as PNG stream
//     QRcode::png($codeText);
// Include the QR Code library
require_once 'qrcodegenarator/qrlib.php';

// Rest of your code
$qrCodeContent = "Event ID: $event_id\nTotal Payment: $$total_payment\nSelected Seats: " . implode(', ', $selectedSeats);
$qrCodePath = "qrcodes/qrcode_$event_id.png"; // Adjust the path as needed
QRcode::png($qrCodeContent, $qrCodePath, QR_ECLEVEL_L, 5);


require_once 'PHPMailer/PHPMailer.php';
require_once 'PHPMailer/SMTP.php';
require_once 'PHPMailer/Exception.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve the user information from the form
    $user_name = isset($_POST["user_name"]) ? $_POST["user_name"] : "";
    $user_email = isset($_POST["user_email"]) ? $_POST["user_email"] : "";
    $user_phone = isset($_POST["user_phone"]) ? $_POST["user_phone"] : "";

    // Retrieve event and payment details from the form
    $event_id = isset($_POST["event_id"]) ? $_POST["event_id"] : 0;
    $total_payment = isset($_POST["total_payment"]) ? $_POST["total_payment"] : 0;
    $selected_seats = isset($_POST["selected_seats"]) ? $_POST["selected_seats"] : "";

    // Check if the email field is not empty before sending the email
    if (!empty($user_email)) {
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'piyumipa99@gmail.com'; // Replace with your Gmail username
        $mail->Password = 'cimi cvgt zmni yqki'; // Replace with your Gmail password
        $mail->SMTPSecure = "ssl";
        $mail->Port = 465;

       
        $mail->setFrom('piyumipa99@gmail.com', 'Event Ticket'); 
        $mail->addAddress($user_email, $user_name);

        // Email subject and body
        $mail->Subject = 'Ticket Confirmation';
        $mail->Body = "Thank you $user_name, for booking your tickets.\n\n";
        $mail->Body .= "Event name: $event_name\n";
        // $mail->Body .= "Total Payment: $$total_payment\n";
        // $mail->Body .= "Selected Seats: $selected_seats\n";

        // Send the email
        try {
            $mail->addAttachment($qrCodePath, 'QR Code.png');

            $mail->send();
            echo '<br>Check your Email.Confirmation email with QR code sent successfully.';
        } catch (Exception $e) {
            echo 'Email could not be sent. Mailer Error: ' . $mail->ErrorInfo;
        }
        
      
        include "db_connection.php";

        $updateSuccess = false;
if (!empty($selectedSeats)) {
    // Create a prepared statement to update the seats
    $sqlUpdateSeat = "UPDATE seats SET is_available = 0 WHERE event_id = ? AND seat_number = ?";
    $stmtUpdateSeat = $conn->prepare($sqlUpdateSeat);

    if ($stmtUpdateSeat) {
        // Bind parameters for each selected seat
        $stmtUpdateSeat->bind_param("is", $event_id, $seatNumber);

        foreach ($selectedSeats as $seatNumber) {
            if ($stmtUpdateSeat->execute()) {
                $updateSuccess = true;
            }
        }
    }
}

if ($updateSuccess) {
    echo " ";
} else {
    echo "Failed to update selected seats.";
}
}
}
?>



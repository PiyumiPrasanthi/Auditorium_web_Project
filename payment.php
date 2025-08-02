<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f3f3f3;
        }
        .container {
            max-width: 400px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        h2 {
            color: #333;
        }
        p {
            color: #777;
            font-size: 18px;
            margin-top: 20px;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 18px;
            margin-top: 20px;
        }
        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <?php
    include "db_connection.php";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST["selected_seats"]) && isset($_POST["id"])) {
            $selectedSeats = json_decode($_POST["selected_seats"]);
            $event_id = $_POST["id"];
            
            // Update the seat availability to 'sold' in the database
            foreach ($selectedSeats as $seatId) {
                $sql = "UPDATE seats SET is_available = 0 WHERE seat_id = ? AND event_id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ii", $seatId, $event_id);
                $stmt->execute();
            }

            // Fetch the event amount from the database
            $sql = "SELECT amount FROM events WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $event_id);

            $eventAmount = 0;

            if ($stmt->execute()) {
                $stmt->bind_result($eventAmount);
                $stmt->fetch();
            }

            // Calculate the total payment amount
            $totalAmount = count($selectedSeats) * $eventAmount;
        }
    }
    ?>

    <div class="container">
        <h2>Payment Details</h2>
        <?php
            echo "<p>Payment Amount: $totalAmount USD</p>";
        ?>
        <p>Selected Seat Numbers: <?php echo implode(', ', $selectedSeats); ?></p>
        <form action="payment_processing.php" method="post">
            <input type="hidden" name="total_amount" value="<?php echo $totalAmount; ?> ">
            <button type="submit">Get QR Code</button>
        </form>
    </div>
</body>
</html>

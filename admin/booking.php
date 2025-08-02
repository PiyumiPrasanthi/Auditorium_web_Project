<?php include('db_connect.php');?>



    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .delete-btn {
            background-color: #f44336;
            color: white;
            border: none;
            padding: 5px 10px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 12px;
            cursor: pointer;
            border-radius: 3px;
        }
    </style>
</head>
<body>

<?php

// Fetch data from the booking_requests table
$sql = "SELECT id, firstname, lastname, email, phone, event_date, start_time, end_time, additional_notes FROM booking_requests";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr><th>ID</th><th>First Name</th><th>Last Name</th><th>Email</th><th>Phone</th><th>Event Date</th><th>Start Time</th><th>End Time</th><th>Additional Notes</th><th>Action</th></tr>";
    // output data of each row
    while($row = $result->fetch_assoc()) {
        echo "<tr><td>".$row["id"]."</td><td>".$row["firstname"]."</td><td>".$row["lastname"]."</td><td>".$row["email"]."</td><td>".$row["phone"]."</td><td>".$row["event_date"]."</td><td>".$row["start_time"]."</td><td>".$row["end_time"]."</td><td>".$row["additional_notes"]."</td><td><button class='delete-btn' onclick='deleteRecord(".$row["id"].")'>Delete</button></td></tr>";
    }
    echo "</table>";
} else {
    echo "0 results";
}
$conn->close();
?>

<script>
    function deleteRecord(id) {
        // You can use AJAX or form submission to delete the record
        if (confirm("Are you sure you want to delete this record?")) {
            // Perform delete operation using AJAX or form submission
            alert("Record with ID " + id + " deleted!");
            // You may want to reload the page or update the table after deleting
        }
    }
</script>

</body>
</html>


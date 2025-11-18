<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Time Availability</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2>Time Availability</h2>

    <table>
        <tr>
            <th>Name</th>
            <th>Date</th>
            <th>Location</th>
            <th>Volunteer Required</th>
            <th>Event Description</th>
            <th>Participation</th>
        </tr>

        <?php
        // Database connection
        include("connectdb.php");

        if (isset($_POST['participate_button'])) {
            // Get event ID from the button click
            $event_id = $_POST['event_id'];

            // Check if the volunteer requirement is full
            $sql = "SELECT volunteer_required FROM event WHERE event_id = $event_id";
            $result = mysqli_query($conn, $sql);
            if ($result && mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                $volunteer_required = $row['volunteer_required'];

                // Check the number of participants for this event
                $sql = "SELECT COUNT(*) as participant_count FROM participant WHERE event_id = $event_id";
                $result = mysqli_query($conn, $sql);
                if ($result && mysqli_num_rows($result) > 0) {
                    $row = mysqli_fetch_assoc($result);
                    $participant_count = $row['participant_count'];

                    // If volunteer requirement is not full, confirm participation
                    if ($participant_count < $volunteer_required) {
                        // Get user's email (you need to implement user authentication here)
                        $user_email = "user@example.com"; // Replace with the actual user's email

                        // Send confirmation email
                        $to = $user_email;
                        $subject = "Event Participation Confirmation";
                        $message = "Thank you for confirming your participation in this event.";
                        $headers = "From: your_email@example.com"; // Replace with your email address or sender name

                        // Send the email
                        if (mail($to, $subject, $message, $headers)) {
                            // Insert the participant into the database
                            $sql = "INSERT INTO participant (event_id, user_email) VALUES ($event_id, '$user_email')";
                            if (mysqli_query($conn, $sql)) {
                                echo "Confirmation email sent successfully, and you are now registered for the event.";
                            } else {
                                echo "Failed to insert participant data.";
                            }
                        } else {
                            echo "Failed to send the confirmation email.";
                        }
                    } else {
                        echo "Application quota is full for this event.";
                    }
                } else {
                    echo "Error counting participants.";
                }
            } else {
                echo "Error fetching volunteer requirement.";
            }
        }

        // Query to retrieve data from the 'event' table
        $sql = "SELECT event_id, event_name, event_date, event_location, volunteer_required, event_description, event_remarks FROM event";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $row["event_name"] . "</td>";
                    echo "<td>" . $row["event_date"] . "</td>";
                    echo "<td>" . $row["event_location"] . "</td>";
                    echo "<td>" . $row["volunteer_required"] . "</td>";
                    echo "<td>" . $row["event_description"] . "</td>";
                    echo "<td>";
                    // Display the participation button if the event is available for participation
                    if ($row["volunteer_required"] > 0) {
                        echo "<form method='post'>";
                        echo "<input type='hidden' name='event_id' value='" . $row["event_id"] . "'>";
                        echo "<button type='submit' name='participate_button'>Participate</button>";
                        echo "</form>";
                    } else {
                        echo "N/A";
                    }
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No data available</td></tr>";
            }
        } else {
            echo "Error: " . mysqli_error($conn);
        }

        // Close the database connection
        mysqli_close($conn);
        ?>
    </table>

    <?php
    if (isset($_GET['logout'])) {
        session_destroy();
        header("Location: .php");
        exit();
    }
    ?>
</body>
</html>
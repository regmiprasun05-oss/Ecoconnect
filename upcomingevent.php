<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Upcoming Events</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        .header {
            background-color: #4CAF50; /* Green color */
            color: #fff;
            padding: 20px;
            text-align: right;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }


       

        .confirmation-message {
            background-color: #4CAF50; /* Green color for confirmation message */
            color: #fff;
            padding: 10px;
            text-align: center;
            margin-bottom: 20px;
        }

        .event-details {
            padding: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <!-- Logout Button in Top Right Corner -->
        <form method="get">
        </form>
    </div>
    
    <div class="container">
        <h2>Upcoming Events </h2>

        <!-- Display the confirmation message and event details -->
        <?php if (!empty($confirmation_message)) : ?>
            <div class="confirmation-message">
                <?php echo $confirmation_message; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($email_message)) : ?>
            <div class="event-details">
                <?php echo $email_message; ?>
            </div>
       <?php endif; ?>

        

<table>
    <tr>
        <th>Name</th>
        <th>Date</th>
        <th>Location</th>
        <th>Volunteer Required</th>
        <th>Event Description</th>
        <th>remarks</th>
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
                    // Retrieve the user's email from the database
                    $user_email = ""; // Initialize the user's email
                    if ($result) {
                     if (mysqli_num_rows($result) > 0) {
                      while ($row = mysqli_fetch_assoc($result)) {
                    $volunteer_id = $row['volunteer_id']; 
                

                  
                    $sql = "SELECT email FROM user WHERE volunteer_id = $volunteer_id ";

                    $result = mysqli_query($conn, $sql);
                    if ($result && mysqli_num_rows($result) > 0) {
                        $row = mysqli_fetch_assoc($result);
                        $user_email = $row['email']; // Retrieve the user's email from the database
                    }
                }
            }
        }

                        // Send confirmation email
                        $to = $user_email;
                        $subject = "Event Participation Confirmation";
                        $email_message = "Thank you for confirming your participation in this event.";
                        $headers = "From: ecoconnect2000@gmail.com"; // Replace with your email address or sender name
                        $email_subject = "Event Participation Confirmation";
                        $email_message = "Thank you for your participation in the event. Here are the event details:\n";
                        $sql = "SELECT event_id, event_name, event_date, event_location, volunteer_required, event_description, event_remarks FROM event";
                         $result = mysqli_query($conn, $sql);

                          if ($result) {
                        if (mysqli_num_rows($result) > 0) {
                          while ($row = mysqli_fetch_assoc($result)) {
                        $email_message .= "Event Name: " . $row["event_name"] . "\n";
                        $email_message .= "Event Date: " . $row["event_date"] . "\n";
                        $email_message .= "Event Location: " . $row["event_location"] . "\n";
                        $email_message .= "Event Description: " . $row["event_description"] . "\n";
                    }
                }
            }
                        // Send the email
                        if (mail($to, $subject, $email_message, $headers)) {
                            // Insert the participant into the database (if not already done)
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
                        echo "User's email not found in the database.";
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
                echo "<td>" . $row["event_remarks"] . "</td>";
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
            echo "<tr><td colspan='7'>No data available</td></tr>";
        }
    } else {
        echo "Error: " . mysqli_error($conn);
    }
    // Define the current date
$current_date = date("Y-m-d");

// Delete events with expiry_date less than the current date
$sql = "DELETE FROM event WHERE expiry_date < '$current_date'";
if (mysqli_query($conn, $sql)) {
    echo "Events with past expiry dates have been deleted.";
} else {
    echo "Error deleting events: " . mysqli_error($conn);
}
mysqli_close($conn);
    ?>
</table>
</body>
</html>
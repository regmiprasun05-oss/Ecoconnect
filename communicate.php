<?php

include("connectdb.php");

// Get the current date
$current_date = date("Y-m-d");

// Get the list of events that happened last week
$sql = "SELECT event_id, org_id, event_name, event_date, event_location, volunteer_required, event_description, event_remarks  FROM event WHERE event_date BETWEEN '$current_date' - INTERVAL 7 DAY AND '$current_date'";
$result = mysqli_query($conn, $sql);

// Create an empty array to store the volunteer information
$volunteer_information = [];

// Iterate over the list of events and get the volunteer information for each event
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $event_id = $row["event_id"];
        $org_id = $row["org_id"];
        $event_name = $row["event_name"];
        $event_date = $row["event_date"];
        $event_location = $row["event_location"];
        $volunteer_required = $row["volunteer_required"];
        $event_description = $row["event_description"];
        $event_remarks = $row["event_remarks"];
        

        // Get the list of volunteers for the event
        $sql = "SELECT volunteer_id, volunteer_name, email, volunteer_contact_number FROM participant WHERE event_id = $event_id";
        $result2 = mysqli_query($conn, $sql);

        // Create an empty array to store the volunteer information for the event
        $event_volunteer_information = [];

        // Iterate over the list of volunteers for the event and add their information to the array
        if ($result2 && mysqli_num_rows($result2) > 0) {
            while ($row2 = mysqli_fetch_assoc($result2)) {
                $volunteer_id = $row2["volunteer_id"];
                $volunteer_name = $row2["volunteer_name"];
                $email = $row2["email"];
                $volunteer_contact_number = $row2["volunteer_contact_number"];

                $event_volunteer_information[] = [
                    "volunteer_id" => $volunteer_id,
                    "volunteer_name" => $volunteer_name,
                    "email" => $email,
                    "volunteer_contact_number" => $volunteer_contact_number,
                ];
            }
        }

        // Add the event volunteer information to the main volunteer information array
        $volunteer_information[] = [
            "event_id" => $event_id,
            "org_id" => $org_id,
            "event_name" => $event_name,
            "event_date" => $event_date,
            "event_location" => $event_location,
            "volunteer_required" => $volunteer_required,
            "event_description" => $event_description,
            "event_remarks" => $event_remarks,
            "event_volunteer_information" => $event_volunteer_information,
        ];
    }
}

// Send the email digest to organizations
$organizations = [];
foreach ($organizations as $organization) {
    $email_message = "";

    $email_message .= "Dear " . $organization->name . ",\n";

    $email_message .= "Here is a summary of the volunteers who participated in your events last week:\n\n";

    foreach ($volunteer_information as $event_volunteer_information) {
        if ($event_volunteer_information["org_id"] == $organization->id) {
            $email_message .= "Event Name: " . $event_volunteer_information["event_name"] . "\n";
            $email_message .= "Event Date: " . $event_volunteer_information["event_date"] . "\n";
            $email_message .= "Event Location: " . $event_volunteer_information["event_location"] . "\n";
            $email_message .= "Volunteer Required: " . $event_volunteer_information["volunteer_required"] . "\n";
            $email_message .= "Event Description: " . $event_volunteer_information["event_description"] . "\n";
            $email_message .= "Event Remarks: " . $event_volunteer_information["event_remarks"] .  "\n";

foreach ($event_volunteer_information["event_volunteer_information"] as $volunteer_information) {
    $email_message .= "Volunteer Name: " . $volunteer_information["volunteer_name"] . "\n";
    $email_message .= "Volunteer Email: " . $volunteer_information["email"] . "\n";
    $email_message .= "Volunteer Phone Number: " . $volunteer_information["volunteer_contact_number"] . "\n";
}

$email_message .= "\n";
}

$email_message .= "Thank you for your continued support of our organization.\n";

// Send the email digest to the organization
$to = $organization->email;
$subject = "Volunteer Digest for " . $organization->name;
$headers = "From: ecoconnect2000@gmail.com"; // Replace with your email address or sender name
mail($to, $subject, $email_message, $headers);
}
}
?>
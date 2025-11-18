<!DOCTYPE html>
<html>


<body>
	<center>
		<?php

	$conn = mysqli_connect("localhost", "root", "", "test");

		
		// Check connection
		if($conn === false){
			die("ERROR: Could not connect."
				. mysqli_connect_error());
		}
		
		
        
		$eventName = $_POST['event_name'];
		$eventDate = $_POST['event_date'];
		$eventLocation = $_POST['event_location'];
		$volunteerRequired = $_POST['volunteer_required'];
        $eventDescription = $_POST['event_description'];
        $remarks = $_POST['event_remarks'];

         

// Calculate the expiry date (event date + 1 day)
        $eventDate_timestamp = strtotime($eventDate); // Convert event date to a Unix timestamp
        $expiry_date_timestamp = $eventDate_timestamp + 24 * 60 * 60; // Add 1 day in seconds
        $expiry_date = date('Y-m-d', $expiry_date_timestamp); // Convert back to 'YYYY-MM-DD' format

// Now, $expiry_date contains the calculated expiry date (one day after the event date)
		
	    $sql = "INSERT INTO event VALUES ('','$eventName','$eventDate','$eventLocation','$volunteerRequired','$eventDescription','$remarks', '$expiry_date')";
		
		if(mysqli_query($conn, $sql)){
			echo "<h3>data stored in a database successfully."
				. " Please browse your localhost php my admin"
				. " to view the updated data</h3>";

			
		} else{
			echo "ERROR: Hush! Sorry $sql. "
				. mysqli_error($conn);
		}
		

		mysqli_close($conn);
		
		?>
	</center>
</body>

</html>
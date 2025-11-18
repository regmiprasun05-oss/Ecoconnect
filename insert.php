<!DOCTYPE html>
<html>


<body>
	<center>
		<?php

	$conn = mysqli_connect("localhost", "root", "", "ecoconnect");

		
		// Check connection
		if($conn === false){
			die("ERROR: Could not connect. "
				. mysqli_connect_error());
		}
		
		
        
		$full_name = $_POST['full_name'];
		$email = $_POST['email'];
		$address = $_POST['address'];
		$contact_number = $_POST['contact_number'];
        $password = $_POST['password'];
        
		
	
		$sql = "INSERT INTO volunteers VALUES ('','$full_name','$email','$address','$contact_number','$password')";
		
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
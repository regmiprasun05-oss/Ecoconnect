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
		
		
        
		$org_name = $_POST['org_name'];
		$email = $_POST['email'];
		$pan_number = $_POST['pan_number'];
		$contact_number = $_POST['contact_number'];
		$address = $_POST['address'];
        $password = $_POST['password'];
        
		
	
		$sql = "INSERT INTO organization VALUES ('','$org_name','$email','$pan_number', '$contact_number','$address','$password')";
		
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
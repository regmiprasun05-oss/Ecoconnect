<?php
include('connectdb.php');
$msg="";
if(isset($_POST['submit'])){
	$full_name=$_POST['full_name'];
	$email=$_POST['email'];
	$address=$_POST['address'];
	$contact_number=$_POST['contact_number'];
	$password=$_POST['password'];
	
	$check=mysqli_num_rows(mysqli_query($conn,"select * from user where email='$email'"));
	
	if($check>0){
		$msg="Email id already used";
	}else{
		$verification_id=rand(111111111,999999999);

		$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
		
		mysqli_query($conn, "INSERT INTO user (full_name, email, address, contact_number, password, verification_status, verification_id) VALUES ('$full_name', '$email', '$address', '$contact_number', '$hashedPassword', 0, '$verification_id')");

		
		$msg="We've just sent a verification link to <strong>$email</strong>. Please check your inbox and click on the link to get started. If you can't find this email (which could be due to spam filters), just request a new one here.";
		
		$mailHtml="Please confirm your account registration by clicking the button or link below: <a href='http://http://localhost/eco/check.php?id=$verification_id'></a>";
		
		smtp_mailer($email,'Account Verification',$mailHtml);
		
	}
}

function smtp_mailer($email,$subject, $msg){
	require_once("class.phpmailer.php");
    $mail = new PHPMailer(); 
	$mail->isSMTP(); 
	$mail->SMTPDebug = 1; 
	$mail->SMTPAuth = true; 
	$mail->SMTPSecure = 'tls'; 
	$mail->Host = "smtp.gmail.com";
	$mail->Port = 587;
	$mail->SMTPDebug = 2; 
	$mail->IsHTML(true);
	$mail->CharSet = 'UTF-8';
	$mail->Username = "ecoconnect2000@gmail.com";
	$mail->Password = "mwua hcnk fbsy tmwy";
	$mail->SetFrom("ecoconnect2000@gmail.com");
	$mail->Subject = $subject;
	$mail->Body =$msg;
	$mail->AddAddress($email);
	if(!$mail->Send()){
		echo "Mailer Error: " . $mail->ErrorInfo;
	}else{
		echo	"Email sent successfully!";
	}
}
?>

<!DOCTYPE html>
<html>
<head>
	 <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>EcoConnect Signup</title>
	<link rel="stylesheet" type="text/css" href="Signup.css">
</head>
<body>
	<div class="form2">
	<h1>SignUp Form</h1>
	<form  method="post">
		    <div class="text">
            <label> Full name</label>
			<input placeholder="Enter your Full Name" type="text" name="full_name">
		    </div>
		    <div class="text">
            <label>Email</label>
			<input placeholder="Enter your Email" type="Email" name="email">
		    </div>
			<div class="text">
		    <label>Address</label>
			<input placeholder="Enter your Address" type="text" name="address">
		    </div>
		    <div class="text">
            <label>Contact Number</label>
			<input placeholder="Enter your Contact Number" type="number" name="contact_number">
		    </div>
		    <div class="text">
            <label>Password</label>
			<input placeholder="Enter your Password" type="Password" name="password">
		    </div>
		    <button type="submit" name="submit" class="btn">Sign Up</button>
             <div class="message">
		<?php
		echo $msg;
		?>
		</div>

		    <p>Do you have an account? <a href="login.php">Sign in</a></p>
          </form>
      </div>
     </body>
</html>
</body>
</html>
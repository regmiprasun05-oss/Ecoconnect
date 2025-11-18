<?php
        session_start();
        error_reporting(E_ALL);
        ini_set('display_errors', 1);

        if (isset($_SESSION['email'])) {
        header("Location: upcomingevent.php");
        exit();
}
        $conn = mysqli_connect("localhost", "root", "", "test");

        if ($conn === false) {
            die("ERROR: Could not connect. " . mysqli_connect_error());
        }

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $sql = "SELECT password FROM user WHERE email = '$email'";
            $result = mysqli_query($conn, $sql);

            if ($result) {
                $row = mysqli_fetch_assoc($result);
                $hashedPassword = $row['password'];

                if (password_verify($password, $hashedPassword)) {
                    session_start();
                    $_SESSION['email'] = $email;
                    header("Location: upcomingevent.php");
                    exit();
                } else {
                    echo "Incorrect email or password."; 
                }
            } else {
                echo "ERROR: " . mysqli_error($conn);
            }
        }

        mysqli_close($conn);
        ?>



<!DOCTYPE html>
<html>
<head>
	 <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>EcoConnect Login</title>
	<link rel="stylesheet" type="text/css" href="loginform.css">
</head>
<body>
	<div class="form">
	<h1>Login Form</h1>
	<form  action="login.php" method="POST">
		    <div class="text">
            <label>Email</label>
			<input placeholder="Enter your Email" type="email" name="email">
		    </div>
			<div class="text">
            <label>Password</label>
			<input placeholder="Enter your Password" type="password" name="password">
		    </div>
            <p>Forget password? <a href="#">Click Here</a></p>
			<input type="submit" class="btn" value="Sign in">
			<div class="Signup">
			<p>Not a member?<a href="Signup.php">Signup</a></p>
			</div>
		</form>
      </div>
     </body>
</html>
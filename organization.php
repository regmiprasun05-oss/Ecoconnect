<!DOCTYPE html>
<html>
<head>
    <title> organization Sign-Up Form</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f0f0f0;
}

.container {
    max-width: 400px;
    margin: 50px auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 5px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

h2 {
    text-align: center;
    margin-bottom: 20px;
}

form {
    display: flex;
    flex-wrap: wrap;
}

label {
    width: 100%;
    margin-bottom: 5px;
    font-weight: bold;
}

input,
textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
}
.btn{
      background-color: green;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      width: 100%;
      text-transform: uppercase;
}


@media screen and (max-width: 600px) {
    .container {
        max-width: 300px;
    }
}
</style>

</head>
<body>
    <div class="container">
        <h2> Sign-Up Form</h2>
        <form action="orginsert.php" method="post">
            <label for="org_name">Organization Name:</label>
            <input type="text" name="org_name" id="org_name" required>

            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>

            <label for="pan_number">PAN Number:</label>
            <input type="text" name="pan_number" id="pan_number" required>

            <label for="contact_number">Contact Number:</label>
            <input type="tel" name="contact_number" id="contact_number" required>

            <label for="address">Address:</label>
            <textarea name="address" id="address" required></textarea>

            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required>
            <button type="submit" name="imply" class="btn">Sign Up</button>
            
            <p>Already registered? <a href="orglogin.php">Sign in</a></p>
        </form>
    </div>
</body>
</html>

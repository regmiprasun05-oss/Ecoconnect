<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form</title>
    <style>
        form{
            border: 1px solid red;
            margin: 20px;
            padding: 10px;
            width: 50%;
        }
        form div{
            margin: 8px 4px;
        }
    </style>
</head>
<body>
    <form action="send_email.php" method="post" target="_blank">
       <div>
        <label>Name </label>
        <input type="text" name="name">
       </div>
       <div>
        <label>Email </label>
        <input type="text" name="email">
       </div>
       <div>
        <label>Subject </label>
        <input type="text" name="subject">
       </div>
       <div>
        <label>Message </label>
        <input type="textarea" name="message">
       </div>
       <div>
        <input type="submit" name="submit">
       </div>
    </form>
</body>
</html>
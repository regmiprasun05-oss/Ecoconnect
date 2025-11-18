<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Time Availability</title>
    <link rel="stylesheet" href="style1.css">
    <style>
        .login-logout {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: #333;
            padding: 5px 10px;
            border-radius: 5px;
        }

        .login-logout a {
            color: white;
            text-decoration: none;
        }

        .container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            background-color: #333;
            color: #fff;
            padding: 20px;
        }

        main {
            flex-grow: 1;
        }

        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }

        footer {
            background-color: #333;
            color: #fff;
            padding: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="container">
    <header>
        <h1>Digital Futsal Reservation</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="login_successs.php">Reserve Now</a></li>
                <li><a href="availability.php">Court Availability</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
        <div class="login-logout">
            <?php
            session_start();
            if (isset($_SESSION['email'])) {
                echo 'Welcome, ' . $_SESSION['email'] . ' | <a href="?logout=true">Logout</a>';
            } else {
                echo '<a href="login_successs.php">Login</a>';
            }
            ?>
        </div>
    </header>
    <h2>Time Availability</h2>
    <main>
        <table>
            <tr>
                <th>Day</th>
                <th>Time Slot</th>
            </tr>

            <?php
            // Database connection
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "project";

            $conn = mysqli_connect($servername, $username, $password, $dbname);

            if (!$conn) {
                die("Connection failed: " . mysqli_connect_error());
            }

            // Query to retrieve data from the 'time_availability' table
            $sql = "SELECT day, time FROM reservation_info";
            $result = mysqli_query($conn, $sql);

            if ($result) {
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $row["day"] . "</td>";
                        echo "<td>" . $row["time"] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='2'>No data available</td></tr>";
                }
            } else {
                echo "Error: " . mysqli_error($conn);
            }

            // Close the database connection
            mysqli_close($conn);
            ?>
        </table>
    </main>
    <footer>
        <p>&copy; 2023 Futsal Reservation. All rights reserved.</p>
    </footer>
</div>
<?php
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}
?>
</body>
</html>
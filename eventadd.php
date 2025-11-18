    <!DOCTYPE html>
<html>
<head>
    <title>Add Event Form</title>
    <style>
        /* Add some basic styling for the form */
        body {
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 500px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f5f5f5;
        }

        label {
            font-weight: bold;
        }

        input[type="text"],
        input[type="date"],
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 3px;
        }

        textarea {
            resize: vertical;
        }

        input[type="submit"] {
            background-color: green;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            width: 30%;
        }

        input[type="submit"]:hover {
            background-color: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Add Event</h1>
        <form action="insert1.php" method="POST">
            <label for="eventName">Event Name:</label>
            <input type="text" id="event_name" name="event_name" required>

            <label for="eventDate">Event Date:</label>
            <input type="date" id="event_date" name="event_date" required>

            <label for="eventLocation">Event Location:</label>
            <input type="text" id="event_location" name="event_location" required>

            <label for="volunteerRequired">Volunteers Required:</label>
            <input type="number" id="volunteer_required" name="volunteer_required" required></br></br>

            </label><label for="eventDescription">Event Description:</label>
            <textarea id="event_description" name="event_description" rows="4" required></textarea>

            <label for="remarks">Remarks</label>
            <input type="text" id="event_remarks" name="event_remarks">

            <input type="submit" value="Submit">
        </form>
    </div>
</body>
</html>



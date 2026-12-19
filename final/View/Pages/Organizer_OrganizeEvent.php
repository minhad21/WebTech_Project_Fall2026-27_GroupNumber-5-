
<?php
require_once __DIR__ . "/../../Controller/Organizer_Event_Controller.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Organize Event - Eventora</title>

    <link rel="stylesheet" href="../Design/Organizer.css">
</head>

<body>

    <!-- NAVBAR -->

    <header class="navbar">

        <div class="logo">Eventora</div>

        <nav>
            <ul>
                <li>
                    <a href="Organizer_MyEvent.php">My Events</a>
                </li>

                <li>
                    <a href="../../Controller/Organizer_Logout_Controller.php">Log Out</a>
                </li>
            </ul>
        </nav>

    </header>


    <!-- ORGANIZE EVENT FORM -->

    <div class="container">

        <h2>Organize an Event</h2>

        <p class="subtitle">
            Provide your event details
        </p>

        <p>
            <?php echo $Message; ?>
        </p>

        <form method="POST" action="">

            <label>Event Name</label>
            <input
                type="text"
                name="eventName"
                value="<?php echo htmlspecialchars($EventName); ?>"
                placeholder="Enter event name"
            >
            <span><?php echo $EventNameError; ?></span>


            <label>Event Type</label>
            <select name="eventType">
                <option value="">Select event type</option>
                <option value="Conference">Conference</option>
                <option value="Wedding">Wedding</option>
                <option value="Birthday">Birthday</option>
                <option value="Concert">Concert</option>
                <option value="Workshop">Workshop</option>
                <option value="Other">Other</option>
            </select>
            <span><?php echo $EventTypeError; ?></span>


            <label>Event Date</label>
            <input
                type="date"
                name="eventDate"
                value="<?php echo htmlspecialchars($EventDate); ?>"
            >
            <span><?php echo $EventDateError; ?></span>


            <label>Event Time</label>
            <input
                type="time"
                name="eventTime"
                value="<?php echo htmlspecialchars($EventTime); ?>"
            >
            <span><?php echo $EventTimeError; ?></span>


            <label>Event Venue</label>
            <input
                type="text"
                name="eventVenue"
                value="<?php echo htmlspecialchars($EventVenue); ?>"
                placeholder="Enter event location"
            >
            <span><?php echo $EventVenueError; ?></span>


            <label>Number of Guests</label>
            <input
                type="number"
                name="numberOfGuests"
                min="1"
                value="<?php echo htmlspecialchars($NumberOfGuests); ?>"
                placeholder="Enter expected guests"
            >
            <span><?php echo $NumberOfGuestsError; ?></span>


            <label>Event Description</label>
            <textarea
                name="eventDescription"
                placeholder="Describe your event"
            ><?php echo htmlspecialchars($EventDescription); ?></textarea>


            <button type="submit">Submit Event</button>

        </form>

    </div>

</body>
</html>


<?php

require_once __DIR__ . "/../../Controller/Organizer_MyEvents_Controller.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Events - Eventora</title>

    <link rel="stylesheet" href="../Design/Organizer.css?v=2">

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


    <!-- MY EVENTS SECTION -->

    <main class="events-container">

        <h2>My Created Events</h2>

        <?php

        if(count($Events) > 0)
        {

            foreach($Events as $Event)
            {

        ?>

                <div class="event-card">

                    <h3>
                        <?php echo htmlspecialchars($Event["event_name"]); ?>
                    </h3>

                    <p>
                        <strong>Event Type:</strong>
                        <?php echo htmlspecialchars($Event["event_type"]); ?>
                    </p>

                    <p>
                        <strong>Date:</strong>
                        <?php echo htmlspecialchars($Event["event_date"]); ?>
                    </p>

                    <p>
                        <strong>Time:</strong>
                        <?php echo htmlspecialchars($Event["event_time"]); ?>
                    </p>

                    <p>
                        <strong>Venue:</strong>
                        <?php echo htmlspecialchars($Event["event_venue"]); ?>
                    </p>

                    <p>
                        <strong>Number of Guests:</strong>
                        <?php echo htmlspecialchars($Event["number_of_guests"]); ?>
                    </p>

                    <p>
                        <strong>Description:</strong>
                        <?php echo htmlspecialchars($Event["event_description"]); ?>
                    </p>

                </div>

        <?php

            }

        }
        else
        {

        ?>

            <p>You have not created any events yet.</p>

            <a href="Organizer_OrganizeEvent.php" class="create-event-link">
                Create Your First Event
            </a>

        <?php

        }

        ?>

        <a href="Organizer_OrganizeEvent.php" class="create-event-link">
            Create New Event
        </a>

    </main>

</body>

</html>

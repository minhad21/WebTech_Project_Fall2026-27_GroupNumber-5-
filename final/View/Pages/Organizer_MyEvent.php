
<?php

session_start();

require_once __DIR__ . "/../../Model/db.php";

if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] != true) {
    header("Location: Organizer_Login.php");
    exit();
}

$db = new Database();

$OrganizerID = (int)$_SESSION["organizer_id"];

$Message = "";
$EditEvent = null;


// DELETE EVENT

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_event"])) {

    $EventID = (int)($_POST["event_id"] ?? 0);

    if ($db->deleteEvent($EventID, $OrganizerID)) {
        $Message = "Event Deleted Successfully";
    } else {
        $Message = "Event Deletion Failed";
    }
}


// UPDATE EVENT

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_event"])) {

    $EventID = (int)($_POST["event_id"] ?? 0);

    $EventName = trim($_POST["eventName"] ?? "");
    $EventType = trim($_POST["eventType"] ?? "");
    $EventDate = trim($_POST["eventDate"] ?? "");
    $EventTime = trim($_POST["eventTime"] ?? "");
    $EventVenue = trim($_POST["eventVenue"] ?? "");
    $NumberOfGuests = trim($_POST["numberOfGuests"] ?? "");
    $EventDescription = trim($_POST["eventDescription"] ?? "");

    if (
        $EventName == "" ||
        $EventType == "" ||
        $EventDate == "" ||
        $EventTime == "" ||
        $EventVenue == "" ||
        !preg_match("/^[0-9]+$/", $NumberOfGuests) ||
        (int)$NumberOfGuests < 1
    ) {
        $Message = "Please enter valid event information.";
    }
    elseif (strtotime($EventDate) < strtotime(date("Y-m-d"))) {
        $Message = "Event Date Cannot Be in the Past";
    }
    else {

        if ($db->updateEvent(
            $EventID,
            $OrganizerID,
            $EventName,
            $EventType,
            $EventDate,
            $EventTime,
            $EventVenue,
            $NumberOfGuests,
            $EventDescription
        )) {
            $Message = "Event Updated Successfully";
        } else {
            $Message = "Event Update Failed";
        }
    }
}


// LOAD EVENT FOR EDITING

if (isset($_GET["edit"])) {

    $EditID = (int)$_GET["edit"];

    $EditEvent = $db->getEventByIdForOrganizer(
        $EditID,
        $OrganizerID
    );
}


// GET ORGANIZER EVENTS

$Events = $db->getEventsByOrganizer($OrganizerID);

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Events - Eventora</title>

    <link rel="stylesheet" href="../Design/Organizer.css?v=4">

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


<!-- EVENTS SECTION -->

<main class="events-container">

    <h2>My Created Events</h2>

    <p><?php echo htmlspecialchars($Message); ?></p>


    <?php if (count($Events) > 0) {

        foreach ($Events as $Event) {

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


            <!-- UPDATE AND DELETE BUTTONS -->

            <div class="event-actions">

                <a href="Organizer_MyEvent.php?edit=<?php echo (int)$Event["id"]; ?>">
                    Update Event
                </a>

                <form method="POST"
                      action="Organizer_MyEvent.php"
                      onsubmit="return confirm('Are you sure you want to delete this event?');">

                    <input type="hidden"
                           name="event_id"
                           value="<?php echo (int)$Event["id"]; ?>">

                    <button type="submit" name="delete_event">
                        Delete Event
                    </button>

                </form>

            </div>


            <!-- UPDATE FORM BELOW SELECTED EVENT -->

            <?php if ($EditEvent && $EditEvent["id"] == $Event["id"]) { ?>

                <div class="edit-event-form">

                    <h2>Update Event</h2>

                    <form method="POST" action="Organizer_MyEvent.php">

                        <input type="hidden"
                               name="event_id"
                               value="<?php echo (int)$EditEvent["id"]; ?>">


                        <label>Event Name</label>

                        <input type="text"
                               name="eventName"
                               value="<?php echo htmlspecialchars($EditEvent["event_name"]); ?>"
                               required>


                        <label>Event Type</label>

                        <select name="eventType" required>

                            <?php

                            $Types = [
                                "Conference",
                                "Wedding",
                                "Birthday",
                                "Concert",
                                "Workshop",
                                "Other"
                            ];

                            foreach ($Types as $Type) {

                                $Selected = ($EditEvent["event_type"] == $Type)
                                    ? "selected"
                                    : "";

                                echo "<option value='" . htmlspecialchars($Type) . "' $Selected>"
                                    . htmlspecialchars($Type)
                                    . "</option>";
                            }

                            ?>

                        </select>


                        <label>Event Date</label>

                        <input type="date"
                               name="eventDate"
                               value="<?php echo htmlspecialchars($EditEvent["event_date"]); ?>"
                               required>


                        <label>Event Time</label>

                        <input type="time"
                               name="eventTime"
                               value="<?php echo htmlspecialchars($EditEvent["event_time"]); ?>"
                               required>


                        <label>Event Venue</label>

                        <input type="text"
                               name="eventVenue"
                               value="<?php echo htmlspecialchars($EditEvent["event_venue"]); ?>"
                               required>


                        <label>Number of Guests</label>

                        <input type="number"
                               name="numberOfGuests"
                               min="1"
                               value="<?php echo htmlspecialchars($EditEvent["number_of_guests"]); ?>"
                               required>


                        <label>Event Description</label>

                        <textarea name="eventDescription"><?php
                            echo htmlspecialchars($EditEvent["event_description"]);
                        ?></textarea>


                        <button type="submit" name="update_event">
                            Save Changes
                        </button>


                        <a href="Organizer_MyEvent.php" class="cancel-link">
                            Cancel
                        </a>

                    </form>

                </div>

            <?php } ?>

        </div>


    <?php

        }

    } else {

    ?>

        <p>You have not created any events yet.</p>

        <a href="Organizer_OrganizeEvent.php" class="create-event-link">
            Create Your First Event
        </a>

    <?php } ?>


    <a href="Organizer_OrganizeEvent.php" class="create-event-link">
        Create New Event
    </a>

</main>


<!-- AUTOMATICALLY SCROLL TO UPDATE FORM -->

<script>

document.addEventListener("DOMContentLoaded", function () {

    const editForm = document.querySelector(".edit-event-form");

    if (editForm) {

        editForm.scrollIntoView({
            behavior: "smooth",
            block: "center"
        });

    }

});

</script>


</body>
</html>

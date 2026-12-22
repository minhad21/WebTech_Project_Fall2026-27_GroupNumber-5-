
<?php
session_start();

// =====================================
// CUSTOMER LOGIN CHECK
// =====================================

if (
    !isset($_SESSION["customer_logged_in"]) ||
    $_SESSION["customer_logged_in"] !== true ||
    empty($_SESSION["customer_id"])
) {
    header("Location: customer_login.php");
    exit();
}

// =====================================
// DATABASE CONNECTION
// =====================================

require_once __DIR__ . "/../../Model/db.php";

$db = new Database();

// =====================================
// VERIFY CUSTOMER
// =====================================

$customer = $db->getCustomerById(
    (int) $_SESSION["customer_id"]
);

if (!$customer) {
    $_SESSION = array();
    session_destroy();

    header("Location: customer_login.php");
    exit();
}

// =====================================
// CUSTOMER INFORMATION
// =====================================

$customerId = (int) $_SESSION["customer_id"];
$customerName = $customer["Full_Name"] ?? "Customer";

// =====================================
// HTML OUTPUT SECURITY
// =====================================

function eventDetailsEscape($value)
{
    return htmlspecialchars(
        (string) ($value ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
}

// =====================================
// CSRF TOKEN
// =====================================

if (empty($_SESSION["booking_csrf_token"])) {
    $_SESSION["booking_csrf_token"] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION["booking_csrf_token"];

// =====================================
// GET EVENT ID
// =====================================

$eventId = filter_input(
    INPUT_GET,
    "event_id",
    FILTER_VALIDATE_INT
);

$event = null;
$errorMessage = "";
$successMessage = "";
$bookingReference = "";

// =====================================
// GET EVENT INFORMATION
// =====================================

if (!$eventId || $eventId <= 0) {

    $errorMessage = "Invalid event selected.";

} else {

    $upcomingEvents = $db->getUpcomingEvents();

    foreach ($upcomingEvents as $item) {

        if ((int) $item["id"] === (int) $eventId) {
            $event = $item;
            break;
        }
    }

    if (!$event) {
        $errorMessage = "Event not found or this event is no longer available.";
    }
}

// =====================================
// BOOKING SUCCESS MESSAGE
// =====================================

if (
    isset($_GET["booking"]) &&
    $_GET["booking"] === "success" &&
    !empty($_GET["ref"])
) {
    $successMessage = "Your booking has been submitted successfully!";
    $bookingReference = $_GET["ref"];
}

// =====================================
// PROCESS TICKET BOOKING
// =====================================

if ($_SERVER["REQUEST_METHOD"] === "POST" && $event) {

    $postedEventId = filter_input(
        INPUT_POST,
        "event_id",
        FILTER_VALIDATE_INT
    );

    $ticketQuantity = filter_input(
        INPUT_POST,
        "ticket_quantity",
        FILTER_VALIDATE_INT
    );

    $postedToken = $_POST["csrf_token"] ?? "";

    // Check CSRF token.
    if (
        empty($postedToken) ||
        !hash_equals($csrfToken, $postedToken)
    ) {

        $errorMessage = "Invalid request. Please refresh the page and try again.";

    } elseif (
        !$postedEventId ||
        (int) $postedEventId !== (int) $event["id"]
    ) {

        $errorMessage = "Invalid event selected.";

    } elseif (
        $ticketQuantity === false ||
        $ticketQuantity === null ||
        $ticketQuantity < 1
    ) {

        $errorMessage = "Please enter a valid ticket quantity.";

    } elseif (
        !isset($event["number_of_guests"]) ||
        $ticketQuantity > (int) $event["number_of_guests"]
    ) {

        $errorMessage = "Ticket quantity cannot exceed the available guest capacity.";

    } else {

        // Customer name comes from the logged-in account.
        $attendeeName = $customerName;

        // Event name comes from the database.
        $eventName = $event["event_name"];

        // Generate a unique booking reference.
        try {

            $bookingReference = "EVT-" .
                strtoupper(bin2hex(random_bytes(5)));

            $bookingSaved = $db->createCustomerBooking(
                $bookingReference,
                $customerId,
                (int) $event["id"],
                $attendeeName,
                $eventName,
                (int) $ticketQuantity
            );

            if ($bookingSaved) {

                // Redirect to prevent duplicate submission on refresh.
                header(
                    "Location: customer_event_details.php?event_id=" .
                    (int) $event["id"] .
                    "&booking=success&ref=" .
                    urlencode($bookingReference)
                );

                exit();

            } else {

                $errorMessage = "Booking could not be saved. Please try again.";

            }

        } catch (Throwable $exception) {

            $errorMessage = "Something went wrong while processing your booking. Please try again.";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Event Details - Eventora</title>

    <link rel="stylesheet"
          href="../Design/customer_dashboard.css">

    <style>

        .details-section {
            padding: 40px 5%;
            min-height: 60vh;
        }

        .details-card {
            background: white;
            max-width: 850px;
            margin: 20px auto;
            padding: 35px;
            border-radius: 10px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }

        .details-card h2 {
            color: #559907;
            font-size: 28px;
            margin-bottom: 25px;
        }

        .details-card p {
            margin: 16px 0;
            color: #555;
            line-height: 1.6;
            font-size: 16px;
        }

        .details-card strong {
            color: #333;
        }

        .details-category {
            display: inline-block;
            background: #e5ffe4;
            color: #559907;
            padding: 8px 15px;
            border-radius: 20px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .details-description {
            border-top: 1px solid #ddd;
            margin-top: 25px;
            padding-top: 20px;
        }

        /* =====================================
           TICKET BOOKING FORM
        ===================================== */

        .booking-section {
            border-top: 1px solid #ddd;
            margin-top: 30px;
            padding-top: 25px;
        }

        .booking-section h3 {
            color: #559907;
            font-size: 22px;
            margin-bottom: 20px;
        }

        .booking-form {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .booking-form label {
            color: #333;
            font-weight: bold;
            margin-top: 8px;
        }

        .booking-form input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 15px;
            box-sizing: border-box;
        }

        .booking-form input[readonly] {
            background: #f2f2f2;
            color: #555;
            cursor: not-allowed;
        }

        .booking-btn {
            margin-top: 15px;
            padding: 13px 22px;
            background: #559907;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .booking-btn:hover {
            background: #376701;
        }

        .booking-note {
            color: #777;
            font-size: 13px;
            margin-top: 5px;
        }

        .back-btn {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 22px;
            background: #559907;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .back-btn:hover {
            background: #376701;
        }

        .error-message {
            background: white;
            max-width: 700px;
            margin: 40px auto;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            color: #b00020;
        }

        .booking-error {
            background: #ffe8e8;
            color: #b00020;
            padding: 12px 15px;
            border-radius: 5px;
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .booking-success {
            background: #e5ffe4;
            color: #286b16;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .booking-success strong {
            color: #286b16;
        }

        @media (max-width: 768px) {

            .details-card {
                padding: 22px;
            }

            .details-card h2 {
                font-size: 23px;
            }

        }

    </style>

</head>

<body>

    <!-- HEADER -->

    <header>

        <div class="logo">
            Eventora
        </div>

        <nav>

            <a href="customer_dashboard.php">
                Dashboard
            </a>

            <a href="customer_dashboard.php#events">
                Browse Events
            </a>

            <a href="customer_dashboard.php#bookings">
                My Bookings
            </a>

            <a href="customer_dashboard.php?logout=1"
               class="logout-btn">
                Logout
            </a>

        </nav>

    </header>


    <!-- EVENT DETAILS -->

    <section class="details-section">

        <?php if ($event): ?>

            <div class="details-card">

                <span class="details-category">

                    <?php
                    echo eventDetailsEscape(
                        $event["event_type"]
                    );
                    ?>

                </span>


                <h2>

                    <?php
                    echo eventDetailsEscape(
                        $event["event_name"]
                    );
                    ?>

                </h2>


                <p>

                    <strong>Event Date:</strong>

                    <?php
                    echo eventDetailsEscape(
                        date(
                            "d M Y",
                            strtotime($event["event_date"])
                        )
                    );
                    ?>

                </p>


                <p>

                    <strong>Event Time:</strong>

                    <?php
                    echo eventDetailsEscape(
                        date(
                            "h:i A",
                            strtotime($event["event_time"])
                        )
                    );
                    ?>

                </p>


                <p>

                    <strong>Venue:</strong>

                    <?php
                    echo eventDetailsEscape(
                        $event["event_venue"]
                    );
                    ?>

                </p>


                <p>

                    <strong>Available Guest Capacity:</strong>

                    <?php
                    echo eventDetailsEscape(
                        $event["number_of_guests"]
                    );
                    ?>

                </p>


                <div class="details-description">

                    <p>
                        <strong>About This Event:</strong>
                    </p>

                    <p>

                        <?php

                        if (!empty($event["event_description"])) {

                            echo nl2br(
                                eventDetailsEscape(
                                    $event["event_description"]
                                )
                            );

                        } else {

                            echo "No description available.";

                        }

                        ?>

                    </p>

                </div>


                <!-- =====================================
                     TICKET BOOKING FORM
                ====================================== -->

                <div class="booking-section">

                    <h3>
                        Book Your Tickets
                    </h3>


                    <?php if (!empty($successMessage)): ?>

                        <div class="booking-success">

                            <strong>
                                <?php echo eventDetailsEscape($successMessage); ?>
                            </strong>

                            <br>

                            Your Booking Reference:

                            <strong>
                                <?php echo eventDetailsEscape($bookingReference); ?>
                            </strong>

                        </div>

                    <?php endif; ?>


                    <?php if (!empty($errorMessage)): ?>

                        <div class="booking-error">

                            <?php
                            echo eventDetailsEscape($errorMessage);
                            ?>

                        </div>

                    <?php endif; ?>


                    <?php if (empty($successMessage)): ?>

                        <form class="booking-form"
                              method="POST"
                              action="customer_event_details.php?event_id=<?php echo (int) $event["id"]; ?>">

                            <input
                                type="hidden"
                                name="event_id"
                                value="<?php echo (int) $event["id"]; ?>"
                            >

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?php echo eventDetailsEscape($csrfToken); ?>"
                            >


                            <label for="customer_name">
                                Customer Name
                            </label>

                            <input
                                type="text"
                                id="customer_name"
                                name="customer_name"
                                value="<?php echo eventDetailsEscape($customerName); ?>"
                                readonly
                            >


                            <label for="ticket_quantity">
                                Ticket Quantity
                            </label>

                            <input
                                type="number"
                                id="ticket_quantity"
                                name="ticket_quantity"
                                min="1"
                                max="<?php echo (int) $event["number_of_guests"]; ?>"
                                value="<?php
                                    echo (
                                        isset($_POST["ticket_quantity"]) &&
                                        is_numeric($_POST["ticket_quantity"])
                                    )
                                        ? (int) $_POST["ticket_quantity"]
                                        : 1;
                                ?>"
                                required
                            >


                            <button type="submit"
                                    class="booking-btn">

                                Book Tickets

                            </button>


                            <p class="booking-note">
                                Your booking will be saved after you click Book Tickets.
                            </p>

                        </form>

                    <?php endif; ?>

                </div>


                <a href="customer_dashboard.php#events"
                   class="back-btn">

                    Back to Events

                </a>

            </div>


        <?php else: ?>

            <div class="error-message">

                <h2>
                    Event Not Available
                </h2>

                <p>
                    <?php
                    echo eventDetailsEscape($errorMessage);
                    ?>
                </p>

                <a href="customer_dashboard.php#events"
                   class="back-btn">

                    Back to Dashboard

                </a>

            </div>

        <?php endif; ?>

    </section>


    <!-- FOOTER -->

    <footer>

        <p>
            &copy; 2026 Eventora.
            All Rights Reserved.
        </p>

    </footer>

</body>

</html>

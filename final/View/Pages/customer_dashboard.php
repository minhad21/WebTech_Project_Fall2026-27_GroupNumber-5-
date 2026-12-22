
<?php
session_start();

// =====================================
// EXISTING LOGOUT FUNCTIONALITY
// =====================================

if (isset($_GET["logout"]) && $_GET["logout"] === "1") {

    $_SESSION = array();

    if (ini_get("session.use_cookies")) {

        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            "",
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();

    header("Location: customer_login.php");
    exit();
}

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

$customerId = (int) $_SESSION["customer_id"];

// =====================================
// GET CUSTOMER INFORMATION
// =====================================

$customer = $db->getCustomerById($customerId);

if (!$customer) {

    $_SESSION = array();
    session_destroy();

    header("Location: customer_login.php");
    exit();
}

// =====================================
// CUSTOMER INFORMATION
// =====================================

$customerName = $customer["Full_Name"] ?? "Customer";
$customerUsername = $customer["Username"] ?? "";
$customerEmail = $customer["Email"] ?? "";
$customerPhone = $customer["Phone_Number"] ?? "";
$customerAddress = $customer["Address"] ?? "";
$customerCountry = $customer["Country"] ?? "";

// =====================================
// DASHBOARD EVENT STATISTICS
// =====================================

$eventStats = $db->getCustomerDashboardEventStats();

$upcomingEvents = $eventStats["upcoming"];
$completedEvents = $eventStats["completed"];

// =====================================
// EVENT SEARCH AND CATEGORY FILTER
// =====================================

$search = trim($_GET["search"] ?? "");
$selectedCategory = trim($_GET["category"] ?? "");

$categories = $db->getUpcomingEventTypes();

$events = $db->getUpcomingEvents(
    $search,
    $selectedCategory
);

// =====================================
// CUSTOMER BOOKING HISTORY
// =====================================

$customerBookings = array();
$totalBookings = 0;
$bookingError = "";

$bookingConnection = new mysqli(
    "localhost",
    "root",
    "",
    "Eventora"
);

if ($bookingConnection->connect_error) {

    $bookingError = "Unable to load booking history right now.";

} else {

    $bookingConnection->set_charset("utf8mb4");

    $bookingSql = "SELECT
                        id,
                        Booking_Reference,
                        Event_Name,
                        Ticket_Quantity,
                        Check_In_Status
                   FROM bookings
                   WHERE customer_id = ?
                   ORDER BY id DESC";

    $bookingStmt = $bookingConnection->prepare($bookingSql);

    if ($bookingStmt) {

        $bookingStmt->bind_param("i", $customerId);

        if ($bookingStmt->execute()) {

            $bookingResult = $bookingStmt->get_result();

            while ($bookingRow = $bookingResult->fetch_assoc()) {
                $customerBookings[] = $bookingRow;
            }

            $totalBookings = count($customerBookings);

        } else {

            $bookingError = "Unable to retrieve your bookings.";

        }

        $bookingStmt->close();

    } else {

        $bookingError = "Unable to load booking history right now.";

    }

    $bookingConnection->close();
}

// =====================================
// HTML OUTPUT SECURITY
// =====================================

function customerDashboardEscape($value)
{
    return htmlspecialchars(
        (string) ($value ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Eventora - Customer Dashboard</title>

    <link rel="stylesheet"
          href="../Design/customer_dashboard.css">

    <style>

        .view-details-btn {
            display: inline-block;
            padding: 10px 20px;
            margin-top: 10px;
            background-color: #6c4ab6;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: 0.3s;
        }

        .view-details-btn:hover {
            background-color: #50358e;
        }

        /* =====================================
           CUSTOMER BOOKINGS
        ===================================== */

        .booking-section {
            padding: 35px 5%;
        }

        .booking-section h2 {
            color: #559907;
            margin-bottom: 20px;
        }

        .booking-table-container {
            width: 100%;
            overflow-x: auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .booking-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        .booking-table th,
        .booking-table td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .booking-table th {
            background: #559907;
            color: white;
        }

        .booking-table tr:hover {
            background: #f7fff3;
        }

        .booking-status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .status-pending {
            background: #fff0c2;
            color: #8a6500;
        }

        .status-checked-in {
            background: #d9f8df;
            color: #176b2a;
        }

        .no-bookings {
            background: white;
            padding: 25px;
            border-radius: 8px;
            text-align: center;
            color: #666;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }

        .booking-error {
            background: #ffe8e8;
            color: #b00020;
            padding: 15px;
            border-radius: 5px;
        }

        .booking-summary {
            color: #555;
            margin-bottom: 15px;
        }

    </style>

</head>

<body>


    <!-- =================================
         HEADER / NAVIGATION
    ================================== -->

    <header>

        <div class="logo">
            Eventora
        </div>

        <nav>

            <a href="index.php">
                Home
            </a>

            <a href="#events">
                Browse Events
            </a>

            <a href="#bookings">
                My Bookings
            </a>

            <a href="#profile">
                My Profile
            </a>

            <a href="customer_dashboard.php?logout=1"
               class="logout-btn">

                Logout

            </a>

        </nav>

    </header>


    <!-- =================================
         WELCOME SECTION
    ================================== -->

    <section class="welcome">

        <h1>
            Welcome to Eventora,
            <?php echo customerDashboardEscape($customerName); ?>!
        </h1>

        <p>
            Discover events and book your tickets easily.
        </p>

    </section>


    <!-- =================================
         DASHBOARD SUMMARY
    ================================== -->

    <section class="summary">

        <div class="summary-card">

            <h3>
                Upcoming Events
            </h3>

            <p>
                <?php echo $upcomingEvents; ?>
            </p>

        </div>


        <div class="summary-card">

            <h3>
                My Bookings
            </h3>

            <p>
                <?php echo $totalBookings; ?>
            </p>

        </div>


        <div class="summary-card">

            <h3>
                Completed Events
            </h3>

            <p>
                <?php echo $completedEvents; ?>
            </p>

        </div>

    </section>


    <!-- =================================
         EVENTS SECTION
    ================================== -->

    <section class="events-section" id="events">

        <h2>
            Explore Upcoming Events
        </h2>

        <p>
            Discover and explore upcoming events on Eventora.
        </p>


        <!-- EVENT SEARCH AND CATEGORY FILTER -->

        <form method="GET"
              action="customer_dashboard.php">

            <div>

                <label for="search">
                    Search Events:
                </label>

                <input
                    type="text"
                    id="search"
                    name="search"
                    placeholder="Search by event name, type or venue"
                    value="<?php echo customerDashboardEscape($search); ?>"
                >

            </div>


            <div>

                <label for="category">
                    Select Category:
                </label>

                <select
                    name="category"
                    id="category"
                >

                    <option value="">
                        All Categories
                    </option>

                    <?php foreach ($categories as $category): ?>

                        <option
                            value="<?php echo customerDashboardEscape($category); ?>"
                            <?php echo ($selectedCategory === $category) ? "selected" : ""; ?>
                        >

                            <?php echo customerDashboardEscape($category); ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <button type="submit">
                Search Events
            </button>

            <a href="customer_dashboard.php#events">
                Clear Filters
            </a>

        </form>


        <!-- EVENT COUNT -->

        <p>

            Upcoming Events Found:

            <strong>
                <?php echo count($events); ?>
            </strong>

        </p>


        <!-- EVENT LIST -->

        <?php if (!empty($events)): ?>

            <?php foreach ($events as $event): ?>

                <div class="event-card">

                    <h3>

                        <?php
                        echo customerDashboardEscape(
                            $event["event_name"]
                        );
                        ?>

                    </h3>


                    <p>

                        <strong>Category:</strong>

                        <?php
                        echo customerDashboardEscape(
                            $event["event_type"]
                        );
                        ?>

                    </p>


                    <p>

                        <strong>Date:</strong>

                        <?php

                        if (!empty($event["event_date"])) {

                            echo customerDashboardEscape(
                                date(
                                    "d M Y",
                                    strtotime($event["event_date"])
                                )
                            );

                        } else {

                            echo "Not specified";

                        }

                        ?>

                    </p>


                    <p>

                        <strong>Time:</strong>

                        <?php

                        if (!empty($event["event_time"])) {

                            echo customerDashboardEscape(
                                date(
                                    "h:i A",
                                    strtotime($event["event_time"])
                                )
                            );

                        } else {

                            echo "Not specified";

                        }

                        ?>

                    </p>


                    <p>

                        <strong>Venue:</strong>

                        <?php
                        echo customerDashboardEscape(
                            $event["event_venue"]
                        );
                        ?>

                    </p>


                    <p>

                        <strong>Available Guest Capacity:</strong>

                        <?php
                        echo customerDashboardEscape(
                            $event["number_of_guests"]
                        );
                        ?>

                    </p>


                    <p>

                        <strong>Description:</strong>

                        <?php

                        if (!empty($event["event_description"])) {

                            echo nl2br(
                                customerDashboardEscape(
                                    $event["event_description"]
                                )
                            );

                        } else {

                            echo "No description available.";

                        }

                        ?>

                    </p>


                    <!-- VIEW DETAILS BUTTON -->

                    <a
                        href="customer_event_details.php?event_id=<?php echo (int) $event["id"]; ?>"
                        class="view-details-btn"
                    >
                        View Details
                    </a>

                </div>

                <hr>

            <?php endforeach; ?>


        <?php else: ?>

            <div class="no-events">

                <h3>
                    No Upcoming Events Found
                </h3>

                <p>
                    No events match your search or selected category.
                    Please try another search.
                </p>

            </div>

        <?php endif; ?>

    </section>


    <!-- =================================
         CUSTOMER BOOKINGS SECTION
    ================================== -->

    <section class="booking-section" id="bookings">

        <h2>
            My Recent Bookings
        </h2>


        <?php if (!empty($bookingError)): ?>

            <div class="booking-error">

                <?php
                echo customerDashboardEscape($bookingError);
                ?>

            </div>


        <?php elseif (!empty($customerBookings)): ?>

            <p class="booking-summary">

                Total Bookings:

                <strong>
                    <?php echo $totalBookings; ?>
                </strong>

            </p>


            <div class="booking-table-container">

                <table class="booking-table">

                    <thead>

                        <tr>

                            <th>
                                Booking Reference
                            </th>

                            <th>
                                Event Name
                            </th>

                            <th>
                                Ticket Quantity
                            </th>

                            <th>
                                Check-In Status
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php foreach ($customerBookings as $booking): ?>

                            <tr>

                                <td>

                                    <?php
                                    echo customerDashboardEscape(
                                        $booking["Booking_Reference"]
                                    );
                                    ?>

                                </td>


                                <td>

                                    <?php
                                    echo customerDashboardEscape(
                                        $booking["Event_Name"]
                                    );
                                    ?>

                                </td>


                                <td>

                                    <?php
                                    echo customerDashboardEscape(
                                        $booking["Ticket_Quantity"]
                                    );
                                    ?>

                                </td>


                                <td>

                                    <?php

                                    $status = $booking["Check_In_Status"];

                                    $statusClass = (
                                        strtolower(trim($status)) === "checked in"
                                    )
                                        ? "status-checked-in"
                                        : "status-pending";

                                    ?>

                                    <span class="booking-status <?php echo $statusClass; ?>">

                                        <?php
                                        echo customerDashboardEscape($status);
                                        ?>

                                    </span>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>


        <?php else: ?>

            <div class="no-bookings">

                <h3>
                    No Bookings Found
                </h3>

                <p>
                    You have not booked any tickets yet.
                    Explore upcoming events and book your tickets!
                </p>

            </div>

        <?php endif; ?>

    </section>


    <!-- =================================
         CUSTOMER PROFILE
    ================================== -->

    <section class="profile-section" id="profile">

        <h2>
            My Profile
        </h2>


        <p>

            <strong>Name:</strong>

            <?php
            echo customerDashboardEscape($customerName);
            ?>

        </p>


        <p>

            <strong>Username:</strong>

            <?php
            echo customerDashboardEscape($customerUsername);
            ?>

        </p>


        <p>

            <strong>Email:</strong>

            <?php
            echo customerDashboardEscape($customerEmail);
            ?>

        </p>


        <p>

            <strong>Phone:</strong>

            <?php
            echo customerDashboardEscape($customerPhone);
            ?>

        </p>


        <p>

            <strong>Address:</strong>

            <?php
            echo customerDashboardEscape($customerAddress);
            ?>

        </p>


        <p>

            <strong>Country:</strong>

            <?php
            echo customerDashboardEscape($customerCountry);
            ?>

        </p>

    </section>


    <!-- =================================
         FOOTER
    ================================== -->

    <footer>

        <p>
            &copy; 2026 Eventora.
            All Rights Reserved.
        </p>

    </footer>


</body>

</html>

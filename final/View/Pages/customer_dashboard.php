
<?php
session_start();

// Logout handling - no separate logout file needed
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

// Customer login check
if (
    !isset($_SESSION["customer_logged_in"]) ||
    $_SESSION["customer_logged_in"] !== true
) {
    header("Location: customer_login.php");
    exit();
}

$customerName = $_SESSION["customer_name"] ?? "Customer";
$customerUsername = $_SESSION["customer_username"] ?? "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventora - Customer Dashboard</title>

    <link rel="stylesheet" href="../Design/customer_dashboard.css">
</head>

<body>

    <header>
        <div class="logo">Eventora</div>

        <nav>
            <a href="index.php">Home</a>
            <a href="#events">Browse Events</a>
            <a href="#bookings">My Bookings</a>
            <a href="#profile">My Profile</a>

            <a href="customer_dashboard.php?logout=1" class="logout-btn">Logout</a>
        </nav>
    </header>

    <section class="welcome">
        <h1>Welcome to Eventora, <?php echo htmlspecialchars($customerName); ?>!</h1>
        <p>Discover events and book your tickets easily.</p>
    </section>

    <section class="summary">
        <div class="summary-card">
            <h3>Upcoming Events</h3>
            <p>12</p>
        </div>

        <div class="summary-card">
            <h3>My Bookings</h3>
            <p>3</p>
        </div>

        <div class="summary-card">
            <h3>Completed Events</h3>
            <p>2</p>
        </div>
    </section>

    <section class="events-section" id="events">

        <h2>Explore Upcoming Events</h2>

        <div class="search-area">
            <input type="text" placeholder="Search events by name...">

            <select>
                <option value="">All Categories</option>
                <option>Technology</option>
                <option>Music</option>
                <option>Sports</option>
                <option>Education</option>
            </select>

            <button type="button">Search</button>
        </div>

        <div class="event-container">

            <div class="event-card">
                <div class="event-image tech">
                    <span>TECHNOLOGY</span>
                </div>

                <div class="event-info">
                    <h3>Tech Innovation Summit 2026</h3>
                    <p>Date: 15 November 2026</p>
                    <p>Venue: Dhaka, Bangladesh</p>
                    <h4>৳ 500</h4>
                    <button type="button">View Details</button>
                </div>
            </div>

            <div class="event-card">
                <div class="event-image music">
                    <span>MUSIC</span>
                </div>

                <div class="event-info">
                    <h3>Live Music Festival</h3>
                    <p>Date: 20 November 2026</p>
                    <p>Venue: Dhaka, Bangladesh</p>
                    <h4>৳ 800</h4>
                    <button type="button">View Details</button>
                </div>
            </div>

            <div class="event-card">
                <div class="event-image education">
                    <span>EDUCATION</span>
                </div>

                <div class="event-info">
                    <h3>Career Development Workshop</h3>
                    <p>Date: 25 November 2026</p>
                    <p>Venue: AIUB, Dhaka</p>
                    <h4>৳ 300</h4>
                    <button type="button">View Details</button>
                </div>
            </div>

        </div>
    </section>

    <section class="booking-section" id="bookings">
        <h2>My Recent Bookings</h2>

        <table>
            <tr>
                <th>Booking ID</th>
                <th>Event Name</th>
                <th>Tickets</th>
                <th>Total Price</th>
                <th>Status</th>
            </tr>

            <tr>
                <td>EVT1001</td>
                <td>Tech Innovation Summit</td>
                <td>2</td>
                <td>৳ 1000</td>
                <td class="confirmed">Confirmed</td>
            </tr>

            <tr>
                <td>EVT1002</td>
                <td>Live Music Festival</td>
                <td>1</td>
                <td>৳ 800</td>
                <td class="confirmed">Confirmed</td>
            </tr>
        </table>
    </section>

    <section class="profile-section" id="profile">
        <h2>My Profile</h2>

        <p>
            <strong>Name:</strong>
            <?php echo htmlspecialchars($customerName); ?>
        </p>

        <p>
            <strong>Username:</strong>
            <?php echo htmlspecialchars($customerUsername); ?>
        </p>
    </section>

    <footer>
        <p>&copy; 2026 Eventora. All Rights Reserved.</p>
    </footer>

</body>
</html>

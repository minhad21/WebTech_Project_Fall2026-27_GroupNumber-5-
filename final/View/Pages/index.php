
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Eventora - Event Booking System</title>

    <link rel="stylesheet" href="../Design/home.css">
</head>

<body>

    <!-- Header Section -->
    <header>

        <div class="logo">
            <h2>Eventora</h2>
        </div>

        <nav>
            <a href="index.php">Home</a>
            <a href="#about">About</a>
            <a href="#events">Events</a>
        </nav>

    </header>


    <!-- Hero Section -->
    <section class="hero">

        <div class="hero-content">

            <h1>Discover Events. Create Memories.</h1>

            <p>
                Find and book tickets for exciting events around you.
                Join Eventora and never miss an amazing experience.
            </p>

        </div>

    </section>


    <!-- About Section -->
    <section class="about" id="about">

        <h2>About Eventora</h2>

        <p>
            Eventora is an online event management and ticket booking
            platform. Users can explore upcoming events, book tickets,
            and manage their bookings easily.

            Event organizers can manage their events, while administrators
            and staff can manage the overall event activities.
        </p>

    </section>


    <!-- Events Section -->
    <section class="events" id="events">

        <h2>Upcoming Events</h2>

        <div class="event-container">

            <div class="event-card">

                <h3>Tech Innovation Summit</h3>

                <p>Date: 15 November 2026</p>
                <p>Location: Dhaka</p>
                <p>Ticket Price: ৳500</p>

                <a href="customer_login.php" class="btn">View Details</a>

            </div>


            <div class="event-card">

                <h3>Live Music Festival</h3>

                <p>Date: 20 November 2026</p>
                <p>Location: Dhaka</p>
                <p>Ticket Price: ৳800</p>

                <a href="customer_login.php" class="btn">View Details</a>

            </div>


            <div class="event-card">

                <h3>Career Development Workshop</h3>

                <p>Date: 25 November 2026</p>
                <p>Location: AIUB</p>
                <p>Ticket Price: ৳300</p>

                <a href="customer_login.php" class="btn">View Details</a>

            </div>

        </div>

    </section>


    <!-- User Roles Section -->
    <section class="roles">

        <h2>Who Can Use Eventora?</h2>

        <div class="role-container">

            <!-- Customer -->
            <div class="role-card">

                <a href="customer_login.php">
                    <h3>Customer</h3>
                </a>

                <p>Explore events and book tickets easily.</p>

            </div>


            <!-- Organizer -->
            <div class="role-card">

                <a href="Organizer_Login.php">
                    <h3>Organizer</h3>
                </a>

                <p>Create and manage your own events.</p>

            </div>


            <!-- Admin -->
            <div class="role-card">

                <a href="#">
                    <h3>Admin (Not Available)</h3>
                </a>

                <p>Admin login page is not included in this project yet.</p>

            </div>


            <!-- Staff -->
            <div class="role-card">

                <a href="StaffLogin.php">
                    <h3>Staff</h3>
                </a>

                <p>Verify tickets and manage attendees.</p>

            </div>

        </div>

    </section>


    <!-- Footer -->
    <footer>

        <p>© 2026 Eventora. All Rights Reserved.</p>

        <p>Event Management and Ticket Booking System</p>

    </footer>

</body>
</html>

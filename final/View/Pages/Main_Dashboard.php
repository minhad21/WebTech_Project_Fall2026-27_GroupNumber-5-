
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Eventora - Main Dashboard</title>

    <link rel="stylesheet" href="../Design/Main_Dashboard.css">

</head>

<body>

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <!-- LOGO -->

        <div class="logo">
            EVENTORA<span>.</span>
        </div>


        <!-- SIDEBAR MENU -->

        <div class="sidebar-menu">

            <p class="menu-title">MAIN MENU</p>

            <a href="#overview" class="menu-item active">
                <span class="menu-icon">▦</span>
                Dashboard
            </a>

            <a href="#user-access" class="menu-item">
                <span class="menu-icon">♙</span>
                User Access
            </a>

        </div>


        <!-- SIDEBAR FOOTER -->

        <div class="sidebar-footer">

            <p>Plan. Organize. Celebrate.</p>

            <span>© 2026 Eventora</span>

        </div>

    </aside>


    <!-- MAIN CONTENT -->

    <main class="main-content">


        <!-- TOP HEADER -->

        <header class="top-header">

            <div class="header-title">

                <h2>Dashboard</h2>

                <p>Welcome to Eventora Management System</p>

            </div>

            <div class="header-brand">
                Eventora.
            </div>

        </header>


        <!-- WELCOME SECTION -->

        <section class="welcome-section" id="overview">

            <div class="welcome-content">

                <span class="welcome-label">EVENT MANAGEMENT SYSTEM</span>

                <h1>Welcome to Eventora!</h1>

                <p>
                    Manage your events and explore your workspace.
                    Select your user dashboard to access the system.
                </p>

            </div>

        </section>


        <!-- USER ACCESS SECTION -->

        <section class="access-section" id="user-access">


            <!-- SECTION HEADING -->

            <div class="section-heading">

                <div>

                    <h2>Select Your Dashboard</h2>

                    <p>
                        Choose your account type to access the system.
                    </p>

                </div>

            </div>


            <!-- USER CARDS -->

            <div class="user-container">


                <!-- CUSTOMER CARD -->

                <a href="customer_login.php" class="user-card">

                    <div class="card-icon">
                        ♙
                    </div>

                    <div class="card-content">

                        <h3>Customer</h3>

                        <p>
                            Explore upcoming events and
                            book your favourite tickets.
                        </p>

                    </div>

                    <span class="card-arrow">↗</span>

                </a>


                <!-- ORGANIZER CARD -->

                <a href="Organizer_Login.php" class="user-card">

                    <div class="card-icon">
                        ✦
                    </div>

                    <div class="card-content">

                        <h3>Organizer</h3>

                        <p>
                            Create, organize and manage
                            your events efficiently.
                        </p>

                    </div>

                    <span class="card-arrow">↗</span>

                </a>


                <!-- STAFF CARD -->

                <a href="../../Controller/Staff_Dashboard_Controller.php"
                   class="user-card">

                    <div class="card-icon">
                        ♧
                    </div>

                    <div class="card-content">

                        <h3>Staff</h3>

                        <p>
                            Manage attendees and verify
                            event tickets.
                        </p>

                    </div>

                    <span class="card-arrow">↗</span>

                </a>


                <!-- ADMIN CARD -->

                <a href="Admin_Login.php" class="user-card">

                    <div class="card-icon">
                        ⚙
                    </div>

                    <div class="card-content">

                        <h3>Admin</h3>

                        <p>
                            Manage users, events and
                            overall system activities.
                        </p>

                    </div>

                    <span class="card-arrow">↗</span>

                </a>


            </div>

        </section>


        <!-- FOOTER -->

        <footer class="main-footer">

            <p>
                © 2026 Eventora. All Rights Reserved.
            </p>

        </footer>


    </main>

</body>

</html>

<?php
require_once __DIR__ . "/../../Controller/Staff_Dashboard_Controller.php";
?>

<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventora - Staff Dashboard</title>
    <link rel="stylesheet" href="../Design/Staff_Dashboard.css">
</head>

<body class="staff">
    <div class="header">
        <h1>Eventora</h1>
        <h2>Staff Dashboard</h2>
    </div>

    <div class="topnav">
    <a href="attendees.php">Attendee List</a>
    <a href="StaffProfile.php">My Profile</a>
    <a href="Main_Dashboard.php">Home</a>
</div>

    <div class="welcome">
        <h2>
            Welcome, <?php echo htmlspecialchars($StaffName); ?>!
        </h2>
        <p>Manage event tickets and attendee check-ins.</p>
    </div>

    <div id="dashboard">

    <!-- DASHBOARD OVERVIEW -->

    <fieldset>
        <legend>Dashboard Overview</legend>
        <table>
            <tr>
                <th>Total Tickets</th>
                <th>Checked In</th>
                <th>Pending</th>
            </tr>

            <tr>
                <td>
                    <?php echo $TotalTickets; ?>
                </td>

                <td>
                    <?php echo $CheckedIn; ?>
                </td>

                <td>
                    <?php echo $Pending; ?>
                </td>
            </tr>

            <tr>
                <?php foreach (["all", "checked", "pending"] as $option) { ?>
                    <td>
                        <form method="post" action="">
                            <button type="submit" name="viewTickets" value="<?php echo $option; ?>">
                                View Tickets
                            </button>
                        </form>
                    </td>
                <?php } ?>
            </tr>
        </table>
    </fieldset>

    <!-- TICKET LIST -->
    <?php if (in_array($View, ["all", "checked", "pending"], true)) { ?>
        <fieldset>
            <legend>Ticket Details</legend>

            <?php if (empty($TicketList)) { ?>
                <p>No tickets found.</p>
            <?php } else { ?>
                <table>
                    <tr>
                        <th>Booking Reference</th>
                        <th>Attendee Name</th>
                        <th>Event Name</th>
                        <th>Quantity</th>
                        <th>Status</th>
                    </tr>

                    <?php foreach ($TicketList as $row) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row["Booking_Reference"]); ?></td>
                            <td><?php echo htmlspecialchars($row["Attendee_Name"]); ?></td>
                            <td><?php echo htmlspecialchars($row["Event_Name"]); ?></td>
                            <td><?php echo htmlspecialchars($row["Ticket_Quantity"]); ?></td>
                            <td><?php echo htmlspecialchars($row["Check_In_Status"]); ?></td>
                        </tr>
                    <?php } ?>
                </table>
            <?php } ?>

            <form method="post" action="">
                <button type="submit" name="closeList">Close List</button>
            </form>
        </fieldset>
    <?php } ?>

    <!-- SEARCH TICKETS -->
    <fieldset>
        <legend>Search and Check Event Tickets</legend>

        <form method="post" action="">
            <label for="bookingRef">Booking Reference:</label>
            <input type="text" id="bookingRef" name="bookingRef" placeholder="Enter booking reference" value="<?php echo htmlspecialchars($BookingRef); ?>" required>
            <button type="submit" name="search">
                Search Ticket
            </button>
        </form>

        <!-- MESSAGE -->
        <?php if ($Message != "") { ?>
            <p class="<?php echo $MessageType; ?>">
                <?php echo htmlspecialchars($Message); ?>
            </p>
        <?php } ?>

        <!-- TICKET INFORMATION -->
        <?php if ($Ticket) { ?>
            <div id="ticketDetails">
                <h3>Ticket Information</h3>

                <p>
                    <strong>Booking Reference:</strong>
                    <?php echo htmlspecialchars($Ticket["Booking_Reference"]); ?>
                </p>

                <p>
                    <strong>Attendee Name:</strong>
                    <?php echo htmlspecialchars($Ticket["Attendee_Name"]); ?>
                </p>

                <p>
                    <strong>Event Name:</strong>
                    <?php echo htmlspecialchars($Ticket["Event_Name"]); ?>
                </p>

                <p>
                    <strong>Ticket Quantity:</strong>
                    <?php echo htmlspecialchars($Ticket["Ticket_Quantity"]); ?>
                </p>

                <p>
                    <strong>Check-in Status:</strong>
                    <?php echo htmlspecialchars($Ticket["Check_In_Status"]); ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?php echo htmlspecialchars($Ticket["Email"] ?? "Not linked"); ?>
                </p>

                <p>
                    <strong>Phone:</strong>
                    <?php echo htmlspecialchars($Ticket["Phone_Number"] ?? "Not linked"); ?>
                </p>

                <p>
                    <strong>Customer's Total Tickets:</strong>
                    <?php echo htmlspecialchars($Ticket["Customer_Total_Tickets"] ?? "Not linked"); ?>
                </p>

                <!-- CHECK IN BUTTON -->
                <?php if ($Ticket["Check_In_Status"] == "Pending") { ?>
                    <form method="post" action="">
                        <input
                            type="hidden"
                            name="bookingRef"
                            value="<?php echo htmlspecialchars($Ticket["Booking_Reference"]); ?>"
                        >
                        <button type="submit" name="checkIn">
                            Check In
                        </button>
                    </form>
                <?php } else { ?>
                    <button type="button" disabled>
                        Already Checked In
                    </button>
                <?php } ?>
            </div>
        <?php } ?>
    </fieldset>

    </div>

    <!-- LOGOUT -->
    <form method="post" action="">
        <button type="submit" name="logout" class="logout-btn">
            Logout
        </button>
    </form>

    <!-- FOOTER -->
    <div class="footer">
        <p>Eventora - Event Management System</p>
    </div>
    <script src="../JavaScript/checkstaff.js"></script>
</body>
</html>
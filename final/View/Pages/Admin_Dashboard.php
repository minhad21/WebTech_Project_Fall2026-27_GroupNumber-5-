<?php
require_once __DIR__ . "/../../Controller/Admin_DashboardController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Eventora Admin</title>
        <link rel="stylesheet" href="../Design/Admin.css">
    </head>

    <body class="admin">

        <div class="header attached">
            <h1>Eventora</h1>
            <h2>Admin Dashboard</h2>
        </div>

        <div class="topnav">
            <a href="Admin_Dashboard.php">Admin</a>
            <a href="Organizer_Login.php">Organizer</a>
            <a href="../../Controller/Staff_Dashboard_Controller.php">Staff</a>
            <a href="manager.html">Customer</a>
        </div>

        <div class="userbar">
            <span id="WelcomeText">Welcome, <?php echo htmlspecialchars($AdminName); ?>!</span>
        </div>


        <!-- SUMMARY -->
        <form method="post" action="" novalidate onsubmit="return validateSummaryForm();">
            <input type="hidden" name="action" value="update_summary">

            <fieldset>
                <legend>Summary</legend>
                <table>
                    <tr>
                        <td><label for="TotalUsers">Total Users:</label></td>
                        <td><input type="number" min="0" id="TotalUsers" name="totalUsers" placeholder="Enter total users"
                                   value="<?php echo htmlspecialchars($TotalUsers); ?>">
                            <p class="error" id="UsersError"><?php echo htmlspecialchars($UsersError); ?></p></td>
                    </tr>
                    <tr>
                        <td><label for="TotalEvents">Total Events:</label></td>
                        <td><input type="number" min="0" id="TotalEvents" name="totalEvents" placeholder="Enter total events"
                                   value="<?php echo htmlspecialchars($TotalEvents); ?>">
                            <p class="error" id="EventsError"><?php echo htmlspecialchars($EventsError); ?></p></td>
                    </tr>
                    <tr>
                        <td><label for="TotalBookings">Total Bookings:</label></td>
                        <td><input type="number" min="0" id="TotalBookings" name="totalBookings" placeholder="Enter total bookings"
                                   value="<?php echo htmlspecialchars($TotalBookings); ?>">
                            <p class="error" id="BookingsError"><?php echo htmlspecialchars($BookingsError); ?></p></td>
                    </tr>
                </table>

                <p id="SummaryResult"><?php echo htmlspecialchars($SummaryMessage); ?></p>

                <input type="submit" id="updateSummary" value="Update Summary">
            </fieldset>
        </form>


        <!-- MANAGE CATEGORIES -->
        <form method="post" action="" novalidate onsubmit="return validateCategoryForm();">
            <input type="hidden" name="action" value="add_category">

            <fieldset>
                <legend>Manage Categories</legend>
                <table>
                    <tr>
                        <td><label for="CategoryName">Category Name:</label></td>
                        <td><input type="text" id="CategoryName" name="categoryName" placeholder="Enter category name"
                                   value="<?php echo htmlspecialchars($CategoryName); ?>">
                            <p class="error" id="CategoryError"><?php echo htmlspecialchars($CategoryError); ?></p></td>
                    </tr>
                </table>

                <input type="submit" id="addCategoryBtn" value="Add Category">

                <p id="CategoryMessage"><?php echo htmlspecialchars($CategoryMessage); ?></p>
            </fieldset>
        </form>

        <fieldset>
            <legend>Category List</legend>
            <table id="categoryList" border="1">
                <tr>
                    <th>Category</th>
                    <th>Action</th>
                </tr>
                <?php foreach($Categories as $Category) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($Category["category_name"]); ?></td>
                    <td>
                        <form method="post" action="" onsubmit="return confirm('Delete this category?');">
                            <input type="hidden" name="action" value="delete_category">
                            <input type="hidden" name="categoryID" value="<?php echo (int)$Category["id"]; ?>">
                            <button type="submit" class="deleteBtn">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php } ?>
                <?php if(count($Categories) == 0) { ?>
                <tr><td colspan="2">No categories yet</td></tr>
                <?php } ?>
            </table>
        </fieldset>


        <div class="logout-row">
            <a href="../../Controller/Admin_LogoutController.php"><input type="button" id="logoutBtn" value="Logout"></a>
        </div>

        <div class="footer">
            <h5>&copy; 2026 Eventora - CSC 3215 Web Technologies</h5>
        </div>
        <script src="../JavaScript/admin.js"></script>
    </body>
</html>

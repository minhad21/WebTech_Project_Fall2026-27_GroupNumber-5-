<?php
require_once __DIR__ . "/../../Controller/Staff_Profile_Controller.php";

$countries = ["Bangladesh", "USA", "UK", "Australia", "Japan", "India", "Pakistan", "Nepal", "Bhutan", "Sri Lanka", "Maldives", "Afghanistan"];
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventora - My Profile</title>
    <link rel="stylesheet" href="../Design/Staff_Dashboard.css">
    <link rel="stylesheet" href="../Design/Staff_Profile.css">
    <script src="../JavaScript/staff_profile.js" defer></script>
</head>

<body class="staff">
    <div class="header">
        <h1>Eventora</h1>
        <h2>My Profile</h2>
    </div>

    <div class="topnav">
        <a href="StaffDashboard.php">Dashboard</a>
        <a href="StaffProfile.php">My Profile</a>
        <a href="Main_Dashboard.php">Home</a>
    </div>

    <div class="welcome">
        <h2>Hello, <?php echo htmlspecialchars($StaffName); ?>!</h2>
        <p>View and update your account details.</p>
    </div>

    <?php if ($Message != "") { ?>
        <p class="notice <?php echo $MessageType; ?>"><?php echo htmlspecialchars($Message); ?></p>
    <?php } ?>

    <!-- UPDATE PROFILE -->
    <form method="post" action="" id="profileForm">
        <fieldset>
            <legend>Update Profile</legend>

            <div class="field">
                <label for="Name">Full Name:</label>
                <input type="text" name="Name" id="Name" value="<?php echo htmlspecialchars($Name); ?>">
                <span class="error"><?php echo $NameError; ?></span>
            </div>

            <div class="field">
                <label for="Age">Age:</label>
                <input type="number" name="Age" id="Age" value="<?php echo htmlspecialchars($Age); ?>">
                <span class="error"><?php echo $AgeError; ?></span>
            </div>

            <div class="field">
                <label for="Email">Email:</label>
                <input type="text" name="Email" id="Email" value="<?php echo htmlspecialchars($Email); ?>">
                <span class="error"><?php echo $EmailError; ?></span>
            </div>

            <div class="field">
                <label>Gender:</label>
                <div class="radios">
                    <input type="radio" name="gender" id="Male" value="Male" <?php if($Gender == "Male") echo "checked"; ?>>
                    <label for="Male" class="inline">Male</label>
                    <input type="radio" name="gender" id="Female" value="Female" <?php if($Gender == "Female") echo "checked"; ?>>
                    <label for="Female" class="inline">Female</label>
                </div>
                <span class="error"><?php echo $GenderError; ?></span>
            </div>

            <div class="field">
                <label for="Phone">Phone Number:</label>
                <input type="text" name="Phone" id="Phone" value="<?php echo htmlspecialchars($Phone); ?>">
                <span class="error"><?php echo $PhoneError; ?></span>
            </div>

            <div class="field">
                <label for="Country">Country:</label>
                <select name="Country" id="Country">
                    <option value="">Select Country</option>
                    <?php foreach ($countries as $c) { ?>
                        <option value="<?php echo $c; ?>" <?php if($Country == $c) echo "selected"; ?>><?php echo $c; ?></option>
                    <?php } ?>
                </select>
                <span class="error"><?php echo $CountryError; ?></span>
            </div>

            <div class="field">
                <label for="username">Username:</label>
                <input type="text" name="username" id="username" value="<?php echo htmlspecialchars($UserName); ?>">
                <span class="error"><?php echo $UserNameError; ?></span>
            </div>

            <button type="submit" name="update">Save Changes</button>
        </fieldset>
    </form>

    <!-- DELETE ACCOUNT -->
    <form method="post" action="" id="deleteForm">
        <fieldset class="danger">
            <legend>Delete Account</legend>
            <p>This permanently removes your staff account. This cannot be undone.</p>

            <div class="field">
                <label for="deletePassword">Confirm with your password:</label>
                <input type="password" name="deletePassword" id="deletePassword" placeholder="Enter your password">
                <span class="error"><?php echo $DeletePasswordError; ?></span>
            </div>

            <button type="submit" name="deleteAccount" class="danger-btn">Delete My Account</button>
        </fieldset>
    </form>

    <!-- LOGOUT -->
    <form method="post" action="">
        <button type="submit" name="logout" class="logout-btn">Logout</button>
    </form>

    <div class="footer">
        <p>Eventora - Event Management System</p>
    </div>
</body>
</html>

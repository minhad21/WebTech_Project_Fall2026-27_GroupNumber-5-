<?php

require_once __DIR__ . "/../Model/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// Check staff login
if (!isset($_SESSION["logged_in"]) ||
    $_SESSION["logged_in"] !== true) {

    header("Location: StaffLogin.php");
    exit();
}


$db = new Database();


// Get logged-in staff information
$staff = $db->getStaffByUsername($_SESSION["username"]);

if (!$staff) {
    session_unset();
    session_destroy();

    header("Location: StaffLogin.php");
    exit();
}

$StaffName = $staff["Full_Name"];


// Get ticket statistics
$Stats = $db->getTicketStats();

$TotalTickets = $Stats["TotalTickets"];
$CheckedIn = $Stats["CheckedIn"];
$Pending = $Stats["Pending"];


// Variables
$BookingRef = "";
$Ticket = null;
$Message = "";
$MessageType = "";


// Handle logout
if (isset($_POST["logout"])) {

    session_unset();
    session_destroy();

    header("Location: StaffLogin.php");
    exit();
}


// Search ticket
if (isset($_POST["search"])) {

    $BookingRef = trim($_POST["bookingRef"] ?? "");

    if ($BookingRef == "") {

        $Message = "Please enter a booking reference.";
        $MessageType = "error";

    }
    else {

        $Ticket = $db->findTicketByReference($BookingRef);

        if ($Ticket) {

            $Message = "Ticket found successfully!";
            $MessageType = "success";

        }
        else {

            $Message = "Ticket not found! Please enter a valid booking reference.";
            $MessageType = "error";

        }
    }
}


// Check in ticket
if (isset($_POST["checkIn"])) {

    $BookingRef = trim($_POST["bookingRef"] ?? "");

    $Ticket = $db->findTicketByReference($BookingRef);

    if (!$Ticket) {

        $Message = "Ticket not found.";
        $MessageType = "error";

    }
    else if ($Ticket["Check_In_Status"] == "Checked In") {

        $Message = "This ticket has already been checked in.";
        $MessageType = "error";

    }
    else {

        if ($db->checkInTicket($BookingRef)) {

            $Message = "Customer checked in successfully!";
            $MessageType = "success";

        }
        else {

            $Message = "Check-in failed. Please try again.";
            $MessageType = "error";

        }
    }

    // Retrieve updated ticket information
    $Ticket = $db->findTicketByReference($BookingRef);

    // Refresh dashboard statistics
    $Stats = $db->getTicketStats();

    $TotalTickets = $Stats["TotalTickets"];
    $CheckedIn = $Stats["CheckedIn"];
    $Pending = $Stats["Pending"];
}

// View ticket list
$View = "";
$TicketList = [];

if (isset($_POST["viewTickets"])) {

    $View = $_POST["viewTickets"];

    if (in_array($View, ["all", "checked", "pending"], true)) {
        $TicketList = $db->getTickets($View);
    }
}

?>

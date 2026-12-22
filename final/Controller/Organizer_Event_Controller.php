
<?php

session_start();

require_once __DIR__ . "/../Model/db.php";


function validateEventName($EventName)
{
    if($EventName == "")
    {
        return "Event Name Is Required";
    }

    return "";
}


function validateEventType($EventType)
{
    if($EventType == "")
    {
        return "Event Type Is Required";
    }

    return "";
}


function validateEventDate($EventDate)
{
    if($EventDate == "")
    {
        return "Event Date Is Required";
    }

    if(strtotime($EventDate) < strtotime(date("Y-m-d")))
    {
        return "Event Date Cannot Be in the Past";
    }

    return "";
}


function validateEventTime($EventTime)
{
    if($EventTime == "")
    {
        return "Event Time Is Required";
    }

    return "";
}


function validateEventVenue($EventVenue)
{
    if($EventVenue == "")
    {
        return "Event Venue Is Required";
    }

    return "";
}


function validateGuests($NumberOfGuests)
{
    if($NumberOfGuests == "")
    {
        return "Number of Guests Is Required";
    }

    if(!preg_match("/^[0-9]+$/", $NumberOfGuests) || $NumberOfGuests < 1)
    {
        return "Enter a Valid Number of Guests";
    }

    return "";
}


$EventName = "";
$EventType = "";
$EventDate = "";
$EventTime = "";
$EventVenue = "";
$NumberOfGuests = "";
$EventDescription = "";

$EventNameError = "";
$EventTypeError = "";
$EventDateError = "";
$EventTimeError = "";
$EventVenueError = "";
$NumberOfGuestsError = "";

$Message = "";


// Check Session
if(!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] != true)
{
    header("Location: ../View/Pages/Organizer_Login.php");
    exit();
}


if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $EventName = trim($_POST["eventName"] ?? "");
    $EventType = trim($_POST["eventType"] ?? "");
    $EventDate = trim($_POST["eventDate"] ?? "");
    $EventTime = trim($_POST["eventTime"] ?? "");
    $EventVenue = trim($_POST["eventVenue"] ?? "");
    $NumberOfGuests = trim($_POST["numberOfGuests"] ?? "");
    $EventDescription = trim($_POST["eventDescription"] ?? "");


    $EventNameError = validateEventName($EventName);
    $EventTypeError = validateEventType($EventType);
    $EventDateError = validateEventDate($EventDate);
    $EventTimeError = validateEventTime($EventTime);
    $EventVenueError = validateEventVenue($EventVenue);
    $NumberOfGuestsError = validateGuests($NumberOfGuests);


    if(
        $EventNameError == "" &&
        $EventTypeError == "" &&
        $EventDateError == "" &&
        $EventTimeError == "" &&
        $EventVenueError == "" &&
        $NumberOfGuestsError == ""
    )
    {
        $db = new Database();

        $OrganizerID = $_SESSION["organizer_id"];

        if($db->createEvent(
            $OrganizerID,
            $EventName,
            $EventType,
            $EventDate,
            $EventTime,
            $EventVenue,
            $NumberOfGuests,
            $EventDescription
        ))
        {
            $Message = "Event Created Successfully";
        }
        else
        {
            $Message = "Event Creation Failed";
        }
    }
}

?>

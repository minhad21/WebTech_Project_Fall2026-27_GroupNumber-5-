
<?php

session_start();

require_once __DIR__ . "/../Model/db.php";

if(!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] != true)
{
    header("Location: ../View/Pages/Organizer_Login.php");
    exit();
}

$db = new Database();

$OrganizerID = $_SESSION["organizer_id"];

$Events = $db->getEventsByOrganizer($OrganizerID);

?>

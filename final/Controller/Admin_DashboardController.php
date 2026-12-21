<?php
session_start();

require_once __DIR__ . "/../Model/Admin_Database.php";

// Only logged in admin can open the dashboard
if(!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true)
{
    header("Location: Admin_Login.php");
    exit();
}

function validateCount($Value, $Label)
{
    if($Value === "")
    {
        return $Label . " Is Required";
    }
    if(!ctype_digit($Value))
    {
        return $Label . " Must Be a Whole Number (0 or more)";
    }
    return "";
}

function validateCategory($CategoryName)
{
    if($CategoryName == "")
    {
        return "Category Name Is Required";
    }
    if(!preg_match("/^[a-zA-Z][a-zA-Z0-9 &'-]{1,29}$/", $CategoryName))
    {
        return "Category Name Must be 2-30 characters and start with a letter";
    }
    return "";
}

$db = new AdminDatabase();

$AdminName = $_SESSION["admin_name"] ?? $_SESSION["admin_username"];

$UsersError = $EventsError = $BookingsError = "";
$CategoryError = "";
$SummaryMessage = "";
$CategoryMessage = "";
$CategoryName = "";

$Summary = $db->getSummary();
$TotalUsers = $Summary["total_users"];
$TotalEvents = $Summary["total_events"];
$TotalBookings = $Summary["total_bookings"];

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Action = $_POST["action"] ?? "";

    // ----- Update Summary -----
    if($Action == "update_summary")
    {
        $TotalUsers = trim($_POST["totalUsers"] ?? "");
        $TotalEvents = trim($_POST["totalEvents"] ?? "");
        $TotalBookings = trim($_POST["totalBookings"] ?? "");

        $UsersError = validateCount($TotalUsers, "Total Users");
        $EventsError = validateCount($TotalEvents, "Total Events");
        $BookingsError = validateCount($TotalBookings, "Total Bookings");

        if($UsersError == "" && $EventsError == "" && $BookingsError == "")
        {
            if($db->updateSummary((int)$TotalUsers, (int)$TotalEvents, (int)$TotalBookings))
            {
                $SummaryMessage = "Summary Updated Successfully";
            }
            else
            {
                $SummaryMessage = "Summary Update Failed";
            }
        }
    }

    // ----- Add Category -----
    if($Action == "add_category")
    {
        $CategoryName = trim($_POST["categoryName"] ?? "");
        $CategoryError = validateCategory($CategoryName);

        if($CategoryError == "")
        {
            if($db->categoryExist($CategoryName))
            {
                $CategoryError = "This Category Already Exists";
            }
            else if($db->addCategory($CategoryName))
            {
                $CategoryMessage = "Category Added Successfully";
                $CategoryName = "";
            }
            else
            {
                $CategoryMessage = "Failed To Add Category";
            }
        }
    }

    // ----- Delete Category -----
    if($Action == "delete_category")
    {
        $CategoryID = (int)($_POST["categoryID"] ?? 0);

        if($CategoryID > 0 && $db->deleteCategory($CategoryID))
        {
            $CategoryMessage = "Category Deleted";
        }
        else
        {
            $CategoryMessage = "Failed To Delete Category";
        }
    }
}

$Categories = $db->getCategories();
?>

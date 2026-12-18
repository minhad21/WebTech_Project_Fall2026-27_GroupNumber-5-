<?php

class Database{

    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "Eventora";

    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);

        if($this->conn->connect_error)
        {
            die("Database connection failed: " . $this->conn->connect_error);
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function __destruct()
    {
        if($this->conn)
        {
            $this->conn->close();
        }
    }


    // Staff User Functions

    public function staffExist($username, $email)
    {
        $sql = "SELECT id FROM staff_users
                WHERE Username = ? OR Email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();

        return $exist;
    }


    public function creatStaff($name, $age, $email, $gender, $phone, $country, $username, $password)
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO staff_users
                (Full_Name, Age, Email, Gender, Phone_Number, Country, Username, Password)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param( "ssssssss", $name, $age, $email, $gender, $phone, $country, $username, $hashedPassword);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }


    public function loginStaff($UserName, $Password)
    {
        $sql = "SELECT id, Full_Name, Username, Password
                FROM staff_users
                WHERE Username = ? OR Email = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $UserName, $UserName);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        if($user && password_verify($Password, $user["Password"]))
        {
            return $user;
        }

        return null;
    }
     
    
    public function getStaffByUsername($username)
{
    $sql = "SELECT id, Full_Name, Email, Username
            FROM staff_users
            WHERE Username = ? OR Email = ?";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $staff = $result->fetch_assoc();
    $stmt->close();
    return $staff;
}


    // Staff Profile / Password Reset Functions

    // Full profile of one staff member (password hash is NOT returned)
    public function getStaffById($id)
    {
        $sql = "SELECT id, Full_Name, Age, Email, Gender, Phone_Number, Country, Username
                FROM staff_users
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $staff = $result->fetch_assoc();
        $stmt->close();

        return $staff;
    }


    // True if another staff member (not $id) already uses this username or email
    public function staffExistExcept($id, $username, $email)
    {
        $sql = "SELECT id FROM staff_users
                WHERE (Username = ? OR Email = ?) AND id <> ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssi", $username, $email, $id);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();

        return $exist;
    }


    /*public function updateStaffProfile($id, $name, $age, $email, $gender, $phone, $country, $username)
    {
        $sql = "UPDATE staff_users
                SET Full_Name = ?, Age = ?, Email = ?, Gender = ?,
                    Phone_Number = ?, Country = ?, Username = ?
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssssssi", $name, $age, $email, $gender, $phone, $country, $username, $id);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }*/


    // Checks a plain password against the stored hash of staff member $id
    public function verifyStaffPassword($id, $password)
    {
        $sql = "SELECT Password FROM staff_users WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        return $row && password_verify($password, $row["Password"]);
    }


    public function updateStaffPassword($id, $newPassword)
    {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        $sql = "UPDATE staff_users SET Password = ? WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $hashedPassword, $id);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }


    /*public function deleteStaff($id)
    {
        $sql = "DELETE FROM staff_users WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $success = $stmt->execute() && $stmt->affected_rows > 0;
        $stmt->close();

        return $success;
    }*/


    // Forgot password: find the staff member whose username/email AND phone
    // number both match. Returns the staff id, or null if nothing matches.
    public function findStaffForReset($usernameOrEmail, $phone)
    {
        $sql = "SELECT id, Phone_Number
                FROM staff_users
                WHERE Username = ? OR Email = ?
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $usernameOrEmail, $usernameOrEmail);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        if(!$row)
        {
            return null;
        }

        // Compare the last 10 digits so 017..., 8801... and +8801... all match
        $stored = substr(preg_replace("/\D/", "", $row["Phone_Number"]), -10);
        $given  = substr(preg_replace("/\D/", "", $phone), -10);

        return ($stored !== "" && hash_equals($stored, $given)) ? (int)$row["id"] : null;
    }


    // Ticket Functions (used by the Staff Dashboard)

    // Total / checked-in / pending ticket counts for the dashboard
    public function getTicketStats()
    {

        $sql = "SELECT COUNT(*) AS TotalTickets,
                       COALESCE(SUM(Check_In_Status = 'Checked In'), 0) AS CheckedIn,
                       COALESCE(SUM(Check_In_Status = 'Pending'), 0) AS Pending
                FROM bookings";

        $result = $this->conn->query($sql);
        $row = $result ? $result->fetch_assoc() : null;

        return [
            "TotalTickets" => (int)($row["TotalTickets"] ?? 0),
            "CheckedIn"    => (int)($row["CheckedIn"] ?? 0),
            "Pending"      => (int)($row["Pending"] ?? 0)
        ];
    }


    // Find one ticket by its booking reference (returns null if not found)
    public function findTicketByReference($bookingRef)
    {

        $sql = "SELECT Booking_Reference, Attendee_Name, Event_Name,
                       Ticket_Quantity, Check_In_Status
                FROM bookings
                WHERE Booking_Reference = ?
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $bookingRef);
        $stmt->execute();
        $result = $stmt->get_result();
        $ticket = $result->fetch_assoc();
        $stmt->close();

        return $ticket;
    }


    // Mark a pending ticket as checked in (true only if a row was changed)
    public function checkInTicket($bookingRef)
    {

        $sql = "UPDATE bookings
                SET Check_In_Status = 'Checked In'
                WHERE Booking_Reference = ? AND Check_In_Status = 'Pending'";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $bookingRef);
        $success = $stmt->execute() && $stmt->affected_rows > 0;
        $stmt->close();

        return $success;
    }

    // Organizer Functions

    public function organizerExist($OrganizerID, $Email)
    {
        $sql = "SELECT id FROM organizer
                WHERE OrganizerID = ? OR email = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ss", $OrganizerID, $Email);

        $stmt->execute();

        $stmt->store_result();

        $exist = $stmt->num_rows > 0;

        $stmt->close();

        return $exist;
    }


    public function createOrganizer($OrganizationName, $OwnerName, $Email, $Phone, $OrganizerID, $Password)
    {
        $hashedPassword = password_hash($Password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO organizer
                (organization_name, owner_name, phone, email, OrganizerID, password)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "ssssss",
            $OrganizationName,
            $OwnerName,
            $Phone,
            $Email,
            $OrganizerID,
            $hashedPassword
        );

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }


    public function loginOrganizer($OrganizerID, $Password)
    {
        $sql = "SELECT id, organization_name, OrganizerID, password
                FROM organizer
                WHERE OrganizerID = ? OR email = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ss", $OrganizerID, $OrganizerID);

        $stmt->execute();

        $result = $stmt->get_result();

        $user = $result->fetch_assoc();

        $stmt->close();

        if($user && password_verify($Password, $user["password"]))
        {
            return $user;
        }

        return null;
    }

}

?>

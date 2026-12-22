
<?php

class Database {

    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "Eventora";

    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli(
            $this->host,
            $this->user,
            $this->pass,
            $this->dbname
        );

        if ($this->conn->connect_error) {
            die("Database connection failed: " . $this->conn->connect_error);
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function __destruct()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }


    // =====================================
    // STAFF USER FUNCTIONS
    // =====================================

    public function staffExist($username, $email)
    {
        $sql = "SELECT id FROM staff_users
                WHERE Username = ? OR Email = ?";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;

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
        if (!$stmt) return false;

        $stmt->bind_param(
            "ssssssss",
            $name,
            $age,
            $email,
            $gender,
            $phone,
            $country,
            $username,
            $hashedPassword
        );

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
        if (!$stmt) return null;

        $stmt->bind_param("ss", $UserName, $UserName);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        $stmt->close();

        if ($user && password_verify($Password, $user["Password"])) {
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
        if (!$stmt) return null;

        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();

        $result = $stmt->get_result();
        $staff = $result->fetch_assoc();

        $stmt->close();
        return $staff;
    }


    public function getStaffById($id)
    {
        $sql = "SELECT id, Full_Name, Age, Email, Gender, Phone_Number, Country, Username
                FROM staff_users
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return null;

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $staff = $result->fetch_assoc();

        $stmt->close();
        return $staff;
    }


    public function staffExistExcept($id, $username, $email)
    {
        $sql = "SELECT id FROM staff_users
                WHERE (Username = ? OR Email = ?) AND id <> ?";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;

        $stmt->bind_param("ssi", $username, $email, $id);
        $stmt->execute();
        $stmt->store_result();

        $exist = $stmt->num_rows > 0;

        $stmt->close();
        return $exist;
    }


    public function updateStaffProfile($id, $name, $age, $email, $gender, $phone, $country, $username)
    {
        $sql = "UPDATE staff_users
                SET Full_Name = ?, Age = ?, Email = ?, Gender = ?,
                    Phone_Number = ?, Country = ?, Username = ?
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;

        $stmt->bind_param(
            "sssssssi",
            $name,
            $age,
            $email,
            $gender,
            $phone,
            $country,
            $username,
            $id
        );

        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }


    public function verifyStaffPassword($id, $password)
    {
        $sql = "SELECT Password FROM staff_users WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;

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
        if (!$stmt) return false;

        $stmt->bind_param("si", $hashedPassword, $id);

        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }


    public function deleteStaff($id)
    {
        $sql = "DELETE FROM staff_users WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;

        $stmt->bind_param("i", $id);

        $success = $stmt->execute() && $stmt->affected_rows > 0;

        $stmt->close();
        return $success;
    }


    public function findStaffForReset($usernameOrEmail, $phone)
    {
        $sql = "SELECT id, Phone_Number
                FROM staff_users
                WHERE Username = ? OR Email = ?
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return null;

        $stmt->bind_param("ss", $usernameOrEmail, $usernameOrEmail);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        $stmt->close();

        if (!$row) return null;

        $stored = substr(preg_replace("/\D/", "", $row["Phone_Number"]), -10);
        $given = substr(preg_replace("/\D/", "", $phone), -10);

        return ($stored !== "" && hash_equals($stored, $given))
            ? (int)$row["id"]
            : null;
    }


    // =====================================
    // TICKET FUNCTIONS
    // =====================================

    public function getTicketStats()
    {
        $sql = "SELECT COALESCE(SUM(Ticket_Quantity), 0) AS TotalTickets,
                    COALESCE(SUM(IF(Check_In_Status = 'Checked In', Ticket_Quantity, 0)), 0) AS CheckedIn,
                    COALESCE(SUM(IF(Check_In_Status = 'Pending', Ticket_Quantity, 0)), 0) AS Pending
                FROM bookings";

        $result = $this->conn->query($sql);
        $row = $result ? $result->fetch_assoc() : null;

        return [
            "TotalTickets" => (int)($row["TotalTickets"] ?? 0),
            "CheckedIn" => (int)($row["CheckedIn"] ?? 0),
            "Pending" => (int)($row["Pending"] ?? 0)
        ];
    }

    public function getTickets($view)
    {
        $sql = "SELECT Booking_Reference, Attendee_Name, Event_Name,
                    Ticket_Quantity, Check_In_Status
                FROM bookings";

        if ($view == "checked") {
            $sql .= " WHERE Check_In_Status = 'Checked In'";
        } else if ($view == "pending") {
            $sql .= " WHERE Check_In_Status = 'Pending'";
        }

        $sql .= " ORDER BY id";

        $result = $this->conn->query($sql);

        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function findTicketByReference($bookingRef)
    {
        $sql = "SELECT b.Booking_Reference, b.Attendee_Name, b.Event_Name,
               b.Ticket_Quantity, b.Check_In_Status,
               c.Full_Name, c.Email, c.Phone_Number,
               (SELECT SUM(x.Ticket_Quantity) FROM bookings x
                 WHERE x.customer_id = b.customer_id) AS Customer_Total_Tickets
        FROM bookings b
        LEFT JOIN customer_users c ON c.id = b.customer_id
        WHERE b.Booking_Reference = ?
        LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return null;

        $stmt->bind_param("s", $bookingRef);
        $stmt->execute();

        $result = $stmt->get_result();
        $ticket = $result->fetch_assoc();

        $stmt->close();
        return $ticket;
    }


    public function checkInTicket($bookingRef)
    {
        $sql = "UPDATE bookings
                SET Check_In_Status = 'Checked In'
                WHERE Booking_Reference = ? AND Check_In_Status = 'Pending'";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;

        $stmt->bind_param("s", $bookingRef);

        $success = $stmt->execute() && $stmt->affected_rows > 0;

        $stmt->close();
        return $success;
    }


    // =====================================
    // ORGANIZER FUNCTIONS
    // =====================================

    public function organizerExist($OrganizerID, $Email)
    {
        $sql = "SELECT id FROM organizer
                WHERE OrganizerID = ? OR email = ?";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;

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
        if (!$stmt) return false;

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
        if (!$stmt) return null;

        $stmt->bind_param("ss", $OrganizerID, $OrganizerID);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        $stmt->close();

        if ($user && password_verify($Password, $user["password"])) {
            return $user;
        }

        return null;
    }


    // =====================================
    // ORGANIZER EVENT FUNCTIONS
    // =====================================

    public function createEvent($OrganizerID, $EventName, $EventType, $EventDate, $EventTime, $EventVenue, $NumberOfGuests, $EventDescription)
    {
        $sql = "INSERT INTO event
                (organizer_id, event_name, event_type, event_date, event_time, event_venue, number_of_guests, event_description)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;

        $stmt->bind_param(
            "isssssis",
            $OrganizerID,
            $EventName,
            $EventType,
            $EventDate,
            $EventTime,
            $EventVenue,
            $NumberOfGuests,
            $EventDescription
        );

        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }


    public function getEventsByOrganizer($OrganizerID)
    {
        $events = array();

        $sql = "SELECT * FROM event
                WHERE organizer_id = ?
                ORDER BY id DESC";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return $events;

        $stmt->bind_param("i", $OrganizerID);
        $stmt->execute();

        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $events[] = $row;
        }

        $stmt->close();
        return $events;
    }

public function getEventByIdForOrganizer($EventID, $OrganizerID)
{
    $sql = "SELECT * FROM event
            WHERE id = ? AND organizer_id = ?";

    $stmt = $this->conn->prepare($sql);

    if (!$stmt) return null;

    $stmt->bind_param("ii", $EventID, $OrganizerID);
    $stmt->execute();

    $result = $stmt->get_result();
    $Event = $result->fetch_assoc();

    $stmt->close();

    return $Event;
}


public function updateEvent(
    $EventID,
    $OrganizerID,
    $EventName,
    $EventType,
    $EventDate,
    $EventTime,
    $EventVenue,
    $NumberOfGuests,
    $EventDescription
) {
    $sql = "UPDATE event
            SET event_name = ?,
                event_type = ?,
                event_date = ?,
                event_time = ?,
                event_venue = ?,
                number_of_guests = ?,
                event_description = ?
            WHERE id = ? AND organizer_id = ?";

    $stmt = $this->conn->prepare($sql);

    if (!$stmt) return false;

   $stmt->bind_param(
    "sssssisii",
    $EventName,
    $EventType,
    $EventDate,
    $EventTime,
    $EventVenue,
    $NumberOfGuests,
    $EventDescription,
    $EventID,
    $OrganizerID
);

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}


public function deleteEvent($EventID, $OrganizerID)
{
    $sql = "DELETE FROM event
            WHERE id = ?
            AND organizer_id = ?";

    $stmt = $this->conn->prepare($sql);

    if (!$stmt) return false;

    $stmt->bind_param("ii", $EventID, $OrganizerID);

    $success = $stmt->execute() && $stmt->affected_rows > 0;

    $stmt->close();

    return $success;
}



    // =====================================
    // CUSTOMER USER FUNCTIONS
    // =====================================

    public function userExist($username, $email)
    {
        $sql = "SELECT id FROM customer_users
                WHERE Username = ? OR Email = ?";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;

        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();

        $exist = $stmt->num_rows > 0;

        $stmt->close();
        return $exist;
    }


    public function createuser($name, $age, $email, $gender, $dob, $phone, $address, $country, $username, $password)
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO customer_users
                (Full_Name, Age, Email, Gender, DOB, Phone_Number, Address, Country, Username, Password)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;

        $stmt->bind_param(
            "sissssssss",
            $name,
            $age,
            $email,
            $gender,
            $dob,
            $phone,
            $address,
            $country,
            $username,
            $hashedPassword
        );

        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }


    public function loginUser($UserName, $Password)
    {
        $sql = "SELECT id, Full_Name, Username, Password
                FROM customer_users
                WHERE Username = ? OR Email = ?
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return null;

        $stmt->bind_param("ss", $UserName, $UserName);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        $stmt->close();

        if ($user && password_verify($Password, $user["Password"])) {
            unset($user["Password"]);
            return $user;
        }

        return null;
    }


    // =====================================
    // CUSTOMER DASHBOARD FUNCTIONS
    // =====================================

    public function getCustomerById($customerId)
    {
        $sql = "SELECT id, Full_Name, Age, Email, Gender,
                       DOB, Phone_Number, Address, Country, Username
                FROM customer_users
                WHERE id = ?
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) return null;

        $stmt->bind_param("i", $customerId);
        $stmt->execute();

        $result = $stmt->get_result();
        $customer = $result->fetch_assoc();

        $stmt->close();

        return $customer;
    }


    public function getCustomerDashboardEventStats()
    {
        $stats = [
            "upcoming" => 0,
            "completed" => 0
        ];

        $sql = "SELECT
                    COALESCE(SUM(
                        CASE
                            WHEN event_date >= CURDATE()
                            THEN 1 ELSE 0
                        END
                    ), 0) AS upcoming,

                    COALESCE(SUM(
                        CASE
                            WHEN event_date < CURDATE()
                            THEN 1 ELSE 0
                        END
                    ), 0) AS completed

                FROM event";

        $result = $this->conn->query($sql);

        if ($result) {
            $row = $result->fetch_assoc();

            $stats["upcoming"] = (int)$row["upcoming"];
            $stats["completed"] = (int)$row["completed"];
        }

        return $stats;
    }
    // =====================================
// CUSTOMER EVENT LISTING FUNCTIONS
// =====================================

public function getUpcomingEventTypes()
{
    $types = array();

    $sql = "SELECT DISTINCT event_type
            FROM event
            WHERE event_date >= CURDATE()
              AND event_type IS NOT NULL
              AND event_type <> ''
            ORDER BY event_type ASC";

    $result = $this->conn->query($sql);

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $types[] = $row["event_type"];
        }
    }

    return $types;
}


public function getUpcomingEvents($search = "", $category = "")
{
    $events = array();

    $search = trim($search);
    $category = trim($category);

    $sql = "SELECT id, event_name, event_type, event_date,
                   event_time, event_venue, number_of_guests,
                   event_description
            FROM event
            WHERE event_date >= CURDATE()";

    if ($search !== "" && $category !== "") {

        $sql .= " AND (
                    event_name LIKE ?
                    OR event_type LIKE ?
                    OR event_venue LIKE ?
                    OR event_description LIKE ?
                  )
                  AND event_type = ?
                  ORDER BY event_date ASC, event_time ASC";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) return $events;

        $searchTerm = "%" . $search . "%";

        $stmt->bind_param(
            "sssss",
            $searchTerm,
            $searchTerm,
            $searchTerm,
            $searchTerm,
            $category
        );

    } elseif ($search !== "") {

        $sql .= " AND (
                    event_name LIKE ?
                    OR event_type LIKE ?
                    OR event_venue LIKE ?
                    OR event_description LIKE ?
                  )
                  ORDER BY event_date ASC, event_time ASC";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) return $events;

        $searchTerm = "%" . $search . "%";

        $stmt->bind_param(
            "ssss",
            $searchTerm,
            $searchTerm,
            $searchTerm,
            $searchTerm
        );

    } elseif ($category !== "") {

        $sql .= " AND event_type = ?
                  ORDER BY event_date ASC, event_time ASC";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) return $events;

        $stmt->bind_param("s", $category);

    } else {

        $sql .= " ORDER BY event_date ASC, event_time ASC";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) return $events;
    }

    $stmt->execute();

    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $events[] = $row;
    }

    $stmt->close();

    return $events;
}

public function getNextBookingReference()
{
    $sql = "SELECT COALESCE(MAX(CAST(SUBSTRING(Booking_Reference, 4) AS UNSIGNED)), 1000) + 1 AS NextNumber
            FROM bookings
            WHERE Booking_Reference REGEXP '^EVT[0-9]+$'";

    $row = $this->conn->query($sql)->fetch_assoc();

    return "EVT" . $row["NextNumber"];
}

// =====================================
// CUSTOMER BOOKING FUNCTION
// =====================================

public function createCustomerBooking(
    $bookingReference,
    $customerId,
    $eventId,
    $attendeeName,
    $eventName,
    $ticketQuantity
) {
    $sql = "INSERT INTO bookings
            (
                Booking_Reference,
                customer_id,
                event_id,
                Attendee_Name,
                Event_Name,
                Ticket_Quantity,
                Check_In_Status
            )
            VALUES (?, ?, ?, ?, ?, ?, 'Pending')";

    $stmt = $this->conn->prepare($sql);

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param(
        "siissi",
        $bookingReference,
        $customerId,
        $eventId,
        $attendeeName,
        $eventName,
        $ticketQuantity
    );

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}

    // =====================================
    // ADMIN FUNCTIONS
    // =====================================

    public function adminExist($username, $email)
    {
        $sql = "SELECT id FROM admin_users
                WHERE username = ? OR email = ?";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;

        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();

        $exist = $stmt->num_rows > 0;

        $stmt->close();
        return $exist;
    }


    public function registerAdmin($name, $email, $phone, $username, $password)
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO admin_users (fullname, email, phone, username, pass)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;

        $stmt->bind_param("sssss", $name, $email, $phone, $username, $hashedPassword);

        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }


    public function loginAdmin($username, $password)
    {
        $sql = "SELECT id, fullname AS name, username, pass
                FROM admin_users
                WHERE username = ?
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return null;

        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();

        $stmt->close();

        if ($admin && password_verify($password, $admin["pass"])) {
            unset($admin["pass"]);
            return $admin;
        }

        return null;
    }


    // =====================================
    // ADMIN SUMMARY FUNCTIONS
    // =====================================

    public function getSummary()
    {
        $sql = "SELECT total_users, total_events, total_bookings
                FROM admin_summary
                WHERE id = 1";

        $result = $this->conn->query($sql);
        $row = $result ? $result->fetch_assoc() : null;

        return [
            "total_users" => (int)($row["total_users"] ?? 0),
            "total_events" => (int)($row["total_events"] ?? 0),
            "total_bookings" => (int)($row["total_bookings"] ?? 0)
        ];
    }


    public function updateSummary($users, $events, $bookings)
    {
        $sql = "INSERT INTO admin_summary (id, total_users, total_events, total_bookings)
                VALUES (1, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    total_users = VALUES(total_users),
                    total_events = VALUES(total_events),
                    total_bookings = VALUES(total_bookings)";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;

        $stmt->bind_param("iii", $users, $events, $bookings);

        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }


    // =====================================
    // CATEGORY FUNCTIONS
    // =====================================

    public function getCategories()
    {
        $categories = array();

        $sql = "SELECT id, category_name FROM categories ORDER BY id ASC";

        $result = $this->conn->query($sql);

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $categories[] = $row;
            }
        }

        return $categories;
    }


    public function categoryExist($categoryName)
    {
        $sql = "SELECT id FROM categories WHERE category_name = ?";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;

        $stmt->bind_param("s", $categoryName);
        $stmt->execute();
        $stmt->store_result();

        $exist = $stmt->num_rows > 0;

        $stmt->close();
        return $exist;
    }


    public function addCategory($categoryName)
    {
        $sql = "INSERT INTO categories (category_name) VALUES (?)";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;

        $stmt->bind_param("s", $categoryName);

        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }


    public function deleteCategory($id)
    {
        $sql = "DELETE FROM categories WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;

        $stmt->bind_param("i", $id);

        $success = $stmt->execute() && $stmt->affected_rows > 0;

        $stmt->close();
        return $success;
    }

}

?>


<?php

class Database{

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

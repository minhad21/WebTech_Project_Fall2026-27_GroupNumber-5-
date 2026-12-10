
<?php

class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "organizer";
    private $conn;


    // DATABASE CONNECTION

    public function __construct()
    {
        $this->conn = new mysqli(
            $this->host,
            $this->user,
            $this->pass,
            $this->dbname
        );

        if ($this->conn->connect_error) {
            die("Database Connection Failed: " . $this->conn->connect_error);
        }

        $this->conn->set_charset("utf8mb4");
    }


    // CLOSE CONNECTION

    public function __destruct()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }


    // CHECK EXISTING USER

    public function userExist($username, $email)
    {
        $sql = "SELECT id FROM user WHERE username = ? OR email = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ss", $username, $email);

        $stmt->execute();

        $stmt->store_result();

        $exist = $stmt->num_rows > 0;

        $stmt->close();

        return $exist;
    }


    // CREATE USER

    public function createUser($organizationName, $ownerName, $phone, $email, $username, $password)
    {
        $hashPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO user
                (organization_name, owner_name, phone, email, username, password)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "ssssss",
            $organizationName,
            $ownerName,
            $phone,
            $email,
            $username,
            $hashPassword
        );

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }


    // LOGIN USER

    public function loginUser($username, $password)
    {
        $sql = "SELECT id, owner_name, username, password
                FROM user WHERE username = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("s", $username);

        $stmt->execute();

        $result = $stmt->get_result();

        $user = $result->fetch_assoc();

        $stmt->close();

        if ($user && password_verify($password, $user["password"])) {
            return $user;
        }

        return null;
    }
}

?>

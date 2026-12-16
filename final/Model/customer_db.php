
<?php

class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "eventora-customer";

    private $conn;


    // Database connection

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
            throw new Exception("Database connection failed: " . $this->conn->connect_error);
        }

        $this->conn->set_charset("utf8mb4");
    }


    // Close database connection

    public function __destruct()
    {
        if($this->conn)
        {
            $this->conn->close();
        }
    }


    // Check existing username or email

    public function userExist($username, $email)
    {
        $sql = "SELECT id FROM customer_users
                WHERE Username = ? OR Email = ?";

        $stmt = $this->conn->prepare($sql);

        if(!$stmt)
        {
            throw new Exception("Prepare failed: " . $this->conn->error);
        }

        $stmt->bind_param("ss", $username, $email);

        $stmt->execute();
        $stmt->store_result();

        $exist = ($stmt->num_rows > 0);

        $stmt->close();

        return $exist;
    }


    // Insert new customer

    public function createuser(
        $name,
        $age,
        $email,
        $gender,
        $dob,
        $phone,
        $address,
        $country,
        $username,
        $password
    )
    {
        // Hash password before saving

        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $sql = "INSERT INTO customer_users
                (Full_Name, Age, Email, Gender, DOB,
                 Phone_Number, Address, Country, Username, Password)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        if(!$stmt)
        {
            throw new Exception("Prepare failed: " . $this->conn->error);
        }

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

        if(!$success)
        {
            error_log("Customer insert failed: " . $stmt->error);
        }

        $stmt->close();

        return $success;
    }


    // Verify customer login

    public function loginUser($UserName, $Password)
    {
        $sql = "SELECT id, Full_Name, Username, Password
                FROM customer_users
                WHERE Username = ? OR Email = ?";

        $stmt = $this->conn->prepare($sql);

        if(!$stmt)
        {
            throw new Exception("Prepare failed: " . $this->conn->error);
        }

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

}

?>

<?php
class Database{
    
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "eventora-staff";

    private $conn;
    public function __construct()
    {
       $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
       if($this->conn->connect_error)
        {
            die("database connection failed" .$this->conn->connect_error);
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

    public function userExist($username, $email)
    {
        $sql = "SELECT id  FROM staff_users WHERE Username = ? OR Email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows()>0;
        $stmt->close();
        return $exist;
    }

    public function createuser($name, $age,  $email, $gender, $phone, $country,$username, $password)
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO staff_users (Full_Name, Age, Email, Gender, Phone_Number, Country, Username, Password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssssss", $name, $age, $email, $gender, $phone, $country, $username, $hashedPassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function loginUser($UserName, $Password)
    {
        $sql = "SELECT id, Full_Name, Username, Password FROM staff_users WHERE Username = ? OR Email = ?";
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
}
?>
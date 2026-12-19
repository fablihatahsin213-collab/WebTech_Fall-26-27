<?php
class Database
{
    private $conn;

    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli("127.0.0.1", "root", "", "pabekothay", 3306);
        $this->conn->set_charset("utf8mb4");
    }

    public function __destruct()
    {
        if ($this->conn instanceof mysqli) {
            $this->conn->close();
        }
    }

    public function adminEmailExists($email)
    {
        $stmt = $this->conn->prepare("SELECT ID FROM registration WHERE Email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    public function createAdmin($fullName, $email, $phone, $dateOfBirth, $gender, $department, $password)
    {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare(
            "INSERT INTO registration (FullName, Email, Phone, Gender, Dateofbirth, Department, password) VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssssss", $fullName, $email, $phone, $gender, $dateOfBirth, $department, $passwordHash);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function loginAdmin($email, $password)
    {
        $stmt = $this->conn->prepare(
            "SELECT ID, FullName, Email, Department, password FROM registration WHERE Email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$admin || !password_verify($password, $admin["password"])) {
            return null;
        }

        $result = [
            "id" => $admin["ID"],
            "full_name" => $admin["FullName"],
            "email" => $admin["Email"],
            "department" => $admin["Department"]
        ];
        return $result;
    }
}
?>

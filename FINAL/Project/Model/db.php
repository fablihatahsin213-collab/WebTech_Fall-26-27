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

    public function getManagedUsers($search = "")
    {
        if ($search === "") {
            $result = $this->conn->query(
                "SELECT id, user_id, full_name, department, user_type, status
                 FROM manage_users
                 ORDER BY full_name ASC, id ASC"
            );
            return $result->fetch_all(MYSQLI_ASSOC);
        }

        $searchTerm = "%" . $search . "%";
        $stmt = $this->conn->prepare(
            "SELECT id, user_id, full_name, department, user_type, status
             FROM manage_users
             WHERE full_name LIKE ? OR user_id LIKE ?
             ORDER BY full_name ASC, id ASC"
        );
        $stmt->bind_param("ss", $searchTerm, $searchTerm);
        $stmt->execute();
        $users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $users;
    }

    public function createManagedUser($userId, $fullName, $department, $userType, $status)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO manage_users (user_id, full_name, department, user_type, status)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssss", $userId, $fullName, $department, $userType, $status);
        $stmt->execute();
        $id = $stmt->insert_id;
        $stmt->close();
        return $id;
    }

    public function managedUserExists($id)
    {
        $stmt = $this->conn->prepare("SELECT id FROM manage_users WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    public function updateManagedUser($id, $userType, $status)
    {
        $stmt = $this->conn->prepare(
            "UPDATE manage_users SET user_type = ?, status = ? WHERE id = ?"
        );
        $stmt->bind_param("ssi", $userType, $status, $id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function deleteManagedUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM manage_users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $deleted = $stmt->affected_rows > 0;
        $stmt->close();
        return $deleted;
    }

    public function bulkUpdateManagedUserStatus($ids, $status)
    {
        return $this->bulkUpdateManagedUserField($ids, "status", $status);
    }

    public function bulkUpdateManagedUserType($ids, $userType)
    {
        return $this->bulkUpdateManagedUserField($ids, "user_type", $userType);
    }

    private function bulkUpdateManagedUserField($ids, $field, $value)
    {
        if (!$ids) {
            return 0;
        }
        if (!in_array($field, ["status", "user_type"], true)) {
            throw new InvalidArgumentException("Invalid managed user field");
        }

        $stmt = $this->conn->prepare("UPDATE manage_users SET `$field` = ? WHERE id = ?");
        $this->conn->begin_transaction();
        $updated = 0;
        try {
            foreach ($ids as $id) {
                $stmt->bind_param("si", $value, $id);
                $stmt->execute();
                $updated += $stmt->affected_rows;
            }
            $this->conn->commit();
        } catch (Throwable $e) {
            $this->conn->rollback();
            $stmt->close();
            throw $e;
        }
        $stmt->close();
        return $updated;
    }
}
?>

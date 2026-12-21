<?php
class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "pabekothay_ft";
    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        $this->conn->set_charset("utf8mb4");
    }

    public function __destruct()
    {
        if (isset($this->conn) && $this->conn instanceof mysqli) {
            $this->conn->close();
        }
    }

    public function emailExists($email)
    {
        $stmt = $this->conn->prepare("SELECT `id` FROM `reg` WHERE `email` = ?");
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
            "INSERT INTO `reg` (`full_name`, `email`, `phone`, `date_of_birth`, `gender`, `department`, `password`)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param(
            "sssssss",
            $fullName,
            $email,
            $phone,
            $dateOfBirth,
            $gender,
            $department,
            $passwordHash
        );
        $created = $stmt->execute();
        $stmt->close();

        return $created;
    }

    public function loginAdmin($email, $password)
    {
        $stmt = $this->conn->prepare(
            "SELECT `id`, `full_name`, `email`, `department`, `password`
             FROM `reg` WHERE `email` = ?"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->bind_result($id, $fullName, $storedEmail, $department, $passwordHash);
        $found = $stmt->fetch();
        $stmt->close();

        if (!$found || !password_verify($password, $passwordHash)) {
            return null;
        }

        return [
            "id" => $id,
            "full_name" => $fullName,
            "email" => $storedEmail,
            "department" => $department
        ];
    }

    public function verifyAdminPassword($adminId, $password)
    {
        $stmt = $this->conn->prepare("SELECT `password` FROM `reg` WHERE `id` = ?");
        $stmt->bind_param("i", $adminId);
        $stmt->execute();
        $stmt->bind_result($passwordHash);
        $found = $stmt->fetch();
        $stmt->close();

        return $found && password_verify($password, $passwordHash);
    }

    public function updateAdminPassword($adminId, $newPassword)
    {
        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("UPDATE `reg` SET `password` = ? WHERE `id` = ?");
        $stmt->bind_param("si", $passwordHash, $adminId);
        $updated = $stmt->execute();
        $stmt->close();

        return $updated;
    }

    public function getManagedUsers($search)
    {
        $searchTerm = "%" . $search . "%";
        $stmt = $this->conn->prepare(
            "SELECT `id`, `user_id`, `full_name`, `department`, `user_type`, `status`
             FROM `managed_users`
             WHERE `user_id` LIKE ? OR `full_name` LIKE ?
             ORDER BY `id` DESC"
        );
        $stmt->bind_param("ss", $searchTerm, $searchTerm);
        $stmt->execute();
        $stmt->bind_result($id, $userId, $fullName, $department, $userType, $status);

        $users = [];
        while ($stmt->fetch()) {
            $users[] = [
                "id" => $id,
                "user_id" => $userId,
                "full_name" => $fullName,
                "department" => $department,
                "user_type" => $userType,
                "status" => $status
            ];
        }
        $stmt->close();

        return $users;
    }

    public function managedUserIdExists($userId)
    {
        $stmt = $this->conn->prepare("SELECT `id` FROM `managed_users` WHERE `user_id` = ?");
        $stmt->bind_param("s", $userId);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();

        return $exists;
    }

    public function createManagedUser($userId, $fullName, $department, $userType, $status)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO `managed_users` (`user_id`, `full_name`, `department`, `user_type`, `status`)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssss", $userId, $fullName, $department, $userType, $status);
        $created = $stmt->execute();
        $stmt->close();

        return $created;
    }

    public function managedUserExists($id)
    {
        $stmt = $this->conn->prepare("SELECT `id` FROM `managed_users` WHERE `id` = ?");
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
            "UPDATE `managed_users` SET `user_type` = ?, `status` = ? WHERE `id` = ?"
        );
        $stmt->bind_param("ssi", $userType, $status, $id);
        $updated = $stmt->execute();
        $stmt->close();

        return $updated;
    }

    public function deleteManagedUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM `managed_users` WHERE `id` = ?");
        $stmt->bind_param("i", $id);
        $deleted = $stmt->execute() && $stmt->affected_rows > 0;
        $stmt->close();

        return $deleted;
    }

    public function bulkUpdateManagedUserStatus($ids, $status)
    {
        $ids = array_values(array_unique(array_filter(array_map("intval", $ids), function ($id) {
            return $id > 0;
        })));
        if (!$ids) {
            return 0;
        }

        $idList = implode(",", $ids);
        $stmt = $this->conn->prepare(
            "UPDATE `managed_users` SET `status` = ? WHERE `id` IN (" . $idList . ")"
        );
        $stmt->bind_param("s", $status);
        $stmt->execute();
        $updated = $stmt->affected_rows;
        $stmt->close();

        return $updated;
    }

    public function bulkUpdateManagedUserType($ids, $userType)
    {
        $ids = array_values(array_unique(array_filter(array_map("intval", $ids), function ($id) {
            return $id > 0;
        })));
        if (!$ids) {
            return 0;
        }

        $idList = implode(",", $ids);
        $stmt = $this->conn->prepare(
            "UPDATE `managed_users` SET `user_type` = ? WHERE `id` IN (" . $idList . ")"
        );
        $stmt->bind_param("s", $userType);
        $stmt->execute();
        $updated = $stmt->affected_rows;
        $stmt->close();

        return $updated;
    }

    public function getManagedPosts($search, $category, $status)
    {
        $searchTerm = "%" . $search . "%";
        $stmt = $this->conn->prepare(
            "SELECT `id`, `title`, `owner_name`, `category`, `status`
             FROM `managed_posts`
             WHERE (? = '' OR `title` LIKE ? OR `owner_name` LIKE ?)
               AND (? = '' OR `category` = ?)
               AND (? = '' OR `status` = ?)
             ORDER BY `id` ASC"
        );
        $stmt->bind_param(
            "sssssss",
            $search,
            $searchTerm,
            $searchTerm,
            $category,
            $category,
            $status,
            $status
        );
        $stmt->execute();
        $stmt->bind_result($id, $title, $ownerName, $postCategory, $postStatus);

        $posts = [];
        while ($stmt->fetch()) {
            $posts[] = [
                "id" => $id,
                "title" => $title,
                "owner_name" => $ownerName,
                "category" => $postCategory,
                "status" => $postStatus
            ];
        }
        $stmt->close();

        return $posts;
    }

    public function managedPostExists($id)
    {
        $stmt = $this->conn->prepare("SELECT `id` FROM `managed_posts` WHERE `id` = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();

        return $exists;
    }

    public function updateManagedPostStatus($id, $status)
    {
        $stmt = $this->conn->prepare(
            "UPDATE `managed_posts` SET `status` = ? WHERE `id` = ?"
        );
        $stmt->bind_param("si", $status, $id);
        $executed = $stmt->execute();
        $updated = $executed ? $stmt->affected_rows : false;
        $stmt->close();

        return $updated;
    }

    public function bulkUpdateManagedPostStatus($ids, $status)
    {
        $ids = array_values(array_unique(array_filter(array_map("intval", $ids), function ($id) {
            return $id > 0;
        })));
        if (!$ids) {
            return 0;
        }

        $idList = implode(",", $ids);
        $stmt = $this->conn->prepare(
            "UPDATE `managed_posts` SET `status` = ? WHERE `id` IN (" . $idList . ")"
        );
        $stmt->bind_param("s", $status);
        $executed = $stmt->execute();
        $updated = $executed ? $stmt->affected_rows : false;
        $stmt->close();

        return $updated;
    }

    public function getManagedRequests($requestType, $status)
    {
        $stmt = $this->conn->prepare(
            "SELECT `id`, `item_name`, `requester_name`, `request_type`, `status`
             FROM `managed_requests`
             WHERE (? = '' OR `request_type` = ?)
               AND (? = '' OR `status` = ?)
             ORDER BY `id` ASC"
        );
        $stmt->bind_param("ssss", $requestType, $requestType, $status, $status);
        $stmt->execute();
        $stmt->bind_result($id, $itemName, $requesterName, $storedType, $storedStatus);

        $requests = [];
        while ($stmt->fetch()) {
            $requests[] = [
                "id" => $id,
                "item_name" => $itemName,
                "requester_name" => $requesterName,
                "request_type" => $storedType,
                "status" => $storedStatus
            ];
        }
        $stmt->close();

        return $requests;
    }

    public function managedRequestExists($id)
    {
        $stmt = $this->conn->prepare("SELECT `id` FROM `managed_requests` WHERE `id` = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();

        return $exists;
    }

    public function updateManagedRequest($id, $requestType, $status)
    {
        $stmt = $this->conn->prepare(
            "UPDATE `managed_requests`
             SET `request_type` = ?, `status` = ?
             WHERE `id` = ?"
        );
        $stmt->bind_param("ssi", $requestType, $status, $id);
        $updated = $stmt->execute();
        $stmt->close();

        return $updated;
    }
}
?>
<?php

class Database{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "lab_advanced_profile";
    private $conn;

    public function __construct()
    {
        try
            {
                $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->dbname . ";charset=utf8mb4";
                $this->conn = new PDO($dsn, $this->user, $this->pass);
                $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            }
        catch(PDOException $e)
            {
                die("Database Connection Failed: " . $e->getMessage());
            }
    }

    public function __destruct()
    {
        $this->conn = null;
    }

    public function userExist($username, $email)
    {
        $sql = "SELECT id FROM comprehensive_users WHERE username = :username OR email = :email";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ":username" => $username,
            ":email" => $email
        ]);
        return $stmt->fetch() !== false;
    }

    public function createUser($fullName, $email, $username, $password, $gender, $department, $skills, $address, $profilePicture)
    {
        $hashPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO comprehensive_users (full_name, email, username, password, gender, department, skills, address, profile_picture)
                VALUES (:full_name, :email, :username, :password, :gender, :department, :skills, :address, :profile_picture)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ":full_name" => $fullName,
            ":email" => $email,
            ":username" => $username,
            ":password" => $hashPassword,
            ":gender" => $gender,
            ":department" => $department,
            ":skills" => $skills,
            ":address" => $address,
            ":profile_picture" => $profilePicture
        ]);
    }

    public function loginUser($identifier, $password)
    {
        $sql = "SELECT id, full_name, email, username, password, gender, department, skills, address, profile_picture
                FROM comprehensive_users
                WHERE username = :identifier OR email = :identifier";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([":identifier" => $identifier]);
        $user = $stmt->fetch();
        if($user && password_verify($password, $user["password"]))
            {
                return $user;
            }
        return null;
    }

    public function getUserByUsername($username)
    {
        $sql = "SELECT id, full_name, email, username, gender, department, skills, address, profile_picture, created_at
                FROM comprehensive_users
                WHERE username = :username";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([":username" => $username]);
        $user = $stmt->fetch();
        return $user ? $user : null;
    }
}

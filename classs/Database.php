<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        global $config;
        $this->conn = new mysqli($config["host"], $config["username"], $config["password"], $config["db_name"]);
    }

    public function query($sql, $types = "", ...$params)
    {
        $stmt = $this->conn->prepare($sql);
        if ($types !== "") {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        return $stmt->get_result();
    }

    public function findUserByEmail($email)
    {
        $sql = "SELECT id, nama, email, password_hash, role FROM users WHERE email = ? LIMIT 1";
        return $this->query($sql, "s", $email)->fetch_assoc() ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, 'user')"
        );
        $stmt->bind_param("sss", $nama, $email, $passwordHash);
        return $stmt->execute();
    }
}

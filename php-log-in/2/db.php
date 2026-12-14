<?php
    $hostname = "localhost";
    $username = "root";
    $password = "";
    $dbname = "test-login";

    $conn = mysqli_connect($hostname, $username, $password, $dbname) or die("Database connection not established.");

    function authenticate() {
        $sql = "
            SELECT id , email, password, token, is_active
            FROM users
            WHERE email=\"{$this->email}\";
        ";

        // we only expect one row:
        $result = $this->conn->query($sql);
        if ($row = $result->fetch_assoc()) {

            // this will hash and check the password:
            if (password_verify($this->password, $row["password"])) {
                $this->authenticated = true;
            }
        }
    }

    function is_logged_in() {
        return $this->authenticated;
    }
?>
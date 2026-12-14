<?php
class User{
    public $email = "";
    public $password = "";
    public $password_hash = "";
    public $token = "";
    private $conn;

    function __construct($conn, $email, $password) {
        $this->email = mysqli_real_escape_string($conn, $email);
        $this->password = mysqli_real_escape_string($conn, $password);

        $this->token = md5(rand().time());
        $this->password_hash = password_hash($password, PASSWORD_BCRYPT);

        $this->conn = $conn;
    }

    function insert() {
        $sql = "
            INSERT INTO users(
                email,
                password,
                token,
                is_active
            ) VALUES (
                '{$this->email}',
                '{$this->password_hash}',
                '{$this->token}',
                '0'
            )
        ";

        $sqlQuery = $this->conn->query($sql);
        if (! $sqlQuery) {
            die("MySql query failed" . mysqli_error($this->conn));
        };
    }
}
?>
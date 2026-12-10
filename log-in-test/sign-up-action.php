<?php
    require_once "db.php";
    require_once "user.php";

    if( ! isset($_POST["email"])) {
        header("Location: index.php");
        exit;
    }

    $user = new User($conn, $_POST["email"], $_POST["password"]);
    $user->insert();
    var_dump($_POST);
?>
<?php
    include "db.php";

    $conn = connect();

    $query = "DELETE FROM pets WHERE id=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $_GET["id"]);
    $stmt->execute();

    header('Location: display-all-pets-edit.php');
    exit();
?>
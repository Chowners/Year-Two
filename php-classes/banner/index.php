<?php
    require_once "banner.php";

    $a = new Banner("hello");
    $b = new Banner("Your report was approved.", "alert-success");
    $c = new Banner("Your password expires soon.", "alert-warning");
    $d = new Banner("The server is on fire.", "alert-danger");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Inbox</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body class="container mt-4">
    <h1>Inbox</h1>
    <?= $a ?>
    <?= $b ?>
    <?= $c ?>
    <?= $d ?>
</body>
</html>
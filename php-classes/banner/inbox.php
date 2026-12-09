<?php
    require_once "user.php";
    require_once "banner.php";

    // create user
    $user = new User("Simon", 18);

    // create array of messages
    $messages = [
        new Banner("A", "alert-danger"),
        new Banner("B", "alert-warning"),
        new Banner("C", "alert-success"),
        new Banner("D")
    ];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inbox of Doom</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body class="container mt-4">
    <!-- greet user with name and number of alerts -->
    <h1>Welcome back, <?= $user->getName() ?>!</h1>
    <p>You have <?= count($messages) ?> messages to action:</p>

    <!-- print each of the alerts -->
    <?php
        foreach ( $messages as $message) {
            print( $message );
        }
    ?>
</body>
</html>
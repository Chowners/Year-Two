<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        if( ! isset($_POST["email"])) {
            header("Location: /");
            exit;
        }

        $user = new User($conn, $_POST["email"], $_POST["password"]);
        $user->insert();
        var_dump($_POST);
    ?>
</body>
</html>
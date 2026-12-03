<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $servername = "localhost";
        $username = "root";
        $password = "";

        // Create connection
        $conn = new mysqli($servername, $username, $password, "pets");

        // Check connection
        if ($conn->connect_error) {
            die("Connect failed: " .$conn->connect_error);
        }
        echo "Connected successfully";

        $query = "UPDATE pets SET name=?, age=?, type=? WHERE id=?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssss", $_POST['name'], $_POST['age'], $_POST['type'], $_POST['id']);
        $stmt->execute();
        
        header("Location: http://localhost/tasks/pet-database/edit.php?id={$_POST["id"]}&msg=success");
    ?>
</body>
</html>
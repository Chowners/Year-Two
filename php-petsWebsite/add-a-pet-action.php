<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funky Title</title>
</head>
<body>
    <?php
        $servername = "localhost";
        $username = "root";
        $password = "";

        try {
            // Create connection
            $conn = new mysqli($servername, $username, $password, "pets");
        } // For handling connection errors
            catch (mysqli_sql_exception $e) {
                die("Connect failed: ". $e->getMessage() );
        }

        echo "<p>Connected successfully</p>";

        $query = "INSERT INTO pets (name, age, type) VALUE (?,?,?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sss", $_POST['name'], $_POST['age'], $_POST['type']);
        $stmt->execute();
    ?>
    
</body>
</html>
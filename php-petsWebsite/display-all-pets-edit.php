<?php
    include "db.php";
    $servername = "localhost";
    $username = "root";
    $password = "";

    // Create connection
    $conn = connect();

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $limit = 20;
    $page = isset($_GET['page']) ? $_GET['page'] : 1;
    $offset = ($page - 1) * $limit;
    $sql = "SELECT * FROM pets LIMIT $limit OFFSET $offset";
    $result = $conn->query($sql);

    if (isset($_POST['search'])) {
        $show_results = true;
        $result = find_pet($_POST['search'], $conn);
        $user_search_string = $_POST['search'];
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    <title>Petty Behaviour</title>
    <link rel="stylesheet" href="indexStyle.css">
</head>
<body>
    <nav class="navbar bg-secondary p-3">
        <a class="navbar-brand" href="index.html">The Bark Side</a>
        <ul class="navbar-nav">
            <a href="display-all-pets-edit.php">
                <li class="nav-item">View Pets</li>
            </a>
        </ul>
    </nav><br>

    <h1 class="text-center">Registered Pets</h1>

    <form method="POST" action="" class="text-center mb-3">
        <input type="text" name="search" placeholder="Search for a pet...">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>
    
    <?php if(isset($_GET["msg"]) && $_GET["msg"]=="delete-success"): ?>
        <div class="success">
            Delete successful.
        </div>
    <?php endif ?>

    <table class="table table-bordered w-auto mx-auto text-center">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Type</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
        
        <?php while ($row = $result->fetch_array(MYSQLI_ASSOC)): ?>
            <tr>
                <td><?=$row["id"] ?></td>
                <td><?=$row["name"] ?></td>
                <td><?=$row["age"] ?></td>
                <td><?=$row["type"] ?></td>
                <td><a href="edit.php?id=<?= $row["id"] ?>">Edit</a></td>
                <td><a href="delete-action.php?id=<?= $row["id"] ?>">Delete</a></td>
            </tr>

        <?php endwhile; ?>

    </table>

    <div class=text-center>
    <?php
        // pagination
        $total = $conn->query("SELECT COUNT(*) FROM pets")->fetch_row()[0];
        $total_pages = ceil($total / $limit);

        for ($i = 1; $i <= $total_pages; $i++) {
            echo "<a href='?page=$i'>$i</a> ";
        }
    ?>
    </div>

</body>
</html>

<?php
    //
    $result->free_result();
    $conn->close();
    //
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Basket</title>
</head>
<body>

<?php
session_start();

if (!isset($_SESSION["basket"])) {
    $_SESSION["basket"] = [];
}

if (isset($_POST["submit"])) {
    $_SESSION["basket"][] = $_POST["submit"];
}

if (isset($_POST["clear"])) {
    $_SESSION["basket"] = [];
}
?>

<form method="POST">
    Item 1
    <button type="submit" name="submit" value="Item 1">Add to basket</button><br>

    Item 2
    <button type="submit" name="submit" value="Item 2">Add to basket</button><br>

    Item 3
    <button type="submit" name="submit" value="Item 3">Add to basket</button><br>
</form>

<?php
echo "<h2>Your Basket</h2>";

foreach ($_SESSION["basket"] as $item) {
    echo "<p>$item</p>";
}
?>

<form method="POST">
    <button type="submit" name="clear">Empty Basket</button>
</form>

</body>
</html>
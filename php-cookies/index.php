<?php
    if (isset($_GET["clear"])) {
        if (isset($_COOKIE["tutorial"])) {
            setcookie("tutorial", "", time() - 100);
            header("Location: http://localhost/tasks/14/");
            die();
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <script src="script.js" defer></script>
</head>
<body>
    <div class="text-center">
        <?php
            if (!isset($_COOKIE["tutorial"])) {
                echo "Welcome to the number guesser game!";
                echo "<br>";
                echo "Enter your guess below. If the number is too high, then it will tell you to choose a lower number and vice versa.";
                echo "<br>";            
                echo "Try to get the correct number is as little guesses as possible.";

                $seconds_in_one_day = 60 * 60 * 24;
                setcookie("tutorial", "You have visited before!", time() + $seconds_in_one_day);
            } else {
                echo "Welcome back to the number guesser game!";
                echo "<br>";
                echo $_COOKIE["tutorial"];
                echo "<br>";
                echo "<a href='index.php?clear=1'>Remove cookie?</a>";
            }
        ?>

        <form class="form" id="form">
            <input type="text" value="Total guesses: 0" id=guessBox readonly>
            <h1></h1>
            <input type="text" placeholder="Enter a number" id=numberGuess>
            <h1></h1>
            <input type="text" placeholder="Results" id=resultBox>
            <h1></h1>
            <button type="submit" class="button" id="submitButton">Guess!</button>
        </form>
    </div>
</body>
</html>
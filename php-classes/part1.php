<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        class User {
            public function name() {
                return "Sam";
            }
            public function age() {
                return 17;
            }
            public function favouriteSnack() {
                return "Nanner";
            }
        }

        // create user and call functions from its class
        $person = new User();
        print( $person->name() . "<br>");
        print( $person->age() . "<br>");
        print( $person->favouriteSnack() . "<br>");
    ?>
</body>
</html>
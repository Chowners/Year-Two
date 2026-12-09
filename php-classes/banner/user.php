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
            private $name;
            private $age;

            // auto-assign values
            public function __construct($name, $age) {
                $this->name = $name;
                $this->age = $age;
            }

            public function getName() { return $this->name; }    
            public function getAge() { return $this->age; }
            public function birthday() { $this->age++; }
        }
    ?>
</body>
</html>
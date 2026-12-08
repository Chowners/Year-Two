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

            public function setName($value) {$this->name = $value;}
            public function getName() { return $this->name; }

            public function setAge($value) { $this->age = $value; }
            public function getAge() { return $this->age; }

            public function birthday() { $this->age++; }
        }
    ?>
</body>
</html>
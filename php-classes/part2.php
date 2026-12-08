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

            // increment their age
            public function birthday() { $this->age++; }
        }

        // create a user and display their name and age
        $u = new User();
        $u->setName("Sam");
        $u->setAge(17);
        print( $u->getName() . " is " . $u->getAge() . "<br>" );

        // run birthday function and display the new value
        $u->birthday();
        print( "Happy birthday! Now " . $u->getAge() . "<br>" );

        $m = new User();
        $m->setName("Morwenna");
        $m->setAge(30);
        print( $m->getName() . " is " . $m->getAge() . "<br>" );

        // demonstrate updating a user's age through repeated birthdays
        $p = new User();
        $p->setName("Lily");
        $p->setAge(17);
        print( $p->getName() . " is " . $p->getAge() . "<br>" );
        print( $p->birthday() );
        print( $p->birthday() );
        print( $p->birthday() );
        print( $p->getName() . " is now " . $p->getAge() . "<br>" );
    ?>
</body>
</html>
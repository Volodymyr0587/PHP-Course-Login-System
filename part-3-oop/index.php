<?php declare(strict_types=1); ?>

<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>

    <body>

        <?php

        class Human
        {
            public function __construct(public int $age, public string $name)
            {

            }

            public function punch(): void
            {
                echo $this->name . " is punching";
            }
        }

        class Hero extends Human
        {
            public function __construct($age, $name, private $power)
            {
                return parent::__construct($age, $name);
            }

            public function getPower()
            {
                return $this->power;
            }

            public function setPower($power): void
            {
                $this->power = $power;
            }

            public function kick(): void
            {
                echo $this->name . " is kicking with a power of " . $this->power;
            }
        }

        $hero1 = new Hero(33, 'Jesus', 1000);
        $hero1->punch();
        $hero1->kick();
        echo $hero1->getPower();
        $hero1->setPower(2000);
        echo $hero1->getPower();

        ?>

    </body>

</html>
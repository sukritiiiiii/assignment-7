<?php
class Vehicle {
    protected $brand;
    protected $model;
    protected $year;

    public function __construct($brand, $model, $year) {
        $this->brand = $brand;
        $this->model = $model;
        $this->year = $year;
    }

    public function getDetails() {
        return "$this->brand $this->model ($this->year)";
    }
}

class Car extends Vehicle {
    private $doors;

    public function __construct($brand, $model, $year, $doors) {
        parent::__construct($brand, $model, $year);
        $this->doors = $doors;
    }

    public function getDetails() {
        return parent::getDetails() . " | Doors: $this->doors";
    }
}

class Motorcycle extends Vehicle {
    private $type;

    public function __construct($brand, $model, $year, $type) {
        parent::__construct($brand, $model, $year);
        $this->type = $type;
    }

    public function getDetails() {
        return parent::getDetails() . " | Type: $this->type";
    }
}

/* ----- Object Creation ----- */
$car = new Car("Toyota", "Corolla", 2022, 4);
$bike = new Motorcycle("Yamaha", "R15", 2021, "Sports");

/* ----- Display Result ----- */
echo "<h3>Vehicle Details</h3>";
echo $car->getDetails() . "<br>";
echo $bike->getDetails();
?>
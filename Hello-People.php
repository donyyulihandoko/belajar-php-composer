<?php
require_once __DIR__ . "/vendor/autoload.php";

use App\Data\People;

$people = new People("Dony");
echo $people->sayHello("Joko");

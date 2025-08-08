<?php

namespace App\Data;

class People
{
    public function __construct(private string $name)
    {
        $this->name = $name;
    }

    public function sayHello(string $name): void
    {
        echo "Hello $name My nam is $this->name";
    }
}

<?php

declare(strict_types=1);

namespace App\Tasks;

class Student extends Person
{
    public function __construct(
        string $name,
        int $age,
        protected string $group
    ) {
        parent::__construct($name, $age);
    }

    public function getRoleDetails(): string
    {
        return "Персона: {$this->name}, вік: {$this->age}, студент, група: {$this->group}";
    }
}

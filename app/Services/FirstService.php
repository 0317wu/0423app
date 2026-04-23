<?php

namespace App\Services;

class FirstService
{
    public function __construct(
        protected ServiceA $serviceA,
        protected ServiceB $serviceB,
        protected ServiceC $serviceC,
    ) {}

    public function getAllMessages(): array
    {
        return [
            'A' => $this->serviceA->getMessage(),
            'B' => $this->serviceB->getMessage(),
            'C' => $this->serviceC->getMessage(),
        ];
    }
}
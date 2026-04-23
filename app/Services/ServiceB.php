<?php

namespace App\Services;

class ServiceB
{
    public function __construct(
        protected HelperB $helperB
    ) {}

    public function getMessage(): string
    {
        return "Hello from ServiceB! " . $this->helperB->getHelperMessage();
    }
}
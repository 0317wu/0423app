<?php

namespace App\Services;

class ServiceA
{
    public function __construct(
        protected HelperA $helperA
    ) {}

    public function getMessage(): string
    {
        return "Hello from ServiceA! " . $this->helperA->getHelperMessage();
    }
}   
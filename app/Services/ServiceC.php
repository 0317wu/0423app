<?php

namespace App\Services;

class ServiceC
{
    public function __construct(
        protected HelperC $helperC
    ) {}

    public function getMessage(): string
    {
        return "Hello from ServiceC! " . $this->helperC->getHelperMessage();
    }
}
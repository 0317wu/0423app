<?php

namespace App\Services;

class Service
{
    protected Helper $helper;

    // ✅ 透過建構子注入 Helper
    public function __construct(Helper $helper)
    {
        $this->helper = $helper;
    }

    public function getMessage(): string
    {
        return "Hello from Service! " . $this->helper->getHelperMessage();
    }
}
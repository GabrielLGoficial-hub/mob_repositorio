<?php
namespace mob\Test;
use Exception;

abstract class TestAbstract
{
    public string $message;


    public function assertValid(string $message): void
    {
        $this->message .= $message;
    }

    public function assertFalse(string $message): void
    {
        throw new Exception($message, 500);
    }
}

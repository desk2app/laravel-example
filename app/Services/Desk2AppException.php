<?php

namespace App\Services;

use RuntimeException;

class Desk2AppException extends RuntimeException
{
    public function __construct(public int $status, public string $errorCode)
    {
        parent::__construct("desk2app: {$status} {$errorCode}");
    }
}

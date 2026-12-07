<?php
declare(strict_types=1);

namespace App\Core;

class HttpException extends \RuntimeException
{
    public function __construct(public int $status = 404, string $message = 'Not Found')
    {
        parent::__construct($message);
    }
}

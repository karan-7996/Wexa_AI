<?php

namespace App\Exceptions;

use Exception;
class GraphDatabaseException extends Exception
{
    public function __construct(string $message = 'The graph database is currently unavailable.', ?\Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
    }
}

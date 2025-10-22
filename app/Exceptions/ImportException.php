<?php

namespace App\Exceptions;

use Exception;

class ImportException extends Exception
{
    protected $errors = [];

    public function __construct($errors = [], $message = "Import failed", $code = 0, Exception $previous = null)
    {
        $this->errors = is_array($errors) ? $errors : [$errors];
        parent::__construct($message, $code, $previous);
    }

    public function getErrors()
    {
        return $this->errors;
    }
}

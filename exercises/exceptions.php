<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

echo "<h2>Section 18: Exception Handling Demonstration</h2>";

// Exercise 18.1: Catch DivisionByZeroError
try {
    echo "Attempting intdiv(5, 0)...<br>";
    $result = intdiv(5, 0);
} catch (DivisionByZeroError $e) {
    echo "Caught DivisionByZeroError: <span style='color:red;'>" . e($e->getMessage()) . "</span><br>";
}

// Exercise 18.2: ValidationException class
class ValidationException extends Exception
{
    public function __construct(private array $errors, string $message = 'Validation failed')
    {
        parent::__construct($message);
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}

function sample_validate(array $data): void
{
    $errors = [];
    if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email address provided.';
    }
    if ($errors !== []) {
        throw new ValidationException($errors);
    }
}

try {
    sample_validate(['email' => 'bad-email-format']);
} catch (ValidationException $ex) {
    echo "<h3>Exercise 18.2: Caught ValidationException</h3>";
    foreach ($ex->getErrors() as $field => $msg) {
        echo "Field [{$field}]: " . e($msg) . "<br>";
    }
}

// Exercise 18.5: Chained Exceptions with getPrevious()
try {
    try {
        throw new RuntimeException('Low-level disk storage failed.');
    } catch (RuntimeException $root) {
        throw new Exception('High-level document processing failed.', 0, $root);
    }
} catch (Exception $outer) {
    echo "<h3>Exercise 18.5: Exception Chaining</h3>";
    echo "Outer Exception: " . e($outer->getMessage()) . "<br>";
    echo "Previous Root Cause: <strong>" . e($outer->getPrevious()->getMessage()) . "</strong><br>";
}

// Exercise 18.6: try / finally return prediction
function test_finally_flow(): string
{
    try {
        return 'A';
    } finally {
        echo "<em>(finally block executed before function exits)</em> ";
    }
}

echo "<h3>Exercise 18.6: Finally Execution Flow</h3>";
echo "Function returned: <strong>" . test_finally_flow() . "</strong><br>";

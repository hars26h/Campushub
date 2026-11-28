<?php
declare(strict_types=1);

/**
 * Validate student registration fields using PHP Filter extension (Section 19).
 * Returns array with two elements: [$clean, $errors]
 */
function validate_student_input(array $post): array
{
    $post['enrollment'] = strtoupper(trim((string) ($post['enrollment'] ?? '')));
    $branches = ['CSE', 'ECE', 'ME', 'CE', 'EE'];

    $clean = filter_var_array($post, [
        'name' => [
            'filter' => FILTER_CALLBACK,
            'options' => fn($v) => trim((string) $v)
        ],
        'email' => FILTER_VALIDATE_EMAIL,
        'enrollment' => [
            'filter' => FILTER_VALIDATE_REGEXP,
            'options' => ['regexp' => '/^[A-Z]{2}\d{7}$/']
        ],
        'semester' => [
            'filter' => FILTER_VALIDATE_INT,
            'options' => ['min_range' => 1, 'max_range' => 8]
        ],
    ]);

    $errors = [];

    // Full name validation
    if (mb_strlen((string) ($clean['name'] ?? '')) < 3) {
        $errors['name'] = 'Enter your full name (at least 3 characters).';
    }

    // Email validation
    if ($clean['email'] === false || $clean['email'] === null || $clean['email'] === '') {
        $errors['email'] = 'Enter a valid email address (e.g. name@campus.edu).';
    }

    // Enrollment validation (e.g., CH2201042)
    if ($clean['enrollment'] === false || $clean['enrollment'] === null || $clean['enrollment'] === '') {
        $errors['enrollment'] = 'Enrollment number must be 2 letters followed by 7 digits (e.g. CH2201042).';
    }

    // Branch selection
    $branch = (string) ($post['branch'] ?? '');
    if (!in_array($branch, $branches, true)) {
        $errors['branch'] = 'Please choose a valid engineering branch from the list.';
    } else {
        $clean['branch'] = $branch;
    }

    // Semester validation
    if ($clean['semester'] === false || $clean['semester'] === null) {
        $errors['semester'] = 'Semester must be a whole number between 1 and 8.';
    }

    return [$clean, $errors];
}

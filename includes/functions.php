<?php
declare(strict_types=1);

require_once __DIR__ . '/errors.php';

// Polyfill for mbstring functions if module is absent
if (!function_exists('mb_strlen')) {
    function mb_strlen(?string $string, ?string $encoding = null): int {
        return strlen($string ?? '');
    }
}

/**
 * Escape text so it is safe to print inside HTML (stops XSS).
 */
function e(?string $text): string
{
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Percentage rounded to two decimals.
 */
function percentage(float $obtained, float $total): float
{
    if ($total <= 0) {
        throw new InvalidArgumentException('Total marks must be greater than zero.');
    }
    return round($obtained / $total * 100, 2);
}

/**
 * Grade letter for a percentage.
 */
function grade_from_percentage(float $percentage): string
{
    return match (true) {
        $percentage >= 90 => 'O',
        $percentage >= 80 => 'A+',
        $percentage >= 70 => 'A',
        $percentage >= 60 => 'B',
        $percentage >= 50 => 'C',
        $percentage >= 40 => 'P',
        default => 'F',
    };
}

/**
 * Numerical grade points mapped from grade letter (Section 10 & 12).
 */
function grade_points(string $grade): int
{
    return match (strtoupper($grade)) {
        'O' => 10,
        'A+' => 9,
        'A' => 8,
        'B' => 7,
        'C' => 6,
        'P' => 5,
        'F' => 0,
        default => 0,
    };
}

/**
 * Calculate SGPA from subjects containing 'credits' and 'grade' (Exercise 12.2).
 */
function calculate_sgpa(array $subjects): float
{
    $total_credits = 0;
    $weighted_sum = 0;
    foreach ($subjects as $s) {
        $credits = (int) ($s['credits'] ?? 0);
        $grade = (string) ($s['grade'] ?? 'F');
        $total_credits += $credits;
        $weighted_sum += $credits * grade_points($grade);
    }
    return $total_credits > 0 ? round($weighted_sum / $total_credits, 2) : 0.0;
}

/**
 * Format date string (e.g., 2026-11-03 into 03 Nov 2026).
 */
function format_date(string $date): string
{
    try {
        $dt = new DateTime($date);
        return $dt->format('d M Y');
    } catch (Exception) {
        return $date;
    }
}

/**
 * Average of any number of values; 0.0 when none are given.
 */
function average(float ...$numbers): float
{
    return $numbers === [] ? 0.0 : round(array_sum($numbers) / count($numbers), 2);
}

/**
 * Send the browser to another page and stop the script.
 */
function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/**
 * Show the error message for one form field, if there is one.
 */
function field_error(array $errors, string $key): string
{
    return isset($errors[$key]) ? '<span class="error-msg">' . e($errors[$key]) . '</span>' : '';
}

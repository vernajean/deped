<?php
declare(strict_types=1);

function ensureSessionStarted(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

/**
 * Escapes user-controlled strings for HTML output.
 */
function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect and terminate the request.
 */
function redirect(string $location): never
{
    header('Location: ' . $location);
    exit;
}

/**
 * Fetch and remove a flash value from session.
 *
 * @return mixed
 */
function pullFlash(string $key, $default = null)
{
    ensureSessionStarted();

    if (!array_key_exists($key, $_SESSION)) {
        return $default;
    }

    $value = $_SESSION[$key];
    unset($_SESSION[$key]);

    return $value;
}

/**
 * Save validation errors + old form data for next request.
 *
 * @param list<string> $errors
 */
function flashFormState(array $errors, array $data): void
{
    ensureSessionStarted();
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_data'] = $data;
}

/**
 * Safely read old form value.
 */
function old(array $formData, string $key, string $default = ''): string
{
    $value = $formData[$key] ?? $default;
    return is_string($value) ? $value : $default;
}

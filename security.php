<?php
session_start();

/** Papar teks dengan selamat */
function escape(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/** Satu token rawak bagi setiap sesi */
function csrfToken(): string
{
    if (!isset($_SESSION['csrfToken'])) {
        $_SESSION['csrfToken'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrfToken'];
}

/** Sahkan token CSRF */
function isValidToken(string $token): bool
{
    return isset($_SESSION['csrfToken'])
        && hash_equals($_SESSION['csrfToken'], $token);
}

/** Soalan CAPTCHA baharu */
function newCaptcha(): string
{
    $first = random_int(1, 9);
    $second = random_int(1, 9);

    $_SESSION['captchaAnswer'] = $first + $second;

    return "$first + $second";
}

/** Sahkan jawapan CAPTCHA sekali sahaja */
function isCorrectCaptcha(string $answer): bool
{
    $correct = $_SESSION['captchaAnswer'] ?? null;

    unset($_SESSION['captchaAnswer']);

    return $correct !== null
        && $answer === (string)$correct;
}
?>
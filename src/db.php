<?php
/** FeedbackHub · Dalia Alotibi — database bootstrap (PDO + SQLite). */
declare(strict_types=1);

function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $dir = __DIR__ . '/../data';
    if (!is_dir($dir)) mkdir($dir, 0775, true);
    $path = $dir . '/feedback.sqlite';
    $pdo = new PDO('sqlite:' . $path, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));
    return $pdo;
}

/** HTML-escape for safe output. */
function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

/** CSRF helpers. */
function csrf_token(): string {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
}
function csrf_check(?string $t): bool {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    return is_string($t) && hash_equals($_SESSION['csrf'] ?? '', $t);
}

const COURSES = ['Networking Basics', 'Cybersecurity Awareness', 'Python 101', 'Power BI', 'AI Skills'];
const QUESTIONS = [
    'content'  => ['Course content was clear and useful', 'محتوى الدورة واضح ومفيد'],
    'trainer'  => ['The trainer explained well', 'المدرب شرح بشكل جيد'],
    'practice' => ['There was enough hands-on practice', 'التطبيق العملي كان كافياً'],
    'platform' => ['The LMS / materials were easy to use', 'المنصة والمواد سهلة الاستخدام'],
];

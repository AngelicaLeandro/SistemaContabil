<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function redirect(string $url): never {
    header('Location: ' . $url);
    exit;
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(419);
            exit('Sua sessão expirou. Volte à página e tente novamente.');
        }
    }
}
function flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function get_flash(): ?array {
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}
function format_cnpj(string $value): string {
    $digits = preg_replace('/\D/', '', $value);
    if (strlen($digits) !== 14) return trim($value);
    return substr($digits,0,2).'.'.substr($digits,2,3).'.'.substr($digits,5,3).'/'.substr($digits,8,4).'-'.substr($digits,12,2);
}

function only_digits(string $value): string {
    return preg_replace('/\D+/', '', $value) ?? '';
}
function is_valid_cnpj(string $value): bool {
    $cnpj = only_digits($value);
    if (strlen($cnpj) !== 14 || preg_match('/^(\d)\1{13}$/', $cnpj)) return false;
    $calculate = static function (string $digits, array $weights): int {
        $sum = 0;
        foreach ($weights as $i => $weight) $sum += (int)$digits[$i] * $weight;
        $remainder = $sum % 11;
        return $remainder < 2 ? 0 : 11 - $remainder;
    };
    $first = $calculate(substr($cnpj, 0, 12), [5,4,3,2,9,8,7,6,5,4,3,2]);
    $second = $calculate(substr($cnpj, 0, 12) . $first, [6,5,4,3,2,9,8,7,6,5,4,3,2]);
    return substr($cnpj, 12, 2) === (string)$first . (string)$second;
}
